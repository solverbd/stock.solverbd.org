<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Overtime_payment_bank extends Model
{
    protected $connection = 'mysql4';
    protected $fillable = [
        'payment_id', 'company_id', 'transection_id', 'account_id', 'document',
    ];

    public function bank_account()
    {
    	return $this->belongsTo(Bank_account::class, 'account_id','bank_id');
    }
}
