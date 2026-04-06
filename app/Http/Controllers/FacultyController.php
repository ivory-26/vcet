<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacultyController extends Controller
{
    use HasPagination;

    /**
     * Normalize outgoing faculty payload with backward-compatible flat fields.
     *
     * @return array<string, mixed>
     */
    private function presentFaculty(Faculty $faculty): array
    {
        $data = $faculty->toArray();
        $basicInfo = is_array($faculty->basicInfo) ? $faculty->basicInfo : [];

        $data['name'] = $data['name'] ?? ($basicInfo['fullName'] ?? null);
        $data['department'] = $data['department'] ?? ($basicInfo['department'] ?? null);
        $data['designation'] = $data['designation'] ?? ($basicInfo['designation'] ?? null);
        if (array_key_exists('isActive', $basicInfo)) {
            $data['is_active'] = (bool) $basicInfo['isActive'];
        } else {
            $data['is_active'] = (bool) ($faculty->is_active ?? true);
        }

        return $data;
    }

    /**
     * Decode JSON strings from FormData if present.
     */
    private function decodeJsonFields(Request $request): void
    {
        $fields = [
            'basicInfo', 'qualifications', 'experience', 'academic',
            'publications', 'rolesAndAwards', 'onlineLinks', 'memberships',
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
     * Backward-compatible payload normalizer for legacy flat faculty fields.
     */
    private function normalizeLegacyPayload(Request $request): void
    {
        $data = $request->all();

        $basicInfo = is_array($data['basicInfo'] ?? null) ? $data['basicInfo'] : [];
        if (! empty($data['name']) && empty($basicInfo['fullName'])) {
            $basicInfo['fullName'] = (string) $data['name'];
        }
        if (! empty($data['department']) && empty($basicInfo['department'])) {
            $basicInfo['department'] = (string) $data['department'];
        }
        if (! empty($data['designation']) && empty($basicInfo['designation'])) {
            $basicInfo['designation'] = (string) $data['designation'];
        }
        if (array_key_exists('is_active', $data)) {
            $basicInfo['isActive'] = (bool) $data['is_active'];
        }
        if ($basicInfo !== []) {
            $data['basicInfo'] = $basicInfo;
        }

        if (! isset($data['onlineLinks']) && isset($data['onlinePresence']) && is_array($data['onlinePresence'])) {
            $data['onlineLinks'] = $data['onlinePresence'];
        }

        $rolesAndAwards = is_array($data['rolesAndAwards'] ?? null) ? $data['rolesAndAwards'] : [];
        if (! empty($data['roles']) && empty($rolesAndAwards['roles'])) {
            $rolesAndAwards['roles'] = $data['roles'];
        }
        if (! empty($data['awards']) && empty($rolesAndAwards['awards'])) {
            $rolesAndAwards['awards'] = $data['awards'];
        }
        if ($rolesAndAwards !== []) {
            $data['rolesAndAwards'] = $rolesAndAwards;
        }

        if (! isset($data['qualifications']) && (! empty($data['qualification']) || ! empty($data['specialization']))) {
            $data['qualifications'] = [
                'qualification' => (string) ($data['qualification'] ?? ''),
                'specialization' => (string) ($data['specialization'] ?? ''),
            ];
        }

        if (! isset($data['experience']) && (isset($data['teachingExperience']) || isset($data['industryExperience']))) {
            $data['experience'] = [
                'teachingExperience' => (int) ($data['teachingExperience'] ?? 0),
                'industryExperience' => (int) ($data['industryExperience'] ?? 0),
            ];
        }

        if (! isset($data['academic']) && (! empty($data['pgProjects']) || ! empty($data['researchDomain']) || ! empty($data['consultancyProjects']))) {
            $data['academic'] = [
                'pgProjects' => (string) ($data['pgProjects'] ?? ''),
                'researchDomain' => (string) ($data['researchDomain'] ?? ''),
                'consultancyProjects' => (string) ($data['consultancyProjects'] ?? ''),
            ];
        }

        if (isset($data['memberships']) && is_string($data['memberships'])) {
            $data['memberships'] = ['details' => $data['memberships']];
        }

        $request->replace($data);
    }

    /**
     * Public — list active faculty with pagination.
     */
    public function index(): JsonResponse
    {
        $query = Faculty::query()
            ->where(function ($query) {
                $query->where('is_active', true)
                    ->orWhere('basicInfo->isActive', true);
            });

        $result = $this->paginateQuery($query);

        if (is_array($result)) {
            $data = collect($result)->map(fn (Faculty $item) => $this->presentFaculty($item))->values();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        }

        // Paginated response - transform items
        $transformedItems = collect($result->items())->map(fn (Faculty $item) => $this->presentFaculty($item))->values();

        return response()->json([
            'success' => true,
            'data' => $transformedItems,
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
        ]);
    }

    /**
     * Admin — list ALL faculty (active + inactive) with pagination.
     */
    public function all(): JsonResponse
    {
        $query = Faculty::query()->orderBy('created_at', 'desc');
        $result = $this->paginateQuery($query);

        if (is_array($result)) {
            $data = collect($result)->map(fn (Faculty $item) => $this->presentFaculty($item))->values();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        }

        $transformedItems = collect($result->items())->map(fn (Faculty $item) => $this->presentFaculty($item))->values();

        return response()->json([
            'success' => true,
            'data' => $transformedItems,
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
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
            'data' => $this->presentFaculty($faculty),
        ]);
    }

    /**
     * Admin — create a faculty member.
     */
    public function store(Request $request): JsonResponse
    {
        $this->decodeJsonFields($request);
        $this->normalizeLegacyPayload($request);

        $validated = $request->validate([
            'basicInfo' => ['required', 'array'],
            'qualifications' => ['nullable', 'array'],
            'experience' => ['nullable', 'array'],
            'academic' => ['nullable', 'array'],
            'publications' => ['nullable', 'array'],
            'rolesAndAwards' => ['nullable', 'array'],
            'onlineLinks' => ['nullable', 'array'],
            'memberships' => ['nullable', 'array'],
            'profileImage' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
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
            'data' => $this->presentFaculty($faculty),
            'message' => 'Faculty member created successfully.',
        ], 201);
    }

    /**
     * Admin — update a faculty member.
     */
    public function update(Request $request, Faculty $faculty): JsonResponse
    {
        $this->decodeJsonFields($request);
        $this->normalizeLegacyPayload($request);

        $validated = $request->validate([
            'basicInfo' => ['nullable', 'array'],
            'qualifications' => ['nullable', 'array'],
            'experience' => ['nullable', 'array'],
            'academic' => ['nullable', 'array'],
            'publications' => ['nullable', 'array'],
            'rolesAndAwards' => ['nullable', 'array'],
            'onlineLinks' => ['nullable', 'array'],
            'memberships' => ['nullable', 'array'],
            'profileImage' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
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
            'data' => $this->presentFaculty($faculty->fresh()),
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
