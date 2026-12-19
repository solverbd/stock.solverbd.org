<?php

namespace App\Http\Controllers\Money_receipt;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Old_bill;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Force_vat_bad_debt_deduct;
use App\Model\Money_receipt_detail_view;
use App\Model\Money_receipt_detail;
use App\Model\Client;

use Auth;
use Toastr;
use Carbon\Carbon;
class BadDebtController extends Controller
{    

        // index function
    public function index()
    {
       $company_id = Auth::user()->company_id;
       $data = [];

       $data['old_bill'] = Old_bill::with('factory')->where('company_id', $company_id)->where('due_amount', '>',0)->where('paid_amount', '>', 0)->groupBy('customer_id')->get();

       $data['bill'] = Bill_master::with('factory')->where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('paid_amount', '>', 0)->groupBy('customer_id')->get();
                
       $old_due = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->where('paid_amount', '>', 0)->sum('due_amount');
       $due = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('paid_amount', '>', 0)->sum('due_amount');
       
       $data['total_due'] = $old_due + $due;
       $data['sl'] = 0;
       $data['company_id'] = $company_id;
       $data['client'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
       return view('money_receipt.bad_debt', $data);
    }



        // bill received and rest of due bill details function
        ///bill product details show function
    public function received_bill_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $factory_id = $request->factory_id;

        $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('paid_amount', '>', 0)->orderBy('date')->get();

        $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
          ->orWhere('bill_type', 'repair_bill')
          ->orWhere('bill_type', 'software_setup_purpose');
        })->where('paid_amount', '>', 0)->latest()->get();
        $result = '';
        $sl = 0;
        foreach ($old_bill as $key => $value) { 
            $receipts = Money_receipt_detail::where('company_id', $company_id)->where('bill_no', $value->bill_no)->where('customer_id', $value->customer_id)->get();           
            $result .= '<tr>
                <td>'.++$sl.'</td>
                <td onclick="single_bill_dtlsf(id)" id="'.$value->bill_no.'" >
                    <span class="bg-success p-1" >'.$value->bill_no.'</span>
                    <span class="d-block" >Date:'.date('d-m-Y', strtotime($value->date)).'</span>
                </td>
                <td class="text-right pr-2" >'.number_format($value->grand_amount,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->paid_amount,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->due_amount,2).'</td>
                <td class="text-right pr-2" >';
                foreach ($receipts as $key => $receipt) {
                    $result .= '<span class="bg-success m-1 p-1" >'.$receipt->receipt_no.'</span>';
                }
                $result .='</td>
            </tr>';
        }

        foreach ($bill as $key => $value) {
            $receipts = Money_receipt_detail::where('company_id', $company_id)->where('bill_no', $value->bill_no)->where('customer_id', $value->customer_id)->get();
            $result .= '<tr>
                <td>'.++$sl.'</td>
                <td onclick="single_bill_dtlsf(id)" id="'.$value->bill_no.'" >
                    <span class="bg-success p-1" >'.$value->bill_no.'</span>
                    <span class="d-block" >Date:'.date('d-m-Y', strtotime($value->bill_date)).'</span>
                </td>
                <td class="text-right pr-2" >'.number_format($value->grand_amount,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->paid_amount,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->due_amount,2).'</td>
                <td class="text-right pr-2" >';
                foreach ($receipts as $key => $receipt) {
                    $result .= '<span class="bg-success m-1 p-1" >'.$receipt->receipt_no.'</span>';
                }
                $result .='</td>
            </tr>';
        }

        return $result;
    }



}
