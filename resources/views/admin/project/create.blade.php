<x:admin.form-modal title="{{ isset($project) ? 'Edit Project' : 'Create Project' }}"
    form-action="{{ isset($project) ? route('projects.update', $project->id) : route('projects.store') }}"
    method="{{ isset($project) ? 'PUT' : 'POST' }}">

    <div class="row">
        <!-- Client -->
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="client_id" text="Client" :required="true" />
                <select name="client_id" id="client_id" class="form-select" required>
                    <option value="">-- Select Client --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ (isset($project) && $project->client_id == $client->id) || old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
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
