<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Purchase_detail extends Model
{
    
    protected $connection = 'mysql';

	public function supplier()
	{
		return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
	}
	
	public function factory()
	{
		return $this->belongsTo(Client::class,'customer_id','customer_id');
	}

	public function product()
	{
		return $this->belongsTo(Product_view::class,'product_id','product_id');
	}
	
	public function master()
	{
		return $this->belongsTo(Purchase_master::class,'lot_no','lot_no');
	}

	

	
}
