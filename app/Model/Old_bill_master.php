<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Old_bill_master extends Model
{
    protected $connection = 'mysql5';
    protected $table = 'bill_masters';
    public function details()
    {
    	return $this->hasMany(Old_bill_detail::class, 'bill_no', 'bill_no');
    }
    
    
    public function serials()
    {
    	return $this->hasMany(Old_bill_product_serial::class, 'bill_no', 'bill_no');
    }
    
    
}
