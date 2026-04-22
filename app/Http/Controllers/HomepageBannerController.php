<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\HomepageBanner;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HomepageBannerController extends Controller
{
    use HasPagination;
    use InteractsWithPublicApiCache;

    private const MAX_TOTAL_BANNERS = 20;
    private const FIXED_BANNER_HIGHEST_PACKAGE_PATH = 'Main Page/Packages/HIGEST_Package_banner.jpg';
    private const FIXED_BANNER_AICTE_PATH = 'about/aicte-pamphlet-banner.jpg';

    public function index(Request $request)
    {
        return $this->publicCachedJson('homepage-banners.index', function () use ($request): array {
            $query = HomepageBanner::query();

            if ($request->has('active') && $request->boolean('active')) {
                $query->where('is_active', true);
            }

            $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
            $result = $this->paginateQuery($query, $request);

            if (is_array($result)) {
                return [
                    'success' => true,
                    'data' => $result,
                ];
            }

            return [
                'success' => true,
                'data' => $result->items(),
                'meta' => [
                    'current_page' => $result->currentPage(),
                    'last_page' => $result->lastPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                ],
            ];
        }, $request);
    }

    public function store(Request $request)
    {
        if (HomepageBanner::query()->count() >= self::MAX_TOTAL_BANNERS) {
            return response()->json([
                'success' => false,
                'message' => 'You can upload a maximum of '.self::MAX_TOTAL_BANNERS.' homepage banners.',
            ], 422);
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'required|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $file = $request->file('image');
        $newSortOrder = $this->resolveSortOrderForCreate($validated['sort_order'] ?? null);

        $banner = DB::transaction(function () use ($validated, $request, $file, $newSortOrder) {
            HomepageBanner::query()
                ->where('sort_order', '>=', $newSortOrder)
                ->increment('sort_order');

            $banner = new HomepageBanner;
            $banner->title = $validated['title'] ?? null;
            $banner->description = $validated['description'] ?? null;
            $banner->sort_order = $newSortOrder;
            $banner->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;
            $banner->is_fixed = false;
            $banner->image_mime_type = $file->getMimeType();
            $banner->image_size = $file->getSize();
            $banner->image_name = $this->storeHomeBannerImage($file);
            $banner->save();

            return $banner;
        });

        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $banner], 201);
    }

    public function show(HomepageBanner $homepageBanner)
    {
        return response()->json(['success' => true, 'data' => $homepageBanner]);
    }

    public function update(Request $request, HomepageBanner $homepageBanner)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->has('title')) {
            $homepageBanner->title = $validated['title'];
        }
        if ($request->has('description')) {
            $homepageBanner->description = $validated['description'];
        }
        $newSortOrder = null;
        if ($request->has('sort_order')) {
            $newSortOrder = $this->resolveSortOrderForUpdate((int) $validated['sort_order'], $homepageBanner->id);
        }
        if ($request->has('is_active')) {
            $homepageBanner->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }
        if ($request->hasFile('image')) {
            $this->deleteHomeBannerImage($homepageBanner->image_name);
            $file = $request->file('image');
            $homepageBanner->image_mime_type = $file->getMimeType();
            $homepageBanner->image_size = $file->getSize();
            $homepageBanner->image_name = $this->storeHomeBannerImage($file);
        }

        DB::transaction(function () use ($homepageBanner, $newSortOrder): void {
            if (is_int($newSortOrder) && $newSortOrder !== $homepageBanner->sort_order) {
                $oldSortOrder = max(1, (int) $homepageBanner->sort_order);
                if ($newSortOrder < $oldSortOrder) {
                    HomepageBanner::query()
                        ->where('id', '!=', $homepageBanner->id)
                        ->whereBetween('sort_order', [$newSortOrder, $oldSortOrder - 1])
                        ->increment('sort_order');
                } else {
                    HomepageBanner::query()
                        ->where('id', '!=', $homepageBanner->id)
                        ->whereBetween('sort_order', [$oldSortOrder + 1, $newSortOrder])
                        ->decrement('sort_order');
                }
                $homepageBanner->sort_order = $newSortOrder;
            }

            $homepageBanner->save();
        });

        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $homepageBanner]);
    }

    public function destroy(HomepageBanner $homepageBanner)
    {
        if ($homepageBanner->is_fixed) {
            return response()->json([
                'success' => false,
                'message' => 'Default homepage banners cannot be deleted.',
            ], 422);
        }

        $imageName = $homepageBanner->image_name;
        $homepageBanner->delete();
        $this->deleteHomeBannerImage($imageName);
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'message' => 'Banner deleted.']);
    }

    public function serveImage($id)
    {
        $banner = HomepageBanner::findOrFail($id);

        $path = $this->resolveExistingImagePath($banner->image_name)
            ?? $this->resolveFixedBannerFallbackPath($banner);

        $content = $path ? File::get($path) : null;

        if ($content === null) {
            abort(404);
        }

        $mimeType = $path ? (File::mimeType($path) ?: null) : null;

        return response($content)
            ->header('Content-Type', $mimeType ?? $banner->image_mime_type ?? 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    private function resolveExistingImagePath(?string $imageName): ?string
    {
        if (! is_string($imageName) || trim($imageName) === '') {
            return null;
        }

        $path = public_path('images'.DIRECTORY_SEPARATOR.$imageName);
        return File::exists($path) ? $path : null;
    }

    private function resolveFixedBannerFallbackPath(HomepageBanner $banner): ?string
    {
        if (! $banner->is_fixed) {
            return null;
        }

        $title = strtolower((string) ($banner->title ?? ''));
        $paths = [];

        if ((int) $banner->sort_order === 1 || str_contains($title, 'highest package')) {
            $paths[] = self::FIXED_BANNER_HIGHEST_PACKAGE_PATH;
        }

        if ((int) $banner->sort_order === 2 || str_contains($title, 'aicte')) {
            $paths[] = self::FIXED_BANNER_AICTE_PATH;
        }

        foreach ($paths as $relativePath) {
            $path = $this->resolveExistingImagePath($relativePath);
            if ($path) {
                return $path;
            }
        }

        return null;
    }

    private function storeHomeBannerImage(UploadedFile $file): string
    {
        $directory = public_path('images/home');
        File::ensureDirectoryExists($directory);

        $originalName = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = Str::slug($originalName ?: 'homepage-banner');
        if ($safeBase === '') {
            $safeBase = 'homepage-banner';
        }

        $extension = strtolower((string) ($file->getClientOriginalExtension() ?: 'jpg'));
        $fileName = $safeBase.'-'.substr((string) Str::uuid(), 0, 8).'.'.$extension;
        $file->move($directory, $fileName);

        return 'home/'.$fileName;
    }

    private function deleteHomeBannerImage(?string $imageName): void
    {
        if (! is_string($imageName) || trim($imageName) === '') {
            return;
        }

        $path = public_path('images'.DIRECTORY_SEPARATOR.$imageName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    private function resolveSortOrderForCreate($rawSortOrder): int
    {
        if (! is_numeric($rawSortOrder)) {
            $maxSortOrder = (int) (HomepageBanner::query()->max('sort_order') ?? 0);
            return $maxSortOrder + 1;
        }

        return max(1, (int) $rawSortOrder);
    }

    private function resolveSortOrderForUpdate(int $requestedSortOrder, int $bannerId): int
    {
        return max(1, $requestedSortOrder);
    }
}
