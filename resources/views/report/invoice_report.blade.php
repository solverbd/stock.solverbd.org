@extends('layouts.master')

@section('title', 'Report | Purchase Report')

@push('css')
  <!-- JQuery DataTable Css -->
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
  <style>
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }
  </style>
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>&nbsp;Purchase Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Purchase report</li>
    </ul>
  </div>
@endsection

@section('content')  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" method="post" id="searchForm" class="table-bg mt-2 p-2 row">
    @csrf
    <div class="col-md-2 px-1">
      <div class="form-group">
        <label for="search_type" class="font-weight-bold mb-0" >Search Type:</label>
        <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control" >
          <option value="supplier">Search by Supplier</option>
          <option value="invoice">Search by Invoice/Lot No</option>
          <option value="product">Search by Product</option>
          <option value="serial">Search by Product Serial</option>
        </select>
      </div>
    </div>
    <div class="col-md-2 px-1">
      <div class="form-group">
        <label for="stockTypeBox" class="mb-0 font-weight-bold" >Purchase Type: </label> 
        <select name="stock_type" class="form-control font-weight-bold" id="stockType" >
          <option value="all">All Purchase</option>
          <option value="regular">Regular Purchase</option>
          <option value="investment">Investment Purchase</option>
        </select> 
      </div>
    </div>
      {{-- supplier wise search section start --}}
    <div class="col-md-2 date_section px-1">
      <div class="from-group">
        <input type="checkbox" name="date" value="01-{{ date('m-Y') }}" class="check_date  ml-1 mb-0" id="check_date" checked="true"  >
        <label for="check_date" class="font-weight-bold ml-2 mb-0">From Date:</label>
        <input type="text" class="form-control date from_date" name="from_date" value="01-{{ date('m-Y') }}" >
      </div>
    </div> 

    <div class="col-md-2 date_section px-1">
      <div class="from-group">
        <label class="font-weight-bold mb-0" >To Date:</label>
        <input type="text" class="form-control date to_date" name="to_date" value="{{ date('d-m-Y') }}" >
      </div>
    </div> 

    <div class="col-md-4 supplier_section px-1">
      <div class="from-group">
        <input type="checkbox" name="supplier_id" id="supplier_id" class="supplierBox" onclick="supplierBoxf()" >
        <label for="supplier_id" class="font-weight-bold mb-0" >Supplier:</label>
        <select name="supplier" class="form-control supplier" onchange="supplierf(value)" >
          <option value="">Select Client</option>
          @foreach($supplier as $key=>$data)
            <option value="{{ $data->supplier_id }}">{{ $data->company_name }}; ({{ $data->address }})</option>
          @endforeach
        </select>
      </div>
    </div>
      {{-- supplier search section end --}}

      {{-- product serial wise search section start --}}
    <div class="col-md-6 d-none serial_section px-1">
      <div class="form-group">
        <label for="product_serial" class="font-weight-bold mb-0">Enter Product Serial: </label>
        <input type="text" name="product_serial" id="product_serial" class="form-control product_serial" placeholder="Write product serial and press enter" >
        <span class="text-danger">Press "Enter" Key for result**</span>
      </div>
    </div>
      {{-- product serial wise search section end --}}

      {{-- Invoice No wise search section start --}}
    <div class="col-md-6 d-none invoice_section px-1">
      <div class="form-group">
        <label for="invoice_no" class="font-weight-bold mb-0">Supplier Invoice/Lot No: </label>
        <input type="text" name="invoice_no" id="invoice_no" class="form-control invoice_no" placeholder="Write supplier invoice no or lot no and press enter" >
        <span class="text-danger">Press "Enter" Key for result**</span>
      </div>
    </div>
      {{-- Invoice No wise search section end --}}
    <div class="col-md-8 d-none product px-1">
      <div class="form-group">
        <label class="font-weight-bold mb-0" >Product Name/Model:</label>
        <input type="text" name="product" class="form-control product">
        <span class="text-danger">Press "Enter" Key for result**</span>
      </div>
    </div>    
  </form>

  <div class="table-bg mt-2 py-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="purchaseTable">
        <thead class="text-center bg-primary" >
          <th class="align-middle" >SL</th>          
          <th class="align-middle" style="width: 80px;">Lot No</th>          
          <th class="align-middle" >Stock <br> in Date</th>
          <th class="align-middle" >Supplier</th>
          <th class="align-middle" >Reqisition</th>
          <th class="align-middle" >Net Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle" >Action</th> 
        </thead>
        <tbody class="all_data">
          @foreach($invoice as $key=>$data)                    
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->lot_no }}</td>
              <td>{{ date('F d, Y', strtotime($data->in_stock_date)) }}</td>
              <td>{{ $data->supplier->company_name }}</td>
              <td>{{ $data->req_no }}</td>
              <td>{{ $data->net_amount }}</td>
              <td>
                @if($data->checked_user == null)
                  <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Pending</span>
                @else
                  <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Authorized</span>
                @endif

                @if($data->edit_status == 'locked')
                  <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Locked</span>
                @else
                  <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Unlock</span>
                @endif
              </td>
              <td>
                @if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager')
                  <i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="{{ $data->lot_no }}" style="font-size: 10px;" ></i>
                @endif

                @if(isset($data->checked_user) && $data->edit_status == 'locked' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager')
                  <i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="{{ $data->lot_no }}" style="font-size: 10px;" ></i>
                @endif

                <i class="fa fa-map-marker btn mt-1 ml-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" title="Product location" onclick="locationf('{{ $data->lot_no }}')" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-print" title="Invoice print" onclick="bill_printf(id)" id="{{ $data->lot_no }}" style="font-size: 10px;" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="detailsf(id)" id="{{ $data->lot_no }}" style="font-size: 10px;" ></i>
              </td>              
            </tr>
          @endforeach          
        </tbody>
      </table>
    </div>
  </div> 

    {{-- location detail  modal start--}}
  <div class="modal fade" id="locationHouse" tabindex="-1" role="dialog" aria-labelledby="locationHouse" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" >Location Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-3 font-weight-bold p-1">Product</div>
            <div class="col-md-3 font-weight-bold p-1">House Name</div>
            <div class="col-md-3 font-weight-bold p-1">House Address</div>
            <div class="col-md-3 font-weight-bold p-1">Qty</div>
          </div>
          <div id="locationHouseResult"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>    
  </div>
    {{-- location detail  modal end--}}

    {{-- purchase detail  modal start--}}
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" >Purchase Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row details_result"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>    
  </div>
    {{-- purchase detail  modal end--}}

    {{-- purchase invice modal update  modal start--}}
  <div class="modal fade" id="invoiceUpload" tabindex="-1" role="dialog" aria-labelledby="invoiceUpload" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" >Invoice Document Upload</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('report.invoice-upload') }}" method="post" enctype="multipart/form-data" class="col-md-12" >
            @csrf
            <div class="form-group">
              <label for="font-weight-bold mb-0">Invoice No:</label>
              <input type="text" class="form-control supplier_invoice_no" name="supplier_invoice_no" value="" >
              <input type="hidden" class="form-control lot_no" name="lot_no" value="" >
            </div>
            <div class="form-group">
              <label for="font-weight-bold mb-0">Invoice Document:</label>
              <input type="file" class="form-control invoice_document" name="invoice_document" value="" >
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-primary" >Submit</button>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>    
  </div>
    {{-- purchase invice modal update  modal end--}}

@endsection

@push('js')
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script type="text/javascript" >      
    //// product location function
    $('#purchaseTable').DataTable({
      paging: false
    });
    
    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });

    var token = $('#token').val();


      // purchase lock function
    function purchase_lockf(lot_no) {      
      $.ajax({
        type:'post',
        url:"{{ route('report.purchase-lock') }}",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 0) {
            swal({
              title: "This Purchase allready Sold!!!!!"
            });
          }else{
              swal("This Purchase successfully Locked", {
                icon: "success",
              });
              location.reload();
          }
        },
        
      });
    }


      // purchase unlock function
    function purchase_unlockf(lot_no) {      
      $.ajax({
        type:'post',
        url:"{{ route('report.purchase-unlock') }}",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            swal("This Purchase successfully Unlocked", {
              icon: "success",
            });
            location.reload();
          }
        },
        
      });
    }


      // location details function
    function locationf(lot_no) {
      $.ajax({
        type:'post',
        url:"{{ route('report.invoice_product_location') }}",
        data:{
          'lot_no': lot_no, '_token':token,
        },
        success:function(result){
          $('#locationHouse').modal('show');
          $('#locationHouseResult').html(result);
        }
      });
    }


      // print function
    function bill_printf(lot_no) {      
      $.ajax({
        type:'post',
        url:"{{ route('report.print_purchase_check') }}",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Purchase not Authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("purchase-print/"+lot_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }


      // purchase details function
    function detailsf(lot_no) {
      $.ajax({
        type:'post',
        url:"{{ route('report.purchase-details') }}",
        data:{
          'lot_no': lot_no, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
    }



    function search_typef(search_type) {
      if (search_type == 'supplier') {
        $('.date_section').removeClass('d-none');
        $('.bill_section').removeClass('d-none');
        $('.supplier_section').removeClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.sr_btn').removeClass('d-none');
        $('.product').addClass('d-none');
        $('.serial_section').addClass('d-none');
        $('.invoice_section').addClass('d-none');
      }else if(search_type == 'product'){
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.supplier_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.sr_btn').removeClass('d-none');
        $('.invoice_section').addClass('d-none');

        $('.product').removeClass('d-none');
        $('.serial_section').addClass('d-none');
      }else if(search_type == 'serial'){
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.supplier_section').addClass('d-none');
        $('.invoice_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.sr_btn').removeClass('d-none');

        $('.product').addClass('d-none');
        $('.serial_section').removeClass('d-none');

      }else if(search_type == 'invoice'){
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.supplier_section').addClass('d-none');
        $('.invoice_section').removeClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.sr_btn').removeClass('d-none');

        $('.product').addClass('d-none');
        $('.serial_section').addClass('d-none');

      }else{
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.supplier_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.sr_btn').removeClass('d-none');
        $('.invoice_section').addClass('d-none');

        $('.product').addClass('d-none');
        $('.serial_section').addClass('d-none');

      }
    }

      // bill search with product serial
    function searchf() {
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"{{ route('report.purchase-report-search') }}",
        data:data,
        success:function(result){
          $('#purchaseTable').dataTable().fnDestroy();
          $('.all_data').html(result);
          $('#purchaseTable').DataTable({
            paging: false
          });
          // $('.default').addClass('d-none');
          
          // $('#resultTable').DataTable({
          //   paging: false
          // });
        }
      });
    }


        /// supplier change function
    function supplierf(supplier_id) {
      if (supplier_id.length) {
        $('.supplierBox').prop('checked',true).val(supplier_id);
      }else{
        $('.supplierBox').prop('checked',false).val('');
      }
      searchf();
    }

    function supplierBoxf() {
      var supplier_id = $('.supplier').val();
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier_id);
      }else{
        $('.supplierBox').val('');
      }
      searchf();
    }


        // date check function
    $(".check_date").change(function(){
      var datee = $('.from_date').val();
      if ($('.check_date').is(':checked')) {        
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
      }
      searchf();
    });

    // date change function  
    $(".date").change(function(){
      var datee = $('.from_date').val();
      $('.check_date').prop('checked',true).val(datee);
      searchf();
    });

    // stock type change function  
    $("#stockType").change(function(){
      searchf();
    });

    // invoice no search function
    $('#invoice_no').keypress(function(event){
      if(event.target.value.length){
        if(event.which == '13'){
          searchf(); 
        }
      }
    });


    // product serial purchase search function
    $('#product_serial').keypress(function(event){
      if(event.target.value.length){
        if(event.which == '13'){
          searchf(); 
        }
      }
    });

    // product  search function
    $('.product').keypress(function(event){
      if(event.target.value.length){
        if(event.which == '13'){
          searchf(); 
        }
      }
    });

    // upload function
    function uploadf(lot_no) {
      $('.lot_no').val(lot_no);
      $('#invoiceUpload').modal('show');
    }



  </script>

    



@endpush