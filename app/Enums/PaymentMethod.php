<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'Tunai';
    case TRANSFER = 'Transfer';
    case CREDIT = 'Kredit';
}
