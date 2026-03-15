<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'body' => ['sometimes', 'required', 'string', 'max:5000'],
            'type' => ['sometimes', 'nullable', 'string', 'in:general,info,warning,urgent'],
            'link_url' => ['sometimes', 'nullable', 'url', 'max:500'],
            'link_label' => ['sometimes', 'nullable', 'string', 'max:100'],
            'deactivates_at' => ['sometimes', 'nullable', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Type must be one of: general, info, warning, urgent.',
            'link_url.url' => 'Please provide a valid URL.',
            'deactivates_at.after' => 'The deactivation date must be in the future.',
        ];
    }
}
