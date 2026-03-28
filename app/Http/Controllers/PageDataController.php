<?php

namespace App\Http\Controllers;

use App\Models\PageData;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageDataController extends Controller
{
    /**
     * Get data for a specific page by slug.
     */
    public function getPageData(string $slug): JsonResponse
    {
        $pageData = PageData::where('slug', $slug)->first();

        if (!$pageData) {
            return response()->json([
                'status' => 'success',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data
        ]);
    }

    /**
     * Update data for a specific page by slug and handle file uploads implicitly.
     */
    public function updatePageData(Request $request, string $slug): JsonResponse
    {
        $payload = $request->except(['_token', '_method']);

        // Recursively handle any files in the nested arrays
        $data = $this->processAndStoreFiles($payload, "pages/{$slug}");

        $pageData = PageData::updateOrCreate(
            ['slug' => $slug],
            ['data' => $data]
        );

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data
        ]);
    }

    /**
     * Recursively process arrays to find and upload files.
     */
    private function processAndStoreFiles(array $data, string $folderPath): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFiles($value, $folderPath);
            } elseif ($value instanceof \Illuminate\Http\UploadedFile) {
                // We found a file, store it
                $fileName = Str::uuid() . '.' . $value->getClientOriginalExtension();
                $path = $value->storeAs($folderPath, $fileName, 'public');
                
                // If the key is 'file' (common for our frontend payload), update parent array on return
                // by using an array that we can merge in the array check or directly return if it's flat
                $value = [
                    'url' => '/storage/' . $path,
                    'name' => $value->getClientOriginalName(),
                ];
            }
        }

        // Post-process to flatten local file objects into our AdmissionDocument format
        foreach ($data as $key => &$value) {
            if (is_array($value) && isset($value['file']) && is_array($value['file']) && isset($value['file']['url'])) {
                // It was an uploaded file
                $value['fileUrl'] = $value['file']['url'];
                $value['fileName'] = $value['file']['name'];
                unset($value['file']);
            }
        }

        return $data;
    }
}
