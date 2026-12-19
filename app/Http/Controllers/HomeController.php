<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Msgnotification;
use App\Model\Quotation_master;
use App\Model\Requisition_master;
use App\Model\Requisition_delete_master;
use App\Model\Bill_master;
use App\Model\Challan_master;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Product_type;
use App\Model\Category;
use App\Model\Sub_category;
use App\Model\Brand;
use App\Model\Quotation_detail;
use App\Model\Product_serial;
use App\Model\Money_receipt;
use App\Model\Supplier_payment;
use App\Model\Employee;
use App\Model\Setting;
use App\Model\Quotation_delete_master;
use App\Model\Quotation_edit_master;
use App\Model\Bill_edit_master;
use App\Model\Bill_delete_master;
use App\Model\Challan_edit_master;
use App\Model\Challan_delete_master;
use App\Model\Workshop_challan_master;
use App\Model\Workshop_bill_master;
use App\Model\Workshop_payment;
use App\Model\Purchase_details_view;
use App\Model\Bill_detail;
use App\Model\Bill_product_serial;
use App\Model\Challan_detail;
use App\Model\Requisition_detail;
use App\Model\Foreign_purchase_detail;
use App\Model\Tada_master;
use App\Model\Archive_tada_master;
use App\Model\Tada_detail;
use App\Model\Archive_tada_detail;
use App\Model\Newtada_master;
use App\Model\Newtada_detail;
use App\Model\Cash_req_purpose;
use App\Model\Newcash_requisition_master;
use App\Model\Newcash_requisition_detail;
use App\Model\Schedule_master;
use App\Model\Schedule_detail;
use App\Model\Service_group_chat;
use App\Model\Service_group_chat_image;
use App\Model\Service_group_chat_video;
use App\Model\Service_group_chat_address;
use App\Model\Schedule_detail_view;
use App\Model\Old_Apps_job;
use App\Model\Old_Apps_category;
use App\Model\Money_receipt_bank_payment;
use App\Model\Money_receipt_bank_edit_payment;
use App\Model\Money_receipt_bank_delete_payment;
use App\Model\Money_receipt_edit;
use App\Model\Money_receipt_delete;
use App\Model\Money_receipt_distribution;
use App\Model\Money_receipt_distribution_other;
use App\User;
use Carbon\Carbon;
use App\Model\Product_sale_view;
use App\Model\Sales_return_detail;
use App\Model\Sales_return_product_serial;
use App\Model\Tada_payment_master;
use App\Model\Cash_requisition_master;
use App\Model\Archive_cash_requisition_master;
use App\Model\Product;
use App\Model\Cash_requisition_payment_master;
use App\Model\Tax_token;
use App\Model\Leave_application;
use App\Model\Archive_cash_requisition_detail_view;
use App\Model\Product_view;
use App\Model\Group_chat_image;
use App\Model\Archive_tada_detail_view;
use App\Model\Archive_tada_master_view;
use App\Model\Archive_cash_requisition_detail;
use App\Model\Cash_requisition_payment_detail;
use App\Model\Group_chat;
use App\Model\Overtime_payment;
use App\Model\Investor_profit_payment;
use Toastr;
use Image;
use App\Model\Bill_delete_product_serial;
// use App\Model\Old_bill_master;
// use App\Model\Old_bill_detail;
// use App\Model\Old_bill_product_serial;
// use App\Model\Product_stock;
// use App\Model\Location_detail;
// use App\Model\Old_challan_master;
use App\Model\App_user;
use App\Model\Service_grp_image;
use App\Model\Salary_increment_notification;

use App\Model\Car_schedule;
use App\Model\Overtime_payment_detail;

use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use App\Model\Client;
use Kreait\Firebase\Messaging\CloudMessage;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    
    public function db()
    {
    $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)
          ->withServiceAccount($serviceAccount)->create();
          
        return $db = $firebase->getDatabase();
    }
    

    public function index()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $purpose_ids = array(89,90,92,93,102);
        $data['tada'] = Archive_tada_master::where('company_id', $company_id)->where('due_amount', '>',0)->where('tada_date', '<=', Carbon::now()->subDays(3)->toDateTimeString())->count();
        $data['tada_due'] = Archive_tada_master::where('company_id', $company_id)->where('due_amount', '>',0)->where('tada_date', '<=', Carbon::now()->subDays(3)->toDateTimeString())->sum('due_amount');
        $data['cash_requisition'] = Archive_cash_requisition_master::where('company_id', $company_id)->where('due_amount', '>',0)->where('req_date', '<=', Carbon::now()->subDays(3)->toDateTimeString())->count();
        $data['cash_req_due'] = Archive_cash_requisition_master::where('company_id', $company_id)->where('due_amount', '>',0)->where('req_date', '<=', Carbon::now()->subDays(3)->toDateTimeString())->sum('due_amount');
        $data['author_money_receipt'] = Money_receipt::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized_by')->where('status','received')->count();
        $data['check_money_receipt'] = Money_receipt::where('company_id', $company_id)->whereNull('checked_by')->where('status','received')->count();
        $data['collect_money_receipt'] = Money_receipt::where('company_id', $company_id)->whereNull('checked_by')->where('status','pending')->count();
        $data['unlock_money_receipt'] = Money_receipt::where('company_id', $company_id)->whereNotNull('checked_by')->whereNotNull('authorized_by')->where('edit_status','open')->count();
        $data['tax_token'] = Tax_token::where('company_id', $company_id)->whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addDays(30)])->count();
        // $data['apps_purchase_requisiton'] =Archive_cash_requisition_detail_view::with('master')->where('company_id', $company_id)->where('status',0)->whereIn('purpose_type_id',$purpose_ids)->groupBy('req_id')->get();
        // $data['purchase_requisiton'] = Requisition_master::where('company_id', $company_id)->where('status',0)->where('requisition_type', 'purchase')->count();
        $data['apps_purchase_requisiton'] = Archive_cash_requisition_master::where('company_id', $company_id)->where('status',0)->where('requisition_type','Individual')->select('req_id','company_id','emp_id')->count();
        $data['total_increment'] = Salary_increment_notification::where('company_id', $company_id)->where(function($que)
        {
          $que->whereBetween('increment_date', [Carbon::now(), Carbon::now()->addDays(30)])
          ->orWhere('increment_date', '<',Carbon::now());
        })->where('status',0)->count();
        $data['total_schedule'] = Schedule_master::with('factory')->where('company_id', $company_id)->where('date',date('Y-m-d'))->count();
        return view('index', $data);
    }
    
    

    public function error()
    {
      return view('error_page');
    }


    public function notification_msg()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $notice = Msgnotification::where('company_id', $company_id)->where('status', 0)->get();
      return json_encode($notice);
    }
    
    
            // pending money collect function
    public function pending_money_collect()
    {
        $company_id = Auth::user()->company_id;
        $receipts = Money_receipt::where('company_id', $company_id)->whereNull('checked_by')->where('status','pending')->get();
        $result = '';
        foreach($receipts as $key=>$data){  
            $id = "'$data->receipt_no'";          
          $result .= '<tr>              
            <td>'. ++$key .'</td>
            <td>'. $data->receipt_no .'</td>
            <td>'. date('d-m-Y', strtotime($data->receipt_date)) .'</td>
            <td>
              '. $data->factory->company_name .'
              <input type="hidden" value="'. $data->customer_id .'" class="factory'. $data->receipt_no .'" >
            </td>
            <td class="text-capitalize" >'. $data->money_receipt_type .'</td>
            <td class="text-capitalize" >'. $data->payment_type .'</td>
            <td class="test-right" >'. number_format($data->amount,2) .'</td>
            <td>';
              if($data->checked_by == NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>';                
              }elseif($data->checked_by != NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Checked</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
              }                        

              if($data->status == 'pending'){
                $result .= '<span class="bg-primary p-1 d-inline-block" >Generate</span>';
              }else{
                $result .= '<span class="bg-primary p-1 d-inline-block" >Collected</span>';
              }              
            $result .= '</td>
          </tr>';
        } 

        if (count($receipts) == 0) {
            $result .= '<tr>
                <td class="font-weight-bold text-center" colspan="8" >Data not found!!!</td>
            </tr>';
        }

        return $result;
    }  


          // pending money collect function
    public function pending_money_check()
    {
        $company_id = Auth::user()->company_id;
        $receipts = Money_receipt::where('company_id', $company_id)->whereNull('checked_by')->where('status','received')->get();
        $result = '';
        foreach($receipts as $key=>$data){  
            $id = "'$data->receipt_no'";          
          $result .= '<tr>              
            <td>'. ++$key .'</td>
            <td>'. $data->receipt_no .'</td>
            <td>'. date('d-m-Y', strtotime($data->receipt_date)) .'</td>
            <td>
              '. $data->factory->company_name .'
              <input type="hidden" value="'. $data->customer_id .'" class="factory'. $data->receipt_no .'" >
            </td>
            <td class="text-capitalize" >'. $data->money_receipt_type .'</td>
            <td class="text-capitalize" >'. $data->payment_type .'</td>
            <td class="test-right" >'. number_format($data->amount,2) .'</td>
            <td>';
              if($data->checked_by == NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>';                
              }elseif($data->checked_by != NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Checked</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
              }                        

              if($data->status == 'pending'){
                $result .= '<span class="bg-primary p-1 d-inline-block" >Generate</span>';
              }else{
                $result .= '<span class="bg-primary p-1 d-inline-block" >Collected</span>';
              }              
            $result .= '</td>
          </tr>';
        } 

        if (count($receipts) == 0) {
            $result .= '<tr>
                <td class="font-weight-bold text-center" colspan="8" >Data not found!!!</td>
            </tr>';
        }
        return $result;
    } 


           // pending money collect function
    public function pending_money_authorized()
    {
        $company_id = Auth::user()->company_id;
        $receipts = Money_receipt::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized_by')->where('status','received')->get();
        $result = '';
        foreach($receipts as $key=>$data){  
            $id = "'$data->receipt_no'";          
          $result .= '<tr>              
            <td>'. ++$key .'</td>
            <td>'. $data->receipt_no .'</td>
            <td>'. date('d-m-Y', strtotime($data->receipt_date)) .'</td>
            <td>
              '. $data->factory->company_name .'
              <input type="hidden" value="'. $data->customer_id .'" class="factory'. $data->receipt_no .'" >
            </td>
            <td class="text-capitalize" >'. $data->money_receipt_type .'</td>
            <td class="text-capitalize" >'. $data->payment_type .'</td>
            <td class="test-right" >'. number_format($data->amount,2) .'</td>
            <td>';
              if($data->checked_by == NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>';                
              }elseif($data->checked_by != NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Checked</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
              }                        

              if($data->status == 'pending'){
                $result .= '<span class="bg-primary p-1 d-inline-block" >Generate</span>';
              }else{
                $result .= '<span class="bg-primary p-1 d-inline-block" >Collected</span>';
              }              
            $result .= '</td>
          </tr>';
        } 

        if (count($receipts) == 0) {
            $result .= '<tr>
                <td class="font-weight-bold text-center" colspan="8" >Data not found!!!</td>
            </tr>';
        }

        return $result;
    }


       // pending money collect function
    public function pending_money_author_unlock()
    {
        $company_id = Auth::user()->company_id;
        $receipts = Money_receipt::where('company_id', $company_id)->whereNotNull('checked_by')->whereNotNull('authorized_by')->where('edit_status','open')->get();
        $result = '';
        foreach($receipts as $key=>$data){  
            $id = "'$data->receipt_no'";          
          $result .= '<tr>              
            <td>'. ++$key .'</td>
            <td>'. $data->receipt_no .'</td>
            <td>'. date('d-m-Y', strtotime($data->receipt_date)) .'</td>
            <td>
              '. $data->factory->company_name .'
              <input type="hidden" value="'. $data->customer_id .'" class="factory'. $data->receipt_no .'" >
            </td>
            <td class="text-capitalize" >'. $data->money_receipt_type .'</td>
            <td class="text-capitalize" >'. $data->payment_type .'</td>
            <td class="test-right" >'. number_format($data->amount,2) .'</td>
            <td>';
              if($data->checked_by == NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>';                
              }elseif($data->checked_by != NULL && $data->authorized_by == NULL){
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Checked</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
              }                        

              if($data->status == 'pending'){
                $result .= '<span class="bg-primary p-1 d-inline-block" >Generate</span>';
              }else{
                $result .= '<span class="bg-primary p-1 d-inline-block" >Collected</span>';
              }              
            $result .= '</td>
          </tr>';
        } 

        if (count($receipts) == 0) {
            $result .= '<tr>
                <td class="font-weight-bold text-center" colspan="8" >Data not found!!!</td>
            </tr>';
        }

        return $result;
    }


    // tax token expired details function
    public function tax_token_expired_details()
    {
        $company_id = Auth::user()->company_id;
      $expires = Tax_token::with('car')->where('company_id', $company_id)->whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addDays(30)])->get();
      $result = '';
      $result .= '<table class="table table-hover table-striped " >
        <thead class="bg-primary" >
          <th>SL</th>
          <th>Car</th>
          <th>Expired Date</th>
        </thead>
        <tbody>';
        foreach ($expires as $key => $expire) {
          $result .= '<tr>
            <td>'.++$key.'</td>
            <td>'.$expire->car->car_name.'</td>
            <td>'.date('F d, Y', strtotime($expire->expiry_date)).'</td>
          </tr>';
        }
        $result .= '</tbody>
      </table>';
      return $result;
    }

    
    
    // salary increment pending function
    public function salary_increment_pending()
    {
      $company_id = Auth::user()->company_id;
      $emp_id = Salary_increment_notification::where('company_id', $company_id)->where(function($que)
        {
          $que->whereBetween('increment_date', [Carbon::now(), Carbon::now()->addDays(30)])
          ->orWhere('increment_date', '<',Carbon::now());
        })->where('status',0)->select('emp_id')->pluck('emp_id')->toArray();
      $employees = Employee::where('company_id', $company_id)->whereIn('emp_id',$emp_id)->get();
      $result = '';
      $result .= '<form action="dashboard/salary-increment-notifi-dismiss" method="post" id="dissmissForm" >
        <input type="hidden" name="_token" value="" class="dismissToken" > 
        <table class="table table-hover table-striped "> 
          <thead class="bg-primary text-center" >
            <th class="align-middle" >SL</th>
            <th class="align-middle" >Office ID</th>
            <th class="align-middle" >Employee</th>
            <th class="align-middle" >Join Date</th>
            <th class="align-middle" >Increment Date</th>
            <th class="align-middle" >Status</th>
            <th class="align-middle py-1"  style="width: 107px;">
              Action
              <br>
              <input type="checkbox" id="allEmpSlt" value="all" onclick="allEmpSltf()" style="width: 20px; height: 20px;" > <label for="allEmpSlt" >Select All</label>
            </th>
          </thead>
          <tbody>';
            foreach($employees as $key=>$employee){
              $notification = Salary_increment_notification::where('company_id', $company_id)->where('emp_id',$employee->emp_id)->where('status',0)->select('type','increment_date')->first();
              $id = "'$employee->emp_id'";
              $result .= '<tr>
                <td>'. ++$key .'</td>
                <td>'. $employee->office_id .'</td>
                <td>'. $employee->first_name .' '. $employee->middle_name .' '. $employee->last_name .'</td>
                <td>'. date("F d, Y", strtotime($employee->join_date)) .'</td>
                <td>'. date("F d, Y", strtotime($notification->increment_date)) .'</td>
                <td class="text-capitalize" >';
                if ($notification->type == 'increment') {
                  $result .= '<span class="bg-primary p-1" >'. $notification->type .'</span>';
                }else{
                  $result .= '<span class="bg-info p-1" >'. $notification->type .'</span>';
                }                  
                $result .= '</td>
                <td class="text-center" >
                  <input type="checkbox" value="'.$employee->emp_id.'" name="emp_id[]" class="emp-inc-sl emp-inc-sl'.$employee->emp_id.'" style="width: 20px; height: 20px;" >
                </td>
              </tr>';

            }
          $result .= '<tr>
              <td colspan="7" class="text-right" >
                  <button type="button" class="btn btn-primary rmb_notf_btn" ';
                  if (Auth::user()->user_type != 'management') {
                    $result .= 'disabled';
                  }
                  $result .= ' onclick="notificatinDismissf()" >Remove Notification</button>
              </td>
            </tr>
          </tbody>
        </table>
      </form>';

      return $result;
    }


    // notification dissmiss function
    public function salary_increment_notifi_dismiss(Request $request)
    {
      $company_id = Auth::user()->company_id;
      foreach ($request->emp_id as $key => $data) {
        $employee = Employee::where('company_id', $company_id)->where('emp_id', $request['emp_id'][$key])->first();
        $notification = Salary_increment_notification::where('company_id', $company_id)->where('emp_id', $request['emp_id'][$key])->where('status',0)->first();        
        if ($employee->status == 1 && $notification) {
          Salary_increment_notification::where('company_id', $company_id)->where('emp_id', $request['emp_id'][$key])->where('status',0)->update(['status'=>1, 'user_id'=>Auth::user()->emp_id, 'updated_at'=>Carbon::now()]);
          $store = array();
          $store['company_id'] = $company_id;
          $store['emp_id'] = $request['emp_id'][$key];
          if ($notification->type == 'increment') {
            $store['increment_date'] = date('Y-m-d', strtotime($notification->increment_date.'+ 1 year'));
          }else{
            $store['increment_date'] = date('Y-m-d', strtotime($employee->join_date.'+ 1 year'));
          }          
          $store['status'] = 0;
          $store['created_at'] = Carbon::now();
          Salary_increment_notification::insert($store);
        }else{
          Salary_increment_notification::where('company_id', $company_id)->where('emp_id', $request['emp_id'][$key])->where('status',0)->update(['status'=>1, 'user_id'=>Auth::user()->emp_id, 'updated_at'=>Carbon::now()]);
        }
      }

      Toastr::success('Notification dismiss successfully','Dismiss');
      return back();
    }


        // purchase cash requistion details function
    public function purchase_cash_requisition(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $purpose_ids = array(89,90,92,93,102);
      $apps_requisitons = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->where('status',0)->where('requisition_type','Individual')->oldest()->get();
      // $requisitons = Requisition_master::where('company_id', $company_id)->where('status',0)->where('requisition_type', 'purchase')->oldest()->get();
      $result = '<form action="dashboard/purchase-notification-dismiss" method="post" id="dissmissForm" >
        <input type="hidden" name="_token" value="" class="dismissToken" > 
        <table class="table table-hover table-striped table-bg "> 
          <thead class="bg-primary text-center" >
            <th class="align-middle px-1" >SL</th>
            <th class="align-middle px-1" >Requisition No</th>
            <th class="align-middle px-1" >Requisition Date</th>
            <th class="align-middle px-1" >Employee</th>
            <th class="align-middle px-1" >Requisition <br> Amount</th>  
            <th class="align-middle px-1" >Paid <br> Amount</th>            
            <th class="align-middle px-1" >Purchase /<br> Workshop <br> Amount</th>
            <th class="align-middle px-1" >Extra <br> Amount</th>
            <th class="align-middle px-1" >Return <br> Amount</th>
            <th class="align-middle px-1" >No Need <br> Amount</th>
            <th class="align-middle py-0 px-0"  style="width: 30px;">
              <label for="allEmpSlt" class="mb-0" >All</label>
              <input type="checkbox" id="allEmpSlt" class="mt-1" value="all" onclick="allEmpSltf()" style="width: 20px; height: 20px;" > 
            </th>
          </thead>
          <tbody>';
            foreach($apps_requisitons as $key=>$requisition){
              $purchase_amount = Purchase_master::where('company_id',$company_id)->where('req_no',$requisition->req_id)->sum('paid_amount');
              $workshop_amount = Workshop_payment::where('company_id',$company_id)->where('req_id',$requisition->req_id)->sum('amount');
              $supplier_amount = Supplier_payment::where('company_id',$company_id)->where('req_id',$requisition->req_id)->sum('amount');
              $cash_amount = Cash_requisition_payment_detail::where('company_id',$company_id)->where('req_id',$requisition->req_id)->sum('amount');
              $id = "'$requisition->req_id'";
              $result .= '<tr>
                <td class="px-1" >'. ++$key .'</td>
                <td class="px-1" title="Click for requisition details" ><span class="bg-primary p-1" onclick="requisitionDetailsf('.$id.')" >'. $requisition->req_id .'</span></td>
                <td class="px-1" >'. date('d M, Y', strtotime($requisition->req_date)) .'</td>
                <td class="px-1" >'. ucwords(strtolower($requisition->employee->first_name)) .' '.ucwords(strtolower($requisition->employee->last_name)).'</td>
                <td class="px-1" >'. number_format($requisition->net_amount,2) .'</td>
                <td class="px-1" title="Click for payment/purchase details" ><span onclick="requisitPurchasedf('.$id.')" class="border-bottom border-dark" >'. number_format(($supplier_amount+$cash_amount),2) .' </span></td>                
                <td class="px-1" title="Click for payment/purchase details" ><span onclick="requisitPurchasedf('.$id.')" class="border-bottom border-dark" >'. number_format(($purchase_amount+$workshop_amount),2) .' </span></td>                
                <td class="px-1" >'. number_format($requisition->over_payment,2) .'</td>
                <td class="px-1" >'. number_format($requisition->return_amount,2) .'</td>
                <td class="px-1" >'. number_format($requisition->no_need_amount,2) .'</td>
                <td class="text-center px-0" >
                  <input type="checkbox" value="'.$requisition->req_id.'" name="req_id[]" class="emp-inc-sl" style="width: 20px; height: 20px;" >
                </td>
              </tr>';
            }
            if (Auth::user()->user_type == 'management') {
              $result .= '<tr>
                <td colspan="7" class="text-right" >
                  <button type="button" class="btn btn-primary rmb_notf_btn"  onclick="purchaseNotifiDisf()" >Remove Notification</button>
                </td>
              </tr>';
            }
          $result .= '</tbody>
        </table>
      </form>';
      return $result;
    }


    // purchase details function
    public function purchase_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $requisition = Archive_cash_requisition_master::with('employee')->where('company_id',$company_id)->where('req_id',$req_no)->first();
      $purchases = Purchase_master::with('purchase_employee','stock_inby')->where('company_id',$company_id)->where('req_no',$req_no)->latest()->get();
      $workshops = Workshop_payment::with('user','supplier')->where('company_id',$company_id)->where('req_id',$requisition->req_id)->latest()->get();
      $suppliers = Supplier_payment::with('user','supplier')->where('company_id',$company_id)->where('req_id',$requisition->req_id)->latest()->get();
      $cashs = Cash_requisition_payment_detail::with('payment')->where('company_id',$company_id)->where('req_id',$requisition->req_id)->latest()->get();
      if (count($purchases)) {
        $activep = 'show active';
        $actives = '';
        $activew = '';
        $activer = '';
      }elseif(count($suppliers)){
        $activep = '';
        $actives = 'show active';
        $activew = '';
        $activer = '';
      }elseif(count($workshops)){
        $activep = '';
        $actives = '';
        $activew = 'show active';
        $activer = '';
      }elseif(count($cashs)){
        $activep = '';
        $actives = '';
        $activew = '';
        $activer = 'show active';
      }else{
        $activep = 'show active';
        $actives = '';
        $activew = '';
        $activer = '';
      }
      $net_purchase = 0;
      $net_payment = 0;
      $approve = "";
      $requisitionAmount = $requisition->net_amount;
      $requisitionNetAmount = $requisition->net_amount + $requisition->over_payment;
      if(isset($requisition->over_payment_approve)){
        $requisitionAmount = $requisition->net_amount - $requisition->over_payment;
        $requisitionNetAmount = $requisition->net_amount;
      }elseif($requisition->over_payment>0){
        $approve = "<small class='bg-danger text-white p-1 rounded' >Not Approved</small>";
      }
      $result = '<div class="table-bg mt-2 mb-3 p-2" >        
        <p class="font-weight-bold mb-0" >Requisition By: '.$requisition->employee->first_name.' '.$requisition->employee->last_name.'</p>
        <p class="font-weight-bold mb-0" >Requisition Date: '.date('F d, Y', strtotime($requisition->req_date)).'</p>
        <p class="font-weight-bold mb-0 text-capitalize" >Requisition Type: '.str_replace("_"," ", $requisition->requisition_type).'</p>  
        <nav class="bg-primary d-block font-weight-bold p-2 mb-1 rounded">
          <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <a class="nav-link '.$activep.' " id="purchase-tab" data-toggle="tab" href="#purchase" role="tab" aria-controls="purchase" aria-selected="true">Purchase ('.count($purchases).')</a>
            <a class="nav-link '.$activew.' " id="workshoppay-tab" data-toggle="tab" href="#workshoppay" role="tab" aria-controls="workshoppay" aria-selected="false">Workshop/Service ('.count($workshops).')</a>
            <a class="nav-link '.$actives.' " id="supplierpay-tab" data-toggle="tab" href="#supplierpay" role="tab" aria-controls="supplierpay" aria-selected="false">Supplier Payment ('.count($suppliers).')</a>
            <a class="nav-link '.$activer.' " id="requisitionpay-tab" data-toggle="tab" href="#requisitionpay" role="tab" aria-controls="requisitionpay" aria-selected="false">Requisition Payment ('.count($cashs).')</a>
          </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
          <div class="tab-pane fade '.$activep.'" id="purchase" role="tabpanel" aria-labelledby="nav-home-tab">
            <table class="table table-hover table-striped "> 
              <thead class="bg-primary text-center" >
                <th class="align-middle" >SL</th>
                <th class="align-middle" >Lot No</th>
                <th class="align-middle" >Invoice Date</th>
                <th class="align-middle" >Invoice No</th>           
                <th class="align-middle" >Purchase Amount</th>
                <th class="align-middle" >Purchase By</th>
                <th class="align-middle" >Stock In</th>
              </thead>
              <tbody>';
                if(count($purchases)){
                  $total = 0;
                  foreach($purchases as $key=>$purchase){
                    $result .= '<tr>
                      <td class="text-center">'. ++$key .'</td>
                      <td class="text-center">'.$purchase->lot_no.'</td>
                      <td class="text-center">'. date('F d, Y', strtotime($purchase->supplier_invoice_date)) .'</td>
                      <td class="text-center">'. $purchase->supplier_invoice .'</td>
                      <td class="text-right pr-3">'. number_format($purchase->net_amount,2) .'</td>                
                      <td class="text-center" >';
                      if (isset($purchase->purchase_employee)) {
                        $result .= $purchase->purchase_employee->first_name.' '.$purchase->purchase_employee->last_name;
                      }
                      $result .= '</td>
                      <td class="text-center" >'.$purchase->stock_inby->first_name.' '.$purchase->stock_inby->last_name.'</td>
                    </tr>';
                    $total += $purchase->net_amount;
                  }
                  $net_purchase += $total;
                  $result .= '<tr>
                      <td class="text-right font-weight-bold pr-2" colspan="4">Total Purchase Amount: </td>
                      <td class="text-right font-weight-bold pr-3" >'.number_format($total,2).'</td>
                      <td></td>
                      <td></td>
                  </tr>';
                }else{
                  $result .= '<tr>
                      <td class="text-center font-weight-bold" colspan="7">Purchase not found!!!</td>
                  </tr>';
                }
              $result .= '</tbody>
            </table>
          </div>
          <div class="tab-pane fade '.$activew.'" id="workshoppay" role="tabpanel" aria-labelledby="nav-profile-tab">
            <table class="table table-hover table-striped "> 
              <thead class="bg-primary text-center" >
                <th class="align-middle" >SL</th>
                <th class="align-middle" >Workshop/Service Supplier</th>
                <th class="align-middle" >Payment Date</th>
                <th class="align-middle" >Payment Type</th>       
                <th class="align-middle" >Payment By</th>       
                <th class="align-middle" >Paid Amount</th>
              </thead>
              <tbody>';
                if(count($workshops)){
                  $total = 0;
                  foreach($workshops as $key=>$workshops){
                    $result .= '<tr>
                      <td class="text-center">'. ++$key .'</td>
                      <td class="text-center">'. ucwords(strtolower($workshops->supplier->company_name)).'</td>
                      <td class="text-center">'. date('F d, Y', strtotime($workshops->payment_date)).'</td>
                      <td class="text-center">'. ucwords($workshops->payment_type) .'</td>
                      <td class="text-right pr-2">'. ucwords($workshops->user->first_name) .' '. ucwords($workshops->user->last_name) .'</td>                
                      <td class="text-right pr-3">'. number_format($workshops->amount,2) .'</td>                
                    </tr>';
                    $total += $workshops->amount;
                  }
                  $net_purchase += $total;
                  $result .= '<tr>
                      <td class="text-right font-weight-bold pr-2" colspan="5">Total Payment Amount: </td>
                      <td class="text-right font-weight-bold pr-3" >'.number_format($total,2).'</td>
                  </tr>';
                }else{
                  $result .= '<tr>
                    <td class="text-center font-weight-bold" colspan="6">Workshop/Service bill payment not found!!!</td>
                  </tr>';
                }
              $result .= '</tbody>
            </table>
          </div>                      
          <div class="tab-pane fade '.$actives.'" id="supplierpay" role="tabpanel" aria-labelledby="nav-profile-tab">
            <table class="table table-hover table-striped "> 
              <thead class="bg-primary text-center" >
                <th class="align-middle" >SL</th>
                <th class="align-middle" >Supplier</th>
                <th class="align-middle" >Payment Date</th>
                <th class="align-middle" >Payment Type</th>       
                <th class="align-middle" >Payment By</th>       
                <th class="align-middle" >Paid Amount</th>
              </thead>
              <tbody>';
                if(count($suppliers)){
                  $total = 0;
                  foreach($suppliers as $key=>$suppliers){
                    $result .= '<tr>
                      <td class="text-center">'. ++$key .'</td>
                      <td class="text-center">'. ucwords(strtolower($suppliers->supplier->company_name)).'</td>
                      <td class="text-center">'. date('F d, Y', strtotime($suppliers->receipt_date)).'</td>
                      <td class="text-center">'. ucwords($suppliers->payment_type) .'</td>
                      <td class="text-right pr-2">'. ucwords($suppliers->user->first_name) .' '. ucwords($suppliers->user->last_name) .'</td>                
                      <td class="text-right pr-3">'. number_format($suppliers->amount,2) .'</td>                
                    </tr>';
                    $total += $suppliers->amount;
                  }
                  $net_payment += $total;
                  $result .= '<tr>
                      <td class="text-right font-weight-bold pr-2" colspan="5">Total Payment Amount: </td>
                      <td class="text-right font-weight-bold pr-3" >'.number_format($total,2).'</td>
                  </tr>';
                }else{
                  $result .= '<tr>
                    <td class="text-center font-weight-bold" colspan="6">Supplier payment not found!!!</td>
                  </tr>';
                }
              $result .= '</tbody>
            </table>
          </div>            
          <div class="tab-pane fade '.$activer.'" id="requisitionpay" role="tabpanel" aria-labelledby="nav-profile-tab">
            <table class="table table-hover table-striped "> 
              <thead class="bg-primary text-center" >
                <th class="align-middle" >SL</th>
                <th class="align-middle" >Payment Date</th>
                <th class="align-middle" >Payment Type</th>           
                <th class="align-middle" >Requisition Amount</th>         
                <th class="align-middle" >Paid Amount</th>
              </thead>
              <tbody>';
                if(count($cashs)){
                  foreach($cashs as $key=>$cashreq){
                    $result .= '<tr>
                      <td class="text-center">'. ++$key .'</td>
                      <td class="text-center">'. date('F d, Y', strtotime($cashreq->payment->payment_date)).'</td>
                      <td class="text-center">'. ucwords($cashreq->payment->payment_method) .'</td>              
                      <td class="text-right pr-3">'. number_format($requisition->net_amount,2) .'</td>                  
                      <td class="text-right pr-3">'. number_format($cashreq->amount,2) .'</td>                     
                    </tr>';
                  }
                  $result .= '<tr>
                      <td class="text-right font-weight-bold pr-2" colspan="3">Total Payment Amount: </td>
                      <td class="text-right font-weight-bold pr-3" >'.number_format($requisition->net_amount,2).'</td>
                      <td class="text-right font-weight-bold pr-3" >'.number_format($requisition->paid_amount,2).'</td>>
                  </tr>';
                }else{
                  $result .= '<tr>
                    <td class="text-center font-weight-bold" colspan="4">Cash requisition payment not found!!!</td>
                  </tr>';
                }
              $result .= '</tbody>
            </table>
          </div>                                          
          <p class="font-weight-bold text-right pr-3">
            <span>Requisition Amount: </span>
            <span>'.number_format($requisitionAmount,2).'</span>
          </p>
          <p class="font-weight-bold text-right pr-3">
            <span class="d-inline-block ml-2">'.$approve.'</span>
            <span class="d-inline-block">Extra Amount: </span>
            <span class="d-inline-block">'.number_format($requisition->over_payment,2).'</span>
          </p>
          <p class="font-weight-bold text-right pr-3">
            <span>Net Requisition Amount: </span>
            <span>'.number_format($requisitionNetAmount,2).'</span>
          </p>
          <p class="font-weight-bold text-right pr-3">
            <span>Total Paid Amount: </span>
            <span>'.number_format($requisition->paid_amount,2).'</span>
          </p>                                 
          <p class="font-weight-bold text-right pr-3">
            <span>Total Purchase & Workshop/Service Amount: </span>
            <span>'.number_format($net_purchase,2).'</span>
          </p>                                 
        </div>
      </div>';
      return $result;
    }




            // purchase notification dissmiss function
    public function purchase_notification_dismiss(Request $request)
    {
      $company_id = Auth::user()->company_id;
      if (isset($request->req_id)) {      
        foreach ($request->req_id as $key => $data) {
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$request['req_id'][$key])->update(['status'=>1,'updated_at'=>Carbon::now()]);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$request['req_id'][$key])->update(['status'=>1,'updated_at'=>Carbon::now()]);
        }
      }
      if (isset($request->req_no)) {      
        foreach ($request->req_no as $key => $data) {
         Requisition_master::where('company_id',$company_id)->where('req_no',$request['req_no'][$key])->update(['status'=>1,'updated_at'=>Carbon::now()]);
        }
      }
      Toastr::success('Notification dismiss successfully','Success');
      return back();
    }
    



    // employee schedule report function
    public function employee_schedule_report()
    {
        $company_id = Auth::user()->company_id;
        $date = date('Y-m-d');
        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $date)->groupBy('factory_id')->get();

        $result = '';
        $result .= '<table class="table table-hover table-bordered">';
          if (count($masters) > 0) {
            foreach($masters as $key_m=>$m_data){
              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->orderBy('emp_id')->get();
              $result .= '<thead class="bg-primary font-weight-bold text-white">
                <tr>
                  <th colspan="8" class="align-middle text-capitalize">';
                    if(isset($m_data->factory)){
                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                    }else{
                      $result .= '----';
                    }
                  $result .= '</th>
                </tr>
              </thead>
              <tbody>
                <tr class="font-weight-bold text-white bg-secondary text-center">
                  <td class="align-middle">Date</td>
                  <td class="align-middle">Employee</td>
                  <td class="align-middle">Check In</td>
                  <td class="align-middle">Check Out</td>
                  <td class="align-middle">Job</td>
                  <td class="align-middle">Category</td>
                  <td class="align-middle">Description</td>
                  <td class="align-middle text-center">Action</td>
                </tr>';
                foreach($all_schedules as $key_emp=>$data){
                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                    foreach($schedule_details as $key=>$schedule_d){
                    $result .= '<tr class="border-bottom border-dark">';

                      if ($key == 0) {
                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                          if(isset($data->employee)){
                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                          }else{
                            $result .= '----';
                          }
                        $result .= '</td>';

                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                        if ($data->checkin_time != NULL) {
                          $result .= date("h:i a", strtotime("$data->checkin_time"));
                        }else{
                          $result .= '----';
                        }
                        $result .= '</td>
                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                        if ($data->checkout_time != NULL) {
                          $result .= date("h:i a", strtotime("$data->checkout_time"));
                        }else{
                          $result .= '----';
                        }
                        $result .= '</td>';
                      }

                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                      if ($key == 0) {
                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                        </td>';
                      }
                    $result .= '</tr>';
                  }
                }
            }
          }else{
              $result .= '<tr>
                <td colspan="8" class="font-weight-bold text-center">Today Schedule Not Found!!!</td>
              </tr>';
          }
        $result .= '</tbody>
        </table>';

        return $result;
    }


    // schedule chat function
    public function schedule_chat_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $schedule_id = $request->schedule_id;
        $master = Schedule_detail_view::with('factory', 'employee')->where('company_id', $company_id)->where('schedule_id', $schedule_id)->first();
        $group_chat = Group_chat::where('company_id', $company_id)->where('schedule_id', $schedule_id)->orderBy('time', 'DESC')->orderBy('date', 'DESC')->first();
        $result = '';
        $result .= '<div class="col-md-12 px-0">              
            <p class="p-0 m-0 font-weight-bold">Factory: '.$master->factory->company_name.'</p>
            <p class="text-capitalize p-0 m-0 font-weight-bold" >Employee: ';
            if(isset($master->employee)){
              $result .= $master->employee->first_name; $result .= '&nbsp'; $result .= $master->employee->last_name;
            }else{
              $result .= '---- ';
            }
            $result .= '</p>
            <p class="p-0 m-0 font-weight-bold">Schedule Date: '.date('F d, Y',strtotime($master->date)).'</p> 
        </div>
        <div class="col-md-12 mt-2 px-0">
            <table class="table table-hover table-striped">
                <thead class="bg-primary font-weight-bold text-white">
                  <tr>
                    <th class="align-middle text-center">SL#</th>
                    <th class="align-middle">Time</th>
                    <th class="align-middle">Message</th>
                  </tr>
                </thead>
                <tbody class="">';
                if ($group_chat){
                    $result .= '<tr>
                        <td class="align-middle text-center px-1">1</td>
                        <td class="align-middle px-1">';
                        if ($group_chat->time != NULL) {
                          $result .= date_format(date_create($group_chat->time), 'G:i A');
                        }else{
                          $result .= '----';
                        }
                        $result .= '</td>';
                        if ($group_chat->msg_type == 'text') {
                            $result .= '<td class="align-middle px-1">'.$group_chat->message.'</td>';
                        }else{
                          $result .= '<td class="align-middle text-center px-1"><i class="fa fa-file-image-o" aria-hidden="true"></i> This schedule has no text messages. and message type images.</td>';
                        }
                    $result .= '</tr>';
                }else{
                  $result .= '<tr>
                      <th colspan="3" class="align-middle text-center" >Opps!!! Data not found.</th>
                  </tr>' ;
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }



        // pending report check function
    public function pending_report()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $data['quotation'] = Quotation_master::where('company_id', $company_id)->whereNull('checked_by')->count();
        // $data['requisition'] = Requisition_master::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['bill'] = Bill_master::where('company_id', $company_id)->whereNull('checked_by')->count();
        $bills = Bill_master::where('company_id', $company_id)->whereNull('checked_by')->get();
        $bill_no = array_column($bills->toArray(),'bill_no');
        $data['challan'] = Challan_master::where('company_id', $company_id)->whereNotIn('bill_no',$bill_no)->whereNull('checked_by')->count();
        if(Auth::user()->user_type == "management"){
          $data['purchase'] = Purchase_master::where('company_id', $company_id)->whereNotNull('supplier_id')->where('checked', 0)->count();
        }else{
          $data['purchase'] = Purchase_master::where('company_id', $company_id)->whereNotNull('supplier_id')->where('purchase_type','!=','foreign')->where('checked', 0)->count();
        }
        //$data['stock'] = Purchase_detail::where('company_id', $company_id)->where('checked',0)->where('lot_no','000000')->count();
        $data['stock'] = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'opening_stock')->where('checked', 0)->count();
        $data['repair'] = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'repair_stock')->where('checked', 0)->count();
        $data['damage'] = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'damage_stock')->where('checked', 0)->count();
        $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('status','received')->whereNull('checked_by')->count();
        // $data['supplier_payment'] = Supplier_payment::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['workshop'] = Workshop_challan_master::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['workshop_bill'] = Workshop_bill_master::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['workshop_payment'] = Workshop_payment::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['total_pending'] =( $data['quotation'] + $data['bill'] + $data['purchase'] + $data['stock'] + $data['repair'] + $data['damage'] + $data['money_receipt'] + $data['workshop'] + $data['workshop_bill'] + $data['workshop_payment'] + $data['challan']);
        return json_encode($data);
    }


        // pending report approve function
    public function pending_report_approve()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $date = Carbon::today()->subDays(90);

        $data['quotation'] = Quotation_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized')->count();
        // $data['requisition'] = Requisition_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->count();
        $data['bill'] = Bill_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->count();
        $bills = Bill_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
        $bill_no = array_column($bills->toArray(),'bill_no');
        $data['challan'] = Challan_master::where('company_id', $company_id)->whereNotIn('bill_no',$bill_no)->whereNotNull('checked_by')->whereNull('authorized')->count();
        $data['workshop_bill'] = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->count();
        $data['workshop_payment'] = Workshop_payment::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized_by')->count();
        $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('status','received')->whereNotNull('checked_by')->whereNull('authorized_by')->count();
        $data['pending_bill'] = Bill_master::where('created_at', '<=', date($date))->where('due_amount','>',0)->whereNotNull('approved_by')->where(function ($query) {
                $query->where('bill_type', 'new_bill')
                      ->orWhere('bill_type', 'repair_bill');
            })->count();
        $data['supplier_payment'] = Supplier_payment::where('company_id', $company_id)->whereNull('checked_by')->count();
        $data['tada_payment'] = Tada_payment_master::where('company_id', $company_id)->whereNull('approve_by')->count();
        $data['requisition_payment'] = Cash_requisition_payment_master::where('company_id', $company_id)->whereNull('approve_by')->count();
        $data['overtime'] = Overtime_payment::where('company_id', $company_id)->whereNull('approve_by')->count();
        $data['investorPayment'] = Investor_profit_payment::where('company_id', $company_id)->whereNull('approve_by')->count();
        $data['total_pending'] = ($data['quotation'] + $data['bill'] + $data['workshop_bill'] +  $data['workshop_payment'] + $data['supplier_payment'] + $data['tada_payment'] + $data['requisition_payment'] + $data['challan'] + $data['overtime'] + $data['investorPayment']);        
        return json_encode($data);
    }
    
    
    
    
            // product reorder check function
    public function product_reorder_check()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $reorder = 0;
        $stock = Purchase_details_view::with('product')->where('company_id', $company_id)->where(function($query){
                $query->where('purchase_type','opening_stock')
                ->orWhere('purchase_type', 'local')
                ->orWhere('purchase_type', 'foreign');
            })->where('countdown_qty','>',0)->groupBy('product_id')->get('product_id');
        foreach ($stock as $key => $value) {
            $stock_qty = Purchase_details_view::where('company_id', $company_id)->where(function($query){
                $query->where('purchase_type','opening_stock')
                ->orWhere('purchase_type', 'local')
                ->orWhere('purchase_type', 'foreign');
            })->where('countdown_qty','>',0)->where('product_id', $value->product_id)->sum('countdown_qty');
            if ($value->product->reorder <= $stock_qty) {
                $reorder++;
            }
        }
        $data['reorder'] = $reorder;
        echo json_encode($data);
    }
    
    
    
        // schedule data transfer
    public function apps_schedule_transfer()
    {
        $company_id = Auth::user()->company_id;        

        // schedule report insert section

            $check_last = Schedule_master::where('company_id', $company_id)->orderBy('date','desc')->first(); 
            
            if ($check_last) {
              $max_date = date_format(date_create(date('d-m-Y', strtotime($check_last->date. ' - 7 days'))),"d-m-Y");
              $date = date_format(date_create($max_date),"Y-m-d");          
              $date_s = str_replace("-", '', $date);
              $last = $date_s.date('His');
            }else{
              $last = Schedule_master::where('company_id', $company_id)->max('create_time');
            }

            if (isset($last)) {
              $from = $last+1;
              $to = date('YmdHis');
              $ref = $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
            }else{
              $ref = $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("created_at");
            }    

            $schedule = $ref->getValue();  
            // echo $to;
           
            if (isset($schedule)) {
              foreach ($schedule as $key => $value) {
                $ap_date = date_format(date_create($value['date']),"Y-m-d");
                $ap_date =  str_replace('-','',$ap_date);
                $date = "20200101";
                if ($ap_date >= $date && $value['date'] != "" && $value['factoryId'] != 0) {
                    $date = date_format(date_create($value['date']),"Y-m");
                    $date = date('Y-m', strtotime($date));
                    $check = Schedule_master::where('company_id', $company_id)->where('apps_schedule_id', $value['scheduleId'])->first();                    
                    if ($check) {
                        if (isset($value['emp_id'])) {
                            $employee = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['emp_id'])->first();
                            if ($employee) {
                                $emp_id = $employee->emp_id;
                            }else{
                              $emp_id = NULL;
                            }
                        }else{
                            $emp_id = NULL;
                        }

                        if (isset($value['userId'])) {
                            $user = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['userId'])->first();
                            if ($user) {
                                $user_id = $user->emp_id;
                            }else{
                                $user_id = NULL;
                            }
                              
                        }else{
                            $user_id = NULL;
                        }
                          
                        $data_m = array();
                        if (isset($value['emp_id'])) {
                            $data_m['emp_id'] = $emp_id;
                        }
                        $data_m['factory_id'] = $value['factoryId'];
                        $data_m['date'] = date_format(date_create($value['date']),"Y-m-d");
                        if (isset($value['created_at'])) {
                            $data_m['create_time'] = $value['created_at'];
                        }else{
                            $data_m['create_time'] = 0;
                        }
                        if (isset($value['status'])) {
                            $data_m['status'] = $value['status'];
                        }              
                        $data_m['user_id'] = $user_id;
                        $result = Schedule_master::where('company_id',$company_id)->where('apps_schedule_id', $check->apps_schedule_id)->update($data_m);

                        if (isset($value['list'])) {
                            Schedule_detail::where('company_id',$company_id)->where('schedule_id',$check->schedule_id)->delete(); 
                            foreach ($value['list'] as $key => $des) {
                              if (isset($des['categoryId'])) {               
                                $category = Old_Apps_category::where('category_id', $des['categoryId'])->where('company_id',$company_id)->first();
                                if ($category) {
                                    $category_id = $category->id;
                                }else{
                                    echo $des['categoryId'];
                                    die;
                                }                            
                              }

                              if (isset($des['jobId'])) {
                                $job = Old_Apps_job::where('job_id', $des['jobId'])->where('company_id',$company_id)->first();
                                $job_id = $job->id;                            
                              }

                              if (isset($des['jobDes'])) {
                                $description = $des['jobDes'];
                              }

                              $data_d = array();
                              $data_d['schedule_id'] = $check->schedule_id;
                              $data_d['company_id'] = $company_id;
                              $data_d['factory_id'] = $value['factoryId'];
                              $data_d['category_id'] = $category_id;
                              $data_d['description'] = $description;
                              $data_d['job_id'] = $job_id;
                              $data_d['date'] = date_format(date_create($value['date']),"Y-m-d");
                              Schedule_detail::insert($data_d);
                            }
                        }
                    }else{ 
                        $total = Schedule_master::where('company_id', $company_id)->where('count_date', $date)->get(); 
                        $total = count($total)+1;
                        if ($total>0) {
                            $schedule_id = $ap_date.$total;
                        }else{                    
                            $schedule_id = $ap_date.'1';
                        }            
                      
                        if (isset($value['emp_id'])) {
                              $employee = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['emp_id'])->first();
                              if ($employee) {
                                  $emp_id = $employee->emp_id;
                              }else{
                                $emp_id = NULL;
                              }
                        }else{
                            $emp_id = NULL;
                        }

                        if (isset($value['userId'])) {
                              $user = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['userId'])->first();
                              if ($user) {
                                $user_id = $user->emp_id;
                              }else{
                                $user_id = NULL;
                              }
                              
                        }else{
                            $user_id = NULL;
                        }
                          
                        $data_m = array();
                        $data_m['schedule_id'] = $schedule_id;
                        $data_m['apps_schedule_id'] = $value['scheduleId'];
                        $data_m['company_id'] = $company_id;
                        if (isset($value['emp_id'])) {
                            $data_m['emp_id'] = $emp_id;
                        }
                        $data_m['factory_id'] = $value['factoryId'];
                        $data_m['count_date'] = $date;
                        $data_m['date'] = date_format(date_create($value['date']),"Y-m-d");
                        if (isset($value['created_at'])) {
                            $data_m['create_time'] = $value['created_at'];
                        }else{
                            $data_m['create_time'] = 0;
                        }
                        if (isset($value['status'])) {
                            $data_m['status'] = $value['status'];
                        }              
                        $data_m['user_id'] = $user_id;
                        $result = Schedule_master::insert($data_m);

                        if (isset($value['list'])) { 
                            foreach ($value['list'] as $key => $des) {
                              if (isset($des['categoryId'])) {               
                                $category = Old_Apps_category::where('category_id', $des['categoryId'])->where('company_id',$company_id)->first();
                                if ($category) {
                                    $category_id = $category->id;
                                }else{
                                    echo $des['categoryId'];
                                    die;
                                }
                                                            
                              }

                              if (isset($des['jobId'])) {
                                $job = Old_Apps_job::where('job_id', $des['jobId'])->where('company_id',$company_id)->first();
                                $job_id = $job->id;                            
                              }

                              if (isset($des['jobDes'])) {
                                $description = $des['jobDes'];
                              }

                              $data_d = array();
                              $data_d['schedule_id'] = $schedule_id;
                              $data_d['company_id'] = $company_id;
                              $data_d['factory_id'] = $value['factoryId'];
                              $data_d['category_id'] = $category_id;
                              $data_d['description'] = $description;
                              $data_d['job_id'] = $job_id;
                              $data_d['date'] = date_format(date_create($value['date']),"Y-m-d");
                              Schedule_detail::insert($data_d);
                            }
                        }
                    }                
                }     
              } 
            }

        // schedule report data insert section end

    }  

    
    
    
    
    
          // chat data transfer
    public function apps_chat_transfer()
    {
        $company_id = Auth::user()->company_id;        


        // chat data insert start 

            $check_lastc = Service_group_chat::where('company_id', $company_id)->orderBy('date','desc')->first(); 
            if ($check_lastc) {
              $max_date = date_format(date_create(date('d-m-Y', strtotime($check_lastc->date. ' - 2 days'))),"d-m-Y");
              $date = date_format(date_create($max_date),"Y-m-d");          
              $date_s = str_replace("-", '', $date);
              $last_chat = $date_s.date('His');
            }else{
              $last_chat = Service_group_chat::where('company_id', $company_id)->max('create_time');
            }    
            if (isset($last_chat)) {
                $from = $last_chat+1;
                $to = date('YmdHisu');
                $ref = $this->db()->getReference("Group/Service")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
            }else{
              $ref = $this->db()->getReference("Group/Service")->orderByChild("created_at");
            }  

            $chat = $ref->getValue();
       
            if (isset($chat)) {
              foreach ($chat as $key => $value) {
                
                if (isset($value['date'])) {                            
                  $chat_date = date_format(date_create($value['date']),"Y-m-d");
                  $chat_date =  str_replace('-','',$chat_date);
                  $date = "20200101";              
                  if ($chat_date >= $date && $value['date'] != "") {
                    if (isset($value['msgKey']) ) { 
                      $check = Service_group_chat::where('company_id', $company_id)->where('apps_msg_id', $value['msgKey'])->first();
                        if (!$check) {                        
                            $date = date_format(date_create($value['date']),"Y-m");
                            $date = date('Y-m', strtotime($date));
                            $totalc = Service_group_chat::where('company_id', $company_id)->where('count', $date)->get();
                            $cal_date = date_format(date_create($value['date']),"Y-m-d");
                            $cal_date =  str_replace('-','',$cal_date);
                            $totalc = count($totalc)+1;
                            if ($totalc>0) {
                                $chat_id = $cal_date.''.$totalc;
                            }else{                    
                                $chat_id = $cal_date.'1';
                            }                  
                              
                            if (isset($value['sender'])) {
                              $employee = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['sender'])->first();
                              if ($employee) {
                                  $emp_id = $employee->emp_id;
                              }else{
                                $emp_id = NULL;
                              }
                            }else{
                                $emp_id = NULL;
                            }

                            
                              $data_cm = array();
                              $data_cm['chat_id'] = $chat_id;
                              $data_cm['apps_msg_id'] = $value['msgKey'];
                              $data_cm['company_id'] = $company_id;

                              $data_cm['sender_id'] = $emp_id;
                              if (isset($value['message'])) {
                                $data_cm['message'] = $value['message'];
                              }  
                              $data_cm['time'] = $value['time']; 
                              $data_cm['date'] = date_format(date_create($value['date']),"Y-m-d");
                              $data_cm['count'] = $date;
                              if (isset($value['sparePart'])) {
                                $data_cm['spare_part'] = $value['sparePart'];
                              }
                              $data_cm['msg_type'] = $value['msgType'];
                              if (isset($value['jobId'])) {
                                $job = Old_Apps_job::where('job_id', $value['jobId'])->where('company_id',$company_id)->first();
                                if ($job) {
                                    $data_cm['job_id'] = $job->id;
                                    $cjob_id = $job->id;
                                }else{
                                    $cjob_id = '';
                                }
                              }else{
                                $cjob_id = '';
                              }
                              
                              if (isset($value['factoryId'])) {
                                if ($value['factoryId'] != 0) {
                                    $data_cm['factory_id'] = $value['factoryId'];
                                    $cfactory_id = $value['factoryId'];
                                }else{
                                    $data_cm['factory_id'] = NULL;
                                    $cfactory_id = NULL;
                                }
                                
                              }else{
                                $cfactory_id = '';
                              }
                              if (isset($value['parentMsgKey'])) {
                                $parmsg = Service_group_chat::where('company_id', $company_id)->where('apps_msg_id', $value['parentMsgKey'])->where('sender_id', $emp_id)->first();
                                if ($parmsg) {
                                    $data_cm['parent_id'] = $parmsg->chat_id;
                                }
                                
                              }
                              if (isset($value['created_at'])) {
                                  $data_cm['create_time'] = $value['created_at'];
                              }
                              $date_sch = date_format(date_create($value['date']),"Y-m-d");
                              $schedulem = Schedule_detail_view::where('company_id', $company_id)->where('factory_id', $cfactory_id)->where('job_id',$cjob_id)->where('date', $date_sch)->where('emp_id', $emp_id)->first();
                              if ($schedulem) {
                                  $data_cm['schedule_id'] = $schedulem->schedule_id;
                              }
                              $result = Service_group_chat::insert($data_cm);

                              // image data insert
                              $chat_id = $chat_id;
                            if ($result) {
                                if (strtolower($value['msgType']) == 'image') {
                                    $chat_id = $chat_id;
                                    $data_im = array();
                                    $data_im['chat_id'] = $chat_id;
                                    $data_im['sender_id'] = $emp_id;
                                    if (isset($value['factoryId'])) {
                                        if ($value['factoryId'] != 0) {
                                            $data_im['factory_id'] = $value['factoryId'];
                                        }else{
                                            $data_im['factory_id'] = NULL;
                                        }
                                    }
                                    $data_im['company_id'] = $company_id;
                                    $data_im['aps_id'] = $value['msgKey'];
                                    $data_im['image'] = $value['imageUri'];
                                    $data_im['image_type'] = $value['imageType'];
                                    $data_im['count'] = $date;
                                    $data_ram = Service_group_chat_image::insert($data_im);
                                    
                                }

                                $chat_id = $chat_id;    
                                    // location data insert
                                if (strtolower($value['msgType']) == 'location') {
                                    $chat_id = $chat_id;
                                    $data_am = array();
                                    $data_am['chat_id'] = $chat_id;
                                    $data_am['company_id'] = $company_id;
                                    $data_am['sender_id'] = $emp_id;
                                    if (isset($value['factoryId'])) {
                                        if ($value['factoryId'] != 0) {
                                            $data_am['factory_id'] = $value['factoryId'];
                                        }else{
                                            $data_am['factory_id'] = NULL;
                                        }
                                    }
                                    $data_am['latitude'] = $value['latitude'];
                                    $data_am['longitude'] = $value['longitude'];
                                    $data_am['address'] = $value['address'];
                                    $data_am['count'] = $date;
                                    $data_rim = Service_group_chat_address::insert($data_am);
                                }

                                $chat_id = $chat_id;
                                    // video data insert
                                if (strtolower($value['msgType']) == 'video') {
                                    $chat_id = $chat_id;
                                    $data_vm = array();
                                    $data_vm['chat_id'] = $chat_id;
                                    $data_vm['company_id'] = $company_id;
                                    $data_vm['sender_id'] = $emp_id;
                                    if (isset($value['factoryId'])) {
                                        if ($value['factoryId'] != 0) {
                                            $data_vm['factory_id'] = $value['factoryId'];
                                        }else{
                                            $data_vm['factory_id'] = NULL;
                                        }
                                    }
                                    $data_vm['video'] = $value['videoUri'];
                                    $data_vm['count'] = $date;
                                    $data_rvm = Service_group_chat_video::insert($data_vm);
                                }
                            }
                                                   
                        }
                    }             
                  }
                  
                }     
              } 
            }

        // chat data insert end
    }
    
    
    
    
            // sales return amount update
    // public function bill_return_amount()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $bills = Bill_detail::where('company_id', $company_id)->where('return_qty','>',0)->get();
    //     foreach ($bills as $key => $data) {
    //         $total = $data->return_qty * $data->sell_price;
    //         $details = array();
    //         $details['return_amount'] = $total;
    //         $details['updated_at'] = Carbon::now();
    //         Bill_detail::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->update($details);

    //         $master = Bill_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->first();
    //         $update = array();
    //         $update['net_return_amount'] = $master->net_return_amount + $total;
    //         if($master->vat >0){
    //             $return_vat_amount = (($total * $master->vat)/ 100);
    //         }else{
    //             $return_vat_amount = 0;
    //         }
    //         $update['return_vat_amount'] = $master->return_vat_amount + $return_vat_amount;

    //         if($master->discount>0){
    //             $update['return_discount'] = $master->return_discount + ($data->discount * $data->return_qty);
    //         }

    //         if ($return_vat_amount>0 && $master->vat_type == 'vat_on_total') {
    //             $update['due_amount'] = $master->due_amount - ($return_vat_amount + $total);
    //         }else{
    //           $update['due_amount'] = $master->due_amount - $total; 
    //         }  

    //         $update['updated_at'] = Carbon::now();  
    //         Bill_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->update($update);
    //     }
    // }
    
    
            // repair price update
    // public function repair_price_update()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $products = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
    //                 $query->where('bill_type', 'repair_bill')
    //                       ->orWhere('bill_type', 'new_bill');
    //             })->where('purchase_price','<','1000')->get();
    //         foreach ($products as $key => $value) {
    //             if ($value->bill_type == 'repair_bill') {
    //                 $requisition = Requisition_detail::where('company_id',$company_id)->where('req_no', $value->bill->req_no)->where('product_id', $value->product_id)->first();
    //                 $actual_price = $requisition->unit_price;
    //                 $sales_price = $value->sell_price;
    //                 $percentage = (($sales_price * 2) / 100);
    //                 if ($actual_price<$percentage) {
    //                     $data_m = array();
    //                     $data_m['unit_price'] = $percentage;
    //                     $data_m['total_price'] = $requisition->qty * $percentage;
    //                     $data_m['updated_at'] = Carbon::now();
    //                     Requisition_detail::where('company_id',$company_id)->where('req_no', $value->bill->req_no)->where('product_id', $value->product_id)->update($data_m);
                        
    //                 }  
    //             }         

    //         }
    // }
    
    
            // sales return functin
   public function sales_return_update()
    {
        $company_id = Auth::user()->company_id;
        // $returns = Sales_return_detail::where('company_id', $company_id)->get();
        // foreach ($returns as $key => $value) {
        //     $return = Bill_detail::where('company_id',$company_id)->where('bill_no', $value->bill_no)->where('product_id',$value->product_id)->first();
        //     if ($return) {
        //         $data_m = array();
        //         $data_m['return_qty'] = $return->return_qty + $value->qty;
        //         $data_m['updated_at'] = Carbon::now();
        //         Bill_detail::where('company_id',$company_id)->where('bill_no', $value->bill_no)->where('product_id',$value->product_id)->update($data_m);
                
        //     }
        // }
        
        // $returns = Sales_return_product_serial::where('company_id', $company_id)->get();
        // foreach ($returns as $key => $value) {
        //     $return = Bill_product_serial::where('company_id',$company_id)->where('bill_no', $value->bill_no)->where('product_id',$value->product_id)->where('product_sl',$value->product_sl)->first();
        //     if ($return) {
        //         $data_m = array();
        //         $data_m['return_qty'] = $return->return_qty + $value->qty;
        //         $data_m['updated_at'] = Carbon::now();
        //         Bill_product_serial::where('company_id',$company_id)->where('bill_no', $value->bill_no)->where('product_id',$value->product_id)->where('product_sl',$value->product_sl)->update($data_m);
                
        //     }
        // }
        
        
    }
    
    
            // apps cash requisition transfer function
    public function apps_cash_req_transfer()
    {
        $company_id = Auth::user()->company_id;
        $sl = 1;
        $ref = $this->db()->getReference("CashRequisition"); 
        $requisitions = $ref->getValue();  
        // print_r($requisitions);
        // die;
        foreach ($requisitions as $key => $value) {
            if (isset($value['userId'])) {          
                $user = Employee::where('company_id', $company_id)->where('apps_emp_id', $value['userId'])->first(); 
                if ($value['approveById']) {
                    $employee = Employee::where('company_id', $company_id)->where('apps_emp_id', $value['approveById'])->first();                
                    if ($employee) {
                        $approve_by = $employee->emp_id;
                        $approve_status = 1;
                    }else{
                        $approve_by = NULL;
                        $approve_status = 0;
                    }
                }else{
                    $approve_by = NULL;
                    $approve_status = 0;
                }

                if ($value['paidBy_Id']) {
                    $employee = Employee::where('company_id', $company_id)->where('apps_emp_id', $value['paidBy_Id'])->first();
                    if ($employee) {
                        $paid_by = $employee->emp_id;
                        $paid_status = 1;
                        $paid_amount = $value['totalAmount'];
                        $due_amount = 0;
                    }else{
                        $paid_by = NULL;
                        $paid_status = 0;
                        $paid_amount = 0;
                        $due_amount = $value['totalAmount'];
                    }
                    
                }else{
                    $paid_by = NULL;
                    $paid_status = 0;
                    $paid_amount = 0;
                    $due_amount = $value['totalAmount'];
                }

                if ($user && count($value['requisitionList'])>0) {
                    $data_m = array();
                    $req_id = 'CR-'.str_replace('-', '', $value['date']).$sl++;
                    $data_m['company_id'] = $company_id;
                    $data_m['req_id'] = $req_id;
                    $data_m['emp_id'] = $user->emp_id;
                    $data_m['req_date'] = date_format(date_create($value['date']),"Y-m-d");
                    $data_m['requisition_type'] = 'personal';
                    $data_m['net_amount'] = $value['totalAmount'];
                    $data_m['paid_amount'] = $paid_amount;
                    $data_m['due_amount'] = $due_amount;
                    $data_m['approve_by'] = $approve_by;
                    $data_m['approve_status'] = $approve_status;
                    $data_m['paid_by'] = $paid_by;
                    $data_m['paid_status'] = $paid_status;
                    $data_m['user_id'] = $user->emp_id;
                    $data_m['status'] = 0;
                    $data_m['created_at'] = Carbon::now();
                    $data_m['date'] = date_format(date_create($value['date']),"Y-m");
                    $result_m = Newcash_requisition_master::insert($data_m);                
                    foreach ($value['requisitionList'] as $key_d => $value_d) {
                        $purpose = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type_id',$value_d['purposeTypeId'])->first();
                        $data_d = array();
                        $data_d['req_id'] = $req_id;
                        $data_d['company_id'] = $company_id;
                        if (isset($value_d['factoryId'])) {
                            if ($value_d['factoryId'] != 0) {
                                $data_d['factory_id'] = $value_d['factoryId'];
                            }
                        }                        
                        $data_d['purpose_type_id'] = $purpose->cash_type_id;
                        $data_d['details'] = $value_d['purposeDetails'];
                        $data_d['amount'] = $value_d['amount'];
                        $data_d['created_at'] = Carbon::now();
                        if(isset($value_d['date']) && date_format(date_create($value_d['date']),"Y-m-d")){
                            $data_d['date'] = date_format(date_create($value_d['date']),"Y-m-d");
                        }
                        
                        $result_d = Newcash_requisition_detail::insert($data_d);
                    }

                }
            }
        }            
    }
    
    
    
    
    
            // apps tada transfer function
    public function apps_tada_transfer()
    {
        $company_id = Auth::user()->company_id;
        $last = Tada_master::where('company_id', $company_id)->max('create_time');
        if (isset($last)) {
          $from = $last-1;
          $to = date('YmdHis');
          $ref = $this->db()->getReference("TADA")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
        }else{
          $ref = $this->db()->getReference("TADA");
        }

        $requisition = $ref->getValue();   
 
        foreach ($requisition as $key => $value) {
          if (isset($value['date']) && isset($value['totalAmount']) && isset($value['approveById']) && isset($value['userId'])) {
            $ap_date = date_format(date_create($value['date']),"Y-m-d");
            $ap_date =  str_replace('-','',$ap_date);
            $date = "20200800";
            if ($ap_date > $date && isset($value['requisitionList']) && $value['userId'] != 'PIUokLsTPBbqlqytG7AsFUfmBkx1') {
                $check = Tada_master::where('company_id', $company_id)->where('apps_tada_id', $value['id'])->first();
                if (isset($value['userId'])) {
                    $employee = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['userId'])->first();
                    if ($employee) {
                        $emp_id = $employee->emp_id;
                    }else{
                      $emp_id = NULL;
                    }
                }else{
                    $emp_id = NULL;
                }

                if (isset($value['approveById'])) {
                    $approve = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['approveById'])->first();
                    if ($approve) {
                        $approve_by = $approve->emp_id;
                    }else{
                      $approve_by = NULL;
                    }
                }else{
                    $approve_by = NULL;
                }

                if (isset($value['paidBy_Id'])) {
                    $paid = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['paidBy_Id'])->first();
                    if ($paid) {
                        $paid_by = $paid->emp_id;
                    }else{
                      $paid_by = NULL;
                    }
                }else{
                    $paid_by = NULL;
                }

                if ($check) {                    
                    $data_m = array();
                    $data_m['net_amount'] = $value['totalAmount'];
                    $data_m['approve_by'] = $approve_by;
                    $data_m['paid_by'] = $paid_by;
                    if ($value['approveById'] != null && $value['paidBy_Id'] != null) {
                        $data_m['paid_amount'] = $value['totalAmount'];
                        $data_m['due_amount'] = 0;
                        $data_m['paid_status'] = 1;
                        $data_m['approve_status'] = 1;
                    }elseif ($value['approveById'] != null && $value['paidBy_Id'] == null) {
                        $data_m['paid_amount'] = 0;
                        $data_m['due_amount'] = $value['totalAmount'];
                        $data_m['paid_status'] = 0;
                        $data_m['approve_status'] = 1;
                    }else{
                        $data_m['paid_amount'] = 0;
                        $data_m['due_amount'] = $value['totalAmount'];
                        $data_m['paid_status'] = 0;                        
                        $data_m['approve_status'] = 0;                        
                    }
                    $result_m = Tada_master::where('company_id', $company_id)->where('apps_tada_id', $value['id'])->update($data_m);
                    
                }else{
                    $date = date_format(date_create($value['date']),"Y-m");
                    $date = date('Y-m', strtotime($date));
                    $totalc = Tada_master::where('company_id', $company_id)->where('date', $date)->get();
                    $cal_date = date_format(date_create($value['date']),"Y-m-d");
                    $cal_date =  str_replace('-','',$cal_date);
                    $totalc = count($totalc)+1;
                    if ($totalc>0) {
                        $tada_id = 'TADA-'.$cal_date.''.$totalc;
                    }else{                    
                        $tada_id = 'TADA-'.$cal_date.'1';
                    }  

                    $data_m = array();
                    $data_m['tada_id'] = $tada_id;
                    $data_m['company_id'] = $company_id;
                    $data_m['emp_id'] = $emp_id;
                    $data_m['date'] = $date;
                    $data_m['net_amount'] = $value['totalAmount'];
                    $data_m['approve_by'] = $approve_by;
                    $data_m['tada_date'] = date_format(date_create($value['date']),"Y-m-d");
                    $data_m['paid_by'] = $paid_by;                    
                    if ($value['approveById'] != null && $value['paidBy_Id'] != null) {
                        $data_m['paid_amount'] = $value['totalAmount'];
                        $data_m['due_amount'] = 0;
                        $data_m['paid_status'] = 1;
                        $data_m['approve_status'] = 1;
                    }elseif ($value['approveById'] != null && $value['paidBy_Id'] == null) {
                        $data_m['paid_amount'] = 0;
                        $data_m['due_amount'] = $value['totalAmount'];
                        $data_m['paid_status'] = 0;
                        $data_m['approve_status'] = 1;
                    }else{
                        $data_m['paid_amount'] = 0;
                        $data_m['due_amount'] = $value['totalAmount'];
                        $data_m['paid_status'] = 0;                        
                        $data_m['approve_status'] = 0;                        
                    }

                    $data_m['apps_tada_id'] = $value['id'];
                    $data_m['user_id'] = $emp_id;
                    if (isset($value['created_at'])) {
                        $data_m['create_time'] = $value['created_at'];
                    }
                    $result_m = Tada_master::insert($data_m);
                    ////SELECT `tada_id`, `company_id`, `emp_id`, `date`, `net_amount`, `paid_amount`, `due_amount`, `approve_by`, `tada_date`, `paid_by`, `paid_status`, `approve_status`, `apps_tada_id`, `create_time`, `status`, `user_id`, `created_at`, `updated_at` FROM `tada_masters` WHERE 1

                    if (isset($value['requisitionList'])) {            
                        foreach ($value['requisitionList'] as $keyd => $details) {
                            if (isset($details['scheduleId']) && isset($details['purposeTypeId'])) {
                                $purpose = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type_id', $details['purposeTypeId'])->first();
                                if ($purpose) {
                                    $purpose_type_id = $purpose->tada_type_id;   
                                }else{
                                    $purpose_type_id = NULL;
                                }
                                $schedule = $this->db()->getReference('Schedule/All_ScheduleTbl/'.$details['scheduleId'])->getValue();   
                                $data_d = array();
                                $data_d['tada_id'] = $tada_id;
                                $data_d['company_id'] = $company_id;                                
                                $data_d['schedule_id'] = $details['scheduleId'];
                                $data_d['purpose_type_id'] = $purpose_type_id;
                                $data_d['details'] = $details['purposeDetails'];
                                $data_d['amount'] = $details['amount'];
                                if (isset($schedule['factoryId'])) {                        
                                    $data_d['factory_id'] = $schedule['factoryId'];
                                }
                                $resutl_d = Tada_detail::insert($data_d);

                                // SELECT `details_id`, `tada_id`, `company_id`, `reference_no`, `schedule_id`, `factory_id`, `purpose_type_id`, `details`, `amount`, `created_at`, `updated_at` FROM `tada_details` WHERE 1
                            }
                        }
                    }
                }
            }
          }
            
        }
        // $company_id = Auth::user()->company_id;
        // $tadas = Tada_master::where('company_id', $company_id)->orderBy('create_time')->get();     
        // foreach ($tadas as $key => $value) {
        //     $user = Employee::where('company_id', $company_id)->where('apps_emp_id', $value->user_id)->first(); 
        //     if ($value->approve_by) {
        //         $employee = Employee::where('company_id', $company_id)->where('apps_emp_id', $value->approve_by)->first();                
        //         if ($employee) {
        //             $approve_by = $employee->emp_id;
        //             $approve_status = 1;
        //         }else{
        //             $approve_by = NULL;
        //             $approve_status = 0;
        //         }
        //     }else{
        //         $approve_by = NULL;
        //         $approve_status = 0;
        //     }

        //     if ($value->paid_by) {
        //         $employee = Employee::where('company_id', $company_id)->where('apps_emp_id', $value->paid_by)->first();
        //         if ($employee) {
        //             $paid_by = $employee->emp_id;
        //             $paid_status = 1;
        //         }else{
        //             $paid_by = NULL;
        //             $paid_status = 0;
        //         }
                
        //     }else{
        //         $paid_by = NULL;
        //         $paid_status = 0;
        //     }
        //     if ($user && count($value->tada_list)>0) {
        //         $data_m = array();
        //         $tada_id = str_replace('-', '', $value->date).++$key;
        //         $data_m['tada_id'] = $tada_id;
        //         $data_m['company_id'] = $company_id;
        //         $data_m['emp_id'] = $user->emp_id;
        //         $data_m['date'] = date("Y-m", strtotime($value->date));
        //         $data_m['net_amount'] = $value->net_amount;
        //         $data_m['paid_amount'] = $value->paid_amount;
        //         $data_m['due_amount'] = $value->due_amount;
        //         $data_m['approve_by'] = $approve_by;
        //         $data_m['tada_date'] = $value->date;
        //         $data_m['paid_by'] = $paid_by;
        //         $data_m['paid_status'] = $paid_status;
        //         $data_m['approve_status'] = $approve_status;
        //         $data_m['status'] = $value->status;
        //         $data_m['user_id'] = $user->emp_id;
        //         $result_m = Newtada_master::insert($data_m);
                

        //         foreach ($value->tada_list as $key_d => $value_d) {
        //             $purpose = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type_id',$value_d->purpose_type_id)->first();
        //             $schedule = $this->db()->getReference('Schedule/All_ScheduleTbl/'.$value_d->schedule_id)->getValue();

        //             $data_d = array();   
        //             $data_d['tada_id'] = $tada_id;
        //             $data_d['company_id'] = $company_id;
        //             $data_d['schedule_id'] = $value_d->schedule_id;
        //             $data_d['purpose_type_id'] = $purpose->tada_type_id;
        //             $data_d['details'] = $value_d->details;
        //             $data_d['amount'] = $value_d->amount;
        //             if (isset($schedule['factoryId'])) {                        
        //                 $data_d['factory_id'] = $schedule['factoryId'];
        //             }

        //             $result_d = Newtada_detail::insert($data_d);
        //         }
        //     }
          

        //     //SELECT `details_id`, `tada_id`, `company_id`, `schedule_id`, `purpose_type_id`, `details`, `amount`, `created_at`, `updated_at` FROM `tada_details` WHERE 1
            
        // }
    }
    
    
    
    
    
    
    //         // purchase date upate function
    // public function purchase_date_update()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $master = Purchase_master::where('company_id', $company_id)->get();
    //     foreach ($master as $key => $value) {
    //         $data_u = array();
    //         $in_stock_datem = str_replace('/', '-', $value->in_stock_date);
    //         $in_stock_date = date_format(date_create($in_stock_datem),"Y-m-d");
    //         $supplier_invoice_datem = str_replace('/', '-', $value->supplier_invoice_date);
    //         $supplier_invoice_date = date_format(date_create($supplier_invoice_datem),"Y-m-d");
    //         $data_u['in_stock_date'] = $in_stock_date; 
    //         $data_u['supplier_invoice_date'] = $supplier_invoice_date; 
    //         Purchase_master::where('company_id', $company_id)->where('lot_no', $value->lot_no)->update($data_u);
    //     }
    // }
    
    
    //         // money receipt date upate function
    // public function money_reciept_date_update()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $receipt = Money_receipt::where('company_id', $company_id)->get();
    //     foreach ($receipt as $key => $value) {
    //         $data_u = array();
    //         $receipt_date = str_replace('/', '-', $value->receipt_date);
    //         $receipt_date = date_format(date_create($receipt_date),"Y-m-d");
    //         $data_u['receipt_date'] = $receipt_date;
    //         if ($value->check_date) {
    //             $check_date = str_replace('/', '-', $value->check_date);
    //             $check_date = date_format(date_create($check_date),"Y-m-d");
    //             $data_u['check_date'] = $check_date;
    //         }            
           
    //         Money_receipt::where('company_id', $company_id)->where('receipt_no', $value->receipt_no)->update($data_u);
    //     }
    // }
    
    
    
    
    
    //     // vat deduct report pirnt function
    // public function vat_deduct_reprot_print()
    // {
    //     $data = [];
    //     $company_id = Auth::user()->company_id;
    //     $data['bill'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct', '>',0)->get();
    //     return view('report.vat_deduct_report_print',$data);
    // }
    
    public function vat_deduct_reprot_print()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $data['bad_vats'] = Bill_master::with('factory','vat_deduct_bills')->where('company_id', $company_id)->where(function ($query)
        {
          $query->where('vat_deduct', '>',0)->where('bad_debt', '>',0);
        })->groupBy('customer_id')->get();
        return view('report.bad_debt_vat_deduct_report_print',$data);
    }
    
    
    //     // bill date update function
    // public function bill_date_update()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $bill = Bill_delete_master::where('company_id', $company_id)->get();
    //     foreach ($bill as $key => $data) {
    //         // $data_m = array();
    //         // $data_m['bill_date'] = $data->created_at->format('Y-m-d');
    //         // $data_m['updated_at'] = Carbon::now()->toDateTimeString();
    //         $data_cm = array();
    //         $data_cm['challan_date'] = $data->bill_date;
    //         $data_cm['updated_at'] = Carbon::now()->toDateTimeString();
    //         // Bill_master::where('bill_no', $data->bill_no)->where('company_id', $company_id)->update($data_m);
    //         Challan_delete_master::where('bill_no', $data->bill_no)->where('company_id', $company_id)->update($data_cm);
    //         // $check = Bill_edit_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->first();
    //         // if ($check) {
    //         //     Bill_edit_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->update($data_m);
    //         // }
            
        
    //     }

    // }
    
    
    
    //   // bill date update function
    // public function bill_date_update()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $bill = Bill_master::where('company_id', $company_id)->get();
    //     foreach ($bill as $key => $data) {
    //         $data_m = array();
    //         $data_m['bill_date'] = $data->created_at->format('Y-m-d');
    //         $data_m['updated_at'] = Carbon::now()->toDateTimeString();
    //         $data_cm = array();
    //         $data_cm['challan_date'] = $data->created_at->format('Y-m-d');
    //         $data_cm['updated_at'] = Carbon::now()->toDateTimeString();
    //         Bill_master::where('bill_no', $data->bill_no)->where('company_id', $company_id)->update($data_m);
    //         Challan_master::where('bill_no', $data->bill_no)->where('company_id', $company_id)->update($data_cm);
    //         $check = Bill_edit_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->first();
    //         if ($check) {
    //             Bill_edit_master::where('company_id', $company_id)->where('bill_no', $data->bill_no)->update($data_m);
    //         }
            
        
    //     }

    // }
    
    
    
    
    // public function sell_price($value='')
    // {
    //     $company_id = Auth::user()->company_id;
    //     $details = Bill_detail::where('company_id',$company_id)->whereNull('sell_price')->get();
    //     foreach ($details as $key => $value) {
            
    //         $data_d = array();
    //         $data_d['discount'] = 0;
    //         $data_d['sell_price'] = $value->unit_price;
    //         Bill_detail::where('product_id',$value->product_id)->where('bill_no',$value->bill_no)->update($data_d);
            
    //     }
    // }
    
    
    //         // other_cost_add function
    // public function other_cost_add()
    // {
    //     $details = Purchase_detail::whereNull('other_cost')->get();
    //     foreach ($details as $key => $value) {   
            
    //         $data_m = array();
    //         $other_cost = (($value->purchase_price * 2)/100);
    //         $actual_price = round($value->purchase_price + $other_cost);            
    //         $data_m['other_cost'] = $other_cost;
    //         $data_m['actual_price'] = $actual_price;
    //         Purchase_detail::where('lot_no', $value->lot_no)->where('product_id',$value->product_id)->update($data_m);
    //     }

    // }
    
    
    
    
    //         // bill discount update
    // public function bill_discount()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = [];
    //     $data['company_id'] = $company_id;       
    //     $data['bill'] = Bill_master::where('company_id',$company_id)->where('discount', '>',0)->get();
    //     return view('bill_discount',$data);
    // }



    // public function bill_discount_update(Request $request)
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = $request->all();  

    //     foreach ($data['product_id'] as $key => $value) {
    //         $data_d = array();
    //         $data_d['discount'] = $data['discount'][$key];
    //         $data_d['sell_price'] = ($data['unit_price'][$key]-$data['discount'][$key]);
    //         Bill_detail::where('company_id',$company_id)->where('bill_no', $data['bill_no'])->where('product_id',$data['product_id'][$key])->update($data_d);           
    //     }

    //     return back();

    // }
    
    
        
    //          // repair requisition show function
    // public function opening_spare()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = [];
    //     $data['company_id'] = $company_id;       
    //     $data['purchase'] = Purchase_detail::where('company_id',$company_id)->where('lot_no', '000000')->get();
    //     return view('opening_spare_parts',$data);
    // }


    //   ///// repair requisition show function
    // public function opening_spare_parts_update(Request $request)
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = $request->all(); 
        
    //     foreach ($data['product_id'] as $key => $value) {            
    //         $data_m = array();
    //         $other_cost = (($data['purchase_price'][$key] * 2)/100);
    //         $actual_price = round($data['purchase_price'][$key] + $other_cost);
    //         $data_m['purchase_price'] = $data['purchase_price'][$key];
    //         $data_m['line_total'] = $data['line_total'][$key];
    //         $data_m['other_cost'] = $other_cost;
    //         $data_m['actual_price'] = $actual_price;
    //         Purchase_detail::where('lot_no', '000000')->where('product_id',$data['product_id'][$key])->update($data_m);
    //     }
    // }
    
    
            //  // repair requisition show function
    // public function foreign_purchases()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = [];
    //     $data['company_id'] = $company_id;       
    //     $data['purchase'] = Purchase_master::where('company_id',$company_id)->where('purchase_type', 'foreign')->get();
    //     return view('foreign_purchases',$data);
    // }


    //     // 
    // public function foreign_purchases_update(Request $request)
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = $request->all();       
    //     $net_other_cost = 0;
    //     foreach ($data['product_id'] as $key => $value) {
    //         $data_d = array();
    //         $other_cost = (($data['unit_price'][$key] * 2)/100);
    //         $actual_price = round($data['unit_price'][$key] + $other_cost);
    //         $data_d['purchase_price'] = $data['unit_price'][$key];
    //         $data_d['line_total'] = $data['total_price'][$key];
    //         $data_d['other_cost'] = $other_cost;
    //         $data_d['actual_price'] = $actual_price;
    //         Purchase_detail::where('company_id',$company_id)->where('lot_no', $data['lot_no'])->where('product_id',$data['product_id'][$key])->update($data_d);
    //         $net_other_cost += $other_cost;
    //     }

    //     $data_m = array();
    //     $data_m['sub_total'] = $data['sub_total'];
    //     $data_m['discount_amount'] = $data['discount_amount'];
    //     $data_m['net_amount'] = $data['net_amount'];
    //     $data_m['paid_amount'] = $data['paid_amount'];
    //     $data_m['due_amount'] = $data['due_amount'];
    //     $data_m['other_cost'] = $net_other_cost;
    //     Purchase_master::where('company_id',$company_id)->where('lot_no', $data['lot_no'])->update($data_m);


    //     return back();
    // }
    
    
    
    
            // foreign_purchases_details fucnntion
    // public function foreign_purchases_details()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $details = Purchase_details_view::where('company_id',$company_id)->where('purchase_type','foreign')->get();
    //     foreach ($details as $key => $value) {
    //         $data_d = array();
    //         $data_d['lot_no'] = $value->lot_no;
    //         $data_d['supplier_id'] = $value->supplier_id;
    //         $data_d['company_id'] = $value->company_id;
    //         $data_d['product_id'] = $value->product_id;
    //         $data_d['line_total'] = $value->line_total;
    //         $data_d['date'] = $value->date;
    //         $data_d['purchase_price'] = $value->purchase_price;
    //         $data_d['qty'] = $value->qty;
    //         Foreign_purchase_detail::insert($data_d);
    //     }
    // }
    
    
    
    
        // purchase discount function
    // public function discount_purchase()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data['company_id'] = $company_id;
    //     $data['purchase'] = Purchase_master::where('company_id',$company_id)->where('discount_amount','>',0)->where('purchase_type','foreign')->get();
    //     return view('discount_purchase', $data);
    // }



        // purchase discout price update function
    // public function discount_purchase_udpate(Request $request)
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = $request->all();
    //     $data_m = array();
    //     $data_m['sub_total'] = $data['sub_total'];
    //     $data_m['discount_amount'] = 0;
    //     $data_m['net_amount'] = $data['net_amount'];
    //     $data_m['paid_amount'] = $data['paid_amount'];
    //     $data_m['due_amount'] = $data['due_amount'];
    //     Purchase_master::where('company_id',$company_id)->where('lot_no', $data['lot_no'])->where('discount_amount','>',0)->update($data_m);

    //     foreach ($data['product_id'] as $key => $value) {
    //         $data_d = array();
    //         $data_d['purchase_price'] = $data['purchase_price'][$key];
    //         $data_d['line_total'] = $data['line_total'][$key];
    //         Purchase_detail::where('company_id',$company_id)->where('lot_no', $data['lot_no'])->where('product_id',$data['product_id'][$key])->update($data_d);
    //     }

           
    //     return back();
    // }
    
    
    // // manual bill update bill no
    // public function mmbill_update()
    // {
        
    //     Bill_detail::where('bill_no', 'B-2020121415')->update(['bill_no'=>'B-2020121312']);
    //     Bill_product_serial::where('bill_no', 'B-2020121415')->update(['bill_no'=>'B-2020121312']);
        
    //     Challan_detail::where('bill_no', 'B-2020121415')->update(['bill_no'=>'B-2020121312', 'challan_no'=>'C-2020121312']);
    //     Challan_master::where('bill_no', 'B-2020121415')->update(['bill_no'=>'B-2020121312', 'challan_no'=>'C-2020121312']);
    //     Bill_master::where('bill_no', 'B-2020121415')->update(['bill_no'=>'B-2020121312']);
    // }



    
    
         // opening check 
    // public function opening_check()
    // {
    //     $data = [];
    //     $data['purchase'] = Purchase_detail::where('lot_no','000000')->get();
    //     return view('price_update',$data);
    // }

    //     // opening inverter price update
    // public function opening_inverter_price_update(Request $request)
    // {
    //     $data = $request->all();
    //     foreach ($data['product_id'] as $key => $value) {
    //         $data_m = array();
    //         $data_m['purchase_price'] = $data['purchase_price'][$key];
    //         $data_m['line_total'] = $data['line_total'][$key];
    //         Purchase_detail::where('lot_no', '000000')->where('product_id',$data['product_id'][$key])->update($data_m);
    //     }
    // }
    
    
    
    
    
    
         // repair requisition show function
    // public function repair_requisition()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = [];
    //     $data['company_id'] = $company_id;       
    //     $data['bill'] = Bill_master::where('company_id',$company_id)->where('bill_type', 'repair_bill')->get();
    //     return view('repair_requisition',$data);
    // }


    //     // 
    // public function repair_requisition_udpate(Request $request)
    // {
    //     $company_id = Auth::user()->company_id;
    //     $data = $request->all();
    //     $data_m = array();
    //     $data_m['purchase_price'] = $data['purchase_price'];
    //     $data_m['sales_price'] = $data['sales_price'];
    //     Requisition_master::where('company_id',$company_id)->where('req_no', $data['req_no'])->update($data_m);

    //     foreach ($data['product_id'] as $key => $value) {
    //         $data_d = array();
    //         $data_d['unit_price'] = $data['unit_price'][$key];
    //         $data_d['total_price'] = $data['total_price'][$key];
    //         Requisition_detail::where('company_id',$company_id)->where('req_no', $data['req_no'])->where('product_id',$data['product_id'][$key])->update($data_d);
    //     }
    //     return back();
    // }


    // next increment date setup functin
    // public function next_increment()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $employees = Employee::get();
    //   foreach ($employees as $key => $value) {
    //     $day = date_format(date_create($value->join_date),"d");
    //     $month = date_format(date_create($value->join_date),"m");
    //     Employee::where('company_id', $company_id)->where('emp_id', $value->emp_id)->update([
    //       'next_increment_date' =>'2022'.$month.$day,
    //     ]);
    //   }
    // }


    // next increment date setup functin
    // public function next_increment()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $employees = Employee::get();
    //   foreach ($employees as $key => $value) {
    //     if ($value->status == 1) {
    //       Salary_increment_notification::insert([
    //         'company_id' =>$value->company_id,
    //         'emp_id' =>$value->emp_id,
    //         'increment_date' =>$value->next_increment_date,
    //         'status' =>0,
    //         'created_at' =>Carbon::now(),
    //       ]);
    //     }
    //   }
    // }
    
    
    public function apps_employee_update()
    {
        $company_id = Auth::user()->company_id;
        
        $users = $this->db()->getReference("User")->getValue();
        foreach ($users as $key => $value) {
            // Employee::where('company_id', $company_id)->where('email', $value['email'])->update(['apps_emp_id'=>$value['userId']]);
            echo '<br>';
            echo $value['name'];
            echo "<br>";
          echo  $value['userId'];
          echo '<br>';
          echo  $value['email'];
          echo '<br>';
          if(isset($value['company_id'])){
            echo $value['company_id'];
            echo "<br>";
          }
          if(isset($value['employee_id'])){
            echo $value['employee_id'];
            echo "<br>";
          }
          
          if(isset($value['secret_key'])){
            echo $value['secret_key'];
            echo "<br>";
          }if(isset($value['secret_pin'])){
            echo $value['secret_pin'];
            echo "<br>";
          }
          echo '<br>';
        }
        
        
        // $employee = App_user::where('company_id', $company_id)->where('apps_emp_id','PIUokLsTPBbqlqytG7AsFUfmBkx1')->get();
        // foreach ($employee as $key => $data) {
        //     // if (isset($data->apps_emp_id)) {
        //     //     $this->db()->getReference('User/'.$data->apps_emp_id)->update([
        //     //         'employee_id'=> (int)$data->emp_id, 
        //     //         'company_id'=> (int)$data->company_id,   
        //     //     ]); 
        //     // } 
        //     // dd($data);
        //   App_user::where('company_id', $company_id)->where('apps_emp_id','PIUokLsTPBbqlqytG7AsFUfmBkx1')->update(['emp_id'=>20040102]);
        // }
        
        
        // $id = "IDYRJN2Zoec8jRZIwfwzsL7YJae2";
        //   $img = "https://firebasestorage.googleapis.com/v0/b/solver-f9ab1.appspot.com/o/User%2Fhhsmxgvg6YRz537nKD46X3khQLJ3?alt=media&token=153915d4-edc7-4572-9f91-93d43c43b494";
        //   $this->db()->getReference('User/'.$id)->set([
        //     'company_id'=> (int)101,
        //     'department'=> "Administration",
        //     'designation'=> "Jr.Executive",
        //     'email'=> "mahfuz417@gmail.com",
        //     'employee_id'=> (int)20191137,
        //     'enable'=> true,
        //     'imageUrl'=> $img,
        //     'name'=> "MAHFUJUR RAHMAN",
        //     'nickName'=> "Mahfuj",
        //     'password'=> "123456",
        //     'phone'=> "01841569842",
        //     'priority'=> (int)11,
        //     'token'=> "",
        //     'uniqueUserName'=> "Mahfuj",
        //     'userId'=> $id,
        //     'userType'=> "Employee",

        //   ]);
        
    }
    
    
    
    
    // public function data()
    // {
    //     $all = Client::get();
    //     foreach ($all as $key => $data) {
           
    //          $this->db()->getReference('factories/'.$data->customer_id)->set([

    //             'customer_id'=> $data->customer_id, 
    //             'company_id'=> $data->company_id, 
    //             'company_name'=> $data->company_name,            
    //             'address'=> $data->address,
    //             'location'=> $data->location,
    //             'md_phone'=> $data->md_phone,
    //             'attn_phone'=> $data->attn_phone,            
    //             'cc_phone'=> $data->cc_phone,            
    //             'md_name'=> $data->md_name,            
    //             'attn_name'=> $data->attn_name,            
    //             'cc_name'=> $data->cc_name,            
    //             'customer_grade'=> $data->customer_grade,            
    //             'md_email'=> $data->md_email,            
    //             'attn_email'=> $data->attn_email,            
    //             'cc_email'=> $data->cc_email,            
    //             'user_id'=> $data->user_id,            
    //             'status'=> $data->status,            
    //             'created_at'=> $data->created_at,            
    //             'updated_at'=> $data->updated_at,            

    //           ]);
              
              
    //     }

         
    // }
    
    
    // public function factory_quotation()
    // {
    //     $customer = Quotation_detail::with('product','factory')->groupBy('customer_id')->get('customer_id');
    //     return view('factory_product', compact('customer'));
    // }
    
    
    // public function author_id()
    // {
    //     $company_id = Auth::user()->company_id;
        
    //     // $requisition = Requisition_master::where('company_id', $company_id)->groupBy('checked_by')->groupBy('approved_by')->get();
    //     // foreach ($requisition as $key => $data) {
    //     //     if($data->checked_by != NULL){
    //     //         $check = User::where('name', $data->checked_by)->first();
    //     //         $approve = User::where('name', $data->approved_by)->first();
    //     //         Requisition_master::where('company_id', $company_id)->where('approved_by',$data->approved_by)->update(['approved_by'=>$approve->emp_id]);
    //     //     }
            
    //     // }
        
        
    //     // $quotation = Quotation_master::where('company_id', $company_id)->groupBy('checked_by')->groupBy('authorized')->get();
    //     // foreach ($quotation as $key => $data) {
    //     //     if($data->checked_by != NULL){
    //     //         $check = User::where('name', $data->checked_by)->first();
    //     //         $authorized = User::where('name', $data->authorized)->first();
    //     //         Quotation_master::where('company_id', $company_id)->where('checked_by',$data->checked_by)->update(['checked_by'=>$check->emp_id]);
    //     //         Quotation_master::where('company_id', $company_id)->where('authorized',$data->authorized)->update(['authorized'=>$authorized->emp_id]);
    //     //     }
            
    //     // }
        
        
        
    //     // $bill = Bill_master::where('company_id', $company_id)->groupBy('checked_by')->groupBy('approved_by')->get();
    //     // foreach ($bill as $key => $data) {
    //     //     if($data->checked_by != NULL){
    //     //         $check = User::where('name', $data->checked_by)->first();
    //     //         $authorized = User::where('name', $data->approved_by)->first();
    //     //         Bill_master::where('company_id', $company_id)->where('checked_by',$data->checked_by)->update(['checked_by'=>$check->emp_id]);
    //     //         Bill_master::where('company_id', $company_id)->where('approved_by',$data->approved_by)->update(['approved_by'=>$authorized->emp_id]);

    //     //         Challan_master::where('company_id', $company_id)->where('checked_by',$data->checked_by)->update(['checked_by'=>$check->emp_id]);
    //     //         Challan_master::where('company_id', $company_id)->where('authorized',$data->approved_by)->update(['authorized'=>$authorized->emp_id]);
    //     //     }
            
    //     // }
        
        
    //     // $purchase = Purchase_master::where('company_id', $company_id)->groupBy('checked_user')->get();
    //     // foreach ($purchase as $key => $data) {
    //     //     if($data->checked_user != NULL){
    //     //         $check = User::where('name', $data->checked_user)->first();
    //     //         Purchase_master::where('company_id', $company_id)->where('checked_user',$data->checked_user)->update(['checked_user'=>$check->emp_id]);
    //     //     }
            
    //     // }

    // }





        // bill,challan,quotaion,requisiton payment delivery update function
        // public function payment_delivery_update()
        // {
        //     // $quotaion = Quotation_master::get();
        //     // $delete = Quotation_delete_master::get();
        //     // $edit = Quotation_edit_master::get();
            
        //     // foreach ($quotaion as $key => $value) {
        //     //     $payment = Setting::where('payment', $value->payment_option)->first();
        //     //     $delivery = Setting::where('delivery', $value->delivery_option)->first();

        //     //     if ($payment && $delivery) {
        //     //         $data_m = array();
        //     //         $data_m['payment_option'] = $payment->s_id;
        //     //         $data_m['delivery_option'] = $delivery->s_id;
        //     //         Quotation_master::where('qut_no', $value->qut_no)->update($data_m);
        //     //     }
                

        //     // }


        //     // foreach ($delete as $key => $dvalue) {
        //     //     $payment = Setting::where('payment', $dvalue->payment_option)->first();
        //     //     $delivery = Setting::where('delivery', $dvalue->delivery_option)->first();

        //     //     if ($payment && $delivery) {
        //     //         $data_m = array();
        //     //         $data_m['payment_option'] = $payment->s_id;
        //     //         $data_m['delivery_option'] = $delivery->s_id;
        //     //         Quotation_delete_master::where('qut_no', $dvalue->qut_no)->update($data_m);
        //     //     }
                

        //     // }


        //     // foreach ($edit as $key => $evalue) {
        //     //     $payment = Setting::where('payment', $evalue->payment_option)->first();
        //     //     $delivery = Setting::where('delivery', $evalue->delivery_option)->first();

        //     //     if ($payment && $delivery) {
        //     //         $data_m = array();
        //     //         $data_m['payment_option'] = $payment->s_id;
        //     //         $data_m['delivery_option'] = $delivery->s_id;
        //     //         Quotation_edit_master::where('qut_no', $evalue->qut_no)->update($data_m);
        //     //     }


        //     // }



        //     $bill = Bill_master::get();
        //     $bdelete = Bill_delete_master::get();
        //     $bedit = Bill_edit_master::get();
            
        //     foreach ($bill as $key => $value) {
        //         $payment = Setting::where('payment', $value->payment_option)->first();
        //         $delivery = Setting::where('delivery', $value->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Bill_master::where('bill_no', $value->bill_no)->update($data_m);
        //         }
                

        //     }


        //     foreach ($bdelete as $key => $dvalue) {
        //         $payment = Setting::where('payment', $dvalue->payment_option)->first();
        //         $delivery = Setting::where('delivery', $dvalue->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Bill_delete_master::where('bill_no', $dvalue->bill_no)->update($data_m);
        //         }
                

        //     }


        //     foreach ($bedit as $key => $evalue) {
        //         $payment = Setting::where('payment', $evalue->payment_option)->first();
        //         $delivery = Setting::where('delivery', $evalue->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Bill_edit_master::where('bill_no', $evalue->bill_no)->update($data_m);
        //         }


        //     }



        //     $challan = Challan_master::get();
        //     $cdelete = Challan_delete_master::get();
        //     $cedit = Challan_edit_master::get();
            
        //     foreach ($challan as $key => $value) {
        //         $payment = Setting::where('payment', $value->payment_option)->first();
        //         $delivery = Setting::where('delivery', $value->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Challan_master::where('challan_no', $value->challan_no)->update($data_m);
        //         } 
        //     }


        //     foreach ($cdelete as $key => $dvalue) {
        //         $payment = Setting::where('payment', $dvalue->payment_option)->first();
        //         $delivery = Setting::where('delivery', $dvalue->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Challan_delete_master::where('challan_no', $dvalue->challan_no)->update($data_m);
        //         }
        //     }


        //     foreach ($cedit as $key => $evalue) {
        //         $payment = Setting::where('payment', $evalue->payment_option)->first();
        //         $delivery = Setting::where('delivery', $evalue->delivery_condition)->first();

        //         if ($payment && $delivery) {
        //             $data_m = array();
        //             $data_m['payment_option'] = $payment->s_id;
        //             $data_m['delivery_condition'] = $delivery->s_id;
        //             Challan_edit_master::where('challan_no', $evalue->challan_no)->update($data_m);
        //         }
        //     }


        // }
        
        
        
            // money receipt bank update function
    // public function money_receipt_update_bank()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $receipts = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->get();
    //     foreach ($receipts as $key => $value) {
    //         $store = array();
    //         $store['company_id'] = $company_id;
    //         $store['receipt_no'] = $value->receipt_no;
    //         $store['cheque_no'] = $value->check_no;
    //         $store['cheque_date'] = $value->check_date;
    //         $store['bank'] = $value->bank;
    //         $store['document'] = $value->document;
    //         $store['created_at'] = $value->created_at;
    //         Money_receipt_bank_payment::insert($store);
    //     }

    //     $receipts = Money_receipt_edit::where('company_id', $company_id)->where('payment_type', 'bank')->get();
    //     foreach ($receipts as $key => $valuee) {
    //         $storee = array();
    //         $storee['edit_id'] = $valuee->edit_id;
    //         $storee['company_id'] = $company_id;
    //         $storee['receipt_no'] = $valuee->receipt_no;
    //         $storee['cheque_no'] = $valuee->check_no;
    //         $storee['cheque_date'] = $valuee->check_date;
    //         $storee['bank'] = $valuee->bank;
    //         $storee['document'] = $valuee->document;
    //         $storee['created_at'] = $valuee->created_at;
    //         Money_receipt_bank_edit_payment::insert($storee);
    //     }

    //     $receipts = Money_receipt_delete::where('company_id', $company_id)->where('payment_type', 'bank')->get();
    //     foreach ($receipts as $key => $valued) {
    //         $stored = array();
    //         $stored['company_id'] = $company_id;
    //         $stored['receipt_no'] = $valued->receipt_no;
    //         $stored['cheque_no'] = $valued->check_no;
    //         $stored['bank'] = $valued->bank;
    //         $stored['document'] = $valued->document;
    //         $stored['created_at'] = $valued->created_at;
    //         Money_receipt_bank_delete_payment::insert($stored);
    //     }
    // }
    
    
    

    //     // money receipt distribution bank update function
    // public function money_receipt_distribution_update_bank()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $receipts = Money_receipt_distribution::where('company_id', $company_id)->where('bank_amount', '>',0)->get();
    //     foreach ($receipts as $key => $value) {
    //         $store = array();
    //         $store['distribution_id'] = $value->distribution_id;
    //         $store['company_id'] = $company_id;
    //         $store['receipt_no'] = $value->receipt_no;
    //         $store['account_id'] = $value->bank_id;//
    //         $store['distribution_type'] = 'bank';
    //         $store['amount'] = $value->bank_amount;
    //         $store['created_at'] = $value->created_at;
    //         Money_receipt_distribution_other::insert($store);
    //     }
    // }


        // tada paid function
    // public function tada_paid()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $emp_id = '20180215'; //foyjullah
    //     $from_date = '01-01-2019';
    //     $to_date = '01-03-2021';
    //     $from_date = date_format(date_create($from_date),"Y-m-d");
    //     $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");

    //     $tadas = Tada_master::where('company_id', $company_id)->where('emp_id', $emp_id)->whereBetween('tada_date', [$from_date, $to_date])->get();
    //     foreach ($tadas as $key => $tada) {
    //         $store = array();
    //         if ($tada->tada_id == 'TADA-2021030114') {
    //             $store['paid_amount'] = 60;
    //             $store['due_amount'] = 70;
    //         }elseif ($tada->tada_id == 'TADA-2021030112') {
    //             $store['paid_amount'] = 980;
    //             $store['due_amount'] = 210;
    //         }elseif ($tada->tada_id == 'TADA-2021030113') {
    //             $store['paid_amount'] = 1155;
    //             $store['due_amount'] = 150;
    //         }elseif ($tada->tada_id == 'TADA-20210221149') {
    //             $store['paid_amount'] = 140;
    //             $store['due_amount'] = 120;
    //         }elseif ($tada->tada_id == 'TADA-20210221145') {
    //             $store['paid_amount'] = 115;
    //             $store['due_amount'] = 70;
    //         }elseif ($tada->tada_id == 'TADA-20210221143') {
    //             $store['paid_amount'] = 150;
    //             $store['due_amount'] = 70;
    //         }elseif ($tada->tada_id == 'TADA-20210221140') {
    //             $store['paid_amount'] = 145;
    //             $store['due_amount'] = 150;
    //         }elseif ($tada->tada_id == 'TADA-2021020850') {
    //             $store['paid_amount'] = 280;
    //             $store['due_amount'] = 70;
    //         }else{
    //             $store['paid_amount'] = $tada->net_amount;
    //             $store['due_amount'] = 0;
    //         }
    //         if ($tada->approved_by == NULL) {
    //             $store['approve_by'] = '20120211';
    //         }
    //         $store['paid_by'] = '20190625';
    //         $store['paid_status'] = '1';
    //         $store['approve_status'] = '1';
    //         $store['updated_at'] = Carbon::now();
    //         Tada_master::where('company_id', $company_id)->where('emp_id', $emp_id)->where('tada_id', $tada->tada_id)->update($store);
    //     }

    // }
    
    
        // prduct sell percentage update function
    // public function product_update()
    // {
    //     $products = Product::where('company_id', Auth::user()->company_id)->where('sell_percentage', '<', 30)->orWhere('sell_percentage', '>', 30)->get();
    //     foreach ($products as $key => $value) {
    //         $update = array();
    //         $update['sell_percentage'] = 30;
    //         $update['updated_at'] = Carbon::now();
    //         Product::where('company_id', Auth::user()->company_id)->update($update);
    //     }

    // }
    
    
    
    // aapps factory
    
    // apps factory
    // public function apps_factory()
    // {
    //     $factories = $this->db()->getReference("factories")->getValue(); 
    //     foreach ($factories as $key => $value) {
    //         if (isset($value['customer_id'])) {
    //             echo 'Factory id: '.$value['customer_id'];
    //             echo "<br>";
    //             echo $value['company_id'];
    //             echo '<br>';
    //             echo $value['company_name'];
    //             echo '<br>';
    //             echo $value['address'];
    //             echo '<br>';
    //             echo $value['location'];
    //             echo '<br>';
    //             if(isset($value['user_id'])){
    //                 echo $value['user_id'];
    //             }
    //             echo '<br>';
    //             echo "<br>";
    //         }
            
    //         // echo "<br>";
    //         // echo $value['company_id'];
    //         // echo '<br>';
    //         // echo $value['company_name'];
    //         // echo '<br>';
    //         // echo $value['address'];
    //         // echo '<br>';
    //         // echo $value['location'];
    //         // echo '<br>';
    //     }
    // }
    
    
    
    
    //     // requisition update from bill for data hacked and missing
    // public function requisition_store_from_bill()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $bills = Old_bill_master::with('details')->where('company_id', $company_id)->whereBetween('bill_date', ['2021-04-08','2021-04-28'])->where('req_no', '!=','R-2021040811')->get();
    //     foreach ($bills as $key => $bill) {
    //         $total_purchase = 0;
    //         foreach ($bill->details as $key => $detailm) {
    //             $total_purchase += $detailm->purchase_price * $detailm->qty;
    //         }

    //         $store_m = array();
    //         $store_m['req_no'] = $bill->req_no;
    //         $store_m['company_id'] = $company_id;
    //         $store_m['date'] = $bill->date;
    //         $store_m['customer_id'] = $bill->customer_id;
    //         $store_m['purchase_price'] = $total_purchase;
    //         $store_m['sales_price'] = ($total_purchase + (($total_purchase * 30)/100));
    //         $store_m['user_id'] = $bill->user_id;
    //         $store_m['checked_by'] = $bill->checked_by;
    //         $store_m['approved_by'] = $bill->approved_by;
    //         $store_m['purpose'] = $bill->note;
    //         $store_m['requisition_type'] = 'bill';
    //         $store_m['print'] = 0;
    //         $store_m['status'] = 'locked';
    //         $store_m['created_at'] = $bill->bill_date;
    //         $result_m = Requisition_master::insert($store_m);

            
    //         foreach ($bill->details as $key => $detail) {
    //             $store_d = array();
    //             $store_d['req_no'] = $bill->req_no;
    //             $store_d['company_id'] = $company_id;
    //             $store_d['customer_id'] = $bill->customer_id;
    //             $store_d['product_id'] = $detail->product_id;
    //             $store_d['unit_price'] = $detail->purchase_price;
    //             $store_d['qty'] = $detail->qty;
    //             $store_d['total_price'] = $detail->purchase_price * $detail->qty;
    //             $result_d = Requisition_detail::insert($store_d);
    //         }
    //     }
    // }
    
    
    
    
            // bill update for bill mission 
    // public function bill_store_for_missing()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $bills = Old_bill_master::with('details','serials')->where('company_id', $company_id)->whereBetween('bill_date', ['2021-04-15', '2021-04-28'])->get();

    //     foreach ($bills as $key => $bill) {

    //         // bill master data store
    //         $store_m = array();
    //         $store_m['company_id'] = $company_id;
    //         $store_m['bill_no'] = $bill->bill_no;
    //         $store_m['req_no'] = $bill->req_no;
    //         $store_m['customer_id'] = $bill->customer_id;
    //         $store_m['supplier_id'] = $bill->supplier_id;
    //         $store_m['bill_date'] = $bill->bill_date;
    //         $store_m['total_amount'] = $bill->total_amount;
    //         $store_m['vat'] = $bill->vat;
    //         $store_m['vat_type'] = $bill->vat_type;
    //         $store_m['return_amount'] = $bill->return_amount;
    //         $store_m['discount'] = $bill->discount;
    //         $store_m['grand_amount'] = $bill->grand_amount;
    //         $store_m['paid_amount'] = $bill->paid_amount;
    //         $store_m['due_amount'] = $bill->due_amount;
    //         $store_m['bill_type'] = $bill->bill_type;
    //         $store_m['attn_person'] = $bill->attn_person;
    //         $store_m['cc_person'] = $bill->cc_person;
    //         $store_m['payment_option'] = $bill->payment_option;
    //         $store_m['delivery_condition'] = $bill->delivery_condition;
    //         $store_m['currency'] = $bill->currency;
    //         $store_m['currency_rate'] = $bill->currency_rate;
    //         $store_m['account_detail'] = $bill->account_detail;
    //         $store_m['date'] = $bill->date;
    //         $store_m['checked_by'] = $bill->checked_by;
    //         $store_m['approved_by'] = $bill->approved_by;
    //         $store_m['status'] = $bill->status;
    //         $store_m['edit_status'] = $bill->edit_status;
    //         $store_m['print'] = $bill->print;
    //         $store_m['bad_debt'] = $bill->bad_debt;
    //         $store_m['vat_deduct'] = $bill->vat_deduct;
    //         $store_m['net_return_amount'] = $bill->net_return_amount;
    //         $store_m['note'] = $bill->note;
    //         $store_m['user_id'] = $bill->user_id;
    //         $store_m['refer_by'] = $bill->refer_by;
    //         $store_m['commission_status'] = $bill->commission_status;
    //         $store_m['created_at'] = $bill->created_at;
    //         $store_m['updated_at'] = $bill->updated_at;
    //         $result_m = Bill_master::insert($store_m);


    //         // bill detail data store
    //         foreach ($bill->details as $key => $detail) {
    //             $store_d = array();
    //             $store_d['bill_no'] = $detail->bill_no;
    //             $store_d['req_no'] = $detail->req_no;
    //             $store_d['product_id'] = $detail->product_id;
    //             $store_d['company_id'] = $detail->company_id;
    //             $store_d['customer_id'] = $detail->customer_id;
    //             $store_d['purchase_price'] = $detail->purchase_price;
    //             $store_d['unit_price'] = $detail->unit_price;
    //             $store_d['discount'] = $detail->discount;
    //             $store_d['sell_price'] = $detail->sell_price;
    //             $store_d['qty'] = $detail->qty;
    //             $store_d['warranty'] = $detail->warranty;
    //             $store_d['total_price'] = $detail->total_price;
    //             $store_d['return_qty'] = $detail->return_qty;
    //             $store_d['return_amount'] = $detail->return_amount;
    //             $store_d['created_at'] = $detail->created_at;
    //             $store_d['updated_at'] = $detail->updated_at;
    //             $result_d = Bill_detail::insert($store_d);


    //             // product stock update
    //             $stock = Product_stock::where('company_id', $company_id)->where('product_id', $detail->product_id)->first();
    //             $data_su = array();
    //             $data_su['qty'] = $stock->qty - $detail->qty;
    //             $data_su['sale_qty'] = $stock->sale_qty + $detail->qty;
    //             if ($data_su['qty'] > 0) {
    //                 $data_su['status'] = 1;
    //             }else{
    //                 $data_su['status'] = 0;
    //             }
    //             $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $detail->product_id)->update($data_su);
    //         }



    //         // product serial store and other update(product_stock,product_serial,purchase_detail,location_detail)
    //         foreach ($bill->serials as $key => $serial) {
    //             $store_s = array();
    //             $store_s['id'] = $serial->id;
    //             $store_s['company_id'] = $serial->company_id;
    //             $store_s['bill_no'] = $serial->bill_no;
    //             $store_s['customer_id'] = $serial->customer_id;
    //             $store_s['lot_no'] = $serial->lot_no;
    //             $store_s['product_id'] = $serial->product_id;
    //             $store_s['product_sl'] = $serial->product_sl;
    //             $store_s['qty'] = $serial->qty;
    //             $store_s['return_qty'] = $serial->return_qty;
    //             $store_s['created_at'] = $serial->created_at;
    //             $store_s['updated_at'] = $serial->updated_at;
    //             $result_s = Bill_product_serial::insert($store_s);

    //             // product serial update 
    //             $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $serial->product_sl)->where('lot_no', $serial->lot_no)->where('product_id', $serial->product_id)->first();

    //             // product serial table update
    //             $update_s = array();
    //             $update_s['qty'] = $stock_p->qty - $serial->qty;
    //             if ($update_s['qty'] > 0) {
    //               $update_s['status'] = 1;
    //             }else{
    //               $update_s['status'] = 0;
    //             }
    //             $update_s['updated_at'] = $serial->updated_at;
    //             $result_ps = Product_serial::where('company_id', $company_id)->where('product_sl', $serial->product_sl)->where('lot_no', $serial->lot_no)->where('product_id', $serial->product_id)->update($update_s);


    //             // purchase details update
    //             $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $serial->product_id)->where('lot_no', $serial->lot_no)->first();

    //             $data_pd = array();
    //             $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $serial->qty;
                
    //             if ($data_pd['countdown_qty'] > 0) {
    //               $data_pd['status'] = 1;
    //             }else{
    //               $data_pd['status'] = 0;
    //             }
    //             $data_pd['updated_at'] = $serial->updated_at;
    //             $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $serial->product_id)->where('lot_no', $serial->lot_no)->update($data_pd);


    //             // location detail update
    //             $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $serial->product_id)->where('lot_no', $serial->lot_no)->first();
    //             $data_pl = array();
    //             $data_pl['qty'] = $location_d->qty - $serial->qty;
    //             if ($data_pl['qty'] > 0) {
    //               $data_pl['status'] = 1;
    //             }else{
    //               $data_pl['status'] = 0;
    //             }
    //             $data_pl['updated_at'] = $serial->updated_at;
    //             $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $serial->product_id)->where('lot_no', $serial->lot_no)->update($data_pl);


    //         }
    //     }
    // }
    
    
    
            // challan update for challan mission 
    // public function challan_store_for_missing()
    // {
    //     $company_id = Auth::user()->company_id;
    //     $challans = Old_challan_master::with('details')->where('company_id', $company_id)->whereBetween('challan_date', ['2021-04-08', '2021-04-28'])->get();

    //     foreach ($challans as $key => $challan) {
    //         // challan master data store
    //         $store_m = array();
    //         $store_m['company_id'] = $challan->company_id;
    //         $store_m['challan_no'] = $challan->challan_no;
    //         $store_m['bill_no'] = $challan->bill_no;
    //         $store_m['customer_id'] = $challan->customer_id;
    //         $store_m['attn_person'] = $challan->attn_person;
    //         $store_m['cc_person'] = $challan->cc_person;
    //         $store_m['date'] = $challan->date;
    //         $store_m['challan_date'] = $challan->challan_date;
    //         $store_m['authorized'] = $challan->authorized;
    //         $store_m['checked_by'] = $challan->checked_by;
    //         $store_m['user_id'] = $challan->user_id;
    //         $store_m['challan_type'] = $challan->challan_type;
    //         $store_m['print'] = $challan->print;
    //         $store_m['edit_status'] = $challan->edit_status;
    //         $store_m['created_at'] = $challan->created_at;
    //         $store_m['updated_at'] = $challan->updated_at;
    //         $result_m = Challan_master::insert($store_m);

    //         // challan detail data store
    //         foreach ($challan->details as $key => $detail) {
    //             $store_d = array();
    //             $store_d['challan_no'] = $detail->challan_no;
    //             $store_d['bill_no'] = $detail->bill_no;
    //             $store_d['company_id'] = $detail->company_id;
    //             $store_d['product_id'] = $detail->product_id;
    //             $store_d['warranty'] = $detail->warranty;
    //             $store_d['qty'] = $detail->qty;
    //             $store_d['created_at'] = $detail->created_at;
    //             $store_d['updated_at'] = $detail->updated_at;
    //             $result_d = Challan_detail::insert($store_d);
    //         }
    //     }
    // }
    
    
    
            // apps user function
    public function apps_user()
    {
        
        $company_id = Auth::user()->company_id;
        //   $employees = Employee::where('company_id', $company_id)->whereNotNull('apps_emp_id')->get();
        //   foreach ($employees as $key => $data) {
        //     $check = App_user::where('company_id', $company_id)->where('emp_id',$data->emp_id)->first();
        //     if (!$check) {
        //       $update = array();
        //       $update['emp_id'] = $data->emp_id;
        //       $update['company_id'] = $company_id;
        //       $update['apps_emp_id'] = $data->apps_emp_id;
        //       $update['name'] = $data->first_name.' '.$data->middle_name.' '.$data->last_name;
        //       $update['email'] = $data->email;
        //       $update['created_at'] = Carbon::now();
        //       App_user::insert($update);
        //     }
        //   }
      
      
        $users = $this->db()->getReference("User")->getValue();
        foreach ($users as $key => $value) {
            $check = App_user::where('company_id', $company_id)->where('apps_emp_id',$value['userId'])->first();
            if ($check) {
                App_user::where('company_id',$company_id)->where('apps_emp_id',$value['userId'])->update(['email'=>$value['email'], 'updated_at'=>Carbon::now()]);
            }else{
                $checkemp = App_user::where('company_id', $company_id)->where('apps_emp_id',$value['userId'])->first();
                if ($checkemp) {
                  $update = array();
                  $update['emp_id'] = $data->emp_id;
                  $update['company_id'] = $company_id;
                  $update['apps_emp_id'] = $data->apps_emp_id;
                  $update['name'] = $data->first_name.' '.$data->middle_name.' '.$data->last_name;
                  $update['email'] = $value['email'];
                  $update['created_at'] = Carbon::now();
                  App_user::insert($update);
                }
            }
            

        }
      
      
      
      
    }
    
    
    
    
        // cash requistion check function
    // public function cash_check()
    // {
    //   $details = Archive_tada_detail::groupBy('req_id')->get();
    //   foreach ($details as $key => $value) {
    //     $check = Archive_tada_master::where('req_id',$value->req_id)->first();

    //     if (!$check) {
    //       echo $value->req_id;
    //     }
    //   }
    // }
    
    
    
    public function product_received_report()
    {
      $company_id = Auth::user()->company_id;
      $data['company_id'] = $company_id;
      $data['challans'] = Workshop_challan_master::where('company_id', $company_id)->where('supplier_id','1101')->groupBy('supplier_id')->get();
      return view('report.product_received_report_print',$data);
    }
    
    
    
    
    public function group_img_update()
    {
      $company_id = Auth::user()->company_id;
      $images = Service_grp_image::where('company_id', $company_id)->whereNull('schedule_id')->get();
      foreach ($images as $key => $value) {
        $chat = Service_group_chat::where('apps_msg_id', $value->msg_id)->first();
        if ($chat) {
          $schedule = Schedule_master::where('schedule_id', $chat->schedule_id)->first();
          if ($schedule) {
            // Service_grp_image::where('msg_id', $value->msg_id)->update(['schedule_id'=>$schedule->apps_schedule_id, 'updated_at'=>Carbon::now()]);
          }else{
            $ref = $this->db()->getReference("Group/Service")->orderByChild("msgKey")->equalTo($chat->apps_msg_id)->getSnapshot();
            print_r($ref);
            echo '<br>';
            echo '<br>';
          }
        }
      }
    }
    
    
    
    // public function tada_master_update(Request $request)
    // {
    //   $details = Tada_detail::groupBy('tada_id')->whereNotNUll('schedule_id')->get();
    //   foreach ($details as $key => $value) {
    //       Tada_master::where('tada_id', $value->tada_id)->update(['schedule_id'=>$value->schedule_id, 'reference_no'=>$value->reference_no, 'factory_id'=>$value->factory_id, 'updated_at'=>Carbon::now()]);
    //   }
    // }

    
    // public function tada_master_update(Request $request)
    // {
    //   $details = Tada_detail::groupBy('tada_id')->whereNotNUll('schedule_id')->get();
    //   foreach ($details as $key => $value) {
    //       Archive_tada_master::where('tada_id', $value->tada_id)->update(['schedule_id'=>$value->schedule_id, 'reference_no'=>$value->reference_no, 'factory_id'=>$value->factory_id, 'updated_at'=>Carbon::now()]);
    //   }
    // }
    
    
    
    
    
    
        // firebase schedule image upload function
    // public function image_upload()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $images = $this->db()->getReference("Group/Service")->orderByChild("date")->equalTo('Oct 25, 2021')->getSnapshot()->getValue();
    //   foreach ($images as $key => $image) {
    //     //   print_r($images);
    //     //   die;
    //     $check = Service_grp_image::where('company_id',$company_id)->where('msg_id', $image['msgKey'])->first();
    //     if(isset($image['imageType'])){
    //         if (!$check && $image['imageType'] == 'Log_Book') {
    //       $time = date('Ymdhis');
    //       $image_full_name = $image['msgKey'].'-'.$time.'.'.'jpeg';
    //       $upload_path = "images/service_group/";
    //       $image_url = $upload_path.$image_full_name;
    //       $img = Image::make($image['imageUri']);
    //       $img->resize(null, 600, function ($constraint) {
    //           $constraint->aspectRatio();
    //       });
    //       $success = $img->save($image_url);
    //       if ($success) {
    //         $store = array();
    //         $store['msg_id'] = $image['msgKey'];
    //         $store['company_id'] = $company_id;
    //         $store['image'] = $image_url;
    //         $store['image_type'] = $image['imageType'];
            
    //         $store['group_type'] = 'Service';
            
    //         if ($image['scheduleId']) {
    //           $store['schedule_id'] = $image['scheduleId'];
    //         }
    //         $store['created_at'] = Carbon::now();
    //         $result = Service_grp_image::insert($store);
            
    //       }
    //     }
    //     }

    //   }
    // }
    
    
    
                // firebase schedule image upload function
    // public function image_upload()
    // {
    //   $company_id = 101;
    //   $imgaes = Service_grp_image::where('company_id',$company_id)->whereNULL('schedule_id')->get();
    //   foreach ($imgaes as $key => $image) {
    //     $check = $this->db()->getReference("Group/Service")->orderByChild("msgKey")->equalTo($image->msg_id)->getSnapshot()->getValue();
    //     // foreach ($check as $key => $value) {
    //     //   if (isset($value['scheduleId'])) {
    //     //     Service_grp_image::where('company_id',$company_id)->where('msg_id',$value['msgKey'])->update(['schedule_id'=>$value['scheduleId']]);
    //     //   }else{
    //     //     echo $value['msgKey'].'<br>';
    //     //   }
    //     // }
        
    //     $check = Service_group_chat::with('schedule')->where('apps_msg_id',$image->msg_id)->first();
    //     if (isset($check->apps_schedule_id)) {
    //       Service_grp_image::where('company_id',$company_id)->where('msg_id',$image->msg_id)->update(['schedule_id'=>$check->apps_schedule_id]);
          
    //     }
        
        
    //   }
      
    // }
    
    
    // image type update
    // public function image_upload()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $imgaes = Service_grp_image::where('company_id',$company_id)->whereNull('image_type')->get();
    //   foreach ($imgaes as $key => $image) {
          
    //     $check = $this->db()->getReference("Group/Service")->orderByChild("msgKey")->equalTo($image->msg_id)->getSnapshot()->getValue();
    //     foreach ($check as $key => $value) {
    //           Service_grp_image::where('company_id',$company_id)->whereNull('image_type')->where('msg_id', $image->msg_id)->update(['image_type'=> $value['imageType']]);
    //     }
    //   } 
    // }
    
    
                // employee id update function
    // public function image_upload()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $imgaes = Service_grp_image::where('company_id',$company_id)->whereNull('emp_id')->count();
    //   echo $imgaes;
    // //   foreach ($imgaes as $key => $image) {
    // //     $check = Service_group_chat::where('company_id',$company_id)->where('apps_msg_id', $image->msg_id)->first();
    // //     if($check) {
    // //       Service_grp_image::where('company_id',$company_id)->whereNull('emp_id')->where('msg_id', $image->msg_id)->update(['emp_id'=> $check->sender_id]);
    // //     }
    // //   } 
    // }
    
    
    
    
            // employee id update function
    // public function image_upload()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $imgaes = Service_grp_image::where('company_id',$company_id)->whereNull('image_type')->latest()->get();
    //   foreach ($imgaes as $key => $image) {
    //     $check = $this->db()->getReference("Group/Service")->orderByChild("msgKey")->equalTo($image->msg_id)->getSnapshot()->getValue();
    //     foreach ($check as $key => $value) {
    //             print_r($value);
    //         //   if ($value['imageType']) {
    //         //      Service_grp_image::where('company_id',$company_id)->whereNull('image_type')->where('msg_id', $image->msg_id)->update(['image_type'=> $value['imageType']]);
    //         //   }
    //     }

    //     // if($check) {
    //     //   Service_grp_image::where('company_id',$company_id)->whereNull('emp_id')->where('msg_id', $image->msg_id)->update(['image_type'=> $check->image_type]);
    //     // }
    //   } 
    // }
    
    
    
          // tada date update
    //   public function tada_date_update()
    //   {
    //       $company_id = Auth::user()->company_id;
    //       $tadas = Archive_tada_master::with('schedule')->where('company_id',$company_id)->whereNotNull('schedule_id')->get();
    //       foreach ($tadas as $key => $value) {
    //         if (isset($value->schedule)) {
    //           Archive_tada_master::where('company_id',$company_id)->where('schedule_id', $value->schedule_id)->update(['tada_date'=>$value->schedule->date]);
    //           Tada_master::where('company_id',$company_id)->where('schedule_id', $value->schedule_id)->update(['tada_date'=>$value->schedule->date]);
    //         //   echo $value->schedule->date;
    //         //   echo $value->schedule_id;
    //         //   break;
    //         }
            
    //       }
    //   }
    
    
    // other cost update function
    // public function actualCostUpdate()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $details = Purchase_detail::where('company_id',$company_id)->latest()->get();
    //   foreach ($details as $key => $data) {
    //     $store = array();
    //     $other = ((2 * $data->purchase_price)/100);
    //     $other_cost = number_format((float)$other, 2, '.', '');
    //     $actual_cost = number_format((float)($data->purchase_price + $other_cost), 2, '.', '');
    //     $store['other_cost'] =  $other_cost;
    //     $store['actual_price'] = $actual_cost;
    //     Purchase_detail::where('company_id',$company_id)->where('lot_no', $data->lot_no)->where('product_id', $data->product_id)->update($store);
        
    //   }
    // }
    
    
        // leave data update from firebase
    public function leave_data_receive()
    {
        $company_id = Auth::user()->company_id;

        $leave = $this->db()->getReference('Leave')->getValue();
        // dd($leave);

        // $ref = $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
      
        if (isset($leave)) {
            foreach ($leave as $key => $value) {
                if (isset($value['leaveCatID'])) {
                    if($value['empId'] >0){
                        $leave_id = Leave_application::where('company_id',$company_id)->max('leave_id')+1;
                        
                        $data_m = array();
                        $data_m['company_id']          = $company_id;
                        $data_m['leave_id']            = $leave_id;
                        $data_m['purpose_of_leave']    = $value['purpose'];
                        $data_m['from_date']           = date_format(date_create($value['fromDate']),"Y-m-d");
                        $data_m['to_date']             = date_format(date_create($value['toDate']),"Y-m-d");
                        $data_m['total_leave']         = $value['totalDays'];
                        $data_m['destination_address'] = $value['leavingAddress'];
                        if ($value['leaveCatID'] == '-MVtl6mqs0ClJs9ga1rP') {
                            $data_m['leave_cat_id']    = 1;
                        }elseif ($value['leaveCatID'] == '-MVtlG6vTngFx3yg-Szb') {
                            $data_m['leave_cat_id']    = 2;
                        }else{
                            $data_m['leave_cat_id']    = 3;
                        }
    
                        if ($value['approveById'] != 0) {
                          $data_m['approve_by']        = $value['approveById'];
                        }
    
                        $data_m['user_id']             = $value['empId'];
    
                        if (isset($value['approveById'])) {
                            $data_m['status']          = 1;
                        }else{
                            $data_m['status']          = 0;
                        }
                        $data_m['created_at']          = date_format(date_create($value['createdDateTime']),"Y-m-d H:i:s");
    
                        $result = Leave_application::where('company_id',$company_id)->insert($data_m);
                    }
                }
            }
        }


    }
    
    
    // no serial product function
    public function no_serial_product()
    {
      $company_id = Auth::user()->company_id;
      // $lot_no = Product_serial::where('company_id', $company_id)->where('qty','>',0)->where('product_sl','S0')->select('lot_no')->pluck('lot_no')->toArray();
      // $data['lots'] = Purchase_master::with('supplier','factory')->whereIn('lot_no',$lot_no)->latest()->get();
      $data['products'] = Product_serial::with('product_detail')->where('company_id', $company_id)->where('qty','>',0)->where('product_sl','S0')->groupBy('product_id')->get();
      // $data['lots'] = Purchase_master::with('supplier','factory')->whereIn('lot_no',$lot_no)->latest()->get();
      return view('report.no_serial_product',$data);
    }
    
    
    
        // no serial product details function
    public function no_serial_details(Request $request)
    {
      $product_id = $request->product_id;
      $company_id = Auth::user()->company_id;
      $products = Product_serial::where('company_id', $company_id)->where('qty','>',0)->where('product_sl','S0')->where('product_id', $product_id)->get();
      $product = Product_view::where('company_id', $company_id)->where('product_id', $product_id)->first();
      $result = '';      
      $result .= '<div class="col-md-12">';
        if ($product->category_name == 'Inverter') {
          $result .=  $product->category_name.'<br>'.
          'Capacity: '.$product->sub_cat_name.'<br>';                        
        }elseif($product->sub_cat_name == $product->product_name){                        
        }else{
          $result .=  $product->sub_cat_name.'<br>';
        }
        

        if( $product->name_type == 'Model'){
          $result .= 'Model: '. $product->product_name.'<br>';
        }elseif( $product->name_type == 'Size'){
          $result .= 'Size: '. $product->product_name.'<br>';
        }elseif( $product->name_type == 'Capacity'){
          $result .= 'Capacity: '. $product->product_name.'<br>';
        }else{
          $result .=  $product->product_name.'<br>';
        }        
      $result .= '</div>
      <div class="col-md-12">
        <table class="table table-hover table-striped table-bordered" >
          <thead class="bg-primary text-center" >
            <th class="align-middle" >SL</th>
            <th class="align-middle" >Lot No</th>
            <th class="align-middle" >Qty</th>
          </thead>
          <tbody>';
            foreach ($products as $key => $value) {
              $result .= '<tr>
                <td class="text-center" >'.++$key.'</td>
                <td>'.$value->lot_no.'</td>
                <td class="align-middle text-center" >'.number_format($value->qty,2).' '.$product->product_unit.'</td>
              </tr>';
            }
          $result .= '</tbody>
        </table>
      </div>';
      return $result;
    }
    
    
    
    // public function serial_generate($product_id)
    // {
    //   $company_id = Auth::user()->company_id;
    //   $products = Product_serial::with('product_detail')->where('company_id',$company_id)->where('product_id',$product_id)->where('product_sl','S0')->where('qty','>',0)->get();
    //   echo 'off';
    //   die;
    //   foreach ($products as $key => $product) {
    //     if ($product->product_detail->product_unit == 'set' || $product->product_detail->product_unit == 'piece') {
    //       for ($i=1; $i <= $product->qty; $i++) { 
    //         $product_sl = $product->lot_no.'-'.$product->product_id.'-'.$i;
    //         $store['company_id'] = $product->company_id;
    //         $store['product_id'] = $product->product_id;
    //         $store['lot_no'] = $product->lot_no;
    //         $store['supplier_id'] = $product->supplier_id;
    //         $store['customer_id'] = $product->customer_id;
    //         $store['supplier_invoice'] = $product->supplier_invoice;
    //         $store['product_sl'] = $product_sl;
    //         $store['qty'] = 1;
    //         $store['checked'] = $product->checked;
    //         $store['serial_type'] = 'manual';
    //         $store['status'] = $product->status;
    //         $store['created_at'] = $product->created_at;
    //         $store['updated_at'] = Carbon::now();
    //         Product_serial::insert($store);
    //       }
    //     }else{
    //       $product_sl = $product->lot_no.'-'.$product->product_id.'-1';
    //       $store['company_id'] = $product->company_id;
    //       $store['product_id'] = $product->product_id;
    //       $store['lot_no'] = $product->lot_no;
    //       $store['supplier_id'] = $product->supplier_id;
    //       $store['customer_id'] = $product->customer_id;
    //       $store['supplier_invoice'] = $product->supplier_invoice;
    //       $store['product_sl'] = $product_sl;
    //       $store['qty'] = $product->qty;
    //       $store['checked'] = $product->checked;
    //       $store['serial_type'] = 'manual';
    //       $store['status'] = $product->status;
    //       $store['created_at'] = $product->created_at;
    //       $store['updated_at'] = Carbon::now();
    //       Product_serial::insert($store);
    //     }
    //     $check = Bill_product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->first();
    //     if ($check) {
    //       Product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->update(['qty'=>0, 'status'=>0]);
    //     }else{          
    //       $check = Product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->delete();
    //     }
    //   }
    //   return redirect()->route('manual-serial-view',$product->product_id);
    // }
    
    
    public function serial_generate()
    {
      $company_id = Auth::user()->company_id;
      $allProducts = Product_serial::where('company_id', $company_id)->where('product_sl','S0')->where('qty','>',0)->groupBy('product_id')->get();
        //  dd($allProducts);
        //  die;
      foreach ($allProducts as $key => $value) {
        $products = Product_serial::with('product_detail','purchase')->where('company_id',$company_id)->where('product_id',$value->product_id)->where('product_sl','S0')->where('qty','>',0)->get();
        
        foreach ($products as $key => $product) {
          if ($product->product_detail->product_unit == 'set' || $product->product_detail->product_unit == 'piece') {
            for ($i=1; $i <= $product->qty; $i++) { 
              if ($product->purchase->purchase_type == 'opening_stock') {
                $product_sl = substr($product->lot_no,4).'-'.substr($product->product_id,3).'-'.$i;
              }else{
                $product_sl = substr($product->lot_no,6).'-'.substr($product->product_id,3).'-'.$i;
              }            
              $store['company_id'] = $product->company_id;
              $store['product_id'] = $product->product_id;
              $store['lot_no'] = $product->lot_no;
              $store['supplier_id'] = $product->supplier_id;
              $store['customer_id'] = $product->customer_id;
              $store['supplier_invoice'] = $product->supplier_invoice;
              $store['product_sl'] = $product_sl;
              $store['qty'] = 1;
              $store['checked'] = $product->checked;
              $store['serial_type'] = 'manual';
              $store['status'] = $product->status;
              $store['created_at'] = $product->created_at;
              $store['updated_at'] = Carbon::now();
              Product_serial::insert($store);
            }
          }else{
            if ($product->purchase->purchase_type == 'opening_stock') {
              $product_sl = substr($product->lot_no,4).'-'.substr($product->product_id,3).'-'.$i;
            }else{
              $product_sl = substr($product->lot_no,6).'-'.substr($product->product_id,3).'-'.$i;
            }
            $store['company_id'] = $product->company_id;
            $store['product_id'] = $product->product_id;
            $store['lot_no'] = $product->lot_no;
            $store['supplier_id'] = $product->supplier_id;
            $store['customer_id'] = $product->customer_id;
            $store['supplier_invoice'] = $product->supplier_invoice;
            $store['product_sl'] = $product_sl;
            $store['qty'] = $product->qty;
            $store['checked'] = $product->checked;
            $store['serial_type'] = 'manual';
            $store['status'] = $product->status;
            $store['created_at'] = $product->created_at;
            $store['updated_at'] = Carbon::now();
            Product_serial::insert($store);
          }
          $check = Bill_product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->first();
          if ($check) {
            Product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->update(['qty'=>0, 'status'=>0]);
          }else{          
            $check = Product_serial::where('company_id',$company_id)->where('lot_no',$product->lot_no)->where('product_id',$product->product_id)->where('product_sl','S0')->delete();
          }
        }
      }
      return redirect()->route('manual-serial-print');
    }
    
    
    
    
    // manual serial view function
    public function manual_serial_view($product_id)
    {
      $company_id = Auth::user()->company_id;
      $data['products'] = Product_serial::with('product_detail')->where('company_id',$company_id)->where('product_id',$product_id)->where('product_sl','<>','S0')->where('qty','>',0)->where('serial_type','manual')->groupBy('lot_no')->get();
      return view('report.manual_serial_view',$data);
    }
    
    
          // no serial product function
    public function manual_serial_print()
    {
      $company_id = Auth::user()->company_id;
      $data['products'] = Product_serial::with('product_detail')->where('company_id', $company_id)->where('qty','>',0)->where('serial_type','manual')->groupBy('product_id')->get();
      return view('report.manual_serial_print',$data);
    }
    
    
        // requisition duplicate
    public function manual_requisition()
    {
      $company_id = Auth::user()->company_id;
        //   $date = date('Y-m');  
        //   $trequisition = Requisition_master::where('company_id', $company_id)->where('count', $date)->count();
        //   $requisition_d = Requisition_delete_master::where('company_id', $company_id)->where('count', $date)->count();          
        //   $total = ($trequisition + $requisition_d +1);
        //   $leng = strlen($total);
        //   if ($leng == 1) {
        //     $req_no = 'R-'.date('Y').''.date('m').''.date('d').'0'.$total;          
        //   }else{
        //     $req_no = 'R-'.date('Y').''.date('m').''.date('d').''.$total;
        //   }
        //   $master = Requisition_master::where('company_id', $company_id)->where('req_no', 'R-2022010907')->first();
        //   $details = Requisition_detail::where('company_id', $company_id)->where('req_no', 'R-2022010907')->oldest()->limit(25)->get();
        //   /// data insert in requisition master table
        //   $data_m = array();
        //   $data_m['req_no'] = $req_no;
        //   $data_m['customer_id'] = $master->customer_id;
        //   $data_m['company_id'] = $company_id;
        //   $data_m['count'] = date('Y-m');
        //   $data_m['work_order_no'] = $master->work_order_no;          
        //   $data_m['purchase_price'] = str_replace(",","",$master->purchase_price);
        //   $data_m['sales_price'] =  str_replace(",","",$master->sales_price);
        //   $data_m['purpose'] = $master->purpose;
        //   $data_m['qut_no'] = $master->qut_no;
        //   $data_m['requisition_type'] = $master->requisition_type;
        //   $data_m['refer_by'] = $master->refer_by;
        //   $data_m['user_id'] = $master->user_id;
        //   $data_m['created_at'] = Carbon::now();
        //   $data_m['status'] = 0;
        //   $data_m['edit_status'] = 'open';     
        //   $data_m['work_order_image'] = $master->work_order_image;  
        //   $result_m = Requisition_master::insert($data_m);
    
        //   /// data insert in requisition details table
        //   $total = 0;
        //   foreach ($details as $key => $value) {
        //     $data_d = array();
        //     $data_d['req_no'] = $req_no;
        //     $data_d['company_id'] = $company_id;
        //     $data_d['customer_id'] = $value->customer_id;
        //     $data_d['product_id'] = $value->product_id;
        //     $data_d['unit_price'] = $value->unit_price;
        //     $data_d['qty'] = $value->qty;
        //     $data_d['total_price'] = $value->total_price;
        //     $data_d['warranty'] = $value->warranty;
        //     $data_d['created_at'] = Carbon::now();
        //     $result_d = Requisition_detail::insert($data_d);
        //     $total += $value->total_price;
        //   }
        //   Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['purchase_price'=>$total, 'sales_price'=>$total]);
    
          $req_no = 'R-2022012518';
          $master = Requisition_master::where('company_id', $company_id)->where('req_no', 'R-2022010907')->first();
          $details = Requisition_detail::where('company_id', $company_id)->where('req_no', $req_no)->get();
    
          /// data insert in requisition details table
          $stotal = 0;
          foreach ($details as $key => $value) {
            Requisition_detail::where('company_id', $company_id)->where('req_no', 'R-2022010907')->where('product_id',$value->product_id)->delete();
            $stotal += $value->total_price;
          }
          $total = $master->purchase_price - $stotal;
          Requisition_master::where('company_id', $company_id)->where('req_no', 'R-2022010907')->update(['purchase_price'=>$total, 'sales_price'=>$total]);
     
    }
    
    
    
    // secret key functin
    public function secret_key()
    {
      $company_id = Auth::user()->company_id;
      $users = App_user::where('company_id', $company_id)->where('apps_emp_id','PIUokLsTPBbqlqytG7AsFUfmBkx1')->get();
      foreach ($users as $key => $user) {
        // $secret_key =  $user->apps_emp_id.$user->emp_id.uniqid();
        // do {
        //   $secret_pin = random_int(100000, 999999);
        // } while (App_user::where("secret_pin", "=", $secret_pin)->first());  

        // $update = array();
        // $update['secret_key'] = $secret_key; 
        // $update['secret_pin'] = $secret_pin; 
        // $update['updated_at'] = Carbon::now(); 
        // App_user::where('company_id', $company_id)->where('emp_id', $user->emp_id)->update($update);
        
        //   $this->db()->getReference('User/'.$user->apps_emp_id)->update([
        //      'secret_key'=> $user->secret_key,
        //      'secret_pin'=> '', 
        //      'employee_id'=> (int)$user->emp_id, 
        //      'company_id'=> (int)$user->company_id,
        //   ]);
          
              
      }

      
    }
    
    
    
        // tada schedule update function
    // public function tada_schedule_udpate()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $tadas = Archive_tada_master::where('company_id', $company_id)->where('emp_id', '20191121')->get();
    //   foreach ($tadas as $key => $tada) {
    //     $chat = Group_chat_image::where('schedule_id', $tada->schedule_id)->first();
    //     if($chat){
    //         echo 'ace';
    //         echo "<br>";
    //     }else{
    //         echo 'nai';
    //         echo "<br>";
    //     }
    //   }
    // }
    
    
    public function tada_schedule_udpate()
    {
      $company_id = Auth::user()->company_id;
      $tadas = Archive_tada_master::where('company_id', $company_id)->whereNotNull('schedule_id')->get();
      foreach ($tadas as $key => $tada) {
        $schedule = Schedule_master::where('company_id', $company_id)->where('apps_schedule_id', $tada->schedule_id)->first();
        if ($schedule) {
          Archive_tada_master::where('company_id', $company_id)->where('tada_id', $tada->tada_id)->where('schedule_id', $tada->schedule_id)->update(['schedule_id'=>$schedule->schedule_id]);
          Tada_master::where('company_id', $company_id)->where('tada_id', $tada->tada_id)->where('schedule_id', $tada->schedule_id)->update(['schedule_id'=>$schedule->schedule_id]);
        }
        
      }
    }
    
    
    
        // night bill
    public function night_holiday_bill()
    {
      $company_id = Auth::user()->company_id;
      $from = "01-07-2021";
      $to = date("d-m-Y");
      $from_date = date_format(date_create($from),"Y-m-d");
      $to_date = date_format(date_create($to),"Y-m-d");
      $tada_ids = Archive_tada_detail_view::where('company_id', $company_id)->whereBetween('tada_date',[$from_date,$to_date])->whereIn('purpose_type_id', array(5,6))->select('tada_id')->pluck('tada_id')->toArray();
      $data['tadas'] = Archive_tada_master_view::with('tada_list')->where('company_id',$company_id)->whereIn('tada_id',$tada_ids)->orderBy('employee_name')->get();
      return view('night_holiday_bill',$data);
    }



    // cash_update
    // public function cash_update()
    // {
    //   $cashs = Archive_cash_requisition_master::whereNull('factory_id')->get('req_id','company_id');
    //   foreach ($cashs as $key => $value) {
    //     $cash = Archive_cash_requisition_detail::where('req_id',$value->req_id)->whereNotNull('factory_id')->first();
    //     if ($cash) {
    //       Archive_cash_requisition_master::whereNull('factory_id')->where('req_id',$value->req_id)->update(['factory_id'=>$cash->factory_id]);
    //       Cash_requisition_master::whereNull('factory_id')->where('req_id',$value->req_id)->update(['factory_id'=>$cash->factory_id]);
    //     //   echo $value->req_id;
    //     }
        
    //     // break;
    //   }
    // }
    
    
    

    // chat time update function
    // public function chat_time()
    // {
    //   $chats = Group_chat::latest()->get();
    //   foreach ($chats as $key => $value) {
    //     $time = $value->created_at->format('H:i:s');
    //     // echo $time;
    //     // echo $value->chat_id;
    //     // break;
    //     Group_chat::where('chat_id',$value->chat_id)->update(['time'=>$time]);
    //     // break;
    //   }
    // }
    // 632
        // cash requistion status change for dashboard report
    // public function cash_status()
    // {
    //   $from = '01-01-2022';
    //   $to = '31-12-2022';
    //   $from_date = date_format(date_create($from),'Y-m-d');
    //   $to_date = date_format(date_create($to),'Y-m-d');
    //   $cash = Archive_cash_requisition_master::where('company_id',Auth::user()->company_id)->where('status',0)->whereBetween('req_date',[$from_date,$to_date])->count();
    //     //   $cash = Cash_requisition_master::where('company_id',Auth::user()->company_id)->where('status',0)->whereBetween('req_date',[$from_date,$to_date])->update(['status'=>1]);
    //   echo $cash;
    // }
    
    
    // public function cashDueUpdate()
    // {
    //   $company_id = Auth::user()->company_id;
    //   $requisitions = Archive_cash_requisition_master::where('requisition_type','office_expenses_requisition')->where('company_id', $company_id)->where('due_amount', '>',0)->whereNotNull('approve_by')->get();
    //   echo count($requisitions);
    //   die;
    //   foreach ($requisitions as $key => $value) {           
    //     if ($value->requisition_type == 'office_expenses_requisition') {
    //       $data = array();    
    //       $data['due_amount'] = 0;
    //       $data['paid_amount'] = $value->net_amount;
    //       $data['updated_at'] = $value->updated_at;
          
    //       Cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data);
    //       $update = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data);
    //     }            
    //   }
    //   if ($update) {
    //     echo 'Success';
    //   }
    // }

    // function ScheduleTime(){
    //   // $schedules = Schedule_master::where('schedule_id', '!=', '2022070546')->whereNotNull('checkin_time')->latest()->limit(5)->get();
    //   // foreach ($schedules as $key => $schedule) {
    //   //   $update = array();
    //   //   $update['checkin_time'] = $schedule->date.' '.$schedule->checkin_time;
    //   //   if (isset($schedule->checkout_time)) {
    //   //     $update['checkout_time'] = $schedule->date.' '.$schedule->checkout_time;
    //   //   }
    //   //   $update['updated_at'] = $schedule->updated_at;
    //     // echo $schedule->schedule_id.'<br>';
    //     // print_r($update);
    //     // echo '<br><br>';
    //   //   Schedule_master::whereNotNull('checkin_time')->where('schedule_id',$schedule->schedule_id)->update($update);        
    //   // }
    //   $schedule = Schedule_master::where('schedule_id', '2022070546')->first();
    //   $date = date_format(date_create(date('d-m-Y', strtotime($schedule->_date. ' + 1 days'))),"Y-m-d"); 
    //   $update = array();
    //   $update['checkin_time'] = $date.' '.$schedule->checkin_time;
    //   if (isset($schedule->checkout_time)) {
    //     $update['checkout_time'] = $date.' '.$schedule->checkout_time;
    //   }
    //   $update['updated_at'] = $schedule->updated_at;
    //   Schedule_master::whereNotNull('checkin_time')->where('schedule_id',$schedule->schedule_id)->update($update);
    // }
    
        // 
    // public function qutDate()
    // {
    //   $quotations = Quotation_master::whereNull('qut_date')->get();
    //   foreach ($quotations as $key => $quotation) {
    //     Quotation_master::whereNull('qut_date')->where('qut_no',$quotation->qut_no)->update(['qut_date' => $quotation->created_at->format('Y-m-d')]);
    //   }      
    // }
    
    
        public function firenotification()
    {

    //   $messaging =  $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("created_at")->getValue();
    // $messaging = $this->db()->getMessaging();
    //   dd($messaging);
      // die;

      //   $deviceToken = 'token';

      //   $notification = Notification::create("test", "body");
      //   $data = [
      //     'first_key' => 'First Value',
      //     'second_key' => 'Second Value',
      //   ];

      //   $message = CloudMessage::withTarget('token', $deviceToken)
      //       ->withNotification($notification) // optional
      //       ->withData($data);

        // error here
        // 404 Client error: `POST https://fcm.googleapis.com/v1/projects/projectid/messages:send` resulted in a `404 Not Found
        // $messaging->send($message);

        // $topic = 20191126;
        // $data = array(
        //     'title' => 'Web Notification Test',
        //     'subject' => 'For Quotation',
        //     'message' => 'This is test notification',
        //     'type' => 'all'
        // );
        // $message = CloudMessage::fromArray([
        //     'topic' => $topic,
        //     // 'notification' => [/* Notification data as array */], // optional
        //     'data' => $data, // optional
        // ]);

        // $messaging->send($message);
        $messaging = $this->db();
        $topic = 20191126;
        $data = array(
            'title' => 'Web Notification Test',
            'subject' => 'For Quotation',
            'message' => 'This is test notification',
            'type' => 'all'
        );
        $message = CloudMessage::fromArray([
            'topic' => $topic,
            'notification' => [/* Notification data as array */], // optional
            'data' => $data, // optional
        ]);

        $messaging->send($message);
    }
    
    
        // bill product serial challan no update for new multiple challan system
    public function serialChallanUpdate()
    {
      $challans = Challan_delete_master::groupBy('bill_no')->get();
      foreach ($challans as $key => $challan) {
        Bill_delete_product_serial::where('bill_no',$challan->bill_no)->update(['challan_no'=>$challan->challan_no]);
        // break;
      }
    }
    
    
    // // investment bill status update
    // public function investment()
    // {
    //   $bills = Bill_product_serial::where(\DB::raw("LEFT(lot_no, 3)"), 'Ipt')->groupBy('bill_no')->get(); 
    //   foreach($bills as $bill){
    //     $isInvest = Bill_product_serial::where(\DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_no',$bill->bill_no)->count(); 
    //     if($isInvest){
    //       Bill_master::where('bill_no',$bill->bill_no)->update(['investment'=>1]);
    //     }
    //   }
    // }
    
    
        // overtime
    // public function overtime()
    // {
    //   $overtimes = Car_schedule::where('overtime','>',0)->get();

    //   foreach ($overtimes as $key => $value) {
        // if($value->paid_amount>0){
        //   $paid = Overtime_payment_detail::where('schedule_id',$value->schedule_id)->sum('overtime_amount');
        //   if($value->due_amount == 0 ){
        //     if($paid != $value->paid_amount && ($paid - $value->paid_amount)>1){
        //       echo "Paid problem";
        //       echo "<br>";
        //       echo 'Schedule: '.$value->schedule_id;
        //       echo "<br>";
        //       echo 'Paid: '.$value->paid_amount;
        //       echo "<br>";
        //       echo 'Payment: '.$paid;
        //       echo "<br>";
        //       echo "<br>";
              
        //     }
        //   }
        // }  
        // if($value->paid_amount > $value->overtime_amount){
        //   echo "Paid problem";
        //       echo "<br>";
        //       echo 'Schedule: '.$value->schedule_id;
        //       echo "<br>";
        //       echo 'Paid: '.$value->paid_amount;
        //       echo "<br>";
        //       echo 'overtime: '.$value->overtime_amount;
        //       echo "<br>";
        //       echo "<br>";
        // }

    //   }
    
    // }
    
    //     public function overtime()
    // {
    //   $overtimes = Overtime_payment_detail::groupBy('schedule_id')->get();

    //   foreach ($overtimes as $key => $value) {        
    //       $paid = Overtime_payment_detail::where('schedule_id',$value->schedule_id)->sum('overtime_amount');
    //       $schedule = Car_schedule::where('schedule_id',$value->schedule_id)->first();
          
    //         if($paid>$schedule->overtime_amount){
    //           echo "Paid problem";
    //           echo "<br>";
    //           echo 'Schedule: '.$value->schedule_id;
    //           echo "<br>";
    //           echo 'Paid: '.$schedule->paid_amount;
    //           echo "<br>";
    //           echo 'Payment: '.$paid;
    //           echo "<br>";
    //           echo "<br>";
              
    //         } 
    //   }
    // }

    
    

    


}
