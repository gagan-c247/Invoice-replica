@extends( 'admin.dashboard.layout', ["title" => "Clients"])
@section('content')

<main class="body-wrapper">
    <div class="page-wrapper">
        <!-- Page Title -->
        <div class="row pt-3 mb-3 justify-content-between align-items-center gy-4">

            <!-- Heading -->
            <div class="col-md-4 col-12">
                <h1 class="m-0">Settings </h1>
            </div>

            <!-- Actions -->
            <div class="col-md-8 col-12">
                <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">

                    <!-- Search Input -->
                    {{-- <div class="field flex-sm-100">
                        <x-admin.table-search placeholder="Search by Name, Email" />
                    </div> --}}

                    <!-- Filters -->
                    {{-- @include('admin.user.filter') --}}

                    <!-- Create User Button -->
                <a href="#bankFormSection" class="btn btn-secondary with-icon bank-create-button">Create
                                Setting <span class="iconify" data-icon="mdi:plus-circle-outline"
                                    data-inline="false"></span></a>

                </div>
            </div>

            {{-- Bank form above listing --}}
            <div id="bankFormSection" class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Create Setting</h5>
                </div>
                <div class="card-body">
                    <form class="dataForm bank-inline-form" method="post" action="{{ route('banks.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-3">
                            <div class="col-md-12">
                                <div class="field">
                                    <x-forms.label for="bank_name" text="Bank Name" :required="true" />
                                    <input type="text"
                                        id="bank_name"
                                        name="bank_name"
                                        class="form-control"
                                        required
                                        value="{{ old('bank_name') }}" />
                                    @error('bank_name')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="field">
                                    <x-forms.label for="bank_address" text="Bank Address" :required="true" />
                                    <textarea id="bank_address"
                                        name="bank_address"
                                        class="form-control"
                                        rows="3" required>{{ old('bank_address') }}</textarea>
                                    @error('bank_address')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="field">
                                    <x-forms.label for="account_holder_name" text="Account Holder Name" :required="true" />
                                    <input type="text"
                                        id="account_holder_name"
                                        name="account_holder_name"
                                        class="form-control"
                                        required
                                        value="{{ old('account_holder_name') }}" />
                                    @error('account_holder_name')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="field">
                                    <x-forms.label for="account_holder_address" text="Account Holder Address" :required="true" />
                                    <textarea id="account_holder_address"
                                        name="account_holder_address"
                                        class="form-control"
                                        rows="3" required>{{ old('account_holder_address') }}</textarea>
                                    @error('account_holder_address')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field">
                                    <x-forms.label for="account_number" text="Account Number" :required="true" />
                                    <input type="text"
                                        id="account_number"
                                        name="account_number"
                                        class="form-control"
                                        required
                                        value="{{ old('account_number') }}" />
                                    @error('account_number')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field">
                                    <x-forms.label for="ifsc_code" text="IFSC Code" :required="true" />
                                    <input type="text"
                                        id="ifsc_code"
                                        name="ifsc_code"
                                        class="form-control text-uppercase"
                                        required
                                        value="{{ old('ifsc_code') }}" />
                                    @error('ifsc_code')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field">
                                    <x-forms.label for="sac_code" text="SAC Code" :required="true" />
                                    <input type="text"
                                        id="sac_code"
                                        name="sac_code"
                                        class="form-control"
                                        required
                                        value="{{ old('sac_code') }}" />
                                    @error('sac_code')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field">
                                    <x-forms.label for="swift_code" text="Swift Code" :required="true" />
                                    <input type="text"
                                        id="swift_code"
                                        name="swift_code"
                                        class="form-control text-uppercase"
                                        required
                                        value="{{ old('swift_code') }}" />
                                    @error('swift_code')
                                        <span class="error-message text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-secondary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <x-admin.table>
               <x-slot:head>
                    <th>
                        <div class="heading">
                            <h6>Setting Name</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Account Holder</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Account Number</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>IFSC Code</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>SAC Code</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Swift Code</h6>
                        </div>
                    </th>
                </x-slot:head>
            </x-admin.table>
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
