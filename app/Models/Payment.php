<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHOD_CASH = 'tunai';
    public const METHOD_TRANSFER = 'transfer';

    public const METHODS = [
        self::METHOD_CASH => 'Tunai',
        self::METHOD_TRANSFER => 'Transfer',
    ];

    public const STATUS_WAITING = 'menunggu_konfirmasi';
    public const STATUS_PAID = 'lunas';
    public const STATUS_REJECTED = 'ditolak';

    public const STATUSES = [
        self::STATUS_WAITING => 'Menunggu Konfirmasi',
        self::STATUS_PAID => 'Lunas',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    public const STATUS_BADGES = [
        self::STATUS_WAITING => 'warning',
        self::STATUS_PAID => 'success',
        self::STATUS_REJECTED => 'danger',
    ];

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'payment_date',
        'payment_status',
        'proof_of_payment',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->payment_status] ?? 'secondary';
    }

    public function getTransactionNumberAttribute(): string
    {
        return 'TRX-' . str_pad((string) $this->getKey(), 8, '0', STR_PAD_LEFT);
    }
}
