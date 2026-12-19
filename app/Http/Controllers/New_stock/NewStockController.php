<?php

namespace App\Http\Controllers\Product;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Supplier_type;
use App\Model\Supplier_category;
use App\Model\Supplier;
use App\Model\Warehouse;
use App\Model\Warehouse_room;
use App\Model\Rack;
use App\Model\Location_detail;
use App\Model\Location_edit_detail;
use App\Model\Product;
use App\Model\Product_stock_view;
use App\Model\Product_serial;
use App\Model\Product_edit_serial;
use App\Model\Product_view;
use App\Model\Purchase_master;
use App\Model\Purchase_edit_master;
use App\Model\Purchase_detail;
use App\Model\Purchase_edit_detail;
use App\Model\Purchase_supplier;
use App\Model\Purchase_details_view;
use App\Model\Purchase_delete_master;
use App\Model\Purchase_delete_detail;
use App\Model\Location_delete_detail;
use App\Model\Product_delete_serial;
use App\Model\Foreign_purchase_detail;
use App\Model\Foreign_purchase_edit_detail;
use App\Model\Foreign_purchase_delete_detail;
use App\Model\Supplier_due;
use App\Model\Supplier_due_detail;
use App\Model\Requisition_master;
use App\Model\Product_stock;
use App\Model\Product_type;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Sub_category;
use App\Model\Client;

use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
class NewStockController extends Controller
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

    public function create()
    {
      
        $company_id = Auth::user()->company_id;
        $data = [];
        $Product_type = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
        $Suppliers = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
        // $brands = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
        // $categories = Category::where('company_id', $company_id)->orderBy('category_name')->get();
        // $sub_categories = Sub_category::where('company_id', $company_id)->orderBy('sub_cat_name')->get();
        // $warehouse = Warehouse::where('company_id', $company_id)->get();
        $requisition = Requisition_master::with('factory')->where('company_id', $company_id)->where('requisition_type','purchase')->latest()->get();
        $client = Client::where('company_id', $company_id)->get();

        $date = date('Y-m');
        $invoice = Purchase_master::where('company_id', $company_id)->where('date', $date)->get();
        $invoice_d = Purchase_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = ((count($invoice) + count($invoice_d)) + 1);
        $leng = strlen($total);
        if ($leng == 1) {
            $lot_no = 'Lot-'.date('Y').''.date('m').''.date('d').'0'.$total;            
        }else{
           $lot_no = 'Lot-'.date('Y').''.date('m').''.date('d').''.$total;
        }

      return view('product.new_stock', compact('Product_type','Suppliers','client','lot_no','requisition'));

    }




    public function new_buyproduct_sear(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $stock_in_type = $request->stock_in_type;
      $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
      $brand = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
      $warehouse = Warehouse::where('company_id', $company_id)->where('company_id', $company_id)->get();       
      if (count($data) > 0) {
          foreach ($data as $key => $product) {               
            echo '
              <tr id="hide_row'.$product->product_id.' ">   
                  <td>
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 

                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">';
                    if ($product->category_name == 'Inverter') {
                      echo $product->category_name.'<br>';                         
                    }else{
                      echo $product->sub_cat_name.'<br>';
                    }

                    if($product->name_type == 'Model'){
                          echo 'Model: '.$product->product_name;
                    }                          
                    elseif($product->name_type == 'Size'){
                      echo 'Size: '.$product->product_name;
                    }                          
                    elseif($product->name_type == 'Capacity'){
                      echo 'Capacity: '.$product->product_name;
                    }
                        
                    else{
                      echo $product->product_name;
                    }                       
                  echo '</td>
                  <td>
                    <span>'.$product->brand_name.'</span>                       
                  </td>

                  <td>
                    <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                  </td>

                  <td>
                    <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                  </td>';

                  if ($stock_in_type == 'foreign') {
                    echo '<td>
                      <input type="text" readonly="true" class="form-control buy_price_bdt buy_price_bdt'.$product->product_id.'" name="buy_price_bdt[]" value="0" onClick="this.select();" autocomplete="off" >                           
                    </td>
                    <td>
                      <input type="number" min="0" class="form-control unit_freight_cost unit_freight_cost'.$product->product_id.'" name="unit_freight_cost[]" value="0" onkeyup="unit_freight_costf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >                           
                    </td> ';
                  }
                  

                  echo '<td>
                      <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                  </td>

                  <td>
                    <button type="button" class="btn btn-sm btn-primary loc_btn'.$product->product_id.'" onclick="locationf(id)" id="'.$product->product_id.'"> Select Location </button>
                    
                    <div class="d-block">
                        <span class="lo_houseNo'.$product->product_id.'"></span>  &nbsp; &nbsp; &nbsp;
                        <span class="lo_roomNo'.$product->product_id.'"></span>&nbsp; &nbsp; &nbsp;
                        <span class="lo_rackNo'.$product->product_id.'"></span>
                    </div>
                              
                    <span id="location_result'.$product->product_id.'"></span>

                    <div class="modal fade" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                   
                    
                      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Opening Stock</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" id="locationarea'.$product->product_id.'">
                            
                            <div class="row" >
                                <div class="col-md-3 count">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold" >Select Warehouse</label>
                                      <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'" >
                                        <option value="">Select Warhouse</option>';
                                        foreach($warehouse as $data){
                                          echo '<option value="'.$data->house_no.'">'.$data->warehouse_name.'</option>';
                                        }

                                      echo '</select>';
                                      foreach($warehouse as $data){
                                            echo '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                        }
                                  echo '</div>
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
                            <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf(id)" id="'.$product->product_id.'">OK</button>
                          </div>
                        </div>
                      </div>
                    
                    </div>

                    <!-- product serial modal -->
                    <div class="modal fade" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="col-4  offset-6">
                        <div class="form-group row">
                            <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                            <div class="col-sm-3">
                              <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product->product_id.'" id="'.$product->product_id.'"  >
                            </div>
                          </div>
                      </div>
                      <div class="modal-body col-8 offset-2" id="modal_sl'.$product->product_id.'"
                        >
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                    </div>
                    </div>
                  </td> 

                  <td>
                    <button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="product_slf(id)" id="'.$product->product_id.'"> SL </button>
                  </td>  

              </tr>';
          }
      }else{
          echo '<tr><td colspan="8">Result empty!!!</td></tr>';
      }
    }


    /// product add to cart
    public function product_add_cart(Request $request)
    {
        $data = $request->all();
        $edit = $data['edit_in'];
        $company_id = Auth::user()->company_id;
        $purchase_type = $data['purchase_type']; 
        if($edit == 'edit') {
          foreach ($data['product_sl'] as $key => $value) {
            $cart = Session::get('edit_stock_cart');
            $product_id = $data['product_sl_id'][$key];
            if (isset($cart[$product_id])) {
             
            }else{
              $eserial_cart = Session::get('eserial_cart');
              $product_id = $data['product_sl_id'][$key];
              $cid = $product_id.''.$value;
              if (isset($eserial_cart[$cid])) {
                  $eserial_cart[$cid]=[                        
                      'product_id'=>$product_id,
                      'product_sl'=>$value,
                      'qty_sl'=>$data['qty_sl'][$key],
                  ];
                  
                  Session::push('eserial_cart',$eserial_cart[$cid]);
                  Session::put('eserial_cart', $eserial_cart);
              }else{
                  $eserial_cart[$cid]=[                        
                      'product_id'=>$product_id,
                      'product_sl'=>$value,
                      'qty_sl'=>$data['qty_sl'][$key],
                  ];
                  Session::push('eserial_cart',$eserial_cart[$cid]);
                  Session::put('eserial_cart', $eserial_cart);
              }
            }
          }

          foreach ($data['product_id'] as $key => $value) {
            if ($data['qty'][$key] > 0) {                  
              $qty = $data['qty'][$key];
          
              $cart = Session::get('edit_stock_cart');
              $product_id = $data['product_id'][$key];
             
              $house_no = $data['house_no'][$key];
              if ($house_no == '') {
                $house_name = '';
              }else{
                $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
                $house_name = $warehouse->warehouse_name;
              }

              if ($purchase_type == 'foreign') {
                $buy_price_bdt = $data['buy_price_bdt'][$key];
                $unit_freight_cost = $data['unit_freight_cost'][$key];
              }else{
                $buy_price_bdt = '';
                $unit_freight_cost = '';
              }

              if (isset($cart[$product_id])) {
                 

              }else{
                $cart[$product_id]=[
                  'product_id'=>$product_id,
                  'brand_id'=>$data['brand_id'][$key],
                  'line_total'=>$data['line_total'][$key],
                  'brand_name'=>$data['brand_name'][$key],
                  'product_name'=>$data['product_name'][$key],
                  'name_type'=>$data['name_type'][$key],
                  'sub_cat_name'=>$data['sub_cat_name'][$key],
                  'category_name'=>$data['category_name'][$key],
                  'qty'=>$data['qty'][$key],
                  'buy_price'=>$data['buy_price'][$key], 
                  'house_name'=>$house_name,
                  'house_no'=>$data['house_no'][$key],
                  'room_no'=>$data['room_no'][$key],
                  'rack_no'=>$data['rack_no'][$key],
                  'buy_price_bdt' => $buy_price_bdt,
                  'unit_freight_cost' => $unit_freight_cost,
                ];
                Session::push('edit_stock_cart', $cart[$product_id]);
                Session::put('edit_stock_cart', $cart);
                 
                $serial_cart = Session::get('eserial_cart');
                echo ' <tr  class="edit_row'.$product_id.'"  >

                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                               <input type="hidden" value="'. $data['product_id'][$key] .'" name="product_id[]"> ';

                            foreach ($data['product_sl_id'] as $sl_key => $serial_id) {
                                if ($serial_id == $product_id) {
                                   echo '<input type="hidden" value="'. $data['product_sl'][$sl_key] .'" name="product_sl[]">
                                   <input type="hidden" value="'. $product_id .'" name="product_sl_id[]"> 
                                   <input type="hidden" value="'. $data['qty_sl'][$sl_key] .'" name="qty_sl[]"> ';
                                }
                            }

                            if ( $data['category_name'][$key] == 'Inverter') {
                                echo  $data['category_name'][$key].'<br>';                          
                            }else{
                              echo  $data['sub_cat_name'][$key].'<br>';
                            }

                            if( $data['name_type'][$key] == 'Model'){
                                  echo 'Model: '. $data['product_name'][$key];
                            }                          
                            elseif( $data['name_type'][$key] == 'Size'){
                              echo 'Size: '. $data['product_name'][$key];
                            }                          
                            elseif( $data['name_type'][$key] == 'Capacity'){
                              echo 'Capacity: '. $data['product_name'][$key];
                            }
                                
                            else{
                              echo  $data['product_name'][$key];
                            } 
                          
                          echo '</td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                              <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                               <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                           '. $data['brand_name'][$key] .' 
                          </td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" > 
                             <input type="hidden" value="'. $data['qty'][$key] .'" name="qty[]" >   
                          '. $data['qty'][$key] .' 
                          </td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                                <input type="hidden" value="'. $data['buy_price'][$key] .'" name="buy_price[]" >
                           '. $data['buy_price'][$key] .' 
                          </td>';

                          if ($purchase_type == 'foreign') {
                            echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                                <input type="hidden" value="'. $data['buy_price_bdt'][$key] .'" name="buy_price_bdt[]" > 
                                '. $data['buy_price_bdt'][$key] .' 
                              </td>
                              <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                                <input type="hidden" value="'. $data['unit_freight_cost'][$key] .'" name="unit_freight_cost[]" > 
                                '. $data['unit_freight_cost'][$key] .' 
                              </td>';
                          }

                    echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                        <input type="hidden" class="purchase_amount" value="'. $data['line_total'][$key] .'" name="line_total[]" > 
                        '.$data['line_total'][$key].'
                    </td>
                      
                      <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                         <input type="hidden" value="'. $house_name .'" name="house_name[]" >
                           <input type="hidden" value="'. $data['house_no'][$key] .'" name="house_no[]" >
                           <input type="hidden" value="'. $data['room_no'][$key] .'" name="room_no[]" >
                           <input type="hidden" value="'. $data['rack_no'][$key] .'" name="rack_no[]" >   
                       '. $house_name .' &nbsp;&nbsp;&nbsp; '. $data['room_no'] [$key].' &nbsp;&nbsp;&nbsp; '. $data['rack_no'][$key] .' 
                      </td>

                      <td>
                        <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="'.$product_id .'">SL</button>
                          <!-- product serial modal -->
                          <div class="modal fade" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body col-8 offset-2"
                                  >';
                                  foreach($serial_cart as $skey=> $product){
                              
                                      if($product['product_id'] == $product_id){
                                    
                                        echo '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                        <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                        
                                        <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">';
                                        
                                      }
                                    }
                                echo '</div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

                      </td>
                  </tr>';
              }
            }
          }

        }else{
          $currency_rate = Session::get('currency_rate');
          if (!isset($currency_rate)) {
            Session::put('currency_rate', $data['currency_rate']);            
          }
          
            /// cart for product searial
          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'qty_sl'=>$data['qty_sl'][$key],
              ];              
              Session::push('serial_cart',$serial_cart[$cid]);
              Session::put('serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('serial_cart',$serial_cart[$cid]);
              Session::put('serial_cart', $serial_cart);
            }
          }


          foreach ($data['product_id'] as $key => $value) {
            if ($data['qty'][$key] > 0) {                
              $qty = $data['qty'][$key];          
              $cart = Session::get('new_stock_cart');
              $product_id = $data['product_id'][$key];
              //$cart_id = $product_id.''.$data['product_sl'][$key];
             
              $house_no = $data['house_no'][$key];
              if ($house_no == '') {
                $house_name = '';
              }else{
                $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
                $house_name = $warehouse->warehouse_name;
              }

              if ($purchase_type == 'foreign') {
                $buy_price_bdt = $data['buy_price_bdt'][$key];
                $unit_freight_cost = $data['unit_freight_cost'][$key];
              }else{
                $buy_price_bdt = '';
                $unit_freight_cost = '';
              }

              if (isset($cart[$product_id])) {                 

              }else{
                $cart[$product_id]=[
                  'product_id'=>$product_id,
                  'brand_id'=>$data['brand_id'][$key],
                  'line_total'=>$data['line_total'][$key],
                  'brand_name'=>$data['brand_name'][$key],
                  'product_name'=>$data['product_name'][$key],
                  'qty'=>$data['qty'][$key],
                  'buy_price'=>$data['buy_price'][$key], 
                  'house_name'=>$house_name,
                  'house_no'=>$data['house_no'][$key],
                  'room_no'=>$data['room_no'][$key],
                  'rack_no'=>$data['rack_no'][$key],
                  'name_type'=>$data['name_type'][$key],
                  'sub_cat_name'=>$data['sub_cat_name'][$key],
                  'category_name'=>$data['category_name'][$key],
                  'buy_price_bdt' => $buy_price_bdt,
                  'unit_freight_cost' => $unit_freight_cost,                    
                ];
                Session::push('new_stock_cart', $cart[$product_id]);
                Session::put('new_stock_cart', $cart);

                $serial_cart = Session::get('serial_cart');
                  echo ' <tr  class="edit_row'.$product_id.'"  >

                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                               <input type="hidden" value="'. $data['product_id'][$key] .'" name="product_id[]"> ';

                            foreach ($data['product_sl_id'] as $sl_key => $serial_id) {
                                if ($serial_id == $product_id) {
                                   echo '<input type="hidden" value="'. $data['product_sl'][$sl_key] .'" name="product_sl[]">
                                   <input type="hidden" value="'. $product_id .'" name="product_sl_id[]"> 
                                   <input type="hidden" value="'. $data['qty_sl'][$sl_key] .'" name="qty_sl[]"> ';
                                }
                            }
                            if ( $data['category_name'][$key] == 'Inverter') {
                                echo  $data['category_name'][$key].'<br>';
                            }else{
                              echo  $data['sub_cat_name'][$key].'<br>';
                            }

                            if( $data['name_type'][$key] == 'Model'){
                                  echo 'Model: '. $data['product_name'][$key];
                            }elseif( $data['name_type'][$key] == 'Size'){
                              echo 'Size: '. $data['product_name'][$key];
                            }elseif( $data['name_type'][$key] == 'Capacity'){
                              echo 'Capacity: '. $data['product_name'][$key];
                            }else{
                              if ($data['sub_cat_name'][$key] !=$data['product_name'][$key] ) {
                                echo  $data['product_name'][$key];
                              }
                              
                            } 

                          echo '</td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                              <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                               <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                           '. $data['brand_name'][$key] .' 
                          </td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" > 
                             <input type="hidden" value="'. $data['qty'][$key] .'" name="qty[]" >   
                          '. $data['qty'][$key] .' 
                          </td>
                          <td id="'.$product_id.'" onclick="edit_productf(id)" >
                                <input type="hidden" value="'. $data['buy_price'][$key] .'" name="buy_price[]" >
                           '. $data['buy_price'][$key] .' 
                          </td>';
                          if ($purchase_type == 'foreign') {
                            echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                                <input type="hidden" value="'. $data['buy_price_bdt'][$key] .'" name="buy_price_bdt[]" > 
                                '. $data['buy_price_bdt'][$key] .' 
                              </td>
                              <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                                <input type="hidden" value="'. $data['unit_freight_cost'][$key] .'" name="unit_freight_cost[]" > 
                                '. $data['unit_freight_cost'][$key] .' 
                              </td>';
                          }
                          

                          echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                              <input type="hidden" class="purchase_amount" value="'. $data['line_total'][$key] .'" name="line_total[]" > 
                              '.$data['line_total'][$key].'
                          </td>
                            
                            <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                               <input type="hidden" value="'. $house_name .'" name="house_name[]" >
                                 <input type="hidden" value="'. $data['house_no'][$key] .'" name="house_no[]" >
                                 <input type="hidden" value="'. $data['room_no'][$key] .'" name="room_no[]" >
                                 <input type="hidden" value="'. $data['rack_no'][$key] .'" name="rack_no[]" >   
                             '. $house_name .' &nbsp;&nbsp;&nbsp; '. $data['room_no'] [$key].' &nbsp;&nbsp;&nbsp; '. $data['rack_no'][$key] .' 
                            </td>

                            <td>
                              <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="'.$product_id .'">SL</button>
                                <!-- product serial modal -->
                                <div class="modal fade" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <div class="modal-body col-8 offset-2"
                                        >';
                                        foreach($serial_cart as $skey=> $product){
                                    
                                            if($product['product_id'] == $product_id){
                                          
                                              echo '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                              <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                              
                                              <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">';
                                              
                                            }
                                          }
                                      echo '</div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                            </td>
                        </tr>';
              }
            }
          }
        }
    }


    ///warehouse slect function
    public function warehouse_select()
    {
      $company_id = Auth::user()->company_id;
        $warehouse = Warehouse::where('company_id', $company_id)->get();
            echo '<option value="" >Select Warehouse</option>';
        foreach ($warehouse as $key => $value) {
            echo '<option value="'.$value->house_no.'">'.$value->warehouse_name.'</option>';
        }
    }



    ///cart reset function
    public function cart_reset()
    {
      $company_id = Auth::user()->company_id;
        $cart = Session::get('new_stock_cart');
        $serial_cart = Session::get('serial_cart');
        if (isset($cart)) {
            unset($cart);
            unset($serial_cart);
            Session::put('new_stock_cart');
            Session::put('serial_cart');
            Toastr::success('Cart Reset Successfully.','Reset');
            return back();
        }else{
            Toastr::warning('Cart Reset Fail.','Fail!!!');
            return back();
        }
    }


    /// product edit function
    public function edit_product(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $cart_id = $request->cart_id;
        $edit = $request->edit;        
        $stock_in_type = $request->purchase_type;  
        if ($edit == 'edit') {          
            $cart = Session::get('edit_stock_cart');
            $product = $cart[$cart_id];
            $warehouse = Warehouse::where('company_id', $company_id)->get();
            if ($product['house_no']) {
                $house_name = $product['house_name'];
            }else{
                $house_name = '';
            }
            if ($product['room_no']) {
                $display = '';
                $room_no = $product['room_no'];
                $r_option = '<option value="'.$product['room_no'].'">'.$product['room_no'] .'</option>';
            }else{
                $display = 'd-none';
                $room_no = '';
                $r_option = '<option value="">Select Room</option>';
            }
            if ($product['rack_no']) {
                //$display = '';
                $rack_no = $product['rack_no'];
                $ra_option = '<option value="'.$product['rack_no'].'">'.$product['rack_no'] .'</option>';
            }else{
                //$display = 'd-none';
                $rack_no = '';
                $ra_option = '<option value="">Select Rack</option>';
            }

            $serial_cart = Session::get('eserial_cart');
           

            echo '<tr id="hide_row'.$product['product_id'].' ">
                    <td>
                      <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
                    <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">';

                      if ( $product['category_name'] == 'Inverter') {
                          echo  $product['category_name'].'<br>';                          
                      }else{
                        echo  $product['sub_cat_name'].'<br>';
                      }

                      if( $product['name_type'] == 'Model'){
                            echo 'Model: '. $product['product_name'];
                      }                          
                      elseif( $product['name_type'] == 'Size'){
                        echo 'Size: '. $product['product_name'];
                      }                          
                      elseif( $product['name_type'] == 'Capacity'){
                        echo 'Capacity: '. $product['product_name'];
                      }
                          
                      else{
                        echo  $product['product_name'];
                      }                  
                   echo '</td>
                    <td>
                      <span>'.$product['brand_name'].'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                    </td>';

                    if ($stock_in_type == 'foreign') {
                      echo '<td>
                        <input type="text" readonly="true" class="form-control buy_price_bdt buy_price_bdt'.$product['product_id'].'" name="buy_price_bdt" value="'.$product['buy_price_bdt'].'" onClick="this.select();" autocomplete="off" >                           
                      </td>
                      <td>
                        <input type="number" min="0" class="form-control unit_freight_cost unit_freight_cost'.$product['product_id'].'" name="unit_freight_cost" value="'.$product['unit_freight_cost'].'" onkeyup="unit_freight_costf(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >                           
                      </td>';
                    }

                    echo '<td>
                        <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
                    </td>

                     <td>
                            <button type="button" class="btn btn-sm btn-primary loc_btn'.$product['product_id'].'" onclick="locationf(id)" id="'.$product['product_id'].'"> Edit Location </button>


                            
                            <div class="d-block">
                                <span class="lo_houseNo'.$product['product_id'].'">'.$product['house_name'].'</span>  &nbsp; &nbsp; &nbsp;
                                <span class="lo_roomNo'.$product['product_id'].'">'.$product['room_no'].'</span>&nbsp; &nbsp; &nbsp;
                                <span class="lo_rackNo'.$product['product_id'].'">'.$product['rack_no'].'</span>
                            </div>
                                
                        <span id="location_result'.$product['product_id'].'"></span>


                        <div class="modal fade" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                       
                        
                          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalCenterTitle">Opening Stock</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="locationarea'.$product['product_id'].'">
                                
                                <div class="row" >
                                  <div class="col-md-3 count">
                                      <div class="form-group">
                                        <label for="" class="font-weight-bold" >Select Warehouse</label>
                                        <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof(id)" id="'.$product['product_id'].'" >
                                          <option value="">Select Warhouse</option>';
                                          foreach($warehouse as $data){
                                            echo '<option value="'.$data->house_no.'"';

                                              if ($product['house_no'] == $data->house_no) {
                                                  echo 'selected';
                                              }

                                            echo '>'.$data->warehouse_name.'</option>';
                                          }

                                        echo '</select>';
                                        foreach($warehouse as $data){
                                              echo '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                          }
                                    echo '</div>
                                  </div>


                                    <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <label for="" class="font-weight-bold " >Select Room</label>
                                                <select name="room_no" id="'.$product['product_id'].'" onchange="room_nof(id)"  class="form-control room_no'.$product['product_id'].'"  >
                                                    '.$r_option.'
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <label for="" class="font-weight-bold" >Select Rack</label>
                                                <select name="rack_no" id="'.$product['product_id'].'" class="form-control rack_no'.$product['product_id'].'" >
                                                  '.$ra_option.'
                                                  </select>
                                            </div>
                                        </div>
                                    </div>

                                    
                                        
                                    
                                </div>
                              </div>

                              <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf(id)" id="'.$product['product_id'].'">OK</button>
                              </div>
                            </div>
                          </div>
                        
                        </div>

                          <!-- product serial modal -->
                        <div class="modal fade" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="col-4  offset-6">
                            <div class="form-group row">
                                <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                                <div class="col-sm-3">
                                  <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product['product_id'].'" id="'.$product['product_id'].'"  >
                                </div>
                              </div>
                          </div>
                          <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                            >';
                            
                            foreach($serial_cart as $skey=> $serial){
                                      
                              if($serial['product_id'] == $product['product_id']){
                            
                                echo '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                                <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                                
                                <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">';
                                
                              }
                            }

                          echo '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                        </div>
                        </div>
                     </td> 

                     <td>
                        <button type="button" class="btn btn-sm btn-primary product_sl'.$product['product_id'].'" onclick="product_slf(id)" id="'.$product['product_id'].'"> SL </button>
                     </td>                       


                </tr>';
        }else{
          $cart = Session::get('new_stock_cart');
          $product = $cart[$cart_id];
          $warehouse = Warehouse::where('company_id', $company_id)->get();
          if ($product['house_no']) {
            $house_name = $product['house_name'];
          }else{
            $house_name = '';
          }

          if ($product['room_no']) {
            $display = '';
            $room_no = $product['room_no'];
            $r_option = '<option value="'.$product['room_no'].'">'.$product['room_no'] .'</option>';
          }else{
            $display = 'd-none';
            $room_no = '';
            $r_option = '<option value="">Select Room</option>';
          }

          if ($product['rack_no']) {            
            $rack_no = $product['rack_no'];
            $ra_option = '<option value="'.$product['rack_no'].'">'.$product['rack_no'] .'</option>';
          }else{            
            $rack_no = '';
            $ra_option = '<option value="">Select Rack</option>';
          }

          $serial_cart = Session::get('serial_cart'); 
          echo '<tr id="hide_row'.$product['product_id'].' ">                  
                <td>
                  <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
                  <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
                  <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
                  <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
                  <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
                  <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
                  <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">';

                    if ( $product['category_name'] == 'Inverter') {
                        echo  $product['category_name'].'<br>';                          
                    }else{
                      echo  $product['sub_cat_name'].'<br>';
                    }

                    if( $product['name_type'] == 'Model'){
                          echo 'Model: '. $product['product_name'];
                    }elseif( $product['name_type'] == 'Size'){
                      echo 'Size: '. $product['product_name'];
                    }elseif( $product['name_type'] == 'Capacity'){
                      echo 'Capacity: '. $product['product_name'];
                    }else{
                      echo  $product['product_name'];
                    }             
                echo ' </td>
                <td>
                  <span>'.$product['brand_name'].'</span>                       
                </td>

                <td>
                  <input type="text" class="form-control qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                </td>

                <td>
                  <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                </td>';

                if ($stock_in_type == 'foreign') {
                  echo '<td>
                    <input type="text" readonly="true" class="form-control buy_price_bdt buy_price_bdt'.$product['product_id'].'" name="buy_price_bdt" value="'.$product['buy_price_bdt'].'" onClick="this.select();" autocomplete="off" >                           
                  </td>
                  <td>
                    <input type="number" min="0" class="form-control unit_freight_cost unit_freight_cost'.$product['product_id'].'" name="unit_freight_cost" value="'.$product['unit_freight_cost'].'" onkeyup="unit_freight_costf(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >                           
                  </td>';
                }

                echo '<td>
                    <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
                </td>

                <td>
                    <button type="button" class="btn btn-sm btn-primary loc_btn'.$product['product_id'].'" onclick="locationf(id)" id="'.$product['product_id'].'"> Edit Location </button>
                    
                    <div class="d-block">
                        <span class="lo_houseNo'.$product['product_id'].'">'.$product['house_name'].'</span>  &nbsp; &nbsp; &nbsp;
                        <span class="lo_roomNo'.$product['product_id'].'">'.$product['room_no'].'</span>&nbsp; &nbsp; &nbsp;
                        <span class="lo_rackNo'.$product['product_id'].'">'.$product['rack_no'].'</span>
                    </div>
                            
                    <span id="location_result'.$product['product_id'].'"></span>


                    <div class="modal fade" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">                  
                    
                      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Opening Stock</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" id="locationarea'.$product['product_id'].'">
                            
                            <div class="row" >
                              <div class="col-md-3 count">
                                  <div class="form-group">
                                    <label for="" class="font-weight-bold" >Select Warehouse</label>
                                    <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof(id)" id="'.$product['product_id'].'" >
                                      <option value="">Select Warhouse</option>';
                                      foreach($warehouse as $data){
                                        echo '<option value="'.$data->house_no.'"';

                                          if ($product['house_no'] == $data->house_no) {
                                              echo 'selected';
                                          }

                                        echo '>'.$data->warehouse_name.'</option>';
                                      }

                                    echo '</select>';
                                    foreach($warehouse as $data){
                                          echo '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                      }
                                echo '</div>
                              </div>


                                <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="" class="font-weight-bold " >Select Room</label>
                                            <select name="room_no" id="'.$product['product_id'].'" onchange="room_nof(id)"  class="form-control room_no'.$product['product_id'].'"  >
                                                '.$r_option.'
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="" class="font-weight-bold" >Select Rack</label>
                                            <select name="rack_no" id="'.$product['product_id'].'" class="form-control rack_no'.$product['product_id'].'" >
                                              '.$ra_option.'
                                              </select>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                          </div>

                          <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf(id)" id="'.$product['product_id'].'">OK</button>
                          </div>
                        </div>
                      </div>
                    
                    </div>

                      <!-- product serial modal -->
                    <div class="modal fade" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="col-4  offset-6">
                        <div class="form-group row">
                            <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                            <div class="col-sm-3">
                              <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product['product_id'].'" id="'.$product['product_id'].'"  >
                            </div>
                          </div>
                      </div>
                      <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                        >';
                        
                        foreach($serial_cart as $skey=> $serial){
                                  
                          if($serial['product_id'] == $product['product_id']){
                        
                            echo '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                            <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                            
                            <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">';
                            
                          }
                        }

                      echo '</div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                    </div>
                    </div>
                 </td> 

                 <td>
                    <button type="button" class="btn btn-sm btn-primary product_sl'.$product['product_id'].'" onclick="product_slf(id)" id="'.$product['product_id'].'"> SL </button>
                 </td> 
              </tr>';
        }
    }


    /// product cart update function
    public function local_cart_update(Request $request)
    {
        $data = $request->all();
        $company_id = Auth::user()->company_id;
        $purchase_type = $data['purchase_type']; 
        if ($data['edit_in'] == 'edit') {
          $cart = Session::get('edit_stock_cart');
          $product_id = $data['product_id'];
          if ($data['qty'] > 0) {
              $house_no = $data['house_no'];
              if ($house_no == '') {
                  $house_name = '';
              }else{
                  $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
                  $house_name = $warehouse->warehouse_name;
              }

              if ($purchase_type == 'foreign') {
                $buy_price_bdt = $data['buy_price_bdt'];
                $unit_freight_cost = $data['unit_freight_cost'];
              }else{
                $buy_price_bdt = '';
                $unit_freight_cost = '';
              }

              if (isset($cart[$product_id])) {
                  $cart[$product_id]=[
                      'product_id'=>$product_id,
                      'brand_id'=>$data['brand_id'],
                      'line_total'=>$data['line_total'],
                      'brand_name'=>$data['brand_name'],
                      'product_name'=>$data['product_name'],
                      'qty'=>$data['qty'],
                      'buy_price'=>$data['buy_price'], 
                      'house_name'=>$house_name,
                      'house_no'=>$data['house_no'],
                      'room_no'=>$data['room_no'],
                      'rack_no'=>$data['rack_no'],
                      'name_type'=>$data['name_type'],
                      'sub_cat_name'=>$data['sub_cat_name'],
                      'category_name'=>$data['category_name'],
                      'buy_price_bdt' => $buy_price_bdt,
                      'unit_freight_cost' => $unit_freight_cost,
                  ];
                  
                  Session::put('edit_stock_cart', $cart);
                  
              }else{
                  $cart[$product_id]=[
                      'product_id'=>$product_id,
                      'brand_id'=>$data['brand_id'],
                      'line_total'=>$data['line_total'],
                      'brand_name'=>$data['brand_name'],
                      'product_name'=>$data['product_name'],
                      'qty'=>$data['qty'],
                      'buy_price'=>$data['buy_price'],
                      'house_name'=>$house_name,
                      'house_no'=>$data['house_no'],
                      'room_no'=>$data['room_no'],
                      'rack_no'=>$data['rack_no'],
                      'name_type'=>$data['name_type'],
                      'sub_cat_name'=>$data['sub_cat_name'],
                      'category_name'=>$data['category_name'],
                      'buy_price_bdt' => $buy_price_bdt,
                      'unit_freight_cost' => $unit_freight_cost,
                  ];

                  Session::push('edit_stock_cart', $cart[$product_id]);
                  Session::put('edit_stock_cart', $cart);

              }

              $serial_cart = Session::get('eserial_cart');
              foreach ($serial_cart as $key => $sdata) {
                if ($sdata['product_id'] == $product_id) {
                  $cid = $product_id.''.$sdata['product_sl'];
                  unset($serial_cart[$cid]);
                  Session::put('eserial_cart', $serial_cart);
                }               

              }

          

            /// cart for product searial

            foreach ($data['product_sl'] as $key => $value) {
                $serial_cart = Session::get('eserial_cart');
                $product_id = $data['product_sl_id'][$key];
                $cid = $product_id.''.$value;
                if (isset($serial_cart[$cid])) {
                  $serial_cart[$cid]=[                        
                    'product_id'=>$product_id,
                    'product_sl'=>$value,
                    'qty_sl'=>$data['qty_sl'][$key],
                  ];
                  Session::put('eserial_cart', $serial_cart);
                }else{
                  $serial_cart[$cid]=[                        
                    'product_id'=>$product_id,
                    'product_sl'=>$value,
                    'qty_sl'=>$data['qty_sl'][$key],
                  ];
                  Session::push('eserial_cart',$serial_cart[$cid]);
                  Session::put('eserial_cart', $serial_cart);
                }
            }

          
                $serial_cart = Session::get('eserial_cart');
                $productc = $cart[$product_id];
                echo ' <td id="'.$product_id.'" onclick="edit_productf(id)" >
                             <input type="hidden" value="'. $productc['product_id'] .'" name="product_id[]"> ';

                          if ( $productc['category_name'] == 'Inverter') {
                              echo  $productc['category_name'].'<br>';                          
                          }else{
                            echo  $productc['sub_cat_name'].'<br>';
                          }

                          if( $productc['name_type'] == 'Model'){
                                echo 'Model: '. $productc['product_name'];
                          }                          
                          elseif( $productc['name_type'] == 'Size'){
                            echo 'Size: '. $productc['product_name'];
                          }                          
                          elseif( $productc['name_type'] == 'Capacity'){
                            echo 'Capacity: '. $productc['product_name'];
                          }
                              
                          else{
                            echo  $productc['product_name'];
                          }
                      echo '</td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" >
                            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
                             <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
                         '. $productc['brand_name'] .' 
                        </td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" > 
                           <input type="hidden" value="'. $productc['qty'] .'" name="qty[]" >   
                        '. $productc['qty'] .' 
                        </td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" >
                              <input type="hidden" value="'. $productc['buy_price'] .'" name="buy_price[]" >
                         '. $productc['buy_price'] .' 
                        </td>';
                        if ($purchase_type == 'foreign') {
                          echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                              <input type="hidden" value="'. $productc['buy_price_bdt'] .'" name="buy_price_bdt[]" > 
                              '. $productc['buy_price_bdt'] .' 
                            </td>
                            <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                              <input type="hidden" value="'. $productc['unit_freight_cost'] .'" name="unit_freight_cost[]" > 
                              '. $productc['unit_freight_cost'] .' 
                            </td>';
                        }

                      echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                          <input type="hidden" value="'. $productc['line_total'] .'" class="purchase_amount" name="line_total[]" > 
                          '.$productc['line_total'].'
                      </td>
                        
                        <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                           <input type="hidden" value="'. $house_name .'" name="house_name[]" >
                             <input type="hidden" value="'. $productc['house_no'] .'" name="house_no[]" >
                             <input type="hidden" value="'. $productc['room_no'] .'" name="room_no[]" >
                             <input type="hidden" value="'. $productc['rack_no'] .'" name="rack_no[]" >   
                         '. $house_name .' &nbsp;&nbsp;&nbsp; '. $productc['room_no'].' &nbsp;&nbsp;&nbsp; '. $productc['rack_no'] .' 
                        </td>

                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="'.$product_id .'">SL</button>
                            <!-- product serial modal -->
                            <div class="modal fade" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body col-8 offset-2"
                                    >';
                                    foreach($serial_cart as $skey=> $product){
                                
                                        if($product['product_id'] == $product_id){
                                      
                                          echo '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]">

                                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                          
                                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">';
                                          
                                        }
                                      }
                                  echo '</div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div>

                  </td>';
          }else{
            unset($cart[$product_id]);
            Session::put('edit_stock_cart', $cart);
            $eserial_cart = Session::get('eserial_cart');
            foreach ($eserial_cart as $key => $sdata) {
              if ($sdata['product_id'] == $product_id) {
                $cid = $product_id.''.$sdata['product_sl'];
                unset($eserial_cart[$cid]);
                Session::put('eserial_cart', $eserial_cart);
              } 
            }
            echo 0;
          }
        }else{
          $cart = Session::get('new_stock_cart');
          $product_id = $data['product_id'];
          if ($data['qty'] >0) {
              $house_no = $data['house_no'];
              if ($house_no == '') {
                $house_name = '';
              }else{
                $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
                $house_name = $warehouse->warehouse_name;
              }
              if ($purchase_type == 'foreign') {
                $buy_price_bdt = $data['buy_price_bdt'];
                $unit_freight_cost = $data['unit_freight_cost'];
              }else{
                $buy_price_bdt = '';
                $unit_freight_cost = '';
              }

              if (isset($cart[$product_id])) {
                $cart[$product_id]=[
                  'product_id'=>$product_id,
                  'brand_id'=>$data['brand_id'],
                  'line_total'=>$data['line_total'],
                  'brand_name'=>$data['brand_name'],
                  'product_name'=>$data['product_name'],
                  'qty'=>$data['qty'],
                  'buy_price'=>$data['buy_price'], 
                  'house_name'=>$house_name,
                  'house_no'=>$data['house_no'],
                  'room_no'=>$data['room_no'],
                  'rack_no'=>$data['rack_no'],
                  'name_type'=>$data['name_type'],
                  'sub_cat_name'=>$data['sub_cat_name'],
                  'category_name'=>$data['category_name'],
                  'buy_price_bdt' => $buy_price_bdt,
                  'unit_freight_cost' => $unit_freight_cost,
                ];                
                Session::put('new_stock_cart', $cart);                  
              }else{
                  $cart[$product_id]=[
                    'product_id'=>$product_id,
                    'brand_id'=>$data['brand_id'],
                    'line_total'=>$data['line_total'],
                    'brand_name'=>$data['brand_name'],
                    'product_name'=>$data['product_name'],
                    'qty'=>$data['qty'],
                    'buy_price'=>$data['buy_price'],
                    'house_name'=>$house_name,
                    'house_no'=>$data['house_no'],
                    'room_no'=>$data['room_no'],
                    'rack_no'=>$data['rack_no'],
                    'name_type'=>$data['name_type'],
                    'sub_cat_name'=>$data['sub_cat_name'],
                    'category_name'=>$data['category_name'],
                    'buy_price_bdt' => $buy_price_bdt,
                    'unit_freight_cost' => $unit_freight_cost,
                  ];

                  Session::push('new_stock_cart', $cart[$product_id]);
                  Session::put('new_stock_cart', $cart);

              }


              $serial_cart = Session::get('serial_cart');
              foreach ($serial_cart as $key => $sdata) {
                if ($sdata['product_id'] == $product_id) {
                  $cid = $product_id.''.$sdata['product_sl'];
                  unset($serial_cart[$cid]);
                  Session::put('serial_cart', $serial_cart);
                }
              }

         

              /// cart for product searial
              foreach ($data['product_sl'] as $key => $value) {
                  $serial_cart = Session::get('serial_cart');
                  $product_id = $data['product_sl_id'][$key];
                  
                  $cid = $product_id.''.$value;
                  if (isset($serial_cart[$cid])) {
                      $serial_cart[$cid]=[                        
                          'product_id'=>$product_id,
                          'product_sl'=>$value,
                          'qty_sl'=>$data['qty_sl'][$key],
                      ];
                      Session::put('serial_cart', $serial_cart);
                  }else{
                      $serial_cart[$cid]=[                        
                          'product_id'=>$product_id,
                          'product_sl'=>$value,
                          'qty_sl'=>$data['qty_sl'][$key],
                      ];
                      Session::push('serial_cart',$serial_cart[$cid]);
                      Session::put('serial_cart', $serial_cart);
                  }
              }

          
              $serial_cart = Session::get('serial_cart');
              $productc = $cart[$product_id];
              echo ' <td id="'.$product_id.'" onclick="edit_productf(id)" >
                             <input type="hidden" value="'. $productc['product_id'] .'" name="product_id[]"> ';
                        if ( $productc['category_name'] == 'Inverter') {
                            echo  $productc['category_name'].'<br>';                          
                        }else{
                           echo  $productc['sub_cat_name'].'<br>';
                        }
                       

                        if( $productc['name_type'] == 'Model'){
                              echo 'Model: '. $productc['product_name'];
                        }                          
                        elseif( $productc['name_type'] == 'Size'){
                          echo 'Size: '. $productc['product_name'];
                        }                          
                        elseif( $productc['name_type'] == 'Capacity'){
                          echo 'Capacity: '. $productc['product_name'];
                        }
                            
                        else{
                          echo  $productc['product_name'];
                        }

                        echo '</td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" >
                            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
                             <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
                         '. $productc['brand_name'] .' 
                        </td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" > 
                           <input type="hidden" value="'. $productc['qty'] .'" name="qty[]" >   
                        '. $productc['qty'] .' 
                        </td>
                        <td id="'.$product_id.'" onclick="edit_productf(id)" >
                              <input type="hidden" value="'. $productc['buy_price'] .'" name="buy_price[]" >
                         '. $productc['buy_price'] .' 
                        </td>';
                        if ($purchase_type == 'foreign') {
                          echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                              <input type="hidden" value="'. $productc['buy_price_bdt'] .'" name="buy_price_bdt[]" > 
                              '. $productc['buy_price_bdt'] .' 
                            </td>
                            <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                              <input type="hidden" value="'. $productc['unit_freight_cost'] .'" name="unit_freight_cost[]" > 
                              '. $productc['unit_freight_cost'] .' 
                            </td>';
                        }

                      echo '<td id="'.$product_id.'" onclick="edit_productf(id)"  >
                          <input type="hidden" value="'. $productc['line_total'] .'" class="purchase_amount" name="line_total[]" > 
                          '.$productc['line_total'].'
                      </td>
                        
                        <td id="'.$product_id.'" onclick="edit_productf(id)"  >
                           <input type="hidden" value="'. $house_name .'" name="house_name[]" >
                             <input type="hidden" value="'. $productc['house_no'] .'" name="house_no[]" >
                             <input type="hidden" value="'. $productc['room_no'] .'" name="room_no[]" >
                             <input type="hidden" value="'. $productc['rack_no'] .'" name="rack_no[]" >   
                         '. $house_name .' &nbsp;&nbsp;&nbsp; '. $productc['room_no'].' &nbsp;&nbsp;&nbsp; '. $productc['rack_no'] .' 
                        </td>

                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="'.$product_id .'">SL</button>
                            <!-- product serial modal -->
                            <div class="modal fade" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body col-8 offset-2"
                                    >';
                                    foreach($serial_cart as $skey=> $product){
                                
                                        if($product['product_id'] == $product_id){
                                      
                                          echo '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]">

                                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                          
                                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">';
                                          
                                        }
                                      }
                                  echo '</div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div>

                  </td>';
          }else{
            unset($cart[$product_id]);
            Session::put('new_stock_cart', $cart);
            $serial_cart = Session::get('serial_cart');
            foreach ($serial_cart as $key => $sdata) {
              if ($sdata['product_id'] == $product_id) {
                $cid = $product_id.''.$sdata['product_sl'];
                unset($serial_cart[$cid]);
                Session::put('serial_cart', $serial_cart);
              }
              
            }
            echo 0;
          }
        }
    }



    public function new_product_search(Request $request)
    {
        
        $sub_category_id = $request->sub_cat_id;
        $brand_id = $request->brand_id;
        $product = $request->product;
        $company_id = Auth::user()->company_id;

        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->where('product_name','LIKE','%'.$product.'%')->get();
        $brand = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
        $warehouse = Warehouse::where('company_id', $company_id)->get();
        if (count($data) > 0) {
            foreach ($data as $key => $product) {
               
              echo '
                <tr id="hide_row'.$product->product_id.' ">

                    <td>
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 

                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">';

                        if ( $product['category_name'] == 'Inverter') {
                              echo  $product['category_name'].'<br>';                          
                          }else{
                            echo  $product['sub_cat_name'].'<br>';
                          }
                          

                          if( $product['name_type'] == 'Model'){
                                echo 'Model: '. $product['product_name'];
                          }                          
                          elseif( $product['name_type'] == 'Size'){
                            echo 'Size: '. $product['product_name'];
                          }                          
                          elseif( $product['name_type'] == 'Capacity'){
                            echo 'Capacity: '. $product['product_name'];
                          }
                              
                          else{
                            echo  $product['product_name'];
                          }                
                    echo '</td>
                    <td>
                      <span>'.$product->brand_name.'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control sell_price'.$product->product_id.'" name="sell_price[]" value="0" id="sell_price'.$product->product_id.'" onClick="this.select();" readonly="true" >

                      <input type="hidden" class="form-control sell_percentage'.$product->product_id.' " name="sell_percentage[]" value="'.$product->sell_percentage.'" id="sell_percentage'.$product->product_id.'" >                           
                    </td> 

                    <td>
                        <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                    </td>

                     <td>
                            <button type="button" class="btn btn-sm btn-primary loc_btn'.$product->product_id.'" onclick="locationf(id)" id="'.$product->product_id.'"> Select Location </button>


                            
                            <div class="d-block">
                                <span class="lo_houseNo'.$product->product_id.'"></span>  &nbsp; &nbsp; &nbsp;
                                <span class="lo_roomNo'.$product->product_id.'"></span>&nbsp; &nbsp; &nbsp;
                                <span class="lo_rackNo'.$product->product_id.'"></span>
                            </div>
                                
                        <span id="location_result'.$product->product_id.'"></span>





                            <div class="modal fade" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                           
                            
                              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Opening Stock</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body" id="locationarea'.$product->product_id.'">
                                    
                                    <div class="row" >
                                        <div class="col-md-3 count">
                                          <div class="form-group">
                                              <label for="" class="font-weight-bold" >Select Warehouse</label>
                                              <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'" >
                                                <option value="">Select Warhouse</option>';
                                                foreach($warehouse as $data){
                                                  echo '<option value="'.$data->house_no.'">'.$data->warehouse_name.'</option>';
                                                }

                                              echo '</select>';
                                              foreach($warehouse as $data){
                                                    echo '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                                }
                                          echo '</div>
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
                                    <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf(id)" id="'.$product->product_id.'">OK</button>
                                  </div>
                                </div>
                              </div>
                            
                            </div>

                            <!-- product serial modal -->
                        <div class="modal fade" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="col-4  offset-6">
                            <div class="form-group row">
                                <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                                <div class="col-sm-3">
                                  <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product->product_id.'" id="'.$product->product_id.'"  >
                                </div>
                              </div>
                          </div>
                          <div class="modal-body col-8 offset-2" id="modal_sl'.$product->product_id.'"
                            >
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                        </div>
                        </div>
                     </td> 

                     <td>
                        <button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="product_slf(id)" id="'.$product->product_id.'"> SL </button>
                     </td>                       


              </tr>';
            }
        }else{
            echo '<tr><td colspan="6">Result empty!!!</td></tr>';
        }
    }



    /// purchase store data function
    public function purchase_submit(Request $request)
    {
        $data = $request->all();        
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        
        $date = date('Y-m');
        $invoice = Purchase_master::where('company_id', $company_id)->where('date', $date)->get();
        $invoice_d = Purchase_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = ((count($invoice) + count($invoice_d)) + 1);
        $leng = strlen($total);
        if ($leng == 1) {
            $lot_no = 'Lot-'.date('Y').''.date('m').''.date('d').'0'.$total;                  
        }else{
          $lot_no = 'Lot-'.date('Y').''.date('m').''.date('d').''.$total;
        }
    
        $created_at = Carbon::now()->toDateTimeString();
        
        ///data insert in purchase master table
       $data_m = array();
       $data_m['company_id'] = $company_id;
       $data_m['supplier_id'] = $data['supplier_id'];
       $data_m['customer_id'] = $data['customer_id'];
       $data_m['lot_no'] = $lot_no;
       $data_m['supplier_invoice'] = $data['supplier_invoice'];
       $data_m['in_stock_date'] = date_format(date_create($data['stock_in_date']),"Y-m-d");
       $data_m['date'] = date('Y-m');
       $data_m['req_no'] = $data['requisition_no'];
       $data_m['supplier_invoice_date'] = date_format(date_create($data['supplier_invoice_date']),"Y-m-d");
       if ($data['purchase_type'] == 'repair_stock' || $data['purchase_type'] == 'damage_stock'){      
           $data_m['net_amount'] = 0;
           $data_m['paid_amount'] = 0;
           $data_m['due_amount'] = 0; 
       }else{       
         $data_m['net_amount'] = $data['total_amount'];
         $data_m['paid_amount'] = $data['paid_amount'];
         $data_m['due_amount'] = $data['due_amount'];
       }
       
       $data_m['lc_no'] = $data['lc_no'];
       $data_m['fraight_cost'] = $data['freight_cost'];
       $data_m['cf_agent'] = $data['cf_agent'];
       $data_m['currency'] = $data['currency'];
       $data_m['currency_rate_bdt'] = $data['currency_rate'];
       $data_m['user_id'] = $user_id;
       $data_m['status'] = 1;
       $data_m['purchase_type'] = $data['purchase_type'];
       $data_m['created_at'] = $created_at;      
       $result_m = Purchase_master::insert($data_m);
             
       
       foreach ($data['product_id'] as $key => $value) {
           /// data insert in purchase details table
           $data_d = array();
           $data_d['company_id'] = $company_id;
           $data_d['product_id'] = $data['product_id'][$key];
           $data_d['supplier_id'] = $data['supplier_id'];
           $data_d['customer_id'] = $data['customer_id'];
            if ($data['purchase_type'] == 'repair_stock' || $data['purchase_type'] == 'damage_stock') {
              $data_d['purchase_price'] = 0;
              $data_d['actual_price'] = 0;
              $data_d['other_cost'] = 0;
              $data_d['line_total'] = 0;
            }elseif($data['purchase_type'] == 'foreign'){
              $purchase_price = $data['buy_price_bdt'][$key] + $data['unit_freight_cost'][$key];
              $other_cost = ((2 * $purchase_price)/100);
              $actual_purchase_price = round($purchase_price + $other_cost);
              $data_d['purchase_price'] = $purchase_price;
              $data_d['actual_price'] = $actual_purchase_price;
              $data_d['other_cost'] = $other_cost;
              $data_d['line_total'] = $data['line_total'][$key];
            }else{
              $purchase_price = $data['buy_price'][$key];
              $other_cost = ((2 * $purchase_price)/100);
              $actual_purchase_price = round($purchase_price + $other_cost);
              $data_d['purchase_price'] = $purchase_price;
              $data_d['actual_price'] = $actual_purchase_price;
              $data_d['other_cost'] = $other_cost;
              $data_d['line_total'] = $data['line_total'][$key];
            }   
           $data_d['lot_no'] = $lot_no;
           $data_d['qty'] = $data['qty'][$key];
           $data_d['countdown_qty'] = $data['qty'][$key];           
           $data_d['status'] = 1;
           $data_d['created_at'] = $created_at;
           $result_d = Purchase_detail::insert($data_d);

           /// data insert in product stock table
           $data_s = array();
           $check = Product_stock::where('product_id',$data['product_id'][$key])->where('company_id',$company_id)->first();
            if ($check) {
              $data_s['user_id'] = $user_id;
              $data_s['qty'] = ($data['qty'][$key] + $check->qty);
              if ($data['purchase_type'] != 'repair_stock' && $data['purchase_type'] != 'damage_stock') {
                $data_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $data_s['qty']);
              }               
              $data_s['status'] = 1;
              $data_s['updated_at'] = $created_at;
              $result_s = Product_stock::where('product_id',$data['product_id'][$key])->where('company_id',$company_id)->update($data_s); 
            }else{
               $data_s['company_id'] = $company_id;
               $data_s['product_id'] = $data['product_id'][$key];
               $data_s['user_id'] = $user_id;
               $data_s['qty'] = $data['qty'][$key];
               if ($data['purchase_type'] != 'repair_stock' && $data['purchase_type'] != 'damage_stock') {
                  $data_s['purchase_price'] = $purchase_price;
               }              
               $data_s['status'] = 1;
               $data_s['created_at'] = $created_at;
               $result_s = Product_stock::insert($data_s);
            }


            /// data insert in location table
            $data_l = array();
            $data_l['company_id'] = $company_id;
            $data_l['lot_no'] = $lot_no;
            $data_l['house_no'] = $data['house_no'][$key];
            $data_l['supplier_invoice'] = $data['supplier_invoice'];
            $data_l['supplier_id'] = $data['supplier_id'];
            $data_l['customer_id'] = $data['customer_id'];
            $data_l['room_no'] = $data['room_no'][$key];
            $data_l['rack_no'] = $data['rack_no'][$key];
            $data_l['product_id'] = $data['product_id'][$key];
            $data_l['user_id'] = $user_id;
            $data_l['qty'] = $data['qty'][$key];
            $data_l['status'] = 1;
            $data_l['created_at'] = $created_at;
            $result_l = Location_detail::insert($data_l);

            if ($data['purchase_type'] == 'foreign') {
              $data_fpd = array();
              $data_fpd['lot_no'] = $lot_no;
              $data_fpd['supplier_id'] = $data['supplier_id'];
              $data_fpd['company_id'] = $company_id;
              $data_fpd['product_id'] = $data['product_id'][$key];
              $data_fpd['purchase_price'] = $data['buy_price'][$key];
              $data_fpd['freight_cost_bdt'] = $data['unit_freight_cost'][$key];
              $data_fpd['qty'] = $data['qty'][$key];
              $result_fpd = Foreign_purchase_detail::insert($data_fpd);
            }
       }


       
       /// data inset in product serail table
       foreach ($data['product_sl'] as $key => $value) {
          $check = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $data['product_sl'][$key])->first();

          if ($check) {
          }else{
            $data_sr = array();            
            $data_sr['product_id'] = $data['product_sl_id'][$key];
            $data_sr['lot_no'] = $lot_no;
            $data_sr['company_id'] = $company_id;
            $data_sr['supplier_id'] = $data['supplier_id'];
            $data_sr['customer_id'] = $data['customer_id'];
            $data_sr['qty'] = $data['qty_sl'][$key];
            $data_sr['product_sl'] = $data['product_sl'][$key];
            $data_sr['supplier_invoice'] = $data['supplier_invoice'];
            $data_sr['created_at'] = $created_at;
            $result_sr = Product_serial::insert($data_sr);
          }          
            
       }

       $cart = Session::get('new_stock_cart');
       $serial_cart = Session::get('serial_cart');
       $currency_rate = Session::get('currency_rate');
       unset($cart);
       unset($serial_cart);
       unset($currency_rate);
       Session::put('new_stock_cart');
       Session::put('serial_cart');
       Session::put('currency_rate');
       Toastr::success('New Product save successfully.','Success');
       return redirect()->route('report.stock_report');
    }


    /// invoice serarch function
    public function invoice_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
        $supplier_id = $request->supplier_id;
        $invoice = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('checked',0)->latest()->get();
        if (count($invoice) > 0) {
            echo '<option value="">Select Invoice</option>';
            foreach ($invoice as $key => $value) {
                echo '<option value="'.$value->lot_no.'" >'.$value->lot_no.'</option>';
            }
        }else{
            echo 0;
        }
    }


    //// invoice product search
    public function invocie_product_search(Request $request)
    {
        $lot_no = $request->invoice;
        $supplier_id = $request->supplier_id;
        $company_id = Auth::user()->company_id;
        $Suppliers = Supplier::where('company_id', $company_id)->get();
        $requisition = Requisition_master::where('company_id', $company_id)->where('requisition_type','purchase')->latest()->get();

        $eserial_cart = Session::get('eserial_cart');
        $edit_stock_cart = Session::get('edit_stock_cart');
        unset($edit_stock_cart);
        unset($eserial_cart);
        Session::put('edit_stock_cart');
        Session::put('eserial_cart');

        $all_product = Purchase_details_view::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('lot_no', $lot_no)->get();

        $master = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('lot_no', $lot_no)->first();

        if ($master->purchase_type == 'local' ) {
          $checkedl = 'checked="true"';
          $checkedf = '';
          $tdisplay = 'd-none';
        }else{
          $checkedl = '';
          $checkedf = 'checked="true"';
          $tdisplay = '';
        }

        if ($master->checked == 0) {
          $review = '';
            $readonly = '';
        }else{      
          $review = '<span class="font-weight-bold text-primary" style=" font-size: 20px; background: chartreuse; padding: 5px; float: right;"> This Invoice already checked. </span>';    
          $readonly = 'readonly="true"';
        }

        $supplier_invoice_date = date('d-m-Y', strtotime($master->supplier_invoice_date));
        $in_stock_date = date('d-m-Y', strtotime($master->in_stock_date));


        if (count($all_product) > 0) {
          echo '   
              <div class="app-title px-3 pb-0 row">
                <input type="hidden" value="'.$master->purchase_type.'" name="purchase_type" class="epurchase_type echeck_purchase_type" >
                <div class="col-md-6 ">                  
                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Lot No: </label>
                    <div class="col-sm-8">
                      <input type="text" name="lot_no" id="elot_no" class="form-control" readonly="true" value="'. $master->lot_no .'" required="true" autocomplete="off" >
                    </div>
                  </div>

                  
                </div>
                <div class="col-md-6 ">

                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Select Supplier : </label>
                    <div class="col-sm-8">
                      <select name="supplier_id" id="esupplier" class="form-control" '.$readonly.' required="true">
                      <option value="">Select Supplier</option>';
                      foreach($Suppliers as $key=>$data){

                        echo '<option value="'. $data->supplier_id .'" ';
                          if ($master->supplier_id == $data->supplier_id) {
                            echo 'selected="true"';
                          }
                      
                      echo '>'. $data->company_name .'</option>';
                      }
                    echo '</select>
                    </div>
                  </div>

                </div>
            </div>


            <!-- invoice section -->

            <div class="app-title px-3 py-0  row ">

                <div class="col-md-6 supplier">

                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice/PI No : </label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="esupplier_invoice" value="'.$master->supplier_invoice.'" '.$readonly.' required="true" placeholder="Enter supplier invoice no" autocomplete="off" >
                    </div>
                  </div>

                </div>

                <div class="col-md-6 ">

                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice Date : </label>
                    <div class="col-sm-8">
                      <input type="text" name="supplier_invoice_date" value="'.$supplier_invoice_date.'" '.$readonly.' id="einvoice_date" required="true"  class="date form-control" autocomplete="off" >
                    </div>
                  </div>

                </div>
            </div>

            <div class="app-title px-3 py-0  row ">

                <div class="col-md-6 supplier">

                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Requisition No : </label>
                    <div class="col-sm-8">
                      <select name="requisition_no" class="form-control" id="requisition_no" '.$readonly.' >
                        <option value="">Select Requisition</option>';
                        foreach($requisition as $key=>$data){

                          echo '<option value="'. $data->req_no .'"';
                            if ($master->req_no == $data->req_no) {
                              echo 'selected="true"';
                            }
                          echo '>'. $data->req_no .';&nbsp;&nbsp;'.$data->factory->company_name.'</option>';
                        }
                      echo '</select>
                    </div>
                  </div>

                </div>

                <div class="col-md-6 supplier">

                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Stock In Date : </label>
                    <div class="col-sm-8">
                      <input type="text" class="date form-control" name="stock_in_date" '.$readonly.' value="'.$in_stock_date.'" required="true">

                    </div>
                  </div>

                </div>

            </div>
            
            <div class="app-title px-3 py-0  row '.$tdisplay.' foreign_section">
                <div class="col-md-4">
                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">LC No: </label>
                    <div class="col-sm-8">
                      <input type="text" name="lc_no" id="elc_no" value="'.$master->lc_no.'"  placeholder="LC No" class="form-control" autocomplete="off"  >
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Freight Cost: </label>
                    <div class="col-sm-8">
                      <input type="text" name="freight_cost" value="'.$master->fraight_cost.'" id="efreight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">C & F Agent: </label>
                    <div class="col-sm-8">
                      <input type="text" name="cf_agent" value="'.$master->cf_agent.'" id="ecf_agent"  placeholder="C & F agent name" class="form-control" autocomplete="off"  >
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group row">
                    <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Currency: </label>
                    <div class="col-sm-8">
                      <select name="currency" id="ecurrency" class="form-control">
                        <option value="">Select Currency</option>
                        <option value="$USD" '; 
                        if ($master->currency == '$USD') {
                          echo 'selected';
                        }
                        echo' >$USD</option>
                        <option value="₺TRY" '; 
                        if ($master->currency == '₺TRY') {
                          echo 'selected';
                        }
                        echo' >₺TRY</option>
                        <option value="¥CNY" '; 
                        if ($master->currency == '¥CNY') {
                          echo 'selected';
                        }
                        echo' >¥CNY</option>
                        <option value="£EGP" '; 
                        if ($master->currency == '£EGP') {
                          echo 'selected';
                        }
                        echo' >£EGP</option>
                        <option value="€EUR" '; 
                        if ($master->currency == '€EUR') {
                          echo 'selected';
                        }
                        echo' >€EUR</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group row">
                      <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Currency Rate BDT: </label>
                      <div class="col-sm-6">
                        <input type="text" name="currency_rate" id="ecurrency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="'.$master->currency_rate_bdt.'" class="form-control" autocomplete="off"  >
                      </div>
                    </div>
                </div>

                <div class="col-md-4"></div>
            </div>
          
            <div class="app-title px-3 py-0 mb-1 row">              
              <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">              
                <th>Product</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th class="'.$tdisplay.'" >U.Price(BDT)</th>
                <th class="'.$tdisplay.'" >U.Freight Cost</th>
                <th>Total Price</th>
                <th>Location</th>
                <th>SL</th>
              </thead>
              <tbody id="edit_product_result_show">';

          foreach ($all_product as $key => $product) {              
              $warehouse = Warehouse::where('company_id', $company_id)->get();
              if ($product->house_no) {
                $house_name = $product->warehouse_name;
              }else{
                $house_name = '';
              }

              if ($product->room_no) {
                $display = '';
                $room_no = $product->room_no;
                $r_option = '<option value="'.$product->room_no.'">'.$product->room_no .'</option>';
              }else{
                $display = 'd-none';
                $room_no = '';
                $r_option = '<option value="">Select Room</option>';
              }

              if ($product->rack_no) {
                $rack_no = $product->rack_no;
                $ra_option = '<option value="'.$product->rack_no.'">'.$product->rack_no .'</option>';
              }else{
                $rack_no = '';
                $ra_option = '<option value="">Select Rack</option>';
              }              

              $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('supplier_id', $supplier_id)->where('product_id', $product->product_id )->get();
              if ($master->purchase_type == 'foreign') {
                $foreign_pur = Foreign_purchase_detail::where('product_id',$product->product_id)->where('lot_no',$master->lot_no)->first();
                $purchase_price = $foreign_pur->purchase_price;
                $purchase_price_bdt = $foreign_pur->purchase_price * $master->currency_rate_bdt;
                $freight_cost = $foreign_pur->freight_cost_bdt;
              }else{
                $purchase_price = $product->purchase_price;
                $purchase_price_bdt = '';
                $freight_cost = '';
              }
              echo '<tr class="edit_row'.$product->product_id.'" >

                  <td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true">

                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->product->sub_category->category->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->product->sub_category->sub_cat_name.'" readonly="true">';
                    if ($product->product->sub_category->category->category_name == 'Inverter') {
                      echo $product->product->sub_category->category->category_name.'<br>';                          
                    }else{
                      echo $product->product->sub_category->sub_cat_name.'<br>';
                    }
                    

                    if( $product->name_type == 'Model'){
                          echo 'Model: '. $product->product_name;
                    }elseif( $product->name_type == 'Size'){
                      echo 'Size: '. $product->product_name;
                    }elseif( $product->name_type == 'Capacity'){
                      echo 'Capacity: '. $product->product_name;
                    }else{
                      echo  $product->product_name;
                    }  
                      
                  echo '</td>
                  <td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                    <span>'.$product->brand_name.'</span>                       
                  </td>

                  <td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                    <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="'.$product->countdown_qty.'"  id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" readonly="true" >
                  </td>

                  <td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                    <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="'.$purchase_price.'" onkeyup="buy_pricef(id)" id="'.$product->product_id.'"  onClick="this.select();" autocomplete="off" readonly="true" >
                  </td>';

                  if ($master->purchase_type == 'foreign') {                    
                    echo '<td id="'.$product->product_id.'" onclick="edit_productf(id)"  >
                      <input type="hidden" value="'.$purchase_price_bdt.'" name="buy_price_bdt[]" > 
                      '.$purchase_price_bdt.' 
                    </td>

                    <td id="'.$product->product_id.'" onclick="edit_productf(id)"  >
                      <input type="hidden" value="'. $freight_cost .'" name="unit_freight_cost[]" > 
                      '. $freight_cost .' 
                    </td>';
                  }

                  echo '<td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                      <input type="text" name="line_total[]" value="'.$product->line_total.'" class="form-control line_total'.$product->product_id.'" readonly="true">
                  </td id="'.$product->product_id.'" onclick="edit_productf(id)" >

                   <td id="'.$product->product_id.'" onclick="edit_productf(id)" >
                      <div class="d-block">
                          <span class="lo_houseNo'.$product->product_id.'">'.$house_name.'</span>  &nbsp; &nbsp; &nbsp;
                          <span class="lo_roomNo'.$product->product_id.'">'.$room_no.'</span>&nbsp; &nbsp; &nbsp;
                          <span class="lo_rackNo'.$product->product_id.'">'.$rack_no.'</span>
                      </div>
                              
                      <input type="hidden" class="form-control"  name="house_no[]" value="'.$product->house_no.'" > 
                      <input type="hidden" class="form-control"  name="room_no[]" value="'.$product->room_no.'" > 
                      <input type="hidden" class="form-control"  name="rack_no[]" value="'.$product->rack_no.'" > 



                        <!-- product serial modal -->
                      <div class="modal fade" id="serial_show'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>

                            <div class="col-4  offset-6">
                              <div class="form-group row">
                                  <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                                  <div class="col-sm-3">
                                    <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product->product_id.'" id="'.$product->product_id.'"';
                                        if (count($product_serial) < $product->countdown_qty) {
                                          echo 'checked';
                                        }
                                    echo '>
                                  </div>
                                </div>
                            </div>

                            <div class="modal-body col-8 offset-2">';

                                foreach ($product_serial as $key => $serial) {
                                  echo '<input type="text" class="form-control mb-1 product_slcheck'.$serial->product_id.'" onClick="this.select();" name="product_sl[]" value="'.$serial->product_sl.'"  autocomplete="off" '.$readonly.' readonly="true" >
                                  <input type="hidden" class="form-control mb-1 product_sl_id'.$serial->product_id.'" name="product_sl_id[]" value="'.$serial->product_id.'"  autocomplete="off" >
                                  <input type="hidden" class="form-control" name="qty_sl[]" value="'.$serial->qty.'"  readonly="true" >';
                                }
                              
                              

                            echo '</div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                   </td> 

                   <td>
                      <button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="serial_showf(id)" id="'.$product->product_id.'"> SL </button>
                   </td>                       


              </tr>';
              $lot_no = $product->lot_no;
          }

          echo '</tbody>
            </table>
          </div>

                  <div class="app-title px-3 py-0 mb-0 mt-2 row local_section">
                    <div class="col-md-4 ">

                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Invoice Amount : </label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control etotal_amount" name="total_amount"  value="'. $master->net_amount .'" id="etotal_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4 ">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Paid Amount : </label>
                        <div class="col-sm-6">
                          <input type="text" name="paid_amount" id="epaid_amount"  placeholder="paid amount" onClick="this.select();" '.$readonly.' class="form-control epaid_amount" value="'.$master->paid_amount.'" autocomplete="off" onkeyup="paid_amountef(value)" >
                        </div>
                      </div>

                    </div>

                    <div class="col-md-4 ">

                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Due Amount : </label>
                        <div class="col-sm-6">
                          <input type="text" name="due_amount" id="edue_amount"  placeholder="due amount" value="'.$master->due_amount.'"  class="form-control edue_amount" readonly="true" >
                        </div>
                      </div>

                    </div>

                </div>';

                if ($master->checked == 0) {
                  if ($request->type == 'edit' ) { 
                    echo '<div class="float-right">
                      <button type="submit" class="btn btn-primary btn-sm mb-3 float-right update_btn"  >Update</button> 
                      <button type="button" class="btn btn-danger btn-sm mb-3 float-right mr-2 update_cancel" onclick="check_cancelf()"  >Cancel</button>';
                  }else{
                     echo '<button type="submit" class="btn btn-primary btn-sm mb-3 float-right delete_btn"  >Delete</button> 
                      <button type="button" class="btn btn-danger btn-sm mb-3 float-right mr-2 delete_cancel" onclick="check_cancelf()"  >Cancel</button>
                      </div>';
                  }

                }

            $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('supplier_id', $supplier_id)->get();

            foreach ($product_serial as $key => $data) {
              $eserial_cart = Session::get('eserial_cart');
              $product_sl = $data->product_sl;
              $cid =$data->product_id.''.$product_sl;                
              if (isset($eserial_cart[$cid])) {
                $eserial_cart[$product_sl]=[                        
                    'product_id'=>$data->product_id,
                    'product_sl'=>$data->product_sl,
                    'qty_sl'=>$data->qty,
                ];                    
                Session::put('eserial_cart', $eserial_cart);
              }else{
                $eserial_cart[$cid]=[                        
                  'product_id'=>$data->product_id,
                  'product_sl'=>$data->product_sl,
                  'qty_sl'=>$data->qty,
                ];
                Session::push('eserial_cart',$eserial_cart[$cid]);
                Session::put('eserial_cart', $eserial_cart);
              }
            }


            foreach ($all_product as $key => $data) {
              if ($key == 0) {
                $supplier_invoice_date = date('d-m-Y', strtotime($master->supplier_invoice_date));
                $in_stock_date = date('d-m-Y', strtotime($master->in_stock_date));
                $purchase_master = Session::get('edit_purchase_master');
                $purchase_master[$data->lot_no]=[
                  'purchase_type' => $data->purchase_type,
                  'supplier_id' => $data->supplier_id,
                  'lot_no' => $data->lot_no,
                  'in_stock_date' => $in_stock_date,
                  'req_no' => $data->req_no,
                  'supplier_invoice_date' => $supplier_invoice_date,
                  'supplier_invoice'=>$data->supplier_invoice,
                  'lc_no'=>$data->lc_no,
                  'fraight_cost'=>$data->fraight_cost,
                  'cf_agent'=>$data->cf_agent,
                  'net_amount'=>$data->net_amount,
                  'paid_amount'=>$data->paid_amount,
                  'due_amount'=>$data->due_amount,
                  'currency_rate_bdt'=>$data->currency_rate_bdt,
                  'currency'=>$data->currency,
                ];
                Session::push('edit_purchase_master', $purchase_master[$data->lot_no]);
                Session::put('edit_purchase_master', $purchase_master);
              }
                
              $qty = $data->qty;                
              $cart = Session::get('edit_stock_cart');
              $product_id = $data->product_id;
              if ($master->purchase_type == 'foreign') {
                $foreign_pur = Foreign_purchase_detail::where('product_id',$data->product_id)->where('lot_no',$master->lot_no)->first();                 
                $purchase_price = $foreign_pur->purchase_price;
                $purchase_price_bdt = $foreign_pur->purchase_price * $master->currency_rate_bdt;
                $freight_cost = $foreign_pur->freight_cost_bdt;
              }else{
                $purchase_price = $product->purchase_price;
                $purchase_price_bdt = '';
                $freight_cost = '';
              }    

              if (isset($cart[$product_id])) {
                 

              }else{
                $cart[$product_id]=[
                  'product_id'=>$product_id,
                  'brand_id'=>$data->product->brand_id,
                  'line_total'=>$data->line_total,
                  'brand_name'=>$data->brand_name,
                  'product_name'=>$data->product_name,
                  'sub_cat_name'=>$data->product->sub_category->sub_cat_name,
                  'category_name'=>$data->product->sub_category->category->category_name,
                  'name_type'=>$data->product->name_type,
                  'qty'=>$data->qty,
                  'buy_price'=>$purchase_price,
                  'buy_price_bdt' => $purchase_price_bdt,
                  'unit_freight_cost' => $freight_cost,                            
                  'house_name'=>$data->warehouse_name,
                  'house_no'=>$data->house_no,
                  'room_no'=>$data->room_no,
                  'rack_no'=>$data->rack_no,
                ];
                Session::push('edit_stock_cart', $cart[$product_id]);
                Session::put('edit_stock_cart', $cart);                       
              }

            }

        }       


    }


    /// product purchase invoice update function
    public function product_invoice_update(Request $request)
    {        
      $data = $request->all();
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->first();
      if ($master->checked == '0') {
          $edit_id = Purchase_edit_master::max('edit_id')+1;
          if ($edit_id == 1) {
            $edit_id = 100;
          }

          $created_at = Carbon::now()->toDateTimeString();
          ///data insert in purchase edit master table
           $data_em = array();
           $data_em['company_id'] = $company_id;
           $data_em['edit_id'] = $edit_id;
           $data_em['lot_no'] = $master->lot_no;
           $data_em['supplier_id'] = $master->supplier_id;       
           $data_em['supplier_invoice'] = $master->supplier_invoice;
           $data_em['in_stock_date'] = $master->in_stock_date;
           $data_em['req_no'] = $master->req_no;
           $data_em['supplier_invoice_date'] = $master->supplier_invoice_date;     
           $data_em['net_amount'] = $master->net_amount;
           $data_em['paid_amount'] = $master->paid_amount;
           $data_em['due_amount'] = $master->due_amount;
           $data_em['lc_no'] = $master->lc_no;
           $data_em['fraight_cost'] = $master->fraight_cost;
           $data_em['cf_agent'] = $master->cf_agent;
           $data_em['date'] = $master->date;
           $data_em['currency'] = $master->currency;
           $data_em['currency_rate_bdt'] = $master->currency_rate_bdt;
           $data_em['status'] = $master->status;
           $data_em['user_id'] = $master->user_id;
           $data_em['purchase_type'] = $master->purchase_type;
           $data_em['created_at'] = $created_at;
           $result_em = Purchase_edit_master::insert($data_em);

           // supplier due check and data inset
           $details = Purchase_detail::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->get();
           foreach ($details as $key => $value) {
             $data_ed = array();
             $data_ed['company_id'] = $company_id;
             $data_ed['edit_id'] = $edit_id;
             $data_ed['product_id'] =$value->product_id;
             $data_ed['supplier_id'] =$value->supplier_id;       
             $data_ed['line_total'] =$value->line_total;
             $data_ed['lot_no'] = $value->lot_no;
             $data_ed['qty'] =$value->qty;
             $data_ed['countdown_qty'] =$value->countdown_qty;
             $data_ed['purchase_price'] =$value->purchase_price;
             $data_ed['status'] = $value->status;
             $data_ed['created_at'] = $created_at;
             $result_ed = Purchase_edit_detail::insert($data_ed);
             Purchase_detail::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();

             $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
              if ($stock) {
                $data_es = array();
                $data_es['qty'] = ($stock->qty - $value->qty);
                if ($data_es['qty'] > 0) {
                  $data_es['status'] = 1;
                }else{
                  $data_es['status'] = 0;
                }
                $data_es['updated_at'] = $created_at;
              }
              Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->update($data_es);

              $foreign_pr = Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $data['lot_no'])->where('product_id', $value->product_id)->first();
              if ($foreign_pr) {
                $data_fopd = array();
                $data_fopd['edit_id'] = $edit_id;
                $data_fopd['lot_no'] = $foreign_pr->lot_no;
                $data_fopd['supplier_id'] = $foreign_pr->supplier_id;
                $data_fopd['company_id'] = $company_id;
                $data_fopd['product_id'] = $foreign_pr->product_id;
                $data_fopd['purchase_price'] = $foreign_pr->purchase_price;
                $data_fopd['freight_cost_bdt'] = $foreign_pr->freight_cost_bdt;
                $data_fopd['qty'] = $foreign_pr->qty;
                $result_fopd = Foreign_purchase_edit_detail::insert($data_fopd);
                Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $data['lot_no'])->where('product_id', $foreign_pr->product_id)->delete();
              }
           }
          

          /// data insert in location edit table
          $locatione = Location_detail::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->get();
          foreach ($locatione as $key => $value) {
              $data_el = array();
              $data_el['company_id'] = $company_id;
              $data_el['edit_id'] = $edit_id;
              $data_el['lot_no'] = $value->lot_no;
              $data_el['house_no'] = $value->house_no;
              $data_el['supplier_invoice'] = $value->supplier_invoice;
              $data_el['supplier_id'] = $value->supplier_id;
              $data_el['room_no'] = $value->room_no;
              $data_el['rack_no'] = $value->rack_no;
              $data_el['product_id'] = $value->product_id;
              $data_el['user_id'] = $value->user_id;
              $data_el['qty'] = $value->qty;
              $data_el['status'] = $value->status;
              $data_el['created_at'] = $created_at;
              $result_l = Location_edit_detail::insert($data_el);
              Location_detail::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();
          } 

          $seriale = Product_serial::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->get();
          foreach ($seriale as $key => $value) {
            $data_er = array();            
            $data_er['product_id'] = $value->product_id;
            $data_er['edit_id'] = $edit_id;
            $data_er['lot_no'] = $data['lot_no'];
            $data_er['company_id'] = $company_id;
            $data_er['supplier_id'] = $value->supplier_id;
            $data_er['qty'] = $value->qty;
            $data_er['product_sl'] = $value->product_sl;
            $data_er['supplier_invoice'] = $value->supplier_invoice;
            $data_er['created_at'] = $created_at;
            $result_sr = Product_edit_serial::insert($data_er);
            Product_serial::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->where('product_sl', $value->product_sl)->delete();
          }


            ///data update in purchase master table
          $data_m = array();
          $data_m['supplier_id'] = $data['supplier_id'];
          $data_m['supplier_invoice'] = $data['supplier_invoice'];
          $data_m['in_stock_date'] = date_format(date_create($data['stock_in_date']),"Y-m-d");
          $data_m['req_no'] = $data['requisition_no'];
          $data_m['supplier_invoice_date'] = date_format(date_create($data['supplier_invoice_date']),"Y-m-d");
          if ($data['purchase_type'] == 'repair_stock' || $data['purchase_type'] == 'damage_stock'){
             $data_m['net_amount'] = 0;
             $data_m['paid_amount'] = 0;
             $data_m['due_amount'] = 0; 
          }else{       
           $data_m['net_amount'] = $data['total_amount'];
           $data_m['paid_amount'] = $data['paid_amount'];
           $data_m['due_amount'] = $data['due_amount'];
          }
           $data_m['lc_no'] = $data['lc_no'];
           $data_m['fraight_cost'] = $data['freight_cost'];
           $data_m['cf_agent'] = $data['cf_agent'];
           $data_m['currency'] = $data['currency'];
           $data_m['user_id'] = $user_id;
           $data_m['currency_rate_bdt'] = $data['currency_rate'];
           $data_m['status'] = 1;
           $data_m['checked'] = 0;
           $data_m['updated_at'] = $created_at;
           if ($data['lc_no'] == null) {
             $data_m['purchase_type'] = 'local';
           }else{
             $data_m['purchase_type'] = 'foreign';

           }
          $result_m = Purchase_master::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->update($data_m);
               
         
           foreach ($data['product_id'] as $key => $value) {
               /// data insert in purchase details table
               $data_d = array();
               $data_d['company_id'] = $company_id;
               $data_d['product_id'] = $data['product_id'][$key];
               $data_d['supplier_id'] = $data['supplier_id'];
               $data_d['lot_no'] = $data['lot_no'];
               $data_d['qty'] = $data['qty'][$key];
               $data_d['countdown_qty'] = $data['qty'][$key];
               if ($data['purchase_type'] == 'repair_stock' || $data['purchase_type'] == 'damage_stock') {
                  $data_d['purchase_price'] = 0;
                  $data_d['actual_price'] = 0;
                  $data_d['other_cost'] = 0;
                  $data_d['line_total'] = 0;
                }elseif($data['purchase_type'] == 'foreign'){
                  $purchase_price = $data['buy_price_bdt'][$key] + $data['unit_freight_cost'][$key];
                  $other_cost = ((2 * $purchase_price)/100);
                  $actual_purchase_price = round($purchase_price + $other_cost);
                  $data_d['purchase_price'] = $purchase_price;
                  $data_d['actual_price'] = $actual_purchase_price;
                  $data_d['other_cost'] = $other_cost;
                  $data_d['line_total'] = $data['line_total'][$key];
                }else{
                  $purchase_price = $data['buy_price'][$key];
                  $other_cost = ((2 * $purchase_price)/100);
                  $actual_purchase_price = round($purchase_price + $other_cost);
                  $data_d['purchase_price'] = $purchase_price;
                  $data_d['actual_price'] = $actual_purchase_price;
                  $data_d['other_cost'] = $other_cost;
                  $data_d['line_total'] = $data['line_total'][$key];
                }
               $data_d['status'] = 1;
               $data_d['created_at'] = $created_at;
               $result_d = Purchase_detail::insert($data_d);

               /// data insert in product stock table
               $data_s = array();
               $check = Product_stock::where('product_id',$data['product_id'][$key])->where('company_id',$company_id)->first();
               if ($check) {
                   $data_s['user_id'] = $user_id;
                   $data_s['qty'] = ($data['qty'][$key] + $check->qty);
                   $data_s['purchase_price'] = ceil(($data['buy_price'][$key] + $check->purchase_price) / 2);
                   $data_s['status'] = 1;
                   $data_s['updated_at'] = $created_at;

                   $result_s = Product_stock::where('product_id',$data['product_id'][$key])->where('company_id',$company_id)->update($data_s); 
               }else{

                   $data_s['company_id'] = $company_id;
                   $data_s['product_id'] = $data['product_id'][$key];
                   $data_s['user_id'] = $user_id;
                   $data_s['qty'] = $data['qty'][$key];
                   $data_s['purchase_price'] = $data['buy_price'][$key];
                   $data_s['status'] = 1;
                   $data_s['created_at'] = $created_at;
                   $result_s = Product_stock::insert($data_s);
                }


                /// data insert in location table
                $data_l = array();
                $data_l['company_id'] = $company_id;
                $data_l['lot_no'] = $data['lot_no'];
                $data_l['house_no'] = $data['house_no'][$key];
                $data_l['supplier_invoice'] = $data['supplier_invoice'];
                $data_l['supplier_id'] = $data['supplier_id'];
                $data_l['room_no'] = $data['room_no'][$key];
                $data_l['rack_no'] = $data['rack_no'][$key];
                $data_l['product_id'] = $data['product_id'][$key];
                $data_l['user_id'] = $user_id;
                $data_l['qty'] = $data['qty'][$key];
                $data_l['status'] = 1;
                $data_l['created_at'] = $created_at;
                $result_l = Location_detail::insert($data_l);

                if ($data['purchase_type'] == 'foreign') {        
                  $data_fpd = array();
                  $data_fpd['lot_no'] = $data['lot_no'];
                  $data_fpd['supplier_id'] = $data['supplier_id'];
                  $data_fpd['company_id'] = $company_id;
                  $data_fpd['product_id'] = $data['product_id'][$key];
                  $data_fpd['purchase_price'] = $data['buy_price'][$key];
                  $data_fpd['freight_cost_bdt'] = $data['unit_freight_cost'][$key];
                  $data_fpd['qty'] = $data['qty'][$key];
                  $result_fpd = Foreign_purchase_detail::insert($data_fpd);
                }

           }


         
            /// data inset in product serail table
           foreach ($data['product_sl'] as $key => $value) {
                $check = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('lot_no', $data['lot_no'])->where('product_sl', $data['product_sl'][$key])->first();

                if ($check) {
                }else{
                  $data_sr = array();
                
                  $data_sr['product_id'] = $data['product_sl_id'][$key];
                  $data_sr['lot_no'] = $data['lot_no'];
                  $data_sr['company_id'] = $company_id;
                  $data_sr['supplier_id'] = $data['supplier_id'];
                  $data_sr['qty'] = $data['qty_sl'][$key];
                  $data_sr['product_sl'] = $data['product_sl'][$key];
                  $data_sr['supplier_invoice'] = $data['supplier_invoice'];
                  $data_sr['created_at'] = $created_at;
                  $result_sr = Product_serial::insert($data_sr);
                }           
                
           }
        
        

          $eserial_cart = Session::get('eserial_cart');
          $edit_stock_cart = Session::get('edit_stock_cart');
          unset($edit_stock_cart);
          unset($eserial_cart);
          Session::put('edit_stock_cart');
          Session::put('eserial_cart');
          Toastr::success('Invoice update successfully','Updated');
          return redirect()->route('report.stock_report');
      }else{
        $eserial_cart = Session::get('eserial_cart');
        $edit_stock_cart = Session::get('edit_stock_cart');
        unset($edit_stock_cart);
        unset($eserial_cart);
        Session::put('edit_stock_cart');
        Session::put('eserial_cart');
        Toastr::success('Invoice update fail','Fail');
        return back();
      }

    }




    public function product_invoice_delete(Request $request)
    {

        $data = $request->all();
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $check = Purchase_master::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->first();

        $created_at = Carbon::now()->toDateTimeString();
        if ($check->checked == '0') {
           $data_em = array();
           $data_em['company_id'] = $company_id;
           $data_em['lot_no'] = $check->lot_no;
           $data_em['supplier_id'] = $check->supplier_id;       
           $data_em['supplier_invoice'] = $check->supplier_invoice;
           $data_em['in_stock_date'] = $check->in_stock_date;
           $data_em['req_no'] = $check->req_no;
           $data_em['supplier_invoice_date'] = $check->supplier_invoice_date;     
           $data_em['net_amount'] = $check->net_amount;
           $data_em['paid_amount'] = $check->paid_amount;
           $data_em['due_amount'] = $check->due_amount;
           $data_em['lc_no'] = $check->lc_no;
           $data_em['fraight_cost'] = $check->fraight_cost;
           $data_em['cf_agent'] = $check->cf_agent;
           $data_em['currency'] = $check->currency;
           $data_em['currency_rate_bdt'] = $check->currency_rate_bdt;
           $data_em['status'] = $check->status;
           $data_em['date'] = $check->date;
           $data_em['user_id'] = $check->user_id;
           $data_em['delete_user'] = $user_id;
           $data_em['created_at'] = $created_at;
           $data_em['purchase_type'] = $check->purchase_type;
           $result_em = Purchase_delete_master::insert($data_em);          

          $detail = Purchase_detail::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->get();
          foreach ($detail as $key => $value) {
             $data_ed = array();
             $data_ed['company_id'] = $company_id;
             $data_ed['product_id'] =$value->product_id;
             $data_ed['supplier_id'] =$value->supplier_id;       
             $data_ed['line_total'] =$value->line_total;
             $data_ed['lot_no'] = $value->lot_no;
             $data_ed['qty'] =$value->qty;
             $data_ed['countdown_qty'] =$value->countdown_qty;
             $data_ed['purchase_price'] =$value->purchase_price;
             $data_ed['status'] = $value->status;
             $data_ed['created_at'] = $created_at;
             $result_ed = Purchase_delete_detail::insert($data_ed);

             $stock = Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->first();
              $qty = $stock->qty - $value->qty;
              $data_s = array();
              if ($qty == 0) {
                $data_s['status'] = 0;
              }else{
                $data_s['status'] = 1;
              }
              $data_s['qty'] = $qty;
              $data_s['updated_at'] = $created_at;

              Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->update($data_s);

              $foreign_pr = Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->first();
              if ($foreign_pr) {
                $data_fopd = array();
                $data_fopd['lot_no'] = $foreign_pr->lot_no;
                $data_fopd['supplier_id'] = $foreign_pr->supplier_id;
                $data_fopd['company_id'] = $company_id;
                $data_fopd['product_id'] = $foreign_pr->product_id;
                $data_fopd['purchase_price'] = $foreign_pr->purchase_price;
                $data_fopd['freight_cost_bdt'] = $foreign_pr->freight_cost_bdt;
                $data_fopd['qty'] = $foreign_pr->qty;
                $result_fopd = Foreign_purchase_delete_detail::insert($data_fopd);
                Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $data['lot_no'])->where('product_id', $foreign_pr->product_id)->delete();
              }

             $result_sl = Purchase_detail::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('product_id', $value->product_id)->delete();


          }

          $serial = Product_serial::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->get();

          foreach ($serial as $key => $value) {
            $data_er = array();            
            $data_er['product_id'] = $value->product_id;
            $data_er['lot_no'] = $data['lot_no'];
            $data_er['company_id'] = $company_id;
            $data_er['supplier_id'] = $value->supplier_id;
            $data_er['qty'] = $value->qty;
            $data_er['product_sl'] = $value->product_sl;
            $data_er['supplier_invoice'] = $value->supplier_invoice;
            $data_er['created_at'] = $created_at;
            $result_sr = Product_delete_serial::insert($data_er);
            $result_sr = Product_serial::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->where('product_sl',  $value->product_sl)->where('product_id',  $value->product_id)->delete();
          }


          $location = Location_detail::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->get();

          foreach ($location as $key => $value) {
            $data_el = array();
            $data_el['company_id'] = $company_id;
            $data_el['lot_no'] = $value->lot_no;
            $data_el['house_no'] = $value->house_no;
            $data_el['supplier_invoice'] = $value->supplier_invoice;
            $data_el['supplier_id'] = $value->supplier_id;
            $data_el['room_no'] = $value->room_no;
            $data_el['rack_no'] = $value->rack_no;
            $data_el['product_id'] = $value->product_id;
            $data_el['user_id'] = $value->user_id;
            $data_el['qty'] = $value->qty;
            $data_el['status'] = $value->status;
            $data_el['created_at'] = $created_at;
            $result_l = Location_delete_detail::insert($data_el);
            $result_ld = Location_detail::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->where('product_id', $value->product_id)->delete();
          }

        
          $result_sl = Purchase_master::where('company_id',$company_id)->where('lot_no',$data['lot_no'])->where('supplier_id', $data['supplier_id'])->where('supplier_invoice', $data['supplier_invoice'])->delete();

          $eserial_cart = Session::get('eserial_cart');
          $edit_stock_cart = Session::get('edit_stock_cart');
          unset($edit_stock_cart);
          unset($eserial_cart);
          Session::put('edit_stock_cart');
          Session::put('eserial_cart');
          Toastr::success('New stock in deleted successfully','Success');
          return back();
        }else{
          $eserial_cart = Session::get('eserial_cart');
          $edit_stock_cart = Session::get('edit_stock_cart');
          unset($edit_stock_cart);
          unset($eserial_cart);
          Session::put('edit_stock_cart');
          Session::put('eserial_cart');
          Toastr::warning('This stock in already checked.','Fail');
          return back();
        }
        
    }


    public function clear_all()
    {
        $new_stock_cart = Session::get('new_stock_cart');
        $serial_cart = Session::get('serial_cart');
        $eserial_cart = Session::get('eserial_cart');
        $edit_stock_cart = Session::get('edit_stock_cart');
        $currency_rate = Session::get('currency_rate');
        unset($new_stock_cart);
        unset($edit_stock_cart);
        unset($serial_cart);
        unset($eserial_cart);
        unset($cart);
        Session::put('new_stock_cart');
        Session::put('edit_stock_cart');
        Session::put('serial_cart');
        Session::put('eserial_cart');
        Session::put('currency_rate');
        echo 1;
    }


   
}
