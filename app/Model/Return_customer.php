<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Return_customer extends Model
{
    protected $connection = 'mysql';

    public function customer()
    {
    	return $this->belongsTo(Customer::class,'customer_id','customer_id');
    }


    public function product()
    {
    	return $this->belongsTo(Product::class,'product_id','product_id');
    }
}
