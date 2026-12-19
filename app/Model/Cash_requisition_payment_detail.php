<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cash_requisition_payment_detail extends Model
{
    protected $connection = 'mysql4';

    public function requisition_master()
    {
    	return $this->belongsTo(Archive_cash_requisition_master::class, 'req_id','req_id');
    }
    
    public function payment()
    {
        return $this->belongsTo(Cash_requisition_payment_master::class, 'payment_id','payment_id');
    }
}
