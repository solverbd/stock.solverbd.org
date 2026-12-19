<?php

namespace App\Http\Controllers\supplier;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Archive_cash_requisition_master;
use App\Model\Bank;
use App\Model\Supplier;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Supplier_payment;
use App\Model\Supplier_payment_detail;
use App\Model\Supplier_payment_delete;
use App\Model\Supplier_payment_delete_detail;
use App\Model\Supplier_payment_edit;
use App\Model\Supplier_payment_edit_detail;
use Carbon\Carbon;
use Auth;
use Toastr;
class SupplierPaymentController extends Controller
{
    public function create()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['requisitions'] = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->latest()->get();
      $data['banks'] = Bank::orderBy('bank_name')->get();
      return view('supplier.supplier_payment', $data);
    }

    public function bill_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $bill = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->whereNotNull('checked_user')->where('due_amount', '>', 0)->where(function ($query) {
          $query->where('purchase_type', 'local')
          ->orWhere('purchase_type', 'foreign');
        })->latest()->get();     
      $result = '';
      if (count($bill)> 0) {
        foreach ($bill as $key => $value) {
          $payment_ids = Supplier_payment::where('company_id',$company_id)->where('supplier_id',$supplier_id)->whereNull('checked_by')->select('payment_id')->pluck('payment_id')->toArray();
          $pending = Supplier_payment_detail::where('company_id',$company_id)->whereIn('payment_id',$payment_ids)->where('lot_no',$value->lot_no)->sum('amount');
          $deduct = Supplier_payment_detail::where('company_id',$company_id)->whereIn('payment_id',$payment_ids)->where('lot_no',$value->lot_no)->sum('deduct');
          $auth_pending = $pending + $deduct;
          $id = "'$value->lot_no'";
          $result .= '<tr>
            <td>
              <span class="bg-success p-1" onclick="purchaseDetailsf('.$id.')" >'.$value->lot_no.'</span>
              <input type="hidden" name="lot_no[]" class="lot_no" value="'.$value->lot_no.'">
            </td>
            <td> 
              '.number_format($value->net_amount,2).'
            </td>
            <td>
              '.number_format($value->paid_amount,2).'
            </td>
            <td>
              '.number_format($auth_pending,2).'
            </td>
            <td> 
              '.number_format($value->due_amount-$auth_pending,2).'
              <input type="hidden" name="due_amount[]" value="'.($value->due_amount - $auth_pending).'" class="due_amount'.$value->lot_no.'">
            </td>
            <td style="width:130px;" >
              <input type="text" name="amount[]" onkeyup="amountf('.$id.')" value="0" class="form-control text-right remark remark'.$value->lot_no.'" onclick="this.select()" readonly="true" >
            </td>
            <td style="width:130px;" >
              <input type="text" name="deduct[]" onkeyup="deductf('.$id.')" value="0"  onclick="this.select()" class="form-control text-right  deduct deduct'.$value->lot_no.'" readonly="true" >
            </td>
            <td style="width:130px;" >
              <input type="text" name="remaining[]" value="'.number_format($value->due_amount-$auth_pending).'"  onclick="this.select()" class="form-control text-right  remaining  remaining'.$value->lot_no.'" readonly="true" >
            </td>
            <td>
              <input type="checkbox"  value="'.$value->lot_no.'" class="check check'.$value->lot_no.'" ';
              if ($value->due_amount-$auth_pending > 0) {
                $result .= 'onclick="bill_checkf(value)"';
              }else{
                $result .= 'disabled';
              }
              $result .= ' name="check[]"  >
            </td>            
          </tr>';
        }
      }else{
        $result .= '<tr><td colspan="11" class="text-center font-weight-bold" >This factory have no bill!!!</td><tr>';
      }
      $result .= '<tr class="bg-secondary">
        <td colspan="5" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
        <td class="p-1" ><input type="text" name="total_payment" value="0" class="form-control text-right total_payment" readonly="true" ></td>
        <td class="p-1" ><input type="text" name="total_deduct" value="0" class="form-control text-right total_deduct" readonly="true" ></td>
        <td class="p-1" ></td>
      </tr>';
      return $result;
    }




    /// money receipt submit
    public function receipt_submit(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all();      
      $totalm = Supplier_payment::where('date',date('Y-m'))->where('company_id',$company_id)->count();
      $totald = Supplier_payment_delete::where('date',date('Y-m'))->where('company_id',$company_id)->count();
      $total = ($totalm + $totald + 1);
      if (strlen($total) == 1) {
        $payment_id = 'SM-'.date('Ymd').'0'.$total;            
      }else{
        $payment_id = 'SM-'.date('Ymd').$total;
      }
      /// data insert master table 
      $data_m = array();
      $data_m['payment_id'] = $payment_id;
      $data_m['receipt_no'] = $data['receipt_no'];
      $data_m['company_id'] = $company_id;
      $data_m['supplier_id'] = $data['supplier_id'];
      $data_m['amount'] = str_replace(',','',$data['total_payment']);
      $data_m['payment_type'] = $data['payment_type'];
      $data_m['cheque_no'] = $data['cheque_no'];
      $data_m['bank_id'] = $data['bank_id'];
      $data_m['cheque_date'] = date_format(date_create($data['cheque_date']),"Y-m-d");
      $data_m['purpose'] = $data['purpose'];
      $data_m['req_id'] = $data['req_id'];
      $data_m['deduct'] = str_replace(',','',$data['total_deduct']);
      $data_m['user_id'] = $user_id;      
      $data_m['date'] = date('Y-m');
      $data_m['receipt_date'] = date_format(date_create($data['receipt_date']),"Y-m-d");
      $data_m['created_at'] = Carbon::now();
      $result_m = Supplier_payment::insert($data_m);

      foreach ($data['amount'] as $key => $value) {
        if (str_replace(',','',$data['amount'][$key]) > 0) {
          $data_d = array();
          $data_d['payment_id'] = $payment_id;
          $data_d['receipt_no'] = $data['receipt_no'];
          $data_d['company_id'] = $company_id;
          $data_d['supplier_id'] = $data['supplier_id'];
          $data_d['lot_no'] = $data['lot_no'][$key];
          $data_d['deduct'] = str_replace(',','',$data['deduct'][$key]);
          $data_d['amount'] = str_replace(',','',$data['amount'][$key]);
          $data_d['created_at'] = Carbon::now();
          $result_d = Supplier_payment_detail::insert($data_d);                 
        }
      }       
      if ($result_m && $result_d) {          
        Toastr::success('Supplier money receipt has been save successfully.','Success');
        return back();
      }else{
        Toastr::warning('Supplier money receipt has been save fail.','Fail');
        return back();
      }
    }


    /// money receipt_select function
    public function receipt_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $result = '';
      $receipt = Supplier_payment::where('company_id', $company_id)->where('supplier_id', $supplier_id)->whereNull('checked_by')->latest()->get();
      if (count($receipt) > 0) {
        $result .= '<option value="">Select Payment no</option>';
        foreach ($receipt as $key => $value) {
          $result .= '<option value="'.$value->payment_id.'">'.$value->payment_id.'</option>';
        }
      }else{
        $result .= '<option value="">Payment not found!</option>';
      }
      return $result;
    }


    /// receipt detail function
    public function receipt_detail(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $request->payment_id;
      $supplier_id = $request->supplier_id;        
      $bill = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->whereNotNull('checked_user')->where('due_amount', '>', 0)->where(function ($query) {
        $query->where('purchase_type', 'local')
        ->orWhere('purchase_type', 'foreign');
      })->latest()->get(); 
      $master = Supplier_payment::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('payment_id', $payment_id)->first();
      $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->where('requisition_type','Individual')->latest()->get();
      $banks = Bank::orderBy('bank_name')->get();
      $result = '<div class="col-md-4 px-1">
          <div class="form-group ">
            <label for="ereceipt_no" class="font-weight-bold mb-0">Supplier Money Receipt No: </label>
            <input type="text" name="receipt_no" id="ereceipt_no" value="'.$master->receipt_no.'" class="form-control" readonly="true">
          </div>
        </div>
        <div class="col-md-4 px-1">
          <div class="form-group ">
            <label for="ereceipt_date" class="font-weight-bold mb-0">Money Receipt Date: </label>
            <input type="text" name="receipt_date" id="ereceipt_date" class="form-control date" value="'.date('d-m-Y',strtotime($master->receipt_date)).'">
          </div> 
        </div> 
        <div class="col-md-4 px-1 ">
          <div class="form-group">
            <label for="ereq_id" class="mb-0 font-weight-bold">Cash Requisition:</label>
            <select name="req_id" class="form-control" id="ereq_id" >
              <option value="">Select Requisition</option>';
              foreach($requisitions as $key => $value){
                $result .= '<option value="'. $value->req_id .'" ';
                if ($value->req_id == $master->req_id) {
                  $result .= 'selected';
                }
                $result .= ' >'. $value->req_id .'</option>';
              }
            $result .= '</select>
          </div>
        </div>
        <div class="col-md-6 px-1 ">
          <div class="form-group">
            <label for="epurpose" class="font-weight-bold mb-0">Purpose:</label>
            <input type="text" name="purpose" id="epurpose" class="form-control" value="'.$master->purpose.'" placeholder="Enter payment purpose" autocomplete="off">
          </div>          
        </div>        
        <div class="col-md-3 px-1 ">
          <div class="form-group">
            <label for="epaid_amount" class="mb-0 font-weight-bold">Paid Amount:</label>
            <input type="text" name="paid_amount" id="epaid_amount" onkeyup="paid_amountf(value)" value="'.number_format($master->amount).'" class="form-control text-right" placeholder="Enter paid amount" autocomplete="off">
          </div>
        </div>
        <div class="col-md-3 px-1 ">
          <div class="form-group">
            <label for="etotal_remaining" class="mb-0 font-weight-bold">Remaining Amount:</label>
            <input type="text" name="remaining" id="etotal_remaining" class="form-control text-right etotal_remaining" readonly="true" value="0" autocomplete="off">
          </div>
        </div>

        <div class="col-md-12 px-1">
          <table class="table table-hover table-striped">
            <thead class="bg-primary text-center">
              <th>Lot No</th>
              <th>Bill Amount</th>
              <th>Paid Amount</th>
              <th>Auth. Pending</th>
              <th>Due Amount</th>
              <th style="width: 130px;" >Payment</th>
              <th style="width: 130px;" >Deduct</th>
              <th style="width: 130px;" >Remaining</th>
              <th class="px-0">Action</th>
            </thead>
            <tbody>';
              foreach ($bill as $key => $value) {
                $payment_ids = Supplier_payment::where('company_id',$company_id)->where('supplier_id',$supplier_id)->whereNull('checked_by')->select('payment_id')->pluck('payment_id')->toArray();
                $pending = Supplier_payment_detail::where('company_id',$company_id)->whereIn('payment_id',$payment_ids)->where('payment_id','!=',$master->payment_id)->where('lot_no',$value->lot_no)->sum('amount');
                $deduct = Supplier_payment_detail::where('company_id',$company_id)->whereIn('payment_id',$payment_ids)->where('payment_id','!=',$master->payment_id)->where('lot_no',$value->lot_no)->sum('deduct');
                $payment =  Supplier_payment_detail::where('company_id',$company_id)->where('payment_id',$master->payment_id)->where('lot_no',$value->lot_no)->first();
                $auth_pending = $pending + $deduct;
                $id = "'$value->lot_no'";
                if ($payment) {
                  $amount = number_format($payment->amount);
                  $deduct = number_format($payment->deduct);
                  $checked = 'checked="true"';
                  $readonly = '';
                }else{
                  $amount = 0;
                  $deduct = 0;
                  $checked = '';
                  $readonly = 'readonly="true"';
                }
                $remaining = ($value->due_amount - ($auth_pending + str_replace(',','',$amount)));
                $result .= '<tr>
                  <td>
                    <span class="bg-success p-1"  onclick="purchaseDetailsf('.$id.')" >'.$value->lot_no.'</span>
                    <input type="hidden" name="lot_no[]" class="lot_no" value="'.$value->lot_no.'">
                  </td>
                  <td> 
                    '.number_format($value->net_amount,2).'
                  </td>
                  <td>
                    '.number_format($value->paid_amount,2).'
                  </td>
                  <td>
                    '.number_format($auth_pending,2).'
                  </td>
                  <td> 
                    '.number_format($value->due_amount-$auth_pending,2).'
                    <input type="hidden" name="due_amount[]" value="'.($value->due_amount - $auth_pending).'" class="due_amount'.$value->lot_no.'">
                  </td>
                  <td style="width:130px;" >
                    <input type="text" name="amount[]" onkeyup="amountf('.$id.')" value="'.$amount.'" class="form-control text-right remark remark'.$value->lot_no.'" onclick="this.select()" '.$readonly.' >
                  </td>
                  <td style="width:130px;" >
                    <input type="text" name="deduct[]" onkeyup="deductf('.$id.')" value="'.$deduct.'"  onclick="this.select()" class="form-control text-right  deduct deduct'.$value->lot_no.'" '.$readonly.' >
                  </td>
                  <td style="width:130px;" >
                    <input type="text" name="remaining[]" value="'.$remaining.'"  onclick="this.select()" class="form-control text-right  remaining  remaining'.$value->lot_no.'" readonly="true" >
                  </td>
                  <td>
                    <input type="checkbox"  value="'.$value->lot_no.'" class="check check'.$value->lot_no.'" ';
                    if ($value->due_amount-$auth_pending > 0) {
                      $result .= 'onclick="bill_checkf(value)"';
                    }else{
                      $result .= 'disabled';
                    }
                    $result .= ' '.$checked.' name="check[]"  >
                  </td>
                </tr>';
              }
              $result .= '<tr class="bg-secondary">
                <td colspan="5" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
                <td class="p-1" ><input type="text" name="total_payment" value="'.number_format($master->amount).'" class="form-control text-right total_payment" readonly="true" ></td>
                <td class="p-1" ><input type="text" name="total_deduct" value="'.number_format($master->deduct).'" class="form-control text-right total_deduct" readonly="true" ></td>
                <td class="p-1" ></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-2 px-1">
              <div class="form-group">
                <label for="epayment_type" class="font-weight-bold mb-0" >Payment Type:</label>
                <select name="payment_type" class="form-control" id="epayment_type" onchange="payment_typef(value)">
                  <option value="">Select payment type</option>
                  <option value="cash" ';
                  if ($master->payment_type == 'cash') {
                    $result .= 'selected';
                    $display = 'd-none';
                  }
                  $result .= ' >Cash</option>
                  <option value="bank" ';
                  if ($master->payment_type == 'bank') {
                    $result .= 'selected';
                    $display = '';
                  }
                  $result .= ' >Bank</option>
                </select>
              </div>
            </div>            
            <div class="col-md-4 px-1">
              <div class="'.$display.' bank_area">
                <label for="ebank_id" class="font-weight-bold mb-0" >Bank:</label>
                <select name="bank_id" class="form-control ebank_id " id="ebank_id" >
                  <option value="">Select bank</option>';
                  foreach($banks as $key=>$bank){
                    $result .= '<option value="'. $bank->bank_id .'" class="py-1 my-1" ';
                    if ($bank->bank_id == $master->bank_id) {
                      $result .= 'selected';
                    }
                    $result .= '  >'. ucwords(strtolower($bank->bank_name)) .'</option>';
                  }
                $result .= '</select>
              </div> 
            </div>
            <div class="col-md-2 px-1">
              <div class="'.$display.' bank_area">
                <label for="echeque_date" class="font-weight-bold mb-0" >Cheque Date:</label>
                <input type="text" name="cheque_date" value="'.$master->cheque_date.'" class="form-control date echeque_date "  id="echeque_date" >
              </div> 
            </div>
            <div class="col-md-4 px-1">
              <div class="'.$display.' bank_area">
                <label for="echeque_no" class="font-weight-bold mb-0" >Cheque No:</label>
                <input type="text" name="cheque_no" value="'.$master->cheque_no.'" class="form-control echeque_no" id="echeque_no" placeholder="Enter cheque/deposite slip no">
              </div>
            </div>            
            <div class="col-md-12 text-right bg-secondary px-1 py-2 text-right">';
              if ($request->type == 'edit') {
                $result .= '<button type="button" onclick="updatef()" class="btn btn-primary">Update</button>';
              }else{
                $result .= '<button type="button" onclick="mydeletef()" class="btn btn-danger">Delete</button>';
              }              
            $result .= '</div>
          </div>
        </div>';
      return $result;           
    }



    /// receipt update function
    public function receipt_update(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all();        
      $payment_id = $data['payment_id'];
      $master = Supplier_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->first();
      if ($master->checked_by == NUll || $master->checked_by == '') {      
        $edit_id = Supplier_payment_edit::max('edit_id')+1;
        $data_em = array();
        $data_em['receipt_no'] = $master->receipt_no;
        $data_em['payment_id'] = $master->payment_id;
        $data_em['company_id'] = $company_id;
        $data_em['edit_id'] = $edit_id;
        $data_em['amount'] = $master->amount;
        $data_em['supplier_id'] = $master->supplier_id;
        $data_em['payment_type'] = $master->payment_type;
        $data_em['cheque_no'] = $master->cheque_no;
        $data_em['bank_id'] = $master->bank_id;
        $data_em['receipt_date'] = $master->receipt_date;
        $data_em['req_id'] = $master->req_id;
        $data_em['cheque_date'] = $master->cheque_date;
        $data_em['purpose'] = $master->purpose;
        $data_em['deduct'] = $master->deduct;
        $data_em['purpose'] = $master->purpose;
        $data_em['user_id'] = $master->user_id;
        $data_em['date'] = $master->date;
        $data_em['edit_user'] = $user_id;
        $data_em['created_at'] = Carbon::now();
        $result_em = Supplier_payment_edit::insert($data_em);

        $details = Supplier_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['payment_id'] = $value->payment_id;
          $data_ed['receipt_no'] = $value->receipt_no;
          $data_ed['edit_id'] = $edit_id;
          $data_ed['company_id'] = $company_id;
          $data_ed['supplier_id'] = $value->supplier_id;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['deduct'] = $value->deduct;
          $data_ed['amount'] = $value->amount;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Supplier_payment_edit_detail::insert($data_ed); 
        }

        // update section
        $updatem = array();
        $updatem['amount'] =str_replace(',','', $data['total_payment']);
        $updatem['supplier_id'] = $data['supplier_id'];
        $updatem['payment_type'] = $data['payment_type'];
        $updatem['cheque_no'] = $data['cheque_no'];
        $updatem['cheque_date'] = date_format(date_create($data['cheque_date']),"Y-m-d");
        $updatem['bank_id'] = $data['bank_id'];
        $updatem['req_id'] = $data['req_id'];
        $updatem['purpose'] = $data['purpose'];
        $updatem['user_id'] = $user_id;
        $updatem['receipt_date'] = date_format(date_create($data['receipt_date']),"Y-m-d");
        $updatem['deduct'] = str_replace(',','',$data['total_deduct']);
        $updatem['updated_at'] = Carbon::now();
        $result_m = Supplier_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->update($updatem);
        
        Supplier_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->delete();
        foreach ($data['amount'] as $key => $value) {
          if (str_replace(',','',$data['amount'][$key]) > 0) {
            $data_d = array();
            $data_d['payment_id'] = $payment_id;
            $data_d['receipt_no'] = $data['receipt_no'];
            $data_d['company_id'] = $company_id;
            $data_d['supplier_id'] = $data['supplier_id'];
            $data_d['lot_no'] = $data['lot_no'][$key];
            $data_d['deduct'] = str_replace(',','',$data['deduct'][$key]);
            $data_d['lot_no'] = $data['lot_no'][$key];
            $data_d['amount'] = str_replace(',','',$data['amount'][$key]);              
            $data_d['created_at'] = Carbon::now();              
            $result_d = Supplier_payment_detail::insert($data_d);                
          }
        }
        if ($result_d && $result_m) {          
          Toastr::success('Supplier Money receipt updated successfully','Updated');
          return back();
        }else{
          Toastr::warning('Supplier Money receipt updated fail','Fail');
          return back();
        }
      }else{
        Toastr::warning('This receipt already checked');
        return back();
      }
    }


    /// receipt delete function
    public function receipt_delete(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all();        
      $payment_id = $data['payment_id'];
      $master = Supplier_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->first();
      if ($master->checked_by == NUll || $master->checked_by == '') {                   
        $data_em = array();
        $data_em['receipt_no'] = $master->receipt_no;
        $data_em['payment_id'] = $master->payment_id;
        $data_em['company_id'] = $company_id;
        $data_em['amount'] = $master->amount;
        $data_em['supplier_id'] = $master->supplier_id;
        $data_em['payment_type'] = $master->payment_type;
        $data_em['cheque_no'] = $master->cheque_no;
        $data_em['bank_id'] = $master->bank_id;
        $data_em['req_id'] = $master->req_id;
        $data_em['cheque_date'] = $master->cheque_date;
        $data_em['purpose'] = $master->purpose;
        $data_em['deduct'] = $master->deduct;
        $data_em['purpose'] = $master->purpose;
        $data_em['user_id'] = $master->user_id;
        $data_em['delete_user'] = $user_id;
        $data_em['date'] = $master->date;
        $data_em['receipt_date'] = $master->receipt_date;
        $data_em['created_at'] = Carbon::now();
        $result_em = Supplier_payment_delete::insert($data_em);
        $details = Supplier_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['payment_id'] = $value->payment_id;
          $data_ed['receipt_no'] = $value->receipt_no;
          $data_ed['company_id'] = $company_id;
          $data_ed['supplier_id'] = $value->supplier_id;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['deduct'] = $value->deduct;
          $data_ed['amount'] = $value->amount;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Supplier_payment_delete_detail::insert($data_ed); 
        }
        Supplier_payment_detail::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->where('payment_id', $master->payment_id)->delete();
        $result_m = Supplier_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->delete();
        if ($result_m) {          
          Toastr::success('Supplier Money receipt delete successfully','deleted');
          return back();
        }else{
          Toastr::warning('Supplier Money receipt delete fail','Fail');
          return back();
        }        
      }else{
        Toastr::warning('This receipt already checked','Fail');
        return back();
      }
    }






}
