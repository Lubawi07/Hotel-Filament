<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RoomTypes: string implements HasColor, HasLabel
{
    case STANDARD = 'Standar';
    case DELUXE = 'Deluxe';
    case SUITE = 'Suite';

    public function getLabel(): string|Htmlable|null
    {
        // return $this->name;
        return match ($this) {
            self::STANDARD => 'Standar',
            self::DELUXE => 'Deluxe',
            self::SUITE => 'Suite',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::STANDARD => 'primary',
            self::DELUXE => 'warning',
            self::SUITE => 'success'
        };
    }
}
