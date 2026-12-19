<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_tada_master_view extends Model
{
    protected $connection = 'mysql4';
    // protected $table = 'old_archive_tada_master_views';
    public function schedule()
    {
        return $this->hasOne(Service_grp_image::class, 'schedule_id','schedule_id');
    }
    
    public function hold()
    {
        return $this->hasOne(Tada_hold::class, 'tada_id','tada_id')->where('status',1);
    }
    
    public function tada_list()
    {
        return $this->hasMany(Archive_tada_detail_view::class, 'tada_id','tada_id');
    }
}
