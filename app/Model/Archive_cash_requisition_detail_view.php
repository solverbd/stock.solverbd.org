<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_cash_requisition_detail_view extends Model
{
    protected $connection = 'mysql4';

    public function master()
    {
        return $this->belongsTo(Archive_cash_requisition_master_view::class, 'req_id','req_id');
    }

    public function amaster()
    {
        return $this->belongsTo(Archive_cash_requisition_master::class, 'req_id','req_id');
    }

    public function requisition_payment()
    {
        return $this->belongsTo(Cash_requisition_payment_detail_view::class, 'req_id','req_id');
    }
}
