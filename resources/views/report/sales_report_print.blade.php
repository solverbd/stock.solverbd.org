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
        <span style="border-bottom: 1px solid" >Sales Report</span>
      </h2>
      <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>

      <table class="table table-hover table-bordered   ">
        <thead class="text-center" >       
          <th>Date</th>              
          <th>Bill</th>
          <th>Factory</th>
          <th>Details</th>
            
          <th>Discount</th>   
          <th>Grand Amount</th>   
          <th>Due Amount</th>   
          <th>Remark</th>   
        </thead>
        <tbody class="all_data">
          @foreach($bill as $ky=>$bdata)

            <tr>
                <td  >{{ $bdata->bill_date }}</td>
                <td  >{{ $bdata->bill_no }}</td>
                <td  >{{ $bdata->factory->company_name }}</td>
                <td>
                 
                    @foreach($bdata->details as $keyd=>$value)
                      @php
                        $return = App\Model\Product_sale_return_view::where('company_id', Auth::user()->company_id)->where('bill_no',$value->bill_no)->where('product_id',$value->product_id)->first();
                        if (isset($return)) {
                          $return_qty = $return->qty;
                          $return_amount = $return_qty * $value->unit_price;
                        }else{
                          $return_qty = 0;
                          $return_amount = 0;
                        }
                        
                      @endphp
                            <span class="d-block" >
                                @if ( $value->product->sub_category->category->category_name == 'Inverter') 
                                  {{$value->product->sub_category->category->category_name}}                          
                                @elseif($value->product->sub_category->sub_cat_name == $value->product->product_name)                       
                                @else
                                    {{$value->product->sub_category->sub_cat_name}}
                                @endif

                            </span>

                                <span class="d-block">

                                @if( $value->product->name_type == 'Model')
                                      Model: {{$value->product->product_name}}
                                @elseif( $value->product->name_type == 'Size')
                                  Size: {{$value->product->product_name}}
                                @elseif( $value->product->name_type == 'Capacity')
                                  Capacity: {{$value->product->product_name}}
                                @else
                                  {{$value->product->product_name}}
                                @endif
                              </span>


                              <span class="ml-5 d-inline-block" >{{ ($value->qty - $return_qty) }} {{$value->product->product_unit}}</span>
                              <span class="ml-5 d-inline-block" >{{ $value->unit_price }} tk</span>
                        
                    @endforeach
                  
                </td>
                
                <td  class="text-right" >{{ number_format($bdata->discount) }}</td>
                <td  class="text-right" >{{ number_format($bdata->grand_amount - $return_amount) }}</td>
                <td  class="text-right" >{{ number_format($bdata->due_amount - $return_amount) }}</td>
                <td  class="text-right" >{{ $bdata->note }}</td>
                
            </tr>           
          @endforeach 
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

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

@endpush