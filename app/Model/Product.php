<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $connection = 'mysql';
	
	public function brand()
	{
		return $this->belongsTo(Brand::class,'brand_id','brand_id');
	}

	
	public function user()
	{
		return $this->belongsTo(User::class,'user_id','emp_id');
	}


	public function sub_category()
	{
		return $this->belongsTo(Sub_category::class, 'sub_category_id', 'sub_cat_id');
	}



   



}
