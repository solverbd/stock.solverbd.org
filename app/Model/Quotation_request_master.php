<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
class Quotation_request_master extends Model
{
    protected $connection = 'mysql';

    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id','customer_id')->where('company_id', Auth::user()->company_id);
    }
    
    public function user()
    {
        return $this->belongsTo(Employee::class, 'user_id','emp_id')->select('emp_id','first_name','last_name');
    }

    public function products()
    {
        return $this->hasMany(Quotation_request_detail::class, 'request_id','request_id')
            ->join('products','quotation_request_details.product_id','products.product_id')
            ->join('brands','products.brand_id','brands.brand_id')
            ->join('sub_categories','products.sub_category_id','sub_categories.sub_cat_id')
            ->join('categories','sub_categories.category_id','categories.category_id')
            ->select('quotation_request_details.*','products.product_name','products.product_name','products.description','products.product_unit','sub_categories.sub_cat_name','categories.category_name','brands.brand_name');
    }
}
