<?php

namespace App\Http\Controllers;

use App\Models\NewsTicker;
use Illuminate\Http\Request;

class NewsTickerController extends Controller
{
    public function index()
    {
        return response()->json(
            NewsTicker::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    public function all()
    {
        return response()->json([
            'data' => NewsTicker::orderBy('sort_order', 'asc')
                                ->orderBy('created_at', 'desc')
                                ->get()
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

        return response()->json(['data' => $newsTicker]);
    }

    public function destroy(NewsTicker $newsTicker)
    {
        $newsTicker->delete();
        return response()->json(null, 204);
    }
}
