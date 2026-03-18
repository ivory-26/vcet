<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HeroSlideController extends Controller
{
    public function index(Request $request)
    {
        $query = HeroSlide::query();
        
        if ($request->has('active') && $request->boolean('active')) {
            $query->where('is_active', true);
        }
        
        $slides = $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $slides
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
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240', // 10MB approx
        ]);

        $slide = new HeroSlide();
        $slide->title = $validated['title'] ?? null;
        $slide->subtitle = $validated['subtitle'] ?? null;
        $slide->button_text = $validated['button_text'] ?? null;
        $slide->button_link = $validated['button_link'] ?? null;
        $slide->sort_order = $validated['sort_order'] ?? 0;
        // is_active parameter could be passed as a string 'true' / 'false' natively by FormData if boolean not checked
        $slide->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $slide->image_name = $file->getClientOriginalName();
            $slide->image_mime_type = $file->getMimeType();
            $slide->image_size = $file->getSize();
            $slide->image_content = file_get_contents($file->getRealPath());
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

        if ($request->has('title')) $heroSlide->title = $validated['title'];
        if ($request->has('subtitle')) $heroSlide->subtitle = $validated['subtitle'];
        if ($request->has('button_text')) $heroSlide->button_text = $validated['button_text'];
        if ($request->has('button_link')) $heroSlide->button_link = $validated['button_link'];
        if ($request->has('sort_order')) $heroSlide->sort_order = $validated['sort_order'];
        if ($request->has('is_active')) {
            $heroSlide->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $heroSlide->image_name = $file->getClientOriginalName();
            $heroSlide->image_mime_type = $file->getMimeType();
            $heroSlide->image_size = $file->getSize();
            $heroSlide->image_content = file_get_contents($file->getRealPath());
        }

        $heroSlide->save();

        return response()->json(['success' => true, 'data' => $heroSlide]);
    }

    public function destroy(HeroSlide $heroSlide)
    {
        $heroSlide->delete();
        return response()->json(['success' => true, 'message' => 'Slide deleted.']);
    }

    public function serveImage($id)
    {
        $slide = HeroSlide::findOrFail($id);

        if (!$slide->image_content) {
            abort(404);
        }

        return response($slide->image_content)
            ->header('Content-Type', $slide->image_mime_type)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
