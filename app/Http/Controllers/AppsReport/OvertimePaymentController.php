<?php

namespace App\Http\Controllers\AppsReport;

use Auth;
use App\Model\Client;
use App\Model\Employee;
use Illuminate\Http\Request;
use App\Model\Overtime_payment;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OvertimePaymentController extends Controller
{
    public function overtimePaymentReport()
    {
        $company_id = Auth::user()->company_id;
        $data['drivers'] = Employee::where('company_id',$company_id)->whereIn('department_id',['1005','1009'])->orderBy('first_name')->orderBy('last_name')->get();
        $data['payments'] = Overtime_payment::with('driver')->where('company_id',$company_id)->where(DB::raw("DATE_FORMAT(payment_date, '%Y-%m')"), date('Y-m'))->latest()->get();
        return view('apps_report.overtime_payment',$data);
    }

    // payment detail function
    public function paymentDetail($payment_id)
    {
        $company_id = Auth::user()->company_id;
        $payment = Overtime_payment::with('driver','bank_payment','mobile_payment','payment_detail','prepared','approved')->where('payment_id',$payment_id)->first();
        $result = '<div class="col-md-12">
            <p class="mb-0 font-weight-bold" >Payment ID: '.$payment->payment_id.'</p>
            <p class="mb-0 font-weight-bold" >Payment Date: '.date('F d,Y',strtotime($payment->payment_date)).'</p>
            <p class="mb-0 font-weight-bold" >Entry Date: '.date('F d,Y',strtotime($payment->created_at)).'</p>
            <p class="mb-0 font-weight-bold" >Driver: '.ucwords(strtolower($payment->driver->first_name)).' '.ucwords(strtolower($payment->driver->last_name)).'</p>
            <p class="mb-0 font-weight-bold" >Payment Method: '.$payment->payment_method.'</p>
        </div>
        <div class="col-md-12" >
            <table class="table table-hover table-striped table-bordered table-bg mb-2" >
                <thead class="bg-primary" >
                    <th class="align-middle" >SL</th>
                    <th class="align-middle" >Schedule ID</th>
                    <th class="align-middle" >Schedule Date</th>
                    <th class="align-middle" >Overtime</th>
                    <th class="align-middle" >Overtime Amount</th>
                    <th class="align-middle" >Payment Amount</th>
                </thead>
                <tbody>';
                    foreach ($payment->payment_detail as $key => $value) {
                        $result .= '<tr>
                            <td>'.++$key.'</td>
                            <td>'.$value->schedule_id.'</td>
                            <td>'.date('F d,Y',strtotime($value->schedule_date)).'</td>
                            <td class="text-right pr-3" >'.number_format($value->overtime,2).'</td>
                            <td class="text-right pr-3" >'.number_format($value->total_overtime_amount,2).'</td>
                            <td class="text-right pr-3" >'.number_format($value->overtime_amount,2).'</td>
                        </tr>';
                    }
                    $result .= '<tr class="font-weight-bold" >
                    <td class="text-right pr-2" colspan="5" >Total Payment:</td>
                    <td class="text-right pr-2" >'.number_format($payment->payment_amount,2).'</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-6 font-weight-bold text-uppercase">
            <span class="d-inline-block border-bottom border-dark" >Prepared By</span>
            <br>
            '.$payment->prepared->first_name.' '.$payment->prepared->last_name.' 
            <br>
            '.date('F d,Y',strtotime($payment->created_at)).'
        </div>
        <div class="col-md-6 text-right font-weight-bold">
            <span class="d-inline-block" >Approved By</span>
            <br>';
            if (isset($payment->approved)) {
                $result .= $payment->approved->first_name.' '.$payment->approved->last_name.' 
                <br>
                '.date('F d,Y',strtotime($payment->approve_time));
            }else{
                $result .= '----';
            }
        $result .= '</div>';
        return $result;
    }

    // payment unlock 
    public function paymentUnlock($payment_id)
    {
        $status = Overtime_payment::where('company_id',Auth::user()->company_id)->where('payment_id',$payment_id)->update(['status'=>0,'updated_at'=>now()]);
        if ($status) {
            return 1;
        }
        return 0;
    }


    // payment lock 
    public function paymentLock($payment_id)
    {
        $status = Overtime_payment::where('company_id',Auth::user()->company_id)->where('payment_id',$payment_id)->update(['status'=>1,'updated_at'=>now()]);
        if ($status) {
            return 1;
        }
        return 0;
    }

    // payment search function
    function paymentSearch(Request $request){
        $from_date = date_format(date_create($request->from_date), "Y-m-d");
        $to_date = date_format(date_create($request->to_date), "Y-m-d");
        if (isset($request->date) && isset($request->emp_id)) {
            $payments = Overtime_payment::with('driver')->where('company_id',Auth::user()->company_id)->where('driver_id',$request->emp_id)->whereBetween('payment_date',[$from_date,$to_date])->orderBy('payment_id')->get();
        }elseif(isset($request->date)){
            $payments = Overtime_payment::with('driver')->where('company_id',Auth::user()->company_id)->whereBetween('payment_date',[$from_date,$to_date])->orderBy('payment_id')->get();
        }elseif(isset($request->emp_id)){
            $payments = Overtime_payment::with('driver')->where('company_id',Auth::user()->company_id)->where('driver_id',$request->emp_id)->orderBy('payment_id')->get();
        }else{
            $payments = Overtime_payment::with('driver')->where('company_id',Auth::user()->company_id)->where(DB::raw("DATE_FORMAT(payment_date, '%Y-%m')"), date('Y-m'))->orderBy('payment_id')->get();
        }
        $result = '';
        if (count($payments)) {
            foreach($payments as $key=>$data) {    
                $id = "'$data->payment_id'";       
                $result .= '<tr>              
                    <td>'. ++$key .'</td>
                    <td>'. $data->payment_id .'</td>
                    <td>'. date('M d, Y', strtotime($data->payment_date)) .'</td>
                    <td>
                        '. ucwords(strtolower($data->driver->first_name)) .' '. ucwords(strtolower($data->driver->last_name)) .'
                    </td>
                    <td class="text-capitalize" >'. $data->payment_method .'</td>
                    <td class="test-right" >'. number_format($data->payment_amount,2) .'</td>
                    <td>';
                        if(isset($data->approve_by)){
                            $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';                       
                        }else{
                            $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>';
                        }
                        if($data->status){  
                            $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span> ';                  
                        }else{
                            $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span> ';                 
                        }
                    $result .= '</td>
                    <td>
                        <i class="fa fa-eye btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  onclick="detailsf('. $id .')" title="Payment details" ></i>';
                        if(Auth::user()->user_type == 'management'){
                            if($data->status == 0){
                                $result .= '<i class="fa fa-lock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  title="Click for lock payment" onclick="lockf('. $id .')" ></i>';
                            }else{
                                $result .= '<i class="fa fa-unlock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"   title="Click for unlock payment" onclick="unlockf('. $id .')"></i>';
                            }
                        }
                    $result .= '</td>
                </tr>';
            }
        }
        return $result;
    }
}
