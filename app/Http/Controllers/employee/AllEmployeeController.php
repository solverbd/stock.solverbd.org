<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\User;
use App\Model\Present_address;
use DB;
use Auth;
use Gate;
class AllEmployeeController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    

    
    public function Index () {

       $company_id = Auth::user()->company_id;
        
    	$all_employee = Employee::where('company_id', $company_id)->latest()->simplePaginate(12);
      $total = Employee::where('company_id', $company_id)->count();
      //$total = count($employee);
    	return view('employee.all-employee', compact('all_employee', 'total'));
    }

    public function Details ($id) {

       $company_id = Auth::user()->company_id;
        
    	$employee_details = Employee::where('company_id', $company_id)->with('blood','genders','departments','religions','nationalities','presents','permanents')->where('emp_id', $id)->first();
    	return view('employee.details-employee', compact('employee_details'));
    }

    // Redirect TO EMployee Role Setup Page
    public function employeeRoleSetup($id){

      $company_id = Auth::user()->company_id;

        $employee_info = Employee::where('company_id', $company_id)->where('emp_id',$id)->first();
        $employee_present_address = Present_address::where('emp_id',$id)->first();
        return view('employee.employee-role-setup',compact('employee_info','employee_present_address'));
    }

    // Employee Role Store
    Public function employeeRoleSubmit(Request $request,$id){

      $company_id = Auth::user()->company_id;

        $this->validate($request,[
            'email'  => 'email|unique:user_info',
        ],[
            'email.unique' => 'email has already taken !',
        ]);



       $password      = bcrypt($request->password);
       $employee_type = trim($request->input('employee_type'));

       $employee_info = Employee::where('company_id', $company_id)->where('emp_id',$id)->first();
       $employee_role_check = User::where('emp_id',$id)->get();

       if(count($employee_role_check) > 0){

            $notification = array(
                'alert-type' => 'error',
                'message' => 'this employees role alreday setup',
            );
            return redirect()->back()->with($notification);

       }else{

            $user = new User();
            $user->name = $employee_info->first_name.' '.$employee_info->middle_name.' '.$employee_info->last_name;
            $user->email = $employee_info->email;
            $user->user_type = $employee_type;
            $user->emp_id = $id;
            $user->password = $password;
            $user->image = $employee_info->image;
            $user->company_id = $company_id;
            $user->status = 1;
            $user->save();

            $notification = array(
                'alert-type' => 'success',
                'message' => 'employee role setup successfully.'
            );

            return redirect()->route('all.employee')->with($notification);
       }

    }


    // EMployee ROle Deactive COntroller
    public function employeeRoleDeative(Request $request){
      $company_id = Auth::user()->company_id;
       
      $emp_id = $request->emp_id;
      User::where('emp_id',$emp_id)->where('status',1)->update([
        'status' => 0,
      ]);

      $notification = array(
          'alert-type' => 'success',
          'message' => 'employee role deactive successfully.'
      );

      return redirect()->back()->with($notification);

    }


    // EMployee ROle Active 
    public function employeeRoleActive(Request $request){
      $company_id = Auth::user()->company_id;
       
        $emp_id = $request->emp_id;
        User::where('emp_id',$emp_id)->where('status',0)->update([
          'status' => 1,
        ]);

        $notification = array(
            'alert-type' => 'success',
            'message' => 'employee role activation successfully.'
        );

        return redirect()->back()->with($notification);
    }



    // Employee Search

    public function employeeSearch(Request $request){
      $company_id = Auth::user()->company_id;
       

      $employee_search_value = $request->employee_search_value;
     

      if($employee_search_value){
        $data = DB::connection('mysql2')->table('employees')
              ->where('emp_id', 'LIKE', '%'.$employee_search_value.'%')
              ->orwhere('first_name', 'LIKE', '%'.$employee_search_value.'%')
              ->orwhere('middle_name', 'LIKE', '%'.$employee_search_value.'%')
              ->orwhere('last_name', 'LIKE', '%'.$employee_search_value.'%')
              ->orwhere('mobile', 'LIKE', '%'.$employee_search_value.'%')
              ->limit(5)
              ->get();

          if(count($data) > 0){

            foreach($data as $key=>$single_employee){

               echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3">
               <div class="our-team">
                  <div class="picture">
                     <img class="img-fluid" src="http://account.solverbd.com/'.$single_employee->image.'">
                     <div class="overlay">
                        <a href="#" class="image_edit_icon" title="Image Edit" onclick="employeeImage('.$single_employee->emp_id.')" data-toggle="modal" data-target="#image_update_modal" >
                           <i class="fa fa-edit"></i>
                        </a>
                     </div>
                  </div>
                  <div class="team-content">
                     <h3 class="name text-uppercase">'.$single_employee->first_name.' '.$single_employee->middle_name.' '.$single_employee->last_name.'</h3>
                     <h4 class="name text-uppercase">'.$single_employee->emp_id.'</h4>';
                    
                      $userRole = User::where('emp_id',$single_employee->emp_id)->select('user_type')->first();                    
                     
                     echo '<h4 class="title text-uppercase">'.$single_employee->mobile.'</h4>
                     <p>'.$single_employee->email.'</p>
                  </div>
                  <br>
                   <ul class="social">
                     <li>
                       <a href="details-employee/'.$single_employee->emp_id.'" class="text-primary" data-toggle="tooltip" data-placement="top" title="Employee Details" ><i class="fa fa-eye" aria-hidden="true"></i></a>
                     </li>
                     <li>';
                         if($single_employee->status == 1){

                           echo '<button class="text-success waves-effect" type="button" onclick="employeeDeactivate('.$single_employee->emp_id.')" data-toggle="tooltip" data-placement="top" title="Active Employee"  >
                          <i class="fa fa-toggle-off"></i>
                          </button>
                          <form id="employee-deactivate-'.$single_employee->emp_id.'" action="/inactive-employee/'.$single_employee->emp_id.'" method="POST" style="display: none;">
                             @csrf
                          </form>';
                     }else{
                      echo '<button class="text-danger waves-effect" type="button" onclick="employeeActive('.$single_employee->emp_id.')" data-toggle="tooltip" data-placement="top" title="Inactive Employee"  >
                          <i class="fa fa-toggle-off"></i>
                          </button>
                          <form id="employee-active-'.$single_employee->emp_id.'" action="/active-employee/'.$single_employee->emp_id.'" method="POST" style="display: none;">
                             @csrf
                          </form>';
                     }
                    echo '</li>
                     <li>';
                        $user_check = User::where('emp_id',$single_employee->emp_id)->first();

                        if(isset($user_check)){
                          if($user_check->status == 1){
                              echo '<button class="text-success waves-effect" type="button" onclick="employeeRoleDeactive('.$user_check->emp_id.')" data-toggle="tooltip" data-placement="top" title="Active User Role"  >
                              <i class="fa fa-user" ></i>
                              </button>
                              <form id="employee-role-deactivate-'.$user_check->emp_id.'" action="/employee_deactive_role" method="POST" style="display: none;">
                                 @csrf
                                 <input type="hidden" name="emp_id" value="'.$user_check->emp_id.'">
                              </form>';
                          }else{
                            echo '<button class="text-danger waves-effect" type="button" onclick="employeeRoleActive('.$user_check->emp_id.')" data-toggle="tooltip" data-placement="top" title="Inactive User Role"  >
                              <i class="fa fa-user"></i>
                              </button>
                              <form id="employee-role-active-'.$user_check->emp_id.'" action="/employee_active_role" method="POST" style="display: none;">
                                 @csrf
                                 <input type="hidden" name="emp_id" value="'.$user_check->emp_id.'">
                              </form>';
                          }
                        }else{
                         echo  '<a href="/employee/role-setup/'.$single_employee->emp_id.'" data-toggle="tooltip" data-placement="top" title="Create User Role" >
                            <i class="fa fa-universal-access text-danger ml-2"></i>
                          </a>';
                        }
                     echo '</li>
                  </ul>
               </div>
            </div>';

            }

          }else{
            echo '<div class="col-12 not_found">
              <p class="text-center">Data Not Found.</p>
            </div>';
          }

      }

    }
    
    
    
    /// employee print function
      public function employee_print()
      {
        $employee = Employee::get();
        return view('report.employee_report_details', compact('employee'));
      }






}

