<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Client;
use App\Model\Product_serial;
use App\Model\Workshop_challan_product_serial;
use App\Model\Workshop_product_receive_serial;
use App\Model\Bill_product_serial;
use Auth;
class RepairReportController extends Controller
{
    
    public function repair_stock_report()
    {
      $data = [];
      $company_id = Auth::user()->company_id;
      $data['purchase'] = Purchase_master::where('company_id', $company_id)->whereNotNull('customer_id')->where('count', date('Y-m'))->latest()->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name', 'asc')->get();
      return view('report.repair_report', $data); 
    }


    public function repair_stock_details($lot_no)
    {      
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $data['details'] = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      return view('report.repair_stock_details', $data);     

    }



    public function repair_details(Request $request)
    {      
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $details = Purchase_detail::with('product')->where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      $result = '';
      $result .= '<div class="col-md-5">
        <p class="font-weight-bold mb-0" >Lot No: '. $lot_no.' </p>
        <p class="font-weight-bold mb-0" >Gate Pass No: '. $master->supplier_invoice.' </p>
      </div>
      <div class="col-md-7">
        <p class="font-weight-bold mb-0" >Factory: '.$master->factory->company_name.' </p>
        <p class="font-weight-bold mb-0" >Gate Pass Date: '. date('F d, Y', strtotime($master->supplier_invoice_date)).' </p>
        <p class="font-weight-bold mb-0" >Stock in Date: '. date('F d, Y', strtotime($master->in_stock_date)).' </p>
      </div>
      <div class="col-md-12 mt-2">
        <table class="table table-hover table-striped table-bordered" >
          <thead class="bg-primary text-center" >
            <th class="align-middle" >SL</th>
            <th class="align-middle" >Product</th>
            <th class="align-middle" >Total Qty</th>
            <th class="align-middle" >Workshop Qty</th>
            <th class="align-middle" >Receive form Workshop</th>
            <th class="align-middle" >Product return to Factory</th>
          </thead>
          <tbody>';
            foreach ($details as $key => $value) {
                $serial = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->get();
                $workshop_challan = Workshop_challan_product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->sum('qty');
                $challan_no = Workshop_challan_product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->select('workshop_challan_no')->pluck('workshop_challan_no')->toArray();
                $workshop_challan_receive = Workshop_product_receive_serial::where('company_id', $company_id)->where('product_id', $value->product_id)->whereIn('workshop_challan_no',$challan_no)->sum('qty');
                $return_factory = Bill_product_serial::where('company_id', $company_id)->where('customer_id', $value->customer_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->sum('qty');
                $result .= '<tr>
                    <td>'.++$key.'</td>
                      <td>';
                        if ( $value->product->category_name == 'Inverter') {
                            $result .=  $value->product->category_name.'<br>';                          
                        }elseif($value->product->sub_cat_name == $value->product->product_name){                        
                        }else{
                            $result .=  $value->product->sub_cat_name.'<br>';
                        }

                        if( $value->product->name_type == 'Model'){
                            $result .= 'Model: '. $value->product->product_name;
                        }elseif( $value->product->name_type == 'Size'){
                            $result .= 'Size: '. $value->product->product_name;
                        }elseif( $value->product->name_type == 'Capacity'){
                            $result .= 'Capacity: '. $value->product->product_name;
                        }else{
                            $result .=  $value->product->product_name;
                        }
                          
                        $result .= '<div class="font-weight-bold" >'.$value->product->description.'</div>';

                        if(count($serial) > 1){
                            $result .= '<p class="font-weight-bold">Serial:';
                              foreach($serial as $keysl=>$serial_dd){
                                  if($serial_dd->product_sl != 'S0'){
                                      $result .= $serial_dd->product_sl;
                                      if (count($serial) == $keysl+1){
                                        
                                      }else{
                                      $result .= ', ';
                                      }
                                  }
                              }
                            $result .= '</p>';

                        }else{
                          foreach($serial as $keysl=>$serial_dd){
                            if($serial_dd->product_sl != 'S0'){
                              $result .= '<p class="font-weight-bold">Serial:'. $serial_dd->product_sl.'</p>';
                            }   
                          }
                        }
                      $result .= '</td>
                      <td>'.$value->qty.' '.$value->product->product_unit.'</td>
                      <td>'.$workshop_challan.' '.$value->product->product_unit.'</td>
                      <td>'.$workshop_challan_receive.' '.$value->product->product_unit.'</td>
                      <td>'.$return_factory.' '.$value->product->product_unit.'</td>
                </tr>';
            }
          $result .= '</tbody>
        </table>
     </div>';
      if (isset($master->invoice)) {
        $result .= '<div class="col-md-12">
          <label class="mb-0 font-weight-bold" >Gate Pass Document:</label>
          <a href="/'.$master->invoice.'" class="border-success p-1" target="_blank" title="Full View Gate Pass" >
            <img src="/'.$master->invoice.'" width="120px" height="60px" class="border-success border p-1" >
          </a>
        </div>';
      }

      return $result;
    }

    public function repair_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $input = $request->all();
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create($request->to_date),"Y-m-d");
      $result = '';
      if (isset($input['from_date']) && isset($input['customer_id'])) {
          $purchase = Purchase_master::where('company_id', $company_id)->whereBetween('supplier_invoice_date', [$from_date, $to_date])->where('customer_id', $input['customer_id'])->latest()->get();
          if (count($purchase) > 0) {
              foreach($purchase as $key=>$data){
                  $result .= '<tr>
                    <td class="align-middle text-center">'. ++$key .'</td>
                    <td class="align-middle text-center">'. $data->lot_no .'</td>
                    <td class="align-middle text-center">
                      <span class="font-weight-bold" >Gate Pass:</span> '. date('F d, Y', strtotime($data->supplier_invoice_date)).' <br>
                      <span class="font-weight-bold" >Stock In:</span>'. date('F d, Y', strtotime($data->in_stock_date)).' 
                    </td>
                    <td class="align-middle">'. $data->factory->company_name .'</td>
                    <td class="text-capitalize" >'. str_replace('_', ' ', $data->purchase_type) .'</td>
                    <td>';
                      if($data->checked == 0){
                        $result .= '<span class="bg-primary p-1" >Pending</span>';
                      }
                      else{
                        $result .= '<span class="bg-primary p-1" >Authorized</span>';
                      }                   
                    $result .= '</td>
                    <td>';
                      if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                      }
    
                      if(isset($data->checked_user) && $data->edit_status == 'lock' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                      }
    
                      $result .= '<span class="btn mt-1 btn-sm btn-primary" onclick="locationf(id)" id="'. $data->lot_no .'" data-bs-toggle="tooltip" data-bs-placement="top" title="Location Details"><i class="fa fa-map-marker"></i></span>
                      <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Print</button>
                      <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Details</button>
                    </td>
                  </tr>';
              }
          }else{
            $result .= '<tr>
                <th colspan="5" class="text-center" >Result Not Found!!!</th>
            </tr>';
          }
      }elseif (isset($input['customer_id'])) {
          $purchase = Purchase_master::where('company_id', $company_id)->where('customer_id', $input['customer_id'])->latest()->get();

          if (count($purchase) > 0) {
              foreach($purchase as $key=>$data){
                  $result .= '<tr>
                    <td class="align-middle text-center">'. ++$key .'</td>
                    <td class="align-middle text-center">'. $data->lot_no .'</td>
                    <td class="align-middle text-center">
                      <span class="font-weight-bold" >Gate Pass:</span> '. date('F d, Y', strtotime($data->supplier_invoice_date)).' <br>
                      <span class="font-weight-bold" >Stock In:</span>'. date('F d, Y', strtotime($data->in_stock_date)).' 
                    </td>
                    <td class="align-middle">'. $data->factory->company_name .'</td>
                    <td class="text-capitalize" >'. str_replace('_', ' ', $data->purchase_type) .'</td>
                    <td>';
                      if($data->checked == 0){
                        $result .= '<span class="bg-primary p-1" >Pending</span>';
                      }
                      else{
                        $result .= '<span class="bg-primary p-1" >Authorized</span>';
                      }                   
                    $result .= '</td>
                    <td>';
                      if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                      }
    
                      if(isset($data->checked_user) && $data->edit_status == 'lock' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                        $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                      }
    
                      $result .= '<span class="btn mt-1 btn-sm btn-primary" onclick="locationf(id)" id="'. $data->lot_no .'" data-bs-toggle="tooltip" data-bs-placement="top" title="Location Details"><i class="fa fa-map-marker"></i></span>

                      <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Print</button>
                      <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Details</button>
                    </td>
                  </tr>';
              }
          }else{
            $result .= '<tr>
                <th colspan="5" class="text-center" >Result Not Found!!!</th>
            </tr>';
          }
      }elseif (isset($input['from_date'])) {
          $purchase = Purchase_master::where('company_id', $company_id)->whereNotNull('customer_id')->whereBetween('supplier_invoice_date', [$from_date, $to_date])->latest()->get();
          if (count($purchase) > 0) {
            foreach($purchase as $key=>$data){
              $result .= '<tr>
                <td class="align-middle text-center">'. ++$key .'</td>
                <td class="align-middle text-center">'. $data->lot_no .'</td>
                <td class="align-middle text-center">
                  <span class="font-weight-bold" >Gate Pass:</span> '. date('F d, Y', strtotime($data->supplier_invoice_date)).' <br>
                  <span class="font-weight-bold" >Stock In:</span>'. date('F d, Y', strtotime($data->in_stock_date)).' 
                </td>
                <td class="align-middle">'. $data->factory->company_name .'</td>
                <td class="text-capitalize" >'. str_replace('_', ' ', $data->purchase_type) .'</td>
                <td>';
                  if($data->checked == 0){
                    $result .= '<span class="bg-primary p-1" >Pending</span>';
                  }
                  else{
                    $result .= '<span class="bg-primary p-1" >Authorized</span>';
                  }                   
                $result .= '</td>
                <td>';
                  if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                  }

                  if(isset($data->checked_user) && $data->edit_status == 'lock' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                  }

                  $result .= ' <span class="btn mt-1 btn-sm btn-primary" onclick="locationf(id)" id="'. $data->lot_no .'" data-bs-toggle="tooltip" data-bs-placement="top" title="Location Details"><i class="fa fa-map-marker"></i></span>

                  <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Print</button>
                  <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Details</button>
                </td>
              </tr>';
            }
          }else{
            $result .= '<tr>
              <th colspan="5" class="text-center" >Result Not Found!!!</th>
            </tr>';
          }
      }else{
          $purchase = Purchase_master::where('company_id', $company_id)->whereNotNull('customer_id')->where('count',date('Y-m'))->latest()->get();
          if (count($purchase) > 0) {
            foreach($purchase as $key=>$data){
              $result .= '<tr>
                <td class="align-middle text-center">'. ++$key .'</td>
                <td class="align-middle text-center">'. $data->lot_no .'</td>
                <td class="align-middle text-center">
                  <span class="font-weight-bold" >Gate Pass:</span> '. date('F d, Y', strtotime($data->supplier_invoice_date)).' <br>
                  <span class="font-weight-bold" >Stock In:</span>'. date('F d, Y', strtotime($data->in_stock_date)).' 
                </td>
                <td class="align-middle">'. $data->factory->company_name .'</td>
                <td class="text-capitalize" >'. str_replace('_', ' ', $data->purchase_type) .'</td>
                <td>';
                  if($data->checked == 0){
                    $result .= '<span class="bg-primary p-1" >Pending</span>';
                  }
                  else{
                    $result .= '<span class="bg-primary p-1" >Authorized</span>';
                  }                   
                $result .= '</td>
                <td>';
                  if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                  }

                  if(isset($data->checked_user) && $data->edit_status == 'lock' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                    $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                  }

                  $result .= '  
                  <span class="btn mt-1 btn-sm btn-primary" onclick="locationf(id)" id="'. $data->lot_no .'" data-bs-toggle="tooltip" data-bs-placement="top" title="Location Details"><i class="fa fa-map-marker"></i></span>
                  <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Print</button>
                  <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" >Details</button>
                </td>
              </tr>';
            }
        }else{
          $result .= '<tr>
            <th colspan="5" class="text-center" >Result Not Found!!!</th>
          </tr>';
        }
      }
      return $result;
    }

}
