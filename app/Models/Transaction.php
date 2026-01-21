<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_VOID = 'void';

    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    protected $fillable = [
        'trx_no',
        'trx_date',
        'type',
        'cash_account_id',
        'category_id',
        'amount',
        'public_note',
        'internal_note',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'void_reason',
    ];

    protected $casts = [
        'trx_date' => 'date',
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $transaction): void {
            if (empty($transaction->trx_no)) {
                $date = $transaction->trx_date
                    ? Carbon::parse($transaction->trx_date)
                    : now();
                $transaction->trx_no = self::generateTrxNo($date);
            }
        });
    }

    public static function generateTrxNo(Carbon $date): string
    {
        $prefix = 'TRX-' . $date->format('Ym') . '-';
        $latest = self::where('trx_no', 'like', $prefix . '%')
            ->orderBy('trx_no', 'desc')
            ->value('trx_no');

        $next = 1;
        if ($latest) {
            $suffix = (int) substr($latest, -4);
            $next = $suffix + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TransactionAttachment::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }
}
