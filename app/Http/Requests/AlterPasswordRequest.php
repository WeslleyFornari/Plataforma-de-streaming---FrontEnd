<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlterPasswordRequest extends FormRequest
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

            'actual_password' => 'required|string',
            'confirm_new_password' => 'required|string|min:8',
            'new_password' => [
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[!@#$%^&*(),.?":{}|<>]/',
        ],
        ];
    }

    public function messages()
{
    return [
        'new_password.regex' => 'A senha deve conter pelo menos uma letra maiúscula e um caractere especial.',
    ];
}
}
