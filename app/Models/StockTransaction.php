<?php

namespace App\Models;

use App\Enums\TransactionKind;
use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use LogicException;

class StockTransaction extends Model
{
    public const UPDATED_AT = null; // ledger tidak punya updated_at

    protected $fillable = [
        'idempotency_key', 'item_id', 'user_id', 'type', 'kind', 'quantity',
        'transaction_date', 'party', 'note', 'corrects_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'kind' => TransactionKind::class,
            'transaction_date' => 'date',
            'quantity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Syarat soal: transaksi tersimpan tidak bisa diedit atau dihapus.
        static::updating(function () {
            throw new LogicException('Transaksi tidak boleh diubah. Buat transaksi koreksi.');
        });
        static::deleting(function () {
            throw new LogicException('Transaksi tidak boleh dihapus. Buat transaksi koreksi.');
        });
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Transaksi koreksi yang membatalkan transaksi ini (jika ada). */
    public function correction(): HasOne
    {
        return $this->hasOne(self::class, 'corrects_id');
    }

    /** Transaksi asal yang dikoreksi oleh transaksi ini (jika ini koreksi). */
    public function corrects(): BelongsTo
    {
        return $this->belongsTo(self::class, 'corrects_id');
    }
}