<?php

namespace App\Http\Controllers\Requisition;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Bill_detail;
use App\Model\Product_view;;
use App\Model\Requisition_master;
use App\Model\Requisition_edit_master;
use App\Model\Requisition_delete_master;
use App\Model\Requisition_detail;
use App\Model\Requisition_edit_detail;
use App\Model\Requisition_delete_detail;
use App\Model\Product_type;
use App\Model\Warehouse;
use App\Model\Bill_master;
use App\Model\Bill_product_serial;
use App\Model\Brand;
use App\Model\Challan_master;
use App\Model\Setting;
use App\Model\Client;
use App\Model\Quotation_master;
use App\Model\Quotation_detail;
use App\Model\Employee;
use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;

class RequisitionController extends Controller
{

    public function create()
    {        
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['setting'] = Setting::where('company_id', $company_id)->get();      
      $data['Product_type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      $data['employees'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $date = date('Y-m');        
      $trequisition = Requisition_master::where('company_id', $company_id)->where('count', $date)->count();
      $requisition_d = Requisition_delete_master::where('company_id', $company_id)->where('count', $date)->count();        
      $total = ($trequisition+$requisition_d+1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['req_no'] = 'R-'.date('Ymd').'0'.$total;            
      }else{
        $data['req_no'] = 'R-'.date('Ymd').''.$total;
      }
      return view('requisition.requisition_create', $data);
    }



    ////search requisition product
    public function search_product(Request $request)
    {     
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $products = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
      $result = '';
      if (count($products)) {
        foreach ($products as $key => $product) {   
          $id = "'$product->product_id'";           
          $result .= '<tr>   
            <td> '.$product->product_id.' </td>
            <td>
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
              <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true">';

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
              $result .= $product->description.'</td>
            <td>
              <span>'.$product->brand_name.'</span>                       
            </td>
            <td>
              <input type="text" class="form-control text-right qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf('.$id.')"   onClick="this.select();" autocomplete="off" >
            </td>
            <td>
              <input type="text" class="form-control text-right buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>
            <td>
              <input type="text" class="form-control text-right discount discount'.$product->product_id.'" name="discount[]" value="0" onkeyup="discountf('.$id.')"  onClick="this.select();" autocomplete="off" >
            </td>
            <td>
              <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.' text-right" readonly="true">
            </td>
            <td>
              <input type="text" class="form-control text-right warranty warranty'.$product->product_id.'" name="warranty[]" placeholder="Product warranty"  onClick="this.select();" autocomplete="off" >
            </td>
          </tr>';
        }          
      }else{
        $result .= '<tr><td colspan="8">Product not found!!!</td></tr>';
      }
      return $result;
    }


    ///product add cart function
    public function product_add_cart(Request $request)
    {
      $data = $request->all();
      $result = '';
      if ($data['form_type'] == 'edit') {
        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key] > 0) {
            $requisition_edit_cart = Session::get('requisition_edit_cart');
            $product_id = $data['product_id'][$key];
            if (!isset($requisition_edit_cart[$product_id])) {
              $requisition_edit_cart[$product_id] = [
                'product_id'=>$product_id,
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'unit_price'=>$data['unit_price'][$key],
                'discount'=>$data['discount'][$key],
                'total_discount'=>($data['discount'][$key] * $data['qty'][$key]),
                'line_total'=>$data['line_total'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
                'warranty'=>$data['warranty'][$key],
              ];

              Session::push('requisition_edit_cart', $requisition_edit_cart[$product_id]);
              Session::put('requisition_edit_cart', $requisition_edit_cart);
              $id = "'$product_id'";
              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " >
                <td>
                  <span>'.$data['product_id'][$key].'</span>                       
                </td>
                <td>
                  <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true">'; 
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
                  <input type="text" class="form-control text-right " name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" class="form-control text-right " name="unit_price[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" class="form-control text-right" name="discount[]" value="'.$data['discount'][$key].'" readonly="true" autocomplete="off" >
                  <input type="hidden" class="total_discount" value="'.($data['discount'][$key] * $data['qty'][$key]).'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" name="line_total[]" value="'.$data['line_total'][$key].'" class="form-control text-right line_total" readonly="true">
                </td> 
                <td>
                  <input type="text" name="warranty[]" value="'.$data['warranty'][$key].'" class="form-control warranty" readonly="true">
                </td>

                <td class="px-1">
                  <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('.$id.')" ></i>
                  <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('.$id.')" ></i>
                </td>
              </tr>';
            }
          }
        }
      }else{            
        foreach ($data['product_id'] as $key => $product) {
          if ($data['qty'][$key] > 0) {                  
            $requisition_cart = Session::get('requisition_cart');
            $product_id = $data['product_id'][$key];
            if (!isset($requisition_cart[$product_id])) {
              $requisition_cart[$product_id] = [
                'product_id'=>$data['product_id'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'unit_price'=>$data['unit_price'][$key],
                'discount'=>$data['discount'][$key],
                'total_discount'=>($data['discount'][$key] * $data['qty'][$key]),
                'line_total'=>$data['line_total'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
                'warranty'=>$data['warranty'][$key],
              ];
              Session::push('requisition_cart', $requisition_cart[$product_id]);
              Session::put('requisition_cart', $requisition_cart);
              $id = "'$product_id'";
              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " >
                <td>
                  <span>'.$data['product_id'][$key].'</span>                       
                </td>
                <td>
                  <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true">'; 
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
                  <input type="text" class="form-control text-right" name="qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" class="form-control text-right " name="unit_price[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" class="form-control text-right" name="discount[]" value="'.$data['discount'][$key].'" readonly="true" autocomplete="off" >
                  <input type="hidden" class="total_discount" value="'.($data['discount'][$key] * $data['qty'][$key]).'" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <input type="text" name="line_total[]" value="'.$data['line_total'][$key].'" class="form-control text-right line_total" readonly="true">
                </td>
                <td>
                  <input type="text" class="form-control" name="warranty[]" value="'.$data['warranty'][$key].'"   readonly="true" >
                </td>
                <td class="px-1">
                  <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('.$id.')" ></i>
                  <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('.$id.')" ></i>
                </td>                
              </tr>';
            }
          }
        }
      }
      return $result;
    }

    /// product edit function
    public function product_edit(Request $request)
    {
      $product_id = $request->product_id;     
      $form_type = $request->form_type;
      $result = '';
      if ($form_type == 'edit') {
        $cart = Session::get('requisition_edit_cart');
        $product = $cart[$product_id];
        $id = "'{$product['product_id']}'";
        $result .= '<tr>
          <td> '.$product['product_id'].' </td>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> ';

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
          <td>
            '.$product['brand_name'].'
          </td>
          <td>
            <input type="text" class="form-control qty text-right buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control buy_price text-right buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef('.$id.')" onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right discount discount'.$product['product_id'].'" name="discount" value="'.$product['discount'].'" onkeyup="discountf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control text-right line_total'.$product['product_id'].'" readonly="true">
          </td>          
          <td>
            <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty'.$product['product_id'].'" >
          </td>
        </tr> ';              
      }else{
        $cart = Session::get('requisition_cart');
        $product = $cart[$product_id];
        $id = "'{$product['product_id']}'";
        $result .= '<tr>
          <td> '.$product['product_id'].' </td>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true"> ';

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
            <input type="text" class="form-control qty text-right buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control buy_price text-right buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef('.$id.')" onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right discount discount'.$product['product_id'].'" name="discount" value="'.$product['discount'].'" onkeyup="discountf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control text-right line_total'.$product['product_id'].'" readonly="true">
          </td>          
          <td>
            <input type="text" name="warranty" value="'.$product['warranty'].'" class="form-control warranty'.$product['product_id'].'">
          </td>
        </tr> ';
      }        
      return $result;   
    }

    // product remove function
    public function product_remove(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      if ($request->form_type == 'edit') {
        $bill = Bill_detail::where('company_id',$company_id)->where('req_no',$request->req_no)->where('product_id',$product_id)->first();
        if ($bill) {
          return 0;
        }else{
          $requisition_cart = Session::get('requisition_edit_cart');
          unset($requisition_cart[$product_id]);
          Session::put('requisition_edit_cart', $requisition_cart);
          return 1;
        }        
      }else{
        $requisition_cart = Session::get('requisition_cart');
        unset($requisition_cart[$product_id]);
        Session::put('requisition_cart', $requisition_cart);
        return 1;
      }      
    }

    // product cart update function
    public function product_cart_update(Request $request)
    {
      $data = $request->all();
      $result = '';
      if ($data['form_type'] == 'edit') {
        $requisition_cart = Session::get('requisition_edit_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {       
          $requisition_cart[$product_id] = [
          'product_id'=>$data['product_id'],
          'product_name'=>$data['product_name'],
          'qty'=>$data['qty'],
          'brand_id'=>$data['brand_id'],
          'brand_name'=>$data['brand_name'],
          'unit_price'=>$data['unit_price'],
          'discount'=>$data['discount'],
          'total_discount'=>($data['discount'] * $data['qty']),
          'line_total'=>$data['line_total'],
          'name_type'=>$data['name_type'],
          'sub_cat_name'=>$data['sub_cat_name'],
          'category_name'=>$data['category_name'],
          'warranty'=>$data['warranty'],
        ];
        Session::put('requisition_edit_cart', $requisition_cart);
        $id = "'$product_id'";
        $result .= '<td>
            <span>'.$data['product_id'].'</span>                       
          </td>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true">';
            if ( $data['category_name'] == 'Inverter') {
              $result .=  $data['category_name'].'<br>                       
              Capacity: '. $data['category_name'].'<br>';                          
            }else{
              $result .=  $data['sub_cat_name'].'<br>';
            }
            if( $data['name_type'] == 'Model'){
              $result .= 'Model: '. $data['product_name'];
            }                          
            elseif( $data['name_type'] == 'Size'){
              $result .= 'Size: '. $data['product_name'];
            }                          
            elseif( $data['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $data['product_name'];
            } else{
              $result .=  $data['product_name'];
            }                      
          $result .= '</td>
          <td>
            <span>'.$data['brand_name'].'</span>                       
          </td>
          <td>
            <input type="text" class="form-control qty text-right " name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control buy_price text-right " name="unit_price[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right" name="discount[]" value="'.$data['discount'].'" readonly="true" autocomplete="off" >
            <input type="hidden" class="total_discount" value="'.($data['discount'] * $data['qty']).'" readonly="true" autocomplete="off" >
          </td>
          <td>
            <input type="text" name="line_total[]" value="'.$data['line_total'].'" class="form-control text-right line_total" readonly="true">
          </td>
          <td>
            <input type="text" name="warranty[]" value="'.$data['warranty'].'" class="form-control warranty" readonly="true">
          </td>
          <td class="px-1">
            <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('.$id.')" ></i>
            <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('.$id.')" ></i>
          </td>';
        }else{
          unset($requisition_cart[$product_id]);
          Session::put('requisition_edit_cart', $requisition_cart);
          $result .= 0;
        }
      }else{
        $requisition_cart = Session::get('requisition_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {       
          $requisition_cart[$product_id] = [
          'product_id'=>$data['product_id'],
          'product_name'=>$data['product_name'],
          'qty'=>$data['qty'],
          'brand_id'=>$data['brand_id'],
          'brand_name'=>$data['brand_name'],
          'unit_price'=>$data['unit_price'],
          'discount'=>$data['discount'],
          'total_discount'=>($data['discount'] * $data['qty']),
          'line_total'=>$data['line_total'],
          'name_type'=>$data['name_type'],
          'sub_cat_name'=>$data['sub_cat_name'],
          'category_name'=>$data['category_name'],
          'warranty'=>$data['warranty'],
        ];
        Session::put('requisition_cart', $requisition_cart);
        $id = "'$product_id'";
        $result .= ' <td>
            <span>'.$data['product_id'].'</span>                       
          </td>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true">';
            if ( $data['category_name'] == 'Inverter') {
                $result .=  $data['category_name'].'<br>                         
                Capacity: '.$data['category_name'].'<br>';                          
              }else{
                $result .=  $data['sub_cat_name'].'<br>';
              }
              if( $data['name_type'] == 'Model'){
                $result .= 'Model: '. $data['product_name'];
              }                          
              elseif( $data['name_type'] == 'Size'){
                $result .= 'Size: '. $data['product_name'];
              }                          
              elseif( $data['name_type'] == 'Capacity'){
                $result .= 'Capacity: '. $data['product_name'];
              }                  
              else{
                $result .=  $data['product_name'];
              }                      
            $result .= '</td>
            <td>
              <span>'.$data['brand_name'].'</span>                       
            </td>

            <td>
              <input type="text" class="form-control qty text-right " name="qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
            </td>

            <td>
              <input type="text" class="form-control buy_price text-right " name="unit_price[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
            </td>
            <td>
              <input type="text" class="form-control text-right" name="discount[]" value="'.$data['discount'].'" readonly="true" autocomplete="off" >
              <input type="hidden" class="total_discount" value="'.($data['discount'] * $data['qty']).'" readonly="true" autocomplete="off" >
            </td>
            <td>
              <input type="text" name="line_total[]" value="'.$data['line_total'].'" class="form-control text-right line_total" readonly="true">
            </td>
            <td>
              <input type="text" name="warranty[]" value="'.$data['warranty'].'" class="form-control warranty" readonly="true">
            </td>            
            <td class="px-1">
              <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('.$id.')" ></i>
              <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('.$id.')" ></i>
            </td>';
        }else{
          unset($requisition_cart[$product_id]);
          Session::put('requisition_cart', $requisition_cart);
          $result .= 0;
        }
      }
      return $result;
    }


    //// single product search
    public function single_product_search(Request $request)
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
              echo '<tr> 
                    <td>
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
                    <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" name="percentage[]" value="'.$product->sell_percentage.'" class="percentage'.$product->product_id.'" >

                    <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
                    <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
                    <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
                    <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> ';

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
                      <input type="text" class="form-control  sell_price'.$product->product_id.'" name="sell_price[]" value="0"  readonly="true" >
                    </td>
                    <td>
                      <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                      <input type="hidden" name="sale_total[]" value="0" class="form-control sale_total'.$product->product_id.'" >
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
      $requisition_cart = Session::get('requisition_cart');
      $requisition_master_cart = Session::get('requisition_master_cart');
      $requisition_edit_cart = Session::get('requisition_edit_cart');
      unset($requisition_cart);
      unset($requisition_master_cart);
      unset($requisition_edit_cart);
      Session::put('requisition_cart');
      Session::put('requisition_master_cart');
      Session::put('requisition_edit_cart');
      return 1;        
    }


    ////requisition submit
    public function requisition_submit(Request $request)
    {
      $check = Validator::make($request->all(),[
        'work_order_image' => 'required',
      ]);
      if ($check->fails()) {
        return redirect()->back()->withErrors($check)->withInput();
      }else{
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();  
        $hasWorkOrder = Requisition_master::where('company_id',$company_id)->where('customer_id',$data['customer_id'])->where('requisition_type','work_order')->where('work_order_no',$data['work_order_no'])->first();
        if($hasWorkOrder){
          Toastr::warning('Work order number is duplicate','Duplicate');
          return back();
        }else{    
          $date = date('Y-m');  
          $image = $request->file('work_order_image');            
          $trequisition = Requisition_master::where('company_id', $company_id)->where('count', $date)->count();
          $requisition_d = Requisition_delete_master::where('company_id', $company_id)->where('count', $date)->count();          
          $total = ($trequisition + $requisition_d +1);
          $leng = strlen($total);
          if ($leng == 1) {
            $req_no = 'R-'.date('Ymd').'0'.$total;              
          }else{
            $req_no = 'R-'.date('Ymd').''.$total;
          }
          /// data insert in requisition master table
          $data_m = array();
          $data_m['req_no'] = $req_no;
          $data_m['customer_id'] = $data['customer_id'];
          $data_m['company_id'] = $company_id;
          $data_m['count'] = date('Y-m');
          $data_m['work_order_no'] = $data['work_order_no'];          
          $data_m['purchase_price'] = str_replace(",","",$data['total_amount']);
          $data_m['sales_price'] =  str_replace(",","",$data['total_amount']);
          $data_m['total_discount'] =  str_replace(",","",$data['total_discount']);
          $data_m['purpose'] = $data['purpose'];
          $data_m['qut_no'] = $data['qut_no'];
          $data_m['requisition_type'] = $data['requisition_type'];
          $data_m['refer_by'] = $data['refer_by'];
          $data_m['user_id'] = $user_id;
          $data_m['created_at'] = Carbon::now();
          $data_m['status'] = 0;
          $data_m['edit_status'] = 'open';
          if ($image) {
            $image_name = random_int(1000,9999);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $req_no.'-'.$image_name.'.'.$ext;
            $upload_path = "images/work_order/";
            $iamge_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_m['work_order_image'] = $iamge_url;
            }
          }
          $result_m = Requisition_master::insert($data_m);
          /// data insert in requisition details table
          $details = [];
          foreach ($data['product_id'] as $key => $value) {
            $details [] = [
              'req_no' => $req_no,
              'company_id' => $company_id,
              'customer_id' => $data['customer_id'],
              'product_id' => $data['product_id'][$key],
              'unit_price' => str_replace(",","",$data['unit_price'][$key]),
              'discount' => str_replace(",","",$data['discount'][$key]),
              'sell_price' => (str_replace(",","",$data['unit_price'][$key]) - str_replace(",","",$data['discount'][$key])),
              'qty' => $data['qty'][$key],
              'total_price' => str_replace(",","",$data['line_total'][$key]),
              'warranty' => $data['warranty'][$key],
              'created_at' => Carbon::now(),
            ];              
          }
          $result_d = Requisition_detail::insert($details);
          if ($result_d && $result_m) {
            $requisition_cart = Session::get('requisition_cart');
            unset($requisition_cart);
            Session::put('requisition_cart');
            Toastr::success('Requisition saved successfully.','Success');
            return back();
          }else{
            Toastr::warning('Requisition saved fail.','Fail');
            return back();
          }
        }
      }        
    }

      //// requisition slect function
    public function requisition_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $requisition = Requisition_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('edit_status','open')->latest()->get();
      $result = '';
      if (count($requisition)) {
        $result .= '<option value="">Select Requisition</option>';
        foreach ($requisition as $key => $value) {
          $result .= '<option value="'.$value->req_no.'" >'.$value->req_no.'</option>';
        }
      }else{
        $result .= '<option value="">Requisition not found!!!</option>';
      }
      return $result;
    }


    /// requisition product select function
    public function requisition_product(Request $request)
    {
      $requisition_master_cart = Session::get('requisition_master_cart');
      $requisition_edit_cart = Session::get('requisition_edit_cart');
      unset($requisition_master_cart);
      unset($requisition_edit_cart);
      Session::put('requisition_master_cart');
      Session::put('requisition_edit_cart');
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $customer_id = $request->customer_id;
      $result = Requisition_detail::with('product')->where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->get();
      $master = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->first();
      $requisition_master_cart = Session::get('requisition_master_cart');
      if (!isset($requisition_master_cart[$master->req_no])){
        $requisition_master_cart[$master->req_no] = [
          'req_no'=>$master->req_no,
          'qut_no'=>$master->qut_no,
          'customer_id'=>$master->customer_id,
          'work_order_no'=>$master->work_order_no,
          'work_order_image'=>$master->work_order_image,
          'purchase_price'=>$master->purchase_price,
          'sales_price'=>$master->sales_price,
          'total_discount'=>$master->total_discount,
          'purpose'=>$master->purpose,
          'checked_by'=>$master->checked_by, 
          'requisition_type'=>$master->requisition_type, 
          'refer_by'=>$master->refer_by,
          'edit_status'=>$master->edit_status,                    
        ];
        Session::push('requisition_master_cart', $requisition_master_cart[$master->req_no]);
        Session::put('requisition_master_cart', $requisition_master_cart);           
      }
      foreach ($result as $key => $value) {
        $requisition_edit_cart = Session::get('requisition_edit_cart');
        $product_id = $value->product_id;
        if (!isset($requisition_edit_cart[$product_id])) {
          $requisition_edit_cart[$product_id] = [                 
            'product_id'=>$value->product_id,
            'product_name'=>$value->product->product_name,
            'qty'=>$value->qty,
            'brand_id'=>$value->brand_id,
            'brand_name'=>$value->product->brand_name,
            'unit_price'=>number_format($value->unit_price,2),
            'discount'=>number_format($value->discount,2),
            'total_discount'=>number_format($value->discount * $value->qty,2),
            'line_total'=>number_format($value->total_price,2),
            'name_type'=>$value->product->name_type,
            'sub_cat_name'=>$value->product->sub_cat_name,
            'category_name'=>$value->product->category_name,
            'warranty'=>$value->warranty,
          ];
          Session::push('requisition_edit_cart', $requisition_edit_cart[$product_id]);
          Session::put('requisition_edit_cart', $requisition_edit_cart);
        }
      }
      return 1;
    }


    /// requisiton update function
    public function requisition_update(Request $request)
    {
      $input = $request->all();
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $master = Requisition_master::where('company_id', $company_id)->where('req_no', $input['req_no'])->first();
      if ($master->edit_status == 'open') {
        $edit_id = Requisition_edit_master::max('edit_id')+1;
        /// data insert in quotaion edit master table
        $store_em = array();
        $store_em['req_no'] = $input['req_no'];
        $store_em['edit_id'] = $edit_id;
        $store_em['customer_id'] = $master->customer_id;
        $store_em['company_id'] = $company_id;
        $store_em['count'] = $master->count;
        $store_em['work_order_no'] = $master->work_order_no;
        $store_em['work_order_image'] = $master->work_order_image;
        $store_em['purchase_price'] = $master->purchase_price;
        $store_em['sales_price'] = $master->sales_price;
        $store_em['total_discount'] = $master->total_discount;
        $store_em['purpose'] = $master->purpose;
        $store_em['requisition_type'] = $master->requisition_type;
        $store_em['checked_by'] = $master->checked_by;
        $store_em['approved_by'] = $master->approved_by;
        $store_em['user_id'] = $master->user_id;
        $store_em['refer_by'] = $master->refer_by;
        $store_em['created_at'] = $master->created_at;
        $result_em = Requisition_edit_master::insert($store_em);

        /// data insert in Requisition edit detail table
        $details = Requisition_detail::where('company_id', $company_id)->where('req_no', $input['req_no'])->get();
        $editDetails = [];
        foreach ($details as $key => $value) {            
          $editDetails[] = [
            'req_no' => $input['req_no'],
            'edit_id' => $edit_id,
            'company_id' => $company_id,
            'customer_id' => $value->customer_id,
            'product_id' => $value->product_id,
            'unit_price' => $value->unit_price,
            'discount' => $value->discount,
            'sell_price' => $value->sell_price,
            'qty' => $value->qty,
            'total_price' => $value->total_price,
            'warranty' => $value->warranty,
            'created_at' => $master->created_at, 
          ];
        }
        $result_ed = Requisition_edit_detail::insert($editDetails);
        Requisition_detail::where('company_id', $company_id)->where('req_no', $input['req_no'])->delete();
        /// requisioton data update section          
        $update_m = array();
        $update_m['customer_id'] = $input['customer_id'];
        $update_m['work_order_no'] = $input['work_order_no']; 
        $update_m['purchase_price'] = str_replace(",","",$input['total_amount']);
        $update_m['sales_price'] = str_replace(",","",$input['total_amount']);
        $update_m['total_discount'] = str_replace(",","",$input['total_discount']);
        $update_m['purpose'] = $input['purpose'];
        $update_m['requisition_type'] = $input['requisition_type'];
        $update_m['refer_by'] = $input['refer_by'];
        $update_m['checked_by'] = null;
        $update_m['approved_by'] = null;
        $update_m['user_id'] = $user_id;
        $update_m['updated_at'] = Carbon::now();
        $image = $request->file('work_order_image');
        if ($image) {
          $image_name = random_int(1000,9999);
          $ext = strtolower($image->getClientOriginalExtension());
          $image_full_name = $input['req_no'].'-'.$image_name.'.'.$ext;
          $upload_path = "images/work_order/";
          $iamge_url = $upload_path.$image_full_name;
          $success = $image->move($upload_path,$image_full_name);
          if ($success) {                  
            $update_m['work_order_image'] = $iamge_url;
          }
        }
        $result_m = Requisition_master::where('company_id', $company_id)->where('req_no', $input['req_no'])->update($update_m);
        $detailProducts = [];
        foreach ($input['product_id'] as $key => $value) {
          $detailProducts[] = [
            'req_no' => $input['req_no'],
            'company_id' => $company_id,
            'customer_id' => $input['customer_id'],
            'product_id' => $input['product_id'][$key],
            'unit_price' => str_replace(",","",$input['unit_price'][$key]),
            'discount' => str_replace(",","",$input['discount'][$key]),
            'sell_price' => (str_replace(",","",$input['unit_price'][$key]) - str_replace(",","",$input['discount'][$key])),
            'qty' => $input['qty'][$key],
            'total_price' => str_replace(",","",$input['line_total'][$key]),
            'warranty' => $input['warranty'][$key],
            'created_at' => Carbon::now(),
          ];          
        }
        $result_d = Requisition_detail::insert($detailProducts);
        if ($result_d && $result_m) {
          $billu = Bill_master::where('company_id',$company_id)->where('req_no',$input['req_no'])->select('bill_no')->pluck('bill_no')->toArray();
          if (count($billu) && $input['customer_id'] != $master->customer_id) {
            Bill_master::where('company_id',$company_id)->whereIn('bill_no',$billu)->update(['customer_id'=>$input['customer_id'], 'approved_by'=>NULL,'checked_by'=>NULL]);
            Bill_detail::where('company_id',$company_id)->whereIn('bill_no',$billu)->update(['customer_id'=>$input['customer_id']]);
            Bill_product_serial::where('company_id',$company_id)->whereIn('bill_no',$billu)->update(['customer_id'=>$input['customer_id']]);
            Challan_master::where('company_id',$company_id)->whereIn('bill_no',$billu)->update(['customer_id'=>$input['customer_id'], 'authorized'=>NULL,'checked_by'=>NULL]);
          }
          $requisition_master_cart = Session::get('requisition_master_cart');
          $requisition_edit_cart = Session::get('requisition_edit_cart');
          unset($requisition_master_cart);
          unset($requisition_edit_cart);
          Session::put('requisition_master_cart');
          Session::put('requisition_edit_cart');
          Toastr::success('Requisition updated successfully.','Updated');
          return back();
        }else{
          Toastr::warning('Requisition updated fail.','Fail');
          return back();
        }
      }else{
        $requisition_master_cart = Session::get('requisition_master_cart');
        $requisition_edit_cart = Session::get('requisition_edit_cart');
        unset($requisition_master_cart);
        unset($requisition_edit_cart);
        Session::put('requisition_master_cart');
        Session::put('requisition_edit_cart');
        Toastr::warning('Requisition updated fail.','Fail');
        return back();
      }
    }


            /// requisition delete function
    public function requisition_delete(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $customer_id = $request->customer_id;
      $master = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->first();
      $products = Requisition_detail::with('product')->where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->get();
      $employees = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $result = '<div class="row">
        <div class="col-md-4">
          <div class="form-group ">
            <label for="dereq_no" class="  font-weight-bold mb-0">Requisition No:</label>
            <input type="text" name="req_no"  class="form-control" id="dereq_no" value="'. $master->req_no .'" readonly="true">          
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group ">
            <label for="deecustomer_id" class=" font-weight-bold mb-0">Factory:</label>
            <input type="text" name="customer_id"  class="form-control" id="deecustomer_id" value="'. $master->customer_id .'" readonly="true">
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label for="dequt_no" class=" font-weight-bold mb-0">Quotation:</label>
            <input type="text" name="qut_no"  class="form-control" id="dequt_no" value="'. $master->qut_no .'" readonly="true">
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label for="dework_order_no" class=" font-weight-bold mb-0">Work Order No:</label>
            <input type="text" name="work_order_no" value="'. $master->work_order_no .'" class="form-control work_order_no" id="dework_order_no" placeholder="Work order number" >
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label for="dework_order_image" class="  font-weight-bold mb-0">Work Order Document:</label>
            <input type="file" name="work_order_image" value="" class="form-control work_order_image" id="eework_order_image" onchange="imagef()" >
          </div>
        </div>      

        <div class="col-md-4">
          <div class="form-group">
            <label for="deereq_type" class=" font-weight-bold mb-0">Requisition Type:</label>
            <input type="text" name="requisition_type" value="'. str_replace("_"," ",$master->requisition_type) .'" class="form-control text-capitalize deereq_type" id="deereq_type" placeholder="Work order number" >
          </div>
        </div>
          
        <div class="col-md-4">
          <div class="form-group">
            <label for="derefer_by" class=" font-weight-bold mb-0">Refer By:</label>
            <select name="refer_by" class="form-control refer_by text-capitalize" id="derefer_by" required="true" >';
              foreach($employees as $key=>$employee){
                $result .= '<option value="'. $employee->emp_id .'" class="text-capitalize" '. $employee->emp_id == $master->refer_by? 'selected':''  .' >'. strtolower($employee->first_name) .' '. strtolower($employee->middle_name) .' '. strtolower($employee->last_name) .'</option>';
              }
            $result .= '</select>
          </div>
        </div>
          
        <div class="col-md-8">
          <div class="form-group">
            <label class=" font-weight-bold mb-0" for="purpose">Purpose:</label>
            <input type="text" name="purpose" value="'. $master->purpose .'" class="form-control purpose" id="epurpose" autocomplete="off" placeholder="Requisition purpose">
          </div>
        </div>
        
        <div class="col-md-12"  >          
          <table class="table table-hover table-striped table-responsive" >
            <thead class="font-weight-bold text-center bg-primary">            
              <th style="width: 250px;" >Product</th>
              <th>Brand</th>
              <th>Qty</th>
              <th>Unit Price</th>
              <th>Total Price</th>              
              <th>Warranty</th>             
            </thead>
            <tbody >';                   
              foreach($products as $key => $product){
                $result .= '<tr>                
                  <td>';    
                    if( $product->product->category_name == 'Inverter'){
                      $result .= $product->product->category_name.'<br>
                      Capacity: '.$product->product->sub_cat_name.'<br>';
                    }else{
                      $result .= $product->product->sub_cat_name.' <br>';
                    }

                    if($product->product->name_type == 'Model'){
                      $result .= 'Model: '. $product->product->product_name;               
                    }elseif($product->product->name_type == 'Size'){
                      $result .= 'Size: '. $product->product->product_name;                    
                    }elseif($product->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $product->product->product_name;
                    }else{
                      $result .= $product->product->product_name;
                    }                         
                  $result .= '</td>
                  <td>
                    <span>'.$product->product->brand_name.'</span>                       
                  </td>

                  <td>
                    <input type="text" class="form-control text-right"  value="'.number_format($product->qty,2).'" readonly="true" autocomplete="off" >
                  </td>

                  <td>
                    <input type="text" class="form-control text-right "  value="'.number_format($product->unit_price,2).'" readonly="true" autocomplete="off" >
                  </td>
                  <td>
                    <input type="text"  value="'. number_format($product->total_price,2).'" class="form-control  text-right" readonly="true">
                  </td>
                  <td>
                    <input type="text"  value="'. $product->warranty.'" class="form-control " readonly="true">
                  </td>
                </tr>';
              }                  
            $result .= '</tbody>            
            <tfoot>
              <tr>
                <td colspan="4" class="text-right font-weight-bold ">Total Amount</td>
                <td class="text-left font-weight-bold ">
                  <input type="text" name="total_amount"  value="'. number_format($master->sales_price,2) .'" class="form-control text-right etotal_amount" readonly="true" >
                </td>
                <td></td>
              </tr>
            </tfoot>
          </table>             
        </div>';
        if($master->edit_status == 'open'){
          $result .= '<div class="col-12 bg-secondary ">
            <button type="button" class="btn btn-primary  my-2 float-right"  onclick="reqdeletef()">Delete</button>
          </div>';
        }else{  
          $result .= '<div class="col-12 bg-secondary">
            <button type="button" class="btn btn-primary  my-2 float-right"  disabled="true">Delete</button>
          </div>';
        }
      $result .= '</div>';
      return $result;
    }

        /// Requisition delete submit function
    public function Requisition_delete_submit(Request $request)
    {
      $company_id = Auth::user()->company_id;        
      $req_no = $request->req_no;
      $customer_id = $request->customer_id;
      $master = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->first();
      $check = Bill_master::where('company_id',$company_id)->where('req_no', $req_no)->count();
      if ($master->edit_status == 'open' && $check == 0) {        
        /// data insert in quotaion edit master table
        $data_dm = array();
        $data_dm['req_no'] = $req_no;
        $data_dm['customer_id'] = $master->customer_id;
        $data_dm['company_id'] = $company_id;
        $data_dm['count'] = $master->count;
        $data_dm['work_order_no'] = $master->work_order_no;
        $data_dm['work_order_image'] = $master->work_order_image;
        $data_dm['purchase_price'] = $master->purchase_price;
        $data_dm['sales_price'] = $master->sales_price;
        $data_dm['total_discount'] = $master->total_discount;
        $data_dm['purpose'] = $master->purpose;
        $data_dm['requisition_type'] = $master->requisition_type;
        $data_dm['checked_by'] = $master->checked_by;
        $data_dm['approved_by'] = $master->approved_by;
        $data_dm['created_at'] = Carbon::now();
        $data_dm['user_id'] = $master->user_id;
        $result_dm = Requisition_delete_master::insert($data_dm);          

        /// data insert in Requisition edit detail table
        $details = Requisition_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $req_no)->get();
        foreach ($details as $key => $value) {            
          $data_dd = array();
          $data_dd['req_no'] = $req_no;
          $data_dd['company_id'] = $company_id;
          $data_dd['customer_id'] = $value->customer_id;
          $data_dd['product_id'] = $value->product_id;
          $data_dd['discount'] = $value->discount;
          $data_dd['sell_price'] = $value->sell_price;
          $data_dd['unit_price'] = $value->unit_price;
          $data_dd['qty'] = $value->qty;
          $data_dd['total_price'] = $value->total_price;
          $data_dd['created_at'] = Carbon::now();
          $result_dd = Requisition_delete_detail::insert($data_dd);
          $delete = Requisition_detail::where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $req_no)->where('product_id', $value->product_id)->delete();
        }
        $delete_m = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->where('customer_id', $customer_id)->delete();
        if ($delete_m) {
          Toastr::success('Requisition deleted successfully','Deleted');
          return back();
        }else{
          Toastr::warning('Requisition deleted fail','Fail');
          return back();
        }
      }else{
        Toastr::warning('The requisition is locked or bill created with the requisition.','Fail');
        return back();
      }
    }


    /// 
    public function quotation_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $quotation = Quotation_master::where('company_id', $company_id)->where('customer_id', $customer_id)->orderBy('qut_no', 'desc')->get();
      $result = '';
      if (count($quotation)>0) {
        $result .= '<option value="" >Select Quotation</option>';
        foreach ($quotation as $key => $value) {
          $result .= '<option value="'.$value->qut_no.'" >'.$value->qut_no.'</option>';
        }
      }else{
        $result .= '<option value="" >Quotation not found</option>';
      }
      return $result;
    }


    /// quotation product select
    public function quotation_product(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $qut_no = $request->qut_no;
      $products = Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $qut_no)->get();
      $result = '';
      foreach ($products as $key => $product) {   
        $id = "'$product->product_id'";           
        $result .= '<tr>   
          <td> '.$product->product_id.' </td>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
            <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product->product_name.'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->product->brand_name.'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->product->name_type.'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->product->category_name.'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->product->sub_cat_name.'" readonly="true">';

            if ($product->product->category_name == 'Inverter') {
              $result .= $product->product->category_name.'<br>
              Capacity: '.$product->product->sub_cat_name.'<br>';                        
            }else{
              $result .= $product->product->sub_cat_name.'<br>';
            } 
            if($product->product->name_type == 'Model'){
              $result .= 'Model: '.$product->product->product_name;
            }elseif($product->product->name_type == 'Size'){
              $result .= 'Size: '.$product->product->product_name;
            }elseif($product->product->name_type == 'Capacity'){
              $result .= 'Capacity: '.$product->product->product_name;
            }else{
              $result .= $product->product->product_name;
            }
          $result .= '</td>
          <td>
            <span>'.$product->product->brand_name.'</span>                       
          </td>
          <td>
            <input type="text" class="form-control text-right qty buy_qty'.$product->product_id.'" name="qty[]" value="'.$product->qty.'" onkeyup="buy_qtyf('.$id.')"   onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="'.number_format($product->unit_price,2).'" onkeyup="buy_pricef('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right discount discount'.$product->product_id.'" name="discount[]" value="0" onkeyup="discountf('.$id.')"  onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" name="line_total[]" value="'.number_format($product->total_price,2).'" class="form-control text-right line_total'.$product->product_id.'" readonly="true">
          </td>
          <td>
            <input type="text" class="form-control text-right warranty warranty'.$product->product_id.'" value="'.$product->warranty.'" name="warranty[]" placeholder="Product warranty"  onClick="this.select();" autocomplete="off" >
          </td>
        </tr>';
      } 

      return $result;
    }




}
