<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public const UNITS = [
        'kg' => 'per kg',
        'item' => 'per item',
    ];

    protected $fillable = [
        'service_name',
        'description',
        'price',
        'unit',
        'estimated_days',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'estimated_days' => 'integer',
        'is_active' => 'boolean',
    ];

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getUnitLabelAttribute(): string
    {
        return self::UNITS[$this->unit] ?? $this->unit;
    }

    /** "Rp 8.000" */
    public function getPriceFormattedAttribute(): string
    {
        return Format::rupiah($this->price);
    }

    /** "3 hari" atau "1 hari (kilat)" */
    public function getEstimateLabelAttribute(): string
    {
        return $this->estimated_days . ' hari';
    }

    /** Ikon Bootstrap Icons berdasarkan nama layanan. */
    public function getIconAttribute(): string
    {
        $name = strtolower($this->service_name);

        return match (true) {
            str_contains($name, 'express') => 'bi-lightning-charge',
            str_contains($name, 'sepatu') => 'bi-stars',
            str_contains($name, 'bed') => 'bi-moon-stars',
            str_contains($name, 'setrika saja') => 'bi-wind',
            str_contains($name, 'setrika') => 'bi-droplet-half',
            default => 'bi-basket',
        };
    }
}
