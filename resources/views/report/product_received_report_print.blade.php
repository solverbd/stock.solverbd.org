@extends('layouts.master')

@section('title', 'Report | Stock Details')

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

      table{
        border: 1px solid black;
        height: auto;
        width: auto;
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
      <h1><i class="fa fa-th-list"></i> Stock Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.bill_report') }}">Stock report</a></li>
      <li class="breadcrumb-item active">Stock details</li>
    </ul>
   
  </div>
@endsection

@section('content')

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Service Product Received Report</span>
      </h2>
      <h6 class="text-right" >Print Date: {{ date('F d, Y') }}</h6>
      @foreach($challans as $key=>$suplr)
        <h4 class="text-center" >{{ $suplr->supplier->company_name }}</h4>
        @php
          $challans = App\Model\Workshop_challan_master::with('product')->where('supplier_id', $suplr->supplier_id)->get();
        @endphp
        @foreach($challans as $keyc=>$challan)
          <table class="table table-striped table-bordered border-dark mb-3" style="border-style: 1px solid black; " >
            <tr class="font-weight-bold" >
              <td colspan="4" >Challan No: {{ $challan->workshop_challan_no }} <span style="float: right;" >{{ date('F d, Y', strtotime($challan->created_at)) }}</span></td>
            </tr>
            <tr class="font-weight-bold text-center" >
              <td class="align-middle" style="width:50px;" >SL#</td>
              <td class="align-middle" >Details</td>
              <td class="align-middle" style="width:100px" >Total Qty</td>
              <td class="align-middle" style="width: 100px;" >Received Qty</td>
            </tr>
            @foreach($challan->product as $keyd=>$detail)
              <tr>
                <td>{{ ++$keyd }}</td>
                <td>
                  @if( $detail->productv->category_name == 'Inverter')
                    {{ $detail->productv->category_name }}<br>
                  @elseif($detail->productv->product_name == $detail->productv->sub_cat_name)
                    {{ $detail->productv->product_name }}
                  @else
                    {{ $detail->productv->sub_cat_name }} <br>
                  @endif

                  @if(strtolower($detail->productv->brand_name) != 'any')
                    Brand: {{ $detail->productv->brand_name }} <br>
                  @endif

                  @if($detail->productv->name_type == 'Model')
                    Model: {{ $detail->productv->product_name }}
                  @elseif($detail->productv->name_type == 'Size')
                    Size: {{ $detail->productv->product_name }}
                  @elseif($detail->productv->name_type == 'Capacity')
                    Capacity: {{ $detail->productv->product_name }}
                  @else
                    {{ $detail->productv->product_name }}
                  @endif
                  <br>

                  @if( $detail->productv->category_name == 'Inverter')
                    Capacity: {{ $detail->productv->sub_cat_name }}
                  @endif

                </td>
                <td class="text-center align-middle" >{{ $detail->qty }}</td>
                <td class="text-center align-middle" >{{ $detail->received_qty }}</td>
              </tr>
            @endforeach
          </table>
        @endforeach
      @endforeach
    </div>
    </div>
    

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->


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