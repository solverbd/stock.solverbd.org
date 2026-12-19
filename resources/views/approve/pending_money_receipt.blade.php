@extends('layouts.master')

@section('title', 'Approve | Money Received')

@push('css')
    <style>
    
    .checked{
      position: fixed;
      right: 10%;
      top: 20px;
      z-index: 999;
    }

    .carousel-control-prev, .carousel-control-next{
      width: 25px; background: black;
    }

      .page{        
        max-width: 24cm;
        min-height: 37cm;
        padding: .50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 6.5cm;
      }

      .content{        
        width: 100%;
        min-height: 25cm;
        background: ;              
      }

      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 1.8cm;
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
      <h1><i class="fa fa-th-list"></i> Pending Money Received </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Pending Money Received</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  
  
  <div class="slider-area">
    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">

        @foreach($master as $key=>$data) 
          @php
            $distribution = App\Model\Money_receipt_distribution::where('company_id',Auth::user()->company_id)->where('receipt_no',$data->receipt_no)->first();
            $distribution_other = App\Model\Money_receipt_distribution_other::with('bank','mobile')->where('company_id',Auth::user()->company_id)->where('receipt_no',$data->receipt_no)->get();
          @endphp
          <div class="carousel-item @if($key == 0) active @endif " data-interval="10000"> 
            {{-- <a href="{{ route('report_approve.money-receipt-approve',$data->receipt_no) }}" class="btn btn-sm btn-primary checked">Checked</a> --}}
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="{{ asset('/images/logo/logo.jpg') }}" alt="solver logo" height="60px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                    <div style="display: block; float: right; width: 100%;">
                     
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.70cm;">
                    <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                      Payment Date: {{ date('F d, Y', strtotime($data->receipt_date)) }}
                      <br>
                      Entry Date: {{ $data->created_at->format('F d, Y') }} <br>
                      @if(isset($distribution))
                        Updated Date: {{ $data->updated_at->format('F d, Y') }}
                      @endif
                    </div>

                    <div class="2nd-right" style="width: 55%; float: right; text-align: right;">
                      
                        <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                         <span style="width: 130px; display: inline-block; font-weight: bold;">Money Receipt NO</span>: {{ $data->receipt_no }}
                        </p>
                    </div>
                  </div>
                  <div class="address" >
                    <h6 class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0; ">From,</h6>
                    <h6  class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0;">{{ $data->factory->company_name }} </h6>
                    <p class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: {{ $data->factory->location }}</p>
                    <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Purpose: {{ $data->purpose }}</p>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">Bill</span>
                    </h6>
                  </div>
              </div>


              <div class="content">                
                <table class="table table-bordered table-responsive">
                  <tr class="text-center text-capitalize font-weight-bold" >
                   <td  class="align-middle" style="width: 40px; padding: 5px;" >SL</td>
                    <td class="align-middle"  style="width: 180px; padding: 5px;" >Bill</td>
                    <td class="align-middle"  style="width: 100px; padding: 5px;" >Bill Amount</td>
                    <td class="align-middle"  style="width: 100px; padding: 5px;" >Due Amount</td>
                    <td class="align-middle" style="width: 110px; padding: 5px;" >Deduct</td>
                    <td class="align-middle" style="width: 110px; padding: 5px;" >Previous Paid Amount</td>
                    <td style="width: 130px; padding: 5px;" >Payment Amount</td>
                    <td class="align-middle"  style="width: 130px; padding: 5px;" >Remaing Due</td>
                  </tr>
                  <tbody style="border: 1px solid;" >                      
                    @if(count($data->details)>0)
                      @foreach($data->details as $key=>$value)
                        @php
                          $company_id = Auth::user()->company_id;
                          $bill = App\Model\Bill_master::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                          if (!$bill) {
                            $bill = App\Model\Old_bill::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                            $date = date('d-m-Y', strtotime($bill->date));
                          }else{
                            $date = date('d-m-Y', strtotime($bill->bill_date));
                          }
                          $net_due = ($bill->due_amount - ($value->amount + $value->vat_deduct + $value->bad_debt));
                          
                        @endphp

                        <tr >                  
                          <td style="width: 40px;" class="align-middle text-center" >{{ ++$key }}</td>                         
                          <td style="width: 50px;">
                            Bill: {{ $value->bill_no }} <br>
                            Date: {{ $date }}
                          </td>
                          <td style="width: 110px;" class="align-middle text-right pr-1" >{{ number_format($bill->grand_amount,2) }}</td>
                          <td style="width: 110px;" class="align-middle text-right pr-1" >{{ number_format($bill->due_amount,2) }}</td>                          
                          <td style="width: 130px;" class="align-middle" >
                            Vat: {{ number_format($value->vat_deduct,2) }} <br>
                            Bad Debt: {{ number_format($value->bad_debt,2) }} 
                          </td>
                          <td style="width: 130px;" class="align-middle text-right pr-1" >{{ number_format($bill->paid_amount,2) }}</td>
                          <td style="width: 130px;" class="align-middle text-right pr-1" >{{ number_format($value->amount,2) }}</td>
                          <td style="width: 130px;" class="align-middle text-right pr-1" >{{ number_format($net_due,2) }}</td>
                        </tr>               
                      @endforeach
                    @else
                      <tr>
                        <td class="text-center font-weight-bold " colspan="8" >Bill empty for advanced payment!!!</td>
                      </tr>
                    @endif
                    <tr>
                        <td colspan="6" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Amount:</td>
                        <td class="text-right pr-1 font-weight-bold" >{{ number_format($data->amount,2) }}</td>
                        <td></td>
                      </tr>
                      <tr>
                        <td class="font-weight-bold text-capitalize" colspan="8">In Word: {{  NumConvert::word($data->amount) }}</td>
                      </tr>
                  </tbody>
                </table>

                <div class="row terms-condition font-weight-bold ">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="emoney_receipt_type" class="mb-0">Money Receipt Type:</label> <br>
                      <input class="font-weight-bold text-capitalize " value="{{ $data->money_receipt_type }}" readonly="true" />
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="epayment_type" class="mb-0">Payment Type:</label> <br>
                      <input class="font-weight-bold text-capitalize " value="{{ $data->payment_type }}" readonly="true" />
                    </div>
                  </div>

                  @if ($data->payment_type == 'bank') 
                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="ebank" class="mb-0">Bank Name:</label> <br>
                        <input class="font-weight-bold text-capitalize "  value="{{ $data->bank_payment->bank_info->bank_name }} " readonly="true"> 
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_no" class="mb-0">Cheque/deposite slip no:</label> <br>
                        <input class="font-weight-bold " value="{{ $data->bank_payment->cheque_no }}" readonly="true">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_date" class="mb-0">Cheque/deposite slip date:</label> <br>
                        <input class="font-weight-bold " value="{{ date('d-m-Y', strtotime($data->bank_payment->cheque_date)) }}" readonly="true">
                      </div>
                    </div>
                  @elseif($data->payment_type == 'bkash' || $data->payment_type == 'nagad' || $data->payment_type == 'rocket' )   
                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="esender_mobile" class="mb-0">Sender Mobile No:</label> <br>
                          <input class="font-weight-bold " value="{{ $data->mobile_payment->sender_mobile }}" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="ereceiver_mobile" class="mb-0">Receiver Mobile No:</label> <br>
                          <input class="font-weight-bold " value="{{ $data->mobile_payment->receiver_mobile }}" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="etransection_id" class="mb-0">Transection ID:</label> <br>
                          <input class="font-weight-bold text-capitalize" value="{{ $data->mobile_payment->transection_id }}" readonly="true" />
                        </div>
                      </div>
                  @endif    
                </div>
                @php
                  $receipt_no = $data->receipt_no.'1';
                @endphp
                <input type="hidden" value="1" class="count{{ $data->receipt_no }}">
                <form action="{{ route('report_approve.money-receipt-approve',$data->receipt_no) }}" method="post" id="approveForm{{ $data->receipt_no }}">
                  @csrf
                  <h5 class="text-center" ><span class="font-weight-bold border-bottom border-dark text-uppercase" >Distribution</span></h5>
                  <input type="hidden" class="total_payment{{ $data->receipt_no }}" value="{{ $data->amount }}" >
                  <input type="hidden" class="form-control check{{ $data->receipt_no }} "  value="{{ $data->receipt_no }}"  >
                  <input type="hidden" class="count{{ $data->receipt_no }}" value="1" >
                  <input type="hidden" name="receipt_no" value="{{ $data->receipt_no }}" >
                  <input type="hidden" name="cash_amount" class="cash_amount{{ $data->receipt_no }}" value="0" >
                  <input type="hidden" name="other_amount" class="other_amount{{ $data->receipt_no }}" value="0" >

                  <div class="form-group">
                    <label for="note{{ $data->receipt_no }}" class=" font-weight-bold">Note:</label>
                    <input type="text" name="note" id="note{{ $data->receipt_no }}" class="note font-weight-bold form-control" placeholder="Write note...." autocomplete="off" maxlength="120" >
                  </div>

                  <table class="table table-striped table-hover table-responsive-md table-responsive-sm " >
                    <tr class="text-center" >
                      <td class="align-middle font-weight-bold " style="width: 200px;" >Distribution Type</td>
                      <td class="align-middle font-weight-bold "   >Select Account</td>
                      <td class="align-middle font-weight-bold "  style="width: 200px;" >Distribution Amount</td>
                      <td class="align-middle font-weight-bold " style="widows: 55px;" >Action</td>
                    </tr>
                    <tbody class="add{{ $data->receipt_no }}" style="border: 1px solid;">
                      @if(isset($distribution))
                        <input type="hidden" name="distributed" value="distributed" >
                        @if($distribution->cash_amount>0)
                          <tr>
                            <td class="align-middle p-1" >
                              <select name="distribution_type[]" readonly="true" class="form-control  ">
                                <option value="cash">Cash</option>                            
                              </select>
                            </td>

                            <td class="align-middle p-1" >   
                              <select name="account_id[]" readonly="true" class="form-control"  >
                                <option value="">account not required</option>                            
                              </select>
                            </td>

                            <td class="align-middle p-1"  style="width: 170px;" >
                              <input type="text" readonly="true" class="form-control text-right " name="distribution_amount[]" value="{{ number_format($distribution->cash_amount,2) }}"  >
                            </td>

                            <td class="align-middle text-center" >
                              <i class="fa fa-plus btn btn-sm btn-primary" ></i>
                            </td>
                          </tr>
                        @endif

                        @if(isset($distribution_other))
                          @foreach($distribution_other as $key_o=>$other)
                            <tr>
                              <td class="align-middle p-1" >
                                <select name="distribution_type[]" readonly="true" class="form-control text-capitalize ">
                                  <option value="cash">{{ $other->distribution_type }}</option>                            
                                </select>
                              </td>

                              <td class="align-middle p-1" >   
                                <select name="account_id[]" readonly="true" class="form-control text-capitalize"  >
                                  <option value="">
                                    @if($other->distribution_type == 'bank')
                                      {{ $other->bank->bank_name }}; {{ $other->bank->account_name }}; {{ $other->bank->account_no }}
                                    @else
                                      {{ $other->mobile->account_name }}; {{ $other->mobile->account_no }}
                                    @endif 
                                  </option>                            
                                </select>
                              </td>

                              <td class="align-middle p-1"  style="width: 170px;" >
                                <input type="text" readonly="true" class="form-control text-right " name="distribution_amount[]" value="{{ number_format($other->amount,2) }}"  >
                              </td>

                              <td class="align-middle text-center" >
                                <i class="fa fa-minus btn btn-sm btn-danger" ></i>
                              </td>
                            </tr>
                          @endforeach
                        @endif
                      @else
                        <tr>
                          <td class="align-middle p-1" >
                            <input type="hidden" class="form-control receipt_no{{ $receipt_no }} "  value="{{ $data->receipt_no }}"  >
                            <select name="distribution_type[]" class="form-control  distribution_type{{ $receipt_no }} distribution_type{{ $data->receipt_no }}  " onchange="distribution_typef('{{ $data->receipt_no }}')" >
                              <option value="">Select distribution type</option>
                              <option value="bank">Bank</option>
                              <option value="bkash">Bkash</option>
                              <option value="cash">Cash</option>
                              <option value="nagad">Nagad</option>
                              <option value="rocket">Rocket</option>                            
                            </select>
                          </td>

                          <td class="align-middle p-1" >   
                            <select name="account_id[]" class="form-control  account_id{{ $receipt_no }} account_id{{ $data->receipt_no }} "  >
                              <option value="">account not found</option>                            
                            </select>
                          </td>

                          <td class="align-middle p-1"  style="width: 170px;" >
                            <input type="text" class="form-control distribution_amount{{ $receipt_no }} distribution_amount{{ $data->receipt_no }} text-right " name="distribution_amount[]" placeholder="Enter distribution amount" value="0" onclick="this.select()" onkeyup="distribution_amountf('{{ $receipt_no }}')"  autocomplete="off" >
                          </td>

                          <td class="align-middle text-center" >
                            <i class="fa fa-plus btn btn-sm btn-primary" onclick="add_moref('{{ $data->receipt_no }}')" ></i>
                          </td>
                        </tr>
                      @endif
                    </tbody>

                    <tbody class="add_more{{ $data->receipt_no }}" style="border: 1px solid;" >
                      
                    </tbody>

                    <tbody style="border: 1px solid;" >
                      <tr>
                        <td class="p-1 pr-2" colspan="2" >
                          <span class="float-left" >Remaining: <span class="remaining_amount{{ $data->receipt_no }} " >{{ isset($distribution)? '0': number_format($data->amount,2) }}</span></span>

                          <span class="float-right" >Total: </span>
                        </td>
                        <td class="total_distribution{{ $data->receipt_no }} text-right p-1 pr-2" >{{ isset($distribution)? number_format($data->amount,2):'0' }}</td>
                        <td class="p-1 pr-2" ></th>
                      </tr>
                      
                    </tbody> 
                  </table>
                  @if(isset($distribution))
                    <button type="submit" class="btn btn-sm btn-primary float-right"  >Approve</button>
                  @else
                    <button type="button" class="btn btn-sm btn-primary submit{{ $data->receipt_no }} float-right" onclick="submitf('{{ $data->receipt_no }}')" >Approve</button>
                  @endif
                </form>
              </div>

              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span style=" font-weight: bold;" >{{ $data->user->first_name }} {{ $data->user->middle_name }} {{ $data->user->last_name }}</span>

                  </div>
                  
                  <div style="width: 55%; float: right;">                  
                    <span style="border-top: 1px solid; text-align: left; font-weight: bold;">  </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">CHECKED BY </span>                  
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

    


      // distribution type
    function distribution_typef(receipt_no) {
      var distribution_type = $('.distribution_type'+receipt_no).val();
      if (distribution_type != '' && distribution_type != 'cash') {
        $.ajax({
          type:'post',
          url:'{{ route('report_approve.account-select') }}',
          data:{
            'distribution_type':distribution_type, '_token':token,
          },
          success:function(result){
            $('.account_id'+receipt_no).html(result);
          }
        });
      }else{
        if (distribution_type == 'cash') {
          var text = '<option value="">account not required</option>';
        }else{
          var text = '<option value="">account not found</option>';
        }
        
        $('.account_id'+receipt_no).html(text);
      }
    }



      // add more function
    function add_moref(receipt_no) {
      var count = $('.count'+receipt_no).val();
      total = parseInt(count)+1;
      var id = receipt_no+''+total;
      var add = ' <tr class="remove'+receipt_no+total+'">                        <td class="align-middle p-1" >  <input type="hidden" class="form-control receipt_no'+id+' "  value="'+receipt_no+'"  >     <input type="hidden" class="form-control check'+receipt_no+' "  value="'+id+'"  >       <select name="distribution_type[]" class="form-control  distribution_type'+id+' distribution_type'+receipt_no+'  " onchange="distribution_typef('+id+')"  >                            <option value="">Select distribution type</option>                          <option value="bank">Bank</option>                            <option value="bkash">Bkash</option>                            <option value="cash">Cash</option>                            <option value="nagad">Nagad</option>                            <option value="rocket">Rocket</option>                                                      </select>                        </td>                        <td class="align-middle p-1" >                             <select name="account_id[]" class="form-control    account_id'+id+' account_id'+receipt_no+' "  >                            <option value="">account not found</option>                                                      </select>                        </td>                        <td class="align-middle p-1"  style="width: 170px;" >                          <input type="text" class="form-control distribution_amount'+id+' distribution_amount'+receipt_no+'  text-right " name="distribution_amount[]" placeholder="Enter distribution amount" value="0" onclick="this.select()" onkeyup="distribution_amountf('+id+')"   autocomplete="off" >                        </td>                        <td class="align-middle text-center" >                          <i class="fa fa-minus btn btn-sm btn-primary" onclick="removef('+id+')"  ></i>                        </td>                      </tr>';
        $('.add_more'+receipt_no).append(add);
        $('.count'+receipt_no).val(total);
    }


    // remove function
    function removef(id) {
      var receipt_no = $('.receipt_no'+id).val();
      var total_payment = $('.total_payment'+receipt_no).val();
      var sum = 0;
      $('.remove'+id).remove();
      $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
        var amount = $(this).val();
        amount = amount.replace(/,/, "");
        sum = parseInt(sum) + parseInt(amount);
      });
      var remainig = parseInt(total_payment) - parseInt(sum);
      $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
      $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));
      
    }

  // number format
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    };

      // number format
    const formatToCurrencyFloat = amount => {           
      return amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, "$&,");
    };


      // cash funciton
    function distribution_amountf(id) {
      var receipt_no = $('.receipt_no'+id).val();
      var total_payment = $('.total_payment'+receipt_no).val();
      var distribution_amount = $('.distribution_amount'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var sum = 0;
      if (distribution_amount.match(exp)) {        
        swal('Oops!!! Invalid distribution amount.');
        $('.distribution_amount'+id).val(0);        
        $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
          var amount = $(this).val();
          amount = amount.replace(/,/, "");
          sum = parseInt(sum) + parseInt(amount);
        });
        var remainig = parseInt(total_payment) - parseInt(sum);
        $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
        $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));        
      }else{
        if (distribution_amount == '') {
          distribution_amount = 0;
        }else{
          distribution_amount = distribution_amount.replace(/,/, "");
        }        
        $('.distribution_amount'+id).val(formatToCurrencyInteger(parseInt(distribution_amount)));          
        $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
          var amount = $(this).val();
          amount = amount.replace(/,/, "");
          sum = parseInt(sum) + parseInt(amount);
        });

        if (parseInt(sum)>parseInt(total_payment)) {
          swal('Oops!!! distribution amount is greater than payment amount.');
          $('.distribution_amount'+id).val(0);      
          var net_sum = parseInt(sum) - parseInt(distribution_amount)
          var remainig = parseInt(total_payment) - parseInt(net_sum);
          $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
          $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(net_sum));
        }else{
          var remainig = parseInt(total_payment) - parseInt(sum);
          $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
          $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));
        }
        
      }
    }


      // submit function
    function submitf(receipt_no) {
      var total_payment = $('.total_payment'+receipt_no).val();
      var sum = 0;
      var error = '';
      var error_msg = '';
      var cash_sum = 0;
      var other_sum = 0;
      $('input[class *="check'+receipt_no+'"]').each(function() {
          var  id = $(this).val();
          var distribution_type = $('.distribution_type'+id).val();
          var account_id = $('.account_id'+id).val();
          var distribution_amount = $('.distribution_amount'+id).val();
          distribution_amount = distribution_amount.replace(/,/, "");
          if (distribution_type == '') {
            error = 'error';
            error_msg += '\nDistribution type is required!';
            $(this).addClass('border-danger');
          }else{
            if (distribution_type != 'cash') {
              if (account_id == '') {
                error = 'error';
                error_msg += '\nAccount is required!';
              }
            }
          }

          if (distribution_amount == '') {
            error = 'error';
            error_msg += '\nDistribution amount is required!';
            distribution_amount = 0;
          }
          if (distribution_type == 'cash') {
            cash_sum = parseInt(cash_sum) + parseInt(distribution_amount);
          }else{
            other_sum = parseInt(other_sum) + parseInt(distribution_amount);
          }
          sum = parseInt(sum) + parseInt(distribution_amount);

      });
      $('.cash_amount'+receipt_no).val(cash_sum);
      $('.other_amount'+receipt_no).val(other_sum);
      if (parseInt(total_payment)>parseInt(sum)) {
        error = 'error';
        error_msg += '\nPayment amount and distribution amount is mismatch!';
      }

      if (error == 'error') {
        swal({
          text: error_msg,
          icon: "warning",
        });
      }else{
        $('.submit'+receipt_no).attr('disabled','disabled');
        $('#approveForm'+receipt_no).submit();
      }

      
    }



  </script>

@endpush