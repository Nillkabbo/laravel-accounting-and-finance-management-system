<?php

namespace App\Http\Requests;

use App\Models\CompanyProfile;

class UpdateCompanyProfileRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $profile = $this->route('company_profile');

        return $this->user()?->can('update', $profile) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'address' => ['sometimes', 'string'],
            'phone' => ['sometimes', 'string'],
            'email' => ['sometimes', 'string', 'email'],
            'tax_id' => ['sometimes', 'string'],
            'logo' => ['sometimes', 'string'],
            'website' => ['sometimes', 'url'],
        ];
    }
}
