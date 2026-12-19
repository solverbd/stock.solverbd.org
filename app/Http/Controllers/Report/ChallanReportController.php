<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Challan_master;
use App\Model\Challan_detail;
use App\Model\Bill_product_serial;
use App\Model\Client;
use App\Model\Product_type;
use App\Model\Product_view;
use App\Model\Bill_manual_detail;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Supplier;
use App\Model\Product_sale_view;
use App\Model\Purchase_master;
use App\Model\Requisition_detail;
use App\Model\Workshop_bill_master;
use App\Model\Workshop_bill_product_detail;
use App\Model\Workshop_bill_detail;
use App\Model\Employee;
use App\Model\Requisition_master;

use Carbon\Carbon;
use Auth;
use Picqer;
use Toastr;
class ChallanReportController extends Controller
{  


  // challan report start

        /// challan report function
    public function challan_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      if (Auth::user()->user_type == 'management') {
        $data['challan'] = Challan_master::with('factory')->where('company_id', $company_id)->where('count',date('Y-m'))->latest()->get();
      }else{
        $data['challan'] = Challan_master::with('factory')->where('company_id', $company_id)->where('count',date('Y-m'))->where('authorization_type', 'general')->latest()->get();
      }      
      $data['employees'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('last_name')->where('status',1)->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      return view('report.challan_report', $data);
    }

        /// challan detail function
    public function challan_print($challan_no,$carried_by)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $master = Challan_master::with('products','factory')->where('company_id', $company_id)->where('challan_no', $challan_no)->first();
      $data['master'] = $master;
      $data['manual'] = Bill_manual_detail::where('company_id', $company_id)->where('bill_no', $master->bill_no)->get();
      $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
      $data['barcode'] = $generator->getBarcode($challan_no,$generator::TYPE_CODE_128);          
      foreach($master->products as $key => $val){
        $data['details'][$key]['product_unit'] = $val->product_unit;
        $data['details'][$key]['product_name'] = $val->product_name;
        $data['details'][$key]['name_type'] = $val->name_type;
        $data['details'][$key]['description'] = $val->description;
        $data['details'][$key]['category_name'] = $val->category_name;
        $data['details'][$key]['sub_cat_name'] = $val->sub_cat_name;
        $data['details'][$key]['brand_name'] = $val->brand_name;
        $data['details'][$key]['qty'] = $val->qty;
        $data['details'][$key]['warranty'] = $val->warranty;
        $data['details'][$key]['product_sl'] = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $val->bill_no)->where('challan_no', $val->challan_no)->where('product_id', $val->product_id)->get();

        if (count($data['manual'])>0) {
            $manual = Bill_manual_detail::where('company_id', $company_id)->where('product_id', $val->product_id)->where('bill_no', $master->bill_no)->first();
            $data['details'][$key]['ml_type'] = $manual->type;
            $data['details'][$key]['ml_brand'] = $manual->brand;
            $data['details'][$key]['ml_model'] = $manual->model;
            $data['details'][$key]['ml_origin'] = $manual->origin;
            $data['details'][$key]['ml_description'] = $manual->description;
        }        
      }
      if ($carried_by != 0) {
        Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['carried_by'=>$carried_by, 'carried_time'=>Carbon::now()]);
      }
      return view('report.challan_details', $data);
    }


    public function print_challan_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $challan_no = $request->challan_no;
      $data = [];
      $master = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->first();
      if ($master->authorized != null) {     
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


    ///print_challan_count
    public function print_challan_count(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $challan_no = $request->challan_no;
        $master = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->first();
        $print = ($master->print + 1);
        $result = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['print'=>$print]);
        return 1;
    }


    ///challan details show function
    public function challan_show(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $challan_no = $request->challan_no;
        $master = Challan_master::with('Bill')->where('company_id', $company_id)->where('challan_no', $challan_no)->first();
        $details = Challan_detail::where('company_id', $company_id)->where('challan_no', $challan_no)->get();
        if ($master->challan_type == 'new_bill') {
          $type = 'Bill Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'repair_bill'){
          $type = 'Repair Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'warranty_purpose_bill'){
          $type = 'Warranty Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'repair_warranty_purpose_bill'){
          $type = 'Repair Warranty Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'return_purpose_bill'){
          $type = 'Return Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'test_purpose_bill'){
          $type = 'Test Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'warranty_purpose_replacement'){
          $type = 'Warranty purpose Replacement Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'backup_purpose'){
          $type = 'Backup Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }elseif($master->challan_type == 'software_setup_purpose'){
          $type = 'Software Setup Purpose Challan';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }else{
          $type = '';
          $work_order_no = $master->Bill->requisition->work_order_no;
        }          
        $result = '';
        $result .= '<h6>Challan No: '.$master->challan_no.'  
          <span class="pl-5 ml-5">Bill No: '.$master->bill_no.'</span>
          <span class="float-right" >Challan Date: '.date('F d, Y', strtotime($master->challan_date)).'</span>
        </h6>
          <h6 class="text-capitalize" >Customer: '.strtolower($master->factory->company_name).' ('.strtolower($master->factory->location).')</h6>
          <h6>Challan Type: '.$type.'</h6>
          <h6>P.O No: '.$work_order_no.'</h6>
          <h6>Requisition No: '.$master->bill->req_no.'</h6> 
          <table class="table table-hover table-striped">
            <thead class="text-center bg-primary" >
              <th>SL</th>
              <th>Description</th>
              <th>Brand</th>
              <th>Warranty</th>
              <th>Quantity</th>
            </thead>
            <tbody>';
            foreach ($details as $key => $value) {
              $key = $key+1;
              $serial = Bill_product_serial::where('company_id', $company_id)->where('challan_no', $value->challan_no)->where('product_id', $value->product_id)->get();
              $result .= '<tr>
                <td>'.$key.'</td>
                <td>';
                  $result .= '<p class="font-weight-bold">';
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
                if ($value->qty>1) {
                  $plural = 's';
                }else{
                  $plural = '';
                }
                $result .= '</td>
                <td>'.$value->product->brand->brand_name.'</td>
                <td>'.$value->warranty.'</td>
                <td>'.$value->qty.' '.$value->product->product_unit.$plural.'</td>
              </tr>';
            }
            $result .= '
            </tbody>
          </table>';

          $result .= '<p class="text-capitalize font-weight-bold p-1">Challan Document Status: ';
            if (isset($master->document)) {
              $result .= '<span class="bg-primary text-white d-inline-block">Challan Document Received</span>
                <a href="/'.$master->document.'" target="_blank" class="bg-primary d-inline-block ml-2">Preview The Document</a>';
            }else{
              $result .= '<span class="bg-danger text-white">Challan Document Pending</span>';
            }
          $result .= '</p>
          <div class="row font-weight-bold">
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark" >Prepared By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                if(isset($master->prepared)){ 
                  $result .= strtolower($master->prepared->first_name).' '.strtolower($master->prepared->last_name);
                }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">'.$master->created_at->format('M d,Y h:i:s a').'</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark" >Checked By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->checked)){ 
                    $result .= strtolower($master->checked->first_name).' '.strtolower($master->checked->last_name);
                  }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if ($master->Bill->checked_time) {
                    $result .= $master->Bill->checked_time->format('M d,Y h:i:s a');
                  }
                $result .= '</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark" >Authorized By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->approved)){ 
                    $result .= strtolower($master->approved->first_name).' '.strtolower($master->approved->last_name);
                  }
                $result .= '</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if ($master->Bill->approved_time) {
                    $result .= $master->Bill->approved_time->format('M d,Y h:i:s a');
                  }
                $result .= '</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark" >Carried By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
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
      // challan report function end


       /// challan product search function
    public function challan_product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();

      $products = Product_view::where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('type_id', $data['type_id'])->get();
      $result = '';
      $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
        <thead class="text-center bg-primary" >
          <th>SL#</th>
          <th>Challan No</th>
          <th>Bill No</th>
          <th>Challan Date</th>
          <th>Factory</th>                   
          <th>Status</th>                   
          <th>Action</th> 
        </thead>
        <tbody class="all_data">';
      if (count($products)>0) {
        $sl = 1;
        foreach ($products as $key => $product) {
          $details = Challan_detail::with('master')->where('company_id', $company_id)->where('product_id', $product->product_id)->get();
          foreach ($details as $key => $value) {
            $id = "'$value->challan_no'";
            if ($value->master->authorization_type == 'general') {
              $result .= '<tr>                      
                <td>'.$sl++.'</td>
                <td>'.$value->challan_no.'</td>
                <td>'.$value->bill_no.'</td>
                <td>'.date('F d, Y', strtotime($value->master->challan_date)).'</td>
                <td>'.$value->master->factory->company_name.'</td>
                <td>';

                  if(isset($value->master->checked_by) && isset($value->master->authorized)){
                    $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                  }elseif(isset($value->master->checked_by)){
                    $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                  }else{
                    $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                  }
                  if($value->master->document == Null){
                    $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                  }else{
                    $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                  }
                  if($value->master->edit_status == 'open'){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                  }else{
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                
                  }
                $result .= '</td>
                <td>
                  <button type="button" class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" >
                    <i class="fa fa-print" ></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" >
                    <i class="fa fa-eye" ></i>
                  </button> 
                  <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span> 
                  ';
                    if(isset($value->master->checked_by) && Auth::user()->user_type == 'management' && $value->master->edit_status == 'locked'){
                      $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                    }
                    if(isset($value->master->checked_by) && Auth::user()->user_type == 'management' && $value->master->edit_status == 'open'){
                      $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                    }
                  $result .= '</td>
              </tr>';
            }elseif(Auth::user()->user_type == 'management'){
              $result .= '<tr>                      
                <td>'.$sl++.'</td>
                <td>'.$value->challan_no.'</td>
                <td>'.$value->bill_no.'</td>
                <td>'.date('F d, Y', strtotime($value->master->challan_date)).'</td>
                <td>'.$value->master->factory->company_name.'</td>
                <td>';

                  if(isset($value->master->checked_by) && isset($value->master->authorized)){
                    $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                  }elseif(isset($value->master->checked_by)){
                    $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                  }else{
                    $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                  }
                  if($value->master->document == Null){
                    $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                  }else{
                    $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                  }
                  if($value->master->edit_status == 'open'){
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                  }else{
                    $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                
                  }
                $result .= '</td>
                <td>
                  <button type="button" class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" >
                    <i class="fa fa-print" ></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" >
                    <i class="fa fa-eye" ></i>
                  </button> 
                  <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span> ';
                  if(isset($value->master->checked_by) && Auth::user()->user_type == 'management' && $value->master->edit_status == 'locked'){
                    $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                  }
                  if(isset($value->master->checked_by) && Auth::user()->user_type == 'management' && $value->master->edit_status == 'open'){
                    $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                  }
                $result .= '</td>
              </tr>';
            }
            
          }
        }
      }else{
        $result .= '<tr><td colspan="7" class="text-capitalize text-center font-weight-bold" >Challan Not Found!!!</td></tr>';
      }

      $result .= '</tbody>
      </table>';

      return $result;
      
    }

        /// challan product serial search function
    public function challan_product_serial(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_sl = $request->product_sl;
      $product = Bill_product_serial::with('challan')->where('company_id', $company_id)->where('product_sl', $product_sl)->get();
      $result = '';
      if (count($product) > 0) {        
          $result .= '<table class="table table-hover table-striped table-bordered " id="searchTable">
          <thead class="text-center bg-primary" >
            <th>SL#</th>
            <th>Challan No</th>
            <th>Bill No</th>
            <th>Challan Date</th>
            <th>Factory</th>                   
            <th>Status</th>                   
            <th>Action</th>
            </thead>
          <tbody class="all_data">';
          if (count($product)) {
            foreach ($product as $key => $value) {
              $challan_no = $value->challan->challan_no;
              $id = "'$challan_no'";
              if($value->challan->authorization_type == 'general'){
                $result .= '<tr>                      
                    <td>'.++$key.'</td>
                    <td>'.$value->challan->challan_no.'</td>
                    <td>'.$value->challan->bill_no.'</td>
                    <td>'.date('F d, Y', strtotime($value->challan->challan_date)).'</td>
                    <td>'.$value->challan->factory->company_name.'</td>
                    <td>';
                      if(isset($value->challan->checked_by) && isset($value->challan->authorized)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                      }elseif(isset($value->challan->checked_by)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                      }else{
                        $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                      }
                      if($value->challan->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                      if($value->challan->edit_status == 'open'){
                        $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                      }else{
                        $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                
                      }
                    $result .= '</td>
                    <td>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" id="'.$value->challan->challan_no.'" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" id="'.$value->challan->challan_no.'"  style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button> 
                      <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>';
                      if(isset($value->challan->checked_by) && Auth::user()->user_type == 'management' && $value->challan->edit_status == 'locked'){
                        $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                      }
                      if(isset($value->challan->checked_by) && Auth::user()->user_type == 'management' && $value->challan->edit_status == 'open'){
                        $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                      }
                    $result .= ' </td>
                </tr>';
              }elseif(Auth::user()->user_type == 'management'){
                $result .= '<tr>                      
                    <td>'.++$key.'</td>
                    <td>'.$value->challan->challan_no.'</td>
                    <td>'.$value->challan->bill_no.'</td>
                    <td>'.date('F d, Y', strtotime($value->challan->challan_date)).'</td>
                    <td>'.$value->challan->factory->company_name.'</td>
                    <td>';
                      if(isset($value->challan->checked_by) && isset($value->challan->authorized)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                      }elseif(isset($value->challan->checked_by)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                      }else{
                        $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                      }
                      if($value->challan->document == Null){
                      $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                    }else{
                      $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                    }
                    $result .= '</td>
                    <td>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" id="'.$value->challan->challan_no.'" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" id="'.$value->challan->challan_no.'"  style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button> 
                      <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>';
                      if(isset($value->challan->checked_by) && Auth::user()->user_type == 'management' && $value->challan->edit_status == 'locked'){
                        $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                      }
                      if(isset($value->challan->checked_by) && Auth::user()->user_type == 'management' && $value->challan->edit_status == 'open'){
                        $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                      }
                    $result .= ' </td>
                </tr>';
              }
            }
          }else{
            $result .= '<tr><td colspan="7" class="text-capitalize text-center font-weight-bold" >Challan Not Found!!!</td></tr>';
          }
          $result .= '</tbody>
        </table>';
      }

      return $result;

    }

        /// bill search with po no  function
    public function challan_search_with_po(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $work_order_no = $request->po_no;
        $product = Requisition_master::with('bill')->where('company_id', $company_id)->where('work_order_no', $work_order_no)->get();
        $result = '';
        $result .= '<table class="table table-hover table-bordered table-striped" id="searchTable">
          <thead class="text-center bg-primary" >                  
              <th>SL#</th>
              <th>Challan No</th>
              <th>Bill No</th>
              <th>Challan Date</th>
              <th>Factory</th>                   
              <th>Status</th>                   
              <th>Action</th>             
          </thead>
          <tbody class="all_data">';
            if (count($product)) {
              foreach ($product as $key => $value) {
                $challan_no = $value->bill->challan->challan_no;
                $id = "'$challan_no'";
                $result .= '<tr>                      
                    <td>'.++$key.'</td>
                    <td>'.$challan_no.'</td>
                    <td>'.$value->bill->bill_no.'</td>
                    <td>'.date('F d, Y', strtotime($value->bill->bill_date)).'</td>
                    <td>'.$value->bill->factory->company_name.'</td>
                    <td>';

                      if(isset($value->bill->checked_by) && isset($value->bill->approved_by)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                      }elseif(isset($value->bill->checked_by)){
                        $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                      }else{
                        $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                      }
                      if($value->bill->challan->document == Null){
                        $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                      }else{
                        $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                      }
                      if($value->bill->challan->edit_status == 'open'){
                        $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                      }else{
                        $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                
                      }
                    $result .= '</td>
                    <td>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" style="font-size: 10px;" >
                        <i class="fa fa-print" ></i>
                      </button>
                      <button class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" style="font-size: 10px;" >
                        <i class="fa fa-eye" ></i>
                      </button> 
                      <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>';
                      if(isset($value->bill->challan->checked_by) && Auth::user()->user_type == 'management' && $value->bill->challan->edit_status == 'locked'){
                        $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                      }
                      if(isset($value->bill->challan->checked_by) && Auth::user()->user_type == 'management' && $value->bill->challan->edit_status == 'open'){
                        $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                      }
                    $result .= '</td>
                  </tr>';
              }
            }else{
              $result .= '<tr><td colspan="7" class="text-capitalize text-center font-weight-bold" >Challan Not Found!!!</td></tr>';
            }
         $result .= '</tbody>
        </table>';
        return $result;

    }


            /// challan factory search function
    public function challan_factory_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d"); 
      if(Auth::user()->user_type == 'management'){
        if (isset($request->date) && isset($request->challan_type) && isset($request->factory_id)) {
          $challan_type = $request->challan_type;
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('challan_type', $challan_type)->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif(isset($request->date) && isset($request->challan_type)){
          $challan_type = $request->challan_type;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('challan_type', $challan_type)->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif (isset($request->date) && isset($request->factory_id)) {
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif(isset($request->challan_type) && isset($request->factory_id)) {
          $challan_type = $request->challan_type;
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('challan_type', $challan_type)->latest()->get();
        }elseif(isset($request->challan_type)){
          $challan_type = $request->challan_type;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('challan_type', $challan_type)->latest()->get();
        }elseif (isset($request->factory_id)) {
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->latest()->get();
        }else{
          $master = Challan_master::with('factory')->where('company_id',$company_id)->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }
      }else{
        if (isset($request->date) && isset($request->challan_type) && isset($request->factory_id)) {
          $challan_type = $request->challan_type;
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('challan_type', $challan_type)->where('authorization_type', 'general')->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif(isset($request->date) && isset($request->challan_type)){
          $challan_type = $request->challan_type;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('challan_type', $challan_type)->where('authorization_type', 'general')->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif (isset($request->date) && isset($request->factory_id)) {
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('authorization_type', 'general')->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }elseif(isset($request->challan_type) && isset($request->factory_id)) {
          $challan_type = $request->challan_type;
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('challan_type', $challan_type)->where('authorization_type', 'general')->latest()->get();
        }elseif(isset($request->challan_type)){
          $challan_type = $request->challan_type;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('challan_type', $challan_type)->where('authorization_type', 'general')->latest()->get();
        }elseif (isset($request->factory_id)) {
          $factory_id = $request->factory_id;
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('authorization_type', 'general')->latest()->get();
        }else{
          $master = Challan_master::with('factory')->where('company_id',$company_id)->where('authorization_type', 'general')->whereBetween('challan_date', [$from_date, $to_date])->latest()->get();
        }
      }
      $result = '';           
      $result .= '<table class="table table-hover table-bordered table-striped" id="searchTable">
        <thead class="text-center bg-primary" >                  
            <th>SL#</th>
            <th>Challan No</th>
            <th>Bill No</th>
            <th>Challan Date</th>
            <th>Factory</th>                   
            <th>Status</th>                   
            <th>Action</th>             
        </thead>
        <tbody class="all_data">';
          if (count($master)) {
            foreach ($master as $key => $value) {
              $id = "'$value->challan_no'";
              $result .= '<tr>                      
                  <td>'.++$key.'</td>
                  <td>'.$value->challan_no.'</td>
                  <td>'.$value->bill_no.'</td>
                  <td>'.date('F d, Y', strtotime($value->challan_date)).'</td>
                  <td>'.$value->factory->company_name.'</td>
                  <td>';

                    if(isset($value->checked_by) && isset($value->authorized)){
                      $result .= '<span class="bg-primary mr-1 mb-1" >Authorized</span>';
                    }elseif(isset($value->checked_by)){
                      $result .= '<span class="bg-primary mr-1 mb-1" >Checked</span>';
                    }else{
                      $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                    }
                    if($value->document == Null){
                      $result .= '<br><span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>';
                    }else{
                      $result .= '<br><span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>';
                    }
                    if($value->edit_status == 'open'){
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>';
                    }else{
                      $result .= '<span class="bg-primary text-white mb-1 mr-1" >Locked</span>';                
                    }
                  $result .= '</td>
                  <td>
                    <button class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('.$id.')" >
                      <i class="fa fa-print" ></i>
                    </button>
                    <button class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('.$id.')" >
                      <i class="fa fa-eye" ></i>
                    </button> 
                    <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('.$id.')" ><i class="fa fa-upload" ></i></span>';
                    if(isset($value->checked_by) && Auth::user()->user_type == 'management' && $value->edit_status == 'locked'){
                      $result .= '<span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('.$id.')" >Unlock</span>';
                    }
                    if(isset($value->checked_by) && Auth::user()->user_type == 'management' && $value->edit_status == 'open'){
                      $result .= '<span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('.$id.')" >Lock</span>';
                    }
                  $result .= '</td>
                </tr>';
            }
          }else{
            $result .= '<tr><td colspan="7" class="text-capitalize text-center font-weight-bold" >Challan Not Found!!!</td></tr>';
          }
       $result .= '</tbody>
      </table>';

      return $result;
    }
    
    
    
    
        
        // warranty challan report function
    public function warranty_challan_report()
    {
      $company_id = Auth::user()->company_id;
      $data['suppliers'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->select('supplier_id','company_name')->get();
      $data['factories'] = Client::where('company_id', $company_id)->orderBy('company_name')->select('customer_id','company_name','location')->get();
      return view('report.warranty_challan_report', $data);
    }







        // //warranty challan filter function
    // public function warranty_challan_filter(Request $request)
    // {
    //   $company_id = Auth::user()->company_id;
    //   $from_date = date_format(date_create($request->from_date),"Y-m-d");
    //   $to_date = date_format(date_create($request->to_date),"Y-m-d");
    //   $report_type = $request->report_type;
    //   if ($report_type == 'warranty_challan') {
    //     $factories = Bill_master::with('factory')->where('company_id', $company_id)->where('product_delivery','office')->where(function($bill)
    //     {
    //       $bill->where('bill_type', 'warranty_purpose_bill')
    //         ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //         ->orwhere('bill_type', 'warranty_purpose_replacement');
    //     })->whereBetween('bill_date', [$from_date, $to_date])->groupBy('customer_id')->select('customer_id')->get();
    //     $result = '';
    //     $factory_purchase = 0;
    //     $actual_factory_purchase = 0;
    //     foreach ($factories as $key => $value) {
    //       $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where('product_delivery','office')->where(function($bill)
    //         {
    //           $bill->where('bill_type', 'warranty_purpose_bill')
    //           ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //           ->orwhere('bill_type', 'warranty_purpose_replacement');
    //         })->whereBetween('bill_date', [$from_date, $to_date])->where('customer_id', $value->customer_id)->latest()->get();
    //       $result .= '<table class="table table-hover table-bordered mb-4 table-striped factorytable" >
    //         <tr class="bg-info" >                   
    //           <td class="font-weight-bold text-capitalize" colspan="7" style="border: 1px solid;" ><span class="text-capitalize" >'.strtoupper($value->factory->company_name).' ('.strtoupper($value->factory->location).')</span></td> 
    //         </tr>
    //         <tr class="bg-primary font-weight-bold" >                   
    //           <td class="text-center align-middle" style="border: 1px solid;" >Challan</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >SL#</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Product</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Qty</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Purchase Price</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Purchase <br> Price(+2%)</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Invoice</td>  
    //         </tr>';
            
    //         $challan_purchase = 0;
    //         $actual_challan_purchase = 0;
    //         foreach ($bills as $key => $value) {
    //           $details = Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
    //           $actual_net_purchase = 0;
    //           $net_purchase = 0;
    //           foreach ($details as $keyd => $data) {
    //             if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //               $requ = Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
    //               $acutal_purchase = $requ->total_price;
    //               $purchase_price = round($requ->total_price +((2 * $requ->total_price)/100));
    //             }else{
    //               $purchase_price = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
    //               $acutal_purchase = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_purchase');
    //             }
                

    //             $incoices = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
    //             $result .= '<tr>';
    //               if ($keyd == 0) {
    //                 $result .= '<td rowspan="'.count($details).'" class="align-middle" style="border: 1px solid;">
    //                   Challan No:'.$value->challan->challan_no.' <br> Challan Date: '.$value->challan->challan_date.'
    //                   <br> <span class="text-capitalize" >'.str_replace('_', ' ', $value->bill_type).'</span>
    //                 </td>';
    //               }
    //               $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
    //               <td style="border: 1px solid;" >';
    //                 if ($data->product_detail->category_name == 'Inverter') {
    //                   $result .=  $data->product_detail->category_name.'<br>
    //                   Capacity: '.$data->product_detail->sub_cat_name.'<br>';                          
    //                 }elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name){                        
    //                 }else{
    //                   $result .=  $data->product_detail->sub_cat_name.'<br>'; 
    //                 } 

    //                 if( $data->product_detail->name_type == 'Model'){
    //                   $result .= 'Model: '. $data->product_detail->product_name.'<br>'; 
    //                 }elseif( $data->product_detail->name_type == 'Size'){
    //                   $result .= 'Size: '. $data->product_detail->product_name.'<br>'; 
    //                 }elseif( $data->product_detail->name_type == 'Capacity'){
    //                   $result .= 'Capacity: '. $data->product_detail->product_name.'<br>'; 
    //                 }else{
    //                   $result .=  $data->product_detail->product_name.'<br>'; 
    //                 }  
    //                 $result .= 'Brand: '.$data->product_detail->brand_name                       
    //               .'</td>
    //               <td style="border: 1px solid;" >'.$data->qty.'</td>
    //               <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
    //               <td style="border: 1px solid;" >'.number_format($purchase_price,2).'</td>
    //               <td style="border: 1px solid;">';
    //               foreach ($incoices as $key => $invo) {
    //                 $supp = Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
    //                 if(isset($supp->supplier)){
    //                   $result .= $supp->supplier->company_name.' - '.$invo->supplier_invoice.'<br>';
    //                 }else{
    //                   if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //                     $result .= 'Repair<br>';
    //                   }else{
    //                     $result .= 'Opening Stock<br>';
    //                   }
                      
    //                 }
    //               }
    //               $result .= '</td>
    //             </tr>';
    //             $net_purchase += $purchase_price;
    //             $actual_net_purchase += $acutal_purchase;
    //           }

    //           $result .= '<tr>
    //             <td colspan="4" style="border: 1px solid;" ><h6>Total Amount:</h6></td>
    //             <td style="border: 1px solid;"><h6>'.number_format($actual_net_purchase,2).'</h6></td>
    //             <td style="border: 1px solid;" ><h6>'.number_format($net_purchase,2).'</h6></td>
    //             <td style="border: 1px solid;" ></td>
    //           </tr>';
              
    //           $challan_purchase += $net_purchase;
    //           $actual_challan_purchase += $actual_net_purchase;
    //         }

    //         $result .= '<tr>
    //           <td colspan="4" style="border: 1px solid;" ><h6>Grand Amount Amount:<h6/></td>            
    //           <td style="border: 1px solid;" ><h6>'.number_format($actual_challan_purchase,2).'<h6/></td>
    //           <td style="border: 1px solid;" ><h6>'.number_format($challan_purchase,2).'<h6/></td>
    //           <td style="border: 1px solid;" ></td>
    //         </tr> ';

    //         $factory_purchase += $challan_purchase;
    //         $actual_factory_purchase += $actual_challan_purchase;
    //         $result .= '</tbody>
    //       </table>';
    //     }
    //     $result .= '<h3>Net Actual Purchase Amount: &nbsp;'.number_format(ceil($actual_factory_purchase),2).'</h3>
    //     <h3>Net Purchase Amount(+2%): &nbsp;'.number_format(ceil($factory_purchase),2).'</h3>';
    //   }else{
    //     $factories = Workshop_bill_master::with('factory')->where('company_id', $company_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->groupBy('factory_id')->select('factory_id')->get();
    //     $result = '';
    //     $factory_purchase = 0;
    //     $actual_factory_purchase = 0;
    //     foreach ($factories as $key => $value) {
    //       $bills =  Workshop_bill_master::with('supplier')->where('company_id', $company_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('factory_id', $value->factory_id)->where('bill_type','warranty_bill')->latest()->get();
    //       $result .= '<table class="table table-hover table-bordered mb-4 table-striped factorytable"  margin-bottom: 20px;" >
    //         <tr class="bg-info" >                   
    //           <td class="font-weight-bold text-capitalize" style="border: 1px solid;" colspan="6" ><span class="text-capitalize" >'.strtoupper($value->factory->company_name).' ('.strtoupper($value->factory->location).')</span></td> 
    //         </tr>
    //         <tr class="bg-primary font-weight-bold" >                   
    //           <td class="text-center align-middle" style="border: 1px solid;">Invoice</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >SL#</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Product</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Qty</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Repair Cost</td>
    //           <td class="text-center align-middle" style="border: 1px solid;" >Repair <br> Cost(+10%)</td>
    //         </tr>';
            
    //         $challan_purchase = 0;
    //         $actual_challan_purchase = 0;
    //         foreach ($bills as $key => $value) {
    //           $details = Workshop_bill_product_detail::with('product')->where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->get();           
    //           $actual_net_purchase = 0;
    //           $net_purchase = 0;
    //           if (count($details)) {
    //             foreach ($details as $keyd => $data) { 
    //               $acutal_purchase = ($data->total_cost + ((10 * $data->total_cost)/100));
    //               $result .= '<tr>';
    //                 if ($keyd == 0) {
    //                   $result .= '<td rowspan="'.count($details).'" class="align-middle" style="border: 1px solid;">
    //                     <span class="text-capitalize" >'.strtoupper($value->supplier->company_name).'</span><br>
    //                     Invoice No:'.$value->invoice_no.' <br> Invoice Date: '.$value->invoice_date.' 
    //                   </td>';
    //                 }
    //                 $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
    //                 <td style="border: 1px solid;">';
    //                   if ($data->product->category_name == 'Inverter') {
    //                     $result .=  $data->product->category_name.'<br>
    //                     Capacity: '.$data->product->sub_cat_name.'<br>';                          
    //                   }elseif($data->product->sub_cat_name == $data->product->product_name){                        
    //                   }else{
    //                     $result .=  $data->product->sub_cat_name.'<br>'; 
    //                   } 

    //                   if( $data->product->name_type == 'Model'){
    //                     $result .= 'Model: '. $data->product->product_name.'<br>'; 
    //                   }elseif( $data->product->name_type == 'Size'){
    //                     $result .= 'Size: '. $data->product->product_name.'<br>'; 
    //                   }elseif( $data->product->name_type == 'Capacity'){
    //                     $result .= 'Capacity: '. $data->product->product_name.'<br>'; 
    //                   }else{
    //                     $result .=  $data->product->product_name.'<br>'; 
    //                   }  
    //                   $result .= 'Brand: '.$data->product->brand_name                       
    //                 .'</td>
    //                 <td style="border: 1px solid;" >'.$data->qty.'</td>
    //                 <td style="border: 1px solid;" >'.number_format($data->total_cost,2).'</td>
    //                 <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
    //               </tr>';
    //               $net_purchase += $data->total_cost;
    //               $actual_net_purchase += $acutal_purchase;
    //             }
    //           }else{
    //             $details = Workshop_bill_detail::where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->get();
    //             foreach ($details as $keyd => $data) {   
    //               $acutal_purchase = ($data->total_cost + ((10 * $data->total_cost)/100));
                  
    //               $result .= '<tr>';
    //                 if ($keyd == 0) {
    //                   $result .= '<td style="border: 1px solid;" rowspan="'.count($details).'" class="align-middle">
    //                     <span class="text-capitalize" >'.strtoupper($value->supplier->company_name).'</span><br>
    //                     Invoice No:'.$value->invoice_no.' <br> Invoice Date: '.$value->invoice_date.' 
    //                   </td>';
    //                 }
    //                 $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
    //                 <td style="border: 1px solid;">'.$data->description.'</td>
    //                 <td style="border: 1px solid;" >'.$data->qty.'</td>
    //                 <td style="border: 1px solid;" >'.number_format($data->total_cost,2).'</td>
    //                 <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
    //               </tr>';
    //               $net_purchase += $data->total_cost;
    //               $actual_net_purchase += $acutal_purchase;
    //             }
    //           }

    //           $result .= '<tr>
    //             <td colspan="4" style="border: 1px solid;" ><h6>Total Amount:</h6></td>
    //             <td style="border: 1px solid;" ><h6>'.number_format($net_purchase,2).'</h6></td>
    //             <td style="border: 1px solid;" ><h6>'.number_format($actual_net_purchase,2).'</h6></td>
    //           </tr>
    //           ';
              
    //           $challan_purchase += $net_purchase;
    //           $actual_challan_purchase += $actual_net_purchase;
    //         }

    //         $result .= '<tr>
    //           <td colspan="4" style="border: 1px solid;" ><h6>Grand Amount Amount:<h6/></td>
    //           <td style="border: 1px solid;" ><h6>'.number_format($challan_purchase,2).'<h6/></td>
    //           <td style="border: 1px solid;" ><h6>'.number_format($actual_challan_purchase,2).'<h6/></td>
    //         </tr>';

    //         $factory_purchase += $challan_purchase;
    //         $actual_factory_purchase += $actual_challan_purchase;
    //         $result .= '</tbody>
    //       </table>';
    //     }
    //     $result .= '<h3>Net Actual Workshop Bill: &nbsp;'.number_format(ceil($factory_purchase),2).'</h3>
    //       <h3>Net Actual Workshop Bill(with +10%): &nbsp;'.number_format(ceil($actual_factory_purchase),2).'</h3>
    //     ';
    //   }
    //   return $result;
    // }
    
    
    public function warranty_challan_filter(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create($request->to_date),"Y-m-d");
      $report_type = $request->report_type;
      $result = '';
      $factory_purchase = 0;
      $actual_factory_purchase = 0;
      if ($report_type == 'warranty_challan') {
        if (isset($request->factory_id) && isset($request->supplier_id)) {
          $factories = Bill_master::with('factory')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where('customer_id', $request->factory_id)->where(function($bill)
            {
              $bill->where('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
            })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->groupBy('customer_id')->select('customer_id')->get();
        }elseif (isset($request->factory_id)) {
          $factories = Bill_master::with('factory')->where('company_id', $company_id)->where('customer_id', $request->factory_id)->where(function($bill)
            {
              $bill->where('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
            })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->groupBy('customer_id')->select('customer_id')->get();
        }elseif (isset($request->supplier_id)) {
          $factories = Bill_master::with('factory')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where(function($bill)
            {
              $bill->where('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
            })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->groupBy('customer_id')->select('customer_id')->get();
        }else{
          $factories = Bill_master::with('factory')->where('company_id', $company_id)->where(function($bill)
            {
              $bill->where('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
            })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->groupBy('customer_id')->select('customer_id')->get();
        }        
        
        foreach ($factories as $key => $value) {
          if (isset($request->factory_id) && isset($request->supplier_id)) {
            $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where('customer_id', $request->factory_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
              })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
          }elseif (isset($request->factory_id)) {
            $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where('customer_id', $request->factory_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
              })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
          }elseif (isset($request->supplier_id)) {
            $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
              })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
          }else{
            $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
              })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
          } 

          $result .= '<table class="table table-hover table-bordered mb-4 table-striped factorytable" >
            <tr class="bg-info" >                   
              <td class="font-weight-bold text-capitalize" colspan="7" style="border: 1px solid;" ><span class="text-capitalize" >'.strtoupper($value->factory->company_name).' ('.strtoupper($value->factory->location).')</span></td> 
            </tr>
            <tr class="bg-primary font-weight-bold" >                   
              <td class="text-center align-middle" style="border: 1px solid;" >Challan</td>
              <td class="text-center align-middle" style="border: 1px solid;" >SL#</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Product</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Qty</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Purchase Price</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Purchase <br> Price(+2%)</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Invoice</td>  
            </tr>';            
            $challan_purchase = 0;
            $actual_challan_purchase = 0;
            foreach ($bills as $key => $value) {
              $details = Bill_detail::with('product_detail','master')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
              $actual_net_purchase = 0;
              $net_purchase = 0;
              foreach ($details as $keyd => $data) {
                if ($data->master->workshop_bill_no) {
                  $workshop = Workshop_bill_product_detail::where('company_id',$company_id)->where('workshop_bill_no',$data->master->workshop_bill_no)->where('product_id',$data->product_id)->first();
                  $acutal_purchase = $workshop->unit_price * $data->qty;
                  $purchase_price = round($acutal_purchase +((2 * $acutal_purchase)/100));
                }elseif($value->bill_type == 'repair_warranty_purpose_bill'){
                  $requ = Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
                  $acutal_purchase = $requ->total_price;
                  $purchase_price = round($requ->total_price +((2 * $requ->total_price)/100));
                }else {
                  $purchase_price = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
                  $acutal_purchase = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_purchase');
                }               

                $incoices = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
                $result .= '<tr>';
                  if ($keyd == 0) {
                    $result .= '<td rowspan="'.count($details).'" class="align-middle" style="border: 1px solid;">
                      Challan No:'.$value->challan->challan_no.' <br> Challan Date: '.$value->challan->challan_date.'
                      <br> <span class="text-capitalize" >'.str_replace('_', ' ', $value->bill_type).'</span>
                    </td>';
                  }
                  $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
                  <td style="border: 1px solid;" >';
                    if ($data->product_detail->category_name == 'Inverter') {
                      $result .=  $data->product_detail->category_name.'<br>
                      Capacity: '.$data->product_detail->sub_cat_name.'<br>';                          
                    }elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name){                        
                    }else{
                      $result .=  $data->product_detail->sub_cat_name.'<br>'; 
                    } 

                    if( $data->product_detail->name_type == 'Model'){
                      $result .= 'Model: '. $data->product_detail->product_name.'<br>'; 
                    }elseif( $data->product_detail->name_type == 'Size'){
                      $result .= 'Size: '. $data->product_detail->product_name.'<br>'; 
                    }elseif( $data->product_detail->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $data->product_detail->product_name.'<br>'; 
                    }else{
                      $result .=  $data->product_detail->product_name.'<br>'; 
                    }  
                    $result .= 'Brand: '.$data->product_detail->brand_name                       
                  .'</td>
                  <td style="border: 1px solid;" >'.$data->qty.'</td>
                  <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
                  <td style="border: 1px solid;" >'.number_format($purchase_price,2).'</td>
                  <td style="border: 1px solid;">';
                  foreach ($incoices as $key => $invo) {
                    $supp = Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
                    $work = Workshop_bill_master::with('supplier')->where('company_id', $company_id)->where('workshop_bill_no', $data->master->workshop_bill_no)->first();
                    if(isset($supp->supplier)){
                      $result .= $supp->supplier->company_name.' - '.$invo->supplier_invoice.'<br>';
                    }elseif ($data->master->workshop_bill_no) {
                      $result .= $work->supplier->company_name.' - '.$work->invoice_no.'(Repair)<br>';
                    }else{ 
                      if ($value->bill_type == 'repair_warranty_purpose_bill') {
                        $result .= 'Repair<br>';
                      }else{
                        $result .= '---<br>';
                      }                      
                    }
                  }
                  $result .= '</td>
                </tr>';
                $net_purchase += $purchase_price;
                $actual_net_purchase += $acutal_purchase;
              }

              $result .= '<tr>
                <td colspan="4" style="border: 1px solid;" ><h6>Total Amount:</h6></td>
                <td style="border: 1px solid;"><h6>'.number_format($actual_net_purchase,2).'</h6></td>
                <td style="border: 1px solid;" ><h6>'.number_format($net_purchase,2).'</h6></td>
                <td style="border: 1px solid;" ></td>
              </tr>';
              
              $challan_purchase += $net_purchase;
              $actual_challan_purchase += $actual_net_purchase;
            }

            $result .= '<tr>
              <td colspan="4" style="border: 1px solid;" ><h6>Grand Amount Amount:<h6/></td>            
              <td style="border: 1px solid;" ><h6>'.number_format($actual_challan_purchase,2).'<h6/></td>
              <td style="border: 1px solid;" ><h6>'.number_format($challan_purchase,2).'<h6/></td>
              <td style="border: 1px solid;" ></td>
            </tr> ';

            $factory_purchase += $challan_purchase;
            $actual_factory_purchase += $actual_challan_purchase;
            $result .= '</tbody>
          </table>';
        }
        $result .= '<h3>Net Actual Purchase Amount: &nbsp;'.number_format(ceil($actual_factory_purchase),2).'</h3>
        <h3>Net Purchase Amount(+2%): &nbsp;'.number_format(ceil($factory_purchase),2).'</h3>';
      }else{
        if (isset($request->factory_id) && isset($request->supplier_id)) {
          $factories = Workshop_bill_master::with('factory')->where('company_id', $company_id)->where('factory_id', $request->factory_id)->where('claim_to', $request->supplier_id)->where('company_id', $company_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->groupBy('factory_id')->select('factory_id')->get();
        }elseif (isset($request->factory_id)) {
          $factories = Workshop_bill_master::with('factory')->where('company_id', $company_id)->where('factory_id', $request->factory_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->groupBy('factory_id')->select('factory_id')->get();
        }elseif (isset($request->supplier_id)) {
          $factories = Workshop_bill_master::with('factory')->where('company_id', $company_id)->where('claim_to', $request->supplier_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->groupBy('factory_id')->select('factory_id')->get();
        }else{   
          $factories = Workshop_bill_master::with('factory')->where('company_id', $company_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->groupBy('factory_id')->select('factory_id')->get();     
        }
        
        foreach ($factories as $key => $value) {
          if (isset($request->factory_id) && isset($request->supplier_id)) {
            $bills =  Workshop_bill_master::with('supplier')->where('company_id', $company_id)->where('factory_id', $request->factory_id)->where('claim_to', $request->supplier_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->where('factory_id', $value->factory_id)->latest()->get();
          }elseif (isset($request->factory_id)) {
            $bills =  Workshop_bill_master::with('supplier')->where('company_id', $company_id)->where('claim_to', $request->supplier_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->where('factory_id', $value->factory_id)->latest()->get();
          }elseif (isset($request->supplier_id)) {
            $bills =  Workshop_bill_master::with('supplier')->where('company_id', $company_id)->where('claim_to', $request->supplier_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->where('factory_id', $value->factory_id)->latest()->get();
          }else{
            $bills =  Workshop_bill_master::with('supplier')->where('company_id', $company_id)->whereBetween('invoice_date', [$from_date, $to_date])->where('bill_type','warranty_bill')->where('factory_id', $value->factory_id)->latest()->get();
          }          
          $result .= '<table class="table table-hover table-bordered mb-4 table-striped factorytable"  margin-bottom: 20px;" >
            <tr class="bg-info" >                   
              <td class="font-weight-bold text-capitalize" style="border: 1px solid;" colspan="6" ><span class="text-capitalize" >'.strtoupper($value->factory->company_name).' ('.strtoupper($value->factory->location).')</span></td> 
            </tr>
            <tr class="bg-primary font-weight-bold" >                   
              <td class="text-center align-middle" style="border: 1px solid;">Invoice</td>
              <td class="text-center align-middle" style="border: 1px solid;" >SL#</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Product</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Qty</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Repair Cost</td>
              <td class="text-center align-middle" style="border: 1px solid;" >Repair <br> Cost(+10%)</td>
            </tr>';
            
            $challan_purchase = 0;
            $actual_challan_purchase = 0;
            foreach ($bills as $key => $value) {
              $details = Workshop_bill_product_detail::with('product')->where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->get();           
              $actual_net_purchase = 0;
              $net_purchase = 0;
              if (count($details)) {
                foreach ($details as $keyd => $data) { 
                  $acutal_purchase = ($data->total_cost + ((10 * $data->total_cost)/100));
                  $result .= '<tr>';
                    if ($keyd == 0) {
                      $result .= '<td rowspan="'.count($details).'" class="align-middle" style="border: 1px solid;">
                        <span class="text-capitalize" >'.strtoupper($value->supplier->company_name).'</span><br>
                        Invoice No:'.$value->invoice_no.' <br> Invoice Date: '.$value->invoice_date.' 
                      </td>';
                    }
                    $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
                    <td style="border: 1px solid;">';
                      if ($data->product->category_name == 'Inverter') {
                        $result .=  $data->product->category_name.'<br>
                        Capacity: '.$data->product->sub_cat_name.'<br>';                          
                      }elseif($data->product->sub_cat_name == $data->product->product_name){                        
                      }else{
                        $result .=  $data->product->sub_cat_name.'<br>'; 
                      } 

                      if( $data->product->name_type == 'Model'){
                        $result .= 'Model: '. $data->product->product_name.'<br>'; 
                      }elseif( $data->product->name_type == 'Size'){
                        $result .= 'Size: '. $data->product->product_name.'<br>'; 
                      }elseif( $data->product->name_type == 'Capacity'){
                        $result .= 'Capacity: '. $data->product->product_name.'<br>'; 
                      }else{
                        $result .=  $data->product->product_name.'<br>'; 
                      }  
                      $result .= 'Brand: '.$data->product->brand_name                       
                    .'</td>
                    <td style="border: 1px solid;" >'.$data->qty.'</td>
                    <td style="border: 1px solid;" >'.number_format($data->total_cost,2).'</td>
                    <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
                  </tr>';
                  $net_purchase += $data->total_cost;
                  $actual_net_purchase += $acutal_purchase;
                }
              }else{
                $details = Workshop_bill_detail::where('company_id', $company_id)->where('workshop_bill_no', $value->workshop_bill_no)->get();
                foreach ($details as $keyd => $data) {   
                  $acutal_purchase = ($data->total_cost + ((10 * $data->total_cost)/100));
                  
                  $result .= '<tr>';
                    if ($keyd == 0) {
                      $result .= '<td style="border: 1px solid;" rowspan="'.count($details).'" class="align-middle">
                        <span class="text-capitalize" >'.strtoupper($value->supplier->company_name).'</span><br>
                        Invoice No:'.$value->invoice_no.' <br> Invoice Date: '.$value->invoice_date.' 
                      </td>';
                    }
                    $result .= '<td style="border: 1px solid;" >'.++$keyd.'</td>
                    <td style="border: 1px solid;">'.$data->description.'</td>
                    <td style="border: 1px solid;" >'.$data->qty.'</td>
                    <td style="border: 1px solid;" >'.number_format($data->total_cost,2).'</td>
                    <td style="border: 1px solid;" >'.number_format($acutal_purchase,2).'</td>
                  </tr>';
                  $net_purchase += $data->total_cost;
                  $actual_net_purchase += $acutal_purchase;
                }
              }

              $result .= '<tr>
                <td colspan="4" style="border: 1px solid;" ><h6>Total Amount:</h6></td>
                <td style="border: 1px solid;" ><h6>'.number_format($net_purchase,2).'</h6></td>
                <td style="border: 1px solid;" ><h6>'.number_format($actual_net_purchase,2).'</h6></td>
              </tr>
              ';
              
              $challan_purchase += $net_purchase;
              $actual_challan_purchase += $actual_net_purchase;
            }

            $result .= '<tr>
              <td colspan="4" style="border: 1px solid;" ><h6>Grand Amount Amount:<h6/></td>
              <td style="border: 1px solid;" ><h6>'.number_format($challan_purchase,2).'<h6/></td>
              <td style="border: 1px solid;" ><h6>'.number_format($actual_challan_purchase,2).'<h6/></td>
            </tr>';

            $factory_purchase += $challan_purchase;
            $actual_factory_purchase += $actual_challan_purchase;
            $result .= '</tbody>
          </table>';
        }
        $result .= '<h3>Net Actual Workshop Bill: &nbsp;'.number_format(ceil($factory_purchase),2).'</h3>
          <h3>Net Actual Workshop Bill(with +10%): &nbsp;'.number_format(ceil($actual_factory_purchase),2).'</h3>
        ';
      }
      return $result;
    }  
    


    // public function warranty_challan_filter(Request $request)
    // {
    //   $company_id = Auth::user()->company_id;
    //   $from_date = date_format(date_create($request->from_date),"Y-m-d");
    //   $to_date = date_format(date_create($request->to_date),"Y-m-d");
    //   $factories = Bill_master::with('factory')->where('company_id', $company_id)->where(function($bill)
    //   {
    //     $bill->where('bill_type', 'warranty_purpose_bill')
    //       ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //       ->orwhere('bill_type', 'warranty_purpose_replacement');
    //   })->whereBetween('bill_date', [$from_date, $to_date])->groupBy('customer_id')->select('customer_id')->get();
    //   $result = '';
    //   $factory_purchase = 0;
    //   $actual_factory_purchase = 0;
    //   foreach ($factories as $key => $value) {
    //     $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where(function($bill)
    //       {
    //         $bill->orwhere('bill_type', 'warranty_purpose_bill')
    //         ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //         ->orwhere('bill_type', 'warranty_purpose_replacement');
    //       })->whereBetween('bill_date', [$from_date, $to_date])->where('customer_id', $value->customer_id)->latest()->get();
    //     $result .= '<table class="table table-hover table-bordered mb-4 table-striped factorytable" >
    //       <thead class="bg-info" >                   
    //         <th class="font-weight-bold text-capitalize" colspan="7" ><span class="text-capitalize" >'.strtolower($value->factory->company_name).' ('.$value->factory->location.')</span></th> 
    //       </thead>
    //       <tr class="bg-primary" >                   
    //         <th class="text-center align-middle" >Challan</th>
    //         <th class="text-center align-middle" >SL#</th>
    //         <th class="text-center align-middle" >Product</th>
    //         <th class="text-center align-middle" >Qty</th>
    //         <th class="text-center align-middle" >Purchase Price</th>
    //         <th class="text-center align-middle" >Purchase <br> Price(+2%)</th>
    //         <th class="text-center align-middle" >Invoice</th>  
    //       </tr>';
          
    //       $challan_purchase = 0;
    //       $actual_challan_purchase = 0;
    //       foreach ($bills as $key => $value) {
    //         $details = Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
    //         $actual_net_purchase = 0;
    //         $net_purchase = 0;
    //         foreach ($details as $keyd => $data) {
    //           if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //             $requ = Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
    //             $acutal_purchase = $requ->total_price;
    //             $purchase_price = round($requ->total_price +((2 * $requ->total_price)/100));
    //           }else{
    //             $purchase_price = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
    //             $acutal_purchase = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_purchase');
    //           }
              

    //           $incoices = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
    //           $result .= '<tr>';
    //             if ($keyd == 0) {
    //               $result .= '<td rowspan="'.count($details).'" class="align-middle">
    //                 Challan No:'.$value->challan->challan_no.' <br> Challan Date: '.$value->challan->challan_date.'
    //                 <br> <span class="text-capitalize" >'.str_replace('_', ' ', $value->bill_type).'</span>
    //               </td>';
    //             }
    //             $result .= '<td>'.++$keyd.'</td>
    //             <td>';
    //               if ($data->product_detail->category_name == 'Inverter') {
    //                 $result .=  $data->product_detail->category_name.'<br>
    //                 Capacity: '.$data->product_detail->sub_cat_name.'<br>';                          
    //               }elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name){                        
    //               }else{
    //                 $result .=  $data->product_detail->sub_cat_name.'<br>'; 
    //               } 

    //               if( $data->product_detail->name_type == 'Model'){
    //                 $result .= 'Model: '. $data->product_detail->product_name.'<br>'; 
    //               }elseif( $data->product_detail->name_type == 'Size'){
    //                 $result .= 'Size: '. $data->product_detail->product_name.'<br>'; 
    //               }elseif( $data->product_detail->name_type == 'Capacity'){
    //                 $result .= 'Capacity: '. $data->product_detail->product_name.'<br>'; 
    //               }else{
    //                 $result .=  $data->product_detail->product_name.'<br>'; 
    //               }  
    //               $result .= 'Brand: '.$data->product_detail->brand_name                       
    //             .'</td>
    //             <td>'.$data->qty.'</td>
    //             <td>'.number_format($acutal_purchase).'</td>
    //             <td>'.number_format($purchase_price).'</td>
    //             <td>';
    //             foreach ($incoices as $key => $invo) {
    //               $supp = Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
    //               if(isset($supp->supplier)){
    //                 $result .= $supp->supplier->company_name.' - '.$invo->supplier_invoice.'<br>';
    //               }else{
    //                 if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //                   $result .= 'Repair<br>';
    //                 }else{
    //                   $result .= 'Opening Stock<br>';
    //                 }
                    
    //               }
    //             }
    //             $result .= '</td>
    //           </tr>';
    //           $net_purchase += $purchase_price;
    //           $actual_net_purchase += $acutal_purchase;
    //         }

    //         $result .= '<tr>
    //           <td colspan="4" ><h6>Total Amount:</h6></td>
    //           <td><h6>'.number_format($actual_net_purchase).'</h6></td>
    //           <td><h6>'.number_format($net_purchase).'</h6></td>
    //           <td></td>
    //         </tr>
    //         <tr>
    //           <td class="py-2" colspan="6" ></td>
    //         </tr>
    //         ';
            
    //         $challan_purchase += $net_purchase;
    //         $actual_challan_purchase += $actual_net_purchase;
    //       }

    //       $result .= '<tr>
    //         <td colspan="4"  ><h6>Grand Amount Amount:<h6/></td>            
    //         <td><h6>'.number_format($actual_challan_purchase).'<h6/></td>
    //         <td><h6>'.number_format($challan_purchase).'<h6/></td>
    //         <td></td>
    //       </tr>
    //       <tr>
    //         <td class="py-4" colspan="6" ></td>
    //       </tr>';

    //       $factory_purchase += $challan_purchase;
    //       $actual_factory_purchase += $actual_challan_purchase;
    //       $result .= '</tbody>
    //     </table>';
    //   }
    //   $result .= '<h3>Net Actual Purchase Amount: &nbsp;'.number_format($actual_factory_purchase).'</h3>
    //   <h3>Net Purchase Amount(+2%): &nbsp;'.number_format($factory_purchase).'</h3>';

    //   return $result;
    // }
    
    
    
    
    // public function warranty_challan_filter(Request $request)
    // {
    //   $company_id = Auth::user()->company_id;
    //   $from_date = date_format(date_create($request->from_date),"Y-m-d");
    //   $to_date = date_format(date_create($request->to_date),"Y-m-d");
    //   $text = 'yilmak';
    //   $factories = Bill_master::with('factory')->where('company_id', $company_id)->where('note', 'LIKE', '%'.$text.'%')->where(function($bill)
    //   {
    //     $bill->where('bill_type', 'warranty_purpose_bill')
    //       ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //       ->orwhere('bill_type', 'warranty_purpose_replacement');
    //   })->whereBetween('bill_date', [$from_date, $to_date])->groupBy('customer_id')->select('customer_id')->get();
    //   $result = '';
    //   $factory_purchase = 0;
    //   foreach ($factories as $key => $value) {
    //     $bills =  Bill_master::with('challan')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where(function($bill)
    //       {
    //         $bill->orwhere('bill_type', 'warranty_purpose_bill')
    //         ->orwhere('bill_type', 'repair_warranty_purpose_bill')
    //         ->orwhere('bill_type', 'warranty_purpose_replacement');
    //       })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
    //     $result .= '<table class="table table-hover table-bordered mb-4 table-striped" >
    //       <thead class="bg-info" >                   
    //         <th class="font-weight-bold text-capitalize" colspan="6" >'.strtolower($value->factory->company_name).' ('.$value->factory->location.')</th> 
    //       </thead>
    //       <tr class="bg-primary" >                   
    //         <th class="text-center align-middle" >Challan</th>
    //         <th class="text-center align-middle" >SL#</th>
    //         <th class="text-center align-middle" >Product</th>
    //         <th class="text-center align-middle" >Qty</th>
    //         <th class="text-center align-middle" >Purchase Price</th>
    //         <th class="text-center align-middle" >Invoice</th>  
    //       </tr>';
          
    //       $challan_purchase = 0;
    //       foreach ($bills as $key => $value) {
    //         $details = Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
    //         $net_purchase = 0;
    //         foreach ($details as $keyd => $data) {
    //           if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //             $requ = Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
    //             $purchase_price = $requ->total_price;
    //           }else{
    //             $purchase_price = Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
    //           }
              

    //           $incoices = Product_sale_view::with('supplier')->where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
    //           $result .= '<tr>';
    //             if ($keyd == 0) {
    //               $result .= '<td rowspan="'.count($details).'" class="align-middle">
    //                 Challan No:'.$value->challan->challan_no.' <br> Challan Date: '.$value->challan->challan_date.'
    //                 <br> <span class="text-capitalize" >'.str_replace('_', ' ', $value->bill_type).'</span>
    //               </td>';
    //             }
    //             $result .= '<td>'.++$keyd.'</td>
    //             <td>';
    //               if ($data->product_detail->category_name == 'Inverter') {
    //                 $result .=  $data->product_detail->category_name.'<br>
    //                 Capacity: '.$data->product_detail->sub_cat_name;                          
    //               }elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name){                        
    //               }else{
    //                 $result .=  $data->product_detail->sub_cat_name.'<br>'; 
    //               } 

    //               if( $data->product_detail->name_type == 'Model'){
    //                 $result .= 'Model: '. $data->product_detail->product_name.'<br>'; 
    //               }elseif( $data->product_detail->name_type == 'Size'){
    //                 $result .= 'Size: '. $data->product_detail->product_name.'<br>'; 
    //               }elseif( $data->product_detail->name_type == 'Capacity'){
    //                 $result .= 'Capacity: '. $data->product_detail->product_name.'<br>'; 
    //               }else{
    //                 $result .=  $data->product_detail->product_name.'<br>'; 
    //               }  
    //               $result .= 'Brand: '.$data->product_detail->brand_name                       
    //             .'</td>
    //             <td>'.$data->qty.'</td>
    //             <td>'.number_format($purchase_price).'</td>
    //             <td>';
    //             foreach ($incoices as $key => $invo) {
    //               $supp = Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
    //               if(isset($supp->supplier)){
    //                 $result .= $supp->supplier->company_name.' - '.$invo->supplier_invoice.'<br>';
    //               }else{
    //                 if ($value->bill_type == 'repair_warranty_purpose_bill') {
    //                   $result .= 'Repair<br>';
    //                 }else{
    //                   $result .= 'Opening Stock<br>';
    //                 }
                    
    //                 $result .= $value->note;
                    
    //               }
    //             }
    //             $result .= '</td>
    //           </tr>';
    //           $net_purchase += $purchase_price;
    //         }

    //         $result .= '<tr>
    //           <td colspan="4" >Total Amount:</td>
    //           <td>'.number_format($net_purchase).'</td>
    //           <td></td>
    //         </tr>';
            
    //         $challan_purchase += $net_purchase;
    //       }

    //       $result .= '<tr>
    //         <td colspan="4"  >Total Amount:</td>
    //         <td>'.number_format($challan_purchase).'</td>
    //         <td></td>
    //       </tr>';

    //       $factory_purchase += $challan_purchase;
    //       $result .= '</tbody>
    //     </table>';
    //   }
    //   $result .= '<h3>Net Total Amount: &nbsp;'.number_format($factory_purchase).'</h3>';

    //   return $result;
    // }


    
        // warranty_challan_report_print
    public function warranty_challan_report_print(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data['company_id'] = Auth::user()->company_id;
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create($request->to_date),"Y-m-d");
      $data['from_date'] = date_format(date_create($request->from_date),"Y-m-d");
      $data['to_date'] = date_format(date_create($request->to_date),"Y-m-d");
      $data['factories'] = Bill_master::with('factory')->where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where(function($bill)
    //   $data['factories'] = Bill_master::with('factory')->where('company_id', $company_id)->where(function($bill)
      {
        $bill->where('bill_type', 'warranty_purpose_bill')
          ->orwhere('bill_type', 'repair_warranty_purpose_bill')
          ->orwhere('bill_type', 'warranty_purpose_replacement');
      })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->groupBy('customer_id')->select('customer_id')->get();      
    //   })->whereBetween('bill_date', [$from_date, $to_date])->groupBy('customer_id')->select('customer_id')->get();      
      $data['factory_purchase'] = 0;
      $data['supplier_id'] = $request->supplier_id;

      return view('report.warranty_challan_report_print', $data);

    }


        // challan document upload function
    public function challan_document_upload(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $image = $request->file('image');
      $challan_no = $request->challan_no;
      if ($image) {
        $image_name = str_random(4);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $challan_no.'-'.$image_name.'.'.$ext;
        $upload_path = "images/challan/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['document'=>$image_url, 'updated_at'=>Carbon::now()]);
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


    // challan unlock funciton
    public function challan_unlock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $challan_no = $request->challan_no;
      $result = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['edit_status'=>'open']);        
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }


        // challan unlock funciton
    public function challan_lock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $challan_no = $request->challan_no;
      $result = Challan_master::where('company_id', $company_id)->where('challan_no', $challan_no)->update(['edit_status'=>'locked']);
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }









}
