<?php

namespace App\Http\Controllers\AppsReport;

use Auth;
use Toastr;
use DateTime;
use App\Model\Car;
use App\Model\Holiday;
use App\Model\Employee;
use App\Model\Car_schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CarScheduleController extends Controller
{
    public function scheduleReport()
    {
        $company_id = Auth::user()->company_id;
        $date = date('Y-m-d');
        $date = date_format(date_create($date),"Y-m");
        // $data['schedule_emps'] = Car_schedule::with('driver')->where('company_id',$company_id)->where('count',$date)->groupBy('driver_id')->select('driver_id')->get();
        $data['schedule_emps'] = Car_schedule::with(['date_schedules' => function($query) use ($date){
            $query->where('count',$date)->orderBy('schedule_date','desc');
        },'driver'])->where('company_id',$company_id)->where('count',$date)->groupBy('driver_id')->get();
        $data['employees'] = Employee::where('company_id',$company_id)->orderBy('first_name')->orderBy('last_name')->where('status',1)->get();
        $data['drivers'] = Employee::where('company_id',$company_id)->whereIn('department_id',['1005','1009'])->orderBy('first_name')->orderBy('last_name')->where('status',1)->get();
        $data['cars'] = Car::where('company_id',$company_id)->orderBy('car_name')->where('status',1)->get();
        return view('apps_report.car_schedule_report',$data);
    }

    // car schedule report search function
    public function scheduleReportSearch(Request $input)
    {
      $company_id = Auth::user()->company_id;
      $from_date = date_format(date_create($input['from_date']),'Y-m-d');
      $to_date = date_format(date_create($input['to_date']),'Y-m-d');
      $result = '';
      $type = '';
      if (isset($input['date'])) {
        if (isset($input['driver_id']) && isset($input['emp_id'])) {
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) use ($from_date,$to_date){
                $query->whereBetween('schedule_date',[$from_date,$to_date])->orderBy('schedule_date','desc');
            },'driver','employee'])->where('company_id',$company_id)->whereBetween('schedule_date',[$from_date,$to_date])->where('driver_id',$input['driver_id'])->where('emp_id',$input['emp_id'])->groupBy('driver_id')->ScheduleStatus($input['search_type'])->get();                
        }elseif (isset($input['driver_id'])) {
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) use ($from_date,$to_date){
                $query->whereBetween('schedule_date',[$from_date,$to_date])->orderBy('schedule_date','asc');
            },'driver','employee'])->where('company_id',$company_id)->whereBetween('schedule_date',[$from_date,$to_date])->where('driver_id',$input['driver_id'])->groupBy('driver_id')->oldest()->ScheduleStatus($input['search_type'])->get();
            $type = 'driver';
        }elseif(isset($input['emp_id'])){
          $employee = Employee::where('emp_id',$input['emp_id'])->first();
          $schedules = Car_schedule::with('driver')->where('company_id',$company_id)->whereBetween('schedule_date',[$from_date,$to_date])->where('emp_id',$input['emp_id'])->groupBy('schedule_date')->ScheduleStatus($input['search_type'])->get();
          $type = 'employee';
        }else{
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) use ($from_date,$to_date){
                $query->whereBetween('schedule_date',[$from_date,$to_date])->orderBy('schedule_date','desc');
            },'driver','employee'])->where('company_id',$company_id)->whereBetween('schedule_date',[$from_date,$to_date])->groupBy('driver_id')->ScheduleStatus($input['search_type'])->get();
        }
      }else{
        if (isset($input['driver_id']) && isset($input['emp_id'])) {
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) {
                $query->orderBy('schedule_date','desc');
            },'driver','employee'])->where('company_id',$company_id)->where('driver_id',$input['driver_id'])->where('emp_id',$input['emp_id'])->groupBy('driver_id')->ScheduleStatus($input['search_type'])->get();
        }elseif (isset($input['driver_id'])) {
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) {
                $query->orderBy('schedule_date','asc');
            },'driver','employee'])->where('company_id',$company_id)->where('driver_id',$input['driver_id'])->groupBy('driver_id')->ScheduleStatus($input['search_type'])->get();
            $type = 'driver';
        }elseif(isset($input['emp_id'])){
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) {
                $query->orderBy('schedule_date','desc');
            },'driver','employee'])->where('company_id',$company_id)->where('emp_id',$input['emp_id'])->groupBy('emp_id')->ScheduleStatus($input['search_type'])->get();
            $type = 'employee';
        }else{
          $schedule_emps = Car_schedule::with(['date_schedules' => function($query) {
                $query->orderBy('schedule_date','desc');
            },'driver','employee'])->where('company_id',$company_id)->groupBy('driver_id')->ScheduleStatus($input['search_type'])->get(); 
        }
      }      
      if ($type == 'driver') {
        $result .= '<h5 class="text-center col-md-12">
          <span class="btn-primary rounded p-1 text-capitalize">
            '.str_replace("_"," ",$input['search_type']).' Report
            <br>
          </span>';
          if (isset($input['date'])){
            $result .= '<span class="float-right">From '.$input['from_date'].' to '.$input['to_date'].'</span>';
          }          
        $result .='</h5>';
        foreach($schedule_emps as $key=>$data){
          $approve_net_hour = 0;
          $pending_net_hour = 0;
          $approve_net_minute = 0;
          $pending_net_minute = 0;
          $pending_amount = 0;
          $approve_amount = 0;
          $result .= '<div class="col-md-12">
            <table class="table table-striped table-hover " >          
              <tbody>
                <tr>
                  <td colspan="12" class="align-middle text-center driver" style="border: 1px solid black; font-weight: bold; background: #1F325E; color: white; text-align: center; font-size: 20px;" >';
                      $result .= ucwords(strtolower($data->driver->first_name)) .' '. ucwords(strtolower($data->driver->last_name));
                  $result .= '</td>
                </tr>
                <tr style="background: #1F325E; color: white;">
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Date</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Schedule ID</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 70px;" >Schedule <br> Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >Start Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >End Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Car</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >';
                  if ($type == 'employee') {
                    $result .= 'Driver';
                  }else{
                    $result .= 'Employee';
                  }
                  $result .= '</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Pickup Point</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Drop Point</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Approve <br> Over Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Pending <br> Over Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Status</td>
                </tr>';
                  foreach($data->date_schedules as $keys=>$sdate){   
                    $schedules = Car_schedule::with('car','driver','employee','approve_employee')->where('company_id',Auth::user()->company_id)->where('driver_id',$sdate->driver_id)->where('schedule_date',$sdate->schedule_date)->latest()->ScheduleStatus($input['search_type'])->get();     
                    foreach($schedules as $keyss=>$schedule){  
                      if ($schedule->approve_by && $schedule->overtime>0) {
                        $time = explode(".",$schedule->overtime);
                        $over_time_hour = $time[0];
                        $over_time_minute = $time[1];
                        $pnover_time_hour = 0;
                        $pnover_time_minute = 0;
                        $approve_net_hour += $time[0];
                        $approve_net_minute += $time[1];
                        $approve_amount += $schedule->overtime_amount;
                      }else{
                        if($schedule->overtime>0){
                          $time = explode(".",$schedule->overtime);
                          $pnover_time_hour = $time[0];
                          $pnover_time_minute = $time[1];
                          $over_time_hour = 0;
                          $over_time_minute = 0;
                          $pending_net_hour += $time[0];
                          $pending_net_minute += $time[1];
                          $pending_amount += $schedule->overtime_amount;
                        }else{
                          $pnover_time_hour = 0;
                          $pnover_time_minute = 0;
                          $over_time_hour = 0;
                          $over_time_minute = 0;
                        }                                  
                      }  
                      $schedule_id = "'$schedule->schedule_id'";                            
                      $result .= '<tr>';
                        if($keyss == 0){
                          $result .= '<td rowspan="'. count($schedules) .'" class="align-middle p-1" style="border: 1px solid black;" >'. date("M d,Y", strtotime($sdate->schedule_date)) .'</td>';
                        }
                        $result .= '<td class="p-1" style="border: 1px solid black;">'. $schedule->schedule_id .'</td>
                        <td class="p-1" style="border: 1px solid black;" >
                          '. date("h:i a", strtotime($schedule->schedule_time)) .'
                        </td>
                        <td class="p-1" style="border: 1px solid black;" >';
                          if(isset($schedule->start_time)){
                              $result .= date("d-m-Y", strtotime($schedule->start_time)).'<br>'.date("h:i a", strtotime($schedule->start_time));
                          }else{
                              $result .= '---';
                          }
                        $result .= '</td>
                        <td class="p-1" style="border: 1px solid black;" >';
                          if (isset($schedule->end_time)) {
                              $result .= date("d-m-Y", strtotime($schedule->end_time)).'<br>'.date("h:i a", strtotime($schedule->end_time));
                          }else{
                              $result .= '---';
                          }
                        $result .= '</td>
                        <td class="text-capitalize p-1" style="border: 1px solid black;" >'. ucwords(strtolower($schedule->car->car_name)) .' - '. ucwords(strtolower($schedule->car->car_no)) .'</td>
                        <td class="text-capitalize p-1" style="border: 1px solid black;" >';  
                          if ($type == 'employee') {
                              $result .= ucwords(strtolower($schedule->driver->first_name)) .' '. ucwords(strtolower($schedule->driver->last_name));
                          }else{
                              $result .= ucwords(strtolower($schedule->employee->first_name)) .' '. ucwords(strtolower($schedule->employee->last_name));
                          }
                        $result .= '</td>
                        <td class="text-capitalize p-1" style="border: 1px solid black;" >
                          <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->pickup_street)) .'</span> 
                        </td>
                        <td class="text-capitalize p-1" style="border: 1px solid black;" >
                          <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->drop_street)) .' </span>
                        </td>
                        <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $over_time_hour.'.'.$over_time_minute.'</td>
                        <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $pnover_time_hour .'.'.$pnover_time_minute.'</td>
                        <td class="text-capitalize p-1" style="border: 1px solid black;" >';
                        if(isset($schedule->approve_employee)){
                          $result .= '<span class="bg-success text-white">Approved</span>';
                        }else{
                          $result .= '<span class="bg-danger text-white">Pending</span>';
                        }
                        $result .= '</td>
                      </tr>';                                
                    }
                  }
                  if ($approve_net_minute>59) {
                    $approve_net_hour += intval($approve_net_minute / 60);
                    $approve_net_minute = $approve_net_minute % 60;                             
                  }
                  if ($pending_net_minute>59) {
                    $pending_net_hour += intval($pending_net_minute / 60);
                    $pending_net_minute = $pending_net_minute % 60;                                
                  }
                  if (strlen($approve_net_hour) == 1) {
                    $approve_net_hour = '0'.$approve_net_hour;
                  }
                  if (strlen($approve_net_minute) == 1) {
                    $approve_net_minute = '0'.$approve_net_minute;
                  }
                  if (strlen($pending_net_minute) == 1) {
                    $pending_net_minute = '0'.$pending_net_minute;
                  }
                  if (strlen($pending_net_hour) == 1) {
                    $pending_net_hour = '0'.$pending_net_hour;
                  }
                  $result .= '<tr>
                    <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time:</td>
                    <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $approve_net_hour.'.'.$approve_net_minute .'</td>
                    <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $pending_net_hour.'.'.$pending_net_minute .'</td>
                    <td  class="p-1" style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                    <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time Amount:</td>
                    <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($approve_amount,2) .'</td>
                    <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($pending_amount,2) .'</td>
                    <td  class="p-1" style="border: 1px solid black;"></td>
                  </tr>
                  <tr><td colspan="12" ></td></tr>
                  <tr><td colspan="12" ></td></tr>
              </tbody>
            </table>
          </div>';
        }
      }elseif ($type == 'employee') {
        $approve_net_hour = 0;
        $pending_net_hour = 0;
        $approve_net_minute = 0;
        $pending_net_minute = 0;
        $pending_amount = 0;
        $approve_amount = 0;
        $result .= '<h5 class="text-center col-md-12">
          <span class="btn-primary rounded p-1 text-capitalize">
            '.str_replace("_"," ",$input['search_type']).' Report
            <br>
          </span>';
          if (isset($input['date'])){
            $result .= '<span class="float-right">From '.$input['from_date'].' to '.$input['to_date'].'</span>';
          }          
        $result .='</h5>
        <div class="col-md-12">
          <table class="table table-striped table-hover " >          
            <tbody>
              <tr>
                <td colspan="12" class="align-middle text-center employee" style="border: 1px solid black; font-weight: bold; background: #1F325E; color: white; text-align: center; font-size: 20px;" >';
                  $result .= ucwords(strtolower($employee->first_name)) .' '. ucwords(strtolower($employee->last_name));
              $result .= '</td>
              </tr>
              <tr style="background: #1F325E; color: white;">
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Date</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Schedule ID</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;  width: 70px;" >Schedule <br> Time</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >Start Time</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >End Time</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Car</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Purpose</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Driver</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Pickup Point</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Drop Point</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Approve <br> Over Time</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Pending <br> Over Time</td>
                <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Status</td>
              </tr>';
              foreach($schedules as $keys=>$sdate){                
                $schedules = Car_schedule::with('car','driver','employee','approve_employee')->where('company_id',Auth::user()->company_id)->where('emp_id',$employee->emp_id)->where('schedule_date',$sdate->schedule_date)->latest()->ScheduleStatus($input['search_type'])->get();
                foreach($schedules as $keyss=>$schedule){
                  if ($schedule->approve_by && $schedule->overtime>0) {
                    $time = explode(".",$schedule->overtime);
                    $over_time_hour = $time[0];
                    $over_time_minute = $time[1];
                    $pnover_time_hour = 0;
                    $pnover_time_minute = 0;
                    $approve_net_hour += $time[0];
                    $approve_net_minute += $time[1];
                    $approve_amount += $schedule->overtime_amount;
                  }else{
                    if($schedule->overtime>0){
                      $time = explode(".",$schedule->overtime);
                      $pnover_time_hour = $time[0];
                      $pnover_time_minute = $time[1];
                      $over_time_hour = 0;
                      $over_time_minute = 0;
                      $pending_net_hour += $time[0];
                      $pending_net_minute += $time[1];
                      $pending_amount += $schedule->overtime_amount;
                    }else{
                      $pnover_time_hour = 0;
                      $pnover_time_minute = 0;
                      $over_time_hour = 0;
                      $over_time_minute = 0;
                    }                                  
                  }
                  $schedule_id = "'$schedule->schedule_id'";   
                  $result .= '<tr>';
                    if($keyss == 0){
                      $result .= '<td rowspan="'. count($schedules) .'" class="align-middle p-1" style="border: 1px solid black;" >'. date("M d,Y", strtotime($sdate->schedule_date)) .'</td>';
                    }
                    $result .= '<td class="p-1" style="border: 1px solid black;">'. $schedule->schedule_id .'</td>
                    <td class="p-1" style="border: 1px solid black;" >
                      '. date("h:i a", strtotime($schedule->schedule_time)) .'
                    </td>
                    <td class="p-1" style="border: 1px solid black;" >';
                      if(isset($schedule->start_time)){
                          $result .= date("h:i a", strtotime($schedule->start_time));
                      }else{
                          $result .= '---';
                      }
                    $result .= '</td>
                    <td class="p-1" style="border: 1px solid black;" >';
                      if (isset($schedule->end_time)) {
                          $result .= date("h:i a", strtotime($schedule->end_time));
                      }else{
                          $result .= '---';
                      }
                    $result .= '</td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >'. ucwords(strtolower($schedule->car->car_name)) .' - '. ucwords(strtolower($schedule->car->car_no)) .'</td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >'. $schedule->purpose.'</td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >';  
                      if ($type == 'employee') {
                          $result .= ucwords(strtolower($schedule->driver->first_name)) .' '. ucwords(strtolower($schedule->driver->last_name));
                      }else{
                          $result .= ucwords(strtolower($schedule->employee->first_name)) .' '. ucwords(strtolower($schedule->employee->last_name));
                      }
                    $result .= '</td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >
                      <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->pickup_street)) .'</span> 
                    </td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >
                      <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->drop_street)) .' </span>
                    </td>
                    <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $over_time_hour.'.'.$over_time_minute.'</td>
                    <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $pnover_time_hour .'.'.$pnover_time_minute.'</td>
                    <td class="text-capitalize p-1" style="border: 1px solid black;" >';
                      if(isset($schedule->approve_employee)){
                        $result .= '<span class="bg-success text-white">Approved</span>';
                      }else{
                        $result .= '<span class="bg-danger text-white">Pending</span>';
                      }
                    $result .= '</td>
                  </tr>';
                }
              }
              if ($approve_net_minute>59) {
                $approve_net_hour += intval($approve_net_minute / 60);
                $approve_net_minute = $approve_net_minute % 60;                             
              }
              if ($pending_net_minute>59) {
                $pending_net_hour += intval($pending_net_minute / 60);
                $pending_net_minute = $pending_net_minute % 60;                                
              }
              if (strlen($approve_net_hour) == 1) {
                $approve_net_hour = '0'.$approve_net_hour;
              }
              if (strlen($approve_net_minute) == 1) {
                $approve_net_minute = '0'.$approve_net_minute;
              }
              if (strlen($pending_net_minute) == 1) {
                $pending_net_minute = '0'.$pending_net_minute;
              }
              if (strlen($pending_net_hour) == 1) {
                $pending_net_hour = '0'.$pending_net_hour;
              }
              $result .= '<tr>
                  <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time:</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $approve_net_hour.'.'.$approve_net_minute .'</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $pending_net_hour.'.'.$pending_net_minute .'</td>
                  <td  class="p-1" style="border: 1px solid black;"></td>
              </tr>
              <tr>
                <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time Amount:</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($approve_amount,2) .'</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($pending_amount,2) .'</td>
                <td  class="p-1" style="border: 1px solid black;"></td>
              </tr>
              <tr><td colspan="12" ></td></tr>
              <tr><td colspan="12" ></td></tr>
            </tbody>
          </table>
        </div>';
      }else{
        $result .= '<h5 class="text-center col-md-12">
          <span class="btn-primary rounded p-1 text-capitalize">
            '.str_replace("_"," ",$input['search_type']).' Report
            <br>
          </span>';
          if (isset($input['date'])){
            $result .= '<span class="float-right">From '.$input['from_date'].' to '.$input['to_date'].'</span>';
          }          
        $result .='</h5>';
        foreach($schedule_emps as $key=>$data){
          $approve_net_hour = 0;
          $pending_net_hour = 0;
          $approve_net_minute = 0;
          $pending_net_minute = 0;
          $pending_amount = 0;
          $approve_amount = 0;
          $result .= '<div class="col-md-12">
            <table class="table table-striped table-hover " >          
              <tbody>
                <tr>
                  <td colspan="12" class="align-middle text-center" style="border: 1px solid black; font-weight: bold; background: #1F325E; color: white; text-align: center; font-size: 20px;" >';
                    if ($type == 'employee') {
                        $result .= ucwords(strtolower($data->employee->first_name)) .' '. ucwords(strtolower($data->employee->last_name));
                    }else{
                        $result .= ucwords(strtolower($data->driver->first_name)) .' '. ucwords(strtolower($data->driver->last_name));
                    }
                $result .= '</td>
                </tr>
                <tr style="background: #1F325E; color: white;">
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Date</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Schedule ID</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;  width: 70px;" >Schedule <br> Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >Start Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >End Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Car</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >';
                  if ($type == 'employee') {
                      $result .= 'Driver';
                  }else{
                    $result .= 'Employee';
                  }
                  $result .= '</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Pickup Point</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Drop Point</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Approve <br> Over Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Pending <br> Over Time</td>
                  <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Status</td>
                </tr>';
                foreach($data->date_schedules as $keys=>$sdate){
                  $schedules = Car_schedule::with('car','driver','employee','approve_employee')->where('company_id',Auth::user()->company_id)->where('driver_id',$data->driver_id)->where('schedule_date',$sdate->schedule_date)->latest()->ScheduleStatus($input['search_type'])->get();
                  foreach($schedules as $keyss=>$schedule){
                    if ($schedule->approve_by && $schedule->overtime>0) {
                      $time = explode(".",$schedule->overtime);
                      $over_time_hour = $time[0];
                      $over_time_minute = $time[1];
                      $pnover_time_hour = 0;
                      $pnover_time_minute = 0;
                      $approve_net_hour += $time[0];
                      $approve_net_minute += $time[1];
                      $approve_amount += $schedule->overtime_amount;
                    }else{
                      if($schedule->overtime>0){
                        $time = explode(".",$schedule->overtime);
                        $pnover_time_hour = $time[0];
                        $pnover_time_minute = $time[1];
                        $over_time_hour = 0;
                        $over_time_minute = 0;
                        $pending_net_hour += $time[0];
                        $pending_net_minute += $time[1];
                        $pending_amount += $schedule->overtime_amount;
                      }else{
                        $pnover_time_hour = 0;
                        $pnover_time_minute = 0;
                        $over_time_hour = 0;
                        $over_time_minute = 0;
                      }                                  
                    }
                    $schedule_id = "'$schedule->schedule_id'";   
                    $result .= '<tr>';
                      if($keyss == 0){
                        $result .= '<td rowspan="'. count($schedules) .'" class="align-middle p-1" style="border: 1px solid black;" >'. date("M d,Y", strtotime($sdate->schedule_date)) .'</td>';
                      }
                      $result .= '<td class="p-1" style="border: 1px solid black;">'. $schedule->schedule_id .'</td>
                      <td class="p-1" style="border: 1px solid black;" >
                        '. date("h:i a", strtotime($schedule->schedule_time)) .'
                      </td>
                      <td class="p-1" style="border: 1px solid black;" >';
                        if(isset($schedule->start_time)){
                            $result .= date("h:i a", strtotime($schedule->start_time));
                        }else{
                            $result .= '---';
                        }
                      $result .= '</td>
                      <td class="p-1" style="border: 1px solid black;" >';
                        if (isset($schedule->end_time)) {
                            $result .= date("h:i a", strtotime($schedule->end_time));
                        }else{
                            $result .= '---';
                        }
                      $result .= '</td>
                      <td class="text-capitalize p-1" style="border: 1px solid black;" >'. ucwords(strtolower($schedule->car->car_name)) .' - '. ucwords(strtolower($schedule->car->car_no)) .'</td>
                      <td class="text-capitalize p-1" style="border: 1px solid black;" >';  
                        if ($type == 'employee') {
                            $result .= ucwords(strtolower($schedule->driver->first_name)) .' '. ucwords(strtolower($schedule->driver->last_name));
                        }else{
                            $result .= ucwords(strtolower($schedule->employee->first_name)) .' '. ucwords(strtolower($schedule->employee->last_name));
                        }
                      $result .= '</td>
                      <td class="text-capitalize p-1" style="border: 1px solid black;" >
                        <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->pickup_street)) .'</span> 
                      </td>
                      <td class="text-capitalize p-1" style="border: 1px solid black;" >
                        <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('.$schedule_id.')" >'. ucwords(strtolower($schedule->drop_street)) .' </span>
                      </td>
                      <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $over_time_hour.'.'.$over_time_minute.'</td>
                      <td class="align-middle p-1" style="border: 1px solid black; text-align: right;" >'. $pnover_time_hour .'.'.$pnover_time_minute.'</td>
                      <td class="text-capitalize p-1" style="border: 1px solid black;" >';
                        if(isset($schedule->approve_employee)){
                          $result .= '<span class="bg-success text-white">Approved</span>';
                        }else{
                          $result .= '<span class="bg-danger text-white">Pending</span>';
                        }
                      $result .= '</td>
                    </tr>';
                  }
                }
                if ($approve_net_minute>59) {
                  $approve_net_hour += intval($approve_net_minute / 60);
                  $approve_net_minute = $approve_net_minute % 60;                             
                }
                if ($pending_net_minute>59) {
                  $pending_net_hour += intval($pending_net_minute / 60);
                  $pending_net_minute = $pending_net_minute % 60;                                
                }
                if (strlen($approve_net_hour) == 1) {
                  $approve_net_hour = '0'.$approve_net_hour;
                }
                if (strlen($approve_net_minute) == 1) {
                  $approve_net_minute = '0'.$approve_net_minute;
                }
                if (strlen($pending_net_minute) == 1) {
                  $pending_net_minute = '0'.$pending_net_minute;
                }
                if (strlen($pending_net_hour) == 1) {
                  $pending_net_hour = '0'.$pending_net_hour;
                }
                $result .= '<tr>
                  <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time:</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $approve_net_hour.'.'.$approve_net_minute .'</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. $pending_net_hour.'.'.$pending_net_minute .'</td>
                  <td  class="p-1" style="border: 1px solid black;"></td>
                </tr>
                <tr>
                  <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time Amount:</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($approve_amount,2) .'</td>
                  <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">'. number_format($pending_amount,2) .'</td>
                  <td  class="p-1" style="border: 1px solid black;"></td>
                </tr>
                <tr><td colspan="12" ></td></tr>
                <tr><td colspan="12" ></td></tr>
              </tbody>
            </table>
          </div>';
        }
      }
      return $result;
    }
    
    
    // stoppage list function
    public function scheduleStoppage($schedule_id)
    {
      $company_id = Auth::user()->company_id;
      $schedule = Car_schedule::with('car','employee','driver','entry_by','stoppage_list')->where('company_id',$company_id)->where('schedule_id',$schedule_id)->select('*', DB::raw('DATE_FORMAT(schedule_date, "%d-%m-%Y") as schedule_date'))->first();
      return json_encode($schedule);
    }
    
}
