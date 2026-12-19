@extends('layouts.master')

@section('title', 'Report | Challan Details')

@push('css')

   <style>


      .page{ 
          width: 21cm;
          height: 37cm;
          padding-right: 0.50cm;
          padding-top: 0.50cm;
          border-radius: 5px;
          background: white;
          box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
          margin: 0 auto;
          padding-left: 2.5cm; 
        }

        .header{ 
          width: 100%;
          max-height: 7.50cm;
        }

        .content{ 
          width: 100%;
          min-height: 27cm;

        }
        .copy_page .content{
          min-height: 29.10cm;
        }
        .footer{ 
          width: 100%;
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
            
          }
        }
    </style>

@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Challan Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.challan_report') }}">Challan report</a></li>
      <li class="breadcrumb-item active">Challan details</li>
    </ul>
    <button type="button" id="btn" class="btn btn-sm btn-primary">
          Print 
    </button>
  </div>
@endsection

@section('content')
    
    @php
      $qty = 0;
      $oqty = 0;
    @endphp
      <input type="hidden" id="token" value="{{ csrf_token() }}" >
      <input type="hidden" id="challan_no" value="{{ $master->challan_no }}" >
<div class="factory_copy">
  <div class="main"> 
    <div class="page">
      <div class="header">
        <div class="banner">
          <div class="div" style="width: 50%; float: left;">
            
          </div>
          <div class="div" style="width: 50%; float: right;">
            <div style="display: block; width: 100%">
              <img src="{{ asset('/images/logo/logo.jpg') }}" alt="" height="80px" width="400px" style="float: right; margin-left: 10px;" >
            </div>
          </div>
          
        </div>
        <div class="2nd" style="width: 100%; height: 1.50cm; font-size: 17px;">
          <div class="2nd-left" style="width: 40%; float: left; font-weight: bold;">
            Date: {{ date('F d, Y') }}
          </div>

          <div class="2nd-right" style="width: 60%; float: right;">
            <div class="factory" style="width: 40%; float: left;">
              <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;" class="copy_name">Payment Slip</span>
            </div>
            <div class="no" style="width: 60%; float: right; ">

              <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
               <span style="width: 100px; display: inline-block; text-align: left;">Payment No</span>: {{ $master->payment_id }}
              </p>
              <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
               <span style="width: 100px; display: inline-block; text-align: left;"> Receipt No</span>: {{ $master->receipt_no }}
              </p>
            </div>
          </div>
        </div>
        <div class="address" style="text-transform: uppercase; font-size: 17px;">
          <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
          <p style="line-height: 16px; margin: 0; padding: 0;">
            {{ $master->supplier->company_name }}
          </p>
          <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ $master->supplier->address }}</p>
          <br>
          <h6 style="font-weight: bold; text-align: center;">
            <span style="border-bottom: 1px solid; font-size: 20px;">Payment Details</span>
          </h6>
        </div>
      </div>

      <div class="content">
        
          <table class="table">
            <tr class="text-center text-capitalize" style="font-size: 17px; font-weight: bold;">
              <td style="width: 40px; padding: 5px;" >SL#</td>
              <td style="padding: 5px;" >Date</td>
              <td style="padding: 5px;" >Lot No</td>
              <td style="padding: 5px;" >Payment</td>
              <td style="padding: 5px;" >Deduct</td>
            </tr>
            <tbody style="border: 1px solid;" class="first_result ttt">
              @foreach ($details as $key => $value)
                <tr>
                  <td>{{ ++$key }}</td>
                  <td>{{ $value->bill->date }}</td>
                  <td>{{ $value->lot_no }}</td>
                  <td class="text-right" >{{ number_format($value->amount,2) }}</td>
                  <td class="text-right" >{{ number_format($value->deduct,2) }}</td>
                </tr>
              @endforeach
              <tr class="font-weight-bold" >
                <td colspan="3" class="text-right" >Total</td>
                <td class="text-right" >{{ number_format($master->amount,2) }}</td>
                <td class="text-right" >{{ number_format($master->deduct,2) }}</td>
              </tr>   
            </tbody>
          </table>

          <div class="terms-condition" style="font-weight: bold; font-size: 17px;">
              1. Payment: {{ $master->payment_type }} <br>
              @if(strtolower($master->payment_type) == 'bank')
                2. Bank: {{ $master->bank }} <br>
                3. Cheque NO: {{ $master->cheque_no }} <br>
                4. Cheque Date: {{ $master->cheque_date }}            
              @endif 

          </div>

          

      </div>

      <div class="footer" >
        <div class="author" style="margin-top: 15px;">
          <div class="prepared" style="width: 45%; float: left;">                   
            <span class="d-block" >
              <img src="{{ asset($master->user->signature) }}" alt="">
            </span>                  
            <span class="d-inline-block" style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span>                
          </div>                 
          <div style="width: 55%; float: right;">                    
            <span class="d-block" >
              <img src="{{ asset($master->checked->signature) }}" alt="">
            </span>                    
            <span class="d-inline-block" style="border-top: 1px solid; text-align: left; font-weight: bold;">CHECKED BY</span>                     
            <span style="border-top: 1px solid; float: right; font-weight: bold; ">RECEIVED BY </span>                 
          </div>
        </div>
        <div class="footer-address" style="width: 100%; float: left;">
        <p style="text-align: center; margin: 0; font-size: 10px; ">Office: House # 01, (2nd Floor) Road # 2/A, Sector # 4, Uttara, Dhaka - 1230, Bangladesh.</p>
        <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>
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


    



      var token = $('#token').val();
      $(".page").show();
      window.print();

      
      window.onafterprint = function(){                  
        window.close();         
      }
      
      
    </script>

@endpush