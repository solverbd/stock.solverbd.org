<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Archive_tada_detail_view extends Model
{
    protected $connection = 'mysql4';
    public function master()
    {
        return $this->belongsTo(Archive_tada_master_view::class, 'tada_id','tada_id');
    }
    
    public function amaster()
    {
        return $this->belongsTo(Archive_tada_master::class, 'tada_id','tada_id');
    }
    
    public function tada_payment()
    {
        return $this->hasOne(Tada_payment_detail_view::class, 'tada_id','tada_id');
    }
}
