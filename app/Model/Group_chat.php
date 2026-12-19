<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
class Group_chat extends Model
{
    protected $connection = 'mysql4';


    public function employee()
    {
    	return $this->belongsTo(Employee::class, 'sender_id','emp_id')->where('company_id', Auth::user()->company_id);
    }

    public function factory()
    {
    	return $this->belongsTo(Client::class, 'factory_id','customer_id')->where('company_id', Auth::user()->company_id);
    }

    public function images()
    {
        return $this->hasOne(Group_chat_image::class, 'chat_id','chat_id')->where('company_id', Auth::user()->company_id);
    }
    
    
    
    public function schedule()
    {
        return $this->hasOne(Schedule_master::class, 'schedule_id', 'schedule_id');
    }
    
}
