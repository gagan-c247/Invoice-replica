<?php

namespace App\Http\Requests\Admin\Settings;

use App\Http\Requests\BaseRequest;

class SettingRequest extends BaseRequest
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
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'primary_color' => 'nullable',
            'seccondary_color' => 'nullable',
            'font_style_headings' => 'nullable|string',
            'font_style_body' => 'nullable|string',
        ];
    }
}
