<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Employee;
use File;
use App\User;
use DB;
use Gate;
class EmpRegistrationController extends Controller
{

  public function __construct()
    {
        $this->middleware('auth');
    }


    public function Index () {

        $company_id = Auth::user()->company_id;

        $gender_id = DB::connection('mysql2')->table('genders')->get();
        $religion_id = DB::connection('mysql2')->table('religions')->get();
        $blood_group_id = DB::connection('mysql2')->table('blood_groups')->get();
        $nationality_id = DB::connection('mysql2')->table('nationalities')->get();
        $marital_id = DB::connection('mysql2')->table('marital_statuses')->get();
        $department_id = DB::connection('mysql2')->table('departments')->get();
        $designation_id = DB::connection('mysql2')->table('designations')->get();
        
        return view('employee.registration.emp-registration', compact('gender_id', 'religion_id', 'blood_group_id', 'nationality_id', 'marital_id', 'department_id', 'designation_id'));
    }

    /* Start Employee Registration Function */
    public function Create (Request $request) {

        $company_id = Auth::user()->company_id;

        $this->validate($request,[
            'first_name' => 'required',
            'last_name' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'birth_date' => 'required',
            'religion_id' => 'required',
            'blood_group_id' => 'required',
            'nationality_id' => 'required',
            'nid' => 'required',
            'marital_id' => 'required',
            'mobile' => 'required',
            'email' => 'required|unique:mysql2.employees',
            'department_id' => 'required',
            'designation_id' => 'required',
            'join_date' => 'required',
            'per_street' => 'required',
            'per_city' => 'required',
            'street' => 'required',
            'city' => 'required',
       ]);


        $emp_id = $request->emp_id;
        $data                   = array();
        $data['emp_id']         = $emp_id;
        $data['company_id']     = $company_id;
        $data['first_name']     = $request->first_name;
        $data['user_id']        = Auth::user()->emp_id;
        $data['middle_name']    = $request->middle_name;
        $data['last_name']      = $request->last_name;
        $data['father_name']    = $request->father_name;
        $data['father_nid']     = $request->father_nid;
        $data['mother_name']    = $request->mother_name;
        $data['mother_nid']     = $request->mother_nid;
        $data['birth_date']     = $request->birth_date;
        $data['gender_id']      = $request->gender_id;
        $data['religion_id']    = $request->religion_id;
        $data['blood_group_id'] = $request->blood_group_id;
        $data['nationality_id'] = $request->nationality_id;
        $data['nid']            = $request->nid;
        $data['passport']       = $request->passport;
        $data['marital_id']     = $request->marital_id;
        $data['mobile']         = $request->mobile;
        $data['father_mobile']  = $request->father_mobile;
        $data['mother_mobile']  = $request->mother_mobile;
        $data['email']          = $request->email;
        $data['department_id']  = $request->department_id;
        $data['designation_id'] = $request->designation_id;
        $data['join_date']      = $request->join_date;

        $employee_id = DB::connection('mysql2')->table('employees')->insertGetID($data);

        if ($employee_id) {
            $data_per           = array();
            $data_per['emp_id'] = $emp_id;
            $data_per['street'] = $request->per_street;
            $data_per['city']   = $request->per_city;
            $data_per['zip']    = $request->per_zip;

            $permanent =  DB::connection('mysql2')->table('permanent_addresses')->insert($data_per);
            
            $data_pre           = array();
            $data_pre['emp_id'] = $emp_id;
            $data_pre['street'] = $request->street;
            $data_pre['city']   = $request->city;
            $data_pre['zip']    = $request->zip;

            $present =  DB::connection('mysql2')->table('present_addresses')->insert($data_pre);
        }
        $notification = array(
          'message'    => 'Registration Successfully Created !!!',
           'alert-type' => 'success'
        ); 
        return redirect('image-upload-field/'.$emp_id)->with($notification);
    }

    /* image upload view Function */
    public function UploadField ($id) {

        $company_id = Auth::user()->company_id;

        
        return view('employee.registration.employee-image')->with('emp_id', $id);
    }

    /* Image Upload Update Function */
    public function ImageUpload (Request $request) {

        $company_id = Auth::user()->company_id;

        
         $image = $request->image;
         $id = $request->emp_id;
         $data=DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->first();
         if(isset($data->image))
         {
             if(File::exists($data->image))
             {
                 File::delete($data->image);
             }           
         }
         list($type, $image) = explode(';', $image);

         list(, $image)      = explode(',', $image);

         $image = base64_decode($image);

         $image_name= time().'.png';

         $path = 'images/employee-img/'.$image_name;

         file_put_contents($path, $image);
        
        DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->update(['image'=>$path]);
        //return redirect()->back();
        echo 1;
    }

    /* Employee Edit Function */
    public function Edit ($id) {

        $company_id = Auth::user()->company_id;

         
        $gender_id = DB::connection('mysql2')->table('genders')->get();
        $religion_id = DB::connection('mysql2')->table('religions')->get();
        $blood_group_id = DB::connection('mysql2')->table('blood_groups')->get();
        $nationality_id = DB::connection('mysql2')->table('nationalities')->get();
        $marital_id = DB::connection('mysql2')->table('marital_statuses')->get();
        $department_id = DB::connection('mysql2')->table('departments')->get();
        $designation_id = DB::connection('mysql2')->table('designations')->get();
        $employee_edit = Employee::with('blood','genders','departments','religions','nationalities','presents','permanents','designations','maritals')
        ->where('emp_id', $id)
        ->first();
        return view('employee.registration.edit-employee', compact('employee_edit','gender_id', 'religion_id', 'blood_group_id', 'nationality_id', 'marital_id', 'department_id', 'designation_id'));
    }

    /* Employee Update Function */
    public function Update (Request $request, $id) {

        //dd($request->all());
        $company_id = Auth::user()->company_id;
        
        $data                   = array();
        $data['emp_id']         = $request->emp_id;
        $data['first_name']     = $request->first_name;
        $data['middle_name']    = $request->middle_name;
        $data['last_name']      = $request->last_name;
        $data['father_name']    = $request->father_name;
        $data['father_nid']     = $request->father_nid;
        $data['mother_name']    = $request->mother_name;
        $data['mother_nid']     = $request->mother_nid;
        $data['birth_date']     = $request->birth_date;
        $data['gender_id']      = $request->gender_id;
        $data['religion_id']    = $request->religion_id;
        $data['blood_group_id'] = $request->blood_group_id;
        $data['nationality_id'] = $request->nationality_id;
        $data['nid']            = $request->nid;
        $data['passport']       = $request->passport;
        $data['marital_id']     = $request->marital_id;
        $data['mobile']         = $request->mobile;
        $data['father_mobile']  = $request->father_mobile;
        $data['mother_mobile']  = $request->mother_mobile;
        $data['email']          = $request->email;
        $data['department_id']  = $request->department_id;
        $data['designation_id'] = $request->designation_id;
        $data['join_date']      = $request->join_date;

        $employee_id = DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->update($data);

        
            $data_per           = array();
            $data_per['emp_id'] = $request->emp_id;
            $data_per['street'] = $request->per_street;
            $data_per['city']   = $request->per_city;
            $data_per['zip']    = $request->per_zip;

            $permanent =  DB::connection('mysql2')->table('permanent_addresses')->where('emp_id', $id)->update($data_per);
            
            $data_pre           = array();
            $data_pre['emp_id'] = $request->emp_id;
            $data_pre['street'] = $request->street;
            $data_pre['city']   = $request->city;
            $data_pre['zip']    = $request->zip;

            $present =  DB::connection('mysql2')->table('present_addresses')->where('emp_id', $id)->update($data_pre);
        
        $notification = array(
          'message'    => 'Registration Successfully Updated !!!',
           'alert-type' => 'success'
        ); 
        
        return redirect('all-employee')->with($notification);
    }

    /* Employee Active Function */
    public function Active ($id) {
        DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->update(['status' => 1]);
        $notification = array(
          'message'    => 'Employee Successfully Activate !!!',
           'alert-type' => 'success'
        ); 
        return back()->with($notification);
    }

    /* Employee Inactive Function */
    public function Inactive ($id) {

        $company_id = Auth::user()->company_id;

        
       $employee_deactive =  DB::connection('mysql2')
            ->table('employees')
            ->where('emp_id', $id)
            ->update(['status' => 0]);
        if($employee_deactive){
            $check_employee_role = User::where('emp_id',$id)->first();
            if(isset($check_employee_role)){
                User::where('emp_id',$check_employee_role->emp_id)
                ->where('email',$check_employee_role->email)
                ->update(['status'=>0]);
            }
            $notification = array(
              'message'    => 'Employee Successfully Deactivate !!!',
               'alert-type' => 'success'
            ); 
            return back()->with($notification);
        }
        
    }

    /* Employee Search Function */
    public function Search (Request $request) {

        $company_id = Auth::user()->company_id;

        
        $employeeText = $request->employeeText;

        $all_employee = Employee::where('emp_id', 'LIKE', '%'.$employeeText.'%')->orWhere('first_name', 'LIKE', '%'.$employeeText.'%')->orWhere('last_name', 'LIKE', '%'.$employeeText.'%')->orWhere('father_name', 'LIKE', '%'.$employeeText.'%')->orWhere('nid', 'LIKE', '%'.$employeeText.'%')->orWhere('mobile', 'LIKE', '%'.$employeeText.'%')->orWhere('email', 'LIKE', '%'.$employeeText.'%')->get();

        if(count($all_employee) > 0) {
            foreach($all_employee as $value) {
            echo'<div class="col-12 col-sm-6 col-md-4">
                  <div class="tile">
                    <div class="tile-body">
                        <div class="block-content block-content-full text-center">
                            <div class="text-center">';
                                
                                    $employee_image = $value->image;
                                
                                if($employee_image) {
                                    echo'<img src="'.$value->image.'" height="100px" width="100px" class="rounded-circle">';
                                }else {
                                    echo'<span class="customer_unknown_image"><i class="fa fa-user-circle fa-5x" aria-hidden="true"></i></span>';
                                }
                            echo'</div>
                            <div class="font-weight-bold text-uppercase text-black text-center mt-3 p-1">'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</div>

                            <div class=" font-weight-bold text-dark mb-1">Mobile : '.$value->mobile.'</div>

                            <div class="font-weight-bold text-dark">
                                <button type="button" class="btn btn-primary btn-sm"><i class="fa fa-envelope" aria-hidden="true"></i></button>
                                <button type="button" class="btn btn-success btn-sm"><i class="fa fa-phone" aria-hidden="true"></i></button>';
                                echo'<a href="details-employee/'.$value->emp_id.'" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                                if($value->status == 1) {
                                    echo'<a href="active-employee/'.$value->emp_id.'" class="btn btn-primary btn-sm"><i class="fa fa-toggle-on" aria-hidden="true"></i></a>';
                                } else {
                                    echo'<a href="inactive-employee/'.$value->emp_id.'" class="btn btn-warning btn-sm"><i class="fa fa-toggle-off" aria-hidden="true"></i></a>';
                                }
                                echo'<button type="button" class="btn btn-secondary btn-sm">Role</button>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>';
            }
        } else {
            echo'<span class="h3 d-block text-center text-danger p-2 mx-auto">You have no customers !!!</span>';
        }
    }

    public function ImageUpdate (Request $request) {

        $company_id = Auth::user()->company_id;

        
        //return $request->all();
        $image = $request->image;
        $id = $request->emp_id;

        $data = DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->first();
        if(isset($data->image))
        {
          unlink($data->image);
        }

        //echo $id;

        list($type, $image) = explode(';', $image);

        list(, $image)      = explode(',', $image);

        $image = base64_decode($image);

        $image_name= time().'.png';

        $path = 'images/employee-img/'.$image_name;

        file_put_contents($path, $image);
        $result = DB::connection('mysql2')->table('employees')->where('company_id', $company_id)->where('emp_id', $id)->update(['image'=>$path]);

        if ($result) {
            echo 1;
            
        }else{
            echo 0;
        }   
    }

}
