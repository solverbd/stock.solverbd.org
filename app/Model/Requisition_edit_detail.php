<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Requisition_edit_detail extends Model
{
    protected $connection = 'mysql';
    public function product()
    {
    	return $this->belongsTo(Product::class,'product_id','product_id');
    }
}
