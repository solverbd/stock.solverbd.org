<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Money_receipt_distribution extends Model
{
    protected $connection = 'mysql';
    public function money_receipt()
    {
    	return $this->belongsTo(Money_receipt::class,'receipt_no','receipt_no');
    }

    public function bank()
    {
    	return $this->hasOne(Bank_account::class,'bank_id','bank_id');
    }
}
