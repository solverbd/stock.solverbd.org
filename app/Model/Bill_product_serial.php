<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Bill_product_serial extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id','customer_id');
    }


    // public function location()
    // {
    // 	return $this->belongsTo(Location_detail::class, 'product_id','product_id','lot_no','lot_no');
    // }

    // public function details()
    // {
    // 	return $this->belongsTo(Bill_detail::class, 'product_id','product_id','bill_no','bill_no');
    // }

    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id','product_id');
    }
    
    public function master()
    {
        return $this->belongsTo(Bill_master::class,'bill_no','bill_no');
    }

    public function challan()
    {
        return $this->belongsTo(Challan_master::class,'bill_no','bill_no');
    }
    
    
}
