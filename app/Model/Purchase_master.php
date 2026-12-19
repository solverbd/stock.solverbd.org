<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Employee;

class Purchase_master extends Model
{
    protected $connection = 'mysql';
	public function purchase_employee(){
        return $this->belongsTo(Employee::class,'purchase_by','emp_id');
    }

    public function stock_inby(){
        return $this->belongsTo(Employee::class,'user_id','emp_id');
    }
    
    public function checked_by(){
        return $this->belongsTo(Employee::class,'checked_user','emp_id');
    }

    public function supplier()
    {
    	return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }    
    
    public function factory()
    {
    	return $this->belongsTo(Client::class, 'customer_id', 'customer_id');
    }   
    
    public function details()
    {
        return $this->hasMany(Purchase_detail::class,'lot_no','lot_no');
    }
    
    public function currency_info()
    {
        return $this->belongsTo(Country::class, 'currency','id');
    }

    

	

}
