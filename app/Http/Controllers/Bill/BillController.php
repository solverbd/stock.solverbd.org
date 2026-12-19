<?php

namespace App\Http\Controllers\Bill;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Warehouse;
use App\Model\Location_detail;
use App\Model\Product_serial;
use App\Model\Purchase_detail;
use App\Model\Requisition_master;
use App\Model\Requisition_detail;
use App\Model\Product_stock;
use App\Model\Bill_product_serial;
use App\Model\Bill_edit_product_serial;
use App\Model\Bill_delete_product_serial;
use App\Model\Bill_delete_master;
use App\Model\Bill_master;
use App\Model\Bill_edit_master;
use App\Model\Bill_detail;
use App\Model\Bill_edit_detail;
use App\Model\Bill_delete_detail;
use App\Model\Challan_master;
use App\Model\Challan_edit_master;
use App\Model\Challan_delete_master;
use App\Model\Challan_detail;
use App\Model\Challan_edit_detail;
use App\Model\Challan_delete_detail;
use App\Model\Setting;
use App\Model\Employee;
use App\Model\Client;
use App\Model\Country;
use App\Model\Sales_return_due;
use App\Model\Supplier;
use App\Model\Purchase_details_view;
use App\Model\Bill_manual_detail;
use App\Model\Workshop_bill_master;
use Carbon\Carbon;
use Session;
use Toastr;
use Auth;
class BillController extends Controller
{

    public function create()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['setting'] = Setting::where('company_id', $company_id)->get();
      $data['warehouse'] = Warehouse::where('company_id', $company_id)->get();
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['country'] = Country::orderBy('currency')->groupBy('currency')->get();
      $data['employee'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $data['workshop_bills'] = Workshop_bill_master::where('company_id', $company_id)->select('workshop_bill_no')->latest()->limit(100)->get();
      $date = date('Y-m');
      $bill = Bill_master::where('count', $date)->count();
      $bill_d = Bill_delete_master::where('count', $date)->count();      
      $total = ($bill+$bill_d+1);
      $leng = strlen($total);
      if ($leng == 1) {
        $data['bill_no'] = 'B-'.date('Ymd').'0'.$total;          
      }else{
        $data['bill_no'] = 'B-'.date('Ymd').''.$total;
      }
      return view('bill.bill_create', $data);
    }

    //// room select function
    public function select_room(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $house_no = $request->house_no;
      $product_id = $request->id;
      $room = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('house_no', $house_no)->where('qty', '>',0)->where('status',1)->where('checked', '!=', 0)->groupBy('room_no')->get('room_no');
      $result = '';
      if (count($room)>0) {
        $result .= '<option value="">Select Room</option>';
        foreach ($room as $key => $value) {
          $result .= '<option value="'.$value->room_no.'">'.$value->room_no.'</option>';
        }
      }else{
        $result .= '<option value="">Room Not Found</option>';
      }
      return $result;
    }


        //// rack select function
    public function select_rack(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $house_no = $request->house_no;
      $room_no = $request->room_no;
      $product_id = $request->id;
      $rack = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('house_no', $house_no)->where('room_no', $room_no)->where('qty', '>',0)->where('status',1)->where('checked', '!=', 0)->groupBy('rack_no')->get('rack_no');
      $result = '';
      if (count($rack)) {
        $result .= '<option value="">Select Rack</option>';
        foreach ($rack as $key => $value) {
          if ($value->rack_no != null) {
            $result .= '<option value="'.$value->rack_no.'">'.$value->rack_no.'</option>';
          }                
        }
      }else{
        $result .= 0;
      }
      return $result;
    }


    /// requisition select function
    public function requisition_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;      
      $loc_cart = Session::get('loc_cart');      
      unset($loc_cart);
      Session::put('loc_cart');
      $result = '';
      $requisition = Requisition_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where(function ($query)
      {
        $query->where('requisition_type', 'work_order')->orWhere('requisition_type', 'mail_confirmation')->orWhere('requisition_type', 'others');
      })->latest()->limit(100)->get();
      if (count($requisition) > 0) {
        $result .= '<option value="">Select Work Order</option>';
        foreach ($requisition as $key => $value) {
          $result .= '<option value="'.$value->req_no.'" class="text-capitalize" >'.$value->req_no.' ('.str_replace("_"," ", $value->requisition_type).': '.$value->work_order_no.')</option>';
        }
      }else{
        $result .= 0;
      }
      return $result;
    }

    // due amount
    public function sales_return_amount(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $customer_id = $request->customer_id;
      $due = Sales_return_due::where('company_id', $company_id)->where('customer_id', $customer_id)->first();
      if ($due) {
        if ($due->due_amount > 0) {
          return $due->due_amount;
        }else{
          return 0;
        }
      }else{
        return 0;
      }
    }

    /// requisition select function
    public function requisition_product(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $requisition_id = $request->requisition_id;
      $customer_id = $request->customer_id;      
      $products = Requisition_detail::with('product')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $requisition_id)->get();
      $loc_cart = Session::get('loc_cart');      
      unset($loc_cart);
      Session::put('loc_cart');
      $bill_no = Bill_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $requisition_id)->select('bill_no')->pluck('bill_no')->toArray();
      $result = '';
      foreach ($products as $key => $product) {
        // $profit = (($product->unit_price * $product->product->sell_percentage) / 100);
        // $min_sell = ($profit + $product->unit_price);
        $qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
        $sold_qty = Bill_detail::where('company_id', $company_id)->where('product_id', $product->product_id)->whereIn('bill_no',$bill_no)->sum('qty');
        // $total_price = ($product->qty * $min_sell);
        $id = "'$product->product_id'";
        $result .= '<tr class="py-1 product_row'.$product->product_id.'">                
          <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
          <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product->product_name.'" readonly="true">
          <input type="hidden" class="form-control product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product->product_unit.'" readonly="true"> 
          <td class="px-1 py-1 align-middle" >';
            if ( $product->product->category_name == 'Inverter') {
              $result .=  $product->product->category_name.'<br>                         
              '.$product->product->sub_cat_name.'<br>';                          
            }elseif($product->product->sub_cat_name == $product->product->product_name){                        
            }else{
              $result .=  $product->product->sub_cat_name.'<br>';
            } 
            if( $product->product->name_type == 'Model'){
              $result .= 'Model: '. $product->product->product_name;
            }elseif( $product->product->name_type == 'Size'){
              $result .= 'Size: '. $product->product->product_name;
            }elseif( $product->product->name_type == 'Capacity'){
              $result .= 'Capacity: '. $product->product->product_name;
            }else{
              $result .=  $product->product->product_name;
            }
            $result .= '<br>Brand: '.$product->product->brand_name.'
          </td>

          <td class="px-1 py-1 align-middle" >
            <input type="text" value="';
            if ($qty) {
              $result .= $qty;
            }else{
              $result .= 0;
            }
            $result .= '" class="stock_qty'.$product->product_id.' px-1 text-right form-control" readonly="true">
          </td>

          <td class="px-1 py-1 align-middle" >
            <input type="text" class="form-control  px-1 text-right order_qty order_qty'.$product->product_id.'" name="order_qty[]" value="'.$product->qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
          </td>
          
          <td class="px-1 py-1 align-middle" >
            <input type="text" class="form-control  px-1 text-right sold_qty sold_qty'.$product->product_id.'" name="sold_qty[]" value="'.$sold_qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
          </td>
          
          <td class="px-1 py-1 align-middle" >
            <input type="text" class="form-control  px-1 text-right '; 
            if (($product->qty - $sold_qty)>0) {
              $result .= ' border-success';
            }
            $result .= ' sale_qty sale_qty'.$product->product_id.'" name="qty[]" value="'.($product->qty - $sold_qty).'" onkeyup="sale_qtyf('.$id.')" onblur="product_slf('.$id.')" onClick="this.select();" autocomplete="off"  >                       
          </td>

          <td class="px-1 py-1 align-middle" >
            <input type="text" class="form-control px-1 text-right sell_price sell_price'.$product->product_id.'" name="sell_price[]" value="'.$product->unit_price.'" onkeyup="sell_pricef('.$id.')" onblur="check_pricef('.$id.')" onClick="this.select();" autocomplete="off" readonly="true" >
          </td>

          <td class="px-1 py-1 align-middle" >
            <input type="text" value="'.$product->discount.'" min="0" onClick="this.select()" name="discount[]"  class="form-control text-right px-1 discount discount'.$product->product_id.'" onkeyup="discountf('.$id.')" autocomplete="off"  >

            <input type="hidden" value="'.(($product->qty - $sold_qty)*$product->discount).'" name="total_discount[]"  class="form-control total_discount total_discount'.$product->product_id.'"  >
          </td>            

          <td class="px-1 py-1 align-middle" >
            <input type="text" name="line_total[]" value="'.(($product->qty - $sold_qty)*$product->unit_price).'" class="form-control px-1 text-right line_total line_total'.$product->product_id.'  form-control " readonly="true">
          </td>

          <td class="px-1 py-1 align-middle" >
            <input type="text" value="'.$product->warranty.'" name="warranty[]" placeholder="Product Warranty" class="form-control px-1 text-right warranty'.$product->product_id.'" autocomplete="off" readonly="true" >
          </td>
          
          <td class="px-1 py-1 align-middle" >
            <i class="btn btn-sm btn-primary fa fa-eye mb-1 mr-1" onclick="previous_pricef('.$id.')"  ></i>';
            $serial = Product_serial::where('company_id',$company_id)->where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->oldest()->get(); 
            
            $result .= '<i class="btn btn-sm btn-primary mb-1 mr-1 product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </i>
              <input type="hidden" value="serial" name="stock_out_type[]" class="stock_out_type'.$product->product_id.'">
            
              <!-- Serial modal start-->                    
              <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="slmodaltitle'.$product->product_id.'" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="slmodaltitle'.$product->product_id.'">Product Serial</h5>
                    <button type="button" class="close"  aria-label="Close" data-dismiss="modal">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  
                  <div class="modal-body" id="modal_sl'.$product->product_id.'">';
                    $qty = ($product->qty - $sold_qty);
                    $serial = Product_serial::where('company_id',$company_id)->where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();
                    $product_unit = $product->product->product_unit;
                    if(count($serial)){
                      if ($product_unit == 'piece' || $product_unit == 'set') {
                        for ($qty; $qty>0; $qty--) { 
                          $id = $product->product_id.'_'.$qty;
                          $slId = "'$id'";
                          $result .= '<div class="row serial_select'.$product->product_id.'">
                            <div class="form-group col-8 offset-2 ">
                              <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$product->product_id.'_'.$qty.' " onchange="productSerialCheck('.$slId.')" >
                                <option value="">Select Product Serial</option>';
                                foreach ($serial as $key => $value) {  
                                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                }
                              $result .= '</select>
                              <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                              <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                            </div>
                          </div>';                              
                        }
                      }else{
                        $sid = $product->product_id.'_1';
                        $slId = "'$sid'";
                        $result .= '<div class="row serial_select'.$product->product_id.'">
                          <div class="col-md-5 px-1">
                            <div class="form-group">
                              <label class="font-weight-bold mb-0" >Product Serial:</label>
                              <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$product->product_id.'_1  " onchange="productSerialCheck('.$slId.')" >
                                <option value="">Select Product Serial</option>';
                                foreach ($serial as $key => $value) {  
                                  $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                }
                              $result .= '</select>
                              <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                              
                            </div>
                          </div>
                          <div class="col-md-3 px-1">
                            <div class="form-group">
                              <label class="font-weight-bold mb-0" >Stock Qty:</label>
                              <input type="number" class="form-control text-right px-1 lot_stock_qty'.$product->product_id.'_1 " value="" readonly="true"  >
                            </div>
                          </div>
                          <div class="col-md-3 px-1">
                            <div class="form-group">
                              <label class="font-weight-bold mb-0" >Sale Qty:</label>
                              <input type="number" class="form-control text-right px-1 qty_sl'.$product->product_id.' qty_sl'.$product->product_id.'_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >
                              
                            </div>
                          </div>
                          <div class="col-md-1 px-1">
                            <div class="form-group mt-4">
                              <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
                            </div>
                          </div>
                        </div>'; 
                      }
                    }
                  $result .= '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" >Close</button>
                  </div>
                </div>
                </div>
              </div>
              <!-- Serial modal end-->                          

          </td>
        </tr>';
                
      }
      $old_bill = Bill_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $requisition_id)->first();
      $data = array(
        'products' => $result,
        'bill' => $old_bill,
      );
      return json_encode($data);      
    }

    /// product location
    public function productSerialCheck(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product_sl = $request->product_sl;
        $product_id = $request->product_id;
        
        $loc_cart = Session::get('loc_cart');
        $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('product_sl', $product_sl)->where('qty', '>',0)->where('status', 1)->first();
       
        $location = Location_detail::where('company_id', $serial->company_id)->where('product_id', $serial->product_id)->where('lot_no', $serial->lot_no)->where('supplier_id', $serial->supplier_id)->where('supplier_invoice', $serial->supplier_invoice)->first();
        $house_no = $location->house_no;
        $room_no = $location->room_no;
        $rack_no = $location->rack_no;
        $house_name = $location->warehouse->warehouse_name;
        $lot_no = $location->lot_no;

        if (isset($loc_cart[$product_id.''.$house_no.''.$room_no.''.$rack_no])) {
            $data = array();
            $data['house_no'] = '';
            $data['house_name'] = '';
            $data['room_no'] = '';
            $data['rack_no'] = '';
            $data['lot_no'] = '';
            echo json_encode($data);
        }else{
            $loc_cart[$product_id.''.$house_no.''.$room_no.''.$rack_no] = [
              'house_name' => $house_name,
              'product_id' => $product_id,
              'house_no' => $house_no,
              'room_no' => $room_no,
              'rack_no' => $rack_no,
              'lot_no' => $lot_no,
            ];
            Session::push('loc_cart',$loc_cart[$product_id.''.$house_no.''.$room_no.''.$rack_no]);
            Session::put('loc_cart', $loc_cart);

            
            $data = array();
            $data['house_no'] = $house_no;
            $data['house_name'] = $house_name;
            $data['room_no'] = $room_no;
            $data['rack_no'] = $rack_no;
            $data['lot_no'] = $lot_no;
            echo json_encode($data);
        }

    }


    public function clear_all(Request $request)
    {
      $loc_cart = Session::get('loc_cart');      
      unset($loc_cart);
      Session::put('loc_cart');
      
    }


    /// bill submit function
    public function bill_submit(Request $request)
    {
      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;
      $data = $request->all();   
      if(isset($data['old_bill'])){
        $billMaster = Bill_master::where('company_id',$company_id)->where('bill_no',$data['old_bill'])->first();
        $challan = Challan_master::where('count', date('Y-m'))->count();
        $challan_d = Challan_delete_master::where('count', date('Y-m'))->count();    
        $ctotal = ($challan + $challan_d + 1);
        $cleng = strlen($ctotal);
        if ($cleng == 1) {
          $challan_no = 'C-'.date('Ymd').'0'.$ctotal;                
        }else{
          $challan_no = 'C-'.date('Ymd').$ctotal;
        }
        $bill_no = $data['old_bill'];

          /// data insert in challan master table
        $store_cm = array();
        $store_cm['bill_no'] = $bill_no;
        $store_cm['challan_no'] = $challan_no;
        $store_cm['company_id'] = $company_id;
        $store_cm['customer_id'] = $data['customer_id'];
        $store_cm['count'] = date('Y-m');
        $store_cm['user_id'] = $user_id;
        $store_cm['challan_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
        $store_cm['created_at'] = Carbon::now();
        $store_cm['challan_type'] = $billMaster->bill_type;
        $store_cm['note'] = $data['note'];
        $store_cm['authorization_type'] = 'general';
        $store_cm['edit_status'] = 'open';            
        $result_cm = Challan_master::insert($store_cm);

        // data insert in bill details table   
        $billDetail = array();     
        $challanDetail = array();     
        foreach ($data['product_id'] as $key => $value) {
          if($data['qty'][$key] > 0){
            $sell_price = $data['sell_price'][$key] - $data['discount'][$key];
            $billCheck = Bill_detail::where('company_id',$company_id)->where('bill_no',$bill_no)->where('product_id',$data['product_id'][$key])->first();
            if ($billCheck) {
              $updateDe['qty'] = $billCheck->qty + $data['qty'][$key];
              $updateDe['total_price'] = round($updateDe['qty'] * $billCheck->sell_price);
              Bill_detail::where('company_id',$company_id)->where('bill_no',$bill_no)->where('product_id',$data['product_id'][$key])->update($updateDe);
            }else{
              $billDetail[] = [
                'bill_no' => $bill_no,
                'company_id' => $company_id,
                'req_no' => $data['req_no'],
                'customer_id' => $data['customer_id'], 
                'product_id' => $data['product_id'][$key], 
                'purchase_price' => 0, 
                'unit_price' => $data['sell_price'][$key], 
                'discount' => $data['discount'][$key], 
                'sell_price' => number_format((float)$sell_price, 2, '.', ''), 
                'qty' => $data['qty'][$key], 
                'warranty' => $data['warranty'][$key], 
                'total_price' => $data['line_total'][$key], 
                'created_at' => Carbon::now(),
              ];                
            }

            /// data insert in challan detail table
            $challanDetail[] = [
              'challan_no' => $challan_no,
              'bill_no' => $bill_no,
              'company_id' => $company_id,
              'product_id' => $data['product_id'][$key], 
              'qty' => $data['qty'][$key], 
              'warranty' => $data['warranty'][$key], 
              'created_at' => Carbon::now(), 
            ];
            // data update in product stock table
            $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
            $update_su = array();
            $update_su['qty'] = $stock->qty - $data['qty'][$key];
            $update_su['sale_qty'] = $stock->sale_qty + $data['qty'][$key];
            if ($update_su['qty'] > 0) {
              $update_su['status'] = 1;
            }else{
              $update_su['status'] = 0;
            }
            $update_su['updated_at'] = Carbon::now();
            $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update($update_su); 
          }
        }
        $result_d = Bill_detail::insert($billDetail);
        $result_cd = Challan_detail::insert($challanDetail);
        $grand_amount = Bill_detail::where('company_id',$company_id)->where('bill_no',$bill_no)->sum('total_price');
        $net_discount = Bill_detail::where('company_id',$company_id)->where('bill_no',$bill_no)->sum('discount');
        $masterUpdate['total_amount'] = ($grand_amount - $net_discount);
        $masterUpdate['discount'] = $net_discount;
        $vat = 0;
        if ($billMaster->vat > 0) {
          $vat = round(($grand_amount * $billMaster->vat)/100);
          $masterUpdate['vat_amount'] = $vat;
        }          
        $masterUpdate['grand_amount'] = $grand_amount + $vat;          
        $masterUpdate['due_amount'] = (($grand_amount + $vat) - $billMaster->paid_amount); 
        $result_m = Bill_master::where('company_id',$company_id)->where('bill_no',$data['old_bill'])->update($masterUpdate);
      }else{
        $bill = Bill_master::where('count', date('Y-m'))->count();        
        $bill_d = Bill_delete_master::where('count', date('Y-m'))->count();
        $total = ($bill + $bill_d +1);
        $leng = strlen($total);
        if ($leng == 1) {
          $bill_no = 'B-'.date('Ymd').'0'.$total;                
        }else{
          $bill_no = 'B-'.date('Ymd').$total;
        }

        $challan = Challan_master::where('count', date('Y-m'))->count();
        $challan_d = Challan_delete_master::where('count', date('Y-m'))->count();    
        $ctotal = ($challan + $challan_d + 1);
        $cleng = strlen($ctotal);
        if ($cleng == 1) {
          $challan_no = 'C-'.date('Ymd').'0'.$ctotal;                
        }else{
          $challan_no = 'C-'.date('Ymd').$ctotal;
        }
          /// data insert in bill master table
        $store_m = array();
        $store_m['bill_no'] = $bill_no;
        $store_m['company_id'] = $company_id;
        $store_m['req_no'] = $data['req_no'];
        $store_m['customer_id'] = $data['customer_id'];
        $store_m['supplier_id'] = $data['supplier_id'];
        $store_m['total_amount'] = $data['total_amount'];
        $store_m['discount'] = $data['net_discount'];
        $store_m['vat'] = $data['vat'];
        $store_m['vat_amount'] = $data['vat_amount'];
        $store_m['vat_type'] = $data['vat_type'];
        $store_m['grand_amount'] = $data['grand_amount'];          
        $store_m['due_amount'] = $data['grand_amount'];          
        $store_m['bill_type'] = $data['bill_type'];          
        $store_m['authorization_type'] = 'general';          
        $store_m['refer_by'] = $data['refer_by'];          
        $store_m['note'] = $data['note'];          
        $store_m['count'] = date('Y-m');
        $store_m['bill_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
        $store_m['payment_option'] = $data['payment_option'];
        $store_m['delivery_condition'] = $data['delivery_condition'];
        $store_m['currency'] = $data['currency'];
        $store_m['currency_rate'] = $data['currency_rate'];
        $store_m['workshop_bill_no'] = $data['workshop_bill_no'];
        $store_m['account_detail'] = $data['account_detail'];
        $store_m['user_id'] = $user_id;         
        $store_m['product_delivery'] = $data['product_delivery'];         
        $store_m['created_at'] = Carbon::now();         
        $store_m['edit_status'] = 'open';         
        if ($data['grand_amount'] > 0) {
          $store_m['status'] = 0;
        }else{
          $store_m['status'] = 1;
        }  
        $result_m = Bill_master::insert($store_m);

          /// data insert in challan master table
        $store_cm = array();
        $store_cm['bill_no'] = $bill_no;
        $store_cm['challan_no'] = $challan_no;
        $store_cm['company_id'] = $company_id;
        $store_cm['customer_id'] = $data['customer_id'];
        $store_cm['count'] = date('Y-m');
        $store_cm['user_id'] = $user_id;
        $store_cm['challan_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
        $store_cm['created_at'] = Carbon::now();
        $store_cm['challan_type'] = $data['bill_type'];
        $store_cm['note'] = $data['note'];
        $store_cm['authorization_type'] = 'general';
        $store_cm['edit_status'] = 'open';            
        $result_cm = Challan_master::insert($store_cm);

        // data insert in bill details and challan detail table
        $billDetail = array();     
        $challanDetail = array();         
        foreach ($data['product_id'] as $key => $value) {
          if($data['qty'][$key] > 0){
            $sell_price = $data['sell_price'][$key] - $data['discount'][$key];
            $billDetail[] = [
              'bill_no' => $bill_no,
              'company_id' => $company_id,
              'req_no' => $data['req_no'],
              'customer_id' => $data['customer_id'], 
              'product_id' => $data['product_id'][$key], 
              'purchase_price' => 0, 
              'unit_price' => $data['sell_price'][$key], 
              'discount' => $data['discount'][$key], 
              'sell_price' => number_format((float)$sell_price, 2, '.', ''), 
              'qty' => $data['qty'][$key], 
              'warranty' => $data['warranty'][$key], 
              'total_price' => $data['line_total'][$key], 
              'created_at' => Carbon::now(), 
            ]; 

            /// data insert in challan detail table
            $challanDetail[] = [
              'challan_no' => $challan_no,
              'bill_no' => $bill_no,
              'company_id' => $company_id,
              'product_id' => $data['product_id'][$key], 
              'qty' => $data['qty'][$key], 
              'warranty' => $data['warranty'][$key], 
              'created_at' => Carbon::now(), 
            ];              

            // data update in product stock table
            $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
            $update_su = array();
            $update_su['qty'] = $stock->qty - $data['qty'][$key];
            $update_su['sale_qty'] = $stock->sale_qty + $data['qty'][$key];
            if ($update_su['qty'] > 0) {
              $update_su['status'] = 1;
            }else{
              $update_su['status'] = 0;
            }
            $update_su['updated_at'] = Carbon::now();
            $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update($update_su);
          }
        }
        $result_d = Bill_detail::insert($billDetail);
        $result_cd = Challan_detail::insert($challanDetail);
      }

      /// data store in  product serial, purchase detail and location udpate   
      $serialStore = array();     
      if (isset($data['product_sl'])) {
        foreach ($data['product_sl'] as $key => $value) {
          $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->where('qty','>',0)->first();
          // product serial table update
          $data_ps = array();
          $data_ps['qty'] = $stock_p->qty - $data['qty_sl'][$key];
          if ($data_ps['qty'] > 0) {
            $data_ps['status'] = 1;
          }else{
            $data_ps['status'] = 0;
          }
          $data_ps['updated_at'] = Carbon::now();
          $result_ps = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('lot_no', $stock_p->lot_no)->where('product_id', $data['product_sl_id'][$key])->update($data_ps);

          /// purchase details table update
          $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->first();
          $data_pd = array();
          $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $data['qty_sl'][$key];            
          if ($data_pd['countdown_qty'] > 0) {
            $data_pd['status'] = 1;
          }else{
            $data_pd['status'] = 0;
          }
          $data_pd['updated_at'] = Carbon::now();
          $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->update($data_pd);

          /// location detail update
          $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->first();
          $data_pl = array();
          $data_pl['qty'] = $location_d->qty - $data['qty_sl'][$key];
          if ($data_pl['qty'] > 0) {
            $data_pl['status'] = 1;
          }else{
            $data_pl['status'] = 0;
          }
          $data_pl['updated_at'] = Carbon::now();
          $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->update($data_pl);

          $serialStore[] = [
            'bill_no' => $bill_no,
            'challan_no' => $challan_no,
            'company_id' => $company_id,
            'lot_no' => $stock_p->lot_no,
            'product_id' => $data['product_sl_id'][$key],
            'customer_id' => $data['customer_id'],
            'product_sl' => $data['product_sl'][$key],
            'serial_type' => $stock_p->serial_type,
            'qty' => $data['qty_sl'][$key], 
            'created_at' => Carbon::now(), 
          ];            
        }
      }
      $result_s = Bill_product_serial::insert($serialStore);

      if ($result_m && $result_d && $result_s) {          
        Toastr::success('Bill created successfully.','Success');
        return back();
      }else{
        Toastr::warning('Bill created fail.','Fail');
        return back();
      } 
    }


      /// bill select function
    public function bill_select(Request $request)
    {     
      $loc_cart = Session::get('loc_cart');      
      unset($loc_cart);
      Session::put('loc_cart');
      $result = '';
      switch ($request->form_type) {
        case 'challan_edit':
        case 'challan_delete':
          $challans = Challan_master::where('company_id', Auth::user()->company_id)->where('customer_id',$request->customer_id)->where('edit_status','open')->latest()->get();
          if(count($challans)){
            $result .= '<option value="">Select Challan</option>';
            foreach ($challans as $key => $value) {
              $result .= '<option value="'.$value->challan_no.'">'.$value->challan_no.'</option>';
            }
          }
          break;
        
        default:
          $bills = Bill_master::where('company_id', Auth::user()->company_id)->where('customer_id',$request->customer_id)->where('edit_status','open')->latest()->get();
          if(count($bills)){
            $result .= '<option value="">Select Bill</option>';
            foreach ($bills as $key => $value) {
              $result .= '<option value="'.$value->bill_no.'">'.$value->bill_no.'</option>';
            }
          }
          break;
      }
      return $result;
    }


    public function bill_product(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill_no = $request->bill_no;
      $customer_id = $request->customer_id;  
      $master = Bill_master::with('products')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $bill_no)->first();
      $supplier = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $setting = Setting::where('company_id', $company_id)->get();
      $country = Country::all();
      $employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
      $workshop_bills = Workshop_bill_master::where('company_id', $company_id)->select('workshop_bill_no')->latest()->limit(100)->get();
      $requisitionProducts = Requisition_detail::where('requisition_details.company_id',$company_id)->where('requisition_details.req_no',$master->req_no)
      ->join('products','products.product_id','requisition_details.product_id')
      ->join('sub_categories','sub_categories.sub_cat_id','products.sub_category_id')
      ->join('categories','categories.category_id','sub_categories.category_id')
      ->join('product_types','product_types.type_id','categories.type_id')
      ->join('brands','brands.brand_id','products.brand_id')
      ->select('requisition_details.*','products.product_name','products.product_unit','products.name_type','products.description','brands.brand_name','product_types.type_name','categories.category_name','sub_categories.sub_cat_name')
      ->get(); 
      $result = '<div class="col-md-12 ">  
        <p class="text-danger" >Note: You can change everything without product qty, product serial and product warranty***</p>           
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <input type="hidden" name="req_no" class="ereq_no" value="'.$master->req_no.'">
              <input type="hidden" name="customer_id" class="eecustomer_id" value="'.$master->customer_id.'">
              <label for="ebill_no" class="font-weight-bold mb-0" >Bill No: </label>
              <input type="text" name="bill_no" id="ebill_no" value="'.$master->bill_no.'" readonly="true" class="form-control">
            </div>
          </div>
  
          <div class="col-md-3">
            <div class="form-group">
              <label for="ecurrency" class="font-weight-bold mb-0" >Currency: </label>                  
              <select name="currency" id="ecurrency" class="form-control" >
                <option value="">Select Currency</option>';
                foreach($country as $key=>$data){
                  $result .= '<option value="'. $data->id .'" ';
                  if ($data->id == $master->currency) {
                    $result .= 'selected';
                  }
                  $result .= '>'. $data->currency .'</option>';
                }
              $result .= '</select>
            </div>
          </div>              
        
          <div class="col-md-3">
            <div class="form-group">
              <label for="ecurrency_rate" class="font-weight-bold mb-0" >Currency Rate: </label>
              <input type="text" name="currency_rate" id="ecurrency_rate" value="'.$master->currency_rate.'" class="form-control">
            </div>
          </div>
  
          <div class="col-md-2">
            <div class="form-group">
              <label for="ebill_date" class="font-weight-bold mb-0" >Bill Date: </label>
              <input type="text" name="bill_date" id="ebill_date" value="'.date('d-m-Y', strtotime($master->bill_date)).'" class="date form-control">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="epayment_option" class="font-weight-bold mb-0">Payment Option: </label>
              <select name="payment_option" id="epayment_option" class="form-control">';
                foreach($setting as $key=> $data){
                  if($data->payment != ''){
                    $result .= '<option value="'. $data->s_id .'" ';
                    if( $data->s_id == $master->payment_option){
                      $result .= 'selected';
                    }
                    $result .= ' >'. $data->payment .'</option>';
                  }
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="edelivery_condition" class="font-weight-bold mb-0">Delivery Condition: </label>
              <select name="delivery_condition" id="edelivery_condition" class="form-control">';
                foreach($setting as $key=> $data){
                  if($data->delivery != ''){
                    $result .= '<option value="'. $data->s_id .'" ';
                    if( $data->s_id == $master->delivery_condition){
                      $result .= 'selected';
                    }
                    $result .= '>'. $data->delivery .'</option>';
                  }
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="eaccount_detail" class="font-weight-bold mb-0">Bank Detail: </label>
              <input type="text" name="account_detail" id="eaccount_detail" value="'.$master->account_detail.'" class="form-control" placeholder="Write account detail" autocomplete="off">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="erefer_by" class="font-weight-bold mb-0" >Refered By: </label>
              <select name="refer_by" class="form-control erefer_by" id="erefer_by">
                <option value="" >Select refered by</option>';
                foreach($employee as $keye=>$datae){
                  $result .= '<option value="'. $datae->emp_id .'" ';
                  if( $datae->emp_id == $master->refer_by){
                    $result .= 'selected';
                  }
                  $result .= ' >'. $datae->first_name .' '. $datae->last_name .'</option>';
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="enote" class="font-weight-bold mb-0">Bill Note: </label>
              <input type="text" name="note" value="'.$master->note.'" id="enote" class="form-control enote" placeholder="Enter bill note..." autocomplete="off" required="true">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="ebill_type" class="font-weight-bold mb-0">Bill Type: </label>
              <select name="bill_type"  class="form-control ebill_type" id="ebill_type" onchange="bill_typef()" required="true" >
                <option value="">Select Bill Type</option>
                <option value="new_bill" ';
                if($master->bill_type == "new_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >New Bill</option>
                <option value="repair_bill" ';
                if($master->bill_type == "repair_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Repair Bill</option>
                <option value="warranty_purpose_bill" ';
                if($master->bill_type == "warranty_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Warranty Purpose Bill</option>
                <option value="repair_warranty_purpose_bill" ';
                if($master->bill_type == "repair_warranty_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Repair Warranty Purpose Bill</option>
                <option value="warranty_purpose_replacement" ';
                if($master->bill_type == "warranty_purpose_replacement"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Warranty Purpose Replacement</option>
                <option value="return_purpose_bill" ';
                if($master->bill_type == "return_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Return Purpose Bill</option>
                <option value="test_purpose_bill" ';
                if($master->bill_type == "test_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Test Purpose Bill</option>
                <option value="backup_purpose" ';
                if($master->bill_type == "backup_purpose"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Backup Purpose Bill</option>
                <option value="software_setup_purpose" ';
                if($master->bill_type == "software_setup_purpose"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Software Setup Purpose Bill</option>
                <option value="gift_purpose_bill" ';
                if($master->bill_type == "gift_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Gift Purpose Challan</option>
                <option value="return_to_supplier" ';
                if($master->bill_type == "return_to_supplier"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Product Return To Supplier Challan</option>
              </select>
            </div>
          </div>
          <div class="col-md-4 esupplier_ids '.$supplider_display.' font-weight-bold">
            <div class="form-group">
              <label for="eproduct_delivery" class="mb-0">Product Replace/Delivery By:</label>
              <select name="product_delivery" class="form-control eproduct_delivery" id="eproduct_delivery" onchange="product_deliveryf(value)">
                <option value="">Select Replace/Delivery By</option>   
                <option value="office" '; 
                if($master->product_delivery == 'office'){
                  $result .= 'selected';
                }
                $result .= ' >From Office</option>                  
                <option value="supplier" '; 
                if($master->product_delivery == 'supplier'){
                  $result .= 'selected';
                }
                $result .= ' >From Supplier</option>                  
              </select>
            </div>
          </div>
          <div class="col-md-4 esupplier_ids '.$supplider_display.' font-weight-bold">
            <div class="form-group">
              <label for="esupplier_id" class="mb-0">Supplier:</label>
              <select name="supplier_id" class="form-control esupplier_id" id="esupplier_id" >
                <option value="">Select Supplier</option>';
                foreach($supplier as $skey => $values){
                  $result .= '<option value="'. $values->supplier_id .'" ';
                  if($values->supplier_id == $master->supplier_id){
                    $result .= 'selected';
                  }
                  $result .= ' >'. $values->company_name .'</option>';
                }
              $result .= '</select>
            </div>
          </div> ';  
          if (isset($master->workshop_bill_no)) {
            $result .= '<div class="col-md-4 eworkshop_area font-weight-bold">
              <div class="form-group">
                <label for="eworkshop_bill_no" class="mb-0">Workshop Bill No:</label>
                <select name="workshop_bill_no" class="form-control eworkshop_bill_no" id="eworkshop_bill_no" >
                  <option value="">Select bill no</option>
                  <option value="'.$master->workshop_bill_no.'" selected >'.$master->workshop_bill_no.'</option>';
                  foreach($workshop_bills as $skey => $valuewb){
                    $result .= '<option value="'. $valuewb->workshop_bill_no .'">'. $valuewb->workshop_bill_no .'</option>';
                  }                    
                $result .= '</select>
              </div>
            </div>';
          }else{
            $result .= '<div class="col-md-4 eworkshop_area d-none font-weight-bold">
              <div class="form-group">
                <label for="eworkshop_bill_no" class="mb-0">Workshop Bill No:</label>
                <select name="workshop_bill_no" class="form-control eworkshop_bill_no" id="eworkshop_bill_no" >
                  <option value="">Select bill no</option>';
                  foreach($workshop_bills as $skey => $valuewb){
                    $result .= '<option value="'. $valuewb->workshop_bill_no .'">'. $valuewb->workshop_bill_no .'</option>';
                  }                    
                $result .= '</select>
              </div>
            </div>';
          }
        $result .= '</div>    

        <table class="table table-hover table-striped table-responsive"  >
          <thead class="font-weight-bold bg-primary text-center">              
            <th class="align-middle px-1" style="width:220px;" >Product</th>
            <th class="align-middle px-1" style="width:60px;">Stock <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">W. O. <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">Delivered <br> Qty</th>
            <th class="align-middle px-1" style="width:100px;">Sale <br> Price</th>
            <th class="align-middle px-1" style="width:90px;">Discount</th>
            <th class="align-middle px-1" style="width:110px;">Total <br> Price</th> 
            <th class="align-middle px-1" >Warranty</th>                           
            <th class="align-middle px-1" >Action</th>
          </thead>
          <tbody>'; 
          $billProducts = $master->products->toArray();     
            foreach ($requisitionProducts as $key => $product) {
              $foundProductBill = array_search($product->product_id, array_column($billProducts, 'product_id')); 
              $stock_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
              if($billProducts[$foundProductBill]['product_id'] == $product->product_id){
                $discount = $billProducts[$foundProductBill]['discount'];
                $unit_price = $billProducts[$foundProductBill]['unit_price'];
                $sale_price = $billProducts[$foundProductBill]['sell_price'];
                $min_price = $product->unit_price;
                $sold_qty = $billProducts[$foundProductBill]['qty'];
              }else{
                $discount = 0;
                $unit_price = $product->unit_price;
                $sale_price = $product->unit_price;
                $min_price = $product->unit_price;
                $sold_qty = 0;                
              }
              $id = "'$product->product_id'";
              $result .= '<tr class="py-1 product_row'.$product->product_id.'">                
                <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true">  
                <input type="hidden" class="form-control product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" readonly="true"> 
                <td class="px-1 py-1 align-middle" >';
                  if ( $product->category_name == 'Inverter') {
                    $result .=  $product->category_name.'<br>                         
                    '.$product->sub_cat_name.'<br>';                          
                  }elseif($product->sub_cat_name == $product->product_name){                        
                  }else{
                    $result .=  $product->sub_cat_name.'<br>';
                  }                          
    
                  if( $product->name_type == 'Model'){
                    $result .= 'Model: '. $product->product_name;
                  }elseif( $product->name_type == 'Size'){
                    $result .= 'Size: '. $product->product_name;
                  }elseif( $product->name_type == 'Capacity'){
                    $result .= 'Capacity: '. $product->product_name;
                  }else{
                    $result .=  $product->product_name;
                  }              
                  $result .= '<br>Brand: '.$product->brand_name.'
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="';
                  if ($stock_qty) {
                    $result .= $stock_qty;
                  }else{
                    $result .= 0;
                  }
                  $result .= '" class="stock_qty'.$product->product_id.' px-1 text-right form-control" readonly="true">
                </td>    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right order_qty order_qty'.$product->product_id.'" name="order_qty[]" value="'.$product->qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
                </td>                
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right '; 
                  if ($sold_qty >0) {
                    $result .= ' border-success';
                  }
                  $result .= ' sale_qty sale_qty'.$product->product_id.'" name="qty[]" value="'.$sold_qty.'" onkeyup="sale_qtyf('.$id.')" onblur="product_slf('.$id.')" readonly="true"  onClick="this.select();" autocomplete="off"  >                       
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control px-1 text-right sell_price sell_price'.$product->product_id.'" name="sell_price[]" value="'.$unit_price.'" onkeyup="sell_pricef('.$id.')"  onblur="check_pricef('.$id.')" onClick="this.select();" autocomplete="off" >
                  <input type="hidden" class="form-control min_sell'.$product->product_id.' " value="'.$min_price.'" id="min_sell'.$product->product_id.'" > 
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$discount.'" min="0" onClick="this.select()" name="discount[]"  class="form-control text-right px-1 discount discount'.$product->product_id.'"  onkeyup="discountf('.$id.')" autocomplete="off" >    
                  <input type="hidden" value="'.($discount * $sold_qty).'" name="total_discount[]"  class="form-control total_discount total_discount'.$product->product_id.'"  >
                </td>            
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" name="line_total[]" value="'.($sold_qty * $sale_price).'" class="form-control px-1 text-right line_total line_total'.$product->product_id.'  form-control " readonly="true">
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$product->warranty.'" name="warranty[]" placeholder="Product Warranty" class="form-control px-1 text-right" autocomplete="off" readonly="true" >
                </td>                  
                <td class="px-1 py-1 align-middle" >
                  <i class="btn btn-sm btn-primary fa fa-eye mb-1 mr-1" onclick="previous_pricef('.$id.')"  ></i>                  
                </td>
              </tr>';                            
            }
          $result .= ' </tbody>
          <tbody>
            <tr>
              <th colspan="6" class="text-right font-weight-bold  pr-2 "> Total Amount: </th>
              <th class="text-left  px-0 ">
                <input type="text" value="'.$master->total_amount.'" class="etotal_amount form-control text-right px-1" name="total_amount" readonly="true">
              </th>
              <th colspan="2"></th>
            </tr>
            <tr>
            <th colspan="6" class="text-right font-weight-bold  pr-2"> Discount: </th>
            <th class="text-left  px-0">
              <input type="text" readonly="true" value="'.$master->discount.'"  onClick="this.select();"  class="enet_discount form-control text-right px-1" name="net_discount" autocomplete="off">
            </th>
            <th colspan="2"></th>
          </tr>

          <tr>
            <th colspan="6" class="text-right font-weight-bold pr-1 px-0 pr-2 text-right">
              <select name="vat_type" onchange="vat_typef(value)" id="" class="form-control evat_type px-1" style="width: 160px; float: right;" >
                <option value="vat_on_total" ';
                if($master->vat_type == 'ait'){
                  $result .= 'selected';
                }
                $result .= ' >AIT %</option>
                <option value="vat_on_total" ';
                if($master->vat_type == 'vat_on_total'){
                  $result .= 'selected';
                }
                $result .= ' >Vat on Total %</option>
                <option value="vat_and_ait" ';
                if($master->vat_type == 'vat_and_ait'){
                  $result .= 'selected';
                }
                $result .= ' >Vat and AIT %</option>
                <option value="vat_on_product" ';
                if($master->vat_type == 'vat_on_product'){
                  $result .= 'selected';
                }
                $result .= ' >Vat on Product %</option>
                <option value="vat_ait" ';
                if($master->vat_type == 'vat_ait'){
                  $result .= 'selected';
                }
                $result .= ' >Vat 5% and AIT 3%</option>
              </select>  
            </th>
            <th class="text-left  px-0 ">
              <input type="text" value="'.$master->vat.'" onkeyup="vatf()" onClick="this.select();"  class="evat text-right px-1 form-control" name="vat" autocomplete="off" >
              <input type="hidden" value="'.$master->vat_amount.'" name="vat_amount" class="evat_amount">
            </th>
            <th colspan="2"></th>
          </tr>
            <th colspan="6" class="text-right font-weight-bold pr-1 px-0 pr-2"> Grand Amount: </th>
            <th class="text-left  px-0 ">
              <input type="text" value="'.$master->grand_amount.'" class="egrand_amount form-control text-right px-1" name="grand_amount" readonly="true">
            </th>
            <th colspan="2"></th>
          </tr>
          </tbody>
        </table> 
        <div class="row">
          <div class="col-md-12 bg-secondary p-2">';
            if ($request->form_type == 'bill_edit') {
              $result .= '<button type="button" class="btn btn-primary update_btn float-right"  onclick="billFormUpdatef()">Bill Update</button>';
            }else{
              $result .= '<button type="button" class="btn btn-danger delete_btn float-right"  onclick="billFormDeletef()">Bill Delete</button>';
            }
          $result .= '</div>
        </div>
      </div>'; 
      return $result;
    }

    // challan product return with deatail and check it is delete request or edit request
    public function challan_product(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $challan_no = $request->challan_no;
      $customer_id = $request->customer_id; 
      $master = Challan_master::with('bill','products')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('challan_no', $challan_no)->first();
      $requisitionProducts = Requisition_detail::where('requisition_details.company_id',$company_id)->where('requisition_details.req_no',$master->bill->req_no)
      ->join('products','products.product_id','requisition_details.product_id')
      ->join('sub_categories','sub_categories.sub_cat_id','products.sub_category_id')
      ->join('categories','categories.category_id','sub_categories.category_id')
      ->join('product_types','product_types.type_id','categories.type_id')
      ->join('brands','brands.brand_id','products.brand_id')
      ->select('requisition_details.*','products.product_name','products.product_unit','products.name_type','products.description','brands.brand_name','product_types.type_name','categories.category_name','sub_categories.sub_cat_name')
      ->get();      
      $billProducts = Bill_detail::where('company_id',$company_id)->where('bill_no',$master->bill_no)->get();     
      $result = '<div class="col-md-12 ">  
        <p class="fw-bold text-danger" >Note: You can change only product qty and serial***</p>           
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <input type="hidden" name="req_no" class="ereq_no" value="'.$master->bill->req_no.'">
              <input type="hidden" name="customer_id" class="eecustomer_id" value="'.$master->customer_id.'">
              <label for="echallan_no" class="font-weight-bold mb-0" >Challan No: </label>
              <input type="text" name="challan_no" id="echallan_no" value="'.$master->challan_no.'" readonly="true" class="form-control">
              <input type="hidden" name="bill_no" value="'.$master->bill_no.'" readonly="true" >
            </div>
          </div>
  
          <div class="col-md-3">
            <div class="form-group">
              <label for="ecurrency" class="font-weight-bold mb-0" >Currency: </label>                  
              <select class="form-control" >
                <option>'.$master->bill->currency_name.'</option>
              </select>
            </div>
          </div>              
        
          <div class="col-md-3">
            <div class="form-group">
              <label for="ecurrency_rate" class="font-weight-bold mb-0" >Currency Rate: </label>
              <input type="text" id="ecurrency_rate" value="'.$master->bill->currency_rate.'" class="form-control">
            </div>
          </div>
  
          <div class="col-md-2">
            <div class="form-group">
              <label for="ebill_date" class="font-weight-bold mb-0" >Challan Date: </label>
              <input type="text" name="bill_date" id="ebill_date" value="'.date('d-m-Y', strtotime($master->challan_date)).'" class="date form-control">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="epayment_option" class="font-weight-bold mb-0">Payment Option: </label>
              <select id="epayment_option" class="form-control">
                <option>'. $master->bill->payment_name .'</option>
              </select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="edelivery_condition" class="font-weight-bold mb-0">Delivery Condition: </label>
              <select id="edelivery_condition" class="form-control">
                <option >'. $master->bill->delivery_name .'</option>
              </select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="eaccount_detail" class="font-weight-bold mb-0">Bank Detail: </label>
              <input type="text" id="eaccount_detail" value="'.$master->bill->account_detail.'" class="form-control" placeholder="Write account detail" autocomplete="off">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="erefer_by" class="font-weight-bold mb-0" >Refered By: </label>
              <select class="form-control erefer_by" id="erefer_by">
                  <option >'.ucwords(strtolower($master->bill->refer_name)) .'</option>
                </select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="enote" class="font-weight-bold mb-0">Challan Note: </label>
              <input type="text" name="note" value="'.$master->note.'" id="enote" class="form-control enote" placeholder="Enter challan note..." autocomplete="off" required="true">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="ebill_type" class="font-weight-bold mb-0">Challan Type: </label>
              <select name="bill_type"  class="form-control ebill_type text-capitalize" id="ebill_type"  readonly="true" >
                <option class="text-capitalize ">'.str_replace("_"," ",$master->challan_type).'</option>
              </select>
            </div>
          </div>
        </div>           

        <table class="table table-hover table-striped table-responsive"  >
          <thead class="font-weight-bold bg-primary text-center">              
            <th class="align-middle px-1" style="width:220px;" >Product</th>
            <th class="align-middle px-1" style="width:60px;">Stock <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">W. O. <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">Delivered <br> Qty</th>
            <th class="align-middle px-1" style="width:80px;">Sale <br> Qty</th>
            <th class="align-middle px-1" style="width:100px;">Sale <br> Price</th>
            <th class="align-middle px-1" style="width:90px;">Discount</th>
            <th class="align-middle px-1" style="width:110px;">Total <br> Price</th> 
            <th class="align-middle px-1" >Warranty</th>                           
            <th class="align-middle px-1" >Action</th>
          </thead>
          <tbody>';  
            $challanProducts = $master->products->toArray();   
            $billProducts = $billProducts->toArray();   
            foreach ($requisitionProducts as $key => $product) {
              $foundProductChallan = array_search($product->product_id, array_column($challanProducts, 'product_id')); 
              $foundProductBill = array_search($product->product_id, array_column($billProducts, 'product_id')); 
              $stock_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
              if($challanProducts[$foundProductChallan]['product_id'] == $product->product_id){
                // $result .= $challanProducts[$foundProductChallan]['product_id'].'<br>';

                $stock_qty += $challanProducts[$foundProductChallan]['qty'];
                $sale_qty = $challanProducts[$foundProductChallan]['qty'];
                $discount = $billProducts[$foundProductBill]['discount'];
                $unit_price = $billProducts[$foundProductBill]['unit_price'];
                $sale_price = $billProducts[$foundProductBill]['sell_price'];
                $min_price = $product->unit_price;
                $sold_qty = $billProducts[$foundProductBill]['qty'] - $challanProducts[$foundProductChallan]['qty'];
              }else{
                $sale_qty = 0;
                $discount = 0;
                $unit_price = $product->unit_price;
                $sale_price = $product->unit_price;
                $min_price = $product->unit_price;
                $sold_qty = $billProducts[$foundProductBill]['qty'];                
              }
              $id = "'$product->product_id'";
              $result .= '<tr class="py-1 product_row'.$product->product_id.'">                
                <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true">  
                <input type="hidden" class="form-control product_unit'.$product->product_id.'" name="product_unit[]" value="'.$product->product_unit.'" readonly="true"> 
                <td class="px-1 py-1 align-middle" >';
                  if ( $product->category_name == 'Inverter') {
                    $result .=  $product->category_name.'<br>                         
                    '.$product->sub_cat_name.'<br>';                          
                  }elseif($product->sub_cat_name == $product->product_name){                        
                  }else{
                    $result .=  $product->sub_cat_name.'<br>';
                  }                          
    
                  if( $product->name_type == 'Model'){
                    $result .= 'Model: '. $product->product_name;
                  }elseif( $product->name_type == 'Size'){
                    $result .= 'Size: '. $product->product_name;
                  }elseif( $product->name_type == 'Capacity'){
                    $result .= 'Capacity: '. $product->product_name;
                  }else{
                    $result .=  $product->product_name;
                  }              
                  $result .= '<br>Brand: '.$product->brand_name.'
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="';
                  if ($stock_qty) {
                    $result .= $stock_qty;
                  }else{
                    $result .= 0;
                  }
                  $result .= '" class="stock_qty'.$product->product_id.' px-1 text-right form-control" readonly="true">
                </td>    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right order_qty order_qty'.$product->product_id.'" name="order_qty[]" value="'.$product->qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
                </td>
                
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right sold_qty sold_qty'.$product->product_id.'" name="sold_qty[]" value="'.$sold_qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
                </td>
                
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right '; 
                  if ($sale_qty >0) {
                    $result .= ' border-success';
                  }
                  $result .= ' sale_qty sale_qty'.$product->product_id.'" name="qty[]" value="'.$sale_qty.'" onkeyup="sale_qtyf('.$id.')" onblur="product_slf('.$id.')"   onClick="this.select();" autocomplete="off"  >                       
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control px-1 text-right sell_price sell_price'.$product->product_id.'" name="sell_price[]" value="'.$unit_price.'" onkeyup="sell_pricef('.$id.')" readonly="true" onblur="check_pricef('.$id.')" onClick="this.select();" autocomplete="off" >
                  <input type="hidden" class="form-control min_sell'.$product->product_id.' " value="'.$min_price.'" id="min_sell'.$product->product_id.'" > 
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$discount.'" min="0" onClick="this.select()" name="discount[]"  class="form-control text-right px-1 discount discount'.$product->product_id.'"  onkeyup="discountf('.$id.')" autocomplete="off" >    
                  <input type="hidden" value="'.($discount * $sale_qty).'" name="total_discount[]"  class="form-control total_discount total_discount'.$product->product_id.'"  >
                </td>            
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" name="line_total[]" value="'.($sale_qty * $sale_price).'" class="form-control px-1 text-right line_total line_total'.$product->product_id.'  form-control " readonly="true">
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$product->warranty.'" name="warranty[]" placeholder="Product Warranty" class="form-control px-1 text-right" autocomplete="off" readonly="true" >
                </td>                
                <td class="px-1 py-1 align-middle" >
                  <i class="btn btn-sm btn-primary fa fa-eye mb-1 mr-1" onclick="previous_pricef('.$id.')"  ></i>
                  <i class="btn btn-sm btn-primary mb-1 mr-1 product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </i>
                    <!-- Serial modal start-->                    
                    <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="slmodaltitle'.$product->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered " role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="slmodaltitle'.$product->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>                            
                          <div class="modal-body " id="modal_sl'.$product->product_id.'">';                             
                            if ($product->product->product_unit == 'piece' || $product->product->product_unit == 'set') {
                              $b_serial = Bill_product_serial::where('product_id', $product->product_id)->where('challan_no', $master->challan_no)->select('product_sl')->pluck('product_sl')->toArray(); 
                              $bill_serial =  Product_serial::where('product_id', $product->product_id)->whereIn('product_sl', $b_serial)->get(); 
                              $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
                              $serials = $bill_serial->concat($serial);
                              foreach ($bill_serial as $keys => $serial_d) {
                                $sid = $product->product_id.'_'.$keys;
                                $slId = "'$sid'";
                                $result .= '<div class="row serial_select'.$product->product_id.'">
                                  <div class="form-group col-8 offset-2 ">
                                    <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$sid.' " onchange="productSerialCheck('.$slId.')" >
                                      <option value="">Select Product Serial</option>';
                                      foreach($serials as $key=>$serialskd){
                                        $result .= '<option value="'.$serialskd->product_sl.'" ';
                                        if ($serialskd->product_sl == $serial_d->product_sl) {
                                          $result .= 'selected';
                                        }
                                        $result .= '>'.$serialskd->product_sl.'</option>';
                                      }
                                    $result .= '</select>
                                    <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                    <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                                  </div>
                                </div>';                              
                              }
                            }else{
                              $bill_serial = Bill_product_serial::where('product_id', $product->product_id)->where('challan_no', $master->challan_no)->get(); 
                              $b_serial = Bill_product_serial::where('product_id', $product->product_id)->where('challan_no', $master->challan_no)->select('product_sl')->pluck('product_sl')->toArray(); 
                              $serialb =  Product_serial::where('product_id', $product->product_id)->whereIn('product_sl', $b_serial)->get(); 
                              $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
                              $serials = $serialb->concat($serial);
                              foreach ($bill_serial as $keys => $serial_d) {
                                $sid = $product->product_id.'_'.$keys;
                                $slId = "'$sid'";
                                $result .= '<div class="row serial_select'.$product->product_id.' slremove'.$sid.'">
                                  <div class="col-md-5 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Product Serial:</label>
                                      <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$sid.'  " onchange="productSerialCheck('.$slId.')" >
                                        <option value="">Select Product Serial</option>';
                                        foreach($serials as $key=>$serialskd){
                                          $result .= '<option value="'.$serialskd->product_sl.'" ';
                                          if ($serialskd->product_sl == $serial_d->product_sl) {
                                            $result .= 'selected';
                                            $sl_stock_qty = $serialskd->qty + $serial_d->qty;
                                            $sl_sale_qty =  $serial_d->qty;                                             
                                          }
                                          $result .= '>'.$serialskd->product_sl.'</option>';
                                        }
                                      $result .= '</select>
                                      <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                      
                                    </div>
                                  </div>
                                  <div class="col-md-3 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                      <input type="number" class="form-control text-right px-1 lot_stock_qty'.$sid.' " value="'.$sl_stock_qty.'" readonly="true"  >
                                    </div>
                                  </div>
                                  <div class="col-md-3 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                      <input type="number" class="form-control text-right px-1 qty_sl'.$product->product_id.' qty_sl'.$sid.' " name="qty_sl[]" value="'.$sl_sale_qty.'" onkeyup="lotSaleQtyf('.$slId.')" onclick="lotSaleQtyf('.$slId.')" >
                                      
                                    </div>
                                  </div>
                                  <div class="col-md-1 px-1">
                                    <div class="form-group mt-4">';
                                      if($keys == 0){
                                        $result .= '<i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>';
                                      }else{
                                        $result .= '<i class="btn btn-danger fa fa-minus" onclick="removeserialf('.$slId.')" ></i>';
                                      }
                                    $result .= '</div>
                                  </div>
                                </div>'; 
                              }
                            }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Serial modal end--> 

                </td>
              </tr>';                            
            }
          $result .= ' </tbody>
        </table> 
        <div class="row">
          <div class="col-md-12 bg-secondary p-2">';
            if ($request->form_type == 'challan_edit') {
              $result .= '<button type="button" class="btn btn-primary update_btn float-right"  onclick="challanFormUupdate()">Challan Update</button>';
            }else{
              $result .= '<button type="button" class="btn btn-danger delete_btn float-right"  onclick="challanFormDelete()">Challan Delete</button>';
            }
          $result .= '</div>
        </div>
      </div>'; 
      return $result;
    }


  /// bill update function
  public function bill_update(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $data = $request->all();
    $user_id = Auth::user()->emp_id;
    
    /// edit data insert in edit table 
    $master = Bill_master::with('products')->where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();
    $edit_id = Bill_edit_master::max('edit_id')+1;
    if ($edit_id == 1) {
      $edit_id = 100;
    }  
    if ($master->edit_status == 'open') {
      $data_em = array();
      $data_em['bill_no'] = $data['bill_no'];
      $data_em['company_id'] = $company_id;
      $data_em['edit_id'] = $edit_id;
      $data_em['req_no'] = $master->req_no;
      $data_em['customer_id'] = $master->customer_id;
      $data_em['total_amount'] = $master->total_amount;
      $data_em['vat'] = $master->vat;
      $data_em['vat_amount'] = $master->vat_amount;
      $data_em['vat_type'] = $master->vat_type;
      $data_em['discount'] = $master->discount;
      $data_em['grand_amount'] = $master->grand_amount;
      $data_em['count'] = $master->count;
      $data_em['bill_date'] = $master->bill_date;
      $data_em['attn_person'] = $master->attn_person;
      $data_em['cc_person'] = $master->cc_person;
      $data_em['payment_option'] = $master->payment_option;
      $data_em['delivery_condition'] = $master->delivery_condition;
      $data_em['currency'] = $master->currency;
      $data_em['currency_rate'] = $master->currency_rate;
      $data_em['account_detail'] = $master->account_detail;
      $data_em['workshop_bill_no'] = $master->workshop_bill_no;
      $data_em['user_id'] = $master->user_id;
      $data_em['checked_by'] = $master->checked_by;
      $data_em['approved_by'] = $master->approved_by;
      $data_em['refer_by'] = $master->refer_by;
      $data_em['edit_user'] = $user_id;
      $data_em['created_at'] = $master->created_at;
      $data_em['updated_at'] = Carbon::now();
      $result_em = Bill_edit_master::insert($data_em);

      $billOldProducts = array();
      foreach ($master->products as $key => $valuep) {
        $billOldProducts[] = [
          'bill_no' => $valuep->bill_no,
          'company_id' => $valuep->company_id,
          'edit_id' => $edit_id,
          'req_no' => $valuep->req_no,
          'customer_id' => $valuep->customer_id, 
          'product_id' => $valuep->product_id, 
          'purchase_price' => $valuep->purchase_price, 
          'unit_price' => $valuep->unit_price, 
          'discount' => $valuep->discount, 
          'sell_price' => $valuep->sell_price, 
          'qty' => $valuep->qty, 
          'warranty' => $valuep->warranty, 
          'total_price' => $valuep->total_price,
          'created_at' => $valuep->created_at,
          'updated_at' => Carbon::now(),
        ];          
      }
      Bill_edit_detail::insert($billOldProducts); 

      /// start data update section
      $update_bm = array();
      $update_bm['supplier_id'] = $data['supplier_id'];
      $update_bm['total_amount'] = $data['total_amount'];
      $update_bm['discount'] = $data['net_discount'];
      $update_bm['vat'] = $data['vat'];
      $update_bm['vat_amount'] = $data['vat_amount'];
      $update_bm['vat_type'] = $data['vat_type'];
      $update_bm['grand_amount'] = $data['grand_amount'];          
      $update_bm['due_amount'] = ($data['grand_amount'] - $master->paid_amount);          
      $update_bm['bill_type'] = $data['bill_type'];          
      $update_bm['authorization_type'] = 'general';          
      $update_bm['refer_by'] = $data['refer_by'];          
      $update_bm['note'] = $data['note'];   
      $update_bm['bill_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
      $update_bm['payment_option'] = $data['payment_option'];
      $update_bm['delivery_condition'] = $data['delivery_condition'];
      $update_bm['currency'] = $data['currency'];
      $update_bm['currency_rate'] = $data['currency_rate'];
      $update_bm['workshop_bill_no'] = $data['workshop_bill_no'];
      $update_bm['account_detail'] = $data['account_detail'];
      $update_bm['user_id'] = $user_id;         
      $update_bm['product_delivery'] = $data['product_delivery'];         
      $update_bm['updated_at'] = Carbon::now();         
      $update_bm['edit_status'] = 'open'; 
      $update_bm['checked_by'] = null; 
      $update_bm['approved_by'] = null; 
      $result_um = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->update($update_bm);
      $result_um = Challan_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->update(['challan_type'=>$data['bill_type'], 'updated_at'=>Carbon::now()]);
      // data insert in bill details table      
      foreach ($data['product_id'] as $key => $value) {
        if($data['qty'][$key] > 0){
          $sell_price = $data['sell_price'][$key] - $data['discount'][$key];
          $data_d = array();
          $data_d['unit_price'] = $data['sell_price'][$key]; 
          $data_d['discount'] = $data['discount'][$key]; 
          $data_d['sell_price'] = number_format((float)$sell_price, 2, '.', ''); 
          $data_d['total_price'] = $data['line_total'][$key]; 
          $data_d['created_at'] = Carbon::now(); 
          $result_d = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$data['product_id'][$key])->update($data_d);          
        }
      }
      Toastr::success('Bill updated successfully','updated');
      return back();
      
    }else{
      Toastr::warning('Bill is locked','Fail');
      return back();
    }
  }

  /// challan update function
  public function challan_update(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $data = $request->all();
    $user_id = Auth::user()->emp_id; 

    /// edit data insert in edit table 
    $billMaster = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();
    $master = Challan_master::with('products')->where('company_id', $company_id)->where('challan_no', $data['challan_no'])->first();
    $edit_cid = Challan_edit_master::max('edit_id')+1;       
    if ($edit_cid == 1) {
      $edit_cid = 100;
    }
    if ($master->edit_status == 'open') {
        /// data insert in challan edit master table
      $data_ecm = array();
      $data_ecm['bill_no'] = $master->bill_no;
      $data_ecm['challan_no'] = $master->challan_no;
      $data_ecm['edit_id'] = $edit_cid;
      $data_ecm['company_id'] = $company_id;
      $data_ecm['customer_id'] = $master->customer_id;
      $data_ecm['count'] = $master->count;
      $data_ecm['checked_by'] = $master->checked_by;
      $data_ecm['authorized'] = $master->authorized;
      $data_ecm['user_id'] = $master->user_id;
      $data_ecm['created_at'] = $master->created_at;
      $data_ecm['updated_at'] = now();
      $result_ecm = Challan_edit_master::insert($data_ecm);

      // challan product insert in edit detail
      $oldChallanProducts = array();
      $oldbillProducts = array();
      foreach ($master->products as $key => $valuep) {
        $oldChallanProducts[] = [
          'challan_no' => $valuep->challan_no,
          'bill_no' => $valuep->bill_no,
          'company_id' => $company_id,
          'edit_id' => $edit_cid,
          'product_id' => $valuep->product_id, 
          'qty' => $valuep->qty, 
          'warranty' => $valuep->warranty, 
          'created_at' => $valuep->created_at, 
          'updated_at' => Carbon::now(), 
        ];   
        $bill = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$valuep->product_id)->first(); 
        $oldbillProducts['qty'] = ($bill->qty - $valuep->qty);
        $oldbillProducts['total_price'] = ($bill->total_price * ($bill->qty - $valuep->qty));
        Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$valuep->product_id)->update($oldbillProducts);
      }
      $result_ecm = Challan_edit_detail::insert($oldChallanProducts);

      // challan product serial insert edit product serial table
      $serial = Bill_product_serial::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->get();
      $oldSerials = array();
      foreach ($serial as $key => $values) {
        $oldSerials[] = [
          'bill_no' => $values->bill_no,
          'challan_no' => $values->challan_no,
          'company_id' => $company_id,
          'edit_id' => $edit_cid,
          'lot_no' => $values->lot_no,
          'product_id' => $values->product_id,
          'customer_id' => $values->customer_id,
          'product_sl' => $values->product_sl,
          'serial_type' => $values->serial_type, 
          'qty' => $values->qty, 
          'created_at' => Carbon::now(), 
        ];       

        $check = Product_serial::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_sl', $values->product_sl)->where('product_id', $values->product_id)->first();
        $data_uu = array();
        $data_uu['qty'] = $check->qty + $values->qty;
        $data_uu['status'] = 1;
        $data_uu['updated_at'] = Carbon::now();
        Product_serial::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_sl', $values->product_sl)->where('product_id', $values->product_id)->update($data_uu);

        $location = Location_detail::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_id', $values->product_id)->first();
        $data_lu = array();
        $data_lu['qty'] = $location->qty + $values->qty;
        $data_lu['status'] = 1;
        $data_lu['updated_at'] = Carbon::now();
        Location_detail::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_id', $values->product_id)->update($data_lu);


        $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $values->product_id)->where('lot_no', $values->lot_no)->first();
        $data_pd = array();
        $data_pd['countdown_qty'] = $purchase_d->countdown_qty + $values->qty;
        
        if ($data_pd['countdown_qty'] > 0) {
          $data_pd['status'] = 1;
        }else{
          $data_pd['status'] = 0;
        }
        $data_pd['updated_at'] = Carbon::now();
        $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $values->product_id)->where('lot_no', $values->lot_no)->update($data_pd);      

        // data update in product stock table
        $stocku = Product_stock::where('company_id', $company_id)->where('product_id', $values->product_id)->first();
        $data_sus = array();
        $data_sus['qty'] = $stocku->qty + $values->qty;
        $data_sus['sale_qty'] = $stocku->sale_qty - $values->qty;        
        $data_sus['status'] = 1;        
        $data_sus['updated_at'] = Carbon::now();
        $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $values->product_id)->update($data_sus);
        
      }
      $result_s = Bill_edit_product_serial::insert($oldSerials);
      Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('qty',0)->delete();
      Challan_detail::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->delete();
      Bill_product_serial::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->delete();
      // edit data insert section end //


      /// start data update section
      Challan_master::where('company_id', $company_id)->where('challan_no', $master->challan_no)->update(['user_id'=>Auth::user()->emp_id, 'note' => $data['note'], 'authorized'=>NULL, 'checked_by'=>NULL, 'challan_date'=>date_format(date_create($data['bill_date']),"Y-m-d"), 'challan_type'=>$data['bill_type'], 'updated_at'=>Carbon::now()]);
      // data insert in bill details table      
      // data insert in bill details table   
      $billDetail = array();     
      $challanDetail = array();     
      foreach ($data['product_id'] as $key => $value) {
        if($data['qty'][$key] > 0){
          $sell_price = $data['sell_price'][$key] - $data['discount'][$key];
          $billCheck = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$data['product_id'][$key])->first();
          if ($billCheck) {
            $updateDe['qty'] = $billCheck->qty + $data['qty'][$key];
            $updateDe['total_price'] = round($updateDe['qty'] * $billCheck->sell_price);
            Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$data['product_id'][$key])->update($updateDe);
          }else{
            $billDetail[] = [
              'bill_no' => $data['bill_no'],
              'company_id' => $company_id,
              'req_no' => $data['req_no'],
              'customer_id' => $data['customer_id'], 
              'product_id' => $data['product_id'][$key], 
              'purchase_price' => 0, 
              'unit_price' => $data['sell_price'][$key], 
              'discount' => $data['discount'][$key], 
              'sell_price' => number_format((float)$sell_price, 2, '.', ''), 
              'qty' => $data['qty'][$key], 
              'warranty' => $data['warranty'][$key], 
              'total_price' => $data['line_total'][$key], 
              'created_at' => Carbon::now(),
            ];                
          }

          /// data insert in challan detail table
          $challanDetail[] = [
            'challan_no' => $data['challan_no'],
            'bill_no' => $data['bill_no'],
            'company_id' => $company_id,
            'product_id' => $data['product_id'][$key], 
            'qty' => $data['qty'][$key], 
            'warranty' => $data['warranty'][$key], 
            'created_at' => Carbon::now(), 
          ];
          // data update in product stock table
          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
          $update_su = array();
          $update_su['qty'] = $stock->qty - $data['qty'][$key];
          $update_su['sale_qty'] = $stock->sale_qty + $data['qty'][$key];
          if ($update_su['qty'] > 0) {
            $update_su['status'] = 1;
          }else{
            $update_su['status'] = 0;
          }
          $update_su['updated_at'] = Carbon::now();
          $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update($update_su); 
        }
      }
      $result_d = Bill_detail::insert($billDetail);
      $result_cd = Challan_detail::insert($challanDetail);

      $grand_amount = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->sum('total_price');
      $net_discount = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->sum('discount');
      $masterUpdate['total_amount'] = ($grand_amount - $net_discount);
      $masterUpdate['discount'] = $net_discount;    
      $vat = 0;  
      if ($billMaster->vat > 0) {
        $vat = round(($grand_amount * $billMaster->vat)/100);
        $masterUpdate['vat_amount'] = $vat;
      }          
      $masterUpdate['grand_amount'] = $grand_amount + $vat;          
      $masterUpdate['due_amount'] = (($grand_amount + $vat) - $billMaster->paid_amount);
      $result_m = Bill_master::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->update($masterUpdate);

      /// data store in product serial table and update other related table        
      if (isset($data['product_sl'])) {
        foreach ($data['product_sl'] as $key => $value) {
          $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->first();
          // data insert in bill product serial table
          $data_s = array();
          $data_s['bill_no'] = $data['bill_no'];
          $data_s['challan_no'] = $data['challan_no'];
          $data_s['company_id'] = $company_id;
          $data_s['lot_no'] = $stock_p->lot_no;
          $data_s['product_id'] = $data['product_sl_id'][$key];
          $data_s['customer_id'] = $data['customer_id'];
          $data_s['product_sl'] = $data['product_sl'][$key];
          $data_s['qty'] = $data['qty_sl'][$key]; 
          $data_s['serial_type'] = $stock_p->serial_type; 
          $data_s['created_at'] = Carbon::now(); 
          $result_s = Bill_product_serial::insert($data_s);
          
          // product serial table update
          $data_ps = array();
          $data_ps['qty'] = $stock_p->qty - $data['qty_sl'][$key];
          if ($data_ps['qty'] > 0) {
            $data_ps['status'] = 1;
          }else{
            $data_ps['status'] = 0;
          }
          $data_ps['updated_at'] = Carbon::now();
          $result_ps = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('lot_no', $stock_p->lot_no)->where('product_id', $data['product_sl_id'][$key])->update($data_ps);

          /// purchase details table update
          $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->first();
          $data_pd = array();
          $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $data['qty_sl'][$key];              
          if ($data_pd['countdown_qty'] > 0) {
            $data_pd['status'] = 1;
          }else{
            $data_pd['status'] = 0;
          }
          $data_pd['updated_at'] = Carbon::now();
          $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->update($data_pd);

          /// location detail update
          $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->first();
          $data_pl = array();
          $data_pl['qty'] = $location_d->qty - $data['qty_sl'][$key];
          if ($data_pl['qty'] > 0) {
            $data_pl['status'] = 1;
          }else{
            $data_pl['status'] = 0;
          }
          $data_pl['updated_at'] = Carbon::now();
          $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->update($data_pl);
        }
      }

      Toastr::success('Challan updated successfully','updated');
      return back();
    }else{
      Toastr::warning('Challan is locked','Fail');
      return back();
    }
  }

  /// delete function
  public function dbill_product(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $bill_no = $request->bill_no;
    $customer_id = $request->customer_id;  
    // $bill_products = Bill_detail::with('product')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $bill_no)->get();
    $master = Bill_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $bill_no)->first();
    $supplier = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
    $setting = Setting::where('company_id', $company_id)->get();
    $products = Requisition_detail::where('company_id', $company_id)->where('req_no',$master->req_no)->get();
    $country = Country::all();
    $employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
    $bill_nos = Bill_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no','!=',$bill_no)->where('req_no', $master->req_no)->select('bill_no')->pluck('bill_no')->toArray();
    $result = '';      
      $result .= '<div class="col-md-12 ">             
        <div class="row">';
          if ($master->edit_status == 'locked') {
            $result .= '<div class="col-md-12">
              <span class="font-weight-bold text-danger p-2">This bill is locked.</span>
            </div>';              
          }
          $result .= '<div class="col-md-4">
            <div class="form-group">
              <input type="hidden" name="req_no" class="dreq_no" value="'.$master->req_no.'">
              <input type="hidden" name="customer_id" class="decustomer_id" value="'.$master->customer_id.'">
              <label for="dbill_no" class="font-weight-bold mb-0" >Bill No: </label>
              <input type="text" name="bill_no" id="dbill_no" value="'.$master->bill_no.'" readonly="true" class="form-control">
            </div>
          </div>
  
          <div class="col-md-3">
            <div class="form-group">
              <label for="dcurrency" class="font-weight-bold mb-0" >Currency: </label>                  
              <select name="currency" id="dcurrency" class="form-control" >
                <option value="">Select Currency</option>';
                foreach($country as $key=>$data){
                  $result .= '<option value="'. $data->id .'" ';
                  if ($data->id == $master->currency) {
                    $result .= 'selected';
                  }
                  $result .= '>'. $data->currency .'</option>';
                }
              $result .= '</select>
            </div>
          </div>              
        
          <div class="col-md-3">
            <div class="form-group">
              <label for="dcurrency_rate" class="font-weight-bold mb-0" >Currency Rate: </label>
              <input type="text" name="currency_rate" id="dcurrency_rate" value="'.$master->currency_rate.'" class="form-control">
            </div>
          </div>
  
          <div class="col-md-2">
            <div class="form-group">
              <label for="dbill_date" class="font-weight-bold mb-0" >Bill Date: </label>
              <input type="text" name="bill_date" id="dbill_date" value="'.date('d-m-Y', strtotime($master->bill_date)).'" class="date form-control">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="dpayment_option" class="font-weight-bold mb-0">Payment Option: </label>
              <select name="payment_option" id="dpayment_option" class="form-control">';
                foreach($setting as $key=> $data){
                  if($data->payment != ''){
                    $result .= '<option value="'. $data->s_id .'" ';
                    if( $data->s_id == $master->payment_option){
                      $result .= 'selected';
                    }
                    $result .= ' >'. $data->payment .'</option>';
                  }
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="ddelivery_condition" class="font-weight-bold mb-0">Delivery Condition: </label>
              <select name="delivery_condition" id="ddelivery_condition" class="form-control">';
                foreach($setting as $key=> $data){
                  if($data->delivery != ''){
                    $result .= '<option value="'. $data->s_id .'" ';
                    if( $data->s_id == $master->delivery_condition){
                      $result .= 'selected';
                    }
                    $result .= '>'. $data->delivery .'</option>';
                  }
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="daccount_detail" class="font-weight-bold mb-0">Bank Detail: </label>
              <input type="text" name="account_detail" id="daccount_detail" value="'.$master->account_detail.'" class="form-control" placeholder="Write account detail" autocomplete="off">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="drefer_by" class="font-weight-bold mb-0" >Refered By: </label>
              <select name="refer_by" class="form-control erefer_by" id="drefer_by">
                <option value="" >Select refered by</option>';
                foreach($employee as $keye=>$datae){
                  $result .= '<option value="'. $datae->emp_id .'" ';
                  if( $datae->emp_id == $master->refer_by){
                    $result .= 'selected';
                  }
                  $result .= ' >'. $datae->first_name .' '. $datae->middle_name .' '. $datae->last_name .'</option>';
                }
              $result .= '</select>
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="dnote" class="font-weight-bold mb-0">Bill Note: </label>
              <input type="text" name="note" value="'.$master->note.'" id="dnote" class="form-control enote" placeholder="Enter bill note..." autocomplete="off" required="true">
            </div>
          </div>
  
          <div class="col-md-4">
            <div class="form-group">
              <label for="dbill_type" class="font-weight-bold mb-0">Bill Type: </label>
              <select name="bill_type"  class="form-control ebill_type" id="dbill_type" onchange="bill_typef()" required="true" >
                <option value="">Select Bill Type</option>
                <option value="new_bill" ';
                if($master->bill_type == "new_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >New Bill</option>
                <option value="repair_bill" ';
                if($master->bill_type == "repair_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Repair Bill</option>
                <option value="warranty_purpose_bill" ';
                if($master->bill_type == "warranty_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Warranty Purpose Bill</option>
                <option value="repair_warranty_purpose_bill" ';
                if($master->bill_type == "repair_warranty_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Repair Warranty Purpose Bill</option>
                <option value="warranty_purpose_replacement" ';
                if($master->bill_type == "warranty_purpose_replacement"){
                  $result .= 'selected';
                  $supplider_display = '';
                }
                $result .= ' >Warranty Purpose Replacement</option>
                <option value="return_purpose_bill" ';
                if($master->bill_type == "return_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Return Purpose Bill</option>
                <option value="test_purpose_bill" ';
                if($master->bill_type == "test_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Test Purpose Bill</option>
                <option value="backup_purpose" ';
                if($master->bill_type == "backup_purpose"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Backup Purpose Bill</option>
                <option value="software_setup_purpose" ';
                if($master->bill_type == "software_setup_purpose"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Software Setup Purpose Bill</option>
                <option value="gift_purpose_bill" ';
                if($master->bill_type == "gift_purpose_bill"){
                  $result .= 'selected';
                  $supplider_display = 'd-none';
                }
                $result .= ' >Gift Purpose Challan</option>
                <option value="return_to_supplier" ';
                  if($master->bill_type == "return_to_supplier"){
                    $result .= 'selected';
                    $supplider_display = 'd-none';
                  }
                  $result .= ' >Product Return To Supplier Challan</option>
              </select>
            </div>
          </div>';

          if (isset($master->workshop_bill_no)) {
            $result .= '<div class="col-md-4 eworkshop_area font-weight-bold">
              <div class="form-group">
                <label for="eworkshop_bill_no" class="mb-0">Workshop Bill No:</label>
                <select name="workshop_bill_no" class="form-control eworkshop_bill_no" id="eworkshop_bill_no" >
                  <option value="">Select bill no</option>
                  <option value="'.$master->workshop_bill_no.'" selected >'.$master->workshop_bill_no.'</option>
                  </select>
              </div>
            </div>';
          }
  
          $result .= '<div class="col-md-4 dsupplier_ids '.$supplider_display.' font-weight-bold">
            <div class="form-group">
              <label for="dsupplier_id" class="mb-0">Supplier:</label>
              <select name="supplier_id" class="form-control dsupplier_id" id="dsupplier_id" >
                <option value="">Select Supplier</option>';
                foreach($supplier as $skey => $values){
                  $result .= '<option value="'. $values->supplier_id .'" ';
                  if($values->supplier_id == $master->supplier_id){
                    $result .= 'selected';
                  }
                  $result .= ' >'. $values->company_name .'</option>';
                }
              $result .= '</select>
            </div>
          </div>            
          
          <div class="col-md-4 esupplier_ids '.$supplider_display.' font-weight-bold">
            <div class="form-group">
              <label for="dproduct_delivery" class="mb-0">Product Replace/Delivery By:</label>
              <select name="product_delivery" class="form-control dproduct_delivery" id="dproduct_delivery">
                <option value="office" '; 
                if($master->product_delivery == 'office'){
                  $result .= 'selected';
                }
                $result .= ' >From Office</option>                  
                <option value="supplier" '; 
                if($master->product_delivery == 'supplier'){
                  $result .= 'selected';
                }
                $result .= ' >From Supplier</option>                  
              </select>
            </div>
          </div>  

        </div>    

        <table class="table table-hover table-striped table-responsive"  >
          <thead class="font-weight-bold bg-primary text-center">              
            <th class="align-middle px-1" style="width:220px;" >Product</th>
            <th class="align-middle px-1" style="width:60px;">Stock <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">W. O. <br> Qty</th>
            <th class="align-middle px-1" style="width:60px;">Delivered <br> Qty</th>
            <th class="align-middle px-1" style="width:80px;">Sale <br> Qty</th>
            <th class="align-middle px-1" style="width:100px;">Sale <br> Price</th>
            <th class="align-middle px-1" style="width:90px;">Discount</th>
            <th class="align-middle px-1" style="width:110px;">Total <br> Price</th> 
            <th class="align-middle px-1" >Warranty</th>                           
            <th class="align-middle px-1" >Action</th>
          </thead>
          <tbody>';      
            foreach ($products as $key => $product) {
              $stock_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
              $sold_qty = Bill_detail::where('company_id', $company_id)->where('product_id', $product->product_id)->where('bill_no','!=',$master->bill_no)->whereIn('bill_no',$bill_nos)->sum('qty');
              $pro_check = Bill_detail::where('company_id',$company_id)->where('bill_no', $bill_no)->where('product_id', $product->product_id)->first();
              if ($pro_check) {
                $stock_qty += $pro_check->qty;
                $sale_qty = $pro_check->qty;
                $discount = $pro_check->discount;
                $unit_price = $pro_check->unit_price;
                $sale_price = $pro_check->sell_price;
                $min_price = $product->unit_price;
              }else{
                $sale_qty = 0;
                $discount = 0;
                $unit_price = $product->unit_price;
                $sale_price = $product->unit_price;
                $min_price = $product->unit_price;
              }
              $id = "'$product->product_id'";
              $result .= '<tr class="py-1 ">                
                <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                <td class="px-1 py-1 align-middle" >';
                  if ( $product->product->category_name == 'Inverter') {
                    $result .=  $product->product->category_name.'<br>                         
                    '.$product->product->sub_cat_name.'<br>';                          
                  }elseif($product->product->sub_cat_name == $product->product->product_name){                        
                  }else{
                    $result .=  $product->product->sub_cat_name.'<br>';
                  }                          
    
                  if( $product->product->name_type == 'Model'){
                    $result .= 'Model: '. $product->product->product_name;
                  }elseif( $product->product->name_type == 'Size'){
                    $result .= 'Size: '. $product->product->product_name;
                  }elseif( $product->product->name_type == 'Capacity'){
                    $result .= 'Capacity: '. $product->product->product_name;
                  }else{
                    $result .=  $product->product->product_name;
                  }
              
                  $result .= '<br>Brand: '.$product->product->brand_name.'
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="';
                  if ($stock_qty) {
                    $result .= $stock_qty;
                  }else{
                    $result .= 0;
                  }
                  $result .= '" class="stock_qty'.$product->product_id.' px-1 text-right form-control" readonly="true">
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right " name="order_qty[]" value="'.$product->qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
                </td>
                
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right " name="sold_qty[]" value="'.$sold_qty.'"  onClick="this.select();" autocomplete="off" readonly="true" >                       
                </td>
                
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control  px-1 text-right '; 
                  if ($sale_qty >0) {
                    $result .= ' border-success';
                  }
                  $result .= ' sale_qty sale_qty'.$product->product_id.'" name="qty[]" value="'.$sale_qty.'"  onClick="this.select();" autocomplete="off" readonly="true"  >                       
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" class="form-control px-1 text-right " name="sell_price[]" value="'.$unit_price.'"  readonly="true" autocomplete="off" >
    
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$discount.'" min="0" onClick="this.select()" name="discount[]"  class="form-control text-right px-1 "  autocomplete="off" readonly="true" >
    
                </td>            
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" name="line_total[]" value="'.($sale_qty * $sale_price).'" class="form-control px-1 text-right  form-control " readonly="true" >
                </td>
    
                <td class="px-1 py-1 align-middle" >
                  <input type="text" value="'.$product->warranty.'" name="warranty[]" placeholder="Product Warranty" class="form-control px-1 text-right" autocomplete="off" readonly="true" >
                </td>
                
                <td class="px-1 py-1 align-middle" >
                  <i class="btn btn-sm btn-primary fa fa-eye mb-1 mr-1" onclick="previous_pricef('.$id.')"  ></i>';                     
                                  
                  $result .= '<i class="btn btn-sm btn-primary mb-1 mr-1 product_sl'.$product->product_id.'" onclick="product_slf('.$id.')" > SL </i>
                    <!-- Serial modal start-->                    
                    <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="slmodaltitle'.$product->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered " role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="slmodaltitle'.$product->product_id.'">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>                            
                          <div class="modal-body " id="modal_sl'.$product->product_id.'">';                             
                            if ($product->product->product_unit == 'piece' || $product->product->product_unit == 'set') {
                              $b_serial = Bill_product_serial::where('product_id', $product->product_id)->where('bill_no', $bill_no)->select('product_sl')->pluck('product_sl')->toArray(); 
                              $bill_serial =  Product_serial::where('product_id', $product->product_id)->whereIn('product_sl', $b_serial)->get(); 
                              $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
                              $serials = $bill_serial->concat($serial);
                              foreach ($bill_serial as $keys => $serial_d) {
                                $sid = $product->product_id.'_'.$keys;
                                $slId = "'$sid'";
                                $result .= '<div class="row serial_select'.$product->product_id.'">
                                  <div class="form-group col-8 offset-2 ">
                                    <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$sid.' " readonly="true"  >
                                      <option value="">Select Product Serial</option>';
                                      foreach($serials as $key=>$serialskd){
                                        $result .= '<option value="'.$serialskd->product_sl.'" ';
                                        if ($serialskd->product_sl == $serial_d->product_sl) {
                                          $result .= 'selected';
                                        }
                                        $result .= '>'.$serialskd->product_sl.'</option>';
                                      }
                                    $result .= '</select>
                                    <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                    <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                                  </div>
                                </div>';                              
                              }
                            }else{
                              $bill_serial = Bill_product_serial::where('product_id', $product->product_id)->where('bill_no', $bill_no)->get(); 
                              $b_serial = Bill_product_serial::where('product_id', $product->product_id)->where('bill_no', $bill_no)->select('product_sl')->pluck('product_sl')->toArray(); 
                              $serialb =  Product_serial::where('product_id', $product->product_id)->whereIn('product_sl', $b_serial)->get(); 
                              $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
                              $serials = $serialb->concat($serial);
                              foreach ($bill_serial as $keys => $serial_d) {
                                $sid = $product->product_id.'_'.$keys;
                                $slId = "'$sid'";
                                $result .= '<div class="row serial_select'.$product->product_id.' slremove'.$sid.'">
                                  <div class="col-md-5 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Product Serial:</label>
                                      <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck'.$product->product_id.' sl_duplicate_check'.$sid.'  " >
                                        <option value="">Select Product Serial</option>';
                                        foreach($serials as $key=>$serialskd){
                                          $result .= '<option value="'.$serialskd->product_sl.'" ';
                                          if ($serialskd->product_sl == $serial_d->product_sl) {
                                            $result .= 'selected';
                                            $sl_stock_qty = $serialskd->qty + $serial_d->qty;
                                            $sl_sale_qty =  $serial_d->qty;                                             
                                          }
                                          $result .= '>'.$serialskd->product_sl.'</option>';
                                        }
                                      $result .= '</select>
                                      <input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                      
                                    </div>
                                  </div>
                                  <div class="col-md-3 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                      <input type="number" class="form-control text-right px-1 lot_stock_qty'.$sid.' " value="'.$sl_stock_qty.'" readonly="true"  >
                                    </div>
                                  </div>
                                  <div class="col-md-3 px-1">
                                    <div class="form-group">
                                      <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                      <input type="number" class="form-control text-right px-1 qty_sl'.$product->product_id.' qty_sl'.$sid.' " name="qty_sl[]" value="'.$sl_sale_qty.'"  >
                                      
                                    </div>
                                  </div>
                                </div>'; 
                              }
                            }
                          $result .= '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Serial modal end--> 

                </td>
              </tr>';                            
            }
          $result .= ' </tbody>
          <tbody>
            <tr>
              <th colspan="7" class="text-right font-weight-bold  pr-2 "> Total Amount: </th>
              <th class="text-left  px-0 ">
                <input type="text" value="'.$master->total_amount.'" class="dtotal_amount form-control text-right px-1" name="total_amount" readonly="true">
              </th>
              <th colspan="2"></th>
            </tr>
            <tr>
            <th colspan="7" class="text-right font-weight-bold  pr-2"> Discount: </th>
            <th class="text-left  px-0">
              <input type="text" readonly="true" value="'.$master->discount.'"  onClick="this.select();"  class="enet_discount form-control text-right px-1" name="net_discount" autocomplete="off">
            </th>
            <th colspan="2"></th>
          </tr>

          <tr>
            <th colspan="7" class="text-right font-weight-bold pr-1 px-0 pr-2 text-right">
              <select name="vat_type" readonly="true" onchange="vat_typef(value)" id="" class="form-control evat_type px-1" style="width: 160px; float: right;" >
                <option value="vat_on_total" ';
                if($master->vat_type == 'ait'){
                  $result .= 'selected';
                }
                $result .= ' >AIT %</option>
                <option value="vat_on_total" ';
                if($master->vat_type == 'vat_on_total'){
                  $result .= 'selected';
                }
                $result .= ' >Vat on Total %</option>
                <option value="vat_and_ait" ';
                if($master->vat_type == 'vat_and_ait'){
                  $result .= 'selected';
                }
                $result .= ' >Vat and AIT %</option>
                <option value="vat_on_product" ';
                if($master->vat_type == 'vat_on_product'){
                  $result .= 'selected';
                }
                $result .= ' >Vat on Product %</option>
                <option value="vat_ait" ';
                if($master->vat_type == 'vat_ait'){
                  $result .= 'selected';
                }
                $result .= ' >Vat 5% and AIT 3%</option>
              </select>  
            </th>
            <th class="text-left  px-0 ">
              <input type="text" readonly="true" value="'.$master->vat.'" onkeyup="vatf()" onClick="this.select();"  class="evat text-right px-1 form-control" name="vat" autocomplete="off" >
              <input type="hidden" value="'.$master->vat_amount.'" name="vat_amount" class="evat_amount">
            </th>
            <th colspan="2"></th>
          </tr>';

          // if ($master->return_amount>0) {
          //   $returnma = Sales_return_due::where('company_id', $company_id)->where('customer_id', $customer_id)->first();
          //   $tot_return = $returnma->due_amount + $master->return_amount;
          //   $result .= '<tr class="">
          //   <th colspan="7" class="text-right font-weight-bold pr-1 px-0 pr-2"> Return Amount: </th>
          //   <th class="text-left  px-0">
          //     <input type="text"  value="'.$master->return_amount.'" class="epaid_return_amount form-control text-right px-1" name="return_amount" onclick="adjustf()" >
          //   </th>
          //   <th colspan="2"></th>
          //     <div class="modal fade" id="eadjust_amount" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
          //         <div class="modal-dialog modal-dialog-centered " role="document">
          //             <div class="modal-content">
          //               <div class="modal-header">
          //                 <h5 class="modal-title" id="exampleModalCenterTitle">Adjust Return Amount</h5>
          //                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          //                   <span aria-hidden="true">&times;</span>
          //                 </button>
          //               </div>
                        
          //               <div class="modal-body col-8 offset-2" id=""
          //                 >
          //                 <div class="form-group">
          //                   <label for="">Total Return Amount:</label>
          //                   <input type="text" readonly="true" class="ereturn_amount form-control" value="'.$tot_return.'" >
          //                 </div>
          //                 <div class="form-group">
          //                   <label for="">Adjust Amount:</label>
          //                   <input type="text" class="eadjust_amount form-control" value="'.$master->return_amount.'" onclick="this.select()" onkeyup="adjust_amountf()" >
          //                 </div> 
                                                      
          //               </div>
          //               <div class="modal-footer">
          //                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
          //               </div>
          //             </div>
          //         </div>
          //     </div>                    

          // </tr><tr>';
          // }else{
          //   $result .= '<tr><input type="text"  value="'.$master->return_amount.'" class="epaid_return_amount form-control d-none text-right px-1" name="return_amount" onclick="adjustf()" >';
          // }

          $result .= '
            <th colspan="7" class="text-right font-weight-bold pr-1 px-0 pr-2"> Grand Amount: </th>
            <th class="text-left  px-0 ">
              <input type="text" readonly="true" value="'.$master->grand_amount.'" class="egrand_amount form-control text-right px-1" name="grand_amount" readonly="true">
            </th>
            <th colspan="2"></th>
          </tr>
          </tbody>
        </table> 
        <div class="row">
          <div class="col-md-12 bg-secondary p-2">';
            if ($master->edit_status == 'open') {
              $result .= '<button type="button" class="btn btn-primary delete_btn float-right"  onclick="bill_deletef()">Bill Delete</button>';
            }
          $result .= '</div>
        </div>
      </div>';                   
    
    return $result;
    
  }


  public function bill_delete(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $user_id = Auth::user()->emp_id;
    $data = $request->all();
    $master = Bill_master::with('products')->where('company_id', $company_id)->where('net_return_amount',0)->where('paid_amount',0)->where('bill_no', $data['bill_no'])->first();
    if ($master->edit_status == 'open') {   
      // data old bill master data insert in bill delete master table
      $data_dm = array();
      $data_dm['bill_no'] = $data['bill_no'];
      $data_dm['company_id'] = $company_id;
      $data_dm['req_no'] = $master->req_no;
      $data_dm['customer_id'] = $master->customer_id;
      $data_dm['vat'] = $master->vat;
      $data_dm['vat_amount'] = $master->vat_amount;
      $data_dm['total_amount'] = $master->total_amount;
      $data_dm['vat_type'] = $master->vat_type;
      $data_dm['discount'] = $master->discount;
      $data_dm['count'] = $master->count;
      $data_dm['grand_amount'] = $master->grand_amount;
      $data_dm['bill_date'] = $master->bill_date;
      $data_dm['note'] = $master->note;
      $data_dm['payment_option'] = $master->payment_option;
      $data_dm['delivery_condition'] = $master->delivery_condition;
      $data_dm['currency'] = $master->currency;
      $data_dm['currency_rate'] = $master->currency_rate;
      $data_dm['account_detail'] = $master->account_detail;
      $data_dm['workshop_bill_no'] = $master->workshop_bill_no;
      $data_dm['user_id'] = $master->user_id;
      $data_dm['checked_by'] = $master->checked_by;
      $data_dm['approved_by'] = $master->approved_by;
      $data_dm['refer_by'] = $master->refer_by;
      $data_dm['delete_user'] = $user_id;
      $data_dm['created_at'] = $master->created_at;
      $data_dm['updated_at'] = Carbon::now();
      $result_dm = Bill_delete_master::insert($data_dm);

      // data old bill product insert in bill delete product table and update stock and purchase
      $oldBillProducts = array();
      foreach ($master->products as $key => $value) {
        $oldBillProducts = [
          'bill_no' => $value->bill_no,
          'company_id' => $value->company_id,
          'req_no' => $value->req_no,
          'customer_id' => $value->customer_id,
          'product_id' => $value->product_id, 
          'purchase_price' => $value->purchase_price, 
          'unit_price' => $value->unit_price, 
          'discount' => $value->discount, 
          'sell_price' => $value->sell_price, 
          'qty' => $value->qty, 
          'warranty' => $value->warranty,  
          'total_price' => $value->total_price,
          'created_at' => $value->created_at,
          'updated_at' => Carbon::now(),
        ];
        $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
        $data_su['qty'] = $stock->qty + $value->qty;
        $data_su['sale_qty'] = $stock->sale_qty - $value->qty;
        $data_su['status'] = 1;
        $data_su['updated_at'] = Carbon::now();
        Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->update($data_su);
      }
      $result_dd = Bill_delete_detail::insert($oldBillProducts);
      Bill_detail::where('company_id', $company_id)->where('bill_no', $master->bill_no)->delete();
      
      /// data insert in challan edit master table
      $challans = Challan_master::with('products')->where('company_id', $company_id)->where('bill_no', $master->bill_no)->get(); 
      $oldChallan = array();
      $oldChallanProducts = array();
      foreach ($challans as $key => $challan) {  
        $oldChallan[] = [
          'bill_no' => $challan->bill_no,
          'challan_no' => $challan->challan_no,
          'company_id' => $company_id,
          'customer_id' => $challan->customer_id,
          'count' => $challan->count,
          'challan_type' => $challan->challan_type,
          'challan_date' => $challan->challan_date,
          'user_id' => $challan->user_id,
          'checked_by' => $challan->checked_by,
          'authorized' => $challan->authorized,
          'delete_user' => $user_id,
          'created_at' => $challan->created_at,
          'updated_at' => Carbon::now(),
        ];

        foreach ($challan->products as $key => $value) {
          $oldChallanProducts = [
            'challan_no' => $challan->challan_no,
            'bill_no' => $challan->bill_no,
            'company_id' => $value->company_id,
            'product_id' => $value->product_id,
            'qty' => $value->qty, 
            'warranty' => $value->warranty,
            'created_at' => $value->created_at,
            'updated_at' => Carbon::now(),
          ];
        }
      }
      $result_ecd = Challan_delete_master::insert($oldChallan); 
      $result_ecd = Challan_delete_detail::insert($oldChallanProducts); 
      Challan_detail::where('company_id', $company_id)->where('bill_no', $master->bill_no)->delete();
      Challan_master::where('company_id', $company_id)->where('bill_no', $master->bill_no)->delete();

      $serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->get();
      $oldSerials = [];
      foreach ($serial as $key => $value) {
        $oldSerials = [
          'bill_no' => $value->bill_no,
          'challan_no' => $value->challan_no,
          'company_id' => $company_id,
          'lot_no' => $value->lot_no,
          'product_id' => $value->product_id,
          'customer_id' => $value->customer_id,
          'product_sl' => $value->product_sl,
          'serial_type' => $value->serial_type,
          'qty' => $value->qty, 
          'created_at' => $value->created_at,
          'updated_at' => Carbon::now(), 
        ]; 
        $check = Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->first();
        $data_uu = array();
        $data_uu['qty'] = $check->qty + $value->qty;
        $data_uu['status'] = 1;
        $data_uu['updated_at'] = Carbon::now();
        Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->update($data_uu);

        $location = Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->first();
        $data_lu = array();
        $data_lu['qty'] = $location->qty + $value->qty;
        $data_lu['status'] = 1;
        $data_lu['updated_at'] = Carbon::now();
        Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->update($data_lu);

        $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->first();
        $data_pd = array();
        $data_pd['countdown_qty'] = $purchase_d->countdown_qty + $value->qty;          
        $data_pd['status'] = 1;          
        $data_pd['updated_at'] = Carbon::now();
        $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->update($data_pd);          

      }
      $result_s = Bill_delete_product_serial::insert($oldSerials);
      Bill_product_serial::where('company_id', $company_id)->where('bill_no', $master->bill_no)->delete();    
      Bill_master::where('company_id', $company_id)->where('bill_no', $master->bill_no)->delete();

      Toastr::success('Bill deleted successfully.','Deleted');
      return back();
    }else{
      Toastr::warning('Bill deleted fail.','Fail');
      return back();
    }    
  }

  // challan delete function
  public function challan_delete(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $user_id = Auth::user()->emp_id;
    $data = $request->all();
    $billMaster = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();
    $master = Challan_master::with('products')->where('company_id', $company_id)->where('challan_no', $data['challan_no'])->first();
    $totalChallan = Challan_master::with('products')->where('company_id', $company_id)->where('bill_no', $data['bill_no'])->count();
    if ($master->edit_status == 'open' && $totalChallan >1) {
        /// data insert in challan edit master table
      $data_ecm = array();
      $data_ecm['bill_no'] = $master->bill_no;
      $data_ecm['challan_no'] = $master->challan_no;
      $data_ecm['note'] = $master->note;
      $data_ecm['challan_type'] = $master->challan_type;
      $data_ecm['challan_date'] = $master->challan_date;
      $data_ecm['company_id'] = $company_id;
      $data_ecm['customer_id'] = $master->customer_id;
      $data_ecm['count'] = $master->count;
      $data_ecm['checked_by'] = $master->checked_by;
      $data_ecm['authorized'] = $master->authorized;
      $data_ecm['user_id'] = $master->user_id;
      $data_ecm['created_at'] = $master->created_at;
      $data_ecm['delete_user'] = $user_id;
      $data_ecm['updated_at'] = now();
      $result_ecm = Challan_delete_master::insert($data_ecm);

      // challan product insert in edit detail
      $oldChallanProducts = array();
      $oldbillProducts = array();
      foreach ($master->products as $key => $valuep) {
        $oldChallanProducts[] = [
          'challan_no' => $valuep->challan_no,
          'bill_no' => $master->bill_no,
          'company_id' => $company_id,
          'product_id' => $valuep->product_id, 
          'qty' => $valuep->qty, 
          'warranty' => $valuep->warranty, 
          'created_at' => $valuep->created_at, 
          'updated_at' => Carbon::now(), 
        ];   
        $bill = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$valuep->product_id)->first(); 
        $oldbillProducts['qty'] = ($bill->qty - $valuep->qty);
        $oldbillProducts['total_price'] = ($bill->sell_price * ($bill->qty - $valuep->qty));
        Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->where('product_id',$valuep->product_id)->update($oldbillProducts);
      }
      $result_ecm = Challan_delete_detail::insert($oldChallanProducts);

      // challan product serial insert edit product serial table
      $serial = Bill_product_serial::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->get();
      $oldSerials = array();
      foreach ($serial as $key => $values) {
        $oldSerials[] = [
          'bill_no' => $values->bill_no,
          'challan_no' => $values->challan_no,
          'company_id' => $company_id,
          'lot_no' => $values->lot_no,
          'product_id' => $values->product_id,
          'customer_id' => $values->customer_id,
          'product_sl' => $values->product_sl,
          'serial_type' => $values->serial_type, 
          'qty' => $values->qty, 
          'created_at' => Carbon::now(), 
        ];       

        $check = Product_serial::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_sl', $values->product_sl)->where('product_id', $values->product_id)->first();
        $data_uu = array();
        $data_uu['qty'] = $check->qty + $values->qty;
        $data_uu['status'] = 1;
        $data_uu['updated_at'] = Carbon::now();
        Product_serial::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_sl', $values->product_sl)->where('product_id', $values->product_id)->update($data_uu);

        $location = Location_detail::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_id', $values->product_id)->first();
        $data_lu = array();
        $data_lu['qty'] = $location->qty + $values->qty;
        $data_lu['status'] = 1;
        $data_lu['updated_at'] = Carbon::now();
        Location_detail::where('company_id', $company_id)->where('lot_no', $values->lot_no)->where('product_id', $values->product_id)->update($data_lu);


        $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $values->product_id)->where('lot_no', $values->lot_no)->first();
        $data_pd = array();
        $data_pd['countdown_qty'] = $purchase_d->countdown_qty + $values->qty;
        
        if ($data_pd['countdown_qty'] > 0) {
          $data_pd['status'] = 1;
        }else{
          $data_pd['status'] = 0;
        }
        $data_pd['updated_at'] = Carbon::now();
        $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $values->product_id)->where('lot_no', $values->lot_no)->update($data_pd);      

        // data update in product stock table
        $stocku = Product_stock::where('company_id', $company_id)->where('product_id', $values->product_id)->first();
        $data_sus = array();
        $data_sus['qty'] = $stocku->qty + $values->qty;
        $data_sus['sale_qty'] = $stocku->sale_qty - $values->qty;        
        $data_sus['status'] = 1;        
        $data_sus['updated_at'] = Carbon::now();
        $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $values->product_id)->update($data_sus);        
      }
      $result_s = Bill_delete_product_serial::insert($oldSerials);      

      Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('qty',0)->delete();
      Challan_detail::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->delete();
      Bill_product_serial::where('company_id', $company_id)->where('challan_no', $data['challan_no'])->delete();
      Challan_master::where('company_id', $company_id)->where('challan_no', $master->challan_no)->delete();

      // bill master table update for challan delete 
      $grand_amount = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->sum('total_price');
      $net_discount = Bill_detail::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->sum('discount');
      $masterUpdate['total_amount'] = ($grand_amount - $net_discount);
      $masterUpdate['discount'] = $net_discount;    
      $vat = 0;  
      if ($billMaster->vat > 0) {
        $vat = round(($grand_amount * $billMaster->vat)/100);
        $masterUpdate['vat_amount'] = $vat;
      }          
      $masterUpdate['grand_amount'] = $grand_amount + $vat;          
      $masterUpdate['due_amount'] = (($grand_amount + $vat) - $billMaster->paid_amount);
      $result_m = Bill_master::where('company_id',$company_id)->where('bill_no',$data['bill_no'])->update($masterUpdate);

      Toastr::success('Challan delete successfully','Delete');
      return back();
    }else{
      Toastr::warning('Challan is locked or only one challan.','Fail');
      return back();
    }   
  }


  //// location validation check
  public function check_location_valid(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $house_no = $request->house_no;
    $room_no = $request->room_no;
    $rack_no = $request->rack_no;
    $product_id = $request->product_id;
    $check = Location_detail::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->where('rack_no', $rack_no)->where('product_id', $product_id)->where('checked', 1)->where('status', 1)->first();
    if ($check) {
      echo 1;
    }else{
      echo 0;
    }

  }




  //// previous customer price
  public function previous_price(Request $request)
  {
      $product_id = $request->product_id;
      $customer_id = $request->customer_id;
      $company_id = Auth::user()->company_id;
      $details = Bill_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('customer_id', $customer_id)->get();
      foreach ($details as $key => $data) {
        echo '<tr>
                <td>'.$data->product->product_name.'</td>
                <td>'.$data->bill_no.'</td>
                <td>'.$data->created_at.'</td>
                <td>'.$data->sell_price.'</td>
            </tr>';
      }
  }
  
  
  
  
  
    // manual bill function start

  public function manual_bill()
  {
    $company_id = Auth::user()->company_id;
    $data = [];
    $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
    $data['setting'] = Setting::where('company_id', $company_id)->get();
    $data['warehouse'] = Warehouse::where('company_id', $company_id)->get();
    $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
    $data['country'] = Country::orderBy('currency')->groupBy('currency')->get();
    $data['employee'] = Employee::where('company_id', $company_id)->where('status',1)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();

    $date = date('Y-m');
    $bill = Bill_master::where('count', $date)->count();
    $bill_d = Bill_delete_master::where('count', $date)->count();
    
    $total = ($bill+$bill_d+1);
    $leng = strlen($total);
    if ($leng == 1) {
      $data['bill_no'] = 'B-'.date('Y').''.date('m').''.date('d').'0'.$total;
        
    }else{
      $data['bill_no'] = 'B-'.date('Y').''.date('m').''.date('d').''.$total;
    }
    return view('bill.manual_bill', $data);
  }


  /// requisition select function
  public function manual_requisition_product(Request $request)
  {

    $company_id = Auth::user()->company_id;
    $requisition_id = $request->requisition_id;
    $customer_id = $request->customer_id;
    
    $result = Requisition_detail::with('product')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('req_no', $requisition_id)->get();
    $loc_cart = Session::get('loc_cart');      
    unset($loc_cart);
    Session::put('loc_cart');
    foreach ($result as $key => $product) {
        $profit = (($product->unit_price * $product->product->sell_percentage) / 100);
        $min_sell = ($profit + $product->unit_price);
        $qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('checked',1)->sum('countdown_qty');
        $total_price = ($product->qty * $min_sell);
          echo '
              <tr id="hide_row'.$product->product_id.' ">
              
                  <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                  <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product->product_name.'" readonly="true"> 
                  <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->product->brand->brand_name.'" readonly="true"> 
                  <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->product->brand_id.'" readonly="true"> 

                   <td style="width:170px;" >';

                    if ( $product->product->category_name == 'Inverter') {
                          echo  $product->product->category_name.'<br>';                          
                    }elseif($product->product->sub_cat_name == $product->product->product_name){                        
                    }else{
                        echo  $product->product->sub_cat_name.'<br>';
                      }
                      

                      if( $product->product->name_type == 'Model'){
                            echo 'Model: '. $product->product->product_name;
                      }                          
                      elseif( $product->product->name_type == 'Size'){
                        echo 'Size: '. $product->product->product_name;
                      }                          
                      elseif( $product->product->name_type == 'Capacity'){
                        echo 'Capacity: '. $product->product->product_name;
                      }
                          
                      else{
                        echo  $product->product->product_name;
                      }


                                             
                    echo '<br>Brand: '.$product->product->brand->brand_name.'</td>

                  <td style="width: 100px;">
                      <input type="text" value="';
                      if ($qty) {
                         echo $qty;
                      }else{
                        echo 0;
                      }
                      echo '" class="stock_qty'.$product->product_id.'  form-control" readonly="true">
                  </td>

                  <td style="width: 100px;">
                    <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="'.$product->qty.'" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" readonly="true" >
                                             
                  </td>

                  <td>
                    <input type="text" class="form-control purchase_price purchase_price'.$product->product_id.'" name="unit_price[]" value="'.$product->unit_price.'" onClick="this.select();" autocomplete="off" readonly="true" >                      
                  </td> 

                  <td >
                    <input type="text" class="form-control sell_price sell_price'.$product->product_id.'" name="sell_price[]" value="'.$min_sell.'" onkeyup="sell_pricef(id)" id="'.$product->product_id.'" onblur="check_pricef(id)" onClick="this.select();" autocomplete="off" >
                    <input type="hidden" class="form-control sell_percentage'.$product->product_id.' " name="sell_percentage[]" value="'.$product->product->sell_percentage.'" id="sell_percentage'.$product->product_id.'" > 
                    <input type="hidden" class="form-control min_sell'.$product->product_id.' " value="'.$min_sell.'" id="min_sell'.$product->product_id.'" > 
                  </td>

                  <td>
                    <input type="text" value="0" min="0" onClick="this.select()" name="discount[]"  class="form-control discount_all discount'.$product->product_id.'" id="'.$product->product_id.'" onkeyup="discountf(id)" autocomplete="off" >

                    <input type="hidden" value="0" name="total_discount[]"  class="form-control total_discount total_discount'.$product->product_id.'"  >

                  </td> 

                  <td>
                    <input type="text" value="" name="warranty[]" placeholder"Enter Warranty" class="form-control">
                  </td>

                  <td>
                      <input type="text" name="line_total[]" value="'.$total_price.'" class="form-control line_total line_total'.$product->product_id.'  form-control " readonly="true">
                  </td>
                  

                  <td>
                    <i class="btn btn-sm btn-primary fa fa-eye mb-1" onclick="previous_pricef(id)" id="'.$product->product_id.'"></i>
                    ';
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
                      echo '<button type="button" class="btn btn-sm btn-primary product_lo'.$product->product_id.'" onclick="product_locf(id)" id="'.$product->product_id.'"> Loc </button>
                        <input type="hidden" value="location" name="stock_out_type[]" class="stock_out_type'.$product->product_id.'">
                          <!-- location modal start-->

                      <div class="modal fade" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                   
                    
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalCenterTitle">Select Product Location</h5>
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
                                          <input type="hidden" name="qty_loc[]" value="'.$product->qty.'" class="location_qty'.$product->product_id.'">
                                          <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'" >
                                            <option value="">Select Warhouse</option>';
                                            foreach($warehouse as $data){
                                              echo '<option value="'.$data->house_no.'">'.$data->warehouse->warehouse_name.'</option>';
                                            }

                                          echo '</select>';
                                          foreach($warehouse as $data){
                                                echo '<input type="hidden" value="'.$data->warehouse->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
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
                                <button type="button" class="btn btn-primary" data-dismiss="modal"  id="'.$product->product_id.'">OK</button>
                              </div>
                            </div>
                          </div>
                        
                      </div>
                        <!-- location modal end-->';
                    }else{
                      echo '<button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="product_slf(id)" id="'.$product->product_id.'"> SL </button>
                        <input type="hidden" value="serial" name="stock_out_type[]" class="stock_out_type'.$product->product_id.'">
                      <!-- Serial modal start-->                    
                      <div class="modal fade" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered " role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          
                          <div class="modal-body col-8 offset-2" id="modal_sl'.$product->product_id.'"
                            >';                            
                              $qty=$product->qty;
                              for ($qty; $qty>0; $qty--) { 
                                   
                                    $serial = Product_serial::where('product_id', $product->product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();
                                    if (count($serial) > 0) {
                                      echo '<select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product->product_id.'" onchange="productSerialCheck(value)" >
                                        <option value="">Select Product Serial</option>';
                                      foreach ($serial as $key => $value) {
                                       
                                        echo '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                      }
                                      echo '</select>';
                                      foreach ($serial as $key => $value) {
                                        echo '<input type="hidden" id="product_idl'.$value
                                        ->product_sl.'" value="'.$product->product_id.'" >';
                                      }
                                      echo '<input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                      <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
                                    }
                              }
                          echo '</div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                        </div>
                      </div>

                        <!-- Serial modal end-->';
                    }
                  }

                  echo '<button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$product->product_id.'"> Manual </button>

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
                                        <input type="text" class="form-control ml_type" name="ml_type[]" >
                                      </div>
                                    </div>


                                    <div class="col-md-3 ">
                                        <div class="form-group">
                                          <label for="">Product Brand:</label>
                                          <input type="text" value="'.$product->product->brand->brand_name.'" class="form-control ml_brand" name="ml_brand[]" >
                                        </div>
                                    </div>


                                    <div class="col-md-3 ">
                                        <div class="form-group">
                                          <label for="">Product Model:</label>
                                          <input type="text" value="'.$product->product->model.'" class="form-control ml_model" name="ml_model[]" >
                                        </div>
                                    </div>

                                    <div class="col-md-3 ">
                                        <div class="form-group">
                                          <label for="">Country Origin:</label>
                                          <input type="text" class="form-control ml_origin" name="ml_origin[]" >
                                        </div>
                                    </div>

                                    <div class="col-md-12 ">
                                        <div class="form-group">
                                          <label for="">Description:</label>
                                          <textarea class="form-control ml_description " id="description'.$product->product_id.'" name="ml_description[]"  cols="100%" rows="10">'.$product->product->name.' '.$product->product->description.'</textarea>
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
                        <!-- manul bill modal end-->
                      

                  </td>

              </tr>';                
    }
    
  }


  public function manual_bill_submit(Request $request)
  {

      $user_id = Auth::user()->emp_id;
      $company_id = Auth::user()->company_id;
      $data = $request->all();
      $error = '';
      $created_at = Carbon::now()->toDateTimeString();
      
      $check_exit = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('user_id',$user_id)->first();
        
      if ($check_exit) {
        $loc_cart = Session::get('loc_cart');      
        unset($loc_cart);
        Session::put('loc_cart');
        Toastr::warning('Bill already created.','Fail');
        return back();
      }else{
        if (isset($data['product_loc_id'])) {
          foreach ($data['product_loc_id'] as $key => $value) {
            $cqty = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('status', 1)->where('checked', 1)->where('qty', '>', 0)->sum('qty');

            if ($cqty < $data['qty_loc'][$key]) {
              $error = 'error';
            }
          }
        }

        if ($error == 'error') {
          Toastr::warning('Invalid stock location');
          return back();
        }else{

          $date = date('Y-m');
          $bill = Bill_master::where('company_id', $company_id)->where('date', $date)->get();        
          $bill_d = Bill_delete_master::where('company_id', $company_id)->where('date', $date)->get();
          $challan = Challan_master::where('company_id', $company_id)->where('date', $date)->get();
          $challan_d = Challan_delete_master::where('company_id', $company_id)->where('date', $date)->get();
          $customer = Client::where('company_id', $company_id)->where('customer_id', $data['customer_id'])->first();
          
          $total = (count($bill)+count($bill_d)+1);
          $leng = strlen($total);
          if ($leng == 1) {
              $bill_no = 'B-'.date('Y').''.date('m').''.date('d').'0'.$total;
              
          }else{
             $bill_no = 'B-'.date('Y').''.date('m').''.date('d').''.$total;
          }

          $ctotal = (count($challan)+count($challan_d)+1);
          $cleng = strlen($ctotal);
          if ($cleng == 1) {
              $master_c->challan_no = 'C-'.date('Y').''.date('m').''.date('d').'0'.$ctotal;
              
          }else{
             $challan_no = 'C-'.date('Y').''.date('m').''.date('d').''.$ctotal;
          }

            /// data insert in bill master table
          $data_m = array();
          $data_m['bill_no'] = $bill_no;
          $data_m['company_id'] = $company_id;
          $data_m['req_no'] = $data['req_no'];
          $data_m['customer_id'] = $data['customer_id'];
          $data_m['supplier_id'] = $data['supplier_id'];
          $data_m['total_amount'] = $data['total_amount'];
          $data_m['discount'] = $data['net_discount'];
          $data_m['vat'] = $data['vat'];
          $data_m['vat_amount'] = $data['vat_amount'];
          $data_m['vat_type'] = $data['vat_type'];
          $data_m['grand_amount'] = $data['grand_amount'];          
          $data_m['due_amount'] = $data['grand_amount'];          
          $data_m['bill_type'] = $data['bill_type'];          
          $data_m['authorization_type'] = 'general';          
          $data_m['note'] = $data['note'];          
          $data_m['date'] = $date;
          $data_m['bill_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
          $data_m['attn_person'] = $customer->attn_name;
          $data_m['cc_person'] = $customer->cc_name;
          $data_m['payment_option'] = $data['payment_option'];
          $data_m['delivery_condition'] = $data['delivery_condition'];
          $data_m['currency'] = $data['currency'];
          // $data_m['return_amount'] = $data['return_amount'];
          $data_m['account_detail'] = $data['account_detail'];
          $data_m['refer_by'] = $data['refer_by'];
          $data_m['user_id'] = $user_id;         
          $data_m['created_at'] = $created_at;         
          $data_m['edit_status'] = 'open';         
          if ($data['grand_amount'] > 0) {
            $data_m['status'] = 0;
          }else{
            $data_m['status'] = 1;
          }         
          
          $result_m = Bill_master::insert($data_m);

          /// data insert in challan master table
          $data_cm = array();
          $data_cm['bill_no'] = $bill_no;
          $data_cm['challan_no'] = $challan_no;
          $data_cm['company_id'] = $company_id;
          $data_cm['customer_id'] = $data['customer_id'];
          $data_cm['attn_person'] = $customer->attn_name;
          $data_cm['date'] = $date;
          $data_cm['challan_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
          $data_cm['cc_person'] = $customer->cc_name;
          $data_cm['user_id'] = $user_id;
          $data_cm['created_at'] = $created_at;
          $data_cm['edit_status'] = 'open';
          $data_cm['challan_type'] = $data['bill_type'];
          $data_cm['authorization_type'] = 'general';          
          $result_cm = Challan_master::insert($data_cm);

          // data insert in bill details table
          $data_d = array();
          foreach ($data['product_id'] as $key => $value) {
            $data_d['bill_no'] = $bill_no;
            $data_d['company_id'] = $company_id;
            $data_d['req_no'] = $data['req_no'];
            $data_d['customer_id'] = $data['customer_id'];
            $data_d['product_id'] = $data['product_id'][$key]; 
            $data_d['purchase_price'] = $data['unit_price'][$key]; 
            $data_d['unit_price'] = $data['sell_price'][$key] + $data['discount'][$key];
            $data_d['discount'] = $data['discount'][$key]; 
            $data_d['sell_price'] = $data['sell_price'][$key]; 
            $data_d['qty'] = $data['qty'][$key]; 
            $data_d['created_at'] = $created_at; 
            $data_d['warranty'] = $data['warranty'][$key]; 
            $data_d['total_price'] = $data['line_total'][$key]; 

            // data update in product stock table
            $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
            $data_su = array();
            $data_su['qty'] = $stock->qty - $data['qty'][$key];
            $data_su['sale_qty'] = $stock->sale_qty + $data['qty'][$key];
            if ($data_su['qty'] > 0) {
              $data_su['status'] = 1;
            }else{
              $data_su['status'] = 0;
            }
            $data_su['updated_at'] = $created_at;
            $result_su = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update($data_su);

            $result_d = Bill_detail::insert($data_d);

            /// data insert in challan detail table
            $data_cd = array();
            $data_cd['challan_no'] = $challan_no;
            $data_cd['bill_no'] = $bill_no;
            $data_cd['company_id'] = $company_id;
            $data_cd['product_id'] = $data['product_id'][$key]; 
            $data_cd['qty'] = $data['qty'][$key]; 
            $data_cd['warranty'] = $data['warranty'][$key]; 
            $data_cd['created_at'] = $created_at; 
            $result_cd = Challan_detail::insert($data_cd);

            $data_mb = array();
            $data_mb['bill_no'] = $bill_no;
            $data_mb['company_id'] = $company_id;
            $data_mb['product_id'] = $data['product_id'][$key]; 
            $data_mb['type'] = $data['ml_type'][$key]; 
            $data_mb['brand'] = $data['ml_brand'][$key]; 
            $data_mb['model'] = $data['ml_model'][$key]; 
            $data_mb['origin'] = $data['ml_origin'][$key]; 
            $data_mb['description'] = $data['ml_description'][$key]; 
            $data_mb['user_id'] = $user_id; 
            $data_mb['created_at'] = $created_at; 
            $result_md = Bill_manual_detail::insert($data_mb);

          }

          /// data store in 
          $data_s = array();
          if (isset($data['product_sl'])) {
            foreach ($data['product_sl'] as $key => $value) {
              $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->where('qty','>',0)->where('status', 1)->first();

              // product serial table update
              $data_ps = array();
              $data_ps['qty'] = $stock_p->qty - $data['qty_sl'][$key];
              if ($data_ps['qty'] > 0) {
                $data_ps['status'] = 1;
              }else{
                $data_ps['status'] = 0;
              }
              $data_ps['updated_at'] = $created_at;
              $result_ps = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('lot_no', $stock_p->lot_no)->where('product_id', $data['product_sl_id'][$key])->update($data_ps);

              /// purchase details table update
              $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->first();

              $data_pd = array();
              $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $data['qty_sl'][$key];
              
              if ($data_pd['countdown_qty'] > 0) {
                $data_pd['status'] = 1;
              }else{
                $data_pd['status'] = 0;
              }
              $data_pd['updated_at'] = $created_at;
              $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->update($data_pd);

              /// location detail update
              $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->where('supplier_invoice', $stock_p->supplier_invoice)->first();
              $data_pl = array();
              $data_pl['qty'] = $location_d->qty - $data['qty_sl'][$key];
              if ($data_pl['qty'] > 0) {
                $data_pl['status'] = 1;
              }else{
                $data_pl['status'] = 0;
              }
              $data_pl['updated_at'] = $created_at;
              $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->where('supplier_invoice', $stock_p->supplier_invoice)->update($data_pl);


              $data_s['bill_no'] = $bill_no;
              $data_s['company_id'] = $company_id;
              $data_s['lot_no'] = $stock_p->lot_no;
              $data_s['product_id'] = $data['product_sl_id'][$key];
              $data_s['customer_id'] = $data['customer_id'];
              $data_s['product_sl'] = $data['product_sl'][$key];
              $data_s['qty'] = $data['qty_sl'][$key]; 
              $data_s['created_at'] = $created_at; 
              $result_s = Bill_product_serial::insert($data_s);
            }
          }

          ///again data updae for product location
          if (isset($data['product_loc_id'])) {
            foreach ($data['product_loc_id'] as $key => $value) {
              /// location detail update
              $temp_qty =  $data['qty_loc'][$key];
              while ($temp_qty > 0) {
              
                $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('status', 1)->where('checked', 1)->where('qty', '>', 0)->orderby('created_at', 'asc')->first();          
                if ($location_d->qty > $temp_qty) {
                    $data_pl = array();
                    $data_pl['qty'] = $location_d->qty - $temp_qty;
                    if ($data_pl['qty'] > 0) {
                      $data_pl['status'] = 1;
                    }else{
                      $data_pl['status'] = 0;
                    }
                    $data_pl['updated_at'] = $created_at;
                    $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('lot_no', $location_d->lot_no)->update($data_pl);

                    $stock_p = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->first();

                    // product serial table update
                    $data_ps = array();
                    $data_ps['qty'] = $stock_p->qty - $temp_qty;
                    if ($data_ps['qty'] > 0) {
                      $data_ps['status'] = 1;
                    }else{
                      $data_ps['status'] = 0;
                    }
                    $data_ps['updated_at'] = $created_at;
                    $result_ps = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->update($data_ps);

                    /// purchase details table update
                    $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->first();

                    $data_pd = array();
                    $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $temp_qty;
                    
                    if ($data_pd['countdown_qty'] > 0) {
                      $data_pd['status'] = 1;
                    }else{
                      $data_pd['status'] = 0;
                    }
                    $data_pd['updated_at'] = $created_at;
                    $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->update($data_pd);
                    $data_s = array();
                    $data_s['bill_no'] = $bill_no;
                    $data_s['company_id'] = $company_id;
                    $data_s['lot_no'] = $location_d->lot_no;
                    $data_s['product_id'] = $data['product_loc_id'][$key];
                    $data_s['customer_id'] = $data['customer_id'];
                    $data_s['product_sl'] = 'S0';
                    $data_s['qty'] = $temp_qty; 
                    $data_s['created_at'] = $created_at; 
                    $result_s = Bill_product_serial::insert($data_s);

                    $temp_qty = 0;
                }else{            
                    $data_pl = array();
                    $data_pl['qty'] = 0;                
                    $data_pl['status'] = 0;                
                    $data_pl['updated_at'] = $created_at;                
                    $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('lot_no', $location_d->lot_no)->update($data_pl);

                    $stock_p = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->first();

                    // product serial table update
                    $data_ps = array();
                    $data_ps['qty'] = 0;
                    $data_ps['status'] = 0;
                    $data_ps['updated_at'] = $created_at;
                    $result_ps = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->update($data_ps);

                    // purchase details table update
                    $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->first();

                    $data_pd = array();
                    $data_pd['countdown_qty'] = 0;
                    $data_pd['status'] = 0;
                    $data_pd['updated_at'] = $created_at;
                    $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->update($data_pd);

                    $data_s = array();
                    $data_s['bill_no'] = $bill_no;
                    $data_s['company_id'] = $company_id;
                    $data_s['lot_no'] = $location_d->lot_no;
                    $data_s['product_id'] = $data['product_loc_id'][$key];
                    $data_s['customer_id'] = $data['customer_id'];
                    $data_s['product_sl'] = 'S0';
                    $data_s['qty'] = $location_d->qty; 
                    $data_s['created_at'] = $created_at; 
                    $result_s = Bill_product_serial::insert($data_s);

                    $temp_qty = $temp_qty - $location_d->qty;
                }
              }

            }
          }

          // if ($data['return_amount'] > 0) {
          //   $return = Sales_return_due::where('company_id', $company_id)->where('customer_id', $data['customer_id'])->first();
          //   $re_due_amout = $return->due_amount - $data['return_amount'];
          //   $return = Sales_return_due::where('company_id', $company_id)->where('customer_id', $data['customer_id'])->update(['due_amount'=>$re_due_amout]);

          // }


          if ($result_m && $result_d && $result_s) {
            $loc_cart = Session::get('loc_cart');      
            unset($loc_cart);
            Session::put('loc_cart');
            Toastr::success('Bill created successfully.','Success');
            return back();
          }else{
            $loc_cart = Session::get('loc_cart');      
            unset($loc_cart);
            Session::put('loc_cart');
            Toastr::warning('Bill created fail.','Fail');
            return back();
          }
        }
      }
  }




  public function manual_bill_product(Request $request)
  {

    $company_id = Auth::user()->company_id;
    $bill_no = $request->bill_no;
    $customer_id = $request->customer_id;

    $result = Bill_detail::with('product')->where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $bill_no)->get();
    $master = Bill_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('bill_no', $bill_no)->first();
    $supplier = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
    $loc_cart = Session::get('loc_cart');      
    unset($loc_cart);
    Session::put('loc_cart');

    $factory = Client::where('company_id', $company_id)->orderBy('company_name')->get();
    $setting = Setting::where('company_id', $company_id)->get();
    $warehouse = Warehouse::where('company_id', $company_id)->get();
    $requisition = Requisition_master::where('company_id', $company_id)->whereNotNull('approved_by')->latest()->get();
    $employee = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
    $country = Country::all();
    // $bill_date = $master->bill_date->format('d-m-Y');
    $bill_date = date('d-m-Y', strtotime($master->bill_date));

    if(count($result) > 0) {
      echo '<div class="col-md-12 ">             
            <div class="row">';
            if ($master->checked_by != null) {
              echo '<div class="col-md-12">
                    <span class="font-weight-bold text-danger p-2">This bill already checked.</span>
                  </div>';              
                }
            echo '<div class="col-md-4">
                <div class="form-group">
                   <input type="hidden" name="ebill_no" class="bill_no">
                   <input type="hidden" name="customer_id" class="ecustomer_id">

                  <label for="" class="font-weight-bold" >Bill No : </label>
                  <input type="text" name="bill_no" value="'.$bill_no.'" readonly="true" class="form-control">
                </div>
              </div>           


              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Select Currency : </label>
                  
                  <select name="currency" id="delete_supplier" class="form-control" >
                    <option value="">Select Currency</option>';
                    foreach($country as $key=>$data){
                      echo '<option value="'.$data->currency.'"';
                      if ($data->currency == $master->currency) {
                        echo "selected";
                      }
                      echo '>'.$data->currency.' </option>';
                    }
                    
                  echo '</select>
                  
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Currency Rate : </label>
                  <input type="text" name="currency_rate" value="'.$master->currency_rate.'" class="form-control">
                 
                </div>
              </div>

              <div class="col-md-2">
                <div class="form-group">
                  <label for="ebill_date" class="font-weight-bold" >Bill Date: </label>
                  <input type="text" name="bill_date" id="ebill_date" value="'.$bill_date.'" class="date form-control">
                 
                </div>
              </div>

              
            </div>


            <div class="row">

              

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Payment Option: </label>
                  <select name="payment_option" id="" class="form-control">';
                    foreach($setting as $key=> $data){
                      if($data->payment != ''){
                        echo '<option value="'.$data->s_id.'" ';
                        if ($master->payment_option == $data->s_id) {
                          echo "selected";
                        }
                        echo ' >'.$data->payment .'</option>';
                      }
                    }
                      
                   
                  echo '</select>
                </div>
              </div>                
              
              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Delivery Condition: </label>
                  <select name="delivery_condition" id="" class="form-control">';
                    foreach($setting as $key=> $data){
                      if($data->delivery != ''){
                        echo '<option value="'.$data->s_id .'" ';
                        if ($master->delivery_condition == $data->s_id) {
                          echo 'selected';
                        }
                        echo '>'.$data->delivery .'</option>';
                      }
                    }
                      
                  echo '</select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Bank Detail: </label>
                  <input type="text" name="account_detail" value="'.$master->account_detail.'" class="form-control" placeholder="Write account detail" autocomplete="off">
                </div>
              </div>


              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Refered By: </label>
                  <select name="refer_by" class="form-control refer_by">
                    <option value="" >Select refered by</option>';
                    foreach($employee as $keye=>$datae){
                      echo '<option value="'.$datae->emp_id.'" ';
                      if ($datae->emp_id == $master->refer_by) {
                        echo 'selected';
                      }
                      echo ' >'.$datae->first_name.' '.$datae->middle_name.' '.$datae->last_name.'</option>';
                    }
                    
                  echo '</select>
                </div>
              </div>


              <div class="col-md-4">
              <div class="form-group">
                <label for="" class="font-weight-bold">Bill Note: </label>
                <input type="text" name="note" value="'.$master->note.'" class="form-control note" placeholder="Enter bill note..." autocomplete="off" required="true">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label for="" class="font-weight-bold" class="form-control">Select Bill Type: </label>

                <select name="bill_type"  class="form-control bill_type" onchange="bill_typef()" required="true" >
                  <option value="">Select Bill Type</option>
                  <option value="new_bill" ';
                    if ($master->bill_type == 'new_bill') {
                      echo "selected";
                    }
                  echo ' >New Bill</option>
                  <option value="repair_bill" ';
                    if ($master->bill_type == 'repair_bill') {
                      echo "selected";
                    }
                  echo ' >Repair Bill</option>
                  <option value="warranty_purpose_bill" ';
                    if ($master->bill_type == 'warranty_purpose_bill') {
                      echo "selected";
                    }
                  echo ' >Warranty Purpose Bill</option>
                  <option value="repair_warranty_purpose_bill" ';
                    if ($master->bill_type == 'repair_warranty_purpose_bill') {
                      echo "selected";
                    }
                  echo ' >Repair Warranty Purpose Bill</option>
                  <option value="return_purpose_bill" ';
                    if ($master->bill_type == 'return_purpose_bill') {
                      echo "selected";
                    }
                  echo ' >Return Purpose Bill</option>
                  <option value="test_purpose_bill" ';
                    if ($master->bill_type == 'test_purpose_bill') {
                      echo "selected";
                    }
                  echo ' >Test Purpose Bill</option>
                </select>
                    

              </div>
            </div>
              

              <div class="col-md-4 supplier_ids ';
              if ($master->bill_type == 'warranty_purpose_bill' || $master->bill_type =='repair_warranty_purpose_bill') {
                echo "";
              }else{
                echo "d-none";
              }
              echo ' font-weight-bold">
                <label for="">Select Supplier:</label>
                <select name="supplier_id" class="form-control supplier_id" >
                  <option value="">Select Supplier</option>';
                  foreach($supplier as $skey => $values){
                    echo '<option value="'.$values->supplier_id.'"';
                    if ($master->supplier_id == $values->supplier_id) {
                      echo "selected";
                    }
                    echo' >'.$values->company_name.'</option>';
                  }
                  
                echo '</select>
              </div>
                  

            </div>


            <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">                
                <th style="width:170px;" >Product</th>
                <th style="width: 100px;">Stock</th>
                <th style="width: 100px;">Qty</th>
                <th>Purchase U.Price</th>
                <th>Sell U.Price</th>                  
                <th>Discount</th>                  
                <th>Warranty</th>
                <th>Total Price</th>
                <th></th>

              </thead>
              <tbody id="">';
    

            foreach ($result as $key => $product) {
                $profit = (($product->purchase_price * $product->product->sell_percentage) / 100);
                $min_sell = ($profit + $product->purchase_price);
                $stock_e = Product_stock::where('company_id', $company_id)->where('product_id', $product->product_id)->first();
                $stock_now = $stock_e->qty + $product->qty;
                $manual = Bill_manual_detail::where('product_id', $product->product_id)->where('bill_no',$product->bill_no)->first();
                $total_discount = $product->qty * $product->discount;
                  echo '<tr id="hide_row'.$product->product_id.' ">
                      
                          <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                          <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product->product_name.'" readonly="true"> 
                          <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->product->brand->brand_name.'" readonly="true"> 
                          <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->product->brand_id.'" readonly="true"> 

                          <td style="width:170px;" >';
                             if ( $product->product->category_name == 'Inverter') {
                                  echo  $product->product->category_name.'<br>';                          
                              }else{
                                echo  $product->product->sub_cat_name.'<br>';
                              }
                              

                              if( $product->product->name_type == 'Model'){
                                    echo 'Model: '. $product->product->product_name;
                              }                          
                              elseif( $product->product->name_type == 'Size'){
                                echo 'Size: '. $product->product->product_name;
                              }                          
                              elseif( $product->product->name_type == 'Capacity'){
                                echo 'Capacity: '. $product->product->product_name;
                              }
                                  
                              else{
                                echo  $product->product->product_name;
                              }                      
                          echo '<br><span>Brand:'.$product->product->brand->brand_name.'</span>                     
                          </td>

                          <td>
                            <span>'.$stock_now.'</span>                     
                          </td>

                          <td style="width: 100px;">
                            <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="'.$product->qty.'" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" readonly="true" >
                                                     
                          </td>

                          <td>
                            <input type="text" class="form-control purchase_price purchase_price'.$product->product_id.'" name="unit_price[]" value="'.$product->purchase_price.'" onClick="this.select();" autocomplete="off" readonly="true" >                      
                          </td> 

                          <td>
                            <input type="text" class="form-control sell_price sell_price'.$product->product_id.'" name="sell_price[]" value="'.$product->sell_price.'" onkeyup="sell_pricef(id)" id="'.$product->product_id.'" onblur="check_pricef(id)" onClick="this.select();" autocomplete="off" >
                            <input type="hidden" class="form-control sell_percentage'.$product->product_id.' " name="sell_percentage[]" value="'.$product->product->sell_percentage.'" id="sell_percentage'.$product->product_id.'" > 
                            <input type="hidden" class="form-control min_sell'.$product->product_id.' " value="'.$min_sell.'" id="min_sell'.$product->product_id.'" > 
                          </td>


                          <td>
                              <input type="text" value="'.$product->discount.'" min="0" onClick="this.select()" name="discount[]"  class="form-control ediscount_all ediscount'.$product->product_id.'" id="'.$product->product_id.'" onkeyup="discountf(id)" autocomplete="off" >

                              <input type="hidden" value="'.$total_discount.'" name="total_discount[]"  class="form-control etotal_discount etotal_discount'.$product->product_id.'"  >
                            </td> 

                          

                          <td>
                            <input type="text" name="warranty[]" value="'.$product->warranty.'" class="form-control"> 
                          </td>

                          <td>
                              <input type="text" name="line_total[]" value="'.$product->total_price.'" class="form-control line_total line_total'.$product->product_id.'" readonly="true">
                          </td>

                          <td>
                            <i class="btn btn-sm btn-primary fa fa-eye mb-1" onclick="previous_pricef(id)" id="'.$product->product_id.'"></i>';

                          $serial = Product_serial::where('product_id', $product->product_id)->where('qty', '>',0)->where('status', 1)->get();

                          $b_serial = Bill_product_serial::where('product_id', $product->product_id)->where('product_id', $product->product_id)->where('bill_no', $bill_no)->get();                     
                                foreach ($b_serial as $key => $value) {
                                  if ($value->product_sl == 'S0') {
                                    $check = 'checked';
                                    break;
                                  }else{
                                    $check = '';
                                  }
                                }
                                if ($check == 'checked') {
                                  $warehouse = Location_detail::with('warehouse')->where('company_id', $company_id)->where('product_id', $product->product_id)->where('qty', '>',0)->groupBy('house_no')->get('house_no');
                                  $b_warehouse = Location_detail::with('warehouse')->where('company_id', $company_id)->where('product_id', $product->product_id)->where('lot_no', $value->lot_no)->first();

                                  echo '<button type="button" class="btn btn-sm btn-primary product_lo'.$product->product_id.'" onclick="product_locf(id)" id="'.$product->product_id.'"> Loc </button>

                                      <!-- location modal start-->
                                  <div class="modal fade" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                               
                                
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalCenterTitle">Select Product Location</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                          </div>
                                          <div class="modal-body" id="locationarea'.$product->product_id.'">
                                            
                                            <div class="row" >
                                                <div class="col-md-3 count">
                                                  <div class="form-group">
                                                      <label for="" class="font-weight-bold" >Select Warehouse</label>
                                                      <input type="hidden" name="product_loc_id[]" value="'.$product->product_id.'">
                                                      <input type="hidden" name="qty_loc[]" value="'.$product->qty.'">
                                                      <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'" >
                                                        <option value="'.$b_warehouse->house_no.'">'.$b_warehouse->warehouse->warehouse_name.'</option>';
                                                        foreach($warehouse as $data){
                                                          echo '<option value="'.$data->house_no.'">'.$data->warehouse->warehouse_name.'</option>';
                                                        }

                                                      echo '</select>';
                                                      foreach($warehouse as $data){
                                                            echo '<input type="hidden" value="'.$data->warehouse->warehouse_name.'" class="lo_houseName'.$data->house_no.'">';
                                                        }
                                                  echo '</div>
                                                </div>


                                                <div class="col-md-3  room_result'.$product->product_id .' ">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-bold " >Select Room</label>
                                                            <select name="room_no[]" id="'.$product->product_id.'" onchange="room_nof(id)"  class="form-control room_no'.$product->product_id.'"  >
                                                                 <option value="'.$b_warehouse->room_no.'">'.$b_warehouse->room_no.'</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-3  rack_result'.$product->product_id.'">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="" class="font-weight-bold" >Select Rack</label>
                                                            <select name="rack_no[]" id="'.$product->product_id.'" class="form-control rack_no'.$product->product_id.'" >
                                                              <option value="'.$b_warehouse->rack_no.'">'.$b_warehouse->rack_no.'</option></select>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                          </div>

                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" data-dismiss="modal" id="'.$product->product_id.'">OK</button>
                                          </div>
                                        </div>
                                      </div>
                                    
                                  </div>
                                    <!-- location modal end-->';
                                }else{
                                  echo '<button type="button" class="btn btn-sm btn-primary product_sl'.$product->product_id.'" onclick="product_slf(id)" id="'.$product->product_id.'"> SL </button>
                                  <!-- Serial modal start-->                    
                                  <div class="modal fade" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered " role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      
                                      <div class="modal-body col-8 offset-2" id="modal_sl'.$product->product_id.'"
                                        >';
                                        
                                          
                                          foreach ($b_serial as $key => $data) {
                                            if ($data->product_sl != 'S0') {                                       
                                            echo '<select name="product_sl[]" class="form-control mb-1 product_slcheck'.$product->product_id.'" onchange="productSerialCheck(value)" >
                                                <option value="'.$data->product_sl.'">'.$data->product_sl.'</option>';
                                              foreach ($serial as $key => $value) {
                                               
                                                echo '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
                                              }
                                              echo '</select>';
                                              foreach ($serial as $key => $value) {
                                                echo '<input type="hidden" class="form-control mb-1" id="product_idl'.$value
                                                ->product_sl.'" value="'.$product->product_id.'"  autocomplete="off" >';
                                              }
                                              echo '<input type="hidden" class="form-control mb-1 product_sl_id'.$product->product_id.'" name="product_sl_id[]" value="'.$product->product_id.'"  autocomplete="off" >
                                              <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
                                            }
                                          }
                                      echo '</div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                    </div>
                                  </div>

                                    <!-- Serial modal end-->';
                                }

                              

                      echo '<button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details'.$product->product_id.'"> Manual </button>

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
                                              <input type="text" value="'.$manual->type.'" class="form-control ml_type" name="ml_type[]" >
                                            </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Brand:</label>
                                                <input type="text" value="'.$manual->brand.'" class="form-control ml_brand" name="ml_brand[]" >
                                              </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Model:</label>
                                                <input type="text" value="'.$manual->model.'" class="form-control ml_model" name="ml_model[]" >
                                              </div>
                                          </div>

                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Country Origin:</label>
                                                <input type="text" value="'.$manual->origin.'" class="form-control ml_origin" name="ml_origin[]" >
                                              </div>
                                          </div>

                                          <div class="col-md-12 ">
                                              <div class="form-group">
                                                <label for="">Description:</label>
                                                <textarea class="form-control ml_description " id="description'.$product->product_id.'" name="ml_description[]"  cols="100%" rows="10">'.$manual->description.'</textarea>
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
                              <!-- manual modal end-->


                        </td>

                      </tr>';
            }


      echo ' </tbody>
              <tbody>
                <tr>
                  <th colspan="7" class="text-right font-weight-bold py-0"> Total Amount: </th>
                  <th class="text-left py-0">
                    <input type="text" value="'.$master->total_amount.'" class="etotal_amount form-control" name="total_amount" readonly="true">
                  </th>
                  <th colspan="2"></th>
                </tr>
                <tr>
                <th colspan="7" class="text-right font-weight-bold py-0">Total Discount: </th>
                <th class="text-left py-0">
                  <input type="text" value="'.$master->discount.'"  onClick="this.select();"  class="enet_discount form-control" name="net_discount" autocomplete="off">
                </th>
                <th colspan="2"></th>
              </tr>

              <tr>
                <th colspan="7" class="text-right font-weight-bold py-0">
                  <select name="vat_type" onchange="vat_typef(value)" id="" class="form-control evat_type" style="width: 160px; float: right;" >
                    <option value="vat_on_total">Vat on Total %</option>
                    <option value="vat_on_product">Vat on Product %</option>
                  </select>  
                </th>
                <th class="text-left py-0">
                  <input type="text" value="'.$master->vat.'" onkeyup="vatf()" onClick="this.select();"  class="evat form-control" name="vat" autocomplete="off" >
                  <input type="hidden" value="'.$master->vat_amount.'" name="vat_amount" class="evat_amount">
                </th>
                <th colspan="2"></th>
              </tr>';

              // if ($master->return_amount>0) {
              //   $returnma = Sales_return_due::where('company_id', $company_id)->where('customer_id', $customer_id)->first();
              //   $tot_return = $returnma->due_amount + $master->return_amount;
              //   echo '<tr class="">
              //   <th colspan="7" class="text-right font-weight-bold py-0"> Return Amount: </th>
              //   <th class="text-left py-0">
              //     <input type="text"  value="'.$master->return_amount.'" class="epaid_return_amount form-control" name="return_amount" onclick="adjustf()" >
              //   </th>
              //   <th colspan="2"></th>
              //     <div class="modal fade" id="eadjust_amount" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
              //         <div class="modal-dialog modal-dialog-centered " role="document">
              //             <div class="modal-content">
              //               <div class="modal-header">
              //                 <h5 class="modal-title" id="exampleModalCenterTitle">Adjust Return Amount</h5>
              //                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              //                   <span aria-hidden="true">&times;</span>
              //                 </button>
              //               </div>
                            
              //               <div class="modal-body col-8 offset-2" id=""
              //                 >
              //                 <div class="form-group">
              //                   <label for="">Total Return Amount:</label>
              //                   <input type="text" readonly="true" class="ereturn_amount form-control" value="'.$tot_return.'" >
              //                 </div>
              //                 <div class="form-group">
              //                   <label for="">Adjust Amount:</label>
              //                   <input type="text" class="eadjust_amount form-control" value="'.$master->return_amount.'" onclick="this.select()" onkeyup="adjust_amountf()" >
              //                 </div> 
                                                          
              //               </div>
              //               <div class="modal-footer">
              //                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
              //               </div>
              //             </div>
              //         </div>
              //     </div>                    

              // </tr><tr>';
              // }else{
              //   echo '<tr><input type="text"  value="'.$master->return_amount.'" class="epaid_return_amount form-control d-none" name="return_amount" onclick="adjustf()" >';
              // }

              echo '
                <th colspan="7" class="text-right font-weight-bold py-0"> Grand Amount: </th>
                <th class="text-left py-0">
                  <input type="text" value="'.$master->grand_amount.'" class="egrand_amount form-control" name="grand_amount" readonly="true">
                </th>
                <th colspan="2"></th>
              </tr>
              </tbody>
            </table>
             
          </div>';
          if ($master->checked_by == null) {
           echo '<button type="button" class="btn btn-primary update_btn btn-sm mb-3 float-right"  onclick="updatef()">Update</button>';
          }
          
    }
    
  }



  /// bill update function
  public function manual_bill_update(Request $request)
  {
      $company_id = Auth::user()->company_id;
      $data = $request->all();
      $user_id = Auth::user()->emp_id; 
      $error = '';
      $created_at = Carbon::now()->toDateTimeString();
      if (isset($data['product_loc_id'])) {
          foreach ($data['product_loc_id'] as $key => $value) {        
            $serialll = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('product_id', $data['product_loc_id'][$key])->first();
            $checkloc = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $serialll->lot_no)->first();
            if ($checkloc->house_no != $data['house_no'][$key] ||  $checkloc->room_no != $data['room_no'][$key] || $checkloc->rack_no != $data['rack_no'][$key]) {

                $cqty = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('status', 1)->where('checked', 1)->where('qty', '>', 0)->sum('qty');

              if ($cqty< $data['qty_loc'][$key]) {
                $error = 'error';
              }

            }
        }
      }

      if ($error != 'error') {
        /// edit data insert in edit table 
        $master = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();
        $master_c = Challan_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();
        $edit_id = Bill_edit_master::max('edit_id')+1;
        $edit_cid = Challan_edit_master::max('edit_id')+1;
        if ($edit_id == 1) {
          $edit_id = 100;
        }
        if ($edit_cid == 1) {
          $edit_cid = 100;
        }

        if ($master->edit_status == 'open') {
            $data_em = array();
            $data_em['bill_no'] = $data['bill_no'];
            $data_em['company_id'] = $company_id;
            $data_em['edit_id'] = $edit_id;
            $data_em['req_no'] = $master->req_no;
            $data_em['customer_id'] = $master->customer_id;
            $data_em['total_amount'] = $master->total_amount;
            $data_em['vat'] = $master->vat;
            $data_em['vat_amount'] = $master->vat_amount;
            $data_em['discount'] = $master->discount;
            $data_em['grand_amount'] = $master->grand_amount;
            $data_em['date'] = $master->date;
            $data_em['bill_date'] = $master->bill_date;
            $data_em['attn_person'] = $master->attn_person;
            $data_em['cc_person'] = $master->cc_person;
            $data_em['payment_option'] = $master->payment_option;
            $data_em['delivery_condition'] = $master->delivery_condition;
            $data_em['currency'] = $master->currency;
            $data_em['currency_rate'] = $master->currency_rate;
            $data_em['account_detail'] = $master->account_detail;
            $data_em['user_id'] = $master->user_id;
            $data_em['refer_by'] = $master->refer_by;
            $data_em['checked_by'] = $master->checked_by;
            $data_em['approved_by'] = $master->approved_by;
            $data_em['edit_user'] = $user_id;
            $data_em['created_at'] = $created_at;
            $result_em = Bill_edit_master::insert($data_em);

              /// data insert in challan edit master table
            $data_ecm = array();
            $data_ecm['bill_no'] = $master_c->bill_no;
            $data_ecm['challan_no'] = $master_c->challan_no;
            $data_ecm['edit_id'] = $edit_cid;
            $data_ecm['company_id'] = $company_id;
            $data_ecm['customer_id'] = $master_c->customer_id;
            $data_ecm['attn_person'] = $master_c->attn_person;
            $data_ecm['date'] = $master_c->date;
            $data_ecm['cc_person'] = $master_c->cc_person;
            $data_ecm['checked_by'] = $master_c->checked_by;
            $data_ecm['authorized'] = $master_c->authorized;
            $data_ecm['user_id'] = $master_c->user_id;
            $data_ecm['created_at'] = $created_at;
            $result_ecm = Challan_edit_master::insert($data_ecm);

            $detail = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->get();

            foreach ($detail as $key => $value) {
              $data_ed = array();
              $data_ecd = array();
              $data_ed['bill_no'] = $data['bill_no'];
              $data_ed['company_id'] = $company_id;
              $data_ed['edit_id'] = $edit_id;
              $data_ed['req_no'] = $value->req_no;
              $data_ed['customer_id'] = $value->customer_id;
              $data_ed['product_id'] = $value->product_id; 
              $data_ed['purchase_price'] = $value->purchase_price; 
              $data_ed['unit_price'] = $value->unit_price; 
              $data_ed['discount'] = $value->discount; 
              $data_ed['sell_price'] = $value->sell_price; 
              $data_ed['qty'] = $value->qty; 
              $data_ed['warranty'] = $value->warranty; 
              $data_ed['total_price'] = $value->total_price;
              $data_ed['created_at'] = $created_at;
              $result_em = Bill_edit_detail::insert($data_ed);
              
              $data_ecd['challan_no'] = $master_c->challan_no;
              $data_ecd['bill_no'] = $data['bill_no'];
              $data_ecd['company_id'] = $company_id;
              $data_ecd['edit_id'] = $edit_cid;
              $data_ecd['product_id'] = $value->product_id; 
              $data_ecd['qty'] = $value->qty; 
              $data_ecd['warranty'] = $value->warranty; 
              $data_ecd['created_at'] = $created_at; 
              $result_ecm = Challan_edit_detail::insert($data_ecd);
            }


            $serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->get();
            foreach ($serial as $key => $value) {
              $data_s['bill_no'] = $data['bill_no'];
              $data_s['company_id'] = $company_id;
              $data_s['edit_id'] = $edit_id;
              $data_s['lot_no'] = $value->lot_no;
              $data_s['product_id'] = $value->product_id;
              $data_s['customer_id'] = $value->customer_id;
              $data_s['product_sl'] = $value->product_sl;
              $data_s['qty'] = $value->qty; 
              $data_s['created_at'] = $created_at; 
              $result_s = Bill_edit_product_serial::insert($data_s);

              $check = Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->first();

              $data_uu = array();
              $data_uu['qty'] = $check->qty + $value->qty;
              $data_uu['status'] = 1;
              $data_uu['updated_at'] = $created_at;
              Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->update($data_uu);

              $location = Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->first();

              $data_lu = array();
              $data_lu['qty'] = $location->qty + $value->qty;
              $data_lu['status'] = 1;
              $data_lu['updated_at'] = $created_at;
              Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->update($data_lu);


              $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->first();

              $data_pd = array();
              $data_pd['countdown_qty'] = $purchase_d->countdown_qty + $value->qty;
              
              if ($data_pd['countdown_qty'] > 0) {
                $data_pd['status'] = 1;
              }else{
                $data_pd['status'] = 0;
              }
              $data_pd['updated_at'] = $created_at;
              $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->update($data_pd);      

              Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->delete();

            }

            // edit data insert section end //




            /// start data update section
            $data_um = array();
            $data_um['total_amount'] = $data['total_amount'];
            $data_um['discount'] = $data['net_discount'];
            $data_um['vat'] = $data['vat'];
            $data_um['vat_amount'] = $data['vat_amount'];
            $data_um['vat_type'] = $data['vat_type'];
            $data_um['grand_amount'] = $data['grand_amount'];
            $data_um['payment_option'] = $data['payment_option'];
            $data_um['delivery_condition'] = $data['delivery_condition'];
            $data_um['currency'] = $data['currency'];
            $data_um['currency_rate'] = $data['currency_rate'];
            $data_um['account_detail'] = $data['account_detail'];
            // $data_um['return_amount'] = $data['return_amount'];       
            $data_um['due_amount'] = $data['grand_amount'];
            $data_um['bill_type'] = $data['bill_type'];
            $data_um['supplier_id'] = $data['supplier_id'];
            $data_um['note'] = $data['note'];
            $data_um['bill_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
            $data_um['checked_by'] = null;
            $data_um['approved_by'] = null;
            $data_um['updated_at'] = $created_at;
              
            if ($data['grand_amount'] > 0) {
              $data_um['status'] = 0;          
            }else{
              $data_um['status'] = 1;
            }            

            $data_um['user_id'] = $user_id;
            $data_um['refer_by'] = $data['refer_by'];

            $result_um = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->update($data_um);
            $result_cmm = Challan_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->update(['checked_by'=>null,'authorized'=>null,'updated_at'=>$created_at]);

            foreach ($data['product_id'] as $key => $value) {
              $data_ud = array(); 
              $data_ud['purchase_price'] = $data['unit_price'][$key]; 
              $data_ud['unit_price'] = $data['sell_price'][$key] + $data['discount'][$key]; 
              $data_ud['discount'] = $data['discount'][$key]; 
              $data_ud['sell_price'] = $data['sell_price'][$key]; 
              $data_ud['qty'] = $data['qty'][$key]; 
              $data_ud['warranty'] = $data['warranty'][$key]; 
              $data_ud['total_price'] = $data['line_total'][$key];
              $data_ud['updated_at'] = $created_at;
              $result_up = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('product_id', $data['product_id'][$key])->update($data_ud);

               /// data insert in challan detail table
                $data_cud['warranty'] = $data['warranty'][$key]; 
                $data_cud['updated_at'] = $created_at; 
                $result_cud = Challan_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('challan_no', $master_c->challan_no)->update($data_cud);

                $data_mb = array();
                $data_mb['type'] = $data['ml_type'][$key]; 
                $data_mb['brand'] = $data['ml_brand'][$key]; 
                $data_mb['model'] = $data['ml_model'][$key]; 
                $data_mb['origin'] = $data['ml_origin'][$key]; 
                $data_mb['description'] = $data['ml_description'][$key]; 
                $data_mb['user_id'] = $user_id; 
                $data_mb['updated_at'] = $created_at; 
                $result_md = Bill_manual_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('product_id', $data['product_id'][$key])->update($data_mb);
            }


            /// data store in 
              $data_s = array();
              if (isset($data['product_sl'])) {
                foreach ($data['product_sl'] as $key => $value) {          
                  $stock_p = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->where('qty','>',0)->where('status', 1)->first();

                  // product serial table update
                  $data_ps = array();
                  $data_ps['qty'] = $stock_p->qty - $data['qty_sl'][$key];
                  if ($data_ps['qty'] > 0) {
                    $data_ps['status'] = 1;
                  }else{
                    $data_ps['status'] = 0;
                  }
                  $data_ps['updated_at'] = $created_at;
                  $result_ps = Product_serial::where('company_id', $company_id)->where('product_sl', $data['product_sl'][$key])->where('product_id', $data['product_sl_id'][$key])->where('lot_no', $stock_p->lot_no)->update($data_ps);

                  /// purchase details table update
                  $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->first();

                  $data_pd = array();
                  $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $data['qty_sl'][$key];
                  
                  if ($data_pd['countdown_qty'] > 0) {
                    $data_pd['status'] = 1;
                  }else{
                    $data_pd['status'] = 0;
                  }
                  $data_pd['updated_at'] = $created_at;
                  $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->update($data_pd);

                  /// location detail update
                  $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->where('supplier_invoice', $stock_p->supplier_invoice)->first();
                  $data_pl = array();
                  $data_pl['qty'] = $location_d->qty - $data['qty_sl'][$key];
                  if ($data_pl['qty'] > 0) {
                    $data_pl['status'] = 1;
                  }else{
                    $data_pl['status'] = 0;
                  }
                  $data_pl['updated_at'] = $created_at;
                  $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $stock_p->product_id)->where('lot_no', $stock_p->lot_no)->where('supplier_id', $stock_p->supplier_id)->where('supplier_invoice', $stock_p->supplier_invoice)->update($data_pl);

                  $data_s['lot_no'] = $stock_p->lot_no;
                  $data_s['company_id'] = $company_id;
                  $data_s['customer_id'] = $master->customer_id;
                  $data_s['product_sl'] = $data['product_sl'][$key];
                  $data_s['qty'] = $data['qty_sl'][$key]; 
                  $data_s['product_id'] = $data['product_sl_id'][$key]; 
                  $data_s['bill_no'] = $data['bill_no']; 
                  $data_s['created_at'] = $created_at; 
                  $result_s = Bill_product_serial::insert($data_s);

                }
              }

              ///again data update for product location
              if (isset($data['product_loc_id'])) {
                foreach ($data['product_loc_id'] as $key => $value) {
                  /// location detail update
                  $temp_qty =  $data['qty_loc'][$key];

                  while ($temp_qty > 0) {
                   echo $data['house_no'][$key];
                    $location_d = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('status', 1)->where('checked', 1)->where('qty', '>', 0)->orderby('created_at', 'asc')->first();  
                           
                    if ($location_d->qty > $temp_qty) {
                        $data_pl = array();
                        $data_pl['qty'] = $location_d->qty - $temp_qty;
                        if ($data_pl['qty'] > 0) {
                          $data_pl['status'] = 1;
                        }else{
                          $data_pl['status'] = 0;
                        }
                        $data_pl['updated_at'] = $created_at;
                        $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('lot_no', $location_d->lot_no)->update($data_pl);

                        $stock_p = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->first();

                        // product serial table update
                        $data_ps = array();
                        $data_ps['qty'] = $stock_p->qty - $temp_qty;
                        if ($data_ps['qty'] > 0) {
                          $data_ps['status'] = 1;
                        }else{
                          $data_ps['status'] = 0;
                        }
                        $data_ps['updated_at'] = $created_at;
                        $result_ps = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->update($data_ps);

                        /// purchase details table update
                        $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->first();

                        $data_pd = array();
                        $data_pd['countdown_qty'] = $purchase_d->countdown_qty - $temp_qty;
                        
                        if ($data_pd['countdown_qty'] > 0) {
                          $data_pd['status'] = 1;
                        }else{
                          $data_pd['status'] = 0;
                        }
                        $data_pd['updated_at'] = $created_at;
                        $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->update($data_pd);

                        $data_s = array();
                        $data_s['bill_no'] = $data['bill_no'];
                        $data_s['company_id'] = $company_id;
                        $data_s['lot_no'] = $location_d->lot_no;
                        $data_s['product_id'] = $data['product_loc_id'][$key];
                        $data_s['customer_id'] = $master->customer_id;
                        $data_s['product_sl'] = 'S0';
                        $data_s['qty'] = $temp_qty; 
                        $data_s['created_at'] = $created_at; 
                        $result_s = Bill_product_serial::insert($data_s);
         
                        $temp_qty = 0;
                    }else{            
                        $data_pl = array();
                        $data_pl['qty'] = 0;                
                        $data_pl['status'] = 0;                
                        $data_pl['updated_at'] = $created_at;                
                        $result_pl = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('house_no', $data['house_no'][$key])->where('room_no', $data['room_no'][$key])->where('rack_no', $data['rack_no'][$key])->where('lot_no', $location_d->lot_no)->update($data_pl);

                        $stock_p = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->first();

                        // product serial table update
                        $data_ps = array();
                        $data_ps['qty'] = 0;
                        $data_ps['status'] = 0;
                        $data_ps['updated_at'] = $created_at;
                        $result_ps = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_invoice', $location_d->supplier_invoice)->where('supplier_id', $location_d->supplier_id)->update($data_ps);

                        // purchase details table update
                        $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->first();

                        $data_pd = array();
                        $data_pd['countdown_qty'] = 0;
                        $data_pd['status'] = 0;
                        $data_pd['updated_at'] = $created_at;
                        $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $data['product_loc_id'][$key])->where('lot_no', $location_d->lot_no)->where('supplier_id', $location_d->supplier_id)->update($data_pd);

                        $data_s = array();
                        $data_s['bill_no'] = $data['bill_no'];
                        $data_s['company_id'] = $company_id;
                        $data_s['lot_no'] = $location_d->lot_no;
                        $data_s['product_id'] = $data['product_loc_id'][$key];
                        $data_s['customer_id'] = $master->customer_id;
                        $data_s['product_sl'] = 'S0';
                        $data_s['qty'] = $location_d->qty; 
                        $data_s['created_at'] = $created_at; 
                        $result_s = Bill_product_serial::insert($data_s);

                        $temp_qty = $temp_qty - $location_d->qty;
                    }
                  }

                }
              }

            Toastr::success('Bill updated successfully','updated');
            return back();
        }else{
          Toastr::warning('Oops!!! Bill updated fail','Fail');
          return back();
        }
    }else{
      Toastr::warning('Oops!!! Location is not correct','Fail');
      return back();
    }

  }



  public function manual_bill_delete(Request $request)
  {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all();

      $master = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();

      if ($master->edit_status == 'open') {
        $created_at = Carbon::now()->toDateTimeString();
        $data_dm = array();
        $data_dm['bill_no'] = $data['bill_no'];
        $data_dm['company_id'] = $company_id;
        $data_dm['req_no'] = $master->req_no;
        $data_dm['customer_id'] = $master->customer_id;
        $data_dm['vat'] = $master->vat;
        $data_dm['vat_amount'] = $master->vat_amount;
        $data_dm['total_amount'] = $master->total_amount;
        $data_dm['vat_type'] = $master->vat_type;
        $data_dm['discount'] = $master->discount;
        $data_dm['date'] = $master->date;
        $data_dm['grand_amount'] = $master->grand_amount;
        $data_cm['attn_person'] = $master->attn_name;
        $data_cm['bill_date'] = date_format(date_create($data['bill_date']),"Y-m-d");
        $data_cm['note'] = $master->note;
        $data_cm['cc_person'] = $master->cc_name;
        $data_dm['payment_option'] = $master->payment_option;
        $data_dm['delivery_condition'] = $master->delivery_condition;
        $data_dm['currency'] = $master->currency;
        $data_dm['currency_rate'] = $master->currency_rate;
        $data_dm['account_detail'] = $master->account_detail;
        $data_dm['checked_by'] = $master->checked_by;
        $data_dm['approved_by'] = $master->approved_by;
        $data_dm['refer_by'] = $master->refer_by;
        $data_dm['user_id'] = $master->user_id;
        $data_dm['delete_user'] = $user_id;
        $data_dm['created_at'] = $created_at;
        $result_dm = Bill_delete_master::insert($data_dm);


        /// data insert in challan edit master table
        $master_c = Challan_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->first();      
        $data_ecm = array();
        $data_ecm['bill_no'] = $master_c->bill_no;
        $data_ecm['challan_no'] = $master_c->challan_no;
        $data_ecm['company_id'] = $company_id;
        $data_ecm['customer_id'] = $master_c->customer_id;
        $data_ecm['attn_person'] = $master_c->attn_name;
        $data_ecm['date'] = $master_c->date;
        $data_ecm['challan_date'] = $master_c->challan_date;
        $data_ecm['cc_person'] = $master_c->cc_name;
        $data_ecm['challan_type'] = $master_c->challan_type;
        $data_ecm['checked_by'] = $master_c->checked_by;
        $data_ecm['authorized'] = $master_c->authorized;
        $data_ecm['user_id'] = $master_c->user_id;
        $data_ecm['delete_user'] = $user_id;
        $data_ecm['created_at'] = $created_at;
        $result_ecm = Challan_delete_master::insert($data_ecm);     


        $detail = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->get();

        foreach ($detail as $key => $value) {
          $data_dd = array();
          $data_dd['bill_no'] = $data['bill_no'];
          $data_dd['company_id'] = $company_id;
          $data_dd['req_no'] = $value->req_no;
          $data_dd['customer_id'] = $value->customer_id;
          $data_dd['product_id'] = $value->product_id; 
          $data_dd['purchase_price'] = $value->purchase_price; 
          $data_dd['unit_price'] = $value->unit_price; 
          $data_dd['discount'] = $value->discount; 
          $data_dd['sell_price'] = $value->sell_price; 
          $data_dd['qty'] = $value->qty; 
          $data_dd['warranty'] = $value->warranty;  
          $data_dd['total_price'] = $value->total_price;
          $data_dd['created_at'] = $created_at;
          $result_dd = Bill_delete_detail::insert($data_dd);



          $stock = Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->first();
          $data_su = array();
          $data_su['qty'] = $stock->qty + $value->qty;
          $data_su['sale_qty'] = $stock->sale_qty - $value->qty;
          $data_su['status'] = 1;
          $data_su['updated_at'] = $created_at;
          Product_stock::where('company_id', $company_id)->where('product_id', $value->product_id)->update($data_su);

          /// data insert in challan edit detail table
          $data_ecd['challan_no'] = $master_c->challan_no;
          $data_ecd['bill_no'] = $master_c->bill_no;
          $data_ecd['company_id'] = $company_id;
          $data_ecd['product_id'] = $value->product_id; 
          $data_ecd['qty'] = $value->qty; 
          $data_ecd['warranty'] = $value->warranty; 
          $data_ecd['created_at'] = $created_at; 
          $result_ecd = Challan_delete_detail::insert($data_ecd); 


          Bill_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('bill_no', $data['bill_no'])->where('customer_id', $master->customer_id)->delete();
          Bill_manual_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('bill_no', $data['bill_no'])->delete();
          Challan_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('bill_no', $data['bill_no'])->where('challan_no', $master_c->challan_no)->delete();
        }

        $serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->get();
        foreach ($serial as $key => $value) {

          $data_s['bill_no'] = $data['bill_no'];
          $data_s['company_id'] = $company_id;
          $data_s['lot_no'] = $value->lot_no;
          $data_s['product_id'] = $value->product_id;
          $data_s['customer_id'] = $value->customer_id;
          $data_s['product_sl'] = $value->product_sl;
          $data_s['qty'] = $value->qty; 
          $data_s['created_at'] = $created_at; 
          $result_s = Bill_delete_product_serial::insert($data_s);

          
          $check = Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->first();

          $data_uu = array();
          $data_uu['qty'] = $check->qty + $value->qty;
          $data_uu['status'] = 1;
          $data_uu['updated_at'] = $created_at;
          Product_serial::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->update($data_uu);

          $location = Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->first();

          $data_lu = array();
          $data_lu['qty'] = $location->qty + $value->qty;
          $data_lu['status'] = 1;
          $data_lu['updated_at'] = $created_at;
          Location_detail::where('company_id', $company_id)->where('lot_no', $value->lot_no)->where('product_id', $value->product_id)->update($data_lu);


          $purchase_d = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->first();

          $data_pd = array();
          $data_pd['countdown_qty'] = $purchase_d->countdown_qty + $value->qty;
          
          if ($data_pd['countdown_qty'] > 0) {
            $data_pd['status'] = 1;
          }else{
            $data_pd['status'] = 0;
          }
          $data_pd['updated_at'] = $created_at;
          $result_pd = Purchase_detail::where('company_id', $company_id)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->update($data_pd);
          

          Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('product_sl', $value->product_sl)->where('product_id', $value->product_id)->where('lot_no', $value->lot_no)->where('customer_id', $master->customer_id)->delete();

        }

      
          Challan_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('challan_no', $master_c->challan_no)->delete();
          Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'])->where('customer_id', $master->customer_id)->delete();
         

        Toastr::success('Bill deleted successfully.','Deleted');
        return back();
      }else{
        Toastr::warning('Bill deleted fail.','Fail');
        return back();
      }

      // edit data insert section end //
    
  }


  // manual bill function end


  // product serial add function
  public function product_serial_add(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $form_type = $request->form_type;
    $product_id = $request->product_id;
    $challan_no = $request->challan_no;
    $qty = $request->qty;
    $result = '';  
    if(isset($request->non_serial)){
      if ($form_type == 'challan_edit') {
        $bill_serial = Bill_product_serial::where('product_id', $product_id)->where('challan_no', $challan_no)->get(); 
        $b_serial = Bill_product_serial::where('product_id', $product_id)->where('challan_no', $challan_no)->select('product_sl')->pluck('product_sl')->toArray(); 
        $serialb =  Product_serial::where('product_id', $product_id)->whereIn('product_sl', $b_serial)->get(); 
        $serial = Product_serial::where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
        $serials = $serialb->concat($serial);
      }else{
        $serials = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->oldest()->get();
      }      
      $num = rand(10,100);
      $sid = $product_id.'_0'.$num;
      $slId = "'$sid'";
      $id = "'$product_id'";
      $result .= '<div class="row serial_select'.$product_id.' ">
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
            <i class="btn btn-primary fa fa-plus" onclick="addserialf('.$id.')" ></i>
          </div>
        </div>
      </div>'; 
    }if ($request->product_unit == 'piece' || $request->product_unit == 'set') {
      if ($form_type == 'challan_edit') {
        $b_serial = Bill_product_serial::where('product_id', $product_id)->where('challan_no', $challan_no)->select('product_sl')->pluck('product_sl')->toArray(); 
        $bill_serial =  Product_serial::where('product_id', $product_id)->whereIn('product_sl', $b_serial)->get(); 
        $serial = Product_serial::where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
        $serials = $bill_serial->concat($serial);        
      }else{
        $serials = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->oldest()->get();
      }
      for ($i=0; $i < $qty; $i++) { 
        $num = rand(10,100);
        $id = $product_id.'_'.$i.$num;
        $slId = "'$id'";
        $result .= '<div class="row serial_select'.$product_id.'">
          <div class="form-group col-8 offset-2 ">
            <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck'.$product_id.' sl_duplicate_check'.$product_id.'_'.$i.''.$num.' " onchange="productSerialCheck('.$slId.')" >
              <option value="">Select Product Serial</option>';
              foreach ($serials as $key => $value) {  
                $result .= '<option value="'.$value->product_sl.'" >'.$value->product_sl.'</option>';
              }
            $result .= '</select>
            <input type="hidden" class="form-control mb-1 product_sl_id'.$product_id.'" name="product_sl_id[]" value="'.$product_id.'"  autocomplete="off" >
            <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
          </div>
        </div>'; 
      } 
    }elseif(isset($request->last_id)){
      if ($form_type == 'challan_edit') {
        $bill_serial = Bill_product_serial::where('product_id', $product_id)->where('challan_no', $challan_no)->get(); 
        $b_serial = Bill_product_serial::where('product_id', $product_id)->where('challan_no', $challan_no)->select('product_sl')->pluck('product_sl')->toArray(); 
        $serialb =  Product_serial::where('product_id', $product_id)->whereIn('product_sl', $b_serial)->get(); 
        $serial = Product_serial::where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->whereNotIn('product_sl',$b_serial)->get(); 
        $serials = $serialb->concat($serial);
      }else{
        $serials = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('checked', 1)->where('qty', '>',0)->where('status', 1)->oldest()->get();
      }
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
    }                          
    return $result;
  }

  // stock serial qty function
  public function stock_serial_qty(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $product_id = $request->product_id;
    $product_sl = $request->product_sl;
    $form_type = $request->form_type;
    $challan_no = $request->challan_no;
    $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('product_sl', $product_sl)->first();
    if ($form_type == 'challan_edit') {
      $bill_serial = Bill_product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('challan_no', $challan_no)->where('product_sl', $product_sl)->first(); 
      if ($bill_serial) {
        return $serial->qty + $bill_serial->qty;
      }else{
        return $serial->qty;
      }      
    }else{
      return $serial->qty;
    }
    
  }



  // product location add function
  public function product_location_add(Request $request)
  {
    $company_id = Auth::user()->company_id;
    $product_id = $request->product_id;
    $qty = $request->qty;
    $warehouse = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('qty', '>',0)->where('status', 1)->where('checked', 1)->groupBy('house_no')->get('house_no');
    $result = '';
    $id = "'$product_id'";
    $result .= '<div class="row" >
      <div class="col-md-4 count">
        <div class="form-group">
          <label for="" class="font-weight-bold" >Select Warehouse</label>
          <input type="hidden" name="product_loc_id[]" value="'.$product_id.'">
          <input type="hidden" name="qty_loc[]" value="'.$qty.'" class="location_qty'.$product_id.'">
          <select name="house_no[]" class="house_no'.$product_id.' form-control" onchange="house_nof('.$id.')"  >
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

      <div class="col-md-3 d-none  room_result'.$product_id .' ">
        <div class="form-group">
          <label for="" class="font-weight-bold " >Select Room</label>
          <select name="room_no[]"  onchange="room_nof('.$id.')"  class="form-control room_no'.$product_id.'"  >
            <option value="">Select Room</option>
          </select>
        </div>
      </div>

      <div class="col-md-3 d-none rack_result'.$product_id.'">
        <div class="form-group">
          <label for="" class="font-weight-bold" >Select Rack</label>
          <select name="rack_no[]"  class="form-control rack_no'.$product_id.'" >
            <option value="">Select Rack</option>
          </select>
        </div>
      </div>
    </div>';                     
    return $result;
  }








    
}
