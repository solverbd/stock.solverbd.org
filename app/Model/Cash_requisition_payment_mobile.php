<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cash_requisition_payment_mobile extends Model
{
    protected $connection = 'mysql4';
    public function account(){
        return $this->belongsTo(Mobile_banking_account::class, 'account_id', 'account_id');
    }
}
