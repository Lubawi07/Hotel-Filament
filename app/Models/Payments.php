<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $table = 'payments';
    protected $column = [
        'booking_id',
        'payment_method',
        'amount_paid',
        'payment_status',
        'transaction_number'
    ];

    public function bookings(){
        // return $this->belongsTo(room_types::class);
    }
}
