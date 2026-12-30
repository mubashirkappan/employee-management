<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeStoreRequest extends FormRequest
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
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'email', 'max:255', Rule::unique('employees', 'email')],
            'phone'           => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'dob'             => ['required', 'date', 'before:today'],
            'gender'          => ['required', Rule::in(['male', 'female', 'other'])],
            'address'         => ['required', 'string', 'max:1000'],
            'department_id'   => ['required', 'integer', Rule::exists('departments', 'id')],
            'Profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
