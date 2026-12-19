<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    
    protected $connection = 'mysql';
    public function sub_category()
    {
    	return $this->belongsTo(Sub_category::class, 'sub_cat_id', 'sub_cat_id');
    }
    
        // country name
    function country(){
        return $this->belongsTo(Country::class, 'country_id','id')->select('id','name');
    }
}
