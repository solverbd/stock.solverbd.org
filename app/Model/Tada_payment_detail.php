<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tada_payment_detail extends Model
{
    protected $connection = 'mysql4';

    public function tada_master()
    {
    	return $this->belongsTo(Archive_tada_master::class, 'tada_id','tada_id');
    }
    
    public function payment_master()
    {
        return $this->belongsTo(Tada_payment_master::class, 'payment_id','payment_id');
    }
}
