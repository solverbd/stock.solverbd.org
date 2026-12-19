<?php

namespace App\Http\Controllers\Report;

use Auth;
use Toastr;
use DB;
use App\Model\Supplier;
use App\Model\Product_type;
use Illuminate\Http\Request;
use App\Model\Product_serial;
use App\Model\Location_detail;
use App\Model\Purchase_detail;
use App\Model\Purchase_master;
use App\Model\Product_view;
use App\Http\Controllers\Controller;
use App\Model\Foreign_purchase_detail;

class PurchaseReportController extends Controller
{
    
    /// invoice report
    public function invoice_report()
    {      
      $company_id = Auth::user()->company_id;
      if(Auth::user()->user_type == "management" || Auth::user()->user_type == "accountant"){
        $data['invoice'] = Purchase_master::where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('count', date('Y-m'))->latest()->get();
      }else{
        $data['invoice'] = Purchase_master::where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('purchase_type','!=','foreign')->where('count', date('Y-m'))->latest()->get();
      }
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['type'] = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
      return view('report.invoice_report',$data);
    }


          /// invoice product location
    public function invoice_product_location(Request $request)
    {      
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $location = Location_detail::with('product','warehouse')->where('company_id', $company_id)->where('lot_no', $lot_no)->where('qty' ,'>',0)->get();
      $result = '';
      foreach ($location as $key => $war) {            
        $result .= '<div class="row collapsed"  data-toggle="collapse" data-target="#collapseThree'.$key.'" aria-expanded="false" aria-controls="collapseThree" >
            <div class="col-md-3 p-2">
                '. $war->product->product_name .'
            </div>
            <div class="col-md-3 p-2">
                '. $war->warehouse->warehouse_name .'
            </div>
            <div class="col-md-3 p-2">
                '. $war->warehouse->address .'
            </div>
            <div class="col-md-3 p-2">
                '. $war->qty .'
            </div>
          </div>


          <div id="collapseThree'.$key.'" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
            <div class="card-body">';

                $result .= '<div class="row">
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

                $result .= '<div class="row">
                  <div class="col-md-3 p-2">
                    '. $war->room_no.'
                  </div>
                  <div class="col-md-3 p-2">';
                  if ($war->rack_no != null) {
                      $result .= $war->rack_no;
                  }else{
                      $result .= '--------';
                  }

                  $result .= '</div>
                  <div class="col-md-3 p-2">
                      '. $war->qty.'
                  </div>
                </div>';
              
              
            $result .= '</div>
          </div>';
      }
      return $result;
    }



    public function purchase_lock(Request $request)
    {
        $lot_no = $request->lot_no;
        $company_id = Auth::user()->company_id;
        $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['edit_status'=>'lock']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }

    public function purchase_unlock(Request $request)
    {
      $lot_no = $request->lot_no;
      $company_id = Auth::user()->company_id;
      $countdown_qty = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->sum('countdown_qty');
      $qty = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->sum('qty');
      if ($countdown_qty < $qty) {
        return 0;
      }else{
        Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['edit_status'=>'open']);
        return 1;
      }      
    }


    public function print_purchase_check(Request $request)
    {      
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      if ($master->checked == 1) {     
        if ($master->print < 3) {
          return 1;
        }else{
          return 0;
        }
      }else{
        return 2;
      }
    }





    public function purchase_print($lot_no)
    {      
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $data['details'] = Purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      return view('report.purchase_details', $data);
    }




    public function print_purchase_count(Request $request)
    {      
      $company_id = Auth::user()->company_id;
      $lot_no = $request->lot_no;
      $master = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $print = ($master->print + 1);
      $result = Purchase_master::where('company_id', $company_id)->where('lot_no', $lot_no)->update(['print'=>$print]);
      return 1;
    }




      // purchase details function
    public function purchase_details(Request $request)
    {
      $lot_no = $request->lot_no;
      $company_id = Auth::user()->company_id;
      $master = Purchase_master::with('supplier','purchase_employee')->where('company_id', $company_id)->where('lot_no', $lot_no)->first();
      $detail = Purchase_detail::with('product')->where('company_id', $company_id)->where('lot_no', $lot_no)->get();
      $result = '<div class="col-md-5">
          <p class="font-weight-bold mb-0" >Lot No: '.$master->lot_no.' </p>
          <p class="font-weight-bold mb-0" >Invoice No: '.$master->supplier_invoice.' </p>
          <p class="font-weight-bold mb-0" >Requisition No: '.$master->req_no.' </p>
          <p class="font-weight-bold mb-0" >Purchase By: '; 
            if (isset($master->purchase_employee)) {
              $result .= ucwords(strtolower($master->purchase_employee->first_name)).' '.ucwords(strtolower($master->purchase_employee->last_name));
            }else{
              $result .= '---';
            }
          $result .= ' </p>
        </div>
        <div class="col-md-7">
          <p class="font-weight-bold mb-0" >Supplier: '.$master->supplier->company_name.' </p>
          <p class="font-weight-bold mb-0" >Supplier Invoice Date: '. date('F d, Y', strtotime($master->supplier_invoice_date)) .' </p>
          <p class="font-weight-bold mb-0" >Stock in Date: '. date('F d, Y', strtotime($master->in_stock_date)) .' </p>
          <p class="font-weight-bold mb-0" >Payment Type: '. ucwords($master->payment_type) .' </p>
        </div>';        
        if ($master->purchase_type == 'foreign') {
          $result .= '<div class="col-md-5">
            <p class="font-weight-bold mb-0" >LC No: '.$master->lc_no.' </p>
            <p class="font-weight-bold mb-0" >C & F Agent: '.$master->cf_agent.' </p>
            <p class="font-weight-bold mb-0" >Currency Rate BDT: '.$master->currency_rate_bdt.' </p>
          </div>
          <div class="col-md-7">
            <p class="font-weight-bold mb-0" >Freight Cost: '.$master->fraight_cost.' </p>
            <p class="font-weight-bold mb-0" >Currency: '.$master->currency_info->currency.' ('.$master->currency_info->currency_symbol.') </p>
          </div>';
        }
        $result .= '<div class="col-md-12"> Note: '.$master->note.'</div>
        <div class="col-md-12">
          <table class="table table-hover table-striped table-bordered" >
            <thead class="bg-primary text-center" >
              <th class="align-middle" >SL</th>
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Qty</th>
              <th class="align-middle" >Remaining Qty</th>
              <th class="align-middle" >Unit Price</th>
              <th class="align-middle" >Actual Price</th>
              <th class="align-middle" >Total Amount</th>
            </thead>
            <tbody>';
              foreach ($detail as $key => $value) {
                $serial = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->get();
                if ($master->purchase_type == 'foreign') {
                  $foreign = Foreign_purchase_detail::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $value->product_id)->first();
                  $foreign_price = '<br>(Unit:'.$foreign->purchase_price.' '.$master->currency_info->currency_symbol.')<br>(Freight:'.$foreign->freight_cost_bdt.'BDT)';
                }else{
                  $foreign_price = '';
                }
                $result .= '<tr>
                  <td class="text-center" >'.++$key.'</td>
                  <td>';
                    if ($value->product->category_name == 'Inverter') {
                      $result .=  $value->product->category_name.'<br>'.
                      'Capacity: '.$value->product->sub_cat_name.'<br>';                        
                    }elseif($value->product->sub_cat_name == $value->product->product_name){                        
                    }else{
                      $result .=  $value->product->sub_cat_name.'<br>';
                    }
                    

                    if( $value->product->name_type == 'Model'){
                      $result .= 'Model: '. $value->product->product_name.'<br>';
                    }elseif( $value->product->name_type == 'Size'){
                      $result .= 'Size: '. $value->product->product_name.'<br>';
                    }elseif( $value->product->name_type == 'Capacity'){
                      $result .= 'Capacity: '. $value->product->product_name.'<br>';
                    }else{
                      $result .=  $value->product->product_name.'<br>';
                    }
                  
                    $result .= $value->product->description;
                    $result .= '<p class="font-weight-bold">Serial:';
                      foreach($serial as $keysl=>$serial_dd){
                        if($serial_dd->product_sl != 'S0'){
                          $result .= $serial_dd->product_sl; 
                          if ($keysl == count($serial)-1) {
                            $result .= '';
                          }else{
                            $result .= ', ';
                          }
                        }else{
                          $result .= " S0";
                          break;
                        }
                      }
                    $result .= '</p>
                  </td>
                  <td class="align-middle text-center" >'.$value->qty.' '.$value->product->product_unit.'</td>
                  <td class="align-middle text-center" >'.$value->countdown_qty.' '.$value->product->product_unit.'</td>
                  <td class="align-middle text-right pr-2" >'.number_format($value->purchase_price,2).''.$foreign_price.'</td>
                  <td class="align-middle text-right pr-2" >'.number_format($value->actual_price,2).'<br>(Other:'.number_format($value->other_cost,2).')</td>
                  <td class="align-middle text-right pr-2" >'.number_format($value->line_total,2).'</td>
                </tr>';
              }

            $result .= '<tr>
                <th colspan="6" class="text-right pr-2" >Total Amount: </th>
                <th class="text-right pr-1 font-weight-bold" >'.number_format($master->net_amount,2).'</th>
              </tr>             
              <tr>
                <th colspan="6" class="text-right pr-2" >Paid Amount: </th>
                <th class="text-right pr-1 font-weight-bold" >'.number_format($master->paid_amount,2).'</th>
              </tr>
              <tr>
                <th colspan="6" class="text-right pr-2" >Due Amount: </th>
                <th class="text-right pr-1 font-weight-bold" >'.number_format($master->due_amount,2).'</th>
              </tr>
              <tr>
                <th colspan="6" class="text-right pr-2" >Extra Payment Amount: </th>
                <th class="text-right pr-1 font-weight-bold" >'.number_format($master->over_payment,2).'</th>
              </tr>
              <tr>
                <th colspan="6" class="text-right pr-2" >Return Amount: </th>
                <th class="text-right pr-1 font-weight-bold" >'.number_format($master->return_amount,2).'</th>
              </tr>
            </tbody>
          </table>
      </div>';
      if (isset($master->invoice)) {
        $result .= '<div class="col-md-12">
            <label class="mb-0 font-weight-bold" >Purchase Invoice Document:</label>
            <a href="/'.$master->invoice.'" target="_blank" title="Full View Purchase Invoice" >
              <img src="/'.$master->invoice.'" width="120px" height="60px" class="border-success border p-1" >
            </a>
        </div>
        <div class="col-md-12">
          <div class="row text-dark">
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Stock in By</span>
                <br>
                <span class="d-inline-block text-uppercase">'.strtolower($master->stock_inby->first_name).' '.strtolower($master->stock_inby->last_name).'</span>
                <br>
                <span class="d-inline-block text-uppercase">'.$master->created_at->format('M d,Y h:i:s a').'</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Checked By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->checked_by)){ 
                    $result .= strtolower($master->checked_by->first_name).' '.strtolower($master->checked_by->last_name);
                  }
                $result .= '</span>
              </p>
            </div>
            <div class="col d-flex text-center">
              <p>
                <span class="border-bottom d-inline-block border-dark font-weight-bold" >Purchase By</span>
                <br>
                <span class="d-inline-block text-uppercase">';
                  if(isset($master->purchase_employee)){ 
                    $result .= strtolower($master->purchase_employee->first_name).' '.strtolower($master->purchase_employee->last_name);
                  }
                $result .= '</span>
              </p>
            </div>
          </div>
        </div>';
      }
      return $result;
    }



      // purchase report search function
    public function purchase_report_search(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($input['from_date']),"Y-m-d");
      $to_date = date_format(date_create($input['to_date']),"Y-m-d");
      $result = '';
      if(Auth::user()->user_type == "management" || Auth::user()->user_type == "accountant"){
        if ($input['stock_type'] == 'investment') {
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){          
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with('purchase')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }elseif($input['stock_type'] == 'regular'){
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with('purchase')->where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNotNull('supplier_id')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }else{
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with('purchase')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }
      }else{
        if ($input['stock_type'] == 'investment') {
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){          
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with(['purchase'=>function($query){
              $query->where('purchase_type','!=','foreign');
            }])->where('company_id', $company_id)->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }elseif($input['stock_type'] == 'regular'){
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with(['purchase'=>function($query){
              $query->where('purchase_type','!=','foreign');
            }])->where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNotNull('supplier_id')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }else{
          if ($input['search_type'] == 'supplier') {
            if (isset($input['date']) && isset($input['supplier_id'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif (isset($input['date'])) {
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->whereBetween('created_at',[$from_date, $to_date])->latest()->get();
            }elseif(isset($input['supplier_id'])){
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_id',$input['supplier_id'])->latest()->get();
            }else{
              $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where('count',date('Y-m'))->latest()->get();
            }        
          }elseif($input['search_type'] == 'product'){
            $productIds = Product_view::where('company_id', $company_id)->where('product_name', 'LIKE', '%'.$input['product'].'%')->orWhere('sub_cat_name', 'LIKE', '%'.$input['product'].'%')->select('product_id')->pluck('product_id')->toArray();       
            $lotIds = Purchase_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->select('lot_no')->pluck('lot_no')->toArray();
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where('lot_no',$lotIds)->latest()->get();
          }elseif($input['search_type'] == 'serial'){
            $serial = Product_serial::with(['purchase'=>function($query){
              $query->where('purchase_type','!=','foreign');
            }])->where('company_id', $company_id)->whereNotNull('supplier_id')->whereNull('customer_id')->where('product_sl', $input['product_serial'])->latest()->get();
          }elseif($input['search_type'] == 'invoice'){
            $purchase = Purchase_master::with('supplier')->where('company_id', $company_id)->where('purchase_type','!=','foreign')->whereNotNull('supplier_id')->whereNull('customer_id')->where('supplier_invoice', $input['invoice_no'])->orWhere('lot_no', $input['invoice_no'])->latest()->get();        
          }
        }
      }
      if ($input['search_type'] == 'serial') {
        foreach($serial as $key=>$data){
          if(isset($data->purchase)){                    
            $result .= '<tr>                      
              <td>'. ++$key .'</td>
              <td>'. $data->lot_no .'</td>
              <td>'. date('F d, Y', strtotime($data->purchase->in_stock_date)).'</td>
              <td>'. $data->purchase->supplier->company_name .'</td>
              <td>'. $data->purchase->req_no .'</td>
              <td>'. $data->purchase->net_amount .'</td>
              <td>';
                if($data->purchase->checked_user == null){
                  $result .= '<span class="bg-primary p-1" >Pending</span>';
                }
                else{
                  $result .= '<span class="bg-primary p-1" >Authorized</span>';
                }                   
              $result .= '</td>
              <td>';
                if(isset($data->purchase->checked_user) && $data->purchase->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                  $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                }

                if(isset($data->purchase->checked_user) && $data->purchase->edit_status == 'lock' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                  $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
                }

                $result .= '<i class="fa fa-map-marker btn mt-1 ml-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" title="Product location" onclick="locationf(id)" id="'. $data->lot_no .'" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-print" title="Invoice print" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-upload" title="Purchase details" onclick="uploadf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
              </td>              
            </tr>';
          }
        }
      }else{        
        foreach($purchase as $key=>$data){                    
          $result .= '<tr>                      
            <td>'. ++$key .'</td>
            <td>'. $data->lot_no .'</td>
            <td>'. date('F d, Y', strtotime($data->in_stock_date)) .'</td>
            <td>'. $data->supplier->company_name .'</td>
            <td>'. $data->req_no .'</td>
            <td>'. $data->net_amount .'</td>
            <td>';
              if($data->checked_user == null){
                $result .= '<span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Pending</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Authorized</span>';
              }
              if($data->edit_status == 'open'){
                $result .= '<span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Unlock</span>';
              }else{
                $result .= '<span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Locked</span>';
              }                   
            $result .= '</td>
            <td>';
              if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
              }
              if(isset($data->checked_user) && $data->edit_status == 'locked' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'){
                $result .= '<i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>';
              }
              $result .= '<i class="fa fa-map-marker btn mt-1 ml-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" title="Product location" onclick="locationf(id)" id="'. $data->lot_no .'" ></i>
              <i class="btn btn-sm btn-primary mt-1 fa fa-print" title="Invoice print" onclick="bill_printf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
              <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="detailsf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
              <i class="btn btn-sm btn-primary mt-1 fa fa-upload" title="Purchase details" onclick="uploadf(id)" id="'. $data->lot_no .'" style="font-size: 10px;" ></i>
            </td>              
          </tr>';
        }   
      }
      return $result;
    }
    
    
    
    
        // invoice upload function
    public function invoice_upload(Request $request)
    {
      $company_id = Auth::user()->company_id;
      if (isset($request->invoice_document) && isset($request->supplier_invoice_no)) {
        $image = $request->file('invoice_document');
        $file_name = $request->lot_no.'-'.str_random(4);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $file_name.'.'.$ext;
        $upload_path = "images/purchase_invoice/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          $store_m['invoice'] = $image_url;
          $store_m['supplier_invoice'] = $request->supplier_invoice_no;          
          Purchase_master::where('company_id',$company_id)->where('lot_no',$request->lot_no)->update($store_m);
          Toastr::success('Update Success.','Success');
          return back();
        }else{
          Toastr::warning('Update fail!!!','Fail');
          return back();
        }
      }else if(isset($request->invoice_document)) {
        $image = $request->file('invoice_document');
        $file_name = $request->lot_no.'-'.str_random(4);
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $file_name.'.'.$ext;
        $upload_path = "images/purchase_invoice/";
        $image_url = $upload_path.$image_full_name;
        $success = $image->move($upload_path,$image_full_name);
        if ($success) {
          $store_m['invoice'] = $image_url;         
          Purchase_master::where('company_id',$company_id)->where('lot_no',$request->lot_no)->update($store_m);
          Toastr::success('Update Success.','Success');
          return back();
        }else{
          Toastr::warning('Update fail!!!','Fail');
          return back();
        }
      }else if(isset($request->supplier_invoice_no)) {
        $store_m['supplier_invoice'] = $request->supplier_invoice_no;          
          Purchase_master::where('company_id',$company_id)->where('lot_no',$request->lot_no)->update($store_m);
          Toastr::success('Update Success.','Success');
          return back();
      }else{
        dd($request->all());
      }
    }

}
