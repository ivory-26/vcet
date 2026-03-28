<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdmissionItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $existingType = $this->route('admissionItem')?->item_type;
        $resolvedType = $this->input('item_type', $existingType);

        return [
            'item_type' => ['sometimes', 'required', 'string', 'in:course,document'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'subtitle' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'category' => ['sometimes', 'nullable', 'string', 'max:100'],
            'academic_year' => ['sometimes', 'nullable', 'string', 'max:20'],
            'badge' => ['sometimes', 'nullable', 'string', 'max:50'],
            'tag' => ['sometimes', 'nullable', 'string', 'max:100'],
            'group_key' => ['sometimes', 'nullable', 'string', 'max:100'],
            'group_label' => ['sometimes', 'nullable', 'string', 'max:100'],
            'intake' => [Rule::requiredIf($resolvedType === 'course'), 'sometimes', 'nullable', 'integer', 'min:1', 'max:2000'],
            'metadata' => ['sometimes', 'nullable', 'array'],
            'external_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'pdf' => ['sometimes', 'nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
            'remove_image' => ['sometimes', 'boolean'],
            'remove_pdf' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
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
