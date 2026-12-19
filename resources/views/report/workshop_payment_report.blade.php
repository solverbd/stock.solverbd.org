@extends('layouts.master')

@section('title', 'Report | Workshop Payment Report')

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
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Workshop Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Workshop Payment report</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" id="searchForm" class="row table-bg mt-2 p-2 new_stock_section">
    @csrf
    <div class="col-md-2">
      <div class="form-group">
        <input type="checkbox" name="date" value="01-{{ date('m-Y') }}" class="dateBox" onclick="dateCheckf()"  checked="true" >
        <label for="" class="font-weight-bold"  >From:</label>
        <input type="text" class="date form-control from_date" name="from_date" value="01-{{ date('m-Y') }}"  autocomplete="off" >
      </div>      
    </div>

    <div class="col-md-2">     
      <div class="form-group">
        <label for="" class="font-weight-bold" >To:</label>
        <input type="text" name="to_date" class="date form-control" value="{{ date('d-m-Y') }}" autocomplete="off" >
      </div>
    </div>


    <div class="col-md-3">
      <div class="form-group">
        <input type="checkbox" name="payment_type" class="typeBox" onclick="typeCheckf()" >
        <label for="" class="font-weight-bold">Select Payment Type:</label>
        <select name="type" class="form-control type" onchange="typef(value)" >
          <option value="cash">Cash Payment</option>
          <option value="bank">Bank Payment</option>
          <option value="bkash">Bkash Payment</option>
        </select>
      </div>
    </div>       


    <div class="col-md-4">
      <div class="form-group">
        <input type="checkbox" name="supplier_id" class="supplierBox" onclick="supplierCheckf()" >
        <label for="" class="font-weight-bold" >Select Supplier:</label>
        <select name="supplier" class="form-control supplier" onchange="supplierf(value)" >
          <option value="">Select supplier</option>
          @foreach($supplier as $key=>$data)
            <option value="{{ $data->supplier_id }}">{{ $data->company_name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-1 mt-4">
      <div class="form-group">
        <button type="button" onclick="searchf()" class="btn btn-sm btn-primary" >Search</button>
      </div>
    </div>
  </form>

  <div class="table-bg mt-2 p-2 row default ">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="receiptTable">
        <thead class="bg-primary text-center" >                  
            <th class="align-middle">SL#</th>
            <th class="align-middle">Payment NO</th>
            <th class="align-middle">Payment Date</th>
            <th class="align-middle">Workshop</th>
            <th class="align-middle">Purpose</th>
            <th class="align-middle">Amount</th>
            <th class="align-middle">Status</th>
            <th class="align-middle">Action</th>  
        </thead>
        <tbody class="all_data">
          @foreach($payment as $key=>$data)            
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ $data->payment_id }}</td>
              <td>{{ date('F d, Y', strtotime($data->payment_date)) }}</td>
              <td>
                {{ ucwords(strtolower($data->supplier->company_name)) }}
                <input type="hidden" value="{{ $data->supplier_id }}" class="supplier{{ $data->payment_id }}" >
              </td>
              <td class="" >{{ $data->purpose }}</td>
              <td class="test-right" >{{ number_format($data->amount,2) }}</td>
              <td>
                @if($data->checked_by == '')
                  <span class="bg-secondary p-1" >Pending</span>
                @else
                  <span class="bg-primary p-1" >Authorized</span>
                @endif
              </td>
              <td>
                <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf('{{ $data->payment_id }}')" ></i>                        
                <i class="fa fa-eye btn btn-sm btn-primary" onclick="detailsf('{{ $data->payment_id }}')" ></i>                      
              </td>
            </tr>          
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>


  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 pay_result"></div>
  </div>

  <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="PaymenterTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="PaymentCenterTitle">Payment Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body result"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>            
        </div>
      </div>
    </div>    
  </div>

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('#receiptTable').DataTable({
      paging: false,
    });
    $('.date').datepicker({ 
       format: 'dd-mm-yyyy'
     });

    var token = $('#token').val();

    function receipt_printf(payment_id) {
      $.ajax({
        type:"post",
        url:"{{ route('report.workshop-payment-check') }}",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            window.open("workshop-payment-receipt-print/"+payment_id);
          }else{
            swal('Oops!!! Workshop payment not authorized till now.')
          }
        }
      });
          
    }

    function detailsf(payment_id) {
      $.ajax({
        type:"post",
        url:"{{ route('report.workshop-payment-details') }}",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#details').modal('show');
        }
      });
    }



        /// search function
    function searchf() {      
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"{{ route('report.workshop-payment-search') }}",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.show').removeClass('d-none');
          $('.pay_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
          
        }
      });
    }


    ///type function
    function typef(type) {
      if (type == '') {     
        $('.typeBox').val('');      
      }else{
        if ($('.typeBox').is(':checked')) {
          $('.typeBox').val(type);
        }else{
          $('.typeBox').val('');
        }
      }
    }



    ///type function
    function supplierf(supplier_id) {
      if (supplier_id == '') {     
        $('.supplierBox').val('');      
      }else{
        if ($('.supplierBox').is(':checked')) {
          $('.supplierBox').val(supplier_id);
        }else{
          $('.supplierBox').val('');
        }
      }
    }

    


    // type check function
    function typeCheckf() {
      var type = $('.type').val();
      if ($('.typeBox').is(':checked')) {
        $('.typeBox').val(type);
      }else{
        $('.typeBox').val('');
        $('.type').val('');
      }
    }



    // supplier check function
    function supplierCheckf() {
      var supplier = $('.supplier').val();
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier);
      }else{
        $('.supplierBox').val('');
        $('.supplier').val('');
      }
    }


    // supplier check function
    function dateCheckf() {
      var date = $('.from_date').val();
      if ($('.dateBox').is(':checked')) {
        $('.dateBox').val(date);
      }else{
        $('.dateBox').val('');
      }
    }


    

    



  </script>

@endpush