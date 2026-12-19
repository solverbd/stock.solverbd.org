<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Insurance extends Model
{
    protected $connection = 'mysql';
    public function car()
    {
    	return $this->belongsTo(Car::class,'car_id','car_id');
    }
}
