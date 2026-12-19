<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Quotation_detail extends Model
{
    protected $connection = 'mysql';
    public function product()
    {
    	return $this->belongsTo(Product_view::class,'product_id', 'product_id');
    }

    public function user()
    {
    	return $this->belongsTo(User::class, 'emp_id', 'user_id');
    }
    
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id', 'customer_id');
    }
    
    
    public function manual()
    {
        return $this->hasOne(Quotation_manual_detail::class,'product_id','product_id');
    }
    
}
