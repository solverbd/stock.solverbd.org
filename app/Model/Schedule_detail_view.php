<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
class Schedule_detail_view extends Model
{
    protected $connection = 'mysql4';
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'factory_id', 'customer_id');
    }
    
    public function tada()
    {
        return $this->hasOne(Archive_tada_master::class, 'apps_schedule_id','schedule_id');
    }
    
    public function employee()
    {
        $company_id = Auth::user()->company_id;
        return $this->belongsTo(Employee::class, 'emp_id','emp_id')->where('company_id', $company_id);
    }
}
