<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $connection = 'mysql';
    public function type()
    {
        return $this->belongsTo(Supplier_type::class, 'type_id', 'type_id');
    }

    public function category()
    {
        return $this->belongsTo(Supplier_category::class, 'category_id', 'category_id');
    }

    public function supplier_due()
    {
        return $this->belongsTo(Supplier_due::class, 'supplier_id', 'supplier_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class,'city','id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class,'country','id');
    }
}
