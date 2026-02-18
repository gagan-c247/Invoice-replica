<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // You can add policy/check here later
        // e.g. return $this->user()->can('manage-projects');
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $project = $this->route('project'); // null on store, Project model on update

        return [
            'client_id'             => ['required', 'exists:clients,id'],
            'short_code'            => [
                'required',
                'string',
                'size:3',
                'alpha_num',
                Rule::unique('projects', 'short_code')->ignore($project),
            ],
            // 'project_code'          => [
            //     'required',
            //     'string',
            //     'max:50',
            //     Rule::unique('projects', 'project_code')->ignore($project),
            // ],
            'project_name'          => ['required', 'string', 'max:255'],
            'description'           => ['nullable', 'string'],
            'status'                => ['required', Rule::in(['active', 'inactive', 'archived'])],
            // 'is_locked'             => ['boolean'],
        ];
    }

    /**
     * Custom error messages (optional but recommended)
     */
    public function messages(): array
    {
        return [
            'client_id.required'       => 'Please select a client.',
            'client_id.exists'         => 'Selected client does not exist.',
            'short_code.required'      => 'Short code is required.',
            'short_code.size'          => 'Short code must be exactly 3 characters.',
            'short_code.alpha_num'     => 'Short code may only contain letters and numbers.',
            'short_code.unique'        => 'This short code is already in use by another project.',
            'project_code.unique'      => 'This project code is already in use by another project.',
            'project_code.max'         => 'Project code may not be longer than 50 characters.',
            'project_name.required'    => 'Project name is required.',
            'project_name.max'         => 'Project name may not be longer than 255 characters.',
        ];
    }

    /**
     * Prepare / normalize data before validation
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'default_currency'      => strtoupper(trim($this->default_currency ?? 'USD')),
            'auto_generate_invoice' => $this->boolean('auto_generate_invoice', false),
            'is_billable'           => $this->boolean('is_billable', true),
            'is_locked'             => $this->boolean('is_locked', false),
            // You can add more normalization if needed
            'short_code'            => strtoupper(trim($this->short_code ?? '')),
        ]);
    }
}
