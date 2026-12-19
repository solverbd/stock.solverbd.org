<?php

namespace App\Http\Controllers;

use App\Model\Employee;
use App\Model\Investment;
use App\Model\Bill_master;
use Illuminate\Http\Request;
use App\Model\Investment_detail;
use App\Model\Investment_profit_distribution;
use App\Model\Investor_profit;
use App\Model\Investor_profit_payment;
use App\Model\Investor_profit_payment_detail;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;

class InvestmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function index()
    {
        $data['employees'] = Employee::where(['company_id'=>auth()->user()->company_id,'status'=>1])->orderBy('first_name')->orderBy('last_name')->select('emp_id','first_name','last_name')->get();
        $data['investments'] = Investment::with('employee')->get();
        return view('investment.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['employees'] = Employee::where(['company_id'=>auth()->user()->company_id,'status'=>1])->orderBy('first_name')->orderBy('last_name')->select('emp_id','first_name','last_name')->get();
        return view('investment.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $company_id = auth()->user()->company_id;
        $emp_id = auth()->user()->emp_id;
        // investment table data insert
        $input = $request->all();
        $input['company_id'] = $company_id;
        $input['edit_status'] = 'locked';
        $input['user_id'] = $emp_id;
        $status = Investment_detail::create($input);
        if($status){
            // investment detail table data insert
            $investment = Investment::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id])->first();
            if($investment){
                $data = array();
                if('investment' == $request->type){                
                    $data['total_investment'] = $investment->total_investment + $request->amount;
                    $data['current_investment'] = $investment->current_investment + $request->amount; 
                }elseif('loan' == $request->type){                
                    $data['total_loan'] = $investment->total_loan + $request->amount;
                    $data['current_loan'] = $investment->current_loan + $request->amount; 
                }else{
                    $data['withdraw'] = $investment->withdraw + $request->amount;
                    $data['current_investment'] = $investment->current_investment - $request->amount;
                }
                Investment::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id])->update($data);
            }else{
                $invest = new Investment();
                $invest->company_id = $company_id;
                $invest->emp_id = $request->emp_id;
                if('loan' == $request->type){
                    $invest->total_loan = $request->amount;
                    $invest->current_loan = $request->amount;
                }else{
                    $invest->total_investment = $request->amount;
                    $invest->current_investment = $request->amount;
                }                
                $invest->save();
            }
            Toastr::success('Investment/Withdraw/Loan save success','Success');
            return back();  
        }
        Toastr::warning('Investment/Withdraw/Loan submit fail','Fail!');
        return back();        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $query = Investment_detail::with('employee')->where('company_id',auth()->user()->company_id);
        if($id == 'all'){
            $data['investments'] = $query->latest()->get();
        }else{
            $data['investments'] = $query->where('emp_id',$id)->latest()->get();
        }
        $data['employees'] = Employee::where(['company_id'=>auth()->user()->company_id,'status'=>1])
            ->orderBy('first_name')->orderBy('last_name')->select('emp_id','first_name','last_name')->get();
        return view('investment.show',$data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['investment'] = Investment_detail::with('employee','investment')
            ->where(['company_id' => auth()->user()->company_id, 'id'=>$id])->first();
        return view('investment.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $company_id = auth()->user()->company_id;
        $emp_id = auth()->user()->emp_id;
        // investment table data insert
        $detail = Investment_detail::find($id);
        $oldType = $detail->type;
        $oldAmount = $detail->amount;
        $detail->edit_status = 'locked';
        $detail->type = $request->type;
        $detail->amount = $request->amount;
        $detail->date = $request->date;
        $status = $detail->update();
        if($status){
            // investment detail table data insert
            if($oldType != $request->type || $oldAmount != $request->amount){
                $investment = Investment::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id])->first();            
                // rollback old data
                $data = array();
                if('investment' == $oldType){                
                    $data['total_investment'] = $investment->total_investment - $oldAmount;
                    $data['current_investment'] = $investment->current_investment - $oldAmount; 
                }elseif('loan' == $oldType){                
                    $data['total_loan'] = $investment->total_loan - $oldAmount;
                    $data['current_loan'] = $investment->current_loan - $oldAmount; 
                }else{
                    $data['withdraw'] = $investment->withdraw - $oldAmount;
                    $data['current_investment'] = $investment->current_investment + $oldAmount;
                }
                Investment::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id])->update($data);
                $investment = $investment->refresh(); 

                // update new data
                $update = array();
                if('investment' == $request->type){                
                    $update['total_investment'] = $investment->total_investment + $request->amount;
                    $update['current_investment'] = $investment->current_investment + $request->amount; 
                }elseif('loan' == $request->type){                
                    $update['total_loan'] = $investment->total_loan + $request->amount;
                    $update['current_loan'] = $investment->current_loan + $request->amount; 
                }else{
                    $update['withdraw'] = $investment->withdraw + $request->amount;
                    $update['current_investment'] = $investment->current_investment - $request->amount;
                }
                Investment::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id])->update($update);
            }
            Toastr::success('Investment/Withdraw/Loan update success','Success');
            return redirect()->route('investment.index');  
        }
        Toastr::warning('Investment/Withdraw/Loan update fail','Fail!');
        return redirect()->route('investment.index'); 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $invest = Investment_detail::find($id);
        $emp_id = $invest->emp_id;
        $oldType = $invest->type;
        $oldAmount = $invest->amount;
        if('open' == $invest->edit_status){
            $invest->deleted_by = auth()->user()->emp_id;
            $invest->deleted_at = now();
            $invest->update();
            $status = $invest->delete();
            if($status){
                $investment = Investment::where(['company_id'=>auth()->user()->company_id,'emp_id'=>$emp_id])->first();            
                $data = array();
                if('investment' == $oldType){                
                    $data['total_investment'] = $investment->total_investment - $oldAmount;
                    $data['current_investment'] = $investment->current_investment - $oldAmount; 
                }elseif('loan' == $oldType){                
                    $data['total_loan'] = $investment->total_loan - $oldAmount;
                    $data['current_loan'] = $investment->current_loan - $oldAmount; 
                }else{
                    $data['withdraw'] = $investment->withdraw - $oldAmount;
                    $data['current_investment'] = $investment->current_investment + $oldAmount;
                }
                Investment::where(['company_id'=>auth()->user()->company_id,'emp_id'=>$emp_id])->update($data);
                Toastr::success('Investment/Withdraw/Loan delete success','Success');
                return back();  
            }
            Toastr::warning('Investment/Withdraw/Loan delete fail','Fail!');
            return back(); 
        }
        Toastr::warning('Investment/Withdraw/Loan delete fail','Fail!');
        return back(); 
    }

    // investment information
    public function investmentInfo($emp_id)
    {
        $investment = Investment::where(['company_id'=>auth()->user()->company_id,'emp_id'=>$emp_id])->first();
        return $investment;
    }

    // lock function
    public function lock($id){
        $status = Investment_detail::where(['company_id' => auth()->user()->company_id, 'id'=>$id])->update(['edit_status'=>'locked']);
        if($status){
            Toastr::success('Investment/Withdraw/Loan successfully locked','Locked');
        }else{
            Toastr::fail('Investment/Withdraw/Loan locked fail','Fail');
        }
        return back();
    }

    // unlock function
    public function unlock($id){
        $status = Investment_detail::where(['company_id' => auth()->user()->company_id, 'id'=>$id])->update(['edit_status'=>'open']);
        if($status){
            Toastr::success('Investment/Withdraw/Loan successfully unlocked','Unlocked');
        }else{
            Toastr::fail('Investment/Withdraw/Loan unlocked fail','Fail');
        }
        return back();
    }

    // certificate filter function
    public function filter($emp_id=null){        
        $query = Investment_detail::with('employee')->where(['company_id'=>auth()->user()->company_id]);
        if(isset($emp_id)){
            $query->where('emp_id',$emp_id);
        }
        $investments = $query->latest()->get();
        return response()->json($investments);
    }

    // profit calculation function
    public function profitDistribution()
    {
        $company_id = auth()->user()->company_id;
        $data['employees'] = Employee::where(['company_id'=>$company_id,'status'=>1])
            ->orderBy('first_name')->orderBy('last_name')->select('emp_id','first_name','last_name')->get();
        $data['bills'] = Bill_master::with('latestPayment','factory')->where(['company_id'=>$company_id,'due_amount'=>0,'investment'=>1])->get();
       return view('investment.profit_distribution',$data);
    }

    // profit distribution store function
    public function profitDistributionStore(Request $request)
    {
        $company_id = auth()->user()->company_id;
        $emp_id = auth()->user()->emp_id;
        DB::beginTransaction();
        try {        
            // distribution data insert 
            $distribution = array();
            foreach ($request['bill_no'] as $key => $value) {
                $distribution[] = [
                    'company_id' => $company_id,
                    'bill_no' => $request['bill_no'][$key],
                    'profit' => $request['total_profit'][$key],
                    'company_profit_percentage' => $request['company_profit_percentage'][$key],
                    'investor_profit_percentage' => (100 - $request['company_profit_percentage'][$key]),
                    'company_profit' => $request['company_profit'][$key],
                    'investor_profit' => $request['investor_profit'][$key],
                    'user_id' => $emp_id,
                    'created_at' => now(),
                ];
                Bill_master::where(['company_id'=>$company_id, 'bill_no'=>$request['bill_no'][$key]])->update(['investment'=>2]);
            }
            Investment_profit_distribution::insert($distribution);

            // investor data insert
            $investor = array();
            foreach ($request['emp_id'] as $keyi => $value) {
                $investor[] = [
                    'company_id' => $company_id, 
                    'emp_id' => $request['emp_id'][$keyi], 
                    'bill_no' => $request['investor_bill'][$keyi], 
                    'investment_amount' => $request['investment_amount'][$keyi], 
                    'profit' => $request['profit'][$keyi], 
                    'paid' => 0, 
                    'due' => $request['profit'][$keyi], 
                    'user_id' => $emp_id,
                    'created_at' => now(), 
                ];
            }
            Investor_profit::insert($investor);

            DB::commit();
            Toastr::success('Distribution has been successfully saved','Success');
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::warning('Something went wrong! Try Again.','Fail');
            return back();
        }
    }

    // profit report function
    public function profitReport()
    {
        $company_id = auth()->user()->company_id;
        $data['investors'] = Investment::with('employee')         
        ->select('investments.*', 
          DB::raw("(SELECT SUM(master.paid) FROM investor_profits AS master
            WHERE investments.emp_id = master.emp_id) as totalPaid"),
          DB::raw("(SELECT SUM(masterd.due) FROM investor_profits AS masterd
            WHERE investments.emp_id = masterd.emp_id) AS totalDue"),          
          DB::raw("(SELECT SUM(masterp.profit) FROM investor_profits AS masterp
            WHERE investments.emp_id = masterp.emp_id) AS totalProfit")      
        )  
        ->where('investments.company_id',$company_id)   
        ->get();
        return view('investment.profit_report',$data);
    }

    // profit detail function
    public function profitDetail($emp_id)
    {
        $company_id = auth()->user()->company_id;
        $data['investment'] = Investment::with('employee')         
        ->select('investments.*', 
          DB::raw("(SELECT SUM(master.paid) FROM investor_profits AS master
            WHERE investments.emp_id = master.emp_id) as totalPaid"),
          DB::raw("(SELECT SUM(masterd.due) FROM investor_profits AS masterd
            WHERE investments.emp_id = masterd.emp_id) AS totalDue"),          
          DB::raw("(SELECT SUM(masterp.profit) FROM investor_profits AS masterp
            WHERE investments.emp_id = masterp.emp_id) AS totalProfit")      
        )  
        ->where(['investments.company_id'=>$company_id,'investments.emp_id'=>$emp_id])->first();
        $data['profits'] = Investor_profit::with('distribution')->where(['company_id'=>$company_id, 'emp_id'=>$emp_id])->latest()->paginate(100);
        return view('investment.profit_details',$data);
    }

    // profit payment form view function
    public function profitPayment()
    {
        $company_id = auth()->user()->company_id;
        $data['employees'] = Investment::with('employee')->where('company_id',$company_id)->get();
        return view('investment.profit_payment',$data);
    }

    // investor pending payment function
    public function pendingProfit($emp_id)
    {
        $company_id = auth()->user()->company_id;
        $profits = Investor_profit::with('distribution')->where(['company_id'=>$company_id, 'emp_id'=>$emp_id])
            ->where('due','>',0)->groupBy('bill_no')->latest()->get();
        $invest = Investment::where(['company_id'=>$company_id, 'emp_id'=>$emp_id])->first();
        $output = '';
        if($profits){
            foreach($profits as $key => $profit){
                $id = "'$profit->bill_no'";
                $output .= '<tr>        
                    <td>
                        '. ++$key .'
                        <input type="hidden" name="bill_no[]" value="'. $profit->bill_no .'" class="bill_no bill'.$profit->bill_no.'">
                        <input type="hidden" value="'. $profit->due .'" class="due'.$profit->bill_no.'">
                    </td>              
                    <td class="text-center" >'. $profit->bill_no .'</td>
                    <td class="text-center" >'. number_format($profit->investment_amount,2) .'</td>
                    <td class="text-center" >'. number_format($profit->profit,2) .'</td>
                    <td class="text-center" >'. number_format($profit->paid,2) .'</td>
                    <td class="text-center" >'. number_format($profit->due,2) .'</td>
                    <td class="text-center" >
                        <input type="number" name="paid[]" value="0" class="payment payment'.$profit->bill_no.' form-control text-right pr-2" 
                        onclick="this.select()" onkeyup="paymentf('.$id.')" onchange="paymentf('.$id.')" readonly="true" >
                    </td>                                     
                    <td class="text-center" >
                        <input type="number" name="loan[]" value="0" class="loan loan'.$profit->bill_no.' form-control text-right pr-2" 
                        onclick="this.select()" onkeyup="loanf('.$id.')" onchange="loanf('.$id.')" readonly="true" >
                    </td>   
                    <td class="text-center" >
                        <input type="number" value="'.$profit->due.'" class="remaining remaining'.$profit->bill_no.' form-control text-right pr-2" readonly="true" >
                    </td>   
                    <td class="text-center align-middle" >
                        <input type="checkbox" name="selectedBill[]" class="form-control selectedBill'.$profit->bill_no.'" onclick="selectedBill('.$id.')" >
                    </td>                                  
                </tr>';          
            }
            $output .= '<tr>
                <th class="text-right pr-2" colspan="5">Total</th>
                <th>
                    '.number_format($profits->sum('due'),2).'
                    <input type="hidden" value="'.$profits->sum('due').'" class="form-control text-right pr-2" id="totalDue" readonly autocomplete="off">
                </th>
                <th>
                    <input type="text" name="total_paid" value="0" class="form-control text-right pr-2" id="totalPayment" readonly autocomplete="off">
                </th>
                <th>
                    <input type="text" name="total_deduct" value="0" class="form-control text-right pr-2" id="totalDeduct" readonly autocomplete="off">
                </th>
                <th></th>
          </tr>';
        }else{
            $output .= "<tr><th class='text-center'>Due Profit Not Found!</th></tr>";
        }  
        $data = array(
            'profits' => $output,
            'dueLoan' => $invest->current_loan,
        );
        return $data;     
    }

    // profit payment store function
    public function profitPaymentStore(Request $request)
    {
        $emp_id = auth()->user()->emp_id;
        $company_id = auth()->user()->company_id;
        $payment = array();   
        $payment['company_id'] = $company_id;
        $payment['emp_id'] = $request->emp_id;
        $payment['paid_amount'] = $request->total_paid;
        $payment['deduct_amount'] = $request->total_deduct;
        $payment['payment_type'] = $request->payment_type;
        $payment['payment_date'] = $request->payment_date;
        $payment['user_id'] = $emp_id;
        $payment['edit_status'] = 'open';
        $payment['created_at'] = now();
        $id = Investor_profit_payment::insertGetId($payment);
        if($id){
            $invest = Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->first();
            foreach ($request->bill_no as $key => $value) {
                if($request->paid[$key] > 0 || $request->loan[$key] > 0){
                    $profits = Investor_profit::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id,'bill_no'=>$request->bill_no[$key]])->first();
                    Investor_profit_payment_detail::create([
                        'payment_id' => $id,
                        'company_id' => $company_id,
                        'bill_no' => $request->bill_no[$key],
                        'paid' => $request->paid[$key],
                        'deduct' => $request->loan[$key],
                    ]);                
                    Investor_profit::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id, 'bill_no'=>$request->bill_no[$key]])->update([
                        'paid' => $profits->paid + $request->paid[$key] + $request->loan[$key],
                        'due' => ($profits->due - ($request->paid[$key] + $request->loan[$key])),
                    ]);   
                }             
            }
            Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->update([
                'current_loan' => $invest->current_loan - $request->total_deduct,
            ]);
        }
        Toastr::success('Payment success','Success');
        return back();
    }

    // profit payment report function
    public function profitPaymentReport()
    {
        $company_id = auth()->user()->company_id;
        $emp_id = auth()->user()->emp_id;
        $data['payments'] = Investor_profit_payment::with('employee')->where('company_id',$company_id)->latest()->paginate(100);
        $data['employees'] = Investment::with('employee')->get();
        return view('investment.profit_payment_report',$data);
    }

    // profit payment edit functin
    public function profitPaymentEdit($id)
    {
        $company_id = auth()->user()->company_id;
        $data['employees'] = Investment::with('employee')->where('company_id',$company_id)->get();
        $data['payment'] = Investor_profit_payment::where(['company_id'=>$company_id,'id'=>$id])->first();
        $paymentsbillId = Investor_profit_payment_detail::where(['company_id'=>$company_id, 'payment_id'=>$data['payment']['id']])
            ->select('bill_no')->pluck('bill_no')->toArray();
        $profitBills = Investor_profit::where(['company_id'=>$company_id, 'emp_id'=>$data['payment']['emp_id']])
            ->where('due','>',0)
            ->select('bill_no')->pluck('bill_no')->toArray();
        $billNos = array_merge($paymentsbillId,$profitBills);
        $data['profits'] = Investor_profit::with('distribution')->where(['company_id'=>$company_id, 'emp_id'=>$data['payment']['emp_id']])
            ->whereIn('bill_no',$billNos)->groupBy('bill_no')->latest()->get();
        $data['investment'] = Investment::with('employee')->where(['company_id'=>$company_id, 'emp_id'=>$data['payment']['emp_id']])->first();
        return view('investment.profit_payment_edit',$data);
    }

    // profit payment update function
    public function profitPaymentUpdate(Request $request,$id)
    {
        $emp_id = auth()->user()->emp_id;
        $company_id = auth()->user()->company_id;
        $payment = Investor_profit_payment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id, 'id'=>$id])->first();
        $investment = Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->first();
        $details = Investor_profit_payment_detail::where(['company_id'=>$company_id, 'payment_id'=>$id])->get();
        if($payment->edit_status == 'open'){
            $paymentu = array();   
            $paymentu['paid_amount'] = $request->total_paid;
            $paymentu['deduct_amount'] = $request->total_deduct;
            $paymentu['payment_type'] = $request->payment_type;
            $paymentu['payment_date'] = $request->payment_date;
            $paymentu['user_id'] = $emp_id;
            $paymentu['edit_status'] = 'open';
            $paymentu['approve_by'] = NULL;
            $paymentu['updated_at'] = now();
            $status = Investor_profit_payment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id, 'id'=>$id])->update($paymentu);
            if($status){
                // old data rollback
                Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->update([
                    'current_loan' => $investment->current_loan + $payment->deduct_amount,
                ]);
                foreach ($details as $data) {                
                    $profit = Investor_profit::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id,'bill_no'=>$data->bill_no])->first();
                    Investor_profit::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id, 'bill_no'=>$data->bill_no])->update([
                        'paid' => $profit->paid - ($data->paid + $data->deduct),
                        'due' => $profit->due + $data->paid + $data->deduct,
                    ]);         
                }
                Investor_profit_payment_detail::where(['company_id'=>$company_id, 'payment_id'=>$id])->forceDelete();
                
                // investment profit details insert
                $invest = Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->first();
                foreach ($request->bill_no as $key => $value) {
                    if($request->paid[$key] > 0 || $request->loan[$key] > 0){
                        $profits = Investor_profit::where(['company_id'=>$company_id,'emp_id'=>$request->emp_id,'bill_no'=>$request->bill_no[$key]])->first();
                        Investor_profit_payment_detail::create([
                            'payment_id' => $id,
                            'company_id' => $company_id,
                            'bill_no' => $request->bill_no[$key],
                            'paid' => $request->paid[$key],
                            'deduct' => $request->loan[$key],
                        ]);                
                        Investor_profit::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id, 'bill_no'=>$request->bill_no[$key]])->update([
                            'paid' => $profits->paid + $request->paid[$key] + $request->loan[$key],
                            'due' => ($profits->due - ($request->paid[$key] + $request->loan[$key])),
                        ]);   
                    }             
                }
                Investment::where(['company_id'=>$company_id, 'emp_id'=>$request->emp_id])->update([
                    'current_loan' => $invest->current_loan - $request->total_deduct,
                ]);
            }
            Toastr::success('Payment update success','Success');
            return redirect()->route('investment.profit-payment.report');
        }
        Toastr::warning('Payment update fail','Locked');
        return redirect()->route('investment.profit-payment.report');
    }

    // profit payment delete function
    public function profitPaymentDestroy($id)
    {
        $emp_id = auth()->user()->emp_id;
        $company_id = auth()->user()->company_id;
        $payment = Investor_profit_payment::where(['company_id'=>$company_id, 'id'=>$id])->first();
        $investment = Investment::where(['company_id'=>$company_id, 'emp_id'=>$payment->emp_id])->first();
        $details = Investor_profit_payment_detail::where(['company_id'=>$company_id, 'payment_id'=>$id])->get();
        if($payment->edit_status == 'open'){
            $pay = Investor_profit_payment::find($id);
            $pay->deleted_by = $emp_id;
            $pay->deleted_at = now();
            $pay->update();
            if($pay->delete()){
                Investment::where(['company_id'=>$company_id, 'emp_id'=>$payment->emp_id])->update([
                    'current_loan' => $investment->current_loan + $payment->deduct_amount,
                ]);
                foreach ($details as $data) {                
                    $profit = Investor_profit::where(['company_id'=>$company_id,'emp_id'=>$payment->emp_id,'bill_no'=>$data->bill_no])->first();
                    Investor_profit::where(['company_id'=>$company_id, 'emp_id'=>$payment->emp_id, 'bill_no'=>$data->bill_no])->update([
                        'paid' => $profit->paid - ($data->paid + $data->deduct),
                        'due' => $profit->due + $data->paid + $data->deduct,
                    ]);         
                }
                Investor_profit_payment_detail::where(['company_id'=>$company_id, 'payment_id'=>$id])->delete();

                Toastr::success('Payment delete success','Success');
                return redirect()->route('investment.profit-payment.report');
            }
            Toastr::warning('Payment delete fail','Fail');
            return redirect()->route('investment.profit-payment.report');
        }
        Toastr::warning('Payment delete fail','Locked');
        return redirect()->route('investment.profit-payment.report');
    }

    // profit payment show function
    public function profitPaymentShow($id)
    {
        $data['payment'] = Investor_profit_payment::with('employee')->where('id',$id)->first();
        $data['details'] = Investor_profit_payment_detail::where(['payment_id'=>$id])->get();
        return view('investment.profit_payment_show',$data);
    }

    // profit payment report filter funciton
    public function profitPaymentReportFilter($emp_id=null)
    {
        $company_id = auth()->user()->company_id;
        $query = Investor_profit_payment::with('employee')->where('company_id',$company_id);
        if(isset($emp_id)){
            $query->where('emp_id',$emp_id);
        }
        $profits = $query->latest()->get();
        return response()->json($profits);
    }

    // lock function
    public function profitPaymentLock($id){
        $status = Investor_profit_payment::where(['company_id' => auth()->user()->company_id, 'id'=>$id])->update(['edit_status'=>'locked']);
        if($status){
            Toastr::success('Investment profit payment successfully locked','Locked');
        }else{
            Toastr::fail('Investment profit payment locked fail','Fail');
        }
        return back();
    }

    // unlock function
    public function profitPaymentUnlock($id){
        $status = Investor_profit_payment::where(['company_id' => auth()->user()->company_id, 'id'=>$id])->update(['edit_status'=>'open']);
        if($status){
            Toastr::success('Investment profit payment successfully unlocked','Unlocked');
        }else{
            Toastr::fail('Investment profit payment unlocked fail','Fail');
        }
        return back();
    }


}
