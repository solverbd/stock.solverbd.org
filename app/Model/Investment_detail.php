<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Investment_detail extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $fillable = [
        'company_id',
        'emp_id',
        'type',
        'amount',
        'date',
        'edit_status',
        'user_id',
        'approve_by',
        'deleted_by'
    ];
    // protected $casts = [
    //     'date' => 'date',
    // ];
    // emplyee
    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id')->select('emp_id','first_name','last_name');
    }

    public function investment()
    {
        return $this->belongsTo(Investment::class, 'emp_id','emp_id');
    }
}
