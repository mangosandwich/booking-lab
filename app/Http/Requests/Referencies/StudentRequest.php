<?php

namespace App\Http\Requests\Referencies;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => [
                Rule::requiredIf(request()->routeIs('configuration.users.store')),
                Rule::unique('users')->ignore($this->student)
            ],
            'email' => [
                'required',
                Rule::unique('users')->ignore($this->student)
            ],
            'password' => [
                Rule::requiredIf(request()->routeIs('configuration.users.store')),
                'nullable',
                'confirmed',
                'min:8'
            ]
        ];
    }
}
