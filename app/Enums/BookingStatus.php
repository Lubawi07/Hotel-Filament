<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Support\Contracts\HasColor;

enum BookingStatus: string implements HasLabel, HasColor
{
    case PENDING = 'Diproses';
    case CONFIRMED = 'Dikonfimasi';
    case CANCELLED = 'Dibatalkan';
    case COMPLETED = 'Selesai';
    case REFUNDED = 'Dana dikembalikan';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::PENDING => 'Diproses',
            self::CONFIRMED => 'Dikonfirmasi',
            self::CANCELLED => 'Dibatalkan',
            self::COMPLETED => 'Selesai',
            self::REFUNDED => 'Dana dikembalikan'
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PENDING => 'info',
            self::CONFIRMED => 'primary',
            self::CANCELLED => 'warning',
            self::COMPLETED => 'success',
            self::REFUNDED => 'danger'
        };
    }
}
