<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacultyController extends Controller
{
    /**
     * Decode JSON strings from FormData if present.
     */
    private function decodeJsonFields(Request $request): void
    {
        $fields = [
            'basicInfo', 'qualifications', 'experience', 'academic',
            'publications', 'rolesAndAwards', 'onlineLinks', 'memberships'
        ];

        $data = $request->all();
        foreach ($fields as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = json_decode($data[$field], true);
            }
        }
        $request->merge($data);
    }

    /**
     * Public — list active faculty.
     */
    public function index(): JsonResponse
    {
        // Notice we now rely on the JSON field 'basicInfo->isActive'
        // Alternatively we can use a generated column, or just filter in memory or DB JSON query
        // For simplicity, we filter using JSON path
        $faculty = Faculty::where('basicInfo->isActive', true)->get();

        return response()->json([
            'success' => true,
            'data'    => $faculty,
        ]);
    }

    /**
     * Admin — list ALL faculty (active + inactive).
     */
    public function all(): JsonResponse
    {
        $faculty = Faculty::all();

        return response()->json([
            'success' => true,
            'data'    => $faculty,
        ]);
    }

    /**
     * Admin/Public — single faculty by ID or Slug.
     */
    public function show($identifier): JsonResponse
    {
        $faculty = Faculty::where('id', $identifier)
                          ->orWhere('slug', $identifier)
                          ->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $faculty,
        ]);
    }

    /**
     * Admin — create a faculty member.
     */
    public function store(Request $request): JsonResponse
    {
        $this->decodeJsonFields($request);

        $validated = $request->validate([
            'basicInfo'      => ['required', 'array'],
            'qualifications' => ['nullable', 'array'],
            'experience'     => ['nullable', 'array'],
            'academic'       => ['nullable', 'array'],
            'publications'   => ['nullable', 'array'],
            'rolesAndAwards' => ['nullable', 'array'],
            'onlineLinks'    => ['nullable', 'array'],
            'memberships'    => ['nullable', 'array'],
            'profileImage'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        if ($request->hasFile('profileImage')) {
            $file = $request->file('profileImage');
            $validated['profile_image'] = $file->storeAs('faculty_images', $file->getClientOriginalName(), 'public');
        }
        
        // Remove 'profileImage' from validated array because it maps to 'profile_image' DB column
        unset($validated['profileImage']);

        $faculty = Faculty::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $faculty,
            'message' => 'Faculty member created successfully.',
        ], 201);
    }

    /**
     * Admin — update a faculty member.
     */
    public function update(Request $request, Faculty $faculty): JsonResponse
    {
        $this->decodeJsonFields($request);

        $validated = $request->validate([
            'basicInfo'      => ['required', 'array'],
            'qualifications' => ['nullable', 'array'],
            'experience'     => ['nullable', 'array'],
            'academic'       => ['nullable', 'array'],
            'publications'   => ['nullable', 'array'],
            'rolesAndAwards' => ['nullable', 'array'],
            'onlineLinks'    => ['nullable', 'array'],
            'memberships'    => ['nullable', 'array'],
            'profileImage'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        if ($request->hasFile('profileImage')) {
            // Delete old image if it exists
            if ($faculty->profile_image) {
                Storage::disk('public')->delete($faculty->profile_image);
            }
            $file = $request->file('profileImage');
            $validated['profile_image'] = $file->storeAs('faculty_images', $file->getClientOriginalName(), 'public');
        }

        unset($validated['profileImage']);

        $faculty->update($validated);

        return response()->json([
            'success' => true,
            'data'    => $faculty->fresh(),
            'message' => 'Faculty member updated successfully.',
        ]);
    }

    /**
     * Admin — delete a faculty member.
     */
    public function destroy(Faculty $faculty): JsonResponse
    {
        if ($faculty->profile_image) {
            Storage::disk('public')->delete($faculty->profile_image);
        }
        
        $faculty->delete();

        return response()->json([
            'success' => true,
            'message' => 'Faculty member deleted.',
        ]);
    }
}
