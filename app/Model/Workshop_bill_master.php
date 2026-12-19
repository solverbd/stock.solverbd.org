<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
class Workshop_bill_master extends Model
{
    
    protected $connection = 'mysql';
    public function supplier()
    {
    	return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
    }

    public function factory()
    {
        return $this->belongsTo(Client::class,'factory_id','customer_id');
    }
    
    public function car()
    {
        return $this->belongsTo(Car::class,'car_id','car_id');
    }


 
    public function details()
    {
    	return $this->hasMany(Workshop_bill_detail::class,'workshop_bill_no','workshop_bill_no');
    }

    public function products()
    {
        return $this->hasMany(Workshop_bill_product_detail::class, 'workshop_bill_no','workshop_bill_no');
    }


    public function user()
    {
    	return $this->belongsTo(Employee::class, 'user_id','emp_id');
    }
    
    
    public function requisition()
    {
        return $this->belongsTo(Archive_cash_requisition_master::class,'req_id','req_id');
    }




}
