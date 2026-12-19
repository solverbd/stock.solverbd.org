<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Bill_master extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id', 'customer_id')->select('customer_id','company_name','address','location','attn_name','cc_name');
    }

    public function challan()
    {
    	return $this->hasMany(Challan_master::class, 'bill_no', 'bill_no')->select('challan_no','bill_no','challan_date');
    }

    public function supplier()
    {
    	return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id')->select('supplier_id','company_name','address');
    }
    
    public function requisition()
    {
        return $this->belongsTo(Requisition_master::class, 'req_no', 'req_no');
    }    
    
    public function prepared()
    {
        return $this->belongsTo(Employee::class, 'user_id','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function checked()
    {
        return $this->belongsTo(Employee::class, 'checked_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function approved()
    {
        return $this->belongsTo(Employee::class, 'approved_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function carried()
    {
        return $this->belongsTo(Employee::class, 'carried_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }


    public function delivery()
    {
        return $this->belongsTo(Setting::class,'delivery_condition','s_id');
    }

    public function refer()
    {
        return $this->belongsTo(Employee::class,'refer_by','emp_id')->select('emp_id','first_name','middle_name','last_name','signature');
    }

    public function payment()
    {
        return $this->belongsTo(Setting::class,'payment_option','s_id');
    }


    public function details()
    {
        return $this->hasMany(Bill_detail::class,'bill_no','bill_no');
    }

    public function products()
    {
        return $this->hasMany(Bill_detail::class,'bill_no','bill_no')
        ->join('products','products.product_id','bill_details.product_id')
        ->join('sub_categories','sub_categories.sub_cat_id','products.sub_category_id')
        ->join('categories','categories.category_id','sub_categories.category_id')
        ->join('product_types','product_types.type_id','categories.type_id')
        ->join('brands','brands.brand_id','products.brand_id')
        ->select('bill_details.*','products.product_name','products.product_unit','products.name_type','products.description','brands.brand_name','product_types.type_name','categories.category_name','sub_categories.sub_cat_name');
    }
    
    
    public function vat_deduct_bills()
    {
        return $this->hasMany(Bill_master::class, 'customer_id', 'customer_id')->where('vat_deduct','>',0)->orWhere('bad_debt','>',0)->latest();
    }
    
    public function currency_info()
    {
        return $this->belongsTo(Country::class,'currency','id');
    }

    public function bad_debt_deduct()
    {
        return $this->belongsTo(Bad_debt_deduct::class,'bill_no','bill_no');
    }
    
    public function latestPayment()
    {
        return $this->belongsTo(Money_receipt_view::class, 'bill_no','bill_no')->latest('receipt_date');
    }

    protected $casts = [
        'checked_time' => 'datetime',
        'approved_time' => 'datetime',
        'carried_time' => 'datetime',
    ];


}
