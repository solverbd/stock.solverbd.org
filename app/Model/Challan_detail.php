<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Challan_detail extends Model
{
    protected $connection = 'mysql';
    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
    
    public function serial()
    {
    	return $this->hasMany(Bill_product_serial::class, 'bill_no','bill_no','product_id', 'product_id');
    }
    
    public function master()
    {
    	return $this->belongsTo(Challan_master::class, 'challan_no','challan_no');
    }
    
    
}
