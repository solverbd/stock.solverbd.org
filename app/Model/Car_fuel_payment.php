<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;

class Car_fuel_payment extends Model
{
    protected $connection = 'mysql4'; 
	use SoftDeletes; 
    
    public function approved_employee()
    {
        return $this->hasOne(Employee::class, 'emp_id','approve_by')->select('emp_id','first_name','last_name');
    }

    public function mobile_payment()
    {
        return $this->belongsTo(Car_fuel_payment_mobile::class, 'payment_id','payment_id');
    }

    public function bank_payment()
    {
        return $this->belongsTo(Car_fuel_payment_bank::class, 'payment_id','payment_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id')->select('emp_id','first_name','last_name');
    }

    public function purpose()
    {
        return $this->belongsTo(Cash_req_purpose::class,'purpose_type_id','purpose_type_id')->select('purpose_type_id','name');
    }
}
