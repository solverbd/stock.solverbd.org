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

class IndividualTadaCashReqReportController extends Controller
{


    public function individual_tada_cash_report()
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
        return view('apps_report.individual_tada_cash_purpose_report', $data);
    }


        // individual tada purpose search
    public function individual_tada_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $pagination = '';
        $purpose_type_id = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','tada')->select('purpose_type_id')->pluck('purpose_type_id')->toArray();
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right">Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            if ($request->payment_type == 'paid') {       
                                $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount','>',0)->sum('amount');
                            }else{
                                $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->sum('amount');
                            }
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                
            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                if ($tada->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->whereBetween('tada_date',[$from_date,$to_date])->get();
                        }else{
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->whereBetween('tada_date',[$from_date,$to_date])->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable">';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Tada Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    if ($request->payment_type == 'paid') {       
                                        $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount','>',0)->sum('amount');
                                    }else{
                                        $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->sum('amount');
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->get();            
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Tada Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                        if ($tada->paid_amount == 0) {
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }else{
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->sum('amount');
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                    <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            if ($request->payment_type == 'paid') {       
                                $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                            }else{
                                $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                            }
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                
            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center>'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                if ($tada->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->get();      
                        }else{
                            $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable">';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Tada Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    if ($request->payment_type == 'paid') {       
                                        $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                                    }else{
                                        $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Tada Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($tadas as $keyt=>$tada){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($tada->amaster->factory)) {
                                        $result .= $tada->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                        if ($tada->paid_amount == 0) {
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }else{
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $tada->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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



        // individual tada pagination search
    public function individual_tada_pagination_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $net_amount = 0;        
        $purpose_type_id = Cash_req_purpose::where('company_id', $company_id)->where('purpose_type','tada')->select('purpose_type_id')->pluck('purpose_type_id')->toArray();
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->whereBetween('tada_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->whereBetween('tada_date',[$from_date,$to_date])->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                if ($tada->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('tada_date',[$from_date,$to_date])->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }
        }else{
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->orderBy('tada_date','ASC')->get();
                }else{
                    $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->orderBy('tada_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $tadas = Archive_tada_detail_view::with('amaster','tada_payment','master')->where('company_id',$company_id)->where('emp_id',$employee->emp_id)->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="tadaTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Tada Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($tadas as $keyt=>$tada){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($tada->tada_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($tada->amaster->factory)) {
                                $result .= $tada->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $tada->purpose_type_id) {
                                if ($tada->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span  style="border-bottom: 1px solid red">'.number_format($tada->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($tada->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $tada->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_tada_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';

            }
        }  
     
        return $result;
    }


        // individual cash requisition search
    public function individual_cash_requisition_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $pagination = '';
        $purpose_type_id = Cash_req_purpose::where('company_id', $company_id)->whereIn('purpose_type',array('cash_requisition'))->select('purpose_type_id')->pluck('purpose_type_id')->toArray();
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }

                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            if ($request->payment_type == 'paid') {
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                            }else{
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                            }
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>'; 
                
            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->get();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        $result .= '<tr>
                            <td class="align-middle text-center">'. ++$keyt .'</td>
                            <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                            $result .= '<td class="align-middle text-capitalize">';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>';
                            foreach($purposes as $keytp=>$purposet){
                                $tdcolno = $tdcol_total - $keytp;
                                $frontcolno = $tdcol_total - $tdcolno;
                                if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                    if ($requisition->paid_amount == 0) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }else{
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }
                                }
                            }
                        $result .= '</tr>';
                        $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Purpose Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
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
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->whereBetween('req_date',[$from_date,$to_date])->get();      
                        }else{
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->whereBetween('req_date',[$from_date,$to_date])->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Requisition Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    if ($request->payment_type == 'paid') {
                                        $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->whereBetween('req_date',[$from_date,$to_date])->sum('amount');
                                    }else{
                                        $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->whereBetween('req_date',[$from_date,$to_date])->sum('amount');
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                        $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->get();
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Requisition Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                        if ($requisition->paid_amount == 0) {
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }else{
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                      </form>
                    </div>';
                }

            }
        }else{
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            if ($request->payment_type == 'paid') {
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                            }else{
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                            }
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                    <input  type="hidden" name="payment_type" value="'.$request->payment_type.'" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
            }elseif (isset($request->emp_id)) {
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->get();
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                        $result .= '<tr>
                            <td class="align-middle text-center">'. ++$keyt .'</td>
                            <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                            $result .= '<td class="align-middle text-capitalize">';
                                if (isset($requisition->amaster->factory)) {
                                    $result .= $requisition->amaster->factory->company_name;
                                }else{
                                    $result .= '---';
                                }
                            $result .= '</td>';
                            foreach($purposes as $keytp=>$purposet){
                                $tdcolno = $tdcol_total - $keytp;
                                $frontcolno = $tdcol_total - $tdcolno;
                                if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                    if ($requisition->paid_amount == 0) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }else{
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                    }
                                }
                            }
                        $result .= '</tr>';
                        $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Purpose Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                    <input  type="hidden" name="payment_type" value="" >
                    <sapn class="text-capitalize font-weight-bold" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
                  </form>
                </div>';
                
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
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount','>',0)->get();
                        }else{
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->where('paid_amount',0)->get();
                        }
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable" >';
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Requisition Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                        for ($i=1; $i <= $frontcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                        $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                        if ($tdcol_total != $keytp) {
                                            for ($i=2; $i <= $tdcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                        }
                                        
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    if ($request->payment_type == 'paid') {
                                        $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                                    }else{
                                        $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                        <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                            $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                            $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id', $employee->emp_id)->get();
                            $result .= '<tr class="bg-info">
                                <th class="align-middle text-center">SL</th>
                                <th class="align-middle">Requisition Date</th>
                                <th class="align-middle">Factory</th>';
                                $tdcol_total = 0;
                                foreach($purposes as $keytp=>$purposet){
                                    $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                                    $tdcol_total = ++$keytp;
                                }
                            $result .= '</tr>';
                            $net_purpose_amount = 0;
                            foreach($requisitions as $keyt=>$requisition){
                              $result .= '<tr>
                                <td class="align-middle text-center">'. ++$keyt .'</td>
                                <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                                $result .= '<td class="align-middle text-capitalize">';
                                    if (isset($requisition->amaster->factory)) {
                                        $result .= $requisition->amaster->factory->company_name;
                                    }else{
                                        $result .= '---';
                                    }
                                $result .= '</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $tdcolno = $tdcol_total - $keytp;
                                    $frontcolno = $tdcol_total - $tdcolno;
                                    if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                        if ($requisition->paid_amount == 0) {
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }else{
                                            for ($i=1; $i <= $frontcolno; $i++) {
                                                $result .= '<td class="align-middle text-right">0.00</td>';
                                            }
                                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                            if ($tdcol_total != $keytp) {
                                                for ($i=2; $i <= $tdcolno; $i++) {
                                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                                }
                                            }
                                        }
                                    }
                                }
                              $result .= '</tr>';
                              $net_purpose_amount += $requisition->amount;
                            }
                            $keyspan = 0;
                            $result .= '<tr>
                                <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                                foreach($purposes as $keytp=>$purposet){
                                    $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                                    $keyspan = $keytp+3;
                                }
                            $result .= '</tr>
                            <tr>
                                <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                                <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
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
                        <input  type="hidden" name="payment_type" value="" >
                        <sapn class="text-capitalize font-weight-bold text-center" >'.strtolower($employee->first_name) .' '. strtolower($employee->last_name).'</sapn>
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


        // individual cash requisition pagination search
    public function individual_cash_requisition_pagination_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $result = '';
        $net_amount = 0;        
        $purpose_type_id = Cash_req_purpose::where('company_id', $company_id)->whereIn('purpose_type',array('cash_requisition'))->select('purpose_type_id')->pluck('purpose_type_id')->toArray();
        if (isset($request->date)) {
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->whereBetween('req_date',[$from_date,$to_date])->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                if ($requisition->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->whereBetween('req_date',[$from_date,$to_date])->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }
        }else{
            if (isset($request->emp_id) && isset($request->payment_type)) {
                $net_purpose_amount = 0;                
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first(); 
                if ($request->payment_type == 'paid') {
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount','>',0)->orderBy('req_date','ASC')->get();
                }else{
                    $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                    $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->where('paid_amount',0)->orderBy('req_date','ASC')->get();
                }
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                for ($i=1; $i <= $frontcolno; $i++) {
                                    $result .= '<td class="align-middle text-right">0.00</td>';
                                }
                                $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                if ($tdcol_total != $keytp) {
                                    for ($i=2; $i <= $tdcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            if ($request->payment_type == 'paid') {
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount','>',0)->sum('amount');
                            }else{
                                $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->where('paid_amount',0)->sum('amount');
                            }
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';
                
            }else{
                $employee = Employee::where('company_id',$company_id)->where('emp_id',$request->emp_id)->select('emp_id','company_id','first_name','last_name')->first();                
                $purposes = Archive_cash_requisition_detail_view::where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->groupBy('purpose_type_id')->select('purpose_type_id','purpose_name')->orderBy('purpose_name')->get();
                $requisitions = Archive_cash_requisition_detail_view::with('amaster','requisition_payment','master')->where('company_id',$company_id)->whereIn('purpose_type_id', $purpose_type_id)->where('emp_id',$employee->emp_id)->get();            
                $result .= '<h4 class="text-capitalize bg-primary mb-0 p-2 text-center" >'. strtolower($employee->first_name) .' '. strtolower($employee->last_name) .'</h4>
                <table class="table table-striped table-hover table-border mb-3 pb-3" id="cashTable">';
                    $result .= '<tr class="bg-info">
                        <th class="align-middle text-center">SL</th>
                        <th class="align-middle">Requisition Date</th>
                        <th class="align-middle">Factory</th>';
                        $tdcol_total = 0;
                        foreach($purposes as $keytp=>$purposet){
                            $result .= '<th class="align-middle text-capitalize text-center">'. ucfirst(strtolower($purposet->purpose_name)) .'</th>';
                            $tdcol_total = ++$keytp;
                        }
                    $result .= '</tr>';
                    $net_purpose_amount = 0;
                    foreach($requisitions as $keyt=>$requisition){
                      $result .= '<tr>
                        <td class="align-middle text-center">'. ++$keyt .'</td>
                        <td class="align-middle">'. date('d-m-Y', strtotime($requisition->req_date)) .'</td>';
                        $result .= '<td class="align-middle text-capitalize">';
                            if (isset($requisition->amaster->factory)) {
                                $result .= $requisition->amaster->factory->company_name;
                            }else{
                                $result .= '---';
                            }
                        $result .= '</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $tdcolno = $tdcol_total - $keytp;
                            $frontcolno = $tdcol_total - $tdcolno;
                            if ($purposet->purpose_type_id == $requisition->purpose_type_id) {
                                if ($requisition->paid_amount == 0) {
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td class="align-middle font-weight-bold text-right"><span style="border-bottom: 1px solid red;">'.number_format($requisition->amount,2).'</span></td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }else{
                                    for ($i=1; $i <= $frontcolno; $i++) {
                                        $result .= '<td class="align-middle text-right">0.00</td>';
                                    }
                                    $result .= '<td  class="align-middle font-weight-bold text-right">'.number_format($requisition->amount,2).'</td>';
                                    if ($tdcol_total != $keytp) {
                                        for ($i=2; $i <= $tdcolno; $i++) {
                                            $result .= '<td class="align-middle text-right">0.00</td>';
                                        }
                                    }
                                }
                            }
                        }
                      $result .= '</tr>';
                      $net_purpose_amount += $requisition->amount;
                    }
                    $keyspan = 0;
                    $result .= '<tr>
                        <td colspan="3" class="align-middle font-weight-bold text-right" >Net Total Amount</td>';
                        foreach($purposes as $keytp=>$purposet){
                            $purposes_amount = Archive_cash_requisition_detail_view::where('company_id',$company_id)->where('emp_id', $employee->emp_id)->where('purpose_type_id', $purposet->purpose_type_id)->sum('amount');
                            $result .= '<td class="align-middle font-weight-bold text-right">'.number_format($purposes_amount,2).'</td>';
                            $keyspan = $keytp+3;
                        }
                    $result .= '</tr>
                    <tr>
                        <td colspan="'.$keyspan.'" class="align-middle font-weight-bold text-right">Total Amount</td>
                        <td class="align-middle font-weight-bold text-right">'.number_format($net_purpose_amount,2).'</td>
                    </tr>
                </table>';

            }
        }
     
        return $result;
    }



}
