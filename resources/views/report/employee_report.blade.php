@extends('layouts.master')

@section('title', 'Report | Employee Report')

@push('css')
	<!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
	
@endsection

@section('breadcrumb')
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Employee Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Employee report</li>
      <li class="breadcrumb-item active">
        <a href="{{ route('employee.employee_print') }}" target="_blank" class="btn btn-sm btn-primary" >Print</a>
      </li>
	  </ul>
	</div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
	<div class="table-bg mt-2 p-2 row new_stock_section">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered" id="empTable">
        <thead class="text-center bg-primary">
          <tr>                   
            <th>ID#</th>
            <th>Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Join Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">

          @foreach($employee as $key=>$data)
            
            <tr>                      
              <td>{{ $data->emp_id }}</td>
              <td>{{ $data->first_name }} {{ $data->middle_name }} {{ $data->last_name }}</td>
              <td>{{ $data->departments->dept_name }}</td>
              <td>{{ $data->designations->designation }}</td>
              @php
                $date = new DateTime($data->join_date);
              @endphp
              <td>{{ DATE_FORMAT($date, 'F d, Y') }}</td>  
              <td>
                <a href="{{ route('report.appointment_details',$data->emp_id) }}" class="btn-sm btn btn-primary " target="_blank" >Appointment</a>
              </td>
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
  <script>
    $('#empTable').DataTable({
      paging: false,
    });
  </script>

@endpush