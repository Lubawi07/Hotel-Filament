<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum PaymentType: string implements HasLabel
{
    case CASH = 'Tunai';
    case TRANSFER = 'Transfer';
    case CREDIT = 'Kredit';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::CASH => 'Tunai',
            self::TRANSFER => 'Transfer',
            self::CREDIT => 'Kredit'
        };
    }


}
