<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cash_requisition_master extends Model
{
    protected $connection = 'mysql4';


    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function requisition_list()
    {
    	return $this->hasMany(Cash_requisition_detail::class,'req_id','req_id');
    }
    
}
