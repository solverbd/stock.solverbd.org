<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class NationalitieController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    
  /* Start All Nationality Function */
    public function index () {
      $company_id = Auth::user()->company_id;
      
        $all_nationality = DB::connection('mysql2')->table('nationalities')->where('company_id', $company_id)->get();
        return view('employee.nationalitie.nationalitie', compact('all_nationality'));
    }

    /* Start Create Nationality Function */
    public function Create (Request $request) {
      $company_id = Auth::user()->company_id;
      
       $this->validate($request,[
            'nationality' => 'required|unique:mysql2.nationalities',
       ],[
            'nationality.required' => 'Please Enter Nationality.',
            'nationality.unique' => 'This Nationality Has Already Taken !',
       ]);
       $nationality_id = DB::connection('mysql2')->table('nationalities')->max('nationality_id');
       if ($nationality_id == '') {
           $nationality_id = 1000;
       } else {
            $nationality_id = DB::connection('mysql2')->table('nationalities')->max('nationality_id')+1;
       }
       $result = DB::connection('mysql2')->table('nationalities')->insert([
        'company_id' => $company_id,
        'nationality' => $request->nationality,
        'status' => $request->status,
        'nationality_id' => $nationality_id,
        'user_id' => Auth::user()->emp_id,
       ]);

       if ($result) {
          $notification = array(
            'message'    => 'Nationality Successfully Added !!!',
             'alert-type' => 'success'
          );
            return redirect()->back()->with($notification);
       } else {
           echo 'Fail';
       }
    }

    /* Start Update Nationality Function */
    public function Update (Request $request)
    {
      $company_id = Auth::user()->company_id;
      
        $nationality = $request->nationality;
        $id = $request->nationality_id;
        $update = DB::connection('mysql2')->table('nationalities')->where('company_id', $company_id)->where('nationality_id', $id)->update([
            'nationality' => $nationality,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Nationality Function */
    public function Delete (Request $request) {
      $company_id = Auth::user()->company_id;
      
        $id = $request->id;
        $nat_foren_key = Employee::where('nationality_id', $id)->where('company_id', $company_id)->get();
        if (count($nat_foren_key) > 0) {
          echo 0;
        } else {
          $delete = DB::connection('mysql2')->table('nationalities')->where('nationality_id', $id)->where('company_id', $company_id)->delete();
          echo 1;
        }
    }

    /* Start NameCheck Nationality Function */
    public function nameCheck(Request $request) {
      $company_id = Auth::user()->company_id;
      
        $nationality = $request->nationality;
        $check = DB::connection('mysql2')->table('nationalities')->where('nationality', $nationality)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }

    /* Start Active Nationality Function */
    public function Active (Request $request, $id) {
      $company_id = Auth::user()->company_id;
      
    	DB::connection('mysql2')->table('nationalities')->where('nationality_id', $id)->where('company_id', $company_id)->update([
    		'status' => 0,
    	]);
      $notification = array(
        'message'    => 'Blood Successfully Activated !!!',
         'alert-type' => 'success'
      );
      $notification = array(
        'message'    => 'Notionality Successfully Inativated !!!',
         'alert-type' => 'warning'
      );
    	return back()->with($notification);
    }

    /* Start Inactive Nationality Function */
    public function Inactive (Request $request, $id) {
      $company_id = Auth::user()->company_id;
      
    	DB::connection('mysql2')->table('nationalities')->where('nationality_id', $id)->where('company_id', $company_id)->update([
    		'status' => 1,
    	]);
      $notification = array(
        'message'    => 'Blood Successfully Activated !!!',
         'alert-type' => 'success'
      );
    	return back()->with($notification);
    }

}
