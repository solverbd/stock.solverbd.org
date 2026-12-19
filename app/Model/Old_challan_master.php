<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Old_challan_master extends Model
{
    protected $connection = 'mysql5';
    protected $table = 'challan_masters';
    public function details()
    {
    	return $this->hasMany(Old_challan_detail::class, 'challan_no', 'challan_no');
    }

}
