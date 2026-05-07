<?php

namespace App\Models;

use App\Casts\EncryptedCast;
use App\Casts\EncryptedDecimalCast;
use App\Casts\EncryptedJsonCast;
use App\Services\InvoiceEncryptionService;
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
        'ref_token',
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
        // Plain fields — needed for DB queries and filtering.
        'invoice_date'     => 'date:d M Y',
        'billable_date'    => 'date:d M Y',
        'approved_at'      => 'datetime: d M Y H:i',
        'is_recurring'     => 'boolean',
        'recurrence'       => 'json',
        'created_at'       => 'datetime:d M Y, H:i',

        // Encrypted decimal fields (stored as text in DB after migration).
        'subtotal'         => EncryptedDecimalCast::class . ':2',
        'discount'         => EncryptedDecimalCast::class . ':2',
        'total_amount'     => EncryptedDecimalCast::class . ':2',

        // Encrypted string fields.
        'invoice_title'    => EncryptedCast::class,
        'amount_in_words'  => EncryptedCast::class,
        'note'             => EncryptedCast::class,
        'discount_note'    => EncryptedCast::class,
        'sac_code'         => EncryptedCast::class,
        'email_subject'    => EncryptedCast::class,
        'email_content'    => EncryptedCast::class,

        // Encrypted JSON fields (stored as longText in DB after migration).
        'bank_snapshot'    => EncryptedJsonCast::class,
        'client_snapshot'  => EncryptedJsonCast::class,
        'project_snapshot' => EncryptedJsonCast::class,
        'invoice_items'    => EncryptedJsonCast::class,
    ];

    protected static function boot(): void
    {
        parent::boot();

        // Auto-populate ref_token whenever a new invoice is created.
        static::creating(function (Invoice $invoice) {
            if ($invoice->invoice_number && empty($invoice->ref_token)) {
                $invoice->ref_token = app(InvoiceEncryptionService::class)
                    ->encryptRef($invoice->invoice_number);
            }
        });
    }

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
