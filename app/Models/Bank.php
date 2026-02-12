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
        'bank_address',
        'account_holder_name',
        'account_holder_address',
        'account_number',
        'ifsc_code',
        'sac_code',
        'swift_code',
    ];
}
