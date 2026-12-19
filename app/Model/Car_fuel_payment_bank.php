<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car_fuel_payment_bank extends Model
{
    protected $connection = 'mysql4';  
    use SoftDeletes; 

    public function bank()
    {
        return $this->belongsTo(Bank_account::class,'account_id','bank_id');
    }
}
