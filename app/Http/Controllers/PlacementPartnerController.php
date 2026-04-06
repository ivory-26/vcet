<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\PlacementPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlacementPartnerController extends Controller
{
    use HasPagination;

    public function index(Request $request)
    {
        $query = PlacementPartner::query();
        if ($request->has('active') && $request->boolean('active')) {
            $query->where('is_active', true);
        }
        $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');

        $result = $this->paginateQuery($query, $request);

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

    public function all()
    {
        $query = PlacementPartner::orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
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
            'name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'logo' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $partner = new PlacementPartner;
        $partner->name = $validated['name'];
        $partner->website = $validated['website'] ?? null;
        $partner->sort_order = $validated['sort_order'] ?? 0;
        $partner->is_active = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : true;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('placement_partners', $fileName, 'public');
            $partner->logo = '/storage/'.$path;
        } else {
            $partner->logo = '';
        }

        $partner->save();

        return response()->json(['data' => $partner], 201);
    }

    public function show(PlacementPartner $placementPartner)
    {
        return response()->json(['data' => $placementPartner]);
    }

    public function update(Request $request, PlacementPartner $placementPartner)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'logo' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->has('name')) {
            $placementPartner->name = $validated['name'];
        }
        if ($request->has('website')) {
            $placementPartner->website = $validated['website'];
        }
        if ($request->has('sort_order')) {
            $placementPartner->sort_order = $validated['sort_order'];
        }
        if ($request->has('is_active')) {
            $placementPartner->is_active = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('logo')) {
            if ($placementPartner->logo && str_starts_with($placementPartner->logo, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $placementPartner->logo));
            }
            $file = $request->file('logo');
            $fileName = Str::uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('placement_partners', $fileName, 'public');
            $placementPartner->logo = '/storage/'.$path;
        }

        $placementPartner->save();

        return response()->json(['data' => $placementPartner]);
    }

    public function destroy(PlacementPartner $placementPartner)
    {
        if ($placementPartner->logo && str_starts_with($placementPartner->logo, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $placementPartner->logo));
        }
        $placementPartner->delete();

        return response()->json(['message' => 'Partner deleted successfully.']);
    }
}
