<?php

namespace App\Http\Controllers\Money_receipt;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Client;
use App\Model\Bill_master;
use App\Model\Money_receipt;
use App\Model\Money_receipt_detail;
use App\Model\Money_receipt_edit;
use App\Model\Money_receipt_mobile_payment;
use App\Model\Money_receipt_mobile_edit_payment;
use App\Model\Money_receipt_mobile_delete_payment;
use App\Model\Money_receipt_bank_payment;
use App\Model\Money_receipt_bank_edit_payment;
use App\Model\Money_receipt_bank_delete_payment;
use App\Model\Money_receipt_edit_detail;
use App\Model\Money_receipt_delete;
use App\Model\Money_receipt_delete_detail;
use App\Model\Old_bill;
use App\Model\Bank;
use Carbon\Carbon;
use Auth;
use Toastr;

class Money_receiptController extends Controller
{
    public function create()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $date = date('Y-m');
      $receipt = Money_receipt::where('company_id', $company_id)->where('date', $date)->count();
      $receipt_d = Money_receipt_delete::where('company_id', $company_id)->where('date', $date)->count();
    
      $total = ($receipt + $receipt_d + 1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['receipt_no'] = date('Y').''.date('m').''.date('d').'0'.$total;
        
      }else{
       $data['receipt_no'] = date('Y').''.date('m').''.date('d').''.$total;
      }
      $data['banks'] = Bank::orderBy('bank_name')->get();
      return view('money_receipt.money_receipt_create', $data);
    }
    

    /// bill select controller 
    public function bill_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $bill = Bill_master::with('currency_info')->where('company_id', $company_id)->where('customer_id', $customer_id)->whereNotNull('checked_by')->whereNotNull('approved_by')->where('due_amount', '>', 0)->whereIn('bill_type', ['new_bill','repair_bill','software_setup_purpose'])->latest()->get();

      $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $customer_id)->where('due_amount', '>', 0)->orderby('date', 'asc')->get();
      $result = '';
      // old bill
      if (count($old_bill) > 0) {
        foreach ($old_bill as $key => $data) {
          $pendingsol = Money_receipt::where('company_id', $company_id)->where('customer_id', $data->customer_id)->whereNull('authorized_by')->select('receipt_no')->get();
          $pending_amount = 0;
          foreach ($pendingsol as $key => $pnblo) {
            $pn_billol = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('receipt_no', $pnblo->receipt_no)->where('bill_no', $data->bill_no)->select('amount','vat_deduct','bad_debt')->first();
            if ($pn_billol) {
              $pending_amount += $pn_billol->amount + $pn_billol->vat_deduct + $pn_billol->ait_deduct + $pn_billol->bad_debt + $pn_billol->undertable;
            }            
          }

          // $pending_amount = 0;
          $due_amount = $data->due_amount - $pending_amount;
          if ($due_amount>0) {
            $id = "'$data->bill_no'";
            $result .= '<tr>
              <td class="p-1 align-middle " >
                <span class="bg-success p-1" onclick="bill_detailsf(id)" id="'.$data->bill_no.'" >'.$data->bill_no.'</span>
                <input type="hidden" name="bill_no[]" class="bill_no" value="'.$data->bill_no.'">
              </td>
              <td class="p-1 align-middle " >
                '.number_format($data->grand_amount,2).' BDT
              </td>
              <td class="p-1 align-middle " >
                ----
                <input type="hidden" name="vat[]" value="0" class="vat vat'.$data->bill_no.'" >
              </td>

              <td class="p-1 align-middle " >
                '.number_format($data->paid_amount,2).'
              </td>

              <td class="p-1 align-middle " >
                '.number_format($pending_amount,2).'
              </td>

              <td class="p-1 align-middle " > 
                '.number_format($due_amount,2).'
                  <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$data->bill_no.'">
              </td>
              
              
              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="amount[]" value="0" class="form-control text-right px-1 remark remark'.$data->bill_no.'" readonly="true" onkeyup="amountf('.$id.')" onclick="this.select()"  >                  
              </td>

              <td class="p-1 align-middle " style="width:130px;" >
                  <input type="text" name="vat_deduct[]" value="0" class="form-control text-right px-1  vat_deduct vat_deduct'.$data->bill_no.'" onkeyup="vat_deductf('.$id.')" onclick="this.select()" readonly="true"  >
              </td>
              <td class="p-1 align-middle " style="width:130px;" >
                  <input type="text" name="ait_deduct[]" value="0" class="form-control text-right px-1  ait_deduct ait_deduct'.$data->bill_no.'" onkeyup="ait_deductf('.$id.')" onclick="this.select()" readonly="true"  >
              </td>

              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="bad_debt[]" value="0" class="form-control text-right px-1  bad_debt bad_debt'.$data->bill_no.'" onkeyup="bad_debtf('.$id.')" onclick="this.select()" readonly="true" >
              </td>

              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="undertable[]" value="0" class="form-control text-right px-1  undertable undertable'.$data->bill_no.'" onkeyup="undertablef('.$id.')" onclick="this.select()" readonly="true" >
              </td>

              <td class="p-1 align-middle " >
                <input type="text"  value="'.number_format($due_amount).'" class="remaining px-1 form-control text-right remaining'.$data->bill_no.'   "  name="remaining[]" readonly="true"  >
              </td>

              <td class="p-1 align-middle  text-center" >
                <input type="checkbox"  value="'.$data->bill_no.'" class="check check'.$data->bill_no.'   "  name="check[]"  onclick="bill_checkf('.$id.')" >
              </td> 
            </tr>';
          }
        }
      }
      // new bill
      if (count($bill)> 0) {
        foreach ($bill as $key => $value) {
          $pendings = Money_receipt::where('company_id', $company_id)->where('customer_id', $value->customer_id)->whereNull('authorized_by')->select('receipt_no')->get();
          $pending_amount = 0;
          foreach ($pendings as $key => $pnbl) {
            $pn_bill = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $value->customer_id)->where('receipt_no', $pnbl->receipt_no)->where('bill_no', $value->bill_no)->select('amount','vat_deduct','bad_debt')->first();
            if ($pn_bill) {
              $pending_amount += $pn_bill->amount + $pn_bill->vat_deduct + $pn_bill->ait_deduct + $pn_bill->bad_debt + $pn_bill->undertable;
            }            
          }
          $id = "'$value->bill_no'";
          $due_amount = $value->due_amount - $pending_amount;
          if ($due_amount>0) {
            $result .= '<tr>
              <td class="p-1 align-middle " >
                <span class="bg-success p-1" onclick="bill_detailsf('.$id.')"  >'.$value->bill_no.'</span> <br>
                <input type="hidden" name="bill_no[]" class="bill_no" value="'.$value->bill_no.'">
              </td>
              <td class="p-1 align-middle text-uppercase" > 
                '.number_format($value->grand_amount,2).' '.$value->currency_info->currency.'
              </td>

              <td class="p-1 align-middle " >
                '.number_format($value->vat_amount,2).'
                <input type="hidden" name="vat[]" value="'.$value->vat_amount.'" class="vat vat'.$value->bill_no.'" >
              </td>

              <td class="p-1 align-middle " >
                '.number_format($value->paid_amount,2).'
              </td>

              <td class="p-1 align-middle " >
                '.number_format($pending_amount,2).'
              </td>

              <td class="p-1 align-middle " > 
                '.number_format($due_amount,2).'
                <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$value->bill_no.'">
              </td>
              
              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="amount[]" value="0" class="form-control text-right px-1 remark remark'.$value->bill_no.'" readonly="true" onkeyup="amountf('.$id.')"  onclick="this.select()" >
              </td>

              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="vat_deduct[]"  value="0" class="form-control text-right px-1  vat_deduct vat_deduct'.$value->bill_no.'" onkeyup="vat_deductf('.$id.')" readonly="true" onclick="this.select()" >
              </td>
              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="ait_deduct[]"  value="0" class="form-control text-right  px-1 ait_deduct ait_deduct'.$value->bill_no.'" onkeyup="ait_deductf('.$id.')" readonly="true" onclick="this.select()" >
              </td>

              <td class="p-1 align-middle " style="width:130px;">
                <input type="text" value="0" name="bad_debt[]"  value=""  class="form-control text-right px-1  bad_debt bad_debt'.$value->bill_no.'" onkeyup="bad_debtf('.$id.')" readonly="true" onclick="this.select()"  >
              </td>
              
              <td class="p-1 align-middle " style="width:130px;">
                <input type="text" value="0" name="undertable[]"  value=""  class="form-control text-right px-1  undertable undertable'.$value->bill_no.'" onkeyup="undertablef('.$id.')" readonly="true" onclick="this.select()"  >
              </td>

              <td class="p-1 align-middle " >
                <input type="text"  value="'.number_format($due_amount,2).'" class="remaining px-1 form-control text-right remaining'.$value->bill_no.'   "  name="remaining[]" readonly="true"  >
              </td>

              <td class="p-1 align-middle text-center" >
                <input type="checkbox"  value="'.$value->bill_no.'" class="check check'.$value->bill_no.'   "  name="check[]" onclick="bill_checkf('.$id.')" >
              </td>
              
            </tr>';
          }
        }
      }

      if (count($old_bill) == 0 && count($bill) == 0) {
        $result .= '<tr><td colspan="11" class="text-center font-weight-bold" >This factory have no bill!!!</td><tr>
          <tr class="bg-secondary">
          <td colspan="6" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
          <td class="p-1" ><input type="text" value="0" name="total_received" class="form-control text-right px-1 total_received" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_vat_deduct" class="form-control text-right px-1 total_vat_deduct" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_ait_deduct" class="form-control text-right px-1 total_ait_deduct" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_bad_debt" class="form-control text-right px-1 total_bad_debt" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_undertable" class="form-control text-right px-1 total_undertable" readonly="true" ></td>
          <td class="p-1" ></td>
          <td class="p-1" ></td>
        </tr>';
      }else{
        $result .= '<tr class="bg-secondary">
          <td colspan="6" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
          <td class="p-1" ><input type="text" value="0" name="total_received" class="form-control text-right px-1 total_received" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_vat_deduct" class="form-control text-right px-1 total_vat_deduct" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_ait_deduct" class="form-control text-right px-1 total_ait_deduct" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_bad_debt" class="form-control text-right px-1 total_bad_debt" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" name="total_undertable" class="form-control text-right px-1 total_undertable" readonly="true" ></td>
          <td class="p-1" ></td>
          <td class="p-1" ></td>
        </tr>';
      }
      return $result;
    }



    /// money receipt submit
    public function receipt_submit(Request $input)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $receipt = Money_receipt::where('company_id', $company_id)->where('date', date('Y-m'))->count();
        $receipt_d = Money_receipt_delete::where('company_id', $company_id)->where('date', date('Y-m'))->count();      
        $total = ($receipt + $receipt_d + 1);
        $leng = strlen($total);
        if ($leng == 1) {
          $receipt_no = date('Y').''.date('m').''.date('d').'0'.$total;          
        }else{
         $receipt_no = date('Y').''.date('m').''.date('d').''.$total;
        }

        /// data insert master table
        $data_m = array();
        $data_m['receipt_no'] = $receipt_no;
        $data_m['company_id'] = $company_id;
        $data_m['customer_id'] = $input['customer_id'];
        if (isset($input['auto_check'])) {
          $data_m['bill_status'] = 'updated';
        }else{
          $data_m['bill_status'] = 'null';
        }
        $data_m['amount'] = str_replace(',', '',$input['paid_amount']);
        $data_m['money_receipt_type'] = $input['money_receipt_type'];
        $data_m['payment_type'] = $input['payment_type'];
        $data_m['purpose'] = $input['purpose'];
        $data_m['vat_deduct'] = str_replace(',', '',$input['total_vat_deduct']);
        $data_m['ait_deduct'] = str_replace(',', '',$input['total_ait_deduct']);
        $data_m['bad_debt'] = str_replace(',', '',$input['total_bad_debt']);
        $data_m['total_undertable'] = str_replace(',', '',$input['total_undertable']);
        $data_m['user_id'] = $user_id;
        $data_m['date'] = date('Y-m');
        $data_m['status'] = 'pending';
        $data_m['receipt_date'] = date_format(date_create($input['receipt_date']),"Y-m-d");        
        $data_m['created_at'] = Carbon::now();
        $result_m = Money_receipt::insert($data_m);

          // money receipt details data insert
        if(isset($input['amount'])){
          foreach ($input['amount'] as $key => $value) {
            if (str_replace(',','',$input['amount'][$key]) > 0 || str_replace(',', '',$input['bad_debt'][$key]) > 0) {
              $data_d = array();
              $data_d['receipt_no'] = $receipt_no;
              $data_d['company_id'] = $company_id;
              $data_d['customer_id'] = $input['customer_id'];
              $data_d['bill_no'] = $input['bill_no'][$key];
              $data_d['vat_deduct'] = str_replace(',', '',$input['vat_deduct'][$key]);
              $data_d['ait_deduct'] = str_replace(',', '',$input['ait_deduct'][$key]);
              $data_d['bad_debt'] = str_replace(',', '',$input['bad_debt'][$key]);
              $data_d['undertable'] = str_replace(',', '',$input['undertable'][$key]);
              $data_d['amount'] = str_replace(',','',$input['amount'][$key]);              
              $data_d['created_at'] = Carbon::now();             
              $result_d = Money_receipt_detail::insert($data_d);              
            }
          }
        }

          // bank payment data insert
        if ($input['payment_type'] == 'bank') {
          $data_bp = array();
          $data_bp['company_id'] = $company_id;
          $data_bp['receipt_no'] = $receipt_no;
          $data_bp['cheque_no'] = $input['cheque_no'];
          $data_bp['cheque_date'] = date_format(date_create($input['cheque_date']),"Y-m-d");
          $data_bp['bank'] = $input['bank'];
          $data_bp['created_at'] = Carbon::now();
          $image = $input->file('document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $receipt_no.'_'.$ran.'.'.$ext;
            $upload_path = "images/money_receipt/";
            $iamge_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_bp['document'] = $iamge_url;
            }
          }
          Money_receipt_bank_payment::insert($data_bp);
        }

          // mobile payment data insert
        if ($input['payment_type'] == 'bkash' || $input['payment_type'] == 'nagad' || $input['payment_type'] == 'racket') {
          $data_mp = array();
          $data_mp['company_id'] = $company_id;
          $data_mp['receipt_no'] = $receipt_no;
          $data_mp['transection_id'] = $input['transection_id'];
          $data_mp['sender_mobile'] = $input['sender_mobile'];
          $data_mp['receiver_mobile'] = $input['receiver_mobile'];
          $data_mp['created_at'] = Carbon::now();
          $image = $input->file('mobile_document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $receipt_no.'_'.$ran.'.'.$ext;
            $upload_path = "images/money_receipt/";
            $iamge_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_mp['document'] = $iamge_url;
            }
          }
          Money_receipt_mobile_payment::insert($data_mp);
        }
        
        if ($result_m) {          
          Toastr::success('Money receipt generated successfully.','Success');
          return back();
        }else{
          Toastr::warning('Money receipt generated fail.','Fail');
          return back();
        }
    }


    /// money receipt_select function
    public function receipt_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('edit_status','open')->latest()->get();
      $result = '';
      if (count($receipt) > 0) {
        $result .= '<option value="">Select Money receipt no</option>';
        foreach ($receipt as $key => $value) {
          $result .= '<option value="'.$value->receipt_no.'">'.$value->receipt_no.'</option>';
        }
      }else{
        $result .= '<option value="">Money receipt not found!!</option>';
      }
      return $result;
    }


    /// receipt detail function
    public function receipt_detail(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $receipt_no = $request->receipt_no;
        $customer_id = $request->customer_id;
        $bill = Bill_master::with('currency_info')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('checked_by', '!=', null)->where('approved_by', '!=', null)->where('status', 0)->whereIn('bill_type', ['new_bill','repair_bill','software_setup_purpose'])->where('due_amount', '>', 0)->orderby('bill_date', 'asc')->get();
        $master = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $receipt_no)->first();
        $details = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $receipt_no)->orderby('bill_no','asc')->get();
        $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $customer_id)->where('due_amount', '>', 0)->where('status', 0)->orderby('date', 'asc')->get();
        $factory = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $pending_msrte = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', '!=', $receipt_no)->whereNull('authorized_by')->select('receipt_no')->get();
        $banks = Bank::orderBy('bank_name')->get(); 
        $pending_amount = 0;
        if ($master->status == 'pending') {
          $pending_slc = 'selected';
          $received_slc = '';
        }else{
          $pending_slc = '';
          $received_slc = 'selected';
        }

        if ($master->money_receipt_type == 'regular') {
          $regular_type = 'selected';
          $advanced_type = '';
        }else{
          $regular_type = '';
          $advanced_type = 'selected';
        }
        $cheque_date = date('d-m-Y', strtotime($master->cheque_date));        
        $result = '<div class="col-md-6">
              <div class="form-group">
                  <label for="ecustomer_id" class="font-weight-bold mb-0">Factory: </label>
                  <select name="customer_id" id="ecustomer_id" class="form-control" required="true" >
                    <option value="">Select Factory  </option>';
                    foreach ($factory as $key => $value) {
                      $result .= '<option value="'.$value->customer_id.'" ';
                      if ($value->customer_id == $master->customer_id) {
                        $result .= "selected";
                      }
                      $result .=' >'.ucwords(strtolower($value->company_name)).'&nbsp;('.ucwords(strtolower($value->location)).')</option>';
                    }
                  $result .= '</select>
                </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group ">
                <label for="ereceipt_no" class="font-weight-bold mb-0">Money Receipt No: </label>
                <input type="text" name="receipt_no" id="ereceipt_no" value="'.$receipt_no.'" class="form-control" readonly="true">
              </div>     
            </div>

            <div class="col-md-2">
              <div class="form-group ">
                <label for="ereceipt_date" class="font-weight-bold mb-0">Money Receipt Date : </label>
                <input type="text" name="receipt_date" id="ereceipt_date" class="date form-control" value="'.date('d-m-Y', strtotime($master->receipt_date)).'">
              </div> 
            </div>      

          <div class="col-md-12">
            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label for="epurpose" class="mb-0 font-weight-bold">Purpose:</label>
                    <input type="text" name="purpose" id="epurpose" class="form-control" value="'.$master->purpose.'"  autocomplete="off">
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="epaid_amount" class="mb-0 font-weight-bold">Total Received Amount:</label>
                    <input type="text" name="paid_amount"  id="epaid_amount" class="form-control text-right" value="'.number_format($master->amount).'" onkeyup="paid_amountf(value)" onclick="this.select()" >
                </div>
              </div>

              <div class="col-md-2">
                <div class="form-group row">
                  <label for="etotal_remaining" class="font-weight-bold mb-0 pb-0">Remaing Amount:</label>
                  <input type="text" name="total_remaining" id="etotal_remaining" class="form-control text-right" autocomplete="off" value="'; 
                  if ($master->bill_status == 'null') {
                    $result .= number_format($master->amount);
                  }else{
                    $result .= 0;
                  }
                  $result .='" onclick="this.select()" readonly="true" >
                </div>
              </div>

              <div class="col-md-2 font-weight-bold">
                Distribution <span class="disSwitch" >On</span> &nbsp;&nbsp; <input type="checkbox" name="auto_check" value="auto_check" class="eauto_distribution" ';
                if (count($details)>0) {
                  $result .= 'checked="true"';
                 } 
                $result .= ' onclick="auto_distributionf()" >
              </div>

            </div>
          </div>

          <div class="col-md-12">
           <table class="table table-hover table-striped table-bordered table-responsive-sm table-responsive-md">
              <thead class="bg-primary text-center">
               <th class="align-middle" style="width: 130px;" >Bill No</th>
               <th class="align-middle" >Bill Amount</th>
               <th class="align-middle" >Vat</th>
               <th class="align-middle" >Paid</th>
               <th class="align-middle" >Auth.Pending</th>
               <th class="align-middle" >Due Amount</th>                 
               <th class="align-middle"  style="width: 130px;" >Received</th>
               <th class="align-middle"  style="width: 130px;" >Vat Deduct</th>
               <th class="align-middle"  style="width: 130px;" >Ait Deduct</th>
               <th class="align-middle"  style="width: 130px;" >Bad Debt</th>
               <th class="align-middle"  style="width: 130px;" >Undertable</th>
               <th class="align-middle " >Remaining</th>
               <th class="align-middle p-0" >Action</th>
              </thead>
              <tbody >';
                foreach ($details as $key => $data) {
                  $check = Bill_master::with('currency_info')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $data->bill_no)->first();
                  if ($check) {
                    $vat = $check->vat_amount; 
                  }else{
                    $check = Old_bill::where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $data->bill_no)->first();
                    $vat = $check->vat_amount;                    
                  }
                  foreach ($pending_msrte as $key => $pnbms) {
                    $pn_bilmst = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('receipt_no', $pnbms->receipt_no)->where('receipt_no', '!=', $receipt_no)->where('bill_no', $data->bill_no)->select('amount','vat_deduct','bad_debt')->first();
                    if ($pn_bilmst) {
                      $pending_amount += $pn_bilmst->amount + $pn_bilmst->vat_deduct + $pn_bilmst->ait_deduct + $pn_bilmst->bad_debt + $pn_bilmst->undertable;
                    }                    
                  }

                  // $pending_amount = 0;
                  $due_amount = $check->due_amount - $pending_amount;
                  $id = "'$check->bill_no'";
                  $result .= '<tr>
                      <td class="p-1 align-middle" >
                        <span class="bg-success p-1" onclick="bill_detailsf(id)" id="'.$check->bill_no.'" >'.$check->bill_no.'</span>
                        <input type="hidden" name="bill_no[]" class="bill_no" value="'.$check->bill_no.'">
                      </td>
                      <td class="p-1 align-middle text-uppercase" >
                          '.number_format($check->grand_amount,2).' '. (isset($check->currency_info->currency)? $check->currency_info->currency : 'BDT') .'
                      </td>
                      
                      <td class="p-1 align-middle" >
                          '.number_format($vat,2).'
                          <input type="hidden" name="vat[]" value="'.$vat.'" class="vat vat'.$check->bill_no.'" >
                      </td>

                      <td class="p-1 align-middle" >
                          '.number_format($check->paid_amount,2).'
                      </td>
                      <td class="p-1 align-middle" >
                          '.number_format($pending_amount,2).'
                      </td>
                      <td class="p-1 align-middle" >    
                          '.number_format($due_amount,2).'
                          <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$check->bill_no.'">
                      </td>
                      <td class="p-1 align-middle" >
                          <input type="text" name="amount[]" value="'.number_format($data->amount,2).'" class="form-control text-right px-1 remark remark'.$check->bill_no.'"  onkeyup="amountf('.$id.')" onclick="this.select()"  >
                      </td>
                      <td class="p-1 align-middle" style="width:130px;" >
                          <input type="text" name="vat_deduct[]"  value="'.$data->vat_deduct.'" class="form-control text-right px-1  vat_deduct vat_deduct'.$check->bill_no.'" onkeyup="vat_deductf('.$id.')" onclick="this.select()"  >
                      </td>
                      
                      <td class="p-1 align-middle" style="width:130px;" >
                          <input type="text" name="ait_deduct[]"  value="'.$data->ait_deduct.'" class="form-control text-right px-1  ait_deduct ait_deduct'.$check->bill_no.'" onkeyup="ait_deductf('.$id.')" onclick="this.select()"  >
                      </td>

                      <td class="p-1 align-middle" style="width:130px;">
                          <input type="text" name="bad_debt[]"  value="'.$data->bad_debt.'"  class="form-control text-right px-1  bad_debt bad_debt'.$check->bill_no.'"  onkeyup="bad_debtf('.$id.')" onclick="this.select()" >
                      </td>
                      
                      <td class="p-1 align-middle" style="width:130px;">
                        <input type="text" name="undertable[]"  value="'.$data->undertable.'"  class="form-control text-right px-1  undertable undertable'.$check->bill_no.'"  onkeyup="undertablef('.$id.')" onclick="this.select()" >
                      </td>

                      <td class="p-1 align-middle " >
                        <input type="text"  value="'.number_format($due_amount-($data->amount+$data->vat_deduct+$data->ait_deduct+$data->bad_debt+$data->undertable),2).'" class="remaining form-control text-right px-1 remaining'.$check->bill_no.'   "  name="remaining[]" readonly="true"  >
                      </td>

                      <td class="p-1 align-middle text-center" >
                        <input type="checkbox"  value="'.$check->bill_no.'" class="check  check'.$check->bill_no.'   "  name="check[]"   onclick="bill_checkf('.$id.')" checked="checked" >
                      </td>
                  </tr>';
                }

                if (count($old_bill) > 0) {
                  foreach ($old_bill as $key => $data) {
                    $check_r = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->where('bill_no', $data->bill_no)->first();
                    if (!$check_r) {
                      $pendingsol = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', '!=', $receipt_no)->whereNull('authorized_by')->select('receipt_no')->get();
                      $pending_amount = 0;
                      foreach ($pendingsol as $key => $pnblo) {
                        $pn_billol = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('receipt_no', $pnblo->receipt_no)->where('bill_no', $data->bill_no)->select('amount','vat_deduct','bad_debt')->first();
                        if ($pn_billol) {
                          $pending_amount += $pn_billol->amount + $pn_billol->vat_deduct + $pn_billol->ait_deduct + $pn_billol->bad_debt + $pn_billol->undertable;
                        }                        
                      }
                      // $pending_amount = 0;
                      $due_amount = $data->due_amount - $pending_amount;
                      if ($due_amount > 0) {
                        $id = "'$data->bill_no'";
                        $result .= '<tr>
                          <td class="p-1 align-middle" >
                            <span class="bg-success p-1" onclick="bill_detailsf(id)" id="'.$data->bill_no.'" >'.$data->bill_no.'</span>
                            <input type="hidden" name="bill_no[]" class="bill_no" value="'.$data->bill_no.'">
                          </td>
                          <td class="p-1 align-middle text-uppercase" >
                            '.number_format($data->grand_amount,2).' BDT
                          </td>
                          <td class="p-1 align-middle" >
                            ----
                            <input type="hidden" name="vat[]" value="0" class="vat vat'.$data->bill_no.'" >
                          </td>
                          <td class="p-1 align-middle" >
                            '.number_format($data->paid_amount,2).'
                          </td>
                          <td class="p-1 align-middle" >
                            '.number_format($pending_amount,2).'
                          </td>
                          <td class="p-1 align-middle" > 
                            '.number_format($due_amount,2).'
                              <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$data->bill_no.'">
                          </td>                         
                          
                          <td class="p-1 align-middle" >
                              <input type="text" name="amount[]" value="0" class="form-control text-right px-1 remark remark'.$data->bill_no.'"  onkeyup="amountf('.$id.')" onclick="this.select()" readonly="true" >
                          </td>

                          <td class="p-1 align-middle" style="width:130px;" >
                              <input type="text" name="vat_deduct[]"  value="0" class="form-control text-right px-1  vat_deduct vat_deduct'.$data->bill_no.'" onkeyup="vat_deductf('.$id.')" onclick="this.select()" readonly="true"  >
                          </td>
                          <td class="p-1 align-middle" style="width:130px;" >
                              <input type="text" name="ait_deduct[]"  value="0" class="form-control text-right px-1  ait_deduct ait_deduct'.$data->bill_no.'" onkeyup="ait_deductf('.$id.')" onclick="this.select()" readonly="true"  >
                          </td>

                          <td class="p-1 align-middle" style="width:130px;">
                              <input type="text" name="bad_debt[]"  value="0"  class="form-control text-right px-1  bad_debt bad_debt'.$data->bill_no.'"  onkeyup="bad_debtf('.$id.')" readonly="true" onclick="this.select()" >
                          </td>
                          
                          <td class="p-1 align-middle" style="width:130px;">
                              <input type="text" name="undertable[]"  value="0"  class="form-control text-right px-1  undertable undertable'.$data->bill_no.'"  onkeyup="undertablef('.$id.')" readonly="true" onclick="this.select()" >
                          </td>

                          <td class="p-1 align-middle " >
                            <input type="text"  value="'.number_format($due_amount,2).'" class="remaining form-control text-right px-1 remaining'.$data->bill_no.'   "  name="remaining[]" readonly="true"  >
                          </td>                          

                          <td class="p-1 align-middle text-center" >
                            <input type="checkbox"  value="'.$data->bill_no.'" class=" check  check'.$data->bill_no.'   "  name="check[]"   onclick="bill_checkf('.$id.')"   >
                          </td>
                        </tr>';
                      }
                    }
                  }
                }

                foreach ($bill as $key => $value) {
                  $check_r = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->where('bill_no', $value->bill_no)->first();
                  if (!$check_r) {
                    $pendings = Money_receipt::where('company_id', $company_id)->where('customer_id', $value->customer_id)->where('receipt_no', '!=', $receipt_no)->whereNull('authorized_by')->select('receipt_no')->get();
                    $pending_amount = 0;
                    foreach ($pendings as $key => $pnbl) {
                      $pn_bill = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $value->customer_id)->where('receipt_no', $pnbl->receipt_no)->where('bill_no', $value->bill_no)->select('amount','vat_deduct','bad_debt')->first();
                      if ($pn_bill) {
                        $pending_amount += $pn_bill->amount + $pn_bill->vat_deduct + $pn_bill->ait_deduct + $pn_bill->bad_debt + $pn_bill->undertable;
                      }                      
                    }

                    // $pending_amount = 0;
                    $due_amount = $value->due_amount - $pending_amount;
                    if ($due_amount>0) {
                      $id = "'$value->bill_no'";
                      $result .= '<tr>
                          <td class="p-1 align-middle" >
                              <span class="bg-success p-1" onclick="bill_detailsf(id)" id="'.$value->bill_no.'" >'.$value->bill_no.'</span>
                              <input type="hidden" name="bill_no[]" class="bill_no" value="'.$value->bill_no.'">
                          </td>
                          <td class="p-1 align-middle text-uppercase" >
                              '.number_format($value->grand_amount,2).' '.$value->currency_info->currency.'
                          </td>
                          <td class="p-1 align-middle" >
                              '.number_format($value->vat_amount,2).'
                              <input type="hidden" name="vat[]" value="'.$value->vat_amount.'" class="vat vat'.$value->bill_no.'" >
                          </td>
                          <td class="p-1 align-middle" >
                              '.number_format($value->paid_amount,2).'
                          </td>
                          <td class="p-1 align-middle" >
                              '.number_format($pending_amount,2).'
                          </td>
                          <td class="p-1 align-middle" >    
                              '.number_format($due_amount,2).'
                              <input type="hidden" name="due_amount[]" value="'.$due_amount.'" class="due_amount'.$value->bill_no.'"  >
                          </td>                          
                          
                          <td class="p-1 align-middle" >
                              <input type="text" name="amount[]" value="0" class="form-control text-right px-1 remark remark'.$value->bill_no.'"  onkeyup="amountf('.$id.')" onclick="this.select()" readonly="true" >
                          </td>
                          <td class="p-1 align-middle" style="width:130px;" >
                              <input type="text" name="vat_deduct[]"  value="0" class="form-control text-right px-1  vat_deduct vat_deduct'.$value->bill_no.'"  onkeyup="vat_deductf('.$id.')" onclick="this.select()" readonly="true"  >
                          </td>
                          <td class="p-1 align-middle" style="width:130px;" >
                              <input type="text" name="ait_deduct[]"  value="0" class="form-control text-right px-1  ait_deduct ait_deduct'.$value->bill_no.'"  onkeyup="vat_deductf('.$id.')" onclick="this.select()" readonly="true"  >
                          </td>

                          <td class="p-1 align-middle" style="width:130px;">
                              <input type="text" name="bad_debt[]"  value="0"  class="form-control text-right px-1  bad_debt bad_debt'.$value->bill_no.'"  onkeyup="bad_debtf('.$id.')" onclick="this.select()" readonly="true" >
                          </td>
                         
                          <td class="p-1 align-middle" style="width:130px;">
                              <input type="text" name="undertable[]"  value="0"  class="form-control text-right px-1  undertable undertable'.$value->bill_no.'"  onkeyup="undertablef('.$id.')" onclick="this.select()" readonly="true" >
                          </td>

                          <td class="p-1 align-middle " >
                            <input type="text"  value="'.number_format($due_amount,2).'" class="remaining form-control text-right px-1 remaining'.$value->bill_no.'   "  name="remaining[]" readonly="true"  >
                          </td>
                          <td class="p-1 align-middle text-center" >
                            <input type="checkbox"  value="'.$value->bill_no.'" class="check check'.$value->bill_no.'   "  name="check[]"   onclick="bill_checkf('.$id.')"   >
                          </td>
                      </tr>';
                    }
                  }
               }

                if (count($old_bill) == 0 && count($bill) == 0) {
                  $result .= '<tr><td colspan="11" class="text-center font-weight-bold" >This factory have no bill!!!</td><tr>
                    <tr class="bg-secondary">
                    <td colspan="6" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
                    <td class="p-1" ><input type="text" value="0" name="total_received" class="form-control text-right px-1 total_received" readonly="true" ></td>
                    <td class="p-1" ><input type="text" value="0" name="total_vat_deduct" class="form-control text-right px-1 total_vat_deduct" readonly="true" ></td>
                    <td class="p-1" ><input type="text" value="0" name="total_ait_deduct" class="form-control text-right px-1 total_ait_deduct" readonly="true" ></td>
                    <td class="p-1" ><input type="text" value="0" name="total_bad_debt" class="form-control text-right px-1 total_bad_debt" readonly="true" ></td>
                    <td class="p-1" ><input type="text" value="0" name="total_undertable" class="form-control text-right px-1 total_undertable" readonly="true" ></td>
                    <td class="p-1" ></td>
                    <td class="p-1" ></td>
                  </tr>';
                }else{
                  $result .= '<tr class="bg-secondary">
                  <td colspan="6" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
                  <td class="p-1" ><input type="text" value="'.number_format($master->amount,2).'" name="total_received" class="form-control text-right px-1 total_received" readonly="true" ></td>
                  <td class="p-1" ><input type="text" value="'.number_format($master->vat_deduct,2).'" name="total_vat_deduct" class="form-control text-right px-1 total_vat_deduct" readonly="true" ></td>
                  <td class="p-1" ><input type="text" value="'.number_format($master->ait_deduct,2).'" name="total_ait_deduct" class="form-control text-right px-1 total_ait_deduct" readonly="true" ></td>
                  <td class="p-1" ><input type="text" value="'.number_format($master->bad_debt,2).'" name="total_bad_debt" class="form-control text-right px-1 total_bad_debt" readonly="true" ></td>
                  <td class="p-1" ><input type="text" value="'.number_format($master->undertable,2).'" name="total_undertable" class="form-control text-right px-1 total_undertable" readonly="true" ></td>
                  <td class="p-1" ></td>
                  <td class="p-1" ></td>
                </tr>';
                }
              $result .= '</tbody>
           </table>
          </div>

          <div class="col-md-12">
            <div class="row">  
              <div class="col-md-3">
                <div class="form-group">
                  <label for="ereceipt_type" class="font-weight-bold mb-0">Money Receipt Create Type:</label>
                  <select name="receipt_type" id="ereceipt_type" class="form-control ">
                    <option value="pending"  '.$pending_slc.' >Receipt Generate</option>
                    <option value="received" '.$received_slc.' >Bill Collected</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="emoney_receipt_type" class="font-weight-bold mb-0">Money Receipt Type:</label>
                  <select name="money_receipt_type" id="emoney_receipt_type" class="form-control ">
                    <option value="regular"  '.$regular_type.' >Regular</option>
                    <option value="advanced" '.$advanced_type.' >Advanced</option>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="epayment_type" class="font-weight-bold mb-0">Select Payment Type:</label>
                  <select name="payment_type" onchange="paymentf(value)" id="epayment_type" class="form-control ">
                    <option value="">Select Payment Type</option>                      
                    <option value="bank" '; 
                    if ($master->payment_type == 'bank') {
                      $result .= 'selected';
                    }
                    $result .= ' >Bank</option>
                    <option value="bkash" '; 
                    if ($master->payment_type == 'bkash') {
                      $result .= 'selected';
                    }
                    $result .= ' >Bkash</option>
                    <option value="cash" '; 
                    if ($master->payment_type == 'cash') {
                      $result .= 'selected';
                    }
                    $result .= ' >Cash</option>
                    <option value="nagad" '; 
                    if ($master->payment_type == 'nagad') {
                      $result .= 'selected';
                    }
                    $result .= ' >Nagad</option>
                    <option value="rocket" '; 
                    if ($master->payment_type == 'rocket') {
                      $result .= 'selected';
                    }
                    $result .= ' >Rocket</option>  
                  </select>
                </div>
              </div>';

              if ($master->payment_type == 'bank') {
                $result .= '<div class="col-md-3 ebank_sec">
                  <div class="form-gorup">
                    <label for="ebank" class="font-weight-bold mb-0">Bank Name:</label>
                    <select name="bank" class="form-control text-capitalize" id="ebank">
                      <option value="">Select Bank</option>';  
                      foreach($banks as $key=>$bank){                    
                        $result .= '<option value="'. $bank->bank_id .'" ';
                          if ($bank->bank_id == $master->bank_payment->bank) {
                            $result .= 'selected';
                          }
                        $result .= ' class="text-capitalize">'. strtolower($bank->bank_name) .'</option>';
                      }                    
                    $result .= '</select>
                  </div>
                </div>

                <div class="col-md-3 ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_no" class="font-weight-bold  mb-0">Cheque/deposite slip/transerfer no:</label>
                    <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip/transerfer no" autocomplete="off" value="'.$master->bank_payment->cheque_no.'">
                  </div>
                </div>

                <div class="col-md-3 ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_date" class="font-weight-bold  mb-0">Cheque/deposite slip date:</label>
                    <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y', strtotime($master->bank_payment->cheque_date)).'" autocomplete="off">
                  </div>
                </div>

                <div class="col-md-3 ebank_sec">
                  <div class="form-gorup">
                    <label for="document" class="font-weight-bold  mb-0">Cheque/deposite slip:</label>
                    <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip/transerfer no">                    
                  </div>
                </div>
                
                <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="esender_mobile" class="font-weight-bold  mb-0">Sender Mobile No:</label>
                      <input type="text" name="sender_mobile" class="form-control" id="esender_mobile" placeholder="Enter sender mobile no" autocomplete="off" >
                    </div>
                  </div>

                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="ereceiver_mobile" class="font-weight-bold  mb-0">Receiver Mobile No:</label>
                      <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="etransection_id" class="font-weight-bold  mb-0">Transection ID:</label>
                      <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="emobile_document" class="font-weight-bold  mb-0">Transection document:</label>
                      <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
                    </div>
                  </div>';
                    
                  if ($master->bank_payment->document) {
                    $result .= '<div class="col-md-6 ebank_sec">
                      <div class="form-gorup">
                        <img src="/'.$master->bank_payment->document.'" alt="" width="300px" height="100px">                   
                      </div>
                    </div>';
                  }
              }else if ($master->payment_type == 'bkash' || $master->payment_type == 'nagad' || $master->payment_type == 'rocket' ) {
                $result .= '<div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="ebank" class="font-weight-bold  mb-0">Bank Name:</label>
                    <select name="bank" class="form-control text-capitalize" id="ebank">
                      <option value="">Select Bank</option>';  
                      foreach($banks as $key=>$bank){                    
                        $result .= '<option value="'. $bank->bank_id .'" class="text-capitalize">'. strtolower($bank->bank_name) .'</option>';
                      }                    
                    $result .= '</select>
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_no" class="font-weight-bold  mb-0">Cheque/deposite slip/transerfer no:</label>
                    <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip/transerfer no" autocomplete="off" value="">
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_date" class="font-weight-bold  mb-0">Cheque/deposite slip date:</label>
                    <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y').'" autocomplete="off">
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="document" class="font-weight-bold  mb-0">Cheque/deposite slip:</label>
                    <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip/transerfer no">                    
                  </div>
                </div>

                
                  <div class="col-md-3  emobile_section">
                    <div class="form-gorup">
                      <label for="esender_mobile" class="font-weight-bold  mb-0">Sender Mobile No:</label>
                      <input type="text" name="sender_mobile" class="form-control" id="esender_mobile" placeholder="Enter sender mobile no" value="'.$master->mobile_payment->sender_mobile.'" autocomplete="off" >
                    </div>
                  </div>

                  <div class="col-md-3  emobile_section">
                    <div class="form-gorup">
                      <label for="ereceiver_mobile" class="font-weight-bold  mb-0">Receiver Mobile No:</label>
                      <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" value="'.$master->mobile_payment->receiver_mobile.'" placeholder="Enter receiver mobile no" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3  emobile_section">
                    <div class="form-gorup">
                      <label for="etransection_id" class="font-weight-bold  mb-0">Transection ID:</label>
                      <input type="text" name="transection_id" class="form-control" id="etransection_id" value="'.$master->mobile_payment->transection_id.'" placeholder="Enter transection id" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3  emobile_section">
                    <div class="form-gorup">
                      <label for="emobile_document" class="font-weight-bold  mb-0">Transection document:</label>
                      <input type="file" name="mobile_document" class="form-control" id="emobile_document"  placeholder="Enter transection document">
                    </div>
                  </div>';

                  if ($master->mobile_payment->mobile_document) {
                    $result .= '<div class="col-md-6 ebank_sec">
                      <div class="form-gorup">
                        <img src="/'.$master->mobile_payment->mobile_document.'" alt="" width="300px" height="100px">                   
                      </div>
                    </div>';
                  }
              }else{

                $result .= '<div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="ebank" class="font-weight-bold  mb-0">Bank Name:</label>
                    <select name="bank" class="form-control text-capitalize" id="ebank">
                      <option value="">Select Bank</option>';  
                      foreach($banks as $key=>$bank){                    
                        $result .= '<option value="'. $bank->bank_id .'" class="text-capitalize">'. strtolower($bank->bank_name) .'</option>';
                      }                    
                    $result .= '</select>
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_no" class="font-weight-bold  mb-0">Cheque/deposite slip/transerfer no:</label>
                    <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip/transerfer no" autocomplete="off" value="">
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="echeque_date" class="font-weight-bold  mb-0">Cheque/deposite slip date:</label>
                    <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y').'" autocomplete="off">
                  </div>
                </div>

                <div class="col-md-3 d-none ebank_sec">
                  <div class="form-gorup">
                    <label for="document" class="font-weight-bold  mb-0">Cheque/deposite slip:</label>
                    <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip/transerfer no">                    
                  </div>
                </div>

                
                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="esender_mobile" class="font-weight-bold  mb-0">Sender Mobile No:</label>
                      <input type="text" name="sender_mobile" class="form-control" id="esender_mobile" placeholder="Enter sender mobile no" value="" autocomplete="off" >
                    </div>
                  </div>

                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="ereceiver_mobile" class="font-weight-bold  mb-0">Receiver Mobile No:</label>
                      <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" value="" placeholder="Enter receiver mobile no" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3 d-none  emobile_section">
                    <div class="form-gorup">
                      <label for="etransection_id" class="font-weight-bold  mb-0">Transection ID:</label>
                      <input type="text" name="transection_id" class="form-control" id="etransection_id" value="" placeholder="Enter transection id" autocomplete="off">
                    </div>
                  </div>

                  <div class="col-md-3 d-none emobile_section">
                    <div class="form-gorup">
                      <label for="emobile_document" class="font-weight-bold  mb-0">Transection document:</label>
                      <input type="file" name="mobile_document" class="form-control" id="emobile_document"  placeholder="Enter transection document">
                    </div>
                  </div>';                  
              }
            $result .= '</div>

            <div class="col-md-12 text-right bg-secondary">';
              if ($request->type == 'edit') {
                $result .= '<button type="button" onclick="updatef()" class="btn update_btn my-2 btn-primary">Update Money Receipt</button>';
              }else{
                $result .= '<button type="button" onclick="deletestf()" class="btn deleteb_btn my-2 btn-danger">Delete Money Receipt</button>';
              }
            $result .= '</div>
          </div>';
          return $result;
    }



    /// receipt update function
    public function receipt_update(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;       
      $receipt_no = $input['receipt_no'];
      $master = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();

      if ($master->edit_status == 'open') {
        $edit_id = Money_receipt_edit::max('edit_id')+1;
        if ($edit_id == 1) {
          $edit_id = 100;
        }
        // money receipt edit data insert in edit master
        $data_em = array();
        $data_em['receipt_no'] = $master->receipt_no;
        $data_em['company_id'] = $company_id;
        $data_em['edit_id'] = $edit_id;
        $data_em['customer_id'] = $master->customer_id;
        $data_em['amount'] = $master->amount;
        $data_em['payment_type'] = $master->payment_type;
        $data_em['money_receipt_type'] = $master->money_receipt_type;
        $data_em['purpose'] = $master->purpose;
        $data_em['vat_deduct'] = $master->vat_deduct;
        $data_em['bad_debt'] = $master->bad_debt;
        $data_em['total_undertable'] = $master->total_undertable;
        $data_em['checked_by'] = $master->checked_by;
        $data_em['authorized_by'] = $master->authorized_by;
        $data_em['user_id'] = $master->user_id;
        $data_em['date'] = $master->date;
        $data_em['receipt_date'] = $master->receipt_date;
        $data_em['edit_user'] = $user_id;
        $data_em['created_at'] = Carbon::now();
        $result_em = Money_receipt_edit::insert($data_em);

        // edit data insert in receipt detail edit table
        $details = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $master->customer_id)->where('receipt_no', $master->receipt_no)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['receipt_no'] = $value->receipt_no;
          $data_ed['edit_id'] = $edit_id;
          $data_ed['company_id'] = $company_id;
          $data_ed['customer_id'] = $value->customer_id;
          $data_ed['bill_no'] = $value->bill_no;
          $data_ed['vat_deduct'] = $value->vat_deduct;
          $data_ed['bad_debt'] = $value->bad_debt;
          $data_ed['undertable'] = $value->undertable;
          $data_ed['amount'] = $value->amount;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Money_receipt_edit_detail::insert($data_ed);       
          
          Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $master->customer_id)->where('receipt_no', $master->receipt_no)->where('bill_no', $value->bill_no)->delete();              
        }


        if ($master->payment_type == 'bank') {
          $bank = Money_receipt_bank_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->first();
          if ($bank) {
            $data_be = array();
            $data_be['edit_id'] = $edit_id;
            $data_be['company_id'] = $company_id;
            $data_be['receipt_no'] = $master->receipt_no;
            $data_be['cheque_no'] = $bank->cheque_no;
            $data_be['cheque_date'] = $bank->cheque_date;
            $data_be['bank'] = $bank->bank;
            $data_be['document'] = $bank->document;
            $data_be['created_at'] = Carbon::now();
            Money_receipt_bank_edit_payment::insert($data_be);
            Money_receipt_bank_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->delete();
          }
        }

        if ($master->payment_type == 'bkash' || $master->payment_type == 'nagad' || $master->payment_type == 'racket') {
          $mobile = Money_receipt_mobile_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->first();
          if ($mobile) {
            $data_me = array();
            $data_me['edit_id'] = $edit_id;
            $data_me['company_id'] = $company_id;
            $data_me['receipt_no'] = $master->receipt_no;
            $data_me['transection_id'] = $mobile->transection_id;
            $data_me['sender_mobile'] = $mobile->sender_mobile;
            $data_me['receiver_mobile'] = $mobile->receiver_mobile;
            $data_me['document'] = $mobile->document;
            $data_me['created_at'] = Carbon::now();
            Money_receipt_mobile_edit_payment::insert($data_me);
            Money_receipt_mobile_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->delete();
          }
        }


        // update section

        /// data update in money receipt master table
        $data_m = array();
        $data_m['customer_id'] = $input['customer_id'];
        if (isset($input['auto_check'])) {
          $data_m['bill_status'] = 'updated';
        }else{
          $data_m['bill_status'] = 'null';
        }    
        $data_m['amount'] = str_replace(',','',$input['paid_amount']);        
        $data_m['money_receipt_type'] = $input['money_receipt_type'];
        $data_m['payment_type'] = $input['payment_type'];
        $data_m['purpose'] = $input['purpose'];
        $data_m['vat_deduct'] = str_replace(',','',$input['total_vat_deduct']);
        $data_m['ait_deduct'] = str_replace(',','',$input['total_ait_deduct']);
        $data_m['bad_debt'] = str_replace(',','',$input['total_bad_debt']);
        $data_m['total_undertable'] = str_replace(',','',$input['total_undertable']);
        $data_m['user_id'] = $user_id;            
        $data_m['status'] = $input['receipt_type'];
        $data_m['receipt_date'] = date_format(date_create($input['receipt_date']),"Y-m-d");
        $data_m['checked_by'] = NUll;
        $data_m['authorized_by'] = NUll;
        $data_m['updated_at'] = Carbon::now();
        $result_m = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update($data_m);
        
        if(isset($input['amount'])){
          foreach ($input['amount'] as $key => $value) {
            if (str_replace(',', '', $input['amount'][$key]) > 0 || str_replace(',', '', $input['bad_debt'][$key]) > 0) {
              $data_d = array();
              $data_d['receipt_no'] = $input['receipt_no'];
              $data_d['company_id'] = $company_id;
              $data_d['customer_id'] = $input['customer_id'];
              $data_d['bill_no'] = $input['bill_no'][$key];
              $data_d['vat_deduct'] = str_replace(',', '',$input['vat_deduct'][$key]);
              $data_d['ait_deduct'] = str_replace(',', '',$input['ait_deduct'][$key]);
              $data_d['bad_debt'] = str_replace(',','',$input['bad_debt'][$key]);
              $data_d['undertable'] = str_replace(',','',$input['undertable'][$key]);
              $data_d['amount'] = str_replace(',','',$input['amount'][$key]);              
              $data_d['created_at'] = Carbon::now();              
              $result_d = Money_receipt_detail::insert($data_d);           
            }
          }
        }    
          // bank payment data insert
        if ($input['payment_type'] == 'bank') {
          $data_bp = array();
          $data_bp['company_id'] = $company_id;
          $data_bp['receipt_no'] = $input['receipt_no'];
          $data_bp['cheque_no'] = $input['cheque_no'];
          $data_bp['cheque_date'] = date_format(date_create($input['cheque_date']),"Y-m-d");
          $data_bp['bank'] = $input['bank'];
          $data_bp['created_at'] = Carbon::now();
          $image = $input->file('document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $input['receipt_no'].'_'.$ran.'.'.$ext;
            $upload_path = "images/money_receipt/";
            $iamge_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_bp['document'] = $iamge_url;
            }
          }
          Money_receipt_bank_payment::insert($data_bp);
        }

          // mobile payment data insert
        if ($input['payment_type'] == 'bkash' || $input['payment_type'] == 'nagad' || $input['payment_type'] == 'racket') {
          $data_mp = array();
          $data_mp['company_id'] = $company_id;
          $data_mp['receipt_no'] = $input['receipt_no'];
          $data_mp['transection_id'] = $input['transection_id'];
          $data_mp['sender_mobile'] = $input['sender_mobile'];
          $data_mp['receiver_mobile'] = $input['receiver_mobile'];
          $data_mp['created_at'] = Carbon::now();
          $image = $input->file('mobile_document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $input['receipt_no'].'_'.$ran.'.'.$ext;
            $upload_path = "images/money_receipt/";
            $iamge_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_mp['document'] = $iamge_url;
            }
          }
          Money_receipt_mobile_payment::insert($data_mp);
        }          

        if ($result_m) {
          Toastr::success('Money receipt updated successfully','Updated');
          return back();
        }else{
          Toastr::warning('Money receipt updated fail','Fail');
          return back();
        }          
      }else{
        Toastr::warning('The money receipt already checked');
        return back();
      }
    }


    /// receipt delete function
    public function receipt_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $customer_id = $request->customer_id;
        $receipt_no = $request->receipt_no;
        $master = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $receipt_no)->first();
        
        if ($master->authorized_by == NUll && $master->edit_status == 'open') {          
          $data_em = array();
          $data_em['receipt_no'] = $master->receipt_no;
          $data_em['company_id'] = $company_id;
          $data_em['amount'] = $master->amount;
          $data_em['customer_id'] = $master->customer_id;
          $data_em['money_receipt_type'] = $master->money_receipt_type;
          $data_em['payment_type'] = $master->payment_type;
          $data_em['purpose'] = $master->purpose;
          $data_em['user_id'] = $master->user_id;
          $data_em['vat_deduct'] = $master->vat_deduct;
          $data_em['bad_debt'] = $master->bad_debt;
          $data_em['total_undertable'] = $master->total_undertable;
          $data_em['date'] = $master->date;
          $data_em['receipt_date'] = $master->receipt_date;
          $data_em['delete_user'] = $user_id;
          $data_em['created_at'] = Carbon::now();
          $result_em = Money_receipt_delete::insert($data_em);

          $details = Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $receipt_no)->get();

          foreach ($details as $key => $value) {
            $data_ed = array();
            $data_ed['receipt_no'] = $value->receipt_no;
            $data_ed['company_id'] = $company_id;
            $data_ed['customer_id'] = $value->customer_id;
            $data_ed['bill_no'] = $value->bill_no;
            $data_ed['vat_deduct'] = $value->vat_deduct;
            $data_ed['bad_debt'] = $value->bad_debt;
            $data_ed['undertable'] = $value->undertable;
            $data_ed['amount'] = $value->amount;
            $data_ed['created_at'] = Carbon::now();
            $result_ed = Money_receipt_delete_detail::insert($data_ed);             
            
            Money_receipt_detail::where('company_id', $company_id)->where('customer_id', $master->customer_id)->where('receipt_no', $master->receipt_no)->where('bill_no', $value->bill_no)->delete();
          }

          if ($master->payment_type == 'bank') {
            $bank = Money_receipt_bank_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->first();
            if ($bank) {
              $data_be = array();
              $data_be['company_id'] = $company_id;
              $data_be['receipt_no'] = $master->receipt_no;
              $data_be['cheque_no'] = $bank->cheque_no;
              $data_be['cheque_date'] = $bank->cheque_date;
              $data_be['bank'] = $bank->bank;
              $data_be['document'] = $bank->document;
              $data_be['created_at'] = Carbon::now();
              Money_receipt_bank_delete_payment::insert($data_be);
              Money_receipt_bank_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->delete();
            }
          }

          if ($master->payment_type == 'bkash' || $master->payment_type == 'nagad' || $master->payment_type == 'racket') {
            $mobile = Money_receipt_mobile_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->first();
            if ($mobile) {
              $data_me = array();
              $data_me['company_id'] = $company_id;
              $data_me['receipt_no'] = $master->receipt_no;
              $data_me['transection_id'] = $mobile->transection_id;
              $data_me['sender_mobile'] = $mobile->sender_mobile;
              $data_me['receiver_mobile'] = $mobile->receiver_mobile;
              $data_me['document'] = $mobile->document;
              $data_me['created_at'] = Carbon::now();
              Money_receipt_mobile_delete_payment::insert($data_me);
              Money_receipt_mobile_payment::where('company_id', $company_id)->where('receipt_no', $master->receipt_no)->delete();
            }
          }


          $result_m = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $receipt_no)->delete();
          if ($result_m) {            

            Toastr::success('Money receipt deleted successfully','Deleted');
            return back();
          }else{
            Toastr::warning('Money receipt deleted fail','Failed');
            return back();
          }
          
        }else{
          Toastr::warning('Money receipt deleted fail for this receipt was check','Failed');
          return back();
        }
    }



}
