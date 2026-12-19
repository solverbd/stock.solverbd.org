@extends('layouts.master')
@section('title', 'Report | Pending bill print')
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
    .table td{
      padding: 5px 0 5px 0 ;
      border: 1px solid black;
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

@section('breadcrumb')
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i>Pending Bill Print</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ url('report/pending_bill_report/0') }}">Pending Bill Report</a></li>
      <li class="breadcrumb-item active">Pending Bill Print</li>
    </ul>
  </div>
@endsection
@section('content')
    <div class="page col-md-12" id="page">
      <h2 class="text-center">
        <span style="border-bottom: 1px solid" > Pending Bill</span>
      </h2>
      <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>
      @if('investment' == $investment_type)
        @if($type == 'factory_date' || $type == 'factory')
          <table class="table table-hover table-bordered">
            <thead>
              <th colspan="6" class="font-weight-bold text-center"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
            </thead>
            <thead class="text-center" >       
              <th>SL</th>              
              <th>Bill No</th>
              <th>Bill Date</th> 
              <th>Bill Amount</th>   
              <th>Paid Amount</th>   
              <th>Due Amount</th>  
            </thead>
            <tbody>      
              @foreach($new_bills as $key=>$bdata)
                <tr>
                  <td class="text-center">{{ ++$sl }}</td>
                  <td>{{ $bdata->bill_no }}</td>
                  <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                  <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }}<span class="px-2"></span></td>
                </tr>       
              @endforeach  
              <tr>
                <td colspan="5" class="text-right pr-1 font-weight-bold">Net Due Amount</td>
                <td class="text-right pr-1 font-weight-bold">{{ number_format($due_amount,2) }}<span class="px-2"></span></td>
              </tr>   
            </tbody>
          </table>
        @else
          @foreach($factories as $key=>$factory)
            <table class="table table-hover table-bordered ">
              <thead>
                <th colspan="6" class="text-center font-weight-bold"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
              </thead>
              <thead class="text-center" >       
                <th>SL</th>              
                <th>Bill No</th>
                <th>Bill Date</th> 
                <th>Bill Amount</th>   
                <th>Paid Amount</th>   
                <th>Due Amount</th>   
              </thead>
              <tbody>
                @php 
                  if ($type == 'date') {
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
                    $new_amount = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('customer_id', $factory->customer_id)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
                      ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
                  }else{
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
                    $new_amount = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
                  }
                  $sl = 0;
                @endphp
                @foreach($new_bills as $key=>$bdata)
                  <tr>
                    <td class="text-center">{{ ++$sl }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                    <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }} <span class="px-2"></span></td>
                  </tr>       
                @endforeach 
                <tr>
                  <td colspan="5" class="text-right pr-1 font-weight-bold">Total Due Amount</td>
                  <td class="text-right pr-1 font-weight-bold">{{ number_format(($new_amount),2) }}<span class="px-2"></span></td>
                </tr>
              </tbody>
            </table>
          @endforeach
          <h4 class="text-right">
            <span>Net Due Amount: </span><span>{{ number_format($due_amount,2) }} <span class="px-2"></span></span>
          </h4>
        @endif
      @elseif('regular' == $investment_type)
        @if($type == 'factory_date' || $type == 'factory')
          <table class="table table-hover table-bordered">
            <thead>
              <th colspan="6" class="font-weight-bold text-center"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
            </thead>
            <thead class="text-center" >       
              <th>SL</th>              
              <th>Bill No</th>
              <th>Bill Date</th> 
              <th>Bill Amount</th>   
              <th>Paid Amount</th>   
              <th>Due Amount</th>  
            </thead>
            <tbody>            
              @foreach($old_bills as $key=>$bdata)
                <tr>
                  <td class="text-center">{{ ++$sl }}</td>
                  <td>{{ $bdata->bill_no }}</td>
                  <td>{{ date('F d,Y', strtotime($bdata->date)) }}</td>
                  <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }}<span class="px-2"></span></td>
                </tr>       
              @endforeach  
              @foreach($new_bills as $key=>$bdata)
                <tr>
                  <td class="text-center">{{ ++$sl }}</td>
                  <td>{{ $bdata->bill_no }}</td>
                  <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                  <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }}<span class="px-2"></span></td>
                </tr>       
              @endforeach  
              <tr>
                <td colspan="5" class="text-right pr-1 font-weight-bold">Net Due Amount</td>
                <td class="text-right pr-1 font-weight-bold">{{ number_format($due_amount,2) }}<span class="px-2"></span></td>
              </tr>   
            </tbody>
          </table>
        @else
          @foreach($factories as $key=>$factory)
            <table class="table table-hover table-bordered ">
              <thead>
                <th colspan="6" class="text-center font-weight-bold"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
              </thead>
              <thead class="text-center" >       
                <th>SL</th>              
                <th>Bill No</th>
                <th>Bill Date</th> 
                <th>Bill Amount</th>   
                <th>Paid Amount</th>   
                <th>Due Amount</th>   
              </thead>
              <tbody>
                @php 
                  if ($type == 'date') {
                    $old_bills = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->oldest()->get();
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
                    $old_amount = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
                    $new_amount = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('customer_id', $factory->customer_id)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
                      ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
                  }else{
                    $old_bills = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->oldest()->get();
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
                    $old_amount = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('due_amount', '>',0)->where('customer_id', $factory->customer_id)->sum('due_amount');
                    $new_amount = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->whereIn('bill_no',$bills)->whereNotNull('approved_by')->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
                    
                  }
                  $sl = 0;
                @endphp
                @foreach($old_bills as $key=>$bdata)
                  <tr>
                    <td class="text-center">{{ ++$sl }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ date('F d,Y', strtotime($bdata->date)) }}</td>
                    <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }} <span class="px-2"></span></td>
                  </tr>      
                @endforeach  
                @foreach($new_bills as $key=>$bdata)
                  <tr>
                    <td class="text-center">{{ ++$sl }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                    <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }} <span class="px-2"></span></td>
                  </tr>       
                @endforeach 
                <tr>
                  <td colspan="5" class="text-right pr-1 font-weight-bold">Total Due Amount</td>
                  <td class="text-right pr-1 font-weight-bold">{{ number_format(($old_amount+$new_amount),2) }}<span class="px-2"></span></td>
                </tr>
              </tbody>
            </table>
          @endforeach
          <h4 class="text-right">
            <span>Net Due Amount: </span><span>{{ number_format($due_amount,2) }} <span class="px-2"></span></span>
          </h4>
        @endif
      @else 
        @if($type == 'factory_date' || $type == 'factory')
          <table class="table table-hover table-bordered">
            <thead>
              <th colspan="6" class="font-weight-bold text-center"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
            </thead>
            <thead class="text-center" >       
              <th>SL</th>              
              <th>Bill No</th>
              <th>Bill Date</th> 
              <th>Bill Amount</th>   
              <th>Paid Amount</th>   
              <th>Due Amount</th>  
            </thead>
            <tbody>            
              @foreach($old_bills as $key=>$bdata)
                <tr>
                  <td class="text-center">{{ ++$sl }}</td>
                  <td>{{ $bdata->bill_no }}</td>
                  <td>{{ date('F d,Y', strtotime($bdata->date)) }}</td>
                  <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }}<span class="px-2"></span></td>
                </tr>       
              @endforeach  
              @foreach($new_bills as $key=>$bdata)
                <tr>
                  <td class="text-center">{{ ++$sl }}</td>
                  <td>{{ $bdata->bill_no }}</td>
                  <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                  <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }}<span class="px-2"></span></td>
                  <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }}<span class="px-2"></span></td>
                </tr>       
              @endforeach  
              <tr>
                <td colspan="5" class="text-right pr-1 font-weight-bold">Net Due Amount</td>
                <td class="text-right pr-1 font-weight-bold">{{ number_format($due_amount,2) }}<span class="px-2"></span></td>
              </tr>   
            </tbody>
          </table>
        @else
          @foreach($factories as $key=>$factory)
            <table class="table table-hover table-bordered ">
              <thead>
                <th colspan="6" class="text-center font-weight-bold"><h4>{{ ucwords(strtolower($factory->company_name)) }}</h4></th>
              </thead>
              <thead class="text-center" >       
                <th>SL</th>              
                <th>Bill No</th>
                <th>Bill Date</th> 
                <th>Bill Amount</th>   
                <th>Paid Amount</th>   
                <th>Due Amount</th>   
              </thead>
              <tbody>
                @php 
                  if ($type == 'date') {
                    $old_bills = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->oldest()->get();
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->whereBetween('bill_date', [$from_date,$to_date])->oldest()->get();
                    $old_amount = App\Model\Old_bill::with('factory')->where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereBetween('date', [$from_date,$to_date])->sum('due_amount');
                    $new_amount = App\Model\Bill_master::with('factory')->where('company_id', Auth::user()->company_id)->whereNotNull('approved_by')->where('due_amount', '>',0)->where('customer_id', $factory->customer_id)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])
                      ->whereBetween('bill_date', [$from_date,$to_date])->sum('due_amount');
                  }else{
                    $old_bills = App\Model\Old_bill::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->oldest()->get();
                    $new_bills = App\Model\Bill_master::where('company_id', Auth::user()->company_id)->where('customer_id', $factory->customer_id)->whereNotNull('approved_by')->where('due_amount', '>',0)
                      ->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->oldest()->get();
                    $old_amount = App\Model\Old_bill::with('factory')->where('company_id', Auth::user()->company_id)->where('due_amount', '>',0)->where('customer_id', $factory->customer_id)->sum('due_amount');
                    $new_amount = App\Model\Bill_master::with('factory')->where('company_id', Auth::user()->company_id)->whereNotNull('approved_by')->where('customer_id', $factory->customer_id)->where('due_amount', '>',0)->whereIn('bill_type',['new_bill','repair_bill','software_setup_purpose'])->sum('due_amount');
                    
                  }
                  $sl = 0;
                @endphp
                @foreach($old_bills as $key=>$bdata)
                  <tr>
                    <td class="text-center">{{ ++$sl }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ date('F d,Y', strtotime($bdata->date)) }}</td>
                    <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }} <span class="px-2"></span></td>
                  </tr>      
                @endforeach  
                @foreach($new_bills as $key=>$bdata)
                  <tr>
                    <td class="text-center">{{ ++$sl }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ date('F d,Y', strtotime($bdata->bill_date)) }}</td>
                    <td class="text-right pr-1" >{{ number_format($bdata->grand_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->paid_amount,2) }} <span class="px-2"></span></td>
                    <td class="text-right pr-1" >{{ number_format($bdata->due_amount,2) }} <span class="px-2"></span></td>
                  </tr>       
                @endforeach 
                <tr>
                  <td colspan="5" class="text-right pr-1 font-weight-bold">Total Due Amount</td>
                  <td class="text-right pr-1 font-weight-bold">{{ number_format(($old_amount+$new_amount),2) }}<span class="px-2"></span></td>
                </tr>
              </tbody>
            </table>
          @endforeach
          <h4 class="text-right">
            <span>Net Due Amount: </span><span>{{ number_format($due_amount,2) }} <span class="px-2"></span></span>
          </h4>
        @endif
      @endif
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
        
    window.onafterprint = function(){                   
      window.close();          
    }      
  </script>
@endpush