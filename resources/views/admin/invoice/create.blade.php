<x:admin.form-modal title="{{ isset($invoice) ? 'Edit Invoice' : 'Create Invoice' }}"
    form-action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store') }}"
    method="{{ isset($invoice) ? 'PUT' : 'POST' }}">

    <div class="row">
       {{-- Project --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="project_id" text="Project" :required="true" />
                <select id="project_id"
                        name="project_id"
                        class="form-control">
                        <option selected disabled>Select Project</option>
                    @foreach ($allProject as $project)
                        <option value="{{ $project->id }}"
                            {{ (isset($invoice) && $invoice->project_id == $project->id) || old('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_name .'('.$project->project_code.')' }}
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Client --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="client_id" text="Client" :required="true" />
                <select id="client_id"
                        name="client_id"
                        class="form-control">
                        <option selected disabled>Select Client</option>
                    @foreach ($allClient as $client)
                        <option value="{{ $client->id }}"
                            {{ (isset($invoice) && $invoice->client_id == $client->id) || old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Bank Account --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="bank_account_id" text="Bank Account" :required="true" />
                <select id="bank_account_id"
                        name="bank_account_id"
                        class="form-control">
                    @foreach ($allBank as $bank)
                        <option value="{{ $bank->id }}"
                            {{ (isset($invoice) && $invoice->bank_account_id == $bank->id) || old('bank_account_id') == $bank->id ? 'selected' : '' }}>
                            {{ $bank->account_name }} - {{ $bank->account_number }}
                        </option>
                    @endforeach
                </select>
                @error('bank_account_id')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Invoice Number --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="invoice_number" text="Invoice Number" :required="true" />
                <input type="text"
                    id="invoice_number"
                    name="invoice_number"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->invoice_number : old('invoice_number') }}" />
                @error('invoice_number')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Invoice Title --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="invoice_title" text="Invoice Title" :required="true" />
                <input type="text"
                    id="invoice_title"
                    name="invoice_title"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->invoice_title : old('invoice_title') }}" />
                @error('invoice_title')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Invoice Date --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="invoice_date" text="Invoice Date" :required="true" />
                <input type="date"
                    id="invoice_date"
                    name="invoice_date"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->invoice_date : old('invoice_date') }}" />
                @error('invoice_date')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Invoice Month --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="invoice_month" text="Invoice Month" :required="true" />
                <input type="text"
                    id="invoice_month"
                    name="invoice_month"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->invoice_month : old('invoice_month') }}" />
                @error('invoice_month')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Currency --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="currency" text="Currency" :required="true" />
                <input type="text"
                    id="currency"
                    name="currency"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->currency : old('currency', 'USD') }}" />
                @error('currency')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- SAC Code --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="sac_code" text="SAC Code" />
                <input type="text"
                    id="sac_code"
                    name="sac_code"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->sac_code : old('sac_code') }}" />
                @error('sac_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Subtotal --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="subtotal" text="Subtotal" :required="true" />
                <input type="text"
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
                <x-forms.label for="total_amount" text="Total Amount" :required="true" />
                <input type="text"
                    id="total_amount"
                    name="total_amount"
                    class="form-control"
                    value="{{ isset($invoice) ? $invoice->total_amount : old('total_amount') }}" />
                @error('total_amount')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Amount In Words --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="amount_in_words" text="Amount In Words" :required="true" />
                <textarea id="amount_in_words"
                        name="amount_in_words"
                        class="form-control"
                        rows="2">{{ isset($invoice) ? $invoice->amount_in_words : old('amount_in_words') }}</textarea>
                @error('amount_in_words')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Note --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="note" text="Note" :required="true" />
                <textarea id="note"
                        name="note"
                        class="form-control"
                        rows="3">{{ isset($invoice) ? $invoice->note : old('note') }}</textarea>
                @error('note')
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
                        class="form-control">
                    <option value="draft" {{ isset($invoice) && $invoice->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ isset($invoice) && $invoice->status == 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="approved" {{ isset($invoice) && $invoice->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="paid" {{ isset($invoice) && $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
                @error('status')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>
</x:admin.form-modal>
