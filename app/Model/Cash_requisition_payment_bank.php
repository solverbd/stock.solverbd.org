<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cash_requisition_payment_bank extends Model
{
    protected $connection = 'mysql4';
    public function bank_account()
    {
    	return $this->belongsTo(Bank_account::class, 'account_id','bank_id');
    }
}
