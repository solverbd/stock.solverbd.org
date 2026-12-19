<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Workshop_payment;
use App\Model\Workshop_payment_detail;
use App\Model\Supplier;

use Toaster;
use Auth;
class WorkshopPaymentReportController extends Controller
{
    
      // workshop payment report function
  public function payment_report()
  {
    $company_id = Auth::user()->company_id;
    $data = [];
    $data['payment'] = Workshop_payment::where('company_id', $company_id)->where('date',date('Y-m'))->latest()->get();
    $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
    return view('report.workshop_payment_report', $data);
  }


    // supplier payment report search
  public function payment_search(Request $request)
  {
    $company_id = Auth::user()->company_id;     
    $from_date = date_format(date_create($request->from_date),"Y-m-d");
    $to_date = date_format(date_create($request->to_date),"Y-m-d"); 
    if (isset($request->date) && isset($request->payment_type) && isset($request->supplier_id)) {          
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
    }elseif(isset($request->date) && isset($request->payment_type)){ 
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
    }elseif(isset($request->date) && isset($request->supplier_id)){          
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
    }elseif(isset($request->payment_type) && isset($request->supplier_id)){
      
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->where('payment_type', $request->payment_type)->latest()->get();
    }elseif(isset($request->date)){
      
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();

    }elseif(isset($request->payment_type)){
      
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->latest()->get();
  
    }elseif(isset($request->supplier_id)){
      
      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->latest()->get();
  
    }else{

      $master = Workshop_payment::with('supplier')->where('company_id',$company_id)->latest()->get();
    }
    $result = '<table class="table table-hover table-striped table-bordered" id="resultTable">
      <thead class="bg-primary text-center" >                  
        <th>SL#</th>
        <th>Payment NO</th>
        <th>Payment Date</th>
        <th>Supplier</th>
        <th>Purpose</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Action</th> 
      </thead>
      <tbody >';
        foreach($master as $key=>$data){            
          $result .= '<tr>
            <td>'.++$key.'</td>
            <td>'.$data->payment_id.'</td>
            <td>'. date('F d, Y', strtotime($data->payment_date)) .'</td>
            <td>
              '.$data->supplier->company_name.'
              <input type="hidden" value="'.$data->supplier_id.'" class="supplier'.$data->payment_id.'" >
            </td>
            <td class="" >'.$data->purpose.'</td>
            <td class="test-right" >'.number_format($data->amount,2).'</td>
            <td>';
              if($data->checked_by == ''){
                $result .= '<span class="bg-secondary p-1" >Pending</span>';
              }else{
                $result .= '<span class="bg-primary p-1" >Authorized</span>';
              }               
            $result .= '</td>
            <td>
              <i class="fa fa-print btn btn-sm btn-primary" id="'.$data->payment_id.'" onclick="receipt_printf(id)" ></i>                        
              <i class="fa fa-eye btn btn-sm btn-primary" id="'.$data->payment_id.'" onclick="detailsf(id)" ></i>                      
            </td>
          </tr>';
        }          
      $result .= '</tbody>
    </table>';
    return $result;
  }





    // workshop payment details function
    public function payment_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment = Workshop_payment::with('supplier','bank')->where('company_id', $company_id)->where('payment_id',$request->payment_id)->first();
      $details = Workshop_payment_detail::with('bill')->where('company_id', $company_id)->where('payment_id',$request->payment_id)->get();
      $result = '<div class="row">
        <div class="col-md-6">
          <h6>Entry Date: '. $payment->created_at->format('F d,Y') .'</h6>
          <h6>Payment Date: '. date('F d, Y', strtotime($payment->payment_date)) .'</h6>          
          <h6>Workshop: '. ucwords(strtolower($payment->supplier->company_name)) .'</h6>          
          <h6>Requisition: '. $payment->req_id .'</h6>          
        </div>
        <div class="col-md-6">
          <h6>Payment NO: '.$payment->payment_id.'</h6>
          <h6 class="text-capitalize" >Payment Type: '.$payment->payment_type.'</h6>
          <h6>Supplier Receipt No: '.$payment->receipt_no.'</h6>
        </div>';
        if (strtolower($payment->payment_type) == 'bank' || strtolower($payment->payment_type) == 'bkash') {
          $result .= '<div class="col-md-4 font-weight-bold">
            Bank/Bkash: '.$payment->bank->bank_name.'
          </div>
          <div class="col-md-4 font-weight-bold">
            Cheque NO/Transaction ID: '.$payment->cheque_no.'
          </div>
          <div class="col-md-4 font-weight-bold">
            Cheque Date: '.$payment->cheque_date.'
          </div>';
        }
        $result .= '<div class="col-md-12">
          <table class="table table-hover table-striped" >
            <thead class="bg-primary text-center">
              <th>SL#</th>
              <th>Date</th>
              <th>Bill No</th>
              <th>Payment</th>
              <th>Deduct</th>
            </thead>
            <tbody>';
              foreach ($details as $key => $value) {
                $result .= '<tr>
                    <td>'.++$key.'</td>
                    <td>'.$value->bill->invoice_date.'</td>
                    <td>'.$value->workshop_bill_no.'</td>
                    <td class="text-right" >'.number_format($value->amount,2).'</td>
                    <td class="text-right" >'.number_format($value->deduct,2).'</td>
                  </tr>';
                }                   
                $result .= '<tr>
                  <th colspan="3" class="text-right" >Total</th>
                  <th class="text-right" >'.number_format($payment->amount,2).'</th>
                  <th class="text-right" >'.number_format($payment->deduct,2).'</th>
                </tr>
            </tbody>
          </table>
        </div>
      </div>';
      return $result;
    }


      // payment check function
    public function payment_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $request->payment_id;
      $check = Workshop_payment::where('company_id', $company_id)->where('payment_id',$payment_id)->first();
      if (($check->checked_by != null || $check->checked_by > 0) && ($check->authorized_by != null || $check->authorized_by != '')) {
        return 1;
      }else{
        return 0;
      }
    }



    public function payment_print($payment_id)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Workshop_payment::with('supplier')->where('company_id', $company_id)->where('payment_id',$payment_id)->first();
      $data['details'] = Workshop_payment_detail::with('bill')->where('company_id', $company_id)->where('payment_id',$payment_id)->get();     
      return view('report.workshop_payment_receipt_print',$data);
    }





}
