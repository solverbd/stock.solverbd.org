<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Leave_application;
use App\Model\Leave_category;
use App\Model\Employee;

use Auth;
use Toastr;
use Validator;
use Carbon\Carbon;
use DateTime;

class LeaveReportController extends Controller
{

    // leave report function  start
    public function leave_report()
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = [];
        $data['leaves'] = Leave_application::with('employee')->where('company_id', $company_id)->whereYear('from_date', date('Y'))->latest()->get();

        $data['leave_cat'] = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();
        return view('report.leave_report', $data);
    }


    // leave approve update function
    public function leave_approve_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $approve_by = Auth::user()->emp_id;

        $data_m           = array();
        $data_m['status']       = 'locked';
        $data_m['approve_by']     = $approve_by;
        $data_m['approve_time']     = Carbon::now();
        $data_m['updated_at']     = Carbon::now();
        $result = Leave_application::where('leave_id',$request->leave_id)->where('company_id',$company_id)->update($data_m);
        if ($result) {
          return 1;
        } else {
          return 0;
        }
    }

    public function leave_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $input = $request->all();
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $leave_cat_id = $request->leave_cat_id;
        $result = '';
        if (isset($input['from_date']) && isset($input['status']) && isset($input['emp_id']) && isset($input['leave_cat_id'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->whereNotNull('approve_by')->where('leave_cat_id', $leave_cat_id)->where('user_id', $input['emp_id'])->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->whereNull('approve_by')->where('leave_cat_id', $leave_cat_id)->where('user_id', $input['emp_id'])->latest()->get();
          }          

        }elseif (isset($input['from_date']) && isset($input['leave_cat_id']) && isset($input['emp_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('leave_cat_id', $leave_cat_id)->where('user_id', $input['emp_id'])->latest()->get();

        }elseif (isset($input['from_date']) && isset($input['leave_cat_id']) && isset($input['status'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('leave_cat_id', $leave_cat_id)->whereNotNull('approve_by')->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('leave_cat_id', $leave_cat_id)->whereNull('approve_by')->latest()->get();
          }
        }elseif (isset($input['from_date']) && isset($input['status']) && isset($input['emp_id'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                  $query->whereBetween('from_date', [$from_date, $to_date])
                        ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->whereNotNull('approve_by')->where('user_id', $input['emp_id'])->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                  $query->whereBetween('from_date', [$from_date, $to_date])
                        ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->whereNull('approve_by')->where('user_id', $input['emp_id'])->latest()->get();
          }
        }elseif (isset($input['status']) && isset($input['leave_cat_id']) && isset($input['emp_id'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->whereNotNull('approve_by')->where('leave_cat_id', $leave_cat_id)->where('user_id', $input['emp_id'])->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->whereNull('approve_by')->where('leave_cat_id', $leave_cat_id)->where('user_id', $input['emp_id'])->latest()->get();
          }
        }elseif (isset($input['from_date']) && isset($input['status'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->whereNotNull('approve_by')->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->whereNull('approve_by')->latest()->get();
          }
        }elseif (isset($input['status']) && isset($input['leave_cat_id'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->whereNotNull('approve_by')->where('leave_cat_id', $leave_cat_id)->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->whereNull('approve_by')->where('leave_cat_id', $leave_cat_id)->latest()->get();
          }

        }elseif (isset($input['status']) && isset($input['emp_id'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->whereNotNull('approve_by')->where('user_id', $input['emp_id'])->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->whereNull('approve_by')->where('user_id', $input['emp_id'])->latest()->get();
          }

        }elseif (isset($input['from_date']) && isset($input['leave_cat_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('leave_cat_id', $leave_cat_id)->latest()->get();

        }elseif (isset($input['from_date']) && isset($input['emp_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('user_id', $input['emp_id'])->latest()->get();

        }elseif (isset($input['emp_id']) && isset($input['leave_cat_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where('user_id', $input['emp_id'])->where('leave_cat_id', $leave_cat_id)->latest()->get();

        }elseif (isset($input['leave_cat_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $leave_cat_id)->latest()->get();

        }elseif (isset($input['from_date'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->latest()->get();

        }elseif (isset($input['to_date'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->latest()->get();

        }elseif (isset($input['status'])) {
          if ($input['status'] == 1) {
            $leaves = Leave_application::where('company_id', $company_id)->whereNotNull('approve_by')->latest()->get();
          }else{
            $leaves = Leave_application::where('company_id', $company_id)->whereNull('approve_by')->latest()->get();
          }

        }elseif (isset($input['emp_id'])) {
          $leaves = Leave_application::where('company_id', $company_id)->where('user_id', $input['emp_id'])->latest()->get();

        }else {
          $leaves = Leave_application::where('company_id', $company_id)->whereYear('from_date', date('Y'))->latest()->get();
          
        }

            if (count($leaves) > 0) {
                foreach($leaves as $key=>$data){
                  $result .= '<tr>
                    <td class="align-middle text-center">'. ++$key .'</td>';
                    if(isset($data->employee)){
                      $result .= '<td class="align-middle text-center text-capitalize">'. $data->employee->first_name .'  '. $data->employee->last_name .'</td>';
                    }else{
                      $result .= '<td class="align-middle text-center">'. $data->user_id .'</td>';
                    }
                    $result .= '<td class="align-middle text-center text-capitalize">'. $data->purpose_of_leave .'</td>
                    <td class="align-middle text-center">'. date('d F, Y', strtotime($data->from_date)) .' <span class="font-weight-bold"> to </span> '. date('d F, Y', strtotime($data->to_date)) .'</td>
                    <td class="align-middle text-center">'. $data->total_leave .'</td>
                    <td class="align-middle text-center text-capitalize">'. $data->destination_address .'</td>
                    <td class="align-middle text-center text-capitalize">'. $data->leave_cat->cat_name .'</td>';
                    if(isset($data->approve_by)) { 
                        $result .= '<td class="align-middle text-center bg-success bg-primary font-weight-bold">Approved</td>';
                    }else { 
                        $result .= '<td class="align-middle text-center bg-danger text-white bg-gradient font-weight-bold">Pending Approve</td>';
                    }
                    $result .= '<td class="align-middle text-center">';
                      if($data->approve_by == NULL && Auth::user()->user_type == 'management'){ 
                        $id = "'$data->leave_id '";
                        $result .= '<button class="btn btn-sm btn-primary mt-1" onclick="approvef('.$id.')"  style="font-size: 10px;" >Approve</button>';
                      }else { 
                        $result .= '<span class="mt-1 px-3" >...</span>';
                      }
                    $result .= '</td>
                  </tr>';
                }
            }else{
                $result .= '<tr>
                  <th colspan="9" class="text-center" >Result Not Found!!!</th>
                </tr>';
            }

        return $result;
    }



    public function emp_leave_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $leave_cat_id = $request->leave_cat_id;
        $status = $request->status;

        $result = '';

        if (isset($input['from_date'])  && isset($input['emp_id'])) {
          $emp = Employee::where('company_id', $company_id)->where('emp_id', $input['emp_id'])->first();
          $title = ''. $emp->first_name .' '. $emp->last_name .' Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';

          $leaves = Leave_application::groupBy('user_id')->where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('user_id', $input['emp_id'])->whereNotNull('approve_by')->latest()->get();

          $leave = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
            })->where('user_id', $input['emp_id'])->whereNotNull('approve_by')->sum('total_leave');

          $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
          $unuse_leave = $cat_total - $leave;

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          if (count($leaves) > 0) {
              foreach($leaves as $key=>$data){
                $result .= '<tr>                      
                  <td class="align-middle text-center py-1">'. ++$key .'</td>
                  <td class="align-middle py-1">'. $data->employee->first_name .'  '. $data->employee->last_name .'</td>
                  <td class="align-middle p-0">
                    <table class="table p-0 m-0" >
                      <tbody>
                        <tr>
                          <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                          <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                          <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>';
                  foreach($leave_cat as $key=>$data){
                      $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->where(function($query) use ($from_date, $to_date) {
                          $query->whereBetween('from_date', [$from_date, $to_date])
                                ->orWhereBetween('to_date', [$from_date, $to_date]);
                        })->where('user_id', $input['emp_id'])->whereNotNull('approve_by')->sum('total_leave');

                      $unuse_cat_leave = $data->total_day - $cat_leave;

                    $result .= '<td class="align-middle p-0" >  
                      <table class="table p-0 m-0" >
                        <tbody>
                          <tr>
                            <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                            <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                            <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                          </tr>
                        </tbody>
                      </table>
                    </td>';
                  }
                  $id = "'$emp->user_id'";
                  $result .= '<td class="align-middle text-center py-1" >
                    <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" >Details</button>
                    <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')"  style="font-size: 10px;" >Print</button>
                  </td>
                </tr>';
              }
          }else {
              $result .= '<tr>
                <th colspan="7" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }
        }elseif (isset($input['from_date']) && isset($input['status'])) {
          if ($status == 1) {
              $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();
              $title = 'All Active Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
          }elseif ($status == 0) {
              $employee = Employee::where('company_id', $company_id)->where('status', 0)->orderBy('first_name', 'asc')->get();
              $title = 'All Inactive Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
          }elseif ($status == 2) {
              $employee = Employee::where('company_id', $company_id)->orderBy('first_name', 'asc')->get();
              $title = 'All Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
          }else {
              $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();
              $title = 'All Active Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
          }

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          foreach($employee as $key=>$emp){
            $leave = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');
            
            $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
            $unuse_leave = $cat_total - $leave;

            $result .= '<tr>                      
              <td class="align-middle text-center py-1">'. ++$key .'</td>
              <td class="align-middle py-1">'. $emp->first_name .' '. $emp->last_name .'</td>
              <td class="align-middle p-0">
                <table class="table p-0 m-0" >
                  <tbody>
                    <tr>
                      <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                    </tr>
                  </tbody>
                </table>
              </td>';
              foreach($leave_cat as $key=>$data){
                $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->where(function($query) use ($from_date, $to_date) {
                    $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
                  })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');

                  $unuse_cat_leave = $data->total_day - $cat_leave;

                $result .= '<td class="align-middle p-0" >  
                  <table class="table p-0 m-0" >
                    <tbody>
                      <tr>
                        <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                        <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                      </tr>
                    </tbody>
                  </table>
                </td>';
              }
              $id = "'$emp->emp_id'";
              $result .= '<td class="align-middle text-center py-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" >Details</button>
                <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')"  style="font-size: 10px;" >Print</button>
              </td>              
            </tr>';
          }
        }elseif (isset($input['from_date'])) {
          $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          foreach($employee as $key=>$emp){
            $leave = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');
            
            $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
            $unuse_leave = $cat_total - $leave;

            $result .= '<tr>                      
              <td class="align-middle text-center py-1">'. ++$key .'</td>
              <td class="align-middle py-1">'. $emp->first_name .' '. $emp->last_name .'</td>
              <td class="align-middle p-0">
                <table class="table p-0 m-0" >
                  <tbody>
                    <tr>
                      <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                    </tr>
                  </tbody>
                </table>
              </td>';
              foreach($leave_cat as $key=>$data){
                $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->where(function($query) use ($from_date, $to_date) {
                    $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
                  })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');

                  $unuse_cat_leave = $data->total_day - $cat_leave;

                $result .= '<td class="align-middle p-0" >  
                  <table class="table p-0 m-0" >
                    <tbody>
                      <tr>
                        <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                        <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                      </tr>
                    </tbody>
                  </table>
                </td>';
              }
              $id = "'$emp->emp_id'";
              $result .= '<td class="align-middle text-center py-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')" style="font-size: 10px;" >Details</button>
                <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')" style="font-size: 10px;" >Print</button>
              </td>              
            </tr>';
          }

          $title = 'All Active Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
        }elseif (isset($input['to_date'])) {
          $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          foreach($employee as $key=>$emp){
            $leave = Leave_application::where('company_id', $company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');
            
            $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
            $unuse_leave = $cat_total - $leave;

            $result .= '<tr>                      
              <td class="align-middle text-center py-1">'. ++$key .'</td>
              <td class="align-middle py-1">'. $emp->first_name .' '. $emp->last_name .'</td>
              <td class="align-middle p-0">
                <table class="table p-0 m-0" >
                  <tbody>
                    <tr>
                      <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                    </tr>
                  </tbody>
                </table>
              </td>';
              foreach($leave_cat as $key=>$data){
                $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->where(function($query) use ($from_date, $to_date) {
                    $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
                  })->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');

                  $unuse_cat_leave = $data->total_day - $cat_leave;

                $result .= '<td class="align-middle p-0" >  
                  <table class="table p-0 m-0" >
                    <tbody>
                      <tr>
                        <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                        <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                      </tr>
                    </tbody>
                  </table>
                </td>';
              }
              $id = "'$emp->emp_id'";
              $result .= '<td class="align-middle text-center py-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')" style="font-size: 10px;" >Details</button>
                <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')" style="font-size: 10px;" >Print</button>
              </td>              
            </tr>';
          }

          $title = 'All Active Employee Leave Category Report From '.$request->from_date.' To '.$request->to_date.'';
        }elseif (isset($input['emp_id'])) {
          $emp = Employee::where('company_id', $company_id)->where('emp_id', $input['emp_id'])->first();
          $title = ''. $emp->first_name .' '. $emp->last_name .' Leave Category Report From  01-01-'.date('Y').' To '. date('d-m-Y') .'';

          $leaves = Leave_application::groupBy('user_id')->where('company_id', $company_id)->whereYear('from_date', date('Y'))->where('user_id', $input['emp_id'])->whereNotNull('approve_by')->latest()->get();

          $leave = Leave_application::where('company_id', $company_id)->whereYear('from_date', date('Y'))->whereNotNull('approve_by')->sum('total_leave');
          $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
          $unuse_leave = $cat_total - $leave;

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          if (count($leaves) > 0) {
              foreach($leaves as $key=>$data){
                $result .= '<tr>                      
                  <td class="align-middle text-center py-1">'. ++$key .'</td>
                  <td class="align-middle py-1">'. $data->employee->first_name .'  '. $data->employee->last_name .'</td>
                  <td class="align-middle p-0">
                    <table class="table p-0 m-0" >
                      <tbody>
                        <tr>
                          <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                          <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                          <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>';
                  foreach($leave_cat as $key=>$data){
                      $cat_leave = Leave_application::where('company_id', $company_id)->whereYear('from_date', date('Y'))->where('leave_cat_id', $data->leave_cat_id)->whereNotNull('approve_by')->sum('total_leave');
                      $unuse_cat_leave = $data->total_day - $cat_leave;

                    $result .= '<td class="align-middle p-0" >  
                      <table class="table p-0 m-0" >
                        <tbody>
                          <tr>
                            <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                            <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                            <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                          </tr>
                        </tbody>
                      </table>
                    </td>';
                  }
                  $id = "'$emp->emp_id'";
                  $result .= '<td class="align-middle text-center py-1" >
                    <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" >Details</button>
                    <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')"  style="font-size: 10px;" >Print</button>
                  </td>
                </tr>';
              }
          }else {
              $result .= '<tr>
                <th colspan="7" class="text-center" >Result Not Found!!!</th>
              </tr>';
          }
        }elseif (isset($input['status'])) {
            if ($status == 1) {
                $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();
                $title = 'All Active Employee Leave Category Report From  01-01-'.date('Y').' To '. date('d-m-Y') .'';
            }elseif ($status == 0) {
                $employee = Employee::where('company_id', $company_id)->where('status', 0)->orderBy('first_name', 'asc')->get();
                $title = 'All Inactive Employee Leave Category Report From  01-01-'.date('Y').' To '. date('d-m-Y') .'';
            }elseif ($status == 2) {
                $employee = Employee::where('company_id', $company_id)->orderBy('first_name', 'asc')->get();
                $title = 'All Employee Leave Category Report From  01-01-'.date('Y').' To '. date('d-m-Y') .'';
            }else {
                $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();
                $title = 'All Active Employee Leave Category Report From  01-01-'.date('Y').' To '. date('d-m-Y') .'';
            }

            $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

            foreach($employee as $key=>$emp){
              $leave = Leave_application::where('company_id', $company_id)->whereYear('from_date', date('Y'))->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');
              
              $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
              $unuse_leave = $cat_total - $leave;

              $result .= '<tr>                      
                <td class="align-middle text-center py-1">'. ++$key .'</td>
                <td class="align-middle py-1">'. $emp->first_name .' '. $emp->last_name .'</td>
                <td class="align-middle p-0">
                  <table class="table p-0 m-0" >
                    <tbody>
                      <tr>
                        <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                      </tr>
                    </tbody>
                  </table>
                </td>';
                foreach($leave_cat as $key=>$data){
                  $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->whereYear('from_date', date('Y'))->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');

                    $unuse_cat_leave = $data->total_day - $cat_leave;

                  $result .= '<td class="align-middle p-0" >  
                    <table class="table p-0 m-0" >
                      <tbody>
                        <tr>
                          <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                          <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                          <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>';
                }
                $id = "'$emp->emp_id'";
                $result .= '<td class="align-middle text-center py-1" >
                  <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" >Details</button>
                  <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')" style="font-size: 10px;" >Print</button>
                </td>              
              </tr>';
            }
        }else {
          $employee = Employee::where('company_id', $company_id)->where('status', 1)->orderBy('first_name', 'asc')->get();

          $leave_cat = Leave_category::where('company_id', $company_id)->orderBy('cat_name')->get();

          foreach($employee as $key=>$emp){
            $leave = Leave_application::where('company_id', $company_id)->whereYear('from_date', date('Y'))->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');
            
            $cat_total = Leave_category::where('company_id', $company_id)->sum('total_day');
            $unuse_leave = $cat_total - $leave;

            $result .= '<tr>                      
              <td class="align-middle text-center py-1">'. ++$key .'</td>
              <td class="align-middle py-1">'. $emp->first_name .' '. $emp->last_name .'</td>
              <td class="align-middle p-0">
                <table class="table p-0 m-0" >
                  <tbody>
                    <tr>
                      <td style="width: '. 100/3 .'%; ">'. $cat_total .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $leave .'</td>
                      <td style="width: '. 100/3 .'%; ">'. $unuse_leave .'</td>
                    </tr>
                  </tbody>
                </table>
              </td>';
              foreach($leave_cat as $key=>$data){
                $cat_leave = Leave_application::where('company_id', $company_id)->where('leave_cat_id', $data->leave_cat_id)->whereYear('from_date', date('Y'))->where('user_id', $emp->emp_id)->whereNotNull('approve_by')->sum('total_leave');

                  $unuse_cat_leave = $data->total_day - $cat_leave;

                $result .= '<td class="align-middle p-0" >  
                  <table class="table p-0 m-0" >
                    <tbody>
                      <tr>
                        <td style="width: '. 100/3 .'%; ">'. $data->total_day .'</td>
                        <td style="width: '. 100/3 .'%; ">'. $cat_leave .'</td>
                        <td style="width: '. 100/3 .'%; ">'.  $unuse_cat_leave .'</td>
                      </tr>
                    </tbody>
                  </table>
                </td>';
              }
              $id = "'$emp->emp_id'";
              $result .= '<td class="align-middle text-center py-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('.$id.')"  style="font-size: 10px;" >Details</button>
                <button class="btn btn-sm btn-secondary mt-1" onclick="printf('.$id.')"  style="font-size: 10px;" >Print</button>
              </td>              
            </tr>';
          }
          $title = 'All Active Employee Leave Category Report From 01-01-'.date('Y').' To '. date('d-m-Y') .'';
        }
        $data = array(
          'title' => $title,
          'leave_report' => $result,
        );
        return json_encode($data);
    }


    public function emp_leave_report_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = $request->emp_id;
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        
        $result = '';
              
        $leaves = Leave_application::where('company_id', $company_id)->where('user_id', $emp_id)
            ->where('from_date', '>=',$from_date)
            ->where('to_date', '<=', $to_date)
            ->whereNotNull('approve_by')->latest()->get();

        $emp = Employee::where('company_id', $company_id)->where('emp_id', $emp_id)->first();

        if (count($leaves) > 0) {
            foreach($leaves as $key=>$data){
              $result .= '<div class="col-md-4">
                <div ';
                  if(isset($data->approve_by)){
                    $result .= 'class="card text-white bg-info mb-3"';
                  }else { 
                    $result .= 'class="card text-white bg-success mb-3"';
                  } 
                  $result .= ' style="max-width: 18rem;">
                  <div class="card-header text-capitalize">'. $data->leave_cat->cat_name .'</div>
                  <div class="card-body">
                    <h5 class="card-title text-capitalize">Purpose: '. $data->purpose_of_leave .'</h5>
                    <p class="card-text">From Date: '. date('d F, Y', strtotime($data->from_date)) .'</p>
                    <p class="card-text">To Date:   '. date('d F, Y', strtotime($data->to_date)) .'</p>
                    <p class="card-text">Total Leave: '. $data->total_leave .' ';
                      if($data->total_leave == 1){
                        $result .= 'Day';
                      }else{
                        $result .= 'Days';
                      }
                    $result .= '</p>
                    <p class="card-text text-capitalize">Address: '. $data->destination_address .'</p>';
                    if(isset($data->approve_by)){
                      $result .= '<p class="card-text text-capitalize">Status: Approved</p>';
                    }else {
                      $result .= '<p class="card-text text-capitalize bg-danger">Status: Approve Pending</p>';
                    }
                  $result .= '</div>
                </div>
              </div>';
            }
            $title = ''. $emp->first_name .' '. $emp->last_name .' Leave Category Report From '. $request->from_date .' To '. $request->to_date .'';
        }else {
            $result .= '<div class="col-md-12"><h5 class="text-center" >Result Not Found!!!</h5></div>';
            $title = ''. $emp->first_name .' '. $emp->last_name .' Leave Category Report From '. $request->from_date .' To '. $request->to_date .'';
        }
        
        $data = array(
          'emp' => $emp,
          'title' => $title,
          'leave_details' => $result,
        );
        return json_encode($data);
    }


    public function emp_leave_details_print($emp_id, $from_date, $to_date)
    {
        $company_id = Auth::user()->company_id;   
        // $emp_id = $request->emp_id;
        $data = [];
        $data['from_date'] = date_format(date_create($from_date),"Y-m-d");
        $from_date= date_format(date_create($from_date),"Y-m-d");
        $data['to_date'] = date_format(date_create($to_date),"Y-m-d");
        $to_date = date_format(date_create($to_date),"Y-m-d");

        $data['leaves'] = Leave_application::where('company_id',$company_id)->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                      ->orWhereBetween('to_date', [$from_date, $to_date]);
              })->where('user_id', $emp_id)->latest()->get(); 

              // dd($data);      
        return view('report.emp_leave_print', $data);
    }

}

