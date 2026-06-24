<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class Bookings extends Model
{
    protected $table = 'bookings';
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'total_price',
        'status'
    ];

    // Gunakan casts jika ingin menggunakan warna enumnya biar bisa otomatis
    protected $casts = [
        'status' => BookingStatus::class
    ];

    public function transaction(){
        return $this->hasMany(Transactions::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function room(){
        return $this->belongsTo(Rooms::class);
    }
}
