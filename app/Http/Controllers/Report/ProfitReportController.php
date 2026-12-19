<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Bill_product_serial;
use App\Model\Old_bill;
use App\Model\Client;
use App\Model\Brand;
use App\Model\Product;
use App\Model\Product_type;
use App\Model\Product_sale_view;
use App\Model\Purchase_details_view;
use App\Model\Product_sale_return_view;
use App\Model\Money_receipt_view;
use DB;
use Toastr;
use Auth;

class ProfitReportController extends Controller
{
	
		// sales report function
	public function profit_calculation()
	{
		$company_id = Auth::user()->company_id;
      	$data = [];
      	$data['company_id'] = $company_id;	
	      
	    $data['brand'] = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
	    return view('report.profit_report',$data);
	}


		// sales report search function
	public function sales_report_search(Request $request)
	{
		$company_id = Auth::user()->company_id;
		$data = $request->all();
		$from_date = date_format(date_create($request->from_date),"Y-m-d");
      	$to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");

      	echo '<table class="table table-hover table-bordered " id="resultTable">
	        <thead  class="bg-primary text-center" >
	          <tr class="align-middle" >                   
	            <th class="align-middle" style="width: 15px;" >SL#</th>
	            <th class="align-middle" >Product Details</th>
	            <th class="align-middle" >Purchase Qty</th>
	            <th class="align-middle" >Remaing Qty</th>
	            <th class="align-middle" >Sell Qty</th>                        
	            <th class="align-middle" >Warranty Qty</th>                        
	            <th class="align-middle" >Purchase Amount</th>                    
	            <th class="align-middle" >Sell Amount</th>                    
	            <th class="align-middle" >Profit Amount</th>                    
	          </tr>
	        </thead>
	        <tbody>';
      	if ($data['search_type'] == 'factory' && isset($data['date']) && isset($data['factory_id'])) {
      		
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
			
			foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');

              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'factory' && isset($data['factory_id'])){
      		
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
			
			foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('total_price');
              
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>
	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		

      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');
              	

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id'])){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($sell_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($sell_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty -$sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		

      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id'])){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');
              
              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['category_id']) && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($sell_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['category_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($sell_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['type_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty -$sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['category_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['sub_cat_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}elseif($data['search_type'] == 'product' && isset($data['brand_id']) ){
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}else{
      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                        ->orWhere('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->groupBy('product_id')->get();
      		// print_r($sales);
      		foreach ($sales as $key => $data) {
				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local');
                })->sum('line_total');
              $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

              $total_purchase = $local_purchase + $foreign_purchase;

              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
              $total_profit = $total_sale - $purchase_amount;


              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

              $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'warranty_purpose_replacement')
                        ->orWhere('bill_type', 'warranty_purpose_bill');
                })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

				echo '<tr>                      
	              <td class="text-center" >'. ++$key .'</td>
	              <td>
	              	<p style=" font-weight: bold;" >
	                  '.$data->product->sub_category->category->product_type->type_name.'
	                </p>
					<p class="font-weight-bold">';
					
	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
	                    echo  $data->product->sub_category->category->category_name;                          
	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
	                    }else{
	                        echo  $data->product->sub_category->sub_cat_name;
	                    }
                    echo '</p>';  
                    if(strtolower($data->product->brand->brand_name) != 'any'){
	                  echo '<p  style=" font-weight: bold;">
	                    Brand: '.$data->product->brand->brand_name.'
	                  </p>';
	                }

	                echo '<p style="font-weight: bold;">';
	                    if( $data->product->name_type == 'Model'){
	                          echo 'Model: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Size'){
	                      echo 'Size: '. $data->product->product_name;
	                    }elseif( $data->product->name_type == 'Capacity'){
	                      echo 'Capacity: '. $data->product->product_name;
	                    }else{
	                      echo  $data->product->product_name;
	                    }
	                echo '</p>
	                <div  style=" font-weight: bold;">
	                  '. $data->product->description .'
	                </div>

	              </td>
	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
	              <td>'. number_format($remaining_qty) .'</td>
	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
	              <td>'. number_format($warranty_qty) .'</td>
	              <td>'. number_format($total_purchase,2) .'</td>
	              <td>'. number_format($total_sale,2) .'</td>
	              <td>'. number_format($total_profit,2) .'</td>
	              

	            </tr>';
			}
      	}

      	echo '</tbody>
      	</table>';

      	//print_r($data);
	}


		// sales report print function
	public function month_wise($from_date, $to_date)
	{
		$company_id = Auth::user()->company_id;
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['company_id'] = $company_id;
		$data['bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		// $data['repair_bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'repair_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		
		return view('report.profit_month_wise_print', $data);
	}



		// sales report print function
	public function brand_wise($from_date, $to_date, $brand_id)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['brand'] = Brand::where('brand_id',$brand_id)->where('company_id', $company_id)->first();
        $data['company_id'] = $company_id;
		$data['bill'] = Product_sale_view::where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->where('brand_id',$brand_id)->orderBy('created_at', 'asc')->get();
		// $data['repair_bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'repair_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		
		return view('report.profit_brand_wise_print', $data);
	}

			// sales report print function
	public function other_wise($from_date, $to_date)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['company_id'] = $company_id;
		$data['bill'] = Product_sale_view::where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->orWhere('brand_id', '!=', '159')
                        ->orWhere('brand_id', '!=', '100')
                        ->orWhere('brand_id', '!=', '101');
                })->orderBy('created_at', 'asc')->get();
		// $data['repair_bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'repair_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		
		return view('report.profit_other_wise_print', $data);
	}
	
	
	
	
	

				// sales report print function
	public function profit_billwise($from_date, $to_date)
	{
	    $data = [];
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");	
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        
        $data['company_id'] = $company_id;
		$data['bill'] = Bill_master::with('factory')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->where(function ($query) {
                    $query->where('bill_type', 'repair_bill')
                        ->orWhere('bill_type', 'new_bill');
                })->orderBy('created_at', 'asc')->get();
		// $data['repair_bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'repair_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		
		return view('report.profit_bill_wise_print', $data);
	}






				// sales report print function
	public function repair_wise($from_date, $to_date)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['company_id'] = $company_id;
		$data['bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where('bill_type', 'repair_bill')->groupBy('date')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();
		
		return view('report.profit_repair_wise_print', $data);
	}
	
	
	
	
	
	
    
    
    
    
// 	public function profit_percentage($from_date, $to_date)
// 	{
// 		$company_id = Auth::user()->company_id;		
// 		$from_date = date_format(date_create($from_date),"Y-m-d");
//         $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
//         $data = [];
//         $data['company_id'] = $company_id;
// 		$data['category'] = Product::where('company_id',$company_id)->where('id', '>',500)->get();
// 		return view('report.profit_product_wise_print', $data);
// 	}
	
	
	public function profit_percentage($from_date, $to_date)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['company_id'] = $company_id;
		$data['category'] = Product::where('company_id',$company_id)->where('id', '>',50)->get();
		return view('report.profit_product_wise_print', $data);
	}
	
	
	
		// sales report print function
	public function profit_sub_cat_wise($from_date, $to_date)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data = [];
        $data['company_id'] = $company_id;
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
		$data['category'] = Product_sale_view::where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('sub_cat_id')->where('category_id','!=','100')->orderBy('sub_cat_id')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();		
		$data['category_inverter'] = Product_sale_view::where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('sub_cat_id')->where('category_id','=','100')->orderBy('sub_cat_id')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();		
		// $data['category'] = Product_sale_view::where('company_id',$company_id)->where('bill_type', 'new_bill')->groupBy('sub_cat_id')->where('lot_no','Lot-2020081721')->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'asc')->get();		
		return view('report.profit_subcat_wise_print', $data);
	}
	
	

	public function profit_percentage_jsonall(Request $request)
	{
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d"); 
		$category = Product::where('company_id',$company_id)->where('id', '>',50)->get();
        $net_total_profit = 0;

			foreach($category as $ky=>$data){
            
                $check = Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->where('product_id',$data->product_id)->whereBetween('created_at', [$from_date, $to_date])->first();              

              if($check){
               
                  $total_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('qty');

                  $return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $check->date)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('qty');

                  $total_purchase = Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('total_actual_price');
                  
                  $return_purchase = Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $check->date)->where('bill_type', 'new_bill')->where('product_id',$check->product_id)->sum('actual_price');

                  $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('total_sell_price');

                  $return_sale = Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $check->date)->where('bill_type', 'new_bill')->where('product_id',$check->product_id)->sum('sell_price');



                  $total_qty = $total_qty - $return_qty;
                  $total_sale = $total_sale - $return_sale;
                  $total_purchase = $total_purchase - $return_purchase; 


                if($total_qty >0){
                  
                    $average_purchase_price = ($total_purchase / $total_qty);
                    $average_sale_price = ($total_sale / $total_qty);
                    $profit = $average_purchase_price - $average_sale_price;
                    $total_profit = $profit * $total_qty;
                    $net_total_profit += $total_profit;
                  

                  echo '<tr>
                      <td class="text-center px-0">'. ++$ky .'</td>
                      <td class="text-right px-0" >
                        <p style=" font-weight: bold;">';
                          if( $check->product->sub_category->category->category_name == 'Inverter'){
                                echo $check->product->sub_category->category->category_name.'<br>';  
                          }elseif($check->product->sub_category->sub_cat_name == $check->product->product_name){

                          }else{
                            echo $check->product->sub_category->sub_cat_name .' <br>';
                          }
                        echo '</p>';                  

                        echo '<p style="font-weight: bold;">';
                          if($check->product->name_type == 'Model'){
                            echo 'Model: '. $check->product->product_name ;
                          }elseif($check->product->name_type == 'Size'){
                            echo 'Size: '. $check->product->product_name ;
                          }elseif($check->product->name_type == 'Capacity'){
                            echo 'Capacity: '.$check->product->product_name;
                          }else{
                            echo $check->product->product_name ;
                          }
                        echo '</p>';

                        if( $check->product->sub_category->category->category_name == 'Inverter'){
                          echo '<p style="font-weight: bold;" >Capacity: '. $check->product->sub_category->sub_cat_name .' </p>';
                        }
                        

                        if(strtolower($check->product->brand->brand_name) != 'any'){
                          echo '<p  style=" font-weight: bold;">
                           Brand:'. $check->product->brand->brand_name .'
                          </p>';
                        }
                      echo '</td>
                      <td class="text-right px-0" >'. number_format($total_qty,2) .'</td>
                      <td  class="text-right px-0" >'. number_format($average_purchase_price,2) .'</td>
                      <td  class="text-right px-0" >'. number_format($average_sale_price,2) .'</td>
                      <td  class="text-right px-0" >'. number_format($profit,2) .'</td>                               
                  </tr>';
                }

              }
		    }

            echo '<tr class="font-weight-bold" >
              <td colspan="4" class="px-0" >Net Total Profit</td>
              <td class="text-right px-0" >'. number_format($net_total_profit,2) .' </td>
              
            </tr> ';

	}
	
	
	
	
			// bill received amount
	public function receivedBillprofit_billwise($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");        
        $data['company_id'] = $company_id;
		$data['bill'] = Bill_master::where('company_id',$company_id)->whereBetween('bill_date', [$from_date, $to_date])->where(function ($query) {
                    $query->where('bill_type', 'repair_bill')
                        ->orWhere('bill_type', 'software_setup_purpose')
                        ->orWhere('bill_type', 'new_bill');
                })->where('paid_amount','>',0)->orderBy('created_at', 'asc')->groupBy('bill_date')->get();
				
		return view('report.profit_received_bill_wise_print', $data);
	}



		// bill received amount
	public function billPrint($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");        
        $data['company_id'] = $company_id;
		$data['bill'] = Bill_master::with(['factory' => function ($q){
                        $q->orderBy('company_name');
                    }])->where('company_id',$company_id)->whereBetween('bill_date', [$from_date, $to_date])->where(function ($query) {
                    $query->where('bill_type', 'repair_bill')
                        ->orWhere('bill_type', 'software_setup_purpose')
                        ->orWhere('bill_type', 'new_bill');
                })->orderBy('created_at', 'asc')->groupBy('customer_id')->get();
				
		return view('report.profit_bill_factory_date_print', $data);
	}
	
	
			// bill wise profit commission calculation funtion
	public function profit_commission_bill($from_date, $to_date)
	{
        $data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'new_bill')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
		
		return view('report.profit_commission_bill_print', $data);
	}
	
	
				// bill wise profit commission calculation funtion
	public function profit_crepair_ommission_bill($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'repair_bill')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
		
		return view('report.profit_repair_commission_bill_print', $data);
	}
	
	
	
	
	

			// bill wise profit commission calculation funtion
	public function half_payment_new__commission($from_date, $to_date)
	{
        $data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
	
		return view('report.profit_new_half_commission_bill_print', $data);
	}

	
	
				// bill wise profit commission calculation funtion
	public function half_payment_repair_commission($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'repair_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
		
		return view('report.profit_repair_half_commission_bill_print', $data);
	}
	
	
	
	
	public function old_bill_print($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Old_bill::where('company_id',$company_id)->where('paid_amount','>',0)->orderBy('date', 'asc')->get();				
		return view('report.profit_old_bill_print', $data);
	}
	
	
	
	
						// bill wise profit commission calculation funtion
	public function software_setup_commisionfull($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'software_setup_purpose')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
		return view('report.profit_full_software_setup_commission_print', $data);
	}



				// bill wise profit commission calculation funtion
	public function software_setup_commision_half($from_date, $to_date)
	{
		$data = [];
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$company_id = Auth::user()->company_id;		
		$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        $data['company_id'] = $company_id;
		$data['bill'] = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$from_date, $to_date])->where('bill_type', 'software_setup_purpose')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();				
		return view('report.profit_half_software_setup_commission_print', $data);
	}




	// full bill received commission report funtion
	public function fullBillCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'new_bill_full_received';
		$data['sale_type'] = $sale_type;
		if($sale_type == 'investment'){
			$billIds = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount',0)->whereNotNull('authorized_by')->select('bill_no')->pluck('bill_no')->toArray();
			$ActualBill = Product_sale_view::where('company_id', $company_id)->whereIn('bill_no',$billIds)->where('due_amount',0)->where('bill_type','new_bill')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount',0)->whereIn('bill_no',$ActualBill)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}else if($sale_type == 'regular'){
			$billIds = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount',0)->whereNotNull('authorized_by')->select('bill_no')->pluck('bill_no')->toArray();
			$ActualBill = Product_sale_view::where('company_id', $company_id)->whereIn('bill_no',$billIds)->where('due_amount',0)->where('bill_type','new_bill')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount',0)->whereIn('bill_no',$ActualBill)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}else{
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}
		return view('report.comission_report', $data);
	}



	// full repair bill received commission report funtion
	public function fullBillRepairCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'repair_bill_full_received';
		$data['sale_type'] = $sale_type;
		$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'repair_bill')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		return view('report.repair_comission_report', $data);
	}


	// full software setup bill received commission report funtion
	public function fullBillSoftwareCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'software_bill_full_received';
		$data['sale_type'] = $sale_type;
		$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'software_setup_purpose')->where('due_amount',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		return view('report.comission_report', $data);
	}


		// half bill received commission report funtion
	public function halfBillCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'new_bill_half_received';
		$data['sale_type'] = $sale_type;
		if($sale_type == 'investment'){
			$billIds = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->select('bill_no')->pluck('bill_no')->toArray();
			$ActualBill = Product_sale_view::where('company_id', $company_id)->whereIn('bill_no',$billIds)->where('due_amount','>',0)->where('bill_type','new_bill')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereIn('bill_no',$ActualBill)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}else if($sale_type == 'regular'){
			$billIds = Money_receipt_view::where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->select('bill_no')->pluck('bill_no')->toArray();
			$ActualBill = Product_sale_view::where('company_id', $company_id)->whereIn('bill_no',$billIds)->where('due_amount','>',0)->where('bill_type','new_bill')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereIn('bill_no',$ActualBill)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}else{
			$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'new_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		}
		return view('report.comission_report', $data);
	}


		// half bill received commission report funtion
	public function halfBillRepairCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'repair_bill_falf_received';
		$data['sale_type'] = $sale_type;
		$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'repair_bill')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		return view('report.repair_comission_report', $data);
	}

	// half bill software setup received commission report funtion
	public function halfBillSoftwareCommission($sale_type, $from_date, $to_date)	
	{
		$company_id = Auth::user()->company_id;
		$data['from_date'] = date_format(date_create($from_date),"Y-m-d");
		$data['to_date'] = date_format(date_create($to_date),"Y-m-d");
		$data['company_id'] = $company_id;				
		$data['type'] = 'software_bill_half_received';
		$data['sale_type'] = $sale_type;
		$data['bill'] = Money_receipt_view::with('factory')->where('company_id',$company_id)->whereBetween('receipt_date', [$data['from_date'], $data['to_date']])->where('bill_type', 'software_setup_purpose')->where('due_amount','>',0)->whereNotNull('authorized_by')->groupBy('bill_no')->orderBy('bill_no', 'asc')->get();
		return view('report.comission_report', $data);
	}






}

