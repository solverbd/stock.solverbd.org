<?php

namespace App\Http\Controllers\Setting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Money_receipt_distribution_other;
use App\Model\Tada_payment_bank;
use App\Model\Tada_payment_mobile;
use App\Model\Company;
use App\Model\Mobile_banking_account;
use Carbon\Carbon;
use Validator;
use Toastr;
use Auth;

class MobileController extends Controller
{
    public function mobile_banking_account()
    {
    	$data = [];
    	$company_id = Auth::user()->company_id;
    	$data['mobile'] = Mobile_banking_account::where('company_id', $company_id)->orderBy('account_name')->get();
    	return view('setting.mobile_banking_account', $data);
    }


    public function mobile_banking_store(Request $request)
    {    	
    	
    	$check = Validator::make($request->all(),[
            'account_type' => 'required',
            'account_no' => 'required',
            'account_name' => 'required',
        ]);
        if ($check->fails()) {
        	Toastr::warning('Fill up all required fields.');
            return back();
        }else{
        	$company_id = Auth::user()->company_id;
	    	$input = $request->all();
	    	$user_id = Auth::user()->emp_id;
	    	$account_id = Mobile_banking_account::where('company_id', $company_id)->max('account_id')+1; 

        	$check = Mobile_banking_account::where('company_id', $company_id)->where('account_type', $input['account_type'])->where('account_no', $input['account_no'])->first();
        	if($check){
        		Toastr::warning('Oops!!! This account already created.','Fail');
            	return back();
        	}else { 
	            $data_m = array();
	            $data_m['company_id'] = $company_id;
	            $data_m['account_id'] = $account_id;
	            $data_m['account_type'] = $input['account_type'];
	            $data_m['account_no'] = $input['account_no'];
	            $data_m['account_name'] = $input['account_name'];
	            $data_m['user_id'] = $user_id;	    	
	            $data_m['created_at'] = Carbon::now();          
		    	$result = Mobile_banking_account::insert($data_m);
		    	if ($result) {
		    		Toastr::success('Mobile Banking saved successfully.','Success');
		    		return back();
		    	}else{
		    		Toastr::warning('Mobile Banking saved fail.','Fail');
		    		return back();
		    	}

	    	}
	    }
    }




    public function mobile_banking_edit(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$account_id = $request->account_id;
    	$mobile = Mobile_banking_account::where('company_id', $company_id)->where('account_id',$account_id)->first();
    	if($mobile->account_type == 'bkash'){
    		$bkash = 'selected';
    		$nagad = '';
    		$rocket= '';
    	}elseif ($mobile->account_type == 'nagad') {
    		$bkash = '';
    		$nagad = 'selected';
    		$rocket = '';
    	}elseif ($mobile->account_type == 'rocket') {
    		$bkash = '';
    		$nagad = '';
    		$rocket= 'selected';
    	}
    	echo '<div class="form-group">
            <label for="account_type_edit" class="font-weight-bold">Account Type: <span class="text-danger" >*</span></label>
           		<select name="account_type" class="form-control text-capitalize" id="account_id">
	                <option value="">Account Type</option>
	                <option value="bkash"'. $bkash .'>Bkash</option>
                    <option value="nagad"'. $nagad .'>Nagad</option>
                    <option value="rocket"'. $rocket .'>Rocket</option>
                 </select>
            	<input type="hidden" name="account_id" value="'.$mobile->account_id.'" >
          </div>

          <div class="form-group">
            <label for="account_name_edit" class="font-weight-bold">Account Name:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$mobile->account_name.'" autocomplete="off" name="account_name" placeholder="Enter account name" id="account_name_edit" required="true" >
          </div> 

          <div class="form-group">
            <label for="account_no_edit" class="font-weight-bold">Account No:<span class="text-danger" >*</span></label>
            <input type="text" class="form-control" value="'.$mobile->account_no.'" autocomplete="off" name="account_no" placeholder="Enter account no" id="account_no_edit" required="true" >
          </div>

          <div class="form-group mt-3">
             <button type="submit" class="btn btn-sm btn-primary float-right" >Update</button>
          </div>';

    }


    public function mobile_banking_update(Request $request)
    {
    	$check = Validator::make($request->all(),[
            'account_type' => 'required',
            'account_no' => 'required',
            'account_name' => 'required',
        ]);
        if ($check->fails()) {
        	Toastr::warning('Fill up all required fields.');
            return back();
        }else{
        	$company_id = Auth::user()->company_id;
	    	$input = $request->all();
	    	$user_id = Auth::user()->emp_id;

        	$check = Mobile_banking_account::where('company_id', $company_id)->where('account_type', $input['account_type'])->where('account_no', $input['account_no'])->first();
        	if($check){
        		Toastr::warning('Oops!!! This account already created.','Fail');
            	return back();
        	}else {

		    	$data_m = array();
	            $data_m['account_type'] = $input['account_type'];
	            $data_m['account_no'] = $input['account_no'];
	            $data_m['account_name'] = $input['account_name'];
	            $data_m['user_id'] = $user_id;
	            $data_m['updated_at'] = Carbon::now();

		    	$result = Mobile_banking_account::where('company_id',$company_id)->where('account_id', $input['account_id'])->update($data_m);
		    	if ($result) {
		    		Toastr::success('Mobile Banking update successfully.','Success');
		    		return back();
		    	}else{
		    		Toastr::warning('Mobile Banking update fail.','Fail');
		    		return back();
		    	}
		    }
		}
    }


    public function mobile_banking_delete(Request $request){
    	$company_id = Auth::user()->company_id;
        $account_id = $request->account_id;
    	$other = Money_receipt_distribution_other::where('company_id', $company_id)->where(function($query) {
    		$query->where('distribution_type', 'bkash')
    			->orWhere('distribution_type', 'nagad')
                ->orWhere('distribution_type', 'rocket');
    	})->where('distribution_id', $account_id)->first();
    	$bank = Tada_payment_bank::where('company_id', $company_id)->where('account_id', $account_id)->first();
    	$mobile = Tada_payment_mobile::where('company_id', $company_id)->where('account_id', $account_id)->first();
        if ($other || $bank || $mobile) {
      		echo 0;
        }else{
            Mobile_banking_account::where('company_id',$company_id)->where('account_id',$account_id)->delete();
           	echo 1;
        }
    }


}
