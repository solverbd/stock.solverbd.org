<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Category;
use App\Model\Product_stock_view;
use App\Model\Product_type;
use App\Model\Purchase_details_view;
use App\Model\Location_detail;
use App\Model\Product_stock;
use App\Model\Product_view;
use App\Model\Product_serial;
use App\Model\Product_detail;
use App\Model\Purchase_detail;
use App\Model\Sub_category;
use NumConvert;
use DB;
use Auth;

class StockReportController extends Controller
{
        
      // stock report function       
    public function stock_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['company_id'] = $company_id;
      $productIds = Product_stock::where('company_id', $company_id)->select('product_id')->pluck('product_id')->toArray();  
      $data['productall'] = Product_view::where('company_id', $company_id)->whereIn('product_id',$productIds)->paginate(50);  
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      $data['purchase_amount'] = Purchase_details_view::where('company_id', $company_id)->where(function ($con)
        {
          $con->where('purchase_type', 'opening_stock')
            ->orWhere('purchase_type', 'local')
            ->orWhere('purchase_type', 'foreign');
        })->sum(DB::raw('qty * purchase_price'));
      
      $data['remaining_pur_amount'] = Purchase_details_view::where('company_id', $company_id)->where('countdown_qty','>',0)->where(function ($query) {
            $query->where('purchase_type', 'opening_stock')
                ->orWhere('purchase_type', 'foreign')
                  ->orWhere('purchase_type', 'local');
          })->sum(DB::raw('countdown_qty * purchase_price'));
      $data['purchase_amount_convert'] = NumConvert::word($data['purchase_amount']);
      $data['remaining_pur_amount_convert'] = NumConvert::word($data['remaining_pur_amount']);
      $data['sold_convert'] = NumConvert::word($data['purchase_amount'] - $data['remaining_pur_amount']);
      return view('report.stock_report',$data);
    }

        /// product location function
    public function product_location(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      $result = '';
      if ($request->stock_type == 'investment') {
        $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('qty' ,'>',0)->distinct('house_no')->get('house_no');        
        if(count($location)){  
          foreach ($location as $key => $war) {
            $qty = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('house_no', $war->house_no)->sum('qty');
            $result .= '<div class="row collapsed bg-secondary border-bottom border-white text-white"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
              <div class="col-md-4 p-2">
                '. $war->warehouse->warehouse_name .'
              </div>
              <div class="col-md-6 p-2">
                '. $war->warehouse->address .'
              </div>
              <div class="col-md-2 p-2">
                '. $qty .'
              </div>
            </div>
            <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
              <div class="card-body">';
                $room = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('house_no', $war->house_no)->where('qty' ,'>',0)->get();
                $result .= '<div class="row bg-info">
                  <div class="col-md-3 p-2 font-weight-bold ">
                    Room No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Rack No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Qty
                  </div>
                </div>';
                foreach ($room as $key => $data) {
                  $result .= '<div class="row">
                    <div class="col-md-3 p-2">
                      '. $data->room_no.'
                    </div>
                    <div class="col-md-3 p-2">';
                    if ($data->rack_no != null) {
                      $result .= $data->rack_no;
                    }else{
                      $result .= '--------';
                    }
                    $result .= '</div>
                    <div class="col-md-3 p-2">
                        '. $data->qty.'
                    </div>
                  </div>';
                } 
              $result .= '</div>
            </div>';
          }
        }else{
          $result .= '<div class="col-md-12 p-2 text-center font-weight-bold">
            Product Not Found!
          </div>';
        }
      }else if($request->stock_type == 'regular'){
        $location = Location_detail::with('warehouse')->where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('qty' ,'>',0)->distinct('house_no')->get('house_no');        
        if(count($location)){    
          foreach ($location as $key => $war) {
            $qty = Location_detail::where('company_id',$company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('house_no', $war->house_no)->sum('qty');
            $result .= '<div class="row collapsed bg-secondary border-bottom border-white text-white"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
              <div class="col-md-4 p-2">
                '. $war->warehouse->warehouse_name .'
              </div>
              <div class="col-md-6 p-2">
                '. $war->warehouse->address .'
              </div>
              <div class="col-md-2 p-2">
                '. $qty .'
              </div>
            </div>

            <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
              <div class="card-body">';
                $room = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('house_no', $war->house_no)->where('qty' ,'>',0)->get();

                $result .= '<div class="row bg-info">
                  <div class="col-md-3 p-2 font-weight-bold ">
                    Room No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Rack No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Qty
                  </div>
                </div>';
                foreach ($room as $key => $data) {
                  $result .= '<div class="row">
                    <div class="col-md-3 p-2">
                      '. $data->room_no.'
                    </div>
                    <div class="col-md-3 p-2">';
                    if ($data->rack_no != null) {
                        $result .= $data->rack_no;
                    }else{
                        $result .= '--------';
                    }

                    $result .= '</div>
                    <div class="col-md-3 p-2">
                        '. $data->qty.'
                    </div>
                  </div>';
                } 
              $result .= '</div>
            </div>';
          }
        }else{
          $result .= '<div class="col-md-12 p-2 text-center font-weight-bold">
            Product Not Found!
          </div>';
        }
      }else{
        $location = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('qty' ,'>',0)->distinct('house_no')->get('house_no');        
        if(count($location)){    
          foreach ($location as $key => $war) {
            $qty = Location_detail::where('product_id', $product_id)->where('house_no', $war->house_no)->sum('qty');
            $result .= '<div class="row collapsed bg-secondary border-bottom border-white text-white"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
              <div class="col-md-4 p-2">
                '. $war->warehouse->warehouse_name .'
              </div>
              <div class="col-md-6 p-2">
                '. $war->warehouse->address .'
              </div>
              <div class="col-md-2 p-2">
                '. $qty .'
              </div>
            </div>

            <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
              <div class="card-body">';
                $room = Location_detail::where('company_id', $company_id)->where('product_id', $product_id)->where('house_no', $war->house_no)->where('qty' ,'>',0)->get();

                $result .= '<div class="row bg-info">
                  <div class="col-md-3 p-2 font-weight-bold ">
                    Room No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Rack No
                  </div>
                  <div class="col-md-3 p-2 font-weight-bold ">
                      Qty
                  </div>
                </div>';

                foreach ($room as $key => $data) {
                  $result .= '<div class="row">
                    <div class="col-md-3 p-2">
                      '. $data->room_no.'
                    </div>
                    <div class="col-md-3 p-2">';
                    if ($data->rack_no != null) {
                        $result .= $data->rack_no;
                    }else{
                        $result .= '--------';
                    }

                    $result .= '</div>
                    <div class="col-md-3 p-2">
                        '. $data->qty.'
                    </div>
                  </div>';
                } 
              $result .= '</div>
            </div>';
          }
        }else{
          $result .= '<div class="col-md-12 p-2 text-center font-weight-bold">
            Product Not Found!
          </div>';
        }
      }
      
      return $result;
    }

        /// product location function
    public function product_serial(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      $product = Product_view::where('company_id', $company_id)->where('product_id', $product_id)->first();
      if ($request->stock_type == 'investment') {
        $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('qty' ,'>',0)->get();
        $result = '<tr>
          <td>';
            if ( $product->category_name == 'Inverter') {
              $result .=  $product->category_name.'<br>';                          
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
            $result .= $product->description;
          $result .= '</td>
          <td>';
          if(count($serial)){
            foreach ($serial as $key => $data) {
              if ($data == 'S0') {
                $result .= '';
                break;
              }else{
                $result .= '"<span class="serial_sel" >'.$data->product_sl.'</span>", ';
              }
            }
          }else{
            $result .= 'Product Serial Not Found!';
          }
          $result .= '</td>
        </tr>';
      }else if($request->stock_type == 'regular'){  
        $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('qty' ,'>',0)->get();
        $result = '<tr>
          <td>';
            if ( $product->category_name == 'Inverter') {
              $result .=  $product->category_name.'<br>';                          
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
            $result .= $product->description;
          $result .= '</td>
          <td>';
          if(count($serial)){
            foreach ($serial as $key => $data) {
              if ($data == 'S0') {
                $result .= '';
                break;
              }else{
                $result .= '"<span class="serial_sel" >'.$data->product_sl.'</span>", ';
              }
            }
          }else{
            $result .= 'Product Serial Not Found!';
          }
          $result .= '</td>
        </tr>';
      }else{
        $serial = Product_serial::where('company_id', $company_id)->where('product_id', $product_id)->where('qty' ,'>',0)->get();
        $result = '<tr>
          <td>';
            if ( $product->category_name == 'Inverter') {
              $result .=  $product->category_name.'<br>';                          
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
            $result .= $product->description;
          $result .= '</td>
          <td>';
          if(count($serial)){
            foreach ($serial as $key => $data) {
              if ($data == 'S0') {
                $result .= '';
                break;
              }else{
                $result .= '"<span class="serial_sel" >'.$data->product_sl.'</span>", ';
              }
            }
          }else{
            $result .= 'Product Serial Not Found!';
          }
          $result .= '</td>
        </tr>';
        }
      return $result;
    }


        /// stock report details print
    public function stock_details()
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $product = Product_stock_view::with('product')->where('company_id', $company_id)->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      return view('report.stock_report_details', compact('product'));
    }


         // category wise stock product search
    public function category_wise_print(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();
      if (isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ) {
        $product = Product_stock_view::with('product')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      }elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
        $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      }elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['brand_id'])){
        $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      }elseif(isset($data['type_id']) && isset($data['category_id'])){
        $product = Product_stock_view::where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      }else{
        $product =  Product_stock_view::where('company_id', $company_id)->where('status', 1)->where('qty', '>', 0)->where('product_unit', '!=', 'job')->orderBy('type_name')->orderBy('category_name')->orderBy('sub_cat_name')->get();
      }
      return view('report.stock_report_details', compact('product'));
    }

             // stock product search with any key
    public function stock_product_search(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $product = $input['product'];
      if ($input['stock_type'] == 'investment') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->select('product_id')->pluck('product_id')->toArray();
        $products = Product_view::where('company_id', $company_id)->whereIn('product_id',$productIds)->where('product_name', 'LIKE', '%'.$product.'%')->orWhere('sub_cat_name', 'LIKE', '%'.$product.'%')->orWhere('category_name', 'LIKE', '%'.$product.'%')->limit(200)->get();       
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody>';
            if (count($products)) {
              foreach ($products as $key => $value) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');

                $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('qty');

                $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'repair_stock')
                              ->orWhere('purchase_type', 'damage_stock');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');

                $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');
                    
                $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                      })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->avg('actual_price');
                $sale_qty = $purchase - $stock;
                $result .= '<tr>
                  <td>
                      <p style="font-size: 14px; font-weight: bold;">';
                        if( $value->category_name == 'Inverter'){
                              $result .= $value->category_name;
                        }elseif($value->sub_cat_name == $value->product_name){

                        }else{
                          $result .= $value->sub_cat_name;
                        }
                        
                      $result .= '</p>';
                      if(strtolower($value->brand_name) != 'any'){
                        $result .= '<p  style="font-size: 14px; font-weight: bold;">
                        Brand: '.$value->brand_name.'
                        </p>';
                      }                      
                      $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                        if($value->name_type == 'Model'){
                          $result .= 'Model: '.$value->product_name;
                        }elseif($value->name_type == 'Size'){
                          $result .= 'Size: '.$value->product_name;
                        }elseif($value->name_type == 'Capacity'){
                          $result .= 'Capacity: '.$value->product_name;
                        }else{
                          $result .= $value->product_name;
                        }                      
                      $result .= '</p>';                    
                      if( $value->category_name == 'Inverter'){
                        $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->sub_cat_name.'</p>';
                      }  
                    $result .= '<div class="d-block">
                      '. $value->description .'<br>
                    </div>
                  </td>
                  <td>
                      '.$purchase.' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$sale_qty.' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$stock .' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$repair .' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$warranty .' '.$value->product_unit.'
                  </td>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                  }
                  $result .= '<td class="lo text-center align-middle">                
                    <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                    <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                    }
                  $result .= '</td>
                </tr>';
              }
            }else{
              $result .= '<tr>
                <td colspan="8" class="font-weight-bold text-center" >Product Stock Not Found!</td>
              </tr>';
            }
          $result .= '</tbody>        
        </table>'; 
      }else if ($input['stock_type'] == 'regular') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->select('product_id')->pluck('product_id')->toArray();
        $products = Product_view::where('company_id', $company_id)->whereIn('product_id',$productIds)->where('product_name', 'LIKE', '%'.$product.'%')->orWhere('sub_cat_name', 'LIKE', '%'.$product.'%')->orWhere('category_name', 'LIKE', '%'.$product.'%')->limit(200)->get();       
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody>';
            if (count($products)) {
              foreach ($products as $key => $value) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');

                $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('qty');

                $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'repair_stock')
                              ->orWhere('purchase_type', 'damage_stock');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');

                $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');
                    
                $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                      })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->avg('actual_price');
                $sale_qty = $purchase - $stock;
                $result .= '<tr>
                  <td>
                      <p style="font-size: 14px; font-weight: bold;">';
                        if( $value->category_name == 'Inverter'){
                              $result .= $value->category_name;
                        }elseif($value->sub_cat_name == $value->product_name){

                        }else{
                          $result .= $value->sub_cat_name;
                        }
                        
                      $result .= '</p>';
                      if(strtolower($value->brand_name) != 'any'){
                        $result .= '<p  style="font-size: 14px; font-weight: bold;">
                        Brand: '.$value->brand_name.'
                        </p>';
                      }                      
                      $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                        if($value->name_type == 'Model'){
                          $result .= 'Model: '.$value->product_name;
                        }elseif($value->name_type == 'Size'){
                          $result .= 'Size: '.$value->product_name;
                        }elseif($value->name_type == 'Capacity'){
                          $result .= 'Capacity: '.$value->product_name;
                        }else{
                          $result .= $value->product_name;
                        }                      
                      $result .= '</p>';                    
                      if( $value->category_name == 'Inverter'){
                        $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->sub_cat_name.'</p>';
                      }  
                    $result .= '<div class="d-block">
                      '. $value->description .'<br>
                    </div>
                  </td>
                  <td>
                      '.$purchase.' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$sale_qty.' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$stock .' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$repair .' '.$value->product_unit.'
                  </td>
                  <td>
                      '.$warranty .' '.$value->product_unit.'
                  </td>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                  }
                  $result .= '<td class="lo text-center align-middle">                
                    <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                    <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                    }
                  $result .= '</td>
                </tr>';
              }
            }else{
              $result .= '<tr>
                <td colspan="8" class="font-weight-bold text-center" >Product Stock Not Found!</td>
              </tr>';
            }
          $result .= '</tbody>        
        </table>'; 
      }else{
        $products = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$product.'%')->orWhere('sub_cat_name', 'LIKE', '%'.$product.'%')->orWhere('category_name', 'LIKE', '%'.$product.'%')->limit(200)->get();       
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
          if(count($products)){
            foreach ($products as $key => $value) {
              $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->sum('countdown_qty');

              $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->sum('qty');

              $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'repair_stock')
                            ->orWhere('purchase_type', 'damage_stock');
                  })->sum('countdown_qty');

              $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->sum('countdown_qty');
                  
              $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->avg('actual_price');
              $sale_qty = $purchase - $stock;
              $result .= '<tr>
                <td>
                    <p style="font-size: 14px; font-weight: bold;">';
                      if( $value->category_name == 'Inverter'){
                            $result .= $value->category_name;
                      }elseif($value->sub_cat_name == $value->product_name){

                      }else{
                        $result .= $value->sub_cat_name;
                      }
                      
                    $result .= '</p>';
                    if(strtolower($value->brand_name) != 'any'){
                      $result .= '<p  style="font-size: 14px; font-weight: bold;">
                      Brand: '.$value->brand_name.'
                      </p>';
                    }                      
                    $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                      if($value->name_type == 'Model'){
                        $result .= 'Model: '.$value->product_name;
                      }elseif($value->name_type == 'Size'){
                        $result .= 'Size: '.$value->product_name;
                      }elseif($value->name_type == 'Capacity'){
                        $result .= 'Capacity: '.$value->product_name;
                      }else{
                        $result .= $value->product_name;
                      }                      
                    $result .= '</p>';                    
                    if( $value->category_name == 'Inverter'){
                      $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->sub_cat_name.'</p>';
                    }  
                $result .= '<div class="d-block">
                  '. $value->description .'<br>
                </div>
              </td>
                <td>
                    '.$purchase.' '.$value->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product_unit.'
                </td>
                <td>
                    '.$warranty .' '.$value->product_unit.'
                </td>';
                if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                  $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                }
                $result .= '<td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                  }
                $result .= '</td>
              </tr>';
            }
          }else{
            $result .= '<tr>
              <td colspan="8" class="font-weight-bold text-center" >Product Stock Not Found!</td>
            </tr>';
          }
          $result .= '</tbody>        
        </table>'; 
      }
      return $result;
    }


      // stock prouct search with product serial
    public function stock_product_serial_search(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $serial = $input['serial'];
      if ($input['stock_type'] == 'investment') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->select('product_id')->pluck('product_id')->toArray();
        $products = Product_serial::with('product_detail')->where('company_id', $company_id)->whereIn('product_id',$productIds)->where('product_sl', 'LIKE', '%'.$serial.'%')->groupBy('product_id')->limit(200)->get(); 
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Type</th>
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
          if(count($products)){
            foreach ($products as $key => $value) {
              $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');

              $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('qty');

              $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'repair_stock')
                            ->orWhere('purchase_type', 'damage_stock');
                  })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');
              $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');
                  
              $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->avg('actual_price');
              $sale_qty = $purchase - $stock;
              $result .= '<tr>
                <td>'.$value->product_detail->type_name.'</td>
                <td>
                  <p style="font-size: 14px; font-weight: bold;">';
                    if( $value->product_detail->category_name == 'Inverter'){
                          $result .= $value->product_detail->category_name;
                    }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                    }else{
                      $result .= $value->product_detail->sub_cat_name;
                    }                
                  $result .= '</p>';
                  if(strtolower($value->product_detail->brand_name) != 'any'){
                    $result .= '<p  style="font-size: 14px; font-weight: bold;">
                    Brand: '.$value->product_detail->brand_name.'
                    </p>';
                  }  
                  $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                    if($value->product_detail->name_type == 'Model'){
                      $result .= 'Model: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Size'){
                      $result .= 'Size: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$value->product_detail->product_name;
                    }else{
                      $result .= $value->product_detail->product_name;
                    }
                    
                  $result .= '</p>';
                  
                  if( $value->product_detail->category_name == 'Inverter'){
                    $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                  }  
                  $result .= '<div class="d-block">
                    '. $value->product_detail->description .'<br>
                  </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$warranty .' '.$value->product_detail->product_unit.'
                </td>';
                if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                  $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                }
                $result .= '<td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                  }
                $result .= '</td>

              </tr>';
            }
          }else{
            $result .= '<tr>
              <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
            </tr>';
          }
          $result .= '</tbody>        
        </table>'; 
      }else if ($input['stock_type'] == 'regular') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->select('product_id')->pluck('product_id')->toArray();
        $products = Product_serial::with('product_detail')->where('company_id', $company_id)->whereIn('product_id',$productIds)->where('product_sl', 'LIKE', '%'.$serial.'%')->groupBy('product_id')->get(); 
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Type</th>
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
          if(count($products)){
            foreach ($products as $key => $value) {
              $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');

              $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('qty');

              $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'repair_stock')
                            ->orWhere('purchase_type', 'damage_stock');
                  })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');
              $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');
                  
              $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->avg('actual_price');
              $sale_qty = $purchase - $stock;
              $result .= '<tr>
                <td>'.$value->product_detail->type_name.'</td>
                <td>
                  <p style="font-size: 14px; font-weight: bold;">';
                    if( $value->product_detail->category_name == 'Inverter'){
                          $result .= $value->product_detail->category_name;
                    }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                    }else{
                      $result .= $value->product_detail->sub_cat_name;
                    }                
                  $result .= '</p>';
                  if(strtolower($value->product_detail->brand_name) != 'any'){
                    $result .= '<p  style="font-size: 14px; font-weight: bold;">
                    Brand: '.$value->product_detail->brand_name.'
                    </p>';
                  }  
                  $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                    if($value->product_detail->name_type == 'Model'){
                      $result .= 'Model: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Size'){
                      $result .= 'Size: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$value->product_detail->product_name;
                    }else{
                      $result .= $value->product_detail->product_name;
                    }
                    
                  $result .= '</p>';
                  
                  if( $value->product_detail->category_name == 'Inverter'){
                    $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                  }  
                  $result .= '<div class="d-block">
                    '. $value->product_detail->description .'<br>
                  </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$warranty .' '.$value->product_detail->product_unit.'
                </td>';
                if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                  $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                }
                $result .= '<td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                  }
                $result .= '</td>

              </tr>';
            }
          }else{
            $result .= '<tr>
              <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
            </tr>';
          }
          $result .= '</tbody>        
        </table>'; 
      }else{
        $products = Product_serial::with('product_detail')->where('company_id', $company_id)->where('product_sl', 'LIKE', '%'.$serial.'%')->groupBy('product_id')->limit(200)->get(); 
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Type</th>
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
          if(count($products)){
            foreach ($products as $key => $value) {
              $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->sum('countdown_qty');

              $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->sum('qty');

              $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'repair_stock')
                            ->orWhere('purchase_type', 'damage_stock');
                  })->sum('countdown_qty');
              $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->sum('countdown_qty');
                  
              $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->avg('actual_price');
              $sale_qty = $purchase - $stock;
              $result .= '<tr>
                <td>'.$value->product_detail->type_name.'</td>
                <td>
                  <p style="font-size: 14px; font-weight: bold;">';
                    if( $value->product_detail->category_name == 'Inverter'){
                          $result .= $value->product_detail->category_name;
                    }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                    }else{
                      $result .= $value->product_detail->sub_cat_name;
                    }                
                  $result .= '</p>';
                  if(strtolower($value->product_detail->brand_name) != 'any'){
                    $result .= '<p  style="font-size: 14px; font-weight: bold;">
                    Brand: '.$value->product_detail->brand_name.'
                    </p>';
                  }  
                  $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                    if($value->product_detail->name_type == 'Model'){
                      $result .= 'Model: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Size'){
                      $result .= 'Size: '.$value->product_detail->product_name;
                    }elseif($value->product_detail->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$value->product_detail->product_name;
                    }else{
                      $result .= $value->product_detail->product_name;
                    }
                    
                  $result .= '</p>';
                  
                  if( $value->product_detail->category_name == 'Inverter'){
                    $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                  }  
                  $result .= '<div class="d-block">
                    '. $value->product_detail->description .'<br>
                  </div>
                </td>
                <td>
                    '.$purchase.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$sale_qty.' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$stock .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$repair .' '.$value->product_detail->product_unit.'
                </td>
                <td>
                    '.$warranty .' '.$value->product_detail->product_unit.'
                </td>';
                if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                  $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                }
                $result .= '<td class="lo text-center align-middle">                
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                  <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                  if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                  }
                $result .= '</td>

              </tr>';
            }
          }else{
            $result .= '<tr>
              <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
            </tr>';
          }
          $result .= '</tbody>        
        </table>'; 
      }
      return $result;
    }


      // category wise stock product search function
    public function stock_search_category_wise(Request $input)
    {
      $company_id = Auth::user()->company_id;
      if ($input['stock_type'] == 'investment') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->select('product_id')->pluck('product_id')->toArray();
        if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
          }          
        }else if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id'])) {
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();
          }
        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();
          } 
        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }     
        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
          }  
        }elseif(isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
          }   
        }elseif(isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
          }     
        }elseif(isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
        }elseif(isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
        }elseif(isset($input['sub_cat_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['brand_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->get();
          }  
        }else{
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->paginate(50);
        }
        if (isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $stock_status = 1;
          }else{
            $stock_status = 0;
          }
        }else{
          $stock_status = 0;
        }
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
            if (count($products) > 0) {
              foreach ($products as $key => $value) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');

                $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('qty');

                $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'repair_stock')
                              ->orWhere('purchase_type', 'damage_stock');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');
                $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->sum('countdown_qty');
                
                $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->avg('actual_price');
                $sale_qty = $purchase - $stock;

                if ($stock_status == 1) {
                  if ($stock>0) {
                    $result .= '<tr>
                      <td>
                          <p style="font-size: 14px; font-weight: bold;">';
                            if( $value->product_detail->category_name == 'Inverter'){
                                  $result .= $value->product_detail->category_name;
                            }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                            }else{
                              $result .= $value->product_detail->sub_cat_name;
                            }
                            
                          $result .= '</p>';

                          if(strtolower($value->product_detail->brand_name) != 'any'){
                            $result .= '<p  style="font-size: 14px; font-weight: bold;">
                            Brand: '.$value->product_detail->brand_name.'
                            </p>';
                          }                 
                          
                          $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                            if($value->product_detail->name_type == 'Model'){
                              $result .= 'Model: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Size'){
                              $result .= 'Size: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Capacity'){
                              $result .= 'Capacity: '.$value->product_detail->product_name;
                            }else{
                              $result .= $value->product_detail->product_name;
                            }
                            
                          $result .= '</p>';                  
                        if( $value->product_detail->category_name == 'Inverter'){
                          $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                        }  
                        $result .= '<div class="d-block">
                          '. $value->product_detail->description .'<br>
                        </div>
                      </td>
                      <td>
                          '.$purchase.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$sale_qty.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$stock .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$warranty .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$repair .' '.$value->product_detail->product_unit.'
                      </td>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                      }
                      $result .= '<td class="lo text-center align-middle">                
                        <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                        <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                      }
                    $result .= '</td>

                    </tr>';
                  }
                }else{
                  $result .= '<tr>
                    <td>
                        <p style="font-size: 14px; font-weight: bold;">';
                          if( $value->product_detail->category_name == 'Inverter'){
                                $result .= $value->product_detail->category_name;
                          }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                          }else{
                            $result .= $value->product_detail->sub_cat_name;
                          }
                          
                        $result .= '</p>';

                        if(strtolower($value->product_detail->brand_name) != 'any'){
                          $result .= '<p  style="font-size: 14px; font-weight: bold;">
                          Brand: '.$value->product_detail->brand_name.'
                          </p>';
                        }                 
                        
                        $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                          if($value->product_detail->name_type == 'Model'){
                            $result .= 'Model: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Size'){
                            $result .= 'Size: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Capacity'){
                            $result .= 'Capacity: '.$value->product_detail->product_name;
                          }else{
                            $result .= $value->product_detail->product_name;
                          }
                          
                        $result .= '</p>';                  
                      if( $value->product_detail->category_name == 'Inverter'){
                        $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                      }  
                    $result .= '</td>
                    <td>
                        '.$purchase.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$sale_qty.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$stock .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$repair .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$warranty .' '.$value->product_detail->product_unit.'
                    </td>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                    }
                    $result .= '<td class="lo text-center align-middle">                
                      <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                      <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                    }
                  $result .= '</td>

                  </tr>';
                }
              }
            }else{
              $result .= '<tr>
                <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
              </tr>';
            }
          $result .= '</tbody>        
        </table>'; 
      }else if ($input['stock_type'] == 'regular') {
        $productIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->select('product_id')->pluck('product_id')->toArray();
        if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
          }          
        }else if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id'])) {
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();
          }
        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();
          } 
        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }     
        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['type_id']) && isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
          }  
        }elseif(isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
          }   
        }elseif(isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
          }     
        }elseif(isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
        }elseif(isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
        }elseif(isset($input['sub_cat_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['brand_id'])){
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->get();
          }  
        }else{
          $products = Product_stock_view::with('product_detail')->whereIn('product_id',$productIds)->where('company_id', $company_id)->paginate(50);
        }
        if (isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $stock_status = 1;
          }else{
            $stock_status = 0;
          }
        }else{
          $stock_status = 0;
        }
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
            if (count($products) > 0) {
              foreach ($products as $key => $value) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');

                $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('qty');

                $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'repair_stock')
                              ->orWhere('purchase_type', 'damage_stock');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');
                $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->sum('countdown_qty');
                
                $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->avg('actual_price');
                $sale_qty = $purchase - $stock;

                if ($stock_status == 1) {
                  if ($stock>0) {
                    $result .= '<tr>
                      <td>
                          <p style="font-size: 14px; font-weight: bold;">';
                            if( $value->product_detail->category_name == 'Inverter'){
                                  $result .= $value->product_detail->category_name;
                            }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                            }else{
                              $result .= $value->product_detail->sub_cat_name;
                            }
                            
                          $result .= '</p>';

                          if(strtolower($value->product_detail->brand_name) != 'any'){
                            $result .= '<p  style="font-size: 14px; font-weight: bold;">
                            Brand: '.$value->product_detail->brand_name.'
                            </p>';
                          }                 
                          
                          $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                            if($value->product_detail->name_type == 'Model'){
                              $result .= 'Model: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Size'){
                              $result .= 'Size: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Capacity'){
                              $result .= 'Capacity: '.$value->product_detail->product_name;
                            }else{
                              $result .= $value->product_detail->product_name;
                            }
                            
                          $result .= '</p>';                  
                        if( $value->product_detail->category_name == 'Inverter'){
                          $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                        }  
                        $result .= '<div class="d-block">
                          '. $value->product_detail->description .'<br>
                        </div>
                      </td>
                      <td>
                          '.$purchase.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$sale_qty.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$stock .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$warranty .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$repair .' '.$value->product_detail->product_unit.'
                      </td>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                      }
                      $result .= '<td class="lo text-center align-middle">                
                        <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                        <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                      }
                    $result .= '</td>

                    </tr>';
                  }
                }else{
                  $result .= '<tr>
                    <td>
                        <p style="font-size: 14px; font-weight: bold;">';
                          if( $value->product_detail->category_name == 'Inverter'){
                                $result .= $value->product_detail->category_name;
                          }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                          }else{
                            $result .= $value->product_detail->sub_cat_name;
                          }
                          
                        $result .= '</p>';

                        if(strtolower($value->product_detail->brand_name) != 'any'){
                          $result .= '<p  style="font-size: 14px; font-weight: bold;">
                          Brand: '.$value->product_detail->brand_name.'
                          </p>';
                        }                 
                        
                        $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                          if($value->product_detail->name_type == 'Model'){
                            $result .= 'Model: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Size'){
                            $result .= 'Size: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Capacity'){
                            $result .= 'Capacity: '.$value->product_detail->product_name;
                          }else{
                            $result .= $value->product_detail->product_name;
                          }
                          
                        $result .= '</p>';                  
                      if( $value->product_detail->category_name == 'Inverter'){
                        $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                      }  
                    $result .= '</td>
                    <td>
                        '.$purchase.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$sale_qty.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$stock .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$repair .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$warranty .' '.$value->product_detail->product_unit.'
                    </td>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                    }
                    $result .= '<td class="lo text-center align-middle">                
                      <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                      <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                    }
                  $result .= '</td>

                  </tr>';
                }
              }
            }else{
              $result .= '<tr>
                <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
              </tr>';
            }
          $result .= '</tbody>        
        </table>'; 
      }else{
        if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
          }          
        }else if (isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id'])) {
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();
          }
        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }  
        }elseif(isset($input['type_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();
          } 
        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['category_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();
          }     
        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();
          }   
        }elseif(isset($input['type_id']) && isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['sub_cat_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['category_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->get();

        }elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) ){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sub_cat_id', $input['sub_cat_id'])->get();

        }elseif(isset($input['type_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
          }  
        }elseif(isset($input['category_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
          }   
        }elseif(isset($input['sub_cat_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
          }     
        }elseif(isset($input['brand_id']) && isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
          }  
        }elseif(isset($input['type_id'])){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('type_id', $input['type_id'])->get();
        }elseif(isset($input['category_id'])){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('category_id', $input['category_id'])->get();
        }elseif(isset($input['sub_cat_id'])){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('sub_cat_id', $input['sub_cat_id'])->get();
        }elseif(isset($input['brand_id'])){
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('brand_id', $input['brand_id'])->get();
        }elseif(isset($input['stock_status'])){
          if ($input['stock_status'] == 'remaining') {
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('qty','>',0)->get();
          }else if($input['stock_status'] == 'sold'){
            $products =  Product_stock_view::with('product_detail')->where('company_id', $company_id)->where('sale_qty','>',0)->get();
          }else{
            $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->get();
          }  
        }else{
          $products = Product_stock_view::with('product_detail')->where('company_id', $company_id)->paginate(50);
        }
        if (isset($input['stock_status'])) {
          if ($input['stock_status'] == 'remaining') {
            $stock_status = 1;
          }else{
            $stock_status = 0;
          }
        }else{
          $stock_status = 0;
        }
        $result = '<table class="table table-hover table-striped table-bordered ">
          <thead class="text-center bg-primary">
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Sale Qty</th>
            <th class="align-middle" >Remaining Qty</th>
            <th class="align-middle" >Repair/Damage Qty</th>
            <th class="align-middle" >Warranty Qty</th>';
            if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
              $result .= '<th class="align-middle" >Purchase Price</th>';
            }
            $result .= '<th class="align-middle" >Action</th>
          </thead>
          <tbody class="result_show">';
            if (count($products) > 0) {
              foreach ($products as $key => $value) {
                $stock = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->sum('countdown_qty');

                $purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'opening_stock')
                              ->orWhere('purchase_type', 'local')
                              ->orWhere('purchase_type', 'foreign');
                    })->sum('qty');

                $repair = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                        $query->where('purchase_type', 'repair_stock')
                              ->orWhere('purchase_type', 'damage_stock');
                    })->sum('countdown_qty');
                $warranty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where('purchase_type', 'warranty_stock')->sum('countdown_qty');
                
                $avg_price = Purchase_details_view::where('company_id', $company_id)->where('product_id', $value->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                        ->orWhere('purchase_type', 'local')
                        ->orWhere('purchase_type', 'foreign');
                    })->avg('actual_price');
                $sale_qty = $purchase - $stock;

                if ($stock_status == 1) {
                  if ($stock>0) {
                    $result .= '<tr>
                      <td>
                          <p style="font-size: 14px; font-weight: bold;">';
                            if( $value->product_detail->category_name == 'Inverter'){
                                  $result .= $value->product_detail->category_name;
                            }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                            }else{
                              $result .= $value->product_detail->sub_cat_name;
                            }
                            
                          $result .= '</p>';

                          if(strtolower($value->product_detail->brand_name) != 'any'){
                            $result .= '<p  style="font-size: 14px; font-weight: bold;">
                            Brand: '.$value->product_detail->brand_name.'
                            </p>';
                          }                 
                          
                          $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                            if($value->product_detail->name_type == 'Model'){
                              $result .= 'Model: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Size'){
                              $result .= 'Size: '.$value->product_detail->product_name;
                            }elseif($value->product_detail->name_type == 'Capacity'){
                              $result .= 'Capacity: '.$value->product_detail->product_name;
                            }else{
                              $result .= $value->product_detail->product_name;
                            }
                            
                          $result .= '</p>';                  
                        if( $value->product_detail->category_name == 'Inverter'){
                          $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                        }  
                        $result .= '<div class="d-block">
                          '. $value->product_detail->description .'<br>
                        </div>
                      </td>
                      <td>
                          '.$purchase.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$sale_qty.' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$stock .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$warranty .' '.$value->product_detail->product_unit.'
                      </td>
                      <td>
                          '.$repair .' '.$value->product_detail->product_unit.'
                      </td>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                      }
                      $result .= '<td class="lo text-center align-middle">                
                        <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                        <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                      if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                      }
                      $result .= '</td>
                    </tr>';
                  }
                }else{
                  $result .= '<tr>
                    <td>
                        <p style="font-size: 14px; font-weight: bold;">';
                          if( $value->product_detail->category_name == 'Inverter'){
                                $result .= $value->product_detail->category_name;
                          }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){

                          }else{
                            $result .= $value->product_detail->sub_cat_name;
                          }                          
                        $result .= '</p>';
                        if(strtolower($value->product_detail->brand_name) != 'any'){
                          $result .= '<p  style="font-size: 14px; font-weight: bold;">
                          Brand: '.$value->product_detail->brand_name.'
                          </p>';
                        }  
                        $result .= '<p style="font-size: 14px; font-weight: bold; ">';
                          if($value->product_detail->name_type == 'Model'){
                            $result .= 'Model: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Size'){
                            $result .= 'Size: '.$value->product_detail->product_name;
                          }elseif($value->product_detail->name_type == 'Capacity'){
                            $result .= 'Capacity: '.$value->product_detail->product_name;
                          }else{
                            $result .= $value->product_detail->product_name;
                          }                          
                        $result .= '</p>';                  
                      if( $value->product_detail->category_name == 'Inverter'){
                        $result .= '<p style="font-size: 14px; font-weight: bold;">Capacity: '.$value->product_detail->sub_cat_name.'</p>';
                      }  
                    $result .= '</td>
                    <td>
                        '.$purchase.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$sale_qty.' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$stock .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$repair .' '.$value->product_detail->product_unit.'
                    </td>
                    <td>
                        '.$warranty .' '.$value->product_detail->product_unit.'
                    </td>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<td>'.number_format($avg_price,2).'BDT</td>';
                    }
                    $result .= '<td class="lo text-center align-middle">                
                      <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" id="'.$value->product_id.'" onclick="locationf(id)" ></i>
                      <i class="btn btn-sm btn-primary mt-1 " style="padding: 2px;" id="'.$value->product_id.'" onclick="serialf(id)" >Serial</i>';
                    if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'){
                      $result .= '<i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef(id)" id="'.$value->product_id.'" >Price</i>';
                    }
                    $result .= '</td>
                  </tr>';
                }
              }
            }else{
              $result .= '<tr>
                <td colspan="9" class="font-weight-bold text-center" >Product Stock Not Found!</td>
              </tr>';
            }
          $result .= '</tbody>        
        </table>'; 
      }
      return $result;
    }


      // stock product price function
    public function stock_product_price(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $result = '';
      if ($request->stock_type == 'investment') {
        $products = Purchase_detail::with('product','master','supplier','factory')->where('company_id', $company_id)->where('product_id', $request->product_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->latest()->get();
        if (count($products)) {
          foreach ($products as $key => $data) {
            $product_serials = Product_serial::where('company_id', $company_id)->where('product_id', $data->product_id)->where('lot_no', $data->lot_no)->get();
            $length = count($product_serials)-1;
            $result .= '<tr>';
              if ($key == 0) {
                $result .= '<td rowspan="'.count($products).'" > 
                  <p style="font-weight: normal; margin:0">';
                    if( $data->product->category_name == 'Inverter'){
                      $result .=  $data->product->category_name;
                    }elseif($data->product->product_name == $data->product->sub_cat_name){
                      $result .= $data->product->product_name;
                    }else{
                      $result .= $data->product->sub_cat_name;
                    }
                  $result .= '</p>
                  <p style="font-weight: normal; margin:0">';
                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$data->product->product_name;
                    }else{
                      $result .= $data->product->product_name;
                    }                
                  $result .= '</p> '.$data->product->description.'              
                </td>';
              }
              $result .= '<td>
                Lot No:'.$data->lot_no.'<br>
                Date: '.date('d F,Y', strtotime($data->master->supplier_invoice_date)).' <br>'; 
                if ($data->supplier) {
                  $result .= 'Supplier: '.$data->supplier->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else if($data->factory){
                  $result .= 'Factory: '.$data->factory->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else{
                  $result .= 'Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }
                $result .= '
              </td>
              <td>'.number_format($data->purchase_price,2).'BDT</td>
              <td>'.number_format($data->other_cost,2).'BDT</td>
              <td>'.number_format($data->actual_price,2).'BDT</td>
              <td>'; 
                foreach ($product_serials as $key => $serial) {
                  $result .= '"<span  class="'; if ($serial->qty>0) {
                    $result .= 'text-primary';
                  }
                  $result .= '">'.$serial->product_sl.'</span>"';
                  
                  if($length != $key) {
                    $result .= '; ';
                  }
                }
              $result .= '</td>
            </tr>'; 
          }
        }else{
          $result .= '<tr><td class="text-center font-weight-bold" colspan="6" >Product Purchase Not Found!</td></tr>';
        }
      }else if($request->stock_type == 'regular'){
        $products = Purchase_detail::with('product','master','supplier','factory')->where('company_id', $company_id)->where('product_id', $request->product_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->latest()->get();
        if (count($products)) {  
          foreach ($products as $key => $data) {
            $product_serials = Product_serial::where('company_id', $company_id)->where('product_id', $data->product_id)->where('lot_no', $data->lot_no)->get();
            $length = count($product_serials)-1;
            $result .= '<tr>';
              if ($key == 0) {
                $result .= '<td rowspan="'.count($products).'" > 
                  <p style="font-weight: normal; margin:0">';
                    if( $data->product->category_name == 'Inverter'){
                      $result .=  $data->product->category_name;
                    }elseif($data->product->product_name == $data->product->sub_cat_name){
                      $result .= $data->product->product_name;
                    }else{
                      $result .= $data->product->sub_cat_name;
                    }
                  $result .= '</p>
                  <p style="font-weight: normal; margin:0">';
                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$data->product->product_name;
                    }else{
                      $result .= $data->product->product_name;
                    }                
                  $result .= '</p> '.$data->product->description.'              
                </td>';
              }
              $result .= '<td>
                Lot No:'.$data->lot_no.'<br>
                Date: '.date('d F,Y', strtotime($data->master->supplier_invoice_date)).' <br>'; 
                if ($data->supplier) {
                  $result .= 'Supplier: '.$data->supplier->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else if($data->factory){
                  $result .= 'Factory: '.$data->factory->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else{
                  $result .= 'Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }
                $result .= '
              </td>
              <td>'.number_format($data->purchase_price,2).'BDT</td>
              <td>'.number_format($data->other_cost,2).'BDT</td>
              <td>'.number_format($data->actual_price,2).'BDT</td>
              <td>'; 
                foreach ($product_serials as $key => $serial) {
                  $result .= '"<span  class="'; if ($serial->qty>0) {
                    $result .= 'text-primary';
                  }
                  $result .= '">'.$serial->product_sl.'</span>"';
                  
                  if($length != $key) {
                    $result .= '; ';
                  }
                }
              $result .= '</td>
            </tr>'; 
          }
        }else{
          $result .= '<tr><td class="text-center font-weight-bold" colspan="6" >Product Purchase Not Found!</td></tr>';
        }
      }else{
        $products = Purchase_detail::with('product','master','supplier','factory')->where('company_id', $company_id)->where('product_id', $request->product_id)->latest()->get();
        if (count($products)) {  
          foreach ($products as $key => $data) {
            $product_serials = Product_serial::where('company_id', $company_id)->where('product_id', $data->product_id)->where('lot_no', $data->lot_no)->get();
            $length = count($product_serials)-1;
            $result .= '<tr>';
              if ($key == 0) {
                $result .= '<td rowspan="'.count($products).'" > 
                  <p style="font-weight: normal; margin:0">';
                    if( $data->product->category_name == 'Inverter'){
                      $result .=  $data->product->category_name;
                    }elseif($data->product->product_name == $data->product->sub_cat_name){
                      $result .= $data->product->product_name;
                    }else{
                      $result .= $data->product->sub_cat_name;
                    }
                  $result .= '</p>
                  <p style="font-weight: normal; margin:0">';
                    if($data->product->name_type == 'Model'){
                      $result .= 'Model: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Size'){
                      $result .= 'Size: '.$data->product->product_name;
                    }elseif($data->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '.$data->product->product_name;
                    }else{
                      $result .= $data->product->product_name;
                    }                
                  $result .= '</p> '.$data->product->description.'              
                </td>';
              }
              $result .= '<td>
                Lot No:'.$data->lot_no.'<br>
                Date: '.date('d F,Y', strtotime($data->master->supplier_invoice_date)).' <br>'; 
                if ($data->supplier) {
                  $result .= 'Supplier: '.$data->supplier->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else if($data->factory){
                  $result .= 'Factory: '.$data->factory->company_name;
                  $result .= '<br>Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }else{
                  $result .= 'Purchase: <span class="text-capitalize" >'.str_replace("_", ' ', $data->master->purchase_type).'</span>';
                }
                $result .= '
              </td>
              <td>'.number_format($data->purchase_price,2).'BDT</td>
              <td>'.number_format($data->other_cost,2).'BDT</td>
              <td>'.number_format($data->actual_price,2).'BDT</td>
              <td>'; 
                foreach ($product_serials as $key => $serial) {
                  $result .= '"<span  class="'; if ($serial->qty>0) {
                    $result .= 'text-primary';
                  }
                  $result .= '">'.$serial->product_sl.'</span>"';
                  
                  if($length != $key) {
                    $result .= '; ';
                  }
                }
              $result .= '</td>
            </tr>'; 
          }
        }else{
          $result .= '<tr><td class="text-center font-weight-bold" colspan="6" >Product Purchase Not Found!</td></tr>';
        }
      }
      return $result;
    }

    // category select by product type wise and brand select by product type and category wise
    public function categoryBrandSelect($type_id,$category_id)
    {
      $company_id = Auth::user()->company_id;
      $categories = Sub_category::where('company_id', $company_id)->where('category_id', $category_id)->orderBy('sub_cat_name')->where('status',1)->get();
      $brands = Product_view::where('type_id',$type_id)->where('category_id',$category_id)->groupBy('brand_id')->orderBy('brand_name')->get(['brand_id','brand_name','company_id']);
      $category = '';
      $brand = '';
      if (count($categories)) {
        $category .= '<option value=""> Select Sub Category</option>';
        foreach ($categories as $key => $data) {
          $category .= '<option value="'. $data->sub_cat_id .'" class="text-capitalize"> '. ucwords(strtolower($data->sub_cat_name)) .' </option>';
        }
      }else{
        $category .= '<option value="">Sub Category Not Found!</option>';
      }
      if (count($brands)) {
        $brand .= '<option value=""> Select Brand </option>';
        foreach ($brands as $key => $data) {
          $brand .= '<option value="'. $data->brand_id .'"> '. $data->brand_name .' </option>';
        }
      }else{
        $brand .= '<option value="">Brand Not Found!</option>';
      }
      $data = array(
        'subCategories' => $category,
        'brands' => $brand,
      );
      return json_encode($data);
    }





}

