@extends( 'admin.dashboard.layout', ["title" => "Projects"])

@section('content')

<main class="body-wrapper">
    <div class="page-wrapper">
        <!-- Page Title -->
        <div class="row pt-3 mb-3 justify-content-between align-items-center gy-4">

            <!-- Heading -->
            <div class="col-md-4 col-12">
                <h1 class="m-0">Projects </h1>
            </div>

            <!-- Actions -->
            <div class="col-md-8 col-12">
                <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">

                    <!-- Search Input -->
                    <div class="field flex-sm-100">
                        <x-admin.table-search placeholder="Search by Name, Email" />
                    </div>

                    <!-- Filters -->
                    {{-- @include('admin.user.filter') --}}

                    <!-- Create User Button -->
                <a href="{{ route('projects.create') }}" class="cat-from-button btn btn-secondary with-icon">Create
                                Project <span class="iconify" data-icon="mdi:plus-circle-outline"
                                    data-inline="false"></span></a>

                </div>
            </div>
            <x-admin.table>
                <x-slot:head>
                   <th>
                        <div class="heading">
                            <h6>Project Code</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Project Name</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Client</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Status</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Billing Type</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Currency</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Billable</h6>
                        </div>
                    </th>
                    <th>
                        <div class="heading">
                            <h6>Auto Invoice</h6>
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
        const projectValidation = @json(__('project'));
    </script>
    <script src="{{ asset('admin/assets/js/view-scripts/project.js') }}"></script>
    <script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
@endsection
