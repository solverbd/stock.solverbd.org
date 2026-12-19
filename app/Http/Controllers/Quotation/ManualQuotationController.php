<?php

namespace App\Http\Controllers\Quotation;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Product;
use App\Model\Product_view;;
use App\Model\Quotation_master;
use App\Model\Quotation_edit_master;
use App\Model\Quotation_delete_master;
use App\Model\Quotation_detail;
use App\Model\Quotation_edit_detail;
use App\Model\Quotation_delete_detail;
use App\Model\Quotation_manual_detail;
use App\Model\Product_type;
use App\Model\Warehouse;
use App\Model\Brand;
use App\Model\Setting;
use App\Model\Category;
use App\Model\Sub_category;
use App\Model\Client;
use App\Model\Country;
use App\Model\Purchase_detail;
use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
class ManualQuotationController extends Controller
{
    
    public function create()
    {
        $company_id = Auth::user()->company_id;
         $data = [];
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['setting'] = Setting::where('company_id', $company_id)->get();      
        $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
        $data['country'] = Country::all();
        $date = date('Y-m');        
        $tquotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->get();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = (count($tquotation)+count($quotation_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
            $data['quot_no'] = 'Q-'.date('Y').''.date('m').''.date('d').'0'.$total;
            
        }else{
           $data['quot_no'] = 'Q-'.date('Y').''.date('m').''.date('d').''.$total;
        }

        return view('quotation.quotation_create', $data);
    }



        ////search manual quotation product
    public function search_manual_product(Request $request)
    {
        
        $company_id = Auth::user()->company_id;
        $sub_category_id = $request->sub_category_id;
        $brand_id = $request->brand_id;

        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
              
        if (count($data) > 0) {
            foreach ($data as $key => $product) {
                if (strtolower($product->name_type) == 'model') {
                  $model = $product->product_name; 
                }else{
                  $model = '';
                }

                if (strtolower($product->category_name) == 'inverter') {
                  $name = $product->category_name; 
                }else{
                  $name = $product->sub_cat_name;
                }

                $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product->product_id)->max('actual_price');   
                $min_sell = round($max_price + (($max_price * $product->sell_percentage) / 100));

            echo '<tr>                
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> 
                    <input type="hidden" class="form-control min_sell'.$product->product_id.'" name="min_sell[]" value="'.$min_sell.'" readonly="true"> 
                    <td>';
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

                      echo '                       
                    </td>
                    <td>
                      <span>'.$product->brand_name.'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)"  id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="'.$min_sell.'"  onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty[]" value="" class="form-control warranty" >
                    </td>
                </tr>';
            }
            
        }else{
            echo '<tr><td colspan="8">Result empty!!!</td></tr>';
        }
    }


    ///product add cart function
    public function product_add_cart(Request $request)
    {
        $data = $request->all();
        if ($data['edit'] == 'edit') {
            foreach ($data['product_id'] as $key => $value) {
                if ($data['qty'][$key] > 0) {
                    $mquotation_edit_cart = Session::get('mquotation_edit_cart');
                    $product_id = $data['product_id'][$key];
                    if (isset($mquotation_edit_cart[$product_id])) {
                        
                    }else{
                        $mquotation_edit_cart[$product_id] = [
                            'product_id'=>$product_id,
                            'product_name'=>$data['product_name'][$key],
                            'qty'=>$data['qty'][$key],
                            'brand_id'=>$data['brand_id'][$key],
                            'brand_name'=>$data['brand_name'][$key],
                            'unit_price'=>$data['unit_price'][$key],
                            'line_total'=>$data['line_total'][$key],
                            'warranty'=>$data['warranty'][$key],
                            'name_type'=>$data['name_type'][$key],
                            'sub_cat_name'=>$data['sub_cat_name'][$key],
                            'category_name'=>$data['category_name'][$key],
                            'ml_type' => '',
                            'ml_brand' => '',
                            'ml_model' => '',
                            'ml_origin' => '',
                            'ml_description' => '',
                        ];

                        Session::push('mquotation_edit_cart', $mquotation_edit_cart[$product_id]);
                        Session::put('mquotation_edit_cart', $mquotation_edit_cart);
                        echo '<tr class="hide_row'.$data['product_id'][$key].' " >
                            
                                <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true"> 

                                <td onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Click for edit">';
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
                                    echo  $data['product_name'][$key];
                                  }


                                  if( $data['name_type'][$key] == 'Model'){
                                $model = $data['product_name'][$key];
                              }else{
                                $model = '';
                              }

                              if( $data['category_name'][$key] == 'Inverter') {
                                $name = $data['category_name'][$key];                          
                              }else{
                                $name = $data['sub_cat_name'][$key];
                              }

                                echo '</td>
                                <td>
                                  <span>'.$data['brand_name'][$key].'</span>                       
                                </td>

                                <td>
                                  <input type="text" class="form-control " name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                                </td>

                                <td>
                                    <input type="text" name="warranty[]" value="'.$data['warranty'][$key].'" class="form-control warranty" readonly="true" >
                                </td>

                                <td>
                                  <input type="text" class="form-control " name="unit_price[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                                </td>

                                <td>
                                    <input type="text" name="line_total[]" value="'.$data['line_total'][$key].'" class="form-control line_total" readonly="true">
                                </td>

                                <td>
                            <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$data['product_id'][$key].'"> Manual </button>

                            <!-- manual bill modal start-->
                            <div class="modal fade" id="manual_details'.$data['product_id'][$key].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                         
                          
                              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalCenterTitle">Manual Product Details</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                      
                                      <div class="row" >
                                          <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Type:</label>
                                              <input type="text" value="" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                            </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Brand:</label>
                                                <input type="text" value="'.$data['brand_name'][$key].'" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
                                              </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Model:</label>
                                                <input type="text" value="'.$model.'" class="form-control ml_model" name="ml_model[]" autocomplete="off" >
                                              </div>
                                          </div>

                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Country Origin:</label>
                                                <input type="text" class="form-control ml_origin" value="" name="ml_origin[]" autocomplete="off" >
                                              </div>
                                          </div>

                                          <div class="col-md-12 ">
                                              <div class="form-group">
                                                <label for="">Description:</label>
                                                <textarea class="form-control ml_description " id="description'.$data['product_id'][$key].'" name="ml_description[]"  cols="100%" rows="10">'.$name.'</textarea>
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
                              <!-- manual quotation modal end-->
                            
                          </td>
                                  

                            </tr>';
                    }
                }
            }
        }else{            
            foreach ($data['product_id'] as $key => $product) {
                if ($data['qty'][$key] > 0) {
                    
                    $mquotation_cart = Session::get('mquotation_cart');
                    $product_id = $data['product_id'][$key];
                    if (isset($mquotation_cart[$product_id])) {
                        
                    }else{
                        $mquotation_cart[$product_id] = [
                            'product_id'=>$data['product_id'][$key],
                            'product_name'=>$data['product_name'][$key],
                            'qty'=>$data['qty'][$key],
                            'brand_id'=>$data['brand_id'][$key],
                            'brand_name'=>$data['brand_name'][$key],
                            'unit_price'=>$data['unit_price'][$key],
                            'line_total'=>$data['line_total'][$key],
                            'warranty'=>$data['warranty'][$key],
                            'name_type'=>$data['name_type'][$key],
                            'sub_cat_name'=>$data['sub_cat_name'][$key],
                            'category_name'=>$data['category_name'][$key],
                        ];

                        Session::push('mquotation_cart', $mquotation_cart[$product_id]);
                        Session::put('mquotation_cart', $mquotation_cart);

                        echo '<tr class="hide_row'.$data['product_id'][$key].' " >
                        
                            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true"> 

                            <td onclick="product_editf(id)" id="'.$data['product_id'][$key].'" >';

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


                            if( $data['name_type'][$key] == 'Model'){
                                $model = $data['product_name'][$key];
                            }else{
                                $model = '';
                            }

                            if ( $data['category_name'][$key] == 'Inverter') {
                              $name = $data['category_name'][$key];                          
                            }else{
                              $name = $data['sub_cat_name'][$key];
                            }


                                                     
                            echo '</td>
                            <td>
                              <span>'.$data['brand_name'][$key].'</span>                       
                            </td>

                            <td>
                              <input type="text" class="form-control " name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                            </td>

                            <td>
                                <input type="text" name="warranty[]" value="'.$data['warranty'][$key].'" class="form-control warranty" readonly="true" >
                            </td>

                            <td>
                              <input type="text" class="form-control " name="unit_price[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                            </td>

                            <td>
                                <input type="text" name="line_total[]" value="'.$data['line_total'][$key].'" class="form-control line_total" readonly="true">
                            </td>

                        <td>
                          <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$data['product_id'][$key].'"> Manual </button>

                          <!-- manual bill modal start-->
                          <div class="modal fade" id="manual_details'.$data['product_id'][$key].'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                       
                        
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Manual Product Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    
                                    <div class="row" >
                                        <div class="col-md-3 ">
                                          <div class="form-group">
                                            <label for="">Product Type:</label>
                                            <input type="text" value="" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                          </div>
                                        </div>


                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Brand:</label>
                                              <input type="text" value="'.$data['brand_name'][$key].'" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
                                            </div>
                                        </div>


                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Model:</label>
                                              <input type="text" value="'.$model.'" class="form-control ml_model" name="ml_model[]" autocomplete="off" >
                                            </div>
                                        </div>

                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Country Origin:</label>
                                              <input type="text" class="form-control ml_origin" value="" name="ml_origin[]" autocomplete="off" >
                                            </div>
                                        </div>

                                        <div class="col-md-12 ">
                                            <div class="form-group">
                                              <label for="">Description:</label>
                                              <textarea class="form-control ml_description " id="description'.$data['product_id'][$key].'" name="ml_description[]"  cols="100%" rows="10">'.$name.'</textarea>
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
                            <!-- manual quotation modal end-->
                          
                        </td>

                        </tr>';

                    }
                }
            }
        }
    }


    //// single product search
    public function single_product_search(Request $request)
    {
        
        
        $sub_category_id = $request->sub_cat_id;
        $brand_id = $request->brand_id;
        $product = $request->product;
        $company_id = Auth::user()->company_id;

        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->where('product_name','LIKE','%'.$product.'%')->get();

        if (count($data) > 0) {
            foreach ($data as $key => $product) {
              $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product->product_id)->max('actual_price');   
              $min_sell = round($max_price + (($max_price * $product->sell_percentage) / 100));
              echo '<tr>                
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 

                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> 
                    <input type="hidden" class="form-control min_sell'.$product->product_id.'" name="min_sell[]" value="'.$min_sell.'" readonly="true"> 
                    <td>';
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

                      echo '                      
                    </td>
                    <td>
                      <span>'.$product->brand_name.'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)"  id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty[]" value="" class="form-control warranty" >
                    </td>
                      


                </tr>';
            }
        }else{
            echo '<tr><td colspan="5">Result empty!!!</td></tr>';
        }
    }


     ////clear function
    public function clear_all(Request $request)
    {
        $mquotation_cart = Session::get('mquotation_cart');
        $mquotation_master_cart = Session::get('mquotation_master_cart');
        $mquotation_edit_cart = Session::get('mquotation_edit_cart');
        unset($mquotation_cart);
        unset($mquotation_master_cart);
        unset($mquotation_edit_cart);
        Session::put('mquotation_cart');
        Session::put('mquotation_master_cart');
        Session::put('mquotation_edit_cart');
        echo 1;        
    }


    /// product edit function
    public function product_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $edit = $request->edit;
        $pro = Product::where('company_id', $company_id)->where('product_id', $product_id)->first(); 
        $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product_id)->max('actual_price');   
        $min_sell = round($max_price + (($max_price * $pro->sell_percentage) / 100));
        if ($edit == 'edit') {
            $cart = Session::get('mquotation_edit_cart');
            $product = $cart[$product_id];      
            
            echo '<tr>
                    <td>
                        <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
                        <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
                        <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
                        <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control min_sell'.$product_id.'" name="min_sell" value="'.$min_sell.'" readonly="true"> 
                        <input type="hidden"  name="edit" value="edit">';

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
                        '.$product['brand_name'].'
                    </td>
                    <td>
                        <input type="text" class="form-control qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)"  id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                    </td>
                    <td>
                        <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
                    </td>
                    <td>
                        <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty" >
                    </td>

                </tr> ';
        }else{
            $cart = Session::get('mquotation_cart');
            $product = $cart[$product_id];      
            
            echo '<tr>
                    <td>
                        <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
                        <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
                        <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
                        <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control min_sell'.$product_id.'" name="min_sell" value="'.$min_sell.'" readonly="true"> 
                        <input type="hidden"  name="edit" value="">';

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
                        '.$product['brand_name'].'
                    </td>
                    <td>
                        <input type="text" class="form-control qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)"  id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
                    </td>
                    <td>
                        <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
                    </td>
                    <td>
                        <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty" >
                    </td>

                </tr> ';  
        }
        
         
    }





    public function product_cart_update(Request $request)
    {
        $data = $request->all();
        if ($data['edit'] == 'edit') {
            $mquotation_edit_cart = Session::get('mquotation_edit_cart');
            $product_id = $data['product_id'];
            if ($data['qty'] > 0) {         
                $mquotation_edit_cart[$product_id] = [
                    'product_id'=>$data['product_id'],
                    'product_name'=>$data['product_name'],
                    'qty'=>$data['qty'],
                    'brand_id'=>$data['brand_id'],
                    'brand_name'=>$data['brand_name'],
                    'unit_price'=>$data['unit_price'],
                    'line_total'=>$data['line_total'],
                    'warranty'=>$data['warranty'],
                    'name_type'=>$data['name_type'],
                    'sub_cat_name'=>$data['sub_cat_name'],
                    'category_name'=>$data['category_name'],
                ];
                Session::put('mquotation_edit_cart', $mquotation_edit_cart);
                echo '<td>
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
                        <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_id[]" value="'.$data['brand_id'].'" readonly="true">';

                          if ( $data['category_name'] == 'Inverter') {
                              echo  $data['category_name'].'<br>';                          
                          }else{
                            echo  $data['sub_cat_name'].'<br>';
                          }
                          

                          if( $data['name_type'] == 'Model'){
                                echo 'Model: '. $data['product_name'];
                          }                          
                          elseif( $data['name_type'] == 'Size'){
                            echo 'Size: '. $data['product_name'];
                          }                          
                          elseif( $data['name_type'] == 'Capacity'){
                            echo 'Capacity: '. $data['product_name'];
                          }
                              
                          else{
                            echo  $data['product_name'];
                          }                      
                        echo '</td>
                    <td>
                      <span>'.$data['brand_name'].'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control " name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="warranty[]" value="'.$data['warranty'].'" class="form-control warranty" readonly="true">
                    </td>

                    <td>
                      <input type="text" class="form-control " name="unit_price[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="line_total[]" value="'.$data['line_total'].'" class="form-control line_total" readonly="true">
                    </td>';
            }else{
                unset($mquotation_edit_cart[$product_id]);
                Session::put('mquotation_edit_cart', $mquotation_edit_cart);
                echo 0;
            }
        }else{
            $mquotation_cart = Session::get('mquotation_cart');
            $product_id = $data['product_id'];
            if ($data['qty'] > 0) {         
                $mquotation_cart[$product_id] = [
                    'product_id'=>$data['product_id'],
                    'product_name'=>$data['product_name'],
                    'qty'=>$data['qty'],
                    'brand_id'=>$data['brand_id'],
                    'brand_name'=>$data['brand_name'],
                    'unit_price'=>$data['unit_price'],
                    'line_total'=>$data['line_total'],
                    'warranty'=>$data['warranty'],
                    'name_type'=>$data['name_type'],
                    'sub_cat_name'=>$data['sub_cat_name'],
                    'category_name'=>$data['category_name'],
                ];
                Session::put('mquotation_cart', $mquotation_cart);
                echo '
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> 

                           <td>';
                                  if ( $data['category_name'] == 'Inverter') {
                                      echo  $data['category_name'].'<br>';                          
                                  }else{
                                    echo  $data['sub_cat_name'].'<br>';
                                  }
                                  

                                  if( $data['name_type'] == 'Model'){
                                        echo 'Model: '. $data['product_name'];
                                  }                          
                                  elseif( $data['name_type'] == 'Size'){
                                    echo 'Size: '. $data['product_name'];
                                  }                          
                                  elseif( $data['name_type'] == 'Capacity'){
                                    echo 'Capacity: '. $data['product_name'];
                                  }
                                      
                                  else{
                                    echo  $data['product_name'];
                                  }                      
                                echo '</td>
                            <td>
                              <span>'.$data['brand_name'].'</span>                       
                            </td>

                            <td>
                              <input type="text" class="form-control " name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
                            </td>

                            <td>
                                <input type="text" name="warranty[]" value="'.$data['warranty'].'" class="form-control warranty" readonly="true">
                            </td>

                            <td>
                              <input type="text" class="form-control " name="unit_price[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
                            </td>

                            <td>
                                <input type="text" name="line_total[]" value="'.$data['line_total'].'" class="form-control line_total" readonly="true">
                            </td>';
            }else{
                unset($mquotation_cart[$product_id]);
                Session::put('mquotation_cart', $mquotation_cart);
                echo 0;
            }
        }
        
    }


    ////
    public function customer_info(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $customer_id = $request->customer_id;
        $customer = Client::where('customer_id', $customer_id)->where('company_id', $company_id)->first();
        echo json_encode($customer);
    }


    ////quotation submit
    public function quotation_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $created_at = Carbon::now()->toDateTimeString();

        $date = date('Y-m');
        $quotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->get();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = (count($quotation)+count($quotation_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
            $quot_no = 'Q-'.date('Y').''.date('m').''.date('d').'0'.$total;
            
        }else{
          $quot_no = 'Q-'.date('Y').''.date('m').''.date('d').''.$total;
        }

        /// data insert in quotation master table
        $data_m = array();
        $data_m['qut_no'] = $quot_no;
        $data_m['customer_id'] = $data['customer_id'];
        $data_m['company_id'] = $company_id;
        $data_m['attn_person'] = $data['attn_person'];
        $data_m['cc_person'] = $data['cc_person'];
        $data_m['date'] = date('Y-m');
        $data_m['total_amount'] = $data['total_amount'];
        $data_m['discount'] = $data['discount'];
        $data_m['vat'] = $data['vat'];
        $data_m['vat_amount'] = $data['vat_amount'];
        $data_m['vat_type'] = $data['vat_type'];
        $data_m['grand_amount'] = $data['grand_amount'];
        $data_m['payment_option'] = $data['payment_option'];
        $data_m['delivery_option'] = $data['delivery_option'];
        $data_m['qut_type'] = $data['qut_type'];
        $data_m['title'] = $data['title'];
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = $created_at;
        $data_m['status'] = 'open';
        $result_m = Quotation_master::insert($data_m);

        /// data insert in quotation details table
        foreach ($data['product_id'] as $key => $value) {
            $data_d = array();
            $data_d['qut_no'] = $quot_no;
            $data_d['company_id'] = $company_id;
            $data_d['customer_id'] = $data['customer_id'];
            $data_d['product_id'] = $data['product_id'][$key];
            $data_d['unit_price'] = $data['unit_price'][$key];
            $data_d['warranty'] = $data['warranty'][$key];
            $data_d['qty'] = $data['qty'][$key];
            $data_d['total_price'] = $data['line_total'][$key];
            $data_d['created_at'] = $created_at;
            $result_d = Quotation_detail::insert($data_d);


            $data_md = array();
            $data_md['qut_no'] = $quot_no;
            $data_md['company_id'] = $company_id;
            $data_md['customer_id'] = $data['customer_id'];
            $data_md['product_id'] = $data['product_id'][$key];
            $data_md['type'] = $data['ml_type'][$key];
            $data_md['brand'] = $data['ml_brand'][$key];
            $data_md['model'] = $data['ml_model'][$key];
            $data_md['origin'] = $data['ml_origin'][$key];
            $data_md['description'] = $data['ml_description'][$key];
            $data_md['user_id'] = $user_id;
            $data_md['created_at'] = $created_at;
            $result_md = Quotation_manual_detail::insert($data_md);

        }


        if ($result_d && $result_m) {
            $mquotation_cart = Session::get('mquotation_cart');
            unset($mquotation_cart);
            Session::put('mquotation_cart');
            Toastr::success('Quotation created successfully.','Success');
            return back();
        }else{
            Toastr::warning('Quotation created fail.','Fail');
            return back();
        }
        
    }




    public function quotation_select(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $customer_id = $request->customer_id;
        $user_id = Auth::user()->emp_id;
        $quotation = Quotation_master::where('company_id', $company_id)->where('customer_id', $customer_id)->latest()->where('user_id', $user_id)->get();
        if (count($quotation) > 0) {
            echo '<option value="">Select Quotation</option>';
            foreach ($quotation as $key => $value) {
                echo '<option value="'.$value->qut_no.'" >'.$value->qut_no.'</option>';
            }
        }
    }


    /// quotation product select
    public function quotation_product(Request $request)
    {
        $mquotation_master_cart = Session::get('mquotation_master_cart');
        $mquotation_edit_cart = Session::get('mquotation_edit_cart');
        unset($mquotation_master_cart);
        unset($mquotation_edit_cart);
        Session::put('mquotation_master_cart');
        Session::put('mquotation_edit_cart');


        $company_id = Auth::user()->company_id;
        $qut_no = $request->qut_no;
        $customer_id = $request->customer_id;
        $result = Quotation_detail::with('product','manual')->where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->get();
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->first();
        $mquotation_master_cart = Session::get('mquotation_master_cart');

        if (isset($mquotation_master_cart[$master->qut_no])){

        }else{
            $mquotation_master_cart[$master->qut_no] = [
                'qut_no'=>$master->qut_no,
                'customer_id'=>$master->customer_id,
                'attn_person'=>$master->attn_person,
                'cc_person'=>$master->cc_person,
                'customer_id'=>$master->customer_id,
                'total_amount'=>$master->total_amount,
                'vat'=>$master->vat,
                'vat_amount'=>$master->vat_amount,
                'discount'=>$master->discount,
                'grand_amount'=>$master->grand_amount,
                'payment_option'=>$master->payment_option,
                'delivery_option'=>$master->delivery_option,
                'authorized'=>$master->authorized,
                'title'=>$master->title,
                'qut_type'=>$master->qut_type,
                'vat_type'=>$master->vat_type,
                'title'=>$master->title,
                'status'=>$master->status,
            ];

            Session::push('mquotation_master_cart', $mquotation_master_cart[$master->qut_no]);
            Session::put('mquotation_master_cart', $mquotation_master_cart);
        }
        
        foreach ($result as $key => $value) {

            $mquotation_edit_cart = Session::get('mquotation_edit_cart');
            $product_id = $value->product_id;
            if (isset($mquotation_edit_cart[$product_id])) {
                
            }else{
                $mquotation_edit_cart[$product_id] = [
                    'product_id'=>$product_id,
                    'product_name'=>$value->product->product_name,
                    'qty'=>$value->qty,
                    'brand_id'=>$value->product->brand_id,
                    'brand_name'=>$value->product->brand->brand_name,
                    'unit_price'=>$value->unit_price,
                    'line_total'=>$value->total_price,
                    'warranty'=>$value->warranty,                    
                    'name_type'=>$value->product->name_type,
                    'sub_cat_name'=>$value->product->sub_category->sub_cat_name,
                    'category_name'=>$value->product->sub_category->category->category_name,
                    'ml_type' => $value->manual->type,
                'ml_brand' => $value->manual->brand,
                'ml_model' => $value->manual->model,
                'ml_origin' => $value->manual->origin,
                'ml_description' => $value->manual->description,
                ];

                Session::push('mquotation_edit_cart', $mquotation_edit_cart[$product_id]);
                Session::put('mquotation_edit_cart', $mquotation_edit_cart);
            }

        }

        echo 1;
    }


    public function quotation_update(Request $request)
    {
        $data = $request->all();
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->first();
        $edit_id = Quotation_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
            $edit_id = 100;
        }
        if ($master->status == 'open') {
            $created_at = Carbon::now()->toDateTimeString();
            /// data insert in quotaion edit master table
            $data_em = array();
            $data_em['qut_no'] = $data['qut_no'];
            $data_em['edit_id'] = $edit_id;
            $data_em['customer_id'] = $master->customer_id;
            $data_em['company_id'] = $company_id;
            $data_em['attn_person'] = $master->attn_person;
            $data_em['cc_person'] = $master->cc_person;
            $data_em['date'] = $master->date;
            $data_em['total_amount'] = $master->total_amount;
            $data_em['vat'] = $master->vat;
            $data_em['vat_amount'] = $master->vat_amount;
            $data_em['qut_type'] = $master->qut_type;
            $data_em['vat_type'] = $master->vat_type;
            $data_em['discount'] = $master->discount;
            $data_em['grand_amount'] = $master->grand_amount;
            $data_em['payment_option'] = $master->payment_option;
            $data_em['delivery_option'] = $master->delivery_option;
            $data_em['checked_by'] = $master->checked_by;
            $data_em['authorized'] = $master->authorized;
            $data_em['title'] = $master->title;
            $data_em['user_id'] = $master->user_id;
            $data_em['edit_user'] = $user_id;
            $data_em['created_at'] = $created_at;
            $result_em = Quotation_edit_master::insert($data_em);


            /// data insert in quotation edit detail table
            $details = Quotation_detail::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->get();
            foreach ($details as $key => $value) {            
                $data_ed = array();
                $data_ed['qut_no'] = $data['qut_no'];
                $data_ed['edit_id'] = $edit_id;
                $data_ed['company_id'] = $company_id;
                $data_ed['customer_id'] = $value->customer_id;
                $data_ed['product_id'] = $value->product_id;
                $data_ed['unit_price'] = $value->unit_price;
                $data_ed['qty'] = $value->qty;
                $data_ed['warranty'] = $value->warranty;
                $data_ed['total_price'] = $value->total_price;
                $data_ed['created_at'] = $created_at;
                $result_ed = Quotation_edit_detail::insert($data_ed);

                Quotation_detail::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->where('product_id', $value->product_id)->delete();

                Quotation_manual_detail::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->where('product_id', $value->product_id)->delete();
            }

            $data_m = array();
            $data_m['customer_id'] = $data['customer_id'];
            $data_m['attn_person'] = $data['attn_person'];
            $data_m['cc_person'] = $data['cc_person'];
            $data_m['total_amount'] = $data['total_amount'];
            $data_m['vat'] = $data['vat'];
            $data_m['vat_amount'] = $data['vat_amount'];
            $data_m['vat_type'] = $data['vat_type'];
            $data_m['discount'] = $data['discount'];
            $data_m['grand_amount'] = $data['grand_amount'];        
            $data_m['payment_option'] = $data['payment_option'];
            $data_m['delivery_option'] = $data['delivery_option'];
            $data_m['title'] = $data['title'];
            $data_m['checked_by'] = null;
            $data_m['authorized'] = null;
            $data_m['qut_type'] = $data['qut_type'];
            $data_m['user_id'] = $user_id;
            $data_m['updated_at'] = $created_at;
            $result_m = Quotation_master::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->update($data_m);

            foreach ($data['product_id'] as $key => $value) {
                $data_d = array();
                $data_d['qut_no'] = $data['qut_no'];
                $data_d['company_id'] = $company_id;
                $data_d['customer_id'] = $data['customer_id'];
                $data_d['product_id'] = $data['product_id'][$key];
                $data_d['unit_price'] = $data['unit_price'][$key];
                $data_d['qty'] = $data['qty'][$key];
                $data_d['total_price'] = $data['line_total'][$key];
                $data_d['warranty'] = $data['warranty'][$key];
                $data_d['created_at'] = $created_at;
                $result_d = Quotation_detail::insert($data_d);

                $data_md = array();
              $data_md['qut_no'] = $data['qut_no'];
              $data_md['company_id'] = $company_id;
              $data_md['customer_id'] = $data['customer_id'];
              $data_md['product_id'] = $data['product_id'][$key];
              $data_md['type'] = $data['ml_type'][$key];
              $data_md['brand'] = $data['ml_brand'][$key];
              $data_md['model'] = $data['ml_model'][$key];
              $data_md['origin'] = $data['ml_origin'][$key];
              $data_md['description'] = $data['ml_description'][$key];
              $data_md['user_id'] = $user_id;
              $data_md['created_at'] = $created_at;
              $result_md = Quotation_manual_detail::insert($data_md);
            }

            if ($result_d && $result_m) {
                $mquotation_master_cart = Session::get('mquotation_master_cart');
                $mquotation_edit_cart = Session::get('mquotation_edit_cart');
                unset($mquotation_master_cart);
                unset($mquotation_edit_cart);
                Session::put('mquotation_master_cart');
                Session::put('mquotation_edit_cart');
                Toastr::success('Quotation updated successfully.','Updated');
                return back();
            }else{
                Toastr::warning('Quotation updated fail.','Fail');
                return back();
            }
        }else{
            $mquotation_master_cart = Session::get('mquotation_master_cart');
            $mquotation_edit_cart = Session::get('mquotation_edit_cart');
            unset($mquotation_master_cart);
            unset($mquotation_edit_cart);
            Session::put('mquotation_master_cart');
            Session::put('mquotation_edit_cart');
            Toastr::warning('Quotation updated fail.','Updated');
            return back();
        }

    }



            /// quotation delete function
    public function quotation_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $qut_no = $request->qut_no;
        $customer_id = $request->customer_id;
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->first();
        $details = Quotation_detail::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->get();
        
        echo '<div class="col-md-12  p-3">';
            if ($master->status == 'locked') {
                echo '<span class="font-weight-bold p-2 text-right mb-2 text-danger">This Quotation is Locked.</span>';
            }

            echo '<div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Quotation No:</label>
                  <div class="col-sm-8">
                    <input type="text" name="qut_no"  class="form-control" id="staticEmail" value="'.$master->qut_no.'" readonly="">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
                  <div class="col-sm-8">
                    <select name="customer_id" id="" class="form-control">
                      <option value="'.$master->customer_id.'">'.$master->factory->company_name.',&nbsp;'.$master->factory->location.'</option>                      
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Kind Attn Person:</label>
                  <div class="col-sm-8">
                    <input type="text" name="kind_attn_person" value="'.$master->attn_person.'" class="form-control show_attn_person" readonly="true" >
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">CC Person:</label>
                  <div class="col-sm-8">
                    <input type="text" name="cc_person" value="'.$master->cc_person.'" class="form-control show_cc_person" readonly="true" >
                  </div>
                </div>
              </div>

              

            </div>
        </div>';

        echo '<div class="row mt-2 edit_section">
           
             
              <div class="col-md-12  ">
               
                <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
                  <thead class="font-weight-bold bg-primary">
                  
                    <th>Product</th>
                    <th>Brand</th>
                    <th >Qty</th>
                    <th>Warranty</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                    
                  </thead>
                  <tbody id="edit_cart_result">';                   
                    foreach($details as $key => $data){
                      
                      echo '<tr class="hide_row'.$data->product_id.' " >
                      
                          <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data->product_id.'" readonly="true"> 
                          

                          <td>';
                            if ( $data->product->sub_category->category->category_name == 'Inverter') {
                                  echo  $data->product->sub_category->category->category_name.'<br>';                          
                              }else{
                                echo  $data->product->sub_category->sub_cat_name.'<br>';
                              }
                              

                              if( $data->product->name_type == 'Model'){
                                    echo 'Model: '. $data->product->product_name;
                              }                          
                              elseif( $data->product->name_type == 'Size'){
                                echo 'Size: '. $data->product->product_name;
                              }                          
                              elseif( $data->product->name_type == 'Capacity'){
                                echo 'Capacity: '. $data->product->product_name;
                              }
                                  
                              else{
                                echo  $data->product->product_name;
                              }                     
                          echo '</td>
                          <td>
                            <span>'.$data->product->brand->brand_name.'</span>                       
                          </td>

                          <td>
                            <input type="text" class="form-control qty buy_qty'.$data->product_id.'" name="qty[]" value="'.$data->qty.'" readonly="true" autocomplete="off" >
                          </td>
                          <td>
                              <input type="text" name="warranty[]" value="'.$data->warranty.'" class="form-control warranty" readonly="true">
                          </td>

                          <td>
                            <input type="text" class="form-control buy_price buy_price'.$data->product_id.'" name="unit_price[]" value="'.$data->unit_price.'" readonly="true" autocomplete="off" >
                          </td>

                          <td>
                              <input type="text" name="line_total[]" value="'.$data->total_price.'" class="form-control line_total" readonly="true">
                          </td>


                      </tr>';
                    }                  
                echo '</tbody>
            
                  <tbody>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Total Amount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" name="total_amount"  value="'.$master->total_amount.'" class="form-control " readonly="true" >
                      </td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Discount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" name="discount" value="'.$master->discount.'" class="form-control" >
                      </td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">
                        <select name="vat_type" id="" class="form-control font-weight-bold " style="width: 160px; float: right;" >
                          <option value="vat_on_total"'; 
                            if ($master->vat_type == 'vat_on_total') {
                                echo 'selected';
                            }
                            echo' >Vat on Total %</option>
                          <option value="vat_on_product"'; 
                            if ($master->vat_type == 'vat_on_product') {
                                echo 'selected';
                            }
                            echo' >Vat on Product %</option>
                        </select>
                      </td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" value="'.$master->vat.'" name="vat_tax" class="form-control " >
                      </td>
                    </tr>
                    
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" value="'.$master->grand_amount.'" name="grand_amount" class="form-control " readonly="true">
                      </td>
                    </tr>
                  </tbody>
                </table>             
              </div>
              <div class="col-md-12 mt-2 ">
                <div class="row">                 
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="" class="font-weight-bold">Select Payment Option: </label>
                      <select name="payment_option" id="" class="form-control epayment_option" >
                        <option value="'.$master->payment_option.'">'.$master->payment->payment.'</option>                        
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="" class="font-weight-bold">Select Delivery Option: </label>
                      <select name="delivery_option" id="" class="form-control edelivery_option" >
                        <option value="'.$master->delivery_option.'">'.$master->delivery->delivery.'</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>';           
              if($master->status == 'open'){
                echo '<div class="col-4 offset-8 ">
                <button type="submit" class="btn btn-primary enter_btn btn-sm mb-3 float-right" >Delete</button>
              </div>';
            }
      
        echo '</div>';


        
    }


      /// quotation delete submit function
    public function quotation_delete_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;        
        $qut_no = $request->qut_no;
        $customer_id = $request->customer_id;
        $user_id = Auth::user()->emp_id;
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->first();
       
       if ($master->status == 'open') {
            $created_at = Carbon::now()->toDateTimeString();
            /// data insert in quotaion edit master table
            $data_dm = array();
            $data_dm['qut_no'] = $qut_no;
            $data_dm['customer_id'] = $master->customer_id;
            $data_dm['company_id'] = $company_id;
            $data_dm['attn_person'] = $master->attn_person;
            $data_dm['cc_person'] = $master->cc_person;
            $data_dm['date'] = $master->date;
            $data_dm['total_amount'] = $master->total_amount;
            $data_dm['vat'] = $master->vat;
            $data_dm['vat_amount'] = $master->vat_amount;
            $data_dm['qut_type'] = $master->qut_type;
            $data_dm['vat_type'] = $master->vat_type;
            $data_dm['title'] = $master->title;
            $data_dm['discount'] = $master->discount;
            $data_dm['grand_amount'] = $master->grand_amount;
            $data_dm['payment_option'] = $master->payment_option;
            $data_dm['delivery_option'] = $master->delivery_option;
            $data_dm['checked_by'] = $master->checked_by;
            $data_dm['authorized'] = $master->authorized;
            $data_dm['user_id'] = $master->user_id;
            $data_dm['delete_user'] = $user_id;
            $data_dm['created_at'] = $created_at;
            $result_dm = Quotation_delete_master::insert($data_dm);        

            /// data insert in quotation edit detail table
            $details = Quotation_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('qut_no', $qut_no)->get();
            foreach ($details as $key => $value) {            
                $data_dd = array();
                $data_dd['qut_no'] = $qut_no;
                $data_dd['company_id'] = $company_id;
                $data_dd['customer_id'] = $value->customer_id;
                $data_dd['product_id'] = $value->product_id;
                $data_dd['unit_price'] = $value->unit_price;
                $data_dd['qty'] = $value->qty;
                $data_dd['total_price'] = $value->total_price;
                $data_dd['warranty'] = $value->warranty;
                $data_dd['created_at'] = $created_at;
                $result_dd = Quotation_delete_detail::insert($data_dd);
                $delete = Quotation_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('qut_no', $qut_no)->where('product_id', $value->product_id)->delete();
            }

            $delete_m = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->delete();

            if ($delete_m) {
                Toastr::success('Quotation deleted successfully','Success');
                return back();
            }else{
                Toastr::warning('Quotation deleted fail','Fail');
                return back();
            }
        }else{
            Toastr::warning('Quotation deleted fail','Fail');
            return back();
        }
    }



      // manual quotation create function
    public function manual_quotationcreate()
    {
        $company_id = Auth::user()->company_id;
         $data = [];
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['setting'] = Setting::where('company_id', $company_id)->get();      
        $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
        $data['country'] = Country::all();
        $date = date('Y-m');        
        $tquotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->get();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = (count($tquotation)+count($quotation_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
            $data['quot_no'] = 'Q-'.date('Y').''.date('m').''.date('d').'0'.$total;
            
        }else{
           $data['quot_no'] = 'Q-'.date('Y').''.date('m').''.date('d').''.$total;
        }

        return view('quotation.manual_quotation_create', $data);
    }





}
