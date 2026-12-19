<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class ReligionController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }




	/* Start All Religion Function */
    public function Index () {

      $company_id = Auth::user()->company_id;

      
        $all_religion = DB::connection('mysql2')->table('religions')->where('company_id', $company_id)->get();
        return view('employee.religion.religion', compact('all_religion'));
    }

    /* Start Create Religion Function */
    public function Create (Request $request) {

      $company_id = Auth::user()->company_id;

      
       $this->validate($request,[
            'religion' => 'required|unique:mysql2.religions',
       ],[
            'religion.required' => 'Please Enter Religion.',
            'religion.unique' => 'This Religion Has Already Taken !',
       ]);
       $religion_id = DB::connection('mysql2')->table('religions')->max('religion_id');
       if ($religion_id == '') {
           $religion_id = 1000;
       } else {
            $religion_id = DB::connection('mysql2')->table('religions')->max('religion_id')+1;
       }
       $result = DB::connection('mysql2')->table('religions')->insert([
        'company_id' => $company_id,
        'religion' => $request->religion,
        'status' => $request->status,
        'religion_id' => $religion_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
            $notification = array(
              'message'    => 'Religion Successfully Added !!!',
               'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Update Religion Function */
    public function Update (Request $request)
    {

      $company_id = Auth::user()->company_id;

      
        $religion = $request->religion;
        $id = $request->religion_id;
        $update = DB::connection('mysql2')->table('religions')->where('religion_id', $id)->where('company_id', $company_id)->update([
            'religion' => $religion,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Religion Function */
    public function Delete (Request $request) {

      $company_id = Auth::user()->company_id;

      
        $id = $request->id;
        $rel_foren_key = Employee::where('religion_id', $id)->where('company_id', $company_id)->get();
        if (count($rel_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('religions')->where('religion_id', $id)->where('company_id', $company_id)->delete();
          echo 1;
        }
    }

    /* Start nameCheck Religion Function */
    public function nameCheck(Request $request) {

      $company_id = Auth::user()->company_id;

      
        $religion = $request->religion;
        $check = DB::connection('mysql2')->table('religions')->where('religion', $religion)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }

    /* Start Active Religion Function */
    public function Active (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
    	DB::connection('mysql2')->table('religions')->where('religion_id', $id)->where('company_id', $company_id)->update([
    		'status' => 0,
    	]);
        $notification = array(
          'message'    => 'Blood Successfully Inactivated !!!',
           'alert-type' => 'warning'
        );
    	return back()->with($notification);
    }

    /* Start Inactive Religion Function */
    public function Inactive (Request $request, $id) {

      $company_id = Auth::user()->company_id;

      
    	DB::connection('mysql2')->table('religions')->where('religion_id', $id)->where('company_id', $company_id)->update([
    		'status' => 1,
    	]);
        $notification = array(
          'message'    => 'Blood Successfully Activated !!!',
           'alert-type' => 'success'
        );
    	return back()->with($notification);
    }

}
