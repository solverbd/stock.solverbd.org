@extends('layouts.master')

@section('title', 'Approve | Pending Quotation')

@push('css')
    <style>    
    .checked{
      position: fixed;
      right: 10%;
      top: 20px;
      z-index: 999;
    }

    .carousel-control-prev, .carousel-control-next{
      width: 50px; background: black;
    }

      .page{        
        width: 21cm;
        height: auto;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 7cm;
      }

      .content{        
        width: 100%;
        height: auto;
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
    </style>


@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Pending Quotation </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Pending Quotation</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  
  
  <div class="slider-area">
    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        @foreach($master as $key=>$data) 
          <div class="carousel-item @if($key == 0) active @endif " data-interval="10000"> 
            <a href="{{ route('report_approve.quotation_approve',$data->qut_no) }}" class="btn btn-sm btn-primary checked">Approve</a>
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div style="display: block; width: 100%">
                    <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="80px" width="350px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1cm;">
                  <div class="2nd-left" style="width: 50%; float: left; font-weight: bold;">
                    Date: {{ date('F d,Y', strtotime($data->qut_date)) }}
                  </div>

                  <div class="2nd-right" style="width: 50%; float: right; text-align: right;">
                    <p class="font-weight-bold" style="padding: 0; margin: 0; line-height: 18px;">QTY NO: {{$data->qut_no }}</p>           
                  </div>
                </div>
                <div class="address" style="text-transform: uppercase;">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                  <h6 style="line-height: 16px; margin: 0; padding: 0;">{{ $data->factory->company_name }} </h6>
                  <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ $data->factory->location }}</p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">Kind Attn</span> 
                    <span>: {{ $data->attn_person }} </span>
                  </p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">CC </span> 
                    <span>: {{ $data->cc_person }} </span>
                  </p>
                  <br>
                  <h6 style="font-weight: bold; text-align: center;">
                    <span style="border-bottom: 1px solid;">QUOTATION</span>
                  </h6>
                </div>
              </div>
              <div class="content">     
                @if($data->qut_format == 'merge_qty')
                  <table class="table table-bordered">
                    <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                      <td style="width: 40px; padding: 5px;">SL#</td>
                      <td style="padding: 5px;">Description</td>
                      <td style="width: 100px; padding: 5px;">Warranty</td>
                      <td style="width: 100px; padding: 5px;">Quantity</td>
                      <td style="width: 130px; padding: 5px;">Total Amount</td>
                    </tr>
                    <tbody style="border: 1px solid;" >
                      @php 
                        $company_id = Auth::user()->company_id;
                        $details = App\Model\Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $data->qut_no)->get();
                        $user = App\User::where('company_id', $company_id)->where('emp_id', $data->user_id)->first();
                      @endphp 
                      @foreach($details as $key=>$value)                                             
                        <tr class="text-center">                  
                          <td style="width: 40px;" class="align-middle">{{ $key+1 }}</td>
                          <td class="text-left ">
                            <p style="font-size: 14px; font-weight: bold;">
                              @if ( $value->product->category_name == 'Inverter')
                                  {{ $value->product->category_name  }}                        
                              @elseif($value->product->sub_cat_name == $value->product->product_name)                               
                              @else
                                {{ $value->product->sub_cat_name }}
                              @endif
                            </p>                           
                            
                            <p style="font-size: 14px; font-weight: bold;">
                              @if($value->product->name_type == 'Model')
                                Model: {{ $value->product->product_name }}
                              @elseif($value->product->name_type == 'Size')
                                Size: {{ $value->product->product_name }}
                              @elseif($value->product->name_type == 'Capacity')
                                Capacity: {{ $value->product->product_name }}
                              @else
                                {{ $value->product->product_name }}
                              @endif
                            </p> 
                            
                            <div style="font-size: 14px; font-weight: bold;" >
                              {!! $value->product->description !!}
                            </div>

                            <p  style="font-size: 14px; font-weight: bold;">
                              Brand: {{ $value->product->brand_name }}
                            </p>
                            @if($data->qut_type == 'repair_quotation')
                              <p class="font-weight-bold" >Repairing Cost</p>
                            @endif 
                          </td>
                          <td style="width: 100px;">{{ $value->warranty }}</td>
                          @if($key == 0)
                            <td style="width: 100px;"  class="align-middle" rowspan="{{ count($details) }}" >{{ $data->format_qty }}</td>
                            <td style="width: 130px;"  class="align-middle" rowspan="{{ count($details) }}" >{{ number_format($data->total_amount) }}</td>
                          @endif
                        </tr>                
                      @endforeach
                       <tr>
                          <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px;">Total Amount:</td>
                          <td style="padding-left: 5px; text-align: center; font-weight: bold " >{{ number_format($data->total_amount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; ">Discount:</td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($data->discount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; ">
                            @if($data->vat_type == 'vat_and_ait' || $data->vat_type == 'vat_ait' && $data->vat_amount > 0) 
                              VAT and AIT
                            @elseif($data->vat_type == 'ait' && $data->vat_amount > 0) 
                              AIT
                            @else
                              VAT
                            @endif
                              {{ number_format($data->vat,2) }}%:
                           </td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($data->vat_amount) }}</td>
                        </tr>
                        
                        <tr>
                          <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px; ">Grand Amount:</td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold; " >{{ number_format($data->grand_amount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="6" class="text-capitalize font-weight-bold"> In Word: {{ NumConvert::word($data->grand_amount) }} Taka Only</td>
                        </tr>
                    </tbody>
                  </table>
                @else
                  <table class="table table-bordered">
                    <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                      <td style="width: 40px; padding: 5px;">SL#</td>
                      <td style="padding: 5px;">Description</td>
                      <td style="width: 100px; padding: 5px;">Warranty</td>
                      <td style="width: 100px; padding: 5px;">Quantity</td>
                      <td style="width: 110px; padding: 5px;">Unit Price</td>
                      <td style="width: 130px; padding: 5px;">Total Amount</td>
                    </tr>
                    <tbody style="border: 1px solid;" >
                      @php 
                        $company_id = Auth::user()->company_id;
                        $details = App\Model\Quotation_detail::with('product')->where('company_id', $company_id)->where('qut_no', $data->qut_no)->get();
                        $user = App\User::where('company_id', $company_id)->where('emp_id', $data->user_id)->first();
                      @endphp 
                      @foreach($details as $key=>$value)                                             
                        <tr class="text-center">                  
                          <td style="width: 40px;" class="align-middle">{{ $key+1 }}</td>
                          <td class="text-left ">
                            <p style="font-size: 14px; font-weight: bold;">
                              @if ( $value->product->category_name == 'Inverter')
                                  {{ $value->product->category_name  }}                        
                              @elseif($value->product->sub_cat_name == $value->product->product_name)                               
                              @else
                                {{ $value->product->sub_cat_name }}
                              @endif
                            </p>                           
                            
                            <p style="font-size: 14px; font-weight: bold;">
                              @if($value->product->name_type == 'Model')
                                Model: {{ $value->product->product_name }}
                              @elseif($value->product->name_type == 'Size')
                                Size: {{ $value->product->product_name }}
                              @elseif($value->product->name_type == 'Capacity')
                                Capacity: {{ $value->product->product_name }}
                              @else
                                {{ $value->product->product_name }}
                              @endif
                            </p> 
                            
                            <div style="font-size: 14px; font-weight: bold;" >
                              {!! $value->product->description !!}
                            </div>

                            <p  style="font-size: 14px; font-weight: bold;">
                              Brand: {{ $value->product->brand_name }}
                            </p>
                            @if($data->qut_type == 'repair_quotation')
                              <p class="font-weight-bold" >Repairing Cost</p>
                            @endif 
                            
                            
                          </td>
                          <td style="width: 100px;">{{ $value->warranty }}</td>
                          <td style="width: 100px;"  class="align-middle"  >{{ $value->qty }} {{ $value->product->product_unit }}</td>
                          <td style="width: 110px;"  class="align-middle" >{{ number_format($value->unit_price) }}</td>
                          <td style="width: 130px;"  class="align-middle"  >{{ number_format($value->total_price) }}</td>
                        </tr>                
                      @endforeach
                       <tr>
                          <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px;">Total Amount:</td>
                          <td style="padding-left: 5px; text-align: center; font-weight: bold " >{{ number_format($data->total_amount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; ">Discount:</td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($data->discount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; ">
                            @if($data->vat_type == 'vat_and_ait' || $data->vat_type == 'vat_ait' && $data->vat_amount > 0) 
                              VAT and AIT
                            @elseif($data->vat_type == 'ait' && $data->vat_amount > 0) 
                              AIT
                            @else
                              VAT
                            @endif
                              {{ number_format($data->vat,2) }}%:
                           </td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($data->vat_amount) }}</td>
                        </tr>
                        
                        <tr>
                          <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; ">Grand Amount:</td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold; " >{{ number_format($data->grand_amount) }}</td>
                        </tr>
                        <tr>
                          <td colspan="6" class="text-capitalize font-weight-bold"> In Word: {{ NumConvert::word($data->grand_amount) }} Taka Only</td>
                        </tr>
                    </tbody>
                  </table>
                @endif
                <div class="terms-condition">
                  <span style='font-weight: bold; border-bottom: 1px solid; font-size: 17px;'>Terms & Conditions</span> <br>            
                  1. Payment: {{ $data->payment->payment }} <br>           
                  2. Delivery: {{ $data->delivery->delivery }} <br>            
                  3. Offer Validity: 07 days.<br>            
                  4. Account Name: SOLVER<br> 
                  5. Client has to provide its BIN no. <br>   
                  @if($data->vat_type == 'vat_on_total' && $data->vat_amount > 0) 
                      6. Vat Included.
                  @elseif($data->vat_type == 'vat_and_ait' || $data->vat_type == 'vat_ait' && $data->vat_amount > 0) 
                    6. VAT and AIT included. 
                  @endif
                </div>
              </div>

              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">

                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span style=" font-weight: bold;" >{{ $user->name }}</span>

                  </div>
                  
                  <div style="width: 55%; float: right;">
                    <div class="div" style="width: 50%; float: left;">
                      <span style="border-top: 1px solid; text-align: left; font-weight: bold;"> CHECKED BY 
                      </span> <br>
                       <span class="font-weight-bold">{{ $data->checked->first_name }} {{ $data->checked->middle_name }} {{ $data->checked->last_name }}</span>
                    </div>
                    <div class="div" style="width: 50%; float: left;">
                      <span style="border-top: 1px solid; float: right; font-weight: bold;">AUTHORIZED BY </span>
                    </div>                                       
                    

                  </div>
                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </div>

  

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  
  <script>
    
    var token = $('#token').val();
    $('.carousel').carousel({
      interval: false,
    });


  </script>

@endpush