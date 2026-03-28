<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdmissionItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_type' => ['required', 'string', 'in:course,document'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'badge' => ['nullable', 'string', 'max:50'],
            'tag' => ['nullable', 'string', 'max:100'],
            'group_key' => ['nullable', 'string', 'max:100'],
            'group_label' => ['nullable', 'string', 'max:100'],
            'intake' => [Rule::requiredIf($this->input('item_type') === 'course'), 'nullable', 'integer', 'min:1', 'max:2000'],
            'metadata' => ['nullable', 'array'],
            'external_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'pdf' => ['nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_pdf' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_type.in' => 'Item type must be course or document.',
            'intake.required' => 'Intake is required for course items.',
            'external_url.url' => 'Please provide a valid external URL.',
            'pdf.mimes' => 'Only PDF files are allowed.',
            'pdf.mimetypes' => 'Only PDF files are allowed.',
            'image.image' => 'The image upload must be a valid image.',
        ];
    }
}
