<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Supplier_payment_detail extends Model
{
    
    public function bill()
    {
    	return $this->belongsTo(Purchase_master::class, 'lot_no','lot_no');
    }
}
