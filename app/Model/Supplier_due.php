<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Supplier_due extends Model
{
    public function supplier()
    {
    	return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function duePaid_details()
    {
    	return $this->hasMany(supplier_duePaid_details::class, 'supplier_id', 'supplier_id');
    }
}
