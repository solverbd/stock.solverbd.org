<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Client_group extends Model
{
    protected $connection = 'mysql';
     protected $table = 'factory_groups';

     public function factory()
     {
     	return $this->hasMany(Client::class,'group_id','group_id');
     }
}
