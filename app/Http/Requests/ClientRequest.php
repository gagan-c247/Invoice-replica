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
            'name' => 'nullable|string|min:3|max:100',
            'business_number' => 'required|string|max:50',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|digits_between:7,20',
            'address' => 'required|string|max:1000',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.min' => __('client.create_client.name.minlength'),
            'name.max' => __('client.create_client.name.maxlength'),

            'business_number.required' => __('client.create_client.business_number.required'),
            'business_number.max' => __('client.create_client.business_number.maxlength'),

            'email.email' => __('client.create_client.email.email'),
            'email.max' => __('client.create_client.email.maxlength'),

            'phone.digits_between' => __('client.create_client.phone.digits'),

            'address.required' => __('client.create_client.address.required'),
            'address.max' => __('client.create_client.address.maxlength'),

            'status.required' => __('client.create_client.status.required'),

            'notes.max' => __('client.create_client.notes.maxlength'),
        ];
    }
}
