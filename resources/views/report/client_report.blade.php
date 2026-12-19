@extends('layouts.master')

@section('title', 'Report | Client Report')

@push('css')
	<!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
	
@endsection

@section('breadcrumb')
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Client Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Client report</li>
      <li class="breadcrumb-item active">
        <a href="{{ route('report.client_report_details') }}" target="_blank" class="btn btn-sm btn-primary" >Print</a>
      </li>
	  </ul>
	</div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
	<div class="table-bg mt-2 p-2 row new_stock_section">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered" id="clientTable">
        <thead class="text-center bg-primary">                  
          <th>SL#</th>
          <th>Factory_id</th>
          <th>Company</th>
          <th>Address</th>
          <th>Location</th>
          <th>Grade</th>          
        </thead>
        <tbody class="all_data">

          @forelse($client as $key=>$data)
            
            <tr>                      
              <td>{{ $key+1 }}</td>
              <td>{{ $data->customer_id }}</td>
              <td>{{ $data->company_name }}</td>
              <td>{{ $data->address }}</td>
              <td>{{ $data->location }}</td>  
              <td>{{ $data->customer_grade }}</td>
            </tr>
          @empty
            <tr>
              <td class="font-weight-bold text-center" colspan="11"> Client Empty!!! </td>
            </tr>
          @endforelse
          
        </tbody>
      </table>
		</div>
	</div>


	

@endsection

@push('js')
	 <!-- Jquery DataTable Plugin Js -->

  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false,
    });
  </script>

@endpush