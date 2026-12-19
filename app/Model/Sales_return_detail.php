<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Sales_return_detail extends Model
{
    protected $connection = 'mysql';
    public function master()
    {
    	return $this->belongsTo(Sales_return_master::class, 'return_id', 'return_id');
    }


    public function product()
    {
    	return $this->belongsTo(Product::class,'product_id','product_id');
    }
}
