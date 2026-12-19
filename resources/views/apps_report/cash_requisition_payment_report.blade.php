@extends('layouts.master')

@section('title', 'Apps Report | Cash Requisition Payment Report')

@push('css')   
  <link href="{{ asset('css/jquery.dataTables.min.css')}}" rel="stylesheet">    
@endpush

@section('search')
  <style>
    .all_select_section{
      display: inline-block;
      float: right;
      margin-top: 0px;
      position: absolute;
      right: 30px;
      z-index: 999;
    }
    .scrollmx{
      max-height: 500px;
      overflow-y: scroll;
    }
  </style>
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Cash Requisition Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Cash Requisition Payment Report</li>
    </ul>
  </div>
@endsection
@section('content') 
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" class="row table-bg p-2 mt-2" id="searchForm" method="post">
    @csrf
    <div class="from-group mt-1 col-md-2">
      <input type="checkbox" name="date" value="{{ date('d-m-Y') }}" class="check_date form-check-input ml-1" style="width: 16px; height: 16px;" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold mb-0 form-check-label ml-4">From:</label>
      <input type="text" class="from_date form-control px-0 text-center" name="from_date" value="{{ date('d-m-Y') }}" >
    </div>
    <div class="from-group mt-1 col-md-2">
      <label for="" class="font-weight-bold mb-0">To:</label>
      <input type="text" class="to_date form-control px-0 text-center" name="to_date" value="{{ date('d-m-Y') }}" >
    </div>      
    <div class="from-group mt-1 col-md-4">
      <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" onchange="employeeCheckf(event)" style="width: 16px; height: 16px;" id="check_emp" value=""  >
      <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
      <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
        <option value="">Select Employee</option>
        @foreach($employee as $key=>$data)
          <option value="{{ $data->emp_id }}">{{ $data->first_name }} {{ $data->middle_name}} {{ $data->last_name }}</option>
        @endforeach
      </select>
    </div>
    <div class="from-group mt-1 col-md-2">
      <input type="checkbox" name="payment_method" class="check_payment form-check-input ml-1" onclick="paymentCheckf(event)" style="width: 16px; height: 16px;" id="check_payment" value=""  >
      <label for="check_payment" class="font-weight-bold mb-0 form-check-label ml-4"> Payment Type: </label>
      <select name="payment_method" onchange="paymentf(value)" class="form-control text-capitalize payment_method_id" >
        <option value="">Select Payment Type</option>
            <option value="cash">Cash</option>
            <option value="bank">Bank</option>
            <option value="bkash">Bkash</option>
            <option value="nagad">Nagad</option>
            <option value="rocket">Rocket</option>
      </select>
    </div>
    <div class="from-group mt-1 col-md-2 search_btn">
      <label for="" class="d-block" >&nbsp;</label>
      <button type="button" onclick="searchf()" class="btn btn-sm btn-primary p-1 m-0" >Search</button>
    </div>
  </form>

  <div class="row table-bg mt-3 py-3 default">
    <div class="col-md-12">
      <table class="table table-striped table-hover " id="paymentTable" >
        <thead class="align-middle text-center bg-primary" >
          <th class="align-middle"  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Payment ID</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle px-1" >Payment Method</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>
          @foreach($requisition as $key=>$data)
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ $data->payment_id }}</td>
              <td>{{ date('d-m-Y', strtotime($data->payment_date)) }}</td>
              <td>{{ $data->employee->first_name }} {{ $data->employee->last_name }}</td>
              <td class="text-capitalize" >{{ $data->payment_type }}</td>
              <td class="text-capitalize px-0" >{{ $data->payment_method }}</td>
              <td>{{ number_format($data->total_payment,2) }}</td>
              <td>
                @if($data->edit_status == 'open')
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>                
                @else
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>
                @endif

                @if($data->approve_by == null)
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Pending</span>
                @else
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>
                @endif
              </td>
              <td class="text-center" >
                @if(Auth::user()->user_type == 'management' && $data->edit_status == 'open')
                  <i class="btn btn-sm btn-primary fa fa-lock" title="Click for Lock" onclick="lockf('{{ $data->payment_id }}')" ></i>
                @elseif(Auth::user()->user_type == 'management' && $data->edit_status == 'locked')
                  <i class="btn btn-sm btn-primary fa fa-unlock" title="Click for Unlock" onclick="unlockf('{{ $data->payment_id }}')" ></i>
                @endif
                <i class="btn btn-sm btn-primary fa fa-eye" title="Click for details" onclick="payment_detailsf('{{ $data->payment_id }}')" ></i>              
              </td>
            </tr>
          @endforeach   
        </tbody>
      </table>
    </div>
  </div>

  <div class=" row d-none search table-bg mt-2 p-3">
    <table class="table table-striped table-hover col-md-12" id="searpaymentTable" >
      <thead class="align-middle bg-primary" >
        <th class="align-middle "  style="width: 50px;" >SL#</th>
        <th class="align-middle" >Payment NO</th>
        <th class="align-middle" >Payment Date</th>
        <th class="align-middle" >Employee</th>
        <th class="align-middle" >Payment Type</th>
        <th class="align-middle" >Payment Method</th>
        <th class="align-middle" >Amount</th>
        <th class="align-middle" >Status</th>
        <th class="align-middle text-center" >Action</th>
      </thead>
      <tbody class="searchResult"></tbody>
    </table>
  </div>

  <div class="modal fade" id="payment_details" tabindex="-1" role="dialog" aria-labelledby="payment_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Cash Requisition Payment Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 scrollmx"
            >
            <div class="row payment_result">
              
            </div>            
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
    </div>
  </div>

  {{--  cash modal --}}
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Cash Requisition Details</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 cash_details_result"></div>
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
<script src="{{ asset('/js/bootstrap-datepicker.js')}}"></script>

<script type="text/javascript">

  $('#paymentTable').DataTable();
  

  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  var token = $('#token').val();

  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });


    // paid cash details function
  function payment_detailsf(payment_id) {    
    $.ajax({
      type:"post", //method
      url:"{{ route('apps-report.cash-requisition-payment-details') }}", //action
      data:{
        'payment_id':payment_id, '_token':token,
      },
      success:function(resultTable){
        $('.payment_result').html(resultTable);
        $('#payment_details').modal('show');
      }
    });
  }

  // employee check function
  function employeeCheckf(event) {
    if (event.target.checked) {
      var emp_id = $('.emp_id').val();
      $('.check_emp').val(emp_id);
    }else{
      $('.check_emp').val('');
    }
  }

    // employee change function
  function employeef(emp_id) {    
    if (emp_id.length) {
      $('.check_emp').prop('checked',true).val(emp_id);
    }else{
      $('.check_emp').prop('checked',false).val('');
    }    
  }  

    // payment check function
  function paymentCheckf(event) {
    if(event.target.checked){
      var payment_method = $('.payment_method_id').val();
      $('.check_payment').val(payment_method);
    }else{
      $('.check_payment').val('');
    }
  }

    // payment method change function
  function paymentf(payment_method) {    
    if (payment_method.length) {
      $('.check_payment').prop('checked',true).val(payment_method);
    }else{
      $('.check_payment').prop('checked',false).val('');
    }    
  }
    // search function
  function searchf() { 
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.cash-requisition-payment-search') }}",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.searchResult').html(result);
        $('.search').removeClass('d-none');
        $('#searpaymentTable').DataTable();
      }
    });    
  }

  function lockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to lock the payment!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $.ajax({
        type:"post",
        url:"{{ route('apps-report.cash-requisition-payment-lock') }}",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            swal("Lock successfully", {
              icon: "success",
            });
            location.reload();
          }
          }
        });
      }
    });
  }

  function unlockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to unlock the payment!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $.ajax({
        type:"post",
        url:"{{ route('apps-report.cash-requisition-payment-unlock') }}",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            swal("Unlock successfully", {
              icon: "success",
            });
            location.reload();
          }
          }
        });
      }
    }); 
  }

    // requisition details function
  function RequisitonDetailsf(req_id) {
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.cash-requisition-details') }}",
      data:{
        'req_id':req_id, '_token':token,
      },
      success:function(result){
        $('.cash_details_result').html(result);
        $('#detailsModal').modal('show');
      }
    });
  }

</script>

@endpush