@extends('admin.dashboard.layout')
@section('content')
    <main class="body-wrapper">
        <div class="page-wrapper">
            <!-- Page-Title -->
            <div class="row justify-content-between align-items-center mb-3 pt-3 gy-4">
                <div class="col-md-4 col-12">
                    <h1 class="m-0">Dashboard</h1>
                </div>
            </div>
            <!-- Inner-wrapper -->
            <div class="dashboard-content mt-3">
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6 col-12">
                        <a href="{{ route('clients.index') }}">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="pixel:tech-companies"></span>
                                </div>
                                <h5>Clients</h5>
                                <h4>{{ number_format($clientCount) }}</h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <a href="{{ route('projects.index') }}">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="pixel:people-carry-solid"></span>
                                </div>
                                <h5>Projects</h5>
                                <h4>{{ number_format($projectCount) }}</h4>
                            </div>
                        </a>
                    </div>

                    {{-- <div class="col-md-3 col-sm-6 col-12">
                        <a href="/admin/category">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify"
                                        data-icon="material-symbols:category-outline-rounded"></span>
                                </div>
                                <h5>Categories</h5>
                                <h4>65,563</h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <a href="/admin/pages">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="iconoir:multiple-pages-plus"></span>
                                </div>
                                <h5>Pages</h5>
                                <h4>65,563</h4>
                            </div>
                        </a>
                    </div> --}}

                    {{-- <div class="col-md-3 col-sm-6 col-12">
                        <a href="/admin/coupon">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="material-symbols:sell"></span>
                                </div>
                                <h5>Coupons</h5>
                                <h4>65,563</h4>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 col-12">
                        <a href="/admin/email">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="mdi:email"></span>
                                </div>
                                <h5>Emails</h5>
                                <h4>65,563</h4>
                            </div>
                        </a>
                    </div> --}}

                </div>
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header" style="text-align: left">
                                <h3>Monthly Invoices</h3>
                            </div>
                            <div class="card-body table-wrapper">
                                <div class="row mb-3">
                                    <!-- Client Filter -->
                                    <div class="col-md-4">
                                       <div class="field">
                                            <select name="client_id" id="client_id" class="form-select">
                                                <option value="">All Clients</option>
                                                <!-- Loop clients -->
                                                @foreach($allClient as $client)
                                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                                @endforeach
                                            </select>
                                       </div>
                                    </div>

                                    <!-- Project Filter -->
                                    <div class="col-md-4">
                                        <div class="field">
                                            <select name="project_id" id="project_id" class="form-select">
                                            <option value="">All Projects</option>
                                            <!-- Loop projects -->
                                            @foreach($allProject as $project)
                                                <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>

                                    <!-- Status Filter -->
                                    <div class="col-md-4">
                                        <div class="field">
                                            <select name="status" id="status" class="form-select">
                                                <option value="">All Status</option>
                                                <option value="draft">Draft</option>
                                                <option value="sent">Sent to Owner</option>
                                                <option value="approved">Approved</option>
                                                <option value="paid">Paid</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="50%">Month</th>
                                                <th width="25%">Total Invoice</th>
                                                <th width="25%">Total ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($monthlyInvoices as $invoice)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex gap-3">
                                                            <div class="info">
                                                                {{ $invoice->invoice_month ?? 0 }}
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        {{ $invoice->invoice_count ?? 0}}
                                                    </td>

                                                    <td>
                                                        ${{ $invoice->monthly_total ? number_format($invoice->monthly_total) : 0 }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
@endsection
