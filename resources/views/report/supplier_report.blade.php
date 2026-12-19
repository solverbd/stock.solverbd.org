@extends('layouts.master')

@section('title', 'Report | Supplier Report')

@push('css')
  <!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Supplier Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">supplier report</li>
      <li class="breadcrumb-item active">
        <a href="{{ route('report.supplier_report_details') }}" target="_blank" class="btn btn-sm btn-primary" >Print</a>
      </li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <div class="table-bg mt-2 p-2 row new_stock_section">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="supplierTable">
        <thead class="text-center bg-primary">               
          <th>SL#</th>
          <th>ID</th>
          <th>Type</th>
          <th>Category</th>
          <th>Supplier</th>
          <th>Address</th>
        </thead>
        <tbody class="all_data">
          @forelse($supplier as $key=>$data)            
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->supplier_id }}</td>
              <td>{{ ucwords(strtolower($data->category->supplier_type->type_name)) }}</td>
              <td>{{ ucwords(strtolower($data->category->category_name)) }}</td>
              <td>{{ ucwords(strtolower($data->company_name)) }}</td> 
              <td>{{ ucwords(strtolower($data->address)) }}</td>
            </tr>
          @empty
            <tr>
              <td class="font-weight-bold text-center" colspan="7"> supplier Empty!!! </td>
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
    $('#supplierTable').DataTable({
      paging: false,
    });
  </script>

@endpush