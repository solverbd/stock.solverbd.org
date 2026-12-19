<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Overtime_payment_detail_edit extends Model
{
    protected $connection = 'mysql4';
    protected $primaryKey = 'edit_id';
    protected $fillable = [
        'edit_id', 'payment_id','company_id','schedule_id','overtime_amount',
    ];
}
