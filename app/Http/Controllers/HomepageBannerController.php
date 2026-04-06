<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\HomepageBanner;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HomepageBannerController extends Controller
{
    use HasPagination;
    use InteractsWithPublicApiCache;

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
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'required|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $banner = new HomepageBanner;
        $banner->title = $validated['title'] ?? null;
        $banner->description = $validated['description'] ?? null;
        $banner->sort_order = $validated['sort_order'] ?? 0;
        $banner->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;
        $banner->is_fixed = false;

        $file = $request->file('image');
        $banner->image_mime_type = $file->getMimeType();
        $banner->image_size = $file->getSize();
        $banner->image_name = $this->storeHomeBannerImage($file);

        $banner->save();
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
        if ($request->has('sort_order')) {
            $homepageBanner->sort_order = $validated['sort_order'];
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

        $homepageBanner->save();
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

        $content = null;
        if ($banner->image_name) {
            $path = public_path('images'.DIRECTORY_SEPARATOR.$banner->image_name);
            if (File::exists($path)) {
                $content = File::get($path);
            }
        }

        if ($content === null) {
            abort(404);
        }

        return response($content)
            ->header('Content-Type', $banner->image_mime_type ?? 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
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
}
