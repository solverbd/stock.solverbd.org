<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Purchase_details_view extends Model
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

    public function warehouse()
    {
    	return $this->belongsTo(Warehouse::class,'house_no','house_no');
    }

    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id','brand_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id','category_id');
    }

    public function sub_category()
    {
        return $this->belongsTo(Sub_category::class, 'sub_cat_id','sub_cat_id');
    }

    public function master()
    {
        return $this->belongsTo(Purchase_master::class, 'lot_no', 'lot_no');
    }

    
}
