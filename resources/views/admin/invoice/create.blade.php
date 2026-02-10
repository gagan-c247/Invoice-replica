<x:admin.form-modal title="{{ isset($invoice) ? 'Edit Invoice' : 'Create Invoice' }}"
    form-action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store') }}"
    method="{{ isset($invoice) ? 'PUT' : 'POST' }}">

    <div class="row">
        {{-- Client --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="project_id" text="Project" :required="true" />
                <select id="project_id"
                        name="project_id"
                        class="form-select">
                        <option selected disabled>Select Project</option>
                    @foreach ($allProject as $project)
                        <option value="{{ $project->id }}"
                            data-short-code="{{ $project->short_code }}"
                            {{ (isset($invoice) && $invoice->project_id == $project->id) || old('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Bank Account --}}
        {{-- <div class="col-md-6">
            <div class="field">
                <x-forms.label for="bank_account_id" text="Bank Account" :required="true" />
                <select id="bank_account_id"
                        name="bank_account_id"
                        class="form-control">
                    @foreach ($allBank as $bank)
                        <option value="{{ $bank->id }}"
                            {{ (isset($invoice) && $invoice->bank_account_id == $bank->id) || old('bank_account_id') == $bank->id ? 'selected' : '' }}>
                            {{ $bank->bank_name }} - {{ $bank->account_number }}
                        </option>
                    @endforeach
                </select>
                @error('bank_account_id')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div> --}}

        {{-- Invoice Title --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="invoice_title" text="Invoice Title" :required="true" />
                <input type="text"
                    id="invoice_title"
                    name="invoice_title"
                    class="form-control"
                    readonly
                    value="{{ isset($invoice)
                        ? $invoice->invoice_title
                        : old('invoice_title', '') }}" />
                @error('invoice_title')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Invoice Date --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="invoice_date" text="Invoice Date" :required="true" />
                <input type="date"
                    id="invoice_date"
                    name="invoice_date"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->invoice_date->format('Y-m-d') : old('invoice_date') }}" />
                @error('invoice_date')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Billable Date --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="billable_date" text="Billable Date" />
                <input type="date"
                    id="billable_date"
                    name="billable_date"
                    class="form-control"
                    value="{{ isset($invoice) && $invoice->billable_date ? $invoice->billable_date->format('Y-m-d') : old('billable_date') }}" />
                @error('billable_date')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- SAC Code --}}
        <!-- <div class="col-md-6">
            <div class="field">
                <x-forms.label for="sac_code" text="SAC Code" :required="true" />
                <input type="text"
                    id="sac_code"
                    name="sac_code"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->sac_code : old('sac_code') }}" />
                @error('sac_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div> -->

        {{-- Line Items --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label text="Line Items" :required="true" />

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="70%">Item</th>
                            <th width="25%">Amount ($)</th>
                            <th width="5%" class="text-center">
                                <button type="button"
                                        class="btn btn-secondary btn-sm"
                                        onclick="addLineItem()">
                                    <span class="iconify" data-icon="material-symbols:add" data-inline="false"></span>
                                </button>
                            </th>
                        </tr>
                    </thead>

                    <tbody id="lineItemsBody">

                        @php
                            $items = old('invoice_items', isset($invoice)
                                ? $invoice->invoice_items
                                : [[]]);
                        @endphp

                        @foreach ($items as $index => $item)
                        <tr>
                            <td>
                                <input type="text"
                                    name="invoice_items[{{ $index }}][description]"
                                    class="form-control"
                                    value="{{ $item['description'] ?? '' }}">
                            </td>

                            <td>
                                <input type="number"
                                    step="0.01"
                                    name="invoice_items[{{ $index }}][amount]"
                                    class="form-control item-amount"
                                    value="{{ $item['amount'] ?? '' }}"
                                    onkeyup="calculateTotals()">
                            </td>

                            <td class="text-center">
                                <button type="button"
                                        class=" {{ $index == 0 ? 'btn-disabled btn-disabled-danger' : 'btn btn-danger' }} btn-sm"
                                    {{ $index == 0 ? 'disabled' : 'onclick="removeLineItem(this)' }}>
                                    <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false"></span>
                                </button>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

         <div class="col-md-6">
            <div class="field">
                <x-forms.label for="discount" text="Discount ($)" />
                <input type="text"
                    id="discount"
                    name="discount"
                    class="form-control"
                    value="{{ isset($invoice) and $invoice->discount > 0 ? $invoice->discount : old('discount') }}"
                    onkeyup="calculateTotals()" />
                @error('discount')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Discount Note --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="discount_note" text="Discount Note" />
                <input type="text"
                    id="discount_note"
                    name="discount_note"
                    class="form-control"
                    maxlength="100"
                    value="{{ isset($invoice) ? $invoice->discount_note : old('discount_note') }}" />
                @error('discount_note')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>


        {{-- Subtotal --}}
        <div class="col-md-6" style="display: none;">
            <div class="field">
                <x-forms.label for="subtotal" text="Subtotal" :required="true" />
                <input type="hidden"
                    id="subtotal"
                    name="subtotal"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->subtotal : old('subtotal') }}" />
                @error('subtotal')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Total Amount --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="total_amount" text="Total Amount"  />
                <input type="text"
                    id="total_amount"
                    name="total_amount"
                    class="form-control"
                    value="{{ isset($invoice) ? round($invoice->total_amount) : 0 }}"
                    readonly />
                @error('total_amount')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Amount In Words --}}
        <div class="col-md-12" style="display:none;">
            <div class="field">
                <x-forms.label for="amount_in_words" text="Amount In Words" :required="true" /> --}}
                <input
                        type="hidden"
                        id="amount_in_words"
                        name="amount_in_words"
                        class="form-control"
                        value="{{ isset($invoice) ? $invoice->amount_in_words : old('amount_in_words') }}" />
                 @error('amount_in_words')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>


        {{-- Status --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="status" text="Status" :required="true" />
                <select id="status"
                name="status"
                class="form-select">
                    <option value="draft" {{ isset($invoice) && $invoice->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ isset($invoice) && $invoice->status == 'sent' ? 'selected' : '' }}>Sent To Owner</option>
                    <option value="approved" {{ isset($invoice) && $invoice->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="paid" {{ isset($invoice) && $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
                @error('status')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="field">
                    <x-forms.label for="invoice_type" text="Invoice Type" :required="true" />
                    <select id="invoice_type"
                    name="invoice_type"
                    class="form-select">
                    <option value="one-time" {{ isset($invoice) && $invoice->invoice_type == 'one-time' ? 'selected' : '' }}>One-Time</option>
                    <option value="recurring" {{ isset($invoice) && $invoice->invoice_type == 'recurring' ? 'selected' : '' }}>Recurring</option>
                </select>
                @error('invoice_type')
                <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-6" id="interval_wrapper" style="{{  isset($invoice) && $invoice->invoice_type != "recurring" ? '' : 'display:none;' }}">
            <div class="field">
                <x-forms.label for="interval" text="Interval" :required="true" />
                <select id="interval"
                name="interval"
                class="form-select">
                    <option value="daily" {{ isset($invoice) && $invoice->interval == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ isset($invoice) && $invoice->interval == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ isset($invoice) && $invoice->interval == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="yearly" {{ isset($invoice) && $invoice->interval == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
                @error('status')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Note --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="note" text="Note" />
                <textarea id="note"
                        name="note"
                        class="form-control"
                        rows="3">{{ isset($invoice) ? $invoice->note : old('note') }}</textarea>
                @error('note')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>
</x:admin.form-modal>
