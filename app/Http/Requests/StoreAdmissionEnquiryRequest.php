<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'message' => ['nullable', 'string', 'max:5000'],
            'source' => ['nullable', 'string', 'in:general,mms-home-popup'],
            'website' => ['nullable', 'string', 'max:0'],
            'form_started_at' => ['nullable', 'integer', 'min:1'],
            'consent' => ['required', 'accepted'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $startedAt = (int) $this->input('form_started_at', 0);

            if ($startedAt <= 0) {
                return;
            }

            $elapsedMs = (int) floor(microtime(true) * 1000) - $startedAt;

            if ($elapsedMs < 1200) {
                $validator->errors()->add('form', 'Please wait a moment before submitting the form.');
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $message = $this->input('message');
        $source = $this->input('source');
        $isMmsPayload = $source === 'mms-home-popup' || (is_string($message) && trim($message) !== '');

        $course = $this->input('course');
        if ($course === 'MMS (MBA)') {
            $course = 'MBA';
        }

        $payload = [
            'course' => $course,
            'source' => $source ?: ($isMmsPayload ? 'mms-home-popup' : 'general'),
            'message' => is_string($message) ? trim($message) : $message,
        ];

        if ($isMmsPayload && !$this->filled('department')) {
            $payload['department'] = 'Master of Management Studies (MBA)';
        }

        if ($isMmsPayload && !$this->filled('specialization')) {
            $payload['specialization'] = 'General';
        }

        if ($isMmsPayload && !$this->has('consent')) {
            $payload['consent'] = true;
        }

        if ($isMmsPayload && !$this->filled('course')) {
            $payload['course'] = 'MBA';
        }

        $this->merge($payload);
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
            'website.max' => 'Bot protection validation failed.',
        ];
    }
}
