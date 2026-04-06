<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlacementRequest;
use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Requests\UpdatePlacementRequest;
use App\Models\Placement;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlacementController extends Controller
{
    use InteractsWithPublicApiCache;

    public function index(Request $request): JsonResponse
    {
        return $this->publicCachedJson('placements.index', function (): array {
            $placements = Placement::query()
                ->where('is_active', true)
                ->orderBy('year', 'desc')
                ->orderBy('package_lpa', 'desc')
                ->get();

            return [
                'success' => true,
                'data' => $placements,
            ];
        }, $request);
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
        $this->bustPublicApiCache();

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
        $this->bustPublicApiCache();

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
        $this->bustPublicApiCache();

        return response()->json([
            'success' => true,
            'message' => 'Placement deleted.',
        ]);
    }
}
