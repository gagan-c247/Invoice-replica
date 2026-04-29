<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // If editing an existing recurring/locked invoice, only allow changing line item amounts.
        $invoiceId = $this->route('invoice') ?? $this->route('id');
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $invoice = $invoiceId ? Invoice::query()->find($invoiceId) : null;
            if ($invoice && (($invoice->invoice_type ?? null) === 'recurring' || (bool) ($invoice->is_recurring ?? false) === true)) {
                return [
                    'invoice_items' => 'required|array|min:1',
                    'invoice_items.*.amount' => 'required|numeric|min:0',
                    // keep optional - controller will recompute safely
                    'amount_in_words' => 'nullable|string',
                ];
            }
        }

        return [
            // 'bank_account_id'   => 'required|integer|exists:bank_accounts,id',
            // 'client_id'         => 'required|integer|exists:clients,id',
            'project_id'         => 'required|integer|exists:projects,id',
            'invoice_title'     => 'required|string|max:255',
            'invoice_date'      => 'required|date',
            'billable_date'      => 'nullable|date',
            'invoice_type'      => 'required|in:one-time,recurring',
            'interval' => 'required_if:invoice_type,recurring|in:daily,weekly,monthly,yearly,fifteen_days',
            'interval_cycle' => 'required_if:invoice_type,recurring|integer|min:1|max:50',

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
            'interval.required_if' => 'Interval is required for recurring invoices',
            'interval_cycle.required_if' => 'Interval cycle is required for recurring invoices',
        ];
    }
}
