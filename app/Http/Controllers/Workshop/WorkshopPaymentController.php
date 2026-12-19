<?php

namespace App\Http\Controllers\Workshop;

use Auth;
use Toastr;
use Carbon\Carbon;
use App\Model\Bank;
use App\Model\Supplier;
use Illuminate\Http\Request;
use App\Model\Workshop_payment;
use App\Model\Workshop_bill_master;
use App\Http\Controllers\Controller;
use App\Model\Workshop_payment_edit;
use App\Model\Workshop_payment_delete;
use App\Model\Workshop_payment_detail;
use App\Model\Workshop_payment_edit_detail;
use App\Model\Workshop_payment_delete_detail;
use App\Model\Archive_cash_requisition_master;

class WorkshopPaymentController extends Controller
{
    public function create()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['banks'] = Bank::orderBy('bank_name')->get();
      $data['requisitions'] = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->latest()->limit(500)->latest()->get();
      return view('workshop.workshop_payment', $data);
    }



      // workshop bill select
    public function bill_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $bill = Workshop_bill_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->whereNotNull('approved_by')->where('status','locked')->where('due_amount', '>', 0)->latest()->get();     
      $result = '';
      if (count($bill)> 0) {
        foreach ($bill as $key => $value) {
          $payment_id = Workshop_payment::where('company_id', $company_id)->whereNull('authorized_by')->select('payment_id')->pluck('payment_id')->toArray();
          $pending = Workshop_payment_detail::where('company_id', $company_id)->where('workshop_bill_no',$value->workshop_bill_no)->whereIn('payment_id',$payment_id)->sum('amount');
          $bad_debt = Workshop_payment_detail::where('company_id', $company_id)->where('workshop_bill_no',$value->workshop_bill_no)->whereIn('payment_id',$payment_id)->sum('bad_debt');
          $pending = $pending + $bad_debt;
          $due_amount = $value->due_amount - $pending;
          $id = "'$value->workshop_bill_no'";
          $result .= '<tr>
            <td>
              '.date('M d, Y', strtotime($value->invoice_date)).'
            </td>
            <td>
              <span class="bg-success p-1" onclick="bill_detailsf('.$id.')"  >'.$value->invoice_no.'</span>
              <input type="hidden" name="invoice_no[]" value="'.$value->invoice_no.'">
              <input type="hidden" name="workshop_bill_no[]" class="bill_no" value="'.$value->workshop_bill_no.'">
            </td>
            <td class="text-right"> 
              '.number_format($value->net_amount,2).'
            </td>
            <td class="text-right">
              '.number_format($value->paid_amount,2).'
            </td>
            
            <td class="text-right">
              '.number_format($pending,2).'
            </td>

            <td class="text-right"> 
              '.number_format($due_amount,2).'
              <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$value->workshop_bill_no.'">
            </td>
            
            <td style="width:130px;" >
              <input type="text" name="amount[]" value="0" class="form-control text-right payment payment'.$value->workshop_bill_no.'" onkeyup="amountf('.$id.')" readonly="true" autocomplete="off" onclick="this.select()" >
              <input type="hidden" name="" value="'.$value->workshop_bill_no.'" class="form-control w-50 payment_check "  >
            </td>

            <td style="width:130px;" >
              <input type="text" name="bad_debt[]" onkeyup="bad_debtf('.$id.')" value="0" class="form-control text-right bad_debt bad_debt'.$value->workshop_bill_no.'" readonly="true" autocomplete="off" onclick="this.select()" >
            </td>
            
            <td style="width:130px;" >
              <input type="text" name="remaining[]" value="'.number_format($due_amount,2).'" class="form-control text-right remaining remaining'.$value->workshop_bill_no.'" readonly="true" >
            </td>

            <td>
              <input type="checkbox"  value="'.$value->workshop_bill_no.'" class="check check'.$value->workshop_bill_no.'   "  name="check[]" onclick="bill_checkf('.$id.')" >
            </td>
          </tr>';
        }
       
        $result .= '<tr class="bg-secondary">
          <td colspan="6" class=" font-weight-bold text-right pr-1 align-middle"> Total </td>
          <td ><input type="text" name="total_paid" value="0" class="form-control total_paid_payment text-right" readonly="true" ></td>
          <td ><input type="text" name="total_bad_debt" value="0" class="form-control total_bad_debt text-right" readonly="true" ></td>
          <td ></td>
          <td ></td>
        </tr>';
        
      }else{
        $result .= '<tr><td class="text-center font-weight-bold" colspan="10" >Bill not found!!!</td></tr>
          <tr class="bg-secondary">
            <td colspan="6" class=" font-weight-bold text-right pr-1 align-middle"> Total </td>
            <td><input type="text" name="total_paid" value="0" class="form-control total_paid_payment text-right" readonly="true" ></td>
            <td><input type="text" name="total_bad_debt" value="0" class="form-control total_bad_debt text-right" readonly="true" ></td>
            <td></td>
            <td></td>
          </tr>';
      }
      return $result;
    }




    /// money receipt submit
    public function store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();        
        $totalm = Workshop_payment::where('date',date('Y-m'))->where('company_id',$company_id)->count();
        $totald = Workshop_payment_delete::where('date',date('Y-m'))->where('company_id',$company_id)->count();
        $total = ($totalm + $totald + 1);
        $leng = strlen($total);
        if ($leng == 1) {
          $payment_id = date('Ymd').'0'.$total;            
        }else{
          $payment_id = date('Ymd').''.$total;
        }    
        /// data insert master table
        $data_m = array();
        $data_m['payment_id'] = $payment_id;
        $data_m['company_id'] = $company_id;
        $data_m['supplier_id'] = $data['supplier_id'];
        $data_m['amount'] = str_replace(",","",$data['total_paid']);
        $data_m['payment_type'] = $data['payment_type'];
        $data_m['cheque_no'] = $data['cheque_no'];
        $data_m['bank_id'] = $data['bank_id'];
        $data_m['req_id'] = $data['req_id'];
        $data_m['receipt_no'] = $data['receipt_no'];
        $data_m['cheque_date'] = $data['cheque_date'];
        $data_m['purpose'] = $data['purpose'];
        $data_m['bad_debt'] = str_replace(",","",$data['total_bad_debt']);
        $data_m['user_id'] = $user_id;
        $data_m['date'] = date('Y-m');
        $data_m['payment_date'] = $data['payment_date'];
        $data_m['created_at'] = Carbon::now();
        $result_m = Workshop_payment::insert($data_m);        
       
        foreach ($data['amount'] as $key => $value) {
          if (str_replace(",","",$data['amount'][$key]) > 0) {
            $data_d = array();
            $data_d['payment_id'] = $payment_id;
            $data_d['company_id'] = $company_id;
            $data_d['supplier_id'] = $data['supplier_id'];
            $data_d['workshop_bill_no'] = $data['workshop_bill_no'][$key];
            $data_d['bad_debt'] = str_replace(",","",$data['bad_debt'][$key]);
            $data_d['amount'] = str_replace(",","",$data['amount'][$key]);
            $data_d['created_at'] = Carbon::now();
            $result_d = Workshop_payment_detail::insert($data_d);                  
          }
        }
        if ($result_m && $result_d) {          
          Toastr::success('Workshop payment saved successfully.','Success');
          return back();
        }else{
          Toastr::warning('Workshop payment saved fail.','Fail');
          return back();
        }
    }


    /// money receipt_select function
    public function receipt_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $receipt = Workshop_payment::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('status','open')->latest()->get();
      $result = '';
      if (count($receipt) > 0) {
        $result .= '<option value="">Select Payment No</option>';
        foreach ($receipt as $key => $value) {
          $result .= '<option value="'.$value->payment_id.'">'.$value->payment_id.'</option>';
        }
      }else{
        $result .='<option value="">Payment not found!</option>';
      }
      return $result;
    }


    /// receipt detail function
    public function receipt_detail(Request $request)
    {        
      $company_id = Auth::user()->company_id;
      $payment_id = $request->payment_id;
      $supplier_id = $request->supplier_id;
      $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->where('requisition_type','Individual')->latest()->limit(100)->latest()->get();
      $bill = Workshop_bill_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->whereNotNull('approved_by')->where('status','locked')->where('due_amount', '>', 0)->latest()->get();
      $payment = Workshop_payment::with('details')->where('company_id',$company_id)->where('supplier_id',$supplier_id)->where('payment_id',$payment_id)->first();
      $banks = Bank::orderBy('bank_name')->get();
      if ($payment->payment_type == 'bank') {
        $cash = '';
        $bank = 'selected';
        $bkash = '';
        $bank_section = '';
      }else if($payment->payment_type == 'bkash'){
        $cash = '';
        $bank = '';
        $bkash = 'selected';
        $bank_section = '';
      }else{
        $cash = 'selected';
        $bank = '';
        $bkash = '';
        $bank_section = 'd-none';
      }
      $result = '';
      if ($payment->status == 'locked') {         
        $result .= '
          <h5 class="bg-danger p-1 font-weight-bold text-white" >Oops!!! This payment is locked.</h5>
        ';
      }
      $result .= '<div class="row p-2">
        <div class="col-md-12 px-1">
          <div class="form-group">
            <label for="epurpose" class="font-weight-bold mb-0">Purpose:</label>                    
            <input type="text" value="'.$payment->purpose.'" name="purpose" id="epurpose" class="form-control"  autocomplete="off">                    
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="ereq_id" class="mb-0 font-weight-bold mb-0">Cash Requisition:</label>
            <select name="req_id" class="form-control" id="ereq_id" >
              <option value="">Select Requisition</option>';
              foreach($requisitions as $key => $value){
                $result .= '<option value="'. $value->req_id .'" ';
                if ($value->req_id == $payment->req_id) {
                  $result .= 'selected';
                }
                $result .= ' >'. $value->req_id .'</option>';
              }
            $result .= '</select>
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group ">
            <label for="ereceipt_no" class="font-weight-bold mb-0">Workshop Money Receipt No: </label>
            <input type="text" name="receipt_no" id="ereceipt_no" value="'.$payment->receipt_no.'" placeholder="Enter workshop money receipt no" class="form-control ereceipt_no" autocomplete="off" >
          </div> 
        </div>
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="epayment_date" class="font-weight-bold mb-0">Payment Date:</label>
              <input type="text" name="payment_date" id="epayment_date" value="'.$payment->payment_date.'" class="date form-control"  autocomplete="off">                    
          </div>
        </div>

        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="epaid_amount" class="font-weight-bold mb-0">Payment Amount:</label>
              <input type="text" name="paid_amount" id="epaid_amount" onkeyup="paid_amountf(value)" onclick="this.select()" class="form-control text-right pr-3" value="'.number_format($payment->amount,2).'" autocomplete="off">                    
          </div>
        </div>   
        
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="etotal_remaining" class="font-weight-bold mb-0">Remaining Amount:</label>
              <input type="text" name="etotal_remaining" id="etotal_remaining"  class="form-control text-right pr-3" value="0" autocomplete="off" readonly="true">                    
          </div>
        </div> 
      <div class="col-md-12 px-1">
        <table class="table table-hover table-striped">
          <thead class="bg-primary text-center">
            <th class="align-middle" >Date</th>
            <th class="align-middle" >Invoice No</th>
            <th class="align-middle" >Net Amount</th>                 
            <th class="align-middle" >Paid Amount</th>
            <th class="align-middle" >Auth.Pending</th>
            <th class="align-middle" >Due Amount</th>
            <th class="align-middle" style="width: 130px;" >Payment</th>
            <th class="align-middle" style="width: 130px;" >Deduct</th>
            <th class="align-middle" style="width: 130px;" >Remaining</th>
            <th class="align-middle" >Action</th>
          </thead>
          <tbody >';
            foreach ($bill as $key => $value) {
              $check = Workshop_payment_detail::where('company_id',$company_id)->where('supplier_id',$supplier_id)->where('payment_id',$payment_id)->where('workshop_bill_no',$value->workshop_bill_no)->first();
              $payment_ids = Workshop_payment::where('company_id', $company_id)->whereNull('authorized_by')->where('payment_id','!=', $payment_id)->select('payment_id')->pluck('payment_id')->toArray();
              $pending = Workshop_payment_detail::where('company_id', $company_id)->where('payment_id','!=',$payment_id)->where('workshop_bill_no',$value->workshop_bill_no)->whereIn('payment_id',$payment_ids)->sum('amount');
              $bad_debt = Workshop_payment_detail::where('company_id', $company_id)->where('payment_id','!=',$payment_id)->where('workshop_bill_no',$value->workshop_bill_no)->whereIn('payment_id',$payment_ids)->sum('bad_debt');
              if ($check) {
                $paid_amount = $value->amount;
                $deduct = $check->bad_debt;
                $paid = $check->amount;
                if ($deduct == NUll) {
                  $deduct = 0;
                }             
                $pending = $pending + $bad_debt;
                $due_amount = $value->due_amount - $pending;
                $checked = 'checked="true"';
                $readonly = '';
              }else{
                $paid_amount = 0;
                $deduct = 0;
                $pending = $pending + $bad_debt;;
                $due_amount = $value->due_amount - $pending;
                $paid = 0;
                $checked = '';
                $readonly = 'readonly="true"';
              }
              $id = "'$value->workshop_bill_no'";
              $result .= '<tr>
                <td>
                  '.date('M d, Y', strtotime($value->invoice_date)).'
                </td>
                <td>
                  <span class="bg-success p-1" onclick="bill_detailsf('.$id.')"  >'.$value->invoice_no.'</span>
                  <input type="hidden" name="invoice_no[]" value="'.$value->invoice_no.'">
                  <input type="hidden" name="workshop_bill_no[]" class="bill_no" value="'.$value->workshop_bill_no.'">
                </td>
                <td class="text-right"> 
                  '.number_format($value->net_amount,2).'
                </td>
                <td class="text-right">
                  '.number_format($paid_amount,2).'
                </td>
                
                <td class="text-right">
                  '.number_format($pending,2).'
                </td>

                <td class="text-right"> 
                  '.number_format($due_amount,2).'
                  <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$value->workshop_bill_no.'">
                </td>
                
                <td style="width:130px;" >
                  <input type="text" name="amount[]" value="'.number_format($paid,2).'" class="form-control text-right payment payment'.$value->workshop_bill_no.'" onkeyup="amountf('.$id.')" '.$readonly.' autocomplete="off" onclick="this.select()" >
                  <input type="hidden" name="" value="'.$value->workshop_bill_no.'" class="form-control w-50 payment_check "  >
                </td>

                <td style="width:130px;" >
                  <input type="text" name="bad_debt[]" onkeyup="bad_debtf('.$id.')" value="'.number_format($deduct,2).'" class="form-control text-right bad_debt bad_debt'.$value->workshop_bill_no.'" '.$readonly.' autocomplete="off" onclick="this.select()" >
                </td>
                
                <td style="width:130px;" >
                  <input type="text" name="remaining[]" value="'.number_format(($due_amount-$paid),2).'" class="form-control text-right remaining remaining'.$value->workshop_bill_no.'" readonly="true" >
                </td>

                <td>
                  <input type="checkbox"  value="'.$value->workshop_bill_no.'" class="check check'.$value->workshop_bill_no.'   "  name="check[]" onclick="bill_checkf('.$id.')"  '.$checked.' >
                </td>
              </tr>';
            }
            $result .= '<tr class="bg-secondary">
              <td colspan="6" class=" font-weight-bold text-right pr-1 align-middle"> Total </td>
              <td><input type="text" name="total_paid" value="'.number_format($payment->amount,2).'" class="form-control total_paid_payment text-right" readonly="true" ></td>
              <td><input type="text" name="total_bad_debt" value="'.number_format($payment->bad_debt,2).'" class="form-control total_bad_debt text-right" readonly="true" ></td>
              <td></td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="col-md-12 px-1">
        <div class="row p-2">
          <div class="col-md-2 px-1">
            <div class="form-group">
              <label for="epayment_type" class="font-weight-bold mb-0">Payment Type:</label>
              <select name="payment_type" onchange="payment_typef(value)" class="form-control payment_type" id="epayment_type" >
                <option value="">Select Payment Type</option>
                <option value="cash" '.$cash.' >Cash</option>
                <option value="bank" '.$bank.' >Bank</option>
                <option value="bkash" '.$bkash.' >Bkash</option>
              </select>
            </div>
          </div>

          <div class="col-md-3 px-1">
            <div class="form-group '.$bank_section.' ebank">
              <label for="ebank_id" class="font-weight-bold mb-0">Bank:</label>
              <select name="bank_id" class="form-control ebank_id " id="ebank_id" >
                  <option value="">Select bank</option>';
                  foreach($banks as $key=>$bank){
                    $result .= '<option value="'. $bank->bank_id .'" class="py-1 my-1" ';
                    if ($bank->bank_id == $payment->bank_id) {
                      $result .= 'selected';
                    }
                    $result .= '  >'. ucwords(strtolower($bank->bank_name)) .'</option>';
                  }
                $result .= '</select>
            </div>                    
          </div>

          <div class="col-md-4 px-1">
            <div class="form-group '.$bank_section.' ebank">
              <label for="echeque_no" class="font-weight-bold mb-0">Cheque/Deposite/Transaction No:</label>
              <input type="text" name="cheque_no" class="form-control" value="'.$payment->cheque_no.'" id="echeque_no" placeholder="Enter cheque/deposite/slip no/transection id">
            </div>                    
          </div>

          <div class="col-md-3 px-1">
            <div class="form-group '.$bank_section.' ebank">
              <label for="echeque_date" class="font-weight-bold mb-0">Cheque/Deposite/Transaction Date:</label>
              <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.$payment->cheque_date.'" >
            </div>                    
          </div>';
        if ($request->type == 'edit') {  
          $result .= '<div class="col-md-12 px-1 bg-secondary py-2 mb-2 text-right float-right">
            <button type="button" onclick="updatef()" class="btn update btn-primary">Update</button>
          </div>';
      }else{
        $result .= '<div class="col-md-12 px-1 bg-secondary py-2 mb-2 text-right float-right">
          <button type="button" onclick="receiptDeletef()" class="btn btn-danger">Delete</button>
        </div>';
      }
      $result .= '</div>
      </div>';        
      return $result;
    }



    /// receipt update function
    public function receipt_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all(); 
        $master = Workshop_payment::where('company_id', $company_id)->where('payment_id', $data['payment_id'])->where('supplier_id', $data['supplier_id'])->first();
        if ($master->status == 'open') {          
            $edit_id = Workshop_payment_edit::max('edit_id')+1;            
            $data_em = array();
            $data_em['edit_id'] = $edit_id;
            $data_em['payment_id'] = $master->payment_id;
            $data_em['company_id'] = $company_id;       
            $data_em['supplier_id'] = $master->supplier_id;     
            $data_em['amount'] = $master->amount;
            $data_em['payment_type'] = $master->payment_type;
            $data_em['cheque_no'] = $master->cheque_no;
            $data_em['bank_id'] = $master->bank_id;
            $data_em['receipt_no'] = $master->receipt_no;
            $data_em['req_id'] = $master->req_id;
            $data_em['cheque_date'] = $master->cheque_date;
            $data_em['purpose'] = $master->purpose;
            $data_em['bad_debt'] = $master->bad_debt;
            $data_em['user_id'] = $master->user_id;
            $data_em['edit_user'] = $user_id;
            $data_em['date'] = $master->date;
            $data_em['payment_date'] = $master->payment_date;
            $data_em['print'] = $master->print;
            $data_em['created_at'] = Carbon::now();
            $result_em = Workshop_payment_edit::insert($data_em);           

            $details = Workshop_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->get();
            foreach ($details as $key=>$value) {
              $data_ed = array();
              $data_ed['edit_id'] = $edit_id;
              $data_ed['payment_id'] = $value->payment_id;
              $data_ed['company_id'] = $company_id;
              $data_ed['supplier_id'] = $value->supplier_id;
              $data_ed['workshop_bill_no'] = $value->workshop_bill_no;
              $data_ed['bad_debt'] = $value->bad_debt;
              $data_ed['amount'] = $value->amount;
              $data_ed['created_at'] = Carbon::now();
              $result_ed = Workshop_payment_edit_detail::insert($data_ed);          
              
              Workshop_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->where('workshop_bill_no', $value->workshop_bill_no)->delete();
            }

            // update section
            foreach ($data['amount'] as $key => $value) {
              if (str_replace(",","",$data['amount'][$key]) > 0) {
                $data_d = array();
                $data_d['payment_id'] = $data['payment_id'];
                $data_d['company_id'] = $company_id;
                $data_d['supplier_id'] = $data['supplier_id'];
                $data_d['workshop_bill_no'] = $data['workshop_bill_no'][$key];
                $data_d['bad_debt'] = str_replace(",","",$data['bad_debt'][$key]);
                $data_d['amount'] = str_replace(",","",$data['amount'][$key]);
                $data_d['created_at'] = Carbon::now();
                $result_d = Workshop_payment_detail::insert($data_d);                  
              }
          }
     

            /// data insert master table
          $data_m = array();
          $data_m['amount'] = str_replace(",","",$data['total_paid']);
          $data_m['payment_type'] = $data['payment_type'];
          $data_m['cheque_no'] = $data['cheque_no'];
          $data_m['bank_id'] = $data['bank_id'];
          $data_m['receipt_no'] = $data['receipt_no'];
          $data_m['req_id'] = $data['req_id'];
          $data_m['cheque_date'] = $data['cheque_date'];
          $data_m['purpose'] = $data['purpose'];
          $data_m['bad_debt'] = str_replace(",","",$data['total_bad_debt']);
          $data_m['user_id'] = $user_id;
          $data_m['payment_date'] = $data['payment_date'];
          $data_m['checked_by'] = NULL;
          $data_m['authorized_by'] = NULL;
          $data_m['status'] = 'open';
          $data_m['updated_at'] = Carbon::now();
          $result_m = Workshop_payment::where('company_id', $company_id)->where('payment_id', $data['payment_id'])->where('supplier_id', $data['supplier_id'])->update($data_m);

            if ($result_d && $result_m) {              
              Toastr::success('Payment updated successfully','Success');
              return back();
            }else{
              Toastr::warning('Payment updated fail','Fail');
              return back();
            }
          
        }else{
          Toastr::warning('This payment is locked');
          return back();
        }
    }



    /// receipt delete function
    public function receipt_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();  
        $master = Workshop_payment::where('company_id', $company_id)->where('payment_id', $data['payment_id'])->where('supplier_id', $data['supplier_id'])->first();
        if ($master->status == 'open') {
            $created_at = Carbon::now()->toDateTimeString();  
            $data_em = array();
            $data_em['payment_id'] = $master->payment_id;
            $data_em['company_id'] = $company_id;       
            $data_em['supplier_id'] = $master->supplier_id;     
            $data_em['amount'] = $master->amount;
            $data_em['payment_type'] = $master->payment_type;
            $data_em['cheque_no'] = $master->cheque_no;
            $data_em['bank_id'] = $master->bank_id;
            $data_em['receipt_no'] = $master->receipt_no;
            $data_em['req_id'] = $master->req_id;
            $data_em['cheque_date'] = $master->cheque_date;
            $data_em['purpose'] = $master->purpose;
            $data_em['bad_debt'] = $master->bad_debt;
            $data_em['user_id'] = $master->user_id;
            $data_em['delete_user'] = $user_id;
            $data_em['date'] = $master->date;
            $data_em['checked_by'] = $master->checked_by;
            $data_em['authorized_by'] = $master->authorized_by;
            $data_em['payment_date'] = $master->payment_date;
            $data_em['print'] = $master->print;
            $data_em['created_at'] = $created_at;
            $result_em = Workshop_payment_delete::insert($data_em);          

            $details = Workshop_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->get();
            foreach ($details as $key=>$value) {
              $data_ed = array();
              $data_ed['payment_id'] = $value->payment_id;
              $data_ed['company_id'] = $company_id;
              $data_ed['supplier_id'] = $value->supplier_id;
              $data_ed['workshop_bill_no'] = $value->workshop_bill_no;
              $data_ed['bad_debt'] = $value->bad_debt;
              $data_ed['amount'] = $value->amount;
              $data_ed['created_at'] = $created_at;
              $result_ed = Workshop_payment_delete_detail::insert($data_ed);          

              Workshop_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->where('workshop_bill_no', $value->workshop_bill_no)->delete();
            }

            $result_m = Workshop_payment::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->delete();
            if ($result_m) {              
              Toastr::success('Payment deleted successfully','Success');
              return back();
            }else{
              Toastr::warning('Payment deleted fail','Fail');
              return back();
            }
          
        }else{
          Toastr::warning('This payment is locked');
          return back();
        }
    }



    /// bill details function
    public function bill_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $details = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $result = '';
      $result .= '<table class="table table-hover table-striped table-bordered col-md-12">
        <thead class="text-center">
          <th>SL#</th>
          <th>Product Details</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Total Price</th>
        </thead>
        <tbody>';
        foreach ($details as $key => $value) {
          $result .= '<tr>
            <td>'.++$key.'</td>
              <td>'; 
                $result .= '<p class="">';
                  if ( $value->product->sub_category->category->category_name == 'Inverter') {
                  $result .=  $value->product->sub_category->category->category_name;                          
                  }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                  }else{
                      $result .=  $value->product->sub_category->sub_cat_name;
                  }
                  $result .= '</p><p>';  

                  if( $value->product->name_type == 'Model'){
                        $result .= 'Model: '. $value->product->product_name;
                  }                          
                  elseif( $value->product->name_type == 'Size'){
                    $result .= 'Size: '. $value->product->product_name;
                  }                          
                  elseif( $value->product->name_type == 'Capacity'){
                    $result .= 'Capacity: '. $value->product->product_name;
                  }
                      
                  else{
                    $result .=  $value->product->product_name;
                  }

                  $result .= '</p>
                    <div  class="font-weight-normal">';
                  $result .= $value->product->description.'
                      </div>
              </td>
              <td class="text-center"> '.$value->qty.' </td>
              <td class="text-center"> '.number_format($value->purchase_price,2).' </td>
              <td class="text-center"> '.number_format($value->line_total,2).' </td>
            </tr>';
        }

        $result .= '<tr>
              <th colspan="4" class="text-right" >Total Amount</th>
              <th class="text-center">'.number_format($master->sub_total,2).'</th>
          </tr>
          <tr>
              <th colspan="4" class="text-right" >Discount</th>
              <th class="text-center">'.number_format($master->discount_amount,2).'</th>
          </tr>
          <tr>
              <th colspan="4" class="text-right" >Grand Amount</th>
              <th class="text-center">'.number_format($master->net_amount,2).'</th>
          </tr>
        </tbody>
      </table>';
      return $result;
    }


}
