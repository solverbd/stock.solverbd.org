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
use App\Model\Product_type;
use App\Model\Product_sale_view;
use App\Model\Purchase_details_view;
use App\Model\Product_sale_return_view;

use Toastr;
use Auth;
class SalesReportController extends Controller
{
	
		// sales report function
	public function sales_report()
	{
	    $company_id = Auth::user()->company_id;
      	$data = [];
      	$data['company_id'] = $company_id;
      	$from_date = date('Y-m-').'01';
      	$to_date = date('Y-m-d');
      	$from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
		$data['sales'] = Product_sale_view::with('product_view','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
        $data['brand'] = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
        $data['from_date'] = $from_date;
      	$data['to_date'] = $to_date;
	    return view('report.sales_report',$data);
	}

    


		// sales report search function
	public function sales_report_search(Request $request)
	{
		$company_id = Auth::user()->company_id;
		$data = $request->all();
		$from_date = date_format(date_create($request->from_date),"Y-m-d");
      	$to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");
      	$net_purchase = 0;		
      	$net_remaining = 0;		
      	$net_sell_qty = 0;		
      	$net_purchase_amount = 0;		
      	$net_sell_amount = 0;		
      	$net_profit = 0;
      	echo '<table class="table table-hover table-striped table-bordered " id="resultTable">
	        <thead  class="bg-primary text-center" >
	          <tr class="align-middle" >                   
	            <th class="align-middle" style="width: 15px;" >SL#</th>
	            <th class="align-middle" >Product Details</th>
	            <th class="align-middle" >Purchase Qty</th>
	            <th class="align-middle" >Remaing Qty</th>
	            <th class="align-middle" >Sell Qty</th>                            
	            <th class="align-middle" >Purchase Amount</th>                    
	            <th class="align-middle" >Sell Amount</th>                    
	            <th class="align-middle" >Profit Amount</th>                    
	          </tr>
	        </thead>
	        <tbody>';
	    if ($data['search_type'] == 'factory') {
		    if (isset($data['date']) && isset($data['factory_id'])) {	      		
	      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('customer_id', $data['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

				foreach ($sales as $key => $data_sale) {
	              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

	              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
	              $total_profit = $total_sale - $purchase_amount;

	              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('qty');

	              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('return_qty');

	              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('countdown_qty');

	              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
	              $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
		           $net_purchase += $purchase_qty; 
				   $net_remaining +=  $remaining_qty;
				   $net_sell_qty +=  $sell_qty-$sell_return_qty;
				   $net_purchase_amount +=  $purchase_amount;
				   $net_sell_amount +=  $total_sale;
				   $net_profit +=  $total_profit;
					echo '<tr>                      
		              <td class="text-center" >'. ++$key .'</td>
		              <td>
						<p class="font-weight-bold">';					
		                    if ( $data_sale->product_view->category_name == 'Inverter') {
		                    echo  $data_sale->product_view->category_name;                          
		                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
		                    }else{
		                        echo  $data_sale->product_view->sub_cat_name;
		                    }
	                    echo '</p>';  
	                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
		                  echo '<p  style=" font-weight: bold;">
		                    Brand: '.$data_sale->product_view->brand_name.'
		                  </p>';
		                }

		                echo '<p style="font-weight: bold;">';
		                    if( $data_sale->product_view->name_type == 'Model'){
		                          echo 'Model: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Size'){
		                      echo 'Size: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
		                      echo 'Capacity: '. $data_sale->product_view->product_name;
		                    }else{
		                      echo  $data_sale->product_view->product_name;
		                    }
		                echo '</p>';
		                if ($data_sale->product_view->category_name == 'Inverter') {
		                	echo '<p style="font-weight:bold;" >
		                		Capacity: '.$data_sale->product_view->sub_cat_name.'
		                	</p>';
		                }

		              echo '</td>
		              <td>'. number_format($purchase_qty - $return_qty) .'</td>
		              <td>'. number_format($remaining_qty) .'</td>
		              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
		              <td>'. number_format($purchase_amount,2) .'</td>
		              <td>'. number_format($total_sale,2) .'</td>
		              <td>'. number_format($total_profit,2) .'</td>
		            </tr>';
				}
	      	}elseif(isset($data['factory_id'])){
	      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('customer_id', $data['factory_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

				foreach ($sales as $key => $data_sale) {
	              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->sum('total_price');

	              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->sum('total_actual_price');
	              $total_profit = $total_sale - $purchase_amount;

	              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('qty');

	              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('return_qty');

	              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('countdown_qty');

	              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->sum('qty');
	              $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->where('customer_id', $data['factory_id'])->sum('return_qty');
	              $net_purchase += $purchase_qty; 
				   $net_remaining +=  $remaining_qty;
				   $net_sell_qty +=  $sell_qty-$sell_return_qty;
				   $net_purchase_amount +=  $purchase_amount;
				   $net_sell_amount +=  $total_sale;
				   $net_profit +=  $total_profit;

					echo '<tr>                      
		              <td class="text-center" >'. ++$key .'</td>
		              <td>
						<p class="font-weight-bold">';					
		                    if ( $data_sale->product_view->category_name == 'Inverter') {
		                    echo  $data_sale->product_view->category_name;                          
		                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
		                    }else{
		                        echo  $data_sale->product_view->sub_cat_name;
		                    }
	                    echo '</p>';  
	                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
		                  echo '<p  style=" font-weight: bold;">
		                    Brand: '.$data_sale->product_view->brand_name.'
		                  </p>';
		                }

		                echo '<p style="font-weight: bold;">';
		                    if( $data_sale->product_view->name_type == 'Model'){
		                          echo 'Model: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Size'){
		                      echo 'Size: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
		                      echo 'Capacity: '. $data_sale->product_view->product_name;
		                    }else{
		                      echo  $data_sale->product_view->product_name;
		                    }
		                echo '</p>';
		                if ($data_sale->product_view->category_name == 'Inverter') {
		                	echo '<p style="font-weight:bold;" >
		                		Capacity: '.$data_sale->product_view->sub_cat_name.'
		                	</p>';
		                }

		              echo '</td>
		              <td>'. number_format($purchase_qty - $return_qty) .'</td>
		              <td>'. number_format($remaining_qty) .'</td>
		              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
		              <td>'. number_format($purchase_amount,2) .'</td>
		              <td>'. number_format($total_sale,2) .'</td>
		              <td>'. number_format($total_profit,2) .'</td>
		            </tr>';
				}
	      	}else{
	      		$from_date = date('Y-m-').'01';
		      	$to_date = date('Y-m-d');
		      	$from_date = date_format(date_create($from_date),"Y-m-d");
		        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
				$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

				foreach ($sales as $key => $data_sale) {
	              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

	              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
	              $total_profit = $total_sale - $purchase_amount;

	              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('qty');

	              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('return_qty');

	              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
	                    $query->where('purchase_type', 'opening_stock')
	                          ->orWhere('purchase_type', 'local')
	                          ->orWhere('purchase_type', 'foreign');
	                })->sum('countdown_qty');

	              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
	              $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
	              $net_purchase += $purchase_qty; 
				   $net_remaining +=  $remaining_qty;
				   $net_sell_qty +=  $sell_qty-$sell_return_qty;
				   $net_purchase_amount +=  $purchase_amount;
				   $net_sell_amount +=  $total_sale;
				   $net_profit +=  $total_profit;

					echo '<tr>                      
		              <td class="text-center" >'. ++$key .'</td>
		              <td>
						<p class="font-weight-bold">';					
		                    if ( $data_sale->product_view->category_name == 'Inverter') {
		                    echo  $data_sale->product_view->category_name;                          
		                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
		                    }else{
		                        echo  $data_sale->product_view->sub_cat_name;
		                    }
	                    echo '</p>';  
	                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
		                  echo '<p  style=" font-weight: bold;">
		                    Brand: '.$data_sale->product_view->brand_name.'
		                  </p>';
		                }

		                echo '<p style="font-weight: bold;">';
		                    if( $data_sale->product_view->name_type == 'Model'){
		                          echo 'Model: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Size'){
		                      echo 'Size: '. $data_sale->product_view->product_name;
		                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
		                      echo 'Capacity: '. $data_sale->product_view->product_name;
		                    }else{
		                      echo  $data_sale->product_view->product_name;
		                    }
		                echo '</p>';
		                if ($data_sale->product_view->category_name == 'Inverter') {
		                	echo '<p style="font-weight:bold;" >
		                		Capacity: '.$data_sale->product_view->sub_cat_name.'
		                	</p>';
		                }

		              echo '</td>
		              <td>'. number_format($purchase_qty - $return_qty) .'</td>
		              <td>'. number_format($remaining_qty) .'</td>
		              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
		              <td>'. number_format($purchase_amount,2) .'</td>
		              <td>'. number_format($total_sale,2) .'</td>
		              <td>'. number_format($total_profit,2) .'</td>
		            </tr>';
				}
	      	}
	    }else{
	    	if (isset($data['date'])) {	    		
			    if(isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
						   $net_remaining +=  $remaining_qty;
						   $net_sell_qty +=  $sell_qty-$sell_return_qty;
						   $net_purchase_amount +=  $purchase_amount;
						   $net_sell_amount +=  $total_sale;
						   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['sub_cat_id']) && isset($data['brand_id'])){
		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['category_id']) && isset($data['sub_cat_id'])&& isset($data['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['category_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['category_id']) && isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['category_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['type_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $data['type_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['category_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $data['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['date']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}else{
		      		$from_date = date('Y-m-').'01';
			      	$to_date = date('Y-m-d');
			      	$from_date = date_format(date_create($from_date),"Y-m-d");
			        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
					$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
		              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

		              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
		              $total_profit = $total_sale - $purchase_amount;

		              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('qty');

		              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('return_qty');

		              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('countdown_qty');

		              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
		              $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');
		              $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;

						echo '<tr>                      
			              <td class="text-center" >'. ++$key .'</td>
			              <td>
							<p class="font-weight-bold">';					
			                    if ( $data_sale->product_view->category_name == 'Inverter') {
			                    echo  $data_sale->product_view->category_name;                          
			                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
			                    }else{
			                        echo  $data_sale->product_view->sub_cat_name;
			                    }
		                    echo '</p>';  
		                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
			                  echo '<p  style=" font-weight: bold;">
			                    Brand: '.$data_sale->product_view->brand_name.'
			                  </p>';
			                }

			                echo '<p style="font-weight: bold;">';
			                    if( $data_sale->product_view->name_type == 'Model'){
			                          echo 'Model: '. $data_sale->product_view->product_name;
			                    }elseif( $data_sale->product_view->name_type == 'Size'){
			                      echo 'Size: '. $data_sale->product_view->product_name;
			                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
			                      echo 'Capacity: '. $data_sale->product_view->product_name;
			                    }else{
			                      echo  $data_sale->product_view->product_name;
			                    }
			                echo '</p>';
			                if ($data_sale->product_view->category_name == 'Inverter') {
			                	echo '<p style="font-weight:bold;" >
			                		Capacity: '.$data_sale->product_view->sub_cat_name.'
			                	</p>';
			                }

			              echo '</td>
			              <td>'. number_format($purchase_qty - $return_qty) .'</td>
			              <td>'. number_format($remaining_qty) .'</td>
			              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
			              <td>'. number_format($purchase_amount,2) .'</td>
			              <td>'. number_format($total_sale,2) .'</td>
			              <td>'. number_format($total_profit,2) .'</td>
			            </tr>';
					}
		      	}
	      	}else{
		      	if(isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['category_id']) && isset($data['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['sub_cat_id']) && isset($data['brand_id'])){
		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['category_id']) && isset($data['sub_cat_id'])&& isset($data['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['category_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');
			            $sell_return_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('return_qty');
			            $net_purchase += $purchase_qty; 
					   $net_remaining +=  $remaining_qty;
					   $net_sell_qty +=  $sell_qty-$sell_return_qty;
					   $net_purchase_amount +=  $purchase_amount;
					   $net_sell_amount +=  $total_sale;
					   $net_profit +=  $total_profit;
							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty-$sell_return_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['category_id']) && isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['category_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['sub_cat_id']) && isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['type_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $data['type_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['category_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $data['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $data['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}elseif(isset($data['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('brand_id', $data['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
			            $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_price');

			            $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('total_actual_price');
			              	$total_profit = $total_sale - $purchase_amount;

			            $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('qty');

			            $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
			                    $query->where('purchase_type', 'opening_stock')
			                          ->orWhere('purchase_type', 'local')
			                          ->orWhere('purchase_type', 'foreign');
			                })->sum('return_qty');

		              	$remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                	})->sum('countdown_qty');

			            $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->sum('qty');

							echo '<tr>                      
				              <td class="text-center" >'. ++$key .'</td>
				              <td>
								<p class="font-weight-bold">';					
				                    if ( $data_sale->product_view->category_name == 'Inverter') {
				                    echo  $data_sale->product_view->category_name;                          
				                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
				                    }else{
				                        echo  $data_sale->product_view->sub_cat_name;
				                    }
			                    echo '</p>';  
			                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
				                  echo '<p  style=" font-weight: bold;">
				                    Brand: '.$data_sale->product_view->brand_name.'
				                  </p>';
				                }

				                echo '<p style="font-weight: bold;">';
				                    if( $data_sale->product_view->name_type == 'Model'){
				                          echo 'Model: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Size'){
				                      echo 'Size: '. $data_sale->product_view->product_name;
				                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
				                      echo 'Capacity: '. $data_sale->product_view->product_name;
				                    }else{
				                      echo  $data_sale->product_view->product_name;
				                    }
				                echo '</p>';
				                if ($data_sale->product_view->category_name == 'Inverter') {
				                	echo '<p style="font-weight:bold;" >
				                		Capacity: '.$data_sale->product_view->sub_cat_name.'
				                	</p>';
				                }

				              echo '</td>
				              <td>'. number_format($purchase_qty - $return_qty) .'</td>
				              <td>'. number_format($remaining_qty) .'</td>
				              <td>'. number_format($sell_qty) .'</td>
				              <td>'. number_format($purchase_amount,2) .'</td>
				              <td>'. number_format($total_sale,2) .'</td>
				              <td>'. number_format($total_profit,2) .'</td>
				            </tr>';
					}
		      	}else{
		      		$from_date = date('Y-m-').'01';
			      	$to_date = date('Y-m-d');
			      	$from_date = date_format(date_create($from_date),"Y-m-d");
			        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
					$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

					foreach ($sales as $key => $data_sale) {
		              $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

		              $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
		              $total_profit = $total_sale - $purchase_amount;

		              $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('qty');

		              $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('return_qty');

		              $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data_sale->product_id)->where(function ($query) {
		                    $query->where('purchase_type', 'opening_stock')
		                          ->orWhere('purchase_type', 'local')
		                          ->orWhere('purchase_type', 'foreign');
		                })->sum('countdown_qty');

		              $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data_sale->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');

						echo '<tr>                      
			              <td class="text-center" >'. ++$key .'</td>
			              <td>
							<p class="font-weight-bold">';					
			                    if ( $data_sale->product_view->category_name == 'Inverter') {
			                    echo  $data_sale->product_view->category_name;                          
			                    }elseif($data_sale->product_view->sub_cat_name == $data_sale->product_view->product_name){                        
			                    }else{
			                        echo  $data_sale->product_view->sub_cat_name;
			                    }
		                    echo '</p>';  
		                    if(strtolower($data_sale->product_view->brand_name) != 'any'){
			                  echo '<p  style=" font-weight: bold;">
			                    Brand: '.$data_sale->product_view->brand_name.'
			                  </p>';
			                }

			                echo '<p style="font-weight: bold;">';
			                    if( $data_sale->product_view->name_type == 'Model'){
			                          echo 'Model: '. $data_sale->product_view->product_name;
			                    }elseif( $data_sale->product_view->name_type == 'Size'){
			                      echo 'Size: '. $data_sale->product_view->product_name;
			                    }elseif( $data_sale->product_view->name_type == 'Capacity'){
			                      echo 'Capacity: '. $data_sale->product_view->product_name;
			                    }else{
			                      echo  $data_sale->product_view->product_name;
			                    }
			                echo '</p>';
			                if ($data_sale->product_view->category_name == 'Inverter') {
			                	echo '<p style="font-weight:bold;" >
			                		Capacity: '.$data_sale->product_view->sub_cat_name.'
			                	</p>';
			                }

			              echo '</td>
			              <td>'. number_format($purchase_qty - $return_qty) .'</td>
			              <td>'. number_format($remaining_qty) .'</td>
			              <td>'. number_format($sell_qty) .'</td>
			              <td>'. number_format($purchase_amount,2) .'</td>
			              <td>'. number_format($total_sale,2) .'</td>
			              <td>'. number_format($total_profit,2) .'</td>
			            </tr>';
					}
		      	}
		    }
	    }
      	echo '</tbody>
      	</table>';

      	//print_r($data);
	}

	
	

// 		// sales report search function
// 	public function sales_report_search(Request $request)
// 	{
// 		$company_id = Auth::user()->company_id;
// 		$data = $request->all();
// 		$from_date = date_format(date_create($request->from_date),"Y-m-d");
//       	$to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");

//       	echo '<table class="table table-hover table-bordered " id="resultTable">
// 	        <thead class="text-center" >
// 	          <tr class="align-middle" >                   
// 	            <th class="align-middle" style="width: 15px;" >SL#</th>
// 	            <th class="align-middle" >Product Details</th>
// 	            <th class="align-middle" >Purchase Qty</th>
// 	            <th class="align-middle" >Remaing Qty</th>
// 	            <th class="align-middle" >Sell Qty</th>                        
// 	            <th class="align-middle" >Warranty Qty</th>                        
// 	            <th class="align-middle" >Purchase Amount</th>                    
// 	            <th class="align-middle" >Sell Amount</th>                    
// 	            <th class="align-middle" >Profit Amount</th>                    
// 	          </tr>
// 	        </thead>
// 	        <tbody>';
//       	if ($data['search_type'] == 'factory' && isset($data['date']) && isset($data['factory_id'])) {
      		
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
			
// 			foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');

//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'factory' && isset($data['factory_id'])){
      		
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('customer_id', $data['factory_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
			
// 			foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('total_price');
              
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->where('customer_id', $request->factory_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('customer_id', $request->factory_id)->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>
// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
      		

//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');
              	

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['category_id'])){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($sell_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($sell_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['type_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty -$sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['category_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['date']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
      		
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
      		

//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id']) && isset($data['sub_cat_id'])){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['category_id'])){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('category_id', $data['category_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');
              
//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['category_id']) && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($sell_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['category_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($sell_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['sub_cat_id']) && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['type_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('type_id', $data['type_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty -$sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['category_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['sub_cat_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('sub_cat_id', $data['sub_cat_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}elseif($data['search_type'] == 'product' && isset($data['brand_id']) ){
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}else{
//       		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'new_bill')
//                         ->orWhere('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->whereBetween('created_at', [$from_date, $to_date])->groupBy('product_id')->groupBy('product_id')->get();
//       		// print_r($sales);
//       		foreach ($sales as $key => $data) {
// 				$local_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local');
//                 })->sum('line_total');
//               $foreign_purchase = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'foreign')->sum('foreign_total_price');

//               $total_purchase = $local_purchase + $foreign_purchase;

//               $total_sale = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_price');
//               $purchase_amount = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->sum('total_purchase');
//               $total_profit = $total_sale - $purchase_amount;


//               $purchase_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('qty');

//               $return_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('return_qty');

//               $remaining_qty = Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
//                     $query->where('purchase_type', 'opening_stock')
//                           ->orWhere('purchase_type', 'local')
//                           ->orWhere('purchase_type', 'foreign');
//                 })->sum('countdown_qty');

//               $sell_qty = Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $sell_return_qty = Product_sale_return_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

//               $warranty_qty = Product_sale_view::where('company_id', $company_id)->where(function ($query) {
//                     $query->where('bill_type', 'warranty_purpose_replacement')
//                         ->orWhere('bill_type', 'warranty_purpose_bill');
//                 })->where('product_id', $data->product_id)->whereBetween('created_at', [$from_date, $to_date])->sum('qty');

// 				echo '<tr>                      
// 	              <td class="text-center" >'. ++$key .'</td>
// 	              <td>
// 	              	<p style=" font-weight: bold;" >
// 	                  '.$data->product->sub_category->category->product_type->type_name.'
// 	                </p>
// 					<p class="font-weight-bold">';
					
// 	                    if ( $data->product->sub_category->category->category_name == 'Inverter') {
// 	                    echo  $data->product->sub_category->category->category_name;                          
// 	                    }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){                        
// 	                    }else{
// 	                        echo  $data->product->sub_category->sub_cat_name;
// 	                    }
//                     echo '</p>';  
//                     if(strtolower($data->product->brand->brand_name) != 'any'){
// 	                  echo '<p  style=" font-weight: bold;">
// 	                    Brand: '.$data->product->brand->brand_name.'
// 	                  </p>';
// 	                }

// 	                echo '<p style="font-weight: bold;">';
// 	                    if( $data->product->name_type == 'Model'){
// 	                          echo 'Model: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Size'){
// 	                      echo 'Size: '. $data->product->product_name;
// 	                    }elseif( $data->product->name_type == 'Capacity'){
// 	                      echo 'Capacity: '. $data->product->product_name;
// 	                    }else{
// 	                      echo  $data->product->product_name;
// 	                    }
// 	                echo '</p>
// 	                <div  style=" font-weight: bold;">
// 	                  '. $data->product->description .'
// 	                </div>

// 	              </td>
// 	              <td>'. number_format($purchase_qty - $return_qty) .'</td>
// 	              <td>'. number_format($remaining_qty) .'</td>
// 	              <td>'. number_format($sell_qty - $sell_return_qty) .'</td>
// 	              <td>'. number_format($warranty_qty) .'</td>
// 	              <td>'. number_format($total_purchase,2) .'</td>
// 	              <td>'. number_format($total_sale,2) .'</td>
// 	              <td>'. number_format($total_profit,2) .'</td>
	              

// 	            </tr>';
// 			}
//       	}

//       	echo '</tbody>
//       	</table>';

//       	//print_r($data);
// 	}

		// sales report print function
        // 	public function sales_report_print($from_date, $to_date)
        // 	{
        // 		$company_id = Auth::user()->company_id;
        // 		$from_date = date_format(date_create($from_date),"Y-m-d");
        //         $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d"); 
        //         $data = [];
        // 		$data['bill'] = Bill_master::with('factory')->where('company_id',$company_id)->where(function ($query) {
        //                 $query->where('bill_type', 'new_bill')
        //                       ->orWhere('bill_type', 'repair_bill');
        //             })->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        // 		return view('report.sales_report_print', $data);
        // 	}


	// sales report print function
	public function sales_report_print(Request $request)
	{
		$input = $request->all();  
		$company_id = Auth::user()->company_id;
		$from_date = date_format(date_create($input['from_date']),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($input['to_date']. ' + 1 days'))),"Y-m-d");

        if ($input['search_type'] == 'factory') {
		    if (isset($input['date']) && isset($input['factory_id'])) {	      		
	      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('customer_id', $input['factory_id'])->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();
	      	}elseif(isset($input['factory_id'])){
	      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('customer_id', $input['factory_id'])->groupBy('product_id')->select('product_id','customer_id')->get();
	      	}else{
	      		$from_date = date('Y-m-').'01';
		      	$to_date = date('Y-m-d');
		      	$from_date = date_format(date_create($from_date),"Y-m-d");
		        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
				$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();
	      	}
	    }else{
	    	if (isset($input['date'])) {	    		
			    if(isset($input['date']) && isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();
		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['sub_cat_id']) && isset($input['brand_id'])){
		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['category_id']) && isset($input['sub_cat_id'])&& isset($input['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $input['sub_cat_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['category_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['category_id']) && isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['category_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['sub_cat_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['type_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('type_id', $input['type_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['category_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('category_id', $input['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['date']) && isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['date']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}else{
		      		$from_date = date('Y-m-').'01';
			      	$to_date = date('Y-m-d');
			      	$from_date = date_format(date_create($from_date),"Y-m-d");
			        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
					$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}
	      	}else{
		      	if(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['sub_cat_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['type_id']) && isset($input['category_id']) && isset($input['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['type_id']) && isset($input['sub_cat_id']) && isset($input['brand_id'])){
		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['category_id']) && isset($input['sub_cat_id'])&& isset($input['brand_id'])){

		      		$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $input['sub_cat_id'])->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['type_id']) && isset($input['category_id'])){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('category_id', $input['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['type_id']) && isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['type_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['category_id']) && isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $input['category_id'])->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['category_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $input['category_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

		      	}elseif(isset($input['sub_cat_id']) && isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $input['sub_cat_id'])->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['type_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('type_id', $input['type_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['category_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('category_id', $input['category_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['sub_cat_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id', $input['sub_cat_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}elseif(isset($input['brand_id']) ){
		      		$sales = Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('brand_id', $input['brand_id'])->groupBy('product_id')->select('product_id','customer_id')->get();

					
		      	}else{
		      		$from_date = date('Y-m-').'01';
			      	$to_date = date('Y-m-d');
			      	$from_date = date_format(date_create($from_date),"Y-m-d");
			        $to_date = date_format(date_create(date('d-m-Y', strtotime($to_date. ' + 1 days'))),"Y-m-d");
					$sales = Product_sale_view::with('product','factory')->where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('bill_date',[$from_date,$to_date])->groupBy('product_id')->select('product_id','customer_id')->get();
		      	}
		    }
	    }

	    $data = [];
	    $data['company_id'] = $company_id;
		$data['sales'] = $sales;
        $data['from_date'] = $from_date;
      	$data['to_date'] = $to_date;		
      	$data['net_purchase'] = 0;		
      	$data['net_remaining'] = 0;		
      	$data['net_sell_qty'] = 0;		
      	$data['net_purchase_amount'] = 0;		
      	$data['net_sell_amount'] = 0;		
      	$data['net_profit'] = 0;		
		return view('report.product_sales_report_print', $data);
	}





}
