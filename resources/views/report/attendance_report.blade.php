@extends('layouts.master')
@section('title', 'Report | Attendance Report')
@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
  <style>
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }
</style>
@endpush
@section('breadcrumb')
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> Attendance Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Attendance report</li>
    </ul>
  </div>
@endsection
@section('content')  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" method="post" id="searchForm" class="table-bg mt-2 py-2 row" >
    @csrf
    <div class="col-xl-4 col-md-4 col-sm-12 col-12 px-1">
      <label for="date" class="mb-0 font-weight-bold">Date:</label>
      <div class="input-group">
        <input type="text" name="from_date" value="{{ date('d-m-Y') }}" id="date" class="form-control date" >
        <input type="text" name="to_date" value="{{ date('d-m-Y') }}" class="form-control date" >
      </div>
    </div>
    <div class="col-xl-6 col-md-5 col-sm-12 col-12 px-1">
      <div class="form-group">
        <label for="employee_id" class="mb-0 font-weight-bold ">Employee:</label>
        <select name="emp_id" id="employee_id" class="text-capitalize form-control">
          <option value="">Select Employee</option>
          @foreach ($employees as $employee)
            <option value="{{ $employee->emp_id }}" class="text-capitalize" >{{ strtolower($employee->first_name) }} {{ strtolower($employee->last_name) }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-xl-2 col-md-2 col-12 col-sm-12 text-center px-1">
      <button type="button" class="btn btn-sm btn-primary mt-xl-4 mt-md-4" title="Click for search" onclick="attendanceSearch()"><i class="fa fa-search" ></i></button>
      <button type="button" class="btn btn-sm btn-primary mt-xl-4 mt-md-4 exportToExcel" >Export to Excel</button>
    </div>
  </form> 
  <div class="table-bg mt-2 py-2 row default">    
    <div class="col-md-12 attendance">      
      <table class="table table-hover table-striped">
        <thead class="bg-primary text-center" >
          <th class="align-middle" >SL</th>
          <th class="align-middle" >Name</th>
          <th class="align-middle" >Date</th>
          <th class="align-middle" >Checkin Time</th>
          <th class="align-middle" >Checkin Location</th>
          <th class="align-middle" >Checkout Time</th>
          <th class="align-middle" >Checkout Location</th>
        </thead>
        <tbody id="attendanceShow">
          @foreach ($attendances as $key => $attendance)
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ ucwords(strtolower($attendance->employee_name)) }}</td>
              <td>{{ date('d-m-Y',strtotime($attendance->date)) }}</td>
              <td>{{ date('H:i:s d-m-Y',strtotime($attendance->checkin_time)) }}</td>
              <td>{{ $attendance->checkin_address }}</td>
              <td>{{ isset($attendance->checkout_time)? date('H:i:s d-m-Y',strtotime($attendance->checkout_time)):'---' }}</td>              
              <td>{{ $attendance->checkout_address? $attendance->checkout_address: '---' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>  
@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('#billTable').DataTable({
      paging: false,
    });

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy',
      endDate: new Date(),
    });

    // export to excel function
    $(".exportToExcel").click(function(event){
      // let file = new Blob([$('.attendance').html()], {type:"application/vnd.ms-excel; charset=utf-8"});
      // let url = URL.createObjectURL(file);
      let a = $("<a />", {
        href: 'data:text/csv;charset=utf-8,%EF%BB%BF'+encodeURIComponent($('.attendance').html()),
        download: "attendance-report.xls"}).appendTo("body").get(0).click();
        event.preventDefault();
    });

    // attendance report search function
    // search by employee and from,to date
    function attendanceSearch(){
      formData = $('#searchForm').serialize();
      $.ajax({
        type: "post",
        url: "{{ route('report.attendance-search') }}",
        data: formData,
        success: function(response){
          let data = JSON.parse(response);
          let total = data.length;
          let result = '';
          let sl = 1;
          if(total>0){
            for (let index = 0; index < total; index++) {
              let date = new Date(data[index]['date']);
              let checkin_time = new Date(data[index]['checkin_time']);
              let checkout_time = new Date(data[index]['checkout_time']);
              result += '<tr>'
                +'<td>'+ sl++ +'</td>'
                +'<td>'+ data[index]['employee_name'] +'</td>'
                +'<td>'+ date.getDate() +'-'+(date.getMonth()+1)+'-'+date.getFullYear() +'</td>'
                +'<td>'+ checkin_time.getHours()+':'+checkin_time.getMinutes()+':'+checkin_time.getSeconds()+' '+checkin_time.getDate()+'-'+(checkin_time.getMonth()+1)+'-'+checkin_time.getFullYear() +'</td>'
                +'<td>'+ data[index]['checkin_address'] +'</td>'
                +'<td>';
                  if (data[index]['checkout_time'] == null) {
                    result += '---';
                  }else{
                    result += checkout_time.getHours()+':'+checkout_time.getMinutes()+':'+checkout_time.getSeconds()+' '+checkout_time.getDate()+'-'+(checkout_time.getMonth()+1)+'-'+checkout_time.getFullYear(); 
                  }                  
                result += '</td>'              
                +'<td>';
                  if(data[index]['checkout_address'] == null){
                    result += '---';
                  }else{
                    result += data[index]['checkout_address'];
                  }
                  result += '</td>'
              +'</tr>';        
            }
          }else{
            result += '<tr><td class="text-center" colspan="7" >Attendance not found!</td></tr>';
          }
          $('#attendanceShow').html(result);
        },
        error: function(http,status,error){
          
        }
      })
    }

  </script>
@endpush