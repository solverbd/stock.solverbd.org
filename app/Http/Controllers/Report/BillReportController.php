<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Bill_product_serial;
use App\Model\Old_bill;
use App\Model\Client;
use App\Model\Product_type;
use App\Model\Product_view;
use App\Model\Bill_manual_detail;
use App\Model\Challan_master;
use App\Model\Requisition_master;
use App\Model\Employee;

use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
use NumConvert;
use DB;
use Picqer;
class BillReportController extends Controller
{

    // number to convert word 
    public function numberToWordConvert($number)
    {
      $my_number = $number;
  
      if (($number < 0) || ($number > 999999999)) 
      { 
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
  
      if ($Kt) 
      { 
          $res .= $this->numberToWordConvert($Kt) . " Koti "; 
      } 
      if ($Gn) 
      { 
          $res .= $this->numberToWordConvert($Gn) . " Lacs"; 
      } 
  
      if ($kn) 
      { 
          $res .= (empty($res) ? "" : " ") . 
              $this->numberToWordConvert($kn) . " Thousand"; 
      } 
  
      if ($Hn) 
      { 
          $res .= (empty($res) ? "" : " ") . 
              $this->numberToWordConvert($Hn) . " Hundred"; 
      } 
  
      $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
          "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
          "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
          "Nineteen"); 
      $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
          "Seventy", "Eigthy", "Ninety"); 
  
      if ($Dn || $n) 
      { 
          if (!empty($res)) 
          { 
              $res .= " and "; 
          } 
  
          if ($Dn < 2) 
          { 
              $res .= $ones[$Dn * 10 + $n]; 
          } 
          else 
          { 
              $res .= $tens[$Dn]; 
  
              if ($n) 
              { 
                  $res .= "-" . $ones[$n]; 
              } 
          } 
      } 
  
      if (empty($res)) 
      { 
          $res = "zero"; 
      } 
  
      return $res; 
  
    }
  
  
    //// bill report function  start
    public function bill_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      if(Auth::user()->user_type == 'management'){
        $data['bill'] = Bill_master::where('company_id', $company_id)->where('count', date('Y-m'))->latest()->get();
      }else{
        $data['bill'] = Bill_master::where('company_id', $company_id)->where('count', date('Y-m'))->latest()->where('authorization_type', 'general')->get();
      }
      $data['employees'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('last_name')->where('status',1)->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      return view('report.bill_report', $data);        
    }




    /// bill details function
    public function bill_print($bill_no,$carried_by)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Bill_master::with('factory','challan','payment','delivery','requisition','currency_info','products')->where('company_id', $company_id)->where('bill_no', $bill_no)->first();
      $data['manual'] = Bill_manual_detail::where('company_id', $company_id)->where('bill_no', $bill_no)->get();
      $data['convert'] = $this->numberToWordConvert($data['master']->grand_amount);
      $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
      $data['barcode'] = $generator->getBarcode($bill_no,$generator::TYPE_CODE_128); 
      foreach($data['master']->products as $key => $val){          
        $data['details'][$key]['product_unit'] = $val->product_unit;
        $data['details'][$key]['product_name'] = $val->product_name;
        $data['details'][$key]['name_type'] = $val->name_type;
        $data['details'][$key]['description'] = $val->description;
        $data['details'][$key]['category_name'] = $val->category_name;
        $data['details'][$key]['sub_cat_name'] = $val->sub_cat_name;
        $data['details'][$key]['brand_name'] = $val->brand_name;
        if ($data['master']->currency_info->currency == 'EUR') {
          $data['details'][$key]['unit_price'] = number_format($val->unit_price, 2, ',', '.');
          $data['details'][$key]['total_price'] = number_format($val->unit_price * $val->qty, 2, ',', '.');
        }else{
          $data['details'][$key]['unit_price'] = number_format($val->unit_price,2);
          $data['details'][$key]['total_price'] = number_format($val->unit_price * $val->qty,2);
        }    
        $data['details'][$key]['qty'] = $val->qty;
        $data['details'][$key]['warranty'] = $val->warranty;        
        $data['details'][$key]['product_sl'] = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $val->bill_no)->where('product_id', $val->product_id)->get();
        if (count($data['manual'])>0) {
          $manual = Bill_manual_detail::where('company_id', $company_id)->where('product_id', $val->product_id)->where('bill_no', $bill_no)->first();
          $data['details'][$key]['ml_type'] = $manual->type;
          $data['details'][$key]['ml_brand'] = $manual->brand;
          $data['details'][$key]['ml_model'] = $manual->model;
          $data['details'][$key]['ml_origin'] = $manual->origin;
          $data['details'][$key]['ml_description'] = $manual->description;
        }
      }
      if ($carried_by != 0) {
        Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['carried_by'=>$carried_by, 'carried_time'=>Carbon::now()]);
      }
      return view('report.bill_details', $data);
    }


            /// bill detaisl
    public function print_bill_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $data = [];
      $master = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->first();
      if(0 == $master->investment){
        $this->billInvestment($bill_no,$company_id);
      }
      if ($master->approved_by != Null) {     
        if ($master->print < 3 && $master->carried_by == Null) {
          return 3;
        }elseif($master->print < 3){
          return 1;
        }elseif(Auth::user()->user_type == 'management'){
          return 1;
        }else{
          return 0;
        }
      }else{
        return 2;
      }  
    }
    
    
    // bill investment status check and update for profict distribution
    public function billInvestment($bill_no,$company_id)
    {
      $isInvest = Bill_product_serial::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_no',$bill_no)->count(); 
      if($isInvest){
        Bill_master::where(['company_id'=>$company_id, 'bill_no'=>$bill_no])->update(['investment'=>1]);
      }      
    }


    ///print_bill_count
    public function print_bill_count(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $master = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->first();
      $print = ($master->print + 1);
      $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['print'=>$print]);
      return 1;
    }


    ///bill product details show function
    public function bill_show(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $bill_no = $request->bill_no;
        $master = Bill_master::with('requisition','challan','factory','supplier','currency_info','refer','prepared','checked','carried','payment','delivery')->where('company_id', $company_id)->where('bill_no', $bill_no)->first();
        $details = Bill_detail::where('company_id', $company_id)->where('bill_no', $bill_no)->get();  
        if($master->bill_type == 'warranty_purpose_bill'){
          $type = 'Warranty Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'repair_bill'){
          $type = 'Return & Repair Bill Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 1;
        }else if($master->bill_type == 'repair_warranty_purpose_bill'){
          $type = 'Repair Warranty Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'return_purpose_bill'){
          $type = 'Return Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'test_purpose_bill'){
          $type = 'Test Purpose(Returnable).';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'warranty_purpose_replacement'){
          $type = 'Warranty Purpose Replacement';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'backup_purpose'){
          $type = 'Backup Purpose(Returnable).';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'software_setup_purpose'){
          $type = 'Software Setup Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 1;
        }else if($master->bill_type == 'gift_purpose_bill'){
          $type = 'Gift Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else if($master->bill_type == 'return_to_supplier'){
          $type = 'Product Return To Supplier Challan';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 0;
        }else{
          $type = 'New Bill Purpose.';
          $work_order_no = $master->requisition->work_order_no;
          $bill = 1;
        }     
        $challans = $master->challan->toArray();
        $challan_nos = array_column($challans,'challan_no');

        $result = '<div class="row" >
            <div class="col-md-8">
              <h6>Bill No: '.$master->bill_no.'</h6>
              <h6>Challan No: '.implode(', ',$challan_nos).'</h6>
              <h6>Factory: '.ucwords(strtolower($master->factory->company_name)).'('.ucwords(strtolower($master->factory->location)).')</h6>';
              if ($master->supplier_id) {
                $result .= '<h6>Supplier: '.ucwords(strtolower($master->supplier->company_name)).'</h6>';
              }
            $result .= '</div>
            <div class="col-md-4">
              <h6>Date: '.date('F d, Y', strtotime($master->bill_date)).'</h6>
              <h6>Bill Type: '.$type.'</h6>
              <h6>Requisition No: '.$master->req_no.'</h6>              
              <h6>P.O No: '.$work_order_no.'</h6>              
            </div>
            <div class="col-md-12"><h6>Note: '.$master->note.'</h6></div>
            <div class="col-md-12"><h6>Refer By: ';
            if (isset($master->refer)) {
              $result .= ucwords(strtolower($master->refer->first_name)).' '.ucwords(strtolower($master->refer->last_name));
            }else{
              $result .= '-----';
            }
            $result .='</h6></div>
          </div>

          <table class="table table-hover table-striped">
            <thead class="bg-primary text-center" >
              <th class="align-middle" >SL#</th>
              <th class="align-middle" >Description</th>
              <th class="align-middle" >Brand</th>
              <th class="align-middle" >Quantity</th>
              <th class="align-middle" >Return Qty</th>
              <th class="align-middle" >Sell Price <br> ('. $master->currency_info->currency .')</th>
              <th class="align-middle" >Discount <br> ('. $master->currency_info->currency .')</th>
              <th class="align-middle" >Total Amount <br> ('. $master->currency_info->currency .')</th>
            </thead>
            <tbody>';
            foreach ($details as $key => $value) {
              $key = $key+1;
              $serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $value->bill_no)->where('product_id', $value->product_id)->get();

              $result .= '<tr>
                <td class="px-1" >'.$key.'</td>
                <td class="px-1" >

                  <p class="font-weight-bold">';
                    if ( $value->product->sub_category->category->category_name == 'Inverter') {
                      $result .=  $value->product->sub_category->category->category_name;                          
                    }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                    }else{
                      $result .=  $value->product->sub_category->sub_cat_name;
                    }

                    $result .= '</p>
                      <p>'; 

                    if( $value->product->name_type == 'Model'){
                          $result .= 'Model: '. $value->product->product_name;
                    }elseif( $value->product->name_type == 'Size'){
                      $result .= 'Size: '. $value->product->product_name;
                    }elseif( $value->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $value->product->product_name;
                    }else{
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
              if ($value->qty>1) {
                $plural = 's';
              }else{
                $plural = '';
              }
              if ($value->return_qty>1) {
                $pluralr = 's';
              }else{
                $pluralr = '';
              }
              $result .= '</td>
                <td class="px-1" >'.$value->product->brand->brand_name.'</td>
                <td class="px-1" >'.$value->qty.' '.$value->product->product_unit.$plural.'</td>
                <td class="px-1" >'.$value->return_qty.' '.$value->product->product_unit.$pluralr.'</td>
                <td class="px-1 text-right" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($value->sell_price,2, ',', '.');
                  }else{
                    $result .= number_format($value->sell_price,2);
                  }
                $result .= '</td>
                <td class="px-1 text-right" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($value->discount,2, ',', '.');
                  }else{
                    $result .= number_format($value->discount,2);
                  }
                $result .= '</td>
                <td class="px-1 text-right" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($value->total_price,2, ',', '.');
                  }else{
                    $result .= number_format($value->total_price,2);
                  }
                $result .= '</td>
              </tr>';
            }
            $result .= '
              <tr class="font-weight-bold text-right py-1" >
                <td colspan="7" class="text-right py-1" >Total Amount:</td>
                <td class="px-1 py-1" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($master->total_amount,2, ',', '.');
                  }else{
                    $result .= number_format($master->total_amount,2);
                  }
                $result .= '</td>
              </tr>

              <tr class="font-weight-bold text-right py-1" >
                <td colspan="7" class="text-right py-1" >Total Discount:</td>
                <td class="px-1 py-1" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($master->discount,2, ',', '.');
                  }else{
                    $result .= number_format($master->discount,2);
                  }
                $result .= '</td>
              </tr>

              <tr class="font-weight-bold text-right py-1" >
                <td colspan="7" class="text-right py-1 text-capitalize" >'.strtoupper(str_replace("_", " ", $master->vat_type)).'('.$master->vat.'%):</td>
                <td class="px-1 py-1" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($master->vat_amount,2, ',', '.');
                  }else{
                    $result .= number_format($master->vat_amount,2);
                  }
                $result .= '</td>
              </tr>

              <tr class="font-weight-bold text-right py-1" >
                <td colspan="7" class="text-right py-1" >Grand Amount:</td>
                <td class="px-1 py-1" >';
                  if ($master->currency_info->currency == 'EUR') {
                    $result .= number_format($master->grand_amount,2, ',', '.');
                  }else{
                    $result .= number_format($master->grand_amount,2);
                  }
                $result .= '</td>
              </tr>';
              if ($bill) {
                $result .= '<tr class="font-weight-bold text-right py-1" >
                  <td colspan="7" class="text-right py-1" >Paid Amount:</td>
                  <td class="px-1 py-1" >';
                    if ($master->currency_info->currency == 'EUR') {
                      $result .= number_format($master->paid_amount,2, ',', '.');
                    }else{
                      $result .= number_format($master->paid_amount,2);
                    }
                  $result .= '</td>
                </tr>';
                if ($master->vat_deduct > 0) {
                  $result .= '<tr class="font-weight-bold text-right py-1" >
                    <td colspan="7" class="text-right py-1" >VAT Deduct:</td>
                    <td class="px-1 py-1" >';
                      if ($master->currency_info->currency == 'EUR') {
                        $result .= number_format($master->vat_deduct,2, ',', '.');
                      }else{
                        $result .= number_format($master->vat_deduct,2);
                      }
                    $result .= '</td>
                  </tr>
                  <tr class="font-weight-bold text-right py-1" >
                    <td colspan="7" class="text-right py-1" >Bad Debt:</td>
                    <td class="px-1 py-1" >';
                      if ($master->currency_info->currency == 'EUR') {
                        $result .= number_format($master->bad_debt,2, ',', '.');
                      }else{
                        $result .= number_format($master->bad_debt,2);
                      }
                    $result .= '</td>
                  </tr>';
                }
                if ($master->bad_debt > 0) {
                  $result .= '<tr class="font-weight-bold text-right py-1" >
                    <td colspan="7" class="text-right py-1" >VAT Deduct:</td>
                    <td class="px-1 py-1" >';
                      if ($master->currency_info->currency == 'EUR') {
                        $result .= number_format($master->vat_deduct,2, ',', '.');
                      }else{
                        $result .= number_format($master->vat_deduct,2);
                      }
                    $result .= '</td>
                  </tr>
                  <tr class="font-weight-bold text-right py-1" >
                    <td colspan="7" class="text-right py-1" >Bad Debt:</td>
                    <td class="px-1 py-1" >';
                      if ($master->currency_info->currency == 'EUR') {
                        $result .= number_format($master->bad_debt,2, ',', '.');
                      }else{
                        $result .= number_format($master->bad_debt,2);
                      }
                    $result .= '</td>
                  </tr>';
                }                
                $result .= '<tr class="font-weight-bold text-right py-1" >
                  <td colspan="7" class="text-right py-1" >Due Amount:</td>
                  <td class="px-1 py-1" >';
                    if ($master->currency_info->currency == 'EUR') {
                      $result .= number_format($master->due_amount,2, ',', '.');
                    }else{
                      $result .= number_format($master->due_amount,2);
                    }
                  $result .= '</td>
                </tr>';
              }              
            $result .= '</tbody>
          </table>

          <h5>Terms and Condition:</h5>
          <h6>1. Payment Option: '.$master->payment->payment.' </h6>
          <h6>2. Delivery Condition: '.$master->delivery->delivery.' </h6>
          <h6>3. If deduct any amount for VAT or TAX purpose, please attach the vat or tax copy with bill.</h6>
          <h6>4. Account Name: SOLVER</h6>
          <h6>5. Client has to provide its BIN no.</h6>
          <p class="text-capitalize font-weight-bold p-1">Bill Document Status: ';
            if ($bill) {
              if (isset($master->document)) {
                $result .= '<span class="bg-primary text-white d-inline-block">Bill Document Received</span>
                  <a href="/'.$master->document.'" target="_blank" class="bg-primary d-inline-block ml-2">Preview The Document</a>';
              }else{
                $result .= '<span class="bg-danger text-white">Bill Document Pending</span>';
              }
            }
          $result .= '</p>
          <p class="text-capitalize font-weight-bold p-1">Work Order Document: 
            <a href="/'.$master->requisition->work_order_image.'" target="_blank" class="bg-primary d-inline-block ml-2">Preview The Work Order</a>              
          </p>
          <div class="row text-dark">
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Prepared By</span>
                <br>
                <span class="d-inline-block text-uppercase">'.strtolower($master->prepared->first_name).' '.strtolower($master->prepared->last_name).'</span>
                <br>
                <span class="d-inline-block text-uppercase">'.$master->created_at->format('M d,Y h:i:s a').'</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Checked By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->checked)){ 
                    $result .= strtolower($master->checked->first_name).' '.strtolower($master->checked->last_name);
                  }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if ($master->checked_time) {
                    $result .= $master->checked_time->format('M d,Y h:i:s a');
                  }
                $result .= '</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Authorized By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->approved)){ 
                    $result .= strtolower($master->approved->first_name).' '.strtolower($master->approved->last_name);
                  }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if ($master->approved_time) {
                    $result .= $master->approved_time->format('M d,Y h:i:s a');
                  }
                $result .= '</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Carried By</span>
                <br>
                <span class="d-inline-block text-uppercase ">';
                  if(isset($master->carried)){ 
                    $result .= strtolower($master->carried->first_name).' '.strtolower($master->carried->last_name);
                  }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if ($master->carried_time) {
                    $result .= $master->carried_time->format('M d,Y h:i:s a');
                  }
                $result .= '</span>
              </p>
            </div>
          </div>';
        return $result;
    }

    /// bill product search function
    public function bill_product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();

      $products = Product_view::where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('type_id', $data['type_id'])->get();
      $result = '';
      $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
        <thead class="text-center bg-primary" >
          <tr>                   
            <th>No#</th>
            <th style="width: 100px;" >Bill No</th>
            <th style="width: 100px;" >Bill Date</th>
            <th>Client</th>
            <th>Total_Amount</th>
            <th>Vat</th>
            <th>Grand_Amount</th>                    
            <th>Note</th>                    
            <th>Status</th>                    
            <th>Action</th>                    
          </tr>
        </thead>
        <tbody class="all_data">';
      if (count($products)>0) {
        $sl = 1;
        foreach ($products as $key => $product) {
          $details = Bill_detail::with('master')->where('company_id', $company_id)->where('product_id', $product->product_id)->get();       
          foreach ($details as $key => $value) {
            $bill = $value->bill_no;
            $id = "'$bill'";
            if ($value->master->authorization_type == 'confidencial') {
              if (Auth::user()->user_type == 'management') {
                $result .= '<tr>                      
                  <td class="px-1" >'.$sl++.'</td>
                  <td class="px-1" >'.$value->bill_no.'</td>
                  <td class="px-1" >'.date('F d, Y', strtotime($value->master->bill_date)).'</td>
                  <td class="px-1" >'.$value->master->factory->company_name.'</td>
                  <td class="px-1" >'.number_format($value->master->total_amount,2).'</td>
                  <td class="px-1" >'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
                  <td class="px-1" >'.number_format($value->master->grand_amount,2).'</td>
                  <td class="px-1" >'.$value->master->note.'</td>
                  <td class="px-1" >';

                    if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                    }elseif(isset($value->master->checked_by)){
                      $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                    }else{
                      $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                    }

                    if($value->master->edit_status == 'open'){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                    }else{
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                    }
                    if($value->master->bill_type == 'repair_bill' || $value->master->bill_type == 'software_setup_purpose' ||  $value->master->bill_type == 'new_bill'){
                      if($value->master->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                    }
                  $result .= '</td>
                  <td class="px-1" >
                    <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" >
                      <i class="fa fa-print" ></i>
                    </button>
                    <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')"  >
                      <i class="fa fa-eye" ></i>
                    </button>'; 
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'locked'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                  }
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'open'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                  }
                  $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                  </td>
                </tr>';
              }
            }else{
              $result .= '<tr>                      
                <td class="px-1" >'.$sl++.'</td>
                <td class="px-1" >'.$value->bill_no.'</td>
                <td class="px-1" >'.date('F d, Y', strtotime($value->master->bill_date)).'</td>
                <td class="px-1" >'.$value->master->factory->company_name.'</td>
                <td class="px-1" >'.number_format($value->master->total_amount,2).'</td>
                <td class="px-1" >'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
                <td class="px-1" >'.number_format($value->master->grand_amount,2).'</td>
                <td class="px-1" >'.$value->master->note.'</td>
                <td class="px-1" >';
                  if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                  }elseif(isset($value->master->checked_by)){
                    $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                  }else{
                    $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                  }

                  if($value->master->edit_status == 'open'){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                  }else{
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                  }

                  if($value->master->bill_type == 'repair_bill' || $value->master->bill_type == 'software_setup_purpose' ||  $value->master->bill_type == 'new_bill'){
                    if($value->master->document == Null){
                      $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                    }else{
                      $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                    }
                  }
                  $result .= '</td>
                  <td class="px-1" >
                    <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" >
                      <i class="fa fa-print" ></i>
                    </button>
                    <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')" >
                      <i class="fa fa-eye" ></i>
                    </button>'; 
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'locked'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                  }
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'open'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                  }
                  $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                </td>
              </tr>';
            }
          }
        }
      }else{
        $result .= '<tr><td colspan="10" class="text-capitalize text-center font-weight-bold" >Bill Not Found!!!</td></tr>';
      }

      $result .= '</tbody>
      </table>';

      return $result;
      
    }


    /// bill product serial search function
    public function bill_product_serial(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product_sl = $request->product_sl;
        $product = Bill_product_serial::with('master')->where('company_id', $company_id)->where('product_sl', $product_sl)->get();
        $result = '';
        $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
          <thead class="text-center bg-primary" >                 
              <th>No#</th>
              <th style="width: 100px;" >Bill No</th>
              <th style="width: 100px;" >Bill Date</th>
              <th>Factory</th>
              <th>Total_Amount</th>
              <th>Vat</th>
              <th>Grand_Amount</th>                    
              <th>Note</th>                    
              <th>Status</th>                    
              <th>Action</th>    
          </thead>
          <tbody class="all_data">';
        if (count($product) > 0) { 
          foreach ($product as $key => $value) {
            $bill = $value->master->bill_no;
            $id = "'$bill'";
            if ($value->master->authorization_type == 'confidencial') {
                if(Auth::user()->user_type == 'management'){
                  $result .= '<tr>                      
                  <td class="px-1" >'.++$key.'</td>
                  <td class="px-1" >'.$value->master->bill_no.'</td>
                  <td class="px-1" >'.date('F d, Y', strtotime($value->master->bill_date)).'</td>
                  <td class="px-1" >'.$value->master->factory->company_name.'</td>
                  <td class="px-1" >'.number_format($value->master->total_amount,2).'</td>
                  <td class="px-1" >'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
                  <td class="px-1" >'.number_format($value->master->grand_amount,2).'</td>
                  <td class="px-1" >'.$value->master->note.'</td>
                  <td class="px-1" >';

                    if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                    }elseif(isset($value->master->checked_by)){
                      $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                    }else{
                      $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                    }


                    if($value->master->edit_status == 'open'){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                    }else{
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                    }

                    if($value->master->bill_type == 'repair_bill' || $value->master->bill_type == 'software_setup_purpose' ||  $value->master->bill_type == 'new_bill'){
                      if($value->master->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                    }
                  $result .= '</td>
                    <td class="px-1" >
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')"  style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button>'; 
                    if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'locked'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                    }
                    if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'open'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                    }
                    $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                    </td>
                  </tr>';
                }
            }else{
              $result .= '<tr>                      
                <td class="px-1" >'.++$key.'</td>
                <td class="px-1" >'.$value->master->bill_no.'</td>
                <td class="px-1" >'.date('F d, Y', strtotime($value->master->bill_date)).'</td>
                <td class="px-1" >'.$value->master->factory->company_name.'</td>
                <td class="px-1" >'.number_format($value->master->total_amount,2).'</td>
                <td class="px-1" >'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
                <td class="px-1" >'.number_format($value->master->grand_amount,2).'</td>
                <td class="px-1" >'.$value->master->note.'</td>
                <td class="px-1" >';

                  if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                  }elseif(isset($value->master->checked_by)){
                    $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                  }else{
                    $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                  }


                  if($value->master->edit_status == 'open'){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                  }else{
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                  }

                  if($value->master->bill_type == 'repair_bill' || $value->master->bill_type == 'software_setup_purpose' ||  $value->master->bill_type == 'new_bill'){
                    if($value->master->document == Null){
                      $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                    }else{
                      $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                    }
                  }
                $result .= '</td>
                  <td class="px-1" >
                    <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" style="font-size: 10px;" >
                      <i class="fa fa-print" ></i>
                    </button>
                    <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')"  style="font-size: 10px;" >
                      <i class="fa fa-eye" ></i>
                    </button>'; 
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'locked'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                  }
                  if(isset($value->master->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->master->edit_status == 'open'){
                    $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                  }
                  $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                </td>
              </tr>';
            }
          }           
        }else{
          $result .= '<tr><td colspan="10" class="text-capitalize text-center font-weight-bold" >Bill Not Found!!!</td></tr>';
        }
          $result .= '</tbody>
        </table>';

        return $result;

    }
    
    
    
        /// bill search with po no  function
    public function bill_search_with_po(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $work_order_no = $request->po_no;
        $product = Requisition_master::with('bill')->where('company_id', $company_id)->where('work_order_no', $work_order_no)->get();
        $result = '';
        $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
          <thead class="text-center bg-primary" >                 
              <th>No#</th>
              <th style="width: 100px;" >Bill No</th>
              <th style="width: 100px;" >Bill Date</th>
              <th>Factory</th>
              <th>Total_Amount</th>
              <th>Vat</th>
              <th>Grand_Amount</th>                    
              <th>Note</th>                    
              <th>Status</th>                    
              <th>Action</th>    
          </thead>
          <tbody class="all_data">';
        if (count($product) > 0) { 
          foreach ($product as $key => $value) {            
            if (isset($value->bill)) {
              foreach($value->bill as $key=>$billMaster){
                $bill = $billMaster->bill_no;
                $id = "'$bill'";
                $result .= '<tr>                      
                  <td class="px-1" >'.++$key.'</td>
                  <td class="px-1" >'.$billMaster->bill_no.'</td>
                  <td class="px-1" >'.date('F d, Y', strtotime($billMaster->bill_date)).'</td>
                  <td class="px-1" >'.$billMaster->factory->company_name.'</td>
                  <td class="px-1" >'.number_format($billMaster->total_amount,2).'</td>
                  <td class="px-1" >'.$billMaster->vat_amount.'('.$billMaster->vat.'%)</td>
                  <td class="px-1" >'.number_format($billMaster->grand_amount,2).'</td>
                  <td class="px-1" >'.$billMaster->note.'</td>
                  <td class="px-1" >';
                    if(isset($billMaster->checked_by) && isset($billMaster->approved_by)){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                    }elseif(isset($billMaster->checked_by)){
                      $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                    }else{
                      $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                    }


                    if($billMaster->edit_status == 'open'){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                    }else{
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                    }

                    if($billMaster->bill_type == 'repair_bill' || $billMaster->bill_type == 'software_setup_purpose' ||  $billMaster->bill_type == 'new_bill'){
                      if($billMaster->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                    }
                  $result .= '</td>
                    <td class="px-1" >
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')"  style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button>'; 
                    if(isset($billMaster->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $billMaster->edit_status == 'locked'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                    }
                    if(isset($billMaster->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $billMaster->edit_status == 'open'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                    }
                    $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                  </td>
                </tr>';
              }
            }
          }
        }else{
          $result .= '<tr><td colspan="10" class="text-capitalize text-center font-weight-bold" >Bill Not Found!!!</td></tr>';
        }
         $result .= '</tbody>
        </table>';
        return $result;

    }



    // bill factory search function
    public function bill_factory_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");

        if (Auth::user()->user_type == 'management') {
          if (isset($request->date) && isset($request->bill_type) && isset($request->factory_id)) {
            $bill_type = $request->bill_type;
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('bill_type', $bill_type)->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->date) && isset($request->bill_type)){
            $bill_type = $request->bill_type;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', $bill_type)->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif (isset($request->date) && isset($request->factory_id)) {
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->bill_type) && isset($request->factory_id)) {
            $bill_type = $request->bill_type;
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('bill_type', $bill_type)->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->bill_type)){
            $bill_type = $request->bill_type;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', $bill_type)->orderBy('created_at', 'desc')->get();
          }elseif (isset($request->factory_id)) {
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->orderBy('created_at', 'desc')->get();
          }else{
            $master = Bill_master::with('factory')->where('company_id',$company_id)->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }
        }else{
          if (isset($request->date) && isset($request->bill_type) && isset($request->factory_id)) {
            $bill_type = $request->bill_type;
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('bill_type', $bill_type)->where('authorization_type', 'general')->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->date) && isset($request->bill_type)){
            $bill_type = $request->bill_type;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', $bill_type)->where('authorization_type', 'general')->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif (isset($request->date) && isset($request->factory_id)) {
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('authorization_type', 'general')->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->bill_type) && isset($request->factory_id)) {
            $bill_type = $request->bill_type;
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('authorization_type', 'general')->where('bill_type', $bill_type)->orderBy('created_at', 'desc')->get();
          }elseif(isset($request->bill_type)){
            $bill_type = $request->bill_type;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', $bill_type)->where('authorization_type', 'general')->orderBy('created_at', 'desc')->get();
          }elseif (isset($request->factory_id)) {
            $factory_id = $request->factory_id;
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('authorization_type', 'general')->orderBy('created_at', 'desc')->get();
          }else{
            $master = Bill_master::with('factory')->where('company_id',$company_id)->where('authorization_type', 'general')->whereBetween('bill_date', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
          }
        }        
        $result = '';  
        $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
          <thead class="text-center bg-primary" >                  
              <th>No#</th>
              <th style="width: 100px;" >Bill No</th>
              <th style="width: 100px;" >Bill Date</th>
              <th>Factory</th>
              <th>Total</th>
              <th>Vat</th>
              <th>Net</th>                    
              <th>Note</th>                    
              <th>Status</th>                    
              <th>Action</th>             
          </thead>
          <tbody class="all_data">';
            if (count($master)) {
              foreach ($master as $key => $value) {
                $id = "'$value->bill_no'";
                $result .= '<tr>                      
                  <td class="px-1" >'.++$key.'</td>
                  <td class="px-1" >'.$value->bill_no.'</td>
                  <td class="px-1" >'.date('F d, Y', strtotime($value->bill_date)).'</td>
                  <td class="px-1" >'.$value->factory->company_name.'</td>
                  <td class="px-1" >'.number_format($value->total_amount,2).'</td>
                  <td class="px-1" >'.$value->vat_amount.'('.$value->vat.'%)</td>
                  <td class="px-1" >'.number_format($value->grand_amount,2).'</td>
                  <td class="px-1" >'.$value->note.'</td>
                  <td class="px-1" >';

                    if(isset($value->checked_by) && isset($value->approved_by)){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                    }elseif(isset($value->checked_by)){
                      $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                    }else{
                      $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                    }


                    if($value->edit_status == 'open'){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                    }else{
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                  
                    }
                    if($value->bill_type == 'repair_bill' || $value->bill_type == 'software_setup_purpose' ||  $value->bill_type == 'new_bill'){
                      if($value->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                    }
                  $result .= '</td>
                    <td class="px-1" >
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('.$id.')" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('.$id.')"  style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button>'; 
                    if(isset($value->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->edit_status == 'locked'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Click for Unlock the Bill" >Unlock</span>';
                    }
                    if(isset($value->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $value->edit_status == 'open'){
                      $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"   title="Click for Lock the Bill" >Lock</span>';
                    }
                    $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>
                  </td>
                </tr>';
              }
            }else{
              $result .= '<tr><td colspan="10" class="text-capitalize text-center font-weight-bold" >Bill Not Found!!!</td></tr>';
            }
          $result .= '</tbody>
        </table>';
      
        return $result;
    }
    // bill report function end






    // bill unlock funciton
    public function bill_unlock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['edit_status'=>'open']);        
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }


        // bill unlock funciton
    public function bill_lock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['edit_status'=>'locked']);
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }


    // bill document upload function
    public function bill_document_upload(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $image = $request->file('image');
      $bill_no = $request->bill_no;
      if ($image) {
        $image_name = str_random(4);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $bill_no.'-'.$image_name.'.'.$ext;
        $upload_path = "images/bill/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['document'=>$image_url, 'updated_at'=>Carbon::now()]);
          Toastr::success('File has been successfully uploaded!', 'Success');
          return back();
        }else{
          Toastr::warning('File Upload fail!!', 'Fail');
          return back();
        }        
      }else{
        Toastr::warning('Your selected file is not file! Please try again!', 'Fail');
        return back();
      }      
    }






    
}
