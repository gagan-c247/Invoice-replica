<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Invoice Validation Messages
    |--------------------------------------------------------------------------
    */
    'create_invoice' => [
        'project_id' => [
            'required' => 'Project is required',
        ],
        'client_id' => [
            'required' => 'Client is required',
        ],
        'bank_account_id' => [
            'required' => 'Bank account is required',
        ],
        'invoice_number' => [
            'required' => 'Invoice number is required',
            'unique'   => 'Invoice number already exists',
        ],
        'invoice_title' => [
            'required' => 'Invoice title is required',
        ],
        'invoice_date' => [
            'required' => 'Invoice date is required',
        ],
        'invoice_month' => [
            'required' => 'Invoice month is required',
        ],
        'sac_code' => [
            'required' => 'SAC Code is required',
            'max'      => 'SAC Code must not exceed 10 characters',
        ],
        'currency' => [
            'required' => 'Currency is required',
        ],
        'subtotal' => [
            'required' => 'Subtotal is required',
        ],
        'total_amount' => [
            'required' => 'Total amount is required',
        ],
        'amount_in_words' => [
            'required' => 'Amount in words is required',
        ],
        'note' => [
            'required' => 'Note is required',
        ],
        'status' => [
            'required' => 'Status is required',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | General Invoice Messages
    |--------------------------------------------------------------------------
    */
    'create_success' => 'Invoice created successfully.',
    'create_failed'  => 'Failed to create invoice.',
    'update_success' => 'Invoice updated successfully.',
    'update_failed'  => 'Failed to update invoice.',
    'delete_success' => 'Invoice deleted successfully.',
    'delete_failed'  => 'Failed to delete invoice.',
    'not_found'      => 'Invoice not found.',
];
