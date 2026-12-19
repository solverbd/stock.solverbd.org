<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Schedule_detail extends Model
{
   
	protected $connection = 'mysql4';
    public function category()
    {
   		return $this->belongsTo(Apps_category::class, 'category_id', 'category_id');
    }

    public function job()
    {
   		return $this->belongsTo(Apps_job::class, 'job_id', 'job_id');
    }
}
