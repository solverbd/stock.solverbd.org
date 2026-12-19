@extends('layouts.master')

@section('title', 'Check | Pending Requisition')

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
        height: 5.5cm;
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
      <h1><i class="fa fa-th-list"></i> Pending Requisition </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Pending Requisition</li>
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
            <a href="{{ route('report_approve.requisition_approve',$data->req_no) }}" class="btn btn-sm btn-primary checked">Approve</a>
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div style="display: block; width: 100%">
                    <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="80px" width="350px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1cm;">
                  <div class="2nd-left" style="width: 45%; float: left; font-weight: bold; ">
                    Date: {{ date('F d, Y') }}
                  </div>

                  <div class="2nd-right" style="width: 55%; float: right;">
                    <div class="factory" style="width: 50%; float: left;">
                      <span style="border-bottom: 1px solid; font-weight: bold;">REQUISITION</span>
                    </div>
                    <div class="no" style="width: 50%; float: right;">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">REQ No: {{ $data->req_no }}</p>
                      
                    </div>
                  </div>
                </div>
                <div class="address" style="">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">TO, MANAGING DIRECTOR</h6> 
                  
                  <p style="line-height: 16px; margin: 0; padding: 0; ">
                    <span style="width: 125px; display: inline-block;">REQUISITION FOR</span>:
                      <span style="text-transform: uppercase;">{{ $data->factory->company_name }}</span>

                  </p>
                  <p style="margin: 0; padding: 0; line-height: 16px; ">
                    <span style="width: 125px; display: inline-block;">PURPOSE</span>:
                      {{ $data->purpose }}
                 </p>
                  <p style="line-height: 16px; margin: 0; padding: 0; ">
                     <span style="width: 125px; display: inline-block;">P.O. NO</span>:
                     {{ $data->work_order_no }}
                  </p>
                </div>
              </div>


              <div class="content">
                
                  <table class="table table-bordered">
                    <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                      <td style="width: 40px; padding: 5px; ">SL#</td>
                      <td style="padding: 5px;" >Description</td>
                      <td style="width: 50px; padding: 5px; ">Quantity</td>
                      <td style="width: 110px; padding: 5px; ">Unit Price</td>
                      <td style="width: 130px; padding: 5px; ">Total Amount</td>
                      <td style="width: 130px; padding: 5px; ">Sale Price</td>
                    </tr>
                    <tbody style="border: 1px solid;" >
                      @php 
                        $company_id = Auth::user()->company_id;
                        $details = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no', $data->req_no)->get();
                        $user = App\User::where('company_id', $company_id)->where('emp_id', $data->user_id)->first();
                      @endphp 

                      @foreach($details as $key=>$value)
                                             
                        <tr class="text-center">                  
                          <td style="width: 40px;" class="align-middle" >{{ $key+1 }}</td>
                          <td class="text-left ">
                            <p style="font-size: 14px; font-weight: bold;">
                             @if ($value->product->sub_category->category->category_name == 'Inverter')
                                  {{ $value->product->sub_category->category->category_name  }}                        
                              @elseif($value->product->sub_category->sub_cat_name == $value->product->product_name) 
                              
                              @else
                                {{ $value->product->sub_category->sub_cat_name }}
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
                            <p  style="font-size: 14px; font-weight: bold;">
                              {!! $value->product->description !!}
                            </p> 
                            <p  style="font-size: 11px;">
                              Brand: {{ $value->product->brand->brand_name }}
                            </p>
                          </td>
                          <td style="width: 50px;" class="align-middle" >{{ $value->qty }}</td>
                          <td style="width: 110px;" class="align-middle" >{{ number_format($value->unit_price) }}</td>
                          <td style="width: 130px;" class="align-middle" >{{ number_format($value->total_price) }}</td>
                          @if($key == 0)
                            <td rowspan="{{ count($details) }}" class="align-middle" >{{ number_format($data->sales_price) }}</td>
                          @endif
                        </tr>                
                      @endforeach

                      <tr>
                          <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px;">Total Amount:</td>
                          <td style="padding-left: 5px; text-align: center; font-weight: bold " >{{ number_format($data->purchase_price) }}</td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; ">Minimum Sale Amount:</td>
                          <td style="padding-left: 5px; text-align: center;  font-weight: bold " >{{ number_format($data->sales_price) }}</td>

                      </tr>
                    </tbody>
                  </table>
                  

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
                       <span class="font-weight-bold">{{ $data->checked->first_name }} {{ $data->checked->middle_name }} {{ $data->checked->last_name }} </span>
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