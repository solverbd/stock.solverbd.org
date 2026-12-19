@extends('layouts.master')

@section('title', 'Report | Payment Report')

@push('css')
  <!-- JQuery DataTable Css -->
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Payment Report</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Payment report</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
   <form action="" method="post" id="searchForm" >
    @csrf
    <div class="table-bg mt-2 p-2 row">  
        <div class="col date_section ">
          <div class="from-group">
            <input type="checkbox" name="date" value="01-{{ date('m-Y') }}" class="check_date  ml-1" id="check_date" checked="true"  >
            <label for="" class="font-weight-bold  ml-2 mb-0">From:</label>
            <input type="text" class="form-control date from_date" name="from_date" value="01-{{ date('m-Y') }}" >
          </div>
        </div> 

        <div class="col date_section ">
          <div class="from-group">
            <label class="font-weight-bold mb-0" >To:</label>
            <input type="text" class="form-control date to_date" name="to_date" value="{{ date('d-m-Y') }}" >
          </div>
        </div> 

        <div class="col factory_section ">
          <div class="from-group">
            <input type="checkbox" name="emp_id" class="driverBox" onclick="driverBoxf()" >
            <label for="" class="font-weight-bold mb-0" >Driver:</label>
            <select name="driver" class="form-control driver" onchange="driverf(value)" >
              <option value="">Select Driver</option>
              @foreach($drivers as $key=>$driver)
                <option value="{{ $driver->emp_id }}">{{ ucwords(strtolower($driver->first_name)) }} {{ ucwords(strtolower($driver->last_name)) }}</option>
              @endforeach
            </select>
          </div>
        </div>
    </div>
  </form> 

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 p-2">
      <table class="table table-hover table-striped table-bordered table-responsive-md table-responsive-sm" id="paymentTable" >
        <thead class="bg-primary text-center" >                  
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Payment ID</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Driver</th>
          <th class="align-middle" >Payment Method</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle" >Action</th>    
        </thead>
        <tbody class="all_data">
          @forelse($payments as $key=>$data)            
            <tr>              
              <td>{{ ++$key }}</td>
              <td>{{ $data->payment_id }}</td>
              <td>{{ date('M d, Y', strtotime($data->payment_date)) }}</td>
              <td>
                {{ ucwords(strtolower($data->driver->first_name)) }} {{ ucwords(strtolower($data->driver->last_name)) }}
              </td>
              <td class="text-capitalize" >{{ $data->payment_method }}</td>
              <td class="test-right" >{{ number_format($data->payment_amount,2) }}</td>
              <td>
                @if(isset($data->approve_by))
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>                       
                @else
                  <span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>
                @endif
                @if($data->status)  
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>                   
                @else
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>                  
                @endif
              </td>
              <td>
                <i class="fa fa-eye btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  onclick="detailsf('{{ $data->payment_id }}')" title="Payment details" ></i>
                @if(Auth::user()->user_type == 'management')
                  @if($data->status == 0)
                    <i class="fa fa-lock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  title="Click for lock payment" onclick="lockf('{{ $data->payment_id }}')" ></i>
                  @else
                    <i class="fa fa-unlock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"   title="Click for unlock payment" onclick="unlockf('{{ $data->payment_id }}')"></i>
                  @endif
                @endif
              </td>
            </tr>
          @empty

          @endforelse          
        </tbody>
      </table>
    </div>
  </div> 

    <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="receiptDetails" aria-hidden="true">           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="receiptDetails">payment Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body result row px-4 pb-2"></div>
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
    $('#paymentTable').DataTable({
      paging: false,
    });
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    });
    var token = $('#token').val();

    function detailsf(payment_id) {
      $.ajax({
        type:"get",
        url:"{{ url('apps-report/payment-detail') }}/"+payment_id,
        success:function(result){
          $('.result').html(result);
          $('#details').modal('show');
        }
      });
    }

        /// factory function
    function driverf(emp_id) {
      if (emp_id.length) {
        $('.driverBox').prop('checked',true).val(emp_id);
      }else{
        $('.driverBox').prop('checked',false).val('');
      }
      searchf();
    }


    function driverBoxf() {
      var emp_id = $('.driver').val();
      if ($('.driverBox').is(':checked')) {
        $('.driverBox').val(emp_id);
      }else{
        $('.driverBox').val('');
      }
      searchf();
    }


        // date check function
    $(".date").change(function(){      
      var datee = $('.from_date').val();
      $('.check_date').prop('checked',true).val(datee);
      searchf();
    });


      // search function
    function searchf() {
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"{{ route('apps-report.overtime-payment-search') }}",
        data:data,
        success:function(result){
          console.log(result);
          $('#paymentTable').DataTable().destroy();
          $('.all_data').html(result);
          $('#paymentTable').DataTable({
            paging: false,
          });
        }
      });
    }


            // bill report unlock function
    function unlockf(payment_id) {
      swal({
        title: "Are you sure?",
        text: "You want to unlock the payment!",
        icon: "warning",
        buttons: true,
        dangerMode: false,
        buttons: ["No", "Yes, Unlock it"],
      })
      .then((willunlock) => {
        if (willunlock) {
          $.ajax({
            type:"get",
            url:"{{ url('apps-report/overtime-payment-unlock') }}/"+payment_id,
            success:function(result){
              if (result == 1) {
                swal('Payment unlocked successfully :)');
                location.reload();
              }else{
                swal("Something is wrong, payment unlocked fail!");
              }
            }
          });
        }
      });     
    }



        // bill report lock function
    function lockf(payment_id) {
      swal({
        title: "Are you sure?",
        text: "You want to lock the payment!",
        icon: "warning",
        buttons: true,
        dangerMode: false,
        buttons: ["No", "Yes, Lock it"],
      })
      .then((willLock) => {
        if (willLock) {
          $.ajax({
            type:"get",
            url:"{{ url('apps-report/overtime-payment-lock') }}/"+payment_id,
            success:function(result){
              if (result == 1) {
                swal('Payment locked successfully :)');
                location.reload();
              }else{
                swal('Something is wrong, payment locked fail!');
              }
            }
          });
        }
      });      
    }




  </script>

@endpush