<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product_view extends Model
{
    protected $connection = 'mysql';
    public function user()
	{
		return $this->belongsTo('App\User','user_id','emp_id');
	}
}
