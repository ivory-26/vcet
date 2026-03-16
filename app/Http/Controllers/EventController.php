<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $events = Event::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('status', '!=', 'Cancelled')
                    ->orWhereNull('status');
            })
            ->orderBy('date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    public function all(): JsonResponse
    {
        $events = Event::query()
            ->orderBy('date', 'desc')
            ->paginate(25);

        return response()->json([
            'success' => true,
            'data' => $events->items(),
            'meta' => [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'total' => $events->total(),
                'per_page' => $events->perPage(),
            ],
        ]);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('events/attachments', 'public');
            $validated['attachment'] = '/storage/' . $path;
        }

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Event created successfully.',
        ], 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $event,
        ]);
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'sometimes|date',
            'time' => 'nullable|string|max:255',
            'venue' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|in:Upcoming,Completed,Cancelled',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'expiry_date' => 'nullable|date',
            'expiry_time' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'attachment' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image && str_starts_with($event->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $event->image));
            }
            $path = $request->file('image')->store('events', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        if ($request->hasFile('attachment')) {
            if ($event->attachment && str_starts_with($event->attachment, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $event->attachment));
            }
            $path = $request->file('attachment')->store('events/attachments', 'public');
            $validated['attachment'] = '/storage/' . $path;
        }

        $event->update($validated);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Event updated successfully.',
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        if ($event->image && str_starts_with($event->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $event->image));
        }
        if ($event->attachment && str_starts_with($event->attachment, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $event->attachment));
        }
        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted.',
        ]);
    }
}
