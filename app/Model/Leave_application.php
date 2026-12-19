<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Leave_application extends Model
{
    protected $connection = 'mysql4';

    public function employee()
    {
    	return $this->belongsTo(Employee::class,'user_id','emp_id');
    }


    public function leave_cat()
    {
    	return $this->belongsTo(Leave_category::class,'leave_cat_id','leave_cat_id');
    }
}
