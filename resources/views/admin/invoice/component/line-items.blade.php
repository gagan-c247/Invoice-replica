<div class="accordion-item active">
    <button type="button" class="accordion-header">
        <span>Description</span>
        <span class="icon iconify"
              data-icon="material-symbols:expand-circle-down-outline-rounded"
              style="font-size:25px;"></span>
    </button>

    <div class="accordion-body">

        <div class="card border-0 shadow-sm rounded-4 p-4">

            {{-- Header --}}
            {{-- <div class="row g-2 fw-semibold text-white mb-3">

                <div class="col-md-8">
                    <div class="p-3 rounded-3" style="background:#8e7bb5;">
                        Description <span class="text-danger">*</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 text-end" style="background:#8e7bb5;">
                        Amount (USD) <span class="text-danger">*</span>
                    </div>
                </div>

                <div class="col-md-1">
                    <div class="p-3 rounded-3 text-center" style="background:#8e7bb5;">
                        Action
                    </div>
                </div>

            </div> --}}

            {{-- Body --}}
            <div id="lineItemsBody">

                @php
                    $oldItems = old('invoice_items');
                    $items = $oldItems ?? ($invoice->invoice_items ?? []);
                @endphp

                @if(!empty($items) && count($items) > 0)

                    @foreach($items as $index => $item)
                    <div class="row g-2 mb-3 line-item-row align-items-start pb-3" style="{{ $loop->first ? '' : 'border-top:1px solid #dddddd' }}">
                        <div class="col-md-1">
                            <div class="line-item-index">
                                <span>{{ $loop->iteration }}</span>
                            </div>
                        </div>
                        {{-- Description --}}
                        <div class="col-md-8">
                            <textarea
                                name="invoice_items[{{ $index }}][description]"
                                class="form-control item-description item-description-{{ $index }}"
                                id="item-description-{{ $index }}"
                                rows="8"
                                required>{{ $item['description'] ?? '' }}</textarea>

                            @error("invoice_items.$index.description")
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Amount --}}
                        <div class="col-md-2 input-wrapper-2">
                            <div class="input-wrapper">
                                <span class="prefix">$</span>
                                <input type="text"
                                    name="invoice_items[{{ $index }}][amount]"
                                    value="{{ cleanAmount($item['amount'] ?? 0) }}"
                                    class="form-control item-amount-1"
                                    placeholder="Amount (USD)"
                                    required>
                            </div>

                            @error("invoice_items.$index.item_amount")
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Action --}}
                        <div class="col-md-1 pt-2">
                            @if($loop->iteration > 1)
                                <button type="button"
                                    class="btn btn-sm btn-danger w-100"
                                    onclick="removeLineItem(this)"
                                    data-bs-toggle="tooltip"
                                    title="Remove Description Row">
                                    <span class="iconify"
                                        data-icon="mdi:trash-can-outline"
                                        style="font-size:18px;"></span>
                                </button>
                            @endif
                        </div>

                    </div>
                    @endforeach

                @else

                {{-- Default Row --}}
                <div class="row g-2 mb-3 line-item-row align-items-start">
                    <div class="col-md-1">
                        <div class="line-item-index">
                            <span>1</span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <textarea
                        name="invoice_items[0][description]"
                        class="form-control item-description item-description-0"
                        id="item-description-0"
                        rows="8"
                        required></textarea>
                    </div>
                    <div class="col-md-3 input-wrapper-2">
                       <div class="input-wrapper">
                           <span class="prefix">$</span>
                           <input type="text" class="item-amount-1 form-control"
                           name="invoice_items[0][amount]" placeholder="Amount (USD)">
                       </div>
                   </div>
                    <div class="col-md-1"></div>
                </div>

                @endif

            </div>

            {{-- Controls --}}
            <div class="row mt-4 align-items-center">

                <div class="col-md-6">
                    <label class="d-flex align-items-center gap-2 fw-semibold">
                        <input type="checkbox"
                               name="discount_allowed"
                               id="discount_allowed" {{ old('discount_allowed', $invoice->discount ?? false) ? 'checked' : '' }}>

                        Do you want to allow discount in the invoice?
                    </label>
                </div>

                <div class="col-md-6">

                    <button type="button"
                            class="btn btn-secondary w-100"
                            onclick="addLineItem()">
                        Add New Description
                    </button>

                </div>

            </div>

            {{-- Summary --}}
            <div class="row mt-4">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span id="subtotalDisplay">{{ old('subtotal', $invoice->subtotal ?? '$0.00') }}</span>
                        <input type="hidden" id="subtotal" name="subtotal" value="{{ old('subtotal', $invoice->subtotal ?? '') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="discount-row" style="{{ old('discount_allowed', $invoice->discount ?? false) ? 'display:block;' : 'display:none;' }}">
                        <div class="d-flex justify-content-between align-items-end">
                            <span>Discount Note</span>
                            <div class="ms-auto currency-field-discount" style="max-width:260px; width:100%;">
                                <input
                                    type="text"
                                    name="discount_note"
                                    id="discount_note"
                                    class="form-control"
                                    placeholder="Optional note about the discount"
                                    value="{{ isset($invoice->discount_note) && $invoice->discount_note ? $invoice->discount_note : old('discount_note', '') }}"
                                    {{  old('discount_allowed', $invoice->discount ?? false) ? '' : 'disabled' }}
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="discount-row" style="{{ old('discount_allowed', $invoice->discount ?? false) ? 'display:block;' : 'display:none;' }}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Discount (USD)</span>
                            <div class="ms-auto currency-field-discount" style="max-width:160px; width:100%;">
                                <div class="input-wrapper">
                                    <span class="prefix">$</span>
                                    <input
                                        type="number"
                                        id="discount"
                                        name="discount"
                                        class="amount-input form-control"
                                        placeholder="0.00"
                                        value="{{ isset($invoice->discount) && $invoice->discount ? formatAmount($invoice->discount) : old('discount', '') }}"
                                        {{  old('discount_allowed', $invoice->discount ?? false) ? '' : 'disabled' }}
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between fw-bold fs-4 mt-3">
                        <span>Total</span>
                        <span id="totalDisplay"> ${{ old('total_amount', $invoice->total_amount ?? '$0.00') }}</span>
                        <input type="hidden"
                               id="total_amount"
                               name="total_amount" value="{{ old('total_amount', formatAmount($invoice->total_amount ?? 0)) }}">
                    </div>

                </div>

            </div>

            {{-- Amount In Words --}}
            <div class="mt-4">
                The total amount in words:
                <strong id="amountInWordsDisplay">
                    {{ old('amount_in_words', $invoice->amount_in_words ?? 'Zero Dollars Only') }}
                </strong>

                <input type="hidden"
                       id="amount_in_words"
                       name="amount_in_words"
                       value="{{ old('amount_in_words', $invoice->amount_in_words ?? '') }}">
            </div>

        </div>

    </div>
</div>
