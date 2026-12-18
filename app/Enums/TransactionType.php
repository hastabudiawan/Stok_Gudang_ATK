<?php

namespace App\Enums;

enum TransactionType: string
{
    case In = 'in';
    case Out = 'out';

    public function label(): string
    {
        return match ($this) { self::In => 'Masuk', self::Out => 'Keluar' };
    }

    /** +1 untuk masuk, -1 untuk keluar */
    public function sign(): int
    {
        return $this === self::In ? 1 : -1;
    }

    public function opposite(): self
    {
        return $this === self::In ? self::Out : self::In;
    }
}