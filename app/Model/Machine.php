<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
	protected $connection = 'mysql3';
    
    public function type()
    {
    	return $this->belongsTo(Machine_type::class,'type_id','type_id');
    }


    public function brand()
    {
    	return $this->belongsTo(Machine_brand::class,'brand_id','brand_id');
    }
}
