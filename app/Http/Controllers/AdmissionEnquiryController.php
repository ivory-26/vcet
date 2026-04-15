<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionEnquiryRequest;
use App\Models\AdmissionEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdmissionEnquiryController extends Controller
{
    /**
     * Store a new admission enquiry submitted from the website form.
     */
    public function store(StoreAdmissionEnquiryRequest $request): JsonResponse
    {
        $validated = collect($request->validated())
            ->except(['website', 'form_started_at'])
            ->all();

        $enquiry = AdmissionEnquiry::create([
            ...$validated,
            'phone' => '+91'.$request->input('phone'),
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Enquiry submitted successfully.',
            'id' => $enquiry->id,
        ], 201);
    }

    /**
     * List all admission enquiries, newest first.
     * TODO: protect with admin auth middleware before going live.
     */
    public function index(Request $request): JsonResponse
    {
        $query = AdmissionEnquiry::query()->latest();

        if ($request->string('segment')->toString() === 'mms') {
            $query->where(function ($builder): void {
                $builder
                    ->where('source', 'mms-home-popup')
                    ->orWhere('department', 'Master of Management Studies (MBA)')
                    ->orWhere('course', 'MBA');
            });
        }

        $enquiries = $query
            ->paginate(25)
            ->appends($request->query());

        return response()->json($enquiries);
    }

    /**
     * Update read/unread status for an enquiry from admin panel.
     */
    public function updateReadStatus(Request $request, AdmissionEnquiry $admissionEnquiry): JsonResponse
    {
        $data = $request->validate([
            'is_read' => ['required', 'boolean'],
        ]);

        $admissionEnquiry->update([
            'is_read' => (bool) $data['is_read'],
        ]);

        return response()->json([
            'message' => 'Enquiry status updated successfully.',
            'data' => $admissionEnquiry->fresh(),
        ]);
    }

    /**
     * Delete an enquiry from admin panel.
     */
    public function destroy(AdmissionEnquiry $admissionEnquiry): JsonResponse
    {
        $admissionEnquiry->delete();

        return response()->json([
            'message' => 'Enquiry deleted successfully.',
        ]);
    }
}
