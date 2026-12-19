@extends('layouts.master')

@section('title', 'Report | Service Report')

@push('css')
  <!-- JQuery DataTable Css -->
   
    <link href="{{ asset('css/jquery.dataTables.min.css')}}" rel="stylesheet">
    
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Service Schedule Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Service report</li>
      <li class="breadcrumb-item"><a href="{{ route('apps-report.refresh-schedule') }}" class="btn-sm btn-primary" >&nbsp;&nbsp;&nbsp;Refresh from Apps</a></li>
    </ul>
  </div>
@endsection
@section('filtering')

@endsection

@section('content') 

  <input type="hidden" value="{{ csrf_token() }}" id="token">

  <form action="" id="searchForm" method="post">
    @csrf
    <div class="row bg-white p-2">
      <div class="from-group mt-1 col-md-2">
        <label for="" class="font-weight-bold mb-0">From:</label>
        <input type="text" class="from_date form-control px-0" name="from_date" value="{{ date('d-m-Y') }}" >
      </div>
      <div class="from-group mt-1 col-md-2">
        <label for="" class="font-weight-bold mb-0">To:</label>
        <input type="text" class="to_date form-control px-0" name="to_date" value="{{ date('d-m-Y') }}" >
      </div>
      <div class="from-group mt-1 col-md-4">
        <input type="checkbox" name="factory_id" class="check_factory form-check-input ml-1" style="width: 16px; height: 16px;" id="check_factory"  >
        <label for="check_factory" class="font-weight-bold mb-0 form-check-label ml-4">Select Factory:</label>
        <select name="factory" onchange="factoryf(value)" class="form-control text-capitalize factory_id" >
          <option value="">Select Factory</option>
          @foreach($factory as $key=>$data)
            <option value="{{ $data->customer_id }}">{{ $data->company_name }}; &nbsp;{{ $data->location}}</option>
          @endforeach
        </select>
      </div>
      <div class="from-group mt-1 col-md-4">
        <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" style="width: 16px; height: 16px;" id="check_emp"  >
        <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Select Employee:</label>
        <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
          <option value="">Select Employee</option>
          @foreach($employee as $key=>$data)
            <option value="{{ $data->apps_emp_id }}">{{ $data->first_name }} {{ $data->middle_name}} {{ $data->last_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="from-group mt-1 col-md-3">
        <input type="checkbox" name="category_id" class="check_category form-check-input ml-1" style="width: 16px; height: 16px;" id="check_category"  >
        <label for="check_category" class="font-weight-bold mb-0 form-check-label ml-4">Select Category:</label>
        <select name="category" onchange="categoryf(value)" class="form-control text-capitalize category_id" >
          <option value="">Select Category</option>
          @foreach($category as $key=>$data)
            <option value="{{ $data->category_id }}">{{ $data->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="from-group mt-1 col-md-3">
        <input type="checkbox" name="job_id" class="check_job form-check-input ml-1" style="width: 16px; height: 16px;" id="check_job"  >
        <label for="check_job" class="font-weight-bold mb-0 form-check-label ml-4">Schedule Type:</label>
        <select name="job" onchange="jobf(value)" class="form-control text-capitalize job_id" >
          <option value="">Select Type</option>
          @foreach($job_type as $key=>$data)
            <option value="{{ $data->job_id }}">{{ $data->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="from-group mt-1 col-md-3">
        <label for="" class="d-block" >&nbsp;</label>
        <button type="button" onclick="searchf()" class="btn btn-sm btn-primary p-1 m-0" >Search</button>
      </div>

    </div>
  </form>

  <div class="row bg-white mt-2 p-3">

    {{-- {{ print_r($schedule) }} --}}
    <table class="table table-responsive tabled  table-hover col-md-12 default" >
      <thead class="align-middle" >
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
      <tbody>

        @forelse($schedule as $key=>$gdata)
          @php
            $company_id = Auth::user()->company_id;
            $schedulef = App\Model\Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->groupBy('factory_id')->get();
          @endphp
          <tr style="border-bottom: 1px solid;">
            <td class="align-middle border border-dark text-center" >{{ ++$key }}</td>
            <td class="align-middle border border-dark text-center" >{{ date_format(date_create($gdata->date),"d-m-Y") }}</td>
              <td class="border border-dark">
                <table>
                @foreach ($schedulef as $keyf => $datef)
                  @php 
                    $date_schedule = App\Model\Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $datef->factory_id)->get();
                    $totald = count($date_schedule);
                  @endphp
                  @foreach ($date_schedule as $keyd => $datad)                    
                    <tr class="" >
                      @if($keyd == 0)
                      <td class="align-middle" style="min-width: 300px;" rowspan="{{ $totald }}" >{{ $datef->factory->company_name }}</td> 
                      @endif            
                      <td class="" style="min-width: 150px;">{{ $datad->first_name }} {{ $datad->middle_name }} {{ $datad->last_name }}</td>
                      <td class="" style="min-width: 125px;">{{ $datad->category_name }}</td>
                      <td class="" style="min-width: 125px;">{{ $datad->job_name }}</td>
                      <td>{{ $datad->description }}</td>
                    </tr>

                  @endforeach                
                @endforeach 
              </table>
            </td>

            <td class="border-dark border">
              <table>
              @foreach ($schedulef as $keyf => $datef)
                @php
                  $date_schedule = App\Model\Schedule_detail_view::where('company_id', $company_id)->where('date', $gdata->date)->where('factory_id', $datef->factory_id)->get();
                @endphp
                @foreach ($date_schedule as $keyd => $datad)
                  <tr>
                    <td>
                    <input type="hidden" class="chat_date{{ $datad->emp_id }}{{ $datad->date }}" value="{{ $datad->date  }}">
                    <input type="hidden" class="chat_emp{{ $datad->emp_id }}{{ $datad->date }}" value="{{ $datad->first_name  }} {{ $datad->middle_name }} {{ $datad->last_name  }}">
                    <input type="hidden" class="chat_factory{{ $datad->emp_id }}{{ $datad->date }}" value="{{ $datad->factory->company_name }}">
                    <input type="hidden" class="emp_id{{ $datad->emp_id }}{{ $datad->date }}" value="{{ $datad->emp_id }}">
                    <span class="btn btn-sm btn-primary p-0 mb-1" onclick="chatf(id)" id="{{ $datad->emp_id }}{{ $datad->date }}" >sms</span><br>
                    </td>
                  </tr>
                @endforeach
              @endforeach
              </table>
            </td>
          </tr>
        
        @empty
          <tr>
            <td colspan="6" class="font-weight-bold text-center" >Data not found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>


  <div class="row bg-white mt-2 p-3">

    {{-- {{ print_r($schedule) }} --}}
    <table class="table table-responsive tabled  table-hover col-md-12 result_show" >
      
      
    </table> 
  </div>


  <div class="modal fade" id="chat_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Chat Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0"
          >
          <div class="row">
            <div class="col-md-12">
               <h5 class="" >
                <span>Factory: </span><span class="show_factory d-inline  " ></span><br>
                <span>Employee: </span><span class="show_employee d-inline  " ></span> <br>
                <span>Date: </span><span class="show_date d-inline  " ></span> 
              </h5>
            </div>
            <div class="col-md-12">
              <table class="table table-hover table-striped" >
                <thead class="text-center" >
                  <th>SL#</th>
                  <th>Time</th>
                  <th>Details</th>
                  <th>Picture</th>
                  <th>Location</th>
                </thead>
                <tbody class="chat_result" >
                  
                </tbody>
              </table>
            </div> 
          </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>


   <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Image
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0 m-auto text-center"
          >
          <img class="big_img" src="" alt="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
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
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  /// chat details function
  function chatf(id) {
    var date = $('.chat_date'+id).val();
    var employee = $('.chat_emp'+id).val();
    var factory = $('.chat_factory'+id).val();
    var emp_id = $('.emp_id'+id).val();
    console.log(date);
    console.log(employee);
    console.log(factory);
    console.log(emp_id);
    console.log(id);
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.chat-details') }}",
      data:{
        'emp_id':emp_id, 'date':date, '_token':token,
      },
      success:function(result){
        
        $('.show_factory').text(factory);
        $('.show_employee').text(employee);
        $('.show_date').text(date);
        $('.chat_result').html(result);
        $('#chat_details').modal('show');
        
      }
    });
  }


  function bigimgf(img) {
    $('.big_img').attr("src",img);
    $('#imgModal').modal('show');
    console.log(img);
  }


  ///schedule search function
  function searchf() {
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.search-schedule') }}",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
      }
    });
    
  }


  function factoryf(factory_id) {
    if (factory_id == '') {     
      $('.check_factory').val('');      
    }else{
      if ($('.check_factory').is(':checked')) {
        $('.check_factory').val(factory_id);
      }else{
        $('.check_factory').val('');
      }
    }
  }  

  function employeef(emp_id) {
    if (emp_id == '') {     
      $('.check_emp').val('');      
    }else{
      if ($('.check_emp').is(':checked')) {
        $('.check_emp').val(emp_id);
      }else{
        $('.check_emp').val('');
      }
    }
  }  

  function categoryf(category_id) {
    if (category_id == '') {     
      $('.check_category').val('');      
    }else{
      if ($('.check_category').is(':checked')) {
        $('.check_category').val(category_id);
      }else{
        $('.check_category').val('');
      }
    }
  }

  function jobf(job_id) {
    if (job_id == '') {     
      $('.check_job').val('');      
    }else{
      if ($('.check_job').is(':checked')) {
        $('.check_job').val(job_id);
      }else{
        $('.check_job').val('');
      }
    }
  }


  $(".check_factory").change(function(){
    if ($('.check_factory').is(':checked')) {
      var factory_id = $('.factory_id').val();
      $('.check_factory').val(factory_id);
    }else{
      $('.check_factory').val('');
      $('.factory_id').val('');
    }
  });  


  $(".check_emp").change(function(){
    if ($('.check_emp').is(':checked')) {
      var emp_id = $('.emp_id').val();
      $('.check_emp').val(emp_id);
    }else{
      $('.check_emp').val('');
      $('.emp_id').val('');
    }
  });  



  $(".check_category").change(function(){
    if ($('.check_category').is(':checked')) {
      var category_id = $('.category_id').val();
      $('.check_category').val(category_id);
    }else{
      $('.check_category').val('');
      $('.category_id').val('');
    }
  });


  $(".check_job").change(function(){
    if ($('.check_job').is(':checked')) {
      var job_id = $('.job_id').val();
      $('.check_job').val(job_id);
    }else{
      $('.check_job').val('');
      $('.job_id').val('');
    }
  });


</script>

@endpush