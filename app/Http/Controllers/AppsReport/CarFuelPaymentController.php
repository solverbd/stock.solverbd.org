<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Car_fuel_payment;
use App\Model\Employee;
use App\Model\Cash_req_purpose;

use Auth;
use Carbon\Carbon;
use Toastr;
use DB;

class CarFuelPaymentController extends Controller
{
    

    // payment report function
    public function paymentReport()
    {
        $company_id = Auth::user()->company_id;
        $data['payments'] = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where(DB::raw("DATE_FORMAT(payment_date, '%Y-%m')"), date('Y-m'))->latest()->get();
        $data['employees'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('last_name')->select('emp_id','first_name','last_name')->get();
        // $data['purposes'] = Cash_req_purpose::where('company_id', $company_id)->where('status',1)->orderBy('name')->select('purpose_type_id','name')->get();
        return view('apps_report.car_fuel_payment_report',$data);
    }

    // payment details function
    public function paymentDetails(Request $input)
    {
        $payment_id = $input['payment_id'];
        $company_id = Auth::user()->company_id;
        $payment = Car_fuel_payment::with('employee','purpose','approved_employee','mobile_payment','bank_payment')->where('company_id', $company_id)->where('payment_id',$payment_id)->first();
        $result = '';
        $result .= '<div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Employee: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.ucwords(strtolower($payment->employee->first_name)).' '.ucwords(strtolower($payment->employee->last_name)).'" ></div>
              </div>
            </div> 
            <div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Purpose: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.ucwords(strtolower($payment->purpose->name)).'" ></div>
              </div>
            </div> 
            <div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Payment Type: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control text-capitalize" readonly="true" value="'.$payment->payment_type.'" ></div>
              </div>
            </div>               
            <div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Payment ID: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.$payment->payment_id.'" ></div>
              </div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Payment Date: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.date('F d,Y', strtotime($payment->payment_date)).'" ></div>
              </div>
            </div>            
            <div class="col-xl-6 col-md-6 col-sm-6 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Entry Date: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.$payment->created_at->format('F d,Y').'" ></div>
              </div>
            </div>   
            <div class="col-xl-12 col-md-12 col-sm-12 col-12">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold mb-0 d-block">Note: </label>
                <div class="d-block font-weight-bold " ><input type="text" class="form-control text-capitalize" readonly="true" value="'.$payment->note.'" ></div>
              </div>
            </div>';
            if ($payment->payment_type == 'bank') {
               $result .= '<div class="col-xl-6 col-md-6 col-sm-6 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Bank Account: </label>
                    <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.ucwords(strtolower($payment->bank_payment->bank->bank_name)).';    '.ucwords(strtolower($payment->bank_payment->bank->account_name)).';   '.$payment->bank_payment->bank->account_no.'" ></div>
                  </div>
                </div>         
                <div class="col-xl-3 col-md-3 col-sm-3 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Transection ID: </label>
                    <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.$payment->bank_payment->transaction_id.'" ></div>
                  </div>
                </div>         
                <div class="col-xl-3 col-md-3 col-sm-3 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Document: </label>
                    <a href="/'.$payment->bank_payment->image.'" target="_blank" class="text-dark font-weight-bold border-bottom border-dark" >View Image</a>
                  </div>
                </div>';
            }elseif($payment->payment_type != 'cash'){
                $result .= '<div class="col-xl-4 col-md-4 col-sm-4 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Send Account: </label>
                    <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.ucwords(strtolower($payment->mobile_payment->account->account_name)).' - '.$payment->mobile_payment->account->account_no.'" ></div>
                  </div>
                </div>         
                <div class="col-xl-3 col-md-3 col-sm-3 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Received Account: </label>
                    <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.$payment->mobile_payment->receiver_mobile.'" ></div>
                  </div>
                </div>         
                <div class="col-xl-3 col-md-3 col-sm-3 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Transection ID: </label>
                    <div class="d-block font-weight-bold " ><input type="text" class="form-control " readonly="true" value="'.$payment->mobile_payment->transection_id.'" ></div>
                  </div>
                </div>         
                <div class="col-xl-2 col-md-2 col-sm-2 col-12">
                  <div class="form-group mb-1">
                    <label for="" class="font-weight-bold mb-0 d-block">Document: </label>
                    <a href="/'.$payment->mobile_payment->image.'" target="_blank" class="text-dark font-weight-bold border-bottom border-dark" >View Image</a>
                  </div>
                </div>';
            }        
            $result .= '<div class="col-md-12">
              <div class="form-row text-right mb-1">
                <label for="" class="font-weight-bold col-10">Payment Amount:</label>
                <div class="col-2 pr-5 font-weight-bold" >'.number_format($payment->total_amount,2).'</div>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-row text-right mb-1">
                <label for="" class="font-weight-bold col-10">Cash Out Charge:</label>
                <div class="col-2 pr-5 font-weight-bold" >'.number_format($payment->cashout_charge,2).'</div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-row text-right mb-1">
                <label for="" class="font-weight-bold col-10">Transaction Fee:</label>
                <div class="col-2 pr-5 font-weight-bold" >'.number_format($payment->transaction_fee,2).'</div>
              </div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-6 col-6 mt-2">
              <div class="form-group mb-1">
                <label for="" class="font-weight-bold d-block mb-0">Status:</label>';
                if($payment->approve_by == null){
                  $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Pending</span>';
                }else{
                  $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Approved</span>';
                }                
              $result .= '</div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-6 col-6 mt-2 text-right">
              <div class="form-group mb-1 mr-5">
                <label for="" class="font-weight-bold d-block mb-0"><span class="d-inline-block border-bottom border-dark" >Approve By</span></label>';
                if (isset($payment->approved_employee)) {
                    $result .= '<span class="font-weight-bold" >
                        '.ucwords(strtolower($payment->approved_employee->first_name)).' '.ucwords(strtolower($payment->approved_employee->last_name)).'
                        <br>
                        '.date('M d,Y h:i:s a', strtotime($payment->approve_time)).'
                    </span>';
                }
             $result .= '</div>
        </div>';
        return $result;
    }

    // payment lock function
    public function paymentLock(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $input->payment_id;
      $result = Car_fuel_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'locked','updated_at'=>Carbon::now()]);
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }

        // payment unlock function
    public function paymentUnlock(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $payment_id = $input->payment_id;
      $result = Car_fuel_payment::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['edit_status'=>'open','updated_at'=>Carbon::now()]);
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }

    // payment search function
    public function paymentSearch(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($input['from_date']), 'Y-m-d');
      $to_date = date_format(date_create($input['to_date']), 'Y-m-d'); 
      if (isset($input['date']) && isset($input['emp_id']) && isset($input['payment_type'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('emp_id',$input['emp_id'])->where('payment_type',$input['payment_type'])->whereBetween('payment_date',[$from_date,$to_date])->latest()->get();
      }elseif (isset($input['date']) && isset($input['emp_id'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('emp_id',$input['emp_id'])->whereBetween('payment_date',[$from_date,$to_date])->latest()->get();
      }elseif (isset($input['date']) && isset($input['payment_type'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('payment_type',$input['payment_type'])->whereBetween('payment_date',[$from_date,$to_date])->latest()->get();
      }elseif (isset($input['emp_id']) && isset($input['payment_type'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('emp_id',$input['emp_id'])->where('payment_type',$input['payment_type'])->latest()->get();
      }elseif (isset($input['date'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->whereBetween('payment_date',[$from_date,$to_date])->latest()->get();
      }elseif (isset($input['emp_id'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('emp_id',$input['emp_id'])->latest()->get();
      }elseif (isset($input['payment_type'])) {
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->where('payment_type',$input['payment_type'])->latest()->get();
      }else{
        $payments = Car_fuel_payment::with('employee','purpose')->where('company_id',$company_id)->whereBetween('payment_date', [$from_date,$to_date])->latest()->get();
      }
 
      $result = '';
      $result .= '<table class="table table-striped table-hover" id="resultTable" >
        <thead class="align-middle bg-primary" >
          <th class="align-middle "  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Payment ID</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>';
        foreach($payments as $key=>$data){
          $id = "'$data->payment_id'";
          $result .= '<tr>
            <td>'. ++$key .'</td>
            <td>'. $data->payment_id .'</td>
            <td>'. date('d-m-Y', strtotime($data->payment_date)) .'</td>
            <td>'. ucwords(strtolower($data->employee->first_name )) .' '. ucwords(strtolower($data->employee->last_name)) .'</td>
            <td class="text-capitalize" >'. $data->payment_type .'</td>
            <td>'. number_format($data->total_amount,2) .'</td>
            <td>';
              if($data->edit_status == 'open'){
                $result .= '<span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Unlock</span>';                
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Locked</span>';
              }           

              if($data->approve_by == null){
                $result .= '<span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Pending</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Approved</span>';
              }            
            $result .= '</td>
            <td class="text-center" >';
              if(Auth::user()->user_type == 'management' && $data->edit_status == 'open'){
                $result .= '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Lock" onclick="lockf('.$id.'" >
                  <i class="fa fa-lock" ></i>
                </span>';
              }

              if(Auth::user()->user_type == 'management' && $data->edit_status == 'locked'){
                $result .= '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Unlock" onclick="unlockf('.$id.')" ><i class="fa fa-unlock" ></i></span>';
              } 
              $result .= '<span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for details" onclick="payment_detailsf('.$id.')" ><i class="fa fa-eye" ></i></span>              
            </td>
          </tr>';
        }
        $result .= '</tbody>
      </table>';
      return $result;
    }
}
