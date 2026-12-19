<?php

namespace App\Http\Controllers\Report;

use Auth;
use view;
use Picqer;
use NumConvert;
use App\Model\Client;
use App\Model\Product;
use App\Model\Product_view;
use Illuminate\Http\Request;
use App\Model\Quotation_detail;
use App\Model\Quotation_master;
use App\Http\Controllers\Controller;
use App\Model\Quotation_manual_detail;
use App\Model\Quotation_request_master;
use Brian2694\Toastr\Facades\Toastr;

class QuotationReportController extends Controller
{
    // number to convert word 
    public function numberToWordConvert($number)
    {
        $my_number = $number;    
        if (($number < 0) || ($number > 999999999)) 
        { 
          throw new Exception("Number is out of range");
        } 
        $Kt = floor($number / 10000000); /* Koti */
        $number -= $Kt * 10000000;
        $Gn = floor($number / 100000);  /* lakh  */ 
        $number -= $Gn * 100000; 
        $kn = floor($number / 1000);     /* Thousands (kilo) */ 
        $number -= $kn * 1000; 
        $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
        $number -= $Hn * 100; 
        $Dn = floor($number / 10);       /* Tens (deca) */ 
        $n = $number % 10;               /* Ones */ 
    
        $res = "";    
        if ($Kt) 
        { 
          $res .= $this->numberToWordConvert($Kt) . " Koti "; 
        } 
        if ($Gn) 
        { 
          $res .= $this->numberToWordConvert($Gn) . " Lacs"; 
        } 
    
        if ($kn) 
        { 
          $res .= (empty($res) ? "" : " ") . 
          $this->numberToWordConvert($kn) . " Thousand"; 
        } 
    
        if ($Hn) 
        { 
          $res .= (empty($res) ? "" : " ") . 
          $this->numberToWordConvert($Hn) . " Hundred"; 
        } 
    
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
            "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
            "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
            "Nineteen"); 
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
            "Seventy", "Eigthy", "Ninety"); 
    
        if ($Dn || $n) 
        { 
          if (!empty($res)) 
          { 
            $res .= " and "; 
          } 
  
          if ($Dn < 2) { 
            $res .= $ones[$Dn * 10 + $n]; 
          }else 
          { 
            $res .= $tens[$Dn];     
            if ($n) 
            { 
              $res .= "-" . $ones[$n]; 
            } 
          } 
        } 
    
        if (empty($res)) 
        { 
          $res = "zero"; 
        } 
    
        return $res;
    }


    // quotation report
    public function quotation_report()
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = [];
      if (Auth::user()->user_type == 'management') {
        $data['quotation'] = Quotation_master::with('factory')->where('company_id', $company_id)->where('date',date('Y-m'))->latest()->get();
      }else{
        if (Auth::user()->user_type == 'manager') {
          $data['quotation'] = Quotation_master::with('factory')->where('company_id', $company_id)->where('date',date('Y-m'))->where('user_id',$user_id)->where('authorization_type','general')->latest()->get();
        }else{
          $data['quotation'] = Quotation_master::with('factory')->where('company_id', $company_id)->where('date',date('Y-m'))->where('user_id',$user_id)->where('authorization_type','general')->latest()->get();
        }
      }        
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      return view('report.quotation_report', $data);
    }


    // quotation detaisl
    public function quotation_details($qut_no)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['master'] = Quotation_master::with('factory')->where('company_id', $company_id)->where('qut_no', $qut_no)->first();
      $data['manual'] = Quotation_manual_detail::where('company_id', $company_id)->where('qut_no', $qut_no)->get();
      $quotation = Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $qut_no)->get();
      foreach($quotation as $key => $val){
        $data['details'][$key]['product_unit'] = $val->product->product_unit;
        $data['details'][$key]['product_name'] = $val->product->product_name;
        $data['details'][$key]['name_type'] = $val->product->name_type;
        $data['details'][$key]['description'] = $val->product->description;
        $data['details'][$key]['category_name'] = $val->product->category_name;
        $data['details'][$key]['sub_cat_name'] = $val->product->sub_cat_name;
        $data['details'][$key]['brand_name'] = $val->product->brand_name;
        $data['details'][$key]['unit_price'] = number_format($val->unit_price);
        $data['details'][$key]['qty'] = $val->qty;
        $data['details'][$key]['warranty'] = $val->warranty;
        $data['details'][$key]['total_price'] = number_format($val->total_price);
        if (count($data['manual'])>0) {
          $manual = Quotation_manual_detail::where('company_id', $company_id)->where('product_id', $val->product_id)->where('qut_no', $qut_no)->first();
          $data['details'][$key]['ml_type'] = $manual->type;
          $data['details'][$key]['ml_brand'] = $manual->brand;
          $data['details'][$key]['ml_model'] = $manual->model;
          $data['details'][$key]['ml_origin'] = $manual->origin;
          $data['details'][$key]['ml_description'] = $manual->description;
        }
      }
      $data['convert'] = $this->numberToWordConvert($data['master']->grand_amount);
      $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
      $data['barcode'] = $generator->getBarcode($qut_no,$generator::TYPE_CODE_128);
      return view('report.quotation_details', $data);
    }
    
    

    // quotation detaisl
    public function print_quotation_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $qut_no = $request->qut_no;
        $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->first();
        if ($master->authorized != null) {     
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


    //print_quotation_count
    public function print_quotation_count(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $qut_no = $request->qut_no;
      $master = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->first();
      $print = ($master->print + 1);
      $result = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->update(['print'=>$print]);
      return 1;
    }



    //quotation details show function
    public function quotation_show(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $qut_no = $request->qut_no;
      $master = Quotation_master::with('prepared','checked','author')->where('company_id', $company_id)->where('qut_no', $qut_no)->first();
      $details = Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $qut_no)->get();    
      if ($master->qut_format == 'merge_qty') { 
        $result = '<div class="row"><div class="col-md-12"><h5>Quotation No: '.$master->qut_no.'</h5>
        <h5>Customer: '.$master->factory->company_name.'</h5>
        <h5>Quotation Date: '.date('F d,Y', strtotime($master->qut_date)).'</h5>
        <h5 class="'.(!empty($master->request_id)? '':'d-none').'" >Request ID: '.$master->request_id.'</h5>
        <table class="table table-hover table-bg table-striped">
          <thead class="bg-primary text-center" >
            <th>SL#</th>
            <th>Description</th>
            <th>Warranty</th>
            <th>Quantity</th>
            <th>Total Amount</th>
          </thead>
          <tbody>';
            foreach ($details as $key => $value) {
              if ($value->qty>1) {
                $plural = 's';
              }else{
                $plural = '';
              }
              $result .= '<tr>
                <td>'.++$key.'</td>
                <td>';
                  $result .= '<p class="font-weight-bold">';
                  if ( $value->product->category_name == 'Inverter') {
                    $result .=  $value->product->category_name;                          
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
                  <p>Brand: '.$value->product->brand_name.'</P>
                </td>
                <td>'.$value->warranty.'</td>';
                if ($key == 1) {
                  $result .= '<td class="text-right align-middle" rowspan="'.count($details).'" >'. $master->format_qty .'</td>
                  <td class="text-right align-middle" rowspan="'.count($details).'" >'.number_format($master->total_amount,2).'</td>';
                }
              $result .= '</tr>';
            }
            $result .= '<tr class="font-weight-bold text-right" >
              <td colspan="4" class="text-right" >Total Amount:</td>
              <td>'.number_format($master->total_amount,2).'</td>
            </tr>

            <tr class="font-weight-bold text-right" >
              <td colspan="4" class="text-right" >Discount:</td>
              <td>'.number_format($master->discount,2).'</td>
            </tr>

            <tr class="font-weight-bold text-right" >
              <td colspan="4" class="text-right" >'.str_replace('_', ' ', $master->vat_type).'('.$master->vat.'%):</td>
              <td>'.number_format($master->vat_amount,2).'</td>
            </tr>
            <tr class="font-weight-bold text-right" >
              <td colspan="4" class="text-right" >Grand Total:</td>
              <td>'.number_format($master->grand_amount,2).'</td>
            </tr>
          </tbody>
        </table>
        <h5>Terms and Condition:</h5>
        <h6>1. Payment Option: '.$master->payment->payment.' </h6>
        <h6>2. Delivery Condition: '.$master->delivery->delivery.' </h6>
        <h6>3. Offer Validity: 15 days. </h6>
        <h6>4. Account Name: SOLVER </h6>
        <h6>5. Client has to provide its BIN no. </h6></div></div>
        <div class="row text-dark mt-3">
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Prepared By</span>
              <br>
              <span class="d-inline-block text-uppercase">'.strtolower($master->prepared->first_name).' '.strtolower($master->prepared->last_name).'</span>
              <br>
              <span class="d-inline-block text-uppercase">'.$master->created_at->format('M d,Y h:i:s a').'</span>
            </p>
          </div>
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Checked By</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if(isset($master->checked)){ 
                  $result .= strtolower($master->checked->first_name).' '.strtolower($master->checked->last_name);
                }
              $result .= '</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if ($master->checked_time) {
                  $result .= $master->checked_time->format('M d,Y h:i:s a');
                }
              $result .= '</span>
            </p>
          </div>
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Authorized By</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if(isset($master->author)){ 
                  $result .= strtolower($master->author->first_name).' '.strtolower($master->author->last_name);
                }
              $result .= '</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if ($master->approved_time) {
                  $result .= $master->approved_time->format('M d,Y h:i:s a');
                }
              $result .= '</span>
            </p>
          </div>
        </div>';
      }else{
        $result = '<div class="row"><div class="col-md-12 table-bg"><h5>Quotation No: '.$master->qut_no.'</h5>
        <h5>Customer: '.$master->factory->company_name.'</h5>
        <h5>Quotation Date: '.date('F d,Y', strtotime($master->qut_date)).'</h5>
        <h5 class="'.(!empty($master->request_id)? '':'d-none').'" >Request ID: '.$master->request_id.'</h5>
        <table class="table table-hover table-striped">
          <thead  class="bg-primary text-center" >
            <th>SL</th>
            <th>Description</th>
            <th>Warranty</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Total Amount</th>
          </thead>
          <tbody>';
            foreach ($details as $key => $value) {
              if ($value->qty>1) {
                $plural = 's';
              }else{
                $plural = '';
              }
              $key = $key+1;
              $result .= '<tr>
                <td>'.$key.'</td>
                <td>';
                  $result .= '<p class="font-weight-bold">';
                  if ( $value->product->category_name == 'Inverter') {
                    $result .=  $value->product->category_name;                          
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
                  <p>Brand: '.$value->product->brand_name.'</p>
                </td>
                <td>'.$value->warranty.'</td>
                <td>'.$value->qty.' '.$value->product->product_unit.$plural.'</td>
                <td class="text-right" >'.number_format($value->unit_price,2).'</td>
                <td class="text-right" >'.number_format($value->total_price,2).'</td>
              </tr>';
            }
            $result .= '<tr class="font-weight-bold text-right" >
              <td colspan="5" class="text-right" >Total Amount:</td>
              <td>'.number_format($master->total_amount,2).'</td>
            </tr>

            <tr class="font-weight-bold text-right" >
              <td colspan="5" class="text-right" >Discount:</td>
              <td>'.number_format($master->discount,2).'</td>
            </tr>

            <tr class="font-weight-bold text-right" >
              <td colspan="5" class="text-right" >'.str_replace('_', ' ', $master->vat_type).'('.$master->vat.'%):</td>
              <td>'.number_format($master->vat_amount,2).'</td>
            </tr>
            <tr class="font-weight-bold text-right" >
              <td colspan="5" class="text-right" >Grand Total:</td>
              <td>'.number_format($master->grand_amount,2).'</td>
            </tr>
          </tbody>
        </table>
        <h5>Terms and Condition:</h5>
        <h6>1. Payment Option: '.$master->payment->payment.' </h6>
        <h6>2. Delivery Condition: '.$master->delivery->delivery.' </h6>
        <h6>3. Offer Validity: 15 days. </h6>
        <h6>4. Account Name: SOLVER </h6>
        <h6>5. Client has to provide its BIN no. </h6></div></div>
        <div class="row text-dark mt-3">
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Prepared By</span>
              <br>
              <span class="d-inline-block text-uppercase">'.strtolower($master->prepared->first_name).' '.strtolower($master->prepared->last_name).'</span>
              <br>
              <span class="d-inline-block text-uppercase">'.$master->created_at->format('M d,Y h:i:s a').'</span>
            </p>
          </div>
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Checked By</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if(isset($master->checked)){ 
                  $result .= strtolower($master->checked->first_name).' '.strtolower($master->checked->last_name);
                }
              $result .= '</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if ($master->checked_time) {
                  $result .= $master->checked_time->format('M d,Y h:i:s a');
                }
              $result .= '</span>
            </p>
          </div>
          <div class="col d-flex text-center">
            <p>
              <span class="border-bottom d-inline-block border-dark font-weight-bold" >Authorized By</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if(isset($master->author)){ 
                  $result .= strtolower($master->author->first_name).' '.strtolower($master->author->last_name);
                }
              $result .= '</span>
              <br>
              <span class="d-inline-block text-uppercase">';
                if ($master->approved_time) {
                  $result .= $master->approved_time->format('M d,Y h:i:s a');
                }
              $result .= '</span>
            </p>
          </div>
        </div>';
      }
      return $result;
    }


    // quotation search function
    public function quotation_searchf(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $from_date = date_format(date_create($input['from_date']),"Y-m-d");
      $to_date = date_format(date_create($input['to_date']), 'Y-m-d');  
      $product = $input['product_txt']; 
      if (Auth::user()->user_type == 'management') {
        if (isset($input['date']) && isset($input['product']) && isset($input['factory_id'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->latest()->get();          
        }else if (isset($input['date']) && isset($input['product'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->latest()->get();          
        }else if (isset($input['date']) && isset($input['factory_id'])) {   
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereBetween('qut_date', [$from_date, $to_date])->latest()->get();          
        }else if (isset($input['product']) && isset($input['factory_id'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->latest()->get();          
        }else if (isset($input['date'])) {   
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from_date, $to_date])->latest()->get();          
        }else if (isset($input['product'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->latest()->get();          
        }else if(isset($input['factory_id'])) {    
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->latest()->get();      
        }else{  
          $from = date('Y-m-').'01';
          $to = date('Y-m-d');
          $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from, $to])->latest()->get();
        }
      }else {
        if (isset($input['date']) && isset($input['product']) && isset($input['factory_id'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') {            
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->latest()->get();          
          }else{            
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if (isset($input['date']) && isset($input['product'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->latest()->get();          
          }else{  
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if (isset($input['date']) && isset($input['factory_id'])) {   
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->latest()->get();          
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if (isset($input['product']) && isset($input['factory_id'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->where('authorization_type', 'general')->latest()->get();          
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->whereIn('qut_no',$quotationIds)->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if (isset($input['date'])) {   
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->latest()->get();          
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from_date, $to_date])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if (isset($input['product'])) {   
          $productIds = Product_view::where('company_id',$company_id)->where(function ($query) use($product){
            $query->where('product_name', 'LIKE', '%'.$product.'%')
              ->orWhere('sub_cat_name','LIKE','%'.$product.'%')
              ->orWhere('category_name','LIKE','%'.$product.'%');
          })->select('product_id')->pluck('product_id')->toArray();
          $quotationIds = Quotation_detail::where('company_id',$company_id)->whereIn('product_id',$productIds)->groupBy('qut_no')->select('qut_no')->pluck('qut_no')->toArray();
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->where('authorization_type', 'general')->latest()->get();          
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereIn('qut_no',$quotationIds)->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();          
          }
        }else if(isset($input['factory_id'])) {  
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') {   
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->where('authorization_type', 'general')->latest()->get();      
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->where('customer_id', $input['factory_id'])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();      
          }
        }else{  
          $from = date('Y-m-').'01';
          $to = date('Y-m-d');
          if (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'senior_manager') { 
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from, $to])->where('authorization_type', 'general')->latest()->get();
          }else{
            $master = Quotation_master::with('factory')->where('company_id',$company_id)->whereBetween('qut_date', [$from, $to])->where('authorization_type', 'general')->where('user_id',$user_id)->latest()->get();
          }
        }
      }
      $result = '<table class="table table-striped table-hover table-bordered text-center " id="resultTable">
        <thead class="bg-primary text-center" >                 
          <th class="align-middle px-1" >SL#</th>
          <th class="align-middle px-1" style="width: 60px;" >QTY No</th>
          <th class="align-middle px-1" >Date</th>
          <th class="align-middle px-1" >Factory</th>
          <th class="align-middle px-1" >Total <br> Amount</th>
          <th class="align-middle px-1" >Discount</th>
          <th class="align-middle px-1" >Vat</th>
          <th class="align-middle px-1" >Net <br> Amount</th>                    
          <th class="align-middle px-1" >Status</th>                    
          <th class="align-middle px-1" >Action</th> 
        </thead>
        <tbody>';
          foreach ($master as $key => $data) {
            $id = "'$data->qut_no'";
            $result .= '<tr>              
              <td class="px-1" >'. ++$key .'</td>
              <td class="px-1" >'. $data->qut_no .'</td>
              <td class="px-1" >'. date('F d,Y', strtotime($data->qut_date)) .'</td>
              <td class="px-1" >'. $data->factory->company_name .'</td>
              <td class="px-1" >'. number_format($data->total_amount,2) .'</td>
              <td class="px-1" >'. number_format($data->discount,2) .'</td>
              <td class="px-1" >'. $data->vat_amount .'('.$data->vat.'%)</td>
              <td class="px-1" >'. number_format($data->grand_amount,2) .'</td>
              <td class="px-1" >';
                if(isset($data->checked_by) && isset($data->authorized)){
                  $result .= '<span class="bg-primary text-white mb-1 mr-1" >Authorized</span>';
                }else if(isset($data->checked_by)){
                  $result .= '<span class="bg-secondary text-white mb-1 mr-1" >Checked</span>';
                }else{
                  $result .= '<span class="bg-danger text-white mb-1 mr-1" >Pending</span>';
                }
                  if($data->status == 'open'){
                  $result .= '<span class="bg-primary text-white" >Unlocked</span>';
                }else{
                  $result .= '<span class="bg-primary text-white" >Locked</span>';                  
                }                
              $result .= '</td>
              <td class="px-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="quotaion_printf('.$id.')" style="font-size: 10px;" title="Print the Quotation" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" title="Quotation Details" >Details</button>';
                if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'locked'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="unlockf('.$id.')"  title="Unlock the quotation" >Unlock</span>';
                }
                if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'open'){
                  $result .= '<span class="btn btn-sm btn-primary mt-1" onclick="lockf('.$id.')"  title="Lock the quotation" >Lock</span>';
                }
                if($data->request_id){
                  $rid = "'$data->qut_no,$data->request_id'";
                  $result .= '<i class="fa fa-upload btn-primary btn-sm" title="Click for file upload" onclick="documentUpload('.$rid.')"></i>';
                }
              $result .= '</td>
            </tr>';
          }
        $result .= '</tbody>
      </table>';         
      return $result;
    }


    // quotaion unlock funciton
    public function quotation_unlock(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $qut_no = $request->qut_no;
      $result = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->update(['status'=>'open']);
      if ($result) {
        return 1;
      }else{
        return 0;
      }
    }


    // quotaion unlock funciton
    public function quotation_lock(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $qut_no = $request->qut_no;
        $result = Quotation_master::where('company_id', $company_id)->where('qut_no', $qut_no)->update(['status'=>'locked']);
        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }

    // quotation document upload function
    public function documentUpload(Request $request)
    {
      $document = $request->file('document');
      $name = $request->qut_no.'-'.random_int(100,999).'.'.$document->getClientOriginalExtension();
    //   $path = "images/quotation/";
      $uploadPath = "../solverapps.solverbd.com/images/quotation/";
      $DBath = "images/quotation/".$name;
      $status = $document->move($uploadPath,$name);
      if ($status) {
        Quotation_request_master::where('company_id',Auth::user()->company_id)->where('request_id',$request->request_id)->update(['document' => $DBath, 'status' => 'Completed', 'updated_at' => now()]);
        Toastr::success('Quotation document upload success','Success');
        return back();
      }
      Toastr::warning('Quotation document upload fail','Fail!');
      return back();
    }



}
