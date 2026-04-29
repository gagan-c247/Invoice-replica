<div class="accordion-item">
    <button type="button" class="accordion-header">
        <span>Recurring Invoice Settings</span>
        {{-- <i class="icon">+</i> --}}
        <span class="icon iconify" data-icon="material-symbols:expand-circle-down-outline-rounded" style="font-size: 25px;">+</span>
    </button>

        @php
            $statusValue = old('status', $invoice->status ?? '');
            $billableDateValue = old(
                'billable_date',
                isset($invoice->billable_date)
                    ? \Carbon\Carbon::parse($invoice->billable_date)->format('Y-m-d')
                    : ''
            );
            $invoiceTypeValue = old('invoice_type', ($invoice ?? null)?->invoice_type ?: 'one-time');
            $intervalValue = old('interval', $invoice->interval ?? '');
            $intervalCycleValue = old(
                'interval_cycle',
                // Always show the originally selected total cycles in the dropdown.
                // `cycles_remaining` is dynamic and will decrease over time.
                data_get($invoice->recurrence ?? [], 'cycles_remaining') ?? ''
            );

        @endphp

    <div class="accordion-body">
        <div class="row">
            <div class="col-md-6">
                <label for="email_subject"><b>Invoice Type</b></label>
                <select id="invoice_type" name="invoice_type" class="js-select2" required style="display: inline-block; width: auto; min-width: 120px;">
                    <option value="" disabled {{ $invoiceTypeValue == '' ? 'selected' : '' }}>Select Type</option>
                    <option value="one-time" {{ $invoiceTypeValue == 'one-time' ? 'selected' : '' }}>One-Time</option>
                    <option value="recurring" {{ $invoiceTypeValue == 'recurring' ? 'selected' : '' }}>Recurring</option>
                </select>
                @error('invoice_type')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6" id="interval_wrapper" style="{{ $invoiceTypeValue == 'recurring' ? '' : 'display: none;' }}">
                <label for="email_subject"><b>Interval</b></label>
                <select id="interval" name="interval" class="js-select2" required style="display: inline-block; width: auto; min-width: 120px;">
                    <option value="" disabled {{ $intervalValue == '' ? 'selected' : '' }}>Select Interval</option>
                    <option value="weekly" {{ $intervalValue == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ $intervalValue == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="fifteen_days" {{ $intervalValue == 'fifteen_days' ? 'selected' : '' }}>Every 15 Days</option>
                    <option value="yearly" {{ $intervalValue == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
                @error('interval')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            {{-- <div class="col-md-4" id="billable_date_wrapper" style="{{ $invoiceTypeValue == 'recurring' ? '' : 'display: none;' }}">
                <label for="billable_date"><b>Billable Date</b></label>
                <input type="date" id="billable_date" name="billable_date" class="form-control" value="{{ $billableDateValue }}" required>
                @error('billable_date')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div> --}}

            <div class="col-md-12" id="billing_dynamic_wrapper" style="{{ $invoiceTypeValue == 'recurring' ? '' : 'display:none;' }}">

                {{-- WEEKLY --}}
                <div id="weekly_section" class="d-none">
                    <label><b>Select Days</b></label>
                    <div class="d-flex flex-wrap gap-3 mt-2">
                        @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                            <label class="day-box">
                                <input type="radio" name="week_day" value="{{ $day }}" {{ data_get($invoice->recurrence ?? [], 'week_day') == $day ? 'checked' : '' }}>
                                <span>{{ $day }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- MONTHLY --}}
                <div id="monthly_section" class="d-none">
                    <div class="row">
                        <div class="col-md-6">
                            <label><b>Select Day of Month</b></label>
                            <select name="monthly_date" class="js-select2">
                                <option value="">Select Day</option>
                                @for ($i = 1; $i <= 31; $i++)
                                    <option value="{{ $i }}" {{ (string) data_get($invoice->recurrence ?? [], 'day') === (string) $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>

                {{-- YEARLY --}}
                <div id="yearly_section" class="d-none">
                    <div class="row">
                        <div class="col-md-6">
                            <label><b>Select Month</b></label>
                            <select name="yearly_month" class="js-select2">
                                <option value="">Select Month</option>
                                @foreach(range(1,12) as $month)
                                    <option value="{{ $month }}" {{ (string) data_get($invoice->recurrence ?? [], 'month') === (string) $month ? 'selected' : '' }}>
                                        {{ date('F', mktime(0,0,0,$month,1)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label><b>Select Day</b></label>
                            <select name="yearly_date" class="js-select2">
                                <option value="">Select Day</option>
                                @for ($i = 1; $i <= 31; $i++)
                                    <option value="{{ $i }}" {{ (string) data_get($invoice->recurrence ?? [], 'day') === (string) $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Interval Cycle (show after selecting interval + day/month + invoice date) --}}
            <div class="col-md-6 mt-3" id="interval_cycle_wrapper" style="display:none;">
                <label for="interval_cycle"><b>Interval Cycle</b></label>
                <select id="interval_cycle"
                        name="interval_cycle"
                        class="js-select2"
                        style="display: inline-block; width: auto; min-width: 120px;">
                    <option value="" disabled {{ $intervalCycleValue === '' ? 'selected' : '' }}>Select Cycle</option>
                    @for ($i = 1; $i <= 50; $i++)
                        <option value="{{ $i }}" {{ (string)$intervalCycleValue === (string)$i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('interval_cycle')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>
