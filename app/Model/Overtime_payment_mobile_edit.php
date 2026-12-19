<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Overtime_payment_mobile_edit extends Model
{
    protected $connection = 'mysql4';
    protected $primaryKey = 'edit_id';
    protected $fillable = [
        'edit_id', 'payment_id', 'company_id', 'transection_id', 'account_id', 'receiver_mobile', 'document', 'cash_out_charge', 'transaction_fee', 
    ];
}
