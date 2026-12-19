<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class MaritalController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


  

    
	/* Start All Marital Status Function */
    public function index () {

      $company_id = Auth::user()->company_id;

      
        $all_marital = DB::connection('mysql2')->table('marital_statuses')->where('company_id', $company_id)->get();
        return view('employee.marital.marital', compact('all_marital'));
    }

    /* Start Create Marital Status Function */
    public function Create (Request $request) {

      $company_id = Auth::user()->company_id;

      
       $this->validate($request,[
            'marital_status' => 'required|unique:mysql2.marital_statuses',
       ],[
            'marital_status.required' => 'Please Enter Marital Status.',
            'marital_status.unique' => 'This Marital Status Has Already Taken !',
       ]);
       $marital_id = DB::connection('mysql2')->table('marital_statuses')->max('marital_id');
       if ($marital_id == '') {
           $marital_id = 1000;
       } else {
            $marital_id = DB::connection('mysql2')->table('marital_statuses')->max('marital_id')+1;
       }
       $result = DB::connection('mysql2')->table('marital_statuses')->insert([
        'company_id' => $company_id,
        'marital_status' => $request->marital_status,
        'status' => $request->status,
        'marital_id' => $marital_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
          $notification = array(
            'message'    => 'Marital Status Successfully Added !!!',
             'alert-type' => 'success'
          );
            return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Update Marital Status Function */
    public function Update (Request $request)
    {

      $company_id = Auth::user()->company_id;

      
        $marital_status = $request->marital_status;
        $id = $request->marital_id;
        $update = DB::connection('mysql2')->table('marital_statuses')->where('marital_id', $id)->where('company_id', $company_id)->update([
            'marital_status' => $marital_status,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Marital Status Function */
    public function Delete (Request $request) {

      $company_id = Auth::user()->company_id;

      
        $id = $request->id;
        $mari_foren_key = Employee::where('marital_id', $id)->where('company_id', $company_id)->get();
        if (count($mari_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('marital_statuses')->where('marital_id', $id)->where('company_id', $company_id)->delete();
          echo 1;
        }
    }

    /* Start nameCheck Marital Status Function */
    public function nameCheck(Request $request) {

      $company_id = Auth::user()->company_id;

      
        $marital_status = $request->marital_status;
        $check = DB::connection('mysql2')->table('marital_statuses')->where('marital_status', $marital_status)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }

    public function Active (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
    	DB::connection('mysql2')->table('marital_statuses')->where('marital_id', $id)->where('company_id', $company_id)->update([
    		'status' => 0,
    	]);
      $notification = array(
        'message'    => 'Marital Status Successfully Inactivated !!!',
         'alert-type' => 'warning'
      );
    	return back()->with($notification);
    }

    public function Inactive (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
    	DB::connection('mysql2')->table('marital_statuses')->where('marital_id', $id)->where('company_id', $company_id)->update([
    		'status' => 1,
    	]);
      $notification = array(
        'message'    => 'Marital Status Successfully Activated !!!',
         'alert-type' => 'success'
      );
    	return back()->with($notification);
    }

}
