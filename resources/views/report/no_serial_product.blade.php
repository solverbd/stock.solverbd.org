@extends('layouts.master')

@section('title', 'Report | No Serial Report')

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
      <h1><i class="fa fa-th-list"></i>&nbsp;No Serial Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">No Serial report</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      {{-- <table class="table table-hover table-striped table-bordered " id="purchaseTable">
        <thead class="text-center bg-primary" >
          <th>SL</th>          
          <th style="width: 80px;">Lot No</th>          
          <th>Stock In <br>Date</th>
          <th>Supplier</th>
          <th>Factory</th>
          <th>Status</th>
          <th>Action</th> 
        </thead>
        <tbody class="all_data">
          @foreach($lots as $key=>$data)                    
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->lot_no }}</td>
              <td>{{ date('d-m-Y', strtotime($data->in_stock_date)) }}</td>
              <td>{{ isset($data->supplier)? $data->supplier->company_name:'-----' }}</td>
              <td>{{ isset($data->factory)? $data->factory->company_name:'-----' }}</td>
              <td>
                @if($data->checked_user == null)
                  <span class="bg-primary p-1" >Pending</span>
                @else
                  <span class="bg-primary p-1" >Authorized</span>
                @endif
              </td>
              <td>                        
                <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" title="Product location" onclick="locationf('{{ $data->lot_no }}')" ></i>
                <i class="btn btn-sm btn-primary mt-1 fa fa-print" title="Invoice print" onclick="bill_printf('{{ $data->lot_no }}')" style="font-size: 10px;" ></i>
                @if(isset($data->supplier))
                  <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="detailsf('{{ $data->lot_no }}')" style="font-size: 10px;" ></i>
                @elseif(isset($data->factory))
                  <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="Repairdetailsf('{{ $data->lot_no }}')" style="font-size: 10px;" ></i>
                @else
                <i class="btn btn-sm btn-primary mt-1 fa fa-eye" title="Purchase details" onclick="detailsf('{{ $data->lot_no }}')" style="font-size: 10px;" ></i>
                @endif
                <a href="{{ route('serial-generate',$data->lot_no) }}" class="btn btn-sm btn-primary">SL Generate</a>
              </td>              
            </tr>
          @endforeach          
        </tbody>
      </table> --}}
      
      <table class="table table-hover table-striped table-bordered " id="purchaseTable">
        <thead class="text-center bg-primary" >
          <th>SL</th>          
          <th>Product</th>          
          <th>Brand</th>
          <th>Qty</th>
          <th>Action</th> 
        </thead>
        <tbody class="all_data">
          @foreach($products as $key=>$data)   
            @php
              $total = App\Model\Product_serial::where('product_id',$data->product_id)->where('product_sl','S0')->sum('qty');
            @endphp                 
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>
                @if($data->product_detail->category_name == 'Inverter')
                  {{ $data->product_detail->category_name }}<br>
                  Capacity: {{ $data->product_detail->sub_cat_name }}<br>
                @elseif($data->product_detail->product_name <> $data->product_detail->sub_cat_name)
                  {{ $data->product_detail->sub_cat_name }} <br>
                @endif                

                @if($data->product_detail->name_type == 'Model')
                  Model: {{ $data->product_detail->product_name }}
                @elseif($data->product_detail->name_type == 'Size')
                  Size: {{ $data->product_detail->product_name }}
                @elseif($data->product_detail->name_type == 'Capacity')
                  Capacity: {{ $data->product_detail->product_name }}
                @else
                  {{ $data->product_detail->product_name }}
                @endif 
              </td>
              <td>{{ $data->product_detail->brand_name }}</td>
              <td>{{ number_format($total,2) }}</td>
              <td>   
                <a href="{{ route('serial-generate',$data->product_id) }}" class="btn btn-sm btn-primary">SL Generate</a>
                <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('{{ $data->product_id }}')">Details</button>
              </td>              
            </tr>
          @endforeach          
        </tbody>
      </table>
    </div>
  </div> 


      {{-- purchase detail  modal start--}}
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" >Product No Serial Details</h5>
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

  

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->

  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script type="text/javascript" >      
    //// product location function

    var token = $('#token').val();

      // purchase details function
    function detailsf(product_id) {
      $.ajax({
        type:'post',
        url:"{{ route('no-serial-details') }}",
        data:{
          'product_id':product_id, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
    }


  </script>

@endpush