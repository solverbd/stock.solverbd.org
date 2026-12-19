<?php

namespace App\Http\Controllers\New_stock;

use Auth;
use Toastr;
use Session;
use Carbon\Carbon;
use App\Model\Client;
use App\Model\Country;
use App\Model\Employee;
use App\Model\Supplier;
use App\Model\Warehouse;
use App\Model\Product_type;
use App\Model\Product_view;
use Illuminate\Http\Request;
use App\Model\Product_stock;
use App\Model\Supplier_type;
use App\Model\Product_serial;
use App\Model\Location_detail;
use App\Model\Purchase_detail;
use App\Model\Purchase_master;
use App\Model\Supplier_category;
use App\Model\Requisition_master;
use App\Model\Product_edit_serial;
use App\Http\Controllers\Controller;
use App\Model\Location_edit_detail;
use App\Model\Purchase_edit_detail;
use App\Model\Purchase_edit_master;
use App\Model\Product_delete_serial;
use App\Model\Location_delete_detail;
use App\Model\Purchase_delete_detail;
use App\Model\Purchase_delete_master;
use App\Model\Cash_requisition_master;
use App\Model\Foreign_purchase_detail;
use App\Model\Foreign_purchase_edit_detail;
use App\Model\Foreign_purchase_delete_detail;
use App\Model\Archive_cash_requisition_master;
use App\Model\Archive_cash_requisition_detail_view;

class PurchaseController extends Controller
{
  // local purchase function start

    //local purchase function
    public function local_purchase()
    {      
      $company_id = Auth::user()->company_id;
      $data['product_types'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      $data['supplier_types'] = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $count = date('Y-m');
      $invoice = Purchase_master::where('count', $count)->count();
      $invoice_d = Purchase_delete_master::where('count', $count)->count();
      $data['employees'] = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $total = ($invoice + $invoice_d + 1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['lot_no'] = date('Ymd').'0'.$total;            
      }else{
        $data['lot_no'] = date('Ymd').''.$total;
      }
      $data['company_id'] = $company_id;
      return view('new_stock.purchase', $data);
    }


    // purchase supplier invoice check function 
    public function supplier_invoice_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_invoice = $request->supplier_invoice;
      $supplier_id = $request->supplier;
      $purchase_type = $request->purchase_type;
      if ($purchase_type == 'repair_stock' || $purchase_type == 'damage_stock') {
        $invoice = Purchase_master::where('company_id', $company_id)->where('purchase_type', $purchase_type)->where('customer_id', $supplier_id)->where('supplier_invoice', $supplier_invoice)->first();
      }else{
        $invoice = Purchase_master::where('company_id', $company_id)->where('purchase_type', $purchase_type)->where('supplier_id', $supplier_id)->where('supplier_invoice', $supplier_invoice)->first();
      }
      if ($invoice) {
        return 0;
      }else{
        return 1;
      }
    }


    // edit purchase supplier invoice check function 
    public function edit_supplier_invoice_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_invoice = $request->supplier_invoice;
      $supplier_id = $request->supplier;
      $purchase_type = $request->purchase_type;
      $lot_no = $request->lot_no;

      if ($purchase_type == 'repair_stock' || $purchase_type == 'damage_stock') {
        $invoice = Purchase_master::where('company_id', $company_id)->where('lot_no', '!=', $lot_no)->where('purchase_type', $purchase_type)->where('customer_id', $supplier_id)->where('supplier_invoice', $supplier_invoice)->first();
      }else{
        $invoice = Purchase_master::where('company_id', $company_id)->where('lot_no', '!=', $lot_no)->where('purchase_type', $purchase_type)->where('supplier_id', $supplier_id)->where('supplier_invoice', $supplier_invoice)->first();
      }
      if ($invoice) {
        return 0;
      }else{
        return 1;
      }
    }


    // product search function
    public function product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $stock_in_type = $request->stock_in_type;
      $products = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
      $warehouse = Warehouse::where('company_id', $company_id)->where('company_id', $company_id)->get();
      $result = '';       
      if (count($products) > 0) {
        foreach ($products as $key => $product) {  
          $id = "'$product->product_id'";             
          $result .= '<tr id="hide_row'.$product->product_id.' ">   
              <td class="text-left px-1 py-1" >
                <input type="hidden" class="product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                <input type="hidden" class="product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" > 
                <input type="hidden" class="brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" > 
                <input type="hidden" class="brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" > 
                <input type="hidden" class="name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" > 
                <input type="hidden" class="category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" > 
                <input type="hidden" class="sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" >
                <input type="hidden" class="product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" >';
                if (strtolower($product->category_name) == 'inverter') {
                  $result .= $product->category_name.'<br>
                    Capacity: '.$product->sub_cat_name.'<br>';                         
                }elseif(strtolower($product->sub_cat_name) != strtolower($product->product_name)){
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
              <td class="px-1 align-middle" >'.$product->brand_name.'</td>

              <td class="px-1 align-middle">
                <input type="text" class="form-control text-right px-1 qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
              </td>

              <td class="px-1 align-middle">
                <input type="text" class="form-control text-right px-1 buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="0" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
              </td>
              
              <td class="px-1 align-middle">
                  <input type="text" name="line_total[]" value="0" class="form-control text-right px-1 line_total'.$product->product_id.'" readonly="true">
              </td>

              <td class="px-1 align-middle">
                <button type="button" class="btn btn-blue loc_btn'.$product->product_id.'" onclick="locationf('.$id.')" >Location </button>
                
                <div class="modal fade text-dark" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="loacationModaltit'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >                   
                
                  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="loacationModaltit'.$product->product_id.'">Product Location</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body" id="locationarea'.$product->product_id.'">                            
                        <div class="row text-left" >
                            <div class="col-md-3 count">
                              <div class="form-group">
                                  <label for="" class="font-weight-bold mb-0 " >Warehouse:</label>
                                  <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof('.$id.')"  >
                                    <option value="">Select Warhouse</option>';
                                    foreach($warehouse as $data){
                                      $result .= '<option value="'.$data->house_no.'">'.$data->warehouse_name.'</option>';
                                    }

                                  $result .= '</select>';
                                  foreach($warehouse as $data){
                                        $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                    }
                              $result .= '</div>
                            </div>


                            <div class="col-md-3 d-none  room_result'.$product->product_id .' ">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="" class="font-weight-bold  mb-0 " >Room:</label>
                                        <select name="room_no[]" onchange="room_nof('.$id.')"  class="form-control room_no'.$product->product_id.'"  >
                                             <option value="">Select Room</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-3 d-none rack_result'.$product->product_id.'">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="" class="font-weight-bold  mb-0 " >Rack:</label>
                                        <select name="rack_no[]" class="form-control rack_no'.$product->product_id.'" >
                                          <option value="">Select Rack</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-blue" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                      </div>
                    </div>
                  </div>                    
                </div>                    
              </td> 

              <td class="px-1 align-middle">
                <button type="button" class="btn btn-blue product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </button>

                <!-- product serial modal -->
                <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalTitele'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialModalTitele'.$product->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="col-4  offset-6">
                            <div class="form-group row">
                                <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                                <div class="col-sm-3">
                                  <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product->product_id.'" >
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

          </tr>';
        }
      }else{
        $result .= '<tr><td colspan="8">Product Not Found!!!</td></tr>';
      }
      return $result;
    }


    // product add cart
    public function product_add_local_cart(Request $request)
    {
      $data = $request->all();
      $edit = $data['form_type'];
      $company_id = Auth::user()->company_id;
      $result = '';
      if($edit == 'edit') {
        foreach ($data['product_sl'] as $key => $value) {
          $cart = Session::get('elocal_purchase_cart');
          $product_id = $data['product_sl_id'][$key];
          if (!isset($cart[$product_id])){
            $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($elocal_purchase_serial_cart[$cid])) {
              $elocal_purchase_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              
              Session::push('elocal_purchase_serial_cart',$elocal_purchase_serial_cart[$cid]);
              Session::put('elocal_purchase_serial_cart', $elocal_purchase_serial_cart);
            }else{
              $elocal_purchase_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('elocal_purchase_serial_cart',$elocal_purchase_serial_cart[$cid]);
              Session::put('elocal_purchase_serial_cart', $elocal_purchase_serial_cart);
            }
          }
        }

        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                  
            $qty = $data['qty'][$key];          
            $cart = Session::get('elocal_purchase_cart');
            $product_id = $data['product_id'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'product_unit'=>$data['product_unit'][$key],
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
              ];
              Session::push('elocal_purchase_cart', $cart[$product_id]);
              Session::put('elocal_purchase_cart', $cart);
              $id = "'$product_id'";
              $serial_cart = Session::get('elocal_purchase_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td>
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';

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
                <td >
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control text-right px-1" readonly="true" >   
                </td>
                <td class="px-1">
                  <input type="text" value="'. $data['buy_price'][$key] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true" >
                </td>

                <td class="px-1">
                  <input type="text" value="'. $data['line_total'][$key] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"  > 
                </td>                

                <td class="px-1">
                  <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seiaidterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="seiaidterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($serial_cart as $skey=> $product){                              
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true"  > 
                              </div>
                            </div>
                          </div>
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
          /// cart for product searial
        foreach ($data['product_sl'] as $key => $value) {
          $local_purchase_serial_cart = Session::get('local_purchase_serial_cart');
          $product_id = $data['product_sl_id'][$key];
          $cid = $product_id.''.$value;
          if (!isset($local_purchase_serial_cart[$cid])){
            $local_purchase_serial_cart[$cid]=[                        
              'product_id'=>$product_id,
              'product_sl'=>$value,
              'serial_type'=>$data['serial_type'][$key],
              'qty_sl'=>$data['qty_sl'][$key],
            ];
            Session::push('local_purchase_serial_cart',$local_purchase_serial_cart[$cid]);
            Session::put('local_purchase_serial_cart', $local_purchase_serial_cart);
          }
        }


        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                
            $qty = $data['qty'][$key];          
            $cart = Session::get('local_purchase_cart');
            $product_id = $data['product_id'][$key];
            //$cart_id = $product_id.''.$data['product_sl'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'product_unit'=>$data['product_unit'][$key],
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
              ];
              Session::push('local_purchase_cart', $cart[$product_id]);
              Session::put('local_purchase_cart', $cart);
              $id = "'$product_id'";
              $local_purchase_serial_cart = Session::get('local_purchase_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td onclick="edit_productf('.$id.')" >
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';
                  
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
                    if ($data['sub_cat_name'][$key] !=$data['product_name'][$key] ) {
                      $result .=  $data['product_name'][$key];
                    }                      
                  } 

                $result .= '</td>
                <td>
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control text-right px-1" readonly="true" > 
                </td>
                <td class="px-1">
                  <input type="text" value="'. $data['buy_price'][$key] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true" >
                </td>

                <td class="px-1">
                  <input type="text" value="'. $data['line_total'][$key] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true" > 
                </td>

                <td class="px-1">
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="serialCenterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialCenterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($local_purchase_serial_cart as $skey=> $product){
                        
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true"  >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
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
      return $result;
    }


    // product cart edit function
    public function local_cart_edit(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $cart_id = $request->cart_id;
      $edit = $request->form_type;        
      $result = '';  
      if ($edit == 'edit') {          
          $cart = Session::get('elocal_purchase_cart');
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
          $serial_cart = Session::get('elocal_purchase_serial_cart');         
          $product_id = $product['product_id'];
          $id = "'$product_id'";
          $result .= '<tr id="hide_row'.$product['product_id'].' ">
            <td class="text-left px-1 py-1" >
              <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
              <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
              <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                  Capacity: '.$product['sub_cat_name'].'<br>';                          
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
            <td class="px-1 align-middle">
              <span>'.$product['brand_name'].'</span>                       
            </td>

            <td class="px-1 align-middle"> 
              <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control  text-right px-1 line_total'.$product['product_id'].'" readonly="true">
            </td>

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>              

              <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaktoinModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="locaktoinModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" id="locationarea'.$product['product_id'].'">
                      
                      <div class="row text-left" >
                        <div class="col-md-3 count">
                            <div class="form-group">
                              <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                              <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                                <option value="">Select Warhouse</option>';
                                foreach($warehouse as $data){
                                  $result .= '<option value="'.$data->house_no.'"';

                                    if ($product['house_no'] == $data->house_no) {
                                        $result .= 'selected';
                                    }

                                  $result .= '>'.$data->warehouse_name.'</option>';
                                }

                              $result .= '</select>';
                              foreach($warehouse as $data){
                                    $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                }
                          $result .= '</div>
                        </div>


                          <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Room</label>
                                      <select name="room_no" onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                          '.$r_option.'
                                      </select>
                                  </div>
                              </div>
                          </div>


                          <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Rack</label>
                                      <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                        '.$ra_option.'
                                        </select>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Cloe</button>
                    </div>
                  </div>
                </div>                    
              </div>
            </td> 

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

                  <!-- product serial modal -->
              <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="col-4  offset-6">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                    </div>
                    <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                      >';
                      
                      foreach($serial_cart as $skey=> $serial){
                                
                        if($serial['product_id'] == $product['product_id']){
                      
                          $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                          <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }

                    $result .= '</div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>';
      }else{
        $cart = Session::get('local_purchase_cart');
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
        $product_id = $product['product_id'];
        $id = "'$product_id'";
        $serial_cart = Session::get('local_purchase_serial_cart'); 
        $result .= '<tr id="hide_row'.$product['product_id'].' ">                  
          <td class="text-left px-1 py-1" >
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
            <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                  Capacity: '.$product['sub_cat_name'].'<br>';                          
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
          $result .= ' </td>
          <td class="px-1 align-middle"> 
            <span>'.$product['brand_name'].'</span>                       
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control  text-right px-1 buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>

          <td class="px-1 align-middle">
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control  text-right px-1 line_total'.$product['product_id'].'" readonly="true">
          </td>

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>

            <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaionModalCenterTitle'.$product['product_id'].'" aria-hidden="true">                  
            
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaionModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body" id="locationarea'.$product['product_id'].'">                    
                    <div class="row text-left" >
                      <div class="col-md-3 count">
                          <div class="form-group">
                            <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                            <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                              <option value="">Select Warhouse</option>';
                              foreach($warehouse as $data){
                                $result .= '<option value="'.$data->house_no.'"';

                                  if ($product['house_no'] == $data->house_no) {
                                      $result .= 'selected';
                                  }

                                $result .= '>'.$data->warehouse_name.'</option>';
                              }

                            $result .= '</select>';
                            foreach($warehouse as $data){
                                  $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                              }
                        $result .= '</div>
                      </div>


                        <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Room</label>
                                    <select name="room_no"  onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                        '.$r_option.'
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Rack</label>
                                    <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                      '.$ra_option.'
                                      </select>
                                </div>
                            </div>
                        </div> 
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                  </div>
                </div>
              </div>
            
            </div>                    
          </td> 

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

              <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="col-4  offset-6">
                    <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                  </div>
                  <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                    >';                        
                    foreach($serial_cart as $skey=> $serial){                                  
                      if($serial['product_id'] == $product['product_id']){                        
                        $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                        <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                        
                        <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                        <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                        
                      }
                    }

                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
          </td> 
        </tr>';
      }

      return $result;
    }


    // local cart update function
    public function local_cart_update(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id; 
      $form_type = $data['form_type'];
      $result = '';
      if ($form_type == 'edit') {
        $cart = Session::get('elocal_purchase_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }

          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'product_unit'=>$data['product_unit'],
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
            ];
            
            Session::put('elocal_purchase_cart', $cart);
                
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'product_unit'=>$data['product_unit'],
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
            ];

            Session::push('elocal_purchase_cart', $cart[$product_id]);
            Session::put('elocal_purchase_cart', $cart);
          }

          $serial_cart = Session::get('elocal_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('elocal_purchase_serial_cart', $serial_cart);
            } 
          }

        

          /// cart for product searial

          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('elocal_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('elocal_purchase_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('elocal_purchase_serial_cart',$serial_cart[$cid]);
              Session::put('elocal_purchase_serial_cart', $serial_cart);
            }
          }

        
          $serial_cart = Session::get('elocal_purchase_serial_cart');
          $productc = $cart[$product_id];
          $product_id = $productc['product_id'];
          $id = "'$product_id'";
          $result .= ' <td>
            <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';

            if ( $productc['category_name'] == 'Inverter') {
              $result .=  $productc['category_name'].'<br>
                Capacity: '.$productc['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $productc['sub_cat_name'].'<br>';
            }

            if( $productc['name_type'] == 'Model'){
                  $result .= 'Model: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Size'){
              $result .= 'Size: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $productc['product_name'];
            }else{
              $result .=  $productc['product_name'];
            }
          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
             <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
            '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
             <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control text-right px-1" readonly="true">
          </td>
          <td class="px-1" >
            <input type="text" value="'. $productc['buy_price'] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true">
          </td>

          <td class="px-1" >
            <input type="text" value="'. $productc['line_total'] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"> 
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="locaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                  
                      if($product['product_id'] == $product_id){                        
                        $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true" >

                        <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                        
                        <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                        <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';                          
                      }
                    }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row"
                    >
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('elocal_purchase_cart', $cart);
          $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
          foreach ($elocal_purchase_serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($elocal_purchase_serial_cart[$cid]);
              Session::put('elocal_purchase_serial_cart', $elocal_purchase_serial_cart);
            } 
          }
          $result .= 0;
        }
      }else{
        $cart = Session::get('local_purchase_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] >0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }
          
          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'product_unit'=>$data['product_unit'],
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
            ];                
            Session::put('local_purchase_cart', $cart);                  
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'product_unit'=>$data['product_unit'],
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
            ];
            Session::push('local_purchase_cart', $cart[$product_id]);
            Session::put('local_purchase_cart', $cart);
          }

          $serial_cart = Session::get('local_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('local_purchase_serial_cart', $serial_cart);
            }
          }

     

          /// cart for product searial
          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('local_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];              
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('local_purchase_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                  'product_id'=>$product_id,
                  'product_sl'=>$value,
                  'serial_type'=>$data['serial_type'][$key],
                  'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('local_purchase_serial_cart',$serial_cart[$cid]);
              Session::put('local_purchase_serial_cart', $serial_cart);
            }
          }

      
          $serial_cart = Session::get('local_purchase_serial_cart');
          $productc = $cart[$product_id];
          $id = "'$product_id'";
          $result .= ' <td>
          <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';
          if ( $productc['category_name'] == 'Inverter') {
            $result .=  $productc['category_name'].'<br>
              Capacity: '.$productc['sub_cat_name'].'<br>';                           
          }else{
            $result .=  $productc['sub_cat_name'].'<br>';
          }
         

          if( $productc['name_type'] == 'Model'){
            $result .= 'Model: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Size'){
            $result .= 'Size: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Capacity'){
            $result .= 'Capacity: '. $productc['product_name'];
          }else{
            $result .=  $productc['product_name'];
          }

          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
            <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
           '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
            <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control text-right px-1" readonly="true">   
          </td>
          <td class="px-1" >
            <input type="text" value="'. $productc['buy_price'] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true">             
          </td>

          <td class="px-1" >
            <input type="text" value="'. $productc['line_total'] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"> 
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seriaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="seriaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                    
                        if($product['product_id'] == $product_id){
                      
                          $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('local_purchase_cart', $cart);
          $serial_cart = Session::get('local_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('local_purchase_serial_cart', $serial_cart);
            }              
          }
          $result .= 0;
        }
      }

      return $result;
    }


    // requisiton type function
    public function requisition_type(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $result = '';
      $purpose_ids = array(89,90,91,92,93,94,102);
      if ($request->requisition_type == 'mobile_app') {
        $requisitions = Archive_cash_requisition_detail_view::where('company_id', $company_id)->whereIn('purpose_type_id',$purpose_ids)->groupBy('req_id')->latest()->limit(1000)->get();        

        if (count($requisitions)) {
        $result .= '<option value="">Select Requisition No</option>';
          foreach ($requisitions as $key => $value) {
            $result .= '<option value="'.$value->req_id.'">'.$value->req_id.'</option>';
          }
        }else{
          $result .= '<option value="">Requisition Not Found!</option>';
        }  
      }else{
        $requisitions = Requisition_master::with('factory')->where('company_id', $company_id)->where('requisition_type','purchase')->where('status',0)->latest()->get();
        if (count($requisitions)) {
        $result .= '<option value="">Select Requisition No</option>';
          foreach ($requisitions as $key => $value) {
            $result .= '<option value="'.$value->req_no.'">'.$value->req_no.' ('.strtoupper($value->factory->company_name).')</option>';
          }
        }else{
          $result .= '<option value="">Requisition Not Found!</option>';
        } 
      }

      return $result;
    }


    // local store function
    public function local_store(Request $request)
    {
        $input = $request->all();       
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        
        $count = date('Y-m');
        $invoice = Purchase_master::where('count', $count)->count();
        $invoice_d = Purchase_delete_master::where('count', $count)->count();
        $total = ($invoice + $invoice_d + 1);
        $leng = strlen($total);
        if ($input['investment_type'] == 'investment') {
          if ($leng == 1) {
            $lot_no = 'Ipt-'.date('Ymd').'0'.$total;                  
          }else{
            $lot_no = 'Ipt-'.date('Ymd').$total;
          }
        } else {
          if ($leng == 1) {
            $lot_no = 'Lot-'.date('Ymd').'0'.$total;                  
          }else{
            $lot_no = 'Lot-'.date('Ymd').$total;
          }
        } 
          
        //data insert in purchase master table
        $store_m = array();
        $store_m['company_id'] = $company_id;
        $store_m['supplier_id'] = $input['supplier_id'];
        $store_m['lot_no'] = $lot_no;
        $store_m['supplier_invoice'] = $input['supplier_invoice'];
        $store_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
        $store_m['count'] = date('Y-m');
        $store_m['req_no'] = $input['requisition_no'];
        $store_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");        
        $store_m['net_amount'] = $input['total_amount'];
        $store_m['paid_amount'] = $input['paid_amount'];
        $store_m['due_amount'] = $input['due_amount']; 
        $store_m['over_payment'] = $input['extra_payment']; 
        $store_m['return_amount'] = $input['return_amount']; 
        $store_m['user_id'] = $user_id;
        $store_m['status'] = 1;
        $store_m['purchase_type'] = $input['purchase_type'];
        $store_m['requisition_type'] = $input['requisition_type'];
        $store_m['payment_type'] = $input['payment_type'];
        $store_m['purchase_by'] = $input['purchase_by'];
        $store_m['note'] = $input['note'];
        $store_m['edit_status'] = 'open';
        if (isset($input['invoice'])) {
          $image = $request->file('invoice');
          $file_name = $lot_no.'-'.random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $file_name.'.'.$ext;
          $upload_path = "images/purchase_invoice/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            $store_m['invoice'] = $image_url;
          }
        }      
        $store_m['created_at'] = Carbon::now();      
        $result_m = Purchase_master::insert($store_m);     
         
        foreach ($input['product_id'] as $key => $value) {
          // data insert in purchase details table
          $purchase_price = $input['buy_price'][$key];
          $other_cost = ((2 * $purchase_price)/100);
          $actual_purchase_price = $purchase_price + $other_cost;
          $store_d = array();
          $store_d['company_id'] = $company_id;
          $store_d['product_id'] = $input['product_id'][$key];
          $store_d['supplier_id'] = $input['supplier_id'];
          $store_d['purchase_price'] = $purchase_price;
          $store_d['actual_price'] = number_format((float)$actual_purchase_price, 2, '.', '');
          $store_d['other_cost'] = number_format((float)$other_cost, 2, '.', '');
          $store_d['line_total'] = $input['line_total'][$key];              
          $store_d['lot_no'] = $lot_no;
          $store_d['qty'] = $input['qty'][$key];
          $store_d['countdown_qty'] = $input['qty'][$key];           
          $store_d['status'] = 1;
          $store_d['created_at'] = Carbon::now();
          $result_d = Purchase_detail::insert($store_d);

          // data insert in product stock table
          $store_s = array();
          $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
          if ($check) {
            $store_s['user_id'] = $user_id;
            $store_s['qty'] = ($input['qty'][$key] + $check->qty);
            $store_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $store_s['qty']);
            $store_s['status'] = 1;
            $store_s['updated_at'] = Carbon::now();
            $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($store_s); 
          }else{
            $store_s['company_id'] = $company_id;
            $store_s['product_id'] = $input['product_id'][$key];
            $store_s['user_id'] = $user_id;
            $store_s['qty'] = $input['qty'][$key];
            $store_s['purchase_price'] = $purchase_price;                           
            $store_s['status'] = 1;
            $store_s['created_at'] = Carbon::now();
            $result_s = Product_stock::insert($store_s);
          }

          /// data insert in location table
          $store_l = array();
          $store_l['company_id'] = $company_id;
          $store_l['lot_no'] = $lot_no;
          $store_l['house_no'] = $input['house_no'][$key];
          $store_l['supplier_invoice'] = $input['supplier_invoice'];
          $store_l['supplier_id'] = $input['supplier_id'];
          $store_l['room_no'] = $input['room_no'][$key];
          $store_l['rack_no'] = $input['rack_no'][$key];
          $store_l['product_id'] = $input['product_id'][$key];
          $store_l['user_id'] = $user_id;
          $store_l['qty'] = $input['qty'][$key];
          $store_l['status'] = 1;
          $store_l['created_at'] = Carbon::now();
          $result_l = Location_detail::insert($store_l);            
        }

        /// data inset in product serail table
        foreach ($input['product_sl'] as $key => $value) {
          $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first();   
          if (!$check) {  
            $store_sr = array();            
            $store_sr['product_id'] = $input['product_sl_id'][$key];
            $store_sr['lot_no'] = $lot_no;
            $store_sr['company_id'] = $company_id;
            $store_sr['supplier_id'] = $input['supplier_id'];
            $store_sr['qty'] = $input['qty_sl'][$key];
            $store_sr['serial_type'] = $input['serial_type'][$key];
            $store_sr['product_sl'] = $input['product_sl'][$key];
            $store_sr['supplier_invoice'] = $input['supplier_invoice'];
            $store_sr['created_at'] = Carbon::now();
            $result_sr = Product_serial::insert($store_sr);  
          }
        }
        if(isset($input['requisition_no']) && ($input['return_amount']>0 || $input['extra_payment']>0)){
          $updater['return_amount'] = $input['return_amount'];
          $updater['over_payment'] = $input['extra_payment'];
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
        }
        $cart = Session::get('local_purchase_cart');
        $serial_cart = Session::get('local_purchase_serial_cart');
        unset($cart);
        unset($serial_cart);
        Session::put('local_purchase_cart');
        Session::put('local_purchase_serial_cart');
        Toastr::success('New purchase saved successfully.','Success');
        return redirect()->route('report.invoice_report');
    }
    


    // local cart clear
    public function local_cart_clear(Request $request)
    {
      $local_purchase_cart = Session::get('local_purchase_cart');
      $local_purchase_serial_cart = Session::get('local_purchase_serial_cart');
      $elocal_purchase_cart = Session::get('elocal_purchase_cart');
      $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
      $elocal_purchase_master_cart = Session::get('elocal_purchase_master_cart');
      unset($local_purchase_cart);
      unset($local_purchase_serial_cart);
      unset($elocal_purchase_cart);
      unset($elocal_purchase_serial_cart);
      unset($elocal_purchase_master_cart);
      Session::put('local_purchase_cart');
      Session::put('local_purchase_serial_cart');
      Session::put('elocal_purchase_cart');
      Session::put('elocal_purchase_serial_cart');
      Session::put('elocal_purchase_master_cart');
      return 1;
    }


    // lot number search function
    public function lot_no_searcch(Request $request)
    {
        $company_id = Auth::user()->company_id;
        if ($request->purchase_type == 'foreign') {
          $lots = Purchase_master::where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where('purchase_type', 'foreign')->where('edit_status', 'open')->latest()->get();
        }elseif($request->purchase_type == 'warranty_stock'){
          $lots = Purchase_master::where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where('purchase_type','warranty_stock')->where('edit_status', 'open')->latest()->get();
        }elseif($request->purchase_type == 'repair_stock'){
          $lots = Purchase_master::where('company_id', $company_id)->where('customer_id', $request->customer_id)->where('purchase_type','repair_stock')->where('edit_status', 'open')->latest()->get();
        }elseif($request->purchase_type == 'damage_stock'){
          $lots = Purchase_master::where('company_id', $company_id)->where('customer_id', $request->customer_id)->where('purchase_type','damage_stock')->where('edit_status', 'open')->latest()->get();
        }else{
          $lots = Purchase_master::where('company_id', $company_id)->where('supplier_id', $request->supplier_id)->where(function ($query)
          {
            $query->where('purchase_type', 'local')->orWhere('purchase_type', 'stationery');
          })->where('edit_status', 'open')->latest()->get();
        }
        $result = '';
        if (count($lots)) {
          $result .= '<option value="">Select Lot No</option>';
          foreach ($lots as $key => $lot) {
            $result .= '<option value="'.$lot->lot_no.'">'.$lot->lot_no.'</option>';
          }
        }else{
          $result .= '<option value="">Lot No Not Found!!!</option>';
        }
        return $result;
    }


    // invoice product details function
    public function invoice_product_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::with('supplier')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->first();
      $details = Purchase_detail::with('product')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->get();            
      $employees = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $supplier = Supplier::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->first();
      $supplier_types = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $supplier_categories = Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $supplier->type_id)->get();
      $suppliers = Supplier::where('company_id', $company_id)->where('category_id', $supplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
      
      $lot_no = $request->lot_no;
      $purpose_ids = array(89,90,92,93,102);

      $elocal_purchase_master_cart = Session::get('elocal_purchase_master_cart');
      $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
      $elocal_purchase_cart = Session::get('elocal_purchase_cart');
      unset($elocal_purchase_master_cart);
      unset($elocal_purchase_cart);
      unset($elocal_purchase_serial_cart);
      Session::put('elocal_purchase_master_cart');
      Session::put('elocal_purchase_cart');
      Session::put('elocal_purchase_serial_cart');
      $lot_id = explode("-",$lot_no);
      $result = '<div class="col-md-3">             
          <div class="form-group">
            <label for="elot_no" class="font-weight-bold mb-0">Lot No: </label>          
            <div class="input-group mb-2 mr-sm-2">
              <div class="input-group-prepend">
                <div class="input-group-text px-0 py-1">
                  <select name="investment_type" class="einvestment_type py-1 border-0 my-0" id="einvestment_type" readonly="true" >
                  <option value=" '; 
                    if($lot_id[0] == 'Lot'){
                      $result .= 'solver';
                      $lo = 'Solver';
                    }else{
                      $result .= 'investment';
                      $lo = 'Investment';
                    }
                  $result .= '" >'.$lo.'</option>
                  </select>
                </div>
              </div>
              <input type="text" name="lot_no" id="elot_no" class="form-control px-1" readonly="true" value="'. $lot_no .'"  autocomplete="off" >
              <input type="hidden" name="lot_id" id="lot_id" class="form-control" readonly="true" value="'. $lot_id[1] .'" >
            </div> 
          </div> 
        </div>

        <div class="col-md-3">                  
          <div class="form-group">
            <label for="epurchase_type" class="font-weight-bold mb-0">Purchase Type: </label>
            <select name="purchase_type" id="epurchase_type" class="form-control epurchase_type" >
              <option value="">Select Purchase Type</option>
              <option value="local" ';
              if ($master->purchase_type == 'local') {
                $result .= 'selected="true"';
              }
              $result .= ' >Spare Parts Purchase</option>
              <option value="stationery" ';
              if ($master->purchase_type == 'stationery') {
                $result .= 'selected="true"';
              }
              $result .= ' >Stationery Purchase</option>
            </select>
          </div>                  
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="supplier_type_id" id="esupplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)" >
              <option value="">Select Supplier Type</option>';
              foreach($supplier_types as $key=>$type){
                $result .= '<option value="'. $type->type_id .'" ';
                  if ($type->type_id == $supplier->type_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $type->type_name .' </option>';
              }             
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="supplier_category_id" id="esupplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>';
              foreach($supplier_categories as $key=>$categorys){
                $result .= '<option value="'. $categorys->category_id .'" ';
                  if ($categorys->category_id == $supplier->category_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $categorys->category_name .' </option>';
              } 
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="supplier_id" id="esupplier" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
              <option value="">Select Supplier</option>';
              foreach ($suppliers as $key => $value) {
                $result .= '<option value="'.$value->supplier_id.'" class="text-capitalize" ';
                  if ($value->supplier_id == $master->supplier_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'.strtolower($value->company_name).' ('.strtolower($value->address).')</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="esupplier_invoice" class="font-weight-bold mb-0">Supplier Invoice/PI No: </label>
              <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="esupplier_invoice" onblur="edit_supplier_invoice_check()" value="'.$master->supplier_invoice.'"  placeholder="Enter supplier invoice no" autocomplete="off" >
          </div>
        </div>

        <div class="col-md-3 ">
          <div class="form-group">
            <label for="einvoice_date" class="font-weight-bold mb-0">Supplier Invoice Date: </label>
            <input type="text" name="supplier_invoice_date" id="einvoice_date"   class="date form-control" value="'. date('d-m-Y', strtotime($master->supplier_invoice_date)) .'" placeholder="dd-mm-yyyy" autocomplete="off" >
          </div>
        </div>

        <div class="col-md-3 d-none">
          <div class="form-group">
            <label for="erequisition_type" class="font-weight-bold mb-0">Requisition From: </label>
            <select name="requisition_type" class="form-control" id="erequisition_type" onchange="requisition_typef(value)" >
              <option value="">Select Requisition From</option>
              <option value="mobile_app" '; 
              if ($master->requisition_type == 'mobile_app') {
                $result .= 'selected="true"';
              }
              $result.= '>Requisition From Mobile App</option>
              <option value="web_software" '; 
              if ($master->requisition_type == 'web_software') {
                $result .= 'selected="true"';
              }
              $result.= '>Requisition From Web Software</option>
            </select>
          </div>
        </div>        

        <div class="col-md-3">
          <div class="form-group">
            <label for="estock_in_date" class="font-weight-bold mb-0">Stock In Date: </label>
            <input type="text"  class="date form-control" name="stock_in_date" id="estock_in_date" value="'. date('d-m-Y', strtotime($master->in_stock_date)) .'" placeholder="dd-mm-yyyy" >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="einvoice" class="font-weight-bold mb-0">Invoice Picture: </label>
            <input type="file"  class="einvoice form-control" id="einvoice" name="invoice"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="epurchase_by" class="font-weight-bold mb-0">Purchase By: </label>
            <select name="purchase_by" id="epurchase_by" class="form-control epurchase_by">
              <option value="">Select Employee</option>';
              foreach($employees as $key=>$employee){
                $result .= '<option value="'. $employee->emp_id .'" '; 
                  if ($employee->emp_id == $master->purchase_by) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $employee->first_name .' '. $employee->last_name .'</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="epayment_type" class="font-weight-bold mb-0">Payment Type: </label>
            <select name="payment_type" class="form-control" id="epayment_type" onchange="payment_typef(value)" >
              <option value="">Select Payment Type</option>
              <option value="cash" '; 
              if ($master->payment_type == 'cash') {
                $result .= 'selected="true"';
              }
              $result.= '>Cash Payment</option>
              <option value="credit" '; 
              if ($master->payment_type == 'credit') {
                $result .= 'selected="true"';
              }
              $result.= '>Credit Payment</option>
            </select>
          </div>
        </div>

        <div class="col-md-3 erequisition-area ';
          if ($master->req_no == '') {
            $result .= 'd-none';
            $requisitionAmount = 0;
            $requisitionPaidAmount = 0;
            $requisitionPurchaseAmount = 0;
            $isApproved = false;
          }else{
            $purRequ = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->first();
            $purchase_amount = Purchase_master::where('company_id',$company_id)->where('lot_no','!=',$lot_no)->where('req_no',$master->req_no)->sum('paid_amount');
            $requisitionPurchaseAmount = $purchase_amount;
            $requisitionPaidAmount = $purRequ->paid_amount;
            if($purRequ->over_payment_approve){
              $isApproved = true;
              $requisitionAmount = $purRequ->net_amount - $master->over_payment;              
            }else{
              $isApproved = false;
              $requisitionAmount = $purRequ->net_amount;
            }
          }
          $result .= ' " ><div class="form-group">
            <label for="erequisition_no" class="font-weight-bold mb-0">Requisition No: </label>
            <select name="requisition_no" class="form-control" id="erequisition_no" onchange="requisition(value)" >
              <option value="">Select Requisition</option>';
              $requisitions = Archive_cash_requisition_detail_view::where('company_id', $company_id)->where('status',0)->whereIn('purpose_type_id',$purpose_ids)->groupBy('req_id')->latest()->get();
              $result .= '<option value="'.$master->req_no.'" selected="true" >'.$master->req_no.'</option>';
              foreach ($requisitions as $key => $value) {
                $result .= '<option value="'.$value->req_id.'">'.$value->req_id.'</option>';
              } 
            $result .= '</select>
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionAmount" class="mb-0">Requisition Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionAmount" readonly value="'.$requisitionAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionPaidAmount" class="mb-0">Paid Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionPaidAmount" readonly value="'.$requisitionPaidAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionPurchaseAmount" class="mb-0">Previous Purchase Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionPurchaseAmount" readonly value="'.$requisitionPurchaseAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="eextraPayment" class="mb-0">Extra Payment Amount:</label> 
            <input type="number" name="extra_payment" class="form-control text-right" id="eextraPayment" value="'.$master->over_payment.'" '.($isApproved == true? 'readonly':'').' >
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="ereturnAmount" class="mb-0">Return Amount:</label> 
            <input type="text" name="return_amount" class="form-control text-right" id="ereturnAmount" value="'.$master->return_payment.'" '.($isApproved == true? 'readonly':'').'>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label for="enote" class="font-weight-bold mb-0">Note: </label>
            <input type="text"  class="enote form-control" id="enote" name="note" value="'.$master->note.'"  placeholder="Purchase note.." >
          </div>
        </div>
        
        <div class="col-md-12">
          <table class="table table-striped table-hover">
            <thead class="content-bg-header text-center font-weight-bold">
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Brand</th>
              <th class="align-middle" style="width: 90px;">Qty</th>
              <th class="align-middle" style="width: 100px;">Unit Price</th>                 
              <th class="align-middle" style="width: 110px;" >Total Price</th>
              <th class="align-middle" style="width: 115px;" >Action</th>
            </thead>
            <thead id="edit_cart_result">';   
              foreach($details as $key=> $data){     
                $id = "'$data->product_id'";               
                $result .= '<tr class="edit_row'. $data->product_id .'"  >
                  <td>
                    <input type="hidden" value="'. $data->product_id .'" class="cart_product" name="product_id[]">';
                    if ($data->product->category_name == 'Inverter'){
                      $result .= $data->product->category_name .'<br>                          
                      Capacity: '. $data->product->sub_cat_name .'<br>';                         
                    }else{
                      $result .= $data->product->sub_cat_name .'<br>';
                    }

                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '. $data->product->product_name ;                    
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '. $data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $data->product->product_name;
                    }elseif($data->product->sub_cat_name != $data->product->product_name){
                      $result .= $data->product->product_name;
                    }                      
                  $result .= '</td>
                  <td>
                    <input type="hidden" value="'. $data->product->brand_id .'" name="brand_id[]" >
                    <input type="hidden" value="'. $data->product->brand_name .'" name="brand_name[]" >
                    '. $data->product->brand_name .'
                  </td>
                  <td class="px-1" > 
                    <input type="text" value="'. $data->qty .'" class="form-control text-right px-1"  name="qty[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <input type="text" value="'. $data->purchase_price .'" class="form-control text-right px-1" name="buy_price[]" readonly="true" >
                  </td>                      

                  <td class="px-1" > 
                    <input type="text" value="'. $data->line_total .'" class="form-control text-right px-1 purchase_amount" name="line_total[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2">';
                          $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->get();
                          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->first();
                            foreach($product_serial as $skey=> $serial){
                              $result .= '<input type="text" value="'. $serial->product_sl .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">
                              <input type="hidden" value="'. $serial->product_id .'" class="form-control" name="product_sl_id[]">                              
                              <input type="hidden" value="'. $serial->qty .'" name="qty_sl[]">
                              <input type="hidden" value="'. $serial->serial_type .'" name="serial_type[]">';
                            }                            
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'. $location->warehouse->warehouse_name .'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'. $location->house_no .'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'. $location->room_no .'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'. $location->rack_no .'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>';

              }
            $result .= '</thead>
            <tr class="font-weight-bold" >
              <td colspan="4" class="text-right pr-1 for" >Total Amount:</td>
              <td>
                <input type="text" class="form-control etotal_amount text-right px-1" name="total_amount" value="'. $master->net_amount .'" id="etotal_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
              </td>
              <td colspan="2" ></td>
            </tr>

            <tr class="font-weight-bold" >
              <td colspan="4" class="text-right pr-1 for" >Paid Amount:</td>
              <td>
                <input type="text" name="paid_amount" id="epaid_amount"  placeholder="paid amount" onClick="this.select();" class="form-control epaid_amount text-right px-1" value="'.$master->paid_amount.'" onkeyup="paid_amountef(value)" autocomplete="off" >
              </td>
              <td colspan="2" ></td>
            </tr>

            <tr class="font-weight-bold" >
              <td colspan="4" class="text-right pr-1 for" >Due Amount:</td>
              <td>
                <input type="text" name="due_amount" id="edue_amount"  placeholder="due amount" value="'.$master->due_amount.'" class="edue_amount form-control text-right px-1" readonly="true" >
              </td>
              <td colspan="2" ></td>
            </tr>
          </table>              
        </div>

        <div class="col-md-12 text-right ">
          <div class="bg-secondary p-2 px-2 d-block" >';
            $result .= '<a href="/product/cart_reset"  class="btn btn-red save_cancel mr-2">Cancel</a>';
            if ($request->form_type == 'edit') {
              if ($master->edit_status == 'open'  && $isApproved == false) {
                $result .= '<button type="submit" class="btn btn-blue pr_update_btn">Purchase Update</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_update_btn" disabled="true">Purchase Update</span>';
              }              
            }else{
              if ($master->edit_status == 'open' && $isApproved == false) {
                $result .= '<button type="button" class="btn btn-blue pr_delete_btn" onclick="purchaseDeletef()"  >Purchase Delete</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_delete_btn" disabled="true">Purchase Delete</span>';
              }              
            } 
          $result .= '</div>
        </div>';

      if ($request->form_type == 'edit') {
        $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('supplier_id', $master->supplier_id)->get();
        foreach ($product_serial as $key => $data) {
          $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
          $product_sl = $data->product_sl;
          $cid =$data->product_id.''.$product_sl;                
          if (isset($elocal_purchase_serial_cart[$cid])) {
            $elocal_purchase_serial_cart[$product_sl]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'serial_type'=>$data->serial_type,
              'qty_sl'=>$data->qty,
            ];                    
            Session::put('elocal_purchase_serial_cart', $elocal_purchase_serial_cart);
          }else{
            $elocal_purchase_serial_cart[$cid]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'serial_type'=>$data->serial_type,
              'qty_sl'=>$data->qty,
            ];
            Session::push('elocal_purchase_serial_cart',$elocal_purchase_serial_cart[$cid]);
            Session::put('elocal_purchase_serial_cart', $elocal_purchase_serial_cart);
          }
        }

        foreach ($details as $key => $pro) {
          if ($key == 0) {
            $purchase_master = Session::get('elocal_purchase_master_cart');
            $purchase_master[$master->lot_no] = [
              'purchase_type' => $master->purchase_type,
              'type_id' => $supplier->type_id,
              'category_id' => $supplier->category_id,
              'supplier_id' => $master->supplier_id,
              'requisition_type' => $master->requisition_type,
              'payment_type' => $master->payment_type,
              'lot_no' => $master->lot_no,
              'in_stock_date' => date('d-m-Y', strtotime($master->in_stock_date)),
              'req_no' => $master->req_no,
              'supplier_invoice_date' => date('d-m-Y', strtotime($master->supplier_invoice_date)),
              'supplier_invoice'=>$master->supplier_invoice,
              'net_amount'=>$master->net_amount,
              'paid_amount'=>$master->paid_amount,
              'over_payment'=>$master->over_payment,
              'return_amount'=>$master->return_amount,
              'due_amount'=>$master->due_amount,              
              'purchase_by'=>$master->purchase_by,              
              'note'=>$master->note,              
              'edit_status'=>$master->edit_status, 
            ];             
            Session::push('elocal_purchase_master_cart', $purchase_master[$master->lot_no]);
            Session::put('elocal_purchase_master_cart', $purchase_master);
          }                              
          $cart = Session::get('elocal_purchase_cart');
          $product_id = $pro->product_id;  
          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$pro->product_id)->first();
          if (!isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$pro->product->brand_id,
              'line_total'=>$pro->line_total,
              'brand_name'=>$pro->product->brand_name,
              'product_name'=>$pro->product->product_name,
              'product_unit'=>$pro->product->product_unit,
              'sub_cat_name'=>$pro->product->sub_cat_name,
              'category_name'=>$pro->product->category_name,
              'name_type'=>$pro->product->name_type,
              'qty'=>$pro->qty,
              'buy_price'=>$pro->purchase_price,                          
              'house_name'=>$location->warehouse->warehouse_name,
              'house_no'=>$location->house_no,
              'room_no'=>$location->room_no,
              'rack_no'=>$location->rack_no,
            ];
            Session::push('elocal_purchase_cart', $cart[$product_id]);
            Session::put('elocal_purchase_cart', $cart); 
          }
        }
      }
      return $result;
    }



        // local purchase update function
    public function local_update(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
        $edit_id = Purchase_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
          $edit_id = 100;
        }
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['edit_id'] = $edit_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['payment_type'] = $master->payment_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;     
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_edit_master::insert($store_em);

        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['edit_id'] = $edit_id;
          $data_ed['product_id'] = $value->product_id;
          $data_ed['supplier_id'] = $value->supplier_id;       
          $data_ed['line_total'] = $value->line_total;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['qty'] = $value->qty;
          $data_ed['countdown_qty'] = $value->countdown_qty;
          $data_ed['purchase_price'] = $value->purchase_price;
          $data_ed['status'] = $value->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_edit_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $value->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->update($data_es);
        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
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
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_edit_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $value) {
          $data_er = array();            
          $data_er['product_id'] = $value->product_id;
          $data_er['edit_id'] = $edit_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $value->supplier_id;
          $data_er['qty'] = $value->qty;
          $data_er['serial_type'] = $value->serial_type;
          $data_er['product_sl'] = $value->product_sl;
          $data_er['supplier_invoice'] = $value->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_edit_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->where('product_sl', $value->product_sl)->delete();
        }

          ///data update section start
        $update_m = array();
        $update_m['supplier_id'] = $input['supplier_id'];
        $update_m['lot_no'] = $lot_no;
        $update_m['supplier_invoice'] = $input['supplier_invoice'];
        $update_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
        $update_m['req_no'] = $input['requisition_no'];
        $update_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");     
        $update_m['net_amount'] = $input['total_amount'];
        $update_m['paid_amount'] = $input['paid_amount'];
        $update_m['due_amount'] = $input['due_amount']; 
        $update_m['over_payment'] = $input['extra_payment']; 
        $update_m['return_amount'] = $input['return_amount']; 
        $update_m['user_id'] = $user_id;
        $update_m['status'] = 1;
        $update_m['purchase_type'] = $input['purchase_type'];
        $update_m['requisition_type'] = $input['requisition_type'];
        $update_m['payment_type'] = $input['payment_type'];
        $update_m['purchase_by'] = $input['purchase_by'];
        $update_m['note'] = $input['note'];
        $update_m['edit_status'] = 'open';
        $update_m['checked'] = 0;
        $update_m['checked_user'] = Null;
        if (isset($input['invoice'])) {
          $image = $request->file('invoice');
          $file_name = $lot_no.'-'.random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $file_name.'.'.$ext;
          $upload_path = "images/purchase_invoice/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            $update_m['invoice'] = $image_url;
          }
        }      
        $update_m['updated_at'] = Carbon::now();      
        $result_m = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->update($update_m);             
         
        foreach ($input['product_id'] as $key => $value) {
         /// data insert in purchase details table
          $purchase_price = $input['buy_price'][$key];
          $other_cost = ((2 * $purchase_price)/100);
          $actual_purchase_price = $purchase_price + $other_cost;
          $update_d = array();
          $update_d['company_id'] = $company_id;
          $update_d['product_id'] = $input['product_id'][$key];
          $update_d['supplier_id'] = $input['supplier_id'];
          $update_d['purchase_price'] = $purchase_price;
          $update_d['actual_price'] = number_format((float)$actual_purchase_price, 2, '.', '');
          $update_d['other_cost'] = number_format((float)$other_cost, 2, '.', '');
          $update_d['line_total'] = $input['line_total'][$key];              
          $update_d['lot_no'] = $lot_no;
          $update_d['qty'] = $input['qty'][$key];
          $update_d['countdown_qty'] = $input['qty'][$key];           
          $update_d['status'] = 1;
          $update_d['created_at'] = Carbon::now();
          $result_d = Purchase_detail::insert($update_d);

         /// data insert in product stock table
          $update_s = array();
          $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
          if ($check) {
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = ($input['qty'][$key] + $check->qty);
            $update_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $update_s['qty']);
            $update_s['status'] = 1;
            $update_s['updated_at'] = Carbon::now();
            $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($update_s); 
          }else{
            $update_s['company_id'] = $company_id;
            $update_s['product_id'] = $input['product_id'][$key];
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = $input['qty'][$key];
            $update_s['purchase_price'] = $purchase_price;                           
            $update_s['status'] = 1;
            $update_s['created_at'] = Carbon::now();
            $result_s = Product_stock::insert($update_s);
          }


          /// data insert in location table
          $update_l = array();
          $update_l['company_id'] = $company_id;
          $update_l['lot_no'] = $lot_no;
          $update_l['house_no'] = $input['house_no'][$key];
          $update_l['supplier_invoice'] = $input['supplier_invoice'];
          $update_l['supplier_id'] = $input['supplier_id'];
          $update_l['room_no'] = $input['room_no'][$key];
          $update_l['rack_no'] = $input['rack_no'][$key];
          $update_l['product_id'] = $input['product_id'][$key];
          $update_l['user_id'] = $user_id;
          $update_l['qty'] = $input['qty'][$key];
          $update_l['status'] = 1;
          $update_l['created_at'] = Carbon::now();
          $result_l = Location_detail::insert($update_l);            
        }

         
        /// data inset in product serail table
        foreach ($input['product_sl'] as $key => $value) {
          $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first();
          if (!$check) {          
            $update_sr = array();            
            $update_sr['product_id'] = $input['product_sl_id'][$key];
            $update_sr['lot_no'] = $lot_no;
            $update_sr['company_id'] = $company_id;
            $update_sr['supplier_id'] = $input['supplier_id'];
            $update_sr['qty'] = $input['qty_sl'][$key];
            $update_sr['serial_type'] = $input['serial_type'][$key];
            $update_sr['product_sl'] = $input['product_sl'][$key];
            $update_sr['supplier_invoice'] = $input['supplier_invoice'];
            $update_sr['created_at'] = Carbon::now();
            $result_sr = Product_serial::insert($update_sr);  
          }
        }
        if($master->req_no && ($master->return_amount || $master->over_payment)){
          $purRequ = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->first();  
          if($master->req_no == $input['requisition_no'] && $purRequ->over_payment_approve == NULL){
            $updater['return_amount'] = $input['return_amount'];
            $updater['over_payment'] = $input['extra_payment'];
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
          }else if($master->req_no != $input['requisition_no'] && $purRequ->over_payment_approve == NULL){ 
            $updater['return_amount'] = $input['return_amount'];
            $updater['over_payment'] = $input['extra_payment'];
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
          }
        }else if(isset($input['requisition_no']) && ($input['return_amount']>0 || $input['extra_payment']>0)){
          $updater['return_amount'] = $input['return_amount'];
          $updater['over_payment'] = $input['extra_payment'];
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
        }
        $elocal_purchase_serial_cart = Session::get('elocal_purchase_serial_cart');
        $elocal_purchase_cart = Session::get('elocal_purchase_cart');
        $elocal_purchase_master_cart = Session::get('elocal_purchase_master_cart');
        unset($elocal_purchase_serial_cart);
        unset($elocal_purchase_cart);
        unset($elocal_purchase_master_cart);
        Session::put('elocal_purchase_serial_cart');
        Session::put('elocal_purchase_cart');
        Session::put('elocal_purchase_master_cart');
        Toastr::success('Purchase updated successfully.','Success');
        return redirect()->route('report.invoice_report');
      }else{
        Toastr::success('Purchase updated fail. Purchase already authorized.','Fail');
        return redirect()->route('report.invoice_report');
      }
    }

      // local purchase update function
    public function local_delete(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['payment_type'] = $master->payment_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;     
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['checked'] = $master->checked;
        $store_em['checked_user'] = $master->checked_user;
        $store_em['delete_user'] =$user_id;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_delete_master::insert($store_em);
        
        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['product_id'] = $value->product_id;
          $data_ed['supplier_id'] = $value->supplier_id;       
          $data_ed['line_total'] = $value->line_total;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['qty'] = $value->qty;
          $data_ed['countdown_qty'] = $value->countdown_qty;
          $data_ed['purchase_price'] = $value->purchase_price;
          $data_ed['status'] = $value->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_delete_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $value->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->update($data_es);
        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($locatione as $key => $value) {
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
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_delete_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $value) {
          $data_er = array();            
          $data_er['product_id'] = $value->product_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $value->supplier_id;
          $data_er['qty'] = $value->qty;
          $data_er['serial_type'] = $value->serial_type;
          $data_er['product_sl'] = $value->product_sl;
          $data_er['supplier_invoice'] = $value->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_delete_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->where('product_sl', $value->product_sl)->delete();
        }
        if($master->req_no && ($master->return_amount || $master->over_payment)){          
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
        }
        Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->delete();

        Toastr::success('Purchase deleted successfully.','Success');
        return redirect()->route('report.invoice_report');
      }else{
        Toastr::success('Purchase deleted fail. Purchase already authorized.','Fail');
        return redirect()->route('report.invoice_report');
      }
    }





  // foreign purchase function start
  
    //foreign purchase function
    public function foreign_purchase()
    {      
      $company_id = Auth::user()->company_id;
      $data['product_types'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      $data['supplier_types'] = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $count = date('Y-m');
      $invoice = Purchase_master::where('count', $count)->count();
      $invoice_d = Purchase_delete_master::where('count', $count)->count();
      $data['employees'] = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $data['countries'] = Country::whereNotNull('currency')->whereNotNull('currency_symbol')->groupBy('currency')->orderBy('currency')->select('id','currency','currency_symbol')->get();
      $total = ($invoice + $invoice_d + 1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['lot_no'] = date('Ymd').'0'.$total;            
      }else{
        $data['lot_no'] = date('Ymd').''.$total;
      }
      $data['company_id'] = $company_id;
      return view('new_stock.foreign_purchase', $data);
    }


    // product search function
    public function foreign_product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $stock_in_type = $request->stock_in_type;
      $products = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
      $warehouse = Warehouse::where('company_id', $company_id)->where('company_id', $company_id)->get();
      $result = '';       
      if (count($products) > 0) {
        foreach ($products as $key => $product) {  
          $id = "'$product->product_id'";             
          $result .= '<tr id="hide_row'.$product->product_id.' ">   
            <td class="text-left px-1 py-1" >
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
              <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 

              <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">
              <input type="hidden" class="product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" >';
              if (strtolower($product->category_name) == 'inverter') {
                $result .= $product->category_name.'<br>
                  Capacity: '.$product->sub_cat_name.'<br>';                         
              }elseif(strtolower($product->sub_cat_name) != strtolower($product->product_name)){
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
            <td class="px-1 align-middle" >'.$product->brand_name.'</td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="0" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 buy_price_bdt buy_price_bdt'.$product->product_id.'" readonly="true" value="0" name="buy_price_bdt[]" > 
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 unit_freight_cost unit_freight_cost'.$product->product_id.'" value="0" name="unit_freight_cost[]" onClick="this.select();" onkeyup="unit_freight_costf('.$id.')" > 
            </td>
            
            <td class="px-1 align-middle">
                <input type="text" name="line_total[]" value="0" class="form-control text-right px-1 line_total'.$product->product_id.'" readonly="true">
            </td>

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue loc_btn'.$product->product_id.'" onclick="locationf('.$id.')" >Location </button>
              
              <div class="modal fade text-dark" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="loacationModaltit'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >                   
              
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="loacationModaltit'.$product->product_id.'">Product Location</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" id="locationarea'.$product->product_id.'">                            
                      <div class="row text-left" >
                          <div class="col-md-3 count">
                            <div class="form-group">
                                <label for="" class="font-weight-bold mb-0 " >Warehouse:</label>
                                <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof('.$id.')"  >
                                  <option value="">Select Warhouse</option>';
                                  foreach($warehouse as $data){
                                    $result .= '<option value="'.$data->house_no.'">'.$data->warehouse_name.'</option>';
                                  }

                                $result .= '</select>';
                                foreach($warehouse as $data){
                                      $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                  }
                            $result .= '</div>
                          </div>


                          <div class="col-md-3 d-none  room_result'.$product->product_id .' ">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold  mb-0 " >Room:</label>
                                      <select name="room_no[]" onchange="room_nof('.$id.')"  class="form-control room_no'.$product->product_id.'"  >
                                           <option value="">Select Room</option>
                                      </select>
                                  </div>
                              </div>
                          </div>


                          <div class="col-md-3 d-none rack_result'.$product->product_id.'">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold  mb-0 " >Rack:</label>
                                      <select name="rack_no[]" class="form-control rack_no'.$product->product_id.'" >
                                        <option value="">Select Rack</option>
                                      </select>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-blue" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                    </div>
                  </div>
                </div>                    
              </div>                    
            </td> 

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </button>

              <!-- product serial modal -->
              <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalTitele'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >
                  <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="serialModalTitele'.$product->product_id.'">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="col-4  offset-6">
                          <div class="form-group row">
                              <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                              <div class="col-sm-3">
                                <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product->product_id.'" >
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
          </tr>';
        }
      }else{
        $result .= '<tr><td colspan="8">Product Not Found!!!</td></tr>';
      }
      return $result;
    }


    // product add cart
    public function product_add_foreign_cart(Request $request)
    {
      $data = $request->all();
      $edit = $data['form_type'];
      $company_id = Auth::user()->company_id;
      $result = '';
      if($edit == 'edit') {
        foreach ($data['product_sl'] as $key => $value) {
          $cart = Session::get('eforeign_purchase_cart');
          $product_id = $data['product_sl_id'][$key];
          if (!isset($cart[$product_id])){
            $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($eforeign_purchase_serial_cart[$cid])) {
              $eforeign_purchase_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];              
              Session::push('eforeign_purchase_serial_cart',$eforeign_purchase_serial_cart[$cid]);
              Session::put('eforeign_purchase_serial_cart', $eforeign_purchase_serial_cart);
            }else{
              $eforeign_purchase_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('eforeign_purchase_serial_cart',$eforeign_purchase_serial_cart[$cid]);
              Session::put('eforeign_purchase_serial_cart', $eforeign_purchase_serial_cart);
            }
          }
        }

        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                  
            $qty = $data['qty'][$key];          
            $cart = Session::get('eforeign_purchase_cart');
            $product_id = $data['product_id'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'line_total'=>$data['line_total'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'product_unit'=>$data['product_unit'][$key],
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
                'buy_price_bdt' => $data['buy_price_bdt'][$key],
                'unit_freight_cost' => $data['unit_freight_cost'][$key],
              ];
              Session::push('eforeign_purchase_cart', $cart[$product_id]);
              Session::put('eforeign_purchase_cart', $cart);
              $id = "'$product_id'";
              $serial_cart = Session::get('eforeign_purchase_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td>
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';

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
                <td >
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control text-right px-1" readonly="true" >   
                </td>
                <td class="px-1">
                  <input type="text" value="'. $data['buy_price'][$key] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true" >
                </td>

                <td class="px-1">
                  <input type="text" class="form-control text-right px-1" readonly="true" value="'. $data['buy_price_bdt'][$key] .'" name="buy_price_bdt[]" > 
                </td>
                <td class="px-1">
                  <input type="text" class="form-control text-right px-1" readonly="true" value="'. $data['unit_freight_cost'][$key] .'" name="unit_freight_cost[]" > 
                </td>

                <td class="px-1">
                  <input type="text" value="'. $data['line_total'][$key] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"  > 
                </td>                

                <td class="px-1">
                  <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seiaidterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="seiaidterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($serial_cart as $skey=> $product){                              
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true"  > 
                              </div>
                            </div>
                          </div>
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
          /// cart for product searial
        foreach ($data['product_sl'] as $key => $value) {
          $foreign_purchase_serial_cart = Session::get('foreign_purchase_serial_cart');
          $product_id = $data['product_sl_id'][$key];
          $cid = $product_id.''.$value;
          if (!isset($foreign_purchase_serial_cart[$cid])){
            $foreign_purchase_serial_cart[$cid]=[                        
              'product_id'=>$product_id,
              'product_sl'=>$value,
              'serial_type'=>$data['serial_type'][$key],
              'qty_sl'=>$data['qty_sl'][$key],
            ];
            Session::push('foreign_purchase_serial_cart',$foreign_purchase_serial_cart[$cid]);
            Session::put('foreign_purchase_serial_cart', $foreign_purchase_serial_cart);
          }
        }


        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                
            $qty = $data['qty'][$key];          
            $cart = Session::get('foreign_purchase_cart');
            $product_id = $data['product_id'][$key];
            //$cart_id = $product_id.''.$data['product_sl'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'line_total'=>$data['line_total'][$key],
                'product_unit'=>$data['product_unit'][$key],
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
                'buy_price_bdt' => $data['buy_price_bdt'][$key],
                'unit_freight_cost' => $data['unit_freight_cost'][$key],                 
              ];
              Session::push('foreign_purchase_cart', $cart[$product_id]);
              Session::put('foreign_purchase_cart', $cart);
              $id = "'$product_id'";
              $foreign_purchase_serial_cart = Session::get('foreign_purchase_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td onclick="edit_productf('.$id.')" >
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';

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
                    if ($data['sub_cat_name'][$key] !=$data['product_name'][$key] ) {
                      $result .=  $data['product_name'][$key];
                    }                      
                  } 

                $result .= '</td>
                <td>
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control text-right px-1" readonly="true" > 
                </td>
                <td class="px-1">
                  <input type="text" value="'. $data['buy_price'][$key] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true" >
                </td>
                <td class="px-1">
                  <input type="text" class="form-control text-right px-1" readonly="true" value="'. $data['buy_price_bdt'][$key] .'" name="buy_price_bdt[]" > 
                </td>
                <td class="px-1">
                  <input type="text" class="form-control text-right px-1" readonly="true" value="'. $data['unit_freight_cost'][$key] .'" name="unit_freight_cost[]" > 
                </td>

                <td class="px-1">
                  <input type="text" value="'. $data['line_total'][$key] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true" > 
                </td>

                <td class="px-1">
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="serialCenterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialCenterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($foreign_purchase_serial_cart as $skey=> $product){
                        
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true"  >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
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
      return $result;
    }


    // product cart edit function
    public function foreign_cart_edit(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $cart_id = $request->cart_id;
      $edit = $request->form_type;        
      $result = '';  
      if ($edit == 'edit') {          
          $cart = Session::get('eforeign_purchase_cart');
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
          $serial_cart = Session::get('eforeign_purchase_serial_cart');         
          $product_id = $product['product_id'];
          $id = "'$product_id'";
          $result .= '<tr id="hide_row'.$product['product_id'].' ">
            <td class="text-left px-1 py-1" >
              <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
              <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
              <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                  Capacity: '.$product['sub_cat_name'].'<br>';                          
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
            <td class="px-1 align-middle">
              <span>'.$product['brand_name'].'</span>                       
            </td>

            <td class="px-1 align-middle"> 
              <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 buy_price_bdt buy_price_bdt'.$product['product_id'].'" readonly="true" value="'. $product['buy_price_bdt'].'" name="buy_price_bdt" > 
            </td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 unit_freight_cost unit_freight_cost'.$product['product_id'].'"  value="'. $product['unit_freight_cost'].'" onClick="this.select();" name="unit_freight_cost" onkeyup="unit_freight_costf('.$id.')" > 
            </td>

            <td class="px-1 align-middle">
              <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control  text-right px-1 line_total'.$product['product_id'].'" readonly="true">
            </td>

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>              

              <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaktoinModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="locaktoinModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" id="locationarea'.$product['product_id'].'">
                      
                      <div class="row text-left" >
                        <div class="col-md-3 count">
                            <div class="form-group">
                              <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                              <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                                <option value="">Select Warhouse</option>';
                                foreach($warehouse as $data){
                                  $result .= '<option value="'.$data->house_no.'"';

                                    if ($product['house_no'] == $data->house_no) {
                                        $result .= 'selected';
                                    }

                                  $result .= '>'.$data->warehouse_name.'</option>';
                                }

                              $result .= '</select>';
                              foreach($warehouse as $data){
                                    $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                }
                          $result .= '</div>
                        </div>


                          <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Room</label>
                                      <select name="room_no" onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                          '.$r_option.'
                                      </select>
                                  </div>
                              </div>
                          </div>


                          <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Rack</label>
                                      <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                        '.$ra_option.'
                                        </select>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Cloe</button>
                    </div>
                  </div>
                </div>                    
              </div>
            </td> 

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

                  <!-- product serial modal -->
              <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="col-4  offset-6">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                    </div>
                    <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                      >';
                      
                      foreach($serial_cart as $skey=> $serial){
                                
                        if($serial['product_id'] == $product['product_id']){
                      
                          $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                          <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }

                    $result .= '</div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>';
      }else{
        $cart = Session::get('foreign_purchase_cart');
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
        $product_id = $product['product_id'];
        $id = "'$product_id'";
        $serial_cart = Session::get('foreign_purchase_serial_cart'); 
        $result .= '<tr id="hide_row'.$product['product_id'].' ">                  
          <td class="text-left px-1 py-1" >
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
            <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                  Capacity: '.$product['sub_cat_name'].'<br>';                          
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
          $result .= ' </td>
          <td class="px-1 align-middle"> 
            <span>'.$product['brand_name'].'</span>                       
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control  text-right px-1 buy_price buy_price'.$product['product_id'].'" name="buy_price" value="'.$product['buy_price'].'" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control text-right px-1 buy_price_bdt buy_price_bdt'.$product['product_id'].'" readonly="true" value="'. $product['buy_price_bdt'].'" name="buy_price_bdt" > 
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control text-right px-1 unit_freight_cost unit_freight_cost'.$product['product_id'].'"  value="'. $product['unit_freight_cost'].'" onClick="this.select();" name="unit_freight_cost" onkeyup="unit_freight_costf('.$id.')" > 
          </td>

          <td class="px-1 align-middle">
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control  text-right px-1 line_total'.$product['product_id'].'" readonly="true">
          </td>

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>

            <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaionModalCenterTitle'.$product['product_id'].'" aria-hidden="true">                  
            
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaionModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body" id="locationarea'.$product['product_id'].'">                    
                    <div class="row text-left" >
                      <div class="col-md-3 count">
                          <div class="form-group">
                            <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                            <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                              <option value="">Select Warhouse</option>';
                              foreach($warehouse as $data){
                                $result .= '<option value="'.$data->house_no.'"';

                                  if ($product['house_no'] == $data->house_no) {
                                      $result .= 'selected';
                                  }

                                $result .= '>'.$data->warehouse_name.'</option>';
                              }

                            $result .= '</select>';
                            foreach($warehouse as $data){
                                  $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                              }
                        $result .= '</div>
                      </div>


                        <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Room</label>
                                    <select name="room_no"  onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                        '.$r_option.'
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Rack</label>
                                    <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                      '.$ra_option.'
                                      </select>
                                </div>
                            </div>
                        </div> 
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                  </div>
                </div>
              </div>
            
            </div>                    
          </td> 

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

              <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="col-4  offset-6">
                    <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                  </div>
                  <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                    >';                        
                    foreach($serial_cart as $skey=> $serial){                                  
                      if($serial['product_id'] == $product['product_id']){                        
                        $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                        <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                        
                        <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                        <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                        
                      }
                    }

                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
          </td> 
        </tr>';
      }

      return $result;
    }


    // foreign cart update function
    public function foreign_cart_update(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id; 
      $form_type = $data['form_type'];
      $result = '';
      if ($form_type == 'edit') {
        $cart = Session::get('eforeign_purchase_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }

          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'line_total'=>$data['line_total'],
              'brand_name'=>$data['brand_name'],
              'product_unit'=>$data['product_unit'],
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
              'buy_price_bdt' => $data['buy_price_bdt'],
              'unit_freight_cost' => $data['unit_freight_cost'],
            ];
            
            Session::put('eforeign_purchase_cart', $cart);
                
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'line_total'=>$data['line_total'],
              'brand_name'=>$data['brand_name'],
              'product_unit'=>$data['product_unit'],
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
              'buy_price_bdt' => $data['buy_price_bdt'],
              'unit_freight_cost' => $data['unit_freight_cost'],
            ];

            Session::push('eforeign_purchase_cart', $cart[$product_id]);
            Session::put('eforeign_purchase_cart', $cart);
          }

          $serial_cart = Session::get('eforeign_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('eforeign_purchase_serial_cart', $serial_cart);
            } 
          }

        

          /// cart for product searial

          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('eforeign_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('eforeign_purchase_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('eforeign_purchase_serial_cart',$serial_cart[$cid]);
              Session::put('eforeign_purchase_serial_cart', $serial_cart);
            }
          }

        
          $serial_cart = Session::get('eforeign_purchase_serial_cart');
          $productc = $cart[$product_id];
          $product_id = $productc['product_id'];
          $id = "'$product_id'";
          $result .= ' <td>
            <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';

            if ( $productc['category_name'] == 'Inverter') {
              $result .=  $productc['category_name'].'<br>
                Capacity: '.$productc['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $productc['sub_cat_name'].'<br>';
            }

            if( $productc['name_type'] == 'Model'){
                  $result .= 'Model: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Size'){
              $result .= 'Size: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $productc['product_name'];
            }else{
              $result .=  $productc['product_name'];
            }
          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
             <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
            '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
             <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control text-right px-1" readonly="true">
          </td>
          <td class="px-1" >
            <input type="text" value="'. $productc['buy_price'] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true">
          </td>

          <td class="px-1 ">
            <input type="text" class="form-control text-right px-1 " readonly="true" value="'. $productc['buy_price_bdt'].'" name="buy_price_bdt[]" > 
          </td>

          <td class="px-1 ">
            <input type="text" class="form-control text-right px-1 "  readonly="true" value="'. $productc['unit_freight_cost'].'" name="unit_freight_cost[]" > 
          </td>

          <td class="px-1" >
            <input type="text" value="'. $productc['line_total'] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"> 
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="locaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                  
                        if($product['product_id'] == $product_id){                        
                          $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row"
                    >
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('eforeign_purchase_cart', $cart);
          $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
          foreach ($eforeign_purchase_serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($eforeign_purchase_serial_cart[$cid]);
              Session::put('eforeign_purchase_serial_cart', $eforeign_purchase_serial_cart);
            } 
          }
          $result .= 0;
        }
      }else{
        $cart = Session::get('foreign_purchase_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] >0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }
          
          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'line_total'=>$data['line_total'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'],
              'buy_price'=>$data['buy_price'], 
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
              'buy_price_bdt' => $data['buy_price_bdt'],
              'unit_freight_cost' => $data['unit_freight_cost'],
            ];                
            Session::put('foreign_purchase_cart', $cart);                  
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'line_total'=>$data['line_total'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'],
              'buy_price'=>$data['buy_price'],
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
              'buy_price_bdt' => $data['buy_price_bdt'],
              'unit_freight_cost' => $data['unit_freight_cost'],
            ];
            Session::push('foreign_purchase_cart', $cart[$product_id]);
            Session::put('foreign_purchase_cart', $cart);
          }

          $serial_cart = Session::get('foreign_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('foreign_purchase_serial_cart', $serial_cart);
            }
          }

     

          /// cart for product searial
          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('foreign_purchase_serial_cart');
            $product_id = $data['product_sl_id'][$key];              
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('foreign_purchase_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                  'product_id'=>$product_id,
                  'product_sl'=>$value,
                  'serial_type'=>$data['serial_type'][$key],
                  'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('foreign_purchase_serial_cart',$serial_cart[$cid]);
              Session::put('foreign_purchase_serial_cart', $serial_cart);
            }
          }

      
          $serial_cart = Session::get('foreign_purchase_serial_cart');
          $productc = $cart[$product_id];
          $id = "'$product_id'";
          $result .= ' <td>
          <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';
          if ( $productc['category_name'] == 'Inverter') {
            $result .=  $productc['category_name'].'<br>
              Capacity: '.$productc['sub_cat_name'].'<br>';                           
          }else{
            $result .=  $productc['sub_cat_name'].'<br>';
          }
         

          if( $productc['name_type'] == 'Model'){
            $result .= 'Model: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Size'){
            $result .= 'Size: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Capacity'){
            $result .= 'Capacity: '. $productc['product_name'];
          }else{
            $result .=  $productc['product_name'];
          }

          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
            <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
           '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
            <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control text-right px-1" readonly="true">   
          </td>
          <td class="px-1" >
            <input type="text" value="'. $productc['buy_price'] .'" name="buy_price[]" class="form-control text-right px-1" readonly="true">             
          </td>

          <td class="px-1 ">
            <input type="text" class="form-control text-right px-1 " readonly="true" value="'. $productc['buy_price_bdt'].'" name="buy_price_bdt[]" > 
          </td>

          <td class="px-1 ">
            <input type="text" class="form-control text-right px-1 "  readonly="true" value="'. $productc['unit_freight_cost'].'" name="unit_freight_cost[]" > 
          </td>

          <td class="px-1" >
            <input type="text" value="'. $productc['line_total'] .'" name="line_total[]" class="form-control text-right px-1 purchase_amount" readonly="true"> 
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seriaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="seriaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                    
                        if($product['product_id'] == $product_id){
                      
                          $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('foreign_purchase_cart', $cart);
          $serial_cart = Session::get('foreign_purchase_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('foreign_purchase_serial_cart', $serial_cart);
            }              
          }
          $result .= 0;
        }
      }

      return $result;
    }



    // foreign store function
    public function foreign_store(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      
      $count = date('Y-m');
      $invoice = Purchase_master::where('count', $count)->count();
      $invoice_d = Purchase_delete_master::where('count', $count)->count();
      $total = ($invoice + $invoice_d + 1);
      $leng = strlen($total);
      if ($input['investment_type'] == 'investment') {
        if ($leng == 1) {
          $lot_no = 'Ipt-'.date('Ymd').'0'.$total;                  
        }else{
          $lot_no = 'Ipt-'.date('Ymd').$total;
        }
      } else {
        if ($leng == 1) {
          $lot_no = 'Lot-'.date('Ymd').'0'.$total;                  
        }else{
          $lot_no = 'Lot-'.date('Ymd').$total;
        }
      } 
        
        ///data insert in purchase master table
      $store_m = array();
      $store_m['company_id'] = $company_id;
      $store_m['supplier_id'] = $input['supplier_id'];
      $store_m['lot_no'] = $lot_no;
      $store_m['supplier_invoice'] = $input['supplier_invoice'];
      $store_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
      $store_m['count'] = date('Y-m');
      $store_m['req_no'] = $input['requisition_no'];
      $store_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");       
      $store_m['net_amount'] = $input['total_amount'];
      $store_m['paid_amount'] = $input['paid_amount'];
      $store_m['due_amount'] = $input['due_amount']; 
      $store_m['over_payment'] = $input['extra_payment']; 
      $store_m['return_amount'] = $input['return_amount']; 
      $store_m['lc_no'] = $input['lc_no'];
      $store_m['fraight_cost'] = $input['freight_cost'];
      $store_m['cf_agent'] = $input['cf_agent'];
      $store_m['currency'] = $input['currency'];
      $store_m['currency_rate_bdt'] = $input['currency_rate'];
      $store_m['cf_invoice_no'] = $input['cf_invoice_no'];
      $store_m['cf_invoice_date'] = date_format(date_create($input['cf_invoice_date']),"Y-m-d");
      $store_m['user_id'] = $user_id;
      $store_m['status'] = 1;
      $store_m['purchase_type'] = $input['purchase_type'];
      $store_m['requisition_type'] = $input['requisition_type'];
      $store_m['payment_type'] = $input['payment_type'];
      $store_m['purchase_by'] = $input['purchase_by'];
      $store_m['note'] = $input['note'];
      $store_m['edit_status'] = 'open';
      if (isset($input['invoice'])) {
        $image = $request->file('invoice');
        $file_name = $lot_no.'-'.random_int(1000,9999);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $file_name.'.'.$ext;
        $upload_path = "images/purchase_invoice/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          $store_m['invoice'] = $image_url;
        }
      }
      if (isset($input['cf_invoice'])) {
        $image = $request->file('cf_invoice');
        $file_name = $lot_no.'-cf-'.random_int(1000,9999);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $file_name.'.'.$ext;
        $upload_path = "images/purchase_invoice/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          $store_m['cf_invoice'] = $image_url;
        }
      }      
      $store_m['created_at'] = Carbon::now();      
      $result_m = Purchase_master::insert($store_m);     
       
      foreach ($input['product_id'] as $key => $value) {

        /// data insert in purchase details table
        $purchase_price = $input['buy_price_bdt'][$key] + $input['unit_freight_cost'][$key];
        $other_cost = ((2 * $purchase_price)/100);
        $actual_purchase_price = $purchase_price + $other_cost;

        $store_d = array();
        $store_d['company_id'] = $company_id;
        $store_d['product_id'] = $input['product_id'][$key];
        $store_d['supplier_id'] = $input['supplier_id'];
        $store_d['purchase_price'] = $purchase_price;
        $store_d['actual_price'] = number_format((float)$actual_purchase_price, 2, '.', '');
        $store_d['other_cost'] = number_format((float)$other_cost, 2, '.', '');
        $store_d['line_total'] = $input['line_total'][$key];              
        $store_d['lot_no'] = $lot_no;
        $store_d['qty'] = $input['qty'][$key];
        $store_d['countdown_qty'] = $input['qty'][$key];           
        $store_d['status'] = 1;
        $store_d['created_at'] = Carbon::now();
        $result_d = Purchase_detail::insert($store_d);

       /// data insert in product stock table
        $store_s = array();
        $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
        if ($check) {
          $store_s['user_id'] = $user_id;
          $store_s['qty'] = ($input['qty'][$key] + $check->qty);
          $store_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $store_s['qty']);
          $store_s['status'] = 1;
          $store_s['updated_at'] = Carbon::now();
          $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($store_s); 
        }else{
          $store_s['company_id'] = $company_id;
          $store_s['product_id'] = $input['product_id'][$key];
          $store_s['user_id'] = $user_id;
          $store_s['qty'] = $input['qty'][$key];
          $store_s['purchase_price'] = $purchase_price;                           
          $store_s['status'] = 1;
          $store_s['created_at'] = Carbon::now();
          $result_s = Product_stock::insert($store_s);
        }


        /// data insert in location table
        $store_l = array();
        $store_l['company_id'] = $company_id;
        $store_l['lot_no'] = $lot_no;
        $store_l['house_no'] = $input['house_no'][$key];
        $store_l['supplier_invoice'] = $input['supplier_invoice'];
        $store_l['supplier_id'] = $input['supplier_id'];
        $store_l['room_no'] = $input['room_no'][$key];
        $store_l['rack_no'] = $input['rack_no'][$key];
        $store_l['product_id'] = $input['product_id'][$key];
        $store_l['user_id'] = $user_id;
        $store_l['qty'] = $input['qty'][$key];
        $store_l['status'] = 1;
        $store_l['created_at'] = Carbon::now();
        $result_l = Location_detail::insert($store_l);    

          // data insert in foreign purchase table
        $store_fpd = array();
        $store_fpd['lot_no'] = $lot_no;
        $store_fpd['supplier_id'] = $input['supplier_id'];
        $store_fpd['company_id'] = $company_id;
        $store_fpd['product_id'] = $input['product_id'][$key];
        $store_fpd['purchase_price'] = $input['buy_price'][$key];
        $store_fpd['freight_cost_bdt'] = $input['unit_freight_cost'][$key];
        $store_fpd['qty'] = $input['qty'][$key];
        $result_fpd = Foreign_purchase_detail::insert($store_fpd);        
      }

       
      /// data inset in product serail table
      foreach ($input['product_sl'] as $key => $value) {
        $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first(); 
        if (!$check) {         
          $store_sr = array();            
          $store_sr['product_id'] = $input['product_sl_id'][$key];
          $store_sr['lot_no'] = $lot_no;
          $store_sr['company_id'] = $company_id;
          $store_sr['supplier_id'] = $input['supplier_id'];
          $store_sr['qty'] = $input['qty_sl'][$key];
          $store_sr['serial_type'] = $input['serial_type'][$key];
          $store_sr['product_sl'] = $input['product_sl'][$key];
          $store_sr['supplier_invoice'] = $input['supplier_invoice'];
          $store_sr['created_at'] = Carbon::now();
          $result_sr = Product_serial::insert($store_sr);  
        }
      }
      if(isset($input['requisition_no']) && ($input['return_amount']>0 || $input['extra_payment']>0)){
        $updater['return_amount'] = $input['return_amount'];
        $updater['over_payment'] = $input['extra_payment'];
        Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
        Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
      }
      $cart = Session::get('foreign_purchase_cart');
      $serial_cart = Session::get('foreign_purchase_serial_cart');
      unset($cart);
      unset($serial_cart);
      Session::put('foreign_purchase_cart');
      Session::put('foreign_purchase_serial_cart');
      Toastr::success('New purchase saved successfully.','Success');
      return redirect()->route('report.invoice_report');
    }
    


    // foreign cart clear
    public function foreign_cart_clear(Request $request)
    {
      $foreign_purchase_cart = Session::get('foreign_purchase_cart');
      $foreign_purchase_serial_cart = Session::get('foreign_purchase_serial_cart');
      $eforeign_purchase_cart = Session::get('eforeign_purchase_cart');
      $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
      $eforeign_purchase_master_cart = Session::get('eforeign_purchase_master_cart');
      unset($foreign_purchase_cart);
      unset($foreign_purchase_serial_cart);
      unset($eforeign_purchase_cart);
      unset($eforeign_purchase_serial_cart);
      unset($eforeign_purchase_master_cart);
      Session::put('foreign_purchase_cart');
      Session::put('foreign_purchase_serial_cart');
      Session::put('eforeign_purchase_cart');
      Session::put('eforeign_purchase_serial_cart');
      Session::put('eforeign_purchase_master_cart');
      return 1;
    }




    // invoice product details function
    public function foreign_invoice_product_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::with('supplier')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->first();
      $details = Purchase_detail::with('product')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->get();            
      $employees = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $supplier = Supplier::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->first();
      $supplier_types = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $supplier_categories = Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $supplier->type_id)->get();
      $suppliers = Supplier::where('company_id', $company_id)->where('category_id', $supplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
      $cfsupplier = Supplier::where('company_id', $company_id)->where('supplier_id', $master->cf_agent)->first();
      $cfsupplier_categories = Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $cfsupplier->type_id)->get();
      $cfsuppliers = Supplier::where('company_id', $company_id)->where('category_id', $cfsupplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
      $countries = Country::whereNotNull('currency')->whereNotNull('currency_symbol')->groupBy('currency')->orderBy('currency')->select('id','currency','currency_symbol')->get();
      $lot_no = $request->lot_no;
      $purpose_ids = array(89,90,92,93,102);
      $eforeign_purchase_master_cart = Session::get('eforeign_purchase_master_cart');
      $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
      $eforeign_purchase_cart = Session::get('eforeign_purchase_cart');
      unset($eforeign_purchase_master_cart);
      unset($eforeign_purchase_cart);
      unset($eforeign_purchase_serial_cart);
      Session::put('eforeign_purchase_master_cart');
      Session::put('eforeign_purchase_cart');
      Session::put('eforeign_purchase_serial_cart');
      $lot_id = explode("-",$lot_no);
      $result = '';
      $result .= '<div class="col-md-3">                  
          <div class="form-group">
            <label for="elot_no" class="font-weight-bold mb-0">Lot No: </label>          
            <div class="input-group mb-2 mr-sm-2">
              <div class="input-group-prepend">
                <div class="input-group-text px-0 py-1">
                  <select name="investment_type" class="einvestment_type py-1 border-0 my-0" id="einvestment_type" readonly="true" >
                    <option value=" '; 
                      if($lot_id[0] == 'Lot'){
                        $result .= 'solver';
                        $lo = 'Solver';
                      }else{
                        $result .= 'investment';
                        $lo = 'Investment';
                      }
                    $result .= '" >'.$lo.'</option>
                  </select>
                </div>
              </div>
              <input type="text" name="lot_no" id="elot_no" class="form-control px-1" readonly="true" value="'. $lot_no .'"  autocomplete="off" >
              <input type="hidden" name="lot_id" id="lot_id" class="form-control" readonly="true" value="'. $lot_id[1] .'" >
            </div> 
          </div>                  
        </div>

        <div class="col-md-3">                  
          <div class="form-group">
            <label for="epurchase_type" class="font-weight-bold mb-0">Purchase Type: </label>
            <select name="purchase_type" id="epurchase_type" class="form-control epurchase_type" >
              <option value="">Select Purchase Type</option>
              <option value="foreign" ';
              if ($master->purchase_type == 'foreign') {
                $result .= 'selected="true"';
              }
              $result .= ' >Spare Parts Purchase</option>
              <option value="stationery" ';
              if ($master->purchase_type == 'stationery') {
                $result .= 'selected="true"';
              }
              $result .= ' >Stationery Purchase</option>
            </select>
          </div>                  
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="supplier_type_id" id="esupplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)" >
              <option value="">Select Supplier Type</option>';
              foreach($supplier_types as $key=>$type){
                $result .= '<option value="'. $type->type_id .'" ';
                  if ($type->type_id == $supplier->type_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $type->type_name .' </option>';
              }             
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="supplier_category_id" id="esupplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>';
              foreach($supplier_categories as $key=>$categorys){
                $result .= '<option value="'. $categorys->category_id .'" ';
                  if ($categorys->category_id == $supplier->category_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $categorys->category_name .' </option>';
              } 
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="esupplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="supplier_id" id="esupplier" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
              <option value="">Select Supplier</option>';
              foreach ($suppliers as $key => $value) {
                $result .= '<option value="'.$value->supplier_id.'" class="text-capitalize" ';
                  if ($value->supplier_id == $master->supplier_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'.strtolower($value->company_name).' ('.strtolower($value->address).')</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="esupplier_invoice" class="font-weight-bold mb-0">Supplier Invoice/PI No: </label>
              <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="esupplier_invoice" onblur="edit_supplier_invoice_check()" value="'.$master->supplier_invoice.'"  placeholder="Enter supplier invoice no" autocomplete="off" >
          </div>
        </div>

        <div class="col-md-3 ">
          <div class="form-group">
            <label for="einvoice_date" class="font-weight-bold mb-0">Supplier Invoice Date: </label>
            <input type="text" name="supplier_invoice_date" id="einvoice_date"   class="date form-control" value="'. date('d-m-Y', strtotime($master->supplier_invoice_date)) .'" placeholder="dd-mm-yyyy" autocomplete="off" >
          </div>
        </div>

        <div class="col-md-3 d-none">
          <div class="form-group">
            <label for="erequisition_type" class="font-weight-bold mb-0">Requisition From: </label>
            <select name="requisition_type" class="form-control" id="erequisition_type" onchange="requisition_typef(value)" >
              <option value="">Select Requisition From</option>
              <option value="mobile_app" '; 
              if ($master->requisition_type == 'mobile_app') {
                $result .= 'selected="true"';
              }
              $result.= '>Requisition From Mobile App</option>
              <option value="web_software" '; 
              if ($master->requisition_type == 'web_software') {
                $result .= 'selected="true"';
              }
              $result.= '>Requisition From Web Software</option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="estock_in_date" class="font-weight-bold mb-0">Stock In Date: </label>
            <input type="text"  class="date form-control" name="stock_in_date" id="estock_in_date" value="'. date('d-m-Y', strtotime($master->in_stock_date)) .'" placeholder="dd-mm-yyyy" >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="einvoice" class="font-weight-bold mb-0">Invoice Picture: </label>
            <input type="file"  class="einvoice form-control" id="einvoice" name="invoice"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="epurchase_by" class="font-weight-bold mb-0">Purchase By: </label>
            <select name="purchase_by" id="epurchase_by" class="form-control epurchase_by">
              <option value="">Select Employee</option>';
              foreach($employees as $key=>$employee){
                $result .= '<option value="'. $employee->emp_id .'" '; 
                  if ($employee->emp_id == $master->purchase_by) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $employee->first_name .' '. $employee->last_name .'</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="elc_no" class="font-weight-bold mb-0">LC No: </label>          
            <input type="text" name="lc_no" id="elc_no" value="'. $master->lc_no .'"  placeholder="LC No" class="form-control" autocomplete="off"  >          
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="efreight_cost" class=" font-weight-bold mb-0">Freight Cost: </label>
            <input type="text" name="freight_cost" value="'. $master->fraight_cost .'" id="efreight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
          </div>
        </div>


        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecurrency" class=" font-weight-bold mb-0">Currency: </label>
            <select name="currency" id="ecurrency" class="form-control">
              <option value="">Select Currency</option>';
              foreach($countries as $key=>$country){
                $result .= '<option value="'. $country->id .'" ';
                  if ($country->id == $master->currency) {
                    $result .= 'selected';
                  }
                $result .=' >'. $country->currency .' '. $country->currency_symbol .'</option>';
              }              
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecurrency_rate" class=" font-weight-bold mb-0">Currency Rate BDT: </label>
            <input type="text" name="currency_rate" id="ecurrency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="'. $master->currency_rate_bdt .'" class="form-control" autocomplete="off"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecfsupplier_type_id" class="font-weight-bold mb-0">C & F Agent Supplier Type: </label>
            <select name="cfsupplier_type_id" id="ecfsupplier_type_id" class="form-control text-capitalize" onchange="cfsupplierTypef(value)" >
              <option value="">Select Supplier Type</option>';
              foreach($supplier_types as $key=>$type){
                $result .= '<option value="'. $type->type_id .'" ';
                  if ($type->type_id == $cfsupplier->type_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $type->type_name .' </option>';
              }             
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecfsupplier_category_id" class="font-weight-bold mb-0">C & F Agent Supplier Category: </label>
            <select name="cfsupplier_category_id" id="ecfsupplier_category_id" class="form-control text-capitalize" onchange="cfsupplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>';
              foreach($cfsupplier_categories as $key=>$categorys){
                $result .= '<option value="'. $categorys->category_id .'" ';
                  if ($categorys->category_id == $cfsupplier->category_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $categorys->category_name .' </option>';
              } 
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecf_agent" class="font-weight-bold mb-0">C & F Agent Supplier: </label>
            <select name="cf_agent" id="ecf_agent" class="form-control text-capitalize" >
              <option value="">Select Supplier</option>';
              foreach ($cfsuppliers as $key => $value) {
                $result .= '<option value="'.$value->supplier_id.'" class="text-capitalize" ';
                  if ($value->supplier_id == $master->cf_agent) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'.strtolower($value->company_name).' ('.strtolower($value->address).')</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecf_invoice_no" class=" font-weight-bold mb-0">C & F Agent Invoice No: </label>
            <input type="text" name="cf_invoice_no" id="ecf_invoice_no" value="'. $master->cf_invoice_no .'" placeholder="C & F agent invoice no"  class="form-control" autocomplete="off"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group ">
            <label for="ecf_invoice_date" class=" font-weight-bold mb-0">C & F Agent Invoice Date: </label>
            <input type="text" name="cf_invoice_date" id="ecf_invoice_date" value="'. date('d-m-Y', strtotime($master->cf_invoice_date)) .'" placeholder="C & F agent invoice date"  class="form-control date" autocomplete="off"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="ecf_invoice" class="font-weight-bold mb-0">C & F Agent Document: </label>
            <input type="file"  class="ecf_invoice form-control" id="ecf_invoice" name="cf_invoice"  >
          </div>
        </div>
        
        <div class="col-md-3">
          <div class="form-group">
            <label for="epayment_type" class="font-weight-bold mb-0">Payment Type: </label>
            <select name="payment_type" class="form-control" id="epayment_type" onchange="payment_typef(value)" >
              <option value="">Select Payment Type</option>
              <option value="cash" '; 
              if ($master->payment_type == 'cash') {
                $result .= 'selected="true"';
              }
              $result.= '>Cash Payment</option>
              <option value="credit" '; 
              if ($master->payment_type == 'credit') {
                $result .= 'selected="true"';
              }
              $result.= '>Credit Payment</option>
            </select>
          </div>
        </div>

        <div class="col-md-3 erequisition-area ';
          if ($master->req_no == '') {
            $result .= 'd-none';
            $requisitionAmount = 0;
            $requisitionPaidAmount = 0;
            $requisitionPurchaseAmount = 0;
            $isApproved = false;
          }else{
            $purRequ = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->first();
            $purchase_amount = Purchase_master::where('company_id',$company_id)->where('lot_no','!=',$lot_no)->where('req_no',$master->req_no)->sum('paid_amount');
            $requisitionPurchaseAmount = $purchase_amount;
            $requisitionPaidAmount = $purRequ->paid_amount;
            if($purRequ->over_payment_approve){
              $isApproved = true;
              $requisitionAmount = $purRequ->net_amount - $master->over_payment;              
            }else{
              $isApproved = false;
              $requisitionAmount = $purRequ->net_amount;
            }
          }
          $result .= ' " ><div class="form-group">
            <label for="erequisition_no" class="font-weight-bold mb-0">Requisition No: </label>
            <select name="requisition_no" class="form-control" id="erequisition_no" onchange="requisition(value)" >
              <option value="">Select Requisition</option>';
              $requisitions = Archive_cash_requisition_detail_view::where('company_id', $company_id)->where('status',0)->whereIn('purpose_type_id',$purpose_ids)->groupBy('req_id')->latest()->get();
              $result .= '<option value="'.$master->req_no.'" selected="true" >'.$master->req_no.'</option>';
              foreach ($requisitions as $key => $value) {
                $result .= '<option value="'.$value->req_id.'">'.$value->req_id.'</option>';
              } 
            $result .= '</select>
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionAmount" class="mb-0">Requisition Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionAmount" readonly value="'.$requisitionAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionPaidAmount" class="mb-0">Paid Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionPaidAmount" readonly value="'.$requisitionPaidAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="erequisitionPurchaseAmount" class="mb-0">Previous Purchase Amount:</label> 
            <input type="text" class="form-control text-right" id="erequisitionPurchaseAmount" readonly value="'.$requisitionPurchaseAmount.'">
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="eextraPayment" class="mb-0">Extra Payment Amount:</label> 
            <input type="number" name="extra_payment" class="form-control text-right" id="eextraPayment" value="'.$master->over_payment.'" '.($isApproved == true? 'readonly':'').'>
          </div>
        </div>
        <div class="col-md-3 '.(($master->req_no != "")? "":"d-none").' erequisition-area">
          <div class="form-group">
            <label for="ereturnAmount" class="mb-0">Return Amount:</label> 
            <input type="text" name="return_amount" class="form-control text-right" id="ereturnAmount" value="'.$master->return_payment.'" '.($isApproved == true? 'readonly':'').'>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label for="enote" class="font-weight-bold mb-0">Note: </label>
            <input type="text"  class="enote form-control" id="enote" name="note" value="'.$master->note.'"  placeholder="Purchase note.." >
          </div>
        </div>
        
        <div class="col-md-12">
          <table class="table table-striped table-hover">
            <thead class="content-bg-header text-center font-weight-bold">
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Brand</th>
              <th class="align-middle" style="width: 90px;">Qty</th>
              <th class="align-middle" style="width: 100px;">Unit Price</th>  
              <th class="align-middle" style="width: 100px;" >Unit Price <br>(BDT)</th>
              <th class="align-middle" style="width: 100px;" >Unit Freight <br> Cost</th>                 
              <th class="align-middle" style="width: 110px;" >Total Price</th>
              <th class="align-middle" style="width: 115px;" >Action</th>
            </thead>
            <thead id="edit_cart_result">';   
              foreach($details as $key=> $data){  
                $foreign_pur = Foreign_purchase_detail::where('product_id',$data->product_id)->where('lot_no',$master->lot_no)->first();
                $purchase_price = $foreign_pur->purchase_price;
                $purchase_price_bdt = $foreign_pur->purchase_price * $master->currency_rate_bdt;
                $freight_cost = $foreign_pur->freight_cost_bdt;   
                $id = "'$data->product_id'";               
                $result .= '<tr class="edit_row'. $data->product_id .'"  >
                  <td>
                    <input type="hidden" value="'. $data->product_id .'" class="cart_product" name="product_id[]">';
                    if ($data->product->category_name == 'Inverter'){
                      $result .= $data->product->category_name .'<br>                          
                      Capacity: '. $data->product->sub_cat_name .'<br>';                         
                    }else{
                      $result .= $data->product->sub_cat_name .'<br>';
                    }

                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '. $data->product->product_name ;                    
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '. $data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $data->product->product_name;
                    }elseif($data->product->sub_cat_name !=$data->product->product_name){
                      $result .= $data->product->product_name;
                    }                      
                  $result .= '</td>
                  <td>
                    <input type="hidden" value="'. $data->product->brand_id .'" name="brand_id[]" >
                    <input type="hidden" value="'. $data->product->brand_name .'" name="brand_name[]" >
                    '. $data->product->brand_name .'
                  </td>
                  <td class="px-1" > 
                    <input type="text" value="'. $data->qty .'" class="form-control text-right px-1"  name="qty[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <input type="text" value="'. $purchase_price .'" class="form-control text-right px-1" name="buy_price[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <input type="text" value="'.$purchase_price_bdt.'" name="buy_price_bdt[]" class="form-control text-right px-1" readonly="true"> 
                  </td>

                  <td class="px-1" >
                    <input type="text" value="'. $freight_cost .'" name="unit_freight_cost[]" class="form-control text-right px-1" readonly="true">
                  </td>                      

                  <td class="px-1" > 
                    <input type="text" value="'. $data->line_total .'" class="form-control text-right px-1 purchase_amount" name="line_total[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2">';
                          $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->get();
                          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->first();
                            foreach($product_serial as $skey=> $serial){
                              $result .= '<input type="text" value="'. $serial->product_sl .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">
                              <input type="hidden" value="'. $serial->product_id .'" class="form-control" name="product_sl_id[]">                              
                              <input type="hidden" value="'. $serial->qty .'" name="qty_sl[]">
                              <input type="hidden" value="'. $serial->serial_type .'" name="serial_type[]">';
                            }                            
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'. $location->warehouse->warehouse_name .'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'. $location->house_no .'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'. $location->room_no .'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'. $location->rack_no .'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>';

              }
            $result .= '</thead>
            <tr class="font-weight-bold" >
              <td colspan="6" class="text-right pr-1 for" >Total Amount:</td>
              <td class="px-1" >
                <input type="text" class="form-control etotal_amount text-right px-1" name="total_amount" value="'. $master->net_amount .'" id="etotal_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
              </td>
              <td></td>
            </tr>

            <tr class="font-weight-bold" >
              <td colspan="6" class="text-right pr-1 for" >Paid Amount:</td>
              <td class="px-1" >
                <input type="text" name="paid_amount" id="epaid_amount"  placeholder="paid amount" onClick="this.select();" class="form-control epaid_amount text-right px-1" value="'.$master->paid_amount.'" onkeyup="paid_amountef(value)" autocomplete="off" >
              </td>
              <td></td>
            </tr>

            <tr class="font-weight-bold" >
              <td colspan="6" class="text-right pr-1 for" >Due Amount:</td>
              <td class="px-1" >
                <input type="text" name="due_amount" id="edue_amount"  placeholder="due amount" value="'.$master->due_amount.'" class="edue_amount form-control text-right px-1" readonly="true" >
              </td>
              <td></td>
            </tr>
          </table>              
        </div>

        <div class="col-md-12 text-right ">
          <div class="bg-secondary p-2 px-2 d-block" >';
            $result .= '<a href="/product/cart_reset"  class="btn btn-red save_cancel mr-2">Cancel</a>';
            if ($request->form_type == 'edit') {
              if ($master->edit_status == 'open' && $isApproved == false) {
                $result .= '<button type="submit" class="btn btn-blue pr_update_btn">Purchase Update</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_update_btn" disabled="true">Purchase Update</span>';
              }              
            }else{
              if ($master->edit_status == 'open' && $isApproved == false) {
                $result .= '<button type="button" class="btn btn-blue pr_delete_btn" onclick="purchaseDeletef()"  >Purchase Delete</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_delete_btn" disabled="true">Purchase Delete</span>';
              }              
            } 
          $result .= '</div>
        </div>';

      if ($request->form_type == 'edit') {
        $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('supplier_id', $master->supplier_id)->get();
        foreach ($product_serial as $key => $data) {
          $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
          $product_sl = $data->product_sl;
          $cid =$data->product_id.''.$product_sl;                
          if (isset($eforeign_purchase_serial_cart[$cid])) {
            $eforeign_purchase_serial_cart[$product_sl]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'qty_sl'=>$data->qty,
              'serial_type'=>$data->serial_type,
            ];                    
            Session::put('eforeign_purchase_serial_cart', $eforeign_purchase_serial_cart);
          }else{
            $eforeign_purchase_serial_cart[$cid]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'qty_sl'=>$data->qty,
              'serial_type'=>$data->serial_type,
            ];
            Session::push('eforeign_purchase_serial_cart',$eforeign_purchase_serial_cart[$cid]);
            Session::put('eforeign_purchase_serial_cart', $eforeign_purchase_serial_cart);
          }
        }

        foreach ($details as $key => $pro) {
          if ($key == 0) {
            $purchase_master = Session::get('eforeign_purchase_master_cart');
            $purchase_master[$master->lot_no] = [
              'purchase_type' => $master->purchase_type,
              'type_id' => $supplier->type_id,
              'category_id' => $supplier->category_id,
              'supplier_id' => $master->supplier_id,
              'requisition_type' => $master->requisition_type,
              'payment_type' => $master->payment_type,
              'lot_no' => $master->lot_no,
              'in_stock_date' => date('d-m-Y', strtotime($master->in_stock_date)),
              'req_no' => $master->req_no,
              'supplier_invoice_date' => date('d-m-Y', strtotime($master->supplier_invoice_date)),
              'supplier_invoice'=>$master->supplier_invoice,
              'net_amount'=>$master->net_amount,
              'paid_amount'=>$master->paid_amount,
              'due_amount'=>$master->due_amount,              
              'purchase_by'=>$master->purchase_by,   
              'over_payment'=>$master->over_payment,
              'return_amount'=>$master->return_amount,           
              'note'=>$master->note,              
              'edit_status'=>$master->edit_status, 
              'lc_no' => $master->lc_no,
              'freight_cost' => $master->fraight_cost,
              'cf_agent' => $master->cf_agent,
              'currency' => $master->currency,
              'currency_rate_bdt' => $master->currency_rate_bdt,
              'cf_invoice_no' => $master->cf_invoice_no,
              'cf_invoice_date' => $master->cf_invoice_date,
            ];             
            Session::push('eforeign_purchase_master_cart', $purchase_master[$master->lot_no]);
            Session::put('eforeign_purchase_master_cart', $purchase_master);
          }

          $cart = Session::get('eforeign_purchase_cart');
          $product_id = $pro->product_id;  
          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$pro->product_id)->first();
          $foreign_pur = Foreign_purchase_detail::where('product_id',$pro->product_id)->where('lot_no',$master->lot_no)->first();
          $purchase_price = $foreign_pur->purchase_price;
          $purchase_price_bdt = $foreign_pur->purchase_price * $master->currency_rate_bdt;
          $freight_cost = $foreign_pur->freight_cost_bdt;
          if (!isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$pro->product->brand_id,
              'line_total'=>$pro->line_total,
              'brand_name'=>$pro->product->brand_name,
              'product_unit'=>$pro->product->product_unit,
              'product_name'=>$pro->product->product_name,
              'sub_cat_name'=>$pro->product->sub_cat_name,
              'category_name'=>$pro->product->category_name,
              'name_type'=>$pro->product->name_type,
              'qty'=>$pro->qty,
              'buy_price'=>$purchase_price,
              'buy_price_bdt' => $purchase_price_bdt,
              'unit_freight_cost' => $freight_cost,                           
              'house_name'=>$location->warehouse->warehouse_name,
              'house_no'=>$location->house_no,
              'room_no'=>$location->room_no,
              'rack_no'=>$location->rack_no,
            ];
            Session::push('eforeign_purchase_cart', $cart[$product_id]);
            Session::put('eforeign_purchase_cart', $cart); 
          }
        }
      }
      return $result;
    }



        // foreign purchase update function
    public function foreign_update(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
        $edit_id = Purchase_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
          $edit_id = 100;
        }
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['edit_id'] = $edit_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['payment_type'] = $master->payment_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;
        $store_em['lc_no'] = $master->lc_no;
        $store_em['fraight_cost'] = $master->freight_cost;
        $store_em['cf_agent'] = $master->cf_agent;
        $store_em['currency'] = $master->currency;
        $store_em['currency_rate_bdt'] = $master->currency_rate;
        $store_em['cf_invoice_no'] = $master->cf_invoice_no;
        $store_em['cf_invoice_date'] = $master->cf_invoice_date;     
        $store_em['cf_invoice'] = $master->cf_invoice;     
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_edit_master::insert($store_em);

        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['edit_id'] = $edit_id;
          $data_ed['product_id'] = $value->product_id;
          $data_ed['supplier_id'] = $value->supplier_id;       
          $data_ed['line_total'] = $value->line_total;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['qty'] = $value->qty;
          $data_ed['countdown_qty'] = $value->countdown_qty;
          $data_ed['purchase_price'] = $value->purchase_price;
          $data_ed['status'] = $value->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_edit_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $value->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->update($data_es);

          $foreign_pr = Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $input['lot_no'])->where('product_id', $value->product_id)->first();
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
            Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $input['lot_no'])->where('product_id', $foreign_pr->product_id)->delete();
          }
        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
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
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_edit_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $values) {
          $data_er = array();            
          $data_er['product_id'] = $values->product_id;
          $data_er['edit_id'] = $edit_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $values->supplier_id;
          $data_er['qty'] = $values->qty;
          $data_er['serial_type'] = $values->serial_type;
          $data_er['product_sl'] = $values->product_sl;
          $data_er['supplier_invoice'] = $values->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_edit_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $values->product_id)->where('product_sl', $values->product_sl)->delete();
        }



          ///data update section start
        $update_m = array();
        $update_m['supplier_id'] = $input['supplier_id'];
        $update_m['lot_no'] = $lot_no;
        $update_m['supplier_invoice'] = $input['supplier_invoice'];
        $update_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
        $update_m['req_no'] = $input['requisition_no'];
        $update_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");
        $update_m['lc_no'] = $input['lc_no'];
        $update_m['fraight_cost'] = $input['freight_cost'];
        $update_m['cf_agent'] = $input['cf_agent'];
        $update_m['currency'] = $input['currency'];
        $update_m['currency_rate_bdt'] = $input['currency_rate'];
        $update_m['cf_invoice_no'] = $input['cf_invoice_no'];
        $update_m['cf_invoice_date'] = date_format(date_create($input['cf_invoice_date']),"Y-m-d");    
        $update_m['net_amount'] = $input['total_amount'];
        $update_m['paid_amount'] = $input['paid_amount'];
        $update_m['due_amount'] = $input['due_amount']; 
        $update_m['over_payment'] = $input['extra_payment']; 
        $update_m['return_amount'] = $input['return_amount']; 
        $update_m['user_id'] = $user_id;
        $update_m['status'] = 1;
        $update_m['purchase_type'] = $input['purchase_type'];
        $update_m['requisition_type'] = $input['requisition_type'];
        $update_m['payment_type'] = $input['payment_type'];
        $update_m['purchase_by'] = $input['purchase_by'];
        $update_m['note'] = $input['note'];
        $update_m['edit_status'] = 'open';
        $update_m['checked'] = 0;
        $update_m['checked_user'] = Null;
        if (isset($input['invoice'])) {
          $image = $request->file('invoice');
          $file_name = $lot_no.'-'.random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $file_name.'.'.$ext;
          $upload_path = "images/purchase_invoice/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            $update_m['invoice'] = $image_url;
          }
        }
        if (isset($input['cf_invoice'])) {
          $image = $request->file('cf_invoice');
          $file_name = $lot_no.'-cf-'.random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $file_name.'.'.$ext;
          $upload_path = "images/purchase_invoice/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            $update_m['cf_invoice'] = $image_url;
          }
        }       
        $update_m['updated_at'] = Carbon::now();      
        $result_m = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->update($update_m);             
         
        foreach ($input['product_id'] as $key => $value) {
          /// data insert in purchase details table
          $purchase_price = $input['buy_price_bdt'][$key] + $input['unit_freight_cost'][$key];
          $other_cost = ((2 * $purchase_price)/100);
          $actual_purchase_price = $purchase_price + $other_cost;

          $update_d = array();
          $update_d['company_id'] = $company_id;
          $update_d['product_id'] = $input['product_id'][$key];
          $update_d['supplier_id'] = $input['supplier_id'];
          $update_d['purchase_price'] = $purchase_price;
          $update_d['actual_price'] = number_format((float)$actual_purchase_price, 2, '.', '');
          $update_d['other_cost'] = number_format((float)$other_cost, 2, '.', '');
          $update_d['line_total'] = $input['line_total'][$key];              
          $update_d['lot_no'] = $lot_no;
          $update_d['qty'] = $input['qty'][$key];
          $update_d['countdown_qty'] = $input['qty'][$key];           
          $update_d['status'] = 1;
          $update_d['created_at'] = Carbon::now();
          $result_d = Purchase_detail::insert($update_d);

         /// data insert in product stock table
          $update_s = array();
          $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
          if ($check) {
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = ($input['qty'][$key] + $check->qty);
            $update_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $update_s['qty']);
            $update_s['status'] = 1;
            $update_s['updated_at'] = Carbon::now();
            $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($update_s); 
          }else{
            $update_s['company_id'] = $company_id;
            $update_s['product_id'] = $input['product_id'][$key];
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = $input['qty'][$key];
            $update_s['purchase_price'] = $purchase_price;                           
            $update_s['status'] = 1;
            $update_s['created_at'] = Carbon::now();
            $result_s = Product_stock::insert($update_s);
          }


          /// data insert in location table
          $update_l = array();
          $update_l['company_id'] = $company_id;
          $update_l['lot_no'] = $lot_no;
          $update_l['house_no'] = $input['house_no'][$key];
          $update_l['supplier_invoice'] = $input['supplier_invoice'];
          $update_l['supplier_id'] = $input['supplier_id'];
          $update_l['room_no'] = $input['room_no'][$key];
          $update_l['rack_no'] = $input['rack_no'][$key];
          $update_l['product_id'] = $input['product_id'][$key];
          $update_l['user_id'] = $user_id;
          $update_l['qty'] = $input['qty'][$key];
          $update_l['status'] = 1;
          $update_l['created_at'] = Carbon::now();
          $result_l = Location_detail::insert($update_l);    

            // data insert in foreign purchase table
          $udpate_fpd = array();
          $udpate_fpd['lot_no'] = $lot_no;
          $udpate_fpd['supplier_id'] = $input['supplier_id'];
          $udpate_fpd['company_id'] = $company_id;
          $udpate_fpd['product_id'] = $input['product_id'][$key];
          $udpate_fpd['purchase_price'] = $input['buy_price'][$key];
          $udpate_fpd['freight_cost_bdt'] = $input['unit_freight_cost'][$key];
          $udpate_fpd['qty'] = $input['qty'][$key];
          $result_fpd = Foreign_purchase_detail::insert($udpate_fpd);         
        }

         
        /// data inset in product serail table
        foreach ($input['product_sl'] as $key => $value) {
          $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first(); 
          if (!$check) {
            $update_sr = array();            
            $update_sr['product_id'] = $input['product_sl_id'][$key];
            $update_sr['lot_no'] = $lot_no;
            $update_sr['company_id'] = $company_id;
            $update_sr['supplier_id'] = $input['supplier_id'];
            $update_sr['qty'] = $input['qty_sl'][$key];
            $update_sr['serial_type'] = $input['serial_type'][$key];
            $update_sr['product_sl'] = $input['product_sl'][$key];
            $update_sr['supplier_invoice'] = $input['supplier_invoice'];
            $update_sr['created_at'] = Carbon::now();
            $result_sr = Product_serial::insert($update_sr);  
          }
        }
        // purchase requisitin update section
        if($master->req_no && ($master->return_amount || $master->over_payment)){
          $purRequ = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->first();  
          if($master->req_no == $input['requisition_no'] && $purRequ->over_payment_approve == NULL){
            $updater['return_amount'] = $input['return_amount'];
            $updater['over_payment'] = $input['extra_payment'];
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
          }else if($master->req_no != $input['requisition_no'] && $purRequ->over_payment_approve == NULL){ 
            $updater['return_amount'] = $input['return_amount'];
            $updater['over_payment'] = $input['extra_payment'];
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
            Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
            Cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
          }
        }else if(isset($input['requisition_no']) && ($input['return_amount']>0 || $input['extra_payment']>0)){
          $updater['return_amount'] = $input['return_amount'];
          $updater['over_payment'] = $input['extra_payment'];
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$input['requisition_no'])->update($updater);
        }
        $eforeign_purchase_serial_cart = Session::get('eforeign_purchase_serial_cart');
        $eforeign_purchase_cart = Session::get('eforeign_purchase_cart');
        $eforeign_purchase_master_cart = Session::get('eforeign_purchase_master_cart');
        unset($eforeign_purchase_serial_cart);
        unset($eforeign_purchase_cart);
        unset($eforeign_purchase_master_cart);
        Session::put('eforeign_purchase_serial_cart');
        Session::put('eforeign_purchase_cart');
        Session::put('eforeign_purchase_master_cart');
        Toastr::success('Purchase updated successfully.','Success');
        return redirect()->route('report.invoice_report');
      }else{
        Toastr::success('Purchase updated fail. Purchase already authorized.','Fail');
        return redirect()->route('report.invoice_report');
      }
    }

      // foreign purchase update function
    public function foreign_delete(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['payment_type'] = $master->payment_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;  
        $store_em['lc_no'] = $master->lc_no;
        $store_em['fraight_cost'] = $master->fraight_cost;
        $store_em['cf_agent'] = $master->cf_agent;
        $store_em['currency'] = $master->currency;
        $store_em['currency_rate_bdt'] = $master->currency_rate_bdt;
        $store_em['cf_invoice_no'] = $master->cf_invoice_no;
        $store_em['cf_invoice_date'] = $master->cf_invoice_date;    
        $store_em['cf_invoice'] = $master->cf_invoice;    
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['checked'] = $master->checked;
        $store_em['checked_user'] = $master->checked_user;
        $store_em['delete_user'] =$user_id;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_delete_master::insert($store_em);
        
        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $valued) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['product_id'] = $valued->product_id;
          $data_ed['supplier_id'] = $valued->supplier_id;       
          $data_ed['line_total'] = $valued->line_total;
          $data_ed['lot_no'] = $valued->lot_no;
          $data_ed['qty'] = $valued->qty;
          $data_ed['countdown_qty'] = $valued->countdown_qty;
          $data_ed['purchase_price'] = $valued->purchase_price;
          $data_ed['status'] = $valued->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_delete_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $valued->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $valued->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $valued->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$valued->product_id)->update($data_es);

          $foreign_pr = Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $valued->lot_no)->where('product_id', $valued->product_id)->first();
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
            Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $foreign_pr->lot_no)->where('product_id', $foreign_pr->product_id)->delete();
          }
        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($locatione as $key => $valuel) {
          $data_el = array();
          $data_el['company_id'] = $company_id;
          $data_el['lot_no'] = $valuel->lot_no;
          $data_el['house_no'] = $valuel->house_no;
          $data_el['supplier_invoice'] = $valuel->supplier_invoice;
          $data_el['supplier_id'] = $valuel->supplier_id;
          $data_el['room_no'] = $valuel->room_no;
          $data_el['rack_no'] = $valuel->rack_no;
          $data_el['product_id'] = $valuel->product_id;
          $data_el['user_id'] = $valuel->user_id;
          $data_el['qty'] = $valuel->qty;
          $data_el['status'] = $valuel->status;
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_delete_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $valuel->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $values) {
          $data_er = array();            
          $data_er['product_id'] = $values->product_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $values->supplier_id;
          $data_er['qty'] = $values->qty;
          $data_er['serial_type'] = $values->serial_type;
          $data_er['product_sl'] = $values->product_sl;
          $data_er['supplier_invoice'] = $values->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_delete_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $values->product_id)->where('product_sl', $values->product_sl)->delete();
        }
        if($master->req_no && ($master->return_amount>0 || $master->over_payment>0)){          
          Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
          Cash_requisition_master::where('company_id',$company_id)->where('req_id',$master->req_no)->update(['return_amount' => 0, 'over_payment' => 0]);
        }
        Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->delete();

        Toastr::success('Purchase deleted successfully.','Success');
        return redirect()->route('report.invoice_report');
      }else{
        Toastr::success('Purchase deleted fail. Purchase already authorized.','Fail');
        return redirect()->route('report.invoice_report');
      }
    }


  // warranty/repair/damage function start
  
    //foreign purchase function
    public function warranty_repair()
    {      
      $company_id = Auth::user()->company_id;
      $data['product_types'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      $data['supplier_types'] = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $count = date('Y-m');
      $invoice = Purchase_master::where('count', $count)->count();
      $invoice_d = Purchase_delete_master::where('count', $count)->count();
      $data['employees'] = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $data['factories'] = Client::where('company_id', $company_id)->orderBy('company_name')->select('customer_id','company_name','location')->get();
      $total = ($invoice + $invoice_d + 1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['lot_no'] = 'Lot-'.date('Ymd').'0'.$total;            
      }else{
        $data['lot_no'] = 'Lot-'.date('Ymd').''.$total;
      }

      return view('new_stock.warranty_repair', $data);

    }


    // product search function
    public function warranty_repair_product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $stock_in_type = $request->stock_in_type;
      $products = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
      $warehouse = Warehouse::where('company_id', $company_id)->where('company_id', $company_id)->get();
      $result = '';       
      if (count($products) > 0) {
        foreach ($products as $key => $product) {  
          $id = "'$product->product_id'";             
          $result .= '<tr id="hide_row'.$product->product_id.' ">   
            <td class="text-left px-1 py-1" >
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
              <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 

              <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">
              <input type="hidden" class="product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" >';
              if (strtolower($product->category_name) == 'inverter') {
                $result .= $product->category_name.'<br>
                  Capacity: '.$product->sub_cat_name.'<br>';                         
              }elseif(strtolower($product->sub_cat_name) != strtolower($product->product_name)){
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
            <td class="px-1 align-middle" >'.$product->brand_name.'</td>

            <td class="px-1 align-middle">
              <input type="text" class="form-control text-right px-1 qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>
            

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue loc_btn'.$product->product_id.'" onclick="locationf('.$id.')" >Location </button>
              
              <div class="modal fade text-dark" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="loacationModaltit'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >                   
              
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="loacationModaltit'.$product->product_id.'">Product Location</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" id="locationarea'.$product->product_id.'">                            
                      <div class="row text-left" >
                          <div class="col-md-3 count">
                            <div class="form-group">
                                <label for="" class="font-weight-bold mb-0 " >Warehouse:</label>
                                <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof('.$id.')"  >
                                  <option value="">Select Warhouse</option>';
                                  foreach($warehouse as $data){
                                    $result .= '<option value="'.$data->house_no.'">'.$data->warehouse_name.'</option>';
                                  }

                                $result .= '</select>';
                                foreach($warehouse as $data){
                                      $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                  }
                            $result .= '</div>
                          </div>


                          <div class="col-md-3 d-none  room_result'.$product->product_id .' ">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold  mb-0 " >Room:</label>
                                      <select name="room_no[]" onchange="room_nof('.$id.')"  class="form-control room_no'.$product->product_id.'"  >
                                           <option value="">Select Room</option>
                                      </select>
                                  </div>
                              </div>
                          </div>


                          <div class="col-md-3 d-none rack_result'.$product->product_id.'">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold  mb-0 " >Rack:</label>
                                      <select name="rack_no[]" class="form-control rack_no'.$product->product_id.'" >
                                        <option value="">Select Rack</option>
                                      </select>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-blue" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                    </div>
                  </div>
                </div>                    
              </div>                    
            </td> 

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </button>

              <!-- product serial modal -->
              <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalTitele'.$product->product_id.'" aria-hidden="true" data-backdrop="static" data-keyboard="false" >
                  <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="serialModalTitele'.$product->product_id.'">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="col-4  offset-6">
                          <div class="form-group row">
                              <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                              <div class="col-sm-3">
                                <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product->product_id.'" >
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
          </tr>';
        }
      }else{
        $result .= '<tr><td colspan="8">Product Not Found!!!</td></tr>';
      }
      return $result;
    }


    // product add cart
    public function product_add_warranty_repair_cart(Request $request)
    {
      $data = $request->all();
      $edit = $data['form_type'];
      $company_id = Auth::user()->company_id;
      $result = '';
      if($edit == 'edit') {
        foreach ($data['product_sl'] as $key => $value) {
          $cart = Session::get('ewarranty_cart');
          $product_id = $data['product_sl_id'][$key];
          if (!isset($cart[$product_id])){
            $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($ewarranty_serial_cart[$cid])) {
              $ewarranty_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              
              Session::push('ewarranty_serial_cart',$ewarranty_serial_cart[$cid]);
              Session::put('ewarranty_serial_cart', $ewarranty_serial_cart);
            }else{
              $ewarranty_serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('ewarranty_serial_cart',$ewarranty_serial_cart[$cid]);
              Session::put('ewarranty_serial_cart', $ewarranty_serial_cart);
            }
          }
        }

        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                  
            $qty = $data['qty'][$key];          
            $cart = Session::get('ewarranty_cart');
            $product_id = $data['product_id'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'product_unit'=>$data['product_unit'][$key],
                'product_name'=>$data['product_name'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
                'qty'=>$data['qty'][$key],
                'house_name'=>$house_name,
                'house_no'=>$data['house_no'][$key],
                'room_no'=>$data['room_no'][$key],
                'rack_no'=>$data['rack_no'][$key],
              ];
              Session::push('ewarranty_cart', $cart[$product_id]);
              Session::put('ewarranty_cart', $cart);
              $id = "'$product_id'";
              $serial_cart = Session::get('ewarranty_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td>
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';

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
                <td >
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control check_qty text-right px-1" readonly="true" >   
                </td>              

                <td class="px-1">
                  <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                  <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seiaidterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="seiaidterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($serial_cart as $skey=> $product){                              
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true"  > 
                              </div>
                            </div>
                          </div>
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
          /// cart for product searial
        foreach ($data['product_sl'] as $key => $value) {
          $warranty_serial_cart = Session::get('warranty_serial_cart');
          $product_id = $data['product_sl_id'][$key];
          $cid = $product_id.''.$value;
          if (!isset($warranty_serial_cart[$cid])){
            $warranty_serial_cart[$cid]=[                        
              'product_id'=>$product_id,
              'product_sl'=>$value,
              'serial_type'=>$data['serial_type'][$key],
              'qty_sl'=>$data['qty_sl'][$key],
            ];
            Session::push('warranty_serial_cart',$warranty_serial_cart[$cid]);
            Session::put('warranty_serial_cart', $warranty_serial_cart);
          }
        }


        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {                
            $qty = $data['qty'][$key];          
            $cart = Session::get('warranty_cart');
            $product_id = $data['product_id'][$key];
            //$cart_id = $product_id.''.$data['product_sl'][$key];
           
            $house_no = $data['house_no'][$key];
            if ($house_no == '') {
              $house_name = '';
            }else{
              $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
              $house_name = $warehouse->warehouse_name;
            }              

            if (!isset($cart[$product_id])){
              $cart[$product_id]=[
                'product_id'=>$product_id,
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'product_unit'=>$data['product_unit'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key], 
                'house_name'=>$house_name,
                'house_no'=>$data['house_no'][$key],
                'room_no'=>$data['room_no'][$key],
                'rack_no'=>$data['rack_no'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],                   
              ];
              Session::push('warranty_cart', $cart[$product_id]);
              Session::put('warranty_cart', $cart);
              $id = "'$product_id'";
              $warranty_serial_cart = Session::get('warranty_serial_cart');
              $result .= ' <tr  class="edit_row'.$product_id.'"  >
                <td onclick="edit_productf('.$id.')" >
                  <input type="hidden" value="'. $data['product_id'][$key] .'" class="cart_product" name="product_id[]"> ';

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
                    if ($data['sub_cat_name'][$key] !=$data['product_name'][$key] ) {
                      $result .=  $data['product_name'][$key];
                    }                      
                  } 

                $result .= '</td>
                <td>
                  <input type="hidden" value="'. $data['brand_id'][$key] .'" name="brand_id[]" >
                  <input type="hidden" value="'. $data['brand_name'][$key] .'" name="brand_name[]" >  
                 '. $data['brand_name'][$key] .' 
                </td>
                <td class="px-1"> 
                  <input type="text" value="'. $data['qty'][$key] .'" name="qty[]" class="form-control check_qty text-right px-1" readonly="true" > 
                </td>

                <td class="px-1">
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="serialCenterTitle'.$product_id .'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialCenterTitle'.$product_id .'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >';
                            foreach($warranty_serial_cart as $skey=> $product){
                        
                                if($product['product_id'] == $product_id){
                              
                                  $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                                  <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                                  
                                }
                              }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'.$house_name.'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'.$data['house_no'][$key].'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'.$data['room_no'][$key].'" class="form-control" name="room_no[]" readonly="true"  >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'.$data['rack_no'][$key].'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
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
      return $result;
    }


    // product cart edit function
    public function warranty_repair_cart_edit(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $cart_id = $request->cart_id;
      $edit = $request->form_type;        
      $result = '';  
      if ($edit == 'edit') {          
          $cart = Session::get('ewarranty_cart');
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
          $serial_cart = Session::get('ewarranty_serial_cart');         
          $product_id = $product['product_id'];
          $id = "'$product_id'";
          $result .= '<tr id="hide_row'.$product['product_id'].' ">
            <td class="text-left px-1 py-1" >
              <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
              <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
              <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                Capacity: '.$product['sub_cat_name'].'<br>';                          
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
            <td class="px-1 align-middle">
              <span>'.$product['brand_name'].'</span>                       
            </td>

            <td class="px-1 align-middle"> 
              <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>              

              <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaktoinModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="locaktoinModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" id="locationarea'.$product['product_id'].'">
                      
                      <div class="row text-left" >
                        <div class="col-md-3 count">
                            <div class="form-group">
                              <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                              <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                                <option value="">Select Warhouse</option>';
                                foreach($warehouse as $data){
                                  $result .= '<option value="'.$data->house_no.'"';

                                    if ($product['house_no'] == $data->house_no) {
                                        $result .= 'selected';
                                    }

                                  $result .= '>'.$data->warehouse_name.'</option>';
                                }

                              $result .= '</select>';
                              foreach($warehouse as $data){
                                    $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                }
                          $result .= '</div>
                        </div>


                          <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Room</label>
                                      <select name="room_no" onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                          '.$r_option.'
                                      </select>
                                  </div>
                              </div>
                          </div>


                          <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                              <div class="form-group">
                                  <div class="form-group">
                                      <label for="" class="font-weight-bold mb-0" >Rack</label>
                                      <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                        '.$ra_option.'
                                        </select>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Cloe</button>
                    </div>
                  </div>
                </div>                    
              </div>
            </td> 

            <td class="px-1 align-middle">
              <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

                  <!-- product serial modal -->
              <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="col-4  offset-6">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                    </div>
                    <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                      >';
                      
                      foreach($serial_cart as $skey=> $serial){
                                
                        if($serial['product_id'] == $product['product_id']){
                      
                          $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                          <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }

                    $result .= '</div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>';
      }else{
        $cart = Session::get('warranty_cart');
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
        $product_id = $product['product_id'];
        $id = "'$product_id'";
        $serial_cart = Session::get('warranty_serial_cart'); 
        $result .= '<tr id="hide_row'.$product['product_id'].' ">                  
          <td class="text-left px-1 py-1" >
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">
            <input type="hidden" class=" product_unit'.$product['product_id'].'" name="product_unit" value="'.$product['product_unit'].'" >';

              if ( $product['category_name'] == 'Inverter') {
                $result .=  $product['category_name'].'<br>
                  Capacity: '.$product['sub_cat_name'].'<br>';                          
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
          $result .= ' </td>
          <td class="px-1 align-middle"> 
            <span>'.$product['brand_name'].'</span>                       
          </td>

          <td class="px-1 align-middle">
            <input type="text" class="form-control text-right px-1 qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')" onblur="product_slf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue loc_btn'.$product['product_id'].'" onclick="locationf('.$id.')" > Edit Location </button>

            <div class="modal fade text-dark" id="location_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="locaionModalCenterTitle'.$product['product_id'].'" aria-hidden="true">                  
            
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaionModalCenterTitle'.$product['product_id'].'">Opening Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body" id="locationarea'.$product['product_id'].'">                    
                    <div class="row text-left" >
                      <div class="col-md-3 count">
                          <div class="form-group">
                            <label for="" class="font-weight-bold mb-0" >Warehouse</label>
                            <select name="house_no" class="house_no'.$product['product_id'].' form-control" onchange="house_nof('.$id.')" >
                              <option value="">Select Warhouse</option>';
                              foreach($warehouse as $data){
                                $result .= '<option value="'.$data->house_no.'"';

                                  if ($product['house_no'] == $data->house_no) {
                                      $result .= 'selected';
                                  }

                                $result .= '>'.$data->warehouse_name.'</option>';
                              }

                            $result .= '</select>';
                            foreach($warehouse as $data){
                                  $result .= '<input type="hidden" value="'.$data->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                              }
                        $result .= '</div>
                      </div>


                        <div class="col-md-3 '.$display.'  room_result'.$product['product_id'] .' ">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Room</label>
                                    <select name="room_no"  onchange="room_nof('.$id.')"  class="form-control room_no'.$product['product_id'].'"  >
                                        '.$r_option.'
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-3 '.$display.' rack_result'.$product['product_id'].'">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="" class="font-weight-bold mb-0" >Rack</label>
                                    <select name="rack_no" class="form-control rack_no'.$product['product_id'].'" >
                                      '.$ra_option.'
                                      </select>
                                </div>
                            </div>
                        </div> 
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="locationshowf('.$id.')" >Close</button>
                  </div>
                </div>
              </div>
            
            </div>                    
          </td> 

          <td class="px-1 align-middle">
            <button type="button" class="btn btn-blue product_sl'.$product['product_id'].'" onclick="product_slf('.$id.')" > SL </button>

              <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_modal'.$product['product_id'].'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$product['product_id'].'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="serialModalCenterTitle'.$product['product_id'].'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="col-4  offset-6">
                    <div class="form-group row">
                        <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                        <div class="col-sm-3">
                          <input type="checkbox" onclick="serial_nonef('.$id.')"  class="form-control mt-3 serial_none'.$product['product_id'].'" >
                        </div>
                      </div>
                  </div>
                  <div class="modal-body col-8 offset-2" id="modal_sl'.$product['product_id'].'"
                    >';                        
                    foreach($serial_cart as $skey=> $serial){                                  
                      if($serial['product_id'] == $product['product_id']){                        
                        $result .= '<input type="text" value="'. $serial['product_sl'] .'" class="form-control product_slcheck'.$product['product_id'].' mb-1" onClick="this.select();" name="product_sl[]">

                        <input type="hidden" value="'. $serial['product_id'] .'" class="form-control" name="product_sl_id[]">
                        
                        <input type="hidden" value="'. $serial['qty_sl'] .'" name="qty_sl[]">
                        <input type="hidden" value="'. $serial['serial_type'] .'" name="serial_type[]">';
                        
                      }
                    }

                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
          </td> 
        </tr>';
      }

      return $result;
    }


    // warranty cart update function
    public function warranty_repair_cart_update(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id; 
      $form_type = $data['form_type'];
      $result = '';
      if ($form_type == 'edit') {
        $cart = Session::get('ewarranty_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }

          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'], 
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
            ];
            
            Session::put('ewarranty_cart', $cart);
                
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'],
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
            ];

            Session::push('ewarranty_cart', $cart[$product_id]);
            Session::put('ewarranty_cart', $cart);
          }

          $serial_cart = Session::get('ewarranty_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('ewarranty_serial_cart', $serial_cart);
            } 
          }

        

          /// cart for product searial

          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('ewarranty_serial_cart');
            $product_id = $data['product_sl_id'][$key];
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('ewarranty_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('ewarranty_serial_cart',$serial_cart[$cid]);
              Session::put('ewarranty_serial_cart', $serial_cart);
            }
          }

        
          $serial_cart = Session::get('ewarranty_serial_cart');
          $productc = $cart[$product_id];
          $product_id = $productc['product_id'];
          $id = "'$product_id'";
          $result .= ' <td>
            <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';

            if ( $productc['category_name'] == 'Inverter') {
              $result .=  $productc['category_name'].'<br>
                Capacity: '.$productc['sub_cat_name'].'<br>';                          
            }else{
              $result .=  $productc['sub_cat_name'].'<br>';
            }

            if( $productc['name_type'] == 'Model'){
                  $result .= 'Model: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Size'){
              $result .= 'Size: '. $productc['product_name'];
            }elseif( $productc['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $productc['product_name'];
            }else{
              $result .=  $productc['product_name'];
            }
          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
             <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
            '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
             <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control check_qty text-right px-1" readonly="true">
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="locaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="locaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                  
                        if($product['product_id'] == $product_id){                        
                          $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row"
                    >
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('ewarranty_cart', $cart);
          $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
          foreach ($ewarranty_serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($ewarranty_serial_cart[$cid]);
              Session::put('ewarranty_serial_cart', $ewarranty_serial_cart);
            } 
          }
          $result .= 0;
        }
      }else{
        $cart = Session::get('warranty_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] >0) {
          $house_no = $data['house_no'];
          if ($house_no == '') {
            $house_name = '';
          }else{
            $warehouse = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
            $house_name = $warehouse->warehouse_name;
          }
          
          if (isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'], 
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
            ];                
            Session::put('warranty_cart', $cart);                  
          }else{
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$data['brand_id'],
              'brand_name'=>$data['brand_name'],
              'product_name'=>$data['product_name'],
              'product_unit'=>$data['product_unit'],
              'qty'=>$data['qty'],
              'house_name'=>$house_name,
              'house_no'=>$data['house_no'],
              'room_no'=>$data['room_no'],
              'rack_no'=>$data['rack_no'],
              'name_type'=>$data['name_type'],
              'sub_cat_name'=>$data['sub_cat_name'],
              'category_name'=>$data['category_name'],
            ];
            Session::push('warranty_cart', $cart[$product_id]);
            Session::put('warranty_cart', $cart);
          }

          $serial_cart = Session::get('warranty_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('warranty_serial_cart', $serial_cart);
            }
          }

     

          /// cart for product searial
          foreach ($data['product_sl'] as $key => $value) {
            $serial_cart = Session::get('warranty_serial_cart');
            $product_id = $data['product_sl_id'][$key];              
            $cid = $product_id.''.$value;
            if (isset($serial_cart[$cid])) {
              $serial_cart[$cid]=[                        
                'product_id'=>$product_id,
                'product_sl'=>$value,
                'serial_type'=>$data['serial_type'][$key],
                'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::put('warranty_serial_cart', $serial_cart);
            }else{
              $serial_cart[$cid]=[                        
                  'product_id'=>$product_id,
                  'product_sl'=>$value,
                  'serial_type'=>$data['serial_type'][$key],
                  'qty_sl'=>$data['qty_sl'][$key],
              ];
              Session::push('warranty_serial_cart',$serial_cart[$cid]);
              Session::put('warranty_serial_cart', $serial_cart);
            }
          }

      
          $serial_cart = Session::get('warranty_serial_cart');
          $productc = $cart[$product_id];
          $id = "'$product_id'";
          $result .= ' <td>
          <input type="hidden" value="'. $productc['product_id'] .'" class="cart_product" name="product_id[]"> ';
          if ( $productc['category_name'] == 'Inverter') {
            $result .=  $productc['category_name'].'<br>
              Capacity: '.$productc['sub_cat_name'].'<br>';                           
          }else{
            $result .=  $productc['sub_cat_name'].'<br>';
          }
         

          if( $productc['name_type'] == 'Model'){
            $result .= 'Model: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Size'){
            $result .= 'Size: '. $productc['product_name'];
          }elseif( $productc['name_type'] == 'Capacity'){
            $result .= 'Capacity: '. $productc['product_name'];
          }else{
            $result .=  $productc['product_name'];
          }

          $result .= '</td>
          <td>
            <input type="hidden" value="'. $productc['brand_id'] .'" name="brand_id[]" >
            <input type="hidden" value="'. $productc['brand_name'] .'" name="brand_name[]" >  
           '. $productc['brand_name'] .' 
          </td>
          <td class="px-1" > 
            <input type="text" value="'. $productc['qty'] .'" name="qty[]" class="form-control check_qty text-right px-1" readonly="true">   
          </td>

          <td class="px-1" >
            <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
            <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
            <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

            <!-- product serial modal -->
            <div class="modal fade text-dark" id="serial_show'.$product_id .'" tabindex="-1" role="dialog" aria-labelledby="seriaModalCenterTitle'.$product_id .'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="seriaModalCenterTitle'.$product_id .'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body col-8 offset-2"
                    >';
                    foreach($serial_cart as $skey=> $product){                    
                        if($product['product_id'] == $product_id){
                      
                          $result .= '<input type="text" value="'. $product['product_sl'] .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                          <input type="hidden" value="'. $product['product_id'] .'" class="form-control" name="product_sl_id[]">
                          
                          <input type="hidden" value="'. $product['qty_sl'] .'" name="qty_sl[]">
                          <input type="hidden" value="'. $product['serial_type'] .'" name="serial_type[]">';
                          
                        }
                      }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- location modal -->
            <div class="modal fade text-dark" id="location_show'.$product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$product_id.'" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="lcaModalCenterTitle'.$product_id.'">Product Serial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Warehouse:</label>
                        <input type="text" value="'.$productc['house_name'].'" class="form-control" name="house_name[]" readonly="true" >
                        <input type="hidden" value="'.$productc['house_no'].'" name="house_no[]" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Room:</label>
                        <input type="text" value="'.$productc['room_no'].'" class="form-control" name="room_no[]" readonly="true" >
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="" class="font-weight-bold" >Rack:</label>
                        <input type="text" value="'.$productc['rack_no'].'" class="form-control" name="rack_no[]" readonly="true" > 
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

          </td>';
        }else{
          unset($cart[$product_id]);
          Session::put('warranty_cart', $cart);
          $serial_cart = Session::get('warranty_serial_cart');
          foreach ($serial_cart as $key => $sdata) {
            if ($sdata['product_id'] == $product_id) {
              $cid = $product_id.''.$sdata['product_sl'];
              unset($serial_cart[$cid]);
              Session::put('warranty_serial_cart', $serial_cart);
            }              
          }
          $result .= 0;
        }
      }

      return $result;
    }



    // warranty store function
    public function warranty_repair_store(Request $request)
    {
        
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      
      $count = date('Y-m');
      $invoice = Purchase_master::where('count', $count)->count();
      $invoice_d = Purchase_delete_master::where('count', $count)->count();
      $total = ($invoice + $invoice_d + 1);
      $leng = strlen($total);
      if ($leng == 1) {
        $lot_no = 'Lot-'.date('Ymd').'0'.$total;                  
      }else{
        $lot_no = 'Lot-'.date('Ymd').$total;
      }
        
        ///data insert in purchase master table
      $store_m = array();
      $store_m['company_id'] = $company_id;
      $store_m['supplier_id'] = $input['supplier_id'];
      $store_m['customer_id'] = $input['customer_id'];
      $store_m['lot_no'] = $lot_no;
      $store_m['supplier_invoice'] = $input['supplier_invoice'];
      $store_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
      $store_m['count'] = date('Y-m');
      $store_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");       
      $store_m['net_amount'] = 0;
      $store_m['paid_amount'] = 0;
      $store_m['due_amount'] = 0; 
      $store_m['user_id'] = $user_id;
      $store_m['status'] = 1;
      $store_m['purchase_type'] = $input['purchase_type'];
      $store_m['purchase_by'] = $input['purchase_by'];
      $store_m['note'] = $input['note'];
      $store_m['edit_status'] = 'open';
      if (isset($input['invoice'])) {
        $image = $request->file('invoice');
        $file_name = $lot_no.'-'.random_int(1000,9999);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $file_name.'.'.$ext;
        $upload_path = "images/purchase_invoice/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          $store_m['invoice'] = $image_url;
        }
      }     
      $store_m['created_at'] = Carbon::now();      
      $result_m = Purchase_master::insert($store_m);     
       
      foreach ($input['product_id'] as $key => $value) {

        /// data insert in purchase details table
        $store_d = array();
        $store_d['company_id'] = $company_id;
        $store_d['product_id'] = $input['product_id'][$key];
        $store_d['supplier_id'] = $input['supplier_id'];
        $store_d['customer_id'] = $input['customer_id'];
        $store_d['purchase_price'] = 0;
        $store_d['actual_price'] = 0;
        $store_d['other_cost'] = 0;
        $store_d['line_total'] = 0;              
        $store_d['lot_no'] = $lot_no;
        $store_d['qty'] = $input['qty'][$key];
        $store_d['countdown_qty'] = $input['qty'][$key];           
        $store_d['status'] = 1;
        $store_d['created_at'] = Carbon::now();
        $result_d = Purchase_detail::insert($store_d);

       /// data insert in product stock table
        $store_s = array();
        $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
        if ($check) {
          $store_s['user_id'] = $user_id;
          $store_s['qty'] = ($input['qty'][$key] + $check->qty);
          $store_s['status'] = 1;
          $store_s['updated_at'] = Carbon::now();
          $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($store_s); 
        }else{
          $store_s['company_id'] = $company_id;
          $store_s['product_id'] = $input['product_id'][$key];
          $store_s['user_id'] = $user_id;
          $store_s['qty'] = $input['qty'][$key];
          $store_s['purchase_price'] = 0;                           
          $store_s['status'] = 1;
          $store_s['created_at'] = Carbon::now();
          $result_s = Product_stock::insert($store_s);
        }


        /// data insert in location table
        $store_l = array();
        $store_l['company_id'] = $company_id;
        $store_l['lot_no'] = $lot_no;
        $store_l['house_no'] = $input['house_no'][$key];
        $store_l['supplier_invoice'] = $input['supplier_invoice'];
        $store_l['supplier_id'] = $input['supplier_id'];
        $store_l['customer_id'] = $input['customer_id'];
        $store_l['room_no'] = $input['room_no'][$key];
        $store_l['rack_no'] = $input['rack_no'][$key];
        $store_l['product_id'] = $input['product_id'][$key];
        $store_l['user_id'] = $user_id;
        $store_l['qty'] = $input['qty'][$key];
        $store_l['status'] = 1;
        $store_l['created_at'] = Carbon::now();
        $result_l = Location_detail::insert($store_l);          
      }

       
      /// data inset in product serail table
      foreach ($input['product_sl'] as $key => $value) {
        $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first(); 
        if (!$check) {         
          $store_sr = array();            
          $store_sr['product_id'] = $input['product_sl_id'][$key];
          $store_sr['lot_no'] = $lot_no;
          $store_sr['company_id'] = $company_id;
          $store_sr['supplier_id'] = $input['supplier_id'];
          $store_sr['customer_id'] = $input['customer_id'];
          $store_sr['qty'] = $input['qty_sl'][$key];
          $store_sr['serial_type'] = $input['serial_type'][$key];
          $store_sr['product_sl'] = $input['product_sl'][$key];
          $store_sr['supplier_invoice'] = $input['supplier_invoice'];
          $store_sr['created_at'] = Carbon::now();
          $result_sr = Product_serial::insert($store_sr);  
        }
      }

      $cart = Session::get('warranty_cart');
      $serial_cart = Session::get('warranty_serial_cart');
      unset($cart);
      unset($serial_cart);
      Session::put('warranty_cart');
      Session::put('warranty_serial_cart');
      Toastr::success('New purchase saved successfully.','Success');
      if ($input['purchase_type'] == 'warranty_stock') {
        return redirect()->route('report.invoice_report');
      }else{
        return redirect()->route('report.repair_stock_report');
      }
    }
    


    // warranty cart clear
    public function warranty_repair_cart_clear(Request $request)
    {
      $warranty_cart = Session::get('warranty_cart');
      $warranty_serial_cart = Session::get('warranty_serial_cart');
      $ewarranty_cart = Session::get('ewarranty_cart');
      $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
      $ewarranty_master_cart = Session::get('ewarranty_master_cart');
      unset($warranty_cart);
      unset($warranty_serial_cart);
      unset($ewarranty_cart);
      unset($ewarranty_serial_cart);
      unset($ewarranty_master_cart);
      Session::put('warranty_cart');
      Session::put('warranty_serial_cart');
      Session::put('ewarranty_cart');
      Session::put('ewarranty_serial_cart');
      Session::put('ewarranty_master_cart');
      return 1;
    }




    // invoice product details function
    public function warranty_repair_invoice_product_details(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::with('supplier')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->first();
      $details = Purchase_detail::with('product')->where('company_id',$company_id)->where('lot_no',$request->lot_no)->get();            
      $employees = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $supplier = Supplier::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->first();
      $supplier_types = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->select('type_id','type_name')->get();
      $factories = Client::where('company_id', $company_id)->orderBy('company_name')->select('customer_id','company_name','location')->get();
      $lot_no = $request->lot_no;

      $ewarranty_master_cart = Session::get('ewarranty_master_cart');
      $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
      $ewarranty_cart = Session::get('ewarranty_cart');
      unset($ewarranty_master_cart);
      unset($ewarranty_cart);
      unset($ewarranty_serial_cart);
      Session::put('ewarranty_master_cart');
      Session::put('ewarranty_cart');
      Session::put('ewarranty_serial_cart');
      if ($master->purchase_type == 'warranty_stock') {
        $supplier_display = "";
        $factory_display = "d-none";
        $supplier_categories = Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $supplier->type_id)->get();
        $suppliers = Supplier::where('company_id', $company_id)->where('category_id', $supplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();        
      }else{
        $supplier_display = "d-none";
        $factory_display = "";
      }

      $result = '';
      $result .= '<div class="col-md-3">                  
          <div class="form-group">
            <label for="elot_no" class="font-weight-bold mb-0">Lot No: </label>
            <input type="text" name="lot_no" id="elot_no" class="form-control" readonly="true" value="'. $lot_no .'" >
          </div>                  
        </div>

        <div class="col-md-3">                  
          <div class="form-group">
            <label for="epurchase_type" class="font-weight-bold mb-0">Stock In Type: </label>
            <select name="purchase_type" id="epurchase_type" class="form-control epurchase_type" onchange="purchase_typef(value)" >
              <option value="">Select stock in type</option>
              <option value="warranty_stock" ';
              if ($master->purchase_type == 'warranty_stock') {
                $result .= 'selected="true"';
              }
              $result .= ' >Warranty Stock In</option>
              <option value="repair_stock" ';
              if ($master->purchase_type == 'repair_stock') {
                $result .= 'selected="true"';
              }
              $result .= ' >Repair Stock In</option>
              <option value="damage_stock" ';
              if ($master->purchase_type == 'damage_stock') {
                $result .= 'selected="true"';
              }
              $result .= ' >Damage Stock In</option>
            </select>
          </div>                  
        </div>

        <div class="col-md-3 ewarranty_section '.$supplier_display.'">
          <div class="form-group ">
            <label for="esupplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="supplier_type_id" id="esupplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)" >
              <option value="">Select Supplier Type</option>';
              if ($master->purchase_type == 'warranty_stock') {
                foreach($supplier_types as $key=>$type){
                  $result .= '<option value="'. $type->type_id .'" ';
                    if ($type->type_id == $supplier->type_id) {
                      $result .= 'selected="true"';
                    }
                  $result .= ' >'. $type->type_name .' </option>';
                }  
              }else{
                foreach($supplier_types as $key=>$type){
                  $result .= '<option value="'. $type->type_id .'" >'. $type->type_name .' </option>';
                }
              }           
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3 ewarranty_section '.$supplier_display.'">
          <div class="form-group ">
            <label for="esupplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="supplier_category_id" id="esupplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>';
              if ($master->purchase_type == 'warranty_stock') {
                foreach($supplier_categories as $key=>$categorys){
                  $result .= '<option value="'. $categorys->category_id .'" ';
                    if ($categorys->category_id == $supplier->category_id) {
                      $result .= 'selected="true"';
                    }
                  $result .= ' >'. $categorys->category_name .' </option>';
                } 
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3 ewarranty_section '.$supplier_display.'">
          <div class="form-group ">
            <label for="esupplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="supplier_id" id="esupplier" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
              <option value="">Select Supplier</option>';
              if ($master->purchase_type == 'warranty_stock') {
                foreach ($suppliers as $key => $value) {
                  $result .= '<option value="'.$value->supplier_id.'" class="text-capitalize" ';
                    if ($value->supplier_id == $master->supplier_id) {
                      $result .= 'selected="true"';
                    }
                  $result .= ' >'.strtolower($value->company_name).' ('.strtolower($value->address).')</option>';
                }
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3 efactory_section '.$factory_display.'">
          <div class="form-group ">
            <label for="ecustomer_id" class="font-weight-bold mb-0">Factory: </label>
            <select name="customer_id" id="ecustomer_id" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
              <option value="">Select factory</option>';
              foreach($factories as $key=>$factory){
                $result .= '<option value="'. $factory->customer_id .'" class="text-capitalize" ';
                  if ($factory->customer_id == $master->customer_id) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. strtolower($factory->company_name) .' ('. strtolower($factory->location) .')</option>';
              }              
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="esupplier_invoice" class="font-weight-bold mb-0">Invoice/Gate Pass No: </label>
              <input type="text" class="form-control" name="supplier_invoice" onblur="edit_supplier_invoice_check()" onClick="this.select();" id="esupplier_invoice" value="'.$master->supplier_invoice.'"  placeholder="Enter invoice/gate pass no" autocomplete="off" >
          </div>
        </div>

        <div class="col-md-3 ">
          <div class="form-group">
            <label for="einvoice_date" class="font-weight-bold mb-0">Invoice/Gate Pass Date: </label>
            <input type="text" name="supplier_invoice_date" id="einvoice_date"   class="date form-control" value="'. date('d-m-Y', strtotime($master->supplier_invoice_date)) .'" placeholder="dd-mm-yyyy" autocomplete="off" >
          </div>
        </div>


        <div class="col-md-3">
          <div class="form-group">
            <label for="estock_in_date" class="font-weight-bold mb-0">Stock In Date: </label>
            <input type="text"  class="date form-control" name="stock_in_date" id="estock_in_date" value="'. date('d-m-Y', strtotime($master->in_stock_date)) .'" placeholder="dd-mm-yyyy" >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="einvoice" class="font-weight-bold mb-0">Invoice/Gate Pass Picture: </label>
            <input type="file"  class="einvoice form-control" id="einvoice" name="invoice"  >
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label for="epurchase_by" class="font-weight-bold mb-0">Purchase By: </label>
            <select name="purchase_by" id="epurchase_by" class="form-control epurchase_by">
              <option value="">Select Employee</option>';
              foreach($employees as $key=>$employee){
                $result .= '<option value="'. $employee->emp_id .'" '; 
                  if ($employee->emp_id == $master->purchase_by) {
                    $result .= 'selected="true"';
                  }
                $result .= ' >'. $employee->first_name .' '. $employee->last_name .'</option>';
              }
            $result .= '</select>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label for="enote" class="font-weight-bold mb-0">Note: </label>
            <input type="text"  class="enote form-control" id="enote" name="note" value="'.$master->note.'"  placeholder="Purchase note.." >
          </div>
        </div>
        
        <div class="col-md-12">
          <table class="table table-striped table-hover">
            <thead class="content-bg-header text-center font-weight-bold">
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Brand</th>
              <th class="align-middle" style="width: 90px;">Qty</th>           
              <th class="align-middle" style="width: 115px;" >Action</th>
            </thead>
            <thead id="edit_cart_result">';   
              foreach($details as $key=> $data){ 
                $id = "'$data->product_id'";               
                $result .= '<tr class="edit_row'. $data->product_id .'"  >
                  <td>
                    <input type="hidden" value="'. $data->product_id .'" class="cart_product" name="product_id[]">';
                    if ($data->product->category_name == 'Inverter'){
                      $result .= $data->product->category_name .'<br>                          
                      Capacity: '. $data->product->sub_cat_name .'<br>';                         
                    }else{
                      $result .= $data->product->sub_cat_name .'<br>';
                    }

                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '. $data->product->product_name ;                    
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '. $data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $data->product->product_name;
                    }elseif($data->product->sub_cat_name !=$data->product->product_name){
                      $result .= $data->product->product_name;
                    }                      
                  $result .= '</td>
                  <td>
                    <input type="hidden" value="'. $data->product->brand_id .'" name="brand_id[]" >
                    <input type="hidden" value="'. $data->product->brand_name .'" name="brand_name[]" >
                    '. $data->product->brand_name .'
                  </td>
                  <td class="px-1" > 
                    <input type="text" value="'. $data->qty .'" class="form-control check_qty text-right px-1"  name="qty[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('.$id.')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('.$id.')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('.$id.')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2">';
                          $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->get();
                          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$data->product_id)->first();
                            foreach($product_serial as $skey=> $serial){
                              $result .= '<input type="text" value="'. $serial->product_sl .'" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">
                              <input type="hidden" value="'. $serial->product_id .'" class="form-control" name="product_sl_id[]">                              
                              <input type="hidden" value="'. $serial->qty .'" name="qty_sl[]">
                              <input type="hidden" value="'. $serial->serial_type .'" name="serial_type[]">';
                            }                            
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle'.$data->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle'.$data->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="'. $location->warehouse->warehouse_name .'" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="'. $location->house_no .'" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="'. $location->room_no .'" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="'. $location->rack_no .'" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>';

              }
            $result .= '</thead>            
          </table>              
        </div>

        <div class="col-md-12 text-right ">
          <div class="bg-secondary p-2 px-2 d-block" >';
            $result .= '<a href="/product/cart_reset"  class="btn btn-red save_cancel mr-2">Cancel</a>';
            if ($request->form_type == 'edit') {
              if ($master->edit_status == 'open') {
                $result .= '<button type="submit" class="btn btn-blue pr_update_btn">Stock In Update</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_update_btn" disabled="true">Stock In Update</span>';
              }              
            }else{
              if ($master->edit_status == 'open') {
                $result .= '<button type="button" class="btn btn-blue pr_delete_btn" onclick="purchaseDeletef()"  >Stock In Delete</button>';
              }else{
                $result .= '<span class="btn btn-blue pr_delete_btn" disabled="true">Stock In Delete</span>';
              }              
            } 
          $result .= '</div>
        </div>';

      if ($request->form_type == 'edit') {
        $product_serial = Product_serial::where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('supplier_id', $master->supplier_id)->get();
        foreach ($product_serial as $key => $data) {
          $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
          $product_sl = $data->product_sl;
          $cid =$data->product_id.''.$product_sl;                
          if (isset($ewarranty_serial_cart[$cid])) {
            $ewarranty_serial_cart[$product_sl]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'qty_sl'=>$data->qty,
              'serial_type'=>$data->serial_type,
            ];                    
            Session::put('ewarranty_serial_cart', $ewarranty_serial_cart);
          }else{
            $ewarranty_serial_cart[$cid]=[                        
              'product_id'=>$data->product_id,
              'product_sl'=>$data->product_sl,
              'qty_sl'=>$data->qty,
              'serial_type'=>$data->serial_type,
            ];
            Session::push('ewarranty_serial_cart',$ewarranty_serial_cart[$cid]);
            Session::put('ewarranty_serial_cart', $ewarranty_serial_cart);
          }
        }

        foreach ($details as $key => $pro) {
          if ($key == 0) {
            if ($master->purchase_type == 'warranty_stock') {
              $type_id = $supplier->type_id;
              $category_id = $supplier->category_id;
            }else{
              $type_id = '';
              $category_id = '';
            }
            $purchase_master = Session::get('ewarranty_master_cart');
            $purchase_master[$master->lot_no] = [
              'purchase_type' => $master->purchase_type,
              'type_id' => $type_id,
              'category_id' => $category_id,
              'supplier_id' => $master->supplier_id,
              'customer_id' => $master->customer_id,
              'lot_no' => $master->lot_no,
              'in_stock_date' => date('d-m-Y', strtotime($master->in_stock_date)),
              'supplier_invoice_date' => date('d-m-Y', strtotime($master->supplier_invoice_date)),
              'supplier_invoice'=>$master->supplier_invoice,             
              'purchase_by'=>$master->purchase_by,              
              'note'=>$master->note,              
              'edit_status'=>$master->edit_status, 
            ];             
            Session::push('ewarranty_master_cart', $purchase_master[$master->lot_no]);
            Session::put('ewarranty_master_cart', $purchase_master);
          }

          $cart = Session::get('ewarranty_cart');
          $product_id = $pro->product_id;  
          $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('lot_no',$master->lot_no)->where('product_id',$pro->product_id)->first();          
          if (!isset($cart[$product_id])) {
            $cart[$product_id]=[
              'product_id'=>$product_id,
              'brand_id'=>$pro->product->brand_id,
              'brand_name'=>$pro->product->brand_name,
              'product_unit'=>$pro->product->product_unit,
              'product_name'=>$pro->product->product_name,
              'sub_cat_name'=>$pro->product->sub_cat_name,
              'category_name'=>$pro->product->category_name,
              'name_type'=>$pro->product->name_type,
              'qty'=>$pro->qty,                           
              'house_name'=>$location->warehouse->warehouse_name,
              'house_no'=>$location->house_no,
              'room_no'=>$location->room_no,
              'rack_no'=>$location->rack_no,
            ];
            Session::push('ewarranty_cart', $cart[$product_id]);
            Session::put('ewarranty_cart', $cart); 
          }
        }
      }
      return $result;
    }



        // warranty purchase update function
    public function warranty_repair_update(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
        $edit_id = Purchase_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
          $edit_id = 100;
        }
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['edit_id'] = $edit_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['customer_id'] = $master->customer_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;    
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_edit_master::insert($store_em);

        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $value) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['edit_id'] = $edit_id;
          $data_ed['product_id'] = $value->product_id;
          $data_ed['supplier_id'] = $value->supplier_id;       
          $data_ed['customer_id'] = $value->customer_id;       
          $data_ed['line_total'] = $value->line_total;
          $data_ed['lot_no'] = $value->lot_no;
          $data_ed['qty'] = $value->qty;
          $data_ed['countdown_qty'] = $value->countdown_qty;
          $data_ed['purchase_price'] = $value->purchase_price;
          $data_ed['status'] = $value->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_edit_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $value->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$value->product_id)->update($data_es);
        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($locatione as $key => $value) {
          $data_el = array();
          $data_el['company_id'] = $company_id;
          $data_el['edit_id'] = $edit_id;
          $data_el['lot_no'] = $value->lot_no;
          $data_el['house_no'] = $value->house_no;
          $data_el['supplier_invoice'] = $value->supplier_invoice;
          $data_el['supplier_id'] = $value->supplier_id;
          $data_el['customer_id'] = $value->customer_id;
          $data_el['room_no'] = $value->room_no;
          $data_el['rack_no'] = $value->rack_no;
          $data_el['product_id'] = $value->product_id;
          $data_el['user_id'] = $value->user_id;
          $data_el['qty'] = $value->qty;
          $data_el['status'] = $value->status;
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_edit_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $value->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $values) {
          $data_er = array();            
          $data_er['product_id'] = $values->product_id;
          $data_er['edit_id'] = $edit_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $values->supplier_id;
          $data_er['customer_id'] = $values->customer_id;
          $data_er['qty'] = $values->qty;
          $data_er['serial_type'] = $values->serial_type;
          $data_er['product_sl'] = $values->product_sl;
          $data_er['supplier_invoice'] = $values->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_edit_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $values->product_id)->where('product_sl', $values->product_sl)->delete();
        }



          ///data update section start
        $update_m = array();
        $update_m['supplier_id'] = $input['supplier_id'];
        $update_m['customer_id'] = $input['customer_id'];
        $update_m['lot_no'] = $lot_no;
        $update_m['supplier_invoice'] = $input['supplier_invoice'];
        $update_m['in_stock_date'] = date_format(date_create($input['stock_in_date']),"Y-m-d");
        $update_m['supplier_invoice_date'] = date_format(date_create($input['supplier_invoice_date']),"Y-m-d");   
        $update_m['net_amount'] = 0;
        $update_m['paid_amount'] = 0;
        $update_m['due_amount'] = 0; 
        $update_m['user_id'] = $user_id;
        $update_m['status'] = 1;
        $update_m['purchase_type'] = $input['purchase_type'];;
        $update_m['purchase_by'] = $input['purchase_by'];
        $update_m['note'] = $input['note'];
        $update_m['edit_status'] = 'open';
        $update_m['checked'] = 0;
        if (isset($input['invoice'])) {
          $image = $request->file('invoice');
          $file_name = $lot_no.'-'.random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $file_name.'.'.$ext;
          $upload_path = "images/purchase_invoice/";
          $image_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {
            $update_m['invoice'] = $image_url;
          }
        }      
        $update_m['updated_at'] = Carbon::now();      
        $result_m = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->update($update_m);             
         
        foreach ($input['product_id'] as $key => $value) {
          /// data insert in purchase details table
          $update_d = array();
          $update_d['company_id'] = $company_id;
          $update_d['product_id'] = $input['product_id'][$key];
          $update_d['supplier_id'] = $input['supplier_id'];
          $update_d['customer_id'] = $input['customer_id'];
          $update_d['purchase_price'] = 0;
          $update_d['actual_price'] = 0;
          $update_d['other_cost'] = 0;
          $update_d['line_total'] = 0;              
          $update_d['lot_no'] = $lot_no;
          $update_d['qty'] = $input['qty'][$key];
          $update_d['countdown_qty'] = $input['qty'][$key];           
          $update_d['status'] = 1;
          $update_d['created_at'] = Carbon::now();
          $result_d = Purchase_detail::insert($update_d);

         /// data insert in product stock table
          $update_s = array();
          $check = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->first();
          if ($check) {
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = ($input['qty'][$key] + $check->qty);
            $update_s['status'] = 1;
            $update_s['updated_at'] = Carbon::now();
            $result_s = Product_stock::where('product_id',$input['product_id'][$key])->where('company_id',$company_id)->update($update_s); 
          }else{
            $update_s['company_id'] = $company_id;
            $update_s['product_id'] = $input['product_id'][$key];
            $update_s['user_id'] = $user_id;
            $update_s['qty'] = $input['qty'][$key];
            $update_s['purchase_price'] = 0;                           
            $update_s['status'] = 1;
            $update_s['created_at'] = Carbon::now();
            $result_s = Product_stock::insert($update_s);
          }


          /// data insert in location table
          $update_l = array();
          $update_l['company_id'] = $company_id;
          $update_l['lot_no'] = $lot_no;
          $update_l['house_no'] = $input['house_no'][$key];
          $update_l['supplier_invoice'] = $input['supplier_invoice'];
          $update_l['supplier_id'] = $input['supplier_id'];
          $update_l['customer_id'] = $input['customer_id'];
          $update_l['room_no'] = $input['room_no'][$key];
          $update_l['rack_no'] = $input['rack_no'][$key];
          $update_l['product_id'] = $input['product_id'][$key];
          $update_l['user_id'] = $user_id;
          $update_l['qty'] = $input['qty'][$key];
          $update_l['status'] = 1;
          $update_l['created_at'] = Carbon::now();
          $result_l = Location_detail::insert($update_l);           
        }

         
        /// data inset in product serail table
        foreach ($input['product_sl'] as $key => $value) {
          $check = Product_serial::where('company_id', $company_id)->where('product_id', $input['product_sl_id'][$key])->where('lot_no', $lot_no)->where('product_sl', $input['product_sl'][$key])->first(); 
          if (!$check) {
            $update_sr = array();            
            $update_sr['product_id'] = $input['product_sl_id'][$key];
            $update_sr['lot_no'] = $lot_no;
            $update_sr['company_id'] = $company_id;
            $update_sr['supplier_id'] = $input['supplier_id'];
            $update_sr['customer_id'] = $input['customer_id'];
            $update_sr['qty'] = $input['qty_sl'][$key];
            $update_sr['serial_type'] = $input['serial_type'][$key];
            $update_sr['product_sl'] = $input['product_sl'][$key];
            $update_sr['supplier_invoice'] = $input['supplier_invoice'];
            $update_sr['created_at'] = Carbon::now();
            $result_sr = Product_serial::insert($update_sr);  
          }
        }

        $ewarranty_serial_cart = Session::get('ewarranty_serial_cart');
        $ewarranty_cart = Session::get('ewarranty_cart');
        $ewarranty_master_cart = Session::get('ewarranty_master_cart');
        unset($ewarranty_serial_cart);
        unset($ewarranty_cart);
        unset($ewarranty_master_cart);
        Session::put('ewarranty_serial_cart');
        Session::put('ewarranty_cart');
        Session::put('ewarranty_master_cart');
        Toastr::success('Purchase updated successfully.','Success');
        if ($master->purchase_type == 'warranty_stock') {
          return redirect()->route('report.invoice_report');
        }else{
          return redirect()->route('report.repair_stock_report');
        }
      }else{
        Toastr::success('Purchase updated fail. Purchase already authorized.','Fail');
        if ($master->purchase_type == 'warranty_stock') {
          return redirect()->route('report.invoice_report');
        }else{
          return redirect()->route('report.repair_stock_report');
        }
      }
    }



      // warranty purchase update function
    public function warranty_repair_delete(Request $request)
    {
      $input = $request->all();       
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->first();
      $lot_no = $input['lot_no'];
      if ($master->edit_status == 'open') {
        // old data insert edit table
          //data insert in purchase edit master table
        $store_em = array();
        $store_em['company_id'] = $company_id;
        $store_em['purchase_by'] = $master->purchase_by;
        $store_em['lot_no'] = $master->lot_no;
        $store_em['supplier_id'] = $master->supplier_id;       
        $store_em['customer_id'] = $master->customer_id;       
        $store_em['supplier_invoice'] = $master->supplier_invoice;
        $store_em['in_stock_date'] = $master->in_stock_date;
        $store_em['req_no'] = $master->req_no;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['supplier_invoice_date'] = $master->supplier_invoice_date;  
        $store_em['lc_no'] = $master->lc_no;
        $store_em['fraight_cost'] = $master->fraight_cost;
        $store_em['cf_agent'] = $master->cf_agent;
        $store_em['currency'] = $master->currency;
        $store_em['currency_rate_bdt'] = $master->currency_rate_bdt;
        $store_em['cf_invoice_no'] = $master->cf_invoice_no;
        $store_em['cf_invoice_date'] = $master->cf_invoice_date;    
        $store_em['cf_invoice'] = $master->cf_invoice;    
        $store_em['net_amount'] = $master->net_amount;
        $store_em['paid_amount'] = $master->paid_amount;
        $store_em['due_amount'] = $master->due_amount;
        $store_em['count'] = $master->count;
        $store_em['status'] = $master->status;
        $store_em['user_id'] = $master->user_id;
        $store_em['purchase_type'] = $master->purchase_type;
        $store_em['invoice'] = $master->invoice;
        $store_em['note'] = $master->note;
        $store_em['checked'] = $master->checked;
        $store_em['checked_user'] = $master->checked_user;
        $store_em['delete_user'] =$user_id;
        $store_em['created_at'] = Carbon::now();
        $result_em = Purchase_delete_master::insert($store_em);
        
        // supplier due check and data inset
        $details = Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($details as $key => $valued) {
          $data_ed = array();
          $data_ed['company_id'] = $company_id;
          $data_ed['product_id'] = $valued->product_id;
          $data_ed['supplier_id'] = $valued->supplier_id;       
          $data_ed['customer_id'] = $valued->customer_id;       
          $data_ed['line_total'] = $valued->line_total;
          $data_ed['lot_no'] = $valued->lot_no;
          $data_ed['qty'] = $valued->qty;
          $data_ed['countdown_qty'] = $valued->countdown_qty;
          $data_ed['purchase_price'] = $valued->purchase_price;
          $data_ed['status'] = $valued->status;
          $data_ed['created_at'] = Carbon::now();
          $result_ed = Purchase_delete_detail::insert($data_ed);
          Purchase_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $valued->product_id)->delete();

          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $valued->product_id)->first();
          if ($stock) {
            $data_es = array();
            $data_es['qty'] = ($stock->qty - $valued->qty);
            if ($data_es['qty'] > 0) {
              $data_es['status'] = 1;
            }else{
              $data_es['status'] = 0;
            }
            $data_es['updated_at'] = Carbon::now();
          }
          Product_stock::where('company_id',$company_id)->where('product_id',$valued->product_id)->update($data_es);

        }
        

        /// data insert in location edit table
        $locatione = Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($locatione as $key => $valuel) {
          $data_el = array();
          $data_el['company_id'] = $company_id;
          $data_el['lot_no'] = $valuel->lot_no;
          $data_el['house_no'] = $valuel->house_no;
          $data_el['supplier_invoice'] = $valuel->supplier_invoice;
          $data_el['supplier_id'] = $valuel->supplier_id;
          $data_el['customer_id'] = $valuel->customer_id;
          $data_el['room_no'] = $valuel->room_no;
          $data_el['rack_no'] = $valuel->rack_no;
          $data_el['product_id'] = $valuel->product_id;
          $data_el['user_id'] = $valuel->user_id;
          $data_el['qty'] = $valuel->qty;
          $data_el['status'] = $valuel->status;
          $data_el['created_at'] = Carbon::now();
          $result_l = Location_delete_detail::insert($data_el);
          Location_detail::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $valuel->product_id)->delete();
        } 

        $seriale = Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->get();
        foreach ($seriale as $key => $values) {
          $data_er = array();            
          $data_er['product_id'] = $values->product_id;
          $data_er['lot_no'] = $input['lot_no'];
          $data_er['company_id'] = $company_id;
          $data_er['supplier_id'] = $values->supplier_id;
          $data_er['customer_id'] = $values->customer_id;
          $data_er['qty'] = $values->qty;
          $data_er['serial_type'] = $values->serial_type;
          $data_er['product_sl'] = $values->product_sl;
          $data_er['supplier_invoice'] = $values->supplier_invoice;
          $data_er['created_at'] = Carbon::now();
          $result_sr = Product_delete_serial::insert($data_er);
          Product_serial::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->where('product_id', $values->product_id)->where('product_sl', $values->product_sl)->delete();
        }
        Purchase_master::where('lot_no', $input['lot_no'])->where('company_id',$company_id)->delete();

        Toastr::success('Purchase deleted successfully.','Success');
        if ($master->purchase_type == 'warranty_stock') {
          return redirect()->route('report.invoice_report');
        }else{
          return redirect()->route('report.repair_stock_report');
        }
        
      }else{
        Toastr::success('Purchase deleted fail. Purchase already authorized.','Fail');
        if ($master->purchase_type == 'warranty_stock') {
          return redirect()->route('report.invoice_report');
        }else{
          return redirect()->route('report.repair_stock_report');
        }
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

    // requisition amount details function
    public function requisitionAmount($req_id,$lot_no)
    {
      $company_id = Auth::user()->company_id;
      if($lot_no <> 'null'){
        $requisition = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$req_id)->first();
        $purchase_amount = Purchase_master::where('company_id',$company_id)->where('req_no',$req_id)->sum('paid_amount');
      }else{
        $requisition = Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$req_id)->first();
        $purchase_amount = Purchase_master::where('company_id',$company_id)->where('lot_no','!=',$lot_no)->where('req_no',$req_id)->sum('paid_amount');
      }
      $data = array(
        'requisitionAmount' => $requisition->net_amount,
        'requisitionPaidAmount' => $requisition->paid_amount,
        'requisitionPurchaseAmount' => $purchase_amount,
        'overPaymentApprove' => $requisition->over_payment_approve,
      );
      return json_encode($data);
    }







}