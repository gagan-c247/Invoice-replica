<x:admin.form-modal title="{{ isset($client) ? 'Edit Client' : 'Create Client' }}"
    form-action="{{ isset($client) ? route('clients.update', $client->id) : route('clients.store') }}"
    method="{{ isset($client) ? 'PUT' : 'POST' }}">

    <div class="row">
        {{-- Client Name --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="name" text="Client Name" :required="true" />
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

        {{-- Business Number --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="business_number" text="Business Number / Tax ID" />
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

        {{-- Email --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="email" text="Email" :required="true" />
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
                <x-forms.label for="phone" text="Phone Number" :required="true" />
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

        {{-- Address Line 1 --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="address_line_1" text="Address Line 1" :required="true" />
                <input type="text"
                    id="address_line_1"
                    name="address_line_1"
                    class="form-control"
                    value="{{ isset($client) ? $client->address_line_1 : old('address_line_1') }}" />
                @error('address_line_1')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Address Line 2 --}}
        <div class="col-md-12">
            <div class="field">
                <x-forms.label for="address_line_2" text="Address Line 2" />
                <input type="text"
                    id="address_line_2"
                    name="address_line_2"
                    class="form-control"
                    value="{{ isset($client) ? $client->address_line_2 : old('address_line_2') }}" />
                @error('address_line_2')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- City --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="city" text="City" :required="true" />
                <input type="text"
                    id="city"
                    name="city"
                    class="form-control"
                    value="{{ isset($client) ? $client->city : old('city') }}" />
                @error('city')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- State --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="state" text="State" :required="true" />
                <input type="text"
                    id="state"
                    name="state"
                    class="form-control"
                    value="{{ isset($client) ? $client->state : old('state') }}" />
                @error('state')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Country --}}
        <div class="col-md-4">
            <div class="field">
                <x-forms.label for="country" text="Country" :required="true" />
                <input type="text"
                    id="country"
                    name="country"
                    class="form-control"
                    value="{{ isset($client) ? $client->country : old('country', 'India') }}" />
                @error('country')
                    <span class="error-message text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Postal Code --}}
        <div class="col-md-6">
            <div class="field">
                <x-forms.label for="postal_code" text="Postal Code" />
                <input type="text"
                    id="postal_code"
                    name="postal_code"
                    class="form-control"
                    value="{{ isset($client) ? $client->postal_code : old('postal_code') }}" />
                @error('postal_code')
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
