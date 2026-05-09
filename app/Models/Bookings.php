<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookings extends Model
{
    protected $table = 'bookings';
    protected $column = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        ''
    ];
}
