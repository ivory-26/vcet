<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlacementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company' => 'sometimes|string|max:255',
            'package_lpa' => 'sometimes|numeric|min:0',
            'student_count' => 'sometimes|integer|min:0',
            'year' => 'sometimes|integer|min:1900',
            'is_active' => 'sometimes|boolean',
            'logo' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ];
    }
}
