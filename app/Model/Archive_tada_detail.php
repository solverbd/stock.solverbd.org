<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_tada_detail extends Model
{
    protected $connection = 'mysql4';
    public function schedule()
    {
        return $this->belongsTo(Schedule_master::class, 'schedule_id','apps_schedule_id');
    }

    public function purpose()
    {
        return $this->belongsTo(Cash_req_purpose::class, 'purpose_type_id', 'purpose_type_id');
    }
}
