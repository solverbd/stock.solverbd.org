<?php

namespace App\Http\Controllers\ProductReturn;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Purchase_master;
use App\Model\Purchase_detail;
use App\Model\Supplier;
use App\Model\Product_serial;
use App\Model\Purchase_return_master;
use App\Model\Purchase_return_detail;
use App\Model\Purchase_return_product_serial;
use App\Model\Product_stock;
use App\Model\Location_detail;
use Carbon\Carbon;
use Auth;
use Toastr;
class PurchaseReturnController extends Controller
{
    public function purchase_return()
    {
        $data = [];
        $data['company_id'] = Auth::user()->company_id;
        $data['supplier'] = Supplier::where('company_id', $data['company_id'])->get();
        return view('return.purchase_return', $data);
    }


        /// invoice select function
    public function invoice_select(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $supplier_id = $request->supplier_id;
        $invoice = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->get();

        if (count($invoice)>0) {
            echo '<option value="">Select supplier invoice</option> ';
            foreach ($invoice as $key => $value) {
                echo '<option value="'.$value->supplier_invoice.'">'.$value->supplier_invoice.'</option>';
            }
        }else{
            echo '<option value="">Supplier invoice not found </option> ';
        }
    }


        /// invoice product function
    public function invoice_product(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $supplier_id = $request->supplier_id;
        $invoice_no = $request->invoice_no;
        $master = Purchase_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('supplier_invoice', $invoice_no)->first();
        $detail = Purchase_detail::where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('lot_no', $master->lot_no)->get();
        
        echo '<div class="col-md-12">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="" class="font-weight-bold" >Lot No:</label>
                <input type="text" value="'.$master->lot_no.'" class="form-control lot_no" name="lot_no" autocomplete="off" >
              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group">
                <label for="" class="font-weight-bold" >Invoice Date:</label>
                <input type="text" class="form-control" name="invoice_date" value="'.$master->supplier_invoice_date.'" autocomplete="off" >
              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group">
                <label for="" class="font-weight-bold" >Requisition No:</label>
                <input type="text" class="form-control" name="req_no" value="'.$master->req_no.'" autocomplete="off" >
              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group">
                <label for="" class="font-weight-bold" >Stock In Date:</label>
                <input type="text" class="form-control" name="in_stock_date" value="'.$master->in_stock_date.'" autocomplete="off" >
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="" class="font-weight-bold" >Note:</label>
                <input type="text" class="form-control note" name="note" value="" autocomplete="off" max="100" >
              </div>
            </div>

          </div>
        </div>

        <div class="col-md-12">
          <table class="table table-hover table-striped " >
              <thead class="bg-primary text-white" >
                <th>Product</th>
                <th>Purchase Qty</th>
                <th>Stock Qty</th>
                <th>Unit Price</th>
                <th style="width:105px;">Return Qty</th>
                <th style="width:150px;" >Return Amount</th>
                <th>Serial</th>
              </thead>
              <tbody>';
                
                foreach ($detail as $key => $data) {
                    echo '<tr>
                      <td>
                        <input type="hidden" name="product_id[]" value="'.$data->product_id.'" class="product_id"  >
                         <p style="font-size: 14px; font-weight: bold;">';
                            if( $data->product->sub_category->category->category_name == 'Inverter'){
                                echo $data->product->sub_category->category->category_name;                              
                            }elseif($data->product->sub_category->sub_cat_name == $data->product->product_name){

                            }else{
                                echo $data->product->sub_category->sub_cat_name;
                            }
                            echo '</p>';
                            
                            
                            
                            echo '<p style="font-size: 14px; font-weight: bold; ">';
                            if($data->product->name_type == 'Model'){
                                echo 'Model:'.$data->product->product_name;
                            }elseif($data->product->name_type == 'Size'){
                                echo 'Size: '.$data->product->product_name;
                            }elseif($data->product->name_type == 'Capacity'){
                                echo 'Capacity: '. $data->product->product_name;
                            }else{
                                echo $data->product->product_name;
                            }

                            if(strtolower($data->product->brand->brand_name) != 'any'){
                              echo '<p  style="font-size: 14px; font-weight: bold;">
                              Brand: '.$data->product->brand->brand_name.'                              </p>';
                            }
                            
                            echo '</p>
                            <div  style="font-size: 14px; font-weight: bold;">';
                              echo $data->product->description;
                            echo '</div>
                      </td>
                      <td>'.$data->qty.'</td>
                      <td>
                        '.$data->countdown_qty.'
                        <input type="hidden" class="form-control stock_qty'.$data->product_id.'" value="'.$data->countdown_qty.'"  >
                      </td>
                      <td>
                        '.$data->purchase_price.'
                        <input type="hidden" class="form-control purchase_price'.$data->product_id.'" name="unit_price[]" value="'.$data->purchase_price.'"  >
                      </td>
                      <td>
                      <input type="text" class=" text-right form-control return_qty'.$data->product_id.'" name="qty[]" onkeyup="return_qty(id)" onclick="this.select()" value="0" id="'.$data->product_id.'" >
                      </td>
                      <td>
                        <input type="text" name="return_amount[]" class=" text-right form-control return_amount return_amount'.$data->product_id.'" readonly="true" value="0" >
                      </td>
                      <td>
                        <button type="button" class="btn btn-sm btn-primary" data-dismiss="modal" onclick="serialf(id)" id="'.$data->product_id.'" >Serial</button> 
                                <!-- product serial modal -->
                        <div class="modal fade" id="serial_modal'.$data->product_id.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  
                                  <div class="modal-body col-8 offset-2" id="modal_sl'.$data->product_id.'"
                                    >
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                            </div>
                        </div>
                      </td>
                    </tr>';
                }

                echo '<tr>
                  <td class="text-right font-weight-bold" colspan="5" >Total Return Amount:</td>
                  <td>
                    <input type="text" name="total_amount" class="text-right total_amount form-control " value="0" readonly="true" >
                  </td>
                  <td></td>
                </tr> 

                
              </tbody>
          </table>
          <button type="button" class="btn btn-sm btn-primary float-right" onclick="pur_returnf()" >Submit</button> 
        </div>';

        
    }


        /// product serial function
    public function product_serial(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $lot_no = $request->lot_no;
        $product_id = $request->product_id;
        $qty = $request->qty;
        $serial = Product_serial::where('company_id', $company_id)->where('lot_no', $lot_no)->where('product_id', $product_id)->where('status',1)->where('qty', '>', 0)->get();

        foreach ($serial as $key => $data) {
            if ($data->product_sl == 'S0') {
                $serial_p = 'no';                
                break;
            }else{
                $serial_p = 'yes';
                break;
            }
        }

        if ($serial_p == 'no') {
            echo '<input type="text" value="S0" class="form-control product_sl product_sl'.$product_id.'" name="product_sl[]" readonly="true" >
                <input type="hidden" value="'.$product_id.'" name="product_sl_id[]" class="product_sl_id product_sl_id'.$product_id.'" >
                <input type="hidden" value="'.$qty.'" name="qty_sl[]" >';
        }else{
            for ($lop=1; $lop <= $qty ; $lop++) { 
                echo '<select name="product_sl[]" class="product_sl form-control product_sl'.$product_id.' mb-1" >
                        <option value="">Select Product Serial</option>';
                        foreach ($serial as $key => $data) {
                            echo '<option value="'.$data->product_sl.'">'.$data->product_sl.'</option>';
                        }
                    echo '</select> 
                    <input type="hidden" value="'.$product_id.'" name="product_sl_id[]"  class="product_sl_id product_sl_id'.$product_id.'">
                    <input type="hidden" value="1" name="qty_sl[]" >';
            }
        }
    }


    /// purchase return submit function
    public function purchase_return_submit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $return_id = Purchase_return_master::where('company_id', $company_id)->max('pur_return_id')+1;
        $created_at = Carbon::now()->toDateTimeString();
        $data_m = array();
        $data_m['pur_return_id'] = $return_id;
        $data_m['supplier_id'] = $data['supplier_id'];
        $data_m['company_id'] = $company_id;
        $data_m['lot_no'] = $data['lot_no'];
        $data_m['invoice_no'] = $data['invoice_no'];
        $data_m['note'] = $data['note'];
        $data_m['total_amount'] = $data['total_amount'];
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = $created_at;
        $result_m = Purchase_return_master::insert($data_m);

        foreach ($data['product_id'] as $key => $value) {
            $data_d = array();
            if ($data['qty'][$key]>0) {
                $data_d['pur_return_id'] = $return_id;
                $data_d['supplier_id'] = $data['supplier_id'];
                $data_d['company_id'] = $company_id;
                $data_d['product_id'] = $data['product_id'][$key];
                $data_d['unit_price'] = $data['unit_price'][$key];
                $data_d['qty'] = $data['qty'][$key];
                $data_d['total_amount'] = $data['return_amount'][$key];
                $data_d['created_at'] = $created_at;
                $result_d = Purchase_return_detail::insert($data_d);

                $detail = Purchase_detail::where('company_id', $company_id)->where('lot_no', $data['lot_no'])->where('product_id', $data['product_id'][$key])->first();
                $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
                $location = Location_detail::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->first();
                $qty = ($detail->countdown_qty - $data['qty'][$key]);
                $qty_s = ($stock->qty - $data['qty'][$key]);
                $qty_lo = ($location->qty - $data['qty'][$key]);

                $data_du = array();                
                $data_du['countdown_qty'] = $qty;
                if ($qty == 0) {
                    $data_du['status'] = 0;
                }else{
                    $data_du['status'] = 1;
                }
                $data_du['return_qty'] = $detail->return_qty + $data['qty'][$key];
                $data_du['updated_at'] = $created_at;


                $data_s = array();
                $data_s['qty'] = $qty_s;
                $data_s['updated_at'] = $created_at;
                if ($qty_s == 0) {
                    $data_s['status'] = 0;
                }else{
                    $data_s['status'] = 1;
                }

                $data_lo = array();
                $data_lo['qty'] = $qty_lo;
                $data_lo['updated_at'] = $created_at;
                if ($qty_lo == 0) {
                    $data_lo['status'] = 0;
                }else{
                    $data_lo['status'] = 1;
                }

                Purchase_detail::where('company_id', $company_id)->where('lot_no', $data['lot_no'])->where('product_id', $data['product_id'][$key])->update($data_du);

                Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update($data_s);

                Location_detail::where('lot_no', $data['lot_no'])->where('company_id',$company_id)->where('product_id', $data['product_id'][$key])->update($data_lo);
            }            
        }


        foreach ($data['product_sl_id'] as $key => $value) {
            $data_sl = array();
            $data_sl['pur_return_id'] = $return_id;
            $data_sl['company_id'] = $company_id;
            $data_sl['lot_no'] = $data['lot_no'];
            $data_sl['invoice_no'] = $data['invoice_no'];
            $data_sl['supplier_id'] = $data['supplier_id'];
            $data_sl['product_id'] = $data['product_sl_id'][$key];
            $data_sl['qty'] = $data['qty_sl'][$key];
            $data_sl['product_sl'] = $data['product_sl'][$key];            
            $data_sl['created_at'] = $created_at;            
            $result_sl = Purchase_return_product_serial::insert($data_sl);

            $serial = Product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('product_sl', $data['product_sl'][$key])->where('lot_no', $data['lot_no'])->where('supplier_invoice', $data['invoice_no'])->first();
            $qty_sl = $serial->qty - $data['qty_sl'][$key];

            $data_slu = array();
            if ($qty_sl == 0) {
                $data_slu['status'] = 0;
            }else{
                $data_slu['status'] = 1;
            }
            $data_slu['qty'] = $qty_sl;
            $data_slu['updated_at'] = $created_at;
            Product_serial::where('company_id', $company_id)->where('product_id', $data['product_sl_id'][$key])->where('product_sl', $data['product_sl'][$key])->where('lot_no', $data['lot_no'])->where('supplier_invoice', $data['invoice_no'])->update($data_slu);
        }

        if ($result_m) {
            Toastr::success('Purchase product return success.','Success');
            return back();
        }else{
           Toastr::warning('Purchase product return fail.','Fail');
            return back(); 
        }
    }
}
