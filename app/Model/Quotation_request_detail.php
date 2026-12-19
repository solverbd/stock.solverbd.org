<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Quotation_request_detail extends Model
{
    protected $connection = 'mysql';

    public function product()
    {
        return $this->belongsTo(Product_view::class, 'product_id','product_id')->where('company_id', Auth::user()->company_id);
    }
}
