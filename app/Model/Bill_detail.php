<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Bill_detail extends Model
{
    protected $connection = 'mysql';
    public function product()
    {
    	return $this->belongsTo(Product::class,'product_id','product_id');
    }

    public function master()
    {
    	return $this->belongsTo(Bill_master::class, 'bill_no','bill_no');
    }
    
    
    public function product_detail()
    {
    	return $this->belongsTo(Product_view::class,'product_id', 'product_id');
    }
   
}
