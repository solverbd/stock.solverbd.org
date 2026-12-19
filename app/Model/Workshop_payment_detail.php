<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_payment_detail extends Model
{
    

    public function bill()
    {
    	return $this->belongsTo(Workshop_bill_master::class,'workshop_bill_no','workshop_bill_no');
    }
}
