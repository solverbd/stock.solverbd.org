<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Employee;
use App\Model\Bank_account;
use App\Model\Tada_payment_bank;
use App\Model\Tada_master;
use App\Model\Archive_tada_master;
use App\Model\Tada_payment_detail;
use App\Model\Tada_payment_master;
use App\Model\Tada_payment_mobile;
use App\Model\Mobile_banking_account;
use App\Model\Archive_tada_detail_view;

use Carbon\Carbon;
use Toastr;
use Auth;

class TadaPaymentReportController extends Controller
{
    public function tada_payment_report()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $data['tada'] = Tada_payment_master::with('employee')->where('company_id', $company_id)->where('count_date', date('Y-m'))->latest()->get();
        $data['employee'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
        $data['company_id'] = $company_id;
        return view('apps_report.tada_payment_report', $data);
    }

    public function tada_payment_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $user_type = Auth::user()->user_type;
        $master = Tada_payment_master::with('details')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
        $result = '';
        $result .= '<div class="col-md-12 ">
            <p class="p-0 m-0 font-weight-bold " >Entry Date:'.$master->created_at->format('d-m-Y').' </p>
            <p class="p-0 m-0 font-weight-bold " >Date:'.date('d-m-Y', strtotime($master->payment_date)).' </p>
            <p class="p-0 m-0 font-weight-bold " >Payment NO: '.$master->payment_id.'</p>
            <table class="table table-hover table-striped" id="resultTable" >
              <thead class="bg-primary text-center" >
                <th class="align-middle" >SL#</th>
                <th class="align-middle" >Tada Date</th>
                <th class="align-middle" >Payment Date</th>
                <th class="align-middle" >Tada No</th>
                <th class="align-middle" >Details</th>
                <th class="align-middle" >Amount</th>
              </thead>
              <tbody>';                
                foreach ($master->details as $key => $value) { 
                    $tada = Archive_tada_master::where('company_id', $company_id)->where('tada_id', $value->tada_id)->first();                 
                    $tada_details = Archive_tada_detail_view::where('company_id', $company_id)->where('tada_id', $value->tada_id)->get();                 
                    $result .= '<tr>
                        <td>'.++$key.'</td>
                        <td>'.date('F d, Y', strtotime($tada->tada_date)).'</td>
                        <td>'.date('F d, Y', strtotime($master->payment_date)).'</td>
                        <td>'.$value->tada_id.'</td>
                        <td>'; 
                            foreach ($tada_details as $key => $tadde) {
                                $result .= '<p class="mb-0" >'.$tadde->purpose_name.' - '.$tadde->details.' - '.number_format($tadde->amount,2).'</p>';
                            }
                        $result.= '</td>
                        <td class="text-right pr-4" >'.number_format($value->amount,2).'</td>
                    </tr>';
                }
            $result .= '</tbody>
            </table>
            <p class="p-0 m-0 font-weight-bold text-capitalize " >Payment method: '.$master->payment_method.'</p>';
              if ($master->payment_method == 'bank') {
                $bank = Tada_payment_bank::with('bank_account')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
                $result .= '<p class="p-0 m-0 font-weight-bold " >Bank Name: '.$bank->bank_account->bank_name.'</p>
                <p class="p-0 m-0 font-weight-bold " >Account Name: '.$bank->bank_account->account_name.'</p>
                <p class="p-0 m-0 font-weight-bold " >Account No: '.$bank->bank_account->account_no.'</p>
                <p class="p-0 m-0 font-weight-bold " >Cheque NO: '.$bank->cheque_no.'</p>
                <p class="p-0 m-0 font-weight-bold " >Cheque Date: '.$bank->cheque_date.'</p>';
              } else if ($master->payment_method == 'bkash' || $master->payment_method == 'nagad' || $master->payment_method == 'rocket') {
                $mobile = Tada_payment_mobile::with('account')->where('company_id', $company_id)->where('payment_id', $payment_id)->first();
                $result .= '<p class="p-0 m-0 font-weight-bold " >Account Name: '.$mobile->account->account_name.'</p>
                <p class="p-0 m-0 font-weight-bold " >Account No: '.$mobile->account->account_no.'</p>
                <p class="p-0 m-0 font-weight-bold " >Transection NO: '.$mobile->transection_id.'</p>';
              }
          $result .= '</div>';
        return $result;
    }

    public function tada_payment_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");

        if (isset($request->date) && isset($request->emp_id) && isset($request->payment_method)) {
          $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->where('payment_method', $request->payment_method)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->date) && isset($request->emp_id)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->date) && isset($request->payment_method)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('payment_method', $request->payment_method)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->emp_id) && isset($request->payment_method)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->where('payment_method', $request->payment_method)->latest()->get();
        }else if (isset($request->date)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->whereBetween('payment_date', [$from_date, $to_date])->latest()->get();
        }else if (isset($request->emp_id)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('emp_id', $request->emp_id)->latest()->get();
        }else if (isset($request->payment_method)){
            $master = Tada_payment_master::with('employee')->where('company_id',$company_id)->where('payment_method', $request->payment_method)->latest()->get();
        }else{
            $master = Tada_payment_master::with('employee')->where('company_id', $company_id)->where('count_date', date('Y-m'))->latest()->get();
        }

            
            if(count($master) > 0){
                foreach($master as $key=>$data){                
                
                    echo '<tr>
                      <td>'. ++$key .'</td>
                      <td>'. $data->payment_id .'</td>
                      <td>'. date('d-m-Y', strtotime($data->payment_date)) .'</td>
                      <td>'. $data->employee->first_name .' '. $data->employee->middle_name .' '. $data->employee->last_name .'</td>
                      <td class="text-capitalize" >'. $data->payment_type .'</td>
                      <td class="text-capitalize" >'. $data->payment_method .'</td>
                      <td>'. number_format($data->total_payment,2) .'</td>
                      <td>';
                        if($data->edit_status == 'open')
                          echo '<span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>';
                        else
                          echo '<span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>';
                    

                        if($data->approve_by == null)
                          echo '<span class="bg-warning p-1 mb-1 d-inline-block" >Pending</span>';
                        else
                          echo '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
                        
                      echo '</td>
                      <td class="text-center" >';
                        if(Auth::user()->user_type == 'management' && $data->edit_status == 'open'){
                          echo '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Lock" onclick="lockf(id)" id = "'. $data->payment_id .'" >Locked</span>';
                        }

                        if(Auth::user()->user_type == 'management' && $data->edit_status == 'locked'){
                          echo '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Unlock" onclick="unlockf(id)" id = "'. $data->payment_id .'" >Unlock</span>';
                        }

                        echo '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for details" onclick="payment_detailsf(id)" id = "'. $data->payment_id .'">Details</span>
                      </td>
                    </tr>';
                }
            } else {
                echo '<tr>
                  <th colspan="12" class="text-center" >Result Not Found!!!</th>
              </tr>';
            }
    }

    public function tada_payment_lock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $result = Tada_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'locked']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }


    public function tada_payment_unlock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $payment_id = $request->payment_id;
        $result = Tada_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'open']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }
    
    
    
    // tada payment report print function
    public function tada_payment_report_print(Request $request)
    {
        $data = [];
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $company_id = Auth::user()->company_id;
        $data['employees'] = Tada_payment_master::with('employee')->where('company_id', $company_id)->whereBetween('payment_date', [$from_date, $to_date])->groupBy('emp_id')->get();
        $data['company_id'] = $company_id;
        $data['form_date'] = $request->form_date;
        $data['to_date'] = $request->to_date;
        return view('apps_report.tada_payment_report', $data);
    }
    
}


