<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_bill_product_detail extends Model
{
    protected $connection = 'mysql';
    public function product()
    {
        return $this->belongsTo(Product_view::class, 'product_id','product_id');
    }
}
