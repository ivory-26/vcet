<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    use HasPagination;

    public function index()
    {
        $query = Achievement::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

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

    public function all()
    {
        $query = Achievement::orderBy('created_at', 'desc');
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
            'title'             => 'required|string',
            'value'             => 'required|string',
            'participant_name'  => 'nullable|string',
            'participant_avatar'=> 'nullable|string',
            'participant_role'  => 'nullable|string',
            'date'              => 'nullable|date',
            'category'          => 'nullable|string',
            'document_name'     => 'nullable|string',
            'document_url'      => 'nullable|string',
            'description'       => 'nullable|string',
            'icon'              => 'nullable|string',
            'image_url'         => 'nullable|string',
            'sort_order'        => 'integer',
            'is_active'         => 'boolean',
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
            'title'             => 'sometimes|required|string',
            'value'             => 'sometimes|required|string',
            'participant_name'  => 'nullable|string',
            'participant_avatar'=> 'nullable|string',
            'participant_role'  => 'nullable|string',
            'date'              => 'nullable|date',
            'category'          => 'nullable|string',
            'document_name'     => 'nullable|string',
            'document_url'      => 'nullable|string',
            'description'       => 'nullable|string',
            'icon'              => 'nullable|string',
            'image_url'         => 'nullable|string',
            'sort_order'        => 'integer',
            'is_active'         => 'boolean',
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
