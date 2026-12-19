@extends('layouts.master')

@section('title', 'Report | Investment Profit Report')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush
@section('breadcrumb')
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Report</li>
    </ul>
  </div>
@endsection
@section('content')
  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th class="align-center">SL#</th>
          <th class="align-center">Employee</th>
          <th class="align-center">Total Investment</th>
          <th class="align-center">Investment Widthraw</th>
          <th class="align-center">Current Investment</th>
          <th class="align-center">Total Profit</th>
          <th class="align-center">Profit Widthraw</th>
          <th class="align-center">Profit Due</th>
          <th class="align-center">Action</th>
        </thead>
        <tbody id="result">
          @foreach($investors as $key => $investor)
            <tr>        
                <td>{{ ++$key }}</td>              
                <td class="text-capitalize">{{ strtolower($investor->employee->first_name) }} {{ strtolower($investor->employee->last_name) }}</td>
                <td class="text-center" >{{ number_format($investor->total_investment,2) }}</td>
                <td class="text-center" >{{ number_format($investor->withdraw,2) }}</td>
                <td class="text-center" >{{ number_format($investor->current_investment,2) }}</td>
                <td class="text-center" >{{ number_format($investor->totalProfit,2) }}</td>
                <td class="text-center" >{{ number_format($investor->totalPaid,2) }}</td>
                <td class="text-center" >{{ number_format($investor->totalDue,2) }}</td>
                <td>
                    <a href="{{ route('investment.profit-detail',$investor->emp_id) }}" class="btn btn-primary" target="_blank"><i class="fa fa-eye" ></i>Details</a>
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