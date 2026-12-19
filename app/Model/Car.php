<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
	protected $connection = 'mysql';
     protected $primaryKey = 'car_id';
}
