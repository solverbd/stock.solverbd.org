<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Purchase_master;
use App\Model\Supplier;
use App\Model\Supplier_payment;
use App\Model\Supplier_payment_detail;
use App\Model\Workshop_bill_master;

use Auth;
use Toastr;
class SupplierReportController extends Controller
{
    

    public function supplier_due_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['company_id'] = $company_id;      
      $purchase_supplier = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->groupBy('supplier_id')->select('supplier_id')->pluck('supplier_id')->toArray();          
      $workshop_supplier = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount','>',0)->groupBy('supplier_id')->select('supplier_id')->pluck('supplier_id')->toArray();          
      $data['suppliers'] = Supplier::where('company_id', $company_id)->whereIn('supplier_id',$purchase_supplier)->orWhereIn('supplier_id',$workshop_supplier)->orderBy('company_name')->get();
      $data['purchase_due'] = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->sum('due_amount'); 
      $data['workshop_due'] = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount','>',0)->sum('due_amount'); 
      return view('report.supplier_due_report',$data);
    }




    public function supplier_due_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $net_purchase = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->where('supplier_id', $request->supplier_id)->sum('due_amount');
      $net_workshop = Workshop_bill_master::where('company_id', $company_id)->where('due_amount','>',0)->whereNotNull('approved_by')->where('supplier_id', $request->supplier_id)->sum('due_amount');
      $supplier = Supplier::where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->select('company_name')->first();
      $id = "'$request->supplier_id'";
      $result = '';
      $result .= '<table class="table table-hover table-bordered" id="resultTable">
          <thead class="bg-primary text-center">              
            <th class="align-middle">SL#</th>
            <th class="align-middle" >Supplier</th>
            <th class="align-middle" >Purchase Due</th>                   
            <th class="align-middle" >Workshop Due</th>                   
            <th class="align-middle">Action</th> 
        </thead>
        <tbody>
          <tr>
            <td class="text-center" >1</td>
            <td class="text-capitalize" >'. strtolower($supplier->company_name) .'</td>
            <td class="text-right pr-2" >'. number_format($net_purchase,2) .'</td>
            <td class="text-right pr-2" >'. number_format($net_workshop,2) .'</td>
            <td class="pl-0 pr-0 text-center" >
              <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')" style="font-size: 10px;" >Details</button>                
            </td>                                   
          </tr>
        </tbody>
      </table>';
      return $result;
    }





    public function supplier_due_details(Request $request)
    {
      
      $company_id = Auth::user()->company_id;
      $purchases = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->where('supplier_id', $request->supplier_id)->get();
      $workshops = Workshop_bill_master::where('company_id', $company_id)->where('due_amount','>',0)->whereNotNull('approved_by')->where('supplier_id', $request->supplier_id)->get();
      $supplier = Supplier::where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->select('company_name','address')->first();
      $result = '';
      $result .= '<h5 class="text-capitalize" >'.strtolower($supplier->company_name).' ('.$supplier->address.')</h5>
        <nav ">
          <div class="nav nav-tabs mb-2" id="nav-tab" role="tablist">
            <a class="nav-link active font-weight-bold text-dark" id="purchase_due-tab" data-toggle="tab" href="#purchase_due" role="tab" aria-controls="nav-home" aria-selected="true">Purchase Due Details</a>
            <a class="nav-link font-weight-bold text-dark" id="nav-profile-tab" data-toggle="tab" href="#workshop_due" role="tab" aria-controls="workshop_due" aria-selected="false">Workshop Due Details</a>
          </div>
        </nav>
      <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="purchase_due" role="tabpanel" aria-labelledby="purchase_due-tab">
          <table class="table table-hover table-striped" >
            <thead class="bg-primary text-center">
              <th class="align-middle">SL#</th>
              <th class="align-middle">Invoice Date</th>
              <th class="align-middle">Lot No</th>
              <th class="align-middle">Invoice No</th>
              <th class="align-middle">Net Amount</th>
              <th class="align-middle">Paid Amount</th>
              <th class="align-middle">Due Amount</th>
            </thead>
            <tbody>';
              foreach ($purchases as $keyp => $data) {
                $result .= '<tr>
                  <td class="text-center" >'.++$keyp.'</td>
                  <td class="" >'.date('F d, Y', strtotime($data->supplier_invoice_date)).'</td>
                  <td class="" >'.$data->lot_no.'</td>
                  <td class="" >'.$data->supplier_invoice.'</td>
                  <td class="text-right pr-2" >'.number_format($data->net_amount,2).'</td>
                  <td class="text-right pr-2" >'.number_format($data->paid_amount,2).'</td>
                  <td class="text-right pr-2" >'.number_format($data->due_amount,2).'</td>
                </tr>';
              }
              if (count($purchases) == 0) {
                $result .= '<tr>
                  <td class="text-center font-weight-bold" colspan="7" >Purchase Due Bill Not Found!!!</td>
                </tr>';
              }              
            $result .= '</tbody>
          </table>
        </div>
        <div class="tab-pane fade " id="workshop_due" role="tabpanel" aria-labelledby="workshop_due-tab">
          <table class="table table-hover table-striped" >
            <thead class="bg-primary text-center">
              <th class="align-middle">SL#</th>
              <th class="align-middle">Invoice Date</th>
              <th class="align-middle">Workshop Bill No</th>
              <th class="align-middle">Invoice No</th>
              <th class="align-middle">Net Amount</th>
              <th class="align-middle">Paid Amount</th>
              <th class="align-middle">Due Amount</th>
            </thead>
            <tbody>';
              foreach ($workshops as $keyw => $dataw) {
                $result .= '<tr>
                  <td class="text-center" >'.++$keyw.'</td>
                  <td class="" >'.date('F d, Y', strtotime($dataw->invoice_date)).'</td>
                  <td class="" >'.$dataw->workshop_bill_no.'</td>
                  <td class="" >'.$dataw->invoice_no.'</td>
                  <td class="text-right pr-2" >'.number_format($dataw->net_amount,2).'</td>
                  <td class="text-right pr-2" >'.number_format($dataw->paid_amount,2).'</td>
                  <td class="text-right pr-2" >'.number_format($dataw->due_amount,2).'</td>
                </tr>';
              }
              if (count($workshops) == 0) {
                $result .= '<tr>
                  <td class="text-center font-weight-bold" colspan="7" >Workshop Due Bill Not Found!!!</td>
                </tr>';
              }              
            $result .= '</tbody>
          </table>
        </div>
      </div>';
      return $result;
    }




    // supplier payment report function
    public function supplier_payment_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['company_id'] = $company_id;
      $data['payment'] = Supplier_payment::where('company_id', $company_id)->latest()->limit(100)->get();
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      return view('report.supplier_payment_report', $data);

    }



    public function supplier_payment_search(Request $request)
    {
      $company_id = Auth::user()->company_id;     
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");       


        if (isset($request->date) && isset($request->payment_type) && isset($request->supplier_id)) {
          
          $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();

        }elseif(isset($request->date) && isset($request->payment_type)){ 

          $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();

        }elseif(isset($request->date) && isset($request->supplier_id)){
          
          $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();

        }elseif(isset($request->payment_type) && isset($request->supplier_id)){
          
          $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->where('payment_type', $request->payment_type)->latest()->get();
        }elseif(isset($request->date)){
          
      $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();

        }elseif(isset($request->payment_type)){
          
      $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->latest()->get();
      
        }elseif(isset($request->supplier_id)){
          
      $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->latest()->get();
      
        }else{

          $master = Supplier_payment::with('supplier')->where('company_id',$company_id)->latest()->get();
        }


        echo '<table class="table table-hover table-bordered" id="receiptTable">
        <thead class="bg-primary text-center" >
          <tr>                   
            <th class="align-middle" >SL#</th>
            <th class="align-middle" >Payment NO</th>
            <th class="align-middle" >Payment Date</th>
            <th class="align-middle" >Supplier</th>
            <th class="align-middle" >Purpose</th>
            <th class="align-middle" >Amount</th>
            <th class="align-middle" >Status</th>
            <th class="align-middle" >Action</th>                    
          </tr>
        </thead>
        <tbody class="all_data">';
        foreach($master as $key=>$data){            
            echo '<tr>
              <td>'.++$key.'</td>
              <td>'.$data->payment_id.'</td>
              <td>'.date('F d,Y', strtotime($data->receipt_date)).'</td>
              <td>
                '.$data->supplier->company_name.'
                <input type="hidden" value="'.$data->supplier_id.'" class="supplier'.$data->payment_id.'" >
              </td>
              <td class="" >'.$data->purpose.'</td>
              <td class="test-right" >'.number_format($data->amount,2).'</td>
              <td>';
                if($data->checked_by == ''){
                  echo '<span class="bg-secondary p-1" >Pending</span>';
                }else{
                  echo '<span class="bg-primary p-1" >Authorized</span>';
                }
               
              echo '</td>
              <td>
                <i class="fa fa-print btn btn-sm btn-primary" id="'.$data->payment_id.'" onclick="receipt_printf(id)" ></i>                        
                <i class="fa fa-eye btn btn-sm btn-primary" id="'.$data->payment_id.'" onclick="detailsf(id)" ></i>                      
              </td>

            </tr>';
        }
          
       echo '</tbody>
      </table>';
    }



    // supplier payment details function
    public function payment_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment = Supplier_payment::with('supplier','bank','user','checked')->where('company_id', $company_id)->where('payment_id',$request->payment_id)->first();
      $details = Supplier_payment_detail::with('bill')->where('company_id', $company_id)->where('payment_id',$request->payment_id)->get();
      $result = '<div class="row">
        <div class="col-md-6">
          <h6>
            Payment Date: '.date('F d,Y', strtotime($payment->receipt_date)).' <br>
            Entry Date: '.$payment->created_at->format('F d,Y').'
          </h6>
          <h6>Supplier Receipt No: '.$payment->receipt_no.'</h6>
        </div>
        <div class="col-md-6">
          <h6>Payment NO: '.$payment->payment_id.'</h6>
          <h6 class="text-capitalize" >Payment Type: '.$payment->payment_type.'</h6>
          <h6 class="text-capitalize" >Requisition No: '.$payment->req_id.'</h6>
        </div>';
        if (strtolower($payment->payment_type) == 'bank') {
          $result .= '<div class="col-md-6 font-weight-bold">
            Bank: '.ucwords(strtolower($payment->bank->bank_name)).'
          </div>
          <div class="col-md-6 font-weight-bold">
            Cheque/Deposite/Transaction NO: '.$payment->cheque_no.'
          </div>
          <div class="col-md-6 font-weight-bold">
            Cheque/Deposite/Transaction Date: '.$payment->cheque_date.'
          </div>';
        }
        $result .= '<div class="col-md-12">
          <table class="table table-hover table-striped table-bg" >
            <thead class="bg-primary text-center" >
              <th class="align-middle" >SL#</th>
              <th class="align-middle" >Bill Date</th>
              <th class="align-middle" >Lot No</th>
              <th class="align-middle" >Payment</th>
              <th class="align-middle" >Deduct</th>
            </thead>
            <tbody>';
              foreach ($details as $key => $value) {
                $id = "'$value->lot_no'";
                $result .= '<tr>
                  <td>'.++$key.'</td>
                  <td>'.date('F d,Y', strtotime($value->bill->supplier_invoice_date)).'</td>
                  <td><span class="bg-success" onclick="purchaseDetailsf('.$id.')">'.$value->lot_no.'</span></td>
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
        <div class="col-md-12 font-weight-bold mt-2">
          <div class="left d-inline float-left w-50">
            <p class="text-center">
              <span class="d-inline-block border-bottom border-dark" >Prepared By</span> 
              <br>
              <span class="d-inline-block" >'.ucwords(strtolower($payment->user->first_name)).' '.ucwords(strtolower($payment->user->last_name)).'</span>
              <br>
              <span class="d-inline-block" >'.$payment->created_at->format('M d,Y h:i a').'</span>
            </p>
          </div>
          <div class="left d-inline float-right w-50">
            <p class="text-center">
              <span class="d-inline-block border-bottom border-dark" >Authorized By</span>
              <br>';
              if (isset($payment->checked)) {
                $result .= '<span class="d-inline-block" >'.ucwords(strtolower($payment->checked->first_name)).' '.ucwords(strtolower($payment->checked->last_name)).'</span>
                <br>';
                if (isset($payment->checked_time)) {
                  $result .= '<span class="d-inline-block" >'.date('M d,Y h:i a', strtotime($payment->checked_time)).'</span>';
                }else{
                  $result .= '<span class="d-inline-block" >-----</span>';
                }                
              }              
            $result .= '</p>
          </div>
        </div>
      </div>';
      return $result;
    }


    public function supplier_payment_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $request->payment_id;
      $check = Supplier_payment::where('company_id', $company_id)->where('payment_id',$payment_id)->first();
      if ($check->checked_by != null || $check->checked_by > 0) {
        echo 1;
      }else{
        echo 0;
      }
    }


    public function supplier_payment_print($payment_id)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Supplier_payment::with('supplier')->where('company_id', $company_id)->where('payment_id',$payment_id)->first();
      $data['details'] = Supplier_payment_detail::with('bill')->where('company_id', $company_id)->where('payment_id',$payment_id)->get();     
      return view('report.supplier_payment_receipt_print',$data);
    }
    
    
    
          // supplier due report print function
    public function print_all_due_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['company_id'] = $company_id;
      
      $purchase_supplier = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->groupBy('supplier_id')->select('supplier_id')->pluck('supplier_id')->toArray();
      $workshop_supplier = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount','>',0)->groupBy('supplier_id')->select('supplier_id')->pluck('supplier_id')->toArray();
      $data['suppliers'] = Supplier::where('company_id', $company_id)->whereIn('supplier_id',$purchase_supplier)->orWhereIn('supplier_id',$workshop_supplier)->orderBy('company_name')->get();

      $data['purchase_due'] = Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->sum('due_amount'); 
      $data['workshop_due'] = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount','>',0)->sum('due_amount'); 
      
      return view('report.supplier_due_report_print',$data);
    }

    


}
