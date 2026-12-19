<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Money_receipt_view extends Model
{
	protected $connection = 'mysql';
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id', 'customer_id');
    }
}
