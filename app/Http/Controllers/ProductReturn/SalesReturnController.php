<?php

namespace App\Http\Controllers\ProductReturn;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Bill_product_serial;
use App\Model\Product_serial;
use App\Model\Location_detail;
use App\Model\Product_stock;
use App\Model\Purchase_detail;
use App\Model\Sales_return_master;
use App\Model\Sales_return_detail;
use App\Model\Sales_return_product_serial;
use App\Model\Bill_detail;
use App\Model\Bill_master;
use Carbon\Carbon;
use Toastr;
use Auth;

class SalesReturnController extends Controller
{
    
    public function index()
    {
        return view('return.sales_return');
    }


    /// product select with serial fucntion
    public function select_serial_product(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $serial = $request->serial;
        $serials = Bill_product_serial::with('factory')->where('company_id', $company_id)->where('product_sl', $serial)->get();
        $result = '';
        if (count($serials)>0) {
            foreach ($serials as $key => $value) {
                if (($value->qty - $value->return_qty) >0) {
                    $bill = Bill_detail::with('product')->where('company_id',$company_id)->where('bill_no',$value->bill_no)->where('product_id',$value->product_id)->first();
                    $product_sl = str_replace(["(",")"," "],"",$value->product_sl);
                    $result .= '<tr>
                         <td>
                            '.$value->factory->company_name.'<br>'
                            .$value->factory->location.'
                        </td>
                        <td>
                            '.$value->bill_no.' 
                            <input type="hidden" value="'.$value->bill_no.'" class="bill'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                            <input type="hidden" value="'.$value->product_id.'" class="product'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                            <input type="hidden" value="'.$value->product_sl.'" class="serial'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                        </td>               
                        <td>
                           <h6>'.$bill->sub_cat_name.'</h6>';
                           if($bill->product->name_type == 'Model') {
                               $result .= '<h6>Model: '.$bill->product->product_name.'</h6>';
                           }elseif($bill->product->name_type == 'Capacity') {
                               $result .= '<h6>Capacity: '.$bill->product->product_name.'</h6>';
                           }elseif($bill->product->name_type == 'Size') {
                               $result .= '<h6>Size: '.$bill->product->product_name.'</h6>';
                           }else{
                               $result .= $bill->product->product_name;
                           }
                        $result .= $bill->product->description;
                        $result .= '</td>
                        <td>'.$value->qty.'</td>
                        <td>'.number_format($bill->unit_price,2).'</td>
                        <td>'.$bill->warranty.'</td>
                        <td>'.$value->product_sl.'</td>
                        <td class="text-right"  colspan="5" ><button type="button" class="btn btn-sm btn-primary text-right" onclick="enterf(id)" id="'.$value->bill_no.''.$value->product_id.''.$product_sl.'" ">Enter</button></td>
                    </tr>';
                }
            }
        }else{
            $result .= 0;
        }
        return $result;
    }


    public function return_add_cart(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $data = $request->all();
        $value = Bill_product_serial::with('factory')->where('company_id', $company_id)->where('product_sl', $data['product_sl'])->where('bill_no', $data['bill_no'])->where('product_id', $data['product_id'])->first();
        $bill = Bill_detail::with('product')->where('company_id',$company_id)->where('bill_no',$value->bill_no)->where('product_id',$value->product_id)->first();
        $product_sl = str_replace(["(",")"," "],"",$value->product_sl);
        $result = '<tr id="remove'.$value->bill_no.''.$value->product_id.''.$product_sl.'" >
            <td>
                '.$value->factory->company_name.'<br>'
                .$value->factory->location.'
            </td>
            <td>
                '.$value->bill_no.' 
                <input type="hidden" name="bill_no[]" value="'.$value->bill_no.'" class="bill'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                <input type="hidden" name="product_id[]" value="'.$value->product_id.'" class="product'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                <input type="hidden" name="product_sl[]" value="'.$value->product_sl.'" class="serial'.$value->bill_no.''.$value->product_id.''.$product_sl.' " >
                <input type="hidden" name="customer_id" value="'.$value->customer_id.'" >
            </td>
            <td>
                <h6>'.$bill->product->sub_cat_name.'</h6>';
                if($bill->product->name_type == 'Model') {
                    $result .= '<h6>Model: '.$bill->product->product_name.'</h6>';
                }elseif($bill->product->name_type == 'Capacity') {
                    $result .= '<h6>Capacity: '.$bill->product->product_name.'</h6>';
                }elseif($bill->product->name_type == 'Size') {
                    $result .= '<h6>Size: '.$bill->product->product_name.'</h6>';
                }else{
                    $result .= $bill->product->product_name;
                }
            $result .= $bill->product->description;
            $result .= '</td>
            <td>'.$value->product_sl.'</td>
            <td>'.$bill->warranty.'</td>
            <td>   1
                <input type="hidden" class="qty"  value="1" name="qty[]">
            </td>
            <td>
                '.number_format($bill->unit_price,2).'
                <input type="hidden" value="'.$bill->unit_price.'" class="unit_price" name="unit_price[]" >
            </td> 
            <td class="text-right"  colspan="5" ><button type="button" class="btn btn-sm btn-danger text-right" onclick="removef(id)" id="'.$value->bill_no.''.$value->product_id.''.$product_sl.'" ">Remove</button></td>
        </tr>';
        return $result;
    }


    public function sales_return_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $return_id = Sales_return_master::max('return_id')+1;
        /// master data insert
        $data_m = array();
        $data_m['return_id'] = $return_id;
        $data_m['customer_id'] = $data['customer_id'];
        $data_m['company_id'] = $company_id;
        $data_m['total_amount'] = $data['total_amount'];
        $data_m['status'] = 0;
        $data_m['user_id'] = $user_id;
        $data_m['return_condition'] = $data['return_condition'];
        $data_m['note'] = $data['note'];
        $data_m['created_at'] = Carbon::now();
        $result = Sales_return_master::insert($data_m);

        if ($result) {
            foreach ($data['product_id'] as $key => $value) {
                $data_d = array();
                $data_d['return_id'] = $return_id;
                $data_d['bill_no'] = $data['bill_no'][$key];
                $data_d['product_id'] = $data['product_id'][$key];
                $data_d['qty'] = $data['qty'][$key];
                $data_d['unit_price'] = $data['unit_price'][$key];
                $data_d['total_price'] = $data['unit_price'][$key];
                $data_d['company_id'] = $company_id;
                $data_d['created_at'] = Carbon::now();
                $result_d = Sales_return_detail::insert($data_d);                
                if ($result_d ) {
                    $check = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id', $data['product_id'][$key])->where('product_sl', $data['product_sl'][$key])->first();

                    $serial = Product_serial::where('company_id', $company_id)->where('lot_no', $check->lot_no)->where('product_id', $data['product_id'][$key])->where('product_sl', $data['product_sl'][$key])->first();

                    $result_sl = Product_serial::where('company_id', $company_id)->where('lot_no', $serial->lot_no)->where('product_id', $data['product_id'][$key])->where('product_sl', $data['product_sl'][$key])->update(['qty'=>$serial->qty+1, 'status'=>1, 'updated_at'=>Carbon::now()]);

                    $data_ds = array();
                    $data_ds['return_id'] = $return_id;
                    $data_ds['company_id'] = $company_id;
                    $data_ds['bill_no'] = $data['bill_no'][$key];
                    $data_ds['product_id'] = $data['product_id'][$key];
                    $data_ds['product_sl'] = $data['product_sl'][$key];
                    $data_ds['qty'] = $data['qty'][$key];
                    $data_ds['created_at'] = Carbon::now();
                    $result_ds = Sales_return_product_serial::insert($data_ds);

                    $data_lo = Location_detail::where('company_id', $company_id)->where('lot_no', $check->lot_no)->where('product_id', $data['product_id'][$key])->first();
                    $result_lo = Location_detail::where('company_id', $company_id)->where('lot_no', $check->lot_no)->where('product_id', $data['product_id'][$key])->update(['qty'=>$data_lo->qty+1, 'status'=>1, 'updated_at'=>Carbon::now()]);

                    $data_st = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
                    $result_st = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update(['qty'=>$data_st->qty+1, 'sale_qty'=>$data_st->sale_qty-1, 'status'=>1, 'updated_at'=>Carbon::now()]);

                    $data_pd = Purchase_detail::where('company_id', $company_id)->where('lot_no', $check->lot_no)->where('product_id', $data['product_id'][$key])->first();
                    $result_pd = Purchase_detail::where('company_id', $company_id)->where('lot_no', $check->lot_no)->where('product_id', $data['product_id'][$key])->update(['countdown_qty'=>$data_pd->countdown_qty+1, 'status'=>1, 'updated_at'=>Carbon::now()]);                    

                    $bill_serial = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id', $data['product_id'][$key])->where('product_sl', $data['product_sl'][$key])->first();
                    $serial_rrtn_qty = $bill_serial->return_qty+$data['qty'][$key];
                    $result_bd = Bill_product_serial::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id', $data['product_id'][$key])->where('product_sl', $data['product_sl'][$key])->update(['return_qty'=>$serial_rrtn_qty, 'updated_at'=>Carbon::now()]);

                    
                    if ($data['return_condition'] == 'sales_return') {
                        $bill_detail = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id',$data['product_id'][$key])->first();
                        $total = $data['qty'][$key] * $bill_detail->sell_price;
                        $detailsu = array();
                        $detailsu['return_qty'] = $bill_detail->return_qty+$data['qty'][$key];
                        $detailsu['return_amount'] = $bill_detail->return_amount+$total;
                        $detailsu['updated_at'] = Carbon::now();
                        $result_bd = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id',$data['product_id'][$key])->update($detailsu);

                        $master = Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->first();
                        $updatem = array();
                        $updatem['net_return_amount'] = $master->net_return_amount + $total;
                        if($master->vat >0){
                            $return_vat_amount = (($total * $master->vat)/ 100);
                        }else{
                            $return_vat_amount = 0;
                        }
                        $updatem['return_vat_amount'] = $master->return_vat_amount + $return_vat_amount;

                        if($master->discount>0){
                            $updatem['return_discount'] = $master->return_discount + ($bill_detail->discount * $data['qty'][$key]);
                        }

                        $updatem['due_amount'] = $master->due_amount - ($return_vat_amount + $total);

                        $updatem['updated_at'] = Carbon::now();  
                        Bill_master::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->update($updatem);
                    }else{
                        $bill_detail = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id',$data['product_id'][$key])->first();
                        $return_qty = $bill_detail->return_qty+$data['qty'][$key];
                        $result_bd = Bill_detail::where('company_id', $company_id)->where('bill_no', $data['bill_no'][$key])->where('product_id',$data['product_id'][$key])->update(['return_qty'=>$return_qty, 'updated_at'=>Carbon::now()]);
                    }
                }                    
            } 
            Toastr::success('Sales product return success.','Success!!!');
            return back();
        }else{
            Sales_return_master::where('return_id',$return_id)->delete();
            Toastr::warning('Sales product return fail.','Fail!!!');
            return back();
        }        
    }

}
