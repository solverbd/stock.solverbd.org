<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Money_receipt extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
        return $this->belongsTo(Client::class, 'customer_id', 'customer_id');
    }

    public function details()
    {
    	return $this->hasMany(Money_receipt_detail::class, 'receipt_no', 'receipt_no');    	
    }


    public function bank_payment()
    {
        return $this->hasOne(Money_receipt_bank_payment::class, 'receipt_no','receipt_no');
    }

    public function mobile_payment()
    {
        return $this->hasOne(Money_receipt_mobile_payment::class, 'receipt_no','receipt_no');
    }
    

    public function user()
    {
    	return $this->belongsTo(Employee::class,'user_id','emp_id');
    }

    public function distribution()
    {
        return $this->hasOne(Money_receipt_distribution::class, 'receipt_no','receipt_no');
    }

    public function distribution_others()
    {
        return $this->hasMany(Money_receipt_distribution_other::class, 'receipt_no','receipt_no');
    }
}
