<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'bank_accounts';

    protected $fillable = [
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];
}
