<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    /**
     * Public endpoint — returns active, non-expired notices for the frontend.
     */
    public function index(): JsonResponse
    {
        $notices = Notice::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('deactivates_at')
                    ->orWhere('deactivates_at', '>', now());
            })
            ->latest()
            ->get();

        return response()->json($notices);
    }

    /**
     * Admin endpoint — returns all notices (including inactive/deleted) paginated.
     */
    public function all(): JsonResponse
    {
        $notices = Notice::withTrashed()
            ->with('author:id,name,email')
            ->latest()
            ->paginate(25);

        return response()->json($notices);
    }

    /**
     * Store a new notice.
     */
    public function store(StoreNoticeRequest $request): JsonResponse
    {
        $userId = (int) $request->user()->getAuthIdentifier();

        $notice = Notice::create([
            ...$request->validated(),
            'type' => $request->input('type', 'general'),
            'added_by' => $userId,
        ]);

        $notice->refresh()->load('author:id,name,email');

        return response()->json([
            'message' => 'Notice created successfully.',
            'notice' => $notice,
        ], 201);
    }

    /**
     * Update notice content / metadata.
     */
    public function update(UpdateNoticeRequest $request, Notice $notice): JsonResponse
    {
        $notice->update($request->validated());

        return response()->json([
            'message' => 'Notice updated successfully.',
            'notice' => $notice->fresh('author:id,name,email'),
        ]);
    }

    /**
     * Activate a notice.
     */
    public function activate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => true]);

        return response()->json(['message' => 'Notice activated.', 'notice' => $notice]);
    }

    /**
     * Deactivate a notice.
     */
    public function deactivate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => false]);

        return response()->json(['message' => 'Notice deactivated.', 'notice' => $notice]);
    }

    /**
     * Set (or clear) a scheduled deactivation date/time.
     */
    public function setDeactivatesAt(Request $request, Notice $notice): JsonResponse
    {
        $request->validate([
            'deactivates_at' => ['nullable', 'date', 'after:now'],
        ]);

        $notice->update(['deactivates_at' => $request->input('deactivates_at')]);

        return response()->json([
            'message' => 'Deactivation schedule updated.',
            'deactivates_at' => $notice->deactivates_at,
        ]);
    }

    /**
     * Soft-delete a notice.
     */
    public function destroy(Notice $notice): JsonResponse
    {
        $notice->delete();

        return response()->json(['message' => 'Notice deleted.']);
    }

    /**
     * Restore a soft-deleted notice.
     */
    public function restore(int $id): JsonResponse
    {
        $notice = Notice::withTrashed()->findOrFail($id);
        $notice->restore();

        return response()->json(['message' => 'Notice restored.', 'notice' => $notice]);
    }
}
