<?php

namespace App\Http\Requests;

use App\Models\CompanyProfile;

class StoreCompanyProfileRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CompanyProfile::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['sometimes', 'string'],
            'phone' => ['sometimes', 'string'],
            'email' => ['sometimes', 'string', 'email'],
            'tax_id' => ['sometimes', 'string'],
            'logo' => ['sometimes', 'string'],
            'website' => ['sometimes', 'url'],
        ];
    }
}
