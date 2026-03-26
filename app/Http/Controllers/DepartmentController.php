<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Public — list active departments.
     */
    public function index(): JsonResponse
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $departments,
        ]);
    }

    /**
     * Admin — list ALL departments (active + inactive).
     */
    public function all(): JsonResponse
    {
        $departments = Department::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data'    => $departments,
        ]);
    }

    /**
     * Admin/Public — get single department by DB id.
     */
    public function show(Department $department): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $department,
        ]);
    }

    /**
     * Public — get single department by URL slug.
     */
    public function showBySlug(string $slug): JsonResponse
    {
        $department = Department::where('slug', $slug)->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $department,
        ]);
    }

    /**
     * Admin — create a department.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'slug'      => ['required', 'string', 'max:255', 'unique:departments,slug', 'regex:/^[a-z0-9-]+$/'],
            'is_active' => ['boolean'],
            'content'   => ['nullable', 'array'],
        ]);

        $department = Department::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $department,
            'message' => 'Department created successfully.',
        ], 201);
    }

    /**
     * Admin — update a department.
     */
    public function update(Request $request, Department $department): JsonResponse
    {
        $validated = $request->validate([
            'name'      => ['sometimes', 'required', 'string', 'max:255'],
            'slug'      => [
                'sometimes', 'required', 'string', 'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('departments', 'slug')->ignore($department->id),
            ],
            'is_active' => ['boolean'],
            'content'   => ['nullable', 'array'],
        ]);

        $department->update($validated);

        return response()->json([
            'success' => true,
            'data'    => $department->fresh(),
            'message' => 'Department updated successfully.',
        ]);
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
