<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'company_id',
        'emp_id',
        'total_investment',
        'total_loan',
        'current_investment',
        'current_loan',
        'withdraw',
    ];

    // emplyee
    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id')->select('emp_id','first_name','last_name');
    }
}
