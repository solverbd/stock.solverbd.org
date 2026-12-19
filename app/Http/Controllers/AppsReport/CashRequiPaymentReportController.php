<?php

namespace App\Http\Controllers\AppsReport;

use Auth;
use App\Model\Employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Cash_requisition_payment_bank;
use App\Model\Archive_cash_requisition_master;
use App\Model\Cash_requisition_payment_detail;
use App\Model\Cash_requisition_payment_master;
use App\Model\Cash_requisition_payment_mobile;

class CashRequiPaymentReportController extends Controller
{
    public function cash_requisition_payment_report()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $data['requisition'] = Cash_requisition_payment_master::with('employee')->where('company_id', $company_id)->where('count_date', date('Y-m'))->latest()->get();
        $data['employee'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
        $data['company_id'] = $company_id;
        return view('apps_report.cash_requisition_payment_report', $data);
    }

    public function cash_requisition_payment_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $request->payment_id;
      $master = Cash_requisition_payment_master::with('details')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
      $details = Cash_requisition_payment_detail::with('requisition_master')->where('company_id', $company_id)->where('payment_id', $payment_id)->get();
      $total = 0;
      $result = '<div class="col-md-12 ">
        <p class="p-0 m-0 font-weight-bold " >Entry Date:'.$master->created_at->format('d-m-Y').' </p>
        <p class="p-0 m-0 font-weight-bold " >Payment Date:'.date('d-m-Y', strtotime($master->payment_date)).' </p>
        <p class="p-0 m-0 font-weight-bold " >Payment NO: '.$master->payment_id.'</p>
        <table class="table table-hover table-striped" id="resultTable" >
          <thead class="bg-primary text-center" >
            <th class="align-middle" >SL#</th>
            <th class="align-middle" >Requisition Date</th>
            <th class="align-middle" >Requisition No</th>
            <th class="align-middle" >Requisition <br> Amount</th>
            <th class="align-middle" >Payment <br> Amount</th>
            <th class="align-middle" >No Need <br> Amount</th>
          </thead>
          <tbody>';                
            foreach ($details as $key => $value) {
              $req = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->first();   
              $id = "'$value->req_id'";              
              $result .= '<tr>
                <td>'.++$key.'</td>
                <td>'.date('d-m-Y',strtotime($req->req_date)).'</td>
                <td> <span onclick="RequisitonDetailsf('.$id.')" class="bg-primary"  >'.$value->req_id.'</span> </td>
                <td class="text-right pr-1" >'.number_format($value->requisition_master->net_amount,2).'</td>
                <td class="text-right pr-1" >'.number_format($value->amount,2).'</td>
                <td class="text-right pr-1" >'.number_format($value->no_need_amount,2).'</td>
              </tr>';
              $total += $value->amount;
            }
            $result .= '<tr class="font-weight-bold" >
              <td class="text-right" colspan="4" >Total</td>
              <td class="text-right pr-1" >'.number_format($total,2).'</td>
              <td class="text-right pr-1" >'.number_format($master->total_no_need_amount,2).'</td>
            </tr>
          </tbody>
        </table>
        <p class="p-0 m-0 font-weight-bold text-capitalize " >Payment method: '.$master->payment_method.'</p>';
        if ($master->payment_method == 'bank') {
          $bank = Cash_requisition_payment_bank::with('bank_account')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
          $result .= '<p class="p-0 m-0 font-weight-bold " >Bank Name: '.$bank->bank_account->bank_name.'</p>
          <p class="p-0 m-0 font-weight-bold " >Account Name: '.$bank->bank_account->account_name.'</p>
          <p class="p-0 m-0 font-weight-bold " >Account No: '.$bank->bank_account->account_no.'</p>
          <p class="p-0 m-0 font-weight-bold " >Cheque NO: '.$bank->cheque_no.'</p>
          <p class="p-0 m-0 font-weight-bold " >Cheque Date: '.$bank->cheque_date.'</p>';
        } else if ($master->payment_method == 'bkash' || $master->payment_method == 'nagad' || $master->payment_method == 'rocket') {
          $mobile = Cash_requisition_payment_mobile::with('account')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
          $result .= '<p class="p-0 m-0 font-weight-bold " >Account Name: '.$mobile->account->account_name.'</p>
          <p class="p-0 m-0 font-weight-bold " >Account No: '.$mobile->account->account_no.'</p>
          <p class="p-0 m-0 font-weight-bold " >Transection NO: '.$mobile->transection_id.'</p>';
        }
      $result .= '</div>';
      return $result;
    }

    public function cash_requisition_payment_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        if (isset($request->date) && isset($request->emp_id) && isset($request->payment_method)) {
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->where('payment_method', $request->payment_method)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->date) && isset($request->emp_id)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->date) && isset($request->payment_method)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('payment_method', $request->payment_method)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->emp_id) && isset($request->payment_method)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->where('payment_method', $request->payment_method)->latest()->get();
        }else if (isset($request->date)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->emp_id)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->latest()->get();
        }else if (isset($request->payment_method)){
          $master = Cash_requisition_payment_master::with('employee')->where('company_id',$company_id)->where('payment_method', $request->payment_method)->latest()->get();
        }else{
          $master = Cash_requisition_payment_master::with('employee')->where('company_id', $company_id)->where('count_date', date('Y-m'))->latest()->get();
        }
        $result = '';            
        if(count($master) > 0){
          foreach($master as $key=>$data){  
            $id = "'$data->payment_id'";
            $result .= '<tr>
              <td>'. ++$key .'</td>
              <td>'. $data->payment_id .'</td>
              <td>'. date('d-m-Y', strtotime($data->payment_date)) .'</td>
              <td>'. $data->employee->first_name .' '. $data->employee->last_name .'</td>
              <td class="text-capitalize" >'. $data->payment_type .'</td>
              <td class="text-capitalize" >'. $data->payment_method .'</td>
              <td>'. number_format($data->total_payment,2) .'</td>
              <td>';
                if($data->edit_status == 'open')
                  $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>';
                else
                  $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>';                  

                if($data->approve_by == null)
                  $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Pending</span>';
                else
                  $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';                        
              $result .= '</td>
              <td class="text-center" >';
              if(Auth::user()->user_type == 'management' && $data->edit_status == 'open'){
                $result .= '<i class="btn btn-sm btn-primary fa fa-lock" title="Click for Lock" onclick="lockf('.$id.')" ></i>';
              }elseif(Auth::user()->user_type == 'management' && $data->edit_status == 'locked'){
                $result .= '<i class="btn btn-sm btn-primary fa fa-unlock" title="Click for Unlock" onclick="unlockf('.$id.')" ></i>';
              }
              $result .= '<i class="btn btn-sm btn-primary fa fa-eye" title="Click for details" onclick="payment_detailsf('.$id.')" ></i>
              </td>
            </tr>';
          }
        } else {
          $result .= '<tr>
            <th colspan="12" class="text-center" >Result Not Found!!!</th>
          </tr>';
        }
        return $result;
    }

    public function cash_requisition_payment_lock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $result = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'locked']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }

    public function cash_requisition_payment_unlock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $result = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'open']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }

}
