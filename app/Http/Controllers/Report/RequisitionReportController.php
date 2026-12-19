<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Requisition_master;
use App\Model\Requisition_detail;
use App\Model\Client;
use Auth;

class RequisitionReportController extends Controller
{

      /// requisition report function
    public function requisition_report()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['requisition'] = Requisition_master::with('factory')->where('company_id', $company_id)->where('count', date('Y-m'))->orderBy('created_at', 'desc')->get();
      return view('report.requisition_report', $data);
    }

      /// requisition detail function
    public function requisition_details($req_no)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Requisition_master::with('factory')->where('company_id', $company_id)->where('req_no', $req_no)->first();
      $data['details'] = Requisition_detail::where('company_id', $company_id)->where('req_no', $req_no)->get();
      return view('report.requisition_details', $data);
    }

      /// requsition check print available or not
    public function print_requsition_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $master = Requisition_master::with('factory')->where('company_id', $company_id)->where('req_no', $req_no)->first();
      if ($master->approved_by != null) {     
        if ($master->print < 3) {
          return 1;
        }elseif(Auth::user()->user_type == 'management'){
          return 1;
        }else{
          return 0;
        }
      }else{
        return 2;
      }  
    }


      ///print_quotation_count
    public function print_requisition_count(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $master = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->first();
      $print = ($master->print + 1);
      $result = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['print'=>$print]);
      return 1;
    }


        ///requisition details show function
    public function requisition_show(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $req_no = $request->req_no;
      $master = Requisition_master::with('factory','prepared')->where('company_id', $company_id)->where('req_no', $req_no)->first();
      $details = Requisition_detail::with('product')->where('company_id', $company_id)->where('req_no', $req_no)->get();
      $result = '<div class="row">
          <div class="col-md-6">
            <h5>Requisition No: '.$master->req_no.'</h5>
          </div>
          <div class="col-md-6 text-right">
            <h5>Date: '.$master->created_at->format('F d, Y').'</h5>
          </div>
          <div class="col-md-6">
            <h5 class="text-capitalize" >Requisition Type: '.str_replace('_', ' ', $master->requisition_type).' Requisition</h5>
          </div>
          <div class="col-md-6 text-right">
            <h5>Work Order/P.O.: '.$master->work_order_no.'</h5>
          </div>
        </div> 
        <h5>Factory: '.$master->factory->company_name.' ('.$master->factory->location.')</h5>
        <h5>Purpose: '.$master->purpose.'</h5>
        <h5>Prepared By: '.ucwords(strtolower($master->prepared->first_name)).' '.ucwords(strtolower($master->prepared->last_name)).'</h5>                        
        <table class="table table-hover table-striped">
          <thead  class="bg-primary text-center" >
            <th>SL</th>
            <th>Description</th>
            <th>Brand</th>
            <th>Quantity</th>
            <th>Unit Price <br> With Discount</th>
            <th>Discount</th>
            <th>Total Amount <br> Without Discount</th>
          </thead>
          <tbody>';
          foreach ($details as $key => $value) {
            $key = $key+1;
            $result .= '<tr>
              <td>'.$key.'</td>
              <td>';
                $result .= '<p class="font-weight-bold">';
                if ( $value->product->category_name == 'Inverter') {
                $result .=  $value->product->category_name;                          
                $result .=  '</br>Capacity: '.$value->product->sub_cat_name;                          
                }elseif($value->product->sub_cat_name == $value->product->product_name){ 
                    
                }else{
                  $result .=  $value->product->sub_cat_name;
                }
                $result .= '</p><p>'; 
                if( $value->product->name_type == 'Model'){
                  $result .= 'Model: '. $value->product->product_name;
                }elseif( $value->product->name_type == 'Size'){
                  $result .= 'Size: '. $value->product->product_name;
                }elseif( $value->product->name_type == 'Capacity'){
                  $result .= 'Capacity: '. $value->product->product_name;
                }else{
                  $result .=  $value->product->product_name;
                }
                $result .= '</p>
                <div  class="font-weight-bold">';
                $result .= $value->product->description;
                $result .= '</div>
              </td>
              <td>'.$value->product->brand_name.'</td>
              <td>'.$value->qty.' '.$value->product->product_unit.'</td>
              <td>'.number_format($value->unit_price,2).'</td>
              <td>'.number_format($value->discount,2).'</td>
              <td>'.number_format($value->total_price,2).'</td>
            </tr>';
          }
          $result .= '
            <tr class="font-weight-bold" >
              <td colspan="6" class="text-right" >Total Price:</td>
              <td>'.number_format($master->purchase_price,2).'</td>
            </tr>
            <tr class="font-weight-bold" >
              <td colspan="6" class="text-right" >Total Discount:</td>
              <td>'.number_format($master->total_discount,2).'</td>
            </tr>
          </tbody>
        </table>
        <p class="text-capitalize font-weight-bold p-1">Work Order:            
          <a href="/'.$master->work_order_image.'" target="_blank" class="bg-primary d-inline-block ml-2">Preview The Document</a>
        </p>';
      return $result;
    }


    /// requisition search function
    public function requisition_search(Request $request)
    {
      $company_id = Auth::user()->company_id;     
      $from_date = date_format(date_create($request->from_date),"Y-m-d");
      $to_date = date_format(date_create($request->to_date),"Y-m-d");       
      if (isset($request->date) && isset($request->factory_id)) {
        $factory_id = $request->factory_id;
        $master = Requisition_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
      }elseif(isset($request->date)){
        $master = Requisition_master::with('factory')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
      }elseif(isset($request->factory_id)){
        $factory_id = $request->factory_id;
        $master = Requisition_master::with('factory')->where('company_id',$company_id)->where('customer_id', $factory_id)->orderBy('created_at', 'desc')->get();
      }else{
        $master = Requisition_master::with('factory')->where('company_id',$company_id)->where('count', date('Y-m'))->orderBy('created_at', 'desc')->get();
      }      
      $result = '<table class="table table-hover table-bordered text-center " id="resultTable">
        <thead class="bg-primary text-center" >                 
          <th class="align-middle">SL#</th>
          <th class="align-middle">Requisition No</th>
          <th class="align-middle">Requisition Date</th>
          <th class="align-middle">Customer</th>
          <th class="align-middle">Work Order</th>
          <th class="align-middle">Total Price</th>                   
          <th class="align-middle">Status</th>                    
          <th class="align-middle">Action</th>  
        </thead>
        <tbody>';
          foreach ($master as $key => $data) {
            $result .= '<tr>              
              <td>'. ++$key .'</td>
              <td>'. $data->req_no .'</td>
              <td>'. $data->created_at->format('F d, Y') .'</td>
              <td>'. $data->factory->company_name .'</td>
              <td>'. $data->work_order_no .'</td>
              <td class="text-right">'. number_format($data->sales_price,2) .'</td>
              <td>';
                if(isset($data->checked_by) && isset($data->approved_by)){
                  $result .= '<span class="bg-primary text-white mr-1 mb-1" >Authorized</span>';
                }else if(isset($data->checked_by)){
                  $result .= '<span class="bg-secondary text-white mr-1 mb-1" >Checked</span>';
                }else{
                  $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                }

                if($data->edit_status == 'open'){
                  $result .= '<span class="bg-primary text-white" >Unlocked</span>';
                }else{
                  $result .= '<span class="bg-primary text-white" >Locked</span>';                  
                }

              $result .= '</td>
              <td class="pl-0 pr-0" >
                <button class="btn btn-sm btn-primary mt-1" onclick="requsition_printf(id)" id="'.$data->req_no.'" style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="'.$data->req_no.'"  style="font-size: 10px;" >Details</button>';

                if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'locked'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf(id)" id="'.$data->req_no.'"  title="Unlock the requisition" >Unlock</span>';
                }
                if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'open'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf(id)" id="'.$data->req_no.'"  title="Lock the requisition" >Lock</span>';
                }

              $result .= '</td>                                     
            </tr>';
          }

        $result .= '</tbody>
      </table>';
      return $result;      
    }


    /// requisition search function
    public function searchByPo(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $master = Requisition_master::with('factory')->where('company_id',$company_id)->where('work_order_no', $request->work_order)->orderBy('created_at', 'desc')->get();
      
      $result = '<table class="table table-hover table-bordered text-center " id="resultTable">
        <thead class="bg-primary text-center" >                 
          <th class="align-middle">SL#</th>
          <th class="align-middle">Requisition No</th>
          <th class="align-middle">Requisition Date</th>
          <th class="align-middle">Customer</th>
          <th class="align-middle">Work Order</th>
          <th class="align-middle">Total Price</th>                   
          <th class="align-middle">Status</th>                    
          <th class="align-middle">Action</th>  
        </thead>
        <tbody>';
          foreach ($master as $key => $data) {
            $result .= '<tr>              
              <td>'. ++$key .'</td>
              <td>'. $data->req_no .'</td>
              <td>'. $data->created_at->format('F d, Y') .'</td>
              <td>'. $data->factory->company_name .'</td>
              <td>'. $data->work_order_no .'</td>
              <td class="text-right">'. number_format($data->sales_price,2) .'</td>
              <td>';
                if(isset($data->checked_by) && isset($data->approved_by)){
                  $result .= '<span class="bg-primary text-white mr-1 mb-1" >Authorized</span>';
                }else if(isset($data->checked_by)){
                  $result .= '<span class="bg-secondary text-white mr-1 mb-1" >Checked</span>';
                }else{
                  $result .= '<span class="bg-danger text-white mr-1 mb-1" >Pending</span>';
                }

                if($data->edit_status == 'open'){
                  $result .= '<span class="bg-primary text-white" >Unlocked</span>';
                }else{
                  $result .= '<span class="bg-primary text-white" >Locked</span>';                  
                }

              $result .= '</td>
              <td class="pl-0 pr-0" >
                <button class="btn btn-sm btn-primary mt-1" onclick="requsition_printf(id)" id="'.$data->req_no.'" style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="'.$data->req_no.'"  style="font-size: 10px;" >Details</button>';

                if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'locked'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf(id)" id="'.$data->req_no.'"  title="Unlock the requisition" >Unlock</span>';
                }
                if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'open'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf(id)" id="'.$data->req_no.'"  title="Lock the requisition" >Lock</span>';
                }

              $result .= '</td>                                     
            </tr>';
          }

        $result .= '</tbody>
      </table>';
      return $result;      
    }

        // requisition unlock funciton
    public function requisition_unlock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $req_no = $request->req_no;
        $result = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['edit_status'=>'open']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }


        // requisition unlock funciton
    public function requisition_lock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $req_no = $request->req_no;
        $result = Requisition_master::where('company_id', $company_id)->where('req_no', $req_no)->update(['edit_status'=>'locked']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }





}
