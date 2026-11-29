<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // ---- Status pengerjaan ----
    public const STATUS_PENDING = 'menunggu_konfirmasi';
    public const STATUS_ACCEPTED = 'diterima';
    public const STATUS_WASHING = 'sedang_dicuci';
    public const STATUS_IRONING = 'sedang_disetrika';
    public const STATUS_READY = 'siap_diambil';
    public const STATUS_DONE = 'selesai';
    public const STATUS_CANCELLED = 'dibatalkan';

    /** Urutan alur normal + label tampilan. */
    public const ORDER_STATUSES = [
        self::STATUS_PENDING => 'Menunggu Konfirmasi',
        self::STATUS_ACCEPTED => 'Diterima',
        self::STATUS_WASHING => 'Sedang Dicuci',
        self::STATUS_IRONING => 'Sedang Disetrika',
        self::STATUS_READY => 'Siap Diambil',
        self::STATUS_DONE => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    /** Kelas badge Bootstrap per status. */
    public const ORDER_STATUS_BADGES = [
        self::STATUS_PENDING => 'secondary',
        self::STATUS_ACCEPTED => 'info',
        self::STATUS_WASHING => 'primary',
        self::STATUS_IRONING => 'primary',
        self::STATUS_READY => 'warning',
        self::STATUS_DONE => 'success',
        self::STATUS_CANCELLED => 'danger',
    ];

    // ---- Status pembayaran ----
    public const PAY_UNPAID = 'belum_dibayar';
    public const PAY_WAITING = 'menunggu_konfirmasi';
    public const PAY_PAID = 'lunas';

    public const PAYMENT_STATUSES = [
        self::PAY_UNPAID => 'Belum Dibayar',
        self::PAY_WAITING => 'Menunggu Konfirmasi',
        self::PAY_PAID => 'Lunas',
    ];

    public const PAYMENT_STATUS_BADGES = [
        self::PAY_UNPAID => 'danger',
        self::PAY_WAITING => 'warning',
        self::PAY_PAID => 'success',
    ];

    /** Status yang dianggap "sedang diproses" pada dashboard. */
    public const IN_PROGRESS = [
        self::STATUS_ACCEPTED,
        self::STATUS_WASHING,
        self::STATUS_IRONING,
        self::STATUS_READY,
    ];

    protected $fillable = [
        'invoice_number',
        'user_id',
        'order_date',
        'estimated_completion',
        'total_price',
        'payment_status',
        'order_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'estimated_completion' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    // ---- Relasi ----
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    // ---- Scope ----
    public function scopeInProgress($query)
    {
        return $query->whereIn('order_status', self::IN_PROGRESS);
    }

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ---- Accessor tampilan ----
    public function getStatusLabelAttribute(): string
    {
        return self::ORDER_STATUSES[$this->order_status] ?? $this->order_status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::ORDER_STATUS_BADGES[$this->order_status] ?? 'secondary';
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentBadgeAttribute(): string
    {
        return self::PAYMENT_STATUS_BADGES[$this->payment_status] ?? 'secondary';
    }

    /** Total pembayaran yang sudah terkonfirmasi lunas. */
    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments()->where('payment_status', Payment::STATUS_PAID)->sum('amount');
    }

    /** Sisa tagihan (tidak pernah negatif). */
    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) $this->total_price - $this->paid_amount);
    }

    /**
     * Nomor invoice berurutan per hari: INV-YYYYMMDD-0001.
     * Panggil di dalam DB::transaction agar aman; kolom unique menjadi pengaman akhir.
     */
    public static function generateInvoiceNumber(?Carbon $date = null): string
    {
        $date = $date ?? Carbon::now();
        $prefix = 'INV-' . $date->format('Ymd') . '-';

        $last = static::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
