<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Money_receipt_distribution_other extends Model
{
    protected $connection = 'mysql';

    public function bank()
    {
    	return $this->belongsTo(Bank_account::class ,'account_id','bank_id');
    }

    public function mobile()
    {
    	return $this->belongsTo(Mobile_banking_account::class ,'account_id','account_id');
    }
}
