<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Gate;
class EmployeeUtilityController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    
	public function index () {

    	return view('employee.employee-utility');
    }
}
