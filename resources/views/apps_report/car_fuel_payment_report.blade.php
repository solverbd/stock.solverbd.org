@extends('layouts.master')

@section('title', 'Apps Report | Car Fuel Payment Report')

@push('css')
  <!-- JQuery DataTable Css -->
   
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
    input .form-control{
      color:  black;
    }
  </style>
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Car Fuel Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Car Fuel Payment Report</li>
    </ul>
  </div>
@endsection


@section('content') 

  <input type="hidden" value="{{ csrf_token() }}" id="token">

  {{--<form action="{{ route('apps-report.car-fuel-payment-report-print') }}" target="_blank" class="row table-bg mt-2 py-2" id="searchForm" method="post">--}}
  <form action="" target="_blank" class="row table-bg mt-2 py-2" id="searchForm" method="post">
    @csrf
    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="date" value="{{ date('d-m-Y') }}" class="check_date form-check-input ml-1" style="width: 16px; height: 16px;" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold mb-0 form-check-label ml-4">From:</label>
      <input type="text" class="from_date date form-control text-center px-0" name="from_date" value="01-{{ date('m-Y') }}" >
    </div>
    <div class="from-group col-md-2 px-1">
      <label for="" class="font-weight-bold mb-0">To:</label>
      <input type="text" class="to_date date form-control text-center px-0" name="to_date" value="{{ date('d-m-Y') }}" >
    </div>    
    <div class="from-group col-md-5 px-1">
      <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" style="width: 16px; height: 16px;" id="check_emp" onchange="check_empf()"  >
      <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
      <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
        <option value="">Select Employee</option>
        @foreach($employees as $key=>$data)
          <option value="{{ $data->emp_id }}">{{ ucwords(strtolower($data->first_name)) }} {{ ucwords(strtolower($data->last_name)) }}</option>
        @endforeach
      </select>
    </div>
    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="payment_type" class="check_payment form-check-input ml-1" style="width: 16px; height: 16px;" id="check_payment" onchange="check_paymentf()"  >
      <label for="check_payment" class="font-weight-bold mb-0 form-check-label ml-4"> Payment Type: </label>
      <select name="payment" onchange="paymentf(value)" class="form-control text-capitalize payment_type_id" >
        <option value="">Select Payment Type</option>
        <option value="cash">Cash</option>
        <option value="bank">Bank</option>
        <option value="bkash">Bkash</option>
        <option value="nagad">Nagad</option>
        <option value="rocket">Rocket</option>
      </select>
    </div>
    <div class="from-group col-md-1 search_btn  text-center px-1">
      <button type="submit" target="_blank" class="btn btn-sm btn-primary align-middle mt-2" title="Click for print" ><i class="fa fa-print" ></i></button>
    </div>
  </form>

  <div class="row table-bg mt-2 py-3 default">
    <div class="col-md-12">
      <table class="table table-striped table-hover " id="paymentTable" >
        <thead class="align-middle bg-primary" >
          <th class="align-middle "  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Payment ID</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>
          @foreach($payments as $key=>$data)
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ $data->payment_id }}</td>
              <td>{{ date('d-m-Y', strtotime($data->payment_date)) }}</td>
              <td>{{ ucwords(strtolower($data->employee->first_name )) }} {{ ucwords(strtolower($data->employee->last_name)) }}</td>
              <td class="text-capitalize" >{{ $data->payment_type }}</td>
              <td>{{ number_format($data->total_amount,2) }}</td>
              <td>
                @if($data->edit_status == 'open')
                  <span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Unlock</span>                
                @else
                  <span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Locked</span>
                @endif

                @if($data->approve_by == null)
                  <span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Pending</span>
                @else
                  <span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Approved</span>
                @endif
              </td>
              <td class="text-center" >
                @if(Auth::user()->user_type == 'management' && $data->edit_status == 'open')
                  <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Lock" onclick="lockf('{{ $data->payment_id }}')" >
                    <i class="fa fa-lock" ></i>
                  </span>
                @endif

                @if(Auth::user()->user_type == 'management' && $data->edit_status == 'locked')
                  <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Unlock" onclick="unlockf('{{ $data->payment_id }}')" ><i class="fa fa-unlock" ></i></span>
                @endif

                <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for details" onclick="payment_detailsf('{{ $data->payment_id }}')" ><i class="fa fa-eye" ></i></span>              
              </td>
            </tr>
          @endforeach                    
        </tbody>
      </table>
    </div>
  </div>


  <div class="row d-none search_section table-bg mt-2 py-3" >
    <div class="col-md-12 search_result"></div>
  </div>

  <div class="modal fade" id="DetailModal" tabindex="-1" role="dialog" aria-labelledby="payment_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" >Car Fuel Payment Details</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 row payment_result" ></div>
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

  $('#paymentTable').DataTable({
    paging:false,
  });
  
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  var token = $('#token').val();
  // var FromEndDate = new Date();
   // FromEndDate.setDate(FromEndDate.getDate() + 3);
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy',
    endDate: new Date(),
  });


    // payment details function
  function payment_detailsf(payment_id) {    
    $.ajax({
      type:"post", 
      url:"{{ route('apps-report.car-fuel-payment-details') }}", 
      data:{
        'payment_id':payment_id, '_token':token,
      },
      success:function(result){
        $('.payment_result').html(result);
        $('#DetailModal').modal('show');
      }
    });
  }

  function lockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to lock this paymnet!",
      icon: "warning",
      buttons: ['No', 'Yes, Locked It'],
      dangerMode: true,
    })
    .then((lock) => {
      if (lock) {
        $.ajax({
          type:"post",
          url:"{{ route('apps-report.car-fuel-payment-lock') }}",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Successfully Locked", {
                icon: "success",
              });
              location.reload();
            }else{
              swal("Locked failed!!!",{
                icon: "warning",
              })
            }
          }
        });
      }
    });
  }

  function unlockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to unlock this paymnet!",
      icon: "warning",
      buttons: ['No', 'Yes, Unlock It'],
      dangerMode: true,
    })
    .then((unlock) => {
      if (unlock) {
        $.ajax({
          type:"post",
          url:"{{ route('apps-report.car-fuel-payment-unlock') }}",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Successfully unlocked", {
                icon: "success",
              });
              location.reload();
            }else{
              swal("Unlocked failed!!!",{
                icon: "warning",
              })
            }
          }
        });
      }
    }); 
  }


  function employeef(emp_id) {
    if (emp_id.length) {     
      $('.check_emp').val(emp_id).prop('checked',true);      
    }else{
      $('.check_emp').val('').prop('checked',false);
    }
    searchf();
  }

  function check_empf() {
    var emp_id = $('.emp_id').val();
    if ($('.check_emp').is(':checked')) {     
      $('.check_emp').val(emp_id);      
    }else{
      $('.check_emp').val('');
    }
    searchf();
  }  


  function paymentf(payment_type) {
    if (payment_type.length) {     
      $('.check_payment').val(payment_type).prop('checked',true);  
    }else{
      $('.check_payment').val('').prop('checked',false);      
    }
    searchf();
  }

  function check_paymentf(payment_type) {
    var payment_type = $('.payment_type_id').val();
    if ($('.check_payment').is(':checked')) {     
      $('.check_payment').val(payment_type);  
    }else{
      $('.check_payment').val('');      
    }
    searchf();
  }


    // search function
  function searchf() {  
    var formData = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.car-fuel-payment-search') }}",
      data:formData,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.search_section').removeClass('d-none');
        $('.search_result').html(result);
        $('#resultTable').DataTable({
          paging: false,
        });
      }
    });    
  }


  $( document ).ready(function() {
    $('.date').change(function(){
      var datee = $('.from_date').val();
      $('.check_date').val(datee).prop('checked',true);
      searchf();
    });    
  });

</script>

@endpush