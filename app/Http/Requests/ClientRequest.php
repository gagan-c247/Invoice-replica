<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:100',
            'business_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|digits_between:7,20',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('client.create_client.name.required'),
            'name.min' => __('client.create_client.name.minlength'),
            'name.max' => __('client.create_client.name.maxlength'),

            'business_number.max' => __('client.create_client.business_number.maxlength'),

            'email.email' => __('client.create_client.email.email'),
            'email.max' => __('client.create_client.email.maxlength'),

            'phone.digits_between' => __('client.create_client.phone.digits'),

            'address_line_1.required' => __('client.create_client.address_line_1.required'),
            'address_line_1.max' => __('client.create_client.address_line_1.maxlength'),

            'city.required' => __('client.create_client.city.required'),
            'city.max' => __('client.create_client.city.maxlength'),

            'country.required' => __('client.create_client.country.required'),
            'country.max' => __('client.create_client.country.maxlength'),

            'status.required' => __('client.create_client.status.required'),

            'notes.max' => __('client.create_client.notes.maxlength'),
        ];
    }
}
