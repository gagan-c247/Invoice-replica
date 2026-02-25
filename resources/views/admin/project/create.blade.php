<x:admin.form-modal title="{{ isset($project) ? 'Edit Project' : 'Create Project' }}"
    form-action="{{ isset($project) ? route('projects.update', $project->id) : route('projects.store') }}"
    method="{{ isset($project) ? 'PUT' : 'POST' }}">

    <div class="row">
        <!-- Client -->
        <div class="col-md-12">
            <div class="field">
                <div class="d-inline-flex align-items-center gap-2 mb-1">
                    <x-forms.label for="client_id" text="Client" :required="true" class="mb-0" />

                    <span
                        class="d-inline-flex align-items-center"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="Can’t find a client in the list? Create from the Clients section."
                        style="cursor:pointer; color:#6c757d;">

                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M11 9h2V7h-2m1 13c-4.41 0-8-3.59-8-8s3.59-8 8-8s8 3.59 8 8s-3.59 8-8 8m0-18A10 10 0 0 0 2 12a10 10 0 0 0 10 10a10 10 0 0 0 10-10A10 10 0 0 0 12 2m-1 15h2v-6h-2z" />
                        </svg>
                    </span>
                </div>

                <select name="client_id" id="client_id" class="form-select" required>
                    <option value="">Select Client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ (isset($project) && $project->client_id == $client->id) || old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->organization_name }}
                        </option>
                    @endforeach
                </select>

                @error('client_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Project Name -->
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="project_name" text="Project Name" :required="true" />
                <input type="text"
                    id="project_name"
                    name="project_name"
                    class="form-control"
                    value="{{ isset($project) ? $project->project_name : old('project_name') }}"
                    required />
                @error('project_name')
                    <span class="error error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>


        <!-- Short Code -->
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="short_code" text="Short Code" :required="true" />
                <input type="text"
                    id="short_code"
                    name="short_code"
                    class="form-control"
                    value="{{ isset($project) ? $project->short_code : old('short_code') }}"
                    maxlength="8"
                    autocomplete="off"
                    required
                    style="text-transform: uppercase;" />
                @error('short_code')
                    <span class="error error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Description -->
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="description" text="Description" />
                <textarea name="description" id="description" rows="4"
                    class="form-control @error('description') is-invalid @enderror">{{ isset($project) ? $project->description : old('description') }}</textarea>
                @error('description')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Status -->
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="status" text="Status" :required="true" />
                <select name="status" id="status" class="form-select" required>
                    <option value="active"   {{ (isset($project) && $project->status === 'active')   || old('status', 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ (isset($project) && $project->status === 'inactive') || old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="archived" {{ (isset($project) && $project->status === 'archived') || old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</x:admin.form-modal>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endpush
