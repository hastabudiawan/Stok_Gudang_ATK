<?php

namespace App\Enums;

enum TransactionKind: string
{
    case Regular = 'regular';
    case Correction = 'correction';
    case Opname = 'opname';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Transaksi',
            self::Correction => 'Koreksi',
            self::Opname => 'Stock opname',
        };
    }
}