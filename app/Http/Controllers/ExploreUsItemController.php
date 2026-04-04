<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExploreUsItem;

class ExploreUsItemController extends Controller
{
    public function index()
    {
        return response()->json(ExploreUsItem::orderBy('id')->get());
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
