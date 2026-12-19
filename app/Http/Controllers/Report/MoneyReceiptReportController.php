<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Bill_master;
use App\Model\Old_bill;
use App\Model\Client;
use App\Model\Bank;
use App\Model\Mobile_banking_account;
use App\Model\Money_receipt_distribution_edit;
use App\Model\Money_receipt;
use App\Model\Money_receipt_detail;
use App\Model\Money_receipt_distribution;
use App\Model\Money_receipt_distribution_other;
use App\Model\Money_receipt_bank_payment;
use App\Model\Money_receipt_mobile_payment;
use Carbon\Carbon;
use Auth;
use Toastr;
use Picqer;
use DB;

class MoneyReceiptReportController extends Controller
{
    // number to convert word 
    public function numberToWordConvert($number)
    {
        $my_number = $number;
        if (($number < 0) || ($number > 999999999)){ 
            throw new Exception("Number is out of range");
        }
        $Kt = floor($number / 10000000); /* Koti */
        $number -= $Kt * 10000000;
        $Gn = floor($number / 100000);  /* lakh  */ 
        $number -= $Gn * 100000; 
        $kn = floor($number / 1000);     /* Thousands (kilo) */ 
        $number -= $kn * 1000; 
        $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
        $number -= $Hn * 100; 
        $Dn = floor($number / 10);       /* Tens (deca) */ 
        $n = $number % 10;               /* Ones */ 

        $res = ""; 

        if ($Kt){ 
            $res .= $this->numberToWordConvert($Kt) . " Koti "; 
        } 
        if ($Gn){ 
            $res .= $this->numberToWordConvert($Gn) . " Lacs"; 
        } 

        if ($kn){ 
            $res .= (empty($res) ? "" : " ") . 
            $this->numberToWordConvert($kn) . " Thousand"; 
        } 

        if ($Hn){ 
            $res .= (empty($res) ? "" : " ") . 
            $this->numberToWordConvert($Hn) . " Hundred"; 
        } 

        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
            "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
            "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
            "Nineteen"); 
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
            "Seventy", "Eigthy", "Ninety"); 

        if ($Dn || $n){
            if (!empty($res)) 
            { 
                $res .= " and "; 
            }

            if ($Dn < 2){ 
                $res .= $ones[$Dn * 10 + $n]; 
            }else{ 
                $res .= $tens[$Dn]; 
                if ($n){ 
                    $res .= "-" . $ones[$n]; 
                } 
            } 
        } 

        if (empty($res)){ 
            $res = "zero"; 
        } 

        return $res;
    }


    // money receipt function
    public function money_receipt_report()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['receipt'] = Money_receipt::with('factory')->where('company_id', $company_id)->where('date', date('Y-m'))->latest()->get();
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        return view('report.receipt_report', $data);
    }


    // receipt details function
    public function money_receipt_print($receipt_no)
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['master'] = Money_receipt::with('bank_payment')->where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
        $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
        $data['barcode'] = $generator->getBarcode($receipt_no,$generator::TYPE_CODE_128); 
        $data['amountConvert'] = $this->numberToWordConvert($data['master']->amount);
      
        return view('report.money_receipt_print', $data);
    }



    // public function money_receipt_print($receipt_no, $factory_id)
    // {
        //   $company_id = Auth::user()->company_id;
        //   $data = [];
        //   $data['master'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
        //   $data['details'] = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->get();
        //   $data['bill'] = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
        //       $query->where('bill_type', 'new_bill')
        //       ->orWhere('bill_type', 'repair_bill');
        //     })->where('due_amount','>',0)->get();
        //   $data['old_bill'] = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->get(); 

        //   $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
        //       $query->where('bill_type', 'new_bill')
        //                 ->orWhere('bill_type', 'repair_bill');
        //       })->where('due_amount','>',0)->sum('due_amount');
        //   $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->sum('due_amount'); 
        //   $data['total_due'] = $bill + $old_bill;
        //   $data['convert'] = NumConvert::word($data['master']->amount);
        //   return view('report.receipt_details', $data);
    // }


    public function money_receipt_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $check_bill = Bill_master::where('company_id', $company_id)->where('customer_id', $request->factory_id)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
                  ->orWhere('bill_type', 'repair_bill');
        })->where('due_amount','>',0)->get();
        $check_old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $request->factory_id)->where('due_amount','>',0)->get();
        $author_check = Money_receipt::where('company_id', $company_id)->where('receipt_no', $request->receipt_no)->first();    

        $total = (count($check_bill) + count($check_old_bill));
        if ($author_check->checked_by == '') {
            // if ($author_check->print <= 3) {
            //   if ($total > 1) {
            //     echo 1;
            //   }else{
            //     echo 2;
            //   }
            // }else{
            //   echo 3;
            // }
            return 1;
        }else{
            return 4;
        }
    }


    //print_bill_count
    public function print_receipt_count(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $receipt_no = $request->receipt_no;
        $master = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
        $print = ($master->print + 1);
        $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update(['print'=>$print]);
        echo 1;
    }


    // money receipt details show function
    public function receipt_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $receipt_no = $request->receipt_no;
        $details = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->get();
        $master = DB::connection('mysql')->table('money_receipts')
            ->leftJoin('money_receipt_bank_payments as bankPayment', 'money_receipts.receipt_no','bankPayment.receipt_no')
            ->leftJoin('money_receipt_mobile_payments as mobilePayment', 'money_receipts.receipt_no','mobilePayment.receipt_no')
            ->leftJoin('banks as bankInfo', 'bankPayment.bank','bankInfo.bank_id')
            ->select('money_receipts.*','bankPayment.cheque_no','bankPayment.cheque_date','bankPayment.bank','mobilePayment.transection_id','mobilePayment.sender_mobile','mobilePayment.receiver_mobile','bankInfo.bank_name')
            ->where('money_receipts.company_id', $company_id)->where('money_receipts.receipt_no', $receipt_no)
            ->first();
        $result = '<p class="p-0 m-0 font-weight-bold">Entry Date:'.date('F d, Y', strtotime($master->created_at)).' 
            <span class="d-inline-block float-right text-right" >Receipt NO: '.$master->receipt_no.'</span>
        </p>
        <p class="p-0 m-0 font-weight-bold " >Money Receipt Date:'.date('F d, Y', strtotime($master->receipt_date)).' </p>
        <p class="p-0 m-0 font-weight-bold " >Purpose: '.$master->purpose.'</p>                        
        <table class="table-striped table table-hover" >
            <thead class="text-center bg-primary" >
                <th>SL#</th>
                <th>Date</th>
                <th>Bill</th>
                <th>Payment</th>
                <th>Vat Deduct</th>
                <th>Bad Debt</th>
                <th>Undertable</th>
            </thead>
        <tbody>';
        foreach ($details as $key => $value) {
            $bill = Bill_master::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
            if (!$bill) {
                $bill = Old_bill::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                $bill_date = $bill->date;
            }else{
                $bill_date = $bill->bill_date;
            }
            $result .= '<tr>
                <td>'.++$key.'</td>
                <td>'.date('F d, Y', strtotime($bill_date)).'</td>
                <td> <span onclick="single_bill_dtlsf(id)" class="bg-primary"  id="'.$value->bill_no.'" >'.$value->bill_no.'</span> </td>
                <td class="text-right pr-2 " >'.number_format($value->amount,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->vat_deduct,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->bad_debt,2).'</td>
                <td class="text-right pr-2" >'.number_format($value->undertable,2).'</td>
            </tr>';
        }
        $result .= '</tbody>
            <tfoot class="font-weight-bold text-right" >
                <tr>
                    <td colspan="3" >Total:</td>
                    <td class="pr-2" >'.number_format($master->amount,2).'</td>
                    <td class="pr-2" >'.number_format($master->vat_deduct,2).'</td>
                    <td class="pr-2" >'.number_format($master->bad_debt,2).'</td>
                    <td class="pr-2" >'.number_format($master->total_undertable,2).'</td>
                </tr>
            </tfoot>
        </table>
        <p class="p-0 m-0 font-weight-bold " >Payment Type: '.$master->payment_type.'</p>';
        if ($master->payment_type == 'bank') {
            $result .= '<p class="p-0 m-0 font-weight-bold " >Bank: '.$master->bank_name.'</p>            
            <p class="p-0 m-0 font-weight-bold " >Cheque NO: '.$master->cheque_no.'</p>
            <p class="p-0 m-0 font-weight-bold " >Cheque Date: '.$master->cheque_date.'</p>';
        }
        if ($master->payment_type == 'mobile') {
            $result .= '<p class="p-0 m-0 font-weight-bold " >Transection ID: '.$master->transection_id.'</p>            
            <p class="p-0 m-0 font-weight-bold " >Receiver Mobile: '.$master->receiver_mobile.'</p>
            <p class="p-0 m-0 font-weight-bold " >Sender Mobile: '.$master->sender_mobile.'</p>';
        }
        return $result;
    }


    // money receipt distribution report function
    public function money_receipt_distribution()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['distribution'] = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereMonth('created_at', date('m'))->orderBy('created_at')->get();
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['bank'] = Bank::where('company_id', $company_id)->orderBy('bank_name')->get();
        $data['mobile_bank'] = Mobile_banking_account::where('company_id', $company_id)->groupBy('account_type')->orderBy('account_type')->get();
        return view('report.money_receipt_distribution', $data);
    }


    // distribution details function
    public function distribution_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $distribution_id = $request->distribution_id;
        $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('distribution_id', $distribution_id)->first();
        $other_details = Money_receipt_distribution_other::where('company_id', $company_id)->where('distribution_id', $distribution_id)->get();

        $result = '';
        $result .= '<div class="col-md-12 p-0">
            <h5>Receipt No: '. $distribution->receipt_no .'</h5>
            <h5>Received Date: '. date('F d, Y', strtotime($distribution->money_receipt->receipt_date)) .'</h5>
            <h5>Factory: '.$distribution->money_receipt->factory->company_name.' ('.$distribution->money_receipt->factory->location.')</h5>
        </div>
        <table class="table table-striped table-hover" style="background: #80808042;">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="align-middle text-center">SL#</th>
                    <th class="align-middle">Distribution Type</th>
                    <th class="align-middle">Distribution Account</th>
                    <th class="align-middle text-center">Distribution Amount</th>
                </tr>
            </thead>
            <tbody>';
            if ($distribution->cash_amount>0) {
                $result .= '<tr>
                    <td class="align-middle text-center">1</td>
                    <td class="align-middle">Cash</td>
                    <td class="align-middle">-----</td>
                    <td class="align-middle text-right pr-3">'.number_format($distribution->cash_amount, 2).'</td>
                </tr>';
                $key = 1;
            }else{
                $key = 0;
            }

            foreach ($other_details as $k => $other) {
                $result .= '<tr>
                    <td class="align-middle text-center">'.++$key.'</td>
                    <td class="align-middle">'.$other->distribution_type.'</td>';
                    if ($other->distribution_type == 'bank') {
                        $result .= '<td class="align-middle">'.$other->bank->bank_name.'; '.$other->bank->account_name.' <br> '.$other->bank->account_no.' </td>';
                    }else{
                        $result .= '<td class="align-middle">'.$other->mobile->account_name.' <br> '.$other->mobile->account_no.' </td>';
                    }                
                    $result .= '<td class="align-middle text-right pr-3" >'.number_format($other->amount, 2).'</td>
                </tr>';
            }
                $result .= '<tr>
                    <td class="align-middle text-right" colspan="3" >Total:</td>
                    <td class="align-middle text-right pr-3" >'.number_format($distribution->cash_amount+$distribution->other_amount, 2).'</td>
                </tr>';
            $result .= '</tbody>
        </table>';

        return $result;
    }


    // money receipt distribution pdf report function
    public function money_distribution_pdf_report(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $customer_id = $request->customer_id;
        $distribution_type = $request->distribution_type;
        $bank_id = $request->bank_id;
        $account_type = $request->account_type;
        $cheque_transection_no = $request->cheque_transection_no;

        // $data['from_date'] = date_format(date_create($from_date),"Y-m-d");
        // $data['to_date'] = date_format(date_create($to_date),"Y-m-d");

        // $data['distribution'] = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->get();

        $result = '';
        if (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
            
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select("receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select("receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id'])) {
            $data['receipt_no'] = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($data['receipt_no']) {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->whereIn('receipt_no', $data['receipt_no'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select("receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select("receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select("receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select("receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                if ($distribution_type == 'cash') {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'cash')->where('receipt_no', $payment_no->receipt_no)->first();
                }elseif($distribution_type == 'bank'){
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash','nagad', 'rocket'])->where('receipt_no', $payment_no->receipt_no)->first();
                }
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                        "receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                        "receipt_no",
                        DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                        DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                        )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id'])) {
            $data['receipt_no'] = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($data['receipt_no']) {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->whereIn('receipt_no', $data['receipt_no'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            } 
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['customer_id'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['from_date']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->whereIn('payment_type', ['bkash','nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['from_date']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash','nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['customer_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($data['money_receipt']) {
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
                }else{
                    $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['bank_id'])) {
            $data['receipt_no'] = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['distribution_type']) && isset($input['cheque_transection_no'])) {
            if ($distribution_type == 'bank') {
                $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
                if ($payment_no) {
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
                }
            }elseif ($distribution_type == 'mobile_bank') {
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
                if ($payment_no) {
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
                }
            }else{
                $data['money_receipt'] = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
            }

            if ($data['money_receipt']) {
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['money_receipt']->receipt_no)->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['account_type'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['from_date'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->select('receipt_no')->pluck('receipt_no')->toArray();

            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->select(
                    "receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['customer_id'])) {
            $data['receipt_no'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->select('receipt_no')->pluck('receipt_no')->toArray();

            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->select("receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $data['receipt_no'] = Money_receipt::groupBy('date')->where('company_id', $company_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $data['receipt_no'] = Money_receipt::groupBy('date')->where('company_id', $company_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $data['receipt_no'] = Money_receipt::groupBy('date')->where('company_id', $company_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereIn('receipt_no', $data['receipt_no'])->select("receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }elseif (isset($input['cheque_transection_no'])) {
            $data['payment_no'] = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($data['payment_no']) {
                // code...
            }else{
                $data['payment_no'] = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($data['payment_no']) {
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $data['payment_no']->receipt_no)->select("receipt_no",
                    DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                    DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                    )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
            }else{
                $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }else{
            $data['receipt_month'] = Money_receipt::where('company_id', $company_id)->select("receipt_no",
                DB::raw("(DATE_FORMAT(receipt_date, '%d-%m-%Y')) as month_year"),
                DB::raw("(DATE_FORMAT(receipt_date, '%m')) as month"),
                DB::raw("(DATE_FORMAT(receipt_date, '%Y')) as year")
                )->orderBy('receipt_date')->groupBy(DB::raw("DATE_FORMAT(receipt_date, '%m-%Y')"))->get();
        }

        return view('report.money_distribution_pdf_report', $data);
    }



    // distribution search function
    public function money_distribution_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        // $user_id = Auth::user()->emp_id;
        $input = $request->all();
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $customer_id = $request->customer_id;
        $distribution_type = $request->distribution_type;
        $bank_id = $request->bank_id;
        $account_type = $request->account_type;
        $cheque_transection_no = $request->cheque_transection_no;

        $result = '';
        if (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id'])) {
            $receipt_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->whereIn('receipt_no', $receipt_no)->select('receipt_no')->pluck('receipt_no')->toArray();
                if ($receipt_no) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                if ($distribution_type == 'cash') {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'cash')->where('receipt_no', $payment_no->receipt_no)->first();
                }elseif($distribution_type == 'bank'){
                    $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash','nagad', 'rocket'])->where('receipt_no', $payment_no->receipt_no)->first();
                }
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['distribution_type']) && isset($input['bank_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['account_type']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', $account_type)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
            
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['account_type'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type']) && isset($input['bank_id'])) {
            $receipt_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->whereIn('receipt_no', $receipt_no)->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
        }elseif (isset($input['from_date']) && isset($input['customer_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            } 
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['customer_id'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('customer_id', $customer_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->whereIn('payment_type', ['bkash','nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->whereIn('payment_type', ['bkash','nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id']) && isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->where('receipt_no', $payment_no->receipt_no)->first();
                if ($money_receipt) {
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
                }else{
                    $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
                }
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['bank_id'])) {
            $receipt_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('bank', $bank_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['cheque_transection_no'])) {
            if ($distribution_type == 'bank') {
                $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
                if ($payment_no) {
                    $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
                }
            }elseif ($distribution_type == 'mobile_bank') {
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
                if ($payment_no) {
                    $money_receipt = Money_receipt::where('company_id', $company_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->where('receipt_no', $payment_no->receipt_no)->first();
                }else{
                    $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
                }
            }else{
                $money_receipt = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->whereNull('receipt_no')->first();
            }

            if ($money_receipt) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type']) && isset($input['account_type'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->where('payment_type', $account_type)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['from_date'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->whereBetween('receipt_date', [$from_date, $to_date])->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['customer_id'])) {
            $receipt_no = Money_receipt::where('company_id', $company_id)->where('customer_id', $customer_id)->select('receipt_no')->pluck('receipt_no')->toArray();
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['distribution_type'])) {
            if ($distribution_type == 'cash') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('payment_type', 'cash')->select('receipt_no')->pluck('receipt_no')->toArray();
            }elseif ($distribution_type == 'bank') {
                $receipt_no = Money_receipt::where('company_id', $company_id)->where('payment_type', 'bank')->select('receipt_no')->pluck('receipt_no')->toArray();
            }else{
                $receipt_no = Money_receipt::where('company_id', $company_id)->whereIn('payment_type', ['bkash', 'nagad', 'rocket'])->select('receipt_no')->pluck('receipt_no')->toArray();
            }
            if ($receipt_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }elseif (isset($input['cheque_transection_no'])) {
            $payment_no = Money_receipt_bank_payment::where('company_id', $company_id)->where('cheque_no', $cheque_transection_no)->first();
            if ($payment_no) {
                // code...
            }else{
                $payment_no = Money_receipt_mobile_payment::where('company_id', $company_id)->where('transection_id', $cheque_transection_no)->first();
            }
            if ($payment_no) {
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('receipt_no', $payment_no->receipt_no)->orderBy('distribution_id')->get();
            }else{
                $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereNull('receipt_no')->get();
            }
        }else{
            $distribution = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->whereMonth('created_at', date('m'))->orderBy('created_at')->get();
        }

        if (count($distribution) > 0) {
            foreach($distribution as $key=>$data){
                $result .= '<tr>              
                    <td>'. ++$key .'</td>
                    <td>'. $data->receipt_no .'</td>
                    <td>'. date('M d, Y', strtotime($data->money_receipt->receipt_date)) .'</td>
                    <td>'. $data->money_receipt->factory->company_name .'</td>
                    <td>'. $data->money_receipt->purpose .'</td>
                    <td class="test-right" >'. number_format($data->cash_amount,2) .'</td>
                    <td class="test-right" >'. number_format($data->other_amount,2) .'</td>              
                    <td class="test-right" >'. number_format($data->cash_amount+$data->other_amount,2) .'</td>
                    <td>
                        <i class="fa fa-eye btn btn-sm btn-primary" onclick="distribution_detailsf('. $data->distribution_id .')" title="Distribution details" ></i>                     
                        <i class="fa fa-edit btn btn-sm btn-primary" onclick="distribution_editf('. $data->distribution_id .')" title="Edit distribution" ></i>                     
                    </td>
                </tr>';
            }
        }else{
            $result .= '<tr>
              <th colspan="9" class="text-center">This month data not Found!!!</th>
            </tr>';
        }

        return $result;
    }


    // money receipt lock function
    public function money_receipt_lock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_type = Auth::user()->user_type;
      if ($user_type == 'management') {
        $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $request->receipt_no)->update(['edit_status'=>'locked', 'updated_at'=>Carbon::now()]);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
      }else{
        echo 0;
      }
    }


    // money receipt unlock function
    public function money_receipt_unlock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_type = Auth::user()->user_type;
      if ($user_type == 'management') {
        $result = Money_receipt::where('company_id', $company_id)->where('bill_status','null')->where('receipt_no', $request->receipt_no)->update(['edit_status'=>'open', 'updated_at'=>Carbon::now()]);
        if ($result) {
          return 1;
        }else{
            $status = Money_receipt::where('company_id', $company_id)->where('receipt_no', $request->receipt_no)->first();
            if($status->authorized_by){
                $details = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no',$request->receipt_no)->get();
                foreach ($details as $key => $value) {
                    $master = Bill_master::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                    if (isset($master)) {
                        $data_bm = array();
                        $data_bm['due_amount'] = ($master->due_amount + ($value->amount + $value->bad_debt + $value->vat_deduct + $value->ait_deduct));
                        $data_bm['vat_deduct'] = $master->vat_deduct - $value->vat_deduct;
                        $data_bm['ait_deduct'] = $master->ait_deduct - $value->ait_deduct;
                        $data_bm['bad_debt'] = $master->bad_debt - $value->bad_debt;                           
                        $data_bm['paid_amount'] = ($master->paid_amount - $value->amount);
                        if ($data_bm['due_amount'] > 0) {
                            $data_bm['status'] = 0;
                        }else{
                            $data_bm['status'] = 1;
                        }
                        $data_bm['updated_at'] = Carbon::now(); 
                        Bill_master::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->update($data_bm);
                    
                    }else{
                        $master = Old_bill::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();    
                        $data_bm = array();
                        $data_bm['due_amount'] = ($master->due_amount + ($value->amount + $value->bad_debt + $value->vat_deduct + $value->ait_deduct));
                        $data_bm['vat_deduct'] = $master->vat_deduct - $value->vat_deduct;
                        $data_bm['ait_deduct'] = $master->ait_deduct - $value->ait_deduct;
                        $data_bm['bad_debt'] = $master->bad_debt - $value->bad_debt; 
                        $data_bm['paid_amount'] = $master->paid_amount - $value->amount;
                        if ($data_bm['due_amount'] > 0) {
                            $data_bm['status'] = 0;
                        }else{
                            $data_bm['status'] = 1;
                        }
                        $data_bm['updated_at'] = Carbon::now();              
                        Old_bill::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->update($data_bm);
                    } 
                }
                Money_receipt::where('company_id', $company_id)->where('receipt_no', $request->receipt_no)->update(['edit_status'=>'open', 'authorized_by' => NULL, 'checked_by' => NULL, 'updated_at'=>Carbon::now()]);
            }else{
                Money_receipt::where('company_id', $company_id)->where('receipt_no', $request->receipt_no)->update(['edit_status'=>'open', 'authorized_by' => NULL, 'checked_by' => NULL, 'updated_at'=>Carbon::now()]);
            }
            return 1;
        }
      }else{
        return 0;
      }
    }


    // money receipt distribution edit function
    public function money_receipt_distribution_edit($id)
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['distribution'] = Money_receipt_distribution::with('money_receipt')->where('company_id', $company_id)->where('distribution_id', $id)->first();
        $data['other_details'] = Money_receipt_distribution_other::where('company_id', $company_id)->where('distribution_id', $id)->get();
        return view('money_receipt.money_receipt_distribution_edit', $data);
    }


    // money receipt distribution updte function
    public function money_receipt_distribution_update(Request $request,$receipt_no)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $created_at = Carbon::now()->toDateTimeString();
        $distribution_id = $data['distribution_id'];
        $distribution = Money_receipt_distribution::where('company_id', $company_id)->where('distribution_id', $distribution_id)->where('receipt_no', $receipt_no)->first();
        $data_edm = array();
        $data_edm['distribution_id'] = $distribution->distribution_id;
        $data_edm['receipt_no'] = $distribution->receipt_no;
        $data_edm['company_id'] = $distribution->company_id;
        $data_edm['note'] = $distribution->note;
        $data_edm['bank_id'] = $distribution->bank_id;
        $data_edm['cash_amount'] = $distribution->cash_amount;
        $data_edm['bank_amount'] = $distribution->bank_amount;
        $data_edm['user_id'] = $distribution->user_id;
        $data_edm['edit_user'] = $user_id;
        $data_edm['created_at'] = $created_at;
        $result_e = Money_receipt_distribution_edit::insert($data_edm);

        $data_dm = array();
        $data_dm['note'] = $data['note'];
        $data_dm['bank_id'] = $data['bank_id'];
        $data_dm['cash_amount'] = $data['cash'];
        $data_dm['bank_amount'] = $data['bank'];
        $data_dm['user_id'] = $user_id;
        $data_dm['updated_at'] = $created_at;
        $result = Money_receipt_distribution::where('company_id', $company_id)->where('distribution_id', $distribution_id)->where('receipt_no', $receipt_no)->update($data_dm);
        if ($result) {
          Toastr::success('Money receipt distribution updated successfully','Success');
          return redirect()->route('report.money-receipt-distribution');
        }else{
          Toastr::waring('Money receipt distribution updated fail','Fail');
          return back();
        }
    }


    // money receipt search function
    public function money_receipt_search(Request $request)
    {
        $company_id = Auth::user()->company_id;          
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        if (isset($request->date) && isset($request->factory_id) && isset($request->payment_type)) {          
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('customer_id', $request->factory_id)->where('payment_type', $request->payment_type)->whereBetween('receipt_date', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->date) && isset($request->factory_id)) { 
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('customer_id', $request->factory_id)->whereBetween('receipt_date', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->date) && isset($request->payment_type)) { 
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->whereBetween('receipt_date', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->factory_id) && isset($request->payment_type)) { 
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('customer_id', $request->factory_id)->where('payment_type', $request->payment_type)->latest()->get();
        }else if(isset($request->date)){          
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->factory_id)){          
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('customer_id', $request->factory_id)->latest()->get();
        }else if(isset($request->payment_type)){          
          $master = Money_receipt::with('factory')->where('company_id',$company_id)->where('payment_type', $request->payment_type)->latest()->get();
        }else{
            $master = Money_receipt::with('factory')->where('company_id', $company_id)->where('date', date('Y-m'))->latest()->get();
        }
        $result = '<table class="table table-hover table-bordered" id="resultTable">
            <thead class="bg-primary">
                <th>SL#</th>
                <th>Receipt No</th>
                <th>Receipt Date</th>
                <th>Factory</th>
                <th>Payment</th>
                <th>Purpose</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>    
            </thead>
            <tbody>';
            foreach($master as $key=>$data){
                $id = "'$data->receipt_no'";
                $result .= '<tr>              
                    <td>'. ++$key .'</td>
                    <td>'. $data->receipt_no .'</td>
                    <td>'. date('F d, Y', strtotime($data->receipt_date)) .'</td>
                    <td>
                        '. $data->factory->company_name .'
                        <input type="hidden" value="'. $data->customer_id .'" class="factory'. $data->receipt_no .'" >
                    </td>
                    <td class="text-capitalize" >'. $data->payment_type .'</td>
                    <td class="" >'. $data->purpose .'</td>
                    <td class="test-right" >'. number_format($data->amount,2) .'</td>
                    <td>';
                        if($data->checked_by == NULL && $data->authorized_by == NULL){
                          $result .= '<span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>  ';                
                        }elseif($data->checked_by != NULL && $data->authorized_by == NULL){
                          $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Checked</span>';
                        }else{
                          $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>';
                        }                        

                        if($data->status == 'pending'){
                          $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Generate</span>';
                        }else{
                          $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Received</span>';
                        }
                        if($data->edit_status == 'open'){
                          $result .= '<span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>';
                        }else{
                          $result .= '<span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>';
                        }                        
                    $result .= '</td>
                    <td>
                        <i class="fa fa-print btn btn-sm btn-primary mb-1" onclick="receipt_printf('.$id.')"  ></i>                        
                        <i class="fa fa-eye btn btn-sm btn-primary mb-1" onclick="detailsf('.$id.')" ></i>';
                        if(Auth::user()->user_type == 'management'){
                          if($data->edit_status == 'open'){
                            $result .= '<i class="fa fa-lock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  title="Click for lock money receipt" onclick="lockf('.$id.')" ></i>';
                          }else{
                            $result .= '<i class="fa fa-unlock btn btn-sm btn-primary mb-1 " data-toggle="tooltip" data-placement="top"   title="Click for unlock money receipt" onclick="unlockf('.$id.')" ></i>';
                          }
                        }
                    $result .= '</td>
                </tr>';
            }
            $result .= '</tbody>
        </table>';
        return $result;
    }


    // vvat bad deduct report print function
    public function vat_bad_deduct_print()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $data['bad_vats'] = Bill_master::with('vat_deduct_bills')->where('company_id', $company_id)->where('vat_deduct','>',0)->orWhere('bad_debt','>',0)->groupBy('customer_id')->get();
        return view('report.bad_debt_vat_deduct_report_print', $data);
    }
    

}
