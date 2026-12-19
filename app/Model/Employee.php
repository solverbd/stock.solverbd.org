<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;


class Employee extends Model
{
    protected $connection = 'mysql2';


    function blood()
    {
    	return $this->belongsTo(Blood_group::class,'blood_group_id','blood_group_id');
    }

    function genders()
    {
    	return $this->belongsTo(Gender::class,'gender_id','gender_id');
    }

    function departments()
    {
    	return $this->belongsTo(Department::class,'department_id','department_id');
    }
    function religions()
    {
    	return $this->belongsTo(Religion::class,'religion_id','religion_id');
    }
    function nationalities()
    {
    	return $this->belongsTo(Nationality::class,'nationality_id','nationality_id');
    }
    function maritals()
    {
    	return $this->belongsTo(Marital_status::class,'marital_id','marital_id');
    }
    function presents()
    {
    	return $this->belongsTo(Present_address::class,'emp_id','emp_id');
    }
    function permanents()
    {
        return $this->belongsTo(Permanent_address::class,'emp_id','emp_id');
    }
    function designations()
    {
    	return $this->belongsTo(Designation::class,'designation_id','designation_id');
    }

}
