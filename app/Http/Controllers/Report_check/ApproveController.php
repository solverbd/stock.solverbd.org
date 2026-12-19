<?php

namespace App\Http\Controllers\Report_check;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Quotation_master;
use App\Model\Requisition_master;
use App\Model\Bill_master;
use App\Model\Challan_master;
use App\Model\Workshop_bill_master;
use App\Model\Workshop_payment;
use App\Model\Workshop_payment_detail;
use App\Model\Money_receipt;
use App\Model\Money_receipt_distribution;
use App\Model\Money_receipt_distribution_other;
use App\Model\Money_receipt_detail;
use App\Model\Supplier_payment;
use App\Model\Supplier_payment_detail;
use App\Model\Purchase_master;
use App\Model\Old_bill;
use App\Model\Bank_account;
use App\Model\Mobile_banking_account;
use App\Model\Tada_payment_master;
use App\Model\Tada_payment_detail;
use App\Model\Tada_master;
use App\Model\Archive_tada_master;
use App\Model\Cash_requisition_payment_master;
use App\Model\Cash_requisition_payment_detail;
use App\Model\Cash_requisition_master;
use App\Model\Archive_cash_requisition_master;
use App\Model\Quotation_request_master;
use Carbon\Carbon;
use App\Model\Overtime_payment;
use App\Model\Investor_profit_payment;
use Auth;
use DB;
use Toastr;
use Gate;

class ApproveController extends Controller
{
   function check_user()
   {
        if (Gate::allows('isUser') || Gate::allows('isManager') || Gate::allows('isAccountant')) {
            abort(redirect()->route('error'));
        }
   }

   public function pending_quotation_approve()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         if(Auth::user()->user_type == 'management'){
              $master = Quotation_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized')->get();
        }else{
              $master = Quotation_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized')->whereNotIn('user_id',[999,20040101])->get();
         }
         if (count($master) > 0) {
            return view('approve.pending_quotation', compact('master'));
         }else{
            return redirect()->route('.');
         }
         
   }


   public function quotation_approve($qut_no)
   {  
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $result = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->update(['authorized'=>$emp_id, 'approved_time' => Carbon::now(), 'updated_at'=>Carbon::now()]);
         $quotation = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->first();
         if ($result) {
             if ($quotation->request_id) {
                Quotation_request_master::where('company_id', $company_id)->where('request_id', $quotation->request_id)->update(['status' => 'Approved','updated_at' => now()]);
              }
            $need = Quotation_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized')->get();
            Toastr::success('Quotation approve successfully!!','Success');
            if (count($need) > 0) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Quotation approve fail!!','Fail');
            return back();
         }

   }


   public function pending_requisition_approve()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $master = Requisition_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
         return view('approve.pending_requisition', compact('master'));
   }


   public function requisition_approve($req_no)
   {  
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['approved_by'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
         if ($result) {
            $need = Requisition_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
            Toastr::success('Requisition approve successfully!!','Success');
            if (count($need) > 0) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Requisition approve fail!!','Fail');
            return back();
         }

   }



  //  bill or challan pending check function
  public function pendingBillCheck()
  {
    $this->check_user();
    $company_id = Auth::user()->company_id;
    $data['bills'] = Bill_master::with('challan','requisition','factory','payment','delivery','products')->where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
    $bill_no = array_column($data['bills']->toArray(),'bill_no');
    $data['challans'] = Challan_master::with('bill')->where('company_id', $company_id)->whereNotIn('bill_no',$bill_no)->whereNotNull('checked_by')->whereNull('authorized')->get();
    if (count($data['bills']) || count($data['challans'])) {
      return $data;
    }else{
      return false;
    }
  }

   public function pending_bill_approve()
   {
      if ($this->pendingBillCheck()) {
        return view('approve.pending_bill', $this->pendingBillCheck());
      }else{
        return redirect()->route('.');
      }
   }


   public function bill_approve($bill_no)
   {  
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['approved_by'=>$emp_id, 'approved_time'=>Carbon::now(), 'updated_at'=>Carbon::now()]);
      $result_c = Challan_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['authorized'=>$emp_id, 'authorized_time'=>Carbon::now(), 'updated_at'=>Carbon::now()]);
      if ($result) {
        Toastr::success('Bill approve successfully!!','Success');        
      }else{
        Toastr::warning('Bill approve fail!!','Fail');
      }
      if ($this->pendingBillCheck()) {
        return view('approve.pending_bill', $this->pendingBillCheck());
      }else{
        return redirect()->route('.');
      }
   }

    // challan approve function and check pending bill
   public function challanApprove($challan_no)
   {  
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $result= Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['authorized'=>$emp_id, 'authorized_time'=>Carbon::now(), 'updated_at'=>Carbon::now()]);
      if ($result) {
        Toastr::success('Challan approve successfully!!','Success');        
      }else{
        Toastr::warning('Challan approve fail!!','Fail');
      }
      if ($this->pendingBillCheck()) {
        return view('approve.pending_bill', $this->pendingBillCheck());
      }else{
        return redirect()->route('.');
      }
   }
   
   
   
      // pending workshop bill function
   public function pending_workshop_bill_approve()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $master = Workshop_bill_master::with('details','products','requisition')->where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
         return view('approve.pending_workshop_bill', compact('master'));
    }
    

        // prnding workshop bill fucntion
   public function workshop_bill_approve($bill_no)
   {  
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Workshop_bill_master::where('company_id', $company_id)->where('workshop_bill_no', $bill_no)->update(['approved_by'=>$emp_id, 'updated_at'=>$created_at]);
         if ($result) {
            $need = Workshop_bill_master::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('approved_by')->get();
            Toastr::success('Bill approve successfully!!','Success');
            if (count($need) > 0) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Bill approve fail!!','Fail');
            return back();
         }

   }




       // pending workshop payment  function
    public function pending_workshop_payment()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Workshop_payment::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized_by')->get();
      if (count($master)>0) {
         return view('approve.pending_workshop_payment', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }



    // peinding workshop payment approve function
   public function workshop_payment_approve($id)
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      
      $check = Workshop_payment::where('company_id', $company_id)->where('payment_id', $id)->whereNotNull('checked_by')->whereNull('authorized_by')->first();
      if ($check) {
        $details = Workshop_payment_detail::where('company_id', $company_id)->where('payment_id',$id)->get();
        foreach ($details as $key => $value) {
            $master = Workshop_bill_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->first();
            
              $data_bm = array();
              $data_bm['due_amount'] = ($master->due_amount - ($value->amount + $value->bad_debt));
              $data_bm['bad_debt'] = ($master->bad_debt + $value->bad_debt);              
              $data_bm['paid_amount'] = ($master->paid_amount + $value->amount);
              $data_bm['updated_at'] = Carbon::now()->toDateTimeString();
              
              Workshop_bill_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->update($data_bm);
        }
        $created_at = Carbon::now()->toDateTimeString();
        Workshop_payment::where('company_id', $company_id)->where('payment_id', $id)->whereNotNull('checked_by')->update(['authorized_by'=>$emp_id, 'status'=>'locked', 'updated_at'=>Carbon::now(), 'authorized_time'=>Carbon::now()]);

        $need = Workshop_payment::where('company_id', $company_id)->whereNotNull('checked_by')->whereNull('authorized_by')->get();

        Toastr::success('Wokrshop payment approved successfully.','Success');
        if ($need) {
           return back();
        }else{
           return redirect()->route('.');
        }
      }else{
        Toastr::warning('Wokrshop payment already approved.','Fail');
        return back();
      }
   }


    // pending money receipt function
   public function pending_money_receipt()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Money_receipt::with('distribution', 'distribution_others')->where('company_id', $company_id)->whereNotNull('checked_by')->where('status','received')->whereNull('authorized_by')->get();
      if (count($data['master'])>0) {
         return view('approve.pending_money_receipt', $data);
      }else{
         return redirect()->route('.');
      }
   }



      // account select function
    public function account_select(Request $request)
    {
        $type = $request->distribution_type;
        $company_id = Auth::user()->company_id;
        if ($type == 'bank') {
          $bank_accounts = Bank_account::where('company_id', $company_id)->orderBy('bank_name')->orderBy('account_name')->orderBy('account_no')->where('status',1)->get();
          if (count($bank_accounts)>0) {
            echo '<option value="">Select account</option>';;
            foreach ($bank_accounts as $key => $bank) {
              echo ' <option value="'. $bank->bank_id .'" >'. $bank->bank_name .'; '. $bank->account_name .'; '. $bank->account_no .'</option>';
            }
          }else{
            echo '<option value="">account not found!!!</option>';
          }
        }else{
          $mobile_accounts = Mobile_banking_account::where('company_id', $company_id)->where('account_type', $type)->orderBy('account_name')->orderBy('account_no')->get();
          if (count($mobile_accounts)>0) {
            echo '<option value="">Select account</option>';;
            foreach ($mobile_accounts as $key => $account) {
              echo ' <option value="'. $account->account_id .'" >'. $account->account_name .'; '. $account->account_no .'</option>';
            }
          }else{
            echo '<option value="">account not found!!!</option>';
          }
        }
    }

    // pending money receipt approve funciton
    public function money_receipt_approve(Request $request,$receipt_no)
    {
      $this->check_user();
      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;      
      $input = $request->all();
      $check = Money_receipt::where('company_id', $company_id)->where('status','received')->where('receipt_no', $receipt_no)->whereNotNull('checked_by')->whereNull('authorized_by')->first();
      if ($check) {
         $details = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no',$receipt_no)->get();
         foreach ($details as $key => $value) {
            $master = Bill_master::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
            if (isset($master)) {
              $data_bm = array();
              $data_bm['due_amount'] = ($master->due_amount - ($value->amount + $value->bad_debt + $value->vat_deduct + $value->ait_deduct));
              $data_bm['vat_deduct'] = $master->vat_deduct + $value->vat_deduct;
              $data_bm['ait_deduct'] = $master->ait_deduct + $value->ait_deduct;
              $data_bm['bad_debt'] = $master->bad_debt + $value->bad_debt;                           
              $data_bm['paid_amount'] = ($master->paid_amount + $value->amount);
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
              $data_bm['due_amount'] = ($master->due_amount - ($value->amount + $value->bad_debt + $value->vat_deduct + $value->ait_deduct));
              $data_bm['vat_deduct'] = $master->vat_deduct + $value->vat_deduct;
              $data_bm['ait_deduct'] = $master->ait_deduct + $value->ait_deduct;
              $data_bm['bad_debt'] = $master->bad_debt + $value->bad_debt; 
              $data_bm['paid_amount'] = $master->paid_amount + $value->amount;
              if ($data_bm['due_amount'] > 0) {
                  $data_bm['status'] = 0;
              }else{
                  $data_bm['status'] = 1;
              }
              $data_bm['updated_at'] = Carbon::now();              
              Old_bill::where('customer_id', $value->customer_id)->where('company_id', $company_id)->where('bill_no', $value->bill_no)->update($data_bm);
            } 
         }

          $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update(['authorized_by'=>$user_id, 'edit_status'=>'locked']);
          if (isset($input['distributed'])) {
            $need = Money_receipt::where('company_id', $company_id)->where('status','received')->whereNotNull('checked_by')->whereNull('authorized_by')->get();            
            if ($need) {
              Toastr::success('Money distribution approved successfully', 'Success');
              return back();
            }else{
              Toastr::success('Money distribution approved successfully', 'Success');
              return redirect()->route('.');
            }
          }else{
            if ($result) { 
              $distribution_id = Money_receipt_distribution::where('company_id',$company_id)->max('distribution_id')+1;
              $store_dm = array();
              $store_dm['company_id'] = $company_id;
              $store_dm['distribution_id'] = $distribution_id;
              $store_dm['receipt_no'] = $receipt_no;
              $store_dm['note'] = $input['note'];
              $store_dm['cash_amount'] = $input['cash_amount'];
              $store_dm['other_amount'] = $input['other_amount'];
              $store_dm['user_id'] = $user_id;
              $store_dm['created_at'] = Carbon::now();
              $distribution = Money_receipt_distribution::insert($store_dm);

                // distribution other data insert
              foreach ($input['distribution_type'] as $key => $type) {
                if ($type != 'cash') {
                  $store_do = array();
                  $store_do['distribution_id'] = $distribution_id;
                  $store_do['company_id'] = $company_id;
                  $store_do['receipt_no'] = $receipt_no;
                  $store_do['account_id'] = $input['account_id'][$key];
                  $store_do['distribution_type'] = $type;
                  $store_do['amount'] = str_replace(',', '', $input['distribution_amount'][$key]);
                  $store_do['created_at'] = Carbon::now();
                  $distribution = Money_receipt_distribution_other::insert($store_do);
                }
              }            
              
              $need = Money_receipt::where('company_id', $company_id)->where('status','received')->whereNotNull('checked_by')->whereNull('authorized_by')->get();            
              if ($need) {
                Toastr::success('Money distribution approved successfully', 'Success');
                return back();
              }else{
                Toastr::success('Money distribution approved successfully', 'Success');
                return redirect()->route('.');
              }            
            }
          }
      }else{
        Toastr::warning('Money distribution already approved','Already Approved');
        return back();
      }
    }
    
    
    
    
      // supplier payment approve function
    public function supplier_payment_approve()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Supplier_payment::where('company_id', $company_id)->whereNull('checked_by')->get();

      if (count($master)>0) {
         return view('approve.pending_supplier_payment', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }


      // supplier payment approved function
    public function payment_approved($id)
    {
      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;
      $check = Supplier_payment::where('company_id', $company_id)->where('payment_id', $id)->whereNull('checked_by')->first();
      
      if ($check) {
         $details = Supplier_payment_detail::where('company_id', $company_id)->where('payment_id',$id)->get();
         foreach ($details as $key => $value) {
            $master = Purchase_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('lot_no', $value->lot_no)->first();
            
              $data_bm = array();
              $data_bm['due_amount'] = ($master->due_amount - ($value->amount + $value->deduct));
              $data_bm['deduct'] = $value->deduct;              
              $data_bm['paid_amount'] = ($master->paid_amount + $value->amount);
              $data_bm['updated_at'] = Carbon::now();              
              Purchase_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('lot_no', $value->lot_no)->update($data_bm);           
            
         }

         $result = Supplier_payment::where('company_id', $company_id)->where('payment_id', $id)->update(['checked_by'=>$user_id, 'checked_time'=>Carbon::now(), 'updated_at'=>Carbon::now()]);
         if ($result) {
            Toastr::success('Money receipt approved successfully', 'Success');
            return back();
         }
      }else{
         Toastr::warning('Money receipt already approved','Fail');
         return back();
      }
    }
    
    
    
    

       // pending tada payment  function
    public function pending_tada_payment()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Tada_payment_master::with('employee','payment_user')->where('company_id', $company_id)->whereNull('approve_by')->get();
      if (count($master)>0) {
         return view('approve.pending_tada_payment', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }



    // pending tada payment approve function
    public function tada_payment_approve($payment_id)
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;      
      $check = Tada_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->whereNull('approve_by')->first();      
      if ($check) {
        Tada_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['approve_by'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>Carbon::now()]);
        
        $need = Tada_payment_master::where('company_id', $company_id)->whereNull('approve_by')->get();
        if ($need) {
          Toastr::success('Tada payment approved successfully.','Success');
          return back();
        }else{
          Toastr::success('Tada payment approved successfully.','Success');
          return redirect()->route('.');
        }
      }else{
        Toastr::warning('Tada payment already approved.','Fail');
        return back();
      }
    }
    
    
    
    
           // pending cash requisition payment  function
    public function pending_cash_requisition_payment()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Cash_requisition_payment_master::with('employee','payment_user')->where('company_id', $company_id)->whereNull('approve_by')->get();
      if (count($master)>0) {
         return view('approve.pending_cash_requisition_payment', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }





    // pending cash requisition payment approve function
    public function cash_requisition_payment_approve($payment_id)
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;      
      $check = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->whereNull('approve_by')->first();      
      if ($check) {
        Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->update(['approve_by'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>Carbon::now()]);
        $need = Cash_requisition_payment_master::where('company_id', $company_id)->whereNull('approve_by')->get();
        if ($need) {
          Toastr::success('Cash requisition payment approved successfully.','Success');
          return back();
        }else{
          Toastr::success('Cash requisition payment approved successfully.','Success');
          return redirect()->route('.');
        }
      }else{
        Toastr::warning('Cash requisition payment already approved.','Fail');
        return back();
      }
    }
    
    
        // overtime payment page return function
    public function pendingOvertimePayment()
    {
      $data['payments'] = Overtime_payment::with('driver','payment_detail','mobile_payment','mobile_payment','prepared')->where('company_id',Auth::user()->company_id)->whereNull('approve_by')->latest()->get();
      if(count($data['payments'])){
        return view('approve.pending_overtime_payment',$data);
      }
      return redirect()->route('.');
    }

    // overtime payment approve function
    public function overtimePaymentApprove($payment_id)
    {
      $status = Overtime_payment::where('company_id',Auth::user()->company_id)->whereNull('approve_by')->where('payment_id',$payment_id)->update(['approve_by' => Auth::user()->emp_id, 'status' =>1, 'approve_time' => now(),'updated_at' => now()]);
      if ($status) {
        $data['payments'] = Overtime_payment::with('driver','payment_detail','mobile_payment','mobile_payment','prepared')->where('company_id',Auth::user()->company_id)->whereNull('approve_by')->latest()->get();
        Toastr::success('Overtime payment successfully approved','Approved');
        if(count($data['payments'])){
          return view('approve.pending_overtime_payment',$data);
        }
        return redirect()->route('.');
      }
      Toastr::warning('Overtime payment already approved or something is wrong','Fail');
      return back();
    }
    
    // pending investment approve payment
    public function pendingInvestmentProfitPayment()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $payments = Investor_profit_payment::with('employee','details')->where('company_id', $company_id)->whereNull('approve_by')->get();
      if (count($payments)>0) {
         return view('approve.pending_investment_profit_payment', compact('payments'));
      }else{
         return redirect()->route('.');
      }
    }
    
    public function investmentPaymentApprove($id){
      $this->check_user();
      $company_id = Auth::user()->company_id;
      Investor_profit_payment::where(['company_id'=> $company_id, 'id'=>$id])->whereNull('approve_by')->update(['approve_by'=>auth()->user()->emp_id, 'edit_status'=>'locked','updated_at'=>now()]);
      
      $payments = Investor_profit_payment::with('employee','details')->where('company_id', $company_id)->whereNull('approve_by')->get();
      Toastr::success('Investment profit payment approved success.','Approved');
      if (count($payments)>0) {
        return view('approve.pending_investment_profit_payment', compact('payments'));
      }else{
        return redirect()->route('.');
      }
    } 


   
}
 