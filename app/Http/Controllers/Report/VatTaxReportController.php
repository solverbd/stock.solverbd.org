<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Bill_master;
use App\Model\Bill_detail;
use App\Model\Client;
use App\Model\Money_receipt_detail_view;

use Auth;
use Carbon\Carbon;
class VatTaxReportController extends Controller
{
    
    // vat tax report function
    public function vat_tax_report()
    {
        $company_id = Auth::user()->company_id;
        $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',0)->where('due_amount',0)->orderBy('bill_no')->get();
        $data['factories'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        return view('report.vat_tax_report',$data);
    }


    // vat tax report search function
    public function vat_tax_report_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        if (isset($request->date)) {
            $from_date = date_format(date_create($request->from_date), 'Y-m-d');
            $to_date = date_format(date_create($request->to_date), 'Y-m-d');
            $bills = Money_receipt_detail_view::where('company_id', $company_id)->where('receipt_detail_vat_deduct', '>',0)->whereBetween('receipt_date', [$from_date, $to_date])->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
            if (isset($request->factory_id) && isset($request->vat_status)) {
                if ($request->vat_status == 'all') {
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }else{
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('vat_status',$request->vat_status)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }            
            }elseif(isset($request->factory_id)){
                $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
            }elseif(isset($request->vat_status)){
               if ($request->vat_status == 'all') {
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }else{
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',$request->vat_status)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                } 
            }else{
                $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',0)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
            }
        }else{
            if (isset($request->factory_id) && isset($request->vat_status)) {
                if ($request->vat_status == 'all') {
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->orderBy('bill_no')->get();
                }else{
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('vat_status',$request->vat_status)->where('due_amount',0)->orderBy('bill_no')->get();
                }            
            }elseif(isset($request->factory_id)){
                $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->orderBy('bill_no')->get();
            }elseif(isset($request->vat_status)){
               if ($request->vat_status == 'all') {
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('due_amount',0)->orderBy('bill_no')->get();
                }else{
                    $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',$request->vat_status)->where('due_amount',0)->orderBy('bill_no')->get();
                } 
            }else{
                $vat_taxes = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',0)->where('due_amount',0)->orderBy('bill_no')->get();
            }
        }
        $result = '';
        $result .= '<table class="table table-hover table-striped table-bordered " id="resultTable">
            <thead class="text-center bg-primary" >        
              <th class="px-0" >No#</th>
              <th class="px-0" style="width: 112px;" >Bill No</th>
              <th class="px-0" >Factory</th>
              <th class="px-0" >Bill Amount</th>
              <th class="px-0" >Deduct</th>
              <th class="px-0" >Vat Amount</th>
              <th class="px-0" >Vat Deduct</th>                   
              <th class="px-0" > Distribution </th>                   
              <th class="px-0" >Document Status</th>                   
              <th class="px-0" >Action</th>    
            </thead>
            <tbody>';
                foreach($vat_taxes as $key=>$data){ 
                    $id = "'$data->bill_no'";           
                    $result .= '<tr>                      
                      <td class="px-1" >'. ++$key .'</td>
                      <td class="px-1" >'. $data->bill_no .'</td>
                      <td class="px-1" >'. $data->factory->company_name .'</td>
                      <td class="px-1" >'. number_format($data->grand_amount,2) .'</td>
                      <td class="px-1" >'. number_format($data->bad_debt,2) .'</td>
                      <td class="px-1" >'. $data->vat_amount .'('. $data->vat .'%)</td>
                      <td class="px-1" >'. number_format($data->vat_deduct,2) .'</td>
                      <td class="px-1" >';
                        if($data->vat_amount == $data->vat_deduct){
                            if($data->vat == 10.50){
                                $result .= 'VAT-7.50% <br> AIT-3.00%';
                            }elseif($data->vat == 8){
                                $result .= 'VAT-5.00% <br> AIT-3.00%';
                            }elseif($data->vat == 7.50){
                                $result .= 'VAT-7.50%';
                            }elseif($data->vat == 5){
                                $result .= 'VAT-5.00% ';
                            }elseif($data->vat == 3){
                                $result .= 'AIT-3.00%  ';
                            }else{
                                $result .= 'VAT-'. number_format($data->vat,2) .'% ';               
                            }
                        }else{
                            if ($data->bad_debt) {
                                $percentage = (($data->vat_deduct * 100) / ($data->total_amount-$data->bad_debt));
                                if ($percentage != 10.50 && $percentage != 8 && $percentage != 7.50 && $percentage != 5 && $percentage != 3) {
                                    $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                                }
                            }else{
                                $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                            }     
                            if($percentage == 10.50){
                                $result .= 'VAT-7.50% <br> AIT-3.00%';
                            }elseif($percentage == 8){
                                $result .= 'VAT-5.00% <br> AIT-3.00%';
                            }elseif($percentage == 7.50){
                                $result .= 'VAT-7.50%';
                            }elseif($percentage == 5){
                                $result .= 'VAT-5.00% ';
                            }elseif($percentage == 3){
                                $result .= 'AIT-3.00%';
                            }else{
                                $result .= 'VAT-'. number_format($percentage,2) .'% ';                 
                            }
                        }
                        $result .= '</td>
                        <td class="px-1" >';
                            if ($data->vat_status == 1) {
                                $result .= '<span class="bg-primary p-1 text-white" >Received</span>';
                            }else{
                                $result .= '<span class="bg-danger p-1 text-white" >Pending</span>';
                            }
                        $result .= '</td>
                        <td class="px-1" >
                            <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')" >Details</button>';  
                            if ($data->vat_status == 1) {
                                $result .= '<button class="btn btn-sm btn-primary mt-1" title="VAT document received status update" disabled="true" ><i class="fa fa-file-text" ></i> <i class="fa fa-hand-lizard-o" ></i></button>'; 
                            }else{
                                $result .= '<button class="btn btn-sm btn-primary mt-1" title="VAT document received status update" onclick="receivedf('.$id.')" ><i class="fa fa-file-text" ></i> <i class="fa fa-hand-lizard-o" ></i></button>'; 
                            }                       
                        $result .= '</td>
                    </tr>';
                }          
            $result .= '</tbody>
        </table>';
        return $result;
    }


        // vat tax report print function
    public function vat_tax_report_print(Request $request)
    {
        $company_id = Auth::user()->company_id;
        if (isset($request->date)) {
            $from_date = date_format(date_create($request->from_date), 'Y-m-d');
            $to_date = date_format(date_create($request->to_date), 'Y-m-d');
            $bills = Money_receipt_detail_view::where('company_id', $company_id)->where('receipt_detail_vat_deduct', '>',0)->whereBetween('receipt_date', [$from_date, $to_date])->groupBy('bill_no')->select('bill_no')->pluck('bill_no')->toArray();
            if (isset($request->factory_id) && isset($request->vat_status)) {
                if ($request->vat_status == 'all') {
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }else{
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('vat_status',$request->vat_status)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }            
            }elseif(isset($request->factory_id)){
                $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
            }elseif(isset($request->vat_status)){
               if ($request->vat_status == 'all') {
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                }else{
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',$request->vat_status)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
                } 
            }else{
                $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',0)->where('due_amount',0)->whereIn('bill_no',$bills)->orderBy('bill_no')->get();
            }
        }else{
            if (isset($request->factory_id) && isset($request->vat_status)) {
                if ($request->vat_status == 'all') {
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->orderBy('bill_no')->get();
                }else{
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('vat_status',$request->vat_status)->where('due_amount',0)->orderBy('bill_no')->get();
                }            
            }elseif(isset($request->factory_id)){
                $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('customer_id',$request->factory_id)->where('due_amount',0)->orderBy('bill_no')->get();
            }elseif(isset($request->vat_status)){
               if ($request->vat_status == 'all') {
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('due_amount',0)->orderBy('bill_no')->get();
                }else{
                    $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',$request->vat_status)->where('due_amount',0)->orderBy('bill_no')->get();
                } 
            }else{
                $data['vat_taxes'] = Bill_master::with('factory')->where('company_id', $company_id)->where('vat_deduct','>',0)->where('vat_status',0)->where('due_amount',0)->orderBy('bill_no')->get();
            }
        }
        return view('report.vat_tax_report_print',$data);
    }


    // bill details function
    public function vat_tax_bill_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $bill_no = $request->bill_no;
        $master = Bill_master::with('requisition','challan','factory')->where('company_id', $company_id)->where('bill_no', $bill_no)->first();
        $details = Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $bill_no)->get(); 
        $result = '';
        if (isset($master->requisition)) {
            $work_order = $master->requisition->work_order_no;
        }else{
            $work_order = '';
        }
        $result .= '<div class="col-md-9 font-weight-bold">
              <span class="d-block">Bill No: '.$master->bill_no.'</span class="d-block">
              <span class="d-block">Challan No: '.$master->challan->challan_no.'</span class="d-block">
              <span class="d-block text-capitalize">Factory: '.strtolower($master->factory->company_name).'('.strtolower($master->factory->location).')</span class="d-block">
            </div>
            <div class="col-md-3 font-weight-bold">
              <span class="d-block">Bill Date: '.date('F d, Y', strtotime($master->bill_date)).'</span class="d-block">
              <span class="d-block text-capitalize" >Bill Type: '.str_replace('_', ' ', $master->bill_type).'</span class="d-block">
              <span class="d-block">P.O No: '.$work_order.'</span class="d-block">              
            </div>
            <div class="col-md-12 font-weight-bold">Note: '.$master->note.'</div>

            <table class="table table-hover table-striped table-bordered col-md-12 p-2">
                <thead class="bg-primary" >
                  <th class="text-center align-middle">SL#</th>
                  <th class="text-center align-middle">Description</th>
                  <th class="text-center align-middle">Quantity</th>
                  <th class="text-center align-middle">Return Qty</th>
                  <th class="text-center align-middle">Sell Price</th>
                  <th class="text-center align-middle">Discount</th>
                  <th class="text-center align-middle">Total Amount</th>
                </thead>
                <tbody>';
                foreach ($details as $key => $value) {
                    $result .= '<tr>
                        <td>'.++$key.'</td>
                        <td>';
                            if ( $value->product_detail->category_name == 'Inverter') {
                                $result .=  $value->product_detail->category_name;                          
                            }elseif($value->product_detail->sub_cat_name == $value->product_detail->product_name){                        
                            }else{
                              $result .=  $value->product_detail->sub_cat_name;
                            }
                            if( $value->product_detail->name_type == 'Model'){
                                $result .= 'Model: '. $value->product_detail->product_name;
                            }elseif( $value->product_detail->name_type == 'Size'){
                                $result .= 'Size: '. $value->product_detail->product_name;
                            }elseif( $value->product_detail->name_type == 'Capacity'){
                                $result .= 'Capacity: '. $value->product_detail->product_name;
                            }else{
                                $result .=  $value->product_detail->product_name;
                            }
                        $result .= '</td>
                        <td>'.$value->qty.' '.$value->product_detail->product_unit.'</td>
                        <td>'.$value->return_qty.' '.$value->product_detail->product_unit.'</td>
                        <td class="text-right" >'.number_format($value->sell_price,2).'</td>
                        <td class="text-right" >'.number_format($value->discount,2).'</td>
                        <td class="text-right" >'.number_format($value->total_price,2).'</td>
                    </tr>';
                }
                $result .= '<tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >Total Amount:</td>
                        <td class="text-right" >'.number_format($master->total_amount,2).'</td>
                    </tr>

                    <tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >Discount:</td>
                        <td class="text-right" >'.number_format($master->discount,2).'</td>
                    </tr>

                    <tr class="font-weight-bold" >
                        <td colspan="6" class="text-right text-capitalize" >'.str_replace("_"," ", $master->vat_type).'('.$master->vat.'%):</td>
                        <td class="text-right" >'.number_format($master->vat_amount,2).'</td>
                    </tr>

                    <tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >Grand Amount:</td>
                        <td class="text-right" >'.number_format($master->grand_amount,2).'</td>
                    </tr>

                    <tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >(-)Bad Debt:</td>
                        <td class="text-right" >'.number_format($master->bad_debt,2).'</td>
                    </tr>';
                  
                    if($master->vat_amount == $master->vat_deduct){
                        if($master->vat == 10.50){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-7.50% & AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($master->vat == 8){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-5.00% & AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($master->vat == 7.50){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-7.50%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($master->vat == 5){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-5.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($master->vat == 3){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }else{ 
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-'.number_format($master->vat,2) .'%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';             
                        }
                    }else{
                        if ($master->bad_debt) {
                            $percentage = (($master->vat_deduct * 100) / ($master->total_amount-$master->bad_debt));
                            if ($percentage != 10.50 && $percentage != 8 && $percentage != 7.50 && $percentage != 5 && $percentage != 3) {
                                $percentage = (($master->vat_deduct * 100) / $master->total_amount);
                            }
                        }else{
                            $percentage = (($master->vat_deduct * 100) / $master->total_amount);
                        }     
                        if($percentage == 10.50){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-7.50% & AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($percentage == 8){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-5.00% & AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($percentage == 7.50){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-7.50%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($percentage == 5){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) VAT-5.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }elseif($percentage == 3){
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) AIT-3.00%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';
                        }else{
                            $result .= '<tr class="font-weight-bold" >
                                <td colspan="6" class="text-right" >(-) '. number_format($percentage,2) .'%:</td>
                                <td class="text-right" >'.number_format($master->vat_deduct,2).'</td>
                              </tr>';                 
                        }
                    }
                    $result .= '<tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >Paid Amount:</td>
                        <td class="text-right" >'.number_format($master->paid_amount,2).'</td>
                      </tr>
                      <tr class="font-weight-bold" >
                        <td colspan="6" class="text-right" >Due Amount:</td>
                        <td class="text-right" >'.number_format($master->due_amount,2).'</td>
                      </tr>'; 

                $result .= '</tbody>
            </table>
            <div class="col-md-12">
                <h5>Terms and Condition:</h5>
                <h6>1. Payment Option: '.$master->payment->payment.' </h6>
                <h6>2. Delivery Condition: '.$master->delivery->delivery.' </h6>
                <h6>3. If deduct any amount for VAT or TAX purpose, please attach the vat or tax copy with bill.</h6>
                <h6>4. Account Name: SOLVER</h6>
                <h6>5. Client has to provide its BIN no.</h6>
            </div>';
        return $result;
    }


    // vat tax document received function
    public function vat_tax_document_received(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $bill_no = $request->bill_no;
        $result = Bill_master::where('company_id', $company_id)->where('bill_no', $bill_no)->update(['vat_status'=>1, 'updated_at'=>Carbon::now()]);
        if ($result) {
            return 1;
        }else{
            return 0;
        }
    }




}
