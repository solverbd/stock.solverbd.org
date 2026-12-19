@extends('layouts.master')

@section('title', 'Report | Manual Serial Report')

@push('css')

@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>&nbsp;Manual Serial Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Manual Serial report</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="purchaseTable">
        <thead class="text-center bg-primary" >
          <th>SL</th>          
          <th>Lot No</th>          
          <th>Product</th>
          <th>Qty</th>
          <th>Serial</th>
        </thead>
        <tbody class="all_data">
          @foreach($products as $key=>$product)  
            @php
              $serials = App\Model\Product_serial::with('product_detail')->where('company_id',$product->company_id)->where('product_id',$product->product_id)->where('serial_type','manual')->where('lot_no',$product->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->get();
              $total = App\Model\Product_serial::with('product_detail')->where('company_id',$product->company_id)->where('product_id',$product->product_id)->where('serial_type','manual')->where('lot_no',$product->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->sum('qty');
            @endphp                  
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $product->lot_no }}</td>            
              <td>
                @if($product->product_detail->category_name == 'Inverter')
                  {{ $product->product_detail->category_name }}<br>
                  Capacity: {{ $product->product_detail->sub_cat_name }}<br>
                @elseif($product->product_detail->product_name <> $product->product_detail->sub_cat_name)
                  {{ $product->product_detail->sub_cat_name }} <br>
                @endif                

                @if($product->product_detail->name_type == 'Model')
                  Model: {{ $product->product_detail->product_name }}
                @elseif($product->product_detail->name_type == 'Size')
                  Size: {{ $product->product_detail->product_name }}
                @elseif($product->product_detail->name_type == 'Capacity')
                  Capacity: {{ $product->product_detail->product_name }}
                @else
                  {{ $product->product_detail->product_name }}
                @endif                  
                <br>
                Brand: {{ $product->product_detail->brand_name }}
              </td> 
              <td>{{ number_format($total,2) }}</td>
              <td>                
                @foreach ($serials as $key=>$serial)
                  " {{ $serial->product_sl }} ", &nbsp; 
                @endforeach
              </td>           
            </tr>
          @endforeach          
        </tbody>
      </table>
    </div>
  </div> 


@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->



@endpush