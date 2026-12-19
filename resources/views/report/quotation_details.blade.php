@extends('layouts.master')

@section('title')
  @php
    $factory = $master->factory->company_name;
    $name = explode(' ',trim($factory));
  @endphp
  {{ strtoupper($name[0]) }} Quotation {{ $master->qut_no }}
@endsection

@push('css')

  <style>

  .page{ 
    width: 21cm;
    height: 37cm;
    padding-right: 0.50cm;
    padding-top: 0.50cm;
    border-radius: 5px;
    background: url('/images/logo/backgroundb.jpg');
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    padding-left: 2cm; 
    background-repeat: no-repeat;
    background-position: center;
  }

  .header{ 
    width: 100%;
    max-height: 7.50cm;
  }

  .content{ 
    width: 100%;
    min-height: 24cm;

  }
  .copy_page .content{
    min-height: 29cm;
  }
  .footer{ 
    width: 100%;
  }

  .banner{
    width: 100%;
    border-bottom: 1px solid;
    height: 2.30cm;
  }


  .tablee td{
    padding: 0;
    border: 1px solid;
  }
  .tablee td p{
    line-height: 15px;
    margin: 0;
    padding: 0;
    margin-left: 5px;
  }

  .author{
    width: 100%;
  }

  .name{
    font-size: 12px;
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
      /*background: initial;*/
      
    }
  }
  </style>

@endpush

@section('search')

@endsection

@section('breadcrumb')
<div class="app-title">
<div>
<h1><i class="fa fa-th-list"></i> Quotation Details </h1>
</div>
<ul class="app-breadcrumb breadcrumb">
<li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
<li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('report.quotation_report') }}">Quotation report</a></li>
<li class="breadcrumb-item active">Quotation details</li>
</ul>

</div>
@endsection

@section('content')

  <input type="hidden" id="token" value="{{ csrf_token() }}">
  <input type="hidden" id="qut_no" value="{{ $master->qut_no }}">
  <div class="main"> 
    <div class="page" >
      <div class="header">
        <div class="banner">
          <div class="div" style="width: 50%; float: left;">            
              <img class="mt-2" src="data:image/png;base64,{{ base64_encode($barcode) }}" alt="barcode"    /> <br>
              <p class="font-weight-bold text-center" style="width: 250px; letter-spacing: 12px;">{{ $master->qut_no }}</p>            
          </div>
           <div class="div" style="width: 50%; float: right;">
              <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
          </div>
        </div>
        <div class="qut_master">
          <div class="2nd" style="width: 100%; height: 1cm;">
            <div class="2nd-left" style="width: 50%; float: left; font-weight: bold; font-size: 17px;">
            Date: {{ date('F d,Y', strtotime($master->qut_date)) }}
            </div>

            <div class="2nd-right" style="width: 50%; float: right; text-align: right;">
            <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; font-size: 17px;">QTY NO: {{$master->qut_no }}</p> 
            </div>
          </div>
          <div class="address" style="font-size: 17px;">
            <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
            <h6 style="line-height: 16px; margin: 0; padding: 0;">{{ strtoupper($master->factory->company_name) }} </h6>
            <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ ucwords(strtolower($master->factory->location)) }}</p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
            <span style="width: 90px; display: inline-block;">Kind Attn</span> 
            <span class="text-capitalize" >: {{ ucwords(strtolower($master->factory->attn_name)) }} </span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
            <span style="width: 90px; display: inline-block;">CC </span> 
            <span class="text-capitalize" >: {{ ucwords(strtolower($master->factory->cc_name)) }} </span>
            </p>
            <br>
            <h6 style="font-weight: bold; text-align: center;">
            <span style="border-bottom: 1px solid; font-size: 20px;">QUOTATION</span>
            </h6>
            @if($master->title)
              <h6 style="font-weight: bold; text-align: center;">
                <span style="font-size: 15px;">{{ $master->title }}</span>
              </h6>
            @endif
          </div>
        </div>
      </div>

      <div class="content">
        @if($master->qut_format == 'merge_qty')
          <table class="mt-1 tablee" style="width: 100%;" >
            <tr class="text-center text-capitalize headm" style="font-size: 17px; font-weight: bold;">
              <td style="width: 40px; padding: 5px; border: 1px solid black;">SL#</td>
              <td style="padding: 5px; width: 265px; border: 1px solid black;" >Description</td>
              <td style="width: 100px; padding: 5px; border: 1px solid black;">Warranty</td>
              <td style="width: 100px; padding: 5px; border: 1px solid black;">Quantity</td>
              <td style="width: 130px; padding: 5px; border: 1px solid black;">Total Amount</td>
            </tr>
            <tbody style="border: 1px solid;" class="first_result ttt" ></tbody>
          </table>
        @else  
          <table class="mt-1 tablee" style="width: 100%;" >
            <tr class="text-center text-capitalize headm" style="font-size: 17px; font-weight: bold;">
              <td style="width: 40px; padding: 5px; border: 1px solid black;">SL#</td>
              <td style="padding: 5px; width: 265px; border: 1px solid black;" >Description</td>
              <td style="width: 100px; padding: 5px; border: 1px solid black;">Warranty</td>
              <td style="width: 100px; padding: 5px; border: 1px solid black;">Quantity</td>
              <td style="width: 110px; padding: 5px; border: 1px solid black;">Unit Price</td>
              <td style="width: 130px; padding: 5px; border: 1px solid black;">Total Amount</td>
            </tr>
            <tbody style="border: 1px solid;" class="first_result ttt" ></tbody>
          </table>
        @endif
        <div class="terms-condition" style="font-size: 15px;"></div>
      </div>

      <div class="footer" >
        <div class="author" style="margin-top: 15px; width: 100%;"></div>
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; font-size: 10px; ">ABC SKYRISE, 26 Shahjalal Avenue, 5th Floor, Sector 04. Uttara. Dhaka -1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Tele: +8801847304596, +8801847304597  E-mail: info@solverbd.comm</p>
        </div>
      </div>
    </div>
  </div>

  <div class="copy_page"></div>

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

    var details = @php echo json_encode($details); @endphp;

    $.each(details, function(index, val) {
        var key = parseInt(index) +1;
        @if(count($manual)>0)
          if(val.ml_description == null){
            var description = '';
          }else{
            var description = val.ml_description;
          }

          if(val.ml_brand == null){
            var brand = '';
          }else{
            var brand = 'Brand: '+val.ml_brand;
          }

          if(val.ml_model == null){
            var model = '';
          }else{
            var model = 'Model: '+val.ml_model;
          }

          if(val.ml_origin == null){
            var origin = '';
          }else{
            var origin = 'Country of Origin: '+val.ml_origin;
          }

          if (val.warranty == null) {
            var warranty = '-----';
          }else{
            var warranty = val.warranty;
          }

        @else
          var brand_name = val.brand_name;
          var category_name = val.category_name;
          if(category_name.toLowerCase() == 'inverter'){
            var category = val.category_name;
          }else if(val.sub_cat_name == val.product_name){
            var category = '';
          }else{
            var category = val.sub_cat_name;
          }

          if (val.name_type == 'Model') {
            var product = 'Model: '+val.product_name;
          }else if(val.name_type == 'Size'){
            var product = 'Size: '+val.product_name;
          }else if(val.name_type == 'Capacity'){
            var product = 'Capacity: '+val.product_name;
          }else{
            var product = val.product_name;
          }
          
          if(val.description == null){
            var description = '';
          }else{
            var description = val.description;
          }          
          
          if (val.warranty == null) {
            var warranty = '-----';
          }else{
            var warranty = val.warranty;
          }
          
          if (brand_name.toLowerCase() == 'any') {
            var brand = '';
          }else{
            var brand = 'Brand: '+val.brand_name;
          }
        @endif

        if (parseFloat(val.qty) > 1) {
          var plural = 's';
        }else{
          var plural = '';
        } 

        @if($master->qut_format == 'merge_qty')
          var result = '<tr class="text-center py-2">' 
            +' <td style="width: 40px; border: 1px solid black;" class="align-middle">'+key+'</td> ' 
            +' <td class="text-left font-weight-bold" style=" border: 1px solid black;"> ' 
              +' <p style="font-size: 15px;">'+category+'</p> <p style="font-size: 15px; ">'+product+'</p> ' 
              +' <p style=" font-weight: bold;">'+brand+' </p>'  
              +' <div style="font-size: 15px;">'+description+'</div>' 
              +' <p class="font-weight-bold" >' 
              +'   @if($master->qut_type == 'repair_quotation')REPAIR COST</p>@endif' 
            +' </td> ' 
            +' <td style="width: 100px; border: 1px solid black;" class="align-middle" > '+warranty+' </td> ';
            if (key == 1) {
              result += ' <td style="width: 110px; border: 1px solid black;" rowspan="{{ count($details) }}" class="align-middle text-right" >' 
                +' <span class="mr-3" >{{ $master->format_qty }}</span> ' 
              +' </td> '
              +' <td style="width: 130px; border: 1px solid black;" rowspan="{{ count($details) }}" class="align-middle text-right" >' 
                +' <span class="mr-3" >{{ number_format($master->total_amount) }}</span> ' 
              +' </td> ';
            }
            result += '</tr>';
        @elseif(count($manual)>0)
          var result = '<tr class="text-center py-2"> <td style="width: 40px; border: 1px solid black;" class="align-middle">'+key+'</td> <td class="text-left font-weight-bold" style=" border: 1px solid black;"> <div style="font-size: 15px;">'+description+'</div><p style="font-size: 15px;">'+model+'</p>  <p style="font-size: 15px; ">'+brand+'</p> <p style=" font-weight: bold;">'+origin+' </p> <p><br><p class="font-weight-bold" >@if($master->qut_type == 'repair_quotation')REPAIR COST</p>@endif</td> <td style="width: 100px; border: 1px solid black;" class="align-middle" > '+warranty+' </td> <td style="width: 100px; border: 1px solid black;" class="align-middle" >'+val.qty+' '+val.product_unit+''+plural+' </td> <td style="width: 110px; border: 1px solid black;" class="align-middle text-right" ><span class="mr-3" >'+val.unit_price+'</span> </td> <td style="width: 130px; border: 1px solid black;" class="align-middle text-right" ><span class="mr-3" >'+val.total_price+'</span> </td> </tr> ';
        @else
          var result = '<tr class="text-center py-2"> <td style="width: 40px; border: 1px solid black;" class="align-middle">'+key+'</td> <td class="text-left font-weight-bold" style=" border: 1px solid black;"> <p style="font-size: 15px;">'+category+'</p> <p style="font-size: 15px; ">'+product+'</p> <p style=" font-weight: bold;">'+brand+' </p> <div style="font-size: 15px;">'+description+'</div><br><p class="font-weight-bold" >@if($master->qut_type == 'repair_quotation')REPAIR COST</p>@endif</td> <td style="width: 100px; border: 1px solid black;" class="align-middle" > '+warranty+' </td> <td style="width: 100px; border: 1px solid black;" class="align-middle" >'+val.qty+' '+val.product_unit+''+plural+' </td> <td style="width: 110px; border: 1px solid black;" class="align-middle text-right" ><span class="mr-3" >'+val.unit_price+'</span> </td> <td style="width: 130px; border: 1px solid black;" class="align-middle text-right" ><span class="mr-3" >'+val.total_price+'</span> </td> </tr> ';
        @endif

        var total_page = $('.page').length;

        if (total_page > 1) {
          height = $('.more_result'+total_page).height();
          var maxheight = 1150;
        }else{
          var height = $('.first_result').height();
          var maxheight = 1000;
        }


        if (height > parseInt(maxheight)) {
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .qut_master').html('').removeClass('qut_master');
          $('.copy_page .page').last().addClass('page'+net_page);
          $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
          $('.more_result'+net_page).append(result); 
          $('.copy_page .page'+net_page).removeClass('page'+total_page);
          $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
          $('.copy_page .first_result').html('');
        }else{ 
          if (total_page > 1) {
          $('.more_result'+total_page).append(result);
          $('.copy_page .first_result').html(''); 
          }else{
          $('.first_result').append(result);
          }
        }

    });

    var total_page = $('.page').length; 
    @if($master->qut_format == 'merge_qty')
      var master = '<tr > <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; border: 1px solid black;">Total Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right; border: 1px solid black;" ><span class="mr-3" >{{ number_format($master->total_amount) }}</span></td> </tr> @if($master->discount>0) <tr> <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; border: 1px solid black; ">(-)Discount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right; border: 1px solid black; " ><span class="mr-3" >{{ number_format($master->discount) }}</span></td> </tr>@endif     @if($master->vat_type == 'vat_on_total' || $master->vat_type == 'vat_and_ait' || $master->vat_type == 'vat_ait' || $master->vat_type == 'ait' || $master->vat_type == 'vat7_and_ait3') <tr>       <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right;  border: 1px solid black;">        @if($master->vat_type == 'vat_on_total') VAT {{ $master->vat }}%         @elseif($master->vat_type == 'vat_ait') VAT 5% & AIT 3%         @elseif($master->vat_type == 'ait') AIT {{ $master->vat }}%         @elseif($master->vat_type == 'vat7_and_ait3') VAT 7.50% & AIT 3%          @else VAT & AIT {{ $master->vat }}%         @endif:</td>         <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right;  border: 1px solid black; " ><span class="mr-3" >{{ number_format($master->vat_amount) }}</span></td> </tr>     @endif  <tr> <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px;  border: 1px solid black;">Grand Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right;  border: 1px solid black;" ><span class="mr-3" >{{ number_format($master->grand_amount) }}</span></td> </tr> <tr> <td colspan="6" style=" border: 1px solid black;" class="text-capitalize font-weight-bold"> <p class="ml-1 " style="font-size: 17px; padding: 2px;">In Words: {{ $convert }} Taka Only</p> </td> </tr>'; 
    @else
      var master = '<tr > <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; border: 1px solid black;">Total Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right; border: 1px solid black;" ><span class="mr-3" >{{ number_format($master->total_amount) }}</span></td> </tr> @if($master->discount>0) <tr> <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; border: 1px solid black; ">(-)Discount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right; border: 1px solid black; " ><span class="mr-3" >{{ number_format($master->discount) }}</span></td> </tr>@endif     @if($master->vat_type == 'vat_on_total' || $master->vat_type == 'vat_and_ait' || $master->vat_type == 'vat_ait' || $master->vat_type == 'ait' || $master->vat_type == 'vat7_and_ait3') <tr>       <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right;  border: 1px solid black;">        @if($master->vat_type == 'vat_on_total') VAT {{ $master->vat }}%         @elseif($master->vat_type == 'vat_ait') VAT 5% & AIT 3%         @elseif($master->vat_type == 'ait') AIT {{ $master->vat }}%         @elseif($master->vat_type == 'vat7_and_ait3') VAT 7.50% & AIT 3%          @else VAT & AIT {{ $master->vat }}%         @endif:</td>         <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right;  border: 1px solid black; " ><span class="mr-3" >{{ number_format($master->vat_amount) }}</span></td> </tr>     @endif  <tr> <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px;  border: 1px solid black;">Grand Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right;  border: 1px solid black;" ><span class="mr-3" >{{ number_format($master->grand_amount) }}</span></td> </tr> <tr> <td colspan="6" style=" border: 1px solid black;" class="text-capitalize font-weight-bold"> <p class="ml-1 " style="font-size: 17px; padding: 2px;">In Words: {{ $convert }} Taka Only</p> </td> </tr>'; 
    @endif
     var term = "<span style='font-weight: bold; border-bottom: 1px solid; font-size: 17px;'>Terms & Conditions</span> <br>            1. Payment: {{ $master->payment->payment }} <br>            2. Delivery: {{ $master->delivery->delivery }} <br>            3. Offer Validity: 07 days.<br>            4. Account Name: SOLVER<br> 5. Client has to provide its BIN no. ";
    var author = `<div class="prepared" style="width: 45%; float: left;">                
      <span class="d-block ml-3" ><img src="{{ asset($master->prepared->signature) }}" alt=""></span>  
      <span class="d-inline-block ml-3" style="border-top: 1px solid; font-weight: bold;
       {{ $master->prepared->signature == null? 'margin-top: 80px;': ''  }}  ">PREPARED BY </span><br>
       <span class="font-weight-bold text-uppercase name" >{{ $master->prepared->first_name }} 
        {{ $master->prepared->middle_name }} {{ $master->prepared->last_name }}</span>              </div>   
      <div style="width: 55%; float: right;">                 
      <div style="width:50%; float: left; font-weight: bold;">                                   
      <span class="d-block ml-4" ><img src="{{ asset($master->checked->signature) }}" alt=""></span>                  
      <span class="d-inline-block ml-4" style="border-top: 1px solid; font-weight: bold; {{ $master->checked->signature == null? 'margin-top: 80px;': ''  }} ">CHECKED BY</span><br>
      <span class="font-weight-bold text-uppercase name" >{{ $master->checked->first_name }} {{ $master->checked->middle_name }} {{ $master->checked->last_name }}</span>               </div>                
      <div style="width: 50%; float: right; text-align: right; font-weight: bold;">                            
      <span class="d-block mr-4" >
        @if($master->authorized == 999)
          <img src="{{ asset('/images/signature/upsignature.png') }}" alt=""></span> 
        @else
          <img src="{{ asset($master->author->signature) }}" alt=""></span> 
        @endif
      <span class="d-inline-block mr-4" style="border-top: 1px solid; font-weight: bold; {{ $master->author->signature == null? 'margin-top: 80px;': ''  }}">AUTHORIZED BY</span> <br>
    <span class="font-weight-bold text-uppercase name" >
      @if($master->authorized == 999)
        Obaidur Rashid
      @else
        {{ $master->author->first_name }} {{ $master->author->middle_name }} {{ $master->author->last_name }}
      @endif
    </span>                </div>               </div>`;



  if (total_page > 1) {
      // master total amount
      var height = $('.more_result'+total_page).height();
      var rest_height = 1150 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.more_result'+total_page).append(master);
        $('.copy_page .first_result').html('');
        if ((parseFloat(rest_height) - 125) >= 235) {
          $('.copy_page .page'+total_page+' .terms-condition').html(term);
          $('.copy_page .page'+total_page+' .author').html(author);
          $('.copy_page .page'+total_page+' .content').css('min-height','29.30cm');
        }else{
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .qut_master').html('').removeClass('qut_master');
          $('.copy_page .page').last().addClass('page'+net_page);
          $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
          $('.copy_page .page'+net_page).removeClass('page'+total_page);
          $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
          $('.copy_page .first_result').html('');
          $('.copy_page .table').html('');
          $('.copy_page .first_result').html('');
          $('.copy_page .page'+net_page+' .terms-condition').html(term);
          $('.copy_page .page'+net_page+' .author').html(author);
          $('.copy_page .page'+net_page+' .content').css('min-height','29.30cm');

        }
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .qut_master').html('').removeClass('qut_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.more_result'+net_page).append(master);
        $('.copy_page .first_result').html('');
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author); 
        $('.copy_page .page'+net_page+' .content').css('min-height','29.30cm'); 

      }


  }else{
      /// master total amount
      var height = $('.first_result').height();
      var rest_height = 1000 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.first_result').append(master);
        if ((parseFloat(rest_height) - 125) >= 235) {
          $('.terms-condition').html(term);
          $('.author').html(author);
          $('.content').css('min-height','24.50cm');
        }else{
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .qut_master').html('').removeClass('qut_master');
          $('.copy_page .page').last().addClass('page'+net_page);
          $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
          $('.copy_page .page'+net_page).removeClass('page'+total_page);
          $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
          $('.copy_page .first_result').html('');
          $('.copy_page .table').html('');
          $('.copy_page .first_result').html('');
          $('.copy_page .page'+net_page+' .terms-condition').html(term);
          $('.copy_page .page'+net_page+' .author').html(author);
          $('.copy_page .page'+net_page+' .content').css('min-height','29.30cm');

        }
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .qut_master').html('').removeClass('qut_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.more_result'+net_page).append(master);
        $('.copy_page .first_result').html('');
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author);
        $('.copy_page .page'+net_page+' .content').css('min-height','29.30cm');
      }

  }



  $(".page").show();
  window.print();


  window.onafterprint = function(){
      var qut_no = $('#qut_no').val();
      $.ajax({
       type:'post',
       url:"{{ route('report.print_quotation_count') }}",
       data:{
       'qut_no':qut_no, '_token':token,
       },
       success:function(result){

          window.close();
       },

      });

  }

</script>

@endpush