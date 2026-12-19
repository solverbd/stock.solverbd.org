<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\User;
use Validator;
use Toastr;
use Gate;
class EmployeeRoleController extends Controller
{

	public function __construct()
	{
		$this->middleware('auth');
	}

    function check_user()
   {
        if (Gate::allows('isUser') || Gate::allows('isManager')) {
            abort(redirect()->route('error'));
        }
   }

        // user type check and permission
    
        /// all_user list
    public function all_user()
    {
        $this->check_user();
        $company_id = Auth::user()->company_id;
                
    	$data = [];
    	$data['user'] = User::where('company_id', $company_id)->get();
    	return view('employee.all_user',$data);
    }


        /// this function for user role inactive
    public function inactive($emp_id)
    {
        $this->check_user();
        $company_id = Auth::user()->company_id;
                
    	$result = User::where('company_id', $company_id)->where('emp_id',$emp_id)->update(['status'=>0]);

        if ($result) {
            Toastr::success('User Inactive Successfully.','Inactive');
            return back();
        }else{
            Toastr::error('User Inactive Fail.','Fail');
            return back();
        }

    }



    ///// this function for user forle status active
    public function active($emp_id)
    {
        $this->check_user();
        $company_id = Auth::user()->company_id;
                
        $result = User::where('company_id', $company_id)->where('emp_id',$emp_id)->update(['status'=>1]);

        if ($result) {
            Toastr::success('User Active Successfully.','Inactive');
            return back();
        }else{
            Toastr::error('User Active Fail.','Fail');
            return back();
        }

    }



    /// this funtion for user edit page show
    public function edit($emp_id)
    {
        $this->check_user();
        $company_id = Auth::user()->company_id;
                
        $data = [];
        $data['user'] = User::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
        return view('employee.edit_user',$data);
    }



    /// this function for user update 
    public function update(Request $request,$emp_id)
    {
        $this->check_user();
        $company_id = Auth::user()->company_id;
                
        $check = Validator::make($request->all(),[
            'user_type' => 'required',
        ]);

        if ($check->fails()) {
            Toastr::warning('Opps!!! User type is empty!','required');
            return back();
        }else{
            $result = User::where('company_id', $company_id)->where('emp_id', $emp_id)->where('user_type', '!=','admin')->update(['user_type'=> $request->user_type]);
            if ($result) {
                Toastr::success('User Role Update Successfully.','Success');
                return redirect()->route('user.all_user');
            }else{
                Toastr::warning('User Role Update Fail.','fail');
                return back();
            }
        }

    }




}
