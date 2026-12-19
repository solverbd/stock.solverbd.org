<?php

namespace App\Http\Controllers;

use App\Model\Supplier;
use App\Model\Supplier_due;
use App\Model\supplier_duePaid_details;
use Illuminate\Http\Request;
use Gate;
use Auth;
class SupplierDewController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }


    function check_user()
    {
        if (Gate::allows('isSales')) {
            abort(redirect()->route('error'));
        }
    }


    public function supplier_paid()
    {
       $this->check_user();

    	 $dues = Supplier_due::where('status', 0)->get();
    	return view('supplier_due.supplierPaidDetails', compact('dues'));
    }


    

   

    public function check_due_amount(Request $request)
    {
       $this->check_user();

       
    	 $supplier_id = $request->id;
    	 $amount=$request->amount;

    	 $due_data=Supplier_due::where('status', 0)->where('supplier_id', $supplier_id)->first();

    	 if($due_data->amount < $amount)
    	 {
    	 	 $return = $amount - $due_data->amount;
             echo '1';
    	 }
    	 else if($due_data->amount > $amount){
    	 	
    	 	 $result = $due_data->amount - $amount;
             echo '0';
    	 }else{
    	 	 $result = 0;
             echo '2';
    	 }
    	



    }

    public function supplier_paid_store(Request $request)
    {
       $this->check_user();

       
    	$this->validate($request, [

            'supplier_id' =>'required',
            'amount' =>'required|numeric',
            

        ],[
            'supplier_id.required' => 'Supplier name  must be needed',
            'amount.required' => 'Amount  must be needed',
            'amount.numeric' => 'Amount  must be numerical',
           

        ]);

        $supplier_id = $request->supplier_id;
        $amount = $request->amount;
        $return = $request->return_amount;

       if($supplier_id)
       {

            $due_data=Supplier_due::where('status', 0)->where('supplier_id', $supplier_id)->first();
         if(isset($due_data->amount) > 0)
         {

            if($amount >= $due_data->amount)
            {
                
                Supplier_due::where('status', 0)->where('supplier_id', $supplier_id)->update([
                    'amount' => 0,
                    'status' => 1,
                ]);
            }else{

                $stay_amount=$due_data->amount - $amount;
                Supplier_due::where('status', 0)->where('supplier_id', $supplier_id)->update([
                    'amount' => $stay_amount,
                ]);


            }


          $duePaid_details =new  supplier_duePaid_details;

          $duePaid_details['supplier_id'] = $supplier_id;
          $duePaid_details['amount'] = $amount;
          $duePaid_details['status'] = 1;
          $duePaid_details->save();

         /* if(isset($return) > 0)
          {
              $return_amount = $amount - $due_data->amount;
              $duePaid_details['return_amount'] = $return_amount;
              $duePaid_details->save();
          }else{

              $duePaid_details['return_amount'] = 0;
              $duePaid_details->save();
          }*/


         $notification = array(

            'message' => 'Due paid has been succesfully completed',
            'alert-type' => 'success',
         );

         return redirect(route('supplier.due.paid'))->with($notification);

         }else{

            $notification = array(

                'message' => 'Your due balance is zero',
                'alert-type' => 'warning',
             );

             return redirect(route('supplier.due.paid'))->with($notification);

         }
            
            

       }

    }


}
