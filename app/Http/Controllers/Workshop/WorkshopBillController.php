<?php

namespace App\Http\Controllers\Workshop;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Supplier;
use App\Model\Client;
use App\Model\Workshop_bill_master;
use App\Model\Workshop_bill_detail;
use App\Model\Workshop_bill_edit_master;
use App\Model\Workshop_bill_edit_detail;
use App\Model\Workshop_bill_delete_master;
use App\Model\Workshop_bill_delete_detail;
use App\Model\Workshop_challan_master;
use App\Model\Cash_req_purpose;
use App\Model\Workshop_bill_product_delete_detail;
use App\Model\Workshop_bill_product_detail;
use App\Model\Workshop_bill_product_detail_view;
use App\Model\Workshop_bill_product_edit_detail;
use App\Model\Workshop_challan_detail;
use App\Model\Product_type;
use App\Model\Product_view;
use App\Model\Archive_cash_requisition_master;
use App\Model\Product;
use App\Model\Car;
use Carbon\Carbon;
use Auth;
use Toastr;
use Session;

class WorkshopBillController extends Controller
{
       
          // bill create
    public function bill_create()
    {      
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['cars'] = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['purposes'] = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','office_expenses_requisition')->whereNotNull('name')->orderBy('name')->get();
      $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
      // $data['requisitions'] = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->where('status',0)->where('requisition_type','Individual')->select('req_id','company_id','emp_id')->get();
      return view('workshop.bill_create', $data);
    }


      // workshop invoice search function
    public function challan(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $supplier_id = $request->supplier_id;
      $invoice = Workshop_challan_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->get();
      $result = '';
      if (count($invoice) > 0) {
        $result .= '<option value="" >Select Challan No</option>';
        foreach ($invoice as $key => $value) {
          $result .= '<option value="'.$value->workshop_challan_no.'" >'.$value->workshop_challan_no.'</option>';
        }        
      }else{
        $result .= '<option value="" >Challan Not Found!!!</option>';
      }
      return $result;
    }



    public function store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all(); 
        $date = date('Y-m');
        $bill = Workshop_bill_master::where('company_id', $company_id)->where('count', $date)->count();
        $bill_d = Workshop_bill_delete_master::where('company_id', $company_id)->where('count', $date)->count();        
        $total = ($bill+$bill_d+1);
        $leng = strlen($total);
        if ($leng == 1) {
          $bill_no = date('Y').''.date('m').''.date('d').'0'.$total;            
        }else{
          $bill_no = date('Y').''.date('m').''.date('d').''.$total;
        }
        $data_m = array();
        $data_m['workshop_bill_no'] = $bill_no;
        $data_m['company_id'] = $company_id;
        $data_m['supplier_id'] = $data['supplier_id'];
        $data_m['bill_type'] = $data['bill_type'];
        $data_m['claim_to'] = $data['claim_to'];
        $data_m['car_id'] = $data['car_id'];
        $data_m['invoice_date'] = date_format(date_create($data['invoice_date']),"Y-m-d");
        $data_m['invoice_no'] = $data['invoice_no'];
        $data_m['purpose_type_id'] = $data['purpose_id'];
        $data_m['factory_id'] = $data['factory_id'];
        $data_m['workshop_challan_no'] = $data['workshop_challan_no'];
        // $data_m['req_id'] = $data['req_id'];
        $data_m['count'] = $date;
        if (isset($data['workshop_challan_no'])) {
          $data_m['sub_total'] = str_replace(",","",$data['workshop_sub_total']);
          $data_m['discount'] = str_replace(",","",$data['workshop_discount']);
          $data_m['net_amount'] = str_replace(",","",$data['workshop_net_amount']);
          $data_m['due_amount'] = str_replace(",","",$data['workshop_net_amount']);
          $data_m['paid_amount'] = 0;
        }else{
          $data_m['sub_total'] = str_replace(",","",$data['sub_total']);
          $data_m['discount'] = str_replace(",","",$data['discount']);
          $data_m['net_amount'] = str_replace(",","",$data['net_amount']);
          $data_m['due_amount'] = str_replace(",","",$data['net_amount']);
          $data_m['paid_amount'] = 0;
        }
        $data_m['note'] = $data['note'];
        $data_m['status'] = 'open';
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = Carbon::now();
        $result_m = Workshop_bill_master::insert($data_m);
        if ($result_m) {
          if (isset($data['workshop_challan_no'])) {
            foreach ($data['product_id'] as $key => $value) {
              if ($data['received_qty'][$key]>0) {
                $data_d = array();
                $data_d['workshop_bill_no'] = $bill_no;
                $data_d['company_id'] = $company_id;
                $data_d['invoice_no'] = $data['invoice_no'];;
                $data_d['product_id'] = $data['product_id'][$key];
                $data_d['qty'] = $data['received_qty'][$key];
                $data_d['unit_cost'] = str_replace(",","",$data['workshop_unit_cost'][$key]);
                $data_d['total_cost'] = str_replace(",","",$data['workshop_total_cost'][$key]);
                $data_d['created_at'] = Carbon::now();
                $result_d = Workshop_bill_product_detail::insert($data_d);
              } 
            }
          }else{
            foreach ($data['product_id'] as $key => $value) {
              $data_d = array();
              $data_d['workshop_bill_no'] = $bill_no;
              $data_d['company_id'] = $company_id;
              $data_d['invoice_no'] = $data['invoice_no'];;
              $data_d['product_id'] = $data['product_id'][$key];
              $data_d['qty'] = $data['received_qty'][$key];
              $data_d['unit_cost'] = str_replace(",","",$data['workshop_unit_cost'][$key]);
              $data_d['total_cost'] = str_replace(",","",$data['workshop_total_cost'][$key]);
              $data_d['created_at'] = Carbon::now();
              $result_d = Workshop_bill_product_detail::insert($data_d);
            }
          }
          if ($result_d) {
            $workshop_bill_cart = Session::get('workshop_bill_cart');
            unset($workshop_bill_cart);
            Session::put('workshop_bill_cart');
            Toastr::success('Bill saved successfully.','Success');
            return back();
          }else{
            Toastr::warning('Bill saved fail.','Fail');
            return back();
          }
        }else{
          Toastr::warning('Bill saved fail.','Fail');
          return back();  
        }
    }




          // workshop invoice search function
    public function edit($workshop_bill_no)
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $data['supplier'] = Supplier::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['cars'] = Car::where('company_id', $company_id)->orderBy('car_name')->get();
      $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
      $data['purposes'] = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','office_expenses_requisition')->whereNotNull('name')->orderBy('name')->get();
      $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
      $master = Workshop_bill_master::with('details','products')->where('company_id',$company_id)->where('workshop_bill_no',$workshop_bill_no)->first();
      $data['challan'] = Workshop_challan_master::where('company_id', $company_id)->where('supplier_id', $master->supplier_id)->get();
      // $data['requisitions'] = Archive_cash_requisition_master::with('employee')->where('company_id', $company_id)->where('status',0)->where('requisition_type','Individual')->select('req_id','company_id','emp_id')->get();
      $data['workshop_bill_no'] = $workshop_bill_no;

      $workshop_bill_edit_master = Session::get('workshop_bill_edit_master');
      $workshop_bill_edit_cart = Session::get('workshop_bill_edit_cart');
      if (!isset($workshop_bill_edit_master[$master->workshop_bill_no])){
        $workshop_bill_edit_master[$master->workshop_bill_no] = [
          'workshop_bill_no'=>$master->workshop_bill_no,
          'supplier_id'=>$master->supplier_id,
          'invoice_date'=>$master->invoice_date,
          'invoice_no'=>$master->invoice_no,
          'factory_id'=>$master->factory_id,
          // 'req_id'=>$master->req_id,
          'purpose_type_id'=>$master->purpose_type_id,
          'count'=>$master->date,
          'sub_total'=>$master->sub_total,
          'discount'=>$master->discount,
          'net_amount'=>$master->net_amount,
          'paid_amount'=>$master->paid_amount,
          'due_amount'=>$master->due_amount,
          'claim_to'=>$master->claim_to,
          'car_id'=>$master->car_id,
          'bill_type'=>$master->bill_type,
          'note'=>$master->note,
          'bad_debt'=>$master->bad_debt,
          'workshop_challan_no'=>$master->workshop_challan_no,
          'checked_by'=>$master->checked_by,
          'status'=>$master->status,
        ];
        Session::push('workshop_bill_edit_master', $workshop_bill_edit_master[$master->workshop_bill_no]);
        Session::put('workshop_bill_edit_master', $workshop_bill_edit_master);
        if (count($master->products)) {
          foreach ($master->products as $key => $value) {
            $product_id = $value->product_id;
            if (!isset($workshop_bill_edit_cart[$product_id])) {
              $workshop_bill_edit_cart[$product_id] = [
                'product_id'=>$product_id,
                'product_name'=>$value->product->product_name,
                'qty'=>$value->qty,
                'brand_id'=>$value->product->brand_id,
                'brand_name'=>$value->product->brand_name,
                'unit_price'=>$value->unit_cost,
                'line_total'=>$value->total_cost,                   
                'name_type'=>$value->product->name_type,
                'sub_cat_name'=>$value->product->sub_cat_name,
                'category_name'=>$value->product->category_name,
              ];
              Session::push('workshop_bill_edit_cart', $workshop_bill_edit_cart[$product_id]);
              Session::put('workshop_bill_edit_cart', $workshop_bill_edit_cart);
            }
          }
        }        
      }     
      
      return view('workshop.bill_edit',$data);
    }



    public function update(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $data = $request->all(); 
      $bill = Workshop_bill_master::with('details','products')->where('company_id', $company_id)->where('workshop_bill_no', $data['workshop_bill_no'])->first();
      if ($bill->status == 'open' && $bill->paid_amount == 0) {
        $edit_id = Workshop_bill_edit_master::max('edit_id')+1;
        $data_em = array();
        $data_em['edit_id'] = $edit_id;
        $data_em['workshop_bill_no'] = $bill->workshop_bill_no;
        $data_em['company_id'] = $bill->company_id;
        $data_em['supplier_id'] = $bill->supplier_id;
        $data_em['invoice_date'] = $bill->invoice_date;
        $data_em['invoice_no'] = $bill->invoice_no;
        $data_em['claim_to'] = $bill->claim_to;
        $data_em['car_id'] = $bill->car_id;
        $data_em['bill_type'] = $bill->bill_type;
        $data_em['factory_id'] = $bill->factory_id;
        $data_em['purpose_type_id'] = $bill->purpose_type_id;
        $data_em['workshop_challan_no'] = $bill->workshop_challan_no;
        $data_em['count'] = $bill->count;
        $data_em['sub_total'] = $bill->sub_total;
        $data_em['discount'] = $bill->discount;
        $data_em['net_amount'] = $bill->net_amount;
        $data_em['paid_amount'] = $bill->paid_amount;
        $data_em['due_amount'] = $bill->due_amount;
        $data_em['note'] = $bill->note;
        $data_em['bad_debt'] = $bill->bad_debt;
        $data_em['checked_by'] = $bill->checked_by;
        $data_em['approved_by'] = $bill->approved_by;
        $data_em['user_id'] = $bill->user_id;
        $data_em['edit_user'] = $user_id;
        $data_em['created_at'] = Carbon::now();
        $result_em = Workshop_bill_edit_master::insert($data_em);
        if (count($bill->details)>0) {
          foreach ($bill->details as $key => $value) {
            $data_ed = array();
            $data_ed['edit_id'] = $edit_id;
            $data_ed['id'] = $value->id;
            $data_ed['workshop_bill_no'] = $bill->workshop_bill_no;
            $data_ed['company_id'] = $bill->company_id;
            $data_ed['invoice_no'] = $bill->invoice_no;
            $data_ed['description'] = $value->description;
            $data_ed['unit_cost'] = $value->unit_cost;
            $data_ed['qty'] = $value->qty;
            $data_ed['total_cost'] = $value->total_cost;
            $data_ed['created_at'] = Carbon::now();
            $result_ed = Workshop_bill_edit_detail::insert($data_ed);
            $deleter = Workshop_bill_detail::where('company_id',$company_id)->where('workshop_bill_no', $data['workshop_bill_no'])->where('id',$value->id)->delete();
          }
        }else{
          foreach ($bill->products as $key => $value) {
            $data_ed = array();
            $data_ed['edit_id'] = $edit_id;
            $data_ed['workshop_bill_no'] = $bill->workshop_bill_no;
            $data_ed['company_id'] = $bill->company_id;
            $data_ed['invoice_no'] = $bill->invoice_no;
            $data_ed['product_id'] = $value->product_id;
            $data_ed['qty'] = $value->qty;
            $data_ed['unit_cost'] = $value->unit_cost;
            $data_ed['total_cost'] = $value->total_cost;
            $data_ed['created_at'] = Carbon::now();
            $result_ed = Workshop_bill_product_edit_detail::insert($data_ed);
            $deleter = Workshop_bill_product_detail::where('company_id',$company_id)->where('workshop_bill_no', $data['workshop_bill_no'])->where('product_id',$value->product_id)->delete();
          }
        }
        

          // workshop bill update section
        $data_m = array();
        $data_m['supplier_id'] = $data['supplier_id'];
        $data_m['invoice_date'] = date_format(date_create($data['invoice_date']),"Y-m-d");
        $data_m['invoice_no'] = $data['invoice_no'];      
        $data_m['factory_id'] = $data['factory_id'];
        $data_m['claim_to'] = $data['claim_to'];
        $data_m['car_id'] = $data['car_id'];
        $data_m['bill_type'] = $data['bill_type'];
        $data_m['purpose_type_id'] = $data['purpose_type_id'];
        $data_m['sub_total'] = $data['sub_total'];
        $data_m['workshop_challan_no'] = $data['workshop_challan_no'];
        // $data_m['req_id'] = $data['req_id'];
        if (isset($data['workshop_challan_no'])) {
          $data_m['sub_total'] = str_replace(",","",$data['workshop_sub_total']);
          $data_m['discount'] = str_replace(",","",$data['workshop_discount']);
          $data_m['net_amount'] = str_replace(",","",$data['workshop_net_amount']);
          $data_m['due_amount'] = str_replace(",","",$data['workshop_net_amount']);
          $data_m['paid_amount'] = 0;
        }else{
          $data_m['sub_total'] = str_replace(",","",$data['sub_total']);
          $data_m['discount'] = str_replace(",","",$data['discount']);
          $data_m['net_amount'] = str_replace(",","",$data['net_amount']);
          $data_m['due_amount'] = str_replace(",","",$data['net_amount']);
          $data_m['paid_amount'] = 0;
        }
        $data_m['note'] = $data['note'];
        $data_m['status'] = 'open';
        $data_m['checked_by'] = NULL;
        $data_m['approved_by'] = NULL;
        $data_m['user_id'] = $user_id;
        $data_m['updated_at'] = Carbon::now();
        $result_m = Workshop_bill_master::where('company_id',$company_id)->where('workshop_bill_no', $data['workshop_bill_no'])->update($data_m);

                if ($result_m) {
          if (isset($data['workshop_challan_no'])) {
            foreach ($data['product_id'] as $key => $value) {
              if ($data['received_qty'][$key]>0) {
                $data_d = array();
                $data_d['workshop_bill_no'] = $data['workshop_bill_no'];
                $data_d['company_id'] = $company_id;
                $data_d['invoice_no'] = $data['invoice_no'];;
                $data_d['product_id'] = $data['product_id'][$key];
                $data_d['qty'] = $data['received_qty'][$key];
                $data_d['unit_cost'] = str_replace(",","",$data['workshop_unit_cost'][$key]);
                $data_d['total_cost'] = str_replace(",","",$data['workshop_total_cost'][$key]);
                $data_d['created_at'] = Carbon::now();
                $result_d = Workshop_bill_product_detail::insert($data_d);
              } 
            }
          }else{
            foreach ($data['product_id'] as $key => $value) {
              $data_d = array();
              $data_d['workshop_bill_no'] = $data['workshop_bill_no'];
              $data_d['company_id'] = $company_id;
              $data_d['invoice_no'] = $data['invoice_no'];;
              $data_d['product_id'] = $data['product_id'][$key];
              $data_d['qty'] = $data['received_qty'][$key];
              $data_d['unit_cost'] = str_replace(",","",$data['workshop_unit_cost'][$key]);
              $data_d['total_cost'] = str_replace(",","",$data['workshop_total_cost'][$key]);
              $data_d['created_at'] = Carbon::now();
              $result_d = Workshop_bill_product_detail::insert($data_d);
            }
          }
          if ($result_d) {
            $workshop_bill_edit_cart = Session::get('workshop_bill_edit_cart');
            unset($workshop_bill_edit_cart);
            Session::put('workshop_bill_edit_cart');
            $workshop_bill_edit_master = Session::get('workshop_bill_edit_master');
            unset($workshop_bill_edit_master);
            Session::put('workshop_bill_edit_master');
            Toastr::success('Bill has benn updated successfully.','Success');
            return redirect()->route('report.workshop-bill-report');
          }else{
            Toastr::warning('Bill has benn updated fail.','Fail');
            return back();
          }
        }else{
          Toastr::warning('Bill saved fail.','Fail');
          return back();  
        }

      }else{
        Toastr::warning('Oops!!! This bill is authorized','Fail');
        return back();
      }

    }


    // workshop bill delete function
    public function delete(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $workshop_bill_no = $request->bill_no; 
      $bill = Workshop_bill_master::with('details','products')->where('company_id', $company_id)->where('workshop_bill_no', $workshop_bill_no)->first();
      if ($bill->status == 'open' && $bill->paid_amount == 0 ) {
        $data_em = array();
        $data_em['workshop_bill_no'] = $bill->workshop_bill_no;
        $data_em['company_id'] = $bill->company_id;
        $data_em['supplier_id'] = $bill->supplier_id;
        $data_em['invoice_date'] = $bill->invoice_date;
        $data_em['invoice_no'] = $bill->invoice_no;
        $data_em['factory_id'] = $bill->factory_id;
        $data_em['claim_to'] = $bill->claim_to;
        $data_em['car_id'] = $bill->car_id;
        $data_em['bill_type'] = $bill->bill_type;
        $data_em['workshop_challan_no'] = $bill->workshop_challan_no;
        $data_em['purpose_type_id'] = $bill->purpose_type_id;
        $data_em['count'] = $bill->count;
        $data_em['sub_total'] = $bill->sub_total;
        $data_em['discount'] = $bill->discount;
        $data_em['net_amount'] = $bill->net_amount;
        $data_em['paid_amount'] = $bill->paid_amount;
        $data_em['due_amount'] = $bill->due_amount;
        $data_em['note'] = $bill->note;
        $data_em['bad_debt'] = $bill->bad_debt;
        $data_em['checked_by'] = $bill->checked_by;
        $data_em['approved_by'] = $bill->approved_by;
        $data_em['user_id'] = $bill->user_id;
        $data_em['delete_user'] = $user_id;
        $data_em['created_at'] = Carbon::now();
        $result_em = Workshop_bill_delete_master::insert($data_em);        
        
        if (count($bill->details)>0) {
          foreach ($bill->details as $key => $value) {
            $data_ed = array();         
            $data_ed['id'] = $value->id;
            $data_ed['workshop_bill_no'] = $bill->workshop_bill_no;
            $data_ed['company_id'] = $bill->company_id;
            $data_ed['invoice_no'] = $bill->invoice_no;
            $data_ed['description'] = $value->description;
            $data_ed['unit_cost'] = $value->unit_cost;
            $data_ed['qty'] = $value->qty;
            $data_ed['total_cost'] = $value->total_cost;
            $data_ed['created_at'] = Carbon::now();
            $result_ed = Workshop_bill_delete_detail::insert($data_ed);
            $deleter = Workshop_bill_detail::where('company_id',$company_id)->where('workshop_bill_no', $workshop_bill_no)->where('id',$value->id)->delete();
          }
        }else{
          foreach ($bill->products as $key => $value) {
            $data_ed = array();
            $data_ed['workshop_bill_no'] = $bill->workshop_bill_no;
            $data_ed['company_id'] = $bill->company_id;
            $data_ed['invoice_no'] = $bill->invoice_no;
            $data_ed['product_id'] = $value->product_id;
            $data_ed['qty'] = $value->qty;
            $data_ed['unit_cost'] = $value->unit_cost;
            $data_ed['total_cost'] = $value->total_cost;
            $data_ed['created_at'] = Carbon::now();
            $result_ed = Workshop_bill_product_delete_detail::insert($data_ed);
            $deleter = Workshop_bill_product_detail::where('company_id',$company_id)->where('workshop_bill_no', $bill->workshop_bill_no)->where('product_id',$value->product_id)->delete();
          }
        }
        $result_m = Workshop_bill_master::where('company_id',$company_id)->where('workshop_bill_no', $workshop_bill_no)->delete();
        if ($result_m) {
          return 1;
        }else{
          return 0;
        }
      }else{
        return 2;
      }
    }


    // challan product
  public function challan_product(Request $request)
  {
    $workshop_challan_no = $request->workshop_challan_no;
    $company_id = Auth::user()->company_id;
    $products = Workshop_challan_detail::with('productv')->where('workshop_challan_no', $workshop_challan_no)->get();
    $result = '';
    foreach ($products as $key => $pro) {
      $id = "'$pro->product_id'";
      if(isset($request->workshop_bill_no)){
        $previous_qty = Workshop_bill_product_detail_view::where('workshop_challan_no',$workshop_challan_no)->where('workshop_bill_no','!=',$request->workshop_bill_no)->where('product_id',$pro->product_id)->sum('qty');
        $prod = Workshop_bill_product_detail::where('workshop_bill_no',$request->workshop_bill_no)->where('product_id',$pro->product_id)->first();
        $unit_cost = $prod->unit_cost;
        $total_cost = $prod->total_cost;

      }else{
        $previous_qty = Workshop_bill_product_detail_view::where('workshop_challan_no',$workshop_challan_no)->where('product_id',$pro->product_id)->sum('qty');
        $unit_cost = 0;
        $total_cost = 0;
      }
      $received_qty = $pro->received_qty-$previous_qty;
      $result .= '<tr>
        <td class="py-0 align-middle" >';
          if ( $pro->productv->category_name == 'Inverter') {
            $result .=  $pro->productv->category_name.'<br> Capacity: '.$pro->productv->sub_cat_name.' </br>';                          
          }elseif($pro->productv->sub_cat_name == $pro->productv->product_name){                        
          }else{
            $result .=  $pro->productv->sub_cat_name.'<br>';
          }           

          if( $pro->productv->name_type == 'Model'){
            $result .= 'Model: '. $pro->productv->product_name;
          }elseif( $pro->productv->name_type == 'Size'){
            $result .= 'Size: '. $pro->productv->product_name;
          }elseif( $pro->productv->name_type == 'Capacity'){
            $result .= 'Capacity: '. $pro->productv->product_name;
          }else{
            $result .=  $pro->productv->product_name;
          }
          $result .= '<br>Brand: '.$pro->productv->brand_name; 

        $result .= '</td>
        <td class="py-0 align-middle"  > '.$pro->qty.' </td>
        <td class="py-0 align-middle"  > '.$previous_qty.' </td>
        <td class="py-0 align-middle" > 
          '.$received_qty.' 
          <input type="hidden" name="received_qty[]" class="form-control received_qty'.$pro->product_id.'" value="'.$received_qty.'"  >
          <input type="hidden" name="product_id[]" class="form-control product_id product_id'.$pro->product_id.'" value="'.$pro->product_id.'"  >
        </td>
        <td class="py-0 align-middle" >';
          if ($received_qty>0) {
            $result .= '<input type="text" name="workshop_unit_cost[]" class="form-control text-right workshop_unit_cost'.$pro->product_id.'" onkeyup="workshop_unit_costf('.$id.')" value="'.number_format($unit_cost,2).'" onclick="this.select()" autocomplete="off" >';
          }else{
            $result .= '<input type="text" name="workshop_unit_cost[]" class="form-control text-right workshop_unit_cost'.$pro->product_id.'" readonly="true" value="0" onclick="this.select()" autocomplete="off" >';
          }
        $result .= '</td>
        <td class="py-0 align-middle" >
        <input type="text" name="workshop_total_cost[]" class="form-control workshop_total_cost text-right workshop_total_cost'.$pro->product_id.'" value="'.number_format($total_cost,2).'" readonly="true" autocomplete="off" >
        </td>
      </tr>';
    }
    $master = Workshop_challan_master::where('company_id', $company_id)->where('workshop_challan_no',$workshop_challan_no)->first();
    $data = array(
      'products'=>$result,
      'factory_id' => $master->factory_id,
    );
    if ($request->form_type == 'new') {
      $workshop_bill_edit_cart = Session::get('workshop_bill_edit_cart');
      unset($workshop_bill_edit_cart);
      Session::put('workshop_bill_edit_cart');
      $workshop_bill_edit_master = Session::get('workshop_bill_edit_master');
      unset($workshop_bill_edit_master);
      Session::put('workshop_bill_edit_master');
    }else{
      $workshop_bill_cart = Session::get('workshop_bill_cart');
      unset($workshop_bill_cart);
      Session::put('workshop_bill_cart');
    }
    return json_encode($data);
  }


  // bill number check function
  public function bill_check(Request $request)
  {
    $supplier_id = $request->supplier_id;
    $workshop_challan_no = $request->workshop_challan_no;
    $invoice_no = $request->invoice_no;
    $company_id = Auth::user()->company_id;
    if (isset($request->workshop_bill_no)) {
      $check = Workshop_bill_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('workshop_challan_no', $workshop_challan_no)->where('workshop_bill_no','!=',$request->workshop_bill_no)->where('invoice_no', $invoice_no)->first();
    }else{
      $check = Workshop_bill_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('workshop_challan_no', $workshop_challan_no)->where('invoice_no', $invoice_no)->first();
    }
    if ($check) {
      return 0;
    }else{
      return 1;
    }
  }


    // brand product
    public function search_product(Request $request)
    {        
      $company_id = Auth::user()->company_id;
      $sub_category_id = $request->sub_category_id;
      $brand_id = $request->brand_id;
      $data = Product_view::where('company_id', $company_id)->where('sub_cat_id', $sub_category_id)->where('brand_id', $brand_id)->get(); 
      $result = '';
      if (count($data) > 0) {
        foreach ($data as $key => $product) {
          $result .= '<tr>  
            <td>
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$product->product_id.'" readonly="true">                     
              <input type="hidden" class="form-control product_name'.$product->product_id.'" name="product_name[]" value="'.$product->product_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_name'.$product->product_id.'" name="brand_name[]" value="'.$product->brand_name.'" readonly="true"> 
              <input type="hidden" class="form-control brand_id'.$product->product_id.'" name="brand_id[]" value="'.$product->brand_id.'" readonly="true"> 
              <input type="hidden" class="form-control name_type'.$product->product_id.'" name="name_type[]" value="'.$product->name_type.'" readonly="true"> 
              <input type="hidden" class="form-control category_name'.$product->product_id.'" name="category_name[]" value="'.$product->category_name.'" readonly="true"> 
              <input type="hidden" class="form-control sub_cat_name'.$product->product_id.'" name="sub_cat_name[]" value="'.$product->sub_cat_name.'" readonly="true"> ';
              if ($product->category_name == 'Inverter') {
                $result .= $product->category_name.'<br>';                        
              }else{
                $result .= $product->sub_cat_name.'<br>';
              }                      

              if($product->name_type == 'Model'){
                    $result .= 'Model: '.$product->product_name;
              }                          
              elseif($product->name_type == 'Size'){
                $result .= 'Size: '.$product->product_name;
              }                          
              elseif($product->name_type == 'Capacity'){
                $result .= 'Capacity: '.$product->product_name;
              }
                  
              else{
                $result .= $product->product_name;
              }

              $result .= '                       
            </td>
            <td>
              <span>'.$product->brand_name.'</span>                       
            </td>

            <td>
              <input type="text" class="form-control text-right qty buy_qty'.$product->product_id.'" name="qty[]" value="0" onkeyup="buy_qtyf(id)"  id="'.$product->product_id.'" onClick="this.select();" autocomplete="off" >
            </td>

            <td>
              <input type="text" class="form-control text-right buy_price buy_price'.$product->product_id.'" name="unit_price[]" value="0" onkeyup="buy_pricef(id)" id="'.$product->product_id.'" onClick="this.select();"  autocomplete="off" >
            </td>

            <td>
              <input type="text" name="line_total[]" value="0" class="form-control text-right line_total'.$product->product_id.'" readonly="true">
            </td> 
          </tr>';
        }            
      }else{
        $result .= '<tr><td colspan="8">Result empty!!!</td></tr>';
      }
      return $result;
    }



    ///product add cart function
    public function product_add_cart(Request $request)
    {
      $data = $request->all();
      $result = '';
      if ($data['form_type'] == 'edit') {
        foreach ($data['product_id'] as $key => $product) {
          if ($data['qty'][$key] > 0) {                            
            $workshop_bill_edit_cart = Session::get('workshop_bill_edit_cart');
            $product_id = $data['product_id'][$key];
            if (isset($workshop_bill_edit_cart[$product_id])) {
                
            }else{
              $workshop_bill_edit_cart[$product_id] = [
                'product_id'=>$data['product_id'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'unit_price'=>$data['unit_price'][$key],
                'line_total'=>$data['line_total'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
              ];

              Session::push('workshop_bill_edit_cart', $workshop_bill_edit_cart[$product_id]);
              Session::put('workshop_bill_edit_cart', $workshop_bill_edit_cart);

              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " >                
                  <td>
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                    <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                    <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                    <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true">';
                    if ( $data['category_name'][$key] == 'Inverter') {
                      $result .=  $data['category_name'][$key].'<br>';                          
                    }else{
                      $result .=  $data['sub_cat_name'][$key].'<br>';
                    }                    

                    if( $data['name_type'][$key] == 'Model'){
                      $result .= 'Model: '. $data['product_name'][$key];
                    }elseif( $data['name_type'][$key] == 'Size'){
                      $result .= 'Size: '. $data['product_name'][$key];
                    }elseif( $data['name_type'][$key] == 'Capacity'){
                      $result .= 'Capacity: '. $data['product_name'][$key];
                    }else{
                      $result .=  $data['product_name'][$key];
                    }
                                           
                  $result .= '</td>
                  <td>
                    <span>'.$data['brand_name'][$key].'</span>                       
                  </td>

                  <td>
                    <input type="text" class="form-control text-right" name="received_qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                  </td>

                  <td>
                    <input type="text" class="form-control text-right" name="workshop_unit_cost[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                  </td>

                  <td>
                    <input type="text" name="workshop_total_cost[]" value="'.$data['line_total'][$key].'" class="form-control line_total text-right" readonly="true">
                  </td>

                  <td>
                    <i class="btn btn-sm btn-primary fa fa-edit " onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Product edit" ></i>
                  </td>
              </tr>';
              return $result;
            }
          }
        }
      }else{            
        foreach ($data['product_id'] as $key => $product) {
          if ($data['qty'][$key] > 0) {                            
            $workshop_bill_cart = Session::get('workshop_bill_cart');
            $product_id = $data['product_id'][$key];
            if (isset($workshop_bill_cart[$product_id])) {
                
            }else{
              $workshop_bill_cart[$product_id] = [
                'product_id'=>$data['product_id'][$key],
                'product_name'=>$data['product_name'][$key],
                'qty'=>$data['qty'][$key],
                'brand_id'=>$data['brand_id'][$key],
                'brand_name'=>$data['brand_name'][$key],
                'unit_price'=>$data['unit_price'][$key],
                'line_total'=>$data['line_total'][$key],
                'name_type'=>$data['name_type'][$key],
                'sub_cat_name'=>$data['sub_cat_name'][$key],
                'category_name'=>$data['category_name'][$key],
              ];

              Session::push('workshop_bill_cart', $workshop_bill_cart[$product_id]);
              Session::put('workshop_bill_cart', $workshop_bill_cart);

              $result .= '<tr class="hide_row'.$data['product_id'][$key].' " > 
                <td>
                  <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'][$key].'" readonly="true"> 
                  <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'][$key].'" readonly="true"> 
                  <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'][$key].'" readonly="true"> 
                  <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'][$key].'" readonly="true">';
                  if ( $data['category_name'][$key] == 'Inverter') {
                    $result .=  $data['category_name'][$key].'<br>';                          
                  }else{
                    $result .=  $data['sub_cat_name'][$key].'<br>';
                  }
                  

                  if( $data['name_type'][$key] == 'Model'){
                    $result .= 'Model: '. $data['product_name'][$key];
                  }elseif( $data['name_type'][$key] == 'Size'){
                    $result .= 'Size: '. $data['product_name'][$key];
                  }elseif( $data['name_type'][$key] == 'Capacity'){
                    $result .= 'Capacity: '. $data['product_name'][$key];
                  }else{
                    $result .=  $data['product_name'][$key];
                  }                                             
                $result .= '</td>
                <td>
                  <span>'.$data['brand_name'][$key].'</span>                       
                </td>

                <td>
                  <input type="text" class="form-control text-right" name="received_qty[]" value="'.$data['qty'][$key].'" readonly="true" autocomplete="off" >
                </td>

                <td>
                  <input type="text" class="form-control text-right" name="workshop_unit_cost[]" value="'.$data['unit_price'][$key].'" readonly="true" autocomplete="off" >
                </td>

                <td>
                  <input type="text" name="workshop_total_cost[]" value="'.$data['line_total'][$key].'" class="form-control line_total text-right" readonly="true">
                </td>

                <td>
                  <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'][$key].'" title="Product edit" ></i>
                </td>
              </tr>';
              return $result;
            }
          }
        }
      }
    }




    /// product edit function
    public function product_edit(Request $request)
    {   
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;
      $result = '';
      if ($request->form_type == 'edit') {
        $cart = Session::get('workshop_bill_edit_cart');
        $product = $cart[$product_id];  
        $result .= '<tr>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">';

            if ( $product['category_name'] == 'Inverter') {
              $result .=  $product['category_name'].'<br>';                          
            }else{
              $result .=  $product['sub_cat_name'].'<br>';
            }              

            if( $product['name_type'] == 'Model'){
              $result .= 'Model: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Size'){
              $result .= 'Size: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $product['product_name'];
            }else{
              $result .=  $product['product_name'];
            }                                     
          $result .= '</td>
          <td>
            '.$product['brand_name'].'
          </td>
          <td>
            <input type="text" class="form-control text-right qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)"  id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off"  >
          </td>
          <td>
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].' text-right" readonly="true">
          </td>
        </tr> ';
        return $result;
      }else{
        $cart = Session::get('workshop_bill_cart');
        $product = $cart[$product_id];  
        $result .= '<tr>
          <td>
            <input type="hidden" class="form-control product_id" name="product_id" value="'.$product['product_id'].'" readonly="true"> 
            <input type="hidden" class="form-control product_name'.$product['product_id'].'" name="product_name" value="'.$product['product_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_name'.$product['product_id'].'" name="brand_name" value="'.$product['brand_name'].'" readonly="true"> 
            <input type="hidden" class="form-control brand_id'.$product['product_id'].'" name="brand_id" value="'.$product['brand_id'].'" readonly="true"> 
            <input type="hidden" class="form-control name_type'.$product['product_id'].'" name="name_type" value="'.$product['name_type'].'" readonly="true"> 
            <input type="hidden" class="form-control category_name'.$product['product_id'].'" name="category_name" value="'.$product['category_name'].'" readonly="true"> 
            <input type="hidden" class="form-control sub_cat_name'.$product['product_id'].'" name="sub_cat_name" value="'.$product['sub_cat_name'].'" readonly="true">';

            if ( $product['category_name'] == 'Inverter') {
              $result .=  $product['category_name'].'<br>';                          
            }else{
              $result .=  $product['sub_cat_name'].'<br>';
            }              

            if( $product['name_type'] == 'Model'){
              $result .= 'Model: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Size'){
              $result .= 'Size: '. $product['product_name'];
            }elseif( $product['name_type'] == 'Capacity'){
              $result .= 'Capacity: '. $product['product_name'];
            }else{
              $result .=  $product['product_name'];
            }
                                   
          $result .= '</td>
          <td>
            '.$product['brand_name'].'
          </td>
          <td>
            <input type="text" class="form-control text-right qty buy_qty'.$product['product_id'].'" name="qty" value="'.$product['qty'].'" onkeyup="buy_qtyf(id)"  id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off" >
          </td>
          <td>
            <input type="text" class="form-control text-right buy_price buy_price'.$product['product_id'].'" name="unit_price" value="'.$product['unit_price'].'" onkeyup="buy_pricef(id)" id="'.$product['product_id'].'" onClick="this.select();" autocomplete="off"  >
          </td>
          <td>
            <input type="text" name="line_total" value="'.$product['line_total'].'" class="form-control line_total'.$product['product_id'].' text-right" readonly="true">
          </td>
        </tr> '; 
        return $result; 
      } 
    }



    public function product_cart_update(Request $request)
    {
      $data = $request->all();
      $result = '';
      if ($data['form_type'] == 'edit') {
        $workshop_bill_edit_cart = Session::get('workshop_bill_edit_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {         
          $workshop_bill_edit_cart[$product_id] = [
            'product_id'=>$data['product_id'],
            'product_name'=>$data['product_name'],
            'qty'=>$data['qty'],
            'brand_id'=>$data['brand_id'],
            'brand_name'=>$data['brand_name'],
            'unit_price'=>$data['unit_price'],
            'line_total'=>$data['line_total'],
            'name_type'=>$data['name_type'],
            'sub_cat_name'=>$data['sub_cat_name'],
            'category_name'=>$data['category_name'],
          ];
          Session::put('workshop_bill_edit_cart', $workshop_bill_edit_cart);
            $result .= '<td>
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
              <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
              <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
              <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true">';
              if ( $data['category_name'] == 'Inverter') {
                $result .=  $data['category_name'].'<br>';                          
              }else{
                $result .=  $data['sub_cat_name'].'<br>';
              }              

              if( $data['name_type'] == 'Model'){
                    $result .= 'Model: '. $data['product_name'];
              }elseif( $data['name_type'] == 'Size'){
                $result .= 'Size: '. $data['product_name'];
              }elseif( $data['name_type'] == 'Capacity'){
                $result .= 'Capacity: '. $data['product_name'];
              }else{
                $result .=  $data['product_name'];
              }                      
            $result .= '</td>
            <td>
              <span>'.$data['brand_name'].'</span>                       
            </td>

            <td>
              <input type="text" class="form-control text-right" name="received_qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
            </td>

            <td>
              <input type="text" class="form-control text-right" name="workshop_unit_cost[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
            </td>

            <td>
              <input type="text" name="workshop_total_cost[]" value="'.$data['line_total'].'" class="form-control line_total text-right" readonly="true">
            </td>
            <td>
              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'].'" title="Product edit" ></i>
            </td>';
          return $result;
        }else{
          unset($workshop_bill_edit_cart[$product_id]);
          Session::put('workshop_bill_edit_cart', $workshop_bill_edit_cart);
          return 0;
        }
      }else{
        $workshop_bill_cart = Session::get('workshop_bill_cart');
        $product_id = $data['product_id'];
        if ($data['qty'] > 0) {         
          $workshop_bill_cart[$product_id] = [
            'product_id'=>$data['product_id'],
            'product_name'=>$data['product_name'],
            'qty'=>$data['qty'],
            'brand_id'=>$data['brand_id'],
            'brand_name'=>$data['brand_name'],
            'unit_price'=>$data['unit_price'],
            'line_total'=>$data['line_total'],
            'name_type'=>$data['name_type'],
            'sub_cat_name'=>$data['sub_cat_name'],
            'category_name'=>$data['category_name'],
          ];
          Session::put('workshop_bill_cart', $workshop_bill_cart);
            $result .= '<td>
              <input type="hidden" class="form-control product_id" name="product_id[]" value="'.$data['product_id'].'" readonly="true"> 
              <input type="hidden" class="form-control " name="product_name[]" value="'.$data['product_name'].'" readonly="true"> 
              <input type="hidden" class="form-control " name="brand_name[]" value="'.$data['brand_name'].'" readonly="true"> 
              <input type="hidden" class="form-control" name="brand_id[]" value="'.$data['brand_id'].'" readonly="true"> ';
              if ( $data['category_name'] == 'Inverter') {
                  $result .=  $data['category_name'].'<br>';                          
              }else{
                $result .=  $data['sub_cat_name'].'<br>';
              }
              

              if( $data['name_type'] == 'Model'){
                    $result .= 'Model: '. $data['product_name'];
              }elseif( $data['name_type'] == 'Size'){
                $result .= 'Size: '. $data['product_name'];
              }elseif( $data['name_type'] == 'Capacity'){
                $result .= 'Capacity: '. $data['product_name'];
              }else{
                $result .=  $data['product_name'];
              }                      
            $result .= '</td>
            <td>
              <span>'.$data['brand_name'].'</span>                       
            </td>

            <td>
              <input type="text" class="form-control text-right" name="received_qty[]" value="'.$data['qty'].'" readonly="true" autocomplete="off" >
            </td>

            <td>
              <input type="text" class="form-control text-right" name="workshop_unit_cost[]" value="'.$data['unit_price'].'" readonly="true" autocomplete="off" >
            </td>

            <td>
              <input type="text" name="workshop_total_cost[]" value="'.$data['line_total'].'" class="form-control line_total text-right" readonly="true">
            </td>
            <td>
              <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf(id)" id="'.$data['product_id'].'" title="Product edit" ></i>
            </td>';
          return $result;
        }else{
          unset($workshop_bill_cart[$product_id]);
          Session::put('workshop_bill_cart', $workshop_bill_cart);
          return 0;
        }
      }        
    }





}
