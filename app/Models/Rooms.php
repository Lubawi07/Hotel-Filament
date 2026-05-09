<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rooms extends Model
{
    protected $table = 'rooms';
    protected $column = [
        'room_image',
        'room_number',
        'room_type_id',
        'status'
    ];

    public function room_types(){
        return $this->belongsTo(room_types::class);
    }
}
