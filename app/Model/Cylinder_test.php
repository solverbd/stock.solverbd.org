<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cylinder_test extends Model
{

	protected $connection = 'mysql';
	
    public function test_emp()
    {
        return $this->belongsTo(Employee::class, 'test_by','emp_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id','car_id');
    }

}
