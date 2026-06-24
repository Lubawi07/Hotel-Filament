<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Model;

class Rooms extends Model
{
    protected $table = 'rooms';
    protected $fillable = [
        'room_image',
        'room_number',
        'room_price',
        'facility_id',
        'room_type_id',
        'status'
    ];

    // Gunakan casts jika ingin menggunakan warna enumnya biar bisa otomatis
    protected $casts = [
        'status' => RoomStatus::class
    ];

    public function facility(){
        return $this->belongsToMany(Facilities::class);
    }

    public function room_type(){
        return $this->belongsTo(room_types::class);
    }
}
