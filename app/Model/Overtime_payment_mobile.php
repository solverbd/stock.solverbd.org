<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Overtime_payment_mobile extends Model
{
    protected $connection = 'mysql4';
    protected $fillable = [
        'payment_id', 'company_id', 'transection_id', 'account_id', 'receiver_mobile', 'document', 'cash_out_charge', 'transaction_fee', 
    ];
    public function account(){
        return $this->belongsTo(Mobile_banking_account::class, 'account_id', 'account_id');
    }
}
