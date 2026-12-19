<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_cash_requisition_master extends Model
{
    protected $connection = 'mysql4';


    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function requisition_list()
    {
        return $this->hasMany(Archive_cash_requisition_detail::class,'req_id','req_id');
    }
    

    public function factory()
    {
        return $this->belongsTo(Client::class, 'factory_id','customer_id');
    }
    
    public function hold()
    {
        return $this->hasOne(Cash_requisition_hold::class, 'req_id','req_id')->where('status',1);
    }
}
