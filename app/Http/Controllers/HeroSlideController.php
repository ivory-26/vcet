<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\HeroSlide;
use App\Support\ProjectUploads;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    use HasPagination;

    public function index(Request $request)
    {
        $query = HeroSlide::query();

        if ($request->has('active') && $request->boolean('active')) {
            $query->where('is_active', true);
        }

        $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
        $result = $this->paginateQuery($query, $request);

        if (is_array($result)) {
            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $result->items(),
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $slide = new HeroSlide;
        $slide->title = $validated['title'] ?? null;
        $slide->subtitle = $validated['subtitle'] ?? null;
        $slide->button_text = $validated['button_text'] ?? null;
        $slide->button_link = $validated['button_link'] ?? null;
        $slide->sort_order = $validated['sort_order'] ?? 0;
        $slide->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $slide->image_name = ProjectUploads::store($file);
            $slide->image_mime_type = $mimeType;
            $slide->image_size = $size;
            $slide->image_content = null;
        }

        $slide->save();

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
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->has('title')) {
            $heroSlide->title = $validated['title'];
        }
        if ($request->has('subtitle')) {
            $heroSlide->subtitle = $validated['subtitle'];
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

        if ($request->hasFile('image')) {
            ProjectUploads::deleteAny($heroSlide->image_name);
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $heroSlide->image_name = ProjectUploads::store($file);
            $heroSlide->image_mime_type = $mimeType;
            $heroSlide->image_size = $size;
            $heroSlide->image_content = null;
        }

        $heroSlide->save();

        return response()->json(['success' => true, 'data' => $heroSlide]);
    }

    public function destroy(HeroSlide $heroSlide)
    {
        ProjectUploads::deleteAny($heroSlide->image_name);
        $heroSlide->delete();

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
            ->header('Content-Type', $slide->image_mime_type)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
