@extends('layouts.master')

@section('title','Money Receipt Distribution Edit')

@section('css')
  
@endsection

@section('breadcrumb')
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i> Money Receipt Distribution Edit </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('report.money-receipt-distribution') }}">Money Receipt Distribution Report</a></li>
        <li class="breadcrumb-item"><a href="#">Money Receipt Distribution Edit</a></li>
      </ul>
  </div>
@endsection

@section('content')
    
  <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">  
  
  <div class="row p-2 content-background mt-2" >
    <div class="col-md-9"> 
      <h6 class="text-uppercase" >From,</h6>
      <h6  class="text-uppercase" >{{ $distribution->money_receipt->factory->company_name }} </h6>
      <h6 class="text-uppercase" >Address: {{ $distribution->money_receipt->factory->location }}</h6>
      <h6 >Purpose: {{ $distribution->money_receipt->purpose }}</h6>
      
    </div>
    <div class="col-md-3">
      <h6>Money Receipt NO: {{ $distribution->money_receipt->receipt_no }}</h6>
      <h6>Payment Date: {{ $distribution->money_receipt->receipt_date }}</h6>
      <h6>Entry Date: {{ $distribution->money_receipt->created_at->format('d/m/Y') }}</h6>
    </div>

    <table class="table table-striped table-bordered table-responsive-md">
      <tr class="text-center text-capitalize font-weight-bold bg-primary" >
       <td  class="align-middle" style="width: 40px; padding: 5px;" >SL</td>
        <td class="align-middle"  style="width: 180px; padding: 5px;" >Bill</td>
        <td class="align-middle"  style="width: 100px; padding: 5px;" >Bill Amount</td>
        <td class="align-middle"  style="width: 100px; padding: 5px;" >Due Amount</td>
        <td class="align-middle" style="width: 110px; padding: 5px;" >Deduct</td>
        <td class="align-middle" style="width: 110px; padding: 5px;" >Previous Paid Amount</td>
        <td style="width: 130px; padding: 5px;" >Payment Amount</td>
        <td class="align-middle"  style="width: 130px; padding: 5px;" >Remaing Due</td>
      </tr>
      <tbody  >                      
        @if(count($distribution->money_receipt->details)>0)
          @foreach($distribution->money_receipt->details as $key=>$value)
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
              $pre_due_amount = ($bill->due_amount + ($value->amount + $value->vat_deduct + $value->bad_debt));
              $pre_paid_amount = ($bill->grand_amount - ($value->amount + $value->vat_deduct + $value->bad_debt));
              
            @endphp

            <tr >                  
              <td style="width: 40px;" class="align-middle text-center" >{{ ++$key }}</td>                         
              <td style="width: 50px;">
                Bill: {{ $value->bill_no }} <br>
                Date: {{ $date }}
              </td>
              <td style="width: 110px;" class="align-middle text-right pr-1" >{{ number_format($bill->grand_amount,2) }}</td>
              <td style="width: 110px;" class="align-middle text-right pr-1" >{{ number_format($bill->pre_due_amount,2) }}</td>                          
              <td style="width: 130px;" class="align-middle" >
                Vat: {{ number_format($value->vat_deduct,2) }} <br>
                Bad Debt: {{ number_format($value->bad_debt,2) }} 
              </td>
              <td style="width: 130px;" class="align-middle text-right pr-1" >{{ number_format($bill->pre_paid_amount,2) }}</td>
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
            <td class="text-right pr-1 font-weight-bold" >{{ number_format($distribution->money_receipt->amount,2) }}</td>
            <td></td>
          </tr>
          <tr>
            <td class="font-weight-bold text-capitalize" colspan="8">In Word: {{  NumConvert::word($distribution->money_receipt->amount) }}</td>
          </tr>
      </tbody>
    </table>

    <div class="row terms-condition font-weight-bold ">
      <div class="col-md-3">
        <div class="form-group">
          <label for="emoney_receipt_type" class="mb-0">Money Receipt Type:</label> <br>
          <input class="font-weight-bold text-capitalize " value="{{ $distribution->money_receipt->money_receipt_type }}" readonly="true" />
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="epayment_type" class="mb-0">Payment Type:</label> <br>
          <input class="font-weight-bold text-capitalize " value="{{ $distribution->money_receipt->payment_type }}" readonly="true" />
        </div>
      </div>

      @if ($distribution->money_receipt->payment_type == 'bank') 
        <div class="col-md-3 ebank_sec">
          <div class="form-gorup">
            <label for="ebank" class="mb-0">Bank Name:</label> <br>
            <input class="font-weight-bold text-capitalize "  value="{{ $distribution->money_receipt->bank_payment->bank }} " readonly="true"> 
          </div>
        </div>

        <div class="col-md-3 ebank_sec">
          <div class="form-gorup">
            <label for="echeque_no" class="mb-0">Cheque/deposite slip no:</label> <br>
            <input class="font-weight-bold " value="{{ $distribution->money_receipt->bank_payment->cheque_no }}" readonly="true">
          </div>
        </div>

        <div class="col-md-3 ebank_sec">
          <div class="form-gorup">
            <label for="echeque_date" class="mb-0">Cheque/deposite slip date:</label> <br>
            <input class="font-weight-bold " value="{{ date('d-m-Y', strtotime($distribution->money_receipt->bank_payment->cheque_date)) }}" readonly="true">
          </div>
        </div>
      @elseif($distribution->money_receipt->payment_type == 'bkash' || $distribution->money_receipt->payment_type == 'nagad' || $distribution->money_receipt->payment_type == 'rocket' )   
          <div class="col-md-3  emobile_section">
            <div class="form-gorup">
              <label for="esender_mobile" class="mb-0">Sender Mobile No:</label> <br>
              <input class="font-weight-bold " value="{{ $distribution->money_receipt->mobile_payment->sender_mobile }}" readonly="true" />
            </div>
          </div>

          <div class="col-md-3  emobile_section">
            <div class="form-gorup">
              <label for="ereceiver_mobile" class="mb-0">Receiver Mobile No:</label> <br>
              <input class="font-weight-bold " value="{{ $distribution->money_receipt->mobile_payment->receiver_mobile }}" readonly="true" />
            </div>
          </div>

          <div class="col-md-3  emobile_section">
            <div class="form-gorup">
              <label for="etransection_id" class="mb-0">Transection ID:</label> <br>
              <input class="font-weight-bold text-capitalize" value="{{ $distribution->money_receipt->mobile_payment->transection_id }}" readonly="true" />
            </div>
          </div>
      @endif    
    </div>
  </div>
  @php
    $receipt_no = $distribution->receipt_no.'1';
  @endphp
  <div class="row p-2 mt-2 content-background mt-2" >
    <form action="{{ route('report.money-receipt-distribution-update',$distribution->receipt_no) }}" method="post" class="col-md-10 offset-1" id="approveForm{{ $distribution->receipt_no }}">
      @csrf
      @method('put')        
      <h5 class="text-center" ><span class="font-weight-bold border-bottom border-dark text-uppercase" >Distribution</span></h5>
      <input type="hidden" class="total_payment{{ $distribution->money_receipt->receipt_no }}" value="{{ $distribution->money_receipt->amount }}" >
      <input type="hidden" class="form-control check{{ $distribution->money_receipt->receipt_no }} "  value="{{ $distribution->money_receipt->receipt_no }}"  >
      <input type="hidden" class="count{{ $distribution->money_receipt->receipt_no }}" value="1" >
      <input type="hidden" name="receipt_no" value="{{ $distribution->money_receipt->receipt_no }}" >
      <input type="hidden" name="cash_amount" class="cash_amount{{ $distribution->money_receipt->receipt_no }}" value="0" >
      <input type="hidden" name="other_amount" class="other_amount{{ $distribution->money_receipt->receipt_no }}" value="0" >

      <div class="form-group">
        <label for="note{{ $distribution->money_receipt->receipt_no }}" class=" font-weight-bold">Note:</label>
        <input type="text" name="note" id="note{{ $distribution->money_receipt->receipt_no }}" class="note font-weight-bold form-control" placeholder="Write note...." autocomplete="off" maxlength="120" >
      </div>

      <table class="table table-striped table-hover table-bordered table-responsive-md table-responsive-sm " >
        <tr class="text-center bg-primary" >
          <td class="align-middle font-weight-bold " style="width: 200px;" >Distribution Type</td>
          <td class="align-middle font-weight-bold "   >Select Account</td>
          <td class="align-middle font-weight-bold "  style="width: 200px;" >Distribution Amount</td>
          <td class="align-middle font-weight-bold " style="widows: 55px;" >Action</td>
        </tr>
        <tbody class="add{{ $distribution->money_receipt->receipt_no }}" >
          <tr>
            <td class="align-middle p-1" >
              <input type="hidden" class="form-control receipt_no{{ $receipt_no }} "  value="{{ $distribution->money_receipt->receipt_no }}"  >
              <select name="distribution_type[]" class="form-control  distribution_type{{ $receipt_no }} distribution_type{{ $distribution->money_receipt->receipt_no }}  " onchange="distribution_typef('{{ $distribution->money_receipt->receipt_no }}')" >
                <option value="">Select distribution type</option>
                <option value="bank">Bank</option>
                <option value="bkash">Bkash</option>
                <option value="cash">Cash</option>
                <option value="nagad">Nagad</option>
                <option value="rocket">Rocket</option>                            
              </select>
            </td>

            <td class="align-middle p-1" >   
              <select name="account_id[]" class="form-control  account_id{{ $receipt_no }} account_id{{ $distribution->money_receipt->receipt_no }} "  >
                <option value="">account not found</option>                            
              </select>
            </td>

            <td class="align-middle p-1"  style="width: 170px;" >
              <input type="text" class="form-control distribution_amount{{ $receipt_no }} distribution_amount{{ $distribution->money_receipt->receipt_no }} text-right " name="distribution_amount[]" placeholder="Enter distribution amount" value="0" onclick="this.select()" onkeyup="distribution_amountf('{{ $receipt_no }}')"  autocomplete="off" >
            </td>

            <td class="align-middle text-center" >
              <i class="fa fa-plus btn btn-sm btn-primary" onclick="add_moref('{{ $distribution->money_receipt->receipt_no }}')" ></i>
            </td>
          </tr>
        </tbody>

        <tbody class="add_more{{ $distribution->money_receipt->receipt_no }}"  >
          
        </tbody>

        <tbody  >
          <tr>
            <td class="p-1 pr-2" colspan="2" >
              <span class="float-left" >Remaining: <span class="remaining_amount{{ $distribution->money_receipt->receipt_no }} " >{{ number_format($distribution->money_receipt->amount,2) }}</span></span>

              <span class="float-right" >Total: </span>
            </td>
            <td class="total_distribution{{ $distribution->money_receipt->receipt_no }} text-right p-1 pr-2" >0</td>
            <td class="p-1 pr-2" ></th>
          </tr>
          
        </tbody> 
      </table>

      <button type="button" class="btn btn-sm btn-primary submit{{ $distribution->receipt_no }} float-right" onclick="submitf('{{ $distribution->receipt_no }}')" >Update</button>
    </form>
  </div>
  


    


@endsection

@push('js')

  <script>
          // cash funciton
    function cashf(id) {
      var total_payment = $('.total_payment'+id).val();
      var cash = $('.cash'+id).val();
      var bank = $('.bank'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      if (cash == '') {
        cash = 0;
      }

      if (bank == '') {
        bank = 0;
      }

      if (cash.match(exp)) {
        swal('Oops!!! Invalid cash amount.');
        $('.cash'+id).val(0);
          var remainig = parseFloat(total_payment) - parseFloat(bank);
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(0);
          $('.total_bank'+id).text(bank); 
      }else{
        var total = parseFloat(cash) + parseFloat(bank);        
        if (total > total_payment) {
          swal('Oops!!! Distribution amount is larger than payment amount.')
          $('.cash'+id).val(0);
          var remainig = parseFloat(total_payment) - parseFloat(bank);
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(0);
          $('.total_bank'+id).text(bank);
        }else{
          var remainig = (parseFloat(total_payment) - (parseFloat(bank) + parseFloat(cash)));
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(cash);
          $('.total_bank'+id).text(bank);
        }
      }
    }


      // bank function
    function bankf(id) {
      var total_payment = $('.total_payment'+id).val();
      var cash = $('.cash'+id).val();
      var bank = $('.bank'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      if (cash == '') {
        cash = 0;
      }

      if (bank == '') {
        bank = 0;
      }

      if (bank.match(exp)) {
        swal('Oops!!! Invalid cash amount.');
        $('.bank'+id).val(0);
          var remainig = parseFloat(total_payment) - parseFloat(cash);
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(cash);
          $('.total_bank'+id).text(0); 
      }else{
        var total = parseFloat(cash) + parseFloat(bank);        
        if (total > total_payment) {
          swal('Oops!!! Distribution amount is larger than payment amount.')
          $('.bank'+id).val(0);
          var remainig = parseFloat(total_payment) - parseFloat(cash);
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(cash);
          $('.total_bank'+id).text(0);
        }else{
          var remainig = (parseFloat(total_payment) - (parseFloat(bank) + parseFloat(cash)));
          $('.remaining_amount'+id).text(remainig);
          $('.total_cash'+id).text(cash);
          $('.total_bank'+id).text(bank);
        }
      }
    }


      // submit function
    function submitf(id) {
      var cash = $('.cash'+id).val();
      var bank = $('.bank'+id).val();
      var bank_id = $('.bank_id'+id).val();
      var total_payment = $('.total_payment'+id).val();
      var total = parseFloat(cash) + parseFloat(bank);

      if (parseFloat(total_payment) == parseFloat(total)) {
        if (bank > 0 && bank_id == '') {
          swal('Bank account is required.');
        }else{
          $('.submit'+id).attr("disabled","disabled");
          $('#approveForm'+id).submit();
        }
      }else{
        var remainig = parseFloat(total_payment) - parseFloat(total);
        swal('Oops!!! Payment distribution is remainig "'+remainig+'" tk');
      }
      
    }



  </script>

@endpush