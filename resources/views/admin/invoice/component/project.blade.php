<x:admin.form-modal title="Create Project"
    form-action="{{ route('clients.global-store') }}"
    method="POST">

    <div class="row">
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="project_name" text="Project Name" :required="true" />
                <input type="text"
                    id="project_name"
                    name="project_name"
                    class="form-control"
                    value="" />
                @error('project_name')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        {{-- Business Number (required) --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="business_number" text="Client's Organization Name" :required="true" />
                <input type="text"
                    id="business_number"
                    name="organization_name"
                    class="form-control"
                    value="" />
                @error('organization_name')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Address --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="address" text="Client's Address" :required="true" />
                <textarea id="address"
                    name="address"
                    class="form-control"
                    rows="3"></textarea>
                @error('address')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</x:admin.form-modal>
