<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cash_requisition_payment_master extends Model
{
    protected $connection = 'mysql4';
    
    public function details()
    {
    	return $this->hasMany(Cash_requisition_payment_detail::class, 'payment_id','payment_id');
    }


    public function bank()
    {
    	return $this->hasOne(Cash_requisition_payment_bank::class, 'payment_id','payment_id');
    }

    public function mobile()
    {
    	return $this->hasOne(Cash_requisition_payment_mobile::class, 'payment_id', 'payment_id');
    }

    public function employee()
    {
    	return $this->belongsTo(Employee::class, 'emp_id', 'emp_id');
    }
  

    public function payment_user()
    {
        return $this->belongsTo(Employee::class, 'payment_by', 'emp_id');
    }
}
