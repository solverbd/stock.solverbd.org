<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_tada_master extends Model
{
    protected $connection = 'mysql4';
    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }


    public function tada_list()
    {
        return $this->hasMany(Archive_tada_detail::class, 'tada_id','tada_id');
    }
    
    public function schedule()
    {
        return $this->belongsTo(Schedule_master::class, 'schedule_id','apps_schedule_id');
    }
    
    public function factory()
    {
        return $this->belongsTo(Client::class, 'factory_id','customer_id');
    }
    
    
    public function hold()
    {
        return $this->hasOne(Tada_hold::class, 'tada_id','tada_id')->where('status',1);
    }


    // public function image()
    // {
    //     return $this->hasOne(Service_grp_image::class, 'schedule_id','schedule_id')->where('image_type', 'Log_Book');
    // }
    
    
}
