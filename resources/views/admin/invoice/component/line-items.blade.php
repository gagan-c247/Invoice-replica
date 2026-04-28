<div class="accordion-item active">
    <button type="button" class="accordion-header">
        <span class="d-flex align-items-center gap-2">
            <span class="iconify" data-icon="mdi:format-list-bulleted" data-inline="false" style="font-size:18px;"></span>
            Description
        </span>
        <span class="icon iconify" data-icon="material-symbols:expand-circle-down-outline-rounded" style="font-size:22px;"></span>
    </button>

    <div class="accordion-body p-0">

        {{-- ── Column header ─────────────────────────────────────────────── --}}
        <div class="line-items-header">
            <div class="li-col-idx">#</div>
            <div class="li-col-desc">Description <span class="text-danger">*</span></div>
            <div class="li-col-amount">Amount (USD) <span class="text-danger">*</span></div>
            <div class="li-col-action"></div>
        </div>

        {{-- ── Line item rows ─────────────────────────────────────────────── --}}
        <div id="lineItemsBody" class="line-items-body">

            @php
                $oldItems = old('invoice_items');
                $items    = $oldItems ?? ($invoice->invoice_items ?? []);
            @endphp

            @php
                $oldItems = old('invoice_items');
                $items    = $oldItems ?? ($invoice->invoice_items ?? []);
                $hasItems = !empty($items) && count($items) > 0;
                $totalRows = $hasItems ? count($items) : 1;
            @endphp

            @if($hasItems)
                @foreach($items as $index => $item)
                <div class="line-item-row{{ $loop->first ? '' : ' border-top' }}" data-row="{{ $index }}">

                    <div class="li-col-idx">
                        <span class="li-index-badge">{{ $loop->iteration }}</span>
                    </div>

                    <div class="li-col-desc">
                        <textarea
                            name="invoice_items[{{ $index }}][description]"
                            class="form-control item-description item-description-{{ $index }}"
                            id="item-description-{{ $index }}"
                            rows="5"
                            required>{{ $item['description'] ?? '' }}</textarea>
                        @error("invoice_items.$index.description")
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="li-col-amount input-wrapper-2">
                        <div class="li-amount-wrap">
                            <span class="li-currency-prefix">$</span>
                            <input type="text"
                                   name="invoice_items[{{ $index }}][amount]"
                                   value="{{ cleanAmount($item['amount'] ?? 0) }}"
                                   class="form-control item-amount-1 li-amount-input"
                                   placeholder="0.00"
                                   required>
                        </div>
                        @error("invoice_items.$index.item_amount")
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Delete button — always rendered; JS controls visibility --}}
                    <div class="li-col-action">
                        <button type="button"
                                class="btn li-remove-btn"
                                onclick="removeLineItem(this)"
                                data-bs-toggle="tooltip"
                                title="Remove this row"
                                style="{{ $totalRows <= 1 ? 'visibility:hidden;' : '' }}">
                            <span class="iconify" data-icon="mdi:trash-can-outline" data-inline="false" style="font-size:18px;"></span>
                        </button>
                    </div>

                </div>
                @endforeach
            @else
                {{-- Default first row --}}
                <div class="line-item-row" data-row="0">
                    <div class="li-col-idx">
                        <span class="li-index-badge">1</span>
                    </div>
                    <div class="li-col-desc">
                        <textarea
                            name="invoice_items[0][description]"
                            class="form-control item-description item-description-0"
                            id="item-description-0"
                            rows="5"
                            required></textarea>
                    </div>
                    <div class="li-col-amount input-wrapper-2">
                        <div class="li-amount-wrap">
                            <span class="li-currency-prefix">$</span>
                            <input type="text"
                                   name="invoice_items[0][amount]"
                                   class="form-control item-amount-1 li-amount-input"
                                   placeholder="0.00">
                        </div>
                    </div>
                    {{-- Always rendered; hidden when only 1 row --}}
                    <div class="li-col-action">
                        <button type="button"
                                class="btn li-remove-btn"
                                onclick="removeLineItem(this)"
                                data-bs-toggle="tooltip"
                                title="Remove this row"
                                style="visibility:hidden;">
                            <span class="iconify" data-icon="mdi:trash-can-outline" data-inline="false" style="font-size:18px;"></span>
                        </button>
                    </div>
                </div>
            @endif

        </div>{{-- /#lineItemsBody --}}

        {{-- ── Add row button ─────────────────────────────────────────────── --}}
        <div class="line-items-footer">
            <button type="button" class="btn li-add-btn" onclick="addLineItem()">
                <span class="iconify" data-icon="mdi:plus-circle-outline" data-inline="false" style="font-size:18px;"></span>
                Add Description
            </button>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             SUMMARY + DISCOUNT SECTION
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="invoice-summary-section">
            @php
                $invoiceDiscount = isset($invoice) ? (float) ($invoice->discount ?? 0) : 0.0;
                $discountEnabled = old('discount_allowed') ? true : ($invoiceDiscount > 0);
            @endphp

            {{-- Left: Discount toggle --}}
            <div class="summary-left">
                <div class="discount-toggle-card">
                    <label class="discount-toggle-label" for="discount_allowed">
                        <span id="discountAllowedTooltipWrap" class="toggle-switch-tooltip-wrap">
                        <span class="toggle-switch">
                            <input type="checkbox"
                                   name="discount_allowed"
                                   id="discount_allowed"
                                   {{ $discountEnabled ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </span>
                        </span>
                        <span class="toggle-text">
                            <span class="toggle-title">Apply Discount</span>
                            <span class="toggle-hint">Enable to add a discount to the invoice</span>
                        </span>
                    </label>

                    {{-- Discount fields — shown when toggle is ON --}}
                    <div class="discount-fields discount-row"
                         style="{{ $discountEnabled ? '' : 'display:none;' }}">

                        <div class="discount-field-group mt-3">
                            <label class="discount-field-label" for="discount_note">
                                <span class="iconify" data-icon="mdi:note-text-outline" data-inline="false"></span>
                                Discount Note
                            </label>
                            <input type="text"
                                   name="discount_note"
                                   id="discount_note"
                                   class="form-control discount-input"
                                   value="{{ isset($invoice->discount_note) && $invoice->discount_note ? $invoice->discount_note : old('discount_note', '') }}"
                                   {{ $discountEnabled ? '' : 'disabled' }}>
                        </div>

                        <div class="discount-field-group mt-2">
                            <label class="discount-field-label" for="discount">
                                <span class="iconify" data-icon="mdi:tag-minus-outline" data-inline="false"></span>
                                Discount Amount (USD)
                                <span id="discountRequiredStar"
                                      class="text-danger"
                                      style="{{ $discountEnabled ? '' : 'display:none;' }}">
                                    *
                                </span>
                            </label>
                            <div class="li-amount-wrap">
                                <span class="li-currency-prefix">$</span>
                                <input type="number"
                                       id="discount"
                                       name="discount"
                                       class="form-control li-amount-input amount-input"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('discount', isset($invoice) ? cleanAmount($invoice->discount ?? '') : '') }}"
                                       {{ $discountEnabled ? '' : 'disabled' }}>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Totals card --}}
            <div class="summary-right">
                <div class="totals-card">

                    {{-- Subtotal --}}
                    <div class="totals-row">
                        <span class="totals-label">Subtotal</span>
                        <span class="totals-value" id="subtotalDisplay">
                            {{ old('subtotal', isset($invoice->subtotal) ? '$'.number_format((float) $invoice->subtotal, 2) : '$0.00') }}
                        </span>
                        <input type="hidden" id="subtotal" name="subtotal"
                               value="{{ old('subtotal', $invoice->subtotal ?? '') }}">
                    </div>

                    {{-- Discount line (visible when active) --}}
                    <div class="totals-row discount-row totals-discount-row"
                         style="{{ $discountEnabled ? '' : 'display:none;' }}">
                        <span class="totals-label" style="color: #EA3535;">Discount</span>
                        <span class="totals-value discount-display" id="discountDisplay" style="color: #EA3535;">
                            {{ isset($invoice->discount) && $invoice->discount ? '-$'.number_format((float) $invoice->discount, 2) : '-$0.00' }}
                        </span>
                    </div>

                    <div class="totals-divider"></div>

                    {{-- Total --}}
                    <div class="totals-row totals-total-row">
                        <span class="totals-label-total">Total</span>
                        <span class="totals-value-total" id="totalDisplay">
                            {{ old('total_amount', isset($invoice->total_amount) ? '$'.number_format((float) $invoice->total_amount, 2) : '$0.00') }}
                        </span>
                        <input type="hidden" id="total_amount" name="total_amount"
                               value="{{ old('total_amount', formatAmount($invoice->total_amount ?? 0)) }}">
                    </div>

                    {{-- Amount in words --}}
                    <div class="totals-words-row">
                        <span class="iconify" data-icon="mdi:text-box-outline" data-inline="false" style="font-size:14px; flex-shrink:0;"></span>
                        <span id="amountInWordsDisplay">
                            {{ old('amount_in_words', $invoice->amount_in_words ?? 'Zero Dollars Only') }}
                        </span>
                        <input type="hidden" id="amount_in_words" name="amount_in_words"
                               value="{{ old('amount_in_words', $invoice->amount_in_words ?? '') }}">
                    </div>

                </div>
            </div>

        </div>{{-- /.invoice-summary-section --}}

    </div>{{-- /.accordion-body --}}
</div>
