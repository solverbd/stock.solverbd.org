@extends('layouts.master')

@section('title', 'Report | Bill Report')

@push('css')
  <!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
    <style>
      div.dataTables_wrapper div.dataTables_filter{
        display: none;
      }
  </style>
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> Night/Holiday Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Night/Holiday report</li>
    </ul>
  </div>
@endsection

@section('content')

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >        
          <th>No#</th>
          <th>Employee</th>
          <th>Factory</th>
          <th>Tada Date</th>
          <th>Night Bill</th>
          <th>Holiday Bill</th>      
        </thead>
        <tbody class="all_data">
          @foreach($tadas as $key=>$data)  
          	@foreach($data->tada_list as $keyl =>$list)
          		@if($list->purpose_type_id == 5 || $list->purpose_type_id == 6)     
		            <tr>                      
		              <td class="px-1">{{ ++$key }}</td>
		              <td class="px-1 text-capitalize">{{ strtolower($data->employee_name) }}</td>
		              <td class="px-1 text-capitalize">{{ strtolower($data->factory_name) }}</td>
		              <td class="px-1">{{ date("M d,Y", strtotime($data->tada_date)) }}</td>
		              <td class="px-1">
		              	@if($list->purpose_type_id == 6)
		              		{{ number_format($list->amount,2) }}
		              	@else
		              		0
		              	@endif
		              </td>
		              <td class="px-1">
		              	@if($list->purpose_type_id == 5)
		              		{{ number_format($list->amount,2) }}
		              	@else
		              		0
		              	@endif
		              </td>
		            </tr>
		        @endif
	        @endforeach
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>  


@endsection

