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
use App\Model\Product_type;
use App\Model\Setting;
use App\Model\Client;
use App\Model\Country;
use App\Model\Purchase_detail;
use App\Model\Quotation_request_master;
use App\Model\Quotation_request_detail;
use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;
use Gate;
use DB;

class QuotationController extends Controller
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
        $tquotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->count();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->count();
        //print_r($invoice);
        $total = ($tquotation + $quotation_d + 1);
        if (strlen($total) == 1) {
            $data['quot_no'] = 'Q-'.date('Ymd').'0'.$total;
        }else{
           $data['quot_no'] = 'Q-'.date('Ymd').''.$total;
        }

        return view('quotation.quotation_create', $data);
    }


    ////search quotation product
    public function search_bill_product(Request $request)
    {        
        $company_id = Auth::user()->company_id;
        $sub_category_id = $request->sub_category_id;
        $brand_id = $request->brand_id;
        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get(); 
        $result = '';
        if (count($data) > 0) {
            foreach ($data as $key => $product) {
               $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product->product_id)->where('countdown_qty','>',0)->avg('actual_price');   
                $min_sell = round($max_price + (($max_price * $product->sell_percentage) / 100));
                if ($min_sell == 0) {
                  $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product->product_id)->latest()->first(); 
                  if ($max_price) {
                    $min_sell = round($max_price->actual_price + (($max_price->actual_price * $product->sell_percentage) / 100));
                  }
                }
                $result .= '<tr>                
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
                        $result .= $product->category_name.'<br>';                        
                      }else{
                        $result .= $product->sub_cat_name.'<br>';
                      }                      

                      if($product->name_type == 'Model'){
                        $result .= 'Model: '.$product->product_name;
                      } elseif($product->name_type == 'Size'){
                        $result .= 'Size: '.$product->product_name;
                      }  elseif($product->name_type == 'Capacity'){
                        $result .= 'Capacity: '.$product->product_name;
                      } else{
                        $result .= $product->product_name;
                      }

                      $result .= '                       
                    </td>
                    <td>
                      <span>'.$product->brand_name.'</span>                       
                    </td>

                    <td>
                      <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)"  id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="'.$min_sell.'" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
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
          $result .= '<tr><td colspan="8">Result empty!!!</td></tr>';
        }
        return $result;
    }


    ///product add cart function
    public function product_add_cart(Request $request)
    {
        $data = $request->all();
        if ($data['edit'] == 'edit') {
            foreach ($data['product_id'] as $key => $value) {
                if ($data['qty'][$key] > 0) {
                    $quotation_edit_cart = Session::get('quotation_edit_cart');
                    $product_id = $data['product_id'][$key];
                    if (isset($quotation_edit_cart[$product_id])) {
                        
                    }else{
                        $quotation_edit_cart[$product_id] = [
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
                        ];

                        Session::push('quotation_edit_cart', $quotation_edit_cart[$product_id]);
                        Session::put('quotation_edit_cart', $quotation_edit_cart);
                        echo '<tr class="hide_row'.$data['product_id'][$key].' " >
                            
                                <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                                <input type="hidden" class="form-control " name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true"> 

                                <td>';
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
                                  <input type="text" class="form-control" name="unit_price[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                                </td>

                                <td>
                                    <input type="text" name="line_total[]" value="'.$data['line_total'][$key].'" class="form-control line_total" readonly="true">
                                </td>

                                <td>
                                  <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Product edit" ></i>
                                </td>
                                  

                            </tr>';
                    }
                }
            }
        }elseif($data['edit'] == 'request'){            
            foreach ($data['product_id'] as $key => $product) {
                if ($data['qty'][$key] > 0) {
                            
                    $request_quotation_cart = Session::get('request_quotation_cart');
                    $product_id = $data['product_id'][$key];
                    if (isset($request_quotation_cart[$product_id])) {
                        
                    }else{
                        $request_quotation_cart[$product_id] = [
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

                        Session::push('request_quotation_cart', $request_quotation_cart[$product_id]);
                        Session::put('request_quotation_cart', $request_quotation_cart);

                        echo '<tr class="hide_row'.$data['product_id'][$key].' " >
                        
                            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true"> 

                            <td>';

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
                              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Product edit" ></i>
                            </td>

                        </tr>';

                    }
                }
            }
        }else{            
            foreach ($data['product_id'] as $key => $product) {
                if ($data['qty'][$key] > 0) {
                            
                    $quotation_cart = Session::get('quotation_cart');
                    $product_id = $data['product_id'][$key];
                    if (isset($quotation_cart[$product_id])) {
                        
                    }else{
                        $quotation_cart[$product_id] = [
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

                        Session::push('quotation_cart', $quotation_cart[$product_id]);
                        Session::put('quotation_cart', $quotation_cart);

                        echo '<tr class="hide_row'.$data['product_id'][$key].' " >
                        
                            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                            <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true"> 

                            <td>';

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
                              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Product edit" ></i>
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
              $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product->product_id)->where('countdown_qty','>',0)->max('actual_price');   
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
                    <input type="hidden" class="form-control min_sell'.$product->product_id.'" name="min_sell" value="'.$min_sell.'" readonly="true"> 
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
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" onblur="min_sellf(id)" >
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
        $quotation_cart = Session::get('quotation_cart');
        $request_quotation_cart = Session::get('request_quotation_cart');
        $quotation_master_cart = Session::get('quotation_master_cart');
        $quotation_edit_cart = Session::get('quotation_edit_cart');
        unset($quotation_cart);
        unset($quotation_master_cart);
        unset($quotation_edit_cart);
        unset($request_quotation_cart);
        Session::put('quotation_cart');
        Session::put('quotation_master_cart');
        Session::put('quotation_edit_cart');
        Session::put('request_quotation_cart');
        return 1;        
    }



    /// product edit function
    public function product_edit(Request $request)
    {   
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $edit = $request->edit;
        $pro = Product::where('company_id', $company_id)->where('product_id', $product_id)->first(); 
        $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $product_id)->where('countdown_qty','>',0)->max('actual_price');   
        $min_sell = round($max_price + (($max_price * $pro->sell_percentage) / 100));
        if ($edit == 'edit') {
          $cart = Session::get('quotation_edit_cart');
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
                        <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" onblur="min_sellf(id)" >
                    </td>
                    <td>
                        <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty" >
                    </td>

                </tr> ';
        }elseif($edit == 'request'){
            $cart = Session::get('request_quotation_cart');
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
                  <input type="hidden"  name="edit" value="request">';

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
                  <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" onblur="min_sellf(id)" >
              </td>
              <td>
                  <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].'" readonly="true">
              </td>

              <td>
                  <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty" >
              </td>
            </tr> ';  
        }else{
            $cart = Session::get('quotation_cart');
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
                  <input type="text" class="form-control buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" onblur="min_sellf(id)" >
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
            $quotation_edit_cart = Session::get('quotation_edit_cart');
            $product_id = $data['product_id'];
            if ($data['qty'] > 0) {         
                $quotation_edit_cart[$product_id] = [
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
                Session::put('quotation_edit_cart', $quotation_edit_cart);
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
                            </td>
                            <td>
                              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'].'" title="Product edit" ></i>
                            </td>';
            }else{
                unset($quotation_edit_cart[$product_id]);
                Session::put('quotation_edit_cart', $quotation_edit_cart);
                echo 0;
            }
        }elseif($data['edit'] == 'request'){
            $request_quotation_cart = Session::get('request_quotation_cart');
            $product_id = $data['product_id'];
            if ($data['qty'] > 0) {         
                $request_quotation_cart[$product_id] = [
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
                Session::put('request_quotation_cart', $request_quotation_cart);
                echo '
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> 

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
                            </td>
                            <td>
                              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'].'" title="Product edit" ></i>
                            </td>';
            }else{
                unset($request_quotation_cart[$product_id]);
                Session::put('request_quotation_cart', $request_quotation_cart);
                echo 0;
            }
        }else{
            $quotation_cart = Session::get('quotation_cart');
            $product_id = $data['product_id'];
            if ($data['qty'] > 0) {         
                $quotation_cart[$product_id] = [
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
                Session::put('quotation_cart', $quotation_cart);
                echo '
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
                            <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> 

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
                            </td>
                            <td>
                              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'].'" title="Product edit" ></i>
                            </td>';
            }else{
                unset($quotation_cart[$product_id]);
                Session::put('quotation_cart', $quotation_cart);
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

    //quotation submit
    public function quotation_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $date = date('Y-m');

        $quotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->get();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = (count($quotation)+count($quotation_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
            $quot_no = 'Q-'.date('Ymd').'0'.$total;
            
        }else{
          $quot_no = 'Q-'.date('Ymd').''.$total;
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
        $data_m['qut_format'] = $data['qut_format'];
        $data_m['format_qty'] = $data['format_qty'];
        $data_m['qut_type'] = $data['qut_type'];
        $data_m['undertable_amount'] = $data['undertable_amount'];
        $data_m['title'] = $data['title'];
        $data_m['qut_date'] = date_format(date_create($data['qut_date']), "Y-m-d");
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = Carbon::now();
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
            $data_d['created_at'] = Carbon::now();
            $result_d = Quotation_detail::insert($data_d);
        }

        if ($result_d && $result_m) {
            $quotation_cart = Session::get('quotation_cart');
            unset($quotation_cart);
            Session::put('quotation_cart');
            Toastr::success('Quotation created successfully.','Success');
            return back();
        }else{
            Toastr::warning('Quotation created fail.','Fail');
            return back();
        }
        
    }


      //request quotation store
    public function request_quotation_store(Request $request)
    {

        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $input = $request->all();
        $date = date('Y-m');
        $quotation = Quotation_master::where('company_id', $company_id)->where('date', $date)->get();
        $quotation_d = Quotation_delete_master::where('company_id', $company_id)->where('date', $date)->get();
        //print_r($invoice);
        $total = (count($quotation)+count($quotation_d)+1);
        $leng = strlen($total);
        if ($leng == 1) {
            $qut_no = 'Q-'.date('Ymd').'0'.$total;
            
        }else{
          $qut_no = 'Q-'.date('Ymd').''.$total;
        }

        /// data insert in quotation master table
        $store_m = array();
        $store_m['qut_no'] = $qut_no;
        $store_m['customer_id'] = $input['customer_id'];
        $store_m['company_id'] = $company_id;
        $store_m['attn_person'] = $input['attn_person'];
        $store_m['cc_person'] = $input['cc_person'];
        $store_m['date'] = date('Y-m');
        $store_m['total_amount'] = $input['total_amount'];
        $store_m['discount'] = $input['discount'];
        $store_m['vat'] = $input['vat'];
        $store_m['vat_amount'] = $input['vat_amount'];
        $store_m['vat_type'] = $input['vat_type'];
        $store_m['grand_amount'] = $input['grand_amount'];
        $store_m['payment_option'] = $input['payment_option'];
        $store_m['delivery_option'] = $input['delivery_option'];
        $store_m['qut_format'] = $input['qut_format'];
        $store_m['format_qty'] = $input['format_qty'];
        $store_m['qut_type'] = $input['qut_type'];
        $store_m['request_id'] = $input['request_id'];
        $store_m['undertable_amount'] = $input['undertable_amount'];
        $store_m['title'] = $input['title'];
        $store_m['qut_date'] = date_format(date_create($input['qut_date']), "Y-m-d");
        $store_m['user_id'] = $user_id;
        $store_m['created_at'] = Carbon::now();
        $store_m['status'] = 'open';
        $result_m = Quotation_master::insert($store_m);        

        /// data insert in quotation details table
        foreach ($input['product_id'] as $key => $value) {
          $data_d = array();
          $data_d['qut_no'] = $qut_no;
          $data_d['company_id'] = $company_id;
          $data_d['customer_id'] = $input['customer_id'];
          $data_d['product_id'] = $input['product_id'][$key];
          $data_d['unit_price'] = $input['unit_price'][$key];
          $data_d['warranty'] = $input['warranty'][$key];
          $data_d['qty'] = $input['qty'][$key];
          $data_d['total_price'] = $input['line_total'][$key];
          $data_d['created_at'] = Carbon::now();
          $result_d = Quotation_detail::insert($data_d);
        }

        if ($result_d && $result_m) {
            Quotation_request_master::where('company_id', $company_id)->where('request_id', $input['request_id'])->update(['status'=>'Prepared', 'updated_at'=>now()]);
            $request_quotation_cart = Session::get('request_quotation_cart');
            unset($request_quotation_cart);
            Session::put('request_quotation_cart');
            Toastr::success('Request Quotation created successfully.','Success');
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
      if (Auth::user()->user_type == 'management') {
        $quotation = Quotation_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('status', 'open')->latest()->get();
      }else{
        $quotation = Quotation_master::where('company_id', $company_id)->where('status', 'open')->where('customer_id', $customer_id)->where('user_id', $user_id)->latest()->get();   
      }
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
        $quotation_master_cart = Session::get('quotation_master_cart');
        $quotation_edit_cart = Session::get('quotation_edit_cart');
        unset($quotation_master_cart);
        unset($quotation_edit_cart);
        Session::put('quotation_master_cart');
        Session::put('quotation_edit_cart');

        $company_id = Auth::user()->company_id;
        $qut_no = $request->qut_no;
        $customer_id = $request->customer_id;
        $result = Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->get();
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->first();

        $quotation_master_cart = Session::get('quotation_master_cart');
        if (isset($quotation_master_cart[$master->qut_no])){

        }else{
            $quotation_master_cart[$master->qut_no] = [
                'qut_no'=>$master->qut_no,
                'customer_id'=>$master->customer_id,
                'attn_person'=>$master->attn_person,
                'cc_person'=>$master->cc_person,
                'customer_id'=>$master->customer_id,
                'total_amount'=>$master->total_amount,
                'vat'=>$master->vat,
                'vat_amount'=>$master->vat_amount,
                'tax'=>$master->tax,
                'tax_amount'=>$master->tax_amount,
                'discount'=>$master->discount,
                'grand_amount'=>$master->grand_amount,
                'payment_option'=>$master->payment_option,
                'delivery_option'=>$master->delivery_option,
                'format_qty'=>$master->format_qty,
                'qut_format'=>$master->qut_format,
                'authorized'=>$master->authorized,
                'request_id'=>$master->request_id,
                'undertable_amount'=>$master->undertable_amount,
                'title'=>$master->title,
                'qut_type'=>$master->qut_type,
                'vat_type'=>$master->vat_type,
                'qut_date'=>date('d-m-Y', strtotime($master->qut_date)),
                'status'=>$master->status,
            ];

            Session::push('quotation_master_cart', $quotation_master_cart[$master->qut_no]);
            Session::put('quotation_master_cart', $quotation_master_cart);
        }
        
        foreach ($result as $key => $value) {
            $quotation_edit_cart = Session::get('quotation_edit_cart');
            $product_id = $value->product_id;
            if (isset($quotation_edit_cart[$product_id])) {
                
            }else{
                $quotation_edit_cart[$product_id] = [
                    'product_id'=>$product_id,
                    'product_name'=>$value->product->product_name,
                    'qty'=>$value->qty,
                    'brand_id'=>$value->product->brand_id,
                    'brand_name'=>$value->product->brand_name,
                    'unit_price'=>$value->unit_price,
                    'line_total'=>$value->total_price,
                    'warranty'=>$value->warranty,                    
                    'name_type'=>$value->product->name_type,
                    'sub_cat_name'=>$value->product->sub_cat_name,
                    'category_name'=>$value->product->category_name,
                ];
                Session::push('quotation_edit_cart', $quotation_edit_cart[$product_id]);
                Session::put('quotation_edit_cart', $quotation_edit_cart);
            }
        }

        return 1;
    }


    public function quotation_update(Request $request)
    {
        $data = $request->all();
        
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $master = Quotation_master::with('products')->where('company_id', $company_id)->where('qut_no', $data['qut_no'])->first();
        $edit_id = Quotation_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
            $edit_id = 100;
        }
        if ($master->status == 'open') {
            /// data insert in quotaion edit master table
            $data_em = array();
            $data_em['qut_no'] = $data['qut_no'];
            $data_em['edit_id'] = $edit_id;
            $data_em['customer_id'] = $master->customer_id;
            $data_em['request_id'] = $master->request_id;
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
            $data_em['qut_format'] = $master->qut_format;
            $data_em['format_qty'] = $master->format_qty;
            $data_em['undertable_amount'] = $master->undertable_amount;
            $data_em['title'] = $master->title;
            $data_em['checked_by'] = $master->checked_by;
            $data_em['qut_date'] = $master->qut_date;
            $data_em['authorized'] = $master->authorized;
            $data_em['user_id'] = $master->user_id;
            $data_em['edit_user'] = $user_id;
            $data_em['created_at'] = $master->created_at;
            $result_em = Quotation_edit_master::insert($data_em);

            /// data insert in quotation edit detail table
            $oldProducts = array();
            foreach ($master->products as $key => $value) { 
              $oldProducts[] = [   
                'qut_no' => $data['qut_no'],
                'edit_id' => $edit_id,
                'company_id' => $company_id,
                'customer_id' => $value->customer_id,
                'product_id' => $value->product_id,
                'unit_price' => $value->unit_price,
                'qty' => $value->qty,
                'warranty' => $value->warranty,
                'total_price' => $value->total_price,
                'created_at' => $value->created_at,
              ];                
            }
            Quotation_edit_detail::insert($oldProducts);
            Quotation_detail::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->delete();

            // data update section 
            $data_m = array();
            $data_m['customer_id'] = $data['customer_id'];
            $data_m['attn_person'] = $data['attn_person'];
            $data_m['cc_person'] = $data['cc_person'];
            $data_m['total_amount'] = $data['total_amount'];
            $data_m['vat'] = $data['vat'];
            $data_m['vat_amount'] = $data['vat_amount'];
            $data_m['request_id'] = $data['request_id'];
            $data_m['vat_type'] = $data['vat_type'];
            $data_m['discount'] = $data['discount'];
            $data_m['grand_amount'] = $data['grand_amount'];        
            $data_m['payment_option'] = $data['payment_option'];
            $data_m['delivery_option'] = $data['delivery_option'];
            $data_m['qut_format'] = $data['qut_format'];
            $data_m['format_qty'] = $data['format_qty'];
            $data_m['undertable_amount'] = $data['undertable_amount'];
            $data_m['title'] = $data['title'];
            $data_m['checked_by'] = null;
            $data_m['authorized'] = null;
            $data_m['qut_type'] = $data['qut_type'];
            $data_m['user_id'] = $user_id;
            $data_m['updated_at'] = now();
            $result_m = Quotation_master::where('company_id', $company_id)->where('qut_no', $data['qut_no'])->update($data_m);

            $productUpdate = array();
            foreach ($data['product_id'] as $key => $value) {
              $productUpdate[] = [
                'qut_no' => $data['qut_no'],
                'company_id' => $company_id,
                'customer_id' => $data['customer_id'],
                'product_id' => $data['product_id'][$key],
                'unit_price' => $data['unit_price'][$key],
                'qty' => $data['qty'][$key],
                'total_price' => $data['line_total'][$key],
                'warranty' => $data['warranty'][$key],
                'created_at' => now(),
              ];
            }
            $result_d = Quotation_detail::insert($productUpdate);
            if ($result_d && $result_m) {
                $quotation_master_cart = Session::get('quotation_master_cart');
                $quotation_edit_cart = Session::get('quotation_edit_cart');
                unset($quotation_master_cart);
                unset($quotation_edit_cart);
                Session::put('quotation_master_cart');
                Session::put('quotation_edit_cart');
                if (isset($data['request_id']) ) {
                  if ($data['request_id'] == $master->request_id) {
                    Quotation_request_master::where('company_id', $company_id)->where('request_id', $data['request_id'])->update(['status' => 'Prepared']);
                  }else{
                    Quotation_request_master::where('company_id', $company_id)->where('request_id', $master->request_id)->update(['status' => 'Pending']);
                    Quotation_request_master::where('company_id', $company_id)->where('request_id', $data['request_id'])->update(['status' => 'Prepared']);
                  }
                }
                Toastr::success('Quotation updated successfully.','Updated');
                return back();
            }else{
                Toastr::warning('Quotation updated fail.','Fail');
                return back();
            }
        }else{
            $quotation_master_cart = Session::get('quotation_master_cart');
            $quotation_edit_cart = Session::get('quotation_edit_cart');
            unset($quotation_master_cart);
            unset($quotation_edit_cart);
            Session::put('quotation_master_cart');
            Session::put('quotation_edit_cart');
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
        $details = Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->get();
        $result = '';
        if ($master->status == 'locked') {
          $result .= '<h5 class="font-weight-bold p-2 text-right mb-2 text-danger">This Quotation is Locked.</h5>';
        }
        $result .= '<div class="row">
          <div class="col-md-6">
            <div class="form-group ">
              <label for="dattt" class="font-weight-bold mb-0">Kind Attn Person:</label>
              <input type="text" name="kind_attn_person" id="dattt" value="'.$master->attn_person.'" class="form-control" readonly="true" >
              <input type="hidden" name="qut_no"  class="form-control"  value="'.$master->qut_no.'" readonly="">
              <input type="hidden" name="customer_id"  class="form-control"  value="'.$master->customer_id.'" readonly="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group ">
              <label for="dccc" class="font-weight-bold mb-0">CC Person:</label>
              <input type="text" name="cc_person" value="'.$master->cc_person.'" id="dccc" class="form-control" readonly="true" >
            </div>
          </div>
        </div>
        <div class="row">   
          <div class="col-md-12 ">               
            <table class="table table-hover table-striped table-responsive  mb-0" >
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
                  $result .= '<tr class="hide_row'.$data->product_id.' " >
                      <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data->product_id.'" readonly="true"> 
                      <td>';
                        if ( $data->product->category_name == 'Inverter') {
                              $result .=  $data->product->category_name.'<br>';
                          }else{
                            $result .=  $data->product->sub_cat_name.'<br>';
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
                        <span>'.$data->product->brand_name.'</span>                       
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
              $result .= '</tbody>        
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
                    <select name="vat_type"  class="form-control font-weight-bold " style="width: 160px; float: right;" >
                      <option value="vat_on_total"'; 
                        if ($master->vat_type == 'vat_on_total') {
                            $result .= 'selected';
                        }
                        $result .=' >Vat on Total %</option>
                      <option value="vat_on_product"'; 
                        if ($master->vat_type == 'vat_on_product') {
                            $result .= 'selected';
                        }
                        $result .=' >Vat on Product %</option>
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
                  <select name="payment_option"  class="form-control epayment_option" >
                    <option value="'.$master->payment_option.'">'.$master->payment->payment.'</option>                        
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Delivery Option: </label>
                  <select name="delivery_option"  class="form-control edelivery_option" >
                    <option value="'.$master->delivery_option.'">'.$master->delivery->delivery.'</option>
                  </select>
                </div>
              </div>
            </div>
          </div>';           
          if($master->status == 'open'){
              $result .= '<div class="col-md-12 bg-secondary text-right ">
              <button type="button" class="btn btn-primary enter_btn my-2 " onclick="quotationDeletef()" >Quotation Delete</button>
            </div>';
          }
        $result .= '</div>';      
      return $result;  
    }


      /// quotation delete submit function
    public function quotation_delete_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;        
        $qut_no = $request->qut_no;
        $customer_id = $request->customer_id;
        $user_id = Auth::user()->emp_id;
        $master = Quotation_master::with('products')->where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->first();       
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
            $data_dm['request_id'] = $master->request_id;
            $data_dm['vat_amount'] = $master->vat_amount;
            $data_dm['qut_type'] = $master->qut_type;
            $data_dm['vat_type'] = $master->vat_type;
            $data_dm['discount'] = $master->discount;
            $data_dm['grand_amount'] = $master->grand_amount;
            $data_dm['payment_option'] = $master->payment_option;
            $data_dm['delivery_option'] = $master->delivery_option;
            $data_dm['qut_format'] = $master->qut_format;
            $data_dm['format_qty'] = $master->format_qty;
            $data_dm['undertable_amount'] = $master->undertable_amount;
            $data_dm['title'] = $master->title;
            $data_dm['qut_date'] = $master->qut_date;
            $data_dm['checked_by'] = $master->checked_by;
            $data_dm['authorized'] = $master->authorized;
            $data_dm['user_id'] = $master->user_id;
            $data_dm['delete_user'] = $user_id;
            $data_dm['created_at'] = $master->created_at;
            $data_dm['updated_at'] = now();
            $result_dm = Quotation_delete_master::insert($data_dm);        

            /// data insert in quotation edit detail table
            $oldProducts = array();
            foreach ($master->products as $key => $value) {            
              $oldProducts[] = [
                'qut_no' => $qut_no,
                'company_id' => $company_id,
                'customer_id' => $value->customer_id,
                'product_id' => $value->product_id,
                'unit_price' => $value->unit_price,
                'qty' => $value->qty,
                'total_price' => $value->total_price,
                'warranty' => $value->warranty,
                'created_at' => $value->created_at,
                'updated_at' => now(),
              ];                
            }
            Quotation_delete_detail::insert($oldProducts);
            Quotation_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('qut_no', $qut_no)->delete();
            $delete_m = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->where('customer_id', $customer_id)->delete();

            if ($delete_m) {
              if (isset($master->request_id)) {
                Quotation_request_master::where('company_id', $company_id)->where('request_id', $master->request_id)->update(['status' => 'Pending']);
              }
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
            echo '<tr>                
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> 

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
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty[]" value="" class="form-control warranty" >
                    </td>
                    <td>
                      <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$product->product_id.'"> Manual </button>

                      <!-- manual bill modal start-->
                      <div class="modal fade" id="manual_details'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                   
                    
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
                                        <input type="text" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                      </div>
                                    </div>


                                    <div class="col-md-3 ">
                                        <div class="form-group">
                                          <label for="">Product Brand:</label>
                                          <input type="text" value="'.$product->brand_name.'" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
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
                                          <input type="text" class="form-control ml_origin" name="ml_origin[]" autocomplete="off" >
                                        </div>
                                    </div>

                                    <div class="col-md-12 ">
                                        <div class="form-group">
                                          <label for="">Description:</label>
                                          <textarea class="form-control ml_description " id="description'.$product->product_id.'" name="ml_description[]"  cols="100%" rows="10">'.$name.'</textarea>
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
                        <!-- manul quotation modal end-->
                      
                    </td>
                      
                </tr>';
            }
            
        }else{
            echo '<tr><td colspan="8">Result empty!!!</td></tr>';
        }
    }



    //// single product search
    public function single_manual_product_search(Request $request)
    {       
        
        $sub_category_id = $request->sub_cat_id;
        $brand_id = $request->brand_id;
        $product = $request->product;
        $company_id = Auth::user()->company_id;

        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->where('product_name','LIKE','%'.$product.'%')->get();
              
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
            echo '<tr>                
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> 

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
                      <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
                    </td>

                    <td>
                        <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                    </td>

                    <td>
                        <input type="text" name="warranty[]" value="" class="form-control warranty" >
                    </td>
                    <td>
                      <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$product->product_id.'"> Manual </button>

                      <!-- manual bill modal start-->
                      <div class="modal fade" id="manual_details'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                   
                    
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
                                        <input type="text" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                      </div>
                                    </div>


                                    <div class="col-md-3 ">
                                        <div class="form-group">
                                          <label for="">Product Brand:</label>
                                          <input type="text" value="'.$product->brand_name.'" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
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
                                          <input type="text" class="form-control ml_origin" name="ml_origin[]" autocomplete="off" >
                                        </div>
                                    </div>

                                    <div class="col-md-12 ">
                                        <div class="form-group">
                                          <label for="">Description:</label>
                                          <textarea class="form-control ml_description " id="description'.$product->product_id.'" name="ml_description[]"  cols="100%" rows="10">'.$name.'</textarea>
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
                        <!-- manul quotation modal end-->
                      
                    </td>
                      
                </tr>';
            }
            
        }else{
            echo '<tr><td colspan="8">Result empty!!!</td></tr>';
        }
    }


    // request quotation select function
    public function request_quotation_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $request_quotation = '';
      $quotations = Quotation_request_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where(DB::raw('LOWER(quotation_request_masters.status)'),'pending')->get();
      $customer = Client::where('customer_id', $customer_id)->where('company_id', $company_id)->select('attn_name','cc_name')->first();
      if (count($quotations)>0) { 
        $request_quotation .= '<option value="" >Select request quotation</option>';      
        foreach ($quotations as $key => $quotation) {
          $request_quotation .= '<option value="'.$quotation->request_id.'" >'.$quotation->request_id.'</option>';
        }
      }else{
        $request_quotation .= '<option value="" >Request not found!!!</option>';
      }

      $data = array( 
          "request_quotation" => $request_quotation,
          "attn_name" => $customer->attn_name,
          "cc_name" => $customer->cc_name,
      );  
      echo json_encode($data);
    }


    // request quotation product function
    public function request_quotation_product(Request $request)
    {   
      $company_id = Auth::user()->company_id;
      $request_id = $request->request_id;    
      $products = Quotation_request_detail::with('product')->where('company_id', $company_id)->where('request_id', $request_id)->get();
      $result = '';
      $result .='<table class="table table-hover table-striped mt-2 mb-0"  >
        <thead class="font-weight-bold bg-primary">              
          <th>Product</th>
          <th>Brand</th>
          <th>Qty</th>          
          <th>Unit Price</th>
          <th>Total Price</th>
          <th>Warranty</th>                 
        </thead>
        <tbody id="request_cart_result">';
        foreach ($products as $key => $data) {
          $max_price = Purchase_detail::where('company_id',$company_id)->where('product_id', $data->product_id)->max('actual_price');   
          $min_sell = round($max_price + (($max_price * $data->product->sell_percentage) / 100));
          $result .= '<tr>                
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data->product->product_id.'" readonly="true">                     
              <input type="hidden" class="form-control product_name'.$data->product->product_id.'" name="product_name[]" value="'.$data->product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$data->product->product_id.'" name="brand_name[]" value="'.$data->product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$data->product->product_id.'" name="brand_id[]" value="'.$data->product->brand_id.'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$data->product->product_id.'" name="name_type[]" value="'.$data->product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$data->product->product_id.'" name="category_name[]" value="'.$data->product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$data->product->product_id.'" name="sub_cat_name[]" value="'.$data->product->sub_cat_name.'" readonly="true"> 
              <input type="hidden" class="form-control min_sell'.$data->product->product_id.'" name="min_sell[]" value="'.$min_sell.'" readonly="true"> 
              
              <td>';
                if ($data->product->category_name == 'Inverter') {
                    $result .= $data->product->category_name.'<br>';                        
                }else{
                  $result .= $data->product->sub_cat_name.'<br>';
                }                      

                if($data->product->name_type == 'Model'){
                      $result .= 'Model: '.$data->product->product_name;
                }elseif($data->product->name_type == 'Size'){
                  $result .= 'Size: '.$data->product->product_name;
                }elseif($data->product->name_type == 'Capacity'){
                  $result .= 'Capacity: '.$data->product->product_name;
                }else{
                  $result .= $data->product->product_name;
                }

              $result .= '</td>
              <td>
                <span>'.$data->product->brand_name.'</span>                       
              </td>

              <td>
                <input type="text" class="form-control qty buy_qty'.$data->product->product_id.'" name="qty[]" value="'.$data->qty.'" onkeyup="buy_qtyf(id)"  id="'.$data->product->product_id.'" onClick="this.select();" autocomplete="off" >
              </td>

              <td>
                <input type="text" class="form-control buy_price buy_price'.$data->product->product_id.'" name="unit_price[]" value="'.$data->unit_price.'" onkeyup="buy_pricef(id)" id="'.$data->product->product_id.'" onClick="this.select();" onblur="min_sellf(id)" autocomplete="off" >
              </td>

              <td>
                  <input type="text" name="line_total[]" value="'.$data->total_price.'" class="form-control line_total'.$data->product->product_id.'" readonly="true">
              </td>

              <td>
                  <input type="text" name="warranty[]" value="'.$data->warranty.'" class="form-control warranty" >
              </td> 
          </tr>';
        }
        $result .= '</tbody>        
      </table> 
      <button type="button" class="btn btn-primary float-right requst_cancel_btn  mb-3 mr-3"  onclick="request_add_cartf()">Add to Quotation</button>
      <button type="button" class="btn btn-danger float-right mr-1 requst_enter_btn  mb-3 mr-2 "  onclick="request_cancelf()">Cancel</button>'; 

      return $result;     
    }




}
