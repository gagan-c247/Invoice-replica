<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_name'            => 'required|string|max:255',
            'account_holder_name'  => 'required|string|max:255',
            'account_number'       => 'required|string|max:50',
            'ifsc_code'                 => 'required|string|max:20',
            'is_default'           => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'bank_name.required'           => 'Bank name is required.',
            'account_holder_name.required' => 'Account holder name is required.',
            'account_number.required'      => 'Account number is required.',
            'ifsc_code.required'                => 'IFSC code is required.',
        ];
    }
}
