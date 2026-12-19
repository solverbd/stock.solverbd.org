<?php

namespace App\Http\Controllers\Workshop;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Model\Purchase_details_view;
use App\Model\Workshop_challan_detail;
use App\Model\Workshop_challan_master;
use App\Model\Workshop_bill_delete_master;
use App\Model\Workshop_bill_product_detail;
use App\Model\Workshop_challan_edit_detail;
use App\Model\Workshop_challan_edit_master;
use App\Model\Workshop_challan_delete_detail;
use App\Model\Workshop_challan_delete_master;
use App\Model\Workshop_challan_product_serial;
use App\Model\Workshop_product_receive_detail;
use App\Model\Workshop_product_receive_master;
use App\Model\Workshop_product_receive_serial;
use App\Model\Workshop_challan_product_edit_serial;
use App\Model\Workshop_challan_product_delete_serial;
use App\Model\Workshop_product_receive_delete_master;
use App\Model\Product_type;
use App\Model\Product_view;
use App\Model\Product_serial;
use App\Model\Location_detail;
use App\Model\Cash_req_purpose;
use App\Model\Workshop_bill_master;
use App\Model\Employee;
use App\Model\Supplier;
use App\Model\Warehouse;
use App\Model\Client;
use Carbon\Carbon;
use Session;
use Auth;
use Toastr;
class WorkshopController extends Controller
{
      
      // workshop challan function start
    public function create()
    {
      $company_id = Auth::user()->company_id;
       $data = [];
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
      $data['employee'] = Employee::orderBy('first_name')->orderBy('last_name')->where('status',1)->orderBy('last_name')->get();
      $data['warehouse'] = Warehouse::all();
      $date = date('Y-m');        
      $workshop = Workshop_challan_master::where('count', $date)->get();
      $workshop_d = Workshop_challan_delete_master::where('count', $date)->get();
      //print_r($invoice);
      $total = (count($workshop)+count($workshop_d)+1);
      $leng = strlen($total);
      if ($leng == 1) {
          $data['challan_no'] = 'WC-'.date('Y').''.date('m').''.date('d').'0'.$total;            
      }else{
         $data['challan_no'] = 'WC-'.date('Y').''.date('m').''.date('d').''.$total;
      }
      return view('workshop.challan_create', $data);
    }

        ////search product with category
    public function search_workshop_product(Request $request)
    {        
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get(); 
      $result = '';              
      if (count($data) > 0) {
        foreach ($data as $key => $product) {               
          $result .= '<tr>
            <td>
              <input type="hidden" class="product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
              <input type="hidden" class="product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
              <input type="hidden" class="name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">
              <input type="hidden" class="product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" readonly="true">';
              if ($product->category_name == 'Inverter') {
                  $result .= $product->category_name.'<br>                       
                  Capacity: '.$product->sub_cat_name.'<br>';                        
              }else{
                $result .= $product->sub_cat_name.'<br>';
              }             

              if($product->name_type == 'Model'){
                $result .= 'Model: '.$product->product_name;
              }elseif($product->name_type == 'Size'){
                $result .= 'Size: '.$product->product_name;
              }elseif($product->name_type == 'Capacity'){
                $result .= 'Capacity: '.$product->product_name;
              }else{
                $result .= $product->product_name;
              }
            $result .= '</td>
            <td>
              <span>'.$product->brand_name.'</span>                       
            </td>

            <td>
              <input type="text" name="qty[]" class="form-control text-right qty'.$product->product_id.'" value="" />                      
            </td>
          </tr>';
        }
          
      }else{
        $result .= '<tr><td colspan="3">Result empty!!!</td></tr>';
      }
      return $result;
    }



    ////search product with product model/name
    public function product_model_search(Request $request)
    {        
      $company_id = Auth::user()->company_id;
      $product_name = $request->product_name; 
      $products = Product_view::where('company_id', $company_id)->where('product_name','LIKE','%'.$product_name.'%')->orderBy('product_name')->get();       
      $result = '';
      if (count($products) > 0) {
        foreach ($products as $key => $product) {
          $id = "'$product->product_id'";
          $qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
          $result .= '<tr class="search_remove'.$product->product_id.'" >  
            <td class="py-1">
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
              <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> ';
              if ($product->category_name == 'Inverter') {
                $result .= $product->category_name.'<br>';
                $inverter = 'Capacity: '.$product->sub_cat_name;                      
              }else{
                $result .= $product->sub_cat_name.'<br>';
                $inverter = '';
              }               

              if($product->name_type == 'Model'){
                $result .= 'Model: '.$product->product_name.'<br>'.$inverter;
              }elseif($product->name_type == 'Size'){
                $result .= 'Size: '.$product->product_name;
              }elseif($product->name_type == 'Capacity'){
                $result .= 'Capacity: '.$product->product_name;
              }else{
                $result .= $product->product_name;
              }
            $result .= '</td>
            <td class="py-1" >'.$product->brand_name.'</td>
            <td class="py-1" >'.$qty.'</td>
            <td class="py-1" >
              <input type="text" name="qty[]" class="form-control qty'.$product->product_id.'" value="" /> 
              <input type="hidden" name="stock_qty[]" class="form-control stock_qty'.$product->product_id.'" value="'.$qty.'" />                       
            </td>
            <td class="py-1" >';
              $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get(); 
              if(count($serial)){                   
                foreach ($serial as $key => $value) {
                  if ($value->product_sl == 'S0') {
                    $check = 'checked';
                    break;
                  }else{
                    $check = '';
                  }
                }
                if ($check == 'checked') {
                  $warehouse = Location_detail::where('company_id', $company_id)->where('product_id', $product->product_id)->where('qty', '>',0)->where('status', 1)->where('checked', 1)->groupBy('house_no')->get('house_no');
                  $result .= '<button type="button" class="btn btn-sm btn-primary product_lo'.$product->product_id.'" onclick="product_locf(id)" id="'.$product->product_id.'"> Loc </button>
                      <!-- location modal start-->
                  <div class="modal fade text-dark" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="locationMd'.$product->product_id.'" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="locationMd'.$product->product_id.'">Select Product Location</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" id="locationarea'.$product->product_id.'">
                            <div class="row" >
                                <div class="col-md-4 count">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold" >Select Warehouse</label>
                                      <input type="hidden" name="product_loc_id[]" value="'.$product->product_id.'">
                                      <input type="hidden" name="qty_loc[]" value="'.$product->qty.'">
                                      <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'" >
                                        <option value="">Select Warhouse</option>';
                                        foreach($warehouse as $data){
                                          $result .= '<option value="'.$data->house_no.'">'.$data->warehouse->warehouse_name.'</option>';
                                        }

                                      $result .= '</select>';
                                      foreach($warehouse as $data){
                                        $result .= '<input type="hidden" value="'.$data->warehouse->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                      }
                                  $result .= '</div>
                                </div>
                                <div class="col-md-3 d-none  room_result'.$product->product_id .' ">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="" class="font-weight-bold " >Select Room</label>
                                            <select name="room_no[]" id="'.$product->product_id.'" onchange="room_nof(id)"  class="form-control room_no'.$product->product_id.'"  >
                                                <option value="">Select Room</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 d-none rack_result'.$product->product_id.'">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="" class="font-weight-bold" >Select Rack</label>
                                            <select name="rack_no[]" id="'.$product->product_id.'" class="form-control rack_no'.$product->product_id.'" >
                                              <option value="">Select Rack</option></select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal" >OK</button>
                          </div>
                        </div>
                      </div>
                    
                  </div>
                    <!-- location modal end-->';
                }else{
                  $result .= '<button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="product_slf(id)" id="'.$product->product_id.'"> SL </button>
                  <!-- Serial modal start-->                    
                  <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModl'.$product->product_id.'" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="serialModl'.$product->product_id.'">Product Serial</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      
                      <div class="modal-body" id="modal_sl'.$product->product_id.'"></div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                    </div>
                  </div>';
                }
              }
              $result .= '<span class="btn btn-sm btn-primary mr-1" onclick="addCartf('.$id.')" >Add</span>
            </td>
          </tr>';
        }          
      }else{
        $result .= '<tr><td colspan="3">Result empty!!!</td></tr>';
      }
      return $result;
    }



    // product serial search function
    public function product_serial_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      $product_unit = $request->product_unit;
      $qty = $request->qty; 
      $result = '';
      $serial = Product_serial::with('product')->where('company_id',$company_id)->where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();     
      if ($product_unit == 'piece' || $product_unit == 'set') {
        for ($qty; $qty>0; $qty--) { 
          $id = $product_id.'_'.$qty;
          $slId = "'$id'";
          $result .= '<div class="row serial_select'.$product_id.'">
            <div class="form-group col-8 offset-2 ">
              <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                <option value="">Select Product Serial</option>';
                foreach ($serial as $key => $value) {  
                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                }
              $result .= '</select>
              <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
              <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
            </div>
          </div>';                              
        }
      }else{
        $id = "'$product_id'";
        $sid = $product_id.'_1';
        $slId = "'$sid'";
        $result .= '<div class="row serial_select'.$product_id.'">
          <div class="col-md-5 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Product Serial:</label>
              <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                <option value="">Select Product Serial</option>';
                foreach ($serial as $key => $value) {  
                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                }
              $result .= '</select>
              <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
              
            </div>
          </div>
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Stock Qty:</label>
              <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
            </div>
          </div>
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Sale Qty:</label>
              <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
            </div>
          </div>
          <div class="col-md-1 px-1">
            <div class="form-group mt-4">
              <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
            </div>
          </div>
        </div>'; 
      }      
      return $result;
    }


    ///product add cart function
    public function product_add_cart(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id;
      $result = '';
      if ($data['edit'] == 'edit') {
        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {
            $workshop_edit_cart = Session::get('workshop_edit_cart');
            $product_id = $data['product_id'][$key];
            if (!isset($workshop_edit_cart[$product_id])){
              $workshop_edit_cart[$product_id] = [
                'product_id'=>$data['product_id'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
                'product_unit'=>$data['product_unit'][$key],
              ];

              Session::push('workshop_edit_cart', $workshop_edit_cart[$product_id]);
              Session::put('workshop_edit_cart', $workshop_edit_cart);
              $id = "'$product_id'";
              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " >
                  <td>
                    <input type="hidden" class="product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                    <input type="hidden" class="product_name'.$data['product_id'][$key].'" name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                    <input type="hidden" class="brand_name'.$data['product_id'][$key].'" name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                    <input type="hidden" class="brand_id'.$data['product_id'][$key].'" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true">
                    <input type="hidden" class="product_unit'.$data['product_id'][$key].'" name="product_unit[]" value="'.$data['product_unit'][$key].'" readonly="true">';
                    if ( $data['category_name'][$key] == 'Inverter') {
                        $result .=  $data['category_name'][$key].'<br>                         
                        Capacity: '. $data['sub_cat_name'][$key].'<br>';                          
                    }else{
                      $result .=  $data['sub_cat_name'][$key].'<br>';
                    }                              

                    if( $data['name_type'][$key] == 'Model'){
                          $result .= 'Model: '. $data['product_name'][$key];
                    }elseif( $data['name_type'][$key] == 'Size'){
                      $result .= 'Size: '. $data['product_name'][$key];
                    }elseif( $data['name_type'][$key] == 'Capacity'){
                      $result .= 'Capacity: '. $data['product_name'][$key];
                    }else{
                      $result .=  $data['product_name'][$key];
                    }
                                           
                  $result .= '</td>
                  <td>
                    <span>'.$data['brand_name'][$key].'</span>                       
                  </td>

                  <td>
                    <input type="text" class="form-control w-25 wtext-right qty'.$data['product_id'][$key].'" name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                    
                  </td>
                  <td>  
                    <button type="button" class="btn btn-sm btn-primary product_sl'.$data['product_id'][$key].'" onclick="product_slf('.$id.')" id="'.$data['product_id'][$key].'"> SL </button>

                    <!-- Serial modal start-->                    
                    <div class="modal fade text-dark" id="serial_modal'.$data['product_id'][$key].'" tabindex="-1" role="dialog" aria-labelledby="title'.$data['product_id'][$key].'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered " role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="title'.$data['product_id'][$key].'">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        
                        <div class="modal-body id="modal_sl'.$data['product_id'][$key].'">';
                          $serial = Product_serial::with('product')->where('company_id',$company_id)->where('product_id', $data['product_id'][$key])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();  
                          $qty = $data['qty'][$key];   
                          if ($data['product_unit'][$key] == 'piece' || $data['product_unit'][$key] == 'set') {
                            for ($qty; $qty>0; $qty--) { 
                              $idd = $product_id.'_'.$qty;
                              $slId = "'$idd'";
                              $result .= '<div class="row serial_select'.$product_id.'">
                                <div class="form-group col-8 offset-2 ">
                                  <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                                    <option value="">Select Product Serial</option>';
                                    foreach ($serial as $key => $value) {  
                                      $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                    }
                                  $result .= '</select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                                  <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                                </div>
                              </div>';                              
                            }
                          }else{
                            $sid = $product_id.'_1';
                            $slId = "'$sid'";
                            $result .= '<div class="row serial_select'.$product_id.'">
                              <div class="col-md-5 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Product Serial:</label>
                                  <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                                    <option value="">Select Product Serial</option>';
                                    foreach ($serial as $key => $value) {  
                                      $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                    }
                                  $result .= '</select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                                  
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                  <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                  <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
                                </div>
                              </div>
                              <div class="col-md-1 px-1">
                                <div class="form-group mt-4">
                                  <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
                                </div>
                              </div>
                            </div>'; 
                          }
                        $result .= '</div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                      </div>
                    </div>
                        <!-- Serial modal end-->   
                    <i class="btn btn-primary fa fa-edit" onclick="product_editf('.$id.')" ></i>
                    <i class="btn btn-danger fa fa-close" onclick="product_removef('.$id.')" ></i>                   
                  </td>
              </tr>';
            }
          }
        }
      }else{            
        foreach ($data['product_id'] as $key => $product) {
          if ($data['qty'][$key] > 0) {                            
            $workshop_cart = Session::get('workshop_cart');
            $product_id = $data['product_id'][$key];
            if (!isset($workshop_cart[$product_id])){
              $workshop_cart[$product_id] = [
                'product_id'=>$data['product_id'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
                'product_unit'=>$data['product_unit'][$key],
              ];
              Session::push('workshop_cart', $workshop_cart[$product_id]);
              Session::put('workshop_cart', $workshop_cart);
              $id = "'$product_id'";
              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " >
                <td>
                  <input type="hidden" class="product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                  <input type="hidden" class="product_name'.$data['product_id'][$key].'" name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                  <input type="hidden" class="brand_name'.$data['product_id'][$key].'" name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                  <input type="hidden" class="brand_id'.$data['product_id'][$key].'" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true">
                  <input type="hidden" class="product_unit'.$data['product_id'][$key].'" name="product_unit[]" value="'.$data['product_unit'][$key].'" readonly="true">';
                  if ( $data['category_name'][$key] == 'Inverter') {
                      $result .=  $data['category_name'][$key].'<br>                          
                      Capacity: '.$data['sub_cat_name'][$key].'<br>';                          
                  }else{
                    $result .=  $data['sub_cat_name'][$key].'<br>';
                  }                             

                  if( $data['name_type'][$key] == 'Model'){
                    $result .= 'Model: '. $data['product_name'][$key];
                  }elseif( $data['name_type'][$key] == 'Size'){
                    $result .= 'Size: '. $data['product_name'][$key];
                  }elseif( $data['name_type'][$key] == 'Capacity'){
                    $result .= 'Capacity: '. $data['product_name'][$key];
                  }else{
                    $result .=  $data['product_name'][$key];
                  }
                                         
                $result .= '</td>
                <td>
                  <span>'.$data['brand_name'][$key].'</span>                       
                </td>

                <td>
                  <input type="text" class="form-control w-25 text-right qty'.$data['product_id'][$key].'" name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                  
                </td>

                <td> 
                  <button type="button" class="btn btn-sm btn-primary product_sl'.$data['product_id'][$key].'" onclick="product_slf('.$id.')" > SL </button>

                    <!-- Serial modal start-->                    
                  <div class="modal fade text-dark" id="serial_modal'.$data['product_id'][$key].'" tabindex="-1" role="dialog" aria-labelledby="title'.$data['product_id'][$key].'" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="title'.$data['product_id'][$key].'">Product Serial</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>                                    
                      <div class="modal-body" id="modal_sl'.$data['product_id'][$key].'">';
                        $serial = Product_serial::with('product')->where('company_id',$company_id)->where('product_id', $data['product_id'][$key])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();   
                        $qty = $data['qty'][$key];  
                        if ($data['product_unit'][$key] == 'piece' || $data['product_unit'][$key] == 'set') {
                          for ($qty; $qty>0; $qty--) { 
                            $idd = $product_id.'_'.$qty;
                            $slId = "'$idd'";
                            $result .= '<div class="row serial_select'.$product_id.'">
                              <div class="form-group col-8 offset-2 ">
                                <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                                  <option value="">Select Product Serial</option>';
                                  foreach ($serial as $key => $value) {  
                                    $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                  }
                                $result .= '</select>
                                <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                                <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                              </div>
                            </div>';                              
                          }
                        }else{
                          $sid = $product_id.'_1';
                          $slId = "'$sid'";
                          $result .= '<div class="row serial_select'.$product_id.'">
                            <div class="col-md-5 px-1">
                              <div class="form-group">
                                <label class="font-weight-bold mb-0" >Product Serial:</label>
                                <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                                  <option value="">Select Product Serial</option>';
                                  foreach ($serial as $key => $value) {  
                                    $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                  }
                                $result .= '</select>
                                <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                                
                              </div>
                            </div>
                            <div class="col-md-3 px-1">
                              <div class="form-group">
                                <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
                              </div>
                            </div>
                            <div class="col-md-3 px-1">
                              <div class="form-group">
                                <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
                              </div>
                            </div>
                            <div class="col-md-1 px-1">
                              <div class="form-group mt-4">
                                <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
                              </div>
                            </div>
                          </div>'; 
                        } 
                      $result .= '</div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                    </div>
                  </div>
                      <!-- Serial modal end-->
                  <i class="btn btn-primary fa fa-edit" onclick="product_editf('.$id.')" ></i>
                  <i class="btn btn-danger fa fa-close" onclick="product_removef('.$id.')" ></i> 
                </td>
              </tr>';
            }
          }
        }
      }
      return $result;
    }




     ////clear function
    public function clear_all(Request $request)
    {
      $workshop_cart = Session::get('workshop_cart');
      $workshop_master_cart = Session::get('workshop_master_cart');
      $workshop_edit_cart = Session::get('workshop_edit_cart');
      unset($workshop_cart);
      unset($workshop_master_cart);
      unset($workshop_edit_cart);
      Session::put('workshop_cart');
      Session::put('workshop_master_cart');
      Session::put('workshop_edit_cart');
      return 1;        
    }



    /// product edit function
    public function product_edit(Request $request)
    {
      $product_id = $request->product_id;
      $edit = $request->edit;
      $result = '';
      if ($edit == 'edit') {
        $cart = Session::get('workshop_edit_cart');
        $product = $cart[$product_id];  
        $result .= '<tr>
          <td>
            <input type="hidden" class="product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> 
            <input type="hidden" class="product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" readonly="true"> 
            <input type="hidden"  name="edit" value="edit">';

            if ( $product['category_name'] == 'Inverter') {
              $result .=  $product['category_name'].'<br>                       
                Capacity: '. $product['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $product['sub_cat_name'].'<br>';
            }
            

            if( $product['name_type'] == 'Model'){
                $result .= 'Model: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Size'){
              $result .= 'Size: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $product['product_name'];
            }else{
              $result .=  $product['product_name'];
            }                                        
          $result .= '</td>
          <td>
            '.$product['brand_name'].'
          </td>
          <td>
            <input type="text" name="qty" class="form-control text-right qty'.$product['product_id'].'" value="'.$product['qty'].'" /> 
          </td> 
        </tr> '; 
      }else{
        $cart = Session::get('workshop_cart');
        $product = $cart[$product_id]; 
        $result .= '<tr>
          <td>
              <input type="hidden" class="product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
              <input type="hidden" class="product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
              <input type="hidden" class="brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
              <input type="hidden" class="brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
              <input type="hidden" class="name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
              <input type="hidden" class="category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
              <input type="hidden" class="sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> 
              <input type="hidden" class="product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" readonly="true"> 
              <input type="hidden"  name="edit" value="">';

            if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>                      
                Capacity: '. $product['category_name'].'<br>';                          
            }else{
              $result .=  $product['sub_cat_name'].'<br>';
            }
            

            if( $product['name_type'] == 'Model'){
                  $result .= 'Model: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Size'){
              $result .= 'Size: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $product['product_name'];
            }else{
              $result .=  $product['product_name'];
            }
                                    
          $result .= '</td>
          <td>
              '.$product['brand_name'].'
          </td>
          <td>
              <input type="text" name="qty" class="form-control text-right qty'.$product['product_id'].'" value="'.$product['qty'].'" /> 
          </td>  
        </tr> ';  
      }
      return $result; 
    }


    // product remove function
    public function product_remove(Request $request)
    {
      $product_id = $request->product_id;
      if ($request->edit == 'edit') {
        $workshop_edit_cart = Session::get('workshop_edit_cart');
        unset($workshop_edit_cart[$product_id]);
        Session::put('workshop_edit_cart', $workshop_edit_cart);
        return 1;
      }else{
        $workshop_cart = Session::get('workshop_cart');
        unset($workshop_cart[$product_id]);
        Session::put('workshop_cart', $workshop_cart);
        return 1;
      }
      
    }



    // prduct cart update function
    public function product_cart_update(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id;
      $result = '';
      if ($data['edit'] == 'edit') {
        $workshop_edit_cart = Session::get('workshop_edit_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {         
          $workshop_edit_cart[$product_id] = [
              'product_id'=>$data['product_id'],
              'product_name'=>$data['product_name'],
              'qty'=>$data['qty'],
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
              'product_unit'=>$data['product_unit'],
          ];
          Session::put('workshop_edit_cart', $workshop_edit_cart);
          $id = "'$product_id'";
          $result .= '<td onclick="product_editf(id)" id="'.$data['product_id'].'">
            <input type="hidden" class="product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
            <input type="hidden" class="product_name'.$data['product_id'].'" name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
            <input type="hidden" class="brand_name'.$data['product_id'].'" name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
            <input type="hidden" class="brand_id'.$data['product_id'].'" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> 
            <input type="hidden" class="product_unit'.$data['product_id'].'" name="product_unit[]" value="'.$data['product_unit'].'" readonly="true"> ';
            if ( $data['category_name'] == 'Inverter') {
                $result .=  $data['category_name'].'<br>                       
                Capacity: '.  $data['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $data['sub_cat_name'].'<br>';
            }
            
            if( $data['name_type'] == 'Model'){
              $result .= 'Model: '. $data['product_name'];
            }elseif( $data['name_type'] == 'Size'){
              $result .= 'Size: '. $data['product_name'];
            }elseif( $data['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $data['product_name'];
            }else{
              $result .=  $data['product_name'];
            }                      
          $result .= '</td>
          <td>
            <span>'.$data['brand_name'].'</span>                       
          </td>

          <td>
            <input type="text" class="form-control w-25 text-right qty'.$data['product_id'].'" name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >                      
          </td>

          <td> 
            <button type="button" class="btn btn-sm btn-primary product_sl'.$data['product_id'].'" onclick="product_slf(id)" id="'.$data['product_id'].'"> SL </button>
            <!-- Serial modal start-->                    
            <div class="modal fade text-dark" id="serial_modal'.$data['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="title'.$data['product_id'].'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered " role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="title'.$data['product_id'].'">Product Serial</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>                                
                <div class="modal-body" id="modal_sl'.$data['product_id'].'">';
                  $serial = Product_serial::with('product')->where('company_id',$company_id)->where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();
                  $qty = $data['qty'];  
                  if ($data['product_unit'] == 'piece' || $data['product_unit'] == 'set') {
                    for ($qty; $qty>0; $qty--) { 
                      $idd = $product_id.'_'.$qty;
                      $slId = "'$idd'";
                      $result .= '<div class="row serial_select'.$product_id.'">
                        <div class="form-group col-8 offset-2 ">
                          <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                            <option value="">Select Product Serial</option>';
                            foreach ($serial as $key => $value) {  
                              $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                            }
                          $result .= '</select>
                          <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                          <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                        </div>
                      </div>';                              
                    }
                  }else{
                    $sid = $product_id.'_1';
                    $slId = "'$sid'";
                    $result .= '<div class="row serial_select'.$product_id.'">
                      <div class="col-md-5 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Product Serial:</label>
                          <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                            <option value="">Select Product Serial</option>';
                            foreach ($serial as $key => $value) {  
                              $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                            }
                          $result .= '</select>
                          <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                          
                        </div>
                      </div>
                      <div class="col-md-3 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Stock Qty:</label>
                          <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
                        </div>
                      </div>
                      <div class="col-md-3 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Sale Qty:</label>
                          <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
                        </div>
                      </div>
                      <div class="col-md-1 px-1">
                        <div class="form-group mt-4">
                          <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
                        </div>
                      </div>
                    </div>'; 
                  }
                $result .= '</div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
              </div>
            </div>
              <!-- Serial modal end-->
            
            <i class="btn btn-primary fa fa-edit" onclick="product_editf('.$id.')" ></i>
            <i class="btn btn-danger fa fa-close" onclick="product_removef('.$id.')" ></i> 
          </td>';
        }else{              
          unset($workshop_edit_cart[$product_id]);
          Session::put('workshop_edit_cart', $workshop_edit_cart);
          $result .= 0;
        }
      }else{
        $workshop_cart = Session::get('workshop_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {         
          $workshop_cart[$product_id] = [
              'product_id'=>$data['product_id'],
              'product_name'=>$data['product_name'],
              'qty'=>$data['qty'],
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
              'product_unit'=>$data['product_unit'],
          ];
          Session::put('workshop_cart', $workshop_cart);
          $id = "'$product_id'";
          $result .= '<td onclick="product_editf(id)" id="'.$data['product_id'].'">
            <input type="hidden" class="product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
            <input type="hidden" class="product_name'.$data['product_id'].'" name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
            <input type="hidden" class="brand_name'.$data['product_id'].'" name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
            <input type="hidden" class="brand_id'.$data['product_id'].'" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> 
            <input type="hidden" class="product_unit'.$data['product_id'].'" name="product_unit[]" value="'.$data['product_unit'].'" readonly="true">';
            if ( $data['category_name'] == 'Inverter') {
                $result .=  $data['category_name'].'<br>                        
                Capacity: '.  $data['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $data['sub_cat_name'].'<br>';
            }
            if( $data['name_type'] == 'Model'){
                  $result .= 'Model: '. $data['product_name'];
            }elseif( $data['name_type'] == 'Size'){
              $result .= 'Size: '. $data['product_name'];
            }elseif( $data['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $data['product_name'];
            }else{
              $result .=  $data['product_name'];
            }                      
          $result .= '</td>
          <td>
            <span>'.$data['brand_name'].'</span>                       
          </td>
          <td >
            <input type="text" class="form-control text-right w-25 qty'.$data['product_id'].'" name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >                    
          </td>
          <td>
            <button type="button" class="btn btn-sm btn-primary product_sl'.$data['product_id'].'" onclick="product_slf(id)" id="'.$data['product_id'].'"> SL </button>
            <!-- Serial modal start-->                    
            <div class="modal fade text-dark" id="serial_modal'.$data['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="title'.$data['product_id'].'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered " role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="title'.$data['product_id'].'">Product Serial</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>                  
                <div class="modal-body" id="modal_sl'.$data['product_id'].'">';
                  $serial = Product_serial::with('product')->where('company_id',$company_id)->where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();
                  $qty = $data['qty'];  
                  if ($data['product_unit'] == 'piece' || $data['product_unit'] == 'set') {
                    for ($qty; $qty>0; $qty--) { 
                      $idd = $product_id.'_'.$qty;
                      $slId = "'$idd'";
                      $result .= '<div class="row serial_select'.$product_id.'">
                        <div class="form-group col-8 offset-2 ">
                          <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                            <option value="">Select Product Serial</option>';
                            foreach ($serial as $key => $value) {  
                              $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                            }
                          $result .= '</select>
                          <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                          <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                        </div>
                      </div>';                              
                    }
                  }else{
                    $sid = $product_id.'_1';
                    $slId = "'$sid'";
                    $result .= '<div class="row serial_select'.$product_id.'">
                      <div class="col-md-5 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Product Serial:</label>
                          <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                            <option value="">Select Product Serial</option>';
                            foreach ($serial as $key => $value) {  
                              $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                            }
                          $result .= '</select>
                          <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
                          
                        </div>
                      </div>
                      <div class="col-md-3 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Stock Qty:</label>
                          <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
                        </div>
                      </div>
                      <div class="col-md-3 px-1">
                        <div class="form-group">
                          <label class="font-weight-bold mb-0" >Sale Qty:</label>
                          <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
                        </div>
                      </div>
                      <div class="col-md-1 px-1">
                        <div class="form-group mt-4">
                          <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
                        </div>
                      </div>
                    </div>'; 
                  }
                $result .= '</div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
              </div>
            </div>
              <!-- Serial modal end-->
              
              <i class="btn btn-primary fa fa-edit" onclick="product_editf('.$id.')" ></i>
              <i class="btn btn-danger fa fa-close" onclick="product_removef('.$id.')" ></i> 
          </td>';
        }else{
          unset($workshop_cart[$product_id]);
          Session::put('workshop_cart', $workshop_cart);
          $result .= 0;
        }
      }
      return $result;        
    }



    ////workshop challan store function
    public function store(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all();
      $date = date('Y-m');
      $workshop = Workshop_challan_master::where('company_id', $company_id)->where('count', $date)->get();
      $workshop_d = Workshop_challan_delete_master::where('company_id', $company_id)->where('count', $date)->get();
      //print_r($invoice);
      $total = (count($workshop)+count($workshop_d)+1);
      $leng = strlen($total);
      if ($leng == 1) {
        $challan_no = 'WC-'.date('Y').''.date('m').''.date('d').'0'.$total;
          
      }else{
        $challan_no = 'WC-'.date('Y').''.date('m').''.date('d').''.$total;
      }
        
      /// data insert in workshop challan master table
      $data_m = array();
      $data_m['workshop_challan_no'] = $challan_no;
      $data_m['company_id'] = $company_id;
      $data_m['supplier_id'] = $data['supplier_id'];
      $data_m['factory_id'] = $data['factory_id'];
      $data_m['count'] = date('Y-m');
      $data_m['refer_by'] = $data['refer_by'];
      $data_m['note'] = $data['note'];
      $data_m['edit_status'] = 'open';
      $data_m['user_id'] = $user_id;
      $data_m['created_at'] = Carbon::now();
      $result_m = Workshop_challan_master::insert($data_m);

      /// data insert in quotation details table
      foreach ($data['product_id'] as $key => $value) {
        $data_d = array();
        $data_d['workshop_challan_no'] = $challan_no;
        $data_d['company_id'] = $company_id;
        $data_d['supplier_id'] = $data['supplier_id'];
        $data_d['product_id'] = $data['product_id'][$key];
        $data_d['qty'] = $data['qty'][$key];
        $data_d['created_at'] = Carbon::now();
        $result_d = Workshop_challan_detail::insert($data_d);
      }

      if (isset($data['product_sl'])) {
        foreach ($data['product_sl'] as $key => $value) {
          $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->first();
          $data_s = array();
          $data_s['company_id'] = $company_id;
          $data_s['workshop_challan_no'] = $challan_no;              
          $data_s['product_id'] = $data['product_sl_id'][$key];
          $data_s['qty'] = $data['qty_sl'][$key];
          $data_s['product_sl'] = $data['product_sl'][$key];
          $data_s['lot_no'] = $stock_p->lot_no; 
          $data_s['supplier_id'] = $data['supplier_id'];  
          $data_s['created_at'] = Carbon::now();  
          $result_s = Workshop_challan_product_serial::insert($data_s);
        }
      }

      if ($result_d && $result_m) {
        $workshop_cart = Session::get('workshop_cart');
        unset($workshop_cart);
        Session::put('workshop_cart');
        Toastr::success('Workshop Challan created successfully.','Success');
        return back();
      }else{
        Toastr::warning('Workshop Challan created fail.','Fail');
        return back();
      }
        
    }




    public function workshop_challan_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $result = '';
      $workshop = Workshop_challan_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->latest()->get();
      if (count($workshop) > 0) {
        $result .= '<option value="">Select Challan No </option>';
        foreach ($workshop as $key => $value) {
            $result .= '<option value="'.$value->workshop_challan_no.'" >'.$value->workshop_challan_no.'</option>';
        }
      }else{
        $result .= '<option value="">Challan Not Found!!! </option>';
      }
      return $result;
    }


    /// quotation product select
    public function workshop_product(Request $request)
    {
      $workshop_master_cart = Session::get('workshop_master_cart');
      $workshop_edit_cart = Session::get('workshop_edit_cart');
      unset($workshop_master_cart);
      unset($workshop_edit_cart);
      Session::put('workshop_master_cart');
      Session::put('workshop_edit_cart');

      $company_id = Auth::user()->company_id;
      $workshop_challan_no = $request->challan_no;
      $supplier_id = $request->supplier_id;

      $details = Workshop_challan_detail::with('productv')->where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->where('supplier_id', $supplier_id)->get();
      $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->where('supplier_id', $supplier_id)->first();
     $workshop_master_cart = Session::get('workshop_master_cart');
      if (!isset($workshop_master_cart[$master->workshop_challan_no])){
        $workshop_master_cart[$master->workshop_challan_no] = [
          'workshop_challan_no'=>$master->workshop_challan_no,
          'supplier_id'=>$master->supplier_id,
          'factory_id'=>$master->factory_id,
          'checked_by'=>$master->checked_by,
          'refer_by'=>$master->refer_by,
          'note'=>$master->note,
          'edit_status'=>$master->edit_status,
        ];

        Session::push('workshop_master_cart', $workshop_master_cart[$master->workshop_challan_no]);
        Session::put('workshop_master_cart', $workshop_master_cart);
      }
        
      foreach ($details as $key => $value) {
        $workshop_edit_cart = Session::get('workshop_edit_cart');
        $product_id = $value->product_id;
        if (!isset($workshop_edit_cart[$product_id])){
          $workshop_edit_cart[$product_id] = [
            'product_id'=>$product_id,
            'product_name'=>$value->productv->product_name,
            'qty'=>$value->qty,
            'brand_id'=>$value->productv->brand_id,
            'brand_name'=>$value->productv->brand_name,               
            'name_type'=>$value->productv->name_type,
            'sub_cat_name'=>$value->productv->sub_cat_name,
            'category_name'=>$value->productv->category_name,
            'product_unit'=>$value->productv->product_unit,
          ];
          Session::push('workshop_edit_cart', $workshop_edit_cart[$product_id]);
          Session::put('workshop_edit_cart', $workshop_edit_cart);
        }
      }
      return 1;
    }


    public function workshop_challan_update(Request $request)
    {
        $data = $request->all();
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->first();
        $edit_id = Workshop_challan_edit_master::max('edit_id')+1;
       
        if ($master->edit_status == 'open') {
            /// data insert in quotaion edit master table
          $data_em = array();
          $data_em['edit_id'] = $edit_id;
          $data_em['workshop_challan_no'] = $master->workshop_challan_no;
          $data_em['company_id'] = $company_id;
          $data_em['supplier_id'] = $master->supplier_id;
          $data_em['factory_id'] = $master->factory_id;
          $data_em['count'] = $master->count;
          $data_em['checked_by'] = $master->checked_by;
          $data_em['refer_by'] = $master->refer_by;
          $data_em['received_by'] = $master->received_by;
          $data_em['note'] = $master->note;
          $data_em['received_note'] = $master->received_note;
          $data_em['receive_status'] = $master->receive_status;
          $data_em['user_id'] = $master->user_id;
          $data_em['edit_user'] = $user_id;
          $data_em['created_at'] = Carbon::now();
          $result_em = Workshop_challan_edit_master::insert($data_em);

            /// data insert in quotation edit detail table
          $details = Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->get();
          foreach ($details as $key => $value) {            
              $data_ed = array();
              $data_ed['edit_id'] = $edit_id;
              $data_ed['company_id'] = $company_id;
              $data_ed['workshop_challan_no'] = $value->workshop_challan_no;
              $data_ed['product_id'] = $value->product_id;
              $data_ed['supplier_id'] = $value->supplier_id;
              $data_ed['qty'] = $value->qty;
              $data_ed['created_at'] = Carbon::now();
              $result_ed = Workshop_challan_edit_detail::insert($data_ed);

              Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->where('product_id', $value->product_id)->delete();
          }

          $old_serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->get();

          foreach ($old_serial as $key => $valuesl) {
            $data_os = array();
              $data_os['edit_id'] = $edit_id;
              $data_os['company_id'] = $company_id;
              $data_os['workshop_challan_no'] = $valuesl->workshop_challan_no;              
              $data_os['product_id'] = $valuesl->product_id;
              $data_os['qty'] = $valuesl->qty;
              $data_os['product_sl'] = $valuesl->product_sl;
              $data_os['lot_no'] = $valuesl->lot_no; 
              $data_os['supplier_id'] = $valuesl->supplier_id;
              $data_os['created_at'] = Carbon::now();
              $result_s = Workshop_challan_product_edit_serial::insert($data_os);

              Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->where('product_id', $valuesl->product_id)->delete();
              
          }
            
              // data update section
          /// data insert in workshop challan master table
          $data_m = array();
          $data_m['supplier_id'] = $data['supplier_id'];
          $data_m['refer_by'] = $data['refer_by'];
          $data_m['factory_id'] = $data['factory_id'];
          $data_m['note'] = $data['note'];
          $data_m['edit_status'] = 'open';
          $data_m['checked_by'] = null;
          $data_m['user_id'] = $user_id;
          $data_m['updated_at'] = Carbon::now();
          $result_m = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $data['challan_no'])->update($data_m);


          /// data insert in quotation details table
          foreach ($data['product_id'] as $key => $value) {
              $data_d = array();
              $data_d['workshop_challan_no'] = $data['challan_no'];
              $data_d['company_id'] = $company_id;
              $data_d['supplier_id'] = $data['supplier_id'];
              $data_d['product_id'] = $data['product_id'][$key];
              $data_d['qty'] = $data['qty'][$key];
              $data_d['created_at'] = Carbon::now();
              $result_d = Workshop_challan_detail::insert($data_d);
          }

          

          if (isset($data['product_sl'])) {
            foreach ($data['product_sl'] as $key => $value) {
              $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->where('qty','>',0)->where('status', 1)->first();
              $data_s = array();
              $data_s['company_id'] = $company_id;
              $data_s['workshop_challan_no'] = $data['challan_no'];              
              $data_s['product_id'] = $data['product_sl_id'][$key];
              $data_s['qty'] = $data['qty_sl'][$key];
              $data_s['product_sl'] = $data['product_sl'][$key];
              $data_s['lot_no'] = $stock_p->lot_no; 
              $data_s['supplier_id'] = $data['supplier_id'];  
              $data_s['created_at'] = Carbon::now();  
              $result_s = Workshop_challan_product_serial::insert($data_s);
            }
          }



            ///again data updae for product location
            if (isset($data['product_loc_id'])) {
              foreach ($data['product_loc_id'] as $key => $value) {
                /// location detail update
                $temp_qty =  $data['qty_loc'][$key];
                while ($temp_qty > 0) {     

                  $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('status', 1)->where('qty', '>', 0)->orderby('customer_id')->first();          
                  if ($location_d->qty > $temp_qty) {
                    $data_s = array();
                    $data_s['company_id'] = $company_id;
                    $data_s['workshop_challan_no'] = $data['challan_no'];              
                    $data_s['product_id'] = $data['product_loc_id'][$key];
                    $data_s['qty'] = $temp_qty; 
                    $data_s['product_sl'] = 'S0';
                    $data_s['lot_no'] = $location_d->lot_no;
                    $data_s['supplier_id'] = $data['supplier_id'];  
                    $data_s['created_at'] = Carbon::now();  
                    $result_s = Workshop_challan_product_serial::insert($data_s);
                    $temp_qty = 0;
                  }else{            
                    
                    $data_s = array();
                    $data_s['company_id'] = $company_id;
                    $data_s['workshop_challan_no'] = $data['challan_no'];              
                    $data_s['product_id'] = $data['product_loc_id'][$key];
                    $data_s['qty'] = $location_d->qty; 
                    $data_s['product_sl'] = 'S0';
                    $data_s['lot_no'] = $location_d->lot_no;
                    $data_s['supplier_id'] = $data['supplier_id'];    
                    $data_s['created_at'] = Carbon::now();    
                    $result_s = Workshop_challan_product_serial::insert($data_s);

                    $temp_qty = $temp_qty - $location_d->qty;
                  }
                }

              }
            }

            if ($result_d && $result_m) {
                $workshop_master_cart = Session::get('workshop_master_cart');
                $workshop_edit_cart = Session::get('workshop_edit_cart');
                unset($workshop_master_cart);
                unset($workshop_edit_cart);
                Session::put('workshop_master_cart');
                Session::put('workshop_edit_cart');
                Toastr::success('Workshop challan updated successfully.','Updated');
                return back();
            }else{
                Toastr::warning('Workshop challan updated fail.','Fail');
                return back();
            }
        }else{
            $workshop_master_cart = Session::get('workshop_master_cart');
            $workshop_edit_cart = Session::get('workshop_edit_cart');
            unset($workshop_master_cart);
            unset($workshop_edit_cart);
            Session::put('workshop_master_cart');
            Session::put('workshop_edit_cart');
            Toastr::warning('Workshop challan updated fail.','Fail');
            return back();
        }

    }



            /// quotation delete function
    public function workshop_product_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $challan_no = $request->challan_no;
        $supplier_id = $request->supplier_id;
        $master = Workshop_challan_master::with('supplier')->where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('supplier_id', $supplier_id)->first();
        $details = Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('supplier_id', $supplier_id)->get();
        $result = '';
        $result .= '<div class="col-md-12 p-3">';
            if ($master->edit_status == 'locked') {
                $result .= '<span class="font-weight-bold p-2 text-right mb-2 text-danger">This Challan is Locked.</span>';
            }

            $result .= '<div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Challan No:</label>
                  <div class="col-sm-8">
                    <input type="text" name="challan_no"  class="form-control" id="staticEmail" value="'.$master->workshop_challan_no.'" readonly="">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
                  <div class="col-sm-8">
                    <select name="supplier_id" id="" class="form-control">
                      <option value="'.$master->supplier_id.'">'.$master->supplier->company_name.',&nbsp;'.$master->supplier->address.'</option>                      
                    </select>
                  </div>
                </div>
              </div>

              

            </div>
        </div>
        
        <div class="row mt-2 edit_section">   
              <div class="col-md-12 ">
                <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
                  <thead class="font-weight-bold bg-primary">                  
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Qty</th>                    
                  </thead>
                  <tbody>';                   
                    foreach($details as $key => $data){                      
                      $result .= '<tr class="hide_row'.$data->product_id.' " >
                      
                          <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data->product_id.'" readonly="true"> 
                          

                          <td>';
                            if ( $data->product->sub_category->category->category_name == 'Inverter') {
                                  $result .=  $data->product->sub_category->category->category_name.'<br>';                          
                              }else{
                                $result .=  $data->product->sub_category->sub_cat_name.'<br>';
                              }
                              

                              if( $data->product->name_type == 'Model'){
                                    $result .= 'Model: '. $data->product->product_name;
                              }                          
                              elseif( $data->product->name_type == 'Size'){
                                $result .= 'Size: '. $data->product->product_name;
                              }                          
                              elseif( $data->product->name_type == 'Capacity'){
                                $result .= 'Capacity: '. $data->product->product_name;
                              }
                                  
                              else{
                                $result .=  $data->product->product_name;
                              }                     
                          $result .= '</td>
                          <td>
                            <span>'.$data->product->brand->brand_name.'</span>                       
                          </td>

                          <td>
                            <input type="text" class="form-control qty'.$data->product_id.'" name="qty[]" value="'.$data->qty.'" readonly="true" autocomplete="off" >
                          </td>


                      </tr>';
                    }                  
                $result .= '</tbody>
            
                 
                </table>             
              </div>';           
              if($master->edit_status == 'open'){
                $result .= '<div class="col-md-12 ">
                <button type="submit" class="btn btn-primary enter_btn  mb-3 float-right" >Delete</button>
              </div>';
            }
      
        $result .= '</div>';
      return $result;
        
    }


      /// quotation delete submit function
    public function workshop_delete_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;        
        $challan_no = $request->challan_no;
        $supplier_id = $request->supplier_id;
        $user_id = Auth::user()->emp_id;
        $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('supplier_id', $supplier_id)->first();
      
       if ($master->edit_status == 'open') {
            /// data insert in challna edit master table
            $data_dm = array();
            $data_dm['workshop_challan_no'] = $challan_no;
            $data_dm['company_id'] = $company_id;
            $data_dm['supplier_id'] = $master->supplier_id;
            $data_dm['factory_id'] = $master->factory_id;
            $data_dm['count'] = $master->count;
            $data_dm['checked_by'] = $master->checked_by;
            $data_dm['edit_status'] = $master->edit_status;
            $data_dm['receive_status'] = $master->receive_status;
            $data_dm['note'] = $master->note;
            $data_dm['user_id'] = $master->user_id;
            $data_dm['print'] = $master->print;
            $data_dm['delete_user'] = $user_id;
            $data_dm['created_at'] = Carbon::now();
            $result_dm = Workshop_challan_delete_master::insert($data_dm);  

            $details = Workshop_challan_detail::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('workshop_challan_no', $challan_no)->get();
            foreach ($details as $key => $value) {            
              $data_dd = array();
              $data_dd['workshop_challan_no'] = $challan_no;
              $data_dd['company_id'] = $company_id;
              $data_dd['product_id'] = $value->product_id;
              $data_dd['supplier_id'] = $value->supplier_id;
              $data_dd['qty'] = $value->qty;
              $data_dd['created_at'] = Carbon::now();
              $result_dd = Workshop_challan_delete_detail::insert($data_dd);

              Workshop_challan_detail::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('product_id', $value->product_id)->delete();
            }


            $old_serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->get();

            foreach ($old_serial as $key => $valuesl) {
              $data_os = array();
                $data_os['company_id'] = $company_id;
                $data_os['workshop_challan_no'] = $valuesl->workshop_challan_no;              
                $data_os['product_id'] = $valuesl->product_id;
                $data_os['qty'] = $valuesl->qty;
                $data_os['product_sl'] = $valuesl->product_sl;
                $data_os['lot_no'] = $valuesl->lot_no; 
                $data_os['supplier_id'] = $valuesl->supplier_id;
                $data_os['created_at'] = Carbon::now();
                $result_s = Workshop_challan_product_delete_serial::insert($data_os);

                Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('product_id', $valuesl->product_id)->delete();
                
            }

            $delete_m = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $challan_no)->where('supplier_id', $supplier_id)->delete();

            if ($delete_m) {
                Toastr::success('Workshop Challan deleted successfully','Success');
                return back();
            }else{
                Toastr::warning('Workshop Challan deleted fail','Fail');
                return back();
            }
        }else{
            Toastr::warning('Workshop Challan deleted fail','Fail');
            return back();
        }
    }

      // workshop challan function end



      // workshop product receive function end
    public function product_receive($workshop_challan_no)
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['company_id'] = $company_id;
      $data['master'] = Workshop_challan_master::with('supplier')->where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->first();
      $data['product'] = Workshop_challan_detail::with('productv')->where('company_id', $company_id)->where('workshop_challan_no', $workshop_challan_no)->where('received_status',0)->get();
      $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $data['purposes'] = Cash_req_purpose::where('purpose_type','office_expenses_requisition')->whereNotNull('name')->orderBy('name')->get();
      return view('workshop.product_receive',$data);
    }


    public function workshop_challan_serial(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      $workshop_challan_no = $request->workshop_challan_no;
      $product_unit = $request->product_unit;
      $qty = $request->qty; 
      $serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('workshop_challan_no', $workshop_challan_no)->where('received_status', 0)->get();
      $result = '';
      if ($product_unit == 'piece' || $product_unit == 'set') {
        for ($qty; $qty>0; $qty--) { 
          $idd = $product_id.'_'.$qty;
          $slId = "'$idd'";
          $result .= '<div class="row serial_select'.$product_id.'">
            <div class="form-group col-8 offset-2 ">
              <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                <option value="">Select Product Serial</option>';
                foreach ($serial as $key => $value) {  
                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                }
              $result .= '</select>
              <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
              <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
            </div>
          </div>';                              
        }
      }else{
        $sid = $product_id.'_1';
        $id = "'$product_id'";
        $slId = "'$sid'";
        $result .= '<div class="row serial_select'.$product_id.'">
          <div class="col-md-5 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Product Serial:</label>
              <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                <option value="">Select Product Serial</option>';
                foreach ($serial as $key => $value) {  
                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                }
              $result .= '</select>
              <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
              
            </div>
          </div>
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Challan Qty:</label>
              <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product_id.'_1 " value="" readonly="true"  >
            </div>
          </div>
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label class="font-weight-bold mb-0" >Sale Qty:</label>
              <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >              
            </div>
          </div>
          <div class="col-md-1 px-1">
            <div class="form-group mt-4">
              <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
            </div>
          </div>
        </div>'; 
      }
      return $result;
    }




    public function received_store(Request $request, $workshop_challan_no)
    {
        $data = $request->all();
        $date = date('Y-m');
        $user_id = Auth::user()->emp_id;
        $company_id = Auth::user()->company_id;
        $workshopd = Workshop_product_receive_master::where('company_id', $company_id)->where('count', $date)->get();
        $workshopd_d = Workshop_product_receive_delete_master::where('company_id', $company_id)->where('count', $date)->get();
        //print_r($invoice);
        $total = (count($workshopd)+count($workshopd_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
          $receive_id = date('Y').''.date('m').''.date('d').'0'.$total;            
        }else{
          $receive_id = date('Y').''.date('m').''.date('d').''.$total;
        }

        $data_m = array();
        $data_m['workshop_challan_no'] = $data['workshop_challan_no'];
        $data_m['receive_id'] = $receive_id;
        $data_m['company_id'] = $company_id;
        $data_m['count'] = $date;
        $data_m['received_by'] = $data['received_by'];
        $data_m['supplier_id'] = $data['supplier_id'];
        $data_m['edit_status'] = 'open';
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = Carbon::now();
        $result_m = Workshop_product_receive_master::insert($data_m);
        if ($result_m) {
          foreach ($data['product_id'] as $key => $value) {
            if ($data['qty'][$key]>0) {
              $detail = Workshop_challan_detail::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->where('workshop_challan_no', $data['workshop_challan_no'])->first();
              $data_d = array();
              $data_d['company_id'] = $company_id;
              $data_d['receive_id'] = $receive_id;
              $data_d['workshop_challan_no'] = $workshop_challan_no;
              $data_d['supplier_id'] = $data['supplier_id'];
              $data_d['product_id'] = $data['product_id'][$key];
              $data_d['qty'] = $data['qty'][$key];
              $data_d['created_at'] = Carbon::now();
              $result_d = Workshop_product_receive_detail::insert($data_d);
              $data_rd = array();
              $received_qty = $detail->received_qty + $data['qty'][$key];
              if ($received_qty == $detail->qty) {
                $data_rd['received_status'] = 1;
              }
              $data_rd['received_qty'] = $received_qty;
              $data_rd['updated_at'] = Carbon::now();
              $result_rd = Workshop_challan_detail::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->where('workshop_challan_no', $data['workshop_challan_no'])->update($data_rd);
            }
          }

          if (isset($data['product_sl'])) {
            foreach ($data['product_sl'] as $key => $value) {
              $serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('workshop_challan_no', $data['workshop_challan_no'])->where('product_sl', $data['product_sl'][$key])->first();
              $data_s = array();
              $data_s['receive_id'] = $receive_id;
              $data_s['company_id'] = $company_id;
              $data_s['workshop_challan_no'] = $data['workshop_challan_no'];              
              $data_s['product_id'] = $data['product_sl_id'][$key];
              $data_s['qty'] = $data['qty_sl'][$key];
              $data_s['product_sl'] = $data['product_sl'][$key];
              $data_s['supplier_id'] = $data['supplier_id'];  
              $data_s['created_at'] = Carbon::now();  
              $result_s = Workshop_product_receive_serial::insert($data_s);

              $data_sl = array();
              $received_qty = $serial->received_qty + $data['qty_sl'][$key];
              if ($received_qty == $serial->qty) {
                $data_sl['received_status'] = 1;
              }
              $data_sl['received_qty'] = $received_qty;
              $data_sl['updated_at'] = Carbon::now();
              $result_rd = Workshop_challan_product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('workshop_challan_no', $data['workshop_challan_no'])->where('product_sl', $data['product_sl'][$key])->update($data_sl);
            }
          }

          if ($data['invoice_no'] != null && $data['net_amount']>0) {
            $challan = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no', $data['workshop_challan_no'])->first();
            $date = date('Y-m');
            $bill = Workshop_bill_master::where('company_id', $company_id)->where('count', $date)->count();
            $bill_d = Workshop_bill_delete_master::where('company_id', $company_id)->where('count', $date)->count();        
            $total = ($bill+$bill_d+1);
            $leng = strlen($total);
            if ($leng == 1) {
              $bill_no = date('Y').''.date('m').''.date('d').'0'.$total;                
            }else{
              $bill_no = date('Y').''.date('m').''.date('d').''.$total;
            }

            $store_wbm = array();
            $store_wbm['workshop_bill_no'] = $bill_no;
            $store_wbm['company_id'] = $company_id;
            $store_wbm['supplier_id'] = $data['supplier_id'];
            $store_wbm['invoice_date'] = date_format(date_create($data['invoice_date']),"Y-m-d");
            $store_wbm['invoice_no'] = $data['invoice_no'];
            $store_wbm['purpose_type_id'] = $data['purpose_type_id'];
            $store_wbm['factory_id'] = $challan->factory_id;
            $store_wbm['workshop_challan_no'] = $data['workshop_challan_no'];
            $store_wbm['count'] = $date;
            $store_wbm['sub_total'] = str_replace(",","",$data['net_amount']);
            $store_wbm['discount'] = 0;
            $store_wbm['net_amount'] = str_replace(",","",$data['net_amount']);
            $store_wbm['due_amount'] = str_replace(",","",$data['net_amount']);
            $store_wbm['paid_amount'] = 0;
            $store_wbm['note'] = $data['note'];
            $store_wbm['status'] = 'open';
            $store_wbm['user_id'] = $user_id;
            $store_wbm['created_at'] = Carbon::now();
            $result_wbm = Workshop_bill_master::insert($store_wbm);

            foreach ($data['product_id'] as $keywb => $value) {
              if ($data['qty'][$keywb]>0) {
                $store_wbd = array();
                $store_wbd['workshop_bill_no'] = $bill_no;
                $store_wbd['company_id'] = $company_id;
                $store_wbd['invoice_no'] = $data['invoice_no'];;
                $store_wbd['product_id'] = $data['product_id'][$keywb];
                $store_wbd['qty'] = $data['qty'][$keywb];
                $store_wbd['unit_cost'] = str_replace(",","",$data['unit_cost'][$keywb]);
                $store_wbd['total_cost'] = str_replace(",","",$data['total_cost'][$keywb]);
                $store_wbd['created_at'] = Carbon::now();
                $result_wbd = Workshop_bill_product_detail::insert($store_wbd);
              } 
            }
          }          
          Toastr::success('Workshop product received successfully.','Success');
          return redirect()->route('report.workshop-challan-report');
          
        }else{
          Toastr::warning('Workshop product received fail.','Fail');
          return back();
        }
    }


      // stock serial qty function
  public function stock_serial_qty(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $product_id = $request->product_id;
    $product_sl = $request->product_sl;
    $workshop_challan_no = $request->workshop_challan_no;
    $serial = Workshop_challan_product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('product_sl', $product_sl)->where('workshop_challan_no', $workshop_challan_no)->first();
    return ($serial->qty - $serial->received_qty);
  }


    // product serial add function
  public function product_serial_add(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $product_id = $request->product_id;
    $workshop_challan_no = $request->workshop_challan_no;
    $qty = $request->qty;
    $serials = Workshop_challan_product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('workshop_challan_no', $workshop_challan_no)->where('received_status', 0)->get();
    $result = ''; 
    $last_id = $request->last_id;
    $num = rand(10,100);
    $sid = $product_id.'_'.$last_id.$num;
    $slId = "'$sid'";
    $result .= '<div class="row serial_select'.$product_id.' slremove'.$sid.'">
      <div class="col-md-5 px-1">
        <div class="form-group ">
          <label class="font-weight-bold mb-0" >Product Serial:</label>
          <select name="product_sl[]" class="form-control mb-1 px-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$sid.'  " onchange="productSerialCheck('.$slId.')" >
            <option value="">Select Product Serial</option>';
            foreach ($serials as $key => $value) {  
              $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
            }
          $result .= '</select>
          <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
          
        </div>
      </div>
      <div class="col-md-3 px-1">
        <div class="form-group">
          <label class="font-weight-bold mb-0" >Stock Qty:</label>
          <input type="number" class="form-control text-right px-1 lot_stock_qty'.$sid.' " value="" readonly="true"  >
        </div>
      </div>
      <div class="col-md-3 px-1">
        <div class="form-group">
          <label class="font-weight-bold mb-0" >Product Serial:</label>
          <input type="number" class="form-control text-right px-1 qty_sl'.$product_id.' qty_sl'.$sid.' " name="qty_sl[]" value="'.$qty.'" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')">
        </div>
      </div>
      <div class="col-md-1 px-1">
        <div class="form-group mt-4">
          <i class="btn btn-danger fa fa-minus" onclick="removeserialf('.$slId.')" ></i>
        </div>
      </div>
    </div>'; 
                             
    return $result;
  }

      // workshop product receive function end








}
