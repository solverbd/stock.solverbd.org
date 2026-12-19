<?php

namespace App\Http\Controllers\AppsReport;

use App\Http\Controllers\Controller;
use App\Model\Client;
use App\Model\Quotation_request_master;
use Illuminate\Http\Request;
use Auth;

class RequestQuotationController extends Controller
{
    // request quotation report function
    public function quotationReport()
    {
        $company_id = Auth::user()->company_id;
        $data['quotations'] = Quotation_request_master::with('factory','user')->where('company_id',$company_id)->latest()->limit(100)->get();
        $data['factories'] = Client::where('company_id',$company_id)->orderby('company_name')->select('customer_id','company_name','location')->get();
        return view('apps_report.request_quotation_report',$data);        
    }

    // quotation details function
    public function quotationDetails($request_id)
    {
        $company_id = Auth::user()->company_id;
        $quotation = Quotation_request_master::with('factory','products')->where('company_id',$company_id)->where('request_id',$request_id)->first();
        $result = '<p class="font-weight-bold mb-0" >Request ID: '.$quotation->request_id.'</p>
        <p class="font-weight-bold mb-0" >Factory: '.strtoupper($quotation->factory->company_name).' ('.$quotation->factory->location.')</p>
        <p class="font-weight-bold mb-0" >Date & Time: '.date('F d, Y H:i:s', strtotime($quotation->created_at)).'</p>
        <p class="font-weight-bold mb-0" >Request By: '.ucwords($quotation->user->first_name).' '.ucwords($quotation->user->last_name).'</p>
        <p class="font-weight-bold mb-0" >Status: '.$quotation->status.'</p>
        <table class="table table-hover table-striped">
          <thead class="bg-primary text-center">
            <th class="align-middle" >SL</th>
            <th class="align-middle" >Product</th>
            <th class="align-middle" >Brand</th>
            <th class="align-middle" >Quantity</th>
            <th class="align-middle" >Unit Price</th>
            <th class="align-middle" >Total Price</th>
            <th class="align-middle" >Warranty</th>
          </thead>
          <tbody>';
            foreach ($quotation->products as $key => $product) {
                $result .= '<tr>
                    <td>'.++$key.'</td>
                    <td>';
                        $result .= '<p class="font-weight-bold">';
                        if ( $product->category_name == 'Inverter') {
                            $result .=  $product->category_name;                          
                        }elseif($product->sub_cat_name == $product->product_name){                        
                        }else{
                            $result .=  $product->sub_cat_name;
                        }
                        $result .= '</p><p>'; 
                        if( $product->name_type == 'Model'){
                            $result .= 'Model: '. $product->product_name;
                        }elseif( $product->name_type == 'Size'){
                            $result .= 'Size: '. $product->product_name;
                        }elseif( $product->name_type == 'Capacity'){
                            $result .= 'Capacity: '. $product->product_name;
                        }else{
                            $result .=  $product->product_name;
                        }
                        $result .= '</p>
                        <div  class="font-weight-bold">'.$product->description.'</div>
                    </td>
                    <td>'.$product->brand_name.'</td>
                    <td>'.$product->qty.'</td>
                    <td class="text-right pr-2" >'.number_format($product->unit_price,2).'</td>
                    <td class="text-right pr-2" >'.number_format($product->total_price,2).'</td>
                    <td>'.$product->warranty.'</td>
                </tr>';
            }
          $result .= '
          </tbody>
          <tfoot class="font-weight-bold" >
            <tr>
                <td colspan="5" class="text-right">Total Amount:</td>
                <td class="text-right pr-2" >'.number_format($quotation->total_amount,2).'</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" class="text-right">'. ucwords(str_replace("_"," ",$quotation->vat_type)) .' '. $quotation->vat .'% :</td>
                <td class="text-right pr-2" >'.number_format($quotation->vat_amount,2).'</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" class="text-right">Total Amount:</td>
                <td class="text-right pr-2" >'.number_format($quotation->grand_amount,2).'</td>
                <td></td>
            </tr>
          </tfoot>
        </table>';
        return $result;
    }

    // quotaiton request serch function
    // search by date and factory
    public function quotationSearch(Request  $request)
    {
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date), "Y-m-d");
        $company_id = Auth::user()->company_id;
        if(isset($request->date) && isset($request->factory_id)){
            $quotations = Quotation_request_master::with('factory','user')->where('company_id',$company_id)->whereBetween('created_at',[$from_date,$to_date])->where('customer_id',$request->factory_id)->latest()->get();
        }elseif(isset($request->date)){
            $quotations = Quotation_request_master::with('factory','user')->where('company_id',$company_id)->whereBetween('created_at',[$from_date,$to_date])->latest()->get();
        }elseif(isset($request->factory_id)){
            $quotations = Quotation_request_master::with('factory','user')->where('company_id',$company_id)->where('customer_id',$request->factory_id)->latest()->get();
        }else{
            $quotations = Quotation_request_master::with('factory','user')->where('company_id',$company_id)->latest()->limit(100)->get();
        }
        $result = '';
        foreach ($quotations as $key => $data) {
            $id = "'$data->request_id'";
            $result .= '<tr>              
                <td>'. ++$key .'</td>
                <td>'. $data->request_id .'</td>
                <td>'. date('M d, Y H:i:s', strtotime($data->created_at)) .'</td>
                <td>'. $data->factory->company_name .'</td>
                <td class="text-capitalize" >'. $data->user->first_name .' '. $data->user->last_name .'</td>
                <td class="text-right" >'. number_format($data->grand_amount,2) .' <br> ('. ucwords(str_replace("_"," ",$data->vat_type)) .' '. $data->vat .'% : '. number_format($data->vat_amount,2) .')</td>
                <td>
                <span class="p-1 mb-1 d-inline-block text-capitalize '. ($data->status == 'Completed'? 'bg-primary':'bg-info') .'" >'. $data->status .'</span>
                </td>
                <td>
                <i class="fa fa-eye btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  onclick="detailsf('.$id.')" title="Quotation Request Details" ></i>
                </td>
            </tr>';
        }
        return $result;
    }
}
