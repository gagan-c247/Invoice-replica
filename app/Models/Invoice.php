<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'billable_date',
        'discount',
        'discount_note',
        'sac_code',
        'currency',
        'subtotal',
        'total_amount',
        'amount_in_words',
        'note',
        'email_subject',
        'email_content',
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
        'interval',
        'recurrence'
    ];

    protected $casts = [
        'invoice_date'     => 'date:d M Y',
        'billable_date'    => 'date:d M Y',
        'approved_at'      => 'datetime: d M Y H:i',
        'is_recurring'     => 'boolean',
        'bank_snapshot'    => 'array',
        'client_snapshot'  => 'array',
        'project_snapshot' => 'array',
        'subtotal'         => 'decimal:2',
        'total_amount'     => 'decimal:2',
        'invoice_items'    => 'array',
        'created_at'       => 'datetime:d M Y, H:i',
        'recurrence'        => 'json',
    ];

    /**
     * Generate invoice number in format: DD + MM + sequence_of_day + YY
     * Example: 9th Feb 2026, 3rd invoice of the day => 09020326
     */
    public static function generateInvoiceNumber($date = null)
    {
        $today = $date ? Carbon::parse($date) : now();
        $day = $today->format('d');   // 09
        $month = $today->format('m'); // 02
        $year = $today->format('y');  // 26

        // Count invoices created today (same calendar day in app timezone)
        $countToday = self::whereDate('created_at', $today->toDateString())->count();
        $sequence = $countToday + 1; // 1-based: 1st, 2nd, 3rd invoice of the day

        $sequencePadded = str_pad((string) $sequence, 2, '0', STR_PAD_LEFT);

        return  $month . $day . $sequencePadded . $year;
    }

    public function approve() {
        return $this->hasOne(User::class,'id','approved_by');
    }


}
