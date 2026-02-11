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
    
    .pdf-form-textarea {
        border: none;
        border-bottom: 1px dashed #ccc;
        background: transparent;
        padding: 2px 4px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        outline: none;
        width: 100%;
        resize: vertical;
    }
    
    .pdf-form-textarea:focus {
        border-bottom: 1px solid #007bff;
        background: rgba(0, 123, 255, 0.05);
    }
    
    .pdf-form-textarea:hover {
        border-bottom: 1px solid #999;
    }
    
    .invoice-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px;
        font-family: sans-serif;
        font-size: 12px;
        color: #333;
        background: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .add-item-btn {
        opacity: 0.2;
        transition: opacity 0.3s;
        font-size: 10px;
        padding: 2px 6px;
        border: 1px dashed #ccc;
        background: transparent;
    }
    
    .add-item-btn:hover {
        opacity: 1;
        border-color: #007bff;
    }
    
    .form-actions-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        border-top: 1px solid #ddd;
        padding: 10px 20px;
        text-align: right;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        z-index: 1000;
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    
    .form-actions-bar:hover {
        opacity: 1;
    }
    
    body {
        padding-bottom: 60px;
    }
</style>

<main class="body-wrapper">
    <div class="page-wrapper">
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

                <!-- Billable Date & Status (PDF Style) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                    <tr>
                        <td width="50%">
                            <b>Billable Date :</b> 
                            <input type="date" 
                                   id="billable_date" 
                                   name="billable_date" 
                                   class="pdf-form-date" 
                                   value="{{ old('billable_date') }}">
                            @error('billable_date')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                        <td width="50%" style="text-align: right;">
                            <b>Status :</b> 
                            <select id="status" name="status" class="pdf-form-select" required style="display: inline-block; width: auto; min-width: 150px; margin-left: 5px;">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent To Owner</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            @error('status')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                </table>

                <!-- Invoice Type & Interval (PDF Style) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <tr>
                        <td width="50%">
                            <b>Invoice Type :</b> 
                            <select id="invoice_type" name="invoice_type" class="pdf-form-select" required style="display: inline-block; width: auto; min-width: 150px; margin-left: 5px;">
                                <option value="one-time" {{ old('invoice_type') == 'one-time' ? 'selected' : '' }}>One-Time</option>
                                <option value="recurring" {{ old('invoice_type') == 'recurring' ? 'selected' : '' }}>Recurring</option>
                            </select>
                            @error('invoice_type')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                        <td width="50%" id="interval_wrapper" style="display: none; text-align: right;">
                            <b>Interval :</b> 
                            <select id="interval" name="interval" class="pdf-form-select" style="display: inline-block; width: auto; min-width: 120px; margin-left: 5px;">
                                <option value="daily" {{ old('interval') == 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="weekly" {{ old('interval') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('interval') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="yearly" {{ old('interval') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                            </select>
                            @error('interval')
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
                            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; text-align: right; position: relative;">
                                <div style="display: inline-block; position: relative; width: 100%;">
                                    <input type="number" 
                                           step="0.01" 
                                           name="invoice_items[0][amount]" 
                                           class="pdf-form-input item-amount" 
                                           required
                                           onkeyup="calculateTotals()"
                                           placeholder="0.00"
                                           style="text-align: right; width: calc(100% - 25px);">
                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="removeLineItem(this)"
                                            title="Remove item"
                                            style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); padding: 2px 6px; font-size: 10px; opacity: 0.2; transition: opacity 0.3s; background: transparent; border: none; color: #dc3545; display: none;"
                                            onmouseover="this.style.opacity='1'; this.style.display='inline-block';"
                                            onmouseout="this.style.opacity='0.2';">
                                        <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false"></span>
                                    </button>
                                </div>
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

                <!-- Discount Input (PDF Style) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <tr>
                        <td width="70%"></td>
                        <td width="15%">
                            <b>Discount ($) :</b>
                        </td>
                        <td width="15%" style="text-align: right;">
                            <input type="number" 
                                   step="0.01" 
                                   id="discount" 
                                   name="discount" 
                                   class="pdf-form-input" 
                                   value="{{ old('discount', 0) }}"
                                   onkeyup="calculateTotals()"
                                   style="text-align: right;">
                            @error('discount')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                    <tr>
                        <td width="70%"></td>
                        <td width="15%">
                            <b>Discount Note :</b>
                        </td>
                        <td width="15%" style="text-align: right;">
                            <input type="text" 
                                   id="discount_note" 
                                   name="discount_note" 
                                   class="pdf-form-input" 
                                   maxlength="100"
                                   value="{{ old('discount_note') }}"
                                   style="text-align: right;">
                            @error('discount_note')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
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

                <!-- Note (PDF Style) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td>
                            <b>Note :</b><br>
                            <textarea id="note" 
                                      name="note" 
                                      class="pdf-form-textarea" 
                                      rows="2"
                                      style="margin-top: 5px; width: 100%;">{{ old('note') }}</textarea>
                            @error('note')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                </table>

            </div>
        </form>
    </div>

    <!-- Fixed Form Actions Bar -->
    <div class="form-actions-bar">
        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-secondary" style="font-size: 11px; margin-right: 10px;">
            Cancel
        </a>
        <button type="submit" form="invoiceForm" class="btn btn-sm btn-primary" style="font-size: 11px;">
            <span class="spinner" style="display: none;"></span>
            Create Invoice
        </button>
    </div>
</main>

<!-- Display general form errors -->
@if($errors->any())
    <div class="alert alert-danger" style="position: fixed; top: 80px; right: 20px; z-index: 1001; max-width: 400px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@endsection

@section('scripts')
<script>
    const invoiceValidation = @json(__('invoice'));
    const clientsData = @json($allClients->keyBy('id')->toArray());
</script>
<script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
<script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>
<script>
    // Show remove button on hover for line items
    document.addEventListener('DOMContentLoaded', function() {
        const lineItemsBody = document.getElementById('lineItemsBody');
        if (lineItemsBody) {
            lineItemsBody.addEventListener('mouseenter', function(e) {
                if (e.target.closest('tr')) {
                    const removeBtn = e.target.closest('tr').querySelector('button[onclick*="removeLineItem"]');
                    if (removeBtn) {
                        removeBtn.style.display = 'inline-block';
                    }
                }
            }, true);
            lineItemsBody.addEventListener('mouseleave', function(e) {
                if (e.target.closest('tr')) {
                    const removeBtn = e.target.closest('tr').querySelector('button[onclick*="removeLineItem"]');
                    if (removeBtn) {
                        removeBtn.style.display = 'none';
                    }
                }
            }, true);
        }
    });
</script>
@endsection
