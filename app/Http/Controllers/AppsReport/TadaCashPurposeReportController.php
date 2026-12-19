<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Archive_tada_master;
use App\Model\Archive_cash_requisition_master;
use App\Model\Archive_tada_detail_view;
use App\Model\Tada_payment_detail;
use App\Model\Cash_req_purpose;
use App\Model\Employee;
use App\Model\Archive_cash_requisition_detail_view;

use Auth;
class TadaCashPurposeReportController extends Controller
{
    public function tada_cash_report()
    {
        $company_id = Auth::user()->company_id;
        $from = "01-".date("m-Y");
        $to = date("d-m-Y");
        $from_date = date_format(date_create($from),"Y-m-d");
        $to_date = date_format(date_create($to),"Y-m-d");
        $temp_ids = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
        $cemp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
        $data['tada_employees'] = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
        $data['cash_employees'] = Employee::where('company_id',$company_id)->whereIn('emp_id',$cemp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
        $data['employees'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('last_name')->where('status',1)->get();
        $data['purposes'] = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','tada')->orderBy('name')->get();
        return view('apps_report.tada_cash_purpose_report', $data);
    }


    // tada cash purpose report function
    public function tada_cash_purpose(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $result = '';
        if($request->type == 'tada'){
            $purposes = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','tada')->orderBy('name')->get();
            $result .= '<option value="">Select Purpose</option>';
            foreach($purposes as $key=>$purpose){
              $result .= '<option value="'. $purpose->purpose_type_id .'" class="text-capitalize">'. strtolower($purpose->name) .'</option>';
            }
        }else{
            $purposes = Cash_req_purpose::where('company_id', $company_id)->whereIn('purpose_type',array('cash_requisition','office_expenses_requisition'))->orderBy('name')->get();
            $result .= '<option value="">Select Purpose</option>';
            foreach($purposes as $key=>$purpose){
              $result .= '<option value="'. $purpose->purpose_type_id .'" class="text-capitalize">'. strtolower($purpose->name) .'</option>';
            }
        }
        return $result;
    }



        // tada purpose search
    public function tada_purpose_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $pagination = '';
        $net_amount = 0;        
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('tada_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                    }else{
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id) && isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount','>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        if ($request->payment_type == 'paid') {
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount','>',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }else{
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >'; 
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id)) {
                $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';   
                        $result .= '<tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                              
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        $net_purpose_amount = 0;
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                                $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                                
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount;
                        }
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right"  >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount', '>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        if ($request->payment_type == 'paid') {
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }else{
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                        foreach($purposes as $keytp=>$purposet){     
                            if ($request->payment_type == 'paid') {       
                                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();      
                            }else{      
                                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();
                            }            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }else {
                $temp_ids = Archive_tada_master::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                        foreach($purposes as $keytp=>$purposet){            
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">                        
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }
        }else{
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('tada_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                    }else{
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id) && isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount','>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        if ($request->payment_type == 'paid') {
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }else{
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >'; 
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                  <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="tada" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id)) {
                $temp_ids = Archive_tada_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';   
                        $result .= '<tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                              
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        $net_purpose_amount = 0;
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                                $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                                
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount;
                        }
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right"  >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_tada_master::where('company_id',$company_id)->where('paid_amount', '>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_tada_master::where('company_id',$company_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        if ($request->payment_type == 'paid') {
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }else{
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                        foreach($purposes as $keytp=>$purposet){     
                            if ($request->payment_type == 'paid') {       
                                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->where('purpose_type_id', $purposet->purpose_type_id)->get();      
                            }else{      
                                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->where('purpose_type_id', $purposet->purpose_type_id)->get();
                            }            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }else {
                $temp_ids = Archive_tada_master::where('company_id',$company_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $tada_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($tada_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                        foreach($purposes as $keytp=>$purposet){            
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Tada ID</th>
                              <th>Tada Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Log Book</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                                if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $tada->tada_id .'</td>
                                <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                                <td>';
                                    if(isset($tada->tada_payment)){
                                        $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $tada->details .'</td>
                                <td>'. number_format($tada->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($tada->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="tadaPaginationf('.$id.')">
                      <form action="" method="post" id="tadaEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="search_type" value="tada" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }
                
            }
        }  

        $data = array(
            'tada' => $result,
            'employee' => $pagination,
        );     
        return json_encode($data);
    }


        // tada purpose pagination search
    public function tada_purpose_pagination_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $net_amount = 0;        
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>'; 
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('tada_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';  

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                    }else{
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }
        }else{
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('tada_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Tada ID</th>
                          <th>Tada Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Log Book</th>
                          <th>Status</th>
                        </tr>';
                        foreach($tadas as $keyt=>$tada){
                            if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $tada->tada_id .'</td>
                            <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                            <td>';
                                if(isset($tada->tada_payment)){
                                    $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($tada->amaster->factory)) {
                                    $result .= $tada->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $tada->details .'</td>
                            <td>'. number_format($tada->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($tada->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $tada->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                    }else{
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Tada ID</th>
                      <th>Tada Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Log Book</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                        if ($tada->master) {
                                $img= $tada->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $tada->tada_id .'</td>
                        <td>'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>
                        <td>';
                            if(isset($tada->tada_payment)){
                                $result .= date('d-m-Y', strtotime($tada->tada_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $tada->details .'</td>
                        <td>'. number_format($tada->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($tada->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';

            }
        }  
     
        return $result;
    }


        // cash requisition purpose search
    public function cash_requisition_purpose_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $pagination = '';
        $net_amount = 0;        
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('req_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                    }else{
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id) && isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount','>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        if ($request->payment_type == 'paid') {
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount','>',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }else{
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >'; 
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="'.$from_date.'" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id)) {
                $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id',$request->purpose_type_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';   
                        $result .= '<tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                              
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        $net_purpose_amount = 0;
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                                $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                                
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount;
                        }
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right"  >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount', '>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        if ($request->payment_type == 'paid') {
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }else{
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                        foreach($purposes as $keytp=>$purposet){     
                            if ($request->payment_type == 'paid') {       
                                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();      
                            }else{      
                                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();
                            }            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }else {
                $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                        foreach($purposes as $keytp=>$purposet){            
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">                        
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="'.$from_date.'" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }
        }else{
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('req_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold btn-primary btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="'.$purpose->purpose_type_id.'" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                    }else{
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id) && isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount','>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        if ($request->payment_type == 'paid') {
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }else{
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >'; 
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                $active = 'btn-primary';
                
                $id = "'$employee->emp_id'";
                $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                  <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                    <input  type="hidden" name="_token" value="'.csrf_token().'" >
                    <input  type="hidden" name="date" value="" >
                    <input  type="hidden" name="search_type" value="cash" >
                    <input  type="hidden" name="from_date" value="'.$from_date.'" >
                    <input  type="hidden" name="to_date" value="'.$to_date.'" >
                    <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                    <input  type="hidden" name="purpose_type_id" value="" >
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->purpose_type_id)) {
                $temp_ids = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';   
                        $result .= '<tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->purpose_name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                              
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        $net_purpose_amount = 0;
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                                $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                                
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount;
                        }
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right"  >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="'.$request->purpose_type_id.'" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }elseif (isset($request->payment_type)) {
                if ($request->payment_type == 'paid') {
                    $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->where('paid_amount', '>',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }else{
                    $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->where('paid_amount',0)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                }
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        if ($request->payment_type == 'paid') {
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }else{
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                        foreach($purposes as $keytp=>$purposet){     
                            if ($request->payment_type == 'paid') {       
                                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->where('purpose_type_id', $purposet->purpose_type_id)->get();      
                            }else{      
                                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->where('purpose_type_id', $purposet->purpose_type_id)->get();
                            }            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }else {
                $temp_ids = Archive_cash_requisition_master::where('company_id',$company_id)->groupBy('emp_id')->select('emp_id')->pluck('emp_id')->toArray();
                $requisition_employees = Employee::where('company_id',$company_id)->whereIn('emp_id',$temp_ids)->select('emp_id','company_id','first_name','last_name')->orderBy('first_name')->orderBy('last_name')->get();
                foreach($requisition_employees as $keyte=>$employee){
                    if ($keyte == 0) {
                        $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                            <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                        foreach($purposes as $keytp=>$purposet){            
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                            $result .= '<tr>
                              <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                            </tr>
                            <tr class="bg-info">
                              <th>SL</th>
                              <th>Requisition ID</th>
                              <th>Requisition Date</th>
                              <th>Payment Date</th>
                              <th>Factory</th>                              
                              <th>Detail</th>
                              <th>Amount</th>
                              <th>Picture</th>
                              <th>Status</th>
                            </tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                                if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                              $result .= '<tr>
                                <td>'. ++$keyt .'</td>
                                <td>'. $requisition->req_id .'</td>
                                <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                                <td>';
                                    if(isset($requisition->requisition_payment)){
                                        $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                    }else{
                                        $result .= '---';
                                    }
                                    $result .= '</td>
                                <td class="text-capitalize" >';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>                                
                                <td>'. $requisition->details .'</td>
                                <td>'. number_format($requisition->amount,2) .'</td>
                                <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                                <td>';
                                  if($requisition->paid_amount>0){
                                    $result .= '<span class="bg-primary text-white" >Paid</span>';
                                  }else{
                                    $result .= '<span class="bg-danger text-white" >Pending</span>';
                                  }
                                $result .= '</td>
                              </tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_purpose_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>';
                            $net_amount += $net_purpose_amount;
                          }
                        $result .= '<tr>
                                <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                                <td class="font-weight-bold text-right"  >
                                    '.number_format($net_amount,2).'
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>';
                        $active = 'btn-primary';
                    }else{
                        $active = 'btn-info';
                    }
                    $id = "'$employee->emp_id'";
                    $pagination .= '<div class="col-md-1 px-0 mr-1 mb-2 pagination pagination'.$employee->emp_id.' font-weight-bold '.$active.' btn-sm text-center" onclick="cashPaginationf('.$id.')">
                      <form action="" method="post" id="cashEmployeeForm'.$employee->emp_id.'">
                        <input  type="hidden" name="_token" value="'.csrf_token().'" >
                        <input  type="hidden" name="search_type" value="cash" >
                        <input  type="hidden" name="date" value="" >
                        <input  type="hidden" name="from_date" value="'.$from_date.'" >
                        <input  type="hidden" name="to_date" value="'.$to_date.'" >
                        <input  type="hidden" name="emp_id" value="'.$employee->emp_id.'" >
                        <input  type="hidden" name="purpose_type_id" value="" >
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }
                
            }
        }  

        $data = array(
            'cash' => $result,
            'employee' => $pagination,
        );     
        return json_encode($data);
    }


        // cash requisition purpose pagination search
    public function cash_requisition_purpose_pagination_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $net_amount = 0;        
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>'; 
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('req_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';  

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                    }else{
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }
        }else{
            if (isset($request->emp_id) && isset($request->purpose_type_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                if ($request->payment_type == 'paid') {
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purpose->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';
                
            }elseif (isset($request->emp_id) && isset($request->purpose_type_id)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                $purpose = Cash_req_purpose::where('company_id',$company_id)->where('purpose_type_id',$request->purpose_type_id)->select('purpose_type_id','name')->first(); 
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('emp_id',$employee->emp_id)->where('company_id',$company_id)->where('purpose_type_id', $purpose->purpose_type_id)->orderBy('req_date','ASC')->get();
                
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >
                        <tr>
                          <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purpose->name) .'</th>
                        </tr>
                        <tr class="bg-info">
                          <th>SL</th>
                          <th>Requisition ID</th>
                          <th>Requisition Date</th>
                          <th>Payment Date</th>
                          <th>Factory</th>                          
                          <th>Detail</th>
                          <th>Amount</th>
                          <th>Picture</th>
                          <th>Status</th>
                        </tr>';
                        foreach($requisitions as $keyt=>$requisition){
                            if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                          $result .= '<tr>
                            <td>'. ++$keyt .'</td>
                            <td>'. $requisition->req_id .'</td>
                            <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                            <td>';
                                if(isset($requisition->requisition_payment)){
                                    $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>
                            <td class="text-capitalize" >';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>                            
                            <td>'. $requisition->details .'</td>
                            <td>'. number_format($requisition->amount,2) .'</td>
                            <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                            <td>';
                              if($requisition->paid_amount>0){
                                $result .= '<span class="bg-primary text-white" >Paid</span>';
                              }else{
                                $result .= '<span class="bg-danger text-white" >Pending</span>';
                              }
                            $result .= '</td>
                          </tr>';
                          $net_purpose_amount += $requisition->amount; 
                        }                  
                        $result .= '<tr>
                            <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                            <td class="font-weight-bold text-right" >
                                '.number_format($net_purpose_amount,2).'
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>';

            }elseif (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){  
                    if ($request->payment_type == 'paid') {
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                    }else{
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                    }            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                foreach($purposes as $keytp=>$purposet){            
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->get();            
                    $result .= '<tr>
                      <th class="text-capitalize bg-secondary text-center" colspan="9" >'. strtoupper($purposet->purpose_name) .'</th>
                    </tr>
                    <tr class="bg-info">
                      <th>SL</th>
                      <th>Requisition ID</th>
                      <th>Requisition Date</th>
                      <th>Payment Date</th>
                      <th>Factory</th>                              
                      <th>Detail</th>
                      <th>Amount</th>
                      <th>Picture</th>
                      <th>Status</th>
                    </tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        if ($requisition->master) {
                                $img= $requisition->master->image;
                            }else{
                                $img = '';
                            }                          
                      $result .= '<tr>
                        <td>'. ++$keyt .'</td>
                        <td>'. $requisition->req_id .'</td>
                        <td>'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>
                        <td>';
                            if(isset($requisition->requisition_payment)){
                                $result .= date('d-m-Y', strtotime($requisition->requisition_payment->payment_date));
                            }else{
                                $result .= '---';
                            }
                            $result .= '</td>
                        <td class="text-capitalize" >';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>                                
                        <td>'. $requisition->details .'</td>
                        <td>'. number_format($requisition->amount,2) .'</td>
                        <td><img src="http://solverapps.solverbd.com/'.$img.'" alt="" width="30px" height="30px" onclick="bigimgf(src)" ></td>
                        <td>';
                          if($requisition->paid_amount>0){
                            $result .= '<span class="bg-primary text-white" >Paid</span>';
                          }else{
                            $result .= '<span class="bg-danger text-white" >Pending</span>';
                          }
                        $result .= '</td>
                      </tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_purpose_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>';
                    $net_amount += $net_purpose_amount;
                  }
                $result .= '<tr>
                        <td colspan="6" class="font-weight-bold text-right" >Net Total Amount</td>
                        <td class="font-weight-bold text-right"  >
                            '.number_format($net_amount,2).'
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>';

            }
        }  
     
        return $result;
    }




}
