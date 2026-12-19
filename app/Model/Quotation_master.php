<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Quotation_master extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsto(Client::class, 'customer_id', 'customer_id');
    }
    
    public function prepared()
    {
    	return $this->belongsTo(Employee::class, 'user_id','emp_id');
    }

    public function checked()
    {
    	return $this->belongsTo(Employee::class, 'checked_by','emp_id');
    }


    public function author()
    {
    	return $this->belongsTo(Employee::class, 'authorized','emp_id');
    }


    public function delivery()
    {
        return $this->belongsTo(Setting::class,'delivery_option','s_id');
    }

    public function payment()
    {
        return $this->belongsTo(Setting::class,'payment_option','s_id');
    }

    public function products()
    {
        return $this->hasMany(Quotation_detail::class,'qut_no','qut_no')
        ->join('products','products.product_id','quotation_details.product_id')
        ->join('sub_categories','sub_categories.sub_cat_id','products.sub_category_id')
        ->join('categories','categories.category_id','sub_categories.category_id')
        ->join('product_types','product_types.type_id','categories.type_id')
        ->join('brands','brands.brand_id','products.brand_id')
        ->select('quotation_details.*','products.product_name','products.product_unit','products.name_type','products.description','brands.brand_name','product_types.type_name','categories.category_name','sub_categories.sub_cat_name');
    }
    protected $casts = [
        'checked_time' => 'datetime',
        'approved_time' => 'datetime',
        'carried_time' => 'datetime',
    ];
    
}
