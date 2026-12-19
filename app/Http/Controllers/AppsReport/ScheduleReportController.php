<?php

namespace App\Http\Controllers\AppsReport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\Client;
use App\Model\Schedule_master;
use App\Model\Schedule_detail;
use App\Model\Apps_job;
use App\Model\Apps_category;
use App\Model\Schedule_detail_view;
use App\Model\Archive_tada_master;
use App\Model\Employee;
use App\Model\Service_group_chat;
use App\Model\Service_group_chat_view;
use App\Model\Service_group_chat_image;
use App\Model\Service_group_chat_video;
use App\Model\Service_group_chat_address;
use App\Model\Supplier;
use App\Model\Group_chat;


use Carbon\Carbon;
use Toastr;
use Auth;
class ScheduleReportController extends Controller
{


    // service report
    public function service_report()
    {
        $data = [];
        $company_id = Auth::user()->company_id;
        $date = date('Y-m-d');
        $data['schedules'] = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $date)->groupBy('factory_id')->get();
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('last_name')->get();
        $data['category'] = Apps_category::where('company_id', $company_id)->orderBy('name')->get();
        $data['job_type'] = Apps_job::where('company_id', $company_id)->orderBy('name')->get();
        $data['company_id'] = $company_id;
        return view('apps_report.schedule_report',$data);
    }


    // schedule search function
    public function search_schedule(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $data = $request->all();
        $from_date = date_format(date_create($data['from_date']),"Y-m-d");
        $to_date = date_format(date_create($data['to_date']),"Y-m-d");
        $category_id = $request->category_id;
        $job_id = $request->job_id;
        $result = '';

        if (isset($data['date'])) {
            if (isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])) {
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }

            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id'])) { 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }

            }else if(isset($data['factory_id']) && isset($data['emp_id'])){
                $schedule = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['category_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['category_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
                
            }else if(isset($data['factory_id'])){ 
                $schedule = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id'])){
                $schedule = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $m_data->factory_id)->where('emp_id', $data['emp_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['category_id'])){ 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['job_id'])){ 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else{ 
                $schedules = Schedule_master::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }
        }else{
            if (isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])) {
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }

            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id'])) { 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }

            }else if(isset($data['factory_id']) && isset($data['emp_id'])){
                $schedule = Schedule_master::where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['category_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->where('factory_id', $data['factory_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['factory_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->where('factory_id', $data['factory_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['category_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->where('emp_id', $data['emp_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->where('emp_id', $data['emp_id'])->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->where('emp_id', $data['emp_id'])->whereIn('schedule_id', $schedule_id)->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['category_id']) && isset($data['job_id'])){
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id && $schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
                
            }else if(isset($data['factory_id'])){ 
                $schedule = Schedule_master::where('company_id', $company_id)->where('factory_id', $data['factory_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $data['factory_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $data['factory_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['emp_id'])){
                $schedule = Schedule_master::where('company_id', $company_id)->where('emp_id', $data['emp_id'])->groupBy('date')->orderBy('date')->get();
                if (count($schedule) > 0) {
                    foreach ($schedule as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->where('emp_id', $data['emp_id'])->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id', $m_data->factory_id)->where('emp_id', $data['emp_id'])->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    foreach($schedule_details as $key=>$schedule_d){
                                    $result .= '<tr class="border-bottom border-dark">';
                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>';

                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';
                                      }

                                        $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                        <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                                      if ($key == 0) {
                                        $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                      }
                                    $result .= '</tr>';
                                  }
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['category_id'])){ 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->category_id == $category_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else if(isset($data['job_id'])){ 
                $schedule_id = Schedule_detail::where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->select('schedule_id')->pluck('schedule_id')->toArray();
                $schedules = Schedule_master::where('company_id', $company_id)->groupBy('date')->whereIn('schedule_id', $schedule_id)->orderBy('date')->get();
                if (count($schedules) > 0) {
                    foreach ($schedules as $key => $gdata) {
                        $result .= '<table class="table table-hover table-bordered">
                            <thead class="bg-info font-weight-bold text-white">
                                <tr">
                                    <th class="align-middle" colspan="8">Schedules Date: 
                                        '.date('F d, Y', strtotime($gdata->date)).'
                                    </th>
                                </tr>
                            </thead>';
                        
                        $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $gdata->date)->whereIn('schedule_id', $schedule_id)->groupBy('factory_id')->get();
                          if (count($masters) > 0) {
                            foreach($masters as $key_m=>$m_data){
                              $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->whereIn('schedule_id', $schedule_id)->orderBy('emp_id')->get();
                              $result .= '<thead class="bg-primary font-weight-bold text-white">
                                <tr>
                                  <th colspan="8" class="align-middle text-capitalize">';
                                    if(isset($m_data->factory)){
                                      $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                                    }else{
                                      $result .= '----';
                                    }
                                  $result .= '</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr class="font-weight-bold text-white bg-secondary text-center">
                                  <td class="align-middle">Date</td>
                                  <td class="align-middle">Employee</td>
                                  <td class="align-middle">Check In</td>
                                  <td class="align-middle">Check Out</td>
                                  <td class="align-middle">Job</td>
                                  <td class="align-middle">Category</td>
                                  <td class="align-middle">Description</td>
                                  <td class="align-middle text-center">Action</td>
                                </tr>';
                                foreach($all_schedules as $key_emp=>$data){
                                  $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                                    $result .= '<tr class="border-bottom border-dark">';
                                        $result .= '<td class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                        <td class="align-middle px-1">';
                                          if(isset($data->employee)){
                                            $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                          }else{
                                            $result .= '----';
                                          }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkin_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkin_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>
                                        <td class="align-middle px-1">';
                                        if ($data->checkout_time != NULL) {
                                          $result .= date("h:i A", strtotime("$data->checkout_time"));
                                        }else{
                                          $result .= '----';
                                        }
                                        $result .= '</td>';

                                        foreach($schedule_details as $key=>$schedule_d){
                                            if ($schedule_d->job_id == $job_id) {
                                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';
                                            }
                                        }

                                        $result .= '<td class="align-middle text-center px-1">
                                          <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                        </td>';
                                    $result .= '</tr>';
                                
                                }
                            }
                          }else{
                              $result .= '<tr>
                                <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                              </tr>';
                          }
                        $result .= '</tbody>
                        </table>';
                    }
                }else{
                    $result .= '<h5 class="font-weight-bold text-center border border-dark">Schedules Not Found!!!</h5>';
                }
            }else{ 
                $date = date('Y-m-d');
                $result .= '<table class="table table-hover table-bordered">
                    <thead class="bg-info font-weight-bold text-white">
                        <tr">
                            <th class="align-middle" colspan="8">Today Schedules: 
                                '.date('F d, Y', strtotime($date)).'
                            </th>
                        </tr>
                    </thead>';
                
                $masters = Schedule_master::with('factory')->where('company_id', $company_id)->where('date', $date)->groupBy('factory_id')->get();
                  if (count($masters) > 0) {
                    foreach($masters as $key_m=>$m_data){
                      $all_schedules = Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->orderBy('emp_id')->get();
                      $result .= '<thead class="bg-primary font-weight-bold text-white">
                        <tr>
                          <th colspan="8" class="align-middle text-capitalize">';
                            if(isset($m_data->factory)){
                              $result .= strtolower($m_data->factory->company_name) .'&nbsp('. strtolower($m_data->factory->location) .')';
                            }else{
                              $result .= '----';
                            }
                          $result .= '</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="font-weight-bold text-white bg-secondary text-center">
                          <td class="align-middle">Date</td>
                          <td class="align-middle">Employee</td>
                          <td class="align-middle">Check In</td>
                          <td class="align-middle">Check Out</td>
                          <td class="align-middle">Job</td>
                          <td class="align-middle">Category</td>
                          <td class="align-middle">Description</td>
                          <td class="align-middle text-center">Action</td>
                        </tr>';
                        foreach($all_schedules as $key_emp=>$data){
                          $schedule_details = Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
                            foreach($schedule_details as $key=>$schedule_d){
                            $result .= '<tr class="border-bottom border-dark">';
                              if ($key == 0) {
                                $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1"> '. date('M d, Y', strtotime($data->date)) .' </td>
                                <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                  if(isset($data->employee)){
                                    $result .= $data->employee->first_name; $result .= '&nbsp'; $result .= $data->employee->last_name;
                                  }else{
                                    $result .= '----';
                                  }
                                $result .= '</td>';

                                $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                if ($data->checkin_time != NULL) {
                                  $result .= date("h:i A", strtotime("$data->checkin_time"));
                                }else{
                                  $result .= '----';
                                }
                                $result .= '</td>
                                <td rowspan="'. count($schedule_details) .'" class="align-middle px-1">';
                                if ($data->checkout_time != NULL) {
                                  $result .= date("h:i A", strtotime("$data->checkout_time"));
                                }else{
                                  $result .= '----';
                                }
                                $result .= '</td>';
                              }

                                $result .= '<td class="align-middle px-1">'. $schedule_d->job->name .'</td>
                                <td class="align-middle px-1">'. $schedule_d->category->name .'</td>
                                <td class="align-middle px-1">'. $schedule_d->description .'</td>';

                              if ($key == 0) {
                                $result .= '<td rowspan="'. count($schedule_details) .'" class="align-middle text-center px-1">
                                  <span class="btn btn-sm btn-primary" onclick="message_detailsf('. $data->schedule_id .')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                                </td>';
                              }
                            $result .= '</tr>';
                          }
                        }
                    }
                  }else{
                      $result .= '<tr>
                        <td colspan="8" class="font-weight-bold text-center">Schedules Not Found!!!</td>
                      </tr>';
                  }
                $result .= '</tbody>
                </table>';
            }
        }

        return $result;
    }


    // schedule chat details function
    public function chat_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $schedule_id = $request->schedule_id;
        $master = Schedule_detail_view::with('factory', 'employee')->where('company_id', $company_id)->where('schedule_id', $schedule_id)->first();
        $group_chats = Group_chat::where('company_id', $company_id)->where('schedule_id', $schedule_id)->latest()->get();
        $result = '';
        $result .= '<div class="col-md-12">              
            <p class="p-0 m-0 font-weight-bold">Factory: '.$master->factory->company_name.'</p>
            <p class="text-capitalize p-0 m-0 font-weight-bold" >Employee: ';
            if(isset($master->employee)){
              $result .= $master->employee->first_name.'&nbsp'.$master->employee->last_name;
            }else{
              $result .= '---- ';
            }
            $result .= '</p>
            <p class="p-0 m-0 font-weight-bold">Schedule Date: '.date('F d, Y',strtotime($master->date)).'</p> 
        </div>
        <div class="col-md-12 mt-2">
            <table class="table table-hover table-striped">
                <thead class="bg-primary font-weight-bold text-white">
                  <tr>
                    <th class="align-middle text-center">SL#</th>
                    <th class="align-middle">Time</th>
                    <th class="align-middle">Message</th>
                  </tr>
                </thead>
                <tbody class="">';
                if (count($group_chats) > 0){
                  foreach($group_chats as $key => $value) {
                    if (strtolower($value->msg_type) == 'image') {
                        if(isset($value->images)){
                            $image = $value->images->image;
                        }else{
                            $image = '';
                        }
                        
                    }else{
                        $image = '';
                    }
                    $result .= '<tr>
                        <td class="align-middle text-center px-1">'. ++$key .'</td>
                        <td class="align-middle px-1">';
                        if ($value->time != NULL) {
                          $result .= date("h:i:s A", strtotime("$value->time"));
                        }else{
                          $result .= '----';
                        }
                        $result .= '</td>';
                        if (strtolower($value->msg_type) == 'text') {
                            $result .= '<td class="align-middle px-1">'.$value->message.'</td>';
                        }elseif(strtolower($value->msg_type) == 'image'){
                        $result .= '<td><img src="http://solverapps.solverbd.com/'.$image.'" alt="" height="50px" width="50px;" onclick="bigimgf(src)" ></td>';
                        }else{
                            $result .= '<td class="align-middle text-center px-1"><i class="fa fa-file-image-o" aria-hidden="true"></i> This schedule has no text. and message type another.</td>';
                        }
                    $result .= '</tr>';
                  }
                }else{
                  $result .= '<tr>
                      <th colspan="3" class="align-middle text-center">Oops!!! Data not found.</th>
                  </tr>' ;
                }
                $result .= '</tbody>
            </table>
        </div>';

        return $result;
    }


    public function service_message_report()
    {   $company_id = Auth::user()->company_id;
        $date = date('Y-m-d');
        // $data['schedule'] = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('date', date('Y-m-d'))->groupBy('date')->get();
        $to = date('Y-m-d');
        $from_date = date_format(date_create('2021-01-01'),"Y-m-d");
        $to_date = date_format(date_create(date('d-m-Y', strtotime($to. ' + 1 days'))),"Y-m-d");
        $data['schedule'] = Schedule_detail_view::where('company_id', $company_id)->orderBy('date')->orderBy('create_time')->whereBetween('date', [$from_date, $to_date])->where('factory_id', '117')->get()->groupBy(function($data) {
                return $data->factory_id;
            });

        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
        $data['category'] = Apps_category::where('company_id', $company_id)->orderBy('name')->get();
        $data['job_type'] = Apps_job::where('company_id', $company_id)->orderBy('name')->get();
        return view('Apps_report.service_message_report',$data);
    }


    public function service_schedule()
    {
        $company_id = Auth::user()->company_id;        
        $last = '01-01-2020';        
        if (isset($last)) {
          $from = $last;
          $to = date('d-m-Y');
          $ref = $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("date")->startAt($from)->endAt($to)->getSnapshot();
        }else{
          $ref = $this->db()->getReference("Schedule/All_ScheduleTbl");
        }    
        $schedule = $ref->getValue();
    
        if (isset($schedule)) {
          foreach ($schedule as $key => $value) {
            $ap_date = date_format(date_create($value['date']),"Y-m-d");
            $ap_date =  str_replace('-','',$ap_date);
            $date = "20200101";
            if ($ap_date >= $date && $value['date'] != "" && $value['factoryId'] != 0) {
                $date = date_format(date_create($value['date']),"Y-m");
                $date = date('Y-m', strtotime($date));
                $total = Schedule_master::where('company_id', $company_id)->where('count_date', $date)->get();
                $total = count($total)+1;
                if ($total>0) {
                    $schedule_id = $ap_date.$total;
                }else{                    
                    $schedule_id = $ap_date.'1';
                }            
              
              if (isset($value['emp_id'])) {
                  $employee = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['emp_id'])->first();
                  if ($employee) {
                      $emp_id = $employee->emp_id;
                  }else{
                    $emp_id = NULL;
                  }
              }else{
                $emp_id = NULL;
              }

              if (isset($value['userId'])) {
                  $user = Employee::where('company_id',$company_id)->where('apps_emp_id',$value['userId'])->first();
                  if ($user) {
                    $user_id = $user->emp_id;
                  }else{
                    $user_id = 20190615;
                  }
                  
              }else{
                $user_id = 20190615;
              }
              
              $data_m = array();
              $data_m['schedule_id'] = $schedule_id;
              $data_m['apps_schedule_id'] = $value['scheduleId'];
              $data_m['company_id'] = $company_id;
              if (isset($value['emp_id'])) {
                $data_m['emp_id'] = $emp_id;
              }
              $data_m['factory_id'] = $value['factoryId'];
              $data_m['count_date'] = $date;
              $data_m['date'] = date_format(date_create($value['date']),"Y-m-d");
              if (isset($value['created_at'])) {
                $data_m['create_time'] = $value['created_at'];
              }else{
                $data_m['create_time'] = 0;
              }
              $data_m['user_id'] = $user_id;
              $result = Schedule_master::insert($data_m);

              if (isset($value['list'])) { 
                foreach ($value['list'] as $key => $des) {
                  if (isset($des['categoryId'])) {                
                    if (isset($des['categoryId'])) {
                      $category_id = $des['categoryId'];
                    }
                  }

                  if (isset($des['jobId'])) {
                    $job_id = $des['jobId'];
                    if (isset($des['jobId'])) {
                      $job_id = $des['jobId'];
                    }
                  }

                  if (isset($des['jobDes'])) {
                    $description = $des['jobDes'];
                  }

                  $data_d = array();
                  $data_d['schedule_id'] = $schedule_id;
                  $data_d['company_id'] = $company_id;
                  $data_d['category_id'] = $category_id;
                  $data_d['description'] = $description;
                  $data_d['job_id'] = $job_id;
                  $data_d['date'] = date_format(date_create($value['date']),"Y-m-d");
                  Schedule_detail::insert($data_d);
                }
              }
            }     
          } 
        }
        // schedule data insert end

    }
    
    
    // mail message function
    public function schedule_mail_report()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['mails'] = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('mail','!=', 0)->latest()->limit(150)->get();              
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->orderBy('middle_name')->orderBy('last_name')->get();
        $data['suppliers'] = Supplier::where('company_id', $company_id)->where('supplier_type', 'Foregin')->orderBy('company_name')->get();
        $data['company_id'] = $company_id;
        return view('apps_report.schedule_mail_report',$data);        
    }
    
    
    // mail message function
    public function mail_message(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $mails = Service_group_chat::with('employee')->where('company_id', $company_id)->where('mail','!=', 0)->latest()->limit(150)->get();
        $result = '';
        $result .= '<table class="table table-hover table-striped table-bordered" >
            <thead class="bg-primary" >
                <th>SL</th>
                <th>Date</th>
                <th>Employee</th>
                <th>Factory</th>
                <th>Status</th>
                <th>Action</th>
            </thead>
            <tbody>';
        if (count($mails)>0) {            
            foreach ($mails as $key => $data) {
                $id = "'.$data->chat_id.'";
                $result .='<tr>
                    <td>'.++$key.'</td>
                    <td>'.date('d-m-Y', strtotime($data->date)).'</td>
                    <td>';
                        if (isset($data->employee)) {
                            $result .= $data->employee->first_name.' '.$data->employee->middle_name.' '.$data->employee->last_name;
                        }else{
                            $result .= '-----';
                        }
                    $result .= '</td>
                    <td>';
                        if (isset($data->factory)) {
                            $result .= $data->factory->company_name;
                        }else{
                            $result .= '-----';
                        }
                    $result .= '</td>
                    <td>';
                        if ($data->mail == 1) {
                            $result .= '<span class="bg-info p-1" >Pending</span>';
                        }else if ($data->mail == 2) {
                            $result .= '<span class="bg-info p-1" >Mailed</span>';
                        }
                    $result .= '</td>
                    <td>';
                        if ($data->mail == 1) {
                            $result .= '<span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="maildf('.$id.')" title="Click for mail sent confirm" >Mailed</span>';
                        }
                    $result .= '<span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="mail_detailsf('.$id.')" title="Message Details" ><i class="fa fa-eye" ></i></span>
                    </td>
                </tr>';
            }
            
        }else{
           $result .='<tr>
                <td colspan="6" class="font-weight-bold text-center" >Data not found!!!</td>
           </tr>'; 
        }
        $result .='</body>
            </table>';

        return $result;
        
    }
    

    // mail massege details
    public function mail_message_details(Request $request)
    {
    
        $chat_id = $request->chat_id;
        $company_id = Auth::user()->company_id;
        $master = Service_group_chat::with('employee','factory','images')->where('company_id', $company_id)->where('chat_id', $chat_id)->first();
        echo '<div class="col-md-12">              
                <p class="p-0 m-0 font-weight-bold">Factory: '.$master->factory->company_name.'</p>
                <p class="text-capitalize p-0 m-0 font-weight-bold" >Employee: '.$master->employee->first_name.' '.$master->employee->middle_name.' '.$master->employee->last_name.'</p>
                <p class="p-0 m-0 font-weight-bold" >Date: '.date('F d, Y',strtotime($master->date)).'</p> 
            </div>
            <div class="col-md-12">
              <table class="table table-hover table-striped" >
                <thead class="text-center" >
                  <th>SL#</th>
                  <th>Time</th>
                  <th>Message</th>
                  <th>Picture</th>
                  <th>Location</th>
                </thead>
                <tbody class="chat_result" >';                
                if (strtolower($master->msg_type) == 'image') {
                    if(isset($master->images)){
                        $image = $master->images->image;
                    }else{
                        $image = '';
                    }
                    
                }else{
                    $image = '';
                }
                echo '<tr>
                    <td>1</td>
                    <td>'.$master->time.'</td>
                    <td>'.$master->message.'</td>
                    <td><img src="http://solverapps.solverbd.com/'.$image.'" alt="" height="50px" width="50px;" onclick="bigimgf(src)" ></td>
                    <td>'.$master->address.'</td>
                </tr>';
        echo '</tbody>
              </table>
            </div>';

    }
    
    
    // mail sent function
    public function mail_sent(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $chat_id = $request->chat_id;
        $sent_date = date_format(date_create($request->sent_date),"Y-m-d");
        $result = Service_group_chat::where('company_id', $company_id)->where('chat_id', $chat_id)->update(['mail'=>2, 'mail_sent_date'=>$sent_date, 'updated_at'=>Carbon::now()]);
        if ($result) {
            $chat = Service_group_chat::where('company_id', $company_id)->where('chat_id', $chat_id)->first();
            $id = $chat->apps_msg_id;
            $this->db()->getReference('Group/Service/'.$id)->update([
                'mail'=> 2,
                'mail_sent_date'=> $sent_date,
              ]);
            Toastr::success('Mail sent date save successfully','Success');
            return back();
        }else{
            Toastr::warning('Mail sent date save fail','Fail');
            return back();
        }

    }
    
    

    // mail message search function
    function search_mail_message(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $input = $request->all();
        $from_date = date_format(date_create($input['from_date']),"Y-m-d");
        $to_date = date_format(date_create($input['to_date']),"Y-m-d");
        if (isset($input['date']) && isset($input['factory_id']) && isset($input['emp_id']) && isset($input['supplier_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('factory_id', $input['factory_id'])->where('sender_id', $input['emp_id'])->where('supplier_id', $input['supplier_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['factory_id']) && isset($input['emp_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('factory_id', $input['factory_id'])->where('sender_id', $input['emp_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['factory_id']) && isset($input['supplier_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('factory_id', $input['factory_id'])->where('supplier_id', $input['supplier_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['emp_id']) && isset($input['supplier_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('emp_id', $input['emp_id'])->where('supplier_id', $input['supplier_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['factory_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('factory_id', $input['factory_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['emp_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('emp_id', $input['emp_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date']) && isset($input['supplier_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('supplier_id', $input['supplier_id'])->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['date'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['factory_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('factory_id', $factory_id)->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['emp_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('emp_id', $emp_id)->where('mail','!=', 0)->latest()->get();
        }elseif (isset($input['supplier_id'])) {
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('supplier_id', $supplier_id)->where('mail','!=', 0)->latest()->get();
        }else{
            $mails = Service_group_chat::with('employee','supplier')->where('company_id', $company_id)->where('mail','!=', 0)->latest()->limit(150)->get();
        }

        $result = '';
        $result .= '<div class="col-md-12">
            <table class="table table-hover table-striped table-bordered table-responsive-sm" id="searchTable" >
                <thead class="bg-primary" >
                    <th>SL</th>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Factory</th>
                    <th>Supplier</th>
                    <th>Sent Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </thead>
                <tbody>';                    
                foreach ($mails as $key => $data) {
                    $id = "'.$data->chat_id.'";
                    $result .='<tr>
                        <td>'.++$key.'</td>
                        <td>'.date('d-m-Y', strtotime($data->date)).'</td>
                        <td>';
                            if (isset($data->employee)) {
                                $result .= $data->employee->first_name.' '.$data->employee->middle_name.' '.$data->employee->last_name;
                            }else{
                                $result .= '-----';
                            }
                        $result .= '</td>
                        <td>';
                            if (isset($data->factory)) {
                                $result .= $data->factory->company_name;
                            }else{
                                $result .= '-----';
                            }
                        $result .= '</td>
                        <td>';
                            if (isset($data->supplier)) {
                                $result .= $data->supplier->company_name;
                            }else{
                                $result .= '-----';
                            }
                        $result .= '</td>
                        <td>';
                            if (isset($data->mail_sent_date)) {
                                $result .= date('d-m-Y', strtotime($data->mail_sent_date));
                            }else{
                                $result .= '-----';
                            }
                        $result .= '</td>
                        <td>';
                            if ($data->mail == 1) {
                                $result .= '<span class="bg-info p-1" >Pending</span>';
                            }else if ($data->mail == 2) {
                                $result .= '<span class="bg-info p-1" >Mailed</span>';
                            }
                        $result .= '</td>
                        <td>';
                            if ($data->mail == 1) {
                                $result .= '<span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="maild_confirmf('.$id.')" title="Click for mail sent confirm" ><i class="fa fa-envelope-open" ></i>Mailed</span>';
                            }
                        $result .= '<span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="mail_detailsf('.$id.')" title="Message Details" ><i class="fa fa-eye" ></i>Details</span>
                        </td>
                    </tr>';
                }  
                $result .='</body>
            </table>
        </div>';

        return $result;


    }



    // schedule tada search function
    public function search_schedule_tada(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $data = $request->all();
        $from_date = date_format(date_create($data['from_date']),"Y-m-d");
        $to_date = date_format(date_create($data['to_date']),"Y-m-d");
        $result = '';
        $sl = 1;
        $sum = 0;
        if (isset($data['date'])) {
            if (isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])) {
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('factory_id', $data['factory_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();                
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id'])) { 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();                
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['emp_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('schedule_id')->orderBy('date')->get();

                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['category_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
                
            }else if(isset($data['factory_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
                
            }else if(isset($data['emp_id']) && isset($data['category_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
                
            }else if(isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                 $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['category_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['job_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else{ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }
        }else{
            if (isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])) {
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';

            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id'])) { 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';

            }else if(isset($data['factory_id']) && isset($data['emp_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();

                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['emp_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('emp_id', $data['emp_id'])->groupBy('schedule_id')->orderBy('date')->get();

                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['category_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id']) && isset($data['category_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
                
            }else if(isset($data['emp_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
               
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['category_id']) && isset($data['job_id'])){
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['factory_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('factory_id', $data['factory_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['emp_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('emp_id', $data['emp_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['category_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('category_id', $data['category_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else if(isset($data['job_id'])){ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('job_id', $data['job_id'])->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }else{ 
                $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('date', date('Y-m-d'))->groupBy('schedule_id')->orderBy('date')->get();
                $result .= '<table class="table table-hover table-striped" >
                    <thead>
                        <th>SL</th>
                        <th>Schedule Date</th>
                        <th>Factory</th>
                        <th>Employee</th>
                        <th>Net Amount</th>
                    </thead>
                    <tbody>';
                        foreach ($schedule as $key => $value) {
                            $tada = Archive_tada_master::where('company_id', $company_id)->where('schedule_id', $value->apps_schedule_id)->where('net_amount','>',0)->first();
                            if ($tada) {
                                $result .= '<tr>
                                    <td>'.$sl++.'</td>
                                    <td>'.date('F d, Y', strtotime($value->date)).'</td>
                                    <td>'.$value->factory->company_name.'</td>
                                    <td>'.$value->first_name.' '.$value->middle_name.' '.$value->last_name.'</td>
                                    <td class="text-right pr-2" >'.number_format($tada->net_amount,2).'</td>
                                </tr>';
                                $sum += $tada->net_amount;
                            }
                        }                        
                    $result .= '<tr class="font-weight-bold">
                            <td class="text-right pr-2" colspan="4" >Net TA/DA Amount: </td>
                            <td class="text-right pr-1" >'.number_format($sum,2).'</td>
                        </tr>
                    </tbody>
                </table>';
            }
        }

        return $result;

    }


}
