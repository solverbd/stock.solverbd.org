<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tax_token extends Model
{
    protected $connection = 'mysql';

    public function reference_by()
    {
        return $this->belongsTo(Employee::class, 'tax_token_by','emp_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id','car_id');
    }

    public function bank()
    {
    	return $this->belongsTo(Bank::class, 'issuing_bank', 'bank_id');
    }


}
