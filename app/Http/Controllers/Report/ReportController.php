<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Product_stock_view;
use App\Model\Location_detail;
use App\Model\Money_receipt;
use App\Model\Money_receipt_detail;
use App\Model\Product_stock;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Challan_master;
use App\Model\Challan_detail;
use App\Model\Supplier;
use App\Model\Client;
use App\Model\Purchase_details_view;
use App\Model\Sales_return_master;
use App\Model\Sales_return_detail;
use App\Model\Sales_return_product_serial;
use App\Model\Purchase_return_master;
use App\Model\Purchase_return_detail;
use App\Model\Purchase_return_product_serial;
use App\Model\Bill_product_serial;
use App\Model\Product_serial;
use App\Model\Product;
use App\Model\Employee;
use App\Model\Product_type;
use App\Model\Old_bill;
use Carbon;

use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
use NumConvert;
use DB;
use Picqer;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

class ReportController extends Controller
{

    public function db()
    {
    $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/../solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)
          ->withServiceAccount($serviceAccount)->create();
          
        return $db = $firebase->getDatabase();
    }
    
    
    public function employee_report()
    {
        $type = Auth::user()->user_type;
        if ($type == 'accountant') {
          $company_id = Auth::user()->company_id;
          $employee = Employee::with('blood','genders','departments','religions','nationalities','maritals','presents','permanents','designations')->where('company_id', $company_id)->get();
          return view('report.employee_report',compact('employee'));
        }else{
          abort(redirect()->route('error'));
        }
    }



    public function appointment_details($emp_id)
    {
        $type = Auth::user()->user_type;
        if ($type == 'accountant') {
          $company_id = Auth::user()->company_id;
          $employee = Employee::with('blood','genders','departments','religions','nationalities','maritals','presents','permanents','designations')->where('company_id', $company_id)->where('emp_id', $emp_id)->first();
          $salary = NumConvert::word($employee->salary_start);
          return view('report.appointment_details',compact('employee','salary'));
        }else{
          abort(redirect()->route('error'));
        }
    }
    
    
    
    // stock report function
       
    public function stock_report()
    {
        $company_id = Auth::user()->company_id;
        $productall = Product_stock_view::with('product')->where('company_id', $company_id)->paginate(50);  
        $type = Product_type::where('company_id', $company_id)->get();
        $total_taka = Purchase_details_view::where('company_id', $company_id)->where('countdown_qty','>',0)->where(function ($query) {
              $query->where('purchase_type', 'opening_stock')
                    ->orWhere('purchase_type', 'local');
          })->sum(DB::raw('countdown_qty * purchase_price'));

        $total_convert = Purchase_details_view::where('company_id', $company_id)->where('countdown_qty','>',0)->where('purchase_type', 'foreign')->sum(DB::raw('countdown_qty * (currency_rate_bdt * purchase_price)'));
        
        $total_taka += $total_convert;

        return view('report.stock_report',compact('productall', 'total_taka','type','company_id'));
    }


        /// product location function
    public function product_location(Request $request)
    {
        
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $location = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('qty' ,'>',0)->distinct('house_no')->get('house_no');
        
         foreach ($location as $key => $war) {
            $qty = Location_detail::where('product_id', $product_id)->where('house_no', $war->house_no)->sum('qty');
         
              echo '<div class="row collapsed bg-secondary border-bottom border-white text-white"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
                  <div class="col-md-4 p-2">
                      '. $war->warehouse->warehouse_name .'
                  </div>
                  <div class="col-md-6 p-2">
                      '. $war->warehouse->address .'
                  </div>
                  <div class="col-md-2 p-2">
                      '. $qty .'
                  </div>
                </div>


                <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                  <div class="card-body">';
                    $room = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('house_no', $war->house_no)->where('qty' ,'>',0)->get();

                      echo '<div class="row bg-info">
                        <div class="col-md-3 p-2 font-weight-bold ">
                          Room No
                        </div>
                        <div class="col-md-3 p-2 font-weight-bold ">
                            Rack No
                        </div>
                        <div class="col-md-3 p-2 font-weight-bold ">
                            Qty
                        </div>
                      </div>';

                    foreach ($room as $key => $data) {
                      echo '<div class="row">
                        <div class="col-md-3 p-2">
                          '. $data->room_no.'
                        </div>
                        <div class="col-md-3 p-2">';
                        if ($data->rack_no != null) {
                            echo $data->rack_no;
                        }else{
                            echo '--------';
                        }

                        echo '</div>
                        <div class="col-md-3 p-2">
                            '. $data->qty.'
                        </div>
                      </div>';
                    }
                    
                    
                  echo '</div>
                </div>';
         }

    }

        /// product location function
    public function product_serial(Request $request)
    {
        
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $product = Product::where('company_id', $company_id)->where('product_id', $product_id)->first();
        $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('qty' ,'>',0)->get();
        echo '<tr>
              <td>';
                if ( $product->sub_category->category->category_name == 'Inverter') {
                      echo  $product->sub_category->category->category_name.'<br>';                          
                }elseif($product->sub_category->sub_cat_name == $product->product_name){                        
                }else{
                    echo  $product->sub_category->sub_cat_name.'<br>';
                  }                  

                if( $product->name_type == 'Model'){
                      echo 'Model: '. $product->product_name;
                }                          
                elseif( $product->name_type == 'Size'){
                  echo 'Size: '. $product->product_name;
                }                          
                elseif( $product->name_type == 'Capacity'){
                  echo 'Capacity: '. $product->product_name;
                }
                    
                else{
                  echo  $product->product_name;
                }

                echo $product->description;

              echo '</td>
              <td>';
          foreach ($serial as $key => $data) {

           if ($data == 'S0') {
              echo '';
             break;
           }else{
            echo '"<span class="serial_sel" >'.$data->product_sl.'</span>", ';
           }
          }
        echo '</td></tr>';

    }


    /// invoice report
    public function invoice_report()
    {      
        $company_id = Auth::user()->company_id;
        $invoice = Purchase_master::where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->orderBy('created_at', 'desc')->get();
        return view('report.invoice_report',compact('invoice'));
    }



    public function print_purchase_check(Request $request)
    {      
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $data = [];
      $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      if ($master->checked == 1) {     
        if ($master->print < 3) {
          echo 1;
        }else{
          echo 0;
        }
      }else{
        echo 2;
      }
    }


    public function purchase_details($lot_no)
    {      
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $data['details'] = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      return view('report.purchase_details', $data);
    }

    

    public function print_purchase_count(Request $request)
    {      
        $company_id = Auth::user()->company_id;
        $lot_no = $request->lot_no;
        $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
        $print = ($master->print + 1);
        $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['print'=>$print]);
        echo 1;     

    }



    /// stock report details print
    public function stock_details()
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $product = Product_stock::where('company_id', $company_id)->where('status', 1)->where('qty', '>', 0)->get();
      return view('report.stock_report_details', compact('product'));
    }


    /// invoice report
    public function client_report()
    {
        $company_id = Auth::user()->company_id;
        $client = DB::table('factories')->where('company_id', $company_id)->get();
        return view('report.client_report',compact('client'));
    }


        /// invoice report
    public function client_report_details()
    {
        $company_id = Auth::user()->company_id;
        $client = DB::table('factories')->where('company_id', $company_id)->orderBy('company_name')->get();
        return view('report.client_report_details',compact('client'));
    }


      /// invoice product location
    public function invoice_product_location(Request $request)
    {
      
        $company_id = Auth::user()->company_id;
        $lot_no = $request->lot_no;
        $location = Location_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->where('qty' ,'>',0)->get();
        
         foreach ($location as $key => $war) {
            
              echo '<div class="row collapsed"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
                  <div class="col-md-3 p-2">
                      '. $war->product->product_name .'
                  </div>
                  <div class="col-md-3 p-2">
                      '. $war->warehouse->warehouse_name .'
                  </div>
                  <div class="col-md-3 p-2">
                      '. $war->warehouse->address .'
                  </div>
                  <div class="col-md-3 p-2">
                      '. $war->qty .'
                  </div>
                </div>

  
                <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                  <div class="card-body">';

                      echo '<div class="row">
                        <div class="col-md-3 p-2 font-weight-bold ">
                          Room No
                        </div>
                        <div class="col-md-3 p-2 font-weight-bold ">
                            Rack No
                        </div>
                        <div class="col-md-3 p-2 font-weight-bold ">
                            Qty
                        </div>
                      </div>';

                      echo '<div class="row">
                        <div class="col-md-3 p-2">
                          '. $war->room_no.'
                        </div>
                        <div class="col-md-3 p-2">';
                        if ($war->rack_no != null) {
                            echo $war->rack_no;
                        }else{
                            echo '--------';
                        }

                        echo '</div>
                        <div class="col-md-3 p-2">
                            '. $war->qty.'
                        </div>
                      </div>';
                    
                    
                  echo '</div>
                </div>';
         }
    }





    /// money receipt function
    public function money_receipt_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['receipt'] = Money_receipt::where('company_id', $company_id)->orderBy('created_at', 'desc')->get();
      return view('report.receipt_report', $data);
    }



    /// receipt details function
    public function money_receipt_details($receipt_no)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
      $data['details'] = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->get();
      $data['convert'] = NumConvert::word($data['master']->amount);
      
      return view('report.receipt_details', $data);
    }



    public function money_receipt_print($receipt_no, $factory_id)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
      $data['details'] = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->get();
      $data['bill'] = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill');
                })->where('due_amount','>',0)->get();
      $data['old_bill'] = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->get(); 

      $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill');
                })->where('due_amount','>',0)->sum('due_amount');
      $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->sum('due_amount'); 
      $data['total_due'] = $bill + $old_bill;
      $data['convert'] = NumConvert::word($data['master']->amount);
      return view('report.receipt_details', $data);
    }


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
      if ($author_check->checked_by != null) {
        if ($author_check->print <= 3) {
          if ($total > 1) {
            echo 1;
          }else{
            echo 2;
          }
        }else{
          echo 3;
        }
      }else{
        echo 4;
      }
      
    }


    ///print_bill_count
    public function print_receipt_count(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $receipt_no = $request->receipt_no;
        $master = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
        $print = ($master->print + 1);
        $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update(['print'=>$print]);
        echo 1;

    }



    public function receipt_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $receipt_no = $request->receipt_no;
        $details = Money_receipt_detail::where('company_id', $company_id)->where('receipt_no', $receipt_no)->get();
        $master = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();

        echo '<p class="p-0 m-0 font-weight-bold " >Date:'.$master->receipt_date.' </p>
            <p class="p-0 m-0 font-weight-bold " >Receipt NO: '.$master->receipt_no.'</p>
            <p class="p-0 m-0 font-weight-bold " >Purpose: '.$master->purpose.'</p>                        
            <table class="table-striped table table-hover" >
              <thead>
                  <th>SL#</th>
                  <th>Date</th>
                  <th>Bill</th>
                  <th>Payment</th>
                  <th>Vat Deduct</th>
                  <th>Bad Debt</th>
              </thead>
              <tbody>';
        foreach ($details as $key => $value) {
          $bill = Bill_master::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
          if (!$bill) {
            $bill = Old_bill::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
          }
          echo '<tr>
                  <td>'.++$key.'</td>
                   <td>'.$bill->created_at->format("d-m-Y").'</td>
                   <td> <span onclick="single_bill_dtlsf(id)" class="bg-primary"  id="'.$value->bill_no.'" >'.$value->bill_no.'</span> </td>
                  <td class="text-right pr-2" >'.number_format($value->amount,2).'</td>
                  <td class="text-right pr-2" >'.number_format($value->vat_deduct,2).'</td>
                  <td class="text-right pr-2" >'.number_format($value->bad_debt,2).'</td>
                </tr>';
        }
        echo '</tbody>
              <tfoot class="font-weight-bold text-right" >
                <tr>
                  <td colspan="3" >Total:</td>
                  <td class="pr-2" >'.number_format($master->amount,2).'</td>
                  <td class="pr-2" >'.number_format($master->vat_deduct,2).'</td>
                  <td class="pr-2" >'.number_format($master->bad_debt,2).'</td>
                </tr>
              </tfoot>
              </table>
              <p class="p-0 m-0 font-weight-bold " >Payment type: '.$master->payment_type.'</p>';
              if ($master->payment_type == 'bank') {
                echo '<p class="p-0 m-0 font-weight-bold " >Bank: '.$master->bank.'</p>            
              <p class="p-0 m-0 font-weight-bold " >Check NO: '.$master->check_no.'</p>';
              }
              

    }


        /// invoice report
    public function supplier_report()
    {
        $company_id = Auth::user()->company_id;
        $supplier = Supplier::where('company_id', $company_id)->latest()->get();
        return view('report.supplier_report',compact('supplier'));
    }


            /// invoice report
    public function supplier_report_details()
    {
        $company_id = Auth::user()->company_id;
        $supplier = Supplier::where('company_id', $company_id)->get();
        return view('report.supplier_report_details', compact('supplier'));
    }



          /// purchase return report
    public function purchase_return_report()
    {
      $company_id = Auth::user()->company_id;
      $return = Purchase_return_master::where('company_id', $company_id)->get();
      return view('report.purchase_return_report', compact('return'));
    }

    /// purchase product  return detail show function
    public function purchase_return_show(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $pur_return_id = $request->pur_return_id;
      $master = Purchase_return_master::where('pur_return_id', $pur_return_id)->where('company_id', $company_id)->first();
      $details = Purchase_return_detail::where('pur_return_id', $pur_return_id)->where('company_id', $company_id)->get();
      echo '<h5>Supplier: '.$master->supplier->company_name.'</h5>
              <h5>Invoice No: '.$master->invoice_no.'</h5>
              <h5>Note: '.$master->note.'</h5>
              <table class="table table-hover table-striped table-bordered">
                <thead class="text-center" >
                  <th>SL#</th>
                  <th>Description</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Amount</th>
                </thead>
                <tbody>';

                foreach ($details as $key => $data) {
                  $key = $key+1;
                  $serial = Purchase_return_product_serial::where('pur_return_id', $pur_return_id)->where('company_id', $company_id)->where('product_id', $data->product_id)->get();
                  echo '<tr>
                          <td>'.$key.'</td>
                          <td><p style="font-size: 14px; font-weight: bold;">';
                      if( $data->product->sub_category->category->category_name == 'Inverter'){
                            echo $data->product->sub_category->category->category_name;
                      }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){

                      }else{
                        echo $data->product->sub_category->sub_cat_name;
                      }
                      
                    echo '</p>';

                    if(strtolower($data->product->brand->brand_name) != 'any'){
                      echo '<p  style="font-size: 14px; font-weight: bold;">
                      Brand: '.$data->product->brand->brand_name.'
                      </p>';
                    }
                   
                    
                    
                    echo '<p style="font-size: 14px; font-weight: bold; ">';
                      if($data->product->name_type == 'Model'){
                        echo 'Model: '.$data->product->product_name;
                      }elseif($data->product->name_type == 'Size'){
                        echo 'Size: '.$data->product->product_name;
                      }elseif($data->product->name_type == 'Capacity'){
                        echo 'Capacity: '.$data->product->product_name;
                      }else{
                        echo $data->product->product_name;
                      }
                      
                    echo '</p>
                    <div  style="font-size: 14px; font-weight: bold;">
                       '.$data->product->description .'
                    </div>';
                    if(count($serial) > 1){
                      echo '<p class="font-weight-bold">Serial:';
                        foreach($serial as $keysl=>$serial_dd){
                          
                          if($serial_dd->product_sl != 'S0'){
                             echo $serial_dd->product_sl;
                             if (count($serial) == $keysl+1){
                                
                             }else{
                              echo ', ';
                             }
        
                          }
                        }
                          
                        
                      echo '</p>';

                    }else{
                      foreach($serial as $keysl=>$serial_dd){
                          if($serial_dd->product_sl != 'S0'){
                             echo '<p class="font-weight-bold">Serial:'. $serial_dd->product_sl.'</p>';
                          }   
                      }
                        
                    }
                    
                    echo '</td>
                          <td class="align-middle " >'.$data->qty.' '.$data->product->product_unit.'</td>
                          <td class="align-middle text-right" >'.number_format($data->unit_price).'</td>
                          <td class="align-middle text-right" >'.number_format($data->total_amount).'</td>
                        </tr>';
                }
                echo '<tr class="text-right" >
                        <td colspan="4" >Grand Amount</td>
                        <td>'.number_format($master->total_amount).'</td>
                      </tr>
                </tbody>
              </table>';

    }



        /// purchase return print check
    public function print_pur_return_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $pur_return_id = $request->pur_return_id;
        $data = [];
        $master = Purchase_return_master::where('company_id', $company_id)->where('pur_return_id', $pur_return_id)->first();
           
        if ($master->print < 3) {
          echo 1;
        }else{
          echo 0;
        }
        
    }

        /// purchase return show
    public function purchase_return_details($pur_return_id)
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['master'] = Purchase_return_master::where('company_id', $company_id)->where('pur_return_id', $pur_return_id)->first();
        $data['details'] = Purchase_return_detail::where('company_id', $company_id)->where('pur_return_id', $pur_return_id)->get(); 
          
        return view('report.purchase_return_details', $data);
    }


        /// purchase return print count
    public function print_purchase_return_count(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $pur_return_id = $request->pur_return_id;
        $master = Purchase_return_master::where('company_id', $company_id)->where('pur_return_id', $pur_return_id)->first();
        $print = ($master->print + 1);
        $result = Purchase_return_master::where('company_id', $company_id)->where('pur_return_id', $pur_return_id)->update(['print'=>$print]);
        echo 1;
    }
    
    
    
    
     // category wise stock product search
    public function category_wise_search(Request $request)
    {
       $company_id = Auth::user()->company_id;
       $data = $request->all();

       if (isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ) {
          $result = Product_stock_view::with('product')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->get();
       }elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
          $result = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->get();

       }else{
          $result = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->get();
       }

        if (count($result) > 0) {
          foreach ($result as $key => $value) {

            $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

            $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

            $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'repair_stock')
                          ->orWhere('purchase_type', 'damage_stock');
                })->sum('countdown_qty');
            $sale_qty = $purchase - $stock;

            echo '<tr>
                <td>'.$value->product->sub_category->category->product_type->type_name.'</td>
                <td>
                    <p style="font-size: 14px; font-weight: bold;">';
                      if( $value->product->sub_category->category->category_name == 'Inverter'){
                            echo $value->product->sub_category->category->category_name;
                      }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){

                      }else{
                        echo $value->product->sub_category->sub_cat_name;
                      }
                      
                    echo '</p>';

                    if(strtolower($value->product->brand->brand_name) != 'any'){
                      echo '<p  style="font-size: 14px; font-weight: bold;">
                      Brand: '.$value->product->brand->brand_name.'
                      </p>';
                    }
                   
                    
                    
                    echo '<p style="font-size: 14px; font-weight: bold; ">';
                      if($value->product->name_type == 'Model'){
                        echo 'Model: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Size'){
                        echo 'Size: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Capacity'){
                        echo 'Capacity: '.$value->product->product_name;
                      }else{
                        echo $value->product->product_name;
                      }
                      
                    echo '</p>
                    <div  style="font-size: 14px; font-weight: bold;">
                       '.$value->product->description .'
                    </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product->product_unit.'
                </td>
                <td>'.$value->purchase_price.' tk</td>
                <td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>
                </td>

              </tr>';
          }
        }else{
          echo '<tr>
              <td class="text-center font-weight-bold" colspan="7" >Product not found!!!</td>
          </tr>';
        }
       

    }


         // stock product search with any key
    public function stock_product_search(Request $request)
    {
       $company_id = Auth::user()->company_id;
       $product = $request->product;


        $result = Product_stock_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$product.'%')->orWhere('sub_cat_name', 'LIKE', '%'.$product.'%')->orWhere('category_name', 'LIKE', '%'.$product.'%')->get();
       

        if (count($result) > 0) {
          foreach ($result as $key => $value) {

            $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

            $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

            $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'repair_stock')
                          ->orWhere('purchase_type', 'damage_stock');
                })->sum('countdown_qty');
            $sale_qty = $purchase - $stock;

            echo '<tr>
                <td>'.$value->product->sub_category->category->product_type->type_name.'</td>
                <td>
                    <p style="font-size: 14px; font-weight: bold;">';
                      if( $value->product->sub_category->category->category_name == 'Inverter'){
                            echo $value->product->sub_category->category->category_name;
                      }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){

                      }else{
                        echo $value->product->sub_category->sub_cat_name;
                      }
                      
                    echo '</p>';

                    if(strtolower($value->product->brand->brand_name) != 'any'){
                      echo '<p  style="font-size: 14px; font-weight: bold;">
                      Brand: '.$value->product->brand->brand_name.'
                      </p>';
                    }
                   
                    
                    
                    echo '<p style="font-size: 14px; font-weight: bold; ">';
                      if($value->product->name_type == 'Model'){
                        echo 'Model: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Size'){
                        echo 'Size: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Capacity'){
                        echo 'Capacity: '.$value->product->product_name;
                      }else{
                        echo $value->product->product_name;
                      }
                      
                    echo '</p>
                    <div  style="font-size: 14px; font-weight: bold;">
                       '.$value->product->description .'
                    </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product->product_unit.'
                </td>
                <td>'.$value->purchase_price.' tk</td>
                <td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>
                </td>

              </tr>';
          }
        }else{
          echo '<tr>
              <td class="text-center font-weight-bold" colspan="7" >Product not found!!!</td>
          </tr>';
        }
       

    }


    public function stock_product_serial_search(Request $request)
    {
       $company_id = Auth::user()->company_id;
       $serial = $request->serial;


        $result = Product_serial::where('company_id', $company_id)->where('product_sl', 'LIKE', '%'.$serial.'%')->where('status', 1)->groupBy('product_id')->get();
       

        if (count($result) > 0) {
          foreach ($result as $key => $value) {

            $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

            $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

            $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'repair_stock')
                          ->orWhere('purchase_type', 'damage_stock');
                })->sum('countdown_qty');
            $sale_qty = $purchase - $stock;

            echo '<tr>
                <td>'.$value->product->sub_category->category->product_type->type_name.'</td>
                <td>
                    <p style="font-size: 14px; font-weight: bold;">';
                      if( $value->product->sub_category->category->category_name == 'Inverter'){
                            echo $value->product->sub_category->category->category_name;
                      }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){

                      }else{
                        echo $value->product->sub_category->sub_cat_name;
                      }
                      
                    echo '</p>';

                    if(strtolower($value->product->brand->brand_name) != 'any'){
                      echo '<p  style="font-size: 14px; font-weight: bold;">
                      Brand: '.$value->product->brand->brand_name.'
                      </p>';
                    }
                   
                    
                    
                    echo '<p style="font-size: 14px; font-weight: bold; ">';
                      if($value->product->name_type == 'Model'){
                        echo 'Model: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Size'){
                        echo 'Size: '.$value->product->product_name;
                      }elseif($value->product->name_type == 'Capacity'){
                        echo 'Capacity: '.$value->product->product_name;
                      }else{
                        echo $value->product->product_name;
                      }
                      
                    echo '</p>
                    <div  style="font-size: 14px; font-weight: bold;">
                       '.$value->product->description .'
                    </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product->product_unit.'
                </td>
                <td>'.$value->purchase_price.' tk</td>
                <td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>
                </td>

              </tr>';
          }
        }else{
          echo '<tr>
              <td class="text-center font-weight-bold" colspan="7" >Product not found!!!</td>
          </tr>';
        }
       

    }
    
    
    
     // category wise stock product search
    public function category_wise_print(Request $request)
    {
       $company_id = Auth::user()->company_id;
       $data = $request->all();

       if (isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ) {
          $product = Product_stock_view::with('product')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->get();
       }elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
          $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->get();

       }elseif(isset($data['type_id']) && isset($data['category_id'])){
          $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->orderBy('brand_name')->get();

       }else{
          $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->get();
       }

       return view('report.stock_report_details', compact('product'));

       

    }
    
    
    
    
   

  // pending bill report functio start


    // pendig bill report function
    public function pending_bill_report($days)
    {
       $company_id = Auth::user()->company_id;
       $data = [];
       $date = Carbon\Carbon::today()->subDays($days);

       $data['old_bill'] = Old_bill::with('factory')->where('company_id', $company_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->groupBy('customer_id')->get();

       $data['bill'] = Bill_master::with('factory')->where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('created_at', '<=', date($date))->groupBy('customer_id')->get();
                
       $old_due = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->sum('due_amount');
       $due = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('created_at', '<=', date($date))->sum('due_amount');
       
       $data['total_due'] = $old_due + $due;
       $data['company_id'] = $company_id;
       $data['days'] = $days;
       $data['client'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
       return view('report.pending_bill_report', $data);
    }





    ///bill product details show function
    public function pending_bill_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $factory_id = $request->factory_id;
      $date = Carbon\Carbon::today()->subDays($request->bill_days);

      $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount', '>',0)->where('status', 0)->where('date', '<=', date($date))->orderBy('date')->get();

        $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
          $query->where('bill_type', 'new_bill')
          ->orWhere('bill_type', 'repair_bill')
          ->orWhere('bill_type', 'software_setup_purpose');
        })->where('bill_date', '<=', date($date))->orderBy('bill_date')->get();

        $sl = 0;
        foreach ($old_bill as $key => $value) {
          echo '<tr>
            <td>'.++$sl.'</td>
            <td onclick="single_bill_dtlsf(id)" id="'.$value->bill_no.'" ><span class="bg-success p-1" >'.$value->bill_no.'</span></td>
            <td>'.date('F d,Y', strtotime($value->date)).'</td>
            <td class="text-right pr-2" >'.number_format($value->grand_amount,2).'</td>
            <td class="text-right pr-2" >'.number_format($value->paid_amount,2).'</td>
            <td class="text-right pr-2" >'.number_format($value->due_amount,2).'</td>
          </tr>';
        }

        foreach ($bill as $key => $value) {
          echo '<tr>
            <td>'.++$sl.'</td>
            <td onclick="single_bill_dtlsf(id)" id="'.$value->bill_no.'" ><span class="bg-success p-1" >'.$value->bill_no.'</span></td>
            <td>'.date('F d, Y', strtotime($value->bill_date)).'</td>
            <td class="text-right pr-2" >'.number_format($value->grand_amount,2).'</td>
            <td class="text-right pr-2" >'.number_format($value->paid_amount,2).'</td>
            <td class="text-right pr-2" >'.number_format($value->due_amount,2).'</td>
          </tr>';
        }
    }


    //// pending bill search function
    public function pending_bill_search(Request $request)
    {
       
        $company_id = Auth::user()->company_id;
        $data = $request->all();

        if (isset($data['factory_id']) && isset($data['bill_days'])) {
          $date = Carbon\Carbon::today()->subDays($data['bill_days']);
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->orderBy('date')->sum('due_amount');
          $factory = Client::where('customer_id', $data['factory_id'])->first();
          $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
            $query->where('bill_type', 'new_bill')
            ->orWhere('bill_type', 'repair_bill')
            ->orWhere('bill_type', 'software_setup_purpose');
          })->where('created_at', '<=', date($date))->orderBy('created_at')->sum('due_amount');
         
          $due = $old_bill + $bill;
          echo '<div class="col-md-12">
            <h4 class="text-right" >Total Due Amount:'. number_format($due,2) .'</h4>
          </div>
          <div class="col-md-12 ">
            <table class="table table-striped" id="billResultTable" >
              <thead>
                <th>SL#</th>
                <th>Factory</th>
                <th>Due Amount</th>
                <th>Action</th>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>          
                  <td>
                    '.$factory->company_name.'
                    <input type="hidden" class="factory_show'.$data['factory_id'].'" value="'.$factory->company_name.'" >
                    <input type="hidden" class="bill_days'.$data['factory_id'].'" value="'.$data['bill_days'].'" >
                  </td>
                  <td>'.number_format($due,2).'</td>
                  <td>
                    <button type="button" class="btn btn-sm btn-primary" onclick="detailsf(id)" id="'.$data['factory_id'].'" >Details</button>
                    <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf(id)" id="'.$data['factory_id'].'" ></i> 
                  </td>
                </tr>
              </tbody>
            </table>
          </div>';

        }elseif(isset($data['factory_id'])){
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where('due_amount', '>',0)->where('status', 0)->orderBy('date')->sum('due_amount');
           $factory = Client::where('customer_id', $data['factory_id'])->first();
           $bill = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
              $query->where('bill_type', 'new_bill')
              ->orWhere('bill_type', 'repair_bill')
              ->orWhere('bill_type', 'software_setup_purpose');
            })->orderBy('created_at')->sum('due_amount');
           
           $due = $old_bill + $bill;
           echo '<div class="col-md-12">
              <h4 class="text-right" >Total Due Amount:'. number_format($due,2) .'</h4>
            </div>
            <div class="col-md-12 ">
            <table class="table table-striped" id="billResultTable" >
              <thead>
                <th>SL#</th>
                <th>Factory</th>
                <th>Due Amount</th>
                <th>Action</th>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>          
                  <td>
                    '.$factory->company_name.'
                    <input type="hidden" class="factory_show'.$data['factory_id'].'" value="'.$factory->company_name.'" >
                    <input type="hidden" class="bill_days'.$data['factory_id'].'" value="0" >
                  </td>
                  <td>'.number_format($due,2).'</td>
                  <td>
                    <button type="button" class="btn btn-sm btn-primary" onclick="detailsf(id)" id="'.$data['factory_id'].'" >Details</button>
                    <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf(id)" id="'.$data['factory_id'].'" ></i> 
                  </td>
                </tr>
              </tbody>
            </table>
          </div>';
        }elseif(isset($data['bill_days'])){
          $date = Carbon\Carbon::today()->subDays($data['bill_days']);
          $old_bill = Old_bill::with('factory')->where('company_id', $company_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->groupBy('customer_id')->get();

          $bill = Bill_master::with('factory')->where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
              $query->where('bill_type', 'new_bill')
                      ->orWhere('bill_type', 'repair_bill')
                      ->orWhere('bill_type', 'software_setup_purpose');
            })->where('created_at', '<=', date($date))->groupBy('customer_id')->get();
          $sl = 0;
          $old_due = Old_bill::where('company_id', $company_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->sum('due_amount');
          $due = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('created_at', '<=', date($date))->sum('due_amount');
          $total_due = $old_due + $due;

          echo '<div class="col-md-12">
              <h4 class="text-right" >Total Due Amount:'. number_format($total_due,2) .'</h4>
            </div>
            <div class="col-md-12 ">
            <table class="table table-striped" id="billResultTable" >
              <thead>
                <th>SL#</th>
                <th>Factory</th>
                <th>Due Amount</th>
                <th>Action</th>
              </thead>
              <tbody>';

              foreach($old_bill as $key=>$data){
                $check = Bill_master::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where(function ($query) {
                      $query->where('bill_type', 'new_bill')
                            ->orWhere('bill_type', 'repair_bill')
                            ->orWhere('bill_type', 'software_setup_purpose');
                  })->where('due_amount', '>',0)->where('created_at', '<=', date($date))->where('status', 0)->get();

                $old_amount = Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->sum('due_amount');
                
                if(count($check) == 0){
                  echo '<tr>   
                    <td>'. ++$sl .'</td>
                    <td>
                      '. $data->factory->company_name .'
                        <input type="hidden" class="factory_show'. $data->customer_id .'" value="'. $data->factory->company_name .'" >
                    </td>
                    <td class="text-right pr-2" >'. number_format($old_amount,2) .'</td>
                    <td>
                      <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('. $data->customer_id .')" >Details</button>
                      <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf('. $data->customer_id .')" ></i> 
                    </td>

                  </tr>';
                }
              }

              foreach($bill as $key=>$data){    
                $new_amount = Bill_master::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where(function ($query) {
                      $query->where('bill_type', 'new_bill')
                            ->orWhere('bill_type', 'repair_bill')
                            ->orWhere('bill_type', 'software_setup_purpose');
                  })->where('created_at', '<=', date($date))->sum('due_amount');
                $old_amount = Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount', '>',0)->where('status', 0)->where('created_at', '<=', date($date))->sum('due_amount');
                $due_amount = $new_amount + $old_amount;  

                echo '<tr>   
                  <td>'. ++$sl .'</td>  
                  <td>
                    '. $data->factory->company_name .'
                    <input type="hidden" class="factory_show'. $data->customer_id .'" value="'. $data->factory->company_name .'" >
                    <input type="hidden" class="bill_days'. $data->customer_id .'" value="'. $data['bill_days'] .'" >
                  </td>
                  <td class="text-right pr-2" >'. number_format($due_amount,2) .'</td>
                  <td>
                    <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('.$data->customer_id.')" >Details</button>
                    <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf('. $data->customer_id .')" ></i> 
                  </td>
                </tr>';
                
              }
          echo '</tbody>
            </table>
          </div>';

        }else{
          echo 0;
        }

      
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
    public function pending_bill_printall()
    {
        $company_id = Auth::user()->company_id;

       $old_bill = Bill_master::with('factory')->where('company_id', $company_id)->groupBy('customer_id')->where('due_amount','>',0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->get();
       $total_due = 0;
       return view('report.pending_bill_print', compact('old_bill','total_due'));
    }
    
    
    
                // pending bill print function
    public function pending_bill_report_print()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['bill'] = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->groupBy('customer_id')->get();
      $data['old_bill'] = Old_bill::where('company_id', $company_id)->groupBy('customer_id')->where('due_amount','>',0)->get(); 

      $bill = Bill_master::where('company_id', $company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('due_amount','>',0)->sum('due_amount');
      $old_bill = Old_bill::where('company_id', $company_id)->where('due_amount','>',0)->sum('due_amount'); 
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

          echo '
              <div class="row" >
                <div class="col-md-12 text-right">
                  <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $master->bill_no .'" style="font-size: 10px;" >Print</button>
                </div>
                <div class="col-md-8">
                  <h5>Bill No: '.$master->bill_no.'</h5>
                  <h5>Challan No: '.$master->challan->challan_no.'</h5>
                  <h5>Factory: '.$master->factory->company_name.'('.$master->factory->location.')</h5>';
                  if ($master->supplier_id) {
                    echo '<h5>Supplier: '.$master->supplier->company_name.'</h5>';
                  }
                echo '</div>
                <div class="col-md-4">
                  <h5>Date: '.$master->bill_date.'</h5>
                  <h5>Bill Type: '.$type.'</h5>
                  <h5>Note: '.$master->note.'</h5>
                </div>
              </div>

                <table class="table table-hover table-striped">
                  <thead>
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

                    echo '<tr>
                            <td>'.$key.'</td>
                            <td><p class="font-weight-bold">';
                              if ( $value->product->sub_category->category->category_name == 'Inverter') {
                              echo  $value->product->sub_category->category->category_name;                          
                              }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                              }else{
                                  echo  $value->product->sub_category->sub_cat_name;
                              }
                              echo '</p><p>';  

                              if( $value->product->name_type == 'Model'){
                                    echo 'Model: '. $value->product->product_name;
                              }                          
                              elseif( $value->product->name_type == 'Size'){
                                echo 'Size: '. $value->product->product_name;
                              }                          
                              elseif( $value->product->name_type == 'Capacity'){
                                echo 'Capacity: '. $value->product->product_name;
                              }
                                  
                              else{
                                echo  $value->product->product_name;
                              }


                              echo '</p>
                                <div  class="font-weight-bold">';
                              echo $value->product->description;
                              echo '</div>';

                          if(count($serial) > 1){
                            echo '<p class="font-weight-bold">Serial:';
                              foreach($serial as $keysl=>$serial_dd){
                                if($serial_dd->product_sl != 'S0'){
                                  echo $serial_dd->product_sl; 
                                  if ($keysl == count($serial)-1) {
                                    echo '';
                                  }else{
                                    echo ', ';
                                  }
                                }
                              }
                            echo '</p>';
                          }else{
                            foreach($serial as $keysl=>$serial_dd){
                                if($serial_dd->product_sl != 'S0'){
                                  echo  '<p class="font-weight-bold">Serial:'.$serial_dd->product_sl.'</p>';
                                }
                            }
                          }                         


                      echo '</td>
                            <td>'.$value->product->brand->brand_name.'</td>
                            <td>'.$value->qty.' '.$value->product->product_unit.'</td>
                            <td>'.number_format($value->unit_price,2).'</td>
                            <td>'.number_format($value->total_price,2).'</td>
                          </tr>';
                  }
                  echo '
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
            echo '<table class="table table-hover table-striped">
                <thead>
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
    }
    
    
        // pending bill print function
    public function pending_bill_print($factory_id)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->where('customer_id', $factory_id)->first();

      $data['bill'] = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->get();
      $data['old_bill'] = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->get(); 

      $bill = Bill_master::where('company_id', $company_id)->where('customer_id', $factory_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('status', 0)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                          ->orWhere('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose');
                })->where('due_amount','>',0)->sum('due_amount');
      $old_bill = Old_bill::where('company_id', $company_id)->where('customer_id', $factory_id)->where('due_amount','>',0)->sum('due_amount'); 
      $data['total_due'] = $bill + $old_bill;
      return view('report.pening_bill_print', $data);
    }

      // pending bill report function end



      // product reorder 
    public function product_reorder_report()
    {
       $data = [];
       $company_id = Auth::user()->company_id;
       $data['company_id'] = $company_id;
       $data['reorder'] = Purchase_details_view::with('product')->where('company_id', $company_id)->where(function($query){
                $query->where('purchase_type','opening_stock')
                ->orWhere('purchase_type', 'local')
                ->orWhere('purchase_type', 'foreign');
            })->where('countdown_qty','>',0)->groupBy('product_id')->get('product_id');
       $data['sl'] = 0;
       return view('report.product_reorder_report',$data);
    }


    
    
    
    
    
    
    
    











}
