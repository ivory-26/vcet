<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\NewsTicker;
use Illuminate\Http\Request;

class NewsTickerController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request)
    {
        return $this->publicCachedJson('news-ticker.index', function () use ($request): array {
            $query = NewsTicker::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc');

            $result = $this->paginateQuery($query, $request);

            if (is_array($result)) {
                return $result;
            }

            return [
                'data' => $result->items(),
                'meta' => [
                    'current_page' => $result->currentPage(),
                    'last_page' => $result->lastPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                ],
            ];
        }, $request);
    }

    public function all()
    {
        $query = NewsTicker::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

        $result = $this->paginateQuery($query);

        if (is_array($result)) {
            return response()->json(['data' => $result]);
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'link' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $newsTicker = NewsTicker::create($validated);
        $this->bustPublicApiCache();

        return response()->json(['data' => $newsTicker], 201);
    }

    public function show(NewsTicker $newsTicker) // Needed for react-router binding
    {
        return response()->json(['data' => $newsTicker]);
    }

    public function update(Request $request, NewsTicker $newsTicker)
    {
        $validated = $request->validate([
            'text' => 'sometimes|required|string',
            'link' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $newsTicker->update($validated);
        $this->bustPublicApiCache();

        return response()->json(['data' => $newsTicker]);
    }

    public function destroy(NewsTicker $newsTicker)
    {
        $newsTicker->delete();
        $this->bustPublicApiCache();

        return response()->json(null, 204);
    }
}
