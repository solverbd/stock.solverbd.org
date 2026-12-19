<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use Auth;
use DB;
use Gate;

class BloodGroupController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    
    /* Start All Blood Group Function */
    public function index (Request $request) {

        $company_id = Auth::user()->company_id;

        
    	$all_blood = DB::connection('mysql2')->table('blood_groups')->where('company_id', $company_id)->get();
    	return view('employee.blood.blood-group', compact('all_blood'));
    }

    /* Start Create Blood Group Function */
    public function Create (Request $request) {

        $company_id = Auth::user()->company_id;

        
    	//return $request->blood_group;
    	$this->validate($request,[
    	   'blood_group'=>'required|unique:mysql2.blood_groups',
    	 ],[
    	   'blood_group.required' => 'Blood Group field is required',
    	   'blood_group.unique' => 'This Blood Group Has Already Taken !',
    	 ]);

    	$blood_group_id = DB::connection('mysql2')->table('blood_groups')->max('blood_group_id');
    	if ($blood_group_id == '') {
    		$blood_group_id = 1000;
    	} else {
    		$blood_group_id = DB::connection('mysql2')->table('blood_groups')->max('blood_group_id') + 1;
    	}
    	$blood_gorup = DB::connection('mysql2')->table('blood_groups')->insert([
    		'company_id' => $company_id,
            'blood_group' => $request->blood_group,
    		'status' => $request->status,
    		'blood_group_id' => $blood_group_id,
            'user_id' => Auth::user()->emp_id,
    	]);
    	if ($blood_gorup) {
            $notification = array(
              'message'    => 'Blood Group Successfully Added !!!',
               'alert-type' => 'success'
            ); 
    		return redirect()->back()->with($notification);
    	} else {
    		echo 'Fail';
    	}
    }

    /* Start Update Blood Group Function */
    public function Update (Request $request) {

        $company_id = Auth::user()->company_id;

        
    	//return $id = $request->blood_group_id;;
    	$blood_group = $request->blood_group;
        $id = $request->blood_group_id;
        $update = DB::connection('mysql2')->table('blood_groups')->where('blood_group_id', $id)->where('company_id', $company_id)->update([
            'blood_group' => $blood_group,
        ]);
        if ($update) {
            echo '1';
        } else {
            echo '0';
        }
    }

    /* Start Delete Blood Group Function */
    public function Delete (Request $request) {
        $company_id = Auth::user()->company_id;
        

        
    	   $id = $request->id;
            $blood_foren_key = Employee::where('blood_group_id', $id)->where('company_id', $company_id)->get();
            if (count($blood_foren_key) > 0) {
                echo 0;
            } else {
                $delete = DB::connection('mysql2')->table('blood_groups')->where('blood_group_id', $id)->where('company_id', $company_id)->delete();
                echo 1;
            }
    }

    /* Start NameCheck Blood Group Function */
    public function nameCheck(Request $request) {

        $company_id = Auth::user()->company_id;

        
        $blood_group = $request->blood_group;
        $check = DB::connection('mysql2')->table('blood_groups')->where('blood_group', $blood_group)->where('company_id', $company_id)->get();
        $result = count($check);
        echo $result;
    }


    /// active 
    public function Active (Request $request, $id) {

        $company_id = Auth::user()->company_id;

        
        DB::connection('mysql2')->table('blood_groups')->where('blood_group_id', $id)->where('company_id', $company_id)->update([
            'status' => 0,
        ]);
        $notification = array(
          'message'    => 'Blood Successfully Inactivated !!!',
           'alert-type' => 'warning'
        );  
        return back()->with($notification);
    }


    /// inactive
    public function Inactive (Request $request, $id) {

        $company_id = Auth::user()->company_id;

        
        DB::connection('mysql2')->table('blood_groups')->where('blood_group_id', $id)->where('company_id', $company_id)->update([
            'status' => 1,
        ]);
        $notification = array(
          'message'    => 'Blood Successfully Activated !!!',
           'alert-type' => 'success'
        ); 
        return back()->with($notification);
    }

}
