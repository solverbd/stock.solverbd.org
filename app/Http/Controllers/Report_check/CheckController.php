<?php

namespace App\Http\Controllers\Report_check;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Quotation_master;
use App\Model\Requisition_master;
use App\Model\Bill_master;
use App\Model\Challan_master;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Location_detail;
use App\Model\Product_serial;
use App\Model\Money_receipt;
use App\Model\Money_receipt_detail;
use App\Model\Supplier_payment;
use App\Model\Supplier_payment_detail;
use App\Model\Workshop_challan_master;
use App\Model\Workshop_bill_master;
use App\Model\Workshop_payment;
use App\Model\Old_bill;
use App\Model\Quotation_request_master;
use Carbon\Carbon;
use Auth;
use DB;
use Toastr;
use NumConvert;
use Gate;

class CheckController extends Controller
{
   function check_user()
   {
        if (Gate::allows('isUser') || Gate::allows('isAccountant')) {
            abort(redirect()->route('error'));
        }
   }

   public function pending_quotation()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         if(Auth::user()->user_type == 'management'){
            $master = Quotation_master::where('company_id', $company_id)->where('checked_by', null)->get();
         }else{
            $master = Quotation_master::where('company_id', $company_id)->where('checked_by', null)->whereNotIn('user_id',[999,20040101])->get();
         }
         if (count($master) > 0) {
            return view('checked.pending_quotation', compact('master'));
         }else{
            return redirect()->route('.');
         }
         
   }


   public function quotation_check($qut_no)
   {  
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $result = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->update(['checked_by'=>$emp_id, 'status'=>'locked','checked_time' => Carbon::now(), 'updated_at'=>Carbon::now()]);
         $quotation = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->first();
         if ($result) {
             if ($quotation->request_id) {
               Quotation_request_master::where('company_id', $company_id)->where('request_id', $quotation->request_id)->update(['status' => 'Checked','updated_at' => now()]);
            }
            $need = Quotation_master::where('company_id', $company_id)->where('checked_by', null)->get();
            Toastr::success('Quotation checked successfully!!','Success');
            if ($need) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Quotation checked fail!!','Fail');
            return back();
         }

   }


   public function pending_requisition()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $master = Requisition_master::where('company_id', $company_id)->where('checked_by', null)->get();
         if (count($master)>0) {
            return view('checked.pending_requisition', compact('master'));
         }else{
            return redirect()->route('.');
         }
         
   }


   public function requisition_check($req_no)
   {  
         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['checked_by'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
         if ($result) {
            $need = Requisition_master::where('company_id', $company_id)->where('checked_by', null)->get();
            Toastr::success('Requisition checked successfully!!','Success');
            if ($need) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Requisition checked fail!!','Fail');
            return back();
         }

   }


   public function pendingBillCheck()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $data['bills'] = Bill_master::with('challan','requisition','factory','payment','delivery','products')->where('company_id', $company_id)->whereNull('checked_by')->get();
      $bill_no = array_column($data['bills']->toArray(),'bill_no');
      $data['challans'] = Challan_master::with('bill')->where('company_id', $company_id)->whereNotIn('bill_no',$bill_no)->whereNull('checked_by')->get();
      if (count($data['bills']) || count($data['challans'])) {
         return $data;
      }else{
         return false;
      }  
   }

   public function pending_bill()
   {
      if ($this->pendingBillCheck()) {
         return view('checked.pending_bill', $this->pendingBillCheck());
      }else{
         return redirect()->route('.');
      }         
   }


   public function bill_check($bill_no)
   {  
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['checked_by'=>$emp_id, 'edit_status'=>'locked', 'checked_time'=>Carbon::now(), 'updated_at'=>Carbon::now()]);
      Challan_master::where('company_id', $company_id)->whereNull('checked_by')->where('bill_no', $bill_no)->update(['checked_by'=>$emp_id, 'checked_time'=>Carbon::now(),'edit_status'=>'locked', 'updated_at'=>Carbon::now()]);
      if ($result) {
         Toastr::success('Bill checked successfully!!','Success');  
      }else{
         Toastr::warning('Bill checked fail!!','Fail');
      }
      if ($this->pendingBillCheck()) {
         return view('checked.pending_bill', $this->pendingBillCheck());
      }else{
         return redirect()->route('.');
      }
   }

   // challan check function and check pending chall or bill
   public function challanCheck($challan_no)
   {  
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $result = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['checked_by'=>$emp_id, 'checked_time'=>Carbon::now(),'edit_status'=>'locked', 'updated_at'=>Carbon::now()]);
      if ($result) {
         Toastr::success('Challan checked successfully!!','Success');                
      }else{
         Toastr::warning('Challan checked fail!!','Fail');
      }
      if ($this->pendingBillCheck()) {
         return view('checked.pending_bill', $this->pendingBillCheck());
      }else{
         return redirect()->route('.');
      }
   }



   public function pending_purchase()
   {
         $this->check_user();
         $company_id = Auth::user()->company_id;
         if(Auth::user()->user_type == "management"){
            $master = Purchase_master::where('company_id', $company_id)->where('checked', 0)->whereNotNull('supplier_id')->get();
         }else{
            $master = Purchase_master::where('company_id', $company_id)->where('checked', 0)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->get();
         } 
         if (count($master)>0) {
            return view('checked.pending_purchase', compact('master'));
         }else{
            return redirect()->route('.');
         }
         
   }


   public function purchase_check($lot_no)
   {  

         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'checked_user'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
         $result = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Location_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         if ($result) {
            $need = Purchase_master::where('company_id', $company_id)->where('checked', 0)->get();
            Toastr::success('Purchase checked successfully!!','Success');
            if ($need) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Purchase checked fail!!','Fail');
            return back();
         }

   }




   public function pending_stock()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'opening_stock')->where('checked',0)->get();
      if (count($master)>0) {
         return view('checked.pending_stock', compact('master'));
      }else{
         return redirect()->route('.');
      }  
         
   }


   public function stock_check($lot_no)
   {  
      
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $created_at = Carbon::now()->toDateTimeString();
      $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'checked_user'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
      $result = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
      $result = Location_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
      $result = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);            
         
      if ($result) {         
         $need = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'opening_stock')->where('checked',0)->get();         
         Toastr::success('Purchase checked successfully!!','Success');
         if ($need) {
            return back();
         }else{
            return redirect()->route('.');
         }
      }else{
         Toastr::warning('Purchase checked fail!!','Fail');
         return back();
      }
   }
   
   
   
   
   public function pending_repair_stock()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::where('company_id', $company_id)->where('checked', 0)->where('purchase_type', 'repair_stock')->get();

      if (count($master)>0) {
         return view('checked.pending_repair', compact('master'));
      }else{
         return redirect()->route('.');
      }
         
   }


   public function repair_stockin_check($lot_no)
   {  

         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'checked_user'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
         $result = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Location_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         if ($result) {
            $need = Purchase_master::where('company_id', $company_id)->where('checked', 0)->where('purchase_type', 'repair_stock')->get();
            Toastr::success('Repair stock in checked successfully!!','Success');
            if ($need) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Repair stock in checked fail!!','Fail');
            return back();
         }
   }


   public function pending_damage_stock()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::where('company_id', $company_id)->where('purchase_type', 'damage_stock')->where('checked', 0)->get();

      if (count($master)>0) {
         return view('checked.pending_damage', compact('master'));
      }else{
         return redirect()->route('.');
      }
         
   }


   public function damage_stockin_check($lot_no)
   {  

         $this->check_user();
         $company_id = Auth::user()->company_id;
         $emp_id = Auth::user()->emp_id;
         $created_at = Carbon::now()->toDateTimeString();
         $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'checked_user'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
         $result = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Location_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         $result = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['checked'=>1, 'updated_at'=>$created_at]);
         if ($result) {
            $need = Purchase_master::where('company_id', $company_id)->where('checked', 0)->where('purchase_type', 'damage_stock')->get();
            Toastr::success('Damage stock in checked successfully!!','Success');
            if ($need) {
               return back();
            }else{
               return redirect()->route('.');
            }
         }else{
            Toastr::warning('Damage stock in checked fail!!','Fail');
            return back();
         }
   }
   
   
   
   
   
   public function money_receipt_check()
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Money_receipt::where('company_id', $company_id)->where('status','received')->whereNull('checked_by')->get();
      if (count($master)>0) {
         return view('checked.pending_money_receipt', compact('master'));
      }else{
         return redirect()->route('.');
      }
   }





        // money receiipt check function
   public function receipt_check($id)
   {
      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;
      $check = Money_receipt::where('company_id', $company_id)->where('receipt_no', $id)->whereNull('checked_by')->first();     
      if ($check) {         
         $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $id)->update([ 'edit_status'=>'locked', 'checked_by'=>$user_id]);
         if ($result) {
            $need = Money_receipt::where('company_id', $company_id)->whereNull('checked_by')->get();
            if ($need) {
              Toastr::success('Money receipt checked successfully', 'Success');
              return back();
            }else{
              Toastr::success('Money receipt checked successfully', 'Success');
              return redirect()->route('.');
            }
         }
      }else{
         Toastr::warning('Money receipt already checked');
         return back();
      }
   }
   
   
   
   
   
   public function supplier_payment_check()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Supplier_payment::where('company_id', $company_id)->whereNull('checked_by')->get();

      if (count($master)>0) {
         return view('checked.pending_supplier_payment', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }



   public function payment_checked($id)
   {
      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;
      $check = Supplier_payment::where('company_id', $company_id)->where('payment_id', $id)->whereNull('checked_by')->first();
      $created_at = Carbon::now()->toDateTimeString();
      if ($check) {
         $details = Supplier_payment_detail::where('company_id', $company_id)->where('payment_id',$id)->get();
         foreach ($details as $key => $value) {
            $master = Purchase_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('lot_no', $value->lot_no)->first();
            
              $data_bm = array();
              $data_bm['due_amount'] = ($master->due_amount - ($value->amount + $value->deduct));
              $data_bm['deduct'] = $value->deduct;
              
              $data_bm['paid_amount'] = ($master->paid_amount + $value->amount);
              $data_bm['updated_at'] = $created_at;
              
              Purchase_master::where('supplier_id', $value->supplier_id)->where('company_id', $company_id)->where('lot_no', $value->lot_no)->update($data_bm);
            
            
         }

         $result = Supplier_payment::where('company_id', $company_id)->where('payment_id', $id)->update(['checked_by'=>$user_id, 'updated_at'=>$created_at]);
         if ($result) {
            Toastr::success('Money receipt check successfully', 'Success');
            return back();
         }
      }else{
         Toastr::warning('Money receipt already checked');
         return back();
      }
   }
   
   
   
   
   
       // workshop challan check function
   public function workshop_challan_check()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Workshop_challan_master::where('company_id', $company_id)->whereNull('checked_by')->get();

      if (count($master)>0) {
         return view('checked.pending_workshop_challan', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }


        // workshop challa checked function
   public function workshop_challan_checked($id)
   {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $emp_id = Auth::user()->emp_id;
      $created_at = Carbon::now()->toDateTimeString();
      $result = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $id)->update(['checked_by'=>$emp_id, 'edit_status'=>'locked', 'updated_at'=>$created_at]);
      if ($result) {
        $need = Workshop_challan_master::where('company_id', $company_id)->where('checked_by', null)->get();
        Toastr::success('Wokrshop Challan checked successfully!!','Success');
        if ($need) {
           return back();
        }else{
           return redirect()->route('.');
        }
      }else{
        Toastr::warning('Wokrshop Challan checked fail!!','Fail');
        return back();
      }
   }
   
   
   
   
       // workshop bill check function
    public function workshop_bill_check()
    {
      $this->check_user();
      $company_id = Auth::user()->company_id;
      $master = Workshop_bill_master::with('details','products','requisition')->where('company_id', $company_id)->whereNull('checked_by')->get();
      if (count($master)>0) {
         return view('checked.pending_workshop_bill', compact('master'));
      }else{
         return redirect()->route('.');
      }
    }



      // workshop bill checked function
     public function workshop_bill_checked($id)
     {
        $this->check_user();
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
        $created_at = Carbon::now()->toDateTimeString();
        $result = Workshop_bill_master::where('company_id', $company_id)->where('workshop_bill_no', $id)->update(['checked_by'=>$emp_id, 'status'=>'locked', 'updated_at'=>$created_at]);
        if ($result) {
          $need = Workshop_bill_master::where('company_id', $company_id)->where('checked_by', null)->get();
          Toastr::success('Wokrshop bill checked successfully!!','Success');
          if ($need) {
             return back();
          }else{
             return redirect()->route('.');
          }
        }else{
          Toastr::warning('Wokrshop bill checked fail!!','Fail');
          return back();
        }
     }
    
    
    


         // workshop payment check function
      public function workshop_payment_check()
      {
        $this->check_user();
        $company_id = Auth::user()->company_id;
        $master = Workshop_payment::where('company_id', $company_id)->whereNull('checked_by')->get();
        if (count($master)>0) {
           return view('checked.pending_workshop_payment', compact('master'));
        }else{
           return redirect()->route('.');
        }
      }



        // workshop payment checked function
     public function workshop_payment_checked($id)
     {
        $this->check_user();
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
        $created_at = Carbon::now()->toDateTimeString();
        $result = Workshop_payment::where('company_id', $company_id)->where('payment_id', $id)->update(['checked_by'=>$emp_id, 'checked_time'=>Carbon::now(), 'status'=>'locked', 'updated_at'=>$created_at]);
        if ($result) {
          $need = Workshop_payment::where('company_id', $company_id)->whereNull('checked_by')->get();
          Toastr::success('Wokrshop payment checked successfully.','Success');
          if ($need) {
             return back();
          }else{
             return redirect()->route('.');
          }
        }else{
          Toastr::warning('Wokrshop payment checked fail.','Fail');
          return back();
        }
     }
  
  
  
  
  
  


   
}
 