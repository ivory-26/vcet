<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\HeroSlide;
use App\Support\ProjectUploads;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HeroSlideController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request)
    {
        return $this->publicCachedJson('hero-slides.index', function () use ($request): array {
            $query = HeroSlide::query();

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
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'is_fixed' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $slide = new HeroSlide;
        $slide->title = $validated['title'] ?? null;
        $slide->subtitle = $validated['subtitle'] ?? ($validated['description'] ?? null);
        $slide->button_text = $validated['button_text'] ?? null;
        $slide->button_link = $validated['button_link'] ?? null;
        $slide->sort_order = $validated['sort_order'] ?? 0;
        $slide->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;
        $slide->is_fixed = $request->has('is_fixed') ? filter_var($request->input('is_fixed'), FILTER_VALIDATE_BOOLEAN) : false;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $slide->image_name = $this->storeHomeBannerImage($file);
            $slide->image_mime_type = $file->getMimeType();
            $slide->image_size = $file->getSize();
            $slide->image_content = null;
        }

        $slide->save();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $slide], 201);
    }

    public function show(HeroSlide $heroSlide)
    {
        return response()->json(['success' => true, 'data' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'is_fixed' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->has('title')) {
            $heroSlide->title = $validated['title'];
        }
        if ($request->has('subtitle') || $request->has('description')) {
            $heroSlide->subtitle = $validated['subtitle'] ?? ($validated['description'] ?? $heroSlide->subtitle);
        }
        if ($request->has('button_text')) {
            $heroSlide->button_text = $validated['button_text'];
        }
        if ($request->has('button_link')) {
            $heroSlide->button_link = $validated['button_link'];
        }
        if ($request->has('sort_order')) {
            $heroSlide->sort_order = $validated['sort_order'];
        }
        if ($request->has('is_active')) {
            $heroSlide->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }
        if ($request->has('is_fixed')) {
            $heroSlide->is_fixed = filter_var($request->input('is_fixed'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('image')) {
            ProjectUploads::deleteAny($heroSlide->image_name);
            $file = $request->file('image');
            $heroSlide->image_name = $this->storeHomeBannerImage($file);
            $heroSlide->image_mime_type = $file->getMimeType();
            $heroSlide->image_size = $file->getSize();
            $heroSlide->image_content = null;
        }

        $heroSlide->save();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $heroSlide]);
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->is_fixed) {
            return response()->json([
                'success' => false,
                'message' => 'Default homepage banners cannot be deleted.',
            ], 422);
        }

        ProjectUploads::deleteAny($heroSlide->image_name);
        $heroSlide->delete();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'message' => 'Slide deleted.']);
    }

    public function serveImage($id)
    {
        $slide = HeroSlide::findOrFail($id);

        $content = ProjectUploads::read($slide->image_name);

        if ($content === null && $slide->image_content) {
            $content = $slide->image_content;
        }

        if ($content === null) {
            abort(404);
        }

        return response($content)
            ->header('Content-Type', $slide->image_mime_type ?? 'image/jpeg')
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
}
