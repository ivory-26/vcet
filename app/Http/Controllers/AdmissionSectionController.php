<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionSectionRequest;
use App\Http\Requests\UpdateAdmissionSectionRequest;
use App\Models\AdmissionSection;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;

class AdmissionSectionController extends Controller
{
    public function index(): JsonResponse
    {
        $sections = AdmissionSection::query()
            ->where('is_active', true)
            ->with(['items' => function ($query): void {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($sections);
    }

    public function all(): JsonResponse
    {
        $sections = AdmissionSection::query()
            ->with(['items' => function ($query): void {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($sections);
    }

    public function store(StoreAdmissionSectionRequest $request): JsonResponse
    {
        $section = AdmissionSection::create($request->validated());

        return response()->json([
            'message' => 'Admission section created successfully.',
            'section' => $section->fresh('items'),
        ], 201);
    }

    public function show(AdmissionSection $admissionSection): JsonResponse
    {
        abort_unless($admissionSection->is_active, 404);

        $admissionSection->load([
            'items' => function ($query): void {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
        ]);

        return response()->json($admissionSection);
    }

    public function update(UpdateAdmissionSectionRequest $request, AdmissionSection $admissionSection): JsonResponse
    {
        $admissionSection->update($request->validated());

        return response()->json([
            'message' => 'Admission section updated successfully.',
            'section' => $admissionSection->fresh('items'),
        ]);
    }

    public function destroy(AdmissionSection $admissionSection): JsonResponse
    {
        $admissionSection->load('items');

        foreach ($admissionSection->items as $item) {
            ProjectUploads::deleteAny($item->image_name);
            ProjectUploads::deleteAny($item->pdf_name);
        }

        $admissionSection->delete();

        return response()->json([
            'message' => 'Admission section deleted.',
        ]);
    }
}
