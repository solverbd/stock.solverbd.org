@extends('layouts.master')

@section('title', 'Report | Investment Report')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Investment Report</li>
    </ul>
  </div>
@endsection

@section('content')
  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th>SL#</th>
          <th>Employee</th>
          <th>Total Investment</th>
          <th>Total Widthraw</th>
          <th>Current Investment</th>
          <th>Total Loan</th>
          <th>Current Loan</th>
          <th>Action</th>
        </thead>
        <tbody id="result">
          @foreach($investments as $key => $investment)
            <tr>        
                <td>{{ ++$key }}</td>              
                <td class="text-capitalize">{{ strtolower($investment->employee->first_name) }} {{ strtolower($investment->employee->last_name) }}</td>
                <td class="text-center" >{{ number_format($investment->total_investment,2) }}</td>
                <td class="text-center" >{{ number_format($investment->withdraw,2) }}</td>
                <td class="text-center" >{{ number_format($investment->current_investment,2) }}</td>
                <td class="text-center" >{{ number_format($investment->total_loan,2) }}</td>
                <td class="text-center" >{{ number_format($investment->current_loan,2) }}</td>
                <td>
                    <a href="{{ route('investment.show',$investment->emp_id) }}" class="btn btn-primary" target="_blank"><i class="fa fa-eye" ></i>Details</a>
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
    $('#investmentTable').DataTable({
      paging: false,
    });
  </script>
@endpush