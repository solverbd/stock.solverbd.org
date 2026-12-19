<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Overtime_payment_edit extends Model
{
    protected $connection = 'mysql4';
    protected $primaryKey = 'edit_id';
    protected $fillable = [
        'edit_id', 'payment_id','company_id','driver_id','payment_date','payment_amount','note','payment_method','user_id',
    ];
}
