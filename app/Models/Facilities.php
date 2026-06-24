<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facilities extends Model
{
    protected $table = 'facilities';
    protected $fillable = [
        'name',
        'icon',
        'is_active'
    ];

    public function room(){
        return $this->belongsToMany(Rooms::class);
    }
}
