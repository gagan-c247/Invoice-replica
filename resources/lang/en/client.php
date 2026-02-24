<?php

return [
    'create_client' => [
        'name' => [
            'maxlength' => 'Maximum 100 characters allowed',
            'minlength' => 'Minimum 3 characters required',
        ],
        'organization_name' => [
            'required' => 'Organization name is required',
            'maxlength' => 'Maximum 100 characters allowed',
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
        'address' => [
            'required' => 'Address is required',
            'maxlength' => 'Maximum 1000 characters allowed',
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
