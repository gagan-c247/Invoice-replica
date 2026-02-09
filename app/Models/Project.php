<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'project_code',
        'short_code',
        'project_name',
        'description',
        'status',
        'billing_type',
        'default_sac_code',
        'default_currency',
        'billing_day_of_month',
        'auto_generate_invoice',
        'last_invoiced_month',
        'is_billable',
        'is_locked',
    ];

    protected $casts = [
        'auto_generate_invoice' => 'boolean',
        'is_billable'           => 'boolean',
        'is_locked'             => 'boolean',
        'billing_day_of_month'  => 'integer',
    ];

    // Relationships
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
