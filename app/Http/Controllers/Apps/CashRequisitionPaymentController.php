<?php

namespace App\Http\Controllers\Apps;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\Cash_requisition_master;
use App\Model\Archive_cash_requisition_master;
use App\Model\Bank_account;
use App\Model\Cash_requisition_payment_master;
use App\Model\Cash_requisition_payment_detail;
use App\Model\Cash_requisition_payment_bank;
use App\Model\Cash_requisition_payment_mobile;
use App\Model\Cash_requisition_payment_delete_master;
use App\Model\Cash_requisition_payment_master_edit;
use App\Model\Cash_requisition_payment_detail_edit;
use App\Model\Cash_requisition_payment_bank_edit;
use App\Model\Cash_requisition_payment_mobile_edit;
use App\Model\Cash_requisition_payment_detail_delete;
use App\Model\Cash_requisition_payment_bank_delete;
use App\Model\Cash_requisition_payment_mobile_delete;
use App\Model\Mobile_banking_account;

use Carbon\Carbon;
use Auth;
use Toastr;
class CashRequisitionPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $company_id = Auth::user()->company_id;
      $data = [];
      $cashEmp = Archive_cash_requisition_master::where('company_id',$company_id)->whereNotNull('approve_by')->where('due_amount', '>', 0)->where('status','!=',2)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
      $penEmp = Cash_requisition_payment_master::where('company_id',$company_id)->where('edit_status','open')->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
      $data['employees'] = Employee::where('company_id',$company_id)->whereIn('emp_id',$cashEmp)->orWhereIn('emp_id',$penEmp)->where('status',1)->orderBy('first_name')->orderBy('last_name')->select('emp_id', 'first_name','last_name')->get();
      return view('apps.cash_requisition_payment', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $input)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $cash = Cash_requisition_payment_master::where('count_date',  date('Y-m'))->where('company_id',$company_id)->count();
        $cash_d = Cash_requisition_payment_delete_master::where('count_date',  date('Y-m'))->where('company_id',$company_id)->count();
        $total = ($cash+$cash_d+1);
        $leng = strlen($total);
        if ($leng == 1) {
          $payment_id = date('Ymd').'0'.$total;            
        }else{
          $payment_id = date('Ymd').$total;
        }       

        /// data insert master table
        $store_m = array();
        $store_m['company_id'] = $company_id;
        $store_m['payment_id'] = $payment_id;
        $store_m['emp_id'] = $input['emp_id'];
        $store_m['payment_date'] = date_format(date_create($input['payment_date']),"Y-m-d");        
        $store_m['payment_type'] = $input['payment_type'];
        $store_m['payment_method'] = $input['payment_method'];        
        $store_m['payment_by'] = $user_id;
        if (isset($input['auto_check'])) {
          $store_m['requisition_status'] = 'updated';
          $store_m['total_payment'] = str_replace(',', '', $input['paid_amount']);
        }else{
          $store_m['requisition_status'] = 'null';
          $store_m['total_payment'] = str_replace(',', '', $input['paid_amount']);
        }
        $store_m['total_no_need_amount'] = str_replace(',','',$input['net_no_need_amount']);
        $store_m['edit_status'] = 'open';
        $store_m['cash_out_charge'] = $input['cash_out_charge'];
        $store_m['transaction_fee'] = $input['transaction_fee'];
        $store_m['count_date'] = date('Y-m');
        $store_m['created_at'] = Carbon::now();
        $result_m = Cash_requisition_payment_master::insert($store_m);

            // data insert details table
        if (isset($input['amount'])) {
          foreach ($input['amount'] as $keyd => $value) {
            if (str_replace(',','',$input['amount'][$keyd]) >0 || str_replace(',','',$input['no_need_amount'][$keyd]) >0) {
              $store_d = array();
              $store_d['payment_id'] = $payment_id;
              $store_d['company_id'] = $company_id;
              $store_d['req_id'] = $input['req_id'][$keyd];              
              $store_d['no_need_amount'] = str_replace(',','',$input['no_need_amount'][$keyd]);              
              $store_d['amount'] = str_replace(',','',$input['amount'][$keyd]);              
              $store_d['created_at'] = Carbon::now();             
              $update = Cash_requisition_payment_detail::insert($store_d);
              if ($update) {
                $cashbm = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->first();            
                $data_bmc = array();
                $data_bmc['due_amount'] = ($cashbm->due_amount - (str_replace(',','',$input['amount'][$keyd]) + str_replace(',','',$input['no_need_amount'][$keyd])));             
                $data_bmc['paid_amount'] = ($cashbm->paid_amount + str_replace(',','',$input['amount'][$keyd]));
                $data_bmc['no_need_amount'] = ($cashbm->no_need_amount + str_replace(',','',$input['no_need_amount'][$keyd]));
                $data_bmc['updated_at'] = Carbon::now();              
                Cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->update($data_bmc);
                Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->update($data_bmc);   
              }           
            }
          }
        }

            // cash requisitionbank payment data insert
        if ($input['payment_method'] == 'bank') {
          $store_bd = array();
          $store_bd['company_id'] = $company_id;
          $store_bd['payment_id'] = $payment_id;
          $store_bd['cheque_no'] = $input['cheque_no'];
          $store_bd['cheque_date'] = date_format(date_create($input['cheque_date']),"Y-m-d");
          $store_bd['account_id'] = $input['bank_id'];
          $store_bd['created_at'] = Carbon::now();
          $image = $input->file('document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $payment_id.'_'.$ran.'.'.$ext;
            $upload_path = "images/cash_req_payment/";
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $store_bd['document'] = $image_url;
            }
          }
          Cash_requisition_payment_bank::insert($store_bd);
        }
            // cash requisitionmobile payment data insert
        if ($input['payment_method'] == 'bkash' || $input['payment_type'] == 'nagad' || $input['payment_type'] == 'racket') {
            $data_mp = array();
            $data_mp['company_id'] = $company_id;
            $data_mp['payment_id'] = $payment_id;
            $data_mp['transection_id'] = $input['transection_id'];
            $data_mp['account_id'] = $input['mobile_banking_id'];
            $data_mp['receiver_mobile'] = $input['receiver_mobile'];
            $data_mp['created_at'] = Carbon::now();
            $image = $input->file('mobile_document');
            if ($image) {
                $ran = str_random(2);
                $ext = strtolower($image->getClientOriginalExtension());
                $image_full_name = $payment_id.'_'.$ran.'.'.$ext;
                $upload_path = "images/requisition_payment/";
                $image_url = $upload_path.$image_full_name;
                $success = $image->move($upload_path,$image_full_name);
                if ($success) {
                    $data_mp['document'] = $image_url;
                }
            }
            Cash_requisition_payment_mobile::insert($data_mp);
        }

        if ($result_m) {
          Toastr::success('Cash requisition payment saved successfully','Success');
          return back();
        }else{
          Toastr::warning('Cash requisition payment saved fail','Fail');
          return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function payment_select(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $payments = Cash_requisition_payment_master::where('emp_id', $emp_id)->where('company_id', $company_id)->where('edit_status','open')->latest()->get();
        $result = '';
        if (count($payments)>0) {
            $result .= '<option value="">Select payment id</option>';
            foreach ($payments as $key => $payment) {
              $result .= '<option value="'.$payment->payment_id.'">'.$payment->payment_id.'</option>';
            }
        }else{
           $result .= '<option value="">Payment Not found!!!</option>';
        }
        return $result;
    }


        // payment details function
    public function payment_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $payment_id = $request->payment_id;
        $payment = Cash_requisition_payment_master::with('employee')->where('company_id', $company_id)->where('emp_id', $emp_id)->where('payment_id', $payment_id)->first(); 
        $payment_requisition = Cash_requisition_payment_detail::where('company_id', $company_id)->where('payment_id', $payment_id)->select('req_id')->pluck('req_id')->toArray();
        $pending_requisition = Archive_cash_requisition_master::where('company_id', $company_id)->where('emp_id', $emp_id)->whereNotNull('approve_by')->where('due_amount', '>', 0)->where('status','!=',2)->where('requisition_type','Individual')->select('req_id')->pluck('req_id')->toArray();
        // $allRequi = array_merge($payment_requisition,$pending_requisition);
        $requisitions = Archive_cash_requisition_master::where('company_id', $company_id)->where('emp_id', $emp_id)->whereIn('req_id',$payment_requisition)->orWhereIn('req_id',$pending_requisition)->where('requisition_type','Individual')->orderby('req_date')->get();
        $result = '';
        $net = 0;
        $paid = 0;
        $due = 0;
        $result .= '<hr class="bg-white m-0 mt-1"  style="width:100%; ">
            <div class="col-md-3">
              <div class="form-group " >
                <label for="epayment_id" class="font-weight-bold mb-0">Payment ID: </label>
                <input type="hidden" name="emp_id" readonly="true" class="form-control "   value="'.$emp_id.'" >
                <input type="text" name="payment_id" readonly="true" class="form-control epayment_id" id="epayment_id"  value="'.$payment_id.'" >
              </div> 
            </div>
            <div class="col-md-2">
              <div class="form-group " >
                <label for="epayment_date" class="font-weight-bold mb-0">Payment Date: </label>
                <input type="text" name="payment_date" id="epayment_date" class="date epayment_date form-control" value="'.date('d-m-Y',strtotime($payment->payment_date)).'">
              </div> 
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="epaid_amount" class="font-weight-bold mb-0">Paid Amount:</label>                
                <input type="text" name="paid_amount" id="epaid_amount" value="'.number_format($payment->total_payment).'" onkeyup="paid_amountf(value)" onclick="this.select()" class="form-control text-right pr-2" autocomplete="off"  >                
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group row">
                <label for="etotal_remaining" class="font-weight-bold mb-0 pb-0">Remaing Amount:</label>
                <input type="text" name="total_remaining" id="etotal_remaining" class="form-control text-right pr-2" autocomplete="off" value="'; 
                if ($payment->requisition_status == 'null') {
                  $result .= number_format($payment->amount);
                }else{
                  $result .= 0;
                }
                $result .='" onclick="this.select()" readonly="true" >
              </div>
            </div>

            <div class="col-md-2 font-weight-bold">
              Distribution <span class="disSwitch" >On</span> &nbsp;&nbsp; <input type="checkbox" name="auto_check" value="auto_check" class="eauto_distribution" ';
              if (count($requisitions)>0) {
                $result .= 'checked="true"';
                } 
              $result .= ' onclick="auto_distributionf()" >
            </div>                     
            <div class="col-md-12">
              <table class="table table-hover table-striped table-bordered table-responsive-sm table-responsive-md">
                <thead class="bg-primary text-center">
                  <th class="align-middle" >Requisition <br> Date</th>
                  <th class="align-middle" >Requisition No</th>
                  <th class="align-middle" >Requisition <br> Amount</th>
				          <th class="align-middle" >Requisition <br> Extra Amount</th>
                  <th class="align-middle" >Net Amount</th>
                  <th class="align-middle" >Paid <br> Amount</th>
                  <th class="align-middle" >Due <br> Amount</th>                 
                  <th class="align-middle" style="width: 130px;" >Payment</th>
                  <th class="align-middle" style="width: 130px;" >No Need <br> Amount</th>
                  <th class="align-middle" style="width: 130px;" >Remaining</th>
                  <th class="align-middle p-0" >Action</th>
                </thead>
                <tbody>';
                  foreach ($requisitions as $key => $requisition) {
                    $check = Cash_requisition_payment_detail::where('company_id',$company_id)->where('payment_id', $payment_id)->where('req_id', $requisition->req_id)->first();
                    if ($check) {
                      $amount = $check->amount;
                      $no_need_amount = $check->no_need_amount;
                      $checked = 'checked="checked"';
                      $read = '';
                    }else{
                      $amount = 0;
                      $no_need_amount = 0;
                      $checked = '';
                      $read = 'readonly="true"';
                    }
                    $id = "'$requisition->req_id'";                    
                    $approve = "";
                    $requisitionAmount = $requisition->net_amount;
                    $requisitionNetAmount = $requisition->net_amount + $requisition->over_payment;
                    $due_amount = $requisition->due_amount + $amount + $no_need_amount;
                    if(isset($requisition->over_payment_approve)){
                      $requisitionAmount = $requisition->net_amount - $requisition->over_payment;
                      $requisitionNetAmount = $requisition->net_amount;
                    }elseif($requisition->over_payment>0){
                      $approve = "<small class='bg-danger text-white p-1 rounded' >Not Approved</small>";
                    } 
                    $net += $requisitionNetAmount;
                    $paid += $requisition->paid_amount - $amount;;
                    $due += $due_amount;
                    if ($due_amount>0) {
                      $result .= '<tr>
                        <td class="p-1 align-middle " >'.date('d-m-Y', strtotime($requisition->req_date)).'</td>
                        <td class="p-1 align-middle " >
                          <span class="bg-success p-1" onclick="detailsf('.$id.')" >'.$requisition->req_id.'</span>
                          <input type="hidden" name="req_id[]" class="req_id" value="'.$requisition->req_id.'">
                        </td>
                        <td class="p-1 align-middle text-right pr-2" >'.number_format($requisitionAmount,2).'</td>
                        <td class="p-1 align-middle text-right pr-2" >'.number_format($requisition->over_payment,2).' </br>'.$approve.'</td>
                        <td class="p-1 align-middle text-right pr-2" >'.number_format($requisitionNetAmount,2).'</td>
                        <td class="p-1 align-middle text-right pr-2" >'.number_format($requisition->paid_amount-$amount,2).'</td>
                        <td class="p-1 align-middle text-right pr-2" >
                          '.number_format($due_amount,2).'
                          <input type="hidden" name="due_amount[]" value="'.($due_amount).'" class="due_amount'.$requisition->req_id.'">
                        </td>
                        <td class="p-1 align-middle " style="width:130px;" >
                          <input type="text" name="amount[]" value="'.number_format($amount).'" class="form-control text-right pr-2  remark remark'.$requisition->req_id.'" '.$read.' onclick="this.select()" onkeyup="amountf('.$id.')"  autocomplete="off" >
                        </td>
                        <td class="p-1 align-middle " style="width:130px;" >
                          <input type="text" name="no_need_amount[]" value="'.number_format($no_need_amount).'" class="form-control text-right pr-2  no_need_amount no_need_amount'.$requisition->req_id.'" '.$read.' onclick="this.select()" onkeyup="noneed_amountf('.$id.')"  autocomplete="off" >
                        </td>
                        <td class="p-1 align-middle " >
                          <input type="text"  value="'.number_format($requisition->due_amount).'" class="remaining  text-right pr-2 form-control remaining'.$requisition->req_id.'   "  name="remaining[]" autocomplete="off" readonly="true" >
                        </td>
                        <td class="p-1 align-middle text-center" >
                          <input type="checkbox"  value="'.$requisition->req_id.'" class="check check'.$requisition->req_id.'   "  name="check[]" onclick="requisition_checkf(value)" '.$checked.' >
                        </td>
                      </tr>';
                    }
                  }
                  if ($due == 0) {
                    $result .= '<tr><td colspan="11" class="text-center font-weight-bold" >This employee have no requisition!!!</td><tr>
                      <tr class="bg-secondary">
                      <td colspan="4" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
                      <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>
                      <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>
                      <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>                          
                      <td class="p-1" ><input type="text" name="net_payment" value="0" class="form-control total_received text-right pr-2" readonly="true" ></td>
                      <td class="p-1" ><input type="text" name="net_no_need_amount" value="0" class="form-control total_no_need_amount text-right pr-2" readonly="true" ></td>
                      <td class="p-1" ></td>
                      <td class="p-1" ></td>
                    </tr>';
                  }else{
                    $result .= '<tr class="bg-secondary">
                      <td colspan="4" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
                      <td class="p-1" ><input type="text" value="'.number_format($net,2).'" class="form-control text-right pr-1" readonly="true" ></td>
                      <td class="p-1" ><input type="text" value="'.number_format($paid,2).'" class="form-control text-right pr-1" readonly="true" ></td>
                      <td class="p-1" ><input type="text" value="'.number_format($due,2).'" class="form-control text-right pr-1" readonly="true" ></td>  
                      <td class="p-1" ><input type="text" name="net_payment" value="'.number_format($payment->total_payment).'" class="form-control total_received text-right pr-2" readonly="true" ></td>                        
                      <td class="p-1" ><input type="text" name="net_no_need_amount" value="'.number_format($payment->total_no_need_amount).'" class="form-control total_no_need_amount text-right pr-2" readonly="true" ></td>
                      <td class="p-1" ></td>
                      <td class="p-1" ></td>
                    </tr>';
                  }                    
                $result .= '</tbody>
              </table>
            </div>
            <div class="col-md-12">
              <div class="row"> 
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="epayment_type" class="font-weight-bold mb-0">Payment Type:</label>
                    <select name="payment_type"  id="epayment_type" class="form-control " >
                      <option value="">Payment Type</option>
                      <option value="regular" '; 
                      if ($payment->payment_type == 'regular') {
                        $result .= "selected";
                      }
                      $result .= ' >Regular</option>
                      <option value="advanced" '; 
                      if ($payment->payment_type == 'advanced') {
                        $result .= "selected";
                      }
                      $result .= ' >Advanced</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="epayment_method" class="font-weight-bold mb-0">Payment Method:</label>
                    <select name="payment_method" onchange="paymentf(value)" id="epayment_method" class="form-control ">
                      <option value="">Select Payment Method</option>                      
                      <option value="bank" '; 
                      if ($payment->payment_method == 'bank') {
                        $result .= 'selected="selected"';
                      }
                       $result .= ' >Bank</option>
                      <option value="bkash" '; 
                      if ($payment->payment_method == 'bkash') {
                        $result .= 'selected="selected"';
                      }
                       $result .= ' >Bkash</option>
                      <option value="cash" '; 
                      if ($payment->payment_method == 'cash') {
                        $result .= 'selected="selected"';
                      }
                       $result .= ' >Cash</option>
                      <option value="nagad" '; 
                      if ($payment->payment_method == 'nagad') {
                        $result .= 'selected="selected"';
                      }
                       $result .= ' >Nagad</option> 
                      <option value="rocket" '; 
                      if ($payment->payment_method == 'rocket') {
                        $result .= 'selected="selected"';
                      }
                       $result .= ' >Rocket</option>                      
                    </select>
                  </div>
                </div>';

                if ($payment->payment_method == 'bank') {
                    $banks =  Bank_account::where('company_id', $company_id)->orderBy('bank_name')->orderBy('account_name')->orderBy('account_no')->where('status',1)->get();
                    $result .= '<!-- bank section -->
                        <div class="col-md-3 ebank_sec">
                          <div class="form-gorup">
                            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
                            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
                              <option value="">Select bank account</option>';
                              foreach ($banks as $key => $bank) {
                                $result .= ' <option value="'. $bank->bank_id .'" ';
                                if ($bank->bank_id == $payment->bank->account_id) {
                                  $result .= 'selected="selected"';
                                }
                                $result .= ' >'. $bank->bank_name .'; '. $bank->account_name .'; '. $bank->account_no .'</option>';
                              }
                            $result .= '</select>
                          </div>
                        </div>
                        <div class="col-md-3 ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_no" class="font-weight-bold mb-0">Cheque/deposite slip no:</label>
                            <input type="text" name="cheque_no" class="form-control" value="'.$payment->bank->cheque_no.'" id="echeque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-3 ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_date" class="font-weight-bold mb-0">Cheque/deposite slip date:</label>
                            <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y',strtotime($payment->bank->cheque_date)).'" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-3 ebank_sec">
                          <div class="form-gorup">
                            <label for="edocument" class="font-weight-bold mb-0">Cheque/deposite slip:</label>
                            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no" >
                          </div>
                        </div>
                            <!-- bank section end -->

                           <!-- mobile payment section -->
                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
                            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
                                <option value="">Select account</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
                            <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
                            <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_document" class="font-weight-bold mb-0">Transection document:</label>
                            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
                          </div>
                        </div>

                        <div class="col-md-2 d-none emobile_section">
                            <div class="form-gorup">
                              <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash out charge:</label>
                              <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0" >
                            </div>
                        </div>

                        <div class="col-md-2 d-none emobile_section">
                            <div class="form-gorup">
                              <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction fee:</label>
                              <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0" >
                            </div>
                        </div>
                            <!-- mobile payment section end -->';
                }elseif($payment->payment_method == 'bkash' || $payment->payment_method == 'nagad' || $payment->payment_method == 'rocket'){
                    $mobile_accounts = Mobile_banking_account::where('company_id', $company_id)->where('account_type', $payment->payment_method)->orderBy('account_name')->orderBy('account_no')->get();
                    $result .= '<!-- bank section -->
                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
                            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
                                <option value="">Select bank account</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_no" class="font-weight-bold mb-0">Cheque/deposite slip no:</label>
                            <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_date" class="font-weight-bold mb-0">Cheque/deposite slip date:</label>
                            <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y').'" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="edocument" class="font-weight-bold mb-0">Cheque/deposite slip:</label>
                            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
                          </div>
                        </div>
                            <!-- bank section end -->

                        <!-- mobile payment section -->
                        <div class="col-md-3 emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
                            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
                                <option value="">Select account</option>';
                                foreach ($mobile_accounts as $key => $account) {
                                    $result .= ' <option value="'. $account->account_id .'" ';
                                    if ($account->account_id == $payment->mobile->account_id) {
                                        $result .= 'selected="selected"';
                                    }
                                    $result .= ' >'. $account->account_name .'; '. $account->account_no .'</option>';
                                }
                            $result .= '</select>
                          </div>
                        </div>

                        <div class="col-md-3 emobile_section">
                          <div class="form-gorup">
                            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
                            <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off" value="'.$payment->mobile->receiver_mobile.'" >
                          </div>
                        </div>

                        <div class="col-md-3 emobile_section">
                          <div class="form-gorup">
                            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
                            <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off" value="'.$payment->mobile->transection_id.'" >
                          </div>
                        </div>

                        <div class="col-md-3 emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_document" class="font-weight-bold mb-0">Transection document:</label>
                            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document" >
                          </div>
                        </div>

                        <div class="col-md-2 emobile_section">
                            <div class="form-gorup">
                              <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash out charge:</label>
                              <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0"  value="'.$payment->cash_out_charge.'"  >
                            </div>
                        </div>

                        <div class="col-md-2 emobile_section">
                            <div class="form-gorup">
                              <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction fee:</label>
                              <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0"  value="'.$payment->transaction_fee.'"  >
                            </div>
                        </div>
                            <!-- mobile payment section end -->';
                }else{
                    $result .= '<!-- bank section -->
                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="ebank_id" class="font-weight-bold mb-0">Bank Account:</label>
                            <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
                                <option value="">Select bank account</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_no" class="font-weight-bold mb-0">Cheque/deposite slip no:</label>
                            <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="echeque_date" class="font-weight-bold mb-0">Cheque/deposite slip date:</label>
                            <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="'.date('d-m-Y').'" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none ebank_sec">
                          <div class="form-gorup">
                            <label for="edocument" class="font-weight-bold mb-0">Cheque/deposite slip:</label>
                            <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
                          </div>
                        </div>
                            <!-- bank section end -->


                            <!-- mobile payment section -->
                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
                            <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
                                <option value="">Select account</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="ereceiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
                            <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="etransection_id" class="font-weight-bold mb-0">Transection ID:</label>
                            <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
                          </div>
                        </div>

                        <div class="col-md-3 d-none emobile_section">
                          <div class="form-gorup">
                            <label for="emobile_document" class="font-weight-bold mb-0">Transection document:</label>
                            <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
                          </div>
                        </div>

                        <div class="col-md-2 d-none emobile_section">
                            <div class="form-gorup">
                              <label for="ecash_out_charge" class="font-weight-bold mb-0">Cash out charge:</label>
                              <input type="number" name="cash_out_charge" class="form-control" id="ecash_out_charge" min="0"  value=""  >
                            </div>
                        </div>

                        <div class="col-md-2 d-none emobile_section">
                            <div class="form-gorup">
                              <label for="etransaction_fee" class="font-weight-bold mb-0">Transaction fee:</label>
                              <input type="number" name="transaction_fee" class="form-control" id="etransaction_fee" min="0"  value=""  >
                            </div>
                        </div>
                            <!-- mobile payment section end -->';
                }

              $result .= '</div>
            </div>

            <div class="col-md-12 text-right py-1">';
            if (isset($request->delete)) {
              $result .= '<button type="button" onclick="deletestf()" class="btn delete_btn btn-danger">Payment Delete</button>';  
            }else{
              $result .= '<button type="button" onclick="updatef()" class="btn update_btn btn-primary">Payment Update</button>';
            }
            $result .= '</div>';

            return $result;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        echo '<div class="col-md-2">
                    <div class="form-group " >
                      <label for="epayment_date" class="font-weight-bold">Payment Date: </label>
                      <input type="text" name="payment_date" id="epayment_date" class="date epayment_date form-control" value="{{ }}">
                    </div> 
                </div>

                <div class="col-md-2">
                  <div class="form-group">
                    <label for="epaid_amount" class="font-weight-bold">Paid Amount:</label>                
                    <input type="text" name="paid_amount" id="epaid_amount" onkeyup="paid_amountf(value)" class="form-control" autocomplete="off">                
                  </div>
                </div>

                <div class="col-md-2 font-weight-bold">
                  Auto Distribution <input type="checkbox" name="auto_check" value="auto_check" class=" auto_distribution" checked="true" onclick="auto_distributionf()" >
                </div>  
                         
                <div class="col-md-12">
                    <table class="table table-hover table-striped">
                       <thead class="bg-primary">
                         <th>Requisition Date</th>
                         <th>Requisition No</th>
                         <th>Net Amount</th>
                         <th>Paid Amount</th>
                         <th>Due Amount</th>
                         <th style="width: 130px;" >Payment</th>
                         <th>Action</th>
                       </thead>
                       <tbody>
                         
                       </tbody>
                    </table>
                </div>

                <div class="col-md-12">
                  <div class="row"> 

                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="epayment_type" class="font-weight-bold">Money Receipt Type:</label>
                        <select name="payment_type"  id="epayment_type" class="form-control " >
                          <option value="">Payment Type</option>
                          <option value="regular">Regular</option>
                          <option value="advanced">Advanced</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="epayment_method" class="font-weight-bold">Payment Method:</label>
                        <select name="payment_method" onchange="paymentf(value)" id="epayment_method" class="form-control ">
                          <option value="">Select Payment Method</option>                      
                          <option value="bank">Bank</option>
                          <option value="bkash">Bkash</option>
                          <option value="cash">Cash</option>
                          <option value="nagad">Nagad</option>
                          <option value="rocket">Rocket</option>                      
                        </select>
                      </div>
                    </div>

                      <!-- bank section -->
                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="ebank_id" class="font-weight-bold">Bank Account:</label>
                        <select name="bank_id" class="form-control ebank_id" id="ebank_id" >
                            <option value="">Select bank account</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_no" class="font-weight-bold">Cheque/deposite slip no:</label>
                        <input type="text" name="cheque_no" class="form-control" id="echeque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_date" class="font-weight-bold">Cheque/deposite slip date:</label>
                        <input type="text" name="cheque_date" class="date form-control" id="echeque_date" value="{{  }}" autocomplete="off">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="edocument" class="font-weight-bold">Cheque/deposite slip:</label>
                        <input type="file" name="document" class="form-control" id="edocument" placeholder="Enter cheque/deposite slip no">
                      </div>
                    </div>
                        <!-- bank section end -->


                        <!-- mobile payment section -->
                    <div class="col-md-3 emobile_section">
                      <div class="form-gorup">
                        <label for="emobile_banking_id" class="font-weight-bold">Mobile Banking Account:</label>
                        <select name="mobile_banking_id" class="form-control emobile_banking_id" id="emobile_banking_id">
                            <option value="">Select account</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3 emobile_section">
                      <div class="form-gorup">
                        <label for="ereceiver_mobile" class="font-weight-bold">Receiver Mobile No:</label>
                        <input type="text" name="receiver_mobile" class="form-control" id="ereceiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
                      </div>
                    </div>

                    <div class="col-md-3 emobile_section">
                      <div class="form-gorup">
                        <label for="etransection_id" class="font-weight-bold">Transection ID:</label>
                        <input type="text" name="transection_id" class="form-control" id="etransection_id" placeholder="Enter transection id" autocomplete="off">
                      </div>
                    </div>

                    <div class="col-md-3 emobile_section">
                      <div class="form-gorup">
                        <label for="emobile_document" class="font-weight-bold">Transection document:</label>
                        <input type="file" name="mobile_document" class="form-control" id="emobile_document" placeholder="Enter transection document">
                      </div>
                    </div>
                        <!-- mobile payment section end -->

                  </div>
                </div>

                <div class="col-md-12 text-right">
                  <button type="button" onclick="submitf()" class="btn submit_btn btn-sm btn-primary">Submit</button>
                </div> ';
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $payment_id = $input['payment_id'];
      $master = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->where('emp_id', $input['emp_id'])->first();
      if ($master->edit_status == 'open') {    
        $edit_id = Cash_requisition_payment_master_edit::max('edit_id')+1;
        $store_em = array();
        $store_em['company_id'] = $master->company_id;
        $store_em['edit_id'] = $edit_id;
        $store_em['payment_id'] = $master->payment_id;
        $store_em['emp_id'] = $master->emp_id;
        $store_em['payment_date'] = $master->payment_date;        
        $store_em['payment_type'] = $master->payment_type;
        $store_em['payment_method'] = $master->payment_method;        
        $store_em['payment_by'] = $master->payment_by;            
        $store_em['requisition_status'] = $master->requisition_status;
        $store_em['edit_by'] = $user_id;
        $store_em['total_payment'] = $master->total_payment; 
        $store_em['total_no_need_amount'] = $master->total_no_need_amount; 
        $store_em['cash_out_charge'] = $master->cash_out_charge;            
        $store_em['transaction_fee'] = $master->transaction_fee;              
        $store_em['edit_status'] = $master->edit_status;
        $store_em['count_date'] = $master->count_date;
        $store_em['created_at'] = Carbon::now();
        $result_em = Cash_requisition_payment_master_edit::insert($store_em);
        $details = Cash_requisition_payment_detail::where('company_id', $company_id)->where('payment_id', $master->payment_id)->get();
        foreach ($details as $key => $value) {
          $store_ed = array();
          $store_ed['edit_id'] = $edit_id;
          $store_ed['payment_id'] = $value->payment_id;
          $store_ed['company_id'] = $value->company_id;
          $store_ed['req_id'] = $value->req_id;
          $store_ed['amount'] = $value->amount;                           
          $store_ed['no_need_amount'] = $value->no_need_amount;              
          $store_ed['created_at'] = Carbon::now();
          $result_ed = Cash_requisition_payment_detail_edit::insert($store_ed);

          $cashbm = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->first();            
          $data_bmc = array();
          $data_bmc['due_amount'] = ($cashbm->due_amount + $value->amount + $value->no_need_amount);             
          $data_bmc['paid_amount'] = ($cashbm->paid_amount - $value->amount);
          $data_bmc['no_need_amount'] = ($cashbm->no_need_amount - $value->no_need_amount);
          $data_bmc['updated_at'] = Carbon::now();      
          Cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data_bmc);
          Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data_bmc);
          Cash_requisition_payment_detail::where('company_id', $company_id)->where('payment_id', $master->payment_id)->where('req_id', $value->req_id)->delete();
        }
        if ($master->payment_method == 'bank') {
          $bank = Cash_requisition_payment_bank::where('company_id', $company_id)->where('payment_id', $master->payment_id)->first();
          if ($bank) {
            $store_ebd = array();
            $store_ebd['edit_id'] = $edit_id;
            $store_ebd['company_id'] = $company_id;
            $store_ebd['payment_id'] = $payment_id;
            $store_ebd['cheque_no'] = $bank->cheque_no;
            $store_ebd['cheque_date'] = $bank->cheque_date;
            $store_ebd['account_id'] = $bank->account_id;
            $store_ebd['document'] = $bank->document;
            $store_ebd['created_at'] = Carbon::now();
            Cash_requisition_payment_bank_edit::insert($store_ebd);
            Cash_requisition_payment_bank::where('company_id', $company_id)->where('payment_id', $master->payment_id)->delete();
          }
        }

        if ($master->payment_method == 'bkash' || $master->payment_method == 'nagad' || $master->payment_method == 'racket') {
          $mobile = Cash_requisition_payment_mobile::where('company_id', $company_id)->where('payment_id', $master->payment_id)->first();
          if ($mobile) {
            $store_me = array();
            $store_me['edit_id'] = $edit_id;
            $store_me['company_id'] = $company_id;
            $store_me['payment_id'] = $payment_id;
            $store_me['transection_id'] = $mobile->transection_id;
            $store_me['account_id'] = $mobile->account_id;
            $store_me['receiver_mobile'] = $mobile->receiver_mobile;
            $store_me['created_at'] = Carbon::now();
            $store_me['document'] = $mobile->document;
            Cash_requisition_payment_mobile_edit::insert($store_me);
            Cash_requisition_payment_mobile::where('company_id', $company_id)->where('payment_id', $master->payment_id)->delete();
          }
        }  

          /// data udpate section
        $store_mu = array();
        $store_mu['payment_date'] = date_format(date_create($input['payment_date']),"Y-m-d");        
        $store_mu['payment_type'] = $input['payment_type'];
        $store_mu['payment_method'] = $input['payment_method'];        
        $store_mu['payment_by'] = $user_id;
        if (isset($input['auto_check'])) {
          $store_mu['requisition_status'] = 'updated';
          $store_mu['total_payment'] = str_replace(',','',$input['paid_amount']);
        }else{
          $store_mu['requisition_status'] = 'null';
          $store_mu['total_payment'] = str_replace(',','',$input['paid_amount']);
        }
        $store_mu['total_no_need_amount'] = str_replace(',','',$input['net_no_need_amount']);
        $store_mu['cash_out_charge'] = $input['cash_out_charge'];
        $store_mu['transaction_fee'] = $input['transaction_fee'];
        $store_mu['updated_at'] = Carbon::now();
        $result_m = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->where('emp_id', $master->emp_id)->update($store_mu);

            // data insert details table
        if (isset($input['amount'])) {
          foreach ($input['amount'] as $keyd => $value) {
            if (str_replace(',','',$input['amount'][$keyd]) >0 || str_replace(',','',$input['no_need_amount'][$keyd]) >0) {
              $store_ud = array();
              $store_ud['payment_id'] = $payment_id;
              $store_ud['company_id'] = $company_id;
              $store_ud['req_id'] = $input['req_id'][$keyd];              
              $store_ud['no_need_amount'] = str_replace(',','',$input['no_need_amount'][$keyd]);              
              $store_ud['amount'] = str_replace(',','',$input['amount'][$keyd]);              
              $store_ud['created_at'] = Carbon::now();             
              $update = Cash_requisition_payment_detail::insert($store_ud);
              if ($update) {
                $cashbm = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->first();            
                $datau_bmc = array();
                $datau_bmc['due_amount'] = ($cashbm->due_amount - (str_replace(',','',$input['amount'][$keyd]) + str_replace(',','',$input['no_need_amount'][$keyd])));             
                $datau_bmc['paid_amount'] = ($cashbm->paid_amount + str_replace(',','',$input['amount'][$keyd]));
                $datau_bmc['no_need_amount'] = ($cashbm->no_need_amount + str_replace(',','',$input['no_need_amount'][$keyd]));
                $datau_bmc['updated_at'] = Carbon::now();              
                Cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->update($datau_bmc);
                Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $input['req_id'][$keyd])->update($datau_bmc);   
              }           
            }
          }
        }

            // cash requisitionbank payment data insert
        if ($input['payment_method'] == 'bank') {
          $store_bd = array();
          $store_bd['company_id'] = $company_id;
          $store_bd['payment_id'] = $payment_id;
          $store_bd['cheque_no'] = $input['cheque_no'];
          $store_bd['cheque_date'] = date_format(date_create($input['cheque_date']),"Y-m-d");
          $store_bd['account_id'] = $input['bank_id'];
          $store_bd['created_at'] = Carbon::now();
          $image = $input->file('document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $payment_id.'_'.$ran.'.'.$ext;
            $upload_path = "images/requisition_payment/";
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $store_bd['document'] = $image_url;
            }
          }
          Cash_requisition_payment_bank::insert($store_bd);
        }

            // cash requisitionmobile payment data insert
        if ($input['payment_method'] == 'bkash' || $input['payment_type'] == 'nagad' || $input['payment_type'] == 'racket') {
          $data_mp = array();
          $data_mp['company_id'] = $company_id;
          $data_mp['payment_id'] = $payment_id;
          $data_mp['transection_id'] = $input['transection_id'];
          $data_mp['account_id'] = $input['mobile_banking_id'];
          $data_mp['receiver_mobile'] = $input['receiver_mobile'];
          $data_mp['created_at'] = Carbon::now();
          $image = $input->file('mobile_document');
          if ($image) {
            $ran = str_random(2);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $payment_id.'_'.$ran.'.'.$ext;
            $upload_path = "images/requisition_payment/";
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path,$image_full_name);
            if ($success) {
              $data_mp['document'] = $image_url;
            }
          }
          Cash_requisition_payment_mobile::insert($data_mp);
        }
        if ($result_m) {
          Toastr::success('Cash requisition payment updated successfully','Updated');
          return back();
        }else{
          Toastr::warning('Cash requisition payment updated fail','Fail');
          return back();
        }          
      }else{
        Toastr::warning('This payment already checked');
        return back();
      }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $user_id = Auth::user()->emp_id;
      $payment_id = $input['payment_id'];
      $master = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->where('emp_id', $input['emp_id'])->first();
      if ($master->edit_status == 'open') {
          $store_em = array();
          $store_em['company_id'] = $master->company_id;
          $store_em['payment_id'] = $master->payment_id;
          $store_em['emp_id'] = $master->emp_id;
          $store_em['payment_date'] = $master->payment_date;        
          $store_em['payment_type'] = $master->payment_type;
          $store_em['payment_method'] = $master->payment_method;        
          $store_em['payment_by'] = $master->payment_by;            
          $store_em['requisition_status'] = $master->requisition_status;
          $store_em['delete_by'] = $user_id;
          $store_em['total_payment'] = $master->total_payment; 
          $store_em['total_no_need_amount'] = $master->total_no_need_amount; 
          $store_em['cash_out_charge'] = $master->cash_out_charge;            
          $store_em['transaction_fee'] = $master->transaction_fee;             
          $store_em['edit_status'] = $master->edit_status;
          $store_em['count_date'] = $master->count_date;
          $store_em['created_at'] = Carbon::now();
          $result_em = Cash_requisition_payment_delete_master::insert($store_em);

          $details = Cash_requisition_payment_detail::where('company_id', $company_id)->where('payment_id', $master->payment_id)->get();
          foreach ($details as $key => $value) {
            $store_ed = array();
            $store_ed['payment_id'] = $value->payment_id;
            $store_ed['company_id'] = $value->company_id;
            $store_ed['req_id'] = $value->req_id;
            $store_ed['amount'] = $value->amount;                           
            $store_ed['no_need_amount'] = $value->no_need_amount;              
            $store_ed['created_at'] = Carbon::now();
            $result_ed = Cash_requisition_payment_detail_delete::insert($store_ed); 

            $cashbm = Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->first();            
            $data_bmc = array();
            $data_bmc['due_amount'] = ($cashbm->due_amount + $value->amount + $value->no_need_amount);             
            $data_bmc['paid_amount'] = ($cashbm->paid_amount - $value->amount);
            $data_bmc['no_need_amount'] = ($cashbm->no_need_amount - $value->no_need_amount);
            $data_bmc['updated_at'] = Carbon::now();              
            Cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data_bmc);
            Archive_cash_requisition_master::where('company_id', $company_id)->where('req_id', $value->req_id)->update($data_bmc);
            Cash_requisition_payment_detail::where('company_id', $company_id)->where('payment_id', $master->payment_id)->where('req_id', $value->req_id)->delete();
          }
          if ($master->payment_method == 'bank') {
            $bank = Cash_requisition_payment_bank::where('company_id', $company_id)->where('payment_id', $master->payment_id)->first();
            if ($bank) {
              $store_ebd = array();
              $store_ebd['company_id'] = $company_id;
              $store_ebd['payment_id'] = $payment_id;
              $store_ebd['cheque_no'] = $bank->cheque_no;
              $store_ebd['cheque_date'] = $bank->cheque_date;
              $store_ebd['account_id'] = $bank->account_id;
              $store_ebd['document'] = $bank->document;
              $store_ebd['created_at'] = Carbon::now();
              Cash_requisition_payment_bank_delete::insert($store_ebd);
              Cash_requisition_payment_bank::where('company_id', $company_id)->where('payment_id', $master->payment_id)->delete();
            }
          }

          if ($master->payment_method == 'bkash' || $master->payment_method == 'nagad' || $master->payment_method == 'racket') {
            $mobile = Cash_requisition_payment_mobile::where('company_id', $company_id)->where('payment_id', $master->payment_id)->first();
            if ($mobile) {
              $store_me = array();
              $store_me['company_id'] = $company_id;
              $store_me['payment_id'] = $payment_id;
              $store_me['transection_id'] = $mobile->transection_id;
              $store_me['account_id'] = $mobile->account_id;
              $store_me['receiver_mobile'] = $mobile->receiver_mobile;
              $store_me['created_at'] = Carbon::now();
              $store_me['document'] = $mobile->document;
              Cash_requisition_payment_mobile_delete::insert($store_me);
              Cash_requisition_payment_mobile::where('company_id', $company_id)->where('payment_id', $master->payment_id)->delete();
            }
          }
          $result_m = Cash_requisition_payment_master::where('company_id', $company_id)->where('payment_id', $payment_id)->where('emp_id', $input['emp_id'])->delete();
          if ($result_m) {
            Toastr::success('Cash requisition payment deleted successfully','Updated');
            return back();
          }else{
            Toastr::warning('Cash requisition payment deleted fail','Fail');
            return back();
          }        
      }else{
        Toastr::warning('This receipt already checked');
        return back();
      }
    }


    // pending cash requisition
    public function pending_requisition(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $emp_id = $request->employee_id;
      $requisitions = Archive_cash_requisition_master::where('company_id', $company_id)->where('emp_id', $emp_id)->whereNotNull('approve_by')->where('due_amount', '>', 0)->where('status','!=',2)->where('requisition_type','Individual')->orderby('req_date')->get();
      $result = '';
      $net = 0;
      $paid = 0;
      $due = 0;
      if (count($requisitions)> 0) {
        foreach ($requisitions as $key => $requisition) {
          $id = "'$requisition->req_id'";
          $approve = "";
          $requisitionAmount = $requisition->net_amount;
          $requisitionNetAmount = $requisition->net_amount + $requisition->over_payment;
          if(isset($requisition->over_payment_approve)){
            $requisitionAmount = $requisition->net_amount - $requisition->over_payment;
            $requisitionNetAmount = $requisition->net_amount;
          }elseif($requisition->over_payment>0){
            $approve = "<small class='bg-danger text-white p-1 rounded' >Not Approved</small>";
          } 
          $net += $requisitionNetAmount;
          $paid += $requisition->paid_amount;
          $due += $requisition->due_amount;
          if ($requisition->due_amount>0) {
            $result .= '<tr>
              <td class="p-1 align-middle " >'.date('d-m-Y', strtotime($requisition->req_date)).'</td>
              <td class="p-1 align-middle " >
                <span class="bg-success p-1" onclick="detailsf('.$id.')" >'.$requisition->req_id.'</span>
                <input type="hidden" name="req_id[]" class="req_id" value="'.$requisition->req_id.'">
              </td>
              <td class="p-1 align-middle text-right pr-2" >'.number_format($requisitionAmount,2).'</td>
              <td class="p-1 align-middle text-right pr-2" >'.number_format($requisition->over_payment,2).'</br>'.$approve.'</td>
              <td class="p-1 align-middle text-right pr-2" >'.number_format($requisitionNetAmount,2).'</td>
              <td class="p-1 align-middle text-right pr-2" >'.number_format($requisition->paid_amount,2).'</td>
              <td class="p-1 align-middle text-right pr-2" >
                '.number_format($requisition->due_amount,2).'
                <input type="hidden" name="due_amount[]" value="'.$requisition->due_amount.'" class="due_amount'.$requisition->req_id.'">
              </td>
              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="amount[]" value="0" class="form-control text-right pr-2  remark remark'.$requisition->req_id.'" readonly="true" onclick="this.select()" onkeyup="amountf('.$id.')"  autocomplete="off" >
              </td>
              <td class="p-1 align-middle " style="width:130px;" >
                <input type="text" name="no_need_amount[]" value="0" class="form-control text-right pr-2  no_need_amount no_need_amount'.$requisition->req_id.'" readonly="true" onclick="this.select()" onkeyup="noneed_amountf('.$id.')"  autocomplete="off" >
              </td>
              <td class="p-1 align-middle " >
                <input type="text"  value="'.number_format($requisition->due_amount).'" class="remaining  text-right pr-2 form-control remaining'.$requisition->req_id.'   "  name="remaining[]" readonly="true" autocomplete="off"  >
              </td>
              <td class="p-1 align-middle text-center" >
                <input type="checkbox"  value="'.$requisition->req_id.'" class="check check'.$requisition->req_id.'   "  name="check[]" onclick="requisition_checkf(value)" >
              </td>
            </tr>';
          }
        }
      }

      if ($due == 0) {
        $result .= '<tr><td colspan="11" class="text-center font-weight-bold" >This employee have no requisition!!!</td><tr>
          <tr class="bg-secondary">
          <td colspan="4" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
          <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>                          
          <td class="p-1" ><input type="text" value="0" class="form-control text-right pr-1" readonly="true" ></td>                          
          <td class="p-1" ><input type="text" name="net_payment" value="0" class="form-control total_received text-right pr-2" readonly="true" ></td>
          <td class="p-1" ><input type="text" name="net_no_need_amount" value="0" class="form-control total_no_need_amount text-right pr-2" readonly="true" ></td>
          <td class="p-1" ></td>
          <td class="p-1" ></td>
        </tr>';
      }else{
        $result .= '<tr class="bg-secondary">
          <td colspan="4" class="p-1 font-weight-bold text-right pr-1 align-middle"> Total </td>
          <td class="p-1" ><input type="text" value="'.number_format($net,2).'" class="form-control text-right pr-1" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="'.number_format($paid,2).'" class="form-control text-right pr-1" readonly="true" ></td>
          <td class="p-1" ><input type="text" value="'.number_format($due,2).'" class="form-control text-right pr-1" readonly="true" ></td>                          
          <td class="p-1" ><input type="text" name="net_payment" value="0" class="form-control total_received text-right pr-2" readonly="true" ></td>
          <td class="p-1" ><input type="text" name="net_no_need_amount" value="0" class="form-control total_no_need_amount text-right pr-2" readonly="true" ></td>
          <td class="p-1" ></td>
          <td class="p-1" ></td>
        </tr>';
      }
      return $result;
    }






}
