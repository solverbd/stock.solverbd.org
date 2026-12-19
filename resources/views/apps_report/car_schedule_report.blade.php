@extends('layouts.master')
@section('title', 'Apps Report | Car Schedule Report')
@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Car Schedule Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Car Schedule Report</li>
    </ul>
  </div>
@endsection

@section('content') 
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" id="searchForm" method="post">
    @csrf
    <div class="row table-bg p-2 mt-2">
      <div class="from-group mt-1 col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12 px-1">
        <label for="searchType" class="font-weight-bold mb-0 form-check-label ">Search Type:</label>
        <select name="search_type" class="form-control" id="searchType" onchange="searchTypef()">
          <option value="all_schedule">All Schedule</option>
          <option value="pending_schedule">Pending Schedule</option>
          <option value="approved_schedule">Approved Schedule</option>
          <option value="approved_payment_pending_schedule">Approved Payment Pending</option>
          <option value="paid_schedule">Paid Schedule</option>
        </select>
      </div>
      <div class="mt-1 px-1 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
        <input type="checkbox" name="date" value="01-{{ date('m-Y') }}" class="check_date form-check-input ml-1" style="width: 16px; height: 16px;" id="check_date" checked="true"  >
        <label for="check_date" class="font-weight-bold mb-0 form-check-label ml-4">Date Range:</label>
        <div class="input-group ">
          <div class="input-group-prepend">          
            <input type="text" class="date from_date form-control px-0" name="from_date" value="01-{{ date('m-Y') }}" >
          </div>
          <input type="text" class="date to_date form-control px-0" name="to_date" value="{{ date('d-m-Y') }}">
        </div>
      </div>
      <div class="from-group mt-1 px-1 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
        <input type="checkbox" name="driver_id" class="check_driver form-check-input ml-1" style="width: 16px; height: 16px;" id="check_driver" onclick="driverCheckf()" >
        <label for="check_driver" class="font-weight-bold mb-0 form-check-label ml-4">Driver:</label>
        <select name="emp" onchange="driverf(value)" class="form-control text-capitalize driver_id" >
          <option value="">Select Driver</option>
          @foreach($drivers as $key=>$data)
            <option value="{{ $data->emp_id }}">{{ ucwords(strtolower($data->first_name)) }} {{ ucwords(strtolower($data->last_name)) }}</option>
          @endforeach
        </select>
      </div>      
      <div class="from-group mt-1 px-1 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
        <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" style="width: 16px; height: 16px;" id="check_emp" onclick="employeeCheckf()" >
        <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
        <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
          <option value="">Select Employee</option>
          @foreach($employees as $key=>$data)
            <option value="{{ $data->emp_id }}">{{ ucwords(strtolower($data->first_name)) }} {{ ucwords(strtolower($data->last_name)) }}</option>
          @endforeach
        </select>
      </div>  
      <div class="from-group mt-1 col-xl-1 col-lg-1 col-md-1 col-sm-12 col-12 mt-xl-4 mt-lg-4 mt-md-4 mt-2 px-1">
        <button type="button"  class="btn btn-sm btn-primary px-1 exportToExcel" >Save to Excel</button>
      </div>
    </div>
  </form>

  <div class="row table-bg mt-2 py-3 default">
    <h5 class="text-center col-md-12">
      <span class="btn-primary rounded p-1">
        All Schedule Report
        <br>
      </span>
      <span class="float-right">From 01-{{ date('m-Y') }} to {{ date('d-m-Y') }}</span>
    </h5>
    @foreach($schedule_emps as $key=>$data)
      @php
        $approve_net_hour = 0;
        $pending_net_hour = 0;
        $approve_net_minute = 0;
        $pending_net_minute = 0;
        $approve_amount = 0;
        $pending_amount = 0;
      @endphp
      <div class="col-md-12">        
        <table class="table table-striped table-hover table-responsive" >          
          <tbody>
            <tr>
              <td colspan="12" class="align-middle text-center" style="border: 1px solid black; font-weight: bold; background: #1F325E; color: white; text-align: center; font-size: 20px;" >{{ ucwords(strtolower($data->driver->first_name)) }} {{ ucwords(strtolower($data->driver->last_name)) }}</td>
            </tr>
            <tr style="background: #1F325E; color: white;">
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Date</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; " >Schedule ID</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 70px;" >Schedule <br> Time</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >Start Time</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 90px;" >End Time</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Car</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Employee</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Pickup Point</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Drop Point</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Approve <br> Over Time</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center; width: 75px;" >Pending <br> Over Time</td>
              <td class="p-1" style="border: 1px solid black; font-weight: bold; text-align: center;" >Status</td>
            </tr>
            @foreach($data->date_schedules as $keys=>$sdate)
              @php                
                $schedules = App\Model\Car_schedule::with('car','employee','approve_employee')->where('company_id',Auth::user()->company_id)->where('driver_id',$data->driver_id)->where('schedule_date',$sdate->schedule_date)->latest()->get();
              @endphp
              @foreach($schedules as $keyss=>$schedule)
                @php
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
                @endphp
                <tr>
                  @if($keyss == 0)
                    <td rowspan="{{ count($schedules) }}" class="align-middle p-0" style="border: 1px solid black;" >{{ date("M d,Y", strtotime($sdate->schedule_date)) }}</td>
                  @endif
                  <td class="p-1">{{ $schedule->schedule_id }}</td>
                  <td class="p-1" style="border: 1px solid black;" >
                    {{ date("h:i a", strtotime($schedule->schedule_time)) }}
                  </td>
                  <td class="p-1 text-center" style="border: 1px solid black;" >
                    @if($schedule->start_time)
                      {{ date("d-m-Y", strtotime($schedule->start_time))}}
                      <br>
                      {{ date("h:i a", strtotime($schedule->start_time))}}
                    @else
                      ---
                    @endif                    
                  </td>
                  <td class="p-1 text-center" style="border: 1px solid black;" >
                      @if($schedule->end_time)
                      {{ date("d-m-Y", strtotime($schedule->end_time)) }}
                      {{ date("h:i a", strtotime($schedule->end_time)) }}
                      @else
                          ---
                      @endif                    
                  </td>
                  <td class="text-capitalize p-1" style="border: 1px solid black;" >{{ ucwords(strtolower($schedule->car->car_name)) }} <br> {{ ucwords(strtolower($schedule->car->car_no)) }}</td>
                  <td class="text-capitalize p-1" style="border: 1px solid black;" >{{ ucwords(strtolower($schedule->employee->first_name)) }} {{ ucwords(strtolower($schedule->employee->last_name)) }}</td>
                  <td class="text-capitalize p-1" style="border: 1px solid black;" >
                    <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('{{ $schedule->schedule_id }}')" >{{ ucwords(strtolower($schedule->pickup_street)) }}  </span>
                  </td>
                  <td class="text-capitalize p-1" style="border: 1px solid black;" >
                    <span class="border-bottom border-danger" title="Click for stoppage details" onclick="stoppagef('{{ $schedule->schedule_id }}')" >{{ ucwords(strtolower($schedule->drop_street)) }} </span> 
                  </td>
                  <td  class="align-middle p-1" style="border: 1px solid black; text-align: right;" >{{ $over_time_hour }}.{{ $over_time_minute }}</td>
                  <td  class="align-middle p-1" style="border: 1px solid black; text-align: right;" >{{ $pnover_time_hour }}.{{ $pnover_time_minute }}</td>                  
                  <td class="text-capitalize p-1" style="border: 1px solid black;" >
                    @if(isset($schedule->approve_employee))
                      <span class="bg-success text-white">Approved</span>
                    @else
                      <span class="bg-danger text-white">Pending</span>
                    @endif
                  </td>
                </tr>
              @endforeach 
            @endforeach
            @php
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
            @endphp
              <tr>
                <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time:</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">{{ $approve_net_hour.'.'.$approve_net_minute }}</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">{{ $pending_net_hour.'.'.$pending_net_minute }}</td>
                <td  class="p-1" style="border: 1px solid black;"></td>
              </tr>
              <tr>
                <td colspan="9" class="p-1"  style="text-align: right; padding-right: 5px; border: 1px solid black; font-weight: bold;" >Total Over Time Amount:</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">{{ number_format($approve_amount,2) }}</td>
                <td class="p-1"  style="text-align: right; padding-right: 3px; font-weight: bold; border: 1px solid black;">{{ number_format($pending_amount,2) }}</td>
                <td  class="p-1" style="border: 1px solid black;"></td>
              </tr>
              <tr><td colspan="12" ></td></tr>
              <tr><td colspan="12" ></td></tr>
          </tbody>
        </table>
      </div>
    @endforeach 
  </div>

  <div class="modal fade" id="StoppageModal" tabindex="-1" role="dialog" aria-labelledby="stoppageTitle" aria-hidden="true" >           
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="stoppageTitle">Car Stoppage List</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body px-4"> 
          <div class="row font-weight-bold">
            <div class="col">
              Schedule ID: <span class="schedule_id" ></span>
            </div>
            <div class="col">
              Entry By: <span class="entry_by" ></span>
            </div>
          </div>
          <div class="row font-weight-bold">
            <div class="col">
              Car: <span class="car" ></span>
            </div>
            <div class="col">
              Driver: <span class="driver" ></span>
            </div>
          </div>
          <div class="row font-weight-bold">
            <div class="col">
              Employee: <span class="employee" ></span>
            </div>
            <div class="col">
              Schedule Time: <span class="time" ></span>
            </div>
          </div>
          <div class="row font-weight-bold">
            <div class="col">
              Start Point: <span class="start" ></span>
            </div>
            <div class="col">
              Drop Point: <span class="drop" ></span>
            </div>
          </div>
          <table class="table table-hover table-striped table-bg p-2" >
            <thead class="bg-primary text-center" >
              <th>SL</th>
              <th>Start Time</th>
              <th>Start Point</th>
              <th>End Time</th>
              <th>End Point</th>
            </thead>
            <tbody class="list"></tbody>
          </table>         
        </div>
      </div>
    </div>    
  </div>

@endsection

@push('js')

   <!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('/js/bootstrap-datepicker.js')}}"></script>

<script type="text/javascript">

  $('.date').datepicker({  
    format: 'dd-mm-yyyy',
    endDate: new Date(),
  });

  var token = $('#token').val();

  $(".exportToExcel").click(function(e){
    var name = $('.driver').text();
    if (name.length == 0) {
      name = $('.employee').text();
      if (name.length == 0) {
        name = 'All'
      }
    }
    var from = $('.from_date').val();
    var to = $('.to_date').val();
    var fileName = name+' Car Log From '+from+' to '+to;
    let file = new Blob([$('.default').html()], {type:"application/vnd.ms-excel"});
    let url = URL.createObjectURL(file);
    let a = $("<a />", {
      href: url,
      download: fileName+".xls"}).appendTo("body").get(0).click();
      e.preventDefault();
  });
  

    // paid cash details function
  function payment_detailsf(payment_id) {    
    $.ajax({
      type:"post", //method
      url:"{{ route('apps-report.cash-requisition-payment-details') }}", //action
      data:{
        'payment_id':payment_id, '_token':token,
      },
      success:function(resultTable){
        $('.payment_result').html(resultTable);
        $('#payment_details').modal('show');
      }
    });
  }
  // search type option change function
  function searchTypef(){
    searchf();
  }

  // employee change function
  function employeef(emp_id) {
    if (emp_id.length) {     
      $('.check_emp').val(emp_id).prop('checked',true);      
    }else{
      $('.check_emp').val('').prop('checked',false);
    }
    searchf();
  }  

  function driverCheckf() {
    searchf();
  }

  function driverf(driver_id) {
    if (driver_id.length) {     
      $('.check_driver').val(driver_id).prop('checked',true);      
    }else{
      $('.check_driver').val('').prop('checked',false);
    }
    searchf();
  }

  function employeeCheckf() {
    searchf();
  }

    // search function
  function searchf() {  
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.car-schedule-report-search') }}",
      data:data,
      success:function(result){
        $('.default').html(result);
      }
    });    
  }


  // date change function
  $( document ).ready(function() {
    $('.date').change(function(){
      var datee = $('.from_date').val();
      $('.check_date').val(datee).prop('checked',true);
      searchf();
    });    
  });

  // stoppage detail function
  function stoppagef(schedule_id) {    
    $.ajax({
      type: "get",
      url: "{{ url('apps-report/car-schedule-stoppage') }}/"+schedule_id,
      success: function(result){
        var data = jQuery.parseJSON(result);
        $('.schedule_id').text(data.schedule_id);
        $('.entry_by').text(data.entry_by.first_name+' '+data.entry_by.last_name);
        $('.car').text(data.car.car_name);
        $('.driver').text(data.driver.first_name+' '+data.driver.last_name);
        $('.employee').text(data.employee.first_name+' '+data.employee.last_name);
        $('.time').text(data.schedule_date+' '+data.schedule_time);
        $('.start').text(data.pickup_street);
        $('.drop').text(data.drop_street);
        var list = '';
        var stoppage = data.stoppage_list;
        var i = 1;
        if (stoppage.length) {
          for (let index = 0; index < stoppage.length; index++) {
            list += '<tr>'
              +'<td class="align-middle text-center" >'+i+'</td>'
              +'<td  class="align-middle" >'+stoppage[index]['start_time']+'</td>'
              +'<td  class="align-middle" >'+stoppage[index]['start_address']+'</td>'
              +'<td  class="align-middle" >'+stoppage[index]['end_time']+'</td>'
              +'<td  class="align-middle" >'+stoppage[index]['end_address']+'</td>'
            +'</tr>';   
            i++;         
          }
          $('.list').html(list);
        } else {
          list += '<tr>'
              +'<td class="align-middle text-center text-center" colspan="5" >Stoppage Not Found!</td>'
            +'</tr>'; 
          $('.list').html(list);
        }
        $('#StoppageModal').modal('show');
      }
    })
  }

</script>

@endpush