<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Project Validation Messages
    |--------------------------------------------------------------------------
    */
    'create_project' => [
        'client_id' => [
            'required' => 'Please select a client',
            'exists'   => 'Selected client does not exist',
        ],
        'project_code' => [
            'required' => 'Project code is required',
            'string'   => 'Project code must be a valid string',
            'max'      => 'Project code may not be greater than :max characters',
            'unique'   => 'This project code is already in use',
        ],
        'project_name' => [
            'required' => 'Project name is required',
            'string'   => 'Project name must be a valid string',
            'max'      => 'Project name may not be greater than :max characters',
        ],
        'description' => [
            'string'   => 'Description must be a valid string',
            'max'      => 'Description may not be greater than :max characters',
        ],
        'status' => [
            'required' => 'Status is required',
            'in'       => 'Invalid status selected',
        ],
        'billing_type' => [
            'required' => 'Billing type is required',
            'in'       => 'Invalid billing type selected',
        ],
        'default_sac_code' => [
            'string' => 'SAC code must be a valid string',
            'max'    => 'SAC code may not be greater than :max characters',
        ],
        'default_currency' => [
            'required' => 'Default currency is required',
            'string'   => 'Currency must be a valid string',
            'size'     => 'Currency code must be exactly :size characters (e.g. USD, EUR)',
        ],
        'billing_day_of_month' => [
            'integer' => 'Billing day must be a number',
            'min'     => 'Billing day must be at least :min',
            'max'     => 'Billing day cannot exceed :max',
        ],
        'auto_generate_invoice' => [
            'boolean' => 'Auto generate invoice must be a valid boolean',
        ],
        'last_invoiced_month' => [
            'date_format' => 'Last invoiced month must be in YYYY-MM format',
        ],
        'is_billable' => [
            'boolean' => 'Billable status must be a valid boolean',
        ],
        'is_locked' => [
            'boolean' => 'Locked status must be a valid boolean',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | General Project Messages
    |--------------------------------------------------------------------------
    */
    'create_success' => 'Project created successfully.',
    'create_failed'  => 'Failed to create project.',
    'update_success' => 'Project updated successfully.',
    'update_failed'  => 'Failed to update project.',
    'delete_success' => 'Project deleted successfully.',
    'delete_failed'  => 'Failed to delete project.',
    'not_found'      => 'Project not found.',
    'status_change_success' => 'Project status changed successfully.',
    'status_change_failed'  => 'Failed to change project status.',
    'locked'                => 'This project is locked and cannot be modified.',
];
