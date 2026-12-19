@extends('layouts.master')

@section('title', 'Report | Others Spare Parts Report Print')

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
      <h1><i class="fa fa-th-list"></i> Others Spare Parts Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.bill_report') }}">Stock report</a></li>
      <li class="breadcrumb-item active">Others Spare Parts Report Print</li>
    </ul>
   
  </div>
@endsection

@section('content')
    @php
      $net_total_purchase = 0;
      $net_total_qty = 0;
      $net_total_bill = 0;
      $net_total_discount = 0;
      $net_total_vat = 0;
      $net_vat_deduct = 0;
      $net_bad_debt = 0;
      $net_total_received = 0;
      $net_total_due = 0;
      $net_total_sale = 0;
      $net_total_profit = 0;
    @endphp

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Others Spare Parts Sales Report</span>
        </h2>
        <h6 class="text-right" >Report Print Date: {{ date('F d, Y') }}</h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center" >Month</th>              
            <th class="align-middle text-center" >Total Sell Item</th>
            <th class="align-middle text-center" >Total Purchase Amount</th>
            <th class="align-middle text-center" >Total Sale Amount</th>   
            <th class="align-middle text-center" >Total Vat Deduct</th>   
            <th class="align-middle text-center" >Total Bad debt</th>   
            <th class="align-middle text-center" >Total Received</th>   
            <th class="align-middle text-center" >Total Due</th>   
            <th class="align-middle text-center" >Total Profit</th>   
          </thead>
          <tbody class="all_data">
            @foreach($bill as $ky=>$data)            
              @php
                $total_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('qty');
                $return_qty = App\Model\Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('qty');

                $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('total_actual_price');
                
                $return_purchase = App\Model\Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('actual_price');

                $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('total_sell_price');

                $return_sale = App\Model\Product_sale_return_view::where('company_id', $company_id)->where('bill_month_date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('sell_price');

                // $total_discount = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->sum('discount');

                // $total_vat = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->sum('vat_amount');

                $vat_deduct = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('vat_deduct');

                $bad_debt = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('bad_debt');

                $total_received = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('paid_amount');

                $total_due = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'new_bill')->where(function ($query) {
                    $query->where('brand_id', '!=', '103')
                        ->where('brand_id', '!=', '159')
                        ->where('brand_id', '!=', '100')
                        ->where('brand_id', '!=', '101');
                })->sum('due_amount');

                // $total_sale = ($total_bill - $total_vat);
                $total_qty = $total_qty - $return_qty;
                $total_sale = $total_sale - $return_sale;
                $total_purchase = $total_purchase - $return_purchase;

                $total_profit = ($total_sale - $total_purchase);

                $net_total_purchase += $total_purchase;
                $net_total_qty += $total_qty;
                // $net_total_bill += $total_bill;
                // $net_total_discount += $total_discount;
                // $net_total_vat += $total_vat;
                $net_vat_deduct += $vat_deduct;
                $net_bad_debt += $bad_debt;
                $net_total_received += $total_received;
                $net_total_due += $total_due;
                $net_total_sale += $total_sale;
                $net_total_profit += $total_profit;

              @endphp
              <tr>
                  <td class="text-center">{{ $data->created_at->format('F, Y') }}</td>
                  <td class="text-right" >{{ number_format($total_qty) }}</td>
                  <td class="text-right" >{{ number_format($total_purchase,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_sale,2) }}</td>
                  <td  class="text-right" >{{ number_format($vat_deduct,2) }}</td>
                  <td  class="text-right" >{{ number_format($bad_debt,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_received,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_due,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_profit,2) }}</td>               
              </tr>
                        
            @endforeach 
            <tr class="font-weight-bold" >
              <td colspan="1" >Net Total</td>
              <td class="text-right" >{{ number_format($net_total_qty) }} </td>
              <td class="text-right" >{{ number_format($net_total_purchase,2) }} </td>
              <td class="text-right" >{{ number_format($net_total_sale,2) }} </td>
              <td class="text-right" >{{ number_format($net_vat_deduct,2) }} </td>
              <td class="text-right" >{{ number_format($net_bad_debt,2) }} </td>
              <td class="text-right" >{{ number_format($net_total_received,2) }} </td>
              <td class="text-right" >{{ number_format($net_total_due,2) }} </td>
              <td class="text-right" >{{ number_format($net_total_profit,2) }} </td>
            </tr>          
          </tbody>
        </table>
      </div>
    </div>


  {{--   <div class="page">
      <div class="col-md-12" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Spare Parts Repair Report</span>
        </h2>
        <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center" >Month</th>              
            <th class="align-middle text-center" >Total Item</th>
            <th class="align-middle text-center" >Total Bill Amount</th>
            <th class="align-middle text-center" >Total Sale Amount</th>
            <th class="align-middle text-center" >Total Discount</th>   
            <th class="align-middle text-center" >Total Vat Deduct</th>   
            <th class="align-middle text-center" >Total Bad debt</th>   
            <th class="align-middle text-center" >Total Received</th>   
            <th class="align-middle text-center" >Total Due</th>   
            <th class="align-middle text-center" >Total Profit</th>   
          </thead>
          <tbody class="all_data">
            @foreach($repair_bill as $ky=>$data)            
              @php
                $total_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('qty');

                $total_bill = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('grand_amount');


                $total_discount = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('discount');

                $total_vat = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('vat_amount');

                $vat_deduct = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('vat_deduct');

                $bad_debt = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('bad_debt');

                $total_received = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('paid_amount');

                $total_due = App\Model\Bill_master::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('due_amount');

                $total_cost = App\Model\Product_sale_view::where('company_id', $company_id)->where('date', $data->date)->where('bill_type', 'repair_bill')->sum('bill_purchase_price');

                $total_sale = ($total_bill - $total_vat);
                $total_profit = ($total_sale - ($total_cost + $bad_debt));

                $rnet_total_qty += $total_qty;
                $rnet_total_bill += $total_bill;
                $rnet_total_discount += $total_discount;
                $rnet_total_vat += $total_vat;
                $rnet_vat_deduct += $vat_deduct;
                $rnet_bad_debt += $bad_debt;
                $rnet_total_received += $total_received;
                $rnet_total_due += $total_due;
                $rnet_total_sale += $total_sale;
                $rnet_total_profit += $total_profit;
              @endphp
              <tr>
                  <td>{{ $data->created_at->format('F, Y') }}</td>
                  <td class="text-right" >{{ $total_qty }}</td>
                  <td class="text-right" >{{ number_format($total_bill,2) }}</td>
                  
                  <td  class="text-right" >{{ number_format($total_sale,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_discount,2) }}</td>
                  <td  class="text-right" >{{ number_format($vat_deduct,2) }}</td>
                  <td  class="text-right" >{{ number_format($bad_debt,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_received,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_due,2) }}</td>
                  <td  class="text-right" >{{ number_format($total_profit,2) }}</td>                
              </tr>
                        
            @endforeach 
            <tr class="font-weight-bold" >
              <td colspan="1" >Net Total</td>
              <td class="text-right" >{{ number_format($rnet_total_qty) }} </td>
              <td class="text-right" >{{ number_format($rnet_total_bill,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_total_sale,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_total_discount,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_vat_deduct,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_bad_debt,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_total_received,2) }} </td>
              <td class="text-right" >{{ number_format($rnet_total_due,2) }} </td>
              <td>{{ number_format($rnet_total_profit,2) }}</td>
            </tr>          
          </tbody>
        </table>
      </div>
    </div> --}}
    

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