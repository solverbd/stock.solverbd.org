@extends('layouts.master')

@section('title', 'Report | Manual Serial Print')

@push('css')
  
  <style>
    .page{        
      width: 21cm;
      height: 37cm;
      padding: .50cm;
      border-radius: 5px;
      background: white;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
      margin: 0 auto;      
    }


    @page {
      size: A4;
      margin: 0;
    }

    @media print {
      .page {
        margin: 0;
        border: initial;
        border-radius: initial;
        width: initial;
        min-height: initial;
        box-shadow: initial;
        background: initial;
        page-break-after: always;
      }
    }
  </style>

@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Manual Serial Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Manual Serial Print</li>
    </ul>
   
  </div>
@endsection

@section('content')

  <div class="page">
    <div class="col-md-12" id="page" >
      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Manual Serial Generate Report</span>
      </h2>
      <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>
      @foreach($products as $key=>$product)       
        @php
          $lotProducts = App\Model\Product_serial::with('product_detail')->where('company_id',$product->company_id)->where('product_id',$product->product_id)->where('serial_type','manual')->where('product_sl','<>','S0')->where('qty','>',0)->groupBy('lot_no')->get();
        @endphp  
        <table class="table ">
          <thead>
            <th colspan="4" style="padding: 3px">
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
            </th>
          </thead>
          <thead class="text-center" >
            <th style="padding: 3px" >SL</th>          
            <th style="padding: 3px" >Lot No</th>  
            <th style="padding: 3px" >Qty</th>
            <th style="padding: 3px" >Serial</th>
          </thead>
          <tbody class="all_data">  
            @foreach($lotProducts as $key=>$lproduct)          
              @php
                $serials = App\Model\Product_serial::where('company_id',$lproduct->company_id)->where('product_id',$lproduct->product_id)->where('serial_type','manual')->where('lot_no',$lproduct->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->get();
                $total = App\Model\Product_serial::where('company_id',$lproduct->company_id)->where('product_id',$lproduct->product_id)->where('serial_type','manual')->where('lot_no',$lproduct->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->sum('qty');
              @endphp                  
              <tr>                      
                <td style="padding: 3px" >{{ ++$key }}</td>
                <td style="padding: 3px" >{{ $lproduct->lot_no }}</td>     
                <td style="padding: 3px" >{{ number_format($total,2) }}</td>
                <td style="padding: 3px" >                
                  @foreach ($serials as $key=>$serial)
                    " {{ $serial->product_sl }} ", &nbsp; 
                  @endforeach
                </td>           
              </tr>
            @endforeach    
          </tbody>
        </table>
      @endforeach 
    </div>
  </div>  
@endsection

@push('js')

  <script src="{{ asset('/js/print.min.js')}}"></script>    
  <script>
    jQuery(document).bind("keyup keydown", function(e){
      if(e.ctrlKey && e.keyCode == 80){
        alert('Please click print button for print');
        return false;
      }
    });

    $(".page").show();
    window.print();
    
    window.onafterprint = function(){                   
     window.close();          
    }      
  </script>

@endpush