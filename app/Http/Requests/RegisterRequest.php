<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;
use Laravel\Jetstream\Jetstream;

class RegisterRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ];

        if (Jetstream::hasTermsAndPrivacyPolicyFeature()) {
            $rules['terms'] = ['required', 'accepted'];
        }

        return $rules;
    }
}
