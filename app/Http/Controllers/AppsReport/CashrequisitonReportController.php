<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\Cash_req_purpose;
use App\Model\Cash_requisition_master;
use App\Model\Archive_cash_requisition_master;
use App\Model\Archive_cash_requisition_detail;
use App\Model\Cash_requisition_payment_master;
use App\Model\Cash_requisition_payment_detail;
use Carbon\Carbon;
use Toastr;
use Auth;
use Illuminate\Support\Facades\DB;

class CashrequisitonReportController extends Controller
{

    public function cash_requisition_report()
    {
        $dbName = DB::connection('mysql4')->getDatabaseName();
        $company_id = Auth::user()->company_id;
        // $data['requisition'] = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->groupBy('emp_id')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('last_name')->get();
        $data['req_purpose'] = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','cash_requisition')->orderBy('name')->get();
        $data['company_id'] = $company_id;
        $data['requisition'] = DB::connection('mysql4')->table('archive_cash_requisition_masters')
            ->select('archive_cash_requisition_masters.company_id','archive_cash_requisition_masters.emp_id','employee.name as employeeName',
                DB::raw("(SELECT SUM(paidReq.paid_amount) FROM archive_cash_requisition_masters AS paidReq WHERE archive_cash_requisition_masters.emp_id = paidReq.emp_id)  AS paidAmount"),
                DB::raw("(SELECT SUM(officeReq.net_amount) FROM archive_cash_requisition_masters as officeReq WHERE archive_cash_requisition_masters.emp_id = officeReq.emp_id AND officeReq.requisition_type = 'office_expenses_requisition' AND officeReq.approve_by IS NULL AND officeReq.status != 2) as officePendingAmount"),
                DB::raw("(SELECT SUM(purchaseReq.due_amount) FROM archive_cash_requisition_masters AS purchaseReq WHERE archive_cash_requisition_masters.emp_id = purchaseReq.emp_id AND purchaseReq.approve_by IS NULL AND purchaseReq.status != 2 AND purchaseReq.requisition_type = 'Individual') AS purchasePendingAmount"),
                DB::raw("(SELECT SUM(overReq.over_payment) FROM archive_cash_requisition_masters AS overReq WHERE archive_cash_requisition_masters.emp_id = overReq.emp_id AND overReq.over_payment_approve IS NULL AND overReq.status != 2) AS overPendingAmount"),
                DB::raw("(SELECT SUM(approveReq.due_amount) FROM archive_cash_requisition_masters AS approveReq WHERE archive_cash_requisition_masters.emp_id = approveReq.emp_id AND approveReq.approve_by IS NOT NULL AND approveReq.status != 2) AS paymentPendingAmount"),
                DB::raw("(SELECT SUM(hold.due_amount) FROM archive_cash_requisition_masters AS hold WHERE archive_cash_requisition_masters.emp_id = hold.emp_id AND hold.status = 2) AS holdAmount")
            )
            ->leftJoin($dbName.'.users as employee','archive_cash_requisition_masters.emp_id','employee.emp_id')
            ->orderBy('employee.name')
            ->groupBy('emp_id')
            ->get();
        $data['net_total_paid'] = 0;
        $data['officenet_approve_pending'] = 0;
        $data['net_approve_pending'] = 0;
        $data['net_over_pending'] = 0;
        $data['net_payment_pending'] = 0;
        $data['net_hold_amount'] = 0;
        return view('apps_report.cash_requisition_report', $data);
    }

    // cash requisiton details function
    public function cash_requisiton_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $requisition = Archive_cash_requisition_master::with('employee', 'factory')->where('company_id',$company_id)->where('req_id',$request->req_id)->first();
        $details = Archive_cash_requisition_detail::with('purpose', 'factory')->where('company_id', $company_id)->where('req_id', $request->req_id)->get();
        $result = '<div class="col-md-12 px-0">
            <h4>Employee: '.$requisition->employee->first_name.' '.$requisition->employee->last_name.'</h4>
            <h4 class="text-capitalize">Factory: ';
            if (isset($requisition->factory)) {
              $result .= strtolower($requisition->factory->company_name);
            }else{
              $result .= '---';
            }
            $result .= '</h4>
            <p class="m-0 p-0 font-weight-bold" >Requisition ID: '.$requisition->req_id.'</p>
            <p class="m-0 p-0 font-weight-bold" >Requisition Date: '. date('F d, Y', strtotime($requisition->req_date)) .'</p>
            <p class="m-0 p-0 font-weight-bold" >Entry Date: '. $requisition->created_at->format('F d, Y') .'</p>
            <p class="m-0 p-0 font-weight-bold text-capitalize" >Requisition Type: '. str_replace("_"," ",$requisition->requisition_type) .'</p>
        </div>';
        $result .='<table class="table table-hover table-striped">
            <thead class="align-middle bg-primary">
                <tr>
                    <th class="align-middle text-center" style="width: 50px;">SL#</th>
                    <th class="align-middle">Purpose</th>
                    <th class="align-middle">Details</th>
                    <th class="align-middle text-center">Amount</th>
                </tr>
            </thead>
            <tbody >';
            $total_amount = 0;
            foreach ($details as $key => $value) {
                $result .= '<tr>
                    <td class="align-middle text-center">'.++$key.'</td>
                    <td class="align-middle text-capitalize">';
                        if (isset($value->purpose)) {
                            $result .= strtolower($value->purpose->name);
                        }else{
                            $result .= '----';
                        }
                    $result .= '</td>
                    <td class="align-middle">'.$value->details.'</td>
                    <td class="align-middle text-right">'.number_format($value->amount,2).'</td>
                </tr>';
                $total_amount += $value->amount;
            }
                $result .= '<tr class="font-weight-bold" >
                    <td colspan="3" class="align-middle font-weight-bold text-right">Total Amount</td>
                    <td class="align-middle text-right">'.number_format($total_amount, 2).'</td>
                </tr>
                <tr class="font-weight-bold" >
                    <td colspan="3" class="align-middle font-weight-bold text-right">(+)Extra Payment</td>
                    <td class="align-middle text-right">'.number_format($requisition->over_payment, 2).'</td>
                </tr>
                <tr class="font-weight-bold" >
                    <td colspan="3" class="align-middle font-weight-bold text-right">(-)Return Amount</td>
                    <td class="align-middle text-right">'.number_format($requisition->return_amount, 2).'</td>
                </tr>
                <tr class="font-weight-bold" >
                    <td colspan="3" class="align-middle font-weight-bold text-right">Grand Amount</td>
                    <td class="align-middle text-right">'.number_format((($total_amount + $requisition->over_payment) - $requisition->return_amount), 2).'</td>
                </tr>
            </tbody>
        </table>';
        return $result;
    }

    // cash requisiton approve function
    public function cash_requisiton_approve(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
        if(isset($request->approve_type)){
            foreach ($request->req_id as $req_id) {
                $cash = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->first();
                $data = array();
                $data['over_payment_approve'] = $emp_id;
                $data['net_amount'] = $cash->net_amount + $cash->over_payment;
                $data['due_amount'] = $cash->due_amount + $cash->over_payment;
                $data['updated_at'] = Carbon::now();
                if ($cash->requisition_type == 'office_expenses_requisition') {
                    $data['due_amount'] = 0;
                    $data['paid_amount'] = $cash->paid_amount + $cash->over_payment;
                }
                Cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
                $update = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
            }
        }else{
            foreach ($request->req_id as $key => $value) {
                $req_id = $request['req_id'][$key];
                $cash = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->first();
                $data = array();
                $data['approve_by'] = $emp_id;
                $data['approve_status'] = 1;
                $data['approve_time'] = Carbon::now();
                $data['updated_at'] = Carbon::now();
                if ($cash->requisition_type == 'office_expenses_requisition') {
                    $data['due_amount'] = 0;
                    $data['paid_amount'] = $cash->net_amount;
                }
                Cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
                $update = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
            }
        }
        if ($update) {
            Toastr::success('Cash Requisition approved successfully','Success');
            return back();
        }else{
            Toastr::warning('Cash Requisition approved fail','Fail');
            return back();
        }
    }


    // cash requisiton non approve/unauthorized function
    public function cash_requisiton_non_approve(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $emp_id = Auth::user()->emp_id;

        foreach ($request->req_id as $key => $value) {
            $req_id = $request['req_id'][$key];
            $cash = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->first();
            $data = array();
            $data['approve_by'] = NULL;
            $data['approve_status'] = 0;
            $data['updated_at'] = Carbon::now();
            if ($cash->requisition_type == 'office_expenses_requisition') {
                $data['due_amount'] = $cash->net_amount;
                $data['paid_amount'] = 0;
            }
            Cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
            $update = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $req_id)->update($data);
        }
        
        if ($update) {
            return 1;
        }else{
            return 0;
        }
    }

    // paid cash requisiton details function
    public function paid_cash_requisition_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $details_emp_id = $request->details_emp_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        $requisition_type = $request->requisition_type;
        if (isset($input['from_date']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('employee', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('paid_amount','>',0)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['from_date'])){
            $requisitions = Archive_cash_requisition_master::with('employee', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->where('paid_amount','>',0)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['requisition_type'])){
            $requisitions = Archive_cash_requisition_master::with('employee', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('requisition_type', $requisition_type)->where('paid_amount','>',0)->groupBy('req_id')->latest()->get();

        }else{
            $requisitions = Archive_cash_requisition_master::with('employee', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('paid_amount','>',0)->groupBy('req_id')->latest()->get();
        }
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $details_emp_id)->first();

        $result = '';
        $result .= '<div class="col-md-12">
            <h4 class="my-2">Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
            <table class="table table-hover table-striped" id="resultTable">
                <thead class="bg-primary">
                    <tr>
                      <th class="align-middle text-center">SL#</th>
                      <th class="align-middle">Requisition ID</th>
                      <th class="align-middle">Factory</th>
                      <th class="align-middle">Requisition Date</th>
                      <th class="align-middle">Payment Date</th>
                      <th class="align-middle text-center">Net Amount</th>
                      <th class="align-middle text-center">Paid Amount</th>
                      <th class="align-middle text-center">Due Amount</th>
                      <th class="align-middle text-center">Status</th>
                    </tr>
                </thead>
                <tbody>';
                if (count($requisitions) > 0) {
                    foreach ($requisitions as $key => $value) {   
                        $detail = Cash_requisition_payment_detail::where('company_id', $company_id)->where('req_id', $value->req_id)->first();  
                        if (isset($detail)) {
                            $payment = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $detail->payment_id)->first();
                            $payment_date = date('M d, Y', strtotime($payment->payment_date));
                        }else{
                            $payment_date = '---';
                        }
                        $result .= '<tr>
                            <td class="align-middle text-center">'.++$key.'</td>
                            <td class="align-middle">'.$value->req_id.'</td>
                            <td class="align-middle text-capitalize">';
                                if (isset($value->factory)) {
                                  $result .= strtolower($value->factory->company_name);
                                }else{
                                  $result .= '---';
                                }
                            $result .= '</td>
                            <td class="align-middle">'. date('M d, Y', strtotime($value->req_date)) .'</td>
                            <td class="align-middle">'. $payment_date .'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->net_amount,2).'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->paid_amount,2).'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->due_amount,2).'</td>
                            <td class="align-middle text-center">
                                <span class="bg-primary p-2 text-white">Paid</span>
                            </td>
                        </tr>';
                    }
                }else{
                    $result .= '<tr>
                        <th colspan="9" class="text-center">Requisition Not Found!!!</th>
                    </tr>';
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }


    // approve pending cash requisiton details function
    public function pending_cash_requisition_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $details_emp_id = $request->details_emp_id;
        $user_type = Auth::user()->user_type;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        $requisition_type = $request->type;

        if (isset($input['from_date'])) {
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->whereNull('approve_by')->where('status','!=',2)->latest()->get();       

        }else{
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('requisition_type', $requisition_type)->whereNull('approve_by')->where('status','!=',2)->latest()->get();  
        }
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $details_emp_id)->first();
        $result = '';
        $result .= '<div class="col-md-12">
            <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
            <h4 class="text-uppercase text-center"><span class="d-inline-block border-bottom border-dark border-2" >'.str_replace("_", " ", $requisition_type).'</span></h4>
        </div>
        <div class="col-md-12">
            <table class="table table-hover table-striped" id="resultTable">
                <thead class="bg-primary">
                    <tr>
                        <th class="align-middle text-center">SL#</th>
                        <th class="align-middle" style="width:155px;">Requisition ID</th>
                        <th class="align-middle">Factory</th>
                        <th class="align-middle">Date</th>
                        <th class="align-middle text-center">Net Amount</th>
                        <th class="align-middle text-center">Due Amount</th>
                        <th class="align-middle text-center">Image</th>
                        <th class="align-middle text-center">Status</th>
                        <th class="align-middle p-0 text-center" style="width:85px">                          
                          <label for="all" class="font-weight-bold">Select All</label>
                          <input type="checkbox" id="all" class="all_check ml-1" onclick="all_selectf()">
                        </th>
                    </tr>
                </thead>
                <tbody>';
                if (count($requisitions) > 0) {
                    foreach($requisitions as $key => $value) {
                        if($value->image){
                            $image = $value->image;
                        }else{
                            $image = '';
                        }
                        $result .= '<tr>
                            <td class="align-middle text-center">'.++$key.'</td>
                            <td class="align-middle p-0">'.$value->req_id.'</td>
                            <td class="align-middle text-capitalize">';
                                if (isset($value->factory)) {
                                  $result .= strtolower($value->factory->company_name);
                                }else{
                                  $result .= '---';
                                }
                            $result .= '</td>
                            <td class="align-middle">Req. Date: '. date('M d, Y', strtotime($value->req_date)) .'
                              <br>
                              Entry Date: '. $value->created_at->format('M d, Y') .'
                            </td>
                            <td class="align-middle text-right pr-4">'.number_format($value->net_amount,2).'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->due_amount,2).'</td>
                            <td class="align-middle text-center">
                              <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)">
                            </td>
                            <td class="align-middle text-center">';
                            if($value->status == 2 ){
                                $result .= '<span class="bg-warning text-white p-1 mb-1 d-inline-block" title="This payment is hold" >Hold</span>';
                            }
                            if($value->approve_by == null || $value->approve_by == '' ){
                                $result .= '<span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Req. approve pending">Approve Pending</span>
                                <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Req. payment pending">Payment Pending</span>';
                            }else{
                                $result .= '<span class="bg-primary text-white p-1 mb-1 d-inline-block" title="Req. approved">Approved</span>
                                <span class="bg-secondary  text-white p-1 mb-1 d-inline-block" title="Req. paid pending">Payment Pending</span>';
                            }
                            $result .= '</td>
                            <td class="align-middle text-center">
                                <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->req_id.'"></i>';

                            if(($value->approve_by == null || $value->approve_by == '') && $user_type == 'management'){
                                $result .=  '<input type="checkbox" class="check ml-2" name="req_id[]" value="'.$value->req_id.'" >';
                            }else{
                                $result .= '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="">';
                            }
                            $result .= '</td>
                        </tr>';
                    }
                }else{
                    $result .= '<tr>
                        <th colspan="9" class="text-center">Requisition Not Found!!!</th>
                    </tr>';
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }

    // over payment approve pending cash requisiton details function
    public function overPaymentApprovePendig(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $details_emp_id = $request->details_emp_id;
        $user_type = Auth::user()->user_type;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        if (isset($input['from_date'])) {
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('over_payment','>',0)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->whereNull('over_payment_approve')->where('status','!=',2)->latest()->get();       
        }else{
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('over_payment','>',0)->where('emp_id',$details_emp_id)->whereNull('over_payment_approve')->where('status','!=',2)->latest()->get();  
        }
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $details_emp_id)->first();
        $result = '<div class="col-md-12">
            <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
            <input type="hidden" name="approve_type" value="overPayment" >
        </div>
        <div class="col-md-12 table-bg">
            <table class="table table-hover table-striped table-bordered " id="resultTable">
                <thead class="bg-primary text-center">
                    <tr>
                        <th class="align-middle p-1">SL#</th>
                        <th class="align-middle p-1" style="width:110px;">Requisition ID</th>
                        <th class="align-middle p-1">Factory</th>
                        <th class="align-middle p-1" style="width: 130px;">Date</th>
                        <th class="align-middle p-1">Requisition Amount</th>
                        <th class="align-middle p-1">Requisition<br>Due<br>Amount</th>
                        <th class="align-middle p-1">Extra<br>Payment<br>Amount</th>
                        <th class="align-middle p-1">Image</th>
                        <th class="align-middle p-1">Status</th>
                        <th class="align-middle p-1" style="width:85px">                          
                          <label for="all" class="font-weight-bold">Select All</label>
                          <input type="checkbox" id="all" class="all_check ml-1" onclick="all_selectf()">
                        </th>
                    </tr>
                </thead>
                <tbody>';
                if (count($requisitions) > 0) {
                    foreach($requisitions as $key => $value) {
                        $result .= '<tr>
                            <td class="align-middle text-center">'.++$key.'</td>
                            <td class="align-middle px-0">'.$value->req_id.'</td>
                            <td class="align-middle text-capitalize px-1">';
                                if (isset($value->factory)) {
                                  $result .= strtolower($value->factory->company_name);
                                }else{
                                  $result .= '---';
                                }
                            $result .= '</td>
                            <td class="align-middle px-1">Req: '. date('d-m-Y', strtotime($value->req_date)) .'
                              <br>
                              Entry: '. $value->created_at->format('d-m-Y') .'
                            </td>
                            <td class="align-middle text-right px-1">'.number_format($value->net_amount,2).'</td>
                            <td class="align-middle text-right px-1">'.number_format($value->due_amount,2).'</td>
                            <td class="align-middle text-right px-1">'.number_format($value->over_payment,2).'</td>
                            <td class="align-middle text-center">
                              <img src="http://solverapps.solverbd.com/'.$value->image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)">
                            </td>
                            <td class="align-middle text-center px-1">';
                            if($value->status == 2 ){
                                $result .= '<span class="bg-warning text-white p-1 mb-1 d-inline-block" title="This payment is hold" >Hold</span>';
                            }
                            if($value->over_payment_approve == null){
                                $result .= '<small class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Requisition extra payment approve pending">Extra Payment Approve Pending</small>
                                <small class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Requisition payment pending">Payment Pending</small>';
                            }else{
                                $result .= '<small class="bg-primary text-white p-1 mb-1 d-inline-block" title="Requisition extra payment approved">Extra Payment Approved</small>
                                <small class="bg-secondary  text-white p-1 mb-1 d-inline-block" title="Requisition paid pending">Payment Pending</small>';
                            }
                            $result .= '</td>
                            <td class="align-middle text-center px-1">
                                <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->req_id.'"></i>';
                            if($value->over_payment_approve == null && $user_type == 'management'){
                                $result .=  '<input type="checkbox" class="check ml-2" name="req_id[]" value="'.$value->req_id.'" >';
                            }else{
                                $result .= '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="">';
                            }
                            $result .= '</td>
                        </tr>';
                    }
                }else{
                    $result .= '<tr>
                        <th colspan="10" class="text-center">Requisition Not Found!!!</th>
                    </tr>';
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }

    // payment pending cash requisiton details function
    public function payment_pending_cash_requisition(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $details_emp_id = $request->details_emp_id;
        $user_type = Auth::user()->user_type;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        $requisition_type = $request->requisition_type;

        if (isset($input['from_date']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->whereNotNull('approve_by')->where('due_amount','>',0)->where('status','!=',2)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['from_date'])){
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->whereNotNull('approve_by')->where('due_amount','>',0)->where('status','!=',2)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['requisition_type'])){
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('requisition_type', $requisition_type)->whereNotNull('approve_by')->where('due_amount','>',0)->where('status','!=',2)->groupBy('req_id')->latest()->get();

        }else{
            $requisitions = Archive_cash_requisition_master::with('factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereNotNull('approve_by')->where('due_amount','>',0)->where('status','!=',2)->groupBy('req_id')->latest()->get();
        }
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $details_emp_id)->first();
        $result = '';
        $result .= '<div class="col-md-12">
            <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
        </div>
        <div class="col-md-12">
            <table class="table table-hover table-striped" id="resultTable">
                <thead class="bg-primary">
                    <tr>
                        <th class="align-middle text-center">SL#</th>
                        <th class="align-middle" style="width:155px;">Requisition ID</th>
                        <th class="align-middle">Factory</th>
                        <th class="align-middle">Date</th>
                        <th class="align-middle text-center">Net Amount</th>
                        <th class="align-middle text-center">Due Amount</th>
                        <th class="align-middle text-center">Image</th>
                        <th class="align-middle text-center">Status</th>
                        <th class="align-middle p-0 text-center">Action <br>
                          <input type="checkbox" id="all" class="all_check" onclick="all_selectf()">
                          <label for="all" class="font-weight-bold">Select All</label>
                        </th>
                    </tr>
                </thead>
                <tbody>';
                if (count($requisitions) > 0) {
                    foreach($requisitions as $key => $value) {
                        if($value->image){
                            $image = $value->image;
                        }else{
                            $image = '';
                        }
                        $result .= '<tr>
                            <td class="align-middle text-center">'.++$key.'</td>
                            <td class="align-middle p-0" >'.$value->req_id.'</td>
                            <td class="align-middle text-capitalize">';
                                if (isset($value->factory)) {
                                  $result .= strtolower($value->factory->company_name);
                                }else{
                                  $result .= '---';
                                }
                            $result .= '</td>
                            <td class="align-middle">Req. Date: '. date('M d, Y', strtotime($value->req_date)) .'
                              <br>
                              Entry Date: '. $value->created_at->format('M d, Y') .'
                            </td>
                            <td class="align-middle text-right pr-4">'.number_format($value->net_amount,2).'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->due_amount,2).'</td>
                            <td class="align-middle text-center">
                              <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)">
                            </td>
                            <td class="align-middle text-center">';
                                if($value->status == 2 ){
                                    $result .=  '<span class="bg-warning text-white p-1 mb-1 d-inline-block" title="This payment is hold">Hold</span>';
                                }
                                if($value->approve_by == null || $value->approve_by == '' ){
                                    $result .= '<span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Req. approve pending">Approve Pending</span>
                                    <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Req. approve pending">Payment Pending</span>';
                                }else{
                                    $result .= '<span class="bg-primary text-white p-1 mb-1 d-inline-block" title="Req. approve pending">Approved</span>
                                    <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Req. paid pending">Payment Pending</span>';
                                }
                            $result .= '</td>
                            <td class="align-middle text-center">
                                <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->req_id.'"></i>';
                                if(($value->approve_by != null || $value->approve_by != '') && $user_type == 'management'){
                                    $result .=  '<input type="checkbox" class="check ml-2" name="req_id[]" value="'.$value->req_id.'" >';
                                }else{
                                    $result .= '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="">';
                                }
                            $result .= '</td>
                        </tr>';
                    }
                }else{
                    $result .= '<tr>
                        <th colspan="9" class="text-center">Requisition Not Found!!!</th>
                    </tr>';
                }
                $result .= '</tbody>
            </table>
            </div>';

        return $result;
    }


      // pending cash requisiton details function
    public function hold_payment_cash_requisiton(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $details_emp_id = $request->details_emp_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        $requisition_type = $request->requisition_type;

        if (isset($input['from_date']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('hold', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('status',2)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['from_date'])){
            $requisitions = Archive_cash_requisition_master::with('hold', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->whereBetween('req_date', [$from_date, $to_date])->where('status',2)->groupBy('req_id')->latest()->get();

        }elseif(isset($input['requisition_type'])){
            $requisitions = Archive_cash_requisition_master::with('hold', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('requisition_type', $requisition_type)->where('status',2)->groupBy('req_id')->latest()->get();

        }else{
            $requisitions = Archive_cash_requisition_master::with('hold', 'factory')->where('company_id',$company_id)->where('emp_id',$details_emp_id)->where('status',2)->groupBy('req_id')->latest()->get();
        }
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $details_emp_id)->first();
        $result = '';
        $result .= '<div class="col-md-12">
            <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
        </div>
        <div class="col-md-12">
            <table class="table table-hover table-striped" id="resultTable">
                <thead class="bg-primary">
                    <tr>
                        <th class="align-middle text-center">SL#</th>
                        <th class="align-middle" style="width:155px;">Requisition ID</th>
                        <th class="align-middle">Factory</th>
                        <th class="align-middle">Date</th>
                        <th class="align-middle text-center">Net Amount</th>
                        <th class="align-middle text-center">Due Amount</th>
                        <th class="align-middle text-center">Image</th>
                        <th class="align-middle text-center">Status</th>
                        <th class="align-middle p-0 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>';
                if (count($requisitions) > 0) {
                    foreach ($requisitions as $key => $value) {                  
                        $result .= '<tr>
                            <td class="align-middle text-center">'.++$key.'</td>
                            <td class="align-middle p-0">'.$value->req_id.'</td>
                            <td class="align-middle text-capitalize">';
                                if (isset($value->factory)) {
                                  $result .= strtolower($value->factory->company_name);
                                }else{
                                  $result .= '---';
                                }
                            $result .= '</td>
                            <td class="align-middle">Req. Date: '. date('M d, Y', strtotime($value->req_date)) .'
                              <br>
                              Entry Date: '. $value->created_at->format('M d, Y') .'
                            </td>
                            <td class="align-middle text-right pr-4">'.number_format($value->net_amount,2).'</td>
                            <td class="align-middle text-right pr-4">'.number_format($value->due_amount,2).'</td>
                            <td class="align-middle text-center">
                                <img src="http://solverapps.solverbd.com/'.$value->image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)">
                            </td>
                            <td class="align-middle text-center">';
                            if($value->status == 2 ){
                                $result .= '<span class="bg-warning text-white p-1 mb-1 d-inline-block" title="This payment is hold" >Hold</span>';
                            }
                            if($value->approve_by == null || $value->approve_by == '' ){
                                $result .= '<span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Requisition approve pending">Approve Pending</span>
                                <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Requisition approve pending" >Payment Pending</span>';
                            }else{
                                $result .= '<span class="bg-primary text-white p-1 mb-1 d-inline-block" title="Requisition approve pending">Approved</span>
                                <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Requisition paid pending">Payment Pending</span>';
                            }
                            $result .=  '</td>
                            <td class="align-middle text-center">
                                <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->req_id.'"></i>';
                            $result .= '</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="font-weight-bold">Hold Note: '.$value->hold->note.'</td>
                        </tr>';
                    }
                }else{
                    $result .= '<tr>
                        <th colspan="9" class="text-center">Requisition Not Found!!!</th>
                    </tr>';
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }



    public function search_cash_requisition(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_type = Auth::user()->user_type;
        $input = $request->all();

        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $emp_id = $request->emp_id;
        $requisition_type = $request->requisition_type;

        if (isset($input['from_date']) && isset($input['emp_id']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $emp_id)->where('requisition_type', $requisition_type)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }elseif (isset($input['from_date']) && isset($input['emp_id'])) {
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $emp_id)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }elseif (isset($input['from_date']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }elseif (isset($input['emp_id']) && isset($input['requisition_type'])) {
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->where('emp_id', $emp_id)->where('requisition_type', $requisition_type)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }elseif(isset($input['from_date'])){
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->whereBetween('req_date', [$from_date, $to_date])->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
             
        }elseif(isset($input['emp_id'])){
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->where('emp_id', $emp_id)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }elseif(isset($input['requisition_type'])){
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->where('requisition_type', $requisition_type)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }else{
            $requisitions = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->groupBy('emp_id')->orderBy('req_date', 'desc')->get();
            
        }       

        $net_total_paid = 0;
        $officenet_approve_pending = 0;
        $net_approve_pending = 0;
        $net_payment_pending = 0;
        $net_hold_amount = 0; 
        $result = '<table class="table table-striped table-hover" id="requisitionSearchTable">
            <thead class="align-middle bg-primary text-center">
                <th class="align-middle text-center" style="width: 50px;">SL#</th>
                <th class="align-middle">Employee</th>
                <th class="align-middle text-center">Total Paid<br>Amount</th>
                <th class="align-middle text-center">Office Not<br>Approve Amount</th>
                <th class="align-middle text-center">Individual Not<br>Approve Amount</th>
                <th class="align-middle text-center">Approve Not<br>Payment Amount</th>
                <th class="align-middle text-center">Hold Amount</th> 
            </thead>';
        if (count($requisitions) > 0) {
            $result .= '<tbody>';
            foreach($requisitions as $key=>$data){                  
                if (isset($input['from_date']) && isset($input['requisition_type'])) {
                    $total_paid = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->sum('paid_amount');
                    $office_approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','office_expenses_requisition')->sum('due_amount');
                    $approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                    $payment_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status','!=', 2)->sum('due_amount');
                    $hold_amount = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->where('status',2)->sum('due_amount');
                }elseif(isset($input['from_date'])){
                    $total_paid = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $data->emp_id)->sum('paid_amount');
                    $office_approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','office_expenses_requisition')->sum('due_amount');
                    $approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                    $payment_pending = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status','!=', 2)->sum('due_amount');
                    $hold_amount = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date', [$from_date, $to_date])->where('emp_id', $data->emp_id)->where('status',2)->sum('due_amount');
                }elseif(isset($input['requisition_type'])){
                    $total_paid = Archive_cash_requisition_master::where('company_id',$company_id)->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->sum('paid_amount');
                    $office_approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','office_expenses_requisition')->sum('due_amount');
                    $approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                    $payment_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status','!=', 2)->sum('due_amount');
                    $hold_amount = Archive_cash_requisition_master::where('company_id',$company_id)->where('requisition_type', $requisition_type)->where('emp_id', $data->emp_id)->where('status',2)->sum('due_amount');
                }else{
                    $total_paid = Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->sum('paid_amount');
                    $office_approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','office_expenses_requisition')->sum('due_amount');
                    $approve_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNull('approve_by')->where('status','!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                    $payment_pending = Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status','!=', 2)->sum('due_amount');
                    $hold_amount = Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->where('status',2)->sum('due_amount');
                }

                $net_total_paid += $total_paid;
                $officenet_approve_pending += $office_approve_pending;
                $net_approve_pending += $approve_pending;
                $net_payment_pending += $payment_pending;
                $net_hold_amount += $hold_amount;
            
                $result .= '<tr>
                    <td class="align-middle text-center">'. ++$key .'</td>';
                    if ($data->employee) {
                        $result .= '<td class="align-middle">'. $data->employee->first_name .' '. $data->employee->last_name .'</td>';
                    }else{
                        $result .= '<td class="align-middle">----</td>';
                    }
                    $result .= '<td ';
                    if ($user_type == 'management' || $user_type == 'accountant' || $user_type == 'senior_manager') {
                        $result .= 'onclick="paid_detailsf('. $data->emp_id .')"';
                    }
                    $result .= 'class="align-middle text-right pr-4" title="Click for paid details show">
                        <span class="border-bottom border-primary">'. number_format($total_paid,2) .'</span>
                    </td>
                    <td ';
                        if ($user_type == 'management' || $user_type == 'accountant' || $user_type == 'senior_manager') {
                            $result .= 'onclick="offcieApprove_pendingf('. $data->emp_id .')"';
                        }
                        $result .= ' class="align-middle text-right pr-4" title="Click for approve pending details show">
                        <span class="border-bottom border-primary">'. number_format($office_approve_pending,2) .'</span>
                    </td>
                    <td ';
                        if ($user_type == 'management' || $user_type == 'accountant' || $user_type == 'senior_manager') {
                            $result .= 'onclick="approve_pendingf('. $data->emp_id .')"';
                        }
                        $result .= ' class="align-middle text-right pr-4" title="Click for approve pending details show">
                        <span class="border-bottom border-primary">'. number_format($approve_pending,2) .'</span>
                    </td>
                    <td ';
                    if ($user_type == 'management' || $user_type == 'accountant' || $user_type == 'senior_manager') {
                        $result .= 'onclick="payment_pendingf('. $data->emp_id .')"';
                    }
                    $result .= 'class="align-middle text-right pr-4" title="Click for payment pending show">
                        <span class="border-bottom border-primary">'. number_format($payment_pending,2) .'</span>
                    </td>
                    <td ';
                    if ($user_type == 'management' || $user_type == 'accountant' || $user_type == 'senior_manager') {
                        $result .= 'onclick="hold_paymentf('. $data->emp_id .')"';
                    }
                    $result .= 'class="align-middle text-right pr-4" title="Click for hold payment show">
                        <span class="border-bottom border-primary">'. number_format($hold_amount,2) .'</span>
                    </td>
                </tr>';
            }
            $result .= '</tbody>
                <tfoot class="font-weight-bold bg-info">
                    <td></td>
                    <td class="text-right pr-2">Total Amount</td>
                    <td class="text-right pr-3">'. number_format($net_total_paid,2) .'</td>
                    <td class="text-right pr-3">'. number_format($officenet_approve_pending,2) .'</td>
                    <td class="text-right pr-3">'. number_format($net_approve_pending,2) .'</td>
                    <td class="text-right pr-3">'. number_format($net_payment_pending,2) .'</td>
                    <td class="text-right pr-3">'. number_format($net_hold_amount,2) .'</td>
                </tfoot>';
        }
        $result .= '</table>';

        return $result;
    }


    // pending payment print function payment_pending_print
    public function payment_pending_print()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $emp_id = Employee::where('company_id', $company_id)->where('status', 0)->select('emp_id')->pluck('emp_id')->toArray();
        $data['requisitions'] = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->whereNotIn('emp_id', $emp_id)->where('due_amount', '>', 0)->where('status', '!=', 2)->whereNotNull('approve_by')->where('requisition_type','Individual')->groupBy('emp_id')->get();
        $data['net_due'] = Archive_cash_requisition_master::with('employee')->whereNotIn('emp_id', $emp_id)->where('company_id', $company_id)->whereNotNull('approve_by')->where('status', '!=', 2)->where('requisition_type','Individual')->sum('due_amount');
        $data['company_id'] = $company_id;
        return view('apps_report.cash_requisition_pending_payment_print', $data);
    }
   
}