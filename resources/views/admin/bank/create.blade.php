<x:admin.form-modal title="{{ isset($bank) ? 'Edit Bank' : 'Create Bank' }}"
    form-action="{{ isset($bank) ? route('banks.update', $bank->id) : route('banks.store') }}"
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
                    value="{{ isset($bank) ? $bank->bank_name : old('bank_name') }}" />
                @error('bank_name')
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
                    value="{{ isset($bank) ? $bank->account_holder_name : old('account_holder_name') }}" />
                @error('account_holder_name')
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
                    value="{{ isset($bank) ? $bank->ifsc_code : old('ifsc_code') }}" />
                @error('ifsc_code')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Is Default --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="is_default" text="Default Bank" />
                <select id="is_default" name="is_default" class="form-control">
                    <option value="0"
                        {{ isset($bank) && !$bank->is_default ? 'selected' : (old('is_default') == '0' ? 'selected' : '') }}>
                        No
                    </option>
                    <option value="1"
                        {{ isset($bank) && $bank->is_default ? 'selected' : (old('is_default') == '1' ? 'selected' : '') }}>
                        Yes
                    </option>
                </select>
                @error('is_default')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</x:admin.form-modal>

