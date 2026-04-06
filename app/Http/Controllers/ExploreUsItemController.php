<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\ExploreUsItem;
use Illuminate\Http\Request;

class ExploreUsItemController extends Controller
{
    use HasPagination;

    public function index()
    {
        $query = ExploreUsItem::orderBy('id');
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

    public function update(Request $request, $id)
    {
        $request->validate([
            'url' => 'nullable|string',
            'title' => 'required|string',
        ]);

        $item = ExploreUsItem::findOrFail($id);
        $item->update($request->only(['url', 'title']));

        return response()->json($item);
    }
}
