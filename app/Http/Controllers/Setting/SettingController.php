<?php

namespace App\Http\Controllers\Setting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Money_receipt_distribution;
use App\Model\Company;
use App\Model\Bank_account;
use Carbon\Carbon;
use Validator;
use Toastr;
use Auth;
class SettingController extends Controller
{
    

    // bank function
    public function bank()
    {
    	$data = [];
    	$company_id = Auth::user()->company_id;
    	$data['bank'] = Bank_account::where('company_id', $company_id)->orderBy('bank_name')->get();
    	return view('setting.bank', $data);
    }


    // bank store function
    public function bank_store(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$data = $request->all();
    	$user_id = Auth::user()->emp_id;

    	$check = Validator::make($request->all(),[
            'bank_name' => 'required',
            'branch_name' => 'required',
            'account_name' => 'required',
            'account_no' => 'required',
            'routing_no' => 'required',
            'address' => 'required',
            
        ]);
        if ($check->fails()) {
        	Toastr::warning('Fill up all required fields.');
            return back();
        }else{
            $created_at = Carbon::now()->toDateTimeString();
            $data_m = array();
            $data_m['company_id'] = $company_id;
            $data_m['bank_name'] = $data['bank_name'];
            $data_m['branch_name'] = $data['branch_name'];
            $data_m['account_name'] = $data['account_name'];
            $data_m['account_no'] = $data['account_no'];
            $data_m['routing_no'] = $data['routing_no'];
            $data_m['address'] = $data['address'];
            $data_m['user_id'] = $user_id;	    	
            $data_m['created_at'] = $created_at;          
	    	$result = Bank_account::insert($data_m);
	    	if ($result) {
	    		Toastr::success('Bank saved successfully.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Bank saved fail.','Fail');
	    		return back();
	    	}
	    }
    } 


    // bank edit function
    public function bank_edit(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$bank_id = $request->bank_id;
    	$bank = Bank_account::where('company_id', $company_id)->where('bank_id',$bank_id)->first();

    	echo '<div class="form-group">
            <label for="bank_name_edit" class="font-weight-bold">Bank Name Name: <span class="text-danger" >*</span></label>
            <input type="text" class="form-control" autocomplete="off" name="bank_name" placeholder="Enter bank name" value="'.$bank->bank_name.'"  id="bank_name_edit" required="true" >
            <input type="hidden" name="bank_id" value="'.$bank->bank_id.'"  >
          </div>

          <div class="form-group">
            <label for="branch_name_edit" class="font-weight-bold">Branch Name:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$bank->branch_name.'" autocomplete="off" name="branch_name" placeholder="Enter branch name" id="branch_name_edit" required="true">
          </div>

          <div class="form-group">
            <label for="account_name_edit" class="font-weight-bold">Account Name:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$bank->account_name.'" autocomplete="off" name="account_name" placeholder="Enter account name" id="account_name_edit" required="true" >
          </div> 

          <div class="form-group">
            <label for="account_no_edit" class="font-weight-bold">Account No:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$bank->account_no.'" autocomplete="off" name="account_no" placeholder="Enter account no" id="account_no_edit" required="true" >
          </div>

          <div class="form-group">
            <label for="routing_no_edit" class="font-weight-bold">Routing No:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$bank->routing_no.'" autocomplete="off" name="routing_no" placeholder="Enter routing no" id="routing_no_edit" required="true" >
          </div> 

          <div class="form-group">
            <label for="address_edit" class="font-weight-bold">Address:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$bank->address.'" autocomplete="off" name="address" placeholder="Enter address" id="address_edit" required="true" >
          </div> 
       
          <div class="form-group mt-3">
             <button type="submit" class="btn btn-sm btn-primary float-right" >Update</button>
          </div>';



    }



       // bank udpate function
    public function bank_update(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$data = $request->all();
    	$user_id = Auth::user()->emp_id;

    	$check = Validator::make($request->all(),[
            'bank_name' => 'required',
            'branch_name' => 'required',
            'account_name' => 'required',
            'account_no' => 'required',
            'routing_no' => 'required',
            'address' => 'required',
            
        ]);
        if ($check->fails()) {
        	Toastr::warning('Fill up all required fields.');
            return back();
        }else{
            $updated_at = Carbon::now()->toDateTimeString();
	    	$data_m = array();            
            $data_m['bank_name'] = $data['bank_name'];
            $data_m['branch_name'] = $data['branch_name'];
            $data_m['account_name'] = $data['account_name'];
            $data_m['account_no'] = $data['account_no'];
            $data_m['routing_no'] = $data['routing_no'];
            $data_m['address'] = $data['address'];
            $data_m['user_id'] = $user_id;
            $data_m['updated_at'] = $updated_at;
	    	$result = Bank_account::where('company_id',$company_id)->where('bank_id',$data['bank_id'])->update($data_m);
	    	if ($result) {
	    		Toastr::success('Bank saved successfully.','Success');
	    		return back();
	    	}else{
	    		Toastr::warning('Bank saved fail.','Fail');
	    		return back();
	    	}
	    }
    }




    	// bank delete function
    public function bank_delete(Request $request)
    {
    	$company_id = Auth::user()->company_id;
        $bank_id = $request->bank_id;
    	$check = Money_receipt_distribution::where('company_id', $company_id)->where('bank_id', $bank_id)->first();
        if ($check) {
            echo 0;
        }else{
            Bank_account::where('company_id',$company_id)->where('bank_id',$bank_id)->delete();
            echo 1;
        }
    }



}
