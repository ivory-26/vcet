<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\Testimonial;
use App\Support\ProjectUploads;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request)
    {
        return $this->publicCachedJson('testimonials.index', function () use ($request): array {
            $query = Testimonial::query();

            if ($request->has('active')) {
                $query->where('is_active', filter_var($request->active, FILTER_VALIDATE_BOOLEAN));
            }

            $query->orderBy('created_at', 'desc');
            $result = $this->paginateQuery($query, $request);

            if (is_array($result)) {
                return [
                    'data' => $result,
                    'message' => 'Testimonials fetched successfully',
                ];
            }

            return [
                'data' => $result->items(),
                'message' => 'Testimonials fetched successfully',
                'meta' => [
                    'current_page' => $result->currentPage(),
                    'last_page' => $result->lastPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                ],
            ];
        }, $request);
    }

    public function show($id)
    {
        $item = Testimonial::findOrFail($id);

        return response()->json([
            'data' => $item,
            'message' => 'Testimonial fetched successfully',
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
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $testimonial->photo_name = ProjectUploads::store($file);
            $testimonial->photo_mime_type = $mimeType;
            $testimonial->photo_size = $size;
            $testimonial->photo_content = null;
        }

        $testimonial->save();
        $this->bustPublicApiCache();

        return response()->json([
            'data' => $testimonial,
            'message' => 'Testimonial created successfully',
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
            ProjectUploads::deleteAny($testimonial->photo_name);
            $file = $request->file('photo');
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $testimonial->photo_name = ProjectUploads::store($file);
            $testimonial->photo_mime_type = $mimeType;
            $testimonial->photo_size = $size;
            $testimonial->photo_content = null;
        }

        $testimonial->save();
        $this->bustPublicApiCache();

        return response()->json([
            'data' => $testimonial,
            'message' => 'Testimonial updated successfully',
        ]);
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        ProjectUploads::deleteAny($testimonial->photo_name);
        $testimonial->delete();
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'Testimonial deleted successfully',
        ]);
    }

    public function serveImage($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $content = ProjectUploads::read($testimonial->photo_name);

        if ($content === null && $testimonial->photo_content) {
            $content = $testimonial->photo_content;
        }

        if ($content === null) {
            abort(404, 'Image not found');
        }

        return response($content)
            ->header('Content-Type', $testimonial->photo_mime_type)
            ->header('Cache-Control', 'max-age=86400');
    }
}
