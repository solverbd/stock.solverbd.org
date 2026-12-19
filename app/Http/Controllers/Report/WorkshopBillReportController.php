<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Workshop_bill_master;
use App\Model\Supplier;
use App\Model\Client;
use Auth;

class WorkshopBillReportController extends Controller
{
    public function bill_report()
    {
      $company_id = Auth::user()->company_id;
        $data = [];
        $data['bill'] = Workshop_bill_master::where('company_id', $company_id)->where('count', date('Y-m'))->orderBy('created_at', 'desc')->get();
        $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        return view('report.workshop_bill_report', $data);
    }


    // workshop bill unlock funciton
    public function bill_unlock(Request $request)
    {     
        $company_id = Auth::user()->company_id;
        $workshop_bill_no = $request->bill_no;
        $result = Workshop_bill_master::where('company_id', $company_id)->where('workshop_bill_no', $workshop_bill_no)->where('paid_amount', 0)->update(['status'=>'open']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }


        // workshop bill unlock funciton
    public function bill_lock(Request $request)
    {     
        $company_id = Auth::user()->company_id;
        $workshop_bill_no = $request->bill_no;
        $result = Workshop_bill_master::where('company_id', $company_id)->where('workshop_bill_no', $workshop_bill_no)->update(['status'=>'locked']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }




        ///bill  details show function
    public function bill_show(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $bill_no = $request->bill_no;
        $master = Workshop_bill_master::with('details','products','requisition')->where('company_id', $company_id)->where('workshop_bill_no', $bill_no)->first();
        $result = '';
        $result .= '<div class="row" >
            <div class="col-md-8">
              <p class="pb-0 mb-0" >Bill No: '.$master->workshop_bill_no.'</p>
              <p class="pb-0 mb-0" >Invoice No: '.$master->invoice_no.'</p>
              <p class="pb-0 mb-0" >Workshop: '.$master->supplier->company_name.'</p>';
              if (isset($master->workshop_challan_no)) {
                $result .= '<p class="pb-0 mb-0" >Workshop Challan No : '.$master->workshop_challan_no.'</p>';
              }                            
            $result .= '</div>
            <div class="col-md-4">
              <p class="pb-0 mb-0" >Invoice Date: '.date('F d, Y',strtotime($master->invoice_date)).'</p>
              <p class="pb-0 mb-0" >Entry Date: '.$master->created_at->format('F d, Y').'</p>';
              if (isset($master->requisition)) {
                $result .= '<p class="pb-0 mb-0" >Requisition No: '.$master->requisition->req_id.'</p>';
              }             
            $result .= '</div>
            <div class="col-md-12">';
              if (isset($master->factory)) {
                $result .= '<p class="pb-0 mb-0" >Factory: '.$master->factory->company_name.'('.$master->factory->location.')</p>';
              } 
              if (isset($master->car)) {
                $result .= '<p class="pb-0 mb-0" >Car: '.$master->car->car_no.' - '.$master->car->car_name.'</p>';
              } 
              $result .= '<p class="pb-0 mb-0" >Note: '.$master->note.'</p>
            </div>
          </div>

          <table class="table table-hover table-striped">
            <thead class="text-center bg-primary" >
              <th>SL#</th>
              <th>Description</th>
              <th>Quantity</th>
              <th>Unit Cost</th>
              <th>Total Cost</th>
            </thead>
            <tbody>';
            if (count($master->details)>0) {
              foreach ($master->details as $key => $value) {
                $result .= '<tr>
                  <td>'.++$key.'</td>
                  <td>'.$value->description.'</td>
                  <td>'.$value->qty.'</td>
                  <td>'.number_format($value->unit_cost,2).'</td>
                  <td class="text-right mr-1" >'.number_format($value->total_cost,2).'</td>
                </tr>';
              }   
            }else {
              foreach ($master->products as $key => $value) {
                $result .= '<tr>
                  <td>'.++$key.'</td>
                  <td>'; 
                    if ( $value->product->category_name == 'Inverter') {
                      $result .=  $value->product->category_name.'<br> Capacity: '.$value->product->sub_cat_name.' </br>';                          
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
                    $result .= '<br>Brand: '.$value->product->brand_name.'
                  </td>
                  <td>'.$value->qty.'</td>
                  <td>'.number_format($value->unit_cost,2).'</td>
                  <td class="text-right mr-1" >'.number_format($value->total_cost,2).'</td>
                </tr>';
              }   
            }
                           
              $result .= '<tr>
                <td colspan="4" class="text-right font-weight-bold" >Total Amount:</td>
                <td class="font-weight-bold text-right mr-1" >'.number_format($master->sub_total,2).'</td>
              </tr>

              <tr>
                <td colspan="4" class="text-right font-weight-bold" >Discount:</td>
                <td class="font-weight-bold text-right mr-1" >'.number_format($master->discount,2).'</td>
              </tr>

              <tr>
                <td colspan="4" class="text-right font-weight-bold" >Net Amount:</td>
                <td class="font-weight-bold text-right mr-1" >'.number_format($master->net_amount,2).'</td>
              </tr>  
            </tbody>
          </table>';
        return $result;
    }



      // workshop bill search function
    public function bill_search(Request $request)
    {
        $company_id = Auth::user()->company_id;          
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($request->to_date. ' + 1 days'))),"Y-m-d");       

        if (isset($request->date) && isset($request->supplier_id) && isset($request->factory_id)) {
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->where('factory_id', $request->factory_id)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->date) && isset($request->supplier_id)) {       
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->date) && isset($request->factory_id)) {       
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->where('factory_id', $request->factory_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->date)) {       
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->latest()->get();
        }else if(isset($request->supplier_id)) {       
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->where('supplier_id', $request->supplier_id)->latest()->get();
        }else if(isset($request->factory_id)) {       
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->where('factory_id', $request->factory_id)->latest()->get();
        }else{          
          $bill = Workshop_bill_master::with('factory','supplier')->where('company_id',$company_id)->whereBetween('created_at', [$from_date, $to_date])->orderBy('created_at', 'desc')->get();
        }
        $result = '';
        foreach ($bill as $key => $data) {
          $result .= '<tr>              
            <td>'. ++$key .'</td>
            <td>'. $data->workshop_bill_no .'</td>
            <td>'. $data->invoice_no .'</td>
            <td>'. date('F d, Y', strtotime($data->invoice_date)) .'</td>
            <td>'. $data->supplier->company_name .'</td>
            <td>';
              if(isset($data->factory)){
                $result .= $data->factory->company_name;
              }
            $result .= '</td>
            <td>'. number_format($data->discount,2) .'</td>
            <td>'. number_format($data->net_amount,2) .'</td>
            <td>';
              if(isset($data->checked_by) && isset($data->approved_by)){
                $result .= '<span class="bg-primary text-white mr-1"   >Authorized</span>';
              }else if(isset($data->checked_by)){
                $result .= '<span class="bg-secondary text-white  mr-1" >Checked</span>';
              }else{
                $result .= '<span class="bg-danger text-white  mr-1" >Pending</span>';
              }

              if($data->status == 'open'){
                $result .= '<span class="bg-primary text-white  " >Unlocked</span>';
              }else{
                $result .= '<span class="bg-primary text-white  " >Locked</span>';                  
              }
              

            $result .= '</td>
            <td>
              <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="'. $data->workshop_bill_no .'"  style="font-size: 10px;" >Details</button>  

              <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="editf(id)" id="'. $data->workshop_bill_no .'"  style="font-size: 10px;" title="Edit" ><i class="fa fa-edit" ></i></button>';
              if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'locked'){
                $result .= '<button class="btn btn-sm btn-primary mt-1" title="Unlock the Bill" onclick="unlockf(id)" id="'.$data->workshop_bill_no.'" style="font-size: 10px;" >Unlock</button>';
              }
              if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'open'){
                $result .= '<button class="btn btn-sm mt-1 btn-primary" title="Lock the Bill" onclick="lockf(id)" id="'. $data->workshop_bill_no .'" style="font-size: 10px;" >Lock</button>';
              }

              $result .= ' <button class="btn btn-sm btn-primary mt-1" onclick="deletef(id)" id="'. $data->workshop_bill_no .'"  style="font-size: 10px;" title="Edit" ><i class="fa fa-trash" ></i></button>
            </td>
            </tr>';
        }
        return $result;     
    }


    // bill edit check function
    public function bill_edit_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $bill = Workshop_bill_master::where('company_id',$company_id)->where('workshop_bill_no', $request->bill_no)->first();
      if($bill->status == 'open'){
        return 1;
      }else{
        return 0;
      }
    }


}
