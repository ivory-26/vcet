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
            'body' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'type' => ['sometimes', 'nullable', 'string', 'in:general,info,warning,urgent'],
            'link_url' => ['sometimes', 'nullable', 'url', 'max:500'],
            'link_label' => ['sometimes', 'nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'nullable', 'boolean'],
            'pdf' => ['sometimes', 'nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
            'remove_pdf' => ['sometimes', 'nullable', 'boolean'],
            'deactivates_at' => ['sometimes', 'nullable', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Type must be one of: general, info, warning, urgent.',
            'link_url.url' => 'Please provide a valid URL.',
            'pdf.mimetypes' => 'Only PDF files are allowed.',
            'pdf.mimes' => 'Only PDF files are allowed.',
            'pdf.max' => 'PDF uploads must be 10 MB or smaller.',
            'deactivates_at.after' => 'The deactivation date must be in the future.',
        ];
    }
}
