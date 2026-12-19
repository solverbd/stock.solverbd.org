<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Overtime_payment_detail extends Model
{
    use SoftDeletes; 
    protected $connection = 'mysql4';
    protected $fillable = [
        'payment_id','company_id','schedule_id','overtime_amount',
    ];
}
