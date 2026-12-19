<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Workshop_challan_master;
use App\Model\Workshop_challan_detail;
use App\Model\Workshop_challan_product_serial;
use App\Model\Supplier;
use App\Model\Product_type;
use App\Model\Product_view;

use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
use NumConvert;
use DB;
use Picqer;
class WorkshopChallanReportController extends Controller
{
    
    public function challan_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['challan'] = Workshop_challan_master::where('company_id', $company_id)->where('count',date('Y-m'))->latest()->get();
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      return view('report.workshop_challan_report', $data);
    }




        /// challan detail function
    public function challan_print($workshop_challan_no)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->first();
      $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
      $data['barcode'] = $generator->getBarcode($workshop_challan_no,$generator::TYPE_CODE_128);  

      $challan = Workshop_challan_detail::with('product')->where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->get();
        
        foreach($challan as $key => $val){
          $data['details'][$key]['product_unit'] = $val->product->product_unit;
          $data['details'][$key]['product_name'] = $val->product->product_name;
          $data['details'][$key]['name_type'] = $val->product->name_type;
          $data['details'][$key]['description'] = $val->product->description;
          $data['details'][$key]['category_name'] = $val->product->sub_category->category->category_name;
          $data['details'][$key]['sub_cat_name'] = $val->product->sub_category->sub_cat_name;
          $data['details'][$key]['brand_name'] = $val->product->brand->brand_name;
          $data['details'][$key]['qty'] = $val->qty;
          $data['details'][$key]['product_sl'] = Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $val->workshop_challan_no)->where('product_id', $val->product_id)->get();          
        }

      return view('report.workshop_challan_print', $data);
    }


    public function challan_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $workshop_challan_no = $request->workshop_challan_no;
      $data = [];
      $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->first();
      if ($master->checked_by != null) {     
        if ($master->print < 3) {
          echo 1;
        }else{
          echo 0;
        }
      }else{
        echo 2;
      }  
    }


    ///print_challan_count
    public function challan_print_count(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $challan_no = $request->challan_no;
        $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->first();
        $print = ($master->print + 1);
        $result = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->update(['print'=>$print]);
        echo 1;

    }


    ///challan details show function
    public function challan_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $workshop_challan_no = $request->workshop_challan_no;
        $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->first();
        $details = Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->get();           

        echo '<h5>Challan No: '.$master->workshop_challan_no.'  
              <span class="float-right" >Date: '.$master->created_at->format('F d, Y').'</span>
        </h5>
        <h5>Workshop: '.$master->supplier->company_name.' ('.$master->supplier->address.')</h5>
        <table class="table table-hover table-striped table-striped">
          <thead class="bg-primary text-center">
            <th>SL</th>
            <th>Description</th>
            <th>Quantity</th>
            <th>Received Quantity</th>
          </thead>
          <tbody>';
            foreach ($details as $key => $value) {
              $key = $key+1;
              $serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $value->workshop_challan_no)->where('product_id', $value->product_id)->get();
              echo '<tr>
                <td>'.$key.'</td>
                <td>';
                  echo '<p class="font-weight-bold">';
                  if ( $value->product->sub_category->category->category_name == 'Inverter') {
                  echo  $value->product->sub_category->category->category_name;                          
                  }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                  }else{
                      echo  $value->product->sub_category->sub_cat_name;
                  }
                  echo '</p>
                    <p class="font-weight-bold" >'.$value->product->brand->brand_name.'</p>
                  <p class="font-weight-bold" >';  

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
                    <div  class="font-weight-bold mb-0">';
                  echo $value->product->description;
                  echo '</div>';
                  if(count($serial) > 1){
                    echo '<p class="font-weight-bold mt-0">Serial:';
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
                          echo  '<p class="font-weight-bold mt-0">Serial:'.$serial_dd->product_sl.'</p>';
                        }
                    }
                  }

                echo '</td>
                <td>'.$value->qty.' '.$value->product->product_unit.'</td>
                <td>'.$value->received_qty.' '.$value->product->product_unit.'</td>
              </tr>';
            }
          echo '</tbody>
        </table>';
    }

      // challan report function end


       /// challan product search function
    public function product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();

      $product = Product_view::where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('type_id', $data['type_id'])->get();

      echo '<table class="table table-hover table-striped table-bordered " id="searchTable">
        <thead class="text-center bg-primary" >
          <th>SL#</th>
          <th>Challan No</th>
          <th>Challan Date</th>
          <th>Workshop</th>                   
          <th>Status</th>                   
          <th>Action</th> 
        </thead>
        <tbody class="all_data">';
          foreach ($product as $key => $datat) {
            $details = Workshop_challan_detail::with('master')->where('company_id', $company_id)->where('product_id', $datat->product_id)->get();
            
            foreach ($details as $key => $data) {
              echo '<tr>              
                  <td>'.++$key.'</td>
                  <td>'.$data->master->workshop_challan_no.'</td>
                  <td>'.$data->master->created_at->format('F d, Y').'</td>
                  <td>'.$data->master->supplier->company_name.'</td>
                  <td>';
                    if(isset($data->master->checked_by)){
                      echo '<span class="bg-primary mb-1 mr-1 text-white" >Authorized</span>';
                    }else{
                      echo '<span class="bg-danger mb-1 mr-1 text-white" >Pending</span>';
                    }                

                    if($data->master->edit_status == 'open'){
                      echo '<span class="bg-primary text-white" >Unlock</span>';
                    }else{
                     echo '<span class="bg-danger text-white" >Locked</span>';
                    }
                    
                  echo '</td>
                  <td>
                     <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="challan_printf(id)" id="'. $data->master->workshop_challan_no .'"  >Print</button>
                    <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="'. $data->master->workshop_challan_no .'"   >Details</button>';

                    if( (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management') && $data->master->edit_status == 'locked'){
                      echo '<button class="btn-primary  btn btn-sm mt-1  mr-1" title="Unlock the quotation" onclick="unlockf(id)" id="'.$data->master->workshop_challan_no.'" >Unlock</button>';
                    }


                    if(isset($data->master->checked_by) && (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management')  && $data->master->edit_status == 'open'){
                      echo '<button class="btn-primary btn btn-sm mt-1  mr-1" title="Lock the quotation" onclick="lockf(id)" id="'.$data->master->workshop_challan_no.'" >Lock</button>';
                    }

                    echo '<a href="/workshop-challan/product-receive/'.$data->workshop_challan_no.'" class="btn-primary btn btn-sm mt-1" title="Product Receive"  >Receive</a>
                    </td>
                </tr>';
            }
          }

      echo '</tbody>
      </table>';
      
    }


        /// challan product serial search function
    public function product_serial(Request $request)
    {
        
         $company_id = Auth::user()->company_id;
         $product_sl = $request->product_sl;
         $product = Workshop_challan_product_serial::with('master')->where('company_id', $company_id)->where('product_sl', $product_sl)->get();
       
        if (count($product) > 0) {        
           echo '<table class="table table-hover table-striped table-bordered " id="searchTable">
            <thead class="text-center bg-primary" >
              <th>SL#</th>
              <th>Challan No</th>
              <th>Challan Date</th>
              <th>Workshop</th>                   
              <th>Status</th>                   
              <th>Action</th> 
            </thead>
            <tbody class="all_data">';
           foreach ($product as $key => $data) {
            echo '<tr>              
              <td>'.++$key.'</td>
              <td>'.$data->master->workshop_challan_no.'</td>
              <td>'.$data->master->created_at->format('F d, Y').'</td>
              <td>'.$data->master->supplier->company_name.'</td>
              <td>';
                if(isset($data->master->checked_by)){
                  echo '<span class="bg-primary mb-1 mr-1 text-white" >Authorized</span>';
                }else{
                  echo '<span class="bg-danger mb-1 mr-1 text-white" >Pending</span>';
                }                

                if($data->master->edit_status == 'open'){
                  echo '<span class="bg-primary text-white" >Unlock</span>';
                }else{
                 echo '<span class="bg-danger text-white" >Locked</span>';
                }
                
              echo '</td>
              <td>
                 <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="challan_printf(id)" id="'. $data->master->workshop_challan_no .'"  >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="'. $data->master->workshop_challan_no .'"   >Details</button>';

                if( (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management') && $data->master->edit_status == 'locked'){
                  echo '<button class="btn-primary  btn btn-sm mt-1  mr-1" title="Unlock the quotation" onclick="unlockf(id)" id="'.$data->master->workshop_challan_no.'" >Unlock</button>';
                }


                if(isset($data->master->checked_by) && (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management')  && $data->master->edit_status == 'open'){
                  echo '<button class="btn-primary btn btn-sm mt-1  mr-1" title="Lock the quotation" onclick="lockf(id)" id="'.$data->master->workshop_challan_no.'" >Lock</button>';
                }  

                
              echo '<a href="/workshop-challan/product-receive/'.$data->workshop_challan_no.'" class="btn-primary btn btn-sm mt-1" title="Product Receive"  >Receive</a>
              </td>
            </tr>';
          }
           echo '</tbody>
          </table>';
        }

    }


            /// challan supplier search function
    public function supplier_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d"); 

        if (isset($request->date) && isset($request->supplier_id)) {
          $challan_type = $request->challan_type;
          $supplier_id = $request->supplier_id;
          $master = Workshop_challan_master::with('supplier')->where('company_id',$company_id)->where('supplier_id', $supplier_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        }elseif(isset($request->date) && isset($request->challan_type)){
          $challan_type = $request->challan_type;
          $master = Workshop_challan_master::with('supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        }elseif (isset($request->date) && isset($request->supplier_id)) {
          $supplier_id = $request->supplier_id;
          $master = Workshop_challan_master::with('supplier')->where('company_id',$company_id)->where('supplier_id', $supplier_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        }elseif (isset($request->supplier_id)) {
          $supplier_id = $request->supplier_id;
          $master = Workshop_challan_master::with('supplier')->where('company_id',$company_id)->where('supplier_id', $supplier_id)->orderBy('created_at', 'desc')->get();
        }else{
          $master = Workshop_challan_master::with('supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        }

        
               
       echo '<table class="table table-hover table-striped table-bordered " id="searchTable">
        <thead class="text-center bg-primary" >
          <th>SL#</th>
          <th>Challan No</th>
          <th>Challan Date</th>
          <th>Workshop</th>                   
          <th>Status</th>                   
          <th>Action</th> 
        </thead>
        <tbody class="all_data">';
        foreach ($master as $key => $data) {
          echo '<tr>              
              <td>'.++$key.'</td>
              <td>'.$data->workshop_challan_no.'</td>
              <td>'.$data->created_at->format('F d, Y').'</td>
              <td>'.$data->supplier->company_name.'</td>
              <td>';
                if(isset($data->checked_by)){
                  echo '<span class="bg-primary mb-1 mr-1 text-white" >Authorized</span>';
                }else{
                  echo '<span class="bg-danger mb-1 mr-1 text-white" >Pending</span>';
                }                

                if($data->edit_status == 'open'){
                  echo '<span class="bg-primary text-white" >Unlock</span>';
                }else{
                 echo '<span class="bg-danger text-white" >Locked</span>';
                }
                
              echo '</td>
              <td>
                 <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="challan_printf(id)" id="'. $data->workshop_challan_no .'"  >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="'. $data->workshop_challan_no .'"   >Details</button>';

                if( (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management') && $data->edit_status == 'locked'){
                  echo '<button class="btn-primary  btn btn-sm mt-1  mr-1" title="Unlock the quotation" onclick="unlockf(id)" id="'.$data->workshop_challan_no.'" >Unlock</button>';
                }


                if(isset($data->checked_by) && (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management')  && $data->edit_status == 'open'){
                  echo '<button class="btn-primary btn btn-sm mt-1  mr-1" title="Lock the quotation" onclick="lockf(id)" id="'.$data->workshop_challan_no.'" >Lock</button>';
                }  

                
              echo '<a href="/workshop-challan/product-receive/'.$data->workshop_challan_no.'" class="btn-primary btn btn-sm mt-1" title="Product Receive"  >Receive</a>
              </td>
            </tr>';
        }
       echo '</tbody>
      </table>';
        

    }




    // quotaion unlock funciton
    public function challan_unlock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $workshop_challan_no = $request->workshop_challan_no;
        $result = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->update(['edit_status'=>'open']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }


        // quotaion unlock funciton
    public function challan_lock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $workshop_challan_no = $request->workshop_challan_no;
        $result = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->update(['edit_status'=>'locked']);
        if ($result) {
          echo 1;
        }else{
          echo 0;
        }
    }



    public function product_receive(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $workshop_challan_no = $request->workshop_challan_no;
        $challan = Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->where('received_status',0)->get();
        foreach ($challan as $key => $value) {
          $serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->where('product_id', $value->product_id)->where('received_status',0)->get();
          echo '<tr>              
              <td>'.++$key.'</td>
              <td>';
                echo '<p class="font-weight-bold">';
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

                    echo '</p>';
              echo '</td>
              <td>'.$value->qty.'</td>
              <td>'.$value->received_qty.'</td>
              <td>
                <input type="text" name="received_qty[]" class="qty'.$value->product_id.'" value=""  />
                <input type="hidden" name="product_id[]"  value="'.$value->product_id.'"  />
                <input type="hidden" name="challan_no[]" class="challan_no'.$value->product_id.'"  value="'.$value->workshop_challan_no.'"  />
              </td>
              <td>';
                  if(count($serial) > 0){                    
                      foreach($serial as $keysl=>$serial_dd){
                        if($serial_dd->product_sl != 'S0'){
                          echo '<button type="button" class="btn btn-sm btn-primary product_sl'.$value->product_id.'" onclick="product_slf(id)" id="'.$value->product_id.'"> SL </button>
                            <!-- Serial modal start-->
                            <div class="modal fade" id="serial_modal'.$value->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered " role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    
                                    <div class="modal-body col-8 offset-2" id="modal_sl'.$value->product_id.'"
                                      >';
                                      
                                    echo '</div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                  </div>
                                  </div>
                                </div>

                                  <!-- Serial modal end-->';
                        }
                        break;
                      }                   
                  }
              echo '</td>                
            </tr>';
        }
    }


    public function workshop_challan_serial(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $qty = $request->qty; 
        $workshop_challan_no = $request->workshop_challan_no; 

        for ($qty; $qty>0; $qty--) {             
              $serial = Workshop_challan_product_serial::where('product_id', $product_id)->where('workshop_challan_no', $workshop_challan_no)->where('received_status', 0)->get();
            if (count($serial) > 0) {
              echo '<select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.'" >
                <option value="">Select Product Serial</option>';
              foreach ($serial as $key => $value) {
               
                echo '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
              }
              echo '</select>';
              foreach ($serial as $key => $value) {
                echo '<input type="hidden" id="product_idl'.$value
                ->product_sl.'" value="'.$product_id.'" >';
              }
              echo '<input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
              <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
            }
        }
    }





}
