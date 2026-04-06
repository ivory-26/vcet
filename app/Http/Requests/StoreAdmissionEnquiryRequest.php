<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAdmissionEnquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'department' => ['required', 'string', 'in:Computer Engineering,Information Technology,Electronics & Telecom,Electronics & Telecommunication Engineering,Mechanical Engineering,Civil Engineering,AI & Data Science,Artificial Intelligence & Data Science,Computer Science & DS,Computer Science & Engineering (Data Science),Master of Management Studies (MBA)'],
            'course' => ['required', 'string', 'in:B.E.,M.E.,MBA,MCA'],
            'specialization' => ['nullable', 'string', 'in:General,Cyber Security,Data Science,VLSI,Structural'],
            'consent' => ['required', 'accepted'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid 10-digit mobile number.',
            'consent.accepted' => 'You must consent to be contacted.',
            'department.in' => 'Please select a valid department.',
            'course.in' => 'Please select a valid course.',
            'specialization.in' => 'Please select a valid specialization.',
        ];
    }
}
