@extends( 'admin.dashboard.layout', ["title" => "Invoices"])
@section('css')
    <link href="{{ asset('admin/assets/css/invoice.css') }}" rel="stylesheet" type="text/css" />
@endsection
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

                    <!-- Collapse / Expand All -->
                    <button type="button" id="toggleAllGroups" class="btn btn-outline-secondary with-icon"
                            data-expanded="true" title="Collapse all month groups">
                        <span class="iconify" data-icon="mdi:unfold-less-horizontal" data-inline="false"></span>
                        Collapse All
                    </button>

                    <!-- Create Invoice Form Button (PDF Style) -->
                    <a href="{{ route('invoices.create-form') }}" class="btn btn-secondary with-icon">Create Invoice
                        <span class="iconify" data-icon="mdi:plus-circle-outline" data-inline="false"></span>
                    </a>

                </div>
            </div>

            <!-- Month / Year filter row -->
            {{-- <div class="col-12">
                <div class="invoice-filter-bar">
                    <div class="invoice-filter-label">
                        <span class="iconify" data-icon="mdi:filter-variant" data-inline="false"></span>
                        Filter by Period
                    </div>

                    <div class="invoice-filter-fields">
                        <!-- Month selector -->
                        <div class="field">
                            <label for="filterMonth">Month</label>
                            <select id="filterMonth" class="form-select">
                                <option value="">All Months</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Year selector -->
                        <div class="field">
                            <label for="filterYear">Year</label>
                            <select id="filterYear" class="form-select">
                                <option value="">All Years</option>
                                @foreach(range(date('Y'), date('Y') - 4) as $y)
                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="invoice-filter-actions">
                        <button type="button" id="applyDateFilter" class="btn btn-sm btn-secondary with-icon">
                            <span class="iconify" data-icon="mdi:magnify" data-inline="false"></span>
                            Apply
                        </button>
                        <button type="button" id="clearDateFilter" class="btn btn-sm btn-outline with-icon">
                            <span class="iconify" data-icon="mdi:close" data-inline="false"></span>
                            Clear
                        </button>
                    </div>
                </div>
            </div> --}}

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
    <script>
        // ── Month / Year date filter ────────────────────────────────────────────
        $('#applyDateFilter').on('click', function () {
            const month = $('#filterMonth').val();
            const year  = $('#filterYear').val();
            let q = '';
            if (month) q += 'filter_month=' + month + '&';
            if (year)  q += 'filter_year='  + year;
            queryString = q;
            fetchDataAndPopulate(1, undefined, $('#search').val() ?? '', undefined, undefined, queryString);
        });

        $('#clearDateFilter').on('click', function () {
            $('#filterMonth').val('');
            $('#filterYear').val('');
            queryString = '';
            fetchDataAndPopulate();
        });

        // ── Collapse / Expand All ───────────────────────────────────────────────
        $('#toggleAllGroups').on('click', function () {
            const expanded = $(this).data('expanded');
            if (expanded) {
                // Collapse all
                $('[class*="month-child-"]').hide();
                $('.month-chevron-icon, .day-chevron-icon').css('transform', 'rotate(-90deg)');
                $(this).data('expanded', false)
                       .attr('title', 'Expand all month groups')
                       .html('<span class="iconify" data-icon="mdi:unfold-more-horizontal" data-inline="false"></span> Expand All');
            } else {
                // Expand all
                $('[class*="month-child-"]').show();
                $('.month-chevron-icon, .day-chevron-icon').css('transform', 'rotate(0deg)');
                $(this).data('expanded', true)
                       .attr('title', 'Collapse all month groups')
                       .html('<span class="iconify" data-icon="mdi:unfold-less-horizontal" data-inline="false"></span> Collapse All');
            }
        });
    </script>
@endsection
