<x:admin.form-modal title="{{ isset($bank) ? 'Edit Bank' : 'Create Bank' }}"
    form-action="{{ isset($bank) ? route('setting.update', $bank->id) : route('setting.store') }}"
    method="{{ isset($bank) ? 'PUT' : 'POST' }}">

    <div class="row">
        {{-- Bank Name --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="bank_name" text="Bank Name" :required="true" />
                <input type="text"
                    id="bank_name"
                    name="bank_name"
                    class="form-control"
                    required
                    value="{{ isset($bank) ? $bank->bank_name : old('bank_name') }}" />
                @error('bank_name')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Bank Address --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="bank_address" text="Bank Address" :required="true" />
                <textarea id="bank_address"
                    name="bank_address"
                    class="form-control"
                    rows="3" required>{{ isset($bank) ? $bank->bank_address : old('bank_address') }}</textarea>
                @error('bank_address')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Account Holder Name --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="account_holder_name" text="Account Holder Name" :required="true" />
                <input type="text"
                    id="account_holder_name"
                    name="account_holder_name"
                    class="form-control"
                    required
                    value="{{ isset($bank) ? $bank->account_holder_name : old('account_holder_name') }}" />
                @error('account_holder_name')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Account Holder Address --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="account_holder_address" text="Account Holder Address" :required="true" />
                <textarea id="account_holder_address"
                    name="account_holder_address"
                    class="form-control"
                    rows="3" required>{{ isset($bank) ? $bank->account_holder_address : old('account_holder_address') }}</textarea>
                @error('account_holder_address')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Account Number --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="account_number" text="Account Number" :required="true" />
                <input type="text"
                    id="account_number"
                    name="account_number"
                    class="form-control"
                    required
                    value="{{ isset($bank) ? $bank->account_number : old('account_number') }}" />
                @error('account_number')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- IFSC --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="ifsc_code" text="IFSC Code" :required="true" />
                <input type="text"
                    id="ifsc_code"
                    name="ifsc_code"
                    class="form-control text-uppercase"
                    required
                    value="{{ isset($bank) ? $bank->ifsc_code : old('ifsc_code') }}" />
                @error('ifsc_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- SAC Code --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="sac_code" text="SAC Code" :required="true" />
                <input type="text"
                    id="sac_code"
                    name="sac_code"
                    class="form-control"
                    required
                    value="{{ isset($bank) ? $bank->sac_code : old('sac_code') }}" />
                @error('sac_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Swift Code --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="swift_code" text="Swift Code" :required="true" />
                <input type="text"
                    id="swift_code"
                    name="swift_code"
                    class="form-control text-uppercase"
                    required
                    value="{{ isset($bank) ? $bank->swift_code : old('swift_code') }}" />
                @error('swift_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</x:admin.form-modal>

