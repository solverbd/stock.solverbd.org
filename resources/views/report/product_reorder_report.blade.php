@extends('layouts.master')

@section('title', 'Report | Quotation Report')

@push('css')
  <!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
    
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
  

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="quotationTable">
        <thead class="text-center bg-primary" >                  
          <th>SL#</th>
          <th class="px-5" >Description</th>
          <th class="px-5" >Brand</th>
          <th>Remaining Qty</th>                 
          <th>Reorder Qty</th>   
        </thead>
        <tbody class="all_data">
          @foreach($reorder as $key=>$data)
            @php
              $stock_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where(function($query){
                $query->where('purchase_type','opening_stock')
                  ->orWhere('purchase_type', 'local')
                  ->orWhere('purchase_type', 'foreign');
              })->where('countdown_qty','>',0)->where('product_id', $data->product_id)->sum('countdown_qty');
            @endphp
            @if ($data->product->reorder <= $stock_qty)                   
              <tr>              
                <td class="text-center align-middle" >{{ ++$sl }}</td>
                <td>
                  <p style=" font-weight: bold;">
                    @if( $data->product->sub_category->category->category_name == 'Inverter')
                          {{ $data->product->sub_category->category->category_name }}<br>
                    @elseif($data->product->product_name == $data->product->sub_category->sub_cat_name)
                      {{ $data->product->product_name }}
                    @else
                      {{ $data->product->sub_category->sub_cat_name }} <br>
                    @endif
                  </p>

                  

                  <p style="font-weight: bold;">
                    @if($data->product->name_type == 'Model')
                      Model: {{ $data->product->product_name }}
                    @elseif($data->product->name_type == 'Size')
                      Size: {{ $data->product->product_name }}
                    @elseif($data->product->name_type == 'Capacity')
                      Capacity: {{ $data->product->product_name }}
                    @else
                      {{ $data->product->product_name }}
                    @endif
                  </p>

                  <div  style=" font-weight: bold;">
                    {!! $data->product->description !!}
                  </div>
                </td>
                <td class="text-center align-middle" >{{ $data->product->brand->brand_name }}</td>
                <td class="text-center align-middle" >{{ $stock_qty }}</td>
                <td class="text-center align-middle" >{{ $data->product->reorder }}</td>
              </tr>
            @endif           
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>



  <div class="app-title px-3 pb-0 mb-0 mt-1 row d-none show">
    <div class="col-md-12 req_result">
      
    </div>
  </div>



      {{-- quotation detail  modal start--}}
  
        <div class="modal fade" id="quotation_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Quotation Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                <div class="result">
                </div>

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </div>
        
        </div>

      {{-- quotation detail  modal end--}}

  



@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>

    $('#quotationTable').DataTable({
      paging: false,
    }); 

  </script>

@endpush