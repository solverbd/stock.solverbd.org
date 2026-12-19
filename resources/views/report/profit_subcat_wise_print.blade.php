@extends('layouts.master')

@section('title', 'Report | Product sub category Wise Spare Parts Report Print')

@push('css')
  
   <style>
      .page{        
        /*width: 21cm;
        height: 37cm;*/
        padding-left: 1cm;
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
      <h1><i class="fa fa-th-list"></i> Product sub category Wise Spare Parts Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Product sub category Wise Spare Parts Report Print</li>
    </ul>
   
  </div>
@endsection

@section('content')
    @php
      
      $overallnet_total_qty = 0;
      $overallnet_total_purchase = 0;
      $overallnet_total_sale = 0;
      $overallnet_total_profit = 0;
      $overallnet_avg_pur_price = 0;
      $overallnet_avg_sell_price = 0;
      $overallnet_avg_profit = 0;
    @endphp

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Product Wise Spare Parts Sales Report</span>
        </h2>
        <h6 class="text-right" >Report Print Date: {{ date('F d, Y') }}</h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center px-0" >SL#</th>              
            <th class="align-middle text-center px-0" >Product</th>
            <th class="align-middle text-center px-0" >Total Qty</th>
            <th class="align-middle text-center px-0" >Total Purchase</th>   
            <th class="align-middle text-center px-0" >Total Sale</th> 
            <th class="align-middle text-center px-0" >Total Profit</th>  
            <th class="align-middle text-center px-0" >Avg.Purchase Price</th>   
            <th class="align-middle text-center px-0" >Avg. Sell Price</th>   
            <th class="align-middle text-center px-0" >Avg. Profit</th>    
          </thead>
          <tbody>
            @foreach($category as $ky=>$data)

              @php
                $product = App\Model\Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id',$data->sub_cat_id)->groupBy('product_id')->whereBetween('created_at', [$from_date, $to_date])->get();
                $keym = 0;
                $net_total_qty = 0;
                $net_total_purchase = 0;
                $net_total_sale = 0;
                $net_total_profit = 0;
                $net_avg_pur_price = 0;
                $net_avg_sell_price = 0;
                $net_avg_profit = 0;
              @endphp

              <tr>
                <td colspan="9" class="font-weight-bold text-center" > All {{ $data->sub_category->sub_cat_name }} @if( $data->product_view->category_name == 'Inverter')
                                {{ $data->product_view->category_name }} @endif Details </td>
              </tr>

              @foreach($product as $key=>$datapo)
                @php          
                  $total_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('qty'); 

                  $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('total_actual_price');

                  $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('total_sell_price');

                  $average_purchase_price = ($total_purchase / $total_qty);
                  $average_sale_price = ($total_sale / $total_qty);
                  $average_profit = $average_sale_price - $average_purchase_price;
                  $total_profit = $total_sale - $total_purchase;

                  if ($total_profit == 0 || $total_purchase == 0 || $average_profit == 0 || $average_sale_price == 0 || $average_purchase_price == 0 || $total_sale == 0 ) {
                    $purchase_pro_percentage = 0;
                    $sale_pro_percentage = 0;
                    $avar_purchase_pro_percentage = 0;
                    $avar_sale_pro_percentage = 0;
                  }else{
                    $purchase_pro_percentage = (($total_profit * 100) / $total_purchase);
                    $sale_pro_percentage = (($total_profit * 100) / $total_sale);
                    $avar_purchase_pro_percentage = (($average_profit * 100) / $average_purchase_price);
                    $avar_sale_pro_percentage = (($average_profit * 100) / $average_sale_price);
                  }
                  


                  $net_total_qty += $total_qty;
                  $net_total_purchase += $total_purchase;
                  $net_total_sale += $total_sale;
                  $net_total_profit += $total_profit;
                  $net_avg_pur_price += $average_purchase_price;
                  $net_avg_sell_price += $average_sale_price;
                  $net_avg_profit += $total_profit;

                @endphp

                <tr>
                    <td class="text-center px-0">{{ ++$keym }}</td>
                    <td class="px-0" >
                      <p style=" font-weight: bold;">
                        @if($datapo->product_view->sub_cat_name == $datapo->product_view->product_name)

                        @else
                          {{ $datapo->product_view->sub_cat_name }} <br>
                        @endif
                      </p>                  

                      <p style="font-weight: bold;">
                        @if($datapo->product_view->name_type == 'Model')
                          Model: {{ $datapo->product->product_name }}
                        @elseif($datapo->product_view->name_type == 'Size')
                          Size: {{ $datapo->product_view->product_name }}
                        @elseif($datapo->product->name_type == 'Capacity')
                          Capacity: {{ $datapo->product_view->product_name }}
                        @else
                          {{ $datapo->product_view->product_name }}
                        @endif
                      </p>

                      @if( $datapo->product_view->category_name == 'Inverter')
                        <p style="font-weight: bold;" >Capacity: {{ $datapo->product_view->sub_cat_name }} </p>
                      @endif

                      @if(strtolower($datapo->product->brand->brand_name) != 'any')
                        <p  style=" font-weight: bold;">
                         Brand:{{ $datapo->product_view->brand_name }}
                        </p>
                      @endif
                    </td>
                    <td class="text-right px-0" >{{ number_format($total_qty,2) }}</td>
                    <td class="text-right px-0" >{{ number_format($total_purchase,2) }}</td>
                    <td class="text-right px-0" >{{ number_format($total_sale,2) }}</td>
                    <td class="text-right px-0" >
                      {{ number_format($total_profit,2) }}<br>
                      P({{ number_format($purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($sale_pro_percentage,2) }}%) </td>
                    <td  class="text-right px-0" >{{ number_format($average_purchase_price,2) }}</td>
                    <td  class="text-right px-0" >{{ number_format($average_sale_price,2) }}</td>
                    <td  class="text-right px-0" >
                      {{ number_format($average_profit,2) }}
                        <br>
                      P({{ number_format($avar_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($avar_sale_pro_percentage,2) }}%)
                    </td>                              
                </tr>

              @endforeach

              @php
                $overallnet_total_qty += $net_total_qty;
                $overallnet_total_purchase += $net_total_purchase;
                $overallnet_total_sale += $net_total_sale;
                $overallnet_total_profit += $net_total_profit;
                $overallnet_avg_pur_price += $net_avg_pur_price;
                $overallnet_avg_sell_price += $net_avg_sell_price;
                $overallnet_avg_profit += $net_avg_profit;

                if ($net_total_profit == 0 || $net_total_purchase == 0 || $net_avg_profit == 0 || $net_avg_sell_price == 0 || $net_avg_pur_price == 0 || $net_total_sale == 0 ) {
                    $net_purchase_pro_percentage = 0;
                    $net_sale_pro_percentage = 0;
                    $net_avar_purchase_pro_percentage = 0;
                    $net_avar_sale_pro_percentage = 0;
                  }else{
                    $net_purchase_pro_percentage = (($net_total_profit * 100) / $net_total_purchase);
                    $net_sale_pro_percentage = (($net_total_profit * 100) / $net_total_sale);
                    $net_avar_purchase_pro_percentage = (($net_avg_profit * 100) / $net_avg_pur_price);
                    $net_avar_sale_pro_percentage = (($net_avg_profit * 100) / $net_avg_sell_price);
                  }

              @endphp

              <tr class="font-weight-bold" >
                <td colspan="2" class="px-0" >Net Total</td>
                <td class="text-right px-0" >{{ number_format($net_total_qty,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_total_purchase,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_total_sale,2) }} </td>              
                <td class="text-right px-0" >
                  {{ number_format($net_total_profit,2) }}<br>
                      P({{ number_format($net_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($net_sale_pro_percentage,2) }}%) </td> 
                </td>

                <td class="text-right px-0" >{{ number_format($net_avg_pur_price,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_avg_sell_price,2) }} </td>              
                <td class="text-right px-0" >
                  {{ number_format($net_avg_profit,2) }} <br>
                      P({{ number_format($net_avar_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($net_avar_sale_pro_percentage,2) }}%)
                </td>              
              </tr>             

            @endforeach

            <tr class="font-weight-bold" >
              <td colspan="2" class="px-0" >Net Total</td>
              <td class="text-right px-0" >{{ number_format($overallnet_total_qty,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_purchase,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_sale,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_profit,2) }} </td>

              <td class="text-right px-0" >{{ number_format($overallnet_avg_pur_price,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_avg_sell_price,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_avg_profit,2) }} </td>              
            </tr>          
          </tbody>
        </table>
      </div>
    </div>



    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Product Wise Spare Parts Sales Report</span>
        </h2>
        <h6 class="text-right" >Report Print Date: {{ date('F d, Y') }}</h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center px-0" >SL#</th>              
            <th class="align-middle text-center px-0" >Product</th>
            <th class="align-middle text-center px-0" >Total Qty</th>
            <th class="align-middle text-center px-0" >Total Purchase</th>   
            <th class="align-middle text-center px-0" >Total Sale</th> 
            <th class="align-middle text-center px-0" >Total Profit</th>  
            <th class="align-middle text-center px-0" >Avg.Purchase Price</th>   
            <th class="align-middle text-center px-0" >Avg. Sell Price</th>   
            <th class="align-middle text-center px-0" >Avg. Profit</th>    
          </thead>
          <tbody>
            @foreach($category_inverter as $ky=>$data)

              @php
                $product = App\Model\Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('sub_cat_id',$data->sub_cat_id)->groupBy('product_id')->whereBetween('created_at', [$from_date, $to_date])->get();
                $keym = 0;
                $net_total_qty = 0;
                $net_total_purchase = 0;
                $net_total_sale = 0;
                $net_total_profit = 0;
                $net_avg_pur_price = 0;
                $net_avg_sell_price = 0;
                $net_avg_profit = 0;
              @endphp

              <tr>
                <td colspan="9" class="font-weight-bold text-center" > All {{ $data->sub_category->sub_cat_name }} @if( $data->product_view->category_name == 'Inverter')
                                {{ $data->product_view->category_name }} @endif Details </td>
              </tr>

              @foreach($product as $key=>$datapo)
                @php          
                  $total_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('qty'); 

                  $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('total_actual_price');

                  $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('sub_cat_id',$data->sub_cat_id)->where('product_id',$datapo->product_id)->sum('total_sell_price');

                  $average_purchase_price = ($total_purchase / $total_qty);
                  $average_sale_price = ($total_sale / $total_qty);
                  $average_profit = $average_sale_price - $average_purchase_price;
                  $total_profit = $total_sale - $total_purchase;

                  if ($total_profit == 0 || $total_purchase == 0 || $average_profit == 0 || $average_sale_price == 0 || $average_purchase_price == 0 || $total_sale == 0 ) {
                    $purchase_pro_percentage = 0;
                    $sale_pro_percentage = 0;
                    $avar_purchase_pro_percentage = 0;
                    $avar_sale_pro_percentage = 0;
                  }else{
                    $purchase_pro_percentage = (($total_profit * 100) / $total_purchase);
                    $sale_pro_percentage = (($total_profit * 100) / $total_sale);
                    $avar_purchase_pro_percentage = (($average_profit * 100) / $average_purchase_price);
                    $avar_sale_pro_percentage = (($average_profit * 100) / $average_sale_price);
                  }
                  


                  $net_total_qty += $total_qty;
                  $net_total_purchase += $total_purchase;
                  $net_total_sale += $total_sale;
                  $net_total_profit += $total_profit;
                  $net_avg_pur_price += $average_purchase_price;
                  $net_avg_sell_price += $average_sale_price;
                  $net_avg_profit += $total_profit;

                @endphp

                <tr>
                    <td class="text-center px-0">{{ ++$keym }}</td>
                    <td class="px-0" >
                      <p style=" font-weight: bold;">
                        @if($datapo->product_view->sub_cat_name == $datapo->product_view->product_name)

                        @else
                          {{ $datapo->product_view->sub_cat_name }} <br>
                        @endif
                      </p>                  

                      <p style="font-weight: bold;">
                        @if($datapo->product_view->name_type == 'Model')
                          Model: {{ $datapo->product->product_name }}
                        @elseif($datapo->product_view->name_type == 'Size')
                          Size: {{ $datapo->product_view->product_name }}
                        @elseif($datapo->product->name_type == 'Capacity')
                          Capacity: {{ $datapo->product_view->product_name }}
                        @else
                          {{ $datapo->product_view->product_name }}
                        @endif
                      </p>

                      @if( $datapo->product_view->category_name == 'Inverter')
                        <p style="font-weight: bold;" >Capacity: {{ $datapo->product_view->sub_cat_name }} </p>
                      @endif

                      @if(strtolower($datapo->product->brand->brand_name) != 'any')
                        <p  style=" font-weight: bold;">
                         Brand:{{ $datapo->product_view->brand_name }}
                        </p>
                      @endif
                    </td>
                    <td class="text-right px-0" >{{ number_format($total_qty,2) }}</td>
                    <td class="text-right px-0" >{{ number_format($total_purchase,2) }}</td>
                    <td class="text-right px-0" >{{ number_format($total_sale,2) }}</td>
                    <td class="text-right px-0" >
                      {{ number_format($total_profit,2) }}<br>
                      P({{ number_format($purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($sale_pro_percentage,2) }}%) </td>
                    <td  class="text-right px-0" >{{ number_format($average_purchase_price,2) }}</td>
                    <td  class="text-right px-0" >{{ number_format($average_sale_price,2) }}</td>
                    <td  class="text-right px-0" >
                      {{ number_format($average_profit,2) }}
                        <br>
                      P({{ number_format($avar_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($avar_sale_pro_percentage,2) }}%)
                    </td>                              
                </tr>

              @endforeach

              @php
                $overallnet_total_qty += $net_total_qty;
                $overallnet_total_purchase += $net_total_purchase;
                $overallnet_total_sale += $net_total_sale;
                $overallnet_total_profit += $net_total_profit;
                $overallnet_avg_pur_price += $net_avg_pur_price;
                $overallnet_avg_sell_price += $net_avg_sell_price;
                $overallnet_avg_profit += $net_avg_profit;

                if ($net_total_profit == 0 || $net_total_purchase == 0 || $net_avg_profit == 0 || $net_avg_sell_price == 0 || $net_avg_pur_price == 0 || $net_total_sale == 0 ) {
                    $net_purchase_pro_percentage = 0;
                    $net_sale_pro_percentage = 0;
                    $net_avar_purchase_pro_percentage = 0;
                    $net_avar_sale_pro_percentage = 0;
                  }else{
                    $net_purchase_pro_percentage = (($net_total_profit * 100) / $net_total_purchase);
                    $net_sale_pro_percentage = (($net_total_profit * 100) / $net_total_sale);
                    $net_avar_purchase_pro_percentage = (($net_avg_profit * 100) / $net_avg_pur_price);
                    $net_avar_sale_pro_percentage = (($net_avg_profit * 100) / $net_avg_sell_price);
                  }

              @endphp

              <tr class="font-weight-bold" >
                <td colspan="2" class="px-0" >Net Total</td>
                <td class="text-right px-0" >{{ number_format($net_total_qty,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_total_purchase,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_total_sale,2) }} </td>              
                <td class="text-right px-0" >
                  {{ number_format($net_total_profit,2) }}<br>
                      P({{ number_format($net_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($net_sale_pro_percentage,2) }}%) </td> 
                </td>

                <td class="text-right px-0" >{{ number_format($net_avg_pur_price,2) }} </td>              
                <td class="text-right px-0" >{{ number_format($net_avg_sell_price,2) }} </td>              
                <td class="text-right px-0" >
                  {{ number_format($net_avg_profit,2) }} <br>
                      P({{ number_format($net_avar_purchase_pro_percentage,2) }}%)  <br>
                      S({{ number_format($net_avar_sale_pro_percentage,2) }}%)
                </td>              
              </tr>             

            @endforeach

            <tr class="font-weight-bold" >
              <td colspan="2" class="px-0" >Net Total</td>
              <td class="text-right px-0" >{{ number_format($overallnet_total_qty,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_purchase,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_sale,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_total_profit,2) }} </td>

              <td class="text-right px-0" >{{ number_format($overallnet_avg_pur_price,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_avg_sell_price,2) }} </td>              
              <td class="text-right px-0" >{{ number_format($overallnet_avg_profit,2) }} </td>              
            </tr>          
          </tbody>
        </table>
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