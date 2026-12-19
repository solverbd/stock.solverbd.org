<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Overtime_payment extends Model
{
    use SoftDeletes; 
    protected $connection = 'mysql4';
    protected $primaryKey = 'payment_id';

    protected $fillable = [
        'payment_id','company_id','driver_id','payment_date','payment_amount','note','payment_method','user_id',
    ];
    public function driver()
    {
        return $this->belongsTo(Employee::class, 'driver_id','emp_id');
    }
    public function payment_detail()
    {
        return $this->hasMany(Overtime_payment_detail::class, 'payment_id','payment_id')
            ->join('car_schedules','car_schedules.schedule_id','overtime_payment_details.schedule_id')
            ->select('overtime_payment_details.*','car_schedules.overtime','car_schedules.overtime_amount as total_overtime_amount','car_schedules.paid_amount','car_schedules.schedule_date');
    }
    public function bank_payment()
    {
        return $this->belongsTo(Overtime_payment_bank::class, 'payment_id','payment_id');
    }
    public function mobile_payment()
    {
        return $this->belongsTo(Overtime_payment_mobile::class, 'payment_id','payment_id');
           
    }
    public function prepared()
    {
        return $this->belongsTo(Employee::class, 'user_id','emp_id');
    }
    public function approved()
    {
        return $this->belongsTo(Employee::class, 'approve_by','emp_id');
    }

}
