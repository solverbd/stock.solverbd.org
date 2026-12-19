<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_payment extends Model
{
    protected $connection = 'mysql';
    public function details()
    {
    	return $this->hasMany(Workshop_payment_detail::class,'payment_id','payment_id');
    }


    public function supplier()
    {
    	return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
    }


    public function user()
    {
    	return $this->belongsTo(Employee::class, 'user_id','emp_id');
    }


    public function checked()
    {
        return $this->belongsTo(Employee::class, 'checked_by','emp_id');
    }

    public function authorized()
    {
        return $this->belongsTo(Employee::class, 'authorized_by','emp_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','bank_id');
    }


    
}
