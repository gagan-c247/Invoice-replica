@extends('admin.dashboard.layout', ['title' => isset($invoice) ? 'Edit Invoice' : 'Generate Invoice'])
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
        top: 19px;
        position: relative;
        bottom: 0;
        left: 0;
        right: 0;
        /* background: rgba(255, 255, 255, 0.95); */
        /* border-top: 1px solid #ddd; */
        padding: 12px 20px;
        text-align: right;
        /* box-shadow: 0 -2px 10px rgba(0,0,0,0.1); */
        z-index: 1000;
        opacity: 0.7;
        transition: opacity 0.3s;
    }



    .form-actions-bar:hover {
        opacity: 1;
    }

    .form-actions-bar .btn {
        min-width: 140px;
        padding: 8px 20px;
        font-size: 14px;
        font-weight: 500;
        border-radius: 4px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .form-actions-bar .btn {
        min-width: 100px;
        padding: calc(0.5rem + 0.1rem) 1rem;
        border-radius: 4px;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .form-actions-bar .btn-outline {
        background-color: transparent;
        border-color: #4F378B;
        color: #4F378B;
    }

    .form-actions-bar .btn-outline:hover {
        background-color: #D0BCFF;
        color: #4F378B;
        border-color: #4F378B;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(79, 55, 139, 0.3);
    }

    .form-actions-bar .btn-secondary {
        border-color: #4F378B;
        background-color: rgba(79, 55, 139, 0.1);
        color: #4F378B;
    }

    .form-actions-bar .btn-secondary:hover {
        background-color: #4F378B;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(79, 55, 139, 0.3);
    }

    .form-actions-bar .btn:active {
        transform: translateY(0);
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

    /* Select2 (Project dropdown) - keep it inline and sized nicely on this PDF-style form */
    .project-select2-wrap {
        display: inline-block;
        width: 280px;
        min-width: 280px;
        margin-left: 8px;
        vertical-align: middle;
    }

    /* Ensure breadcrumb is visible */
    .body-wrapper .breadcrumb-area {
        margin-bottom: 20px;
    }
    b, strong {
        font-weight: 800;
    }

    .form-control {
        display: block;
        width: 100%;
        height: 44px;
        padding: .5rem;
        font-family: Outfit,serif;
        font-size: .875rem;
        font-weight: 400;
        line-height: 1.25rem;
        color: #807c8b;
        appearance: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid;
        border-color: #dadce0;
        border-radius: 8px;
        transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
    }

    .form-control:focus {
        color: #807c8b;
        background-color: #fff;
        border-color: #ded0ff;
        outline: 0;
        box-shadow: 0 0 0 .25rem #f3eeff;
    }
    td{
        font-size: 13px;
    }

    table td { vertical-align: top; }
    .error-space { min-height: 16px; }

    .date-field {
        cursor: pointer;
    }

    .material-symbols--info-rounded {
        display: inline-block;
        width: 16px;
        height: 16px;
        --svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23000' d='M12.713 16.713Q13 16.425 13 16v-4q0-.425-.288-.712T12 11t-.712.288T11 12v4q0 .425.288.713T12 17t.713-.288m0-8Q13 8.425 13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9t.713-.288M12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22'/%3E%3C/svg%3E");
        background-color: currentColor;
        -webkit-mask-image: var(--svg);
        mask-image: var(--svg);
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-size: 100% 100%;
        mask-size: 100% 100%;
        cursor: pointer;
    }
</style>

<main class="body-wrapper">
    @if(isset($invoice))
        <x-admin.breadcrumb :items="[
            ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
            ['label' => 'Update Invoice', 'url' => '#', 'active' => true],
        ]" />
    @else
        <x-admin.breadcrumb :items="[
            ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
            ['label' => 'Generate Invoice', 'url' => '#', 'active' => true],
        ]" />
    @endif
    <div class="page-wrapper">
        <form id="invoiceForm" class="dataForm" action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store-form') }}" method="POST">
            @csrf
            @if(isset($invoice))
                @method('put')
            @endif

            <div class="invoice-container">

                <!-- Logo -->
                <div class="logo" style="margin-bottom: 20px; text-align: end;">
                    @if(!empty($company['logo']))
                        <img src="{{ $company['logo'] }}" style="max-height: 50px; max-width: 220px;" alt="Logo">
                    @else
                        <h2>Your Logo</h2>
                    @endif
                    <span style="display: block;"><a href="{{ $company['url'] ?? '#' }}" target="_blank">{{ $company['url'] }}</a> <br> {{ $company['email'] }}</span>
                </div>

                <!-- Project, FROM & TO (FROM vertically aligned with Project, TO side by side) -->
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                    <tr>
                        <td style="vertical-align: top; padding-right: 10px;">
                            <b><span style="display: inline-block; width: 100px;">Project <span style="color: #dc3545;">*</span> :
                                <span class="material-symbols--info-rounded" data-bs-toggle="tooltip" title="Project not found? Create the client, link it to the project, and then proceed with invoice creation."></span>
                            </span></b>
                            <div class="project-select2-wrap">
                                <select id="project_id" name="project_id" class="js-select2" required data-placeholder="Select Project">
                                    <option value="" selected disabled>Select Project</option>
                                    @foreach ($allProject as $project)
                                        <option value="{{ $project->id }}"
                                            data-short-code="{{ $project->short_code }}"
                                            data-client-id="{{ $project->client_id }}"
                                            {{ (isset($invoice) && $invoice->project_id == $project->id) || old('project_id') == $project->id ? 'selected' : '' }}
                                            {{ (isset($invoice) && $invoice->project_id != $project->id) ? 'disabled' : '' }}
                                            {{ $project->status == 'inactive' ? 'disabled' : '' }}
                                            >
                                            {{ $project->project_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </td>
                        <td style="vertical-align: top;"></td>
                    </tr>
                    {{-- <tr>
                        <td style="width: 100px; vertical-align: top; padding-right: 10px; padding-top: 15px;">
                            <b><span style="display: inline-block; width: 70px;">FROM :</span></b>
                            <div class="box from-to-box" style="padding: 0; min-height: auto;">
                                <div class="address-block">
                                    <b>{{ $company['name'] }}</b><br>
                                    {{ $company['address'] }}<br>
                                    {{ $company['city_state_country'] }}<br>
                                    {{ $company['email'] }}<br>
                                </div>
                            </div>
                        </td>
                        <td width="50%" style="vertical-align: top; text-transform: capitalize; padding-top: 15px;">
                            <div class="box from-to-box" style="padding: 0; min-height: auto;">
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
                    </tr> --}}
                </table>

                <!-- Invoice Title Display (Centered) -->
                <div id="invoiceTitleDisplay" style="text-align: center; margin: 20px 0; display: block;">
                    <h4 id="invoiceTitleHeading" style="margin: 0; font-size: 18px; font-weight: 600; color: #333;">{{ old('invoice_title', 'Invoice ' . now()->format('F Y')) }}</h4>
                </div>

                <!-- Invoice Info -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="30%" style="vertical-align: top; padding-right: 10px;">
                            <b>Invoice Date <span style="color: #dc3545;">*</span> :</b>
                            <input type="date"
                                   id="invoice_date"
                                   name="invoice_date"
                                   class="form-control date-field"
                                   required
                                   placeholder="Select invoice date"
                                   value="{{ isset($invoice->invoice_date) ? $invoice->invoice_date->format('Y-m-d') : old('invoice_date', date('Y-m-d')) }}">
                                <input type="hidden"
                                   id="invoice_title"
                                   name="invoice_title"
                                   class="pdf-form-input"
                                   required
                                   readonly
                                   placeholder="Invoice title will be auto-generated"
                                   style="display: inline-block; width: auto; min-width: 300px; margin-left: 5px; cursor: default;"
                                   value="{{ isset($invoice->invoice_title) ? $invoice->invoice_title : old('invoice_title', 'Invoice ' . now()->format('F Y')) }}"
                                   />
                        </td>
                        <td width="70%" style="vertical-align: top; padding-right: 10px;"></td>
                    </tr>
                </table>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="65%" style="vertical-align: top; padding-right: 10px;">
                            {{-- Client Information Added  --}}
                            <div style="line-height: normal">
                                <b>Invoice To :</b>
                                <br>
                                <span id="clientPlaceholder" style="color: #999; {{ isset($invoice) ? 'display: none;' : '' }}">Select project above</span>
                                <b id="clientName">{!! isset($invoice) ? $invoice->client_snapshot['name'] : old('client_name', '') !!}</b><br>
                                <span id="clientAddress"> {!! isset($invoice) ? '<b>Address : </b>'.$invoice->client_snapshot['address'] : old('client_address', '')  !!} </span><br>
                                <span id="clientEmail">{!! isset($invoice) ? '<b>Email : </b>'.$invoice->client_snapshot['email'] : old('client_email', '') !!}</span><br>
                                <span id="clientPhone">{!! isset($invoice) ? '<b>Phone : </b>'.$invoice->client_snapshot['phone'] : old('client_phone', '') !!} </span>
                            </div>
                        </td>
                        <td  width="35%" style="vertical-align: top; padding-right: 10px;">
                            <b>Business # :</b> <span>{{ $company['gst_number'] ?? '' }}</span> <br>
                            <b>SAC Code :</b>
                            <span style="display: inline-block; margin-left: 5px;">{{ old('sac_code', $bankInformation['sac_code'] ?? 'N/A') }}</span>
                            <input type="hidden"
                                   id="sac_code"
                                   name="sac_code"
                                   value="{{ old('sac_code', $bankInformation['sac_code'] ?? '') }}">
                             <br>
                            <b>Invoice # : </b> <span id="invoiceNumberPreview"> {{ $previewInvoiceNumber }}</span>
                        </td>
                    </tr>
                </table>

                {{-- <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                     <tr>
                        <td width="69%"></td>
                        <td width="25%"></td>
                        <td width="5%" style="text-align: right;">
                            <button type="button"
                                    class="btn btn-sm btn-secondary"
                                    onclick="addLineItem()"
                                    data-bs-toggle="tooltip"
                                    title="Add Next Item Raw"
                                    style="font-size: 1rem">
                                <span class="iconify me-1" data-icon="material-symbols:add-2" data-inline="false"></span>
                            </button>
                        </td>
                        <td width="1%"></td>
                    </tr>
                </table> --}}
                <!-- Items -->
                <table style="width: 100%; margin-top: 20px;">
                    <thead>
                        <tr>
                            <th width="60%" style="text-align: left; border-bottom: 1px solid #ccc; padding: 8px; background: #9284b3; color: white;">Description&nbsp;<span style="color: #dc3545;">*</span></th>
                            <th width="35%" style="text-align: right; border-bottom: 1px solid #ccc; padding: 8px; background: #9284b3; color: white;">Amount (USD) &nbsp;<span style="color: #dc3545;">*</span></th>
                            <th width="5%" style="text-align: center; border-bottom: 1px solid #ccc; padding: 8px; background: #9284b3; min-width: 50px; color: white;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="lineItemsBody">
                        @php
                            $oldItems = old('invoice_items');
                            $items = $oldItems ?? ($invoice->invoice_items ?? []);
                        @endphp
                        @if(!empty($items) && count($items) > 0)

                            @foreach($items as $index => $item)
                                <tr class="line-item-row">
                                    <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                        <input type="text"
                                            name="invoice_items[{{ $index }}][description]"
                                            value="{{ $item['description'] ?? '' }}"
                                            class="form-control item-description"
                                            required
                                            {{-- placeholder="Item description" --}}
                                            />

                                        @error("invoice_items.$index.description")
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </td>

                                    <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; text-align: right;">
                                        <input type="number"
                                            step="0.01"
                                            name="invoice_items[{{ $index }}][amount]"
                                            value="{{ $item['amount'] ?? '' }}"
                                            class="form-control item-amount"
                                            required
                                            onkeyup="calculateTotals()"
                                            {{-- placeholder="0.00" --}}
                                            style="text-align: right; width: 100%;">

                                        @error("invoice_items.$index.amount")
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </td>

                                    <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: middle; text-align: center;">
                                        <button type="button"
                                                class="btn btn-sm btn-danger"
                                                onclick="removeLineItem(this)"
                                                data-bs-toggle="tooltip"
                                                data-bs-title="Remove item"
                                                data-bs-placement="top"
                                                style="padding: 6px 10px; font-size: 14px; background: #dc3545; border: 1px solid #dc3545; color: #fff; border-radius: 4px; cursor: pointer; transition: all 0.3s; min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                                                onmouseover="this.style.background='#c82333'; this.style.borderColor='#c82333';"
                                                onmouseout="this.style.background='#dc3545'; this.style.borderColor='#dc3545';">
                                            <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false" style="font-size: 18px;"></span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                        @else

                            {{-- Default Blank Row --}}
                            <tr class="line-item-row">
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">
                                    <input type="text"
                                        name="invoice_items[0][description]"
                                        class="form-control item-description"
                                        required
                                        {{-- placeholder="Item description" --}}
                                        />
                                </td>

                                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">
                                    <input type="number"
                                        step="0.01"
                                        name="invoice_items[0][amount]"
                                        class="form-control item-amount"
                                        required
                                        onkeyup="calculateTotals()"

                                        {{-- placeholder="0.00" --}}
                                        style="text-align: right; width: 100%;">
                                </td>

                                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: center;">
                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="removeLineItem(this)"
                                            data-bs-toggle="tooltip"
                                            data-bs-title="Remove Description Raw"
                                            data-bs-placement="top"
                                            style="padding: 6px 10px; font-size: 14px; background: #dc3545; border: 1px solid #dc3545; color: #fff; border-radius: 4px; cursor: pointer; transition: all 0.3s; min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#c82333'; this.style.borderColor='#c82333';"
                                            onmouseout="this.style.background='#dc3545'; this.style.borderColor='#dc3545';">
                                        <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false" style="font-size: 18px;"></span>
                                    </button>
                                </td>
                            </tr>

                        @endif
                    </tbody>
                </table>
                {{-- <div style="margin-top: 10px; text-align: right;">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addLineItem()" data-bs-toggle="tooltip" data-bs-title="Add Item" data-bs-placement="top">
                        <span class="iconify me-1" data-icon="material-symbols:add" data-inline="false"></span>
                        Add Item
                    </button>
                </div> --}}
                @if($errors->has('invoice_items'))
                    <div class="text-danger small mt-2">{{ $errors->first('invoice_items') }}</div>
                @endif

                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                     <tr>
                        <td width="60%"></td>
                        <td width="40%" style="text-align: right;">
                            <button type="button"
                                    class="btn btn-sm btn-secondary"
                                    onclick="addLineItem()"
                                    data-bs-toggle="tooltip"
                                    title=" Click to add next description or use enter key"
                                    style="font-size: 1rem; display: block; width: 100%;">
                                <span class="iconify me-1" data-icon="material-symbols:add-2" data-inline="false"></span>
                            </button>
                        </td>
                        <td width="1%"></td>
                    </tr>
                </table>

                <!-- Summary -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="50%"></td>
                        <td width="25%">Subtotal</td>
                        <td width="25%" style="text-align: right;">
                            USD <span id="subtotalDisplay">0.00</span>
                            <input type="hidden" id="subtotal" name="subtotal" required>
                        </td>
                        <td width="2%"></td>
                    </tr>
                    {{-- <tr id="discountRow" style="display: none;">
                        <td></td>
                        <td>Discount (-)</td>
                        <td style="text-align: right;">
                            USD <span id="discountDisplay">0.00</span>
                        </td>
                    </tr> --}}
                </table>

                <!-- Discount Input (PDF Style) -->
                @php
                    $discountValue = isset($invoice->discount) ? old('discount', round($invoice->discount,2)) : null;
                    $discountNoteValue = old('discount_note', $invoice->discount_note ?? '');
                    $currency = $invoice->currency ?? 'USD';
                    $totalValue = old('total_amount', $invoice->total_amount ?? 0);
                    $amountWords = old(
                        'amount_in_words',
                        $invoice->amount_in_words ?? "ZERO {$currency} ONLY (excluding transaction charges)"
                    );
                @endphp
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <tr>
                        <td width="50%"></td>
                        <td width="25%">
                            <b>Discount (Amount in {{ $invoice->currency ?? 'USD' }}) :</b>
                        </td>
                        <td width="25%" style="text-align: right;">
                            <input type="number"
                                step="0.01"
                                min="0"
                                id="discount"
                                name="discount"
                                class="form-control"
                                value="{{ $discountValue }}"
                                onkeyup="calculateTotals()"
                                style="text-align: right;">

                            @error('discount')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>

                    <tr id="discountNoteRow">
                        <td width="50%"></td>
                        <td width="25%">
                            <b>Discount Note :</b>
                        </td>
                        <td width="25%" style="text-align: right;">
                            <input type="text"
                                id="discount_note"
                                name="discount_note"
                                class="form-control"
                                maxlength="100"
                                value="{{ $discountNoteValue }}"
                                placeholder="(Optional)"
                                style="text-align: right;">

                            @error('discount_note')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                        <td width="2%"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="font-weight: bold;">Total</td>
                        <td style="text-align: right; font-weight: bold;">
                            {{ $currency }}
                            <span id="totalDisplay">{{ number_format($totalValue, 2) }}</span>
                            <input type="hidden"
                                id="total_amount"
                                name="total_amount"
                                value="{{ $totalValue }}"
                                required>
                        </td>
                        <td></td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td>
                            The total amount in words:
                            <span id="amountInWordsDisplay" style="font-weight: bold;">
                                {!! wordwrap($amountWords,50,'<br>') !!}
                            </span>
                            <input type="hidden"
                                id="amount_in_words"
                                name="amount_in_words"
                                value="{{ $amountWords }}"
                                required>
                        </td>
                    </tr>
                </table>
                <!-- Bank Account Details -->
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="60%">
                            <b>Bank Account Details</b><br>
                            <b>Account Holder Name :</b> {{ $bankInformation['account_holder'] ?? 'N/A' }}<br>
                            <b>Bank :</b> {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                            <b>Account Number :</b> {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                            <b>IFSC Code :</b> {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                            @if(!empty($bankInformation['swift_code']))
                            <b>Swift Code :</b> {{ $bankInformation['swift_code'] }}<br>
                            @endif
                            @if(!empty($bankInformation['account_holder_address']))
                            <b>Account Holder Address :</b> {{ $bankInformation['account_holder_address'] }}<br>
                            @endif
                            @if(!empty($bankInformation['bank_address']))
                            <b>Bank Address :</b> {{ $bankInformation['bank_address'] }}<br>
                            @endif
                        </td>
                        <td width="40%"></td>
                    </tr>
                </table>

                <!-- Status, Billable Date, Invoice Type (just before Note) -->
                @php
                    $statusValue = old('status', $invoice->status ?? '');
                    $billableDateValue = old(
                        'billable_date',
                        isset($invoice->billable_date)
                            ? \Carbon\Carbon::parse($invoice->billable_date)->format('Y-m-d')
                            : ''
                    );
                    $invoiceTypeValue = old('invoice_type', $invoice->invoice_type ?? '');
                    $intervalValue = old('interval', $invoice->interval ?? '');
                @endphp
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr style="vertical-align: top;">
                        <td width="33%" style="vertical-align: top; padding-right: 8px;">
                            <b>Status <span style="color: #dc3545;">*</span> :</b>

                            <div style="margin-top: 4px;">
                                <select id="status" name="status" class="js-select2" required
                                    style="display: inline-block; width: auto; min-width: 130px;">
                                    {{-- <option value="" disabled {{ $statusValue == '' ? 'selected' : '' }}>Select Status</option> --}}
                                    <option value="draft" {{ $statusValue == 'draft' ? 'selected' : 'selected' }}>Draft</option>
                                    <option value="sent" {{ $statusValue == 'sent' ? 'selected' : '' }}>Sent To Owner</option>
                                    <option value="approved" {{ $statusValue == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="paid" {{ $statusValue == 'paid' ? 'selected' : '' }}>Paid</option>
                                </select>

                                <div style="min-height:16px;">
                                    @error('status')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </td>

                        <td width="33%" style="vertical-align: top; padding-right: 8px;">
                            <b>Billable Date :</b>

                            <div style="margin-top: 4px;">
                                <input type="date"
                                    id="billable_date"
                                    name="billable_date"
                                    class="form-control date-field"
                                    value="{{ $billableDateValue }}"
                                    />

                                <div style="min-height:16px;">
                                    @error('billable_date')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </td>

                        <td width="34%" style="vertical-align: top; padding-right: 8px;">
                            <b>Invoice Type <span style="color: #dc3545;">*</span> :</b>

                            <div style="margin-top: 4px;">
                                <select id="invoice_type" name="invoice_type" class="js-select2" required
                                    style="display: inline-block; width: auto; min-width: 120px;">
                                    <option value="" disabled {{ $invoiceTypeValue == '' ? 'selected' : '' }}>Select Type</option>
                                    <option value="one-time" {{ $invoiceTypeValue == 'one-time' ? 'selected' : 'selected' }}>One-Time</option>
                                    <option value="recurring" {{ $invoiceTypeValue == 'recurring' ? 'selected' : '' }}>Recurring</option>
                                </select>

                                <div style="min-height:16px;">
                                    @error('invoice_type')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr id="interval_wrapper"
                        style="vertical-align: top; {{ $invoiceTypeValue == 'recurring' ? '' : 'display: none;' }}">

                        <td style="padding-top: 8px; vertical-align: top;">
                            <b>Interval :</b>

                            <div style="margin-top: 4px;">
                                <select id="interval" name="interval" class="js-select2"
                                    style="display: inline-block; width: auto; min-width: 120px;">
                                    <option value="daily" {{ $intervalValue == 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly" {{ $intervalValue == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ $intervalValue == 'monthly' ? 'selected' : '' }}  {{ $intervalValue == '' ? 'selected' : '' }}>Monthly</option>
                                    <option value="yearly" {{ $intervalValue == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                </select>

                                <div style="min-height:16px;">
                                    @error('interval')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </td>

                        <td colspan="2"></td>
                    </tr>
                </table>

                <!-- Note (PDF Style) -->
                @php
                    $noteValue = old('note', $invoice->note ?? '');
                @endphp

                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td>
                            <b>Note :</b><br>
                            <textarea id="note"
                                    name="note"
                                    class="form-control"
                                    rows="2"
                                    style="margin-top: 5px; width: 100%;">{{ $noteValue }}</textarea>

                            @error('note')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                </table>

                <!-- Email Settings -->
                @php
                    $emailSubjectValue = old(
                        'email_subject',
                        $invoice->email_subject
                            ?? ('Invoice ' . ($invoice->invoice_title ?? now()->format('F Y')))
                    );

                    $emailContentValue = old(
                        'email_content',
                        $invoice->email_content
                            ?? ($defaultEmailContent ?? '')
                    );
                @endphp

                <table style="width: 100%; border-collapse: collapse; margin-top: 24px;">
                    <tr>
                        <td>
                            <h6 class="mb-3" style="font-size: 13px; font-weight: 600;">Email Settings</h6>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-bottom: 12px;">
                            <b>Subject :</b><br>
                            <input type="text"
                                id="email_subject"
                                name="email_subject"
                                class="form-control"
                                style="margin-top: 6px; width: 100%;"
                                value="{{ $emailSubjectValue }}"
                                placeholder="Uses invoice title by default">

                            @error('email_subject')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <b> Content :</b><br>
                            <textarea id="email_content"
                                    name="email_content"
                                    class="form-control"
                                    rows="10"
                                    style="margin-top: 6px; width: 100%;">{!! $emailContentValue !!}</textarea>

                            @error('email_content')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </td>
                    </tr>
                </table>
                <div class="form-actions-bar">
                    {{-- <a href="{{ route('invoices.index') }}" class="btn btn-outline" style="margin-right: 10px;">
                        Cancel
                    </a> --}}
                    <button type="submit" form="invoiceForm" class="btn btn-secondary">
                        <span class="spinner" style="display: none;"></span>
                        {{ isset($invoice) ? 'Update Invoice' : 'Create Invoice'}}
                    </button>

                     <button type="submit" name="save_and_preview" value="save_and_preview" form="invoiceForm" class="btn btn-secondary">
                        <span class="spinner" style="display: none;"></span>
                        {{ isset($invoice) ? 'Update and Preview Invoice' : 'Create and Preview Invoice'}}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Fixed Form Actions Bar -->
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
<script>
    window.addEventListener("pageshow", function (event) {
        const isBackForward = performance.getEntriesByType("navigation")[0]?.type === "back_forward";

        if (isBackForward && !sessionStorage.getItem("reloaded")) {
            sessionStorage.setItem("reloaded", "true");
            window.location.reload();
        } else {
            sessionStorage.removeItem("reloaded");
        }
    });
</script>
<script>
    const editable = '{{ isset($invoice) ? true : false }}';
</script>
<script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
<script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>

{{-- CKEditor 4.22.1: Standard build with strict toolbar configuration --}}
{{-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> --}}
{{-- <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script> --}}
{{-- <script src="https://cdn.ckeditor.com/ckeditor5/47.5.0/ckeditor5.umd.js"></script>
 --}}

 <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

<script>
    const invoiceValidation = @json(__('invoice'));
    const clientsData = @json($allClients->keyBy('id')->toArray());
    let editorInstance;
        ClassicEditor.create(document.querySelector('#email_content'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link',
                'bulletedList', 'numberedList', '|',
                'blockQuote', 'undo', 'redo'
            ]
        })
        .then(editor => {
            editorInstance = editor;
            // console.log('Editor initialized', editor);
        })
        .catch(error => {
            console.error(error);
        });

</script>
@endsection
