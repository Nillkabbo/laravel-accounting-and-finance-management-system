<?php

namespace App\Http\Requests;

use App\Models\SystemSetting;

class StoreSystemSettingRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', SystemSetting::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:255', 'unique:system_settings,key'],
            'value' => ['required', 'string'],
            'type' => ['sometimes', 'string'],
        ];
    }
}
