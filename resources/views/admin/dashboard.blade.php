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
                    <div class="col-md-4 col-sm-6 col-12">
                        <a href="{{ route('clients.index') }}">
                            <div class="card">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="pixel:tech-companies"></span>
                                </div>
                                <h5>Clients</h5>
                                <h4>{{ number_format($clientCount) }}</h4>
                            </div>
                        </a>

                        <a href="{{ route('projects.index') }}">
                            <div class="card mt-3">
                                <div class="icon">
                                    <span class="menu-icon iconify" data-icon="pixel:people-carry-solid"></span>
                                </div>
                                <h5>Projects</h5>
                                <h4>{{ number_format($projectCount) }}</h4>
                            </div>
                        </a>

                        <a href="{{ route('invoices.index') }}">
                            <div class="card mt-3">
                                <div class="icon">
                                    <span class="menu-icon iconify"
                                        data-icon="material-symbols:request-quote-sharp"></span>
                                </div>
                                <h5>Invoices</h5>
                                <h4>{{ number_format($invoiceCount)  }}</h4>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-8 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-header" style="text-align: left">
                                <h3>Monthly Invoices</h3>
                            </div>
                            <div class="card-body table-wrapper">
                                <div class="row mb-3">
                                    <!-- Client Filter -->
                                    <div class="col-md-4">
                                       <div class="field">
                                            <select name="client_id" id="filterClient" class="form-select">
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
                                            <select name="project_id" id="filterProject" class="form-select">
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
                                            <select name="status" id="filterStatus" class="form-select">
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
                                    <table class="table table-striped" id="invoiceTable">
                                        @include('admin.dashboard.invoice-filter',["monthlyInvoices" => $monthlyInvoices])
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
@endsection
@section('scripts')
<script>
    $(document).ready(function () {

        $(document).on("change", "#filterClient, #filterProject, #filterStatus",function () {
            filterInvoices();
        });

        function filterInvoices() {
            let client = $("#filterClient").val();
            let project = $("#filterProject").val();
            let status = $("#filterStatus").val();

            $("#invoiceTable tr").each(function () {
                let row = $(this);

                let matchClient =
                    !client || row.data("client") == client;

                let matchProject =
                    !project || row.data("project") == project;

                let matchStatus =
                    !status || row.data("status") == status;

                if (matchClient && matchProject && matchStatus) {
                    row.show();
                } else {
                    row.hide();
                }
            });
            $.ajax({
                url: "/admin/invoice-monthly/filter",
                type: "GET",
                data: {
                    client: client,
                    project: project,
                    status: status
                },
                success: function (res) {
                    $("#invoiceTable").html(res.html);
                }
            });
        }
    });

</script>
@endsection
