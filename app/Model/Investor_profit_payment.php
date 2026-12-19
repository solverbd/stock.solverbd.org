<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Investor_profit_payment extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $fillable = [
        'company_id',
        'emp_id',
        'paid_amount',
        'deduct_amount',
        'payment_type',
        'payment_date',
        'user_id',
        'approve_by',
        'edit_status',
        'deleted_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id')->select('emp_id','first_name','last_name');
    }
    
    public function prepared()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id')->select('emp_id','first_name','last_name');
    }
    
    public function details()
    {
        return $this->hasMany(Investor_profit_payment_detail::class,'payment_id','id');
    }
}
