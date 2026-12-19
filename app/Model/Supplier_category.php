<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier_category extends Model
{
	use SoftDeletes;

    protected $dates = ['deleted_at'];
    
    protected $connection = 'mysql';
    
    public function supplier_type()
    {
    	return $this->belongsTo(Supplier_type::class, 'type_id', 'type_id');
    }
    
}
