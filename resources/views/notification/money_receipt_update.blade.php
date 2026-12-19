@extends('layouts.master')

@section('title','Money Receipt Check')

@section('css')
<link rel="stylesheet" href="{{ asset('/css/bootstrap-datepicker.css') }}">
<style type="text/css">
  #search_result{
    padding-top: 0;
    margin-top: 0;
    position: absolute;
    z-index: 99;
    top: 175px;
    width: auto;

  }

</style>

@endsection

@section('breadcrumb')
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i> Money Receipt check</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Money Receipt check</a></li>
      </ul>
  </div>
@endsection

@section('content')

    <div class="row content-background mt-2 p-2 ">
      <form  action="{{ route('notification.receipt_update',$master->receipt_no) }}" method="post" id="receipt_submit" class="col-md-12">
        @csrf
        <div class="row">
          <h5 style="margin: 0 auto;">Money Receipt</h5>
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-6">
                <span class="font-weight-bold float-left">Date: {{ $master->receipt_date }}</span>
              </div>
              <div class="col-md-6">
                <span class="font-weight-bold float-right">No:{{ $master->receipt_no }}</span>
              </div>
            </div>
            
            
          </div>

          <div class="col-md-12 d-block">
            <div class="row">
              <div class="col-md-3 pr-0">
                Received with thanks from:
              </div>
              <div class="col-md-9 pl-0" style="border-bottom: 1px dotted black;">
                {{ $master->factory->company_name }}
              </div>
            </div>
          </div>
          <div class="col-md-12 mt-3">
            <div class="row">
              <div class="col-md-3">
                <span>a sum of Taka:</span>
                <span class="font-weight-bold">{{ number_format($master->amount) }}</span>
              </div>
              <div class="col-md-9">
                <span>(in words):</span>
                <span class="text-capitalize font-weight-bold">Taka {{ $convert }} Only</span>
              </div>
            </div>
          </div>
          <div class="col-md-12 mt-3">
            <div class="row">
              <div class="col-md-4">
                <label for="">By Check No:</label>
                <input type="text" value="" name="check_no" class="" required="true" autocomplete="off">

              </div>
              <div class="col-md-4">
                <label for="">Bank:</label>
                <input type="text" value="" name="bank" class="" required="true" autocomplete="off">
              </div>
              <div class="col-md-4">
                <label for="">Date:</label>
                <input type="text"  value="{{ date('d/m/Y') }}" name="check_date" class="date" required="true">
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <span for="" class="font-weight-bold">On Account of: {{ $master->purpose }}</span>
          </div>
        </div>
        <br>
        <button class="btn btn-sm btn-primary float-right" type="submit">Submit</button>
      </form> 
      
    </div>

@endsection

@push('js')
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('.date').datepicker({  

       format: 'dd/mm/yyyy'

    }); 
  </script>
@endpush