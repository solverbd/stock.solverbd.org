<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Requisition_master extends Model
{
    protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsto(Client::class, 'customer_id', 'customer_id');
    }
    
    
    public function prepared()
    {
    	return $this->belongsTo(Employee::class, 'user_id','emp_id');
    }

    public function checked()
    {
    	return $this->belongsTo(Employee::class, 'checked_by','emp_id');
    }


    public function author()
    {
    	return $this->belongsTo(Employee::class, 'approved_by','emp_id');
    }
    
    
    public function bill()
    {
        return $this->hasMany(Bill_master::class, 'req_no', 'req_no');
    }
    
    
    
    
}
