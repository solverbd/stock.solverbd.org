@extends('layouts.master')

@section('title', 'Report | Service Report')

@push('css')
	<!-- JQuery DataTable Css -->
    <link href="{{ asset('css/jquery.dataTables.min.css')}}" rel="stylesheet">
    <style>
      div.dataTables_wrapper div.dataTables_filter input {
          margin-left: 0.5em;
          display: inline-block;
          width: 500px;
      }
    </style>
@endpush

@section('search')
	
@endsection

@section('breadcrumb')
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Service Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Service report</li>
	  </ul>
	</div>
@endsection

@section('content')

  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
	<div class="table-bg px-3 pb-0 mb-0 mt-2 row ">
    <div class="col-md-4"> 
        <div class="form-group">
          <label for="" class="font-weight-bold" >Select Factory</label>
          <select name="" id="customer" class="form-control" >
            <option value="">Select Factory</option>
            @foreach($clients as $key=>$client)
              <option value="{{ $client['companyName'] }}">{{ $client['companyName'] }}</option>
            @endforeach
          </select>
        </div>
    </div>

    <div class="col-md-4 "> 
      <div class="form-group employee_sec d-none">
        <label for="" class="font-weight-bold" >Select Employee</label>
        <select name="" id="employee" class="form-control" >
          <option value="">Select Employee</option>
          @foreach($employees as $key=>$employee)
            <option value="{{ $employee['name'] }}">{{ $employee['name'] }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-4 ">  
      <div class="form-group date_sec d-none">
        <label for="" class="font-weight-bold" >Select Date</label>
        <input type="text" class="form-control date " id="date" name="" value="{{ date('d/m/Y') }}"   >

      </div>
    </div>

    <div class="col-md-4 ">  
      <div class="form-group all_schedule_sec d-none ">
        
        <input type="radio" class="font-weight-bold p-2 mt-1" id="all_schedule" style="height: 20px; width: 20px;" onclick="all_schedule()" >
        <label for="" class="font-weight-bold" >All Schedule</label>

      </div>
    </div>

  </div>

  <div class="table-bg px-3 pb-0 mb-0 mt-2 row all_data">
		<div class="col-md-12">
			<table class="table table-hover table-bordered serviceTable" >
        <thead>
          <tr class="text-center">                   
            <th class="align-middle text-uppercase" >SL#</th>
            <th class="align-middle text-uppercase" >Employee</th>
            <th class="align-middle text-uppercase" >Factory</th>
            <th class="align-middle text-uppercase" >
              Schedule
              <table class="table table-hover table-bordered" >
                <tr>
                  <th>Category</th>
                  <th>Title</th>
                  <th>Description</th>
                </tr>
              </table>
            </th>
            <th class="align-middle text-uppercase" >Date</th>                                    
          </tr>
        </thead>
        <tbody class="">


          @foreach($services as $key=>$data)
            
            <tr>
              
              <td class="text-center" >{{ $id }}</td>
              <td>{{ $data['employeeName'] }}</td>
              <td>{{ $data['companyName'] }}</td>
              <td>
                <table class="table table-hover table-bordered" >
                  @if(isset($data['list']))
                    @foreach($data['list'] as $key=>$value)
                      <tr>
                        <td>{{ $value['category'] }}</td>
                        <td>{{ $value['jobTitle'] }}</td>
                        <td>{{ $value['jobDes'] }}</td>
                      </tr>                
                    @endforeach
                  @endif
                </table>
              </td>
              <td>{{ $data['date'] }}</td>

            </tr>
            @php
              $id += 1;
            @endphp
          @endforeach
          
        </tbody>
      </table>
		</div>
	</div>

  <div class="table-bg px-3 pb-0 mb-0 mt-2 row d-none result">
    <div class="col-md-12">
      <table class="table table-hover table-bordered result_serviceTable" >
        <thead>
          <tr class="text-center">                   
            <th class="align-middle text-uppercase" >SL#</th>
            <th class="align-middle text-uppercase" >Employee</th>
            <th class="align-middle text-uppercase" >Factory</th>
            <th class="align-middle text-uppercase" >
              Schedule
              <table class="table table-hover table-bordered" >
                <tr>
                  <th>Category</th>
                  <th>Title</th>
                  <th>Description</th>
                </tr>
              </table>
            </th>
            <th class="align-middle text-uppercase" >Date</th>                                    
          </tr>
        </thead>
        <tbody class="result_show">
          
        </tbody>
      </table>
    </div>
  </div>



	

@endsection

@push('js')

	 <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js')}}"></script>
  <script>
    $('.serviceTable').DataTable();
    $('.result_serviceTable').DataTable();

    $('.date').datepicker({ 

      format: 'dd/mm/yyyy'

    });

    var token = $('#token').val();


    /// on change customer
   $(document).on('change','#customer', function() {
      var customer = $(this).val();
      if (customer == '') {
        $('.employee_sec').addClass('d-none');
        $('#employee').val('');
        $('.date_sec').addClass('d-none');
        $('#date').val({{ date('d/m/Y') }});
      }else{
        $('.employee_sec').removeClass('d-none');  
        $('.date_sec').addClass('d-none');
        $('#date').val('{{ date('d/m/Y') }}'); 
        $('#employee').val('');     
      }
   });


   $(document).on('change','#employee', function() {
      var employee = $(this).val();
      if (employee == '') {
        $('.date_sec').addClass('d-none');
        $('#date').val('{{ date('d/m/Y') }}');
        $('.all_schedule_sec').removeClass('d-none'); 
      }else{
        $('.date_sec').removeClass('d-none');        
        $('.all_schedule_sec').removeClass('d-none');
        var customer = $('#customer').val();
        var employee = $('#employee').val();
        var date = $('#date').val();
        $('.all_data').addClass('d-none');
        $('.result').removeClass('d-none');
        $('.result_show').html('');
        $.ajax({
            type:'post',
            url:"{{ route('report.service_report_search') }}",
            data:{
              'customer': customer, 'employee': employee, 'date': date, '_token': token,
            },
            success:function(result){
              $('.result_show').html(result);
            }
        });        
      }
   });


   $('#date').blur(function(){
      var customer = $('#customer').val();
      var employee = $('#employee').val();
      var date = $('#date').val();
      $('.all_data').addClass('d-none');
      $('.result').removeClass('d-none');
      $('.result_show').html('');
      $.ajax({
          type:'post',
          url:"{{ route('report.service_report_search') }}",
          data:{
            'customer': customer, 'employee': employee, 'date': date, '_token': token,
          },
          success:function(result){           
            $('.result_show').html(result);
          }
      });
   });


   function all_schedule() {
      $('.all_data').removeClass('d-none');
      $('.result').addClass('d-none');
      $('.result_show').html('');
      $('.employee_sec').addClass('d-none');
      $('.date_sec').addClass('d-none');
      $('.all_schedule_sec').addClass('d-none');
      $('#customer').val('');
   }


    
  </script>

@endpush