<?php

namespace App\Http\Controllers\Apps;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\Cash_req_purpose;
use App\Model\Car_fuel_balance;
use App\Model\Car_fuel_payment;
use App\Model\Car_fuel_payment_mobile;
use App\Model\Car_fuel_payment_bank;
use App\Model\Bank_account;
use App\Model\Mobile_banking_account;
use App\Model\Car_fuel_edit;
use App\Model\Car_fuel_payment_bank_edit;
use App\Model\Car_fuel_payment_edit;
use App\Model\Car_fuel_payment_mobile_edit;

use DB;
use Auth;
use Toastr;
use Carbon\Carbon;

class CarFuelPaymentController extends Controller
{
    
    // 
    public function index()
    {
        $company_id  = Auth::user()->company_id;
        $data['employees'] = Employee::where('company_id', $company_id)->whereIn('department_id',['1005','1009'])->where('status',1)->orderBy('first_name')->orderBy('last_name')->get();
        $data['purposes'] = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type', 'car_expenses')->where('status',1)->orderBy('name')->get();
        return view('apps.car_fuel_payment', $data);
    }

    // car fuel balance
    public function fuel_balance(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $balance = Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
        if ($balance) {
            return $balance->current_balance;
        }else{
            return 0;
        }
    }


    // store function
    public function store(Request $input)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $total = Car_fuel_payment::withTrashed()->where('company_id', $company_id)->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), date('Y-m'))->count()+1;
        if (strlen($total) == 1) {
            $payment_id = date('Ymd').'0'.$total;
        }else{
            $payment_id = date('Ymd').$total;
        }
        $payment_amount = str_replace(',', '', $input['payment_amount']);
        $store = array();
        $store['company_id'] = $company_id;
        $store['payment_id'] = $payment_id;
        $store['emp_id'] = $input['emp_id'];
        $store['note'] = $input['note'];
        $store['purpose_type_id'] = $input['purpose_type_id'];
        $store['payment_type'] = $input['payment_method'];
        $store['payment_date'] = date_format(date_create($input['payment_date']), 'Y-m-d');
        $store['total_amount'] = $payment_amount;
        $store['cashout_charge'] = $input['cash_out_charge'];           
        $store['transaction_fee'] = $input['transaction_fee'];
        $store['user_id'] = $user_id;
        $store['created_at'] = Carbon::now();
        $result = Car_fuel_payment::insert($store);
        if ($result) {
            $balance = Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $input['emp_id'])->update(['total_amount' => DB::raw('total_amount + '.$payment_amount),'current_balance' => DB::raw('current_balance + '.$payment_amount)]);
            if (!$balance) {
                $fuelblance = array();
                $fuelblance['company_id'] = $company_id;
                $fuelblance['emp_id'] = $input['emp_id'];
                $fuelblance['total_amount'] = $payment_amount;
                $fuelblance['current_balance'] = $payment_amount;
                $fuelblance['created_at'] = Carbon::now();
                Car_fuel_balance::insert($fuelblance);
            }                
            if (isset($input['mobile_document']) || isset($input['document'])) {
                if($input['payment_method'] == 'bank'){
                    $image = $input->file('document');
                }else{
                   $image = $input->file('mobile_document'); 
                }
                $ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $payment_id.'_'.time().'.'.$ext;
                $upload_path = "images/car_fuel_payment/";
                $image_url = $upload_path.$image_full_name;
                $success = $image->move($upload_path,$image_full_name);
                if ($success) {
                    $document = $image_url;
                }else{
                    $document = NULL;
                }
            }else{
                $document = NULL;
            }
            if ($input['payment_method'] == 'bkash' || $input['payment_method'] == 'nagad' || $input['payment_method'] == 'rocket') {
                $storem = array();
                $storem['company_id'] = $company_id;                    
                $storem['payment_id'] = $payment_id;                    
                $storem['transection_id'] = $input['transection_id'];                    
                $storem['account_id'] = $input['mobile_banking_id'];                    
                $storem['receiver_mobile'] = $input['receiver_mobile'];                    
                $storem['image'] = $document;                    
                $storem['created_at'] = Carbon::now();                    
                $resultm = Car_fuel_payment_mobile::insert($storem);                    
            }elseif($input['payment_method'] == 'bank'){
                $storeb = array();
                $storeb['company_id'] = $company_id;                    
                $storeb['payment_id'] = $payment_id;                    
                $storeb['transaction_id'] = $input['bank_transection_id'];                    
                $storeb['account_id'] = $input['bank_id'];                    
                $storeb['image'] = $document;                    
                $storeb['created_at'] = Carbon::now();                    
                $resultb = Car_fuel_payment_bank::insert($storeb);  
            }
            Toastr::success('Car fuel payment has been saved successfully!', 'Success');
            return back();
        }else{
            Toastr::warning('Car fuel payment saved fail!', 'Fail');
            return back();
        }        
    }

    // fuel payment select
    public function payment_select(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $payments = Car_fuel_payment::where('company_id', $company_id)->where('emp_id', $emp_id)->whereNull('approve_by')->latest()->get();
        $result = '';
        if (count($payments)) {
            $result .= '<option value="">Select payment id</option>';
            foreach ($payments as $key => $value) {
                $result .= '<option value="'.$value->payment_id.'">'.$value->payment_id.'</option>';
            }
        }else{
            $result .= '<option value="">Payment not found!</option>';
        }
        return $result;
    }

    // payment details function
    public function payment_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $payment_id = $request->payment_id;
        $employees = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('last_name')->get();
        $purposes = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type', 'car_expenses')->where('status',1)->orderBy('name')->get();
        $payment = Car_fuel_payment::with('mobile_payment','bank_payment')->where('company_id', $company_id)->where('emp_id', $emp_id)->where('payment_id', $payment_id)->first();
        $balance = Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
        $result = '';
        if ($payment->payment_type == 'bank') {
            $bank = "";
            $mobile = 'd-none';
            $bank_accounts = Bank_account::where('company_id', $company_id)->orderBy('bank_name')->orderBy('account_name')->orderBy('account_no')->where('status',1)->get();
        }elseif($payment->payment_type == 'cash'){
            $bank = 'd-none';
            $mobile = 'd-none';
        }else{
            $bank = 'd-none';
            $mobile = "";
            $mobile_accounts = Mobile_banking_account::where('company_id', $company_id)->where('account_type', $payment->payment_type)->orderBy('account_name')->orderBy('account_no')->get();
        }
        if ($balance->current_balance < 0) {
            $current_balance = $balance->current_balance + $payment->total_amount;
        }else{
            $current_balance = $balance->current_balance - $payment->total_amount;
        }

        $result .= '<div class="col-xl-4 col-md-6 px-1 col-12 col-sm-6">
            <div class="form-group mb-1">
              <label for="eemp_id" class="font-weight-bold mb-0">Employee: </label>
              <select name="emp_id" id="eemp_id" class="form-control" id="eemp_id" required="true" >
                <option value="">Select employee</option>';                  
                    foreach($employees as $key_emp =>$employee){
                        $result .= '<option value="'. $employee->emp_id .'" ';
                            if ($payment->emp_id == $employee->emp_id) {
                                $result .= 'selected';
                            }
                        $result .= ' >'. ucwords(strtolower($employee->first_name)) .' '. ucwords(strtolower($employee->last_name)) .'</option>'; 
                    }                
              $result .= '</select>
            </div>
          </div>

          <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
            <div class="form-group mb-1 " >
              <label for="efuel_balance" class="font-weight-bold mb-0">Current Balance: </label>
              <input type="text" name="fuel_balance" id="efuel_balance" class="efuel_balance form-control text-right" value="'.number_format($current_balance,2).'" readonly="true" >
              <input type="hidden" name="payment_id" value="'.$payment->payment_id.'" readonly="true" >
            </div> 
          </div>

          <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
            <div class="form-group mb-1 " >
              <label for="epayment_date" class="font-weight-bold mb-0">Payment Date: </label>
              <input type="text" name="payment_date" id="epayment_date" class="date epayment_date form-control" value="'. date('d-m-Y', strtotime($payment->payment_date)).'">
            </div> 
          </div>

          <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
            <div class="form-group mb-1 " >
              <label for="epurpose_type_id" class="font-weight-bold mb-0">Payment Purpose: </label>
              <select name="purpose_type_id" id="epurpose_type_id" class="form-control epurpose_type_id">
                <option value="">Select payment purpose</option>';
                foreach($purposes as $keyp=>$data){
                  $result .= '<option value="'. $data->purpose_type_id .'" ';
                    if ($payment->purpose_type_id == $data->purpose_type_id) {
                        $result .= 'selected';
                    }
                  $result .= ' >'. ucwords(strtolower($data->name)) .'</option>';
                }
              $result .= '</select>
            </div> 
          </div>

          <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
            <div class="form-group mb-1">
              <label for="epayment_amount" class="font-weight-bold mb-0">Payment Amount:</label>                
              <input type="text" name="payment_amount" id="epayment_amount" onkeyup="payment_amountf(value)" class="form-control text-right pr-2" value="'.number_format($payment->total_amount).'" autocomplete="off">                
            </div>
          </div>

          <div class="col-xl-12 col-md-6 px-1 col-12 col-sm-9">
            <div class="form-group mb-1">
              <label for="enote" class="font-weight-bold mb-0">Note:</label>
              <input type="text" name="note" class="form-control enote" id="enote" placeholder="Note" autocomplete="off" value="'.$payment->note.'" >
            </div>
          </div>

          <div class="col-xl-3 col-md-3 px-1 col-12 col-sm-6">
            <div class="form-group mb-1">
              <label for="epayment_method" class="font-weight-bold mb-0">Payment Method:</label>
              <select name="payment_method" onchange="paymentf(value)" id="epayment_method" class="form-control">
                <option value="">Select Payment Method</option>                      
                <option value="bank" ';
                    if ($payment->payment_type == 'bank') {
                        $result .= 'selected';
                    }
                $result .= ' >Bank</option>
                <option value="bkash" ';
                    if ($payment->payment_type == 'bkash') {
                        $result .= 'selected';
                    }
                $result .= ' >Bkash</option>
                <option value="cash" ';
                    if ($payment->payment_type == 'cash') {
                        $result .= 'selected';
                    }
                $result .= ' >Cash</option>
                <option value="nagad" ';
                    if ($payment->payment_type == 'nagad') {
                        $result .= 'selected';
                    }
                $result .= ' >Nagad</option>
                <option value="rocket" ';
                    if ($payment->payment_type == 'rocket') {
                        $result .= 'selected';
                    }
                $result .= ' >Rocket</option>                      
              </select>
            </div>
          </div>

            <!-- bank section -->
          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$bank.' ebank_sec ">
            <div class="form-group mb-1">
              <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
              <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
                <option value="">Select bank account</option>';
                if ($payment->payment_type == 'bank') {
                    foreach ($bank_accounts as $key => $banka) {
                      $result .= ' <option value="'. $banka->bank_id .'" ';
                        if ($banka->bank_id == $payment->bank_payment->account_id) {
                            $result .= 'selected';
                        }
                      $result .= ' >'. $banka->bank_name .'; '. $banka->account_name .'; '. $banka->account_no .'</option>';
                    }
                }
              $result .= '</select>
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$bank.' ebank_sec">
            <div class="form-group mb-1">
              <label for="ebank_transection_id" class="font-weight-bold mb-0">Transection ID:</label>
              <input type="text" name="bank_transection_id" class="form-control" id="ebank_transection_id" placeholder="Enter transection id/no" autocomplete="off" ';
              if($payment->payment_type == 'bank'){
                $result .= 'value="'.$payment->bank_payment->transaction_id.'"';
              }
              $result .= ' >
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$bank.' ebank_sec">
            <div class="form-group mb-1">
              <label for="edocument" class="font-weight-bold mb-0">Transection Document:</label>
              <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
            </div>
          </div>
              <!-- bank section end -->

              <!-- mobile payment section -->
          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
              <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
                <option value="">Select account</option>';
                if ($mobile == '') {
                    foreach ($mobile_accounts as $key => $account) {
                      $result .= ' <option value="'. $account->account_id .'" ';
                        if ($account->account_id == $payment->mobile_payment->account_id) {
                            $result .= 'selected';
                        }
                      $result .= ' >'. $account->account_name .'; '. $account->account_no .'</option>';
                    }
                }
              $result .= '</select>
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
              <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off" ';
              if ($mobile == '') {
                    $result .= 'value="'.$payment->mobile_payment->receiver_mobile.'"';
              }
              $result .= ' >
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
              <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off" ';
              if ($mobile == '') {
                    $result .= 'value="'.$payment->mobile_payment->transection_id.'"';
              }
              $result .= '>
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="emobile_document" class="font-weight-bold mb-0">Transection Document:</label>
              <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash Out Charge:</label>
              <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0" placeholder="Cash out charge" value="'.$payment->cashout_charge.'" >
            </div>
          </div>

          <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 '.$mobile.' emobile_section">
            <div class="form-group mb-1">
              <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction Fee:</label>
              <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0" placeholder="Transaction fee" value="'.$payment->transaction_fee.'" >
            </div>
          </div>
              <!-- mobile payment section end -->

          <div class="col-md-12 px-1 text-right mt-2 bg-secondary py-2">';
            if (isset($request->delete)) {
                $result .= '<button type="button" onclick="deletePayf()" class="btn deleteBtn btn-danger">Payment Delete</button>';
            }else{
                $result .= '<button type="button" onclick="updatef()" class="btn submit_btn btn-primary">Payment Update</button>';
            }
          $result .= '</div>';
        return $result;
    }


    // car fuel expreses update function
    public function update(Request $input)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $payment = Car_fuel_payment::with('mobile_payment','bank_payment')->where('company_id', $company_id)->whereNull('approve_by')->where('payment_id', $input['payment_id'])->first();
        if ($payment) {
            $total = Car_fuel_payment_edit::where('company_id', $company_id)->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), date('Y-m'))->count()+1;
            if (strlen($total) == 1) {
                $edit_id = date('Ymd').'0'.$total;
            }else{
                $edit_id = date('Ymd').$total;
            }
            // edit data store
            $storee = array();
            $storee['company_id'] = $company_id;
            $storee['edit_id'] = $edit_id;
            $storee['payment_id'] = $payment->payment_id;
            $storee['emp_id'] = $payment->emp_id;
            $storee['note'] = $payment->note;
            $storee['purpose_type_id'] = $payment->purpose_type_id;
            $storee['payment_type'] = $payment->payment_type;
            $storee['payment_date'] = $payment->payment_date;
            $storee['total_amount'] = $payment->total_amount;
            $storee['cashout_charge'] = $payment->cashout_charge;           
            $storee['transaction_fee'] = $payment->transaction_fee;
            $storee['user_id'] = $payment->user_id;
            $storee['approve_by'] = $payment->approve_by;
            $storee['approve_time'] = $payment->approve_time;
            $storee['created_at'] = Carbon::now();
            $resulte = Car_fuel_payment_edit::insert($storee);
            if ($resulte) {
                Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $payment->emp_id)->update(['total_amount' => DB::raw('total_amount - '.$payment->total_amount), 'current_balance' => DB::raw('current_balance - '.$payment->total_amount)]);
                if ($payment->payment_type == 'bkash' || $payment->payment_type == 'nagad' || $payment->payment_type == 'rocket') {
                    $storeme = array();
                    $storeme['company_id'] = $company_id;                    
                    $storeme['edit_id'] = $edit_id;                    
                    $storeme['payment_id'] = $payment->payment_id;                    
                    $storeme['transection_id'] = $payment->mobile_payment->transection_id;                    
                    $storeme['account_id'] = $payment->mobile_payment->account_id;                    
                    $storeme['receiver_mobile'] = $payment->mobile_payment->receiver_mobile;                    
                    $storeme['image'] = $payment->mobile_payment->image;                    
                    $storeme['created_at'] = Carbon::now();                    
                    $resultme = Car_fuel_payment_mobile_edit::insert($storeme);   
                    Car_fuel_payment_mobile::where('company_id', $company_id)->where('payment_id', $input['payment_id'])->forceDelete();                 
                }elseif($payment->payment_type == 'bank'){
                    $storebe = array();
                    $storebe['company_id'] = $company_id;                    
                    $storebe['edit_id'] = $edit_id;                    
                    $storebe['payment_id'] = $payment->payment_id;                    
                    $storebe['transaction_id'] = $payment->bank_payment->transaction_id;                        
                    $storebe['account_id'] = $payment->bank_payment->account_id;                    
                    $storebe['image'] = $payment->bank_payment->image;                    
                    $storebe['created_at'] = Carbon::now();                    
                    $resultbe = Car_fuel_payment_bank_edit::insert($storebe);  
                    Car_fuel_payment_bank::where('company_id', $company_id)->where('payment_id', $input['payment_id'])->forceDelete();
                }

                // data update section
                $payment_amount = str_replace(',', '', $input['payment_amount']);
                $update = array();
                $update['emp_id'] = $input['emp_id'];
                $update['note'] = $input['note'];
                $update['purpose_type_id'] = $input['purpose_type_id'];
                $update['payment_type'] = $input['payment_method'];
                $update['payment_date'] = date_format(date_create($input['payment_date']), 'Y-m-d');
                $update['total_amount'] = $payment_amount;
                $update['cashout_charge'] = $input['cash_out_charge'];           
                $update['transaction_fee'] = $input['transaction_fee'];
                $update['user_id'] = $user_id;
                $update['approve_by'] = NULL;
                $update['approve_time'] = NULL;
                $update['updated_at'] = Carbon::now();
                $result = Car_fuel_payment::where('company_id', $company_id)->where('payment_id', $input['payment_id'])->update($update);
                if ($result) {
                    $balance = Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $input['emp_id'])->update(['total_amount' => DB::raw('total_amount + '.$payment_amount),'current_balance' => DB::raw('current_balance + '.$payment_amount)]);
                                  
                    if (isset($input['mobile_document']) || isset($input['document'])) {
                        if($input['payment_method'] == 'bank'){
                            $image = $input->file('document');
                        }else{
                           $image = $input->file('mobile_document'); 
                        }
                        $ext = strtolower($image->getClientOriginalExtension());
                        $image_full_name = $input['payment_id'].'_'.time().'.'.$ext;
                        $upload_path = "images/car_fuel_payment/";
                        $image_url = $upload_path.$image_full_name;
                        $success = $image->move($upload_path,$image_full_name);
                        if ($success) {
                            $document = $image_url;
                        }else{
                            $document = NULL;
                        }
                    }else{
                        $document = NULL;
                    }
                    if ($input['payment_method'] == 'bkash' || $input['payment_method'] == 'nagad' || $input['payment_method'] == 'rocket') {
                        $storem = array();
                        $storem['company_id'] = $company_id;                    
                        $storem['payment_id'] = $input['payment_id'];                    
                        $storem['transection_id'] = $input['transection_id'];                    
                        $storem['account_id'] = $input['mobile_banking_id'];                    
                        $storem['receiver_mobile'] = $input['receiver_mobile'];
                        $storem['created_at'] = Carbon::now();   
                        if (isset($document)) {
                            $storem['image'] = $document;
                        }                 
                        $resultm = Car_fuel_payment_mobile::insert($storem);                    
                    }elseif($input['payment_method'] == 'bank'){
                        $storeb = array();
                        $storeb['company_id'] = $company_id;                    
                        $storeb['payment_id'] = $input['payment_id'];                    
                        $storeb['transaction_id'] = $input['bank_transection_id'];                    
                        $storeb['account_id'] = $input['bank_id']; 
                        $storeb['created_at'] = Carbon::now();      
                        if (isset($document)) {
                            $storeb['image'] = $document; 
                        }              
                        $resultb = Car_fuel_payment_bank::insert($storeb);  
                    }
                    Toastr::success('Car fuel payment has been updated successfully!', 'Success');
                    return back();
                }else{
                    Toastr::warning('Car fuel payment updated fail!', 'Fail');
                    return back();
                } 
            }else{
                Toastr::warning('Car fuel payment updated fail!', 'Fail');
                return back();
            }
        }else{
            Toastr::warning('Car fuel payment updated fail! Payment is already approved.', 'Fail');
            return back();
        }
        
    }

        // car fule payment delete function
    public function destroy(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $payment = Car_fuel_payment::where('company_id', $company_id)->where('payment_id',$payment_id)->first();
        $result = Car_fuel_payment::where('company_id', $company_id)->whereNull('approve_by')->where('payment_id',$payment_id)->delete();        
        if ($result) {
            Car_fuel_balance::where('company_id', $company_id)->where('emp_id', $payment->emp_id)->update(['total_amount' => DB::raw('total_amount - '.$payment->total_amount), 'current_balance' => DB::raw('current_balance - '.$payment->total_amount)]);
            Car_fuel_payment_mobile::where('company_id', $company_id)->where('payment_id',$payment_id)->delete();
            Car_fuel_payment_bank::where('company_id', $company_id)->where('payment_id',$payment_id)->delete();
            
            Toastr::success('Car fuel payment deleted success.', 'Success');
            return back();
        }else{
            Toastr::warning('Car fuel payment deleted fail! Payment is already approved.', 'Fail');
            return back();
        }
    }



}
