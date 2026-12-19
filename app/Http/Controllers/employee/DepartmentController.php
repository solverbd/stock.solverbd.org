<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class DepartmentController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    
    /* Start All Department Function */
    public function index () {

     $company_id = Auth::user()->company_id;

      
        $all_department = DB::connection('mysql2')->table('departments')->where('company_id', $company_id)->get();
        return view('employee.department.departments', compact('all_department'));
    }

    /* Start Create Department Function */
    public function Create(Request $request) {

     $company_id = Auth::user()->company_id;

      
       $this->validate($request,[
            'department' => 'required:unique',
       ],[
            'department.required' => 'Please Enter Department Name.',
            'department.unique' => 'This Department Has Already Taken !',
       ]);
       $department_id = DB::connection('mysql2')->table('departments')->max('department_id');
       if ($department_id == '') {
           $department_id = 1000;
       } else {
            $department_id = DB::connection('mysql2')->table('departments')->max('department_id')+1;
       }
       $result = DB::connection('mysql2')->table('departments')->insert([
        'company_id' => $company_id,
        'dept_name' => $request->department,
        'department_id' => $department_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
          $notification = array(
            'message'    => 'Department Successfully Added !!!',
             'alert-type' => 'success'
          ); 
          return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Update Department Function */
    public function Update (Request $request)
    {

     $company_id = Auth::user()->company_id;

      
        $department = $request->department;
        $id = $request->department_id;
        $update = DB::connection('mysql2')->table('departments')->where('company_id', $company_id)->where('department_id', $id)->update([
            'dept_name' => $department,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Department Function */
    public function Delete (Request $request) {

     $company_id = Auth::user()->company_id;

      
        $id = $request->id;
        $dep_foren_key = Employee::where('company_id', $company_id)->where('department_id', $id)->get();
        if (count($dep_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('departments')->where('company_id', $company_id)->where('department_id', $id)->delete();
          echo 1;
        } 
    }

    /* Start nameCheck Department Function */
    public function nameCheck(Request $request) {

     $company_id = Auth::user()->company_id;

      
        $department = $request->department;
        $check = DB::connection('mysql2')->table('departments')->where('company_id', $company_id)->where('dept_name', $department)->get();
        $result = count($check);
        echo $result;
    }

    /* Start Active Department */
    public function Active (Request $request, $id) {

     $company_id = Auth::user()->company_id;

      
      DB::connection('mysql2')->table('departments')->where('department_id', $id)->where('company_id', $company_id)->update([
        'status' => 0,
      ]);
      $notification = array(
            'message'    => 'Department Successfully Inactivated !!!',
             'alert-type' => 'warning'
          ); 
      return back()->with($notification);
    }

    /* Start Inactive Department */
    public function Inactive (Request $request, $id) {

     $company_id = Auth::user()->company_id;

      
      DB::connection('mysql2')->table('departments')->where('department_id', $id)->where('company_id', $company_id)->update([
        'status' => 1,
      ]);
      $notification = array(
        'message'    => 'Department Successfully Activated !!!',
         'alert-type' => 'success'
      ); 
      return back()->with($notification);
    }
    
}
