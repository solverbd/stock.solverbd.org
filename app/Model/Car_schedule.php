<?php

namespace App\Model;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Car_schedule extends Model
{
    protected $connection = 'mysql4'; 
    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id', 'car_id')->select('car_id', 'car_no', 'car_name');
    }
    
    
    public function along_with()
    {
        return $this->hasMany(Car_schedule_alongwith::class, 'schedule_id','schedule_id')->select('id','schedule_id','emp_id','name');
    }
    
    public function pickup_factory()
    {
        return $this->belongsTo(Client::class, 'customer_id', 'pickup_factory_id')->select('customer_id','company_name');
    }


    public function drop_factory()
    {
        return $this->belongsTo(Client::class, 'customer_id', 'drop_factory_id')->select('customer_id','company_name');
    }

    public function approve_employee()
    {
        return $this->belongsTo(Employee::class, 'approve_by','emp_id')->select('emp_id', 'first_name','last_name');
    }    

    public function driver()
    {
        return $this->belongsTo(Employee::class,'driver_id', 'emp_id')->select('emp_id', 'first_name','last_name');
    }
    
    public function entry_by()
    {
        return $this->belongsTo(Employee::class,'user_id', 'emp_id')->select('emp_id', 'first_name','last_name');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_id','emp_id')->select('emp_id', 'first_name','last_name');
    }

    public function date_schedules()
    {
        return $this->hasMany(Car_schedule::class,'driver_id','driver_id')->groupBy('driver_id')->groupBy('schedule_date');
    }
    
    public function stoppage_list()
    {
        return $this->hasMany(Car_schedule_stoppage::class, 'schedule_id','schedule_id')->orderBy('created_at','asc')->select('*', DB::raw('DATE_FORMAT(start_time, "%d-%m-%Y %H:%i:%s") as start_time'), DB::raw('DATE_FORMAT(end_time, "%d-%m-%Y %H:%i:%s") as end_time'));
    }
    
    public function scopeScheduleStatus($query, $type)
    {   if($type == 'pending_schedule'){
            $query->whereNull('approve_by'); 
        }elseif($type == 'approved_schedule'){
            $query->whereNotNull('approve_by'); 
        }elseif($type == 'approved_payment_pending_schedule'){
            $query->whereNotNull('approve_by')->where('due_amount','>',0); 
        }elseif($type == 'paid_schedule'){
            $query->whereNotNull('approve_by')->where('due_amount',0)->where('paid_amount','>',0); 
        }        
    }
}
