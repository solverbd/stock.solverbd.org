<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product_stock extends Model
{
    

    protected $connection = 'mysql';
    
    public function supplier()
	{
		return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
	}

	public function product()
	{
		return $this->belongsTo(Product::class,'product_id','product_id');
	}

	
	
}
