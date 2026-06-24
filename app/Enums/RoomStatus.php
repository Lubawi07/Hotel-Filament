<?php

namespace App\Enums;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RoomStatus: string implements HasColor, HasLabel
{
    // Real data
    case AVAILABLE = 'Tersedia';
    case MAINTENANCE = 'Dipelihara';

    // Label data (not real but helpful to showing it on component)
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::AVAILABLE => 'Tersedia',
            self::MAINTENANCE => 'Dipelihara',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::AVAILABLE => 'success',
            self::MAINTENANCE => 'danger',
        };
    }
}
