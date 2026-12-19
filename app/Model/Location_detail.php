<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Location_detail extends Model
{
    protected $connection = 'mysql';
    public function warehouse()
    {
    	return $this->belongsTo(Warehouse::class, 'house_no', 'house_no');
    }

    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    
}
