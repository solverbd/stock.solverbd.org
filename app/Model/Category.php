<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{  
    protected $connection = 'mysql';

    public function product_type()
    {
    	return $this->belongsTo(Product_type::class, 'type_id','type_id');
    }
}
