<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\AssignOp\Concat;

class Challan_master extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id', 'customer_id')->select('customer_id','company_name','address','location','attn_name','cc_name');
    }

    public function user()
    {
    	return $this->belongsTo(User::class, 'emp_id', 'user_id');
    }
    
    public function prepared()
    {
        return $this->belongsTo(Employee::class, 'user_id','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }
    
    public function Bill()
    {
    	return $this->belongsTo(Bill_master::class, 'bill_no', 'bill_no')
            ->join('countries','bill_masters.currency','countries.id')
            ->join('settings as payment','bill_masters.payment_option','payment.s_id')
            ->join('settings as delivery','bill_masters.delivery_condition','delivery.s_id')
            ->select('bill_masters.*', 'countries.currency as currency_name','payment.payment as payment_name','delivery.delivery as delivery_name');
    }
    
    
    public function checked()
    {
        return $this->belongsTo(Employee::class, 'checked_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function approved()
    {
        return $this->belongsTo(Employee::class, 'authorized','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function carried()
    {
        return $this->belongsTo(Employee::class, 'carried_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function products()
    {
        return $this->hasMany(Challan_detail::class,'challan_no','challan_no')
        ->join('products','products.product_id','challan_details.product_id')
        ->join('sub_categories','sub_categories.sub_cat_id','products.sub_category_id')
        ->join('categories','categories.category_id','sub_categories.category_id')
        ->join('product_types','product_types.type_id','categories.type_id')
        ->join('brands','brands.brand_id','products.brand_id')
        ->select('challan_details.*','products.product_name','products.product_unit','products.name_type','products.description','brands.brand_name','product_types.type_name','categories.category_name','sub_categories.sub_cat_name');
    }

    protected $casts = [
        'carried_time' => 'datetime',
    ];
    
    
}
