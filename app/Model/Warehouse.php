<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    public function room()
    {
    	return $this->hasMany(Warehouse_room::class, 'room_no', 'room_no');
    }
}
