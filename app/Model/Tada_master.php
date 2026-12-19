<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tada_master extends Model
{
    
    protected $connection = 'mysql4';
    public function employee()
    {
    	return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }


    public function tada_list()
    {
        return $this->hasMany(Tada_detail::class, 'tada_id','tada_id');
    }
    
}
