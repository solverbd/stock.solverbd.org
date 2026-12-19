<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_cash_requisition_detail extends Model
{
    protected $connection = 'mysql4';
    

    public function factory()
    {
        return $this->belongsTo(Client::class, 'factory_id', 'customer_id');
    }
    public function purpose()
    {
        return $this->belongsTo(Cash_req_purpose::class, 'purpose_type_id', 'purpose_type_id');
    }
}
