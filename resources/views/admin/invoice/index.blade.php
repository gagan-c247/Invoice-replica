@extends( 'admin.dashboard.layout', ["title" => "Invoices"])
@section('content')

<main class="body-wrapper">
    <div class="page-wrapper">
        <!-- Page Title -->
        <div class="row pt-3 mb-3 justify-content-between align-items-center gy-4">

            <!-- Heading -->
            <div class="col-md-4 col-12">
                <h1 class="m-0">Invoices</h1>
            </div>

            <!-- Actions -->
            <div class="col-md-8 col-12">
                <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">

                    <!-- Search Input -->
                    <div class="field flex-sm-100">
                        <x-admin.table-search placeholder="Search by Client Name" />
                    </div>

                    <!-- Filters -->
                    {{-- @include('admin.user.filter') --}}

                    <!-- Create Invoice Button (Modal) -->
                {{-- <a href="{{ route('invoices.create') }}" class="cat-from-button btn btn-secondary with-icon">Generate
                                Invoice <span class="iconify" data-icon="mdi:plus-circle-outline"
                                    data-inline="false"></span></a> --}}
                    
                    <!-- Create Invoice Form Button (PDF Style) -->
                <a href="{{ route('invoices.create-form') }}" class="btn btn-primary with-icon">Create Invoice Form
                                <span class="iconify" data-icon="mdi:file-document-edit"
                                    data-inline="false"></span></a>

                </div>
            </div>
            <x-admin.table>
                <x-slot:head>
                    <th>
                        <div class="heading">
                            <h6>Invoice Number</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Invoice Title</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Client</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Invoice Date</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Total Amount</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Invoice Type</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Status</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Approve By</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Created At</h6>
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
        const invoiceValidation = @json(__('invoice'));
    </script>
    <script src="{{ asset('admin/assets/js/view-scripts/invoice.js') }}"></script>
    <script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>
@endsection
