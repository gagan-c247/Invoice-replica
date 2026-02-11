@extends('admin.dashboard.layout', ['title' => 'Create Invoice'])
@section('content')
<style>
    /* PDF-style form inputs - invisible borders, looks like plain text */
    .pdf-form-input {
        border: none;
        border-bottom: 1px dashed #ccc;
        background: transparent;
        padding: 2px 4px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        outline: none;
        width: 100%;
    }
    
    .pdf-form-input:focus {
        border-bottom: 1px solid #007bff;
        background: rgba(0, 123, 255, 0.05);
    }
    
    .pdf-form-input:hover {
        border-bottom: 1px solid #999;
    }
    
    .pdf-form-select {
        border: none;
        border-bottom: 1px dashed #ccc;
        background: transparent;
        padding: 2px 4px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        outline: none;
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }
    
    .pdf-form-select:focus {
        border-bottom: 1px solid #007bff;
        background: rgba(0, 123, 255, 0.05);
    }
    
    .pdf-form-select:hover {
        border-bottom: 1px solid #999;
    }
    
    .pdf-form-date {
        border: none;
        border-bottom: 1px dashed #ccc;
        background: transparent;
        padding: 2px 4px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        outline: none;
        width: auto;
        min-width: 120px;
    }
    
    .pdf-form-date:focus {
        border-bottom: 1px solid #007bff;
        background: rgba(0, 123, 255, 0.05);
    }
    
    .pdf-form-date:hover {
        border-bottom: 1px solid #999;
    }
    
    .invoice-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        background: white;
    }
    
    .add-item-btn {
        opacity: 0.3;
        transition: opacity 0.3s;
        font-size: 11px;
        padding: 4px 8px;
    }
    
    .add-item-btn:hover {
        opacity: 1;
    }
    
    .form-actions-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px dashed #ddd;
        opacity: 0.5;
        transition: opacity 0.3s;
    }
    
    .form-actions-section:hover {
        opacity: 1;
    }
</style>

<main class="body-wrapper">
    <div class="page-wrapper">
        <!-- Page Title -->
        <div class="row pt-3 mb-3 justify-content-between align-items-center gy-4">
            <div class="col-md-12">
                <h1 class="m-0">Create Invoice</h1>
            </div>
        </div>

        <!-- Invoice Form (PDF Style) -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <span class="iconify me-2" data-icon="mdi:file-document-edit" data-inline="false"></span>
                            Create Invoice
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="invoiceForm" class="dataForm" action="{{ route('invoices.store-form') }}" method="POST">
                            @csrf
                            
                            <div class="invoice-container">
                
                <!-- Logo -->
                <div class="logo" style="margin-bottom: 20px; height: 100px; width: 150px;">
                    @if(!empty($company['logo']))
                        <img src="{{ $company['logo'] }}" style="max-height: 60px; max-width: 220px;" alt="Logo">
                    @else
                        <h2>Your Logo</h2>
                    @endif
                </div>

                <!-- Company & Client -->
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td width="50%">
                            <div class="box" style="padding: 12px; min-height: 80px;">
                                <b>FROM :</b><br>
                                <div class="address-block" style="white-space: normal; word-wrap: break-word; line-height: 1.5;">
                                    <b>{{ $company['name'] }}</b><br>
                                    {{ $company['address'] }}<br>
                                    {{ $company['city_state_country'] }}<br>
                                    {{ $company['email'] }}<br>
                                </div>
                            </div>
                        </td>

                        <td width="50%" style="text-transform: capitalize;">
                            <div class="box" style="padding: 12px; min-height: 80px;">
                                <b>TO :</b><br>
                                <div class="address-block" style="white-space: normal; word-wrap: break-word; line-height: 1.5;">
                                    <div id="clientInfo" style="min-height: 60px;">
                                        <select id="project_id" name="project_id" class="pdf-form-select" required style="margin-top: 5px;">
                                            <option value="" selected disabled>Select Project</option>
                                            @foreach ($allProject as $project)
                                                <option value="{{ $project->id }}" 
                                                    data-short-code="{{ $project->short_code }}"
                                                    data-client-id="{{ $project->client_id }}">
                                                    {{ $project->project_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="clientDetails" style="margin-top: 10px; display: none;">
                                            <b id="clientName"></b><br>
                                            <span id="clientAddress"></span><br>
                                            <span id="clientEmail"></span><br>
                                            <span id="clientPhone"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Invoice Info -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td>
                            <b>Invoice No :</b> <span id="invoiceNumberPreview">{{ $previewInvoiceNumber }}</span><br>
                            <b>Invoice Date :</b> 
                            <input type="date" 
                                   id="invoice_date" 
                                   name="invoice_date" 
                                   class="pdf-form-date" 
                                   required
                                   value="{{ old('invoice_date', date('Y-m-d')) }}">
                        </td>
                        <td style="text-align: right;">
                            <b>SAC Code :</b> 
                            <input type="text" 
                                   id="sac_code" 
                                   name="sac_code" 
                                   class="pdf-form-input" 
                                   style="display: inline-block; width: auto; min-width: 100px;"
                                   value="{{ old('sac_code') }}">
                        </td>
                    </tr>
                </table>

                <!-- Invoice Title -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <tr>
                        <td>
                            <b>Invoice Title :</b> 
                            <input type="text" 
                                   id="invoice_title" 
                                   name="invoice_title" 
                                   class="pdf-form-input" 
                                   required
                                   readonly
                                   style="display: inline-block; width: auto; min-width: 300px; margin-left: 5px;"
                                   value="{{ old('invoice_title') }}">
                            @error('invoice_title')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                </table>

                <!-- Items -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr>
                            <th width="75%" style="text-align: left; border-bottom: 1px solid #ccc; padding: 8px; background: #f5f5f5;">Item</th>
                            <th width="25%" style="text-align: right; border-bottom: 1px solid #ccc; padding: 8px; background: #f5f5f5;">Amount ($)</th>
                        </tr>
                    </thead>
                    <tbody id="lineItemsBody">
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                <input type="text" 
                                       name="invoice_items[0][description]" 
                                       class="pdf-form-input" 
                                       required
                                       placeholder="Item description"
                                       style="font-weight: bold;">
                                @error('invoice_items.0.description')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; text-align: right;">
                                <input type="number" 
                                       step="0.01" 
                                       name="invoice_items[0][amount]" 
                                       class="pdf-form-input item-amount" 
                                       required
                                       onkeyup="calculateTotals()"
                                       placeholder="0.00"
                                       style="text-align: right;">
                                @error('invoice_items.0.amount')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div style="margin-top: 10px; text-align: right;">
                    <button type="button" class="btn btn-sm btn-secondary add-item-btn" onclick="addLineItem()" title="Add Item">
                        <span class="iconify" data-icon="material-symbols:add" data-inline="false"></span>
                    </button>
                </div>
                @if($errors->has('invoice_items'))
                    <div class="text-danger small mt-2">{{ $errors->first('invoice_items') }}</div>
                @endif

                <!-- Summary -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="70%"></td>
                        <td width="15%">Subtotal</td>
                        <td width="15%" style="text-align: right;">
                            $<span id="subtotalDisplay">0.00</span>
                            <input type="hidden" id="subtotal" name="subtotal" required>
                        </td>
                    </tr>
                    <tr id="discountRow" style="display: none;">
                        <td></td>
                        <td>Discount (-)</td>
                        <td style="text-align: right;">
                            $<span id="discountDisplay">0.00</span>
                        </td>
                    </tr>
                </table>

                <!-- Total -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #f5f5f5cc;">
                    <tr>
                        <td></td>
                        <td style="font-weight: bold;">Total</td>
                        <td style="text-align: right; font-weight: bold;">
                            $<span id="totalDisplay">0</span>
                            <input type="hidden" id="total_amount" name="total_amount" required>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="font-weight: bold;">Total (In Words)</td>
                        <td style="text-align: right; font-weight: bold;">
                            <span id="amountInWordsDisplay">ZERO DOLLARS ONLY</span>
                            <input type="hidden" id="amount_in_words" name="amount_in_words" required>
                        </td>
                    </tr>
                </table>

                <!-- Bank Details -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="60%">
                            <b>Bank Details</b><br><br>
                            Bank Name: {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                            Account Name: {{ $bankInformation['account_holder'] ?? 'N/A' }}<br>
                            Account Number: {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                            IFSC Code: {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                        </td>
                        <td width="40%"></td>
                    </tr>
                </table>

                            </div>

                            <!-- Additional Fields Section (All fields from popup form) -->
                            <div class="mt-4 pt-4 border-top">
                                <h6 class="mb-3">
                                    <span class="iconify me-2" data-icon="mdi:cog" data-inline="false"></span>
                                    Additional Information
                                </h6>
                                <div class="row gy-3">
                                    <div class="col-md-3">
                                        <div class="field">
                                            <x-forms.label for="billable_date" text="Billable Date" />
                                            <input type="date" 
                                                   id="billable_date" 
                                                   name="billable_date" 
                                                   class="form-control" 
                                                   value="{{ old('billable_date') }}">
                                            @error('billable_date')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="field">
                                            <x-forms.label for="discount" text="Discount ($)" />
                                            <input type="number" 
                                                   step="0.01" 
                                                   id="discount" 
                                                   name="discount" 
                                                   class="form-control" 
                                                   value="{{ old('discount', 0) }}"
                                                   onkeyup="calculateTotals()">
                                            @error('discount')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="field">
                                            <x-forms.label for="discount_note" text="Discount Note" />
                                            <input type="text" 
                                                   id="discount_note" 
                                                   name="discount_note" 
                                                   class="form-control" 
                                                   maxlength="100"
                                                   value="{{ old('discount_note') }}">
                                            @error('discount_note')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="field">
                                            <x-forms.label for="status" text="Status" :required="true" />
                                            <select id="status" name="status" class="form-select" required>
                                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent To Owner</option>
                                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                            </select>
                                            @error('status')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="field">
                                            <x-forms.label for="invoice_type" text="Invoice Type" :required="true" />
                                            <select id="invoice_type" name="invoice_type" class="form-select" required>
                                                <option value="one-time" {{ old('invoice_type') == 'one-time' ? 'selected' : '' }}>One-Time</option>
                                                <option value="recurring" {{ old('invoice_type') == 'recurring' ? 'selected' : '' }}>Recurring</option>
                                            </select>
                                            @error('invoice_type')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="interval_wrapper" style="display: none;">
                                        <div class="field">
                                            <x-forms.label for="interval" text="Interval" :required="true" />
                                            <select id="interval" name="interval" class="form-select">
                                                <option value="daily" {{ old('interval') == 'daily' ? 'selected' : '' }}>Daily</option>
                                                <option value="weekly" {{ old('interval') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                <option value="monthly" {{ old('interval') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                <option value="yearly" {{ old('interval') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                            </select>
                                            @error('interval')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="field">
                                            <x-forms.label for="note" text="Note" />
                                            <textarea id="note" name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
                                            @error('note')
                                                <span class="error-message text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="mt-4 pt-4 border-top d-flex justify-content-end gap-2">
                                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                                    <span class="iconify me-2" data-icon="mdi:close" data-inline="false"></span>
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="spinner" style="display: none;"></span>
                                    <span class="iconify me-2" data-icon="mdi:content-save" data-inline="false"></span>
                                    Create Invoice
                                </button>
                            </div>
                            
                            <!-- Display general form errors -->
                            @if($errors->any())
                                <div class="alert alert-danger mt-3">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    const invoiceValidation = @json(__('invoice'));
    const clientsData = @json($allClients->keyBy('id')->toArray());
</script>
<script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
<script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>
@endsection
