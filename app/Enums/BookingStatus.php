<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'Diproses';
    case CONFIRMED = 'Dikonfimasi';
    case CANCELLED = 'Dibatalkan';
}
