@extends('layouts.master')

@section('title', 'Report | Stock Details')

@push('css')
  
   <style>
      /*.page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }*/


      @page {
        size: A4;
        margin: 0;
      }

      @media print {
        .page {
          margin: 0;
          padding: 1.50cm;
          border: initial;
          border-radius: initial;
          width: initial;
          min-height: initial;
          box-shadow: initial;
          background: initial;
          page-break-before: always;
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
          <span style="border-bottom: 1px solid" >Warranty Purpose Challan Report</span><br>
          <span style="border-bottom: 1px solid" >Report From {{ date('F d, Y', strtotime($from_date)) }} to {{ date('F d, Y', strtotime($to_date)) }}</span>
        </h2>
        <h6 class="text-right" >Print Date: {{ date('F d, Y') }}</h6>
        @foreach ($factories as $key => $value) 
          @php
             $bills =  App\Model\Bill_master::with('challan')->where('company_id', $company_id)->where('supplier_id', $supplier_id)->where(function($bill)
            // $bills =  App\Model\Bill_master::with('challan')->where('company_id', $company_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
                })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
              //})->whereBetween('bill_date', [$from_date, $to_date])->where('customer_id', $value->customer_id)->latest()->get();
            $challan_purchase = 0;
          @endphp
          <table class="table table-hover table-bordered mb-4 table-striped" >
          <thead class="bg-info" >                   
            <th class="font-weight-bold text-capitalize" colspan="6" >{{ strtolower($value->factory->company_name) }} ({{ $value->factory->location }})</th> 
          </thead>
          <tr class="bg-primary" >                   
            <th class="text-center align-middle" >Challan</th>
            <th class="text-center align-middle" >SL#</th>
            <th class="text-center align-middle" >Product</th>
            <th class="text-center align-middle" >Qty</th>
            <th class="text-center align-middle" >Purchase Price</th>
            <th class="text-center align-middle" >Invoice</th>  
          </tr>
          
          
          @foreach ($bills as $key => $value) 
            @php
              $details = App\Model\Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
              $net_purchase = 0;
            @endphp
            @foreach ($details as $keyd => $data) 
              @php
              if ($value->bill_type == 'repair_warranty_purpose_bill') {
                $requ = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
                $purchase_price = $requ->total_price;
              }else{
                $purchase_price = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
              }
              

              $incoices = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
              @endphp
              <tr>
                @if ($keyd == 0) 
                  <td rowspan="{{ count($details) }}" class="align-middle">
                    Challan No:{{ $value->challan->challan_no }} <br> Challan Date: {{ $value->challan->challan_date }}
                    <br> <span class="text-capitalize" >{{ str_replace('_', ' ', $value->bill_type) }}</span>
                  </td>
                @endif
                <td>{{ ++$keyd }}</td>
                <td>
                  @if ($data->product_detail->category_name == 'Inverter') 
                    {{ $data->product_detail->category_name }}<br>
                    Capacity: {{ $data->product_detail->sub_cat_name }}                         
                  @elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name)                      
                  @else
                    {{ $data->product_detail->sub_cat_name }}<br> 
                  @endif

                  @if( $data->product_detail->name_type == 'Model')
                    Model: {{  $data->product_detail->product_name }}<br> 
                  @elseif( $data->product_detail->name_type == 'Size'){
                    Size: {{  $data->product_detail->product_name }}<br>
                  @elseif( $data->product_detail->name_type == 'Capacity')
                    Capacity: {{  $data->product_detail->product_name }}<br>
                  @else{
                    {{ $data->product_detail->product_name }}<br>
                  @endif  
                  Brand: {{ $data->product_detail->brand_name }}
                </td>
                <td>{{ $data->qty }}</td>
                <td>{{ number_format($purchase_price) }}</td>
                <td>
                @foreach ($incoices as $key => $invo) 
                  @php
                  $supp = App\Model\Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
                  @endphp
                  @if(isset($supp->supplier))
                    {{ $supp->supplier->company_name }} - {{ $invo->supplier_invoice }}<br>
                  @else
                    @if ($value->bill_type == 'repair_warranty_purpose_bill') 
                      Repair<br>
                    @else
                      Opening Stock<br>
                    @endif                    
                  @endif
                @endforeach
                </td>
              </tr>
              @php
                $net_purchase += $purchase_price;
              @endphp
            @endforeach

            <tr>
              <td colspan="4" >Total Amount:</td>
              <td>{{ number_format($net_purchase) }}</td>
              <td></td>
            </tr>
            @php
              $challan_purchase += $net_purchase;
            @endphp
          @endforeach

          <tr>
            <td colspan="4"  >Grand Amount Amount:</td>
            <td>{{ number_format($challan_purchase) }}</td>
            <td></td>
          </tr>
          @php
            $factory_purchase += $challan_purchase;
          @endphp
          </tbody>
        </table>
      @endforeach
     <h3 class="mt-5 font-weight-bold">Net Total Amount: &nbsp;{{ number_format($factory_purchase) }}</h3>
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

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

@endpush