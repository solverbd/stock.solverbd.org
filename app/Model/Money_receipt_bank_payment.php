<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Money_receipt_bank_payment extends Model
{
    protected $connection = 'mysql';
    
    public function bank_info()
    {
        return $this->belongsTo(Bank::class, 'bank', 'bank_id');
    }
}
