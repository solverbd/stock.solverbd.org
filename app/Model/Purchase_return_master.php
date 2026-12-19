<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Purchase_return_master extends Model
{
    
    protected $connection = 'mysql';
    public function supplier()
    {
    	return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }
}
