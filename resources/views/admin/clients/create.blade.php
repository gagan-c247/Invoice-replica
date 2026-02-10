<x:admin.form-modal title="{{ isset($client) ? 'Edit Client' : 'Create Client' }}"
    form-action="{{ isset($client) ? route('clients.update', $client->id) : route('clients.store') }}"
    method="{{ isset($client) ? 'PUT' : 'POST' }}">

    <div class="row">

    {{-- Business Number (required) --}}

            <div class="col-md-12">
                <div class="field">
                    <x-forms.label for="business_number" text="Organization Name" :required="true" />
                    <input type="text"
                        id="business_number"
                        name="business_number"
                        class="form-control"
                        value="{{ isset($client) ? $client->business_number : old('business_number') }}" />
                    @error('business_number')
                        <span class="error-message text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

    </div> 

    <div class="row">
        {{-- Client Name (optional) --}}
        <div class="col-md-6">
            <div class="field">
                    <x-forms.label for="name" text="Client Name"  />
                    <input type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ isset($client) ? $client->name : old('name') }}" />
                    @error('name')
                        <span class="error-message text-danger">{{ $message }}</span>
                    @enderror
            </div>
        </div>
    
        
        {{-- Status --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="status" text="Status" :required="true" />
                <select id="status" name="status" class="form-control">
                    <option value="active"
                        {{ isset($client) && $client->status == 'active' ? 'selected' : (old('status') == 'active' ? 'selected' : '') }}>
                        Active
                    </option>
                    <option value="inactive"
                        {{ isset($client) && $client->status == 'inactive' ? 'selected' : (old('status') == 'inactive' ? 'selected' : '') }}>
                        Inactive
                    </option>
                </select>
                @error('status')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Email --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="email" text="Email"  />
                <input type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ isset($client) ? $client->email : old('email') }}" />
                @error('email')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    

    
        {{-- Phone --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="phone" text="Phone Number"  />
                <input type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="{{ isset($client) ? $client->phone : old('phone') }}" />
                @error('phone')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        </div>

    <div class="row">
        {{-- Address --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="address" text="Address" :required="true" />
                <textarea id="address"
                    name="address"
                    class="form-control"
                    rows="3">{{ isset($client) ? $client->address : old('address') }}</textarea>
                @error('address')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Notes --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="notes" text="Notes" />
                <textarea id="notes"
                        name="notes"
                        class="form-control"
                        rows="3">{{ isset($client) ? $client->notes : old('notes') }}</textarea>
                @error('notes')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</x:admin.form-modal>
