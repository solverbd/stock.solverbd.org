<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_challan_product_serial extends Model
{
    
    public function serial()
    {
    	return $this->belongsTo(Product::class, 'product_id','product_id');
    }


    public function master()
    {
    	return $this->belongsTo(Workshop_challan_master::class, 'workshop_challan_no','workshop_challan_no');
    }
    
    
}
