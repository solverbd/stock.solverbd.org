@extends('layouts.master')

@section('title', 'Approve | Pending Bill')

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
        height: 7.5cm;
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
      <h1><i class="fa fa-th-list"></i> Pending Bill </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Pending Bill</li>
    </ul>
  </div>
@endsection

@section('content')  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <div class="slider-area">    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        @foreach($bills as $key=>$bill)  
          <div class="carousel-item @if($key == 0) active @endif " data-interval="10000">             
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div class="align-middle" style="display: block; width: 100%; ">
                    <p class="p-1 m-0 font-weight-bold text-white d-inline-flex bg-primary" >
                      @if($bill->bill_type == 'advanced_bill')
                        N. B: Advanced New Bill.
                      @elseif($bill->bill_type == 'backup_purpose')
                        N. B: Backup Purpose Challan(Returnable).
                      @elseif($bill->bill_type == 'gift_purpose_bill')                          
                        N. B: Gift Purpose Challan.
                      @elseif($bill->bill_type == 'new_bill')
                        N. B: Bill Purpose.
                      @elseif($bill->bill_type == 'repair_bill')
                        N. B: Repair Purpose Bill.
                      @elseif($bill->bill_type == 'repair_warranty_purpose_bill')
                        N. B: Repair warranty Purpose challan.                                
                      @elseif($bill->bill_type == 'return_purpose_bill')
                        N. B: Return Purpose Challan.
                      @elseif($bill->bill_type == 'software_setup_purpose')                          
                        N. B: Software Setup Purpose Bill.
                      @elseif($bill->bill_type == 'test_purpose_bill')                          
                        N. B: Test Purpose Challan.
                      @elseif($bill->bill_type == 'warranty_purpose_bill')                          
                        N. B: Warranty Purpose Challan.
                      @elseif($bill->bill_type == 'warranty_purpose_replacement')                          
                        N. B: Warranty Purpose Replacement Challan.
                      @elseif($bill->bill_type == 'return_to_supplier')                          
                        N. B: Product Return To Supplier Challan.
                      @else
                        N. B: Bill Purpose.
                      @endif
                    </p>
                    <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1.50cm;">
                  <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                    Bill Date: {{ date('F d, Y', strtotime($bill->bill_date)) }}
                  </div>
                  <div class="2nd-right" style="width: 55%; float: right;">
                    <div class="factory" style="width: 50%; float: left;">
                      <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;">Customer Copy</span>
                    </div>
                    <div class="no" style="width: 50%; float: right; ">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Bill No</span>: {{ $bill->bill_no }}
                      </p>
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        @php
                          $challanArray = $bill->challan->toArray();
                          $challanNos = array_column($challanArray,'challan_no');
                        @endphp   
                       <span style="width: 75px; display: inline-block; font-weight: bold;">Challan No</span>: {{ implode(', ',$challanNos) }}
                      </p> 
                    </div>
                  </div>
                </div>
                <div class="address" style="text-transform: uppercase;">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                  <h6 style="line-height: 16px; margin: 0; padding: 0;">{{ $bill->factory->company_name }} </h6>
                  <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ $bill->factory->location }}</p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">Kind Attn</span> 
                    <span>: {{ $bill->factory->attn_name }}</span>
                  </p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">CC </span> 
                    <span>: {{ $bill->factory->cc_name }}</span>
                  </p>                  
                  <h6 style="font-weight: bold; text-align: center;">
                    <span style="border-bottom: 1px solid;">Bill</span>
                  </h6>
                </div>
              </div>
              <div class="content">
                <table class="table table-bordered">
                  <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                    <td style="width: 40px; padding: 5px;" >SL#</td>
                    <td style="padding: 5px;" >Description</td>
                    <td style="width: 100px; padding: 5px;" >Warranty</td>
                    <td style="width: 100px; padding: 5px;" >Quantity</td>
                    <td style="width: 110px; padding: 5px;" >Unit Price({{ $bill->currency_info->currency }})</td>
                    <td style="width: 130px; padding: 5px;" >Total Amount({{ $bill->currency_info->currency }})</td>
                  </tr>
                  <tbody style="border: 1px solid;" >
                    @foreach($bill->products as $key=>$value)
                      @php
                        $serials = App\Model\Bill_product_serial::where('company_id', Auth::user()->company_id)->where('bill_no', $value->bill_no)->where('product_id', $value->product_id)->get();
                      @endphp
                      <tr class="text-center">                  
                        <td style="width: 40px;" class="align-middle" >{{ ++$key }}</td>
                        <td class="text-left ">
                          <p style="font-size: 14px; font-weight: bold;">
                            @if( $value->category_name == 'Inverter')
                              {{$value->category_name}}<br>
                            @elseif($value->sub_cat_name == $value->product_name)

                            @else
                              {{ $value->sub_cat_name }} <br>
                            @endif
                          </p>
                          <p style="font-size: 14px; font-weight: bold;">
                            @if($value->name_type == 'Model')
                              Model: {{ $value->product_name }}
                            @elseif($value->name_type == 'Size')
                              Size: {{ $value->product_name }}
                            @elseif($value->name_type == 'Capacity')
                              Capacity: {{ $value->product_name }}
                            @else
                              {{ $value->product->product_name }}
                            @endif
                          </p>                    
                          <div  style="font-size: 14px; font-weight: bold;">
                            {!! $value->description !!}
                          </div> 
                          @foreach($serials as $serial)
                            @if($serial->product_sl != 'S0')
                              <p class="font-weight-bold">Serial: {{ $serial->product_sl }}</p>
                            @endif
                          @endforeach
                          <p  style="font-size: 11px;">
                            Brand: {{ $value->brand_name }}
                          </p>
                          @if($bill->bill_type == 'repair_bill')                    
                           <p  style="font-size: 14px; font-weight: bold;">
                            Repair Cost
                          </p>
                          @endif
                        </td>
                        <td style="width: 50px;">{{ $value->warranty }}</td>
                        <td style="width: 50px;" class="align-middle" >{{ $value->qty }}</td>
                        <td style="width: 110px;" class="align-middle" >{{ number_format($value->unit_price,2) }}</td>
                        <td style="width: 130px;" class="align-middle" >{{ number_format($value->unit_price * $value->qty,2) }}</td>
                      </tr>               
                    @endforeach
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Amount:</td>
                      <td style="text-align-last: center; font-weight: bold;" >{{ number_format($bill->total_amount + $bill->discount,2) }}</td>
                    </tr>
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Discount:</td>
                      <td style="text-align-last: center; font-weight: bold;" >{{ number_format($bill->discount,2) }}</td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-capitalize" style="padding-right: 5px; text-align: right; font-weight: bold;">{{ strtolower(str_replace("_", " ", $bill->vat_type)) }} {{ number_format($bill->vat,2) }}%:</td>
                      <td style="text-align-last: center; font-weight: bold;" >{{ number_format($bill->vat_amount,2) }}</td>
                    </tr>
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Grand Amount:</td>
                      <td style="text-align-last: center; font-weight: bold;" >{{ number_format($bill->grand_amount,2) }}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-bold text-capitalize" colspan="6">In Word: {{  NumConvert::word($bill->grand_amount) }} {{ $bill->currency_info->currency }}</td>
                    </tr>
                  </tbody>
                </table>
                <div class="terms-condition">
                  <span style="font-weight: bold; border-bottom: 1px solid;">Terms & Conditions</span> <br>
                  1. Payment: {{ $bill->payment->payment }} <br>            
                  2. Delivery: {{ $bill->delivery->delivery }} <br>            
                  3. If deduct any amount for VAT or TAX purpose, please attach the vat or tax copy with bill.<br>
                  4. Account Name: SOLVER<br> 
                  5. Client has to provide its BIN no. <br> 
                  @if($bill->vat_amount > 0) 
                    6. VAT included.
                  @endif
                </div>  
              </div>
              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span class="text-capitalize fw-bold" >{{ $bill->prepared->first_name }} {{ $bill->prepared->last_name }}</span>
                  </div>                  
                  <div style="width: 55%; float: right;">                  
                    <span style=" text-align: left; font-weight: bold;"> 
                        <span style="border-top: 1px solid;" >CHECKED BY</span> <br>
                      {{ $bill->checked->first_name }} {{ $bill->checked->last_name }}
                    </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">AUTHORIZED BY </span>                  
                  </div>                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                  <a href="{{ route('report_approve.bill_approve',$bill->bill_no) }}" class="btn btn-sm btn-primary d-block mt-3">Approve</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
        @foreach($challans as $key=>$challan)   
          <div class="carousel-item {{ count($bills)>0? '':(($key==0)? 'active':'') }} " data-interval="10000">            
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div class="align-middle" style="display: block; width: 100%; ">
                    <p class="p-1 m-0 font-weight-bold text-white d-inline-flex bg-primary" >
                      @if($challan->challan_type == 'advanced_bill')
                        N. B: Advanced New Challan.
                      @elseif($challan->challan_type == 'backup_purpose')
                        N. B: Backup Purpose Challan(Returnable).
                      @elseif($challan->challan_type == 'gift_purpose_bill')                          
                        N. B: Gift Purpose Challan.
                      @elseif($challan->challan_type == 'new_bill')
                        N. B: Bill Purpose.
                      @elseif($challan->challan_type == 'repair_bill')
                        N. B: Repair Purpose Challan.
                      @elseif($challan->challan_type == 'repair_warranty_purpose_bill')
                        N. B: Repair warranty Purpose challan.                                
                      @elseif($challan->challan_type == 'return_purpose_bill')
                        N. B: Return Purpose Challan.
                      @elseif($challan->challan_type == 'software_setup_purpose')                          
                        N. B: Software Setup Purpose Challan.
                      @elseif($challan->challan_type == 'test_purpose_bill')                          
                        N. B: Test Purpose Challan.
                      @elseif($challan->challan_type == 'warranty_purpose_bill')                          
                        N. B: Warranty Purpose Challan.
                      @elseif($challan->challan_type == 'warranty_purpose_replacement')                          
                        N. B: Warranty Purpose Replacement Challan.
                      @elseif($challan->challan_type == 'return_to_supplier')                          
                        N. B: Product Return To Supplier Challan.
                      @else
                        N. B: Bill Purpose.
                      @endif
                    </p>
                    <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1.50cm;">
                  <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                    Challan Date: {{ date('F d, Y', strtotime($challan->challan_date)) }}
                  </div>
                  <div class="2nd-right" style="width: 55%; float: right;">
                    <div class="factory" style="width: 50%; float: left;">
                      <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;">Customer Copy</span>
                    </div>
                    <div class="no" style="width: 50%; float: right; ">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Challan No</span>: {{ $challan->challan_no }}
                      </p>
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Bill No</span>: {{ $challan->bill_no }}
                      </p> 
                    </div>
                  </div>
                </div>
                <div class="address" style="text-transform: uppercase;">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                  <h6 style="line-height: 16px; margin: 0; padding: 0;">{{ $challan->factory->company_name }} </h6>
                  <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ $challan->factory->location }}</p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">Kind Attn</span> 
                    <span>: {{ $challan->factory->attn_name }}</span>
                  </p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">CC </span> 
                    <span>: {{ $challan->factory->cc_name }}</span>
                  </p>                  
                  <h6 style="font-weight: bold; text-align: center;">
                    <span style="border-bottom: 1px solid;">Challan</span>
                  </h6>
                </div>
              </div>
              <div class="content">
                <table class="table table-bordered">
                  <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                    <td style="width: 40px; padding: 5px;" >SL#</td>
                    <td style="padding: 5px;" >Description</td>
                    <td style="width: 100px; padding: 5px;" >Brand</td>
                    <td style="width: 100px; padding: 5px;" >Warranty</td>
                    <td style="width: 100px; padding: 5px;" >Quantity</td>
                  </tr>
                  <tbody style="border: 1px solid;" >
                    @foreach($challan->products as $key=>$value)
                      @php
                        $serials = App\Model\Bill_product_serial::where('company_id', Auth::user()->company_id)->where('challan_no', $value->challan_no)->where('product_id', $value->product_id)->get();
                      @endphp
                      <tr class="text-center">                  
                        <td style="width: 40px;" class="align-middle" >{{ ++$key }}</td>
                        <td class="text-left ">
                          <p style="font-size: 14px; font-weight: bold;">
                            @if( $value->category_name == 'Inverter')
                              {{$value->category_name}}<br>
                            @elseif($value->sub_cat_name == $value->product_name)

                            @else
                              {{ $value->sub_cat_name }} <br>
                            @endif
                          </p>
                          <p style="font-size: 14px; font-weight: bold;">
                            @if($value->name_type == 'Model')
                              Model: {{ $value->product_name }}
                            @elseif($value->name_type == 'Size')
                              Size: {{ $value->product_name }}
                            @elseif($value->name_type == 'Capacity')
                              Capacity: {{ $value->product_name }}
                            @else
                              {{ $value->product->product_name }}
                            @endif
                          </p>                    
                          <div  style="font-size: 14px; font-weight: bold;">
                            {!! $value->description !!}
                          </div> 
                          @foreach($serials as $serial)
                            @if($serial->product_sl != 'S0')
                              <p class="font-weight-bold">Serial: {{ $serial->product_sl }}</p>
                            @endif
                          @endforeach
                          @if($challan->bill_type == 'repair_bill')                    
                           <p  style="font-size: 14px; font-weight: bold;">
                            Repair Cost
                          </p>
                          @endif
                        </td>
                        <td style="width: 50px;">{{ $value->brand_name }}</td>
                        <td style="width: 50px;">{{ $value->warranty }}</td>
                        <td style="width: 50px;" class="align-middle" >{{ $value->qty }}</td>
                      </tr>               
                    @endforeach
                  </tbody>
                </table> 
              </div>
              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span class="text-capitalize fw-bold" >{{ $challan->prepared->first_name }} {{ $challan->prepared->last_name }}</span>
                  </div>                  
                  <div style="width: 55%; float: right;">                  
                    <span style="text-align: left; font-weight: bold;"> 
                        <span style="border-top: 1px solid;" >CHECKED BY</span> <br>
                      {{ $challan->checked->first_name }} {{ $challan->checked->last_name }}
                    </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">AUTHORIZED BY </span>                  
                  </div>                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                  <a href="{{ route('report_approve.challan_approve',$challan->challan_no) }}" class="btn btn-sm btn-primary d-block mt-3">Approve</a>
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