<?php

namespace App\Http\Controllers\Apps;

use App\Model\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Car_schedule;
use App\Model\Overtime_payment;
use App\Model\Overtime_payment_bank;
use App\Model\Overtime_payment_detail;
use App\Model\Overtime_payment_mobile;
use App\Model\Bank_account;
use App\Model\Mobile_banking_account;
use App\Model\Overtime_payment_bank_edit;
use App\Model\Overtime_payment_edit;
use App\Model\Overtime_payment_mobile_edit;
use App\Model\Overtime_payment_detail_edit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;
use Toastr;

class DriverOverTimePayment extends Controller
{
    
    // payment page / index function
    public function index()
    {
        $company_id = Auth::user()->company_id;
        $data['drivers'] = Employee::where('company_id',$company_id)->whereIn('department_id',['1005','1009'])->where('status',1)->orderBy('first_name')->orderBy('last_name')->get();
        return view('apps.driver_overtime_payment',$data);
    }

    // over time schedule  function
    public function overtimeSchedule($driver_id)
    {
        $company_id = Auth::user()->company_id;
        $schedules = Car_schedule::where('company_id',$company_id)->where('driver_id',$driver_id)->whereNotNull('approve_by')->where('due_amount','>',0)->orderBy('start_time','desc')->get();
        $result = '';
        $total = 0;
        if (count($schedules)) {
            foreach ($schedules as $key => $schedule) {
                $id = "'$schedule->schedule_id'";
                $result .= '<tr>
                    <td class="py-1 align-middle" >'.++$key.'</td>
                    <td class="py-1 align-middle" >'.date('M d, Y', strtotime($schedule->schedule_date)).'</td>
                    <td class="py-1 align-middle" >'.$schedule->schedule_id.'</td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="overtime[]" value="'.$schedule->overtime.'" class="form-control overtime overtime'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="overtime_amount[]" value="'.number_format($schedule->due_amount,2).'" class="form-control overtime_amount overtime_amount'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="payment[]" value="0" class="form-control payment payment'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="checkbox" name="check[]" value="'.$schedule->schedule_id.'" class="form-control check check'.$schedule->schedule_id.'" onclick="checkSchedule('.$id.')" style="height: 20px;">
                        <input type="hidden" name="schedule_id[]" value="'.$schedule->schedule_id.'" class="form-control schedule_id schedule_id'.$schedule->schedule_id.'" >
                    </td>
                </tr>';
                $total += $schedule->due_amount;
            }
            $result .= '<tr>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" colspan="4" >Total</td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_overtime" value="'.number_format($total,2).'" class="form-control total_overtime text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_payment" value="0" class="form-control total_payment text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-center" ></td>
            </tr>';
        } else {
            $result .= '<tr>
                <td class="font-weight-bold text-center pr-2 py-1 align-middle" colspan="7" >Over Time Not Found!</td>
            </tr>
            <tr>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" colspan="4" >Total</td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_overtime" value="0" class="form-control total_overtime text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_payment" value="0" class="form-control total_payment text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-center" ></td>
            </tr>';
        }
        return $result;
    }

    // over time payment store function
    public function store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $data = $request->all();
        $total = Overtime_payment::withTrashed()->where(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'), date('Y-m'))->count()+1;
        $data['payment_id'] = date('ym').$total;
        $data['company_id'] = Auth::user()->company_id;
        $data['payment_date'] = date_format(date_create($request->payment_date), 'Y-m-d');
        $data['payment_amount'] = str_replace(',','',$request['payment_amount']);
        $data['user_id'] = Auth::user()->emp_id;
        $data['created_at'] = now();
        $status = Overtime_payment::create($data);
        if ($status) {
            foreach ($request['schedule_id'] as $key => $value) {
                if (str_replace(',','',$request['payment'][$key]) > 0) {
                    $schedule = Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$request['schedule_id'][$key])->first();
                    $due = ($schedule->due_amount - str_replace(",","",$request['payment'][$key]));
                    $paid = ($schedule->paid_amount + str_replace(",","",$request['payment'][$key])); 
                    $schedStore = array();                    
                    $schedStore['due_amount'] = number_format((float)$due, 2, '.', '');
                    $schedStore['paid_amount'] = number_format((float)$paid, 2, '.', '');

                    $store = array();
                    $store['payment_id'] = $data['payment_id'];
                    $store['company_id'] = Auth::user()->company_id;
                    $store['schedule_id'] = $request['schedule_id'][$key];
                    $store['overtime_amount'] = str_replace(",","",$request['payment'][$key]);
                    $store['created_at'] = now();                    
                    Overtime_payment_detail::create($store);

                    Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$request['schedule_id'][$key])->update($schedStore);
                }
            }
            switch ($request['payment_method']) {
                case 'bank':
                    $document = $request->file('document');
                    if($document){
                        $path = 'images/overtime_payment/';
                        $name = $data['payment_id'].rand(1,9).'.'.$document->getClientOriginalExtension();
                        $upload = $document->move($path,$name);  
                        if($upload){
                            $banks['document'] = $path.$name;
                        }else{
                            $banks['document'] = NULL; 
                        }
                    }
                    $banks['payment_id'] = $data['payment_id'];
                    $banks['company_id'] = Auth::user()->company_id;
                    $banks['transection_id'] = $request['bank_transection_id'];
                    $banks['account_id'] = $request['bank_id'];
                    Overtime_payment_bank::create($banks);
                    break;

                case 'bkash':
                case 'nagad':
                case 'rocket':
                    $document = $request->file('mobile_document');
                    if($document){
                        $path = 'images/overtime_payment/';
                        $name = $data['payment_id'].rand(1,9).'.'.$document->getClientOriginalExtension();
                        $upload = $document->move($path,$name);  
                        if($upload){
                            $mobiles['document'] = $path.$name;
                        }else{
                            $mobiles['document'] = NULL; 
                        }
                    }
                    $mobiles['payment_id'] = $data['payment_id'];
                    $mobiles['company_id'] = Auth::user()->company_id;
                    $mobiles['transection_id'] = $request['transection_id'];
                    $mobiles['account_id'] = $request['mobile_banking_id'];
                    $mobiles['receiver_mobile'] = $request['receiver_mobile'];
                    $mobiles['cash_out_charge'] = $request['cash_out_charge'];
                    $mobiles['transaction_fee'] = $request['transaction_fee'];
                    Overtime_payment_mobile::create($mobiles);
                    break;
                
                default:
                    # code...
                    break;
            }
            Toastr::success('Success', 'Payment Success');
            return back();
        }
        Toastr::warning('Fail!', 'Payment Fail');
        return back();
    }

    // driver payment select
    public function paymentSelect($driver_id)
    {
        $payments = Overtime_payment::where('company_id', Auth::user()->company_id)->where('driver_id',$driver_id)->whereNull('approve_by')->latest()->get();
        if (count($payments)) {
            $result = '<option value="" >Select payment id</option>';
            foreach($payments as $key => $payment){
                $result .= '<option value="'.$payment->payment_id.'" >'.$payment->payment_id.'</option>';
            }
        }else{
            $result = '<option value="" >Select payment id</option>';
        }
        return $result;
    }

    // payment details function
    public function paymentDetails($payment_id,$type)
    {
      $payment = Overtime_payment::with('bank_payment','mobile_payment','payment_detail')->where('company_id',Auth::user()->company_id)->where('payment_id',$payment_id)->first();
      // $ids = Employee::where('company_id',Auth::user()->company_id)->whereIn('department_id',['1005','1009'])->where('status',1)->orderBy('first_name')->orderBy('last_name')->get();
      $details = $payment->payment_detail->toArray();
      $ids =  array_column($details, 'schedule_id');
      $pnIds = Car_schedule::where('company_id',Auth::user()->company_id)->where('driver_id',$payment->driver_id)->whereNotNull('approve_by')->where('due_amount','>',0)->select('schedule_id')->pluck('schedule_id')->toArray();
      $scheduleIds = array_merge($ids,$pnIds);
      $schedules = Car_schedule::where('company_id',Auth::user()->company_id)->where('driver_id',$payment->driver_id)->whereNotNull('approve_by')->whereIn('schedule_id',$scheduleIds)->get();
      $bank_accounts = Bank_account::where('company_id', Auth::user()->company_id)->orderBy('bank_name')->orderBy('account_name')->orderBy('account_no')->where('status',1)->get();
      $mobile_accounts = Mobile_banking_account::where('company_id', Auth::user()->company_id)->where('account_type', $payment->payment_method)->orderBy('account_name')->orderBy('account_no')->get();
      $result ='<div class="col-xl-6 col-md-6 px-1 col-12 col-sm-6">
        <div class="form-group mb-1">
          <label for="enote" class="font-weight-bold mb-0">Note:</label>
          <input type="text" name="note" value="'.$payment->note.'" class="form-control enote" id="enote" placeholder="Note" autocomplete="off" >
          <input type="hidden" name="payment_id" value="'.$payment->payment_id.'" autocomplete="off" >
          <input type="hidden" name="driver_id" value="'.$payment->driver_id.'" autocomplete="off" >
        </div>
      </div>
  
      <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
        <div class="form-group mb-1 " >
          <label for="epayment_date" class="font-weight-bold mb-0">Payment Date: </label>
          <input type="text" name="payment_date" id="epayment_date" class="date epayment_date text-center form-control" value="'. date('d-m-Y', strtotime($payment->payment_date)).'">
        </div> 
      </div>
  
      <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
        <div class="form-group mb-1">
          <label for="epayment_amount" class="font-weight-bold mb-0">Payment Amount:</label>                
          <input type="text" name="payment_amount" id="epayment_amount" onkeyup="payment_amountf(value)" class="form-control text-right pr-2" value="'.$payment->payment_amount.'" autocomplete="off" onclick="this.select()" >                
        </div>
      </div>
      
      <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
        <div class="form-group mb-1">
          <label for="eremaining_amount" class="font-weight-bold mb-0">Remaining Amount:</label>                
          <input type="text" name="remaining_amount" id="eremaining_amount" class="form-control text-right pr-2" value="0" readonly="true" autocomplete="off" onclick="this.select()" >                
        </div>
      </div>
  
      <table class="table col-md-12">
        <thead class="bg-primary" >
          <th class="align-middle text-center" >SL</th>
          <th class="align-middle text-center" >Date</th>
          <th class="align-middle text-center" >Schedule ID</th>
          <th class="align-middle text-center" >Over Time</th>
          <th class="align-middle text-center" >Over Amount</th>
          <th class="align-middle text-center" >Payment</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>';
          $total = 0;
          $totaldue = 0;
            foreach ($schedules as $key => $schedule) {
                $sch = Overtime_payment_detail::where('company_id',Auth::user()->company_id)->where('schedule_id',$schedule->schedule_id)->where('payment_id',$payment->payment_id)->first();
                if ($sch) {
                    $due_amount = $sch->overtime_amount + $schedule->due_amount;
                    $payment_amount = $sch->overtime_amount;
                    $check = 'checked="true"';
                    $total += $sch->overtime_amount;
                }else{
                    $due_amount = $schedule->due_amount;
                    $payment_amount = 0;
                    $check = '';
                }
                $totaldue +=  $due_amount;
                $id = "'$schedule->schedule_id'";
                $result .= '<tr>
                    <td class="py-1 align-middle" >'.++$key.'</td>
                    <td class="py-1 align-middle" >'.date('M d, Y', strtotime($schedule->schedule_date)).'</td>
                    <td class="py-1 align-middle" >'.$schedule->schedule_id.'</td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="overtime[]" value="'.$schedule->overtime.'" class="form-control overtime overtime'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="overtime_amount[]" value="'.number_format($due_amount,2).'" class="form-control overtime_amount overtime_amount'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="text" name="payment[]" value="'.number_format($payment_amount,2).'" class="form-control payment payment'.$schedule->schedule_id.' text-right" readonly="true" >
                    </td>
                    <td class="py-1 align-middle" >
                        <input type="checkbox" name="check[]" value="'.$schedule->schedule_id.'" class="form-control check check'.$schedule->schedule_id.'" onclick="checkSchedule('.$id.')" '.$check.' style="height: 20px;">
                        <input type="hidden" name="schedule_id[]" value="'.$schedule->schedule_id.'" class="form-control schedule_id schedule_id'.$schedule->schedule_id.'" >
                    </td>
                </tr>';
            }
            $result .= '<tr>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" colspan="4" >Total</td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_overtime" value="'.number_format($totaldue,2).'" class="form-control total_overtime text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-right pr-2 py-1 align-middle" >
                    <input type="text" name="total_payment" value="'.number_format($total,2).'" class="form-control total_payment text-right" readonly="true" >
                </td>
                <td class="font-weight-bold text-center" ></td>
            </tr>
          </tbody>
      </table>
  
      <div class="col-xl-3 col-md-3 px-1 col-12 col-sm-6">
        <div class="form-group mb-1">
          <label for="epayment_method" class="font-weight-bold mb-0">Payment Method:</label>
          <select name="payment_method" onchange="paymentf(value)" id="epayment_method" class="form-control">
            <option value="">Select Payment Method</option>                      
            <option value="bank" '; 
            if ($payment->payment_method == 'bank' ) {
              $result .= 'selected="true"';
              $payType = 'bank';
            }
            $result .=' >Bank</option>
            <option value="bkash" '; 
            if ($payment->payment_method == 'bkash' ) {
              $result .= 'selected="true"';
              $payType = 'mobile';
            }
            $result .=' >Bkash</option>
            <option value="cash" '; 
            if ($payment->payment_method == 'cash' ) {
              $result .= 'selected="true"';
              $payType = 'cash';
            }
            $result .=' >Cash</option>
            <option value="nagad" '; 
            if ($payment->payment_method == 'nagad' ) {
              $result .= 'selected="true"';
              $payType = 'mobile';
            }
            $result .=' >Nagad</option>
            <option value="rocket" '; 
            if ($payment->payment_method == 'rocket' ) {
              $result .= 'selected="true"';
              $payType = 'mobile';
            }
            $result .=' >Rocket</option>                      
          </select>
        </div>
      </div>';
      if ($payType == 'mobile') {        
        $result .= '<div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec ">
          <div class="form-group mb-1">
            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
              <option value="">Select bank account</option>
            </select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec">
          <div class="form-group mb-1">
            <label for="ebank_transection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="bank_transection_id" class="form-control" id="ebank_transection_id" placeholder="Enter transection id/no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec">
          <div class="form-group mb-1">
            <label for="edocument" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
          </div>
        </div>

        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
              <option value="">Select account</option>';
              foreach ($mobile_accounts as $key => $account) {
                $result .= ' <option value="'. $account->account_id .'" ';
                if ($account->account_id == $payment->mobile_payment->account_id) {
                  $result .= 'selected="true"';
                }
                $result .= ' >'. $account->account_name .'; '. $account->account_no .'</option>';
              }
            $result .= '</select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
            <input type="text" name="receiver_mobile" class="form-control" value="'.$payment->mobile_payment->receiver_mobile.'" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="transection_id" class="form-control" value="'.$payment->mobile_payment->transection_id.'" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_document" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash Out Charge:</label>
            <input type="number" name="cash_out_charge" class="form-control" value="'.$payment->mobile_payment->cash_out_charge.'" id="ecash_out_charge" min="0" placeholder="Cash out charge" >
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 emobile_section">
          <div class="form-group mb-1">
            <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction Fee:</label>
            <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" value="'.$payment->mobile_payment->transaction_fee.'" min="0" placeholder="Transaction fee" >
          </div>
        </div>';
      }else if($payType == 'bank'){
        $result .= '<div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 ebank_sec ">
          <div class="form-group mb-1">
            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >';
              foreach ($bank_accounts as $key => $bank) {
                $result .= ' <option value="'. $bank->bank_id .'" ';
                if ($payment->bank_payment->account_id == $bank->bank_id) {
                  $result .= 'selected="true"';
                }
                $result .= ' >'. $bank->bank_name .'; '. $bank->account_name .'; '. $bank->account_no .'</option>';
              }
            $result .= '</select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 ebank_sec">
          <div class="form-group mb-1">
            <label for="ebank_transection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="bank_transection_id" class="form-control" value="'.$payment->bank_payment->transection_id.'" id="ebank_transection_id" placeholder="Enter transection id/no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 ebank_sec">
          <div class="form-group mb-1">
            <label for="edocument" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
          </div>
        </div>

        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
              <option value="">Select account</option>
            </select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
            <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_document" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash Out Charge:</label>
            <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0" placeholder="Cash out charge" >
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction Fee:</label>
            <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0" placeholder="Transaction fee" >
          </div>
        </div>';
      }else{
        $result .= '<div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec ">
          <div class="form-group mb-1">
            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
              <option value="">Select bank account</option>
            </select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec">
          <div class="form-group mb-1">
            <label for="ebank_transection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="bank_transection_id" class="form-control" id="ebank_transection_id" placeholder="Enter transection id/no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none ebank_sec">
          <div class="form-group mb-1">
            <label for="edocument" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
          </div>
        </div>

        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
              <option value="">Select account</option>
            </select>
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
            <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
            <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="emobile_document" class="font-weight-bold mb-0">Transection Document:</label>
            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash Out Charge:</label>
            <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0" placeholder="Cash out charge" >
          </div>
        </div>
    
        <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none emobile_section">
          <div class="form-group mb-1">
            <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction Fee:</label>
            <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0" placeholder="Transaction fee" >
          </div>
        </div>';
      } 
      if ($type == 'edit') {
        $result .= '<div class="col-md-12 px-1 text-right mt-2 bg-secondary py-2">
          <button type="button" onclick="updatef()" class="btn submit_btn btn-primary">Payment Update</button>
        </div> ';
      }else{
        $result .= '<div class="col-md-12 px-1 text-right mt-2 bg-secondary py-2">
          <button type="button" onclick="payDeletef()" class="btn submit_btn btn-danger">Payment Delete</button>
        </div> ';
      }
      
      return $result;
    }

    // update function
    public function update(Request $request)
    {
      $company_id = Auth::user()->company_id;

      $payment = Overtime_payment::with('bank_payment','mobile_payment','payment_detail')->where('company_id',$company_id)->where('payment_id',$request->payment_id)->whereNull('approve_by')->first();
      if ($payment) {
        $storee = [];
        $storee['edit_id'] = Overtime_payment_edit::max('edit_id')+1;
        $storee['payment_id'] = $payment->payment_id;
        $storee['company_id'] = $payment->company_id;
        $storee['driver_id'] = $payment->driver_id;
        $storee['payment_date'] = $payment->payment_date;
        $storee['payment_amount'] = $payment->payment_amount;
        $storee['note'] = $payment->note;
        $storee['payment_method'] = $payment->payment_method;
        $storee['user_id'] = $payment->user_id;
        $storee['created_at'] = $payment->created_at;
        $storee['updated_at'] = now();
        Overtime_payment_edit::insert($storee);

        // old payment history add in edit
        foreach ($payment->payment_detail as $key => $paSchdule) {
          $schedule = Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$paSchdule->schedule_id)->first();
          $ol_due = $schedule->due_amount + $paSchdule->overtime_amount;
          $ol_paid = $schedule->paid_amount - $paSchdule->overtime_amount;
          $schedStoree = array();
          $schedStoree['due_amount'] = number_format((float)$ol_due, 2, '.', '');
          $schedStoree['paid_amount'] = number_format((float)$ol_paid, 2, '.', '');

          $storese = array();
          $storese['edit_id'] = $storee['edit_id'];
          $storese['payment_id'] = $payment->payment_id;
          $storese['company_id'] = $payment->company_id;
          $storese['schedule_id'] = $paSchdule->schedule_id;
          $storese['overtime_amount'] = $paSchdule->overtime_amount;
          $storese['created_at'] = $paSchdule->created_at;
          $storese['updated_at'] = now();
          Overtime_payment_detail_edit::create($storese);  

          Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$paSchdule->schedule_id)->update($schedStoree);                  
        }
        Overtime_payment_detail::where('company_id',$payment->company_id)->where('payment_id',$payment->payment_id)->forceDelete();

        switch ($payment->payment_method) {
          case 'bank':
              $bankse['edit_id'] = $storee['edit_id'];
              $bankse['payment_id'] = $payment->bank_payment->payment_id;
              $bankse['company_id'] = $payment->bank_payment->company_id;
              $bankse['document'] = $payment->bank_payment->document;
              $bankse['transection_id'] = $payment->bank_payment->transection_id;
              $bankse['account_id'] = $payment->bank_payment->account_id;
              $bankse['account_id'] = $payment->bank_payment->account_id;
              $bankse['created_at'] = $payment->bank_payment->created_at;
              $bankse['updated_at'] = now();
              Overtime_payment_bank_edit::create($bankse);
              Overtime_payment_bank::where('company_id',$payment->company_id)->where('payment_id',$payment->payment_id)->delete();
            break;

          case 'bkash':
          case 'nagad':
          case 'rocket':
              $mobilese['edit_id'] = $storee['edit_id'];
              $mobilese['payment_id'] = $payment->mobile_payment->payment_id;
              $mobilese['company_id'] = $payment->mobile_payment->company_id;
              $mobilese['transection_id'] = $payment->mobile_payment->transection_id;
              $mobilese['account_id'] = $payment->mobile_payment->account_id;
              $mobilese['receiver_mobile'] = $payment->mobile_payment->receiver_mobile;
              $mobilese['cash_out_charge'] = $payment->mobile_payment->cash_out_charge;
              $mobilese['transaction_fee'] = $payment->mobile_payment->transaction_fee;
              $mobilese['created_at'] = $payment->mobile_payment->created_at;
              $mobilese['updated_at'] = now();
              Overtime_payment_mobile_edit::create($mobilese);
              Overtime_payment_mobile::where('company_id',$payment->company_id)->where('payment_id',$payment->payment_id)->delete();
            break;
          
          default:
              # code...
            break;
        }      

        // / update section start
        $data = $request->all();
        $update = array();
        $update['company_id'] = Auth::user()->company_id;
        $update['payment_date'] = date_format(date_create($request->payment_date), 'Y-m-d');
        $update['payment_amount'] = str_replace(',','',$request['payment_amount']);
        $update['user_id'] = Auth::user()->emp_id;
        $update['updated_at'] = now();
        $status = Overtime_payment::where('payment_id',$data['payment_id'])->update($update);      
        if ($status) {
          foreach ($request['schedule_id'] as $keyn => $value) {
            if (str_replace(",","",$request['payment'][$keyn]) > 0) {
              $schedule = Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$request['schedule_id'][$keyn])->first();

                $due = ($schedule->due_amount - str_replace(",","",$request['payment'][$keyn]));
                $paid = ($schedule->paid_amount + str_replace(",","",$request['payment'][$keyn])); 
                $schedStore = array();                    
                $schedStore['due_amount'] = number_format((float)$due, 2, '.', '');
                $schedStore['paid_amount'] = number_format((float)$paid, 2, '.', '');

                $store = array();
              $store['payment_id'] = $data['payment_id'];
              $store['company_id'] = Auth::user()->company_id;
              $store['schedule_id'] = $request['schedule_id'][$keyn];
              $store['overtime_amount'] = str_replace(",","",$request['payment'][$keyn]);
              $store['created_at'] = now();
              Overtime_payment_detail::create($store);

              Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$request['schedule_id'][$keyn])->update($schedStore);              
            }
          }
          switch ($request['payment_method']) {
              case 'bank':
                  $document = $request->file('document');
                  if($document){
                      $path = 'images/overtime_payment/';
                      $name = $data['payment_id'].rand(1,9).'.'.$document->getClientOriginalExtension();
                      $upload = $document->move($path,$name);  
                      if($upload){
                          $banks['document'] = $path.$name;
                      }else{
                          $banks['document'] = NULL; 
                      }
                  }
                  $banks['payment_id'] = $data['payment_id'];
                  $banks['company_id'] = Auth::user()->company_id;
                  $banks['transection_id'] = $request['bank_transection_id'];
                  $banks['account_id'] = $request['bank_id'];
                  Overtime_payment_bank::create($banks);
                  break;

              case 'bkash':
              case 'nagad':
              case 'rocket':
                  $document = $request->file('mobile_document');
                  if($document){
                      $path = 'images/overtime_payment/';
                      $name = $data['payment_id'].rand(1,9).'.'.$document->getClientOriginalExtension();
                      $upload = $document->move($path,$name);  
                      if($upload){
                          $mobiles['document'] = $path.$name;
                      }else{
                          $mobiles['document'] = NULL; 
                      }
                  }
                  $mobiles['payment_id'] = $data['payment_id'];
                  $mobiles['company_id'] = Auth::user()->company_id;
                  $mobiles['transection_id'] = $request['transection_id'];
                  $mobiles['account_id'] = $request['mobile_banking_id'];
                  $mobiles['receiver_mobile'] = $request['receiver_mobile'];
                  $mobiles['cash_out_charge'] = $request['cash_out_charge'];
                  $mobiles['transaction_fee'] = $request['transaction_fee'];
                  Overtime_payment_mobile::create($mobiles);
                  break;
              
              default:
                  # code...
                  break;
          }
          Toastr::success('Success', 'Payment Update Success');
          return back();
        }
        Toastr::warning('Fail!', 'Payment Update Fail');
        return back();
      }
      Toastr::warning('Fail!', 'Payment already checked.');
      return back();
    }

    // payment delte form function
    public function destroy (Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment = Overtime_payment::where('company_id',$company_id)->where('payment_id',$request->payment_id)->whereNull('approve_by')->first();
      if ($payment) {
        $check = Overtime_payment::where('company_id',$company_id)->where('payment_id',$request->payment_id)->whereNull('approve_by')->delete();
        if ($check) {
          $details = Overtime_payment_detail::where('company_id',$company_id)->where('payment_id',$request->payment_id)->get();
          foreach ($details as $key => $paSchdule) {
            $schedule = Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$paSchdule->schedule_id)->first();

            $due = $schedule->due_amount + $paSchdule->overtime_amount;
            $paid = $schedule->paid_amount - $paSchdule->overtime_amount;
            $schedStoree = array();
            $schedStoree['due_amount'] = number_format((float)$due, 2, '.', '');
            $schedStoree['paid_amount'] = number_format((float)$paid, 2, '.', '');
            Car_schedule::where('company_id',Auth::user()->company_id)->where('schedule_id',$paSchdule->schedule_id)->update($schedStoree);

            Overtime_payment_detail::where('company_id',$company_id)->where('payment_id',$request->payment_id)->where('schedule_id',$paSchdule->schedule_id)->delete();         
          }
          Overtime_payment_bank::where('company_id',$company_id)->where('payment_id',$request->payment_id)->delete();
          Overtime_payment_mobile::where('company_id',$company_id)->where('payment_id',$request->payment_id)->delete();
          Overtime_payment::withTrashed()->where('company_id',$company_id)->where('payment_id',$request->payment_id)->update(['deleted_by'=>Auth::user()->emp_id]);
          Toastr::success('Success', 'Payment Delete Success');
          return back();
        }else{
          Toastr::warning('Fail!', 'Payment delete fail');
          return back();
        }
      }else{
        Toastr::warning('Fail!', 'Payment already checked');
        return back();
      }
    }
}
