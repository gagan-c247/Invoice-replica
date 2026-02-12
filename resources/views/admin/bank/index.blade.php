@extends('admin.dashboard.layout', ['title' => 'Settings'])
@section('content')

<main class="body-wrapper">
    <div class="page-wrapper">
        <div class="row pt-3 mb-3 gy-4">
            <div class="col-12">
                <h1 class="m-0">Settings</h1>
            </div>

            {{-- Single bank form – one row in database --}}
            <div id="bankFormSection" class="col-12">
                <form class="dataForm bank-inline-form" method="post"
                    action="{{ $bank ? route('banks.update', $bank) : route('banks.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @if ($bank)
                        @method('PUT')
                    @endif
                    
                    <div class="row gy-4">
                        {{-- Bank Information Card --}}
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <span class="iconify me-2" data-icon="mdi:bank" data-inline="false"></span>
                                        Bank Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-md-12">
                                            <div class="field">
                                                <x-forms.label for="bank_name" text="Bank Name" :required="true" />
                                                <input type="text" id="bank_name" name="bank_name" class="form-control" required
                                                    value="{{ old('bank_name', $bank?->bank_name ?? '') }}" />
                                                @error('bank_name')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="field">
                                                <x-forms.label for="bank_address" text="Bank Address" :required="true" />
                                                <textarea id="bank_address" name="bank_address" class="form-control" rows="3" required>{{ old('bank_address', $bank?->bank_address ?? '') }}</textarea>
                                                @error('bank_address')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Account Holder Information Card --}}
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <span class="iconify me-2" data-icon="mdi:account" data-inline="false"></span>
                                        Account Holder Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-md-12">
                                            <div class="field">
                                                <x-forms.label for="account_holder_name" text="Account Holder Name" :required="true" />
                                                <input type="text" id="account_holder_name" name="account_holder_name" class="form-control" required
                                                    value="{{ old('account_holder_name', $bank?->account_holder_name ?? '') }}" />
                                                @error('account_holder_name')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="field">
                                                <x-forms.label for="account_holder_address" text="Account Holder Address" :required="true" />
                                                <textarea id="account_holder_address" name="account_holder_address" class="form-control" rows="3" required>{{ old('account_holder_address', $bank?->account_holder_address ?? '') }}</textarea>
                                                @error('account_holder_address')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Account Details Card --}}
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <span class="iconify me-2" data-icon="mdi:credit-card" data-inline="false"></span>
                                        Account Details
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-md-6">
                                            <div class="field">
                                                <x-forms.label for="account_number" text="Account Number" :required="true" />
                                                <input type="text" id="account_number" name="account_number" class="form-control" required
                                                    value="{{ old('account_number', $bank?->account_number ?? '') }}" />
                                                @error('account_number')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="field">
                                                <x-forms.label for="ifsc_code" text="IFSC Code" :required="true" />
                                                <input type="text" id="ifsc_code" name="ifsc_code" class="form-control text-uppercase" required
                                                    value="{{ old('ifsc_code', $bank?->ifsc_code ?? '') }}" />
                                                @error('ifsc_code')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="field">
                                                <x-forms.label for="sac_code" text="SAC Code" :required="true" />
                                                <input type="text" id="sac_code" name="sac_code" class="form-control" required
                                                    value="{{ old('sac_code', $bank?->sac_code ?? '') }}" />
                                                @error('sac_code')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="field">
                                                <x-forms.label for="swift_code" text="Swift Code" :required="true" />
                                                <input type="text" id="swift_code" name="swift_code" class="form-control text-uppercase" required
                                                    value="{{ old('swift_code', $bank?->swift_code ?? '') }}" />
                                                @error('swift_code')
                                                    <span class="error-message text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button Card --}}
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-secondary">
                                            <span class="iconify me-2" data-icon="mdi:content-save" data-inline="false"></span>
                                            Save Settings
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
@section('scripts')
    <script>
        const bankValidation = @json(__('bank'));
    </script>
    <script src="{{ asset('admin/assets/js/view-scripts/bank.js') }}"></script>
    <script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
@endsection
