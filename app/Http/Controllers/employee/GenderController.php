<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class GenderController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }
    
    /* Start All Gender Function */
    public function index () {

      $company_id = Auth::user()->company_id;
      
        $all_gender = DB::connection('mysql2')->table('genders')->where('company_id', $company_id)->get();
        return view('employee.gender.gender', compact('all_gender'));
    }

    /* Start Gender Create Function */
    public function Create (Request $request) {

      $company_id = Auth::user()->company_id;
      
       $this->validate($request,[
            'gender' => 'required|unique:mysql2.genders',
       ],[
            'gender.required' => 'Please Enter Gender Name.',
            'gender.unique' => 'This Gender Has Already Taken !',
       ]);
       $gender_id = DB::connection('mysql2')->table('genders')->max('gender_id');
       if ($gender_id == '') {
           $gender_id = 1000;
       } else {
            $gender_id = DB::connection('mysql2')->table('genders')->max('gender_id')+1;
       }
       $result = DB::connection('mysql2')->table('genders')->insert([
        'company_id' => $company_id,
        'gender' => $request->gender,
        'status' => $request->status,
        'gender_id' => $gender_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
          $notification = array(
            'message'    => 'Gender Successfully Inactivated !!!',
             'alert-type' => 'success'
          ); 
            return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Gender Update Function */
    public function Update (Request $request)
    {

      $company_id = Auth::user()->company_id;
      
        $gender = $request->gender;
        $id = $request->gender_id;
        $update = DB::connection('mysql2')->table('genders')->where('gender_id', $id)->where('company_id', $company_id)->update([
            'gender' => $gender,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Gender Delete Function */
    public function Delete (Request $request) {

      $company_id = Auth::user()->company_id;
      
        $id = $request->id;
        $gen_foren_key = Employee::where('gender_id', $id)->where('company_id', $company_id)->get();
        if (count($gen_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('genders')->where('gender_id', $id)->where('company_id', $company_id)->delete();
        }
    }

    /* Start Gender NameCheck Function */
    public function nameCheck(Request $request) {

      $company_id = Auth::user()->company_id;
      
        $gender = $request->gender;
        $check = DB::connection('mysql2')->table('genders')->where('gender', $gender)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }

    /* Start Gender Active Function */
    public function Active (Request $request, $id) {

      $company_id = Auth::user()->company_id;
      
        DB::connection('mysql2')->table('genders')->where('company_id', $company_id)->where('gender_id', $id)->update([
          'status' => 0,
        ]);
        $notification = array(
          'message'    => 'Gender Successfully Inactivated !!!',
           'alert-type' => 'warning'
        ); 
        return back()->with($notification);
    }

    /* Start Gender Inactive Function */
    public function Inactive (Request $request, $id) {

      $company_id = Auth::user()->company_id;
      
        DB::connection('mysql2')->table('genders')->where('company_id', $company_id)->where('gender_id', $id)->update([
          'status' => 1,
        ]);
        $notification = array(
          'message'    => 'Gender Successfully Activated !!!',
           'alert-type' => 'success'
        ); 
        return back()->with($notification);
    }

}
