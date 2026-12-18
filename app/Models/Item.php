<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    // current_stock SENGAJA tidak masuk fillable: hanya StockService yang boleh mengubahnya.
    protected $fillable = ['code', 'name', 'unit', 'min_stock', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'min_stock' => 'integer',
            'current_stock' => 'integer',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    /** Barang yang stoknya di bawah stok minimum. */
    public function scopeBelowMinimum(Builder $query): Builder
    {
        return $query->whereColumn('current_stock', '<', 'min_stock');
    }

    /** habis | menipis | aman */
    public function getStatusAttribute(): string
    {
        return match (true) {
            $this->current_stock <= 0 => 'habis',
            $this->current_stock < $this->min_stock => 'menipis',
            default => 'aman',
        };
    }
}