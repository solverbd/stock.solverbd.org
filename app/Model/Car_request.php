<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\User;
class Car_request extends Model
{
    protected $connection = 'mysql4';    
    public function employee()
    {
        return $this->belongsTo(User::class, 'emp_id','emp_id')->select('emp_id', 'name');
    }

    public function approve_employee()
    {
        return $this->hasOne(User::class, 'emp_id','approve_by')->select('emp_id', 'name');
    }

    public function along_with()
    {
        return $this->hasMany(Car_request_alongwith::class, 'request_id','request_id')->select('request_id','emp_id','name');
    }

    public function pickup_factory()
    {
        return $this->hasOne(Client::class, 'customer_id','pickup_factory_id')->select('customer_id', 'company_name','location');
    }

    public function drop_factory()
    {
        return $this->hasOne(Client::class, 'customer_id','drop_factory_id')->select('customer_id', 'company_name','location');
    }

    public function pickup_district()
    {
        return $this->hasOne(District::class, 'district_id','pickup_district_id')->select('district_id', 'name','bn_name');
    }

    public function drop_district()
    {
        return $this->hasOne(District::class, 'district_id','drop_district_id')->select('district_id', 'name','bn_name');
    }

    public function pickup_zone()
    {
        return $this->hasOne(District_zone::class, 'zone_id','pickup_zone_id')->select('zone_id', 'name','bn_name');
    }

    public function drop_zone()
    {
        return $this->hasOne(District_zone::class, 'zone_id','drop_zone_id')->select('zone_id', 'name','bn_name');
    }

}
