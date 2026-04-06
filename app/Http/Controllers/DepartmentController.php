<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    use HasPagination;

    /**
     * Public — list active departments with pagination.
     */
    public function index(): JsonResponse
    {
        $query = Department::where('is_active', true)->orderBy('name');
        $result = $this->paginateQuery($query);

        return response()->json($this->formatPaginatedResponse($result));
    }

    /**
     * Admin — list ALL departments (active + inactive) with pagination.
     */
    public function all(): JsonResponse
    {
        $query = Department::orderBy('name');
        $result = $this->paginateQuery($query);

        return response()->json($this->formatPaginatedResponse($result));
    }

    /**
     * Admin/Public — get single department by DB id.
     */
    public function show(Department $department): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $department,
        ]);
    }

    /**
     * Public — get single department by URL slug.
     */
    public function showBySlug(string $slug): JsonResponse
    {
        $department = Department::query()
            ->where('slug', $slug)
            ->orWhere('slug', Str::slug($slug))
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $department,
        ]);
    }

    /**
     * Admin — create a department.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:departments,slug', 'regex:/^[a-z0-9-]+$/'],
            'is_active' => ['boolean'],
            'content' => ['nullable', 'array'],
        ]);

        if (isset($validated['content'])) {
            $validated['content'] = $this->processNestedFiles($validated['content']);
        }

        $department = Department::create($validated);

        return response()->json([
            'success' => true,
            'data' => $department,
            'message' => 'Department created successfully.',
        ], 201);
    }

    /**
     * Admin — update a department.
     */
    public function update(Request $request, Department $department): JsonResponse
    {
        \Log::info('Department Update Payload:', [
            'department_id' => $department->id,
            'input' => $request->except('content'),
            'content_keys' => $request->has('content') ? array_keys($request->input('content', [])) : [],
            'content_files' => $request->file('content') ? array_keys($request->file('content', [])) : []
        ]);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes', 'required', 'string', 'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('departments', 'slug')->ignore($department->id),
            ],
            'is_active' => ['boolean'],
            'content' => ['nullable', 'array'],
        ]);

        if (isset($validated['content'])) {
            $validated['content'] = $this->processNestedFiles($validated['content']);
        }

        $department->update($validated);

        return response()->json([
            'success' => true,
            'data' => $department->fresh(),
            'message' => 'Department updated successfully.',
        ]);
    }

    /**
     * Recursively find and store any UploadedFile objects inside the content array.
     */
    private function processNestedFiles($arrayOrFile)
    {
        if ($arrayOrFile instanceof \Illuminate\Http\UploadedFile) {
            // Uses the uploaded file's original name and stores in storage/app/public/departments
            $originalName = $arrayOrFile->getClientOriginalName();
            return $arrayOrFile->storeAs('departments', $originalName, 'public');
        }

        if (is_array($arrayOrFile)) {
            foreach ($arrayOrFile as $key => $value) {
                // Remove empty strings if they were added via JS FormData to preserve empty arrays
                if ($value === '' && is_numeric($key)) {
                    unset($arrayOrFile[$key]);

                    continue;
                }
                $arrayOrFile[$key] = $this->processNestedFiles($value);
            }
            // Re-index array if we unset items
            if (count(array_filter(array_keys($arrayOrFile), 'is_numeric')) === count($arrayOrFile)) {
                $arrayOrFile = array_values($arrayOrFile);
            }
        }

        return $arrayOrFile;
    }

    /**
     * Admin — delete a department.
     */
    public function destroy(Department $department): JsonResponse
    {
        $department->delete();

        return response()->json([
            'success' => true,
            'message' => 'Department deleted.',
        ]);
    }
}
