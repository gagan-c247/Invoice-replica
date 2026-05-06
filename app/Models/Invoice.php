<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
     * Generate a unique invoice number in format: MMDDSSYY
     * Example: 9th Feb 2026, 3rd invoice of that date => 02090326
     *
     * Uniqueness is guaranteed by checking existing `invoice_number`s in DB
     * (and the DB unique index is the final guard).
     */
    public static function generateInvoiceNumber($date = null)
    {
        $dayRef = $date ? Carbon::parse($date) : now();
        $day = $dayRef->format('d');   // 09
        $month = $dayRef->format('m'); // 02
        $year = $dayRef->format('y');  // 26

        // Pattern: MMDDSSYY (SS = 2-digit sequence)
        $prefix = "{$month}{$day}";
        $suffix = $year;

        // Find the current max sequence for that date from invoice_number itself.
        // This is more accurate than `created_at` and resilient to backdated invoices.
        $maxSeq = self::query()
            ->where('invoice_number', 'like', "{$prefix}__{$suffix}")
            ->selectRaw("MAX(CAST(SUBSTRING(invoice_number, 5, 2) AS UNSIGNED)) as max_seq")
            ->value('max_seq');

        $sequence = ((int) $maxSeq) + 1;

        // Safety loop: if something already exists (race / manual edits), keep incrementing.
        while (true) {
            $sequencePadded = str_pad((string) $sequence, 2, '0', STR_PAD_LEFT);
            $candidate = "{$prefix}{$sequencePadded}{$suffix}";

            if (! self::query()->where('invoice_number', $candidate)->exists()) {
                return $candidate;
            }

            $sequence++;
        }
    }

    public function approve()
    {
        return $this->hasOne(User::class, 'id', 'approved_by');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }


}
