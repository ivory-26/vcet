<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'type' => ['nullable', 'string', 'in:general,info,warning,urgent'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'link_label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'pdf' => ['nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
            'remove_pdf' => ['nullable', 'boolean'],
            'deactivates_at' => ['nullable', 'date', 'after:now'],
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
