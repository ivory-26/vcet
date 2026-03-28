<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdmissionSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:admission_sections,slug'],
            'navigation_title' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'section_type' => ['required', 'string', 'in:course_list,document_list,mixed'],
            'has_dropdown' => ['nullable', 'boolean'],
            'dropdown_key' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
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
