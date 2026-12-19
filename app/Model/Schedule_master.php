<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
class Schedule_master extends Model
{
   	protected $connection = 'mysql4';
   	public function details()
   	{	
   		$company_id = Auth::user()->company_id;
   		return $this->hasMany(Schedule_detail::class, 'schedule_id', 'schedule_id')->where('company_id', $company_id);
   	}


   	public function factory()
   	{
   		$company_id = Auth::user()->company_id;
   		return $this->hasOne(Client::class, 'customer_id', 'factory_id')->where('company_id', $company_id);
   	}

   	public function employee()
   	{
   		$company_id = Auth::user()->company_id;
   		return $this->hasOne(Employee::class, 'emp_id','emp_id')->where('company_id', $company_id);
   	}
}
