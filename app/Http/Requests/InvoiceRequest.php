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
            // 'bank_account_id'   => 'required|integer|exists:bank_accounts,id',
            // 'client_id'         => 'required|integer|exists:clients,id',
            'project_id'         => 'required|integer|exists:projects,id',
            'invoice_title'     => 'required|string|max:255',
            'invoice_date'      => 'required|date',
            'billable_date'      => 'nullable|date',
            'invoice_type'      => 'required|in:one-time,recurring',
            'interval' => 'required_if:invoice_type,recurring|in:daily,weekly,monthly,yearly',

            'sac_code'          => 'nullable|string|max:255',
            // 'currency'          => 'required|string|max:3',

            'subtotal'          => 'numeric',
            'total_amount'      => 'numeric',
            'discount'      =>  'nullable|numeric|gte:1',
            'discount_note'     => 'nullable|string|max:100',
            'amount_in_words'   => 'string',
            'note'              => 'string|max:1000|nullable',
            'email_subject'     => 'nullable|string|max:255',
            'email_content'     => 'nullable|string',

            'status'            => 'required|in:draft,sent,approved,paid',

            'is_recurring'      => 'boolean',
            'billing_day'       => 'nullable|integer|min:1|max:31',

            'invoice_items.*.description' => 'required|string',
            'invoice_items.*.amount' => 'required|numeric|min:0',
        ];
    }

    public function attribute(): array
    {
        return [
            'invoice_items.*.description' => 'item description',
            'invoice_items.*.amount' => 'item amount',
        ];
    }

    public function messages(): array
    {
        return [
            'invoice_items.*.description.required' => 'Item description is required',
            'invoice_items.*.amount.required' => 'Item amount is required',
            'discount.gte' => 'Discount must be greater than equal 1',
            'interval.required_if' => 'Interval is required for recurring invoices'
        ];
    }
}
