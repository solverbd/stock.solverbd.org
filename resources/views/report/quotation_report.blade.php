@extends('layouts.master')

@section('title', 'Report | Quotation Report')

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
      <h1><i class="fa fa-th-list"></i>Quotation Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Quotation report</li>
    </ul>
  </div>
@endsection

@section('content')
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" method="post" class="row table-bg mt-2 p-2" id="quotationSearch">
    @csrf
    <div class="col-md-4 px-1">   
      <input type="checkbox" name="date" value="01-{{ date('m-Y') }}" class="check_date  ml-1" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold mb-0 ml-1">Date:</label>   
      <div class="input-group mb-0">
        <input type="text" class="date form-control from_date" name="from_date" value="01-{{ date('m-Y') }}"  autocomplete="off" >
        <input type="text" name="to_date" class="date form-control" value="{{ date('d-m-Y') }}" autocomplete="off" >
      </div>
    </div>
    <div class="col-md-4 px-1">
      <div class="form-group mb-0">
        <input type="checkbox" name="product" id="productBox" class="productBox" onclick="productCheck()" >
        <label for="productBox" class="mb-0 fw-bold ml-1">Product:</label>
        <input type="text" name="product_txt" class="form-control product_txt" placeholder="Search by product name,category or model" >
        <span class="text-danger" >Press "Enter" Key for result**</span>
      </div>
    </div>
    <div class="col-md-4 px-1">
      <div class="form-group mb-0">            
        <input type="checkbox" name="factory_id" class="factoryBox" id="factoryBox" onclick="factoryCheckf()" >
        <label for="factoryBox" class="font-weight-bold ml-1 mb-0">Factory:</label>
        <select name="factory" class="factory form-control " onchange="factoryf(value)" >
          <option value="">Select Factory</option>
          @foreach($factory as $key=>$data)
            <option value="{{ $data->customer_id }}">{{ ucwords(strtolower($data->company_name)) }} ({{ ucwords(strtolower($data->location)) }})</option>
          @endforeach
        </select>
      </div>  
    </div>
  </form>

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 px-0">
      <table class="table table-hover table-striped table-bordered text-center " id="quotationTable">
        <thead class="bg-primary" >                 
          <th class="align-middle px-1" >SL#</th>
          <th class="align-middle px-1" >QTY No</th>
          <th class="align-middle px-1" >Date</th>
          <th class="align-middle px-1" >Factory</th>
          <th class="align-middle px-1" >Total</th>
          <th class="align-middle px-1" >Discount</th>
          <th class="align-middle px-1" >Vat</th>
          <th class="align-middle px-1" >Net Amount</th>                    
          <th class="align-middle px-1" >Status</th>                    
          <th class="align-middle px-1" >Action</th> 
        </thead>
        <tbody class="all_data">
          @foreach($quotation as $key=>$data)            
            <tr id="{{ $data->qut_no }}">              
              <td class="px-1" >{{ ++$key }}</td>
              <td class="px-1" >{{ $data->qut_no }}</td>
              <td class="px-1" >{{ date('F d,Y', strtotime($data->qut_date)) }}</td>
              <td class="px-1" >{{ $data->factory->company_name }}</td>
              <td class="px-1" >{{ number_format($data->total_amount,2) }}</td>
              <td class="px-1" >{{ number_format($data->discount,2) }}</td>
              <td class="px-1" >{{ $data->vat_amount }}({{ $data->vat }}%)</td>
              <td class="px-1" >{{ number_format($data->grand_amount,2) }}</td>
              <td class="px-1" >
                @if(isset($data->checked_by) && isset($data->authorized))
                  <span class="bg-primary text-white mb-1 mr-1" >Authorized</span>
                @elseif(isset($data->checked_by))
                  <span class="bg-secondary text-white mb-1 mr-1" >Checked</span>
                @else
                  <span class="bg-danger text-white mb-1 mr-1" >Pending</span>
                @endif
                @if($data->status == 'open')
                  <span class="bg-primary text-white" >Unlocked</span>
                @else
                  <span class="bg-primary text-white" >Locked</span>                  
                @endif
              </td>
              <td class="px-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="quotaion_printf('{{ $data->qut_no }}')" style="font-size: 10px;" title="Print the Quotation" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf('{{ $data->qut_no }}')"  style="font-size: 10px;" title="Quotation Details" >Details</button>
                @if(Auth::user()->user_type == 'management' && $data->status == 'locked')
                  <span class="btn-primary  btn btn-sm mt-1" title="Unlock the quotation" onclick="unlockf('{{ $data->qut_no }}')" >Unlock</span>
                @endif
                @if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'open')
                  <span class="btn-primary btn btn-sm mt-1" title="Lock the quotation" onclick="lockf('{{ $data->qut_no }}')" >Lock</span>
                @endif 
                @if($data->request_id)
                  <i class="fa fa-upload btn-primary btn btn-sm" title="Click for file upload" onclick="documentUpload('{{ $data->qut_no }},{{ $data->request_id }}')" ></i>
                @endif
              </td>                                   
            </tr>           
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>

  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 req_result px-0"></div>
  </div>

    {{-- quotation detail  modal start--}}  
  <div class="modal fade" id="quotation_detail" tabindex="-1" role="dialog" aria-labelledby="detailTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailTitle">Quotation Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body result px-4">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </div>
    </div>  
  </div>
    {{-- quotation detail  modal end--}}

    {{-- quotation document upload  modal start--}}  
  <div class="modal fade" id="quotation_Upload" tabindex="-1" role="dialog" aria-labelledby="detailTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <form class="modal-content" action="{{ route('report.quotation-document-upload') }}"  method="post" enctype="multipart/form-data" >
        <div class="modal-header">
          <h5 class="modal-title" id="detailTitle">Quotation document upload</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body px-4">
          @csrf
          <div class="form-group">
            <label for="">Quotation No:</label>
            <input type="text" name="qut_no" value="" class="document_qut form-control" readonly="true" required="true">
          </div>
          <div class="form-group">
            <label for="">Quotation Request ID:</label>
            <input type="text" name="request_id" value="" class="document_request form-control" readonly="true" required="true">
          </div>
          <div class="gorm-group">
            <label for="">Quotation Document:</label>
            <input type="file" name="document" class="form-control" required="true">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" >Submit Document</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </form>
    </div>  
  </div>
    {{-- quotation document upload  modal end--}}

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('#quotationTable').DataTable({
      paging: false,
    });
    
    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });

    var token = $('#token').val();
    /// quotation print function
    function quotaion_printf(qut_no) {
      
      $.ajax({
        type:'post',
        url:"{{ route('report.print_quotation_check') }}",
        data:{
          'qut_no':qut_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Quotation not Authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("quotation_details/"+qut_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }



    /// details function
    function detailsf(qut_no) {
      $.ajax({
        type:"post",
        url:"{{ route('report.quotation_show') }}",
        data:{
          'qut_no':qut_no, '_token':token,
        },
        success:function(result){
         // console.log(result);
          $('.result').html(result);
          $('#quotation_detail').modal('show');
        }
      });      
    }

    /// product change function
    function productCheck() {
      var product = $('.product_txt').val();
      if ($('.productBox').is(':checked')) {
        $('.productBox').val(product);
      }else{
        $('.productBox').val('');
      }
      searchf();
    }

    // product txt function
    $('.product_txt').keypress(function (e) {
      if(e.which == 13) {
        var product = $('.product_txt').val();
        if (product.length) {
          $('.productBox').prop('checked',true).val(product);
        } else {
          $('.productBox').prop('checked',false).val('');
        }
        searchf();
      }
    }); 

    /// factory change function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').prop('checked',true).val(factory_id);
      }else{
        $('.factoryBox').prop('checked',false).val('');
      }
      searchf();
    }

    /// factory box function
    function factoryCheckf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
      }
      searchf();
    }


    /// search function
    function searchf() {
      var data = $('#quotationSearch').serialize();
      $.ajax({
        type:"post",
        url:"{{ route('report.quotation_search') }}",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.show').removeClass('d-none');
          $('.req_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
        }
      })
    }


        // quotation unlock function
    function unlockf(qut_no) {
      var con = confirm('Are you sure, you want to unlock the quotation?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"{{ route('report.quotation-unlock') }}",
          data:{
            'qut_no':qut_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Quotation unlocked successfully :)');
              location.reload();
            }
          }
        });
      }      
    }

        // quotation lock function
    function lockf(qut_no) {
      var con = confirm('Are you sure, you want to Lock the quotation?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"{{ route('report.quotation-lock') }}",
          data:{
            'qut_no':qut_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Quotation locked successfully :)');
              location.reload();
            }
          }
        });
      }
    }


    // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        $('.check_date').val('{{ date("Y-m-d") }}');
      }else{
        $('.check_date').val('');
      }
      searchf();
    });

    // date check function
    $(".date").change(function(){      
      searchf();
    });

    // documetn upload function
    function documentUpload(qut_no) {
      var ids = qut_no.split(",");
      $('.document_qut').val(ids[0]);
      $('.document_request').val(ids[1]);
      $('#quotation_Upload').modal('show');
    }

  </script>

@endpush