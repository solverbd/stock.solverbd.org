<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Workshop_challan_master extends Model
{
    


    public function supplier()
    {
    	return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
    }


    public function user()
    {
    	return $this->belongsTo(Employee::class,'user_id','emp_id');
    }

    public function checked()
    {
        return $this->belongsTo(Employee::class,'checked_by','emp_id');
    }


    public function product()
    {
    	return $this->hasMany(Workshop_challan_detail::class,'workshop_challan_no','workshop_challan_no');
    }



}
