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
    
    .from-to-box {
        padding: 12px;
        min-height: 100px;
    }
    
    .invoice-container .address-block {
        white-space: normal;
        word-wrap: break-word;
        line-height: 1.5;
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
    
    /* Validation messages in red */
    #invoiceForm .text-danger,
    #invoiceForm label.error,
    .invoice-container .text-danger,
    .invoice-container label.error {
        color: #dc3545 !important;
        font-size: 12px;
    }
    .invoice-form-errors ul,
    .invoice-form-errors li {
        color: #dc3545 !important;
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

                <!-- Project (above FROM/TO for alignment) -->
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                    <tr>
                        <td>
                            <b>Project :</b>
                            <select id="project_id" name="project_id" class="pdf-form-select" required style="display: inline-block; width: auto; min-width: 280px; margin-left: 8px; vertical-align: middle;">
                                <option value="" selected disabled>Select Project</option>
                                @foreach ($allProject as $project)
                                    <option value="{{ $project->id }}" 
                                        data-short-code="{{ $project->short_code }}"
                                        data-client-id="{{ $project->client_id }}">
                                        {{ $project->project_name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </table>

                <!-- Company & Client (aligned FROM / TO) -->
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td width="50%" style="vertical-align: top;">
                            <div class="box from-to-box">
                                <b>FROM :</b><br>
                                <div class="address-block">
                                    <b>{{ $company['name'] }}</b><br>
                                    {{ $company['address'] }}<br>
                                    {{ $company['city_state_country'] }}<br>
                                    {{ $company['email'] }}<br>
                                </div>
                            </div>
                        </td>
                        <td width="50%" style="vertical-align: top; text-transform: capitalize;">
                            <div class="box from-to-box">
                                <b>TO :</b><br>
                                <div class="address-block" id="clientInfo">
                                    <span id="clientPlaceholder" style="color: #999;">Select project above</span>
                                    <div id="clientDetails" style="min-height: 60px; line-height: 1.5; display: none;">
                                        <b id="clientName"></b><br>
                                        <span id="clientAddress"></span><br>
                                        <span id="clientEmail"></span><br>
                                        <span id="clientPhone"></span>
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
                                   readonly
                                   style="display: inline-block; width: auto; min-width: 100px; cursor: default;"
                                   value="{{ old('sac_code', $bankInformation['sac_code'] ?? '') }}">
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
                                   style="display: inline-block; width: auto; min-width: 300px; margin-left: 5px; cursor: default;"
                                   value="{{ old('invoice_title', 'Invoice ' . now()->format('F Y')) }}">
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
                            <th width="25%" style="text-align: right; border-bottom: 1px solid #ccc; padding: 8px; background: #f5f5f5;">Amount (USD)</th>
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
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addLineItem()" title="Add Item">
                        <span class="iconify me-1" data-icon="material-symbols:add" data-inline="false"></span>
                        Add Item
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
                            USD <span id="subtotalDisplay">0.00</span>
                            <input type="hidden" id="subtotal" name="subtotal" required>
                        </td>
                    </tr>
                    <tr id="discountRow" style="display: none;">
                        <td></td>
                        <td>Discount (-)</td>
                        <td style="text-align: right;">
                            USD <span id="discountDisplay">0.00</span>
                        </td>
                    </tr>
                </table>

                <!-- Discount Input (PDF Style) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <tr>
                        <td width="70%"></td>
                        <td width="15%">
                            <b>Discount (USD) :</b>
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
                            USD <span id="totalDisplay">0</span>
                            <input type="hidden" id="total_amount" name="total_amount" required>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="font-weight: bold;">Total (In Words)</td>
                        <td style="text-align: right; font-weight: bold;">
                            <span id="amountInWordsDisplay">ZERO USD ONLY (excluding transaction charges)</span>
                            <input type="hidden" id="amount_in_words" name="amount_in_words" required>
                        </td>
                    </tr>
                </table>

                <!-- Bank Account Details -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="60%">
                            <b>Bank Account Details</b><br><br>
                            Account Holder Name: {{ $bankInformation['account_holder'] ?? 'N/A' }}<br>
                            Bank: {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                            Account Number: {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                            IFSC Code: {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                            @if(!empty($bankInformation['swift_code']))
                            Swift Code: {{ $bankInformation['swift_code'] }}<br>
                            @endif
                            @if(!empty($bankInformation['account_holder_address']))
                            Account Holder Address: {{ $bankInformation['account_holder_address'] }}<br>
                            @endif
                            @if(!empty($bankInformation['bank_address']))
                            Bank Address: {{ $bankInformation['bank_address'] }}<br>
                            @endif
                        </td>
                        <td width="40%"></td>
                    </tr>
                </table>

                <!-- Status, Billable Date, Invoice Type (just before Note) -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="33%">
                            <b>Status :</b> 
                            <select id="status" name="status" class="pdf-form-select" required style="display: inline-block; width: auto; min-width: 130px; margin-left: 5px;">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent To Owner</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            @error('status')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                        <td width="33%">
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
                        <td width="34%">
                            <b>Invoice Type :</b> 
                            <select id="invoice_type" name="invoice_type" class="pdf-form-select" required style="display: inline-block; width: auto; min-width: 120px; margin-left: 5px;">
                                <option value="one-time" {{ old('invoice_type') == 'one-time' ? 'selected' : '' }}>One-Time</option>
                                <option value="recurring" {{ old('invoice_type') == 'recurring' ? 'selected' : '' }}>Recurring</option>
                            </select>
                            @error('invoice_type')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                    <tr id="interval_wrapper" style="display: none;">
                        <td colspan="3" style="padding-top: 8px;">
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

                <!-- Email Settings -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 24px;">
                    <tr>
                        <td>
                            <h6 class="mb-3" style="font-size: 13px; font-weight: 600;">Email Settings</h6>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-bottom: 12px;">
                            <b>Email Subject :</b><br>
                            <input type="text" 
                                   id="email_subject" 
                                   name="email_subject" 
                                   class="pdf-form-input" 
                                   style="margin-top: 6px; width: 100%; max-width: 500px;"
                                   value="{{ old('email_subject', 'Invoice ' . now()->format('F Y')) }}"
                                   placeholder="Uses invoice title by default">
                            @error('email_subject')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b>Email Content :</b><br>
                            <textarea id="email_content" 
                                      name="email_content" 
                                      class="form-control ckeditor" 
                                      rows="10"
                                      style="margin-top: 6px; width: 100%;">{{ old('email_content', $defaultEmailContent ?? '') }}</textarea>
                            @error('email_content')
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
    <div class="alert alert-danger invoice-form-errors" style="position: fixed; top: 80px; right: 20px; z-index: 1001; max-width: 400px;">
        <ul class="mb-0" style="color: #dc3545;">
            @foreach($errors->all() as $error)
                <li style="color: #dc3545;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@endsection

@section('scripts')
{{-- CKEditor 4.22.1: last open-source version with full toolbar. 4.23+ is LTS and requires a license key. --}}
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    const invoiceValidation = @json(__('invoice'));
    const clientsData = @json($allClients->keyBy('id')->toArray());
</script>
<script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
<script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Rich text editor for email content (standard build = full toolbar)
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('email_content', {
                height: 220,
                removePlugins: 'elementspath',
                resize_enabled: false
            });
        }
        // Before submit: sync CKEditor content to textarea
        var form = document.getElementById('invoiceForm');
        if (form) {
            form.addEventListener('submit', function() {
                if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.email_content) {
                    CKEDITOR.instances.email_content.updateElement();
                }
            });
        }
        // Sync email subject from invoice title on load
        var titleEl = document.getElementById('invoice_title');
        var subjectEl = document.getElementById('email_subject');
        if (titleEl && subjectEl) {
            subjectEl.value = titleEl.value;
        }
        // Show remove button on hover for line items
        var lineItemsBody = document.getElementById('lineItemsBody');
        if (lineItemsBody) {
            lineItemsBody.addEventListener('mouseenter', function(e) {
                if (e.target.closest('tr')) {
                    var removeBtn = e.target.closest('tr').querySelector('button[onclick*="removeLineItem"]');
                    if (removeBtn) removeBtn.style.display = 'inline-block';
                }
            }, true);
            lineItemsBody.addEventListener('mouseleave', function(e) {
                if (e.target.closest('tr')) {
                    var removeBtn = e.target.closest('tr').querySelector('button[onclick*="removeLineItem"]');
                    if (removeBtn) removeBtn.style.display = 'none';
                }
            }, true);
        }
    });
</script>
@endsection
