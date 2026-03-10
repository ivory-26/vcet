<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionEnquiryRequest;
use App\Models\AdmissionEnquiry;
use Illuminate\Http\JsonResponse;

class AdmissionEnquiryController extends Controller
{
    /**
     * Store a new admission enquiry submitted from the website form.
     */
    public function store(StoreAdmissionEnquiryRequest $request): JsonResponse
    {
        $enquiry = AdmissionEnquiry::create([
            ...$request->validated(),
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
    public function index(): JsonResponse
    {
        $enquiries = AdmissionEnquiry::query()
            ->latest()
            ->paginate(25);

        return response()->json($enquiries);
    }
}
