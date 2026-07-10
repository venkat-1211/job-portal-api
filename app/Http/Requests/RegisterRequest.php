<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'role'     => ['required', 'integer', new Enum(UserRole::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'     => 'This email address is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'role.Illuminate\Validation\Rules\Enum' => 'Invalid role selected.',
        ];
    }
}
