<?php

namespace App\Http\Controllers\Car;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Model\Car;
use App\Model\Cylinder_test;
use App\Model\Employee;
use App\Model\Tax_token;
use App\Model\Insurance;
use App\Model\Bank;
use Carbon\Carbon;
use Toastr;
use Auth;
use Validator;
class CarController extends Controller
{
    
    public function add_report()
    {
    	$data = [];
    	$company_id = Auth::user()->company_id;
    	$data['cars'] = Car::where('company_id', $company_id)->orderBy('car_no')->get();
    	return view('car.car_add_report',$data); 
    }

    	// car store function
    public function car_store(Request $request)
    {
    	$check = Validator::make($request->all(), [
          'car_no' => 'required|unique:cars,car_no',
          'car_name' => 'required|unique:cars,car_name',
          'engine_no' => 'required|unique:cars,engine_no',
          'chassis_no' => 'required|unique:cars,chassis_no',
          'owner_name' => 'required',
          'color' => 'required',

        ]);
        if ($check->fails()) {
        	Toastr::warning('Car registration fail.','Fail');
    		return back();
        }else{
	    	$company_id = Auth::user()->company_id;
	    	$user_id = Auth::user()->emp_id;
	    	$car_id = Car::where('company_id', $company_id)->max('car_id')+1;
	    	if ($car_id == 1) {
	    		$car_id = 100;
	    	}
	    	$input = $request->all();
	    	$data_m = array();
	    	$data_m['company_id'] = $company_id;
	    	$data_m['car_id'] = $car_id;
	    	$data_m['car_no'] = $input['car_no'];
	    	$data_m['car_name'] = $input['car_name'];
	    	$data_m['engine_no'] = $input['engine_no'];
	    	$data_m['chassis_no'] = $input['chassis_no'];
	    	$data_m['owner_name'] = $input['owner_name'];
	    	$data_m['color'] = $input['color'];
	    	$data_m['user_id'] = $user_id;
	    	$data_m['created_at'] = Carbon::now()->toDateTimeString();
	    	$result = Car::insert($data_m);
	    	if ($result) {
	    		Toastr::success('Car registration success.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Car registration fail.','Fail');
	    		return back();
	    	}
	    }
    }


    	// car edit function
    public function car_edit(Request $request)
    {
    	$car_id = $request->car_id;
    	$company_id = Auth::user()->company_id;
    	$car = Car::where('company_id', $company_id)->where('car_id', $car_id)->first();
    	echo '<div class="form-group">
              <label for="ecar_name" class="font-weight-bold">Car Name:</label>
              <input type="text" name="car_name" class="form-control ecar_name" id="ecar_name" value="'.$car->car_name.'" placeholder="Enter car name" >
              <input type="hidden" name="car_id" value="'.$car_id.'">
            </div>
            <div class="form-group">
              <label for="ecar_no" class="font-weight-bold">Car No:</label>
              <input type="text" name="car_no" class="form-control ecar_no" id="ecar_no" value="'.$car->car_no.'" placeholder="Enter car no" >
            </div> 
            <div class="form-group">
              <label for="eengine_no" class="font-weight-bold">Car Engine No:</label>
              <input type="text" name="engine_no" class="form-control eengine_no" id="eengine_no" value="'.$car->engine_no.'" placeholder="Enter engine no" >
            </div> 
            <div class="form-group">
              <label for="echassis_no" class="font-weight-bold">Car Chassis No:</label>
              <input type="text" name="chassis_no" class="form-control echassis_no" id="echassis_no" value="'.$car->chassis_no.'" placeholder="Enter chassis no" >
            </div> 
            <div class="form-group">
              <label for="eowner_name" class="font-weight-bold">Car Owner Name:</label>
              <input type="text" name="owner_name" class="form-control eowner_name" id="eowner_name" value="'.$car->owner_name.'" placeholder="Enter car owner name" >
            </div> 
            <div class="form-group">
              <label for="ecolor" class="font-weight-bold">Car Color:</label>
              <input type="text" name="color" class="form-control ecolor" id="ecolor" value="'.$car->color.'" placeholder="Enter car color" >
            </div>';
    }



        	// car update function
    public function car_update(Request $request)
    {
    	$check = Validator::make($request->all(), [
          'car_no' => ['required',
          		Rule::unique('cars')->ignore($request->car_id,'car_id'),
          	],
          'car_name' => ['required',
          		Rule::unique('cars')->ignore($request->car_id,'car_id'),
          	],
          'engine_no' => ['required',
          		Rule::unique('cars')->ignore($request->car_id,'car_id'),
          	],
          'chassis_no' => ['required',
          		Rule::unique('cars')->ignore($request->car_id,'car_id'),
          	],
          'owner_name' => 'required',
          'color' => 'required',
        ]);
        if ($check->fails()) {
        	Toastr::warning('Car registration edited fail.','Fail');
    		return back();
        }else{
	    	$company_id = Auth::user()->company_id;
	    	$user_id = Auth::user()->emp_id;	    	
	    	$input = $request->all();
	    	$data_m = array();
	    	$data_m['car_no'] = $input['car_no'];
	    	$data_m['car_name'] = $input['car_name'];
	    	$data_m['engine_no'] = $input['engine_no'];
	    	$data_m['chassis_no'] = $input['chassis_no'];
	    	$data_m['owner_name'] = $input['owner_name'];
	    	$data_m['color'] = $input['color'];
	    	$data_m['user_id'] = $user_id;
	    	$data_m['updated_at'] = Carbon::now()->toDateTimeString();
	    	$result = Car::where('company_id', $company_id)->where('car_id', $input['car_id'])->update($data_m);
	    	if ($result) {
	    		Toastr::success('Car registration edited successfully.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Car registration edited fail.','Fail');
	    		return back();
	    	}
	    }
    }


    	// cylinder test report function 
    public function cylinder_test_add_report()
    {
    	$data = [];
    	$company_id = Auth::user()->company_id;
    	$data['cylinder_tests'] = Cylinder_test::with('test_emp','car')->where('company_id', $company_id)->latest()->get();
    	$data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
    	$data['cars'] = Car::where('company_id', $company_id)->orderBy('car_name')->get();
    	return view('car.cylinder_test_add_report',$data); 
    }


    	// cylinder test store function
    public function cylinder_test_store(Request $request)
    {
    	
    	$check = Validator::make($request->all(), [
          'car_id' => 'required',
          'job_card_no' => 'required',
          'mr_no' => 'required',
          'date_of_test' => 'required',
          'next_test_time' => 'required',
          'total_cost' => 'required',
          'test_by' => 'required',
        ]);

        
        if ($check->fails()) {
        	Toastr::warning('Cylinder test registration fail.','Fail');
    		return back();
        }else{
	    	$company_id = Auth::user()->company_id;
	    	$user_id = Auth::user()->emp_id;
	    	$test_id = Cylinder_test::where('company_id', $company_id)->max('test_id')+1;
	    	if ($test_id == 1) {
	    		$test_id = 100;
	    	}
	    	$input = $request->all();
	    	$data_m = array();
	    	$data_m['company_id'] = $company_id;
	    	$data_m['test_id'] = $test_id;
	    	$data_m['car_id'] = $input['car_id'];
	    	$data_m['job_card_no'] = $input['job_card_no'];
	    	$data_m['mr_no'] = $input['mr_no'];
	    	$data_m['date_of_test'] = date_format(date_create($input['date_of_test']),"Y-m-d");
	    	$data_m['next_test_time'] = date_format(date_create($input['next_test_time']),"Y-m-d");
	    	$data_m['total_cost'] = $input['total_cost'];
	    	$data_m['test_by'] = $input['test_by'];
	    	$data_m['user_id'] = $user_id;
	    	$data_m['created_at'] = Carbon::now()->toDateTimeString();
        $image = $request->file('test_document');
        if ($image) {
          $time = date('His');
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $test_id.$time.'.'.$ext;
          $upload_path = "images/car_cylinder_test/";
          $iamge_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
              $data_m['image'] = $iamge_url;
          }
        }
	    	$result = Cylinder_test::insert($data_m);
	    	if ($result) {
	    		Toastr::success('Cylinder test registration success.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Cylinder test registration fail.','Fail');
	    		return back();
	    	}
	    }
    }


    	// cylinder test edit function
    public function cylinder_test_edit(Request $request)
    {
    	
    	$test_id = $request->test_id;
    	$company_id = Auth::user()->company_id;
    	$test = Cylinder_test::where('company_id', $company_id)->where('test_id', $test_id)->first();
    	$employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
    	$cars = Car::where('company_id', $company_id)->orderBy('car_name')->get();
    	echo '<div class="col-md-6">
          <div class="form-group">
            <label for="ecar_id" class="font-weight-bold">Car:</label>
            <select name="car_id" id="ecar_id" class="ecar_id form-control " >
              <option value="">Select car</option>';
              foreach($cars as $key=>$car){
                echo '<option value="'.$car->car_id.'" '; 
                if ($car->car_id == $test->car_id) {
                  echo 'selected';
                }
                echo ' >'. $car->car_name .'('. $car->car_no .')</option>';
              }                
            echo '</select>
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label for="edate_of_test" class="font-weight-bold">Date of Test:</label>
            <input type="text" name="date_of_test" class="date form-control edate_of_test" id="edate_of_test" value="'.date('d-m-Y', strtotime($test->date_of_test)).'"  >
            <input type="hidden" name="test_id" value="'.$test_id.'"  >
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="ejob_card_no" class="font-weight-bold">Job Card No:</label>
            <input type="text" name="job_card_no" class="form-control ejob_card_no" id="ejob_card_no" value="'.$test->job_card_no.'"  >
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="emr_no" class="font-weight-bold">M/R No:</label>
            <input type="text" name="mr_no" class="form-control emr_no" id="emr_no" value="'.$test->mr_no.'"  >
          </div>
        </div>
        <div class="col-md-6"> 
          <div class="form-group">
            <label for="enext_test_time" class="font-weight-bold">Next Re-Test Time:</label>
            <input type="text" name="next_test_time" class="date form-control enext_test_time" id="enext_test_time" value="'.date('d-m-Y', strtotime($test->next_test_time)).'" >
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="etotal_cost" class="font-weight-bold">Total Test Cost:</label>
            <input type="number" min="0" name="total_cost" class="form-control etotal_cost" id="etotal_cost" value="'.$test->total_cost.'" placeholder="Enter test cost" >
          </div>
        </div>
        <div class="col-md-6"> 
          <div class="form-group">
            <label for="etest_by" class="font-weight-bold">Test By:</label>
            <select name="test_by" id="etest_by" class="etest_by form-control">
              <option value="">Select Test By</option>';
              foreach($employee as $key=>$emp){
                echo '<option value="'.$emp->emp_id.'" '; 
                if ($test->test_by == $emp->emp_id) {
                  echo 'selected';
                }
                echo ' >'. $emp->first_name .' '. $emp->middle_name .' '. $emp->last_name .'</option>';
              }                
            echo '</select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="etest_document" class="font-weight-bold">Test Document:</label>
            <input type="file"  name="test_document" class="form-control etest_document" id="etest_document">
          </div>
        </div>

        <div class="col-md-12 text-right py-2">
          <button type="button" class="btn btn-sm btn-primary update" onclick="updatef()" >Update</button>
        </div>';
    }



        	// cylinder test update function
    public function cylinder_test_update(Request $request)
    {
    	
    	$check = Validator::make($request->all(), [
        'car_id' => 'required',
        'date_of_test' => 'required',
        'next_test_time' => 'required',
        'total_cost' => 'required',
        'test_by' => 'required',
      ]);
        
        if ($check->fails()) {
        	Toastr::warning('Cylinder test updated fail.','Fail');
    		  return back();
        }else{
  	    	$company_id = Auth::user()->company_id;
  	    	$user_id = Auth::user()->emp_id;	    	
  	    	$input = $request->all();
          $test = Cylinder_test::where('company_id', $company_id)->where('test_id', $input['test_id'])->first();
  	    	$data_m = array();
  	    	$data_m['car_id'] = $input['car_id'];
  	    	$data_m['date_of_test'] = date_format(date_create($input['date_of_test']),"Y-m-d");
  	    	$data_m['next_test_time'] = date_format(date_create($input['next_test_time']),"Y-m-d");
  	    	$data_m['job_card_no'] = $input['job_card_no'];
          $data_m['mr_no'] = $input['mr_no'];
          $data_m['total_cost'] = $input['total_cost'];
  	    	$data_m['test_by'] = $input['test_by'];
  	    	$data_m['user_id'] = $user_id;
  	    	$data_m['updated_at'] = Carbon::now()->toDateTimeString();
          $image = $request->file('test_document');
          if ($image) {
            $time = date('His');
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $input['test_id'].$time.'.'.$ext;
            $upload_path = "images/car_cylinder_test/";
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              if ($test->image) {
                unlink($test->image);
              }
              $data_m['image'] = $image_url;
            }
          }
  	    	$result = Cylinder_test::where('company_id', $company_id)->where('test_id', $input['test_id'])->update($data_m);
	    	if ($result) {
	    		Toastr::success('Cylinder test updated successfully.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Cylinder test updated fail.','Fail');
	    		return back();
	    	}
	    }
    }     



        // tax token report function 
    public function tax_token_add_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['tax_tokens'] = Tax_token::with('car','bank')->where('company_id', $company_id)->latest()->get();
      $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
      $data['banks'] = Bank::orderBy('bank_name')->get();
      $data['cars'] = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      return view('car.tax_token_add_report',$data); 
    }


      // tax token store function
    public function tax_token_store(Request $request)
    {
      
      $check = Validator::make($request->all(), [
        'car_id' => 'required',
        'tax_token_no' => 'required',
        'transaction_no' => 'required',
        'issuing_bank' => 'required',
        'issuing_branch' => 'required',
        'total_amount' => 'required',
        'tax_token_by' => 'required',
      ]);
        
      if ($check->fails()) {
        Toastr::warning('Tax token registration fail.','Fail');
        return back();
      }else{
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $tax_token_id = Tax_token::where('company_id', $company_id)->max('tax_token_id')+1;
        if ($tax_token_id == 1) {
          $tax_token_id = 100;
        }
        $input = $request->all();
        $data_m = array();        
        $data_m['tax_token_id'] = $tax_token_id;
        $data_m['car_id'] = $input['car_id'];
        $data_m['company_id'] = $company_id;
        $data_m['registration_date'] = date_format(date_create($input['registration_date']),"Y-m-d");
        $data_m['tax_token_no'] = $input['tax_token_no'];
        $data_m['transaction_no'] = $input['transaction_no'];
        $data_m['issuing_bank'] = $input['issuing_bank'];
        $data_m['issuing_branch'] = $input['issuing_branch'];
        $data_m['issue_date'] = date_format(date_create($input['issue_date']),"Y-m-d");
        $data_m['previous_expiry_date'] = date_format(date_create($input['previous_expiry_date']),"Y-m-d");
        $data_m['starting_date'] = date_format(date_create($input['starting_date']),"Y-m-d");
        $data_m['expiry_date'] = date_format(date_create($input['expiry_date']),"Y-m-d");
        $data_m['principal_amount'] = $input['principal_amount'];
        $data_m['fine_amount'] = $input['fine_amount'];
        $data_m['total_amount'] = $input['total_amount'];
        $data_m['tax_token_by'] = $input['tax_token_by'];
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = Carbon::now()->toDateTimeString();
        $image = $request->file('tax_token_document');
        if ($image) {
          $time = date('His');
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $tax_token_id.$time.'.'.$ext;
          $upload_path = "images/car_tax_token/";
          $iamge_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
              $data_m['image'] = $iamge_url;
          }
        }
        $result = Tax_token::insert($data_m);

        if ($result) {
          Toastr::success('Tax token registration success.','Success');
          return back();
        }else{
          Toastr::warning('Tax token registration fail.','Fail');
          return back();
        }
      }
    }


      // tax token details function
    public function tax_token_details(Request $request)
    {      
      $tax_token_id = $request->tax_token_id;
      $company_id = Auth::user()->company_id;
      $tax_token = Tax_token::with('reference_by','car','bank')->where('company_id', $company_id)->where('tax_token_id', $tax_token_id)->first();
      echo '<div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Car:</label>
            <select class="form-control " readonly="true" >
              <option value="">'.$tax_token->car->car_name.'</option>
            </select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Registration Date:</label>
            <input type="text" class="form-control" readonly="true" value="'.date('d-m-Y', strtotime($tax_token->registration_date)).'"  >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Tax Token No:</label>
            <input type="text" class="form-control " readonly="true" value="'.$tax_token->tax_token_no.'"   >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Transaction No:</label>
            <input type="text" class="form-control " readonly="true" value="'.$tax_token->transaction_no.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Issuing Bank:</label>
            <select class="form-control " readonly="true">
              <option value="">'.$tax_token->bank->bank_name.'</option></select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="font-weight-bold">Issuing Branch:</label>
            <input class="form-control " readonly="true" value="'.$tax_token->issuing_branch.'"  >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Previous Expiry Date:</label>
            <input type="text" readonly="true"  class="date form-control "  value="'. date('d-m-Y', strtotime($tax_token->previous_expiry_date)) .'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Issue Date:</label>
            <input type="text" readonly="true"  class=" form-control "  value="'.date('d-m-Y', strtotime($tax_token->issue_date)).'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">                
            <div class="row">
              <div class="col-md-6">
                <label for=""  class="font-weight-bold">Tax Period From:</label>
                <input type="text" readonly="true" class="form-control  "  value="'.date('d-m-Y', strtotime($tax_token->starting_date)).'"  >
              </div>
              <div class="col-md-6">
                <label for="" class="font-weight-bold">Tax Period To:</label>
                <input type="text" readonly="true" class="form-control  "  value="'.date('d-m-Y', strtotime($tax_token->expiry_date)).'"  >
              </div>
            </div>
          </div>
        </div>
         
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Principal Amount:</label>
            <input type="number" readonly="true"  class="form-control "  value="'.$tax_token->principal_amount.'"   >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Fine / Additional:</label>
            <input type="number"  readonly="true" class="form-control "  value="'.$tax_token->fine_amount.'"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Total Amount Paid:</label>
            <input type="number" readonly="true"  class="form-control " value="'.$tax_token->total_amount.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Reference Employee:</label>
            <select readonly="true" class=" form-control">
              <option value="">'.$tax_token->reference_by->first_name.' '.$tax_token->reference_by->middle_name.' '.$tax_token->reference_by->last_name.'</option></select>
          </div>
        </div>';
    }



      // tax token edit function
    public function tax_token_edit(Request $request)
    {
      
      $tax_token_id = $request->tax_token_id;
      $company_id = Auth::user()->company_id;
      $tax_token = Tax_token::where('company_id', $company_id)->where('tax_token_id', $tax_token_id)->first();
      $employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
      $cars = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      $banks = Bank::orderBy('bank_name')->get();
      echo '<div class="col-md-6">
          <div class="form-group">
            <label for="ecar_id" class="font-weight-bold">Car:</label>
            <select name="car_id" id="ecar_id" class="ecar_id form-control " >
              <option value="">Select car</option>';
              foreach($cars as $key=>$car){
                echo '<option value="'.$car->car_id.'"'; 
                if ($tax_token->car_id == $car->car_id) {
                  echo 'selected';
                }
                echo '>'.$car->car_name.'('. $car->car_no .')</option>';
              }              
            echo '</select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="eregistration_date" class="font-weight-bold">Registration Date:</label>
            <input type="text" name="registration_date" class="date form-control eregistration_date" id="eregistration_date" value="'.date('d-m-Y', strtotime($tax_token->registration_date)).'"  >
            <input type="hidden" name="tax_token_id"  value="'.$tax_token_id.'"  >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_no" class="font-weight-bold">Tax Token No:</label>
            <input type="text" name="tax_token_no" class="form-control etax_token_no" id="etax_token_no" value="'.$tax_token->tax_token_no.'"  placeholder="Tax token no" maxlength="15" >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etransaction_no" class="font-weight-bold">Transaction No:</label>
            <input type="text" name="transaction_no" class="form-control etransaction_no" id="etransaction_no" value="'.$tax_token->transaction_no.'" placeholder="Transaction no"  maxlength="15" >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="eissuing_bank" class="font-weight-bold">Issuing Bank:</label>
            <select name="issuing_bank" id="eissuing_bank" class="form-control eissuing_bank">
              <option value="">Select Issuing Bank</option>';
              foreach($banks as $key=>$bank){
                echo '<option value="'.$bank->bank_id .'"'; 
                if ($tax_token->issuing_bank == $bank->bank_id) {
                  echo 'selected';
                }
                echo '>'.$bank->bank_name .'</option>';
              }
            echo '</select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eissuing_branch" class="font-weight-bold">Issuing Branch:</label>
            <input name="issuing_branch" id="eissuing_branch" class="form-control eissuing_branch" value="'.$tax_token->issuing_branch.'" placeholder="Issuing bank branch name" maxlength="30" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eprevious_expiry_date" class="font-weight-bold">Previous Expiry Date:</label>
            <input type="text" name="previous_expiry_date" class="date form-control eprevious_expiry_date" id="eprevious_expiry_date" value="'. date('d-m-Y', strtotime($tax_token->previous_expiry_date)) .'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eissue_date" class="font-weight-bold">Issue Date:</label>
            <input type="text" name="issue_date" class="date form-control eissue_date" id="eissue_date" value="'.date('d-m-Y', strtotime($tax_token->issue_date)).'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">                
            <div class="row">
              <div class="col-md-6">
                <label for="estarting_date" class="font-weight-bold">Tax Period From:</label>
                <input type="text" class="form-control estarting_date date" name="starting_date" value="'.date('d-m-Y', strtotime($tax_token->starting_date)).'"  >
              </div>
              <div class="col-md-6">
                <label for="eexpiry_date" class="font-weight-bold">Tax Period To:</label>
                <input type="text" class="form-control eexpiry_date date" name="expiry_date" id="eexpiry_date" value="'.date('d-m-Y', strtotime($tax_token->expiry_date)).'"  >
              </div>
            </div>
          </div>
        </div>
         
        <div class="col-md-6">
          <div class="form-group">
            <label for="eprincipal_amount" class="font-weight-bold">Principal Amount:</label>
            <input type="number" min="0" name="principal_amount" class="form-control eprincipal_amount" id="eprincipal_amount" value="'.$tax_token->principal_amount.'" onkeyup="principal_amountf(value)"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="efine_amount" class="font-weight-bold">Fine / Additional:</label>
            <input type="number" min="0" name="fine_amount" class="form-control efine_amount" id="efine_amount" value="'.$tax_token->fine_amount.'" onkeyup="fine_amountf(value)"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="etotal_amount" class="font-weight-bold">Total Amount Paid:</label>
            <input type="number" min="0" name="total_amount" class="form-control etotal_amount" id="etotal_amount" value="'.$tax_token->total_amount.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_by" class="font-weight-bold">Reference Employee:</label>
            <select name="tax_token_by" id="etax_token_by" class="etax_token_by form-control">
              <option value="">Select Reference By</option>';
              foreach($employee as $key=>$emp){
                echo '<option value="'. $emp->emp_id .'" '; 
                if ($tax_token->tax_token_by == $emp->emp_id) {
                  echo 'selected';
                }
                echo ' >'. $emp->first_name .' '. $emp->middle_name .' '. $emp->last_name .'</option>';
              }              
            echo '</select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_document" class="font-weight-bold">Tax Token Document:</label>
            <input type="file"  name="tax_token_document" class="form-control etax_token_document" id="etax_token_document">
          </div>
        </div>

        <div class="col-md-12 text-right py-2">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-sm btn-primary update" onclick="updatef()" >Update</button>
        </div>';
    }



          // Tax token update function
    public function tax_token_update(Request $request)
    {
      
      $check = Validator::make($request->all(), [
        'car_id' => 'required',
        'tax_token_no' => 'required',
        'transaction_no' => 'required',
        'issuing_bank' => 'required',
        'issuing_branch' => 'required',
        'total_amount' => 'required',
        'tax_token_by' => 'required',
      ]);
        
      if ($check->fails()) {
        Toastr::warning('Tax token updated fail.','Fail');
        return back();
      }else{
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;        
        $input = $request->all();
        $tax_token = Tax_token::where('company_id', $company_id)->where('tax_token_id', $input['tax_token_id'])->first();
        $data_m = array();
        $data_m['car_id'] = $input['car_id'];
        $data_m['registration_date'] = date_format(date_create($input['registration_date']),"Y-m-d");
        $data_m['tax_token_no'] = $input['tax_token_no'];
        $data_m['transaction_no'] = $input['transaction_no'];
        $data_m['issuing_bank'] = $input['issuing_bank'];
        $data_m['issuing_branch'] = $input['issuing_branch'];
        $data_m['issue_date'] = date_format(date_create($input['issue_date']),"Y-m-d");
        $data_m['previous_expiry_date'] = date_format(date_create($input['previous_expiry_date']),"Y-m-d");
        $data_m['starting_date'] = date_format(date_create($input['starting_date']),"Y-m-d");
        $data_m['expiry_date'] = date_format(date_create($input['expiry_date']),"Y-m-d");
        $data_m['principal_amount'] = $input['principal_amount'];
        $data_m['fine_amount'] = $input['fine_amount'];
        $data_m['total_amount'] = $input['total_amount'];
        $data_m['tax_token_by'] = $input['tax_token_by'];
        $data_m['user_id'] = $user_id;
        $data_m['updated_at'] = Carbon::now()->toDateTimeString();
        $image = $request->file('tax_token_document');
        if ($image) {
          $time = date('His');
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $input['tax_token_id'].$time.'.'.$ext;
          $upload_path = "images/car_tax_token/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            if ($tax_token->image) {
              unlink($tax_token->image);
            }
            $data_m['image'] = $image_url;
          }
        }
        $result = Tax_token::where('company_id', $company_id)->where('tax_token_id', $input['tax_token_id'])->update($data_m);
        if ($result) {
          Toastr::success('Tax token updated successfully.','Success');
          return back();
        }else{
          Toastr::warning('Tax token updated fail.','Fail');
          return back();
        }
      }
    }



       // insurance  report function 
    public function insurance_add_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['insurances'] = Insurance::with('car')->where('company_id', $company_id)->latest()->get();
      $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
      $data['cars'] = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      return view('car.insurance_add_report',$data); 
    }


      // insurance  store function
    public function insurance_store(Request $request)
    {
      
      $check = Validator::make($request->all(), [
        'car_id' => 'required',
        'tax_token_no' => 'required',
        'transaction_no' => 'required',
        'issuing_bank' => 'required',
        'issuing_branch' => 'required',
        'total_amount' => 'required',
        'tax_token_by' => 'required',
      ]);
        
      if ($check->fails()) {
        Toastr::warning('Tax token registration fail.','Fail');
        return back();
      }else{
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $tax_token_id = Tax_token::where('company_id', $company_id)->max('tax_token_id')+1;
        if ($tax_token_id == 1) {
          $tax_token_id = 100;
        }
        $input = $request->all();
        $data_m = array();        
        $data_m['tax_token_id'] = $tax_token_id;
        $data_m['car_id'] = $input['car_id'];
        $data_m['company_id'] = $company_id;
        $data_m['registration_date'] = date_format(date_create($input['registration_date']),"Y-m-d");
        $data_m['tax_token_no'] = $input['tax_token_no'];
        $data_m['transaction_no'] = $input['transaction_no'];
        $data_m['issuing_bank'] = $input['issuing_bank'];
        $data_m['issuing_branch'] = $input['issuing_branch'];
        $data_m['issue_date'] = date_format(date_create($input['issue_date']),"Y-m-d");
        $data_m['previous_expiry_date'] = date_format(date_create($input['previous_expiry_date']),"Y-m-d");
        $data_m['starting_date'] = date_format(date_create($input['starting_date']),"Y-m-d");
        $data_m['expiry_date'] = date_format(date_create($input['expiry_date']),"Y-m-d");
        $data_m['principal_amount'] = $input['principal_amount'];
        $data_m['fine_amount'] = $input['fine_amount'];
        $data_m['total_amount'] = $input['total_amount'];
        $data_m['tax_token_by'] = $input['tax_token_by'];
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = Carbon::now()->toDateTimeString();
        $image = $request->file('tax_token_document');
        if ($image) {
          $time = date('His');
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $tax_token_id.$time.'.'.$ext;
          $upload_path = "images/car_tax_token/";
          $iamge_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
              $data_m['image'] = $iamge_url;
          }
        }
        $result = Tax_token::insert($data_m);

        if ($result) {
          Toastr::success('Tax token registration success.','Success');
          return back();
        }else{
          Toastr::warning('Tax token registration fail.','Fail');
          return back();
        }
      }
    }


      // insurance  details function
    public function insurance_details(Request $request)
    {      
      $tax_token_id = $request->tax_token_id;
      $company_id = Auth::user()->company_id;
      $tax_token = Tax_token::with('reference_by','car','bank')->where('company_id', $company_id)->where('tax_token_id', $tax_token_id)->first();
      echo '<div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Car:</label>
            <select class="form-control " readonly="true" >
              <option value="">'.$tax_token->car->car_name.'</option>
            </select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Registration Date:</label>
            <input type="text" class="form-control" readonly="true" value="'.date('d-m-Y', strtotime($tax_token->registration_date)).'"  >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Tax Token No:</label>
            <input type="text" class="form-control " readonly="true" value="'.$tax_token->tax_token_no.'"   >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Transaction No:</label>
            <input type="text" class="form-control " readonly="true" value="'.$tax_token->transaction_no.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Issuing Bank:</label>
            <select class="form-control " readonly="true">
              <option value="">'.$tax_token->bank->bank_name.'</option></select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="font-weight-bold">Issuing Branch:</label>
            <input class="form-control " readonly="true" value="'.$tax_token->issuing_branch.'"  >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Previous Expiry Date:</label>
            <input type="text" readonly="true"  class="date form-control "  value="'. date('d-m-Y', strtotime($tax_token->previous_expiry_date)) .'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Issue Date:</label>
            <input type="text" readonly="true"  class=" form-control "  value="'.date('d-m-Y', strtotime($tax_token->issue_date)).'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">                
            <div class="row">
              <div class="col-md-6">
                <label for=""  class="font-weight-bold">Tax Period From:</label>
                <input type="text" readonly="true" class="form-control  "  value="'.date('d-m-Y', strtotime($tax_token->starting_date)).'"  >
              </div>
              <div class="col-md-6">
                <label for="" class="font-weight-bold">Tax Period To:</label>
                <input type="text" readonly="true" class="form-control  "  value="'.date('d-m-Y', strtotime($tax_token->expiry_date)).'"  >
              </div>
            </div>
          </div>
        </div>
         
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Principal Amount:</label>
            <input type="number" readonly="true"  class="form-control "  value="'.$tax_token->principal_amount.'"   >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Fine / Additional:</label>
            <input type="number"  readonly="true" class="form-control "  value="'.$tax_token->fine_amount.'"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Total Amount Paid:</label>
            <input type="number" readonly="true"  class="form-control " value="'.$tax_token->total_amount.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="" class="font-weight-bold">Reference Employee:</label>
            <select readonly="true" class=" form-control">
              <option value="">'.$tax_token->reference_by->first_name.' '.$tax_token->reference_by->middle_name.' '.$tax_token->reference_by->last_name.'</option></select>
          </div>
        </div>';
    }



      // insurance edit function
    public function insurance_edit(Request $request)
    {
      
      $tax_token_id = $request->tax_token_id;
      $company_id = Auth::user()->company_id;
      $tax_token = Tax_token::where('company_id', $company_id)->where('tax_token_id', $tax_token_id)->first();
      $employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->where('status',1)->get();
      $cars = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      $banks = Bank::orderBy('bank_name')->get();
      echo '<div class="col-md-6">
          <div class="form-group">
            <label for="ecar_id" class="font-weight-bold">Car:</label>
            <select name="car_id" id="ecar_id" class="ecar_id form-control " >
              <option value="">Select car</option>';
              foreach($cars as $key=>$car){
                echo '<option value="'.$car->car_id.'"'; 
                if ($tax_token->car_id == $car->car_id) {
                  echo 'selected';
                }
                echo '>'.$car->car_name.'('. $car->car_no .')</option>';
              }              
            echo '</select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="eregistration_date" class="font-weight-bold">Registration Date:</label>
            <input type="text" name="registration_date" class="date form-control eregistration_date" id="eregistration_date" value="'.date('d-m-Y', strtotime($tax_token->registration_date)).'"  >
            <input type="hidden" name="tax_token_id"  value="'.$tax_token_id.'"  >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_no" class="font-weight-bold">Tax Token No:</label>
            <input type="text" name="tax_token_no" class="form-control etax_token_no" id="etax_token_no" value="'.$tax_token->tax_token_no.'"  placeholder="Tax token no" maxlength="15" >
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etransaction_no" class="font-weight-bold">Transaction No:</label>
            <input type="text" name="transaction_no" class="form-control etransaction_no" id="etransaction_no" value="'.$tax_token->transaction_no.'" placeholder="Transaction no"  maxlength="15" >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="eissuing_bank" class="font-weight-bold">Issuing Bank:</label>
            <select name="issuing_bank" id="eissuing_bank" class="form-control eissuing_bank">
              <option value="">Select Issuing Bank</option>';
              foreach($banks as $key=>$bank){
                echo '<option value="'.$bank->bank_id .'"'; 
                if ($tax_token->issuing_bank == $bank->bank_id) {
                  echo 'selected';
                }
                echo '>'.$bank->bank_name .'</option>';
              }
            echo '</select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eissuing_branch" class="font-weight-bold">Issuing Branch:</label>
            <input name="issuing_branch" id="eissuing_branch" class="form-control eissuing_branch" value="'.$tax_token->issuing_branch.'" placeholder="Issuing bank branch name" maxlength="30" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eprevious_expiry_date" class="font-weight-bold">Previous Expiry Date:</label>
            <input type="text" name="previous_expiry_date" class="date form-control eprevious_expiry_date" id="eprevious_expiry_date" value="'. date('d-m-Y', strtotime($tax_token->previous_expiry_date)) .'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="eissue_date" class="font-weight-bold">Issue Date:</label>
            <input type="text" name="issue_date" class="date form-control eissue_date" id="eissue_date" value="'.date('d-m-Y', strtotime($tax_token->issue_date)).'" >
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">                
            <div class="row">
              <div class="col-md-6">
                <label for="estarting_date" class="font-weight-bold">Tax Period From:</label>
                <input type="text" class="form-control estarting_date date" name="starting_date" value="'.date('d-m-Y', strtotime($tax_token->starting_date)).'"  >
              </div>
              <div class="col-md-6">
                <label for="eexpiry_date" class="font-weight-bold">Tax Period To:</label>
                <input type="text" class="form-control eexpiry_date date" name="expiry_date" id="eexpiry_date" value="'.date('d-m-Y', strtotime($tax_token->expiry_date)).'"  >
              </div>
            </div>
          </div>
        </div>
         
        <div class="col-md-6">
          <div class="form-group">
            <label for="eprincipal_amount" class="font-weight-bold">Principal Amount:</label>
            <input type="number" min="0" name="principal_amount" class="form-control eprincipal_amount" id="eprincipal_amount" value="'.$tax_token->principal_amount.'" onkeyup="principal_amountf(value)"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="efine_amount" class="font-weight-bold">Fine / Additional:</label>
            <input type="number" min="0" name="fine_amount" class="form-control efine_amount" id="efine_amount" value="'.$tax_token->fine_amount.'" onkeyup="fine_amountf(value)"  >
          </div> 
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label for="etotal_amount" class="font-weight-bold">Total Amount Paid:</label>
            <input type="number" min="0" name="total_amount" class="form-control etotal_amount" id="etotal_amount" value="'.$tax_token->total_amount.'"  >
          </div> 
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_by" class="font-weight-bold">Reference Employee:</label>
            <select name="tax_token_by" id="etax_token_by" class="etax_token_by form-control">
              <option value="">Select Reference By</option>';
              foreach($employee as $key=>$emp){
                echo '<option value="'. $emp->emp_id .'" '; 
                if ($tax_token->tax_token_by == $emp->emp_id) {
                  echo 'selected';
                }
                echo ' >'. $emp->first_name .' '. $emp->middle_name .' '. $emp->last_name .'</option>';
              }              
            echo '</select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="etax_token_document" class="font-weight-bold">Tax Token Document:</label>
            <input type="file"  name="tax_token_document" class="form-control etax_token_document" id="etax_token_document">
          </div>
        </div>

        <div class="col-md-12 text-right py-2">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-sm btn-primary update" onclick="updatef()" >Update</button>
        </div>';
    }



          // insurance  update function
    public function insurance_update(Request $request)
    {
      
      $check = Validator::make($request->all(), [
        'car_id' => 'required',
        'tax_token_no' => 'required',
        'transaction_no' => 'required',
        'issuing_bank' => 'required',
        'issuing_branch' => 'required',
        'total_amount' => 'required',
        'tax_token_by' => 'required',
      ]);
        
      if ($check->fails()) {
        Toastr::warning('Tax token updated fail.','Fail');
        return back();
      }else{
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;        
        $input = $request->all();
        $tax_token = Tax_token::where('company_id', $company_id)->where('tax_token_id', $input['tax_token_id'])->first();
        $data_m = array();
        $data_m['car_id'] = $input['car_id'];
        $data_m['registration_date'] = date_format(date_create($input['registration_date']),"Y-m-d");
        $data_m['tax_token_no'] = $input['tax_token_no'];
        $data_m['transaction_no'] = $input['transaction_no'];
        $data_m['issuing_bank'] = $input['issuing_bank'];
        $data_m['issuing_branch'] = $input['issuing_branch'];
        $data_m['issue_date'] = date_format(date_create($input['issue_date']),"Y-m-d");
        $data_m['previous_expiry_date'] = date_format(date_create($input['previous_expiry_date']),"Y-m-d");
        $data_m['starting_date'] = date_format(date_create($input['starting_date']),"Y-m-d");
        $data_m['expiry_date'] = date_format(date_create($input['expiry_date']),"Y-m-d");
        $data_m['principal_amount'] = $input['principal_amount'];
        $data_m['fine_amount'] = $input['fine_amount'];
        $data_m['total_amount'] = $input['total_amount'];
        $data_m['tax_token_by'] = $input['tax_token_by'];
        $data_m['user_id'] = $user_id;
        $data_m['updated_at'] = Carbon::now()->toDateTimeString();
        $image = $request->file('tax_token_document');
        if ($image) {
          $time = date('His');
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $input['tax_token_id'].$time.'.'.$ext;
          $upload_path = "images/car_tax_token/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            if ($tax_token->image) {
              unlink($tax_token->image);
            }
            $data_m['image'] = $image_url;
          }
        }
        $result = Tax_token::where('company_id', $company_id)->where('tax_token_id', $input['tax_token_id'])->update($data_m);
        if ($result) {
          Toastr::success('Tax token updated successfully.','Success');
          return back();
        }else{
          Toastr::warning('Tax token updated fail.','Fail');
          return back();
        }
      }
    }


}
