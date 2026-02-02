<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'project_id',
        'bank_account_id',
        'client_id',
        'invoice_number',
        'invoice_title',
        'invoice_date',
        'invoice_month',
        'sac_code',
        'currency',
        'subtotal',
        'total_amount',
        'amount_in_words',
        'note',
        'status',
        'is_recurring',
        'billing_day',
        'bank_snapshot',
        'client_snapshot',
        'project_snapshot',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected $casts = [
        'invoice_date'     => 'date:Y-m-d',
        'approved_at'      => 'datetime',
        'is_recurring'     => 'boolean',
        'bank_snapshot'    => 'array',
        'client_snapshot'  => 'array',
        'project_snapshot' => 'array',
        'subtotal'         => 'decimal:2',
        'total_amount'     => 'decimal:2',
    ];
}
