<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\PlacementYearStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlacementYearStatController extends Controller
{
    use HasPagination;

    /**
     * Public endpoint — returns all stats ordered for the homepage bar chart.
     */
    public function index(): JsonResponse
    {
        $query = PlacementYearStat::orderBy('sort_order')->orderBy('id');
        $result = $this->paginateQuery($query);

        if (is_array($result)) {
            return response()->json($result);
        }

        return response()->json([
            'data' => $result->items(),
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
        ]);
    }

    /**
     * Admin — create a new year stat.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'string', 'max:20', 'unique:placement_year_stats,year'],
            'count' => ['required', 'integer', 'min:0'],
            'is_covid' => ['sometimes', 'boolean'],
            'is_ongoing' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $stat = PlacementYearStat::create([
            'year' => $validated['year'],
            'count' => $validated['count'],
            'is_covid' => (bool) ($validated['is_covid'] ?? false),
            'is_ongoing' => (bool) ($validated['is_ongoing'] ?? false),
            'sort_order' => $validated['sort_order'] ?? (PlacementYearStat::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json(['message' => 'Stat created.', 'stat' => $stat], 201);
    }

    /**
     * Admin — update an existing year stat.
     */
    public function update(Request $request, PlacementYearStat $placementYearStat): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['sometimes', 'string', 'max:20', 'unique:placement_year_stats,year,'.$placementYearStat->id],
            'count' => ['sometimes', 'integer', 'min:0'],
            'is_covid' => ['sometimes', 'boolean'],
            'is_ongoing' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $placementYearStat->update($validated);

        return response()->json(['message' => 'Stat updated.', 'stat' => $placementYearStat->fresh()]);
    }

    /**
     * Admin — delete a year stat.
     */
    public function destroy(PlacementYearStat $placementYearStat): JsonResponse
    {
        $placementYearStat->delete();

        return response()->json(['message' => 'Stat deleted.']);
    }
}
