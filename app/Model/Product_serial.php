<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product_serial extends Model
{
    protected $connection = 'mysql';
    public function product()
	{
		return $this->belongsTo(Product::class, 'product_id', 'product_id');
	}
	
	
	public function product_detail()
	{
		return $this->belongsTo(Product_view::class, 'product_id', 'product_id');
	}
	
	
	public function purchase()
	{
		return $this->belongsTo(Purchase_master::class,'lot_no','lot_no');
	}
}
