<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Sales_return_master;
use App\Model\Sales_return_detail;
use App\Model\Sales_return_product_serial;
use App\Model\Client;
use App\Model\Product_type;

use Auth;
class SalesReturnReportController extends Controller
{
    

    public function sales_return_report()
    {
    	$company_id = Auth::user()->company_id;
    	$data = [];
    	$data['return'] = Sales_return_detail::where('company_id', $company_id)->groupBy('bill_no')->orderBy('created_at', 'desc')->get();      
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
    	return view('report.sales_return_report', $data);

    }



    public function sales_return_details(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$bill_no = $request->bill_no;
    	$factory_id = $request->factory_id;
    	$return = Sales_return_detail::where('company_id', $company_id)->where('bill_no', $bill_no)->orderBy('created_at', 'desc')->get();
    	$factory = Client::where('company_id', $company_id)->where('customer_id', $factory_id)->first();
    	echo '<div class="col-md-12">
    			<h5>Bill No: '.$bill_no.'</h5>
    			<h5>Factory: '.$factory->company_name.' ('.$factory->location.')</h5>
	    	</div>
	    	<div class="col-md-12">
	    		<table class="table table-striped table-hover" >
	    			<thead class="bg-primary text-center" >
						<th class="align-middle" >SL#</th>
						<th class="align-middle" >Product Details</th>
						<th class="align-middle" >Qty</th>
						<th class="align-middle" >Unit Price</th>
						<th class="align-middle" >Date</th>
	    			</thead>
	    			<tbody>';
	    	foreach ($return as $key => $value) {
	    		$serial = Sales_return_product_serial::where('company_id', $company_id)->where('bill_no', $value->bill_no)->where('product_id', $value->product_id)->get();
	    		echo '<tr>
						<td class="align-middle" >'.++$key.'</td>
						<td>
							<p class="font-weight-bold">';
                            if ( $value->product->sub_category->category->category_name == 'Inverter') {
                            echo  $value->product->sub_category->category->category_name;                          
                            }elseif($value->product->sub_category->sub_cat_name == $value->product->product_name){                        
                            }else{
                                echo  $value->product->sub_category->sub_cat_name;
                            }
                            echo '</p><p>';  

                            if( $value->product->name_type == 'Model'){
                                  echo 'Model: '. $value->product->product_name;
                            }                          
                            elseif( $value->product->name_type == 'Size'){
                              echo 'Size: '. $value->product->product_name;
                            }                          
                            elseif( $value->product->name_type == 'Capacity'){
                              echo 'Capacity: '. $value->product->product_name;
                            }
                                
                            else{
                              echo  $value->product->product_name;
                            }


                            echo '</p>
                              <div  class="font-weight-bold">';
                            echo $value->product->description;
                            echo '</div>';

                        if(count($serial) > 1){
                          echo '<p class="font-weight-bold">Serial:';
                            foreach($serial as $keysl=>$serial_dd){
                              if($serial_dd->product_sl != 'S0'){
                                echo $serial_dd->product_sl; 
                                if ($keysl == count($serial)-1) {
                                  echo '';
                                }else{
                                  echo ', ';
                                }
                              }
                            }
                          echo '</p>';
                        }else{
                          foreach($serial as $keysl=>$serial_dd){
                              if($serial_dd->product_sl != 'S0'){
                                echo  '<p class="font-weight-bold">Serial:'.$serial_dd->product_sl.'</p>';
                              }
                          }
                        }
						echo '</td>
						<td class="align-middle" >'.$value->qty.'</td>
						<td class="align-middle" >'.number_format($value->unit_price,2).'</td>
						<td class="align-middle" >'.$value->created_at.'</td>
	    			</tr>';
	    	}

    	echo '		</tbody>
    			</table>
    		</div>';
    }


    /// bill product search function
    public function sales_return_product_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();

      $product = Product_view::where('company_id', $company_id)->where('brand_id', $data['brand_id'])->where('sub_cat_id', $data['sub_cat_id'])->where('category_id', $data['category_id'])->where('type_id', $data['type_id'])->first();
      
      echo '<table class="table table-hover table-bordered " id="searchTable">
        <thead class="text-center bg-primary" >
          <tr>                   
            <th>No#</th>
            <th style="width: 100px;" >Bill No</th>
            <th>Client</th>
            <th>Total_Amount</th>
            <th>Vat</th>
            <th>Grand_Amount</th>                    
            <th>Note</th>                    
            <th>Status</th>                    
            <th>Action</th>                    
          </tr>
        </thead>
        <tbody class="all_data">';
      if ($product) {
        $details = Sales_return_detail::with('master')->where('company_id', $company_id)->where('product_id', $product->product_id)->get();
       
        foreach ($details as $key => $value) {
          echo '<tr>                      
              <td>'.++$key.'</td>
              <td>'.$value->bill_no.'</td>
              <td>'.$value->master->factory->company_name.'</td>
              <td>'.number_format($value->master->total_amount,2).'</td>
              <td>'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
              <td>'.number_format($value->master->grand_amount,2).'</td>
              <td>'.$value->master->note.'</td>
              <td>';

                if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                  echo '<span class="text-primary" >Authorized</span>';
                }elseif(isset($value->master->checked_by)){
                  echo '<span class="text-secondary" >Checked</span>';
                }else{
                  echo '<span class="text-danger" >Pending</span>';
                }

              echo '</td>
              <td>
                <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'.$value->bill_no.'" style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'.$value->bill_no.'"  style="font-size: 10px;" >Details</button>  
              </td>

            </tr>';
        }
      }

      echo '</tbody>
      </table>';
      
    }


    /// bill product serial search function
    public function sales_return_product_serial(Request $request)
    {
         $company_id = Auth::user()->company_id;
         $product_sl = $request->product_sl;
         $product = Bill_product_serial::with('master')->where('company_id', $company_id)->where('product_sl', $product_sl)->get();

        if (count($product) > 0) {        
           echo '<table class="table table-hover table-bordered " id="searchTable">
            <thead class="text-center bg-primary" >
              <tr>                   
                <th>No#</th>
                <th style="width: 100px;" >Bill No</th>
                <th>Client</th>
                <th>Total_Amount</th>
                <th>Vat</th>
                <th>Grand_Amount</th>                    
                <th>Note</th>                    
                <th>Status</th>                    
                <th>Action</th>                    
              </tr>
            </thead>
            <tbody class="all_data">';
           foreach ($product as $key => $value) {
             echo '<tr>                      
                  <td>'.++$key.'</td>
                  <td>'.$value->master->bill_no.'</td>
                  <td>'.$value->master->factory->company_name.'</td>
                  <td>'.number_format($value->master->total_amount,2).'</td>
                  <td>'.$value->master->vat_amount.'('.$value->master->vat.'%)</td>
                  <td>'.number_format($value->master->grand_amount,2).'</td>
                  <td>'.$value->master->note.'</td>
                  <td>';

                    if(isset($value->master->checked_by) && isset($value->master->approved_by)){
                      echo '<span class="text-primary" >Authorized</span>';
                    }elseif(isset($value->master->checked_by)){
                      echo '<span class="text-secondary" >Checked</span>';
                    }else{
                      echo '<span class="text-danger" >Pending</span>';
                    }

                  echo '</td>
                  <td>
                    <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'.$value->master->bill_no.'" style="font-size: 10px;" >Print</button>
                    <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'.$value->master->bill_no.'"  style="font-size: 10px;" >Details</button>  
                  </td>

                </tr>';
           }
           echo '</tbody>
          </table>';
        }

    }



        /// bill factory search function
    public function sales_return_factory_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d"); 

        if (isset($date) &&  isset($request->factory_id)) {
          $bill_type = $request->bill_type;
          $factory_id = $request->factory_id;
          $master = Sales_return_detail::with('master')->where('company_id',$company_id)->where('customer_id', $factory_id)->where('bill_type', $bill_type)->whereBetween('created_at', [$from_date, $to_date])->groupBy('bill_no')->orderBy('created_at', 'desc')->get();
        }elseif (isset($request->factory_id)) {
          $factory_id = $request->factory_id;
          $master = Sales_return_detail::with('master')->where('company_id',$company_id)->where('customer_id', $factory_id)->orderBy('created_at', 'desc')->groupBy('bill_no')->get();
        }else{
          $master = Sales_return_detail::with('master')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->groupBy('bill_no')->get();
          
        }

        
               
        echo '<table class="table table-hover table-bordered " id="searchTable">
          <thead class="text-center bg-primary" >                  
            <th>SL#</th>
            <th>Return Date</th>
            <th>Factory</th>
            <th>Bill No</th>                  
            <th>Actions</th>            
          </thead>
          <tbody >';
            foreach ($master as $key => $value) {
              echo '<tr>                      
                <td>'. ++$key .'</td>
                <td>'. $value->created_at->format('F d, Y') .'</td>
                <td>'. $value->master->factory->company_name .'</td>
                <td>'. $value->bill_no .'</td>
                <td>
                  <input type="hidden" class="factory'. $value->bill_no .'" value="'. $value->master->customer_id .'">
                  <span class="btn btn-sm btn-primary p-1" onclick="detailsf(id)" id="'.$value->bill_no.'" >Details</span>
                </td>
              </tr>';
            }
          echo '</tbody>
        </table>';
    }
    
    // bill report function end






}
