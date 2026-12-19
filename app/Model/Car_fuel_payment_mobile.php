<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car_fuel_payment_mobile extends Model
{
    protected $connection = 'mysql4';  
    use SoftDeletes; 

    public function account()
    {
        return $this->belongsTo(Mobile_banking_account::class, 'account_id','account_id');
    }
}
