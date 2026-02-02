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
            'project_id'        => 'required|integer|exists:projects,id',
            'bank_account_id'   => 'required|integer|exists:bank_accounts,id',
            'client_id'         => 'required|integer|exists:clients,id',

            'invoice_number'    => 'required|string|max:255|unique:invoices,invoice_number,' . $this->route('invoice'),
            'invoice_title'     => 'required|string|max:255',
            'invoice_date'      => 'required|date',
            'invoice_month'     => 'required|string|max:20',

            'sac_code'          => 'nullable|string|max:255',
            'currency'          => 'required|string|max:3',

            'subtotal'          => 'required|numeric',
            'total_amount'      => 'required|numeric',
            'amount_in_words'   => 'required|string',
            'note'              => 'required|string',

            'status'            => 'required|in:draft,sent,approved,paid',

            'is_recurring'      => 'boolean',
            'billing_day'       => 'nullable|integer|min:1|max:31',
        ];
    }
}
