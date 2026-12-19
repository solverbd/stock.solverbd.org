<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;

class Car_fuel extends Model
{
    protected $connection = 'mysql4';  
	use SoftDeletes;
    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id', 'car_id')->select('car_id', 'car_name', 'car_no');
    }

    public function approved_employee()
    {
        return $this->hasOne(User::class,  'emp_id', 'approve_by')->select('emp_id', 'name');
    }
}
