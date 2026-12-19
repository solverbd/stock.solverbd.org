<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Warehouse_room extends Model
{
    public function rack()
    {
    	return $this->hasMany(Rack::class, 'room_no', 'room_no');
    }
}
