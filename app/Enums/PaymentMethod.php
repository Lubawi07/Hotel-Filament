<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum PaymentMethod: string implements HasLabel
{
    case QRIS = 'Qris';
    case GOPAY = 'GoPay';
    case DANA = 'Dana';
    case SHOPEEPAY = 'ShopeePay';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::QRIS => 'Qris',
            self::GOPAY => 'GoPay',
            self::DANA =>'Dana',
            self::SHOPEEPAY => 'ShopeePay'
        };
    }
}
