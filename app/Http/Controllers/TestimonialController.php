<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::query();

        if ($request->has('active')) {
            $query->where('is_active', filter_var($request->active, FILTER_VALIDATE_BOOLEAN));
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $items,
            'message' => 'Testimonials fetched successfully'
        ]);
    }

    public function show($id)
    {
        $item = Testimonial::findOrFail($id);
        
        return response()->json([
            'data' => $item,
            'message' => 'Testimonial fetched successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'text' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:5120',
        ]);

        $testimonial = new Testimonial($validated);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $testimonial->photo_name = $file->getClientOriginalName();
            $testimonial->photo_mime_type = $file->getMimeType();
            $testimonial->photo_size = $file->getSize();
            $testimonial->photo_content = file_get_contents($file->getRealPath());
        }

        $testimonial->save();

        return response()->json([
            'data' => $testimonial,
            'message' => 'Testimonial created successfully'
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'role' => 'nullable|string|max:255',
            'text' => 'sometimes|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:5120',
        ]);

        $testimonial->fill($validated);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $testimonial->photo_name = $file->getClientOriginalName();
            $testimonial->photo_mime_type = $file->getMimeType();
            $testimonial->photo_size = $file->getSize();
            $testimonial->photo_content = file_get_contents($file->getRealPath());
        }

        $testimonial->save();

        return response()->json([
            'data' => $testimonial,
            'message' => 'Testimonial updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return response()->json([
            'message' => 'Testimonial deleted successfully'
        ]);
    }

    public function serveImage($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        if (!$testimonial->photo_content) {
            abort(404, 'Image not found');
        }

        return response($testimonial->photo_content)
            ->header('Content-Type', $testimonial->photo_mime_type)
            ->header('Cache-Control', 'max-age=86400');
    }
}
