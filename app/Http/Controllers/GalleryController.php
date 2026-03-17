<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query();

        if ($request->has('active') && $request->boolean('active')) {
            $query->where('is_active', true);
        }

        $galleries = $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $galleries
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240', // 10MB limit
        ]);

        $gallery = new Gallery();
        $gallery->title = $validated['title'] ?? null;
        $gallery->subtitle = $validated['subtitle'] ?? null;
        $gallery->sort_order = $validated['sort_order'] ?? 0;
        $gallery->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $gallery->image_name = $file->getClientOriginalName();
            $gallery->image_mime_type = $file->getMimeType();
            $gallery->image_size = $file->getSize();
            $gallery->image_content = file_get_contents($file->getRealPath());
        }

        $gallery->save();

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

        if ($request->has('title')) $gallery->title = $validated['title'];
        if ($request->has('subtitle')) $gallery->subtitle = $validated['subtitle'];
        if ($request->has('sort_order')) $gallery->sort_order = $validated['sort_order'];
        
        if ($request->has('is_active')) {
            $gallery->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $gallery->image_name = $file->getClientOriginalName();
            $gallery->image_mime_type = $file->getMimeType();
            $gallery->image_size = $file->getSize();
            $gallery->image_content = file_get_contents($file->getRealPath());
        }

        $gallery->save();

        return response()->json(['success' => true, 'data' => $gallery]);
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return response()->json(['success' => true, 'message' => 'Gallery deleted.']);
    }

    public function serveImage($id)
    {
        $gallery = Gallery::findOrFail($id);

        if (!$gallery->image_content) {
            abort(404);
        }

        return response($gallery->image_content)
            ->header('Content-Type', $gallery->image_mime_type)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
