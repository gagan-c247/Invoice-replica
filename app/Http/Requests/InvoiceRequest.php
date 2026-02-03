<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_account_id'   => 'required|integer|exists:bank_accounts,id',
            'client_id'         => 'required|integer|exists:clients,id',
            'invoice_title'     => 'required|string|max:255',
            'invoice_date'      => 'required|date',

            'sac_code'          => 'nullable|string|max:255',
            // 'currency'          => 'required|string|max:3',

            'subtotal'          => 'required|numeric',
            'total_amount'      => 'required|numeric',
            'amount_in_words'   => 'required|string',
            'note'              => 'required|string',

            'status'            => 'required|in:draft,sent,approved,paid',

            'is_recurring'      => 'boolean',
            'billing_day'       => 'nullable|integer|min:1|max:31',

            'invoice_items.*.description' => 'required|string',
            'invoice_items.*.amount' => 'required|numeric|min:0',
        ];
    }
}
