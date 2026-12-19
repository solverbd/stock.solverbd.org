<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_challan_detail extends Model
{
    

    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id','product_id');
    }
    
    public function master()
    {
    	return $this->belongsTo(Workshop_challan_master::class,'workshop_challan_no','workshop_challan_no');
    }
    
    
    public function productv()
    {
        return $this->belongsTo(Product_view::class, 'product_id', 'product_id');
    }


}
