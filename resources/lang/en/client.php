<?php

return [
    'create_client' => [
        'name' => [
            'required' => 'Client name is required',
            'maxlength' => 'Maximum 100 characters allowed',
            'minlength' => 'Minimum 3 characters required',
        ],
        'business_number' => [
            'maxlength' => 'Maximum 50 characters allowed',
        ],
        'email' => [
            'required' => 'Email is required',
            'email' => 'Please enter a valid email address',
            'maxlength' => 'Maximum 150 characters allowed',
        ],
        'phone' => [
            'required' => 'Phone number is required',
            'digits' => 'Only numeric digits are allowed',
            'maxlength' => 'Maximum 10 characters allowed',
        ],
        'address_line_1' => [
            'required' => 'Address line 1 is required',
            'maxlength' => 'Maximum 255 characters allowed',
        ],
        'city' => [
            'required' => 'City is required',
            'maxlength' => 'Maximum 100 characters allowed',
        ],
        'state' => [
            'required' => 'State is required',
            'maxlength' => 'Maximum 100 characters allowed',
        ],
        'country' => [
            'required' => 'Country is required',
            'maxlength' => 'Maximum 100 characters allowed',
        ],
        'status' => [
            'required' => 'Status is required',
        ],
        'notes' => [
            'maxlength' => 'Maximum 500 characters allowed',
        ],
    ],

    'fetch_success' => ':attribute fetched successfully.',
    'create_success' => ':attribute created successfully.',
    'create_failed' => 'Failed to create :attribute.',
    'update_success' => ':attribute updated successfully.',
    'update_failed' => 'Failed to update :attribute.',
    'delete_success' => ':attribute deleted successfully.',
    'delete_failed' => 'Failed to delete :attribute.',
    'status_change_success' => 'Status changed successfully.',
    'status_change_failed' => 'Failed to change status.',
];
