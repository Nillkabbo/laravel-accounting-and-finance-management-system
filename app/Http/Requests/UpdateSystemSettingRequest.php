<?php

namespace App\Http\Requests;

use App\Models\SystemSetting;
use Illuminate\Validation\Rule;

class UpdateSystemSettingRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $setting = $this->route('system_setting');

        return $this->user()?->can('update', $setting) ?? false;
    }

    public function rules(): array
    {
        $setting = $this->route('system_setting');

        return [
            'key' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('system_settings', 'key')->ignore($setting?->id),
            ],
            'value' => ['sometimes', 'string'],
            'type' => ['sometimes', 'string'],
        ];
    }
}
