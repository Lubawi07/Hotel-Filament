<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class room_types extends Model
{
    protected $table = 'room_types';

    protected $column = [
        'type',
        'room_price',
        'description',
        'capacity'
    ];

    public function rooms(){
        return $this->hasMany(Rooms::class);
    }
}
