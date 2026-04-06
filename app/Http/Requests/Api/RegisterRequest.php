<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'string', 'in:donor,foundation_admin'],
            'preferred_donation' => ['nullable', 'string', 'max:255'],

            // Foundation specific fields
            'foundation.name' => ['required_if:role,foundation_admin', 'string', 'max:255'],
            'foundation.type' => ['required_if:role,foundation_admin', 'string', 'max:255'],
            'foundation.phone' => ['required_if:role,foundation_admin', 'string', 'max:20'],
            'foundation.location' => ['required_if:role,foundation_admin', 'string', 'max:255'],
        ];
    }
}
