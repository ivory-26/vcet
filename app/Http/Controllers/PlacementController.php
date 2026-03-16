<?php

namespace App\Http\Controllers;

use App\Models\Placement;
use App\Http\Requests\StorePlacementRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlacementController extends Controller
{
    public function index(): JsonResponse
    {
        $placements = Placement::query()
            ->where('is_active', true)
            ->orderBy('year', 'desc')
            ->orderBy('package_lpa', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $placements,
        ]);
    }

    public function all(): JsonResponse
    {
        $placements = Placement::query()
            ->orderBy('year', 'desc')
            ->orderBy('package_lpa', 'desc')
            ->paginate(25);

        return response()->json([
            'success' => true,
            'data' => $placements->items(),
            'meta' => [
                'current_page' => $placements->currentPage(),
                'last_page' => $placements->lastPage(),
                'total' => $placements->total(),
                'per_page' => $placements->perPage(),
            ],
        ]);
    }

    public function store(StorePlacementRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('placements', 'public');
            $validated['logo'] = '/storage/' . $path;
        }

        $placement = Placement::create($validated);

        return response()->json([
            'success' => true,
            'data' => $placement,
            'message' => 'Placement created successfully.',
        ], 201);
    }

    public function show(Placement $placement): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $placement,
        ]);
    }

    public function update(Request $request, Placement $placement): JsonResponse
    {
        $validated = $request->validate([
            'company' => 'sometimes|string|max:255',
            'package_lpa' => 'sometimes|numeric|min:0',
            'student_count' => 'sometimes|integer|min:0',
            'year' => 'sometimes|integer|min:1900',
            'is_active' => 'boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($placement->logo && str_starts_with($placement->logo, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $placement->logo));
            }
            $path = $request->file('logo')->store('placements', 'public');
            $validated['logo'] = '/storage/' . $path;
        }

        $placement->update($validated);

        return response()->json([
            'success' => true,
            'data' => $placement,
            'message' => 'Placement updated successfully.',
        ]);
    }

    public function destroy(Placement $placement): JsonResponse
    {
        if ($placement->logo && str_starts_with($placement->logo, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $placement->logo));
        }
        $placement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Placement deleted.',
        ]);
    }
}
