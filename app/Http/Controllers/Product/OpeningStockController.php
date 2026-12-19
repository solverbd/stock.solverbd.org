<?php

namespace App\Http\Controllers\Product;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Supplier;
use App\Model\Warehouse;
use App\Model\Warehouse_room;
use App\Model\Rack;
use App\Model\Location_detail;
use App\Model\Product;
use App\Model\Product_stock_view;
use App\Model\Purchase_details_view;
use App\Model\Product_view;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Product_serial;
use App\Model\Supplier_due;
use App\Model\Product_stock;
use App\Model\Product_type;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Sub_category;
use Carbon\Carbon;
use Session;
use Toastr;
use Validator;
use Auth;
use Gate;

class OpeningStockController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_ddd()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['product_type'] = Product_type::where('company_id', $company_id)->get();
        return view('product.opening_stock',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        

        return view('buy.create');
    }


    public function search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $data = $request->all();
        $product  = Product_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->get();

        $stock_cart = Session::get('stock_cart');

        if (count($product)) {
            if ($stock_cart) {
           
            }else{
                foreach ($product as $key => $data) {
                    $stock_cart[$data->product_id] = [
                        'product_id' => $data->product_id,
                        'sell_percentage' => $data->sell_percentage,
                        'product_unit' => $data->product_unit,
                        'brand_id' => $data->brand_id,
                        'brand_name' => $data->brand_name,
                        'category_id' => $data->category_id,
                        'category_name' => $data->category_name,
                        'sub_cat_id' => $data->sub_cat_id,
                        'sub_cat_name' => $data->sub_cat_name,                    
                        'type_id' => $data->type_id,
                        'type_name' => $data->type_name,
                        'product_name' => $data->product_name,
                        'description' => $data->description,
                        'image' => $data->image,
                        'status' => $data->status,
                    ];

                    Session::push('stock_cart', $stock_cart[$data->product_id]);
                    Session::put('stock_cart', $stock_cart);

                }

                return back();
                
            
            }

        }else{
            Toastr::warning('Opps!!! Product Not Found.');
            return back();
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $data = $request->all();
        $user_id = Auth::user()->emp_id;        
        $company_id = Auth::user()->company_id;  
        $created_at = Carbon::now()->toDateTimeString();        

        $id = Purchase_master::where('company_id', $company_id)->where('purchase_type','opening_stock')->max('lot_no')+1;         
          
        $leng = strlen($id);
        switch ($leng) {
          case '1':
            $lot_no = '00000'.$id;
            break; 
          case '2':
            $lot_no = '0000'.$id;
            break; 
          case '3':
            $lot_no = '000'.$id;
            break;
          case '4':
            $lot_no = '00'.$id;
            break;
          case '5':
            $lot_no = '0'.$id;
            break;
          
          default:
            $lot_no = $id;
            break;
        }
       
        $net_amount = 0;
        $paid_amount = 0;
        foreach ($data['product_id'] as $key => $value) {
          if ($data['qty'][$key]>0) {
            $net_amount += $data['line_total'][$key]; 
          }
        }
           // maste data insert
         $data_m = array();
         $data_m['company_id'] = $company_id;
         $data_m['lot_no'] = $lot_no;
         $data_m['supplier_invoice'] = '0';
         $data_m['in_stock_date'] = date('Y-m-d');
         $data_m['count'] = date('Y-m');
         $data_m['supplier_invoice_date'] = date('Y-m-d');
         $data_m['net_amount'] = $net_amount;
         $data_m['paid_amount'] = $net_amount;
         $data_m['due_amount'] = 0;         
         $data_m['purchase_type'] = 'opening_stock';
         $data_m['user_id'] = $user_id;
         $data_m['status'] = 0;
         $data_m['created_at'] = $created_at;
         $result_m = Purchase_master::insert($data_m);
         
        foreach ($data['product_id'] as $key => $value) {
           /// data insert in purchase details table
          if ($data['qty'][$key]>0) { 
            $purchase_price = $data['buy_price'][$key];
            $other_cost = ((2 * $purchase_price)/100);
            $actual_purchase_price = round($purchase_price + $other_cost);
            $data_d = array();
            $data_d['company_id'] = $company_id;
            $data_d['product_id'] = $data['product_id'][$key]; 
            $data_d['purchase_price'] = $purchase_price;
            $data_d['actual_price'] = $actual_purchase_price;
            $data_d['other_cost'] = $other_cost;
            $data_d['line_total'] = $data['line_total'][$key];              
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
              $data_s['purchase_price'] = ceil(($purchase_price + $check->purchase_price) / $data_s['qty']);                             
              $data_s['status'] = 1;
              $data_s['updated_at'] = $created_at;
              $result_s = Product_stock::where('product_id',$data['product_id'][$key])->where('company_id',$company_id)->update($data_s); 
            }else{
               $data_s['company_id'] = $company_id;
               $data_s['product_id'] = $data['product_id'][$key];
               $data_s['user_id'] = $user_id;
               $data_s['qty'] = $data['qty'][$key];               
               $data_s['purchase_price'] = $purchase_price;                             
               $data_s['status'] = 1;
               $data_s['created_at'] = $created_at;
               $result_s = Product_stock::insert($data_s);
            }


            /// data insert in location table
            $data_l = array();
            $data_l['company_id'] = $company_id;
            $data_l['lot_no'] = $lot_no;
            $data_l['house_no'] = $data['house_no'][$key];
            $data_l['room_no'] = $data['room_no'][$key];
            $data_l['rack_no'] = $data['rack_no'][$key];
            $data_l['product_id'] = $data['product_id'][$key];
            $data_l['user_id'] = $user_id;
            $data_l['supplier_invoice'] = 0;
            $data_l['qty'] = $data['qty'][$key];
            $data_l['status'] = 1;
            $data_l['created_at'] = $created_at;
            $result_l = Location_detail::insert($data_l);            
          }
        }       

        /// data inset in product serail table
      foreach ($data['product_sl'] as $key => $value) { 
        $data_sr = array();            
        $data_sr['company_id'] = $company_id;
        $data_sr['product_id'] = $data['product_sl_id'][$key];
        $data_sr['lot_no'] = $lot_no;
        $data_sr['supplier_invoice'] = 0;
        $data_sr['qty'] = $data['qty_sl'][$key];
        $data_sr['product_sl'] = $data['product_sl'][$key];
        $data_sr['created_at'] = $created_at;
        $result_sr = Product_serial::insert($data_sr);          
      }           

      Toastr::success('Your product successfully saved','Success');
      return redirect()->route('report.stock_report');
       
    }






    /// search stock product

    public function stock_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product = $request->product;

        $result = Product_stock_view::where('company_id', $company_id)->with('supplier')->where('product_name','LIKE','%'.$product.'%')->orwhere('product_id','LIKE','%'.$product.'%')->get();
        if (count($result) > 0) {
            foreach ($result as $key => $data) {
                $percentage = $data->product->sell_percentage;
                $profit = (($percentage * $data->purchase_price) / 100);
                $min_sell = $data->purchase_price  + $profit ;

                if ($data->supplier_id) {
                    $supplier = $data->supplier->SyName;
                }else{
                    $supplier = '--------';
                }
                echo '<tr>
                        <td> '.$data->product_id.' </td>
                        <td> '.$data->product_name.' </td>
                        <td> '.$supplier.' </td>
                        <td> '.$data->type_name.' </td>
                        <td> '.$data->category_name.' </td>
                        <td> '.$data->sub_cat_name.' </td>
                        <td> '.$data->brand_name.' </td>
                        <td> '.$data->purchase_price.' tk</td>
                        <td> '.$min_sell.' tk </td>
                        <td> '.$data->qty.' </td>
                        <td>
                            <i class="fa fa-eye btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Stock Details"></i>
                            <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" onclick="locationf(id)" id="'.$data->product_id.'"></i>
                        </td>
                      </tr>';            }
        }else{
            echo '<tr>
                <td colspan="11" class="text-center font-weight-bold"> Opps!!! Product not found! </td>
            </tr>';
        }
    }




    /// product search for onpening stock 
    public function opening_buyproduct_sear(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $sub_category_id = $request->sub_category_id;
        $brand_id = $request->brand_id;

        $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get();
        $brand = Brand::where('company_id', $company_id)->get();
        $warehouse = Warehouse::where('company_id', $company_id)->get();
        if (count($data) > 0) {
            foreach ($data as $key => $product) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $product->product_id)->where('lot_no', '000000')->first();               
                if ($stock) {                    
                    
                  $buy_price = $stock->purchase_price;
                  $profit = (($product->sell_percentage * $buy_price ) / 100);
                  $sell_price = ($buy_price + $profit );
                        
                  $house_name = '';
                  $house_no = '';
              
                  $display = 'd-none';
                  $room_no = '';
                  $r_option = '<option value="">Select Room</option>';
              
                  $rack_no = '';
                  $ra_option = '<option value="">Select Rack</option>';

                }else{
                                        
                  $qty = 0;
                  $buy_price = 0;
                  $sell_price = 0;
                  $line_total = 0;
                  $house_name = '';
                  $house_no = '';
                  $display = 'd-none';
                  $room_no = '';
                  $r_option = '<option value="">Select Room</option>';
                  $rack_no = '';
                  $ra_option = '<option value="">Select Rack</option>';
                }               
             

              $profit = (($product->purchase_price * $product->sell_percentage) / 100);
              $min_sell = ($profit + $product->purchase_price);

                echo '<tr id="hide_row'.$product->product_id.' ">
                  
                  <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true"> 
                  <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
                  

                  <td class="text-left" >';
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
                    <input type="text" class="form-control qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)" onblur="product_slf(id)" id="'.$product->product_id.'" onClick="this.select();" autocomplete="off"  >
                  </td>

                  <td>
                    <input type="text" class="form-control buy_price buy_price'.$product->product_id.'" name="buy_price[]" value="'.$buy_price.'" onkeyup="buy_pricef(id)" id="'.$product->product_id.'"    onClick="this.select();" autocomplete="off" >
                  </td>

                  <td>
                    <input type="text" class="form-control sell_price'.$product->product_id.'" name="sell_price[]" value="'.$sell_price.'" id="sell_price'.$product->product_id.'" onClick="this.select();" readonly="true" >

                    <input type="hidden" class="form-control sell_percentage'.$product->product_id.' " name="sell_percentage[]" value="'.$product->sell_percentage.'" id="sell_percentage'.$product->product_id.'" >                           
                  </td> 

                  <td>
                      <input type="text" name="line_total[]" value="0" class="form-control line_total'.$product->product_id.'" readonly="true">
                  </td> <td>
                          <button type="button" class="btn btn-sm btn-primary loc_btn'.$product->product_id.'" onclick="locationf(id)" id="'.$product->product_id.'"> Location </button>
                          
                          <div class="d-block">
                              <span class="lo_houseNo'.$product->product_id.'">'.$house_name.'</span>  &nbsp; &nbsp; &nbsp;
                              <span class="lo_roomNo'.$product->product_id.'">'.$room_no.'</span>&nbsp; &nbsp; &nbsp;
                              <span class="lo_rackNo'.$product->product_id.'">'.$rack_no.'</span>
                          </div>
                              
                      <span id="location_result'.$product->product_id.'"></span>

                      <div class="modal fade text-dark" id="location_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="lotiit'.$product->product_id.'" aria-hidden="true">                     
                      
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="lotiit'.$product->product_id.'">Stock in Location</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body" id="locationarea'.$product->product_id.'">
                              
                              <div class="row" >
                                <div class="col-md-3 count">
                                    <div class="form-group">
                                      <label for="" class="font-weight-bold" >Select Warehouse</label>
                                      <select name="house_no[]" class="house_no'.$product->product_id.' form-control" onchange="house_nof(id)" id="'.$product->product_id.'"  >
                                        <option value="">Select Warhouse</option>';
                                        foreach($warehouse as $data){
                                          echo '<option value="'.$data->house_no.'" >'.$data->warehouse_name.'</option>';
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
                                              <select name="room_no[]" id="'.$product->product_id.'" onchange="room_nof(id)"  class="form-control room_no'.$product->product_id.'"   >
                                                <option value="">Select Room</option>
                                              </select>
                                          </div>
                                      </div>
                                  </div>


                                  <div class="col-md-3 d-none rack_result'.$product->product_id.'">
                                      <div class="form-group">
                                          <div class="form-group">
                                              <label for="" class="font-weight-bold" >Select Rack</label>
                                              <select name="rack_no[]" id="'.$product->product_id.'" class="form-control rack_no'.$product->product_id.'"   >
                                                  <option value="">Select Rack</option>
                                                </select>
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
                      <div class="modal fade text-dark" id="serial_modal'.$product->product_id.'" tabindex="-1" role="dialog" aria-labelledby="sertitle'.$product->product_id.'" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="sertitle'.$product->product_id.'">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="col-4  offset-6">
                          <div class="form-group row">
                              <label for="inputPassword" class="col-sm-9 font-weight-bold col-form-label">No Serial : </label>
                              <div class="col-sm-3">
                                <input type="checkbox" onclick="serial_nonef(id)"  class="form-control mt-3 serial_none'.$product->product_id.'" id="'.$product->product_id.'" >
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
            echo '<tr><td colspan="4">Result empty!!!</td></tr>';
        }
       
        
    }





    //// room select function
    public function select_room(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $house_no = $request->house_no;
        $room = Warehouse_room::where('company_id', $company_id)->where('house_no', $house_no)->get();

        if (count($room)>0) {
            echo '<option value="">Select Room</option>';
            foreach ($room as $key => $value) {
                echo '<option value="'.$value->room_no.'">'.$value->room_no.'</option>';
            }
        }else{
           echo '<option value="">Room Not Found</option>';

        }
    }



        //// rack select function
    public function select_rack(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $house_no = $request->house_no;
        $room_no = $request->room_no;
        $rack = Rack::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->get();

        if (count($rack)>0) {
            echo '<option value="">Select Rack</option>';
            foreach ($rack as $key => $value) {
                echo '<option value="'.$value->rack_no.'">'.$value->rack_no.'</option>';
            }
        }else{
           echo 0;

        }
    }


    

}
