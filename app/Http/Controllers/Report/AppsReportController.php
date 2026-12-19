<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Client;
use App\Model\Schedule_master;
use App\Model\Schedule_detail;
use App\Model\Apps_job;
use App\Model\Apps_category;
use App\Model\Schedule_detail_view;
use App\Model\Employee;
use App\Model\Service_group_chat;

use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

use Auth;
class AppsReportController extends Controller
{
    public function db()
    {
       $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/../solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)->withServiceAccount($serviceAccount)->create();          
        return $db = $firebase->getDatabase();
    }


    /// data quary from apps firebase database
    public function refresh_schedule()
    {
        $company_id  = Auth::user()->company_id;
        $last = Schedule_master::where('company_id', $company_id)->max('create_time');        
        if (isset($last)) {
          $from = $last+1;
          $to = date('YmdHis');
          $ref = $this->db()->getReference("Schedule/All_ScheduleTbl")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
        }else{
          $ref = $this->db()->getReference("Schedule/All_ScheduleTbl");
        }    
        $schedule=$ref->getValue();

        $category = $this->db()->getReference("Utility/Job_Category")->getValue();
        $job = $this->db()->getReference("Utility/Job")->getValue();


        // category data insert start
          foreach ($category as $key => $data) {
            $check = Apps_category::where('company_id', $company_id)->where('category_id', $data['jobCategoryId'])->first();
            if (!isset($check)) {
              $data_c = array();
              $data_c['company_id'] = $company_id;
              $data_c['category_id'] = $data['jobCategoryId'];
              $data_c['name'] = $data['jobCategoryName'];
              Apps_category::insert($data_c);
            }
          }
        // category data insert end


        // job title data insert start
          foreach ($job as $key => $data) {
            $check = Apps_job::where('company_id', $company_id)->where('job_id', $data['jobId'])->first();
            if (!isset($check)) {
              $data_c = array();
              $data_c['company_id'] = $company_id;
              $data_c['job_id'] = $data['jobId'];
              $data_c['name'] = $data['jobTitle'];
              Apps_job::insert($data_c);
            }
          }
        // job title data insert end 
        


        // schedule data insert start 
        if (isset($schedule)) {
          foreach ($schedule as $key => $value) {
            $ap_date = date_format(date_create($value['date']),"Y-m-d");
            $ap_date =  str_replace('-','',$ap_date);
            $date = "20200101";
            if ($ap_date >= $date && $value['date'] != "" && $value['factoryId'] != 0) {
              $data_m = array();
              $data_m['schedule_id'] = $value['scheduleId'];
              $data_m['company_id'] = $company_id;
              if (isset($value['emp_id'])) {
                $data_m['emp_id'] = $value['emp_id'];
              }
              $data_m['factory_id'] = $value['factoryId'];
              $data_m['date'] = date_format(date_create($value['date']),"Y-m-d");
              if (isset($value['created_at'])) {
                $data_m['create_time'] = $value['created_at'];
              }else{
                $data_m['create_time'] = 0;
              }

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
                  $data_d['schedule_id'] = $value['scheduleId'];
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



        // chat data insert start       
        $last_chat = Service_group_chat::where('company_id', $company_id)->max('creating_time'); 
        if (isset($last_chat)) {
          $from = $last_chat+1;
          $to = date('YmdHisu');
          $ref = $this->db()->getReference("Group/Service")->orderByChild("created_at")->startAt($from)->endAt($to)->getSnapshot();
        }else{
          $ref = $this->db()->getReference("Group/Service")->orderByChild("date");
        }    
        $chat=$ref->getValue();
        if (isset($chat)) {
          foreach ($chat as $key => $value) {
            if (isset($value['date'])) {
                            
              $chat_date = date_format(date_create($value['date']),"Y-m-d");
              $chat_date =  str_replace('-','',$chat_date);
              $date = "20200101";              
              if ($chat_date >= $date && $value['date'] != "") {
                if (isset($value['msgKey'])) { 
                  $check = Service_group_chat::where('company_id', $company_id)->where('msg_id', $value['msgKey'])->first();
                  if (!isset($check)) {                  
                      $data_cm = array();
                      $data_cm['msg_id'] = $value['msgKey'];
                      $data_cm['company_id'] = $company_id;
                      $data_cm['sender_id'] = $value['sender'];
                      if (isset($value['message'])) {
                        $data_cm['message'] = $value['message'];
                      }     
                      
                      $data_cm['msg_type'] = $value['msgType'];
                      if (isset($value['jobId'])) {
                        $data_cm['job_id'] = $value['jobId'];
                      }
                      
                      if (isset($value['factoryId'])) {
                        $data_cm['factory_id'] = $value['factoryId'];
                      }
                      
                      if (isset($value['address'])) {
                        $data_cm['latitude'] = $value['latitude'];
                        $data_cm['longitude'] = $value['longitude'];
                        $data_cm['address'] = $value['address'];
                      }

                      if (isset($value['imageUri'])) {
                        $data_cm['image'] = $value['imageUri'];
                        $data_cm['image_type'] = $value['imageType'];
                      }               
                      if (isset($value['parentMsgKey'])) {
                        $data_cm['parent_id'] = $value['parentMsgKey'];
                      }
                      
                      if (isset($value['sparePart'])) {
                        $data_cm['spare_part'] = $value['sparePart'];
                      }
                      if (isset($value['created_at'])) {
                        $create_time =  strval(number_format($value['created_at']));
                        $create_time = str_replace(',', '',$create_time);
                        $data_cm['creating_time'] = $create_time;
                      }
                      $data_cm['date'] = date_format(date_create($value['date']),"Y-m-d");
                      $data_cm['time'] = $value['time'];                

                      $result = Service_group_chat::insert($data_cm);
                  }
                }             
              }
              
            }     
          } 
        }

        // chat data insert end

        return back();

    }


      /// service report
    public function service_report()
    {
        $date=date('Y-m-d');
        $data=[];
        $company_id = Auth::user()->company_id;
        $data['schedule'] = Schedule_detail_view::with('factory')->where('company_id', $company_id)->where('date', date('Y-m-d'))->groupBy('date')->get();
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['employee'] = Employee::where('company_id', $company_id)->orderBy('first_name')->get();
        $data['category'] = Apps_category::where('company_id', $company_id)->orderBy('name')->get();
        $data['job_type'] = Apps_job::where('company_id', $company_id)->orderBy('name')->get();
        return view('report.schedule_report',$data);
    }


    //// schedule search function
    public function search_schedule(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $data = $request->all();
      $from_date = date_format(date_create($data['from_date']),"Y-m-d");
      $to_date = date_format(date_create($data['to_date']),"Y-m-d");
      

      if (isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id']) && isset($data['job_id'])) {
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border align-middle "  style="width: 200px;">Date</th>
            <th class="border-dark border  " >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {          
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark align-middle" rowspan="'.$total.'">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }
            echo '<td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
              <table><tr>
                    <td class="" style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border-dark border align-middle">';
               echo '<input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date.'">
                <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->first_name .' '. $gdata->middle_name .' '. $gdata->last_name .'">
                <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->factory->company_name .'">
                <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
                <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }

        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }

        echo '</tbody>';

      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['category_id']) && isset($data['job_id'])) {
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->orderBy('date')->groupBy('emp_id')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border  " >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 100px;" class="text-center" >date</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
          
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->where('emp_id', $gdata->emp_id)->orderBy('date')->get();
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>';
            }
            echo '<td class="border border-dark align-middle">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>
              <td class="border border-dark">
              <table>';
                foreach ($date_schedule as $key => $ddata) {
                  echo '<tr>
                    <td class="" style="min-width: 125px;">'.date_format(date_create($ddata->date),"d-m-Y").'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->job_name.'</td>
                    <td>'.$ddata->description.'</td>
                  </tr>';
                }
                
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }

        echo '</tbody>';

      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['emp_id']) && isset($data['category_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('factory_id', $data['factory_id'])->where('category_id', $data['category_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border align-middle "  style="">Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark align-middle" rowspan="'.$total.'">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }
            echo '<td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
              <table><tr>
                    <td class="" style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border-dark border">';
               echo '<input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date.'">
                <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->first_name .' '. $gdata->middle_name .' '. $gdata->last_name .'">
                <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->factory->company_name .'">
                <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
                <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['emp_id']) && isset($data['job_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('factory_id', $data['factory_id'])->where('job_id', $data['job_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border align-middle "  style="">Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark align-middle" rowspan="'.$total.'">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }
            echo '
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
            <td class="border border-dark">
              <table><tr>
                    <td class="" style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border-dark border">';
               echo '<input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date.'">
                <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->first_name .' '. $gdata->middle_name .' '. $gdata->last_name .'">
                <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->factory->company_name .'">
                <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
                <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['category_id']) && isset($data['emp_id']) && isset($data['job_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border align-middle "  style="">Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark text-center align-middle" rowspan="'.$total.'">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }
            echo '
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
            <td class="border border-dark">
              <table><tr>
                    <td class="" style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border-dark border">';
              echo '<input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date.'">
                <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->first_name .' '. $gdata->middle_name .' '. $gdata->last_name .'">
                <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->factory->company_name .'">
                <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
                <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['emp_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->where('factory_id', $data['factory_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary" >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border align-middle "  style="">Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';

        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark align-middle" rowspan="'.$total.'">
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }
            echo '
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
            <td class="border border-dark">
              <table><tr>
                    <td class="" style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border-dark border">';
               echo '<input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date.'">
                <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->first_name .' '. $gdata->middle_name .' '. $gdata->last_name .'">
                <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'. $gdata->factory->company_name .'">
                <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
                <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['job_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->groupBy('emp_id')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Date</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('job_id', $data['job_id'])->where('factory_id', $data['factory_id'])->where('emp_id', $gdata->emp_id)->orderBy('date')->get();
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>';
            }
            echo '<td class="border border-dark align-middle" >
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>

              <td class="border border-dark">
              <table>';
                foreach ($date_schedule as $key => $ddata) {
                  echo '<tr>
                    <td class="" style="min-width: 125px;">'.date_format(date_create($ddata->date),"d-m-Y").'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->job_name.'</td>
                    <td>'.$ddata->description.'</td>
                  </tr>';
                }
                
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id']) && isset($data['category_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('factory_id', $data['factory_id'])->groupBy('emp_id')->orderBy('date')->get();
        $total = count($schedule);

        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Factory</th>
            <th class="border-dark border align-middle "  style="width: 650px;">Employee</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Date</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';

        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('factory_id', $data['factory_id'])->where('emp_id', $gdata->emp_id)->orderBy('date')->get();
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark" rowspan="'.$total.'"  >'.$gdata->factory->company_name.'</td>';
            }
            echo '<td class="border border-dark align-middle" >
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>

              <td class="border border-dark">
              <table>';
                foreach ($date_schedule as $key => $ddata) {
                  echo '<tr>
                    <td class="" style="min-width: 125px;">'.date_format(date_create($ddata->date),"d-m-Y").'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$ddata->job_name.'</td>
                    <td>'.$ddata->description.'</td>
                  </tr>';
                }
                
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['job_id']) && isset($data['category_id'])){

        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->groupBy('date')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "  style="width: 780px;" >Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 220px;" class="text-center" >Factory</th>
                  <th style="min-width: 150px;" class="text-center" >Employee</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $factory_schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->where('job_id', $data['job_id'])->where('date', $gdata->date)->get();
          
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>
            <td class="align-middle border border-dark"  >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
            <td class="border border-dark">
              <table>';
                foreach ($factory_schedule as $keyf => $fdata) {
                   echo '<tr>
                   <td class="" style="min-width: 220px;">'.$fdata->factory->company_name.'</td>
                   <td class="" style="min-width: 150px;">'. $fdata->first_name .' '. $fdata->middle_name .' '. $fdata->last_name .'</td>
                    <td class="" style="min-width: 125px;">'.$fdata->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$fdata->job_name.'</td>
                    <td>'.$fdata->description.'</td>
                  </tr>';               
                }   
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($factory_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['factory_id'])){
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('factory_id', $data['factory_id'])->groupBy('date')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle "   >Factory</th>
            <th class="border-dark border align-middle "   >Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 150px;" class="text-center" >Employee</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';

        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->where('factory_id', $data['factory_id'])->where('date', $gdata->date)->get();
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="align-middle border border-dark text-center" rowspan="'.$total.'" >'.$gdata->factory->company_name.'</td>';
            }
            echo '<td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
                <table>';
                foreach ($date_schedule as $key => $dated) {
                  echo '<tr>
                    <td class="" style="min-width: 150px;">'.$dated->first_name.' '.$dated->middle_name.' '.$dated->last_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->job_name.'</td>
                    <td>'.$dated->description.'</td>
                  </tr>';
                }
                  
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['emp_id'])){
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('emp_id', $data['emp_id'])->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle " >Employee</th>
            <th class="border-dark border align-middle " >Date</th>
            <th class="border-dark border align-middle " >Factory</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>';
            if ($key == 1) {
              echo '<td class="border border-dark align-middle" rowspan="'.$total.'" >
                  '.$gdata->first_name.' '.$gdata->middle_name.' '.$gdata->last_name.'
              </td>';
            }

            echo '<td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="align-middle border border-dark"  >'.$gdata->factory->company_name.'</td>
              <td class="border border-dark">
              <table class="table" ><tr>
                    <td class="border-right " style="min-width: 125px;">'.$gdata->category_name.'</td>
                    <td class="border-right " style="min-width: 125px;">'.$gdata->job_name.'</td>
                    <td>'.$gdata->description.'</td>
                  </tr>';
              echo '</table>
            </td>

            <td class="border border-dark">
              <input type="hidden" class="chat_date'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->date .'">
              <input type="hidden" class="chat_emp'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->first_name .' '.$gdata->middle_name.' '.$gdata->last_name .'">
              <input type="hidden" class="chat_factory'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->factory->company_name.'">
              <input type="hidden" class="emp_id'.$gdata->emp_id.''.$gdata->date.'" value="'.$gdata->emp_id.'">
              <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$gdata->emp_id.''.$gdata->date.'" >sms</span><br>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['category_id'])){
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('category_id', $data['category_id'])->groupBy('date')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle " >Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 300px;" class="text-center" >Factory</th>
                  <th style="min-width: 150px;" class="text-center" >Employee</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->where('category_id', $data['category_id'])->where('date', $gdata->date)->get();
          $totald = count($date_schedule);
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
                <table>';
                foreach ($date_schedule as $key => $dated) {
                  echo '<tr>
                    <td class="" style="min-width: 300px;">'.$dated->factory->company_name.'</td>
                    <td class="" style="min-width: 150px;">'.$dated->first_name.' '.$dated->middle_name.' '.$dated->last_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->job_name.'</td>
                    <td>'.$dated->description.'</td>
                  </tr>';
                }
                  
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else if(isset($from_date) && isset($to_date) && isset($data['job_id'])){
        $schedule = Schedule_detail_view::where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->where('job_id', $data['job_id'])->groupBy('date')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle " >Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 300px;" class="text-center" >Factory</th>
                  <th style="min-width: 150px;" class="text-center" >Employee</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {
         foreach ($schedule as $key => $gdata) {
          $date_schedule = Schedule_detail_view::where('company_id', $company_id)->where('job_id', $data['job_id'])->where('date', $gdata->date)->get();
          $totald = count($date_schedule);
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
                <table>';
                foreach ($date_schedule as $key => $dated) {
                  echo '<tr>
                    <td class="" style="min-width: 300px;">'.$dated->factory->company_name.'</td>
                    <td class="" style="min-width: 150px;">'.$dated->first_name.' '.$dated->middle_name.' '.$dated->last_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$dated->job_name.'</td>
                    <td>'.$dated->description.'</td>
                  </tr>';
                }
                  
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($date_schedule as $key => $cdata) {
                echo '<tr>
                  <td>
                  <input type="hidden" class="chat_date'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->date .'">
                  <input type="hidden" class="chat_emp'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->first_name .' '.$cdata->middle_name.' '.$cdata->last_name .'">
                  <input type="hidden" class="chat_factory'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->factory->company_name.'">
                  <input type="hidden" class="emp_id'.$cdata->emp_id.''.$cdata->date.'" value="'.$cdata->emp_id.'">
                  <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$cdata->emp_id.''.$cdata->date.'" >sms</span><br>
                  </td>
                </tr>';
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }else{

        $from_date = date_format(date_create($from_date),"Y-m-d");
        $to_date = date_format(date_create($to_date),"Y-m-d");
        $schedule = Schedule_detail_view::with('factory')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->groupBy('date')->orderBy('date')->get();
        $total = count($schedule);
        echo '<thead class="align-middle bg-primary " >
            <th class="border-dark border align-middle "  style="width: 50px;" >SL#</th>
            <th class="border-dark border align-middle " >Date</th>
            <th class="border-dark border" >
              <table class="table mb-0" >
                <tr>
                  <th style="min-width: 300px;" class="text-center" >Factory</th>
                  <th style="min-width: 150px;" class="text-center" >Employee</th>
                  <th style="min-width: 125px;" class="text-center" >Category</th>
                  <th style="min-width: 125px;" class="text-center" >Job</th>
                  <th style="min-width: 110px;" class="text-center" >Details</th>
                </tr>
              </table>
            </th>
            <th class="border-dark border align-middle" >Chat</th>
          </thead>
          <tbody>';
        if ($total > 0) {          
         foreach ($schedule as $key => $gdata) {
          $schedulef = Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->groupBy('factory_id')->get();
          echo '<tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >'.++$key.'</td>
            <td class="align-middle border border-dark text-center" >'.date_format(date_create($gdata->date),"d-m-Y").'</td>
              <td class="border border-dark">
                <table>';
                foreach ($schedulef as $keyf => $datef) {
                  $date_schedule = Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $datef->factory_id)->get();
                  $totald = count($date_schedule);
                  foreach ($date_schedule as $keyd => $datad) {
                    
                    echo '<tr class="" >';
                    if ($keyd == 0) {
                      echo '<td class="align-middle" style="min-width: 300px;" rowspan="'.$totald.'" >'.$datef->factory->company_name.'</td>';
                    }                    
                    echo '<td class="" style="min-width: 150px;">'.$datad->first_name.' '.$datad->middle_name.' '.$datad->last_name.'</td>
                    <td class="" style="min-width: 125px;">'.$datad->category_name.'</td>
                    <td class="" style="min-width: 125px;">'.$datad->job_name.'</td>
                    <td>'.$datad->description.'</td>
                  </tr>';

                  }
                
                }  
              echo '</table>
            </td>

            <td class="border-dark border">
              <table>';
              foreach ($schedulef as $keyf => $datef) {
                  $date_schedule = Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $datef->factory_id)->get();
                  foreach ($date_schedule as $keyd => $datad) {
                  echo '<tr>
                    <td>
                    <input type="hidden" class="chat_date'.$datad->emp_id.''.$datad->date.'" value="'.$datad->date .'">
                    <input type="hidden" class="chat_emp'.$datad->emp_id.''.$datad->date.'" value="'.$datad->first_name .' '.$datad->middle_name.' '.$datad->last_name .'">
                    <input type="hidden" class="chat_factory'.$datad->emp_id.''.$datad->date.'" value="'.$datad->factory->company_name.'">
                    <input type="hidden" class="emp_id'.$datad->emp_id.''.$datad->date.'" value="'.$datad->emp_id.'">
                    <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="'.$datad->emp_id.''.$datad->date.'" >sms</span><br>
                    </td>
                  </tr>';
                }
              }
              echo '</table>
            </td>
            </tr>';
          }
        }else{
          echo '<tr>
              <td colspan="8" class="font-weight-bold text-center border border-dark" >Opps!!! Data not found. </td>
          </tr>';
        }
        echo '</tbody>';
      }

    }


    /// chat function
    public function chat_details(Request $request)
    {
        $emp_id = $request->emp_id;
        $date = $request->date;
        $company_id = Auth::user()->company_id;
        $result = Service_group_chat::where('company_id', $company_id)->where('date', $date)->where('sender_id', $emp_id)->get();

        if (isset($result)) {
          foreach ($result as $key => $value) {
            echo '<tr>
                <td>'.++$key.'</td>
                <td>'.$value->time.'</td>
                <td>'.$value->message.'</td>
                <td><img src="'.$value->image.'" alt="" height="50px" width="50px;" onclick="bigimgf(src)" ></td>
                <td>'.$value->address.'</td>
            </tr>';
          }
        }else{
          echo '<tr>
              <th colspan="5" class="text-center" >Opps!!! Data not found.</th>
          </tr>' ;
        }
    }

}
