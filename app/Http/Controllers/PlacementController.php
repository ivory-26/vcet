<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlacementRequest;
use App\Http\Requests\UpdatePlacementRequest;
use App\Models\Placement;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;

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

        return response()->json($placements);
    }

    public function store(StorePlacementRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            $validated['logo'] = ProjectUploads::store($request->file('logo'));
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

    public function update(UpdatePlacementRequest $request, Placement $placement): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            ProjectUploads::deleteAny($placement->getRawOriginal('logo'));
            $validated['logo'] = ProjectUploads::store($request->file('logo'));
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
        ProjectUploads::deleteAny($placement->getRawOriginal('logo'));
        $placement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Placement deleted.',
        ]);
    }
}
