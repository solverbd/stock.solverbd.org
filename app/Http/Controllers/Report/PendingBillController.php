<?php

namespace App\Http\Controllers\Report;

use Auth;
use Toastr;
use Carbon\Carbon;
use App\Model\Client;
use App\Model\Old_bill;
use App\Model\Bill_detail;
use App\Model\Bill_master;
use Illuminate\Http\Request;
use App\Model\Money_receipt;

use App\Model\Bad_debt_deduct;
use Illuminate\Support\Facades\DB;
use App\Model\Bill_product_serial;
use App\Http\Controllers\Controller;

class PendingBillController extends Controller
{

    // pendig bill report function
    public function pending_bill_report($days)
    {
      $company_id = Auth::user()->company_id;
      $data['days'] = $days;    
      $data['clients'] = Client::where('company_id', $company_id)->orderBy('company_name')->select('customer_id','company_id','company_name','location')->get();
      $data['dues'] = DB::connection('mysql')->table('bill_masters')
        ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
        DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
        DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
        ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
        ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
        ->where('bill_masters.company_id',$company_id)
        ->where('bill_masters.due_amount','>',0)
        ->whereNotNull('bill_masters.approved_by')
        ->groupBy('bill_masters.customer_id')
        ->orderBy('factories.company_name')
        ->get();
      $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
      $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
      $data['totalDue'] = $old_bill + $bill; 
      return view('report.pending_bill_report', $data);
    }

    ///bill product details show function
    public function pending_bill_details(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $factory_id = $input['orginal_factory_id'];
      $from_date = date_format(date_create($input['from_date']), 'Y-m-d');
      $to_date = date_format(date_create($input['to_date']), 'Y-m-d');
      if('investment' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'Ipt')->pluck('bill_no')->toArray();
        if (isset($input['date'])) {
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->whereBetween('date', [$from_date, $to_date])->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->whereBetween('bill_date', [$from_date, $to_date])->latest()->get();
        }else{
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->latest()->get();
        }
      }else if('regular' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), '!=','Ipt')->pluck('bill_no')->toArray();
        if (isset($input['date'])) {
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->whereBetween('date', [$from_date, $to_date])->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->whereBetween('bill_date', [$from_date, $to_date])->latest()->get();
        }else{
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->latest()->get();
        }
      }else{
        if (isset($input['date'])) {
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->whereBetween('date', [$from_date, $to_date])->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->whereBetween('bill_date', [$from_date, $to_date])->latest()->get();
        }else{
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->orderBy('date')->get();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->latest()->get();
        }
      }             
      $sl = 0;
      $result = '<input type="hidden" name="customer_id" value="'.$factory_id.'" >';
      foreach ($old_bill as $key => $value) {
        $id = "'$value->bill_no'";
        $result .= '<tr>
          <td>'.++$sl.'</td>
          <td onclick="single_bill_dtlsf('.$id.')" >
              <span class="bg-success p-1" >'.$value->bill_no.'</span>
              <span class="d-block" >Date:'.date('F d,Y', strtotime($value->date)).'</span>
          </td>
          <td class="text-right pr-1" >'.number_format($value->grand_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->vat_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->paid_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->vat_deduct,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->bad_debt,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->due_amount,2).'</td>';
          if(Auth::user()->user_type == 'management'){
            $result .= '<td class="text-right pr-1" >
                <input type="hidden" name="bill_no[]" class="bill_no bill_no'.$value->bill_no.'" value="'.$value->bill_no.'" >
                <input type="hidden" name="due_amount[]" class="due_amount due_amount'.$value->bill_no.'" value="'.$value->due_amount.'" >
                <input type="text" name="bad_debt[]" class="bad_debt form-control bad_debt'.$value->bill_no.'" value="0" onkeyup="bad_debtf('.$id.')" >
            </td>';
          }
        $result .= '</tr>';
      }     

      foreach ($bill as $key => $value) {
        $id = "'$value->bill_no'";
        $result .= '<tr>
          <td>'.++$sl.'</td>
          <td onclick="single_bill_dtlsf('.$id.')" >
              <span class="bg-success p-1" >'.$value->bill_no.'</span>
              <span class="d-block" >'.date('F d, Y', strtotime($value->bill_date)).'</span>
          </td>
          <td class="text-right pr-1" >'.number_format($value->grand_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->vat_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->paid_amount,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->vat_deduct,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->bad_debt,2).'</td>
          <td class="text-right pr-1" >'.number_format($value->due_amount,2).'</td>';
          if(Auth::user()->user_type == 'management'){
            $result .= '<td class="text-right pr-1" >
              <input type="hidden" name="bill_no[]" class="bill_no bill_no'.$value->bill_no.'" value="'.$value->bill_no.'" >
              <input type="hidden" name="due_amount[]" class="due_amount due_amount'.$value->bill_no.'" value="'.$value->due_amount.'" >
              <input type="text" name="bad_debt[]" class="bad_debt form-control bad_debt'.$value->bill_no.'" value="0" onkeyup="bad_debtf('.$id.')" >
            </td>';
          }
        $result .= '</tr>';
      }
      return $result;
    }

    //// pending bill search function
    public function pending_bill_search(Request $input)
    {       
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($input['from_date']),'Y-m-d');
      $to_date = date_format(date_create($input['to_date']),'Y-m-d');
      if('investment' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->pluck('bill_no')->toArray();
        if (isset($input['factory_id']) && isset($input['date'])) {
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $totalDue = Bill_master::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->whereIn('bill_no',$bills)->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
        }elseif(isset($input['factory_id'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $totalDue = Bill_master::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
        }elseif(isset($input['date'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $totalDue = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
        }else{
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $totalDue = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
        }  
      }else if('regular' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), '!=','Ipt')->pluck('bill_no')->toArray();
        if (isset($input['factory_id']) && isset($input['date'])) {
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id',$input['factory_id'])->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }elseif(isset($input['factory_id'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id',$input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }elseif(isset($input['date'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }else{
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereIn('bill_masters.bill_no',$bills)
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill; 
        }  
      }else{
        if (isset($input['factory_id']) && isset($input['date'])) {
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }elseif(isset($input['factory_id'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->where('bill_masters.customer_id',$input['factory_id'])
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->where('customer_id',$input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }elseif(isset($input['date'])){
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->whereBetween('bill_masters.bill_date', [$from_date,$to_date])
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereBetween('bill_date', [$from_date,$to_date])->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill;
        }else{
          $dues = DB::connection('mysql')->table('bill_masters')
            ->select( 'bill_masters.company_id','bill_masters.customer_id','factories.company_name', DB::raw("SUM(bill_masters.due_amount) as newPending"), 
            DB::raw("(SELECT SUM(old_bills.due_amount) FROM old_bills WHERE old_bills.customer_id = bill_masters.customer_id) as oldPending"), 
            DB::raw("(SELECT SUM(money_receipts.amount) FROM money_receipts WHERE money_receipts.customer_id = bill_masters.customer_id AND money_receipts.authorized_by IS NULL) AS authorizedPending"))
            ->leftJoin('factories','bill_masters.customer_id','factories.customer_id')
            ->whereIn('bill_masters.bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->where('bill_masters.company_id',$company_id)
            ->where('bill_masters.due_amount','>',0)
            ->whereNotNull('bill_masters.approved_by')
            ->groupBy('bill_masters.customer_id')
            ->orderBy('factories.company_name')
            ->get();
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $totalDue = $old_bill + $bill; 
        }  
      }

      $result = '<div class="col-md-12">
        <h4 class="text-right" >Total Due Amount: '. number_format($totalDue,2) .'</h4>      
      </div>
      <div class="col-md-12">      
        <table class="table table-hover table-striped table-bordered " id="searchBillTable">
          <thead class="text-center bg-primary" >   
            <th class="align-middle">SL#</th>
            <th class="align-middle" >Factory</th>
            <th class="align-middle" >Due Amount</th>                      
            <th class="align-middle" >Authorized <br> Pending</th>                      
            <th class="align-middle" >Action</th>     
          </thead>
          <tbody>';
            foreach($dues as $key=>$data) {
              $id = "'{$data->customer_id}'"; 
              $result .= '<tr>   
                <td>'. ++$key .'</td>  
                <td class="text-capitalize" >
                  '. strtolower($data->company_name) .'
                  <input type="hidden" class="factory_show'. $data->customer_id .' text-capitalize" value="'. strtolower($data->company_name) .'" >
                </td>
                <td class="text-right pr-2" >'. number_format($data->newPending + $data->oldPending,2) .'</td>
                <td class="text-right pr-2" >'. number_format($data->authorizedPending,2) .'</td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('.$id.')" title="Click for bill details" ><i class="fa fa-eye" ></i></button>
                  <i class="fa fa-print btn btn-sm btn-primary" onclick="billPrint('.$id.')" title="Click for bill print" ></i> 
                </td>
              </tr>';            
            } 
          $result .= '</tbody>
        </table>
      </div>';  
      return $result;      
    }
    
    
    // prit old pending bill funciton
    public function print_old_pending_bill()
    {
      $company_id = Auth::user()->company_id;
      $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->groupBy('customer_id')->where('due_amount','>',0)->get();
      $total_due = 0;
      return view('report.old_pending_bill_print', compact('old_bill','total_due'));
    }
    
    
    // prit old pending bill funciton
    public function pending_bill_printall(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($input['from_date']), 'Y-m-d');
      $to_date = date_format(date_create($input['to_date']), 'Y-m-d');
      if('investment' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->pluck('bill_no')->toArray();
        if (isset($input['factory_id']) && isset($input['date'])) {
          $data['due_amount'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
          $data['type'] = 'factory_date';
        }elseif(isset($input['factory_id'])){
          $data['due_amount'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
          $data['type'] = 'factory';
        }elseif(isset($input['date'])){
          $data['due_amount'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $new_ids = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray(); 
          $data['factories'] = Client::whereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['type'] = 'date';
        }else{
          $data['due_amount'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->sum('due_amount');
          $new_ids = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray();        
          $data['factories'] = Client::whereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['type'] = 'all';
        }
      }else if('regular' == $input['investment_type']){
        $bills = Bill_product_serial::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), '!=', 'Ipt')->pluck('bill_no')->toArray();
        if (isset($input['factory_id']) && isset($input['date'])) {
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['old_bills'] = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->oldest()->get();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'factory_date';
        }elseif(isset($input['factory_id'])){
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['old_bills'] = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->oldest()->get();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'factory';
        }elseif(isset($input['date'])){
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $old_ids = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->groupBy('customer_id')->whereBetween('date', [$from_date,$to_date])->select('customer_id')->pluck('customer_id')->toArray();
          $new_ids = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray(); 
          $data['factories'] = Client::whereIn('customer_id', $old_ids)->orWhereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'date';
        }else{
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->sum('due_amount');
          $old_ids = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray();
          $new_ids = Bill_master::where('company_id', $company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray();        
          $data['factories'] = Client::whereIn('customer_id', $old_ids)->orWhereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'all';
        }
      }else{
        $bills = [];
        if (isset($input['factory_id']) && isset($input['date'])) {
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['old_bills'] = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->oldest()->get();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'factory_date';
        }elseif(isset($input['factory_id'])){
          $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
          $data['factory'] = Client::where('customer_id', $input['factory_id'])->select('company_name','customer_id')->first();
          $data['old_bills'] = Old_bill::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->where('due_amount', '>',0)->oldest()->get();
          $data['new_bills'] = Bill_master::where('company_id', $company_id)->where('customer_id', $input['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)
            ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'factory';
        }elseif(isset($input['date'])){
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
          $old_ids = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->groupBy('customer_id')->whereBetween('date', [$from_date,$to_date])->select('customer_id')->pluck('customer_id')->toArray();
          $new_ids = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->whereBetween('bill_date', [$from_date,$to_date])->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray(); 
          $data['factories'] = Client::whereIn('customer_id', $old_ids)->orWhereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'date';
        }else{
          $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->sum('due_amount');
          $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->sum('due_amount');
          $old_ids = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray();
          $new_ids = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->groupBy('customer_id')->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
            ->groupBy('customer_id')->select('customer_id')->pluck('customer_id')->toArray();        
          $data['factories'] = Client::whereIn('customer_id', $old_ids)->orWhereIn('customer_id', $new_ids)->orderBy('company_name')->select('company_name','customer_id')->get();
          $data['due_amount'] = $old_bill + $bill;
          $data['type'] = 'all';
        }
      }
      $data['from_date'] = $from_date;
      $data['to_date'] = $to_date;
      $data['investment_type'] = $input['investment_type'];
      $data['sl'] = 0;
      $data['bills'] = $bills;
      return view('report.pending_bill_print', $data);
    }
    
    
    // pending bill print function
    public function pending_bill_report_print()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['old_bill'] = Old_bill::where('company_id', $company_id)->groupBy('customer_id')->where('due_amount','>',0)->get();
      $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount','>',0)->sum('due_amount'); 
      if (Auth::user()->user_type == 'management') {
        $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
                ->orWhere('bill_type', 'repair_bill')
                ->orWhere('bill_type', 'software_setup_purpose');
           })->where('due_amount','>',0)->sum('due_amount');
        $data['bill'] = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
              ->orWhere('bill_type', 'repair_bill')
              ->orWhere('bill_type', 'software_setup_purpose');
          })->groupBy('customer_id')->get();
      }else{
        $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
                ->orWhere('bill_type', 'repair_bill')
                ->orWhere('bill_type', 'software_setup_purpose');
          })->where('authorization_type','general')->where('due_amount','>',0)->sum('due_amount');
        $data['bill'] = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
              ->orWhere('bill_type', 'repair_bill')
              ->orWhere('bill_type', 'software_setup_purpose');
          })->where('authorization_type', 'general')->groupBy('customer_id')->get();
      }
      $data['total_due'] = $bill + $old_bill;
      return view('report.pending_bill_factory_wise_print', $data);
    }


    // pending single bill details
    public function pending_sing_bill_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $master = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->first();
      $details = Bill_detail::where('company_id', $company_id)->where('bill_no', $bill_no)->get();
      $result = '';
      if ($master) {
        if ($master->bill_type == 'new_bill') {
          $type = 'New Bill';
        }elseif($master->bill_type == 'repair_bill'){
          $type = 'Repair Bill';
        }elseif($master->bill_type == 'warranty_purpose_bill'){
          $type = 'Warranty Purpose Bill';
        }elseif($master->bill_type == 'repair_warranty_purpose_bill'){
          $type = 'Repair Warranty Purpose Bill';
        }elseif($master->bill_type == 'return_purpose_bill'){
          $type = 'Return Purpose Bill';
        }elseif($master->bill_type == 'test_purpose_bill'){
          $type = 'Test Purpose Bill';
        }elseif($master->bill_type == 'warranty_purpose_replacement'){
          $type = 'Warranty Purpose Replacement Bill';
        }elseif($master->bill_type == 'software_setup_purpose'){
          $type = 'Software Setup Purpose Bill';
        }else{
          $type = '';
        }  

        if ($master->vat_type == 'vat_on_total') {
          $vat_type = 'Vat on Total';      
        }else{
          $vat_type = 'Vat on Product';
        } 
        $result .= '<div class="row" >
              <div class="col-md-12 text-right">
                <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $master->bill_no .'" style="font-size: 10px;" >Print</button>
              </div>
              <div class="col-md-8">
                <h5>Bill No: '.$master->bill_no.'</h5>
                <h5>Challan No: '.$master->challan->challan_no.'</h5>
                <h5>Factory: '.$master->factory->company_name.'('.$master->factory->location.')</h5>';
                if ($master->supplier_id) {
                  $result .= '<h5>Supplier: '.$master->supplier->company_name.'</h5>';
                }
              $result .= '</div>
              <div class="col-md-4">
                <h5>Date: '.$master->bill_date.'</h5>
                <h5>Bill Type: '.$type.'</h5>
                <h5>Note: '.$master->note.'</h5>
              </div>
            </div>

              <table class="table table-hover table-striped">
                <thead class="bg-primary text-center">
                  <th>SL#</th>
                  <th>Description</th>
                  <th>Brand</th>
                  <th>Quantity</th>
                  <th>Unit Price</th>
                  <th>Total Amount</th>
                </thead>
                <tbody>';

                foreach ($details as $key => $value) {
                  $key = $key+1;
                  $serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $value->bill_no)->where('product_id', $value->product_id)->get();

                  $result .= '<tr>
                          <td>'.$key.'</td>
                          <td><p class="font-weight-bold">';
                            if ( $value->product->sub_category->category->category_name == 'Inverter') {
                            $result .=  $value->product->sub_category->category->category_name;                          
                            }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                            }else{
                                $result .=  $value->product->sub_category->sub_cat_name;
                            }
                            $result .= '</p><p>';  

                            if( $value->product->name_type == 'Model'){
                                  $result .= 'Model: '. $value->product->product_name;
                            }                          
                            elseif( $value->product->name_type == 'Size'){
                              $result .= 'Size: '. $value->product->product_name;
                            }                          
                            elseif( $value->product->name_type == 'Capacity'){
                              $result .= 'Capacity: '. $value->product->product_name;
                            }
                                
                            else{
                              $result .=  $value->product->product_name;
                            }


                            $result .= '</p>
                              <div  class="font-weight-bold">';
                            $result .= $value->product->description;
                            $result .= '</div>';

                        if(count($serial) > 1){
                          $result .= '<p class="font-weight-bold">Serial:';
                            foreach($serial as $keysl=>$serial_dd){
                              if($serial_dd->product_sl != 'S0'){
                                $result .= $serial_dd->product_sl; 
                                if ($keysl == count($serial)-1) {
                                  $result .= '';
                                }else{
                                  $result .= ', ';
                                }
                              }
                            }
                          $result .= '</p>';
                        }else{
                          foreach($serial as $keysl=>$serial_dd){
                              if($serial_dd->product_sl != 'S0'){
                                $result .=  '<p class="font-weight-bold">Serial:'.$serial_dd->product_sl.'</p>';
                              }
                          }
                        }                         


                    $result .= '</td>
                          <td>'.$value->product->brand->brand_name.'</td>
                          <td>'.$value->qty.' '.$value->product->product_unit.'</td>
                          <td>'.number_format($value->unit_price,2).'</td>
                          <td>'.number_format($value->total_price,2).'</td>
                        </tr>';
                }
                $result .= '
                  <tr>
                    <td colspan="5" class="text-right" >Total Amount:</td>
                    <td>'.number_format($master->total_amount,2).'</td>
                  </tr>

                  <tr>
                    <td colspan="5" class="text-right" >Discount:</td>
                    <td>'.number_format($master->discount,2).'</td>
                  </tr>

                  <tr>
                    <td colspan="5" class="text-right" >'.$vat_type.'('.$master->vat.'%):</td>
                    <td>'.number_format($master->vat_amount,2).'</td>
                  </tr>

                  <tr>
                    <td colspan="5" class="text-right" >Grand Amount:</td>
                    <td>'.number_format($master->grand_amount,2).'</td>
                  </tr>
                </tbody>
              </table>

              <h5>Terms and Condition:</h5>
              <h6>1. Payment Option: '.$master->payment_option.' </h6>
              <h6>2. Delivery Condition: '.$master->delivery_condition.' </h6>';
      }else{
        $bill = Old_bill::where('bill_no', $bill_no)->where('company_id',$company_id)->first();
        $result .= '<table class="table table-hover table-striped">
              <thead  class="bg-primary text-center" >
                <th>SL#</th>
                <th>Bill No</th>
                <th>Date</th>
                <th>Details</th>
                <th>Remark</th>
                <th>Qty</th>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>'.$bill->bill_no.'</td>
                  <td>'.$bill->date.'</td>
                  <td>'.$bill->details.'</td>
                  <td>'.$bill->remark.'</td>
                  <td>'.$bill->qty.'</td>
                </tr>
                <tr class="font-weight-bold" >
                  <td colspan="5" class="text-right"  >Total Amount:</td>
                  <td>'.number_format($bill->grand_amount,2).'</td>
                </tr>
                <tr class="font-weight-bold" >
                  <td colspan="5" class="text-right"  >Paid Amount:</td>
                  <td>'.number_format($bill->paid_amount,2).'</td>
                </tr>

                <tr class="font-weight-bold" >
                  <td colspan="5" class="text-right"  >Due Amount:</td>
                  <td>'.number_format($bill->due_amount,2).'</td>
                </tr>
              </tbody>
            </table>';
      }
      return $result;
    }
    
    
      // pending bill print function
    public function pending_bill_print($factory_id)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->where('customer_id', $factory_id)->first();      
      $data['old_bill'] = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->get(); 
      $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->sum('due_amount'); 
      $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
        $query->where('bill_type', 'new_bill')
              ->orWhere('bill_type', 'repair_bill')
              ->orWhere('bill_type', 'software_setup_purpose');
        })->where('due_amount','>',0)->sum('due_amount');
      $data['bill'] = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
                ->orWhere('bill_type', 'repair_bill')
                ->orWhere('bill_type', 'software_setup_purpose');
          })->get();
     
      $data['total_due'] = $bill + $old_bill;
      return view('report.pening_bill_print', $data);
    }
    // pending bill report function end

    // bad debt store function
    public function bad_debt_store(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $input = $request->all();
      $user_id = Auth::user()->emp_id;
      foreach ($input['bill_no'] as $key => $data) {
        if ($input['bad_debt'][$key]>0) {
          $bad_debt_id = Bad_debt_deduct::where('company_id', $company_id)->max('bad_debt_id')+1;
          $store = array();
          $store['bad_debt_id'] = $bad_debt_id;
          $store['company_id'] = $company_id;
          $store['customer_id'] = $input['customer_id'];
          $store['bill_no'] = $input['bill_no'][$key];
          $store['bad_debt'] = $input['bad_debt'][$key];
          $store['note'] = $input['note'];
          $store['user_id'] = $user_id;
          $store['created_at'] = Carbon::now();
          $result = Bad_debt_deduct::insert($store);
          if ($result) {
            $master = Bill_master::where('customer_id', $input['customer_id'])->where('company_id', $company_id)->where('bill_no', $input['bill_no'][$key])->first();
            if (isset($master)) {
              $data_bm = array();
              $data_bm['due_amount'] = $master->due_amount - $input['bad_debt'][$key];
              $data_bm['bad_debt'] = $master->bad_debt + $input['bad_debt'][$key]; 
              if ($data_bm['due_amount'] > 0) {
                  $data_bm['status'] = 0;
              }else{
                  $data_bm['status'] = 1;
              }
              $data_bm['updated_at'] = Carbon::now(); 
              Bill_master::where('customer_id', $input['customer_id'])->where('company_id', $company_id)->where('bill_no', $input['bill_no'][$key])->update($data_bm);
            }else{
              $master = Old_bill::where('customer_id', $input['customer_id'])->where('company_id', $company_id)->where('bill_no', $input['bill_no'][$key])->first();
              $data_bm = array();
              $data_bm['due_amount'] = $master->due_amount - $input['bad_debt'][$key];
              $data_bm['bad_debt'] = $master->bad_debt + $input['bad_debt'][$key]; 
              if ($data_bm['due_amount'] > 0) {
                  $data_bm['status'] = 0;
              }else{
                  $data_bm['status'] = 1;
              }
              $data_bm['updated_at'] = Carbon::now();              
              Old_bill::where('customer_id', $input['customer_id'])->where('company_id', $company_id)->where('bill_no', $input['bill_no'][$key])->update($data_bm);
            } 
          }
        }
      }
      Toastr::success('Bad Debt save successfully','Success');
      return back();
    }

}

