<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\Tada_master;
use App\Model\Archive_tada_master;
use App\Model\Archive_tada_detail_view;
use App\Model\Archive_tada_master_view;
use App\Model\Group_chat_image;
use App\Model\Tada_payment_master;
use App\Model\Tada_payment_detail;
use App\Model\App_user;
use App\Model\Tada_hold;
use DB;
use Carbon\Carbon;
use Toastr;
use Auth;

class TadaReportController extends Controller
{

    public function tada_report()
    { 
      $databaseName4 = DB::connection('mysql4')->getDatabaseName();
      $data = [];
      $company_id = Auth::user()->company_id;
      $emp_ids = App_user::where('company_id', $company_id)->where('priority', '<=',Auth::user()->app_user->priority)->where('emp_id','!=',Auth::user()->emp_id)->select('emp_id')->pluck('emp_id')->toArray();
      $data['tada'] = DB::connection('mysql4')->table('archive_tada_masters')          
        ->select('archive_tada_masters.emp_id','employee.name as employeeName', 
          DB::raw("(SELECT SUM(master.paid_amount) FROM archive_tada_masters AS master
            WHERE archive_tada_masters.emp_id = master.emp_id) as totalPaid"),
          DB::raw("(SELECT SUM(masterc.due_amount) FROM archive_tada_masters AS masterc
            WHERE archive_tada_masters.emp_id = masterc.emp_id AND masterc.checked_by IS NULL AND masterc.status != 2 ) AS totalCheckPending"),
          DB::raw("(SELECT SUM(masterd.due_amount) FROM archive_tada_masters AS masterd
            WHERE archive_tada_masters.emp_id = masterd.emp_id AND masterd.checked_by IS NOT NULL AND masterd.approve_by IS NULL AND masterd.status != 2 ) AS totalApprovePending"),
          DB::raw("(SELECT SUM(masterp.due_amount) FROM archive_tada_masters AS masterp
            WHERE archive_tada_masters.emp_id = masterp.emp_id AND masterp.checked_by IS NOT NULL AND masterp.approve_by IS NOT NULL AND masterp.status != 2 ) AS totalPaymentPending"),
          DB::raw("(SELECT SUM(masterh.due_amount) FROM archive_tada_masters AS masterh
            WHERE archive_tada_masters.emp_id = masterh.emp_id AND masterh.status = 2 ) AS totalHoldPayment"),
        )
        ->leftJoin($databaseName4.'.users as employee','archive_tada_masters.emp_id','employee.emp_id')   
        ->whereNotIn('archive_tada_masters.emp_id',$emp_ids)
        ->where('archive_tada_masters.company_id',$company_id)
        ->groupBy('archive_tada_masters.emp_id')   
        ->orderBy('employee.name')    
        ->get();
        $data['employees'] = Employee::where(['company_id'=>$company_id,'status'=>1])->select('emp_id','first_name','last_name')
          ->orderBy('first_name')->orderBy('last_name')->get();
        return view('apps_report.tada_report', $data);
    }

    // pending tada details function
    public function CheckPendingTada(Request $request, $from_date=null, $to_date=null)
    {
      $company_id = Auth::user()->company_id;
      $emp_id = $request->emp_id;
      $user_type = Auth::user()->user_type;
      $query = Archive_tada_master::where('company_id',$company_id)->where('emp_id',$emp_id)
        ->whereNull('checked_by')->where('status','!=',2);
      if(isset($from_date) && isset($to_date)){
        $from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create($to_date),"Y-m-d");
        $query->whereBetween('tada_date',[$from_date,$to_date]);
      }
      $tada = $query->latest()->get();       
      $employee = Employee::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
      $result = '<div class="col-md-12">
          <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
        </div>
        <div class="col-md-12 table-bg">
          <table class="table table-hover table-striped table-bordered" id="resultTable" >
            <thead class="bg-primary text-center" >
              <th class="align-middle p-0 py-1 text-center" >SL#</th>
              <th class="align-middle py-1" style="width:155px;" >TADA ID</th>
              <th class="align-middle py-1" style="width:90px;" >Reference <br> No</th>
              <th class="align-middle py-1" style="width: 170px;" >Date</th>
              <th class="align-middle py-1" >Net Amount</th>
              <th class="align-middle py-1" >Due Amount</th>
              <th class="align-middle py-1" >Log Book</th>
              <th class="align-middle py-1" >Status</th>
              <th class="align-middle p-0 py-1" style="width: 80px;" >
                Action <br>                  
                <label for="all" class="font-weight-bold">Select All</label>
                <input type="checkbox" id="all" class="all_check" onclick="all_selectf()">
              </th>
            </thead>
            <tbody>';
              foreach ($tada as $key => $value) { 
                $img = Group_chat_image::where('schedule_id', $value->schedule_id)->where('image_type', 'Log_Book')->first();
                if($img){
                  $image = $img->image;
                }else{
                  $image = '';
                }
                $result .=  '<tr>
                  <td class="text-center align-middle px-1" >'.++$key.'</td>
                  <td class="text-center align-middle px-0" >'.$value->tada_id.'</td>
                  <td class="text-center align-middle px-1" >'. $value->reference_no .'</td>
                  <td class="align-middle px-1" >Tada Date: '. date('M d, Y', strtotime($value->tada_date)) .'
                    <br>
                    Entry Date: '. $value->created_at->format('M d, Y') .'
                  </td>
                  <td class="text-center align-middle px-1" >'.number_format($value->net_amount,2).'</td>
                  <td class="text-center align-middle px-1" >'.number_format($value->due_amount,2).'</td>
                  <td class="text-center align-middle px-1" >
                    <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)" >                    
                  </td>
                  <td class="text-center align-middle px-1 py-0">
                    <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada approve pending" >Approve Pending</span>
                    <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada payment pending" >Payment Pending</span>
                  </td>
                  <td class="text-center align-middle px-1" >
                    <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->tada_id.'" ></i>';
                  if($user_type == 'management'){
                    $result .=  '<input type="checkbox" class="check ml-2" name="tada_id[]" value="'.$value->tada_id.'" >';
                  }else{
                    $result .=  '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="" >';
                  }
                  $result .=  '</td>
                </tr>';
              }
      $result .=  '</tbody>
          </table>
        </div>';
      return $result;
        
    }

    // pending tada details function
    public function pending_tada_details(Request $request, $from_date=null, $to_date=null)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $user_type = Auth::user()->user_type;
        // $tada = Archive_tada_master_view::where('company_id',$company_id)->where('emp_id',$emp_id)->whereNull('approve_by')->where('status','!=',2)->groupBy('tada_id')->latest()->get();       
        $tada = Archive_tada_master::where('company_id',$company_id)->where('emp_id',$emp_id)->whereNotNull('checked_by')->whereNull('approve_by')->where('status','!=',2)->latest()->get();       
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
        $result = '<div class="col-md-12">
            <h4>Employee: '.$employee->first_name.' '.$employee->last_name.'</h4>
          </div>
          <div class="col-md-12 table-bg">
            <table class="table table-hover table-striped table-bordered" id="resultTable" >
              <thead class="bg-primary text-center" >
                <th class="align-middle p-0 py-1 text-center" >SL#</th>
                <th class="align-middle py-1" style="width:155px;" >TADA ID</th>
                <th class="align-middle py-1" style="width:90px;" >Reference <br> No</th>
                <th class="align-middle py-1" style="width: 170px;" >Date</th>
                <th class="align-middle py-1" >Net Amount</th>
                <th class="align-middle py-1" >Due Amount</th>
                <th class="align-middle py-1" >Log Book</th>
                <th class="align-middle py-1" >Status</th>
                <th class="align-middle p-0 py-1" style="width: 80px;" >
                  Action <br>                  
                  <label for="all" class="font-weight-bold">Select All</label>
                  <input type="checkbox" id="all" class="all_check" onclick="all_selectf()">
                </th>
              </thead>
              <tbody>';
                foreach ($tada as $key => $value) { 
                  $img = Group_chat_image::where('schedule_id', $value->schedule_id)->where('image_type', 'Log_Book')->first();
                  if($img){
                    $image = $img->image;
                  }else{
                    $image = '';
                  }
                  $result .=  '<tr>
                    <td class="text-center align-middle px-1" >'.++$key.'</td>
                    <td class="text-center align-middle px-0" >'.$value->tada_id.'</td>
                    <td class="text-center align-middle px-1" >'. $value->reference_no .'</td>
                    <td class="align-middle px-1" >Tada Date: '. date('M d, Y', strtotime($value->tada_date)) .'
                      <br>
                      Entry Date: '. $value->created_at->format('M d, Y') .'
                    </td>
                    <td class="text-center align-middle px-1" >'.number_format($value->net_amount,2).'</td>
                    <td class="text-center align-middle px-1" >'.number_format($value->due_amount,2).'</td>
                    <td class="text-center align-middle px-1" >
                      <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)" >
                      
                    </td>
                    <td class="text-center align-middle px-1 py-0">
                      <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada approve pending" >Approve Pending</span>
                      <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada payment pending" >Payment Pending</span>
                    </td>
                    <td class="text-center align-middle px-1" >

                      <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->tada_id.'" ></i>';

                    if($user_type == 'management'){
                      $result .=  '<input type="checkbox" class="check ml-2" name="tada_id[]" value="'.$value->tada_id.'" >';
                    }else{
                      $result .=  '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="" >';
                    }
                    $result .=  '</td>
                  </tr>';
                }
        $result .=  '</tbody>
            </table>
          </div>';

        return $result;
        
    }

    // pending tada details function
    public function payment_pending_tada(Request $request, $from_date=null, $to_date=null)
    {
      $company_id = Auth::user()->company_id;
      $emp_id = $request->emp_id;
      $user_type = Auth::user()->user_type;
      $query = Archive_tada_master_view::where('company_id',$company_id)->where('emp_id',$emp_id)
        ->whereNotNull('approve_by')->where('due_amount','>',0)->where('status','!=',2)->groupBy('tada_id');
        if(isset($from_date) && isset($to_date)){
          $from_date = date_format(date_create($from_date),"Y-m-d");
          $to_date = date_format(date_create($to_date),"Y-m-d");
          $query->whereBetween('tada_date',[$from_date,$to_date]);
        }
      $tada = $query->latest()->get();        
      $employee = Employee::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
      $result = '<div class="col-md-12">
        <h4>Employee: '.$employee->first_name.' '.$employee->middle_name.' '.$employee->last_name.'</h4>
        </div>
        <div class="col-md-12 table-bg">
          <table class="table table-hover table-striped table-bordered " id="resultTable" >
            <thead class="bg-primary text-center" >
              <th class="align-middle p-0 py-1 text-center" >SL#</th>
              <th class="align-middle py-1" style="width:155px;" >Tada ID</th>
              <th class="align-middle py-1" style="width:90px;" >Reference <br> No</th>
              <th class="align-middle py-1" style="width: 170px;" >Date</th>
              <th class="align-middle py-1" >Net Amount</th>
              <th class="align-middle py-1" >Due Amount</th>
              <th class="align-middle py-1" >Log Book</th>
              <th class="align-middle py-1" >Status</th>
              <th class="align-middle p-0 py-1" style="width: 80px;" >
                Action <br>                  
                <label for="all" class="font-weight-bold">Select All</label>
                <input type="checkbox" id="all" class="all_check" onclick="all_selectf()">
              </th>
            </thead>
            <tbody>';
              foreach ($tada as $key => $value) {
                  $img = Group_chat_image::where('schedule_id', $value->schedule_id)->where('image_type', 'Log_Book')->first();
                  if($img){
                      $image = $img->image;
                  }else{
                      $image = '';
                  }
                $result .=  '<tr>
                  <td class="px-0 text-center align-middle" >'.++$key.'</td>
                  <td class="p-0 text-center align-middle" >'.$value->tada_id.'</td>
                  <td class="px-1 align-middle">'. $value->reference_no .'</td>
                  <td class="px-1 align-middle">
                    <span class="bg-secondary p-1 rounded text-white d-block mb-1">Tada Date: '. date('M d, Y', strtotime($value->tada_date)) .'</span>
                    <span class="bg-info p-1 rounded text-white d-block mb-1">Entry Date: '. $value->created_at->format('M d, Y') .'</span>
                    <span class="bg-primary p-1 rounded text-white d-block">Approve Date: '. date('F d, Y h:i:s a', strtotime($value->approve_time)) .'</span>
                  </td>
                  <td class="text-right px-1 align-middle" >'.number_format($value->net_amount,2).'</td>
                  <td class="text-right px-1 align-middle" >'.number_format($value->due_amount,2).'</td>
                  <td class="px-1 align-middle">
                    <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)" >
                  </td>
                  <td class="px-1 align-middle py-0">
                    <span class="bg-primary text-white p-1 mb-1 d-inline-block" title="Tada Approved" >Approved</span>                   
                    <span class="bg-danger text-white p-1 mb-1 d-inline-block" title="Tada Payment Pending" >Payment Pending</span>                   
                  </td>
                  <td class="align-middle py-0 text-center px-1" >
                    <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf(id)" id="'.$value->tada_id.'" ></i>';
                    if(Auth::user()->user_type == 'management'){
                        $result .=  '<input type="checkbox" class="check ml-2" name="tada_id[]" value="'.$value->tada_id.'" >';
                    }else{
                        $result .= '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="">';
                    }
                  $result .=  '</td>
                </tr>';
              }
            $result .=  '</tbody>
          </table>
        </div>';

      return $result;        
    }


      // pending tada details function
    public function hold_payment_tada(Request $request, $from_date=null, $to_date=null)
    {
      $company_id = Auth::user()->company_id;
      $emp_id = $request->emp_id;
      $query = Archive_tada_master::with('hold')->where('company_id',$company_id)->where('emp_id',$emp_id)
        ->where('status',2)->groupBy('tada_id'); 
      if(isset($from_date) && isset($to_date)){
        $from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create($to_date),"Y-m-d");
        $query->whereBetween('tada_date',[$from_date,$to_date]);
      }
      $tada = $query->latest()->get();        
      $employee = Employee::where('company_id', $company_id)->where('emp_id', $emp_id)->first();
      $result = '';
      $result .= '<div class="col-md-12">
        <h4>Employee: '.$employee->first_name.' '.$employee->middle_name.' '.$employee->last_name.'</h4>
      </div>
      <div class="col-md-12 ">
        <table class="table table-hover table-striped" id="resultTable" >
          <thead class="bg-primary text-center" >
            <th class="align-middle" >SL#</th>
            <th class="align-middle" style="width:155px;" >Tada ID</th>
            <th class="align-middle" style="width:155px;" >Reference <br> No</th>
            <th class="align-middle" >Date</th>
            <th class="align-middle" >Net Amount</th>
            <th class="align-middle" >Due Amount</th>
            <th class="align-middle" >Log Book</th>
            <th class="align-middle" >Status</th>
            <th class="align-middle p-0 py-1" style="width: 80px;" >
              Action <br>                  
              <label for="all" class="font-weight-bold">Select All</label>
              <input type="checkbox" id="all" class="all_check" onclick="all_selectf()">
            </th>
          </thead>
          <tbody>';
            foreach ($tada as $key => $value) {   
              $id = "'$value->tada_id'";
              $img = Group_chat_image::where('schedule_id', $value->schedule_id)->where('image_type', 'Log_Book')->first();
              if($img){
                  $image = $img->image;
              }else{
                  $image = '';
              }               
              $result .=  '<tr>
                <td>'.++$key.'</td>
                <td class="p-0" >'.$value->tada_id.'</td>
                <td>'. $value->reference_no .'</td>
                <td>Tada Date: '. date('F d, Y', strtotime($value->tada_date)) .'
                  <br>
                  Entry Date: '. $value->created_at->format('F d, Y') .'
                </td>
                <td class="text-right pr-4" >'.number_format($value->net_amount,2).'</td>
                <td class="text-right pr-4" >'.number_format($value->due_amount,2).'</td>
                <td>
                  <img src="http://solverapps.solverbd.com/'.$image.'" alt="" width="50px" height="50px" onclick="bigimgf(src)" >
                </td>
                <td>';
                if($value->status == 2 ){
                  $result .=  '<span class="bg-warning text-white p-1 mb-1 d-inline-block" title="This payment is hold" >Hold</span>';
                }
                if($value->approve_by == null || $value->approve_by == '' ){
                  $result .=  '<span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada approve pending" >Approve Pending</span>
                  <span class="bg-secondary text-white p-1 mb-1 d-inline-block" title="Tada approve pending" >Payment Pending</span>';
                }else{
                  $result .=  '<span class="bg-primary text-white p-1 mb-1 d-inline-block" title="Tada approve pending" >Approved</span>
                  <span class="bg-secondary  text-white p-1 mb-1 d-inline-block" title="Tada paid pending" >Payment Pending</span>';
                }
                $result .=  '</td>
                <td class="align-middle text-center" >
                  <i class="fa fa-eye btn btn-sm btn-primary" title="Click for details" onclick="detailsf('.$id.')" ></i>';
                  if(Auth::user()->user_type == 'management'){
                    $result .=  '<input type="checkbox" class="check ml-2" name="tada_id[]" value="'.$value->tada_id.'" >';
                  }else{
                    $result .= '<input type="checkbox" class="border border-dark ml-2" disabled="true" value="">';
                  }
                $result .=  '</td>
              </tr>
              <tr>
                <td colspan="9" class="font-weight-bold" >Hold Note: '.$value->hold->note.'</td>
              </tr>';
              
            }
          $result .=  '</tbody>
        </table>
      </div>';
      return $result;        
    }


        // paid tada details function
    public function paid_tada_details(Request $request, $from_date=null, $to_date=null)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;        
        $query = Archive_tada_master::with('employee')->where('company_id',$company_id)->where('emp_id',$emp_id)
          ->where('paid_amount','>',0)->groupBy('tada_id');
        if(isset($from_date) && isset($to_date)){
          $from_date = date_format(date_create($from_date),"Y-m-d");
          $to_date = date_format(date_create($to_date),"Y-m-d");
          $query->whereBetween('tada_date',[$from_date,$to_date]);
        }
        $tada = $query->latest()->get();  
        $result = '<div class="col-md-12 ">
          <table class="table table-hover table-striped" id="resultTable" >
            <thead class="bg-primary text-center" >
              <th class="align-middle" >SL#</th>
              <th class="align-middle" >TADA ID</th>
              <th class="align-middle" >TADA Date</th>
              <th class="align-middle" >Approve Date</th>
              <th class="align-middle" >Payment Date</th>
              <th class="align-middle" >Net Amount</th>
              <th class="align-middle" >Paid Amount</th>
              <th class="align-middle" >Due Amount</th>
              <th class="align-middle" >Status</th>
            </thead>
            <tbody>';
              foreach ($tada as $key => $value) {   
                  $detail = Tada_payment_detail::where('company_id', $company_id)->where('tada_id', $value->tada_id)->first();  
                  if (isset($detail)) {
                    $payment = Tada_payment_master::where('company_id', $company_id)->where('payment_id', $detail->payment_id)->first();
                    $payment_date = date('F d, Y', strtotime($payment->payment_date));
                  }else{
                    $payment_date = '---';
                  }          
                  $result .= '<tr>
                    <td>'.++$key.'</td>
                    <td>'.$value->tada_id.'</td>
                    <td>'. date('F d, Y', strtotime($value->tada_date)) .'</td>
                    <td>'. date('F d, Y h:i:s a', strtotime($value->approve_time)) .'</td>
                    <td>'. $payment_date .'</td>
                    <td class="text-right pr-4" >'.number_format($value->net_amount,2).'</td>
                    <td class="text-right pr-4" >'.number_format($value->paid_amount,2).'</td>
                    <td class="text-right pr-4" >'.number_format($value->due_amount,2).'</td>
                    <td>
                      <span class="bg-primary p-2 text-white" >Paid</span>
                    </td>
                  </tr>';
              }
            $result .= '</tbody>
          </table>
        </div>';

        return $result;
        
    }

    // tada search function
    // search by employee, from and to date
    public function search_tada(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();        
        $from_date = date_format(date_create($input['from_date']),"Y-m-d");
        $to_date = date_format(date_create($input['to_date']),"Y-m-d");
        if (isset($input['date']) && isset($input['emp_id']) && isset($input['status'])) {
            $result = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('emp_id', $input['emp_id'])->where('status',$input['status'])->groupBy('emp_id')->orderBy('tada_date','desc')->get();

          if (count($result) > 0) {
              foreach($result as $key=>$value){                  
                $total_paid = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->sum('paid_amount');
                $approve_pending = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->whereNull('approve_by')->where('status','!=', 2)->sum('due_amount');
                $payment_pending = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->where('status','!=', 2)->whereNotNull('approve_by')->sum('due_amount');
                $hold_amount = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->where('status',2)->sum('due_amount');
              
                echo '<tr>
                  <td class="" >'. ++$key .'</td>
                  <td>'. $value->employee_name.'</td>
                  <td onclick="paid_detailsf('. $value->emp_id .')" class="text-right pr-4" title="Click for paid details show">
                    <span class="border-bottom border-primary">'. number_format($total_paid,2) .'</span>
                  </td>
                  <td onclick="approve_pendingf('. $value->emp_id .')" class="text-right pr-4" title="Click for approve pending details show" >
                    <span class="border-bottom border-primary">'. number_format($approve_pending,2) .' </span>
                  </td>
                  <td onclick="payment_pendingf('. $value->emp_id .')" class="text-right pr-4" title="Click for payment pending show" >
                    <span class="border-bottom border-primary">'. number_format($payment_pending,2) .' </span>
                  </td>
                  <td onclick="hold_paymentf('. $value->emp_id .')" class="text-right pr-4" title="Click for hold payment show" >
                    <span class="border-bottom border-primary">'. number_format($hold_amount,2) .' </span>
                  </td>
                </tr>';
              }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }

        }else if (isset($input['date']) && isset($input['emp_id'])) {
          $result = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('emp_id', $input['emp_id'])->groupBy('emp_id')->orderBy('tada_date','desc')->get();
          if (count($result) > 0) {
              foreach($result as $key=>$value){                  
                $total_paid = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('emp_id', $input['emp_id'])->sum('paid_amount');
                $total_due = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('emp_id', $input['emp_id'])->sum('due_amount');
              
                echo '<tr>
                  <td>'. ++$key .'</td>
                  <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                  <td>'. number_format($total_paid,2) .'</td>
                  <td>'. number_format($total_due,2) .'</td>
                  <td class="text-center" >
                    <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                    <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                  </td>
                </tr>';
              }
          }else{
            echo '<tr>
              <th colspan="5" class="text-center" >Result Not Found!!!</th>
            </tr>';
          }

        }else if (isset($input['date']) && isset($input['status'])) {
          $result = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('status',$input['status'])->groupBy('emp_id')->orderBy('tada_date','desc')->get();

          if (count($result) > 0) {
            foreach($result as $key=>$value){                  
              $total_paid = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('status',$input['status'])->where('emp_id', $value->emp_id)->sum('paid_amount');
              $total_due = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->where('status',$input['status'])->where('emp_id', $value->emp_id)->sum('due_amount');
            
              echo '<tr>
                <td>'. ++$key .'</td>
                <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                <td>'. number_format($total_paid,2) .'</td>
                <td>'. number_format($total_due,2) .'</td>
                <td class="text-center" >
                  <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                  <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                </td>
              </tr>';
            }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }

        }else if (isset($input['emp_id']) && isset($input['status'])) {
            $result = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->where('status',$input['status'])->groupBy('emp_id')->orderBy('tada_date','desc')->get();
          if (count($result) > 0) {
            foreach($result as $key=>$value){                  
              $total_paid = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->where('status',$input['status'])->sum('paid_amount');
              $total_due = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->where('status',$input['status'])->sum('due_amount');
            
              echo '<tr>
                <td>'. ++$key .'</td>
                <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                <td>'. number_format($total_paid,2) .'</td>
                <td>'. number_format($total_due,2) .'</td>
                <td class="text-center" >
                  <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                  <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                </td>
              </tr>';
            }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }

        }else if (isset($input['date'])) {
            $result = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date', [$from_date, $to_date])->groupBy('emp_id')->orderBy('tada_date','desc')->get();
          if (count($result) > 0) {
            foreach($result as $key=>$value){                  
              $total_paid = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $value->emp_id)->whereBetween('tada_date', [$from_date, $to_date])->sum('paid_amount');
              $total_due = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $value->emp_id)->whereBetween('tada_date', [$from_date, $to_date])->sum('due_amount');
            
              echo '<tr>
                <td>'. ++$key .'</td>
                <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                <td>'. number_format($total_paid,2) .'</td>
                <td>'. number_format($total_due,2) .'</td>
                <td class="text-center" >
                  <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                  <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                </td>
              </tr>';
            }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }

        }else if (isset($input['emp_id'])) {
            $result = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->groupBy('emp_id')->orderBy('tada_date','desc')->get();
          if (count($result) > 0) {
            foreach($result as $key=>$value){                  
              $total_paid = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->sum('paid_amount');
              $total_due = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $input['emp_id'])->sum('due_amount');
            
              echo '<tr>
                <td>'. ++$key .'</td>
                <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                <td>'. number_format($total_paid,2) .'</td>
                <td>'. number_format($total_due,2) .'</td>
                <td class="text-center" >
                  <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                  <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                </td>
              </tr>';
            }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }
        }else{
            $result = Archive_tada_master::where('company_id',$company_id)->groupBy('emp_id')->orderBy('tada_date','desc')->get();
          if (count($result) > 0) {
            foreach($result as $key=>$value){                  
              $total_paid = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $value->emp_id)->sum('paid_amount');
              $total_due = Archive_tada_master::where('company_id',$company_id)->where('emp_id', $value->emp_id)->sum('due_amount');
            
              echo '<tr>
                <td>'. ++$key .'</td>
                <td>'. $value->employee->first_name .' '. $value->employee->middle_name .' '. $value->employee->last_name .'</td>
                <td>'. number_format($total_paid,2) .'</td>
                <td>'. number_format($total_due,2) .'</td>
                <td class="text-center" >
                  <span class="btn btn-sm btn-primary" onclick="paid_detailsf(id)" id="'.$value->emp_id .'" >Paid Details</span>
                  <span class="btn btn-sm btn-primary" onclick="pending_detailsf(id)" id="'.$value->emp_id .'" >Pending Details</span>              
                </td>
              </tr>';
            }
          }else{
              echo '<tr>
                  <th colspan="5" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }
        }
        
    }

      // tada approve function
    public function tada_approve(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      if($request->type == 'approve'){
        foreach ($request->tada_id as $key => $value) {
          $tada_id= $request['tada_id'][$key];
          $data = array();
          $data['approve_by'] = $emp_id;
          $data['approve_status'] = 1;
          $data['approve_time'] = Carbon::now();
          $data['updated_at'] = Carbon::now();
          Tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
          $update = Archive_tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
        }
        if ($update) {
          Toastr::success('Tada approved successfully','Success');
          return back();
        }else{
          Toastr::warning('Tada approved fail','Fail');
          return back();
        }
      }else if($request->type == 'check'){
        foreach ($request->tada_id as $key => $value) {
          $tada_id= $request['tada_id'][$key];
          $data = array();
          $data['checked_by'] = $emp_id;
          // $data['approve_status'] = 1;
          $data['checked_time'] = Carbon::now();
          $data['updated_at'] = Carbon::now();
          Tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
          $update = Archive_tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
        }
        if ($update) {
          Toastr::success('Tada approved successfully','Success');
          return back();
        }else{
          Toastr::warning('Tada approved fail','Fail');
          return back();
        }
      }        
    }

      // tada details function
    public function tada_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $details = Archive_tada_detail_view::where('company_id', $company_id)->where('tada_id', $request->tada_id)->get();
        $tada = Archive_tada_master::with('employee','factory')->where('company_id', $company_id)->where('tada_id', $request->tada_id)->first();
        $result = '';
        $result .='<div class="col-md-12">
        <h4>Employee: '.$tada->employee->first_name.' '.$tada->employee->last_name.'</h4>
        <h4 class="text-capitalize">Factory: ';
        if (isset($tada->factory)) {
          $result .= strtolower($tada->factory->company_name);
        }else{
          $result .= '---';
        }
        $result .= '</h4>
        <p class="m-0 p-0 font-weight-bold" >Tada ID: '.$tada->tada_id.'</p>
        <p class="m-0 p-0 font-weight-bold" >Tada Date: '. date('F d, Y', strtotime($tada->tada_date)) .'</p>
        <p class="m-0 p-0 font-weight-bold" >Entry Date: '. $tada->created_at->format('F d, Y') .'</p>
        </div>
          <table class="table table-hover table-striped" >
          <thead class="align-middle bg-primary" >
            <th class=" align-middle" style="width: 50px;" >SL#</th>
            <th class=" align-middle" >Purpose</th>
            <th class=" align-middle" >Details</th>
            <th class="" >Amount</th>
          </thead>
          <tbody >';
          foreach ($details as $key => $value) {
            $result .= '<tr>
              <td>'.++$key.'</td>
              <td>'.$value->purpose_name.'</td>
              <td>'.$value->details.'</td>
              <td>'.number_format($value->amount,2).'</td>
            </tr>';
          }
        $result .= '</tbody>
        </table>';
        return $result;
    }
    
    
    
    public function tada_report_print()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $emp_id = Employee::where('company_id', $company_id)->where('status', 0)->select('emp_id')->pluck('emp_id')->toArray();
        $data['tada'] = Archive_tada_master::with('employee')->where('company_id', $company_id)->whereNotIn('emp_id', $emp_id)->where('due_amount', '>', 0)->where('status', '!=', 2)->whereNotNull('approve_by')->groupBy('emp_id')->get();
        $data['net_due'] = Archive_tada_master::with('employee')->where('company_id', $company_id)->whereNotNull('approve_by')->where('status', '!=', 2)->whereNotIn('emp_id', $emp_id)->sum('due_amount');
        // $tada = Archive_tada_master::with('employee')->where('company_id',$company_id)->where('emp_id',$emp_id)->where('paid_amount','>',0)->orderBy('tada_date','desc')->get();
        // $data['employee'] = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
        $data['company_id'] = $company_id;
        return view('apps_report.tada_report_prints', $data);
    }


        // tada non approve/unauthorized function
    public function tada_non_approve(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $input = $request->all();
      $emp_id = Auth::user()->emp_id;      
      foreach ($request->tada_id as $key => $value) {
        $tada_id = $request['tada_id'][$key];
        $data = array();
        $data['checked_by'] = NULL;
        $data['checked_time'] = NULL;
        $data['approve_by'] = NULL;
        $data['approve_time'] = NULL;
        $data['approve_status'] = 0;
        $data['updated_at'] = Carbon::now();
        Tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
        $update = Archive_tada_master::where('company_id', $company_id)->where('tada_id', $tada_id)->update($data);
      }      
      if ($update) {
        return 1;
      }else{
        return 0;
      }      
    }    

      // tada unhold function
    public function tadaUnhold(Request $request)
    {
      $company_id = Auth::user()->company_id;  
      $emp_id = Auth::user()->emp_id;   
      foreach ($request->tada_id as $key => $value) {
        $tada = Archive_tada_master::where('company_id', $company_id)->where('status',2)->where('tada_id', $request['tada_id'][$key])->first();
        if ($tada) {
          $data_m = array();
          $data_m['unhold_by'] = $emp_id;
          $data_m['status'] = 0;
          $data_m['updated_at'] = Carbon::now();
          $result = Tada_hold::where('company_id', $company_id)->where('status',1)->where('tada_id', $request['tada_id'][$key])->update($data_m);
          if ($result) {
            Tada_master::where('company_id', $company_id)->where('tada_id', $request['tada_id'][$key])->update(['status'=>0, 'updated_at'=>Carbon::now()]);
            Archive_tada_master::where('company_id', $company_id)->where('tada_id', $request['tada_id'][$key])->update(['status'=>0, 'updated_at'=>Carbon::now()]);
          }
        }
      }      
      return 1;     
    }    

    // tada hold function
    public function tadaHold(Request $input)
    {
      $company_id = Auth::user()->company_id;  
      $emp_id = Auth::user()->emp_id;   
      foreach ($input->tada_id as $key => $value) {
        $tada = Archive_tada_master::where('company_id', $company_id)->where('status',0)->where('tada_id', $input['tada_id'][$key])->first();
        if ($tada) {
          $data_m = array();
          $data_m['tada_id'] = $input['tada_id'][$key];
          $data_m['company_id'] = $company_id;
          $data_m['hold_date'] = date('Y-m-d');
          $data_m['hold_by'] = $emp_id;
          $data_m['note'] = $input['note'];
          $data_m['emp_id'] = $tada->emp_id;
          $data_m['chat_group_id'] = $tada->chat_group_id;
          $data_m['status'] = 1;
          $data_m['created_at'] = Carbon::now();
          $result = Tada_hold::insert($data_m);
          if ($result) {
            Tada_master::where('company_id', $company_id)->where('tada_id', $input['tada_id'][$key])->update(['status'=>2, 'updated_at'=>Carbon::now()]);
            Archive_tada_master::where('company_id', $company_id)->where('tada_id', $input['tada_id'][$key])->update(['status'=>2, 'updated_at'=>Carbon::now()]);
          }
        }
      }      
      return 1;     
    }   
    
    // tada filter function
    public function tadaFilter(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $databaseName4 = DB::connection('mysql4')->getDatabaseName();
      $emp_ids = App_user::where('company_id', $company_id)->where('priority', '<=',Auth::user()->app_user->priority)->where('emp_id','!=',Auth::user()->emp_id)->select('emp_id')->pluck('emp_id')->toArray();
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create($request->to_date),"Y-m-d");
      $query = DB::connection('mysql4')->table('archive_tada_masters')
      ->select('archive_tada_masters.emp_id','employee.name as employeeName', 
        DB::raw("(SELECT SUM(master.paid_amount) FROM archive_tada_masters AS master
          WHERE archive_tada_masters.emp_id = master.emp_id AND master.tada_date>='$from_date' AND master.tada_date<='$to_date') as totalPaid"),
        DB::raw("(SELECT SUM(masterc.due_amount) FROM archive_tada_masters AS masterc
          WHERE archive_tada_masters.emp_id = masterc.emp_id AND masterc.checked_by IS NULL AND masterc.status != 2  AND masterc.tada_date>='$from_date' AND masterc.tada_date<='$to_date') AS totalCheckPending"),
        DB::raw("(SELECT SUM(masterd.due_amount) FROM archive_tada_masters AS masterd
          WHERE archive_tada_masters.emp_id = masterd.emp_id AND masterd.checked_by IS NOT NULL AND masterd.approve_by IS NULL AND masterd.status != 2  AND masterd.tada_date>='$from_date' AND masterd.tada_date<='$to_date') AS totalApprovePending"),
        DB::raw("(SELECT SUM(masterp.due_amount) FROM archive_tada_masters AS masterp
          WHERE archive_tada_masters.emp_id = masterp.emp_id AND masterp.checked_by IS NOT NULL AND masterp.approve_by IS NOT NULL AND masterp.status != 2  AND masterp.tada_date>='$from_date' AND masterp.tada_date<='$to_date') AS totalPaymentPending"),
        DB::raw("(SELECT SUM(masterh.due_amount) FROM archive_tada_masters AS masterh
          WHERE archive_tada_masters.emp_id = masterh.emp_id AND masterh.status = 2  AND masterh.tada_date>='$from_date' AND masterh.tada_date<='$to_date') AS totalHoldPayment"),
      )->leftJoin($databaseName4.'.users as employee','archive_tada_masters.emp_id','employee.emp_id')   
      ->whereNotIn('archive_tada_masters.emp_id',$emp_ids)
      ->where('archive_tada_masters.company_id',$company_id)
      ->groupBy('archive_tada_masters.emp_id')   
      ->orderBy('employee.name');       
      if(isset($request->emp_id)){
        $query->where('archive_tada_masters.emp_id',$request->emp_id);
      }
      $tadas = $query->get();
      return $tadas;
    }

}