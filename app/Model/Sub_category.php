<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Sub_category extends Model
{
    public function category()
    {
    	return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    
}
