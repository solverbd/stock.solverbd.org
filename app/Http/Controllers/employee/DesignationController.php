<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class DesignationController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }



    
  /* Start All Designation Function */
    public function index () {

      $company_id = Auth::user()->company_id;

      
        $all_designation = DB::connection('mysql2')->table('designations')->where('company_id', $company_id)->get();
        return view('employee.designation.designation', compact('all_designation'));
    }

    /* Start Create Designation Function */
    public function create (Request $request) {

      $company_id = Auth::user()->company_id;

      
       $this->validate($request,[
               'designation'=>'required|unique:mysql2.designations',
           ],[
             'designation.required' => 'Designation  Name field is required',
             'designation.unique' => 'This Jobs Name Has Already Taken !',

           ]);
       $designation_id = DB::connection('mysql2')->table('designations')->max('designation_id');
       if ($designation_id == '') {
           $designation_id = 100;
       } else {
            $designation_id = DB::connection('mysql2')->table('designations')->max('designation_id')+1;
       }
       $result = DB::connection('mysql2')->table('designations')->insert([
        'company_id' => $company_id,
        'designation' => $request->designation,
        'designation_min_salary' => $request->designation_min_salary,
        'designation_max_salary' => $request->designation_max_salary,
        'status' => $request->status,
        'designation_id' => $designation_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
          $notification = array(
            'message'    => 'Designation Successfully Added !!!',
             'alert-type' => 'success'
          ); 
            return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Update Designation Function */
    public function Update (Request $request)
    {

      $company_id = Auth::user()->company_id;

      
        $id = $request->designation_id;
        $designation = $request->designation;
        $designation_min_salary = $request->designation_min_salary;
        $designation_max_salary = $request->designation_max_salary;
        $update = DB::connection('mysql2')->table('designations')->where('company_id', $company_id)->where('designation_id', $id)->update([
            'designation' => $designation,
            'designation_min_salary' => $designation_min_salary,
            'designation_max_salary' => $designation_max_salary,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Designation Function */
    public function Delete (Request $request) {

      $company_id = Auth::user()->company_id;

      
        $id = $request->id;
        $des_foren_key = Employee::where('designation_id', $id)->where('company_id', $company_id)->get();
        if (count($des_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('designations')->where('company_id', $company_id)->where('designation_id', $id)->delete();
          echo 1;
        }
    }

    /* Start NameCheck Designation Function */
    public function nameCheck(Request $request) {

      $company_id = Auth::user()->company_id;

      
        $designation = $request->designation;
        $check = DB::connection('mysql2')->table('designations')->where('designation', $designation)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }

    public function Active (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
      DB::connection('mysql2')->table('designations')->where('designation_id', $id)->where('company_id', $company_id)->update([
        'status' => 0,
      ]);
      $notification = array(
        'message'    => 'Designation Successfully Inactivated !!!',
         'alert-type' => 'warning'
      ); 
      return back()->with($notification);
    }

    public function Inactive (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
      DB::connection('mysql2')->table('designations')->where('designation_id', $id)->where('company_id', $company_id)->update([
        'status' => 1,
      ]);
      $notification = array(
        'message'    => 'Designation Successfully Activated !!!',
         'alert-type' => 'success'
      ); 
      return back()->with($notification);
    }

}
