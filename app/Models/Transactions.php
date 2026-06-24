<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'booking_id',
        'payment_type',
        'payment_method',
        'amount_paid',
        'payment_status',
        'paid_at',
        'transaction_number'
    ];

    protected $casts = [
        'payment_status' => BookingStatus::class
    ];

    public function booking(){
        return $this->belongsTo(Bookings::class);
    }
}
