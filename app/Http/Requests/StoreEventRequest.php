<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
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
            'external_link' => 'nullable|url|max:2048',
            'external_link_label' => 'nullable|string|max:255',
        ];
    }
}
