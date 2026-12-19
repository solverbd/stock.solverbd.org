@extends('layouts.master')

@section('title', 'Report | Investment Profit Detail')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush
@section('breadcrumb')
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Detail </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Detail</li>
    </ul>
  </div>
@endsection
@section('content')
  <div class="row table-bg mt-4 py-2 font-weight-bold">
    <div class="col-md-12 h3 text-capitalize">
        Investor:    
        {{ strtolower($investment->employee->first_name) }} {{ strtolower($investment->employee->last_name) }}
    </div class="col-md-12">
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Investment: <br> 
            {{ number_format($investment->total_investment,2) }}
        </div>        
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Withdraw: <br> 
            {{ number_format($investment->withdraw,2) }}
        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Current Investment: <br> 
            {{ number_format($investment->current_investment,2) }}
        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Profit: <br> 
            {{ number_format($investment->totalProfit,2) }}
        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Profit Paid: <br> 
            {{ number_format($investment->totalPaid,2) }}
        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Profit Due: <br> 
            {{ number_format($investment->totalDue,2) }}
        </div>  
    </div>
  </div>
  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th class="align-center">SL#</th>
          <th class="align-center">Bill No</th>
          <th class="align-center">Investment</th>
          <th class="align-center">Profit</th>
          <th class="align-center">Paid</th>
          <th class="align-center">Due</th>
          <th class="align-center">Status</th>
        </thead>
        <tbody id="result">
          @foreach($profits as $key => $profit)
            <tr>        
                <td>{{ ++$key }}</td>              
                <td class="text-center" >{{ $profit->bill_no }}</td>
                <td class="text-center" >{{ number_format($profit->investment_amount,2) }}</td>
                <td class="text-center" >{{ number_format($profit->profit,2) }}</td>
                <td class="text-center" >{{ number_format($profit->paid,2) }}</td>
                <td class="text-center" >{{ number_format($profit->due,2) }}</td>
                <td class="text-center" >
                    @if(0 == $profit->due)
                        <span class="bg-primary text-white p-1 rounded">Paid</span>
                    @else
                        <span class="bg-danger text-white p-1 rounded">Due</span>
                    @endif
                </td>                                     
            </tr>          
          @endforeach
        </tbody>
      </table>
      <div class="text-right">
        {{ $profits->links() }}
      </div>
    </div>
  </div>
@endsection
@push('js')
  <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#investmentTable').DataTable({
      paging: false,
      searching: false
    });
  </script>
@endpush