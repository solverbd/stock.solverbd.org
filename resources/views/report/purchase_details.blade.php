@extends('layouts.master')

@section('title', 'Report | Purchase Details')

@push('css')

    <style>


      .page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .header{        
        width: 100%;
        height: 7cm;
      }

      .content{        
        width: 100%;
        height: 26cm;
        background: ;
              
      }
      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 2.30cm;
      }


      .table td{
        padding: 0;
        border: 1px solid;
      }
      .table td p{
        line-height: 15px;
        margin: 0;
        padding: 0;
        margin-left: 5px;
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
      <h1><i class="fa fa-th-list"></i> Purchase Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.invoice_report') }}">Purchase report</a></li>
      <li class="breadcrumb-item active">Purchase details</li>
    </ul>
   
  </div>
@endsection

@section('content')
  
    <input type="hidden" id="token" value="{{ csrf_token() }}">
    <input type="hidden" id="lot_no" value="{{ $master->lot_no }}">
    <div class="page" >
      <div class="header">
        <div class="banner">
          <div style="display: block; width: 100%">
            <img src="{{ asset('/images/logo/solver_header.jpg') }}" alt="" height="60px" width="210px" style="float: right; margin-left: 10px;" >
            <img src="{{ asset('/images/logo/solver_logo.jpg') }}" alt="" height="60px" width="90px" style="float: right;">
          </div>
          <div style="display: block; float: right; width: 100%;">
            <span style="float: right; margin-right: 35px; font-size: 17px; color: #7f00ffad;">Technology solution</span>
          </div>
        </div>
        <div class="2nd" style="width: 100%; height: 1cm;">
          <div class="2nd-left" style="width: 50%; float: left; font-weight: bold;">
            Date: {{ date('F d, Y') }}
          </div>

          <div class="2nd-right" style="width: 50%; float: right; text-align: right;">
            <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold;">LOT NO: {{$master->lot_no }}</p>           
          </div>
        </div>

        <div style="width: 100%;">
          <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px; text-transform: uppercase;">Supplier Name: {{ $master->supplier->company_name }}</p>
          <div class="address" style="text-transform: uppercase; width: 50%; float: left;">            
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Invoice/PI No</span> 
              <span>: {{ $master->supplier_invoice }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Requisition No</span> 
              <span>: {{ $master->req_no }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Stock in Date</span> 
              <span>: {{ $master->in_stock_date }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Invoice Date</span> 
              <span>: {{ $master->supplier_invoice_date }} </span>
            </p>
            <br>
            
          </div>
          <div class="rig" style="width: 50%; float: left; text-transform: uppercase;">
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">LC No</span> 
              <span>: {{ $master->lc_no }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Fraight Cost</span> 
              <span>: {{ $master->fraight_cost }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">CF Agent</span> 
              <span>: {{ $master->cf_agent }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Currency</span> 
              <span>: {{ $master->currency }} </span>
            </p>
          </div>

          <h6 style="font-weight: bold; text-align: center;">
              <span style="border-bottom: 1px solid;">Purchase</span>
          </h6>
        </div>
          
      </div>

      <div class="content">
        
          <table class="table">
            <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
              <td style="width: 40px; padding: 5px;">SL#</td>
              <td style="padding: 5px;">Description</td>
              <td style="width: 100px; padding: 5px;">Quantity</td>
              <td style="width: 110px; padding: 5px;">Unit Price</td>
              <td style="width: 130px; padding: 5px;">Total Amount</td>
            </tr>
            <tbody style="border: 1px solid;">
              @foreach($details as $key=>$data)
                                     
                <tr class="text-center">                  
                  <td style="width: 40px;" class="align-middle">{{ $key+1 }}</td>
                  <td class="text-left ">
                   @if( $data->product->sub_category->category->category_name == 'Inverter')
                            {{$data->product->sub_category->category->category_name}}<br>
                      @else
                        {{ $data->product->sub_category->sub_cat_name }}
                      @endif
                    </p>
                      <p style="font-size: 14px; font-weight: bold;">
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
                    
                    <p  style="font-size: 14px; font-weight: bold;">
                      {!! $data->product->description !!}
                    </p>
                    
                    @if(strtolower($data->product->brand->brand_name) != 'any')
                    <p  style="font-size: 11px;">
                      Brand: {{ $data->product->brand->brand_name }}
                    </p>
                    @endif
                    
                  </td>
                  <td style="width: 100px;"  class="align-middle"  >{{ $data->qty }} {{ $data->product->product_unit }}</td>
                  <td style="width: 110px;"  class="align-middle" >{{ number_format($data->purchase_price) }}</td>
                  <td style="width: 130px;"  class="align-middle"  >{{ number_format($data->line_total) }}</td>
                </tr>                 
              @endforeach
              <tr>
                <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px;">Total Amount:</td>
                <td style="padding-left: 5px; text-align: center; font-weight: bold " >{{ number_format($master->net_amount) }}</td>
              </tr>
              <tr>
                <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; ">Paid Amount:</td>
                <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($master->paid_amount) }}</td>
              </tr>
              <tr>
                <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; ">Due Amount:</td>
                <td style="padding-left: 5px; text-align: center;  font-weight: bold " >
                  @if($master->due_amount == 0)
                    00
                  @else
                    {{ number_format($master->due_amount) }}
                  @endif
                </td>
              </tr>              
            
            </tbody>
          </table>


      </div>

      <div class="footer" >
        <div class="author" style="margin-top: 15px;">
          <span style="border-top: 1px solid;">Authorized Signature</span>
        </div>
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>


@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->


    <script src="{{ asset('/js/print.min.js')}}"></script>
    
    <script>
      var token = $('#token').val();

      jQuery(document).bind("keyup keydown", function(e){
          if(e.ctrlKey && e.keyCode == 80){
            alert('Please click print button for print');
            return false;
          }
      });

      $(".page").show();
      window.print();

      
      window.onafterprint = function(){
        var lot_no = $('#lot_no').val();
        $.ajax({
          type:'post',
          url:"{{ route('report.print_purchase_count') }}",
          data:{
            'lot_no':lot_no, '_token':token,
          },
          success:function(result){
            
            window.close();
          },
          
        });
          
      }

    </script>

@endpush