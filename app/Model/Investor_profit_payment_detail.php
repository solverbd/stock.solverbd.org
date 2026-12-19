<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Investor_profit_payment_detail extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $fillable = [
        'payment_id',
        'company_id',
        'bill_no',
        'paid',
        'deduct',
    ];
    
    public function distribution(){
        return $this->belongsTo(Investment_profit_distribution::class,'bill_no','bill_no');
    }
}
