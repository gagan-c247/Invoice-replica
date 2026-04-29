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
            <div class="col-md-2 col-12">
                <h1 class="m-0">Invoices</h1>
            </div>

            <!-- Actions -->
            <div class="col-md-10 col-12">
                <div class="invoice-list-toolbar">
                    <!-- Collapse / Expand All -->
                    <button type="button" id="toggleAllGroups" class="btn btn-outline-secondary with-icon"
                            data-expanded="true" title="Collapse all month groups">
                        <span class="iconify" data-icon="mdi:unfold-less-horizontal" data-inline="false"></span>
                        Collapse All
                    </button>

                    <!-- Create Invoice Form Button (PDF Style) -->
                    <a href="{{ route('invoices.create-form') }}" class="btn btn-secondary with-icon">
                        Create Invoice
                        <span class="iconify" data-icon="mdi:plus-circle-outline" data-inline="false"></span>
                    </a>
                </div>
            </div>

            <!-- Tabs + Bulk actions -->
            <div class="col-12">
                <div class="invoice-list-topbar">
                    <div class="invoice-tabs" id="invoiceTabs">
                        <button class="invoice-tab active" id="tab-past" type="button" data-tab="past">
                            Past Invoices
                        </button>
                        <button class="invoice-tab" id="tab-future" type="button" data-tab="future">
                            Future Invoices
                        </button>
                    </div>

                    <!-- Filters (compact inline bar) -->
                    <div class="invoice-filter-bar-compact" id="invoiceFilterCard">
                        <button type="button" id="toggleFiltersTitle" class="invoice-filter-bar-compact__label"
                                aria-expanded="false" aria-controls="filterForm" title="Show filters">
                            <span class="iconify" data-icon="mdi:filter-variant" data-inline="false"></span>
                            <span>Filters</span>
                            <span class="iconify invoice-filter-chevron" data-icon="mdi:chevron-up" data-inline="false"></span>
                        </button>

                        <form id="filterForm" class="invoice-filter-bar-compact__fields">
                            <div class="field">
                                <select id="filterProjectId" name="project_id" class="form-select js-select2"
                                        data-placeholder="All Projects">
                                <option value="__all__">All Projects</option>
                                    @foreach(($projects ?? collect()) as $project)
                                        <option value="{{ $project->id }}">
                                            {{ $project->project_name }} ({{ (int) ($project->invoices_count ?? 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <select id="filterClientId" name="client_id" class="form-select js-select2"
                                        data-placeholder="All Clients">
                                <option value="__all__">All Clients</option>
                                    @foreach(($clients ?? collect()) as $client)
                                        <option value="{{ $client->id }}">
                                            {{ $client->organization_name ?: $client->name }}
                                            ({{ (int) ($client->invoices_count ?? 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>

                        <div class="invoice-filter-bar-compact__actions">
                            <button type="button" id="clearSelectFilters" class="btn btn-outline-secondary with-icon"
                                    title="Clear filters">
                                <span class="iconify" data-icon="mdi:close-circle-outline" data-inline="false"></span>
                                Clear
                            </button>
                        </div>
                    </div>

                    <button type="button" id="bulkDeleteBtn" class="btn btn-outline-secondary with-icon d-none">
                        Delete
                        <span class="iconify" data-icon="mi:delete" data-inline="false"></span>
                    </button>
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
                    <th style="width:44px;">
                        <div class="heading d-flex align-items-center justify-content-center">
                            <input type="checkbox" id="invoiceSelectAll" class="invoice-select-all" aria-label="Select all invoices">
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Invoice Number</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Project Name</h6>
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
                            <h6>Interval</h6>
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
            fetchDataAndPopulate(1, undefined, '', undefined, undefined, queryString);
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
                $('.month-chevron-icon').css('transform', 'rotate(-90deg)');
                $(this).data('expanded', false)
                       .attr('title', 'Expand all month groups')
                       .html('<span class="iconify" data-icon="mdi:unfold-more-horizontal" data-inline="false"></span> Expand All');
            } else {
                // Expand all
                $('[class*="month-child-"]').show();
                $('.month-chevron-icon').css('transform', 'rotate(0deg)');
                $(this).data('expanded', true)
                       .attr('title', 'Collapse all month groups')
                       .html('<span class="iconify" data-icon="mdi:unfold-less-horizontal" data-inline="false"></span> Collapse All');
            }
        });

        // ── Project/Client select filters ──────────────────────────────────────
        let currentTab = 'past';

        // ── Filters show/hide (persisted) ─────────────────────────────────────
        function setFiltersCollapsed(collapsed) {
            const $card = $('#invoiceFilterCard');
            const $btn = $('#toggleFiltersTitle');
            $card.toggleClass('is-collapsed', collapsed);
            $btn.attr('aria-expanded', collapsed ? 'false' : 'true');
            $btn.attr('title', collapsed ? 'Show filters' : 'Hide filters');
            // update chevron only (keep label text stable)
            $btn.find('.invoice-filter-chevron')
                .attr('data-icon', collapsed ? 'mdi:chevron-down' : 'mdi:chevron-up');
            try { localStorage.setItem('invoice_filters_collapsed', collapsed ? '1' : '0'); } catch (e) {}
        }

        $('#toggleFiltersTitle').on('click', function () {
            const collapsed = $('#invoiceFilterCard').hasClass('is-collapsed');
            setFiltersCollapsed(!collapsed);
        });

        function applySelectFilters() {
            const projectId = ($('#filterProjectId').val() ?? '').toString();
            const clientId  = ($('#filterClientId').val() ?? '').toString();
            const params = new URLSearchParams();
            params.set('tab', currentTab);
            if (projectId && projectId !== '__all__') params.set('project_id', projectId);
            if (clientId && clientId !== '__all__')  params.set('client_id', clientId);
            queryString = params.toString();
            if (typeof window.invoiceBulkClearSelection === 'function') {
                window.invoiceBulkClearSelection();
            }
            fetchDataAndPopulate(1, undefined, '', undefined, undefined, queryString);
        }

        function refreshFilterOptions(tab) {
            return $.get(`/invoices/filters?tab=${encodeURIComponent(tab)}`, function (res) {
                const projects = Array.isArray(res?.projects) ? res.projects : [];
                const clients = Array.isArray(res?.clients) ? res.clients : [];

                const $p = $('#filterProjectId');
                const $c = $('#filterClientId');

                $p.empty().append('<option value="__all__">All Projects</option>');
                projects.forEach(p => {
                    $p.append(`<option value="${p.id}">${p.text}</option>`);
                });

                $c.empty().append('<option value="__all__">All Clients</option>');
                clients.forEach(c => {
                    $c.append(`<option value="${c.id}">${c.text}</option>`);
                });

                // Reset selections after tab-based refresh
                $p.val('__all__').trigger('change');
                $c.val('__all__').trigger('change');
            });
        }

        function updateFilterBarHighlight() {
            const $card = $('#invoiceFilterCard');
            const projVal = ($('#filterProjectId').val() ?? '').toString();
            const clientVal = ($('#filterClientId').val() ?? '').toString();
            $card.toggleClass(
                'has-active-filters',
                (projVal && projVal !== '__all__') || (clientVal && clientVal !== '__all__')
            );
        }

        $('#filterProjectId, #filterClientId').on('change', function () {
            updateFilterBarHighlight();
            applySelectFilters();
        });

        $('#clearSelectFilters').on('click', function () {
            $('#filterProjectId').val('__all__').trigger('change');
            $('#filterClientId').val('__all__').trigger('change');
            const params = new URLSearchParams();
            params.set('tab', currentTab);
            queryString = params.toString();
            if (typeof window.invoiceBulkClearSelection === 'function') {
                window.invoiceBulkClearSelection();
            }
            fetchDataAndPopulate(1, undefined, '', undefined, undefined, queryString);
        });

        // ── Tabs handler ───────────────────────────────────────────────────────
        $('#invoiceTabs .invoice-tab').on('click', function () {
            const tab = ($(this).data('tab') ?? '').toString();
            if (!tab) return;
            currentTab = tab;
            $('#invoiceTabs .invoice-tab').removeClass('active');
            $(this).addClass('active');
            if (typeof window.invoiceBulkClearSelection === 'function') {
                window.invoiceBulkClearSelection();
            }
            refreshFilterOptions(currentTab).always(function () {
                applySelectFilters();
            });
        });

        // initial load should respect default tab (past)
        // default behavior: filters collapsed unless user expanded previously
        try {
            const saved = localStorage.getItem('invoice_filters_collapsed');
            const collapsed = (saved === null) ? true : (saved === '1');
            setFiltersCollapsed(collapsed);
        } catch (e) {
            setFiltersCollapsed(true);
        }
        refreshFilterOptions(currentTab).always(function () {
            updateFilterBarHighlight();
            applySelectFilters();
        });
    </script>
@endsection
