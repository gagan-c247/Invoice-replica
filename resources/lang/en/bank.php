<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bank Validation Messages
    |--------------------------------------------------------------------------
    */
    'create_bank' => [
        'bank_name' => [
            'required' => 'Bank name is required',
            'string'   => 'Bank name must be a valid string',
            'max'      => 'Bank name may not be greater than :max characters',
        ],
        'account_holder_name' => [
            'required' => 'Account holder name is required',
            'string'   => 'Account holder name must be a valid string',
            'max'      => 'Account holder name may not be greater than :max characters',
        ],
        'account_number' => [
            'required' => 'Account number is required',
            'string'   => 'Account number must be a valid string',
            'max'      => 'Account number may not be greater than :max characters',
        ],
        'ifsc' => [
            'required' => 'IFSC code is required',
            'string'   => 'IFSC code must be a valid string',
            'max'      => 'IFSC code may not be greater than :max characters',
        ],
        'sac_code' => [
            'required' => 'SAC code is required',
            'string'   => 'SAC code must be a valid string',
            'max'      => 'SAC code may not be greater than :max characters',
        ],
        'swift_code' => [
            'required' => 'Swift code is required',
            'string'   => 'Swift code must be a valid string',
            'max'      => 'Swift code may not be greater than :max characters',
        ],
        'bank_address' => [
            'required' => 'Bank address is required',
            'string'   => 'Bank address must be a valid string',
        ],
        'account_holder_address' => [
            'required' => 'Account holder address is required',
            'string'   => 'Account holder address must be a valid string',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | General Bank Messages
    |--------------------------------------------------------------------------
    */
    'create_success' => 'Bank details added successfully.',
    'create_failed'  => 'Failed to add bank details.',
    'update_success' => 'Bank details updated successfully.',
    'update_failed'  => 'Failed to update bank details.',
    'delete_success' => 'Bank details deleted successfully.',
    'delete_failed'  => 'Failed to delete bank details.',
    'not_found'      => 'Bank details not found.',
    'default_set_success' => 'Default bank updated successfully.',
    'default_set_failed'  => 'Failed to update default bank.',
];
