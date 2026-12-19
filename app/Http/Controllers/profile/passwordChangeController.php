<?php

namespace App\Http\Controllers\profile;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Hash;
use App\User;
use Session;
use Gate;
class passwordChangeController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }



    public function password_update(Request $request,$id){

        $company_id = Auth::user()->company_id;
        
        //validation 
        $this->validate($request,[
            'old_password' => 'required',
            'new_password'  => 'required|min:6',
            
        ],[
            'old_password.required' => 'Please Give Your Old Password !',
            'new_password.required' => 'New Password Field Is Required !',
        ]);

        if(Auth::user()->emp_id == $id){
            $password = $request->old_password;
            $new_password = $request->new_password;
            $confirm_password = Hash::make($request->confirm_password);

            $authData = User::where('company_id',$company_id)->where('emp_id',$id)->first();
            $old_password = $authData->password;

            if (Hash::check($password,$old_password)) {
                    if (Hash::check($new_password,$confirm_password)) {
                        $auth_password_update = User::where('company_id',$company_id)->where('emp_id',$id)->update([
                                'password' => Hash::make($new_password),
                            ]);
                        if ($auth_password_update) {
                           $request->session()->invalidate();
                            $notification = array(
                                'message'    => 'Password Update Successfully',
                                'alert-type' => 'success'
                            );
                            return redirect('login')->with($notification);

                        }else{
                            $notification = array(
                                'message'    => 'Password Update Failed !',
                                'alert-type' => 'error'
                            );
                            return back()->with($notification);
                        }
                    }else{
                        $notification = array(
                                'message'    => 'Password Does Not Match !',
                                'alert-type' => 'error'
                            );
                        return back()->with($notification);
                    }
            }else{
                $notification = array(
                            'message'    => 'old password does not match',
                            'alert-type' => 'error'
                );
                return back()->with($notification);
            }
        }else{
            $notification = array(
                'message'    => 'you are not admin',
                'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
        }

       

    }
}
