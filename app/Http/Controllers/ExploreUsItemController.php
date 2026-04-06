<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\ExploreUsItem;
use Illuminate\Http\Request;

class ExploreUsItemController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request)
    {
        return $this->publicCachedJson('explore-us.index', function () use ($request): array {
            $query = ExploreUsItem::orderBy('id');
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

    public function update(Request $request, $id)
    {
        $request->validate([
            'url' => 'nullable|string',
            'title' => 'required|string',
        ]);

        $item = ExploreUsItem::findOrFail($id);
        $item->update($request->only(['url', 'title']));
        $this->bustPublicApiCache();

        return response()->json($item);
    }
}
