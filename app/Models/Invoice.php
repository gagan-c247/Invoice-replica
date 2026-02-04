<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mpdf\Tag\P;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'bank_account_id',
        'client_id',
        'project_id',
        'invoice_number',
        'invoice_title',
        'invoice_date',
        'discount',
        'sac_code',
        'currency',
        'subtotal',
        'discount',
        'total_amount',
        'amount_in_words',
        'note',
        'status',
        'is_recurring',
        'billing_day',
        'bank_snapshot',
        'client_snapshot',
        'project_snapshot',
        'invoice_items',
        'approved_by',
        'approved_at',
        'created_by',
        'invoice_type',
        'next_recurring_date',
        'interval'
    ];

    protected $casts = [
        'invoice_date'     => 'date:d M Y',
        'approved_at'      => 'datetime: d M Y H:i',
        'is_recurring'     => 'boolean',
        'bank_snapshot'    => 'array',
        'client_snapshot'  => 'array',
        'project_snapshot' => 'array',
        'subtotal'         => 'decimal:2',
        'total_amount'     => 'decimal:2',
        'invoice_items'    => 'array',
        'created_at'       => 'datetime:d M Y, H:i',
    ];

    public static function generateInvoiceNumber()
    {
        $prefix = 'C247';

        $lastInvoice = self::latest('id')->first();


        if ($lastInvoice && str_starts_with($lastInvoice->invoice_number, $prefix)) {
            \Log::info($lastInvoice->invoice_number);
            $number = (int) substr($lastInvoice->invoice_number, strlen($prefix)) + 1;
        } else {
            $number = 1;
        }

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function approve() {
        return $this->hasOne(User::class,'id','approved_by');
    }


}
