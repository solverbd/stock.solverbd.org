<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product_sale_view extends Model
{
    protected $connection = 'mysql';
    
	public function factory()
	{
	   	return $this->belongsTo(Client::class, 'customer_id', 'customer_id');
	}


    public function product()
    {
    	return $this->belongsTo(Product::class,'product_id','product_id');
    }   

    public function product_view()
    {
        return $this->belongsTo(Product_view::class,'product_id','product_id');
    }


    public function purchase()
    {
    	return $this->belongsTo(Purchase_master::class,'lot_no','lot_no');
    }
    
        public function sub_category()
    {
        return $this->belongsTo(Sub_category::class,'sub_cat_id','sub_cat_id');
    }
    
    
    public function bill()
    {
        return $this->belongsTo(Bill_master::class,'bill_no','bill_no');
    }
    
}
