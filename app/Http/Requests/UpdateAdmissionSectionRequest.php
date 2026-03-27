<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdmissionSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sectionId = $this->route('admissionSection')?->getKey();

        return [
            'slug' => ['sometimes', 'required', 'string', 'max:100', 'alpha_dash', Rule::unique('admission_sections', 'slug')->ignore($sectionId)],
            'navigation_title' => ['sometimes', 'required', 'string', 'max:120'],
            'title' => ['sometimes', 'required', 'string', 'max:120'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'section_type' => ['sometimes', 'required', 'string', 'in:course_list,document_list,mixed'],
            'has_dropdown' => ['sometimes', 'boolean'],
            'dropdown_key' => ['sometimes', 'nullable', 'string', 'max:100'],
            'content' => ['sometimes', 'nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.alpha_dash' => 'The slug may only contain letters, numbers, dashes, and underscores.',
            'section_type.in' => 'Section type must be course_list, document_list, or mixed.',
        ];
    }
}
