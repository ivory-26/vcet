<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\Gallery;
use App\Support\ProjectUploads;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request)
    {
        return $this->publicCachedJson('galleries.index', function () use ($request): array {
            $query = Gallery::query();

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
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $gallery = new Gallery;
        $gallery->title = $validated['title'] ?? null;
        $gallery->subtitle = $validated['subtitle'] ?? null;
        $gallery->sort_order = $validated['sort_order'] ?? 0;
        $gallery->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $gallery->image_name = ProjectUploads::store($file);
            $gallery->image_mime_type = $mimeType;
            $gallery->image_size = $size;
            $gallery->image_content = null;
        }

        $gallery->save();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $gallery], 201);
    }

    public function show(Gallery $gallery)
    {
        return response()->json(['success' => true, 'data' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->has('title')) {
            $gallery->title = $validated['title'];
        }
        if ($request->has('subtitle')) {
            $gallery->subtitle = $validated['subtitle'];
        }
        if ($request->has('sort_order')) {
            $gallery->sort_order = $validated['sort_order'];
        }
        if ($request->has('is_active')) {
            $gallery->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('image')) {
            ProjectUploads::deleteAny($gallery->image_name);
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $gallery->image_name = ProjectUploads::store($file);
            $gallery->image_mime_type = $mimeType;
            $gallery->image_size = $size;
            $gallery->image_content = null;
        }

        $gallery->save();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'data' => $gallery]);
    }

    public function destroy(Gallery $gallery)
    {
        ProjectUploads::deleteAny($gallery->image_name);
        $gallery->delete();
        $this->bustPublicApiCache();

        return response()->json(['success' => true, 'message' => 'Gallery deleted.']);
    }

    public function serveImage($id)
    {
        $gallery = Gallery::findOrFail($id);

        $content = ProjectUploads::read($gallery->image_name);

        if ($content === null && $gallery->image_content) {
            $content = $gallery->image_content;
        }

        if ($content === null) {
            abort(404);
        }

        return response($content)
            ->header('Content-Type', $gallery->image_mime_type)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
