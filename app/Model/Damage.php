<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Damage extends Model
{
    
    public function product()
    {
    	return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
