<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'background_theme' => [
                'required',
                'string',
                Rule::in(array_keys(SiteSetting::THEME_PRESETS)),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'background_theme.in' => 'Preset tema background yang dipilih tidak valid.',
        ];
    }
}
