<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Investor_profit extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'company_id',
        'emp_id',
        'bill_no',
        'investment_amount',
        'profit',
        'paid',
        'due',
        'user_id',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function distribution(){
        return $this->belongsTo(Investment_profit_distribution::class,'bill_no','bill_no');
    }
}
