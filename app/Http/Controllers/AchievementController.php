<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        return response()->json(
            Achievement::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    public function all()
    {
        return response()->json([
            'data' => Achievement::orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'value' => 'required|string',
            'participant_name' => 'nullable|string',
            'participant_avatar' => 'nullable|string',
            'participant_role' => 'nullable|string',
            'date' => 'nullable|date',
            'category' => 'nullable|string',
            'document_name' => 'nullable|string',
            'document_url' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $achievement = Achievement::create($validated);

        return response()->json(['data' => $achievement], 201);
    }

    public function show(Achievement $achievement)
    {
        return response()->json(['data' => $achievement]);
    }

    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string',
            'value' => 'sometimes|required|string',
            'participant_name' => 'nullable|string',
            'participant_avatar' => 'nullable|string',
            'participant_role' => 'nullable|string',
            'date' => 'nullable|date',
            'category' => 'nullable|string',
            'document_name' => 'nullable|string',
            'document_url' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $achievement->update($validated);

        return response()->json(['data' => $achievement]);
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();

        return response()->json(null, 204);
    }
}
