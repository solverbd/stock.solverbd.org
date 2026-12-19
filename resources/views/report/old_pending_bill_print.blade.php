@extends('layouts.master')

@section('title', 'Report | Stock Details')

@push('css')
  
   <style>
      .page{        
        width: 21cm;
        height: 37cm;
        padding: .50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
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
        <span style="border-bottom: 1px solid" >Old Pending Bill</span>
      </h2>
      <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>

      <table class="table table-hover table-bordered   ">
        <thead class="text-center" >       
          <th>Date</th>              
          <th>Bill</th>
          <th>Factory</th>
          <th>Details</th>   
          <th>Qty</th>   
          <th>Grand Amount</th>   
          <th>Paid Amount</th>   
          <th>Due Amount</th>   
          <th>Remark</th>   
        </thead>
        <tbody class="all_data">

          @foreach($old_bill as $key=>$data)
              @php
                  $company_id = Auth::user()->company_id;
                  $bill = App\Model\Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount','>',0)->get();
                  $total = 0;
              @endphp

              @foreach($bill as $ky=>$bdata)
                <tr>
                    <td>{{ $bdata->date }}</td>
                    <td>{{ $bdata->bill_no }}</td>
                    <td>{{ $bdata->factory->company_name }}</td>
                    <td>{{ $bdata->details }}</td>
                    <td>{{ $bdata->qty }}</td>
                    <td class="text-right" >{{ number_format($bdata->grand_amount,2) }}</td>
                    <td class="text-right" >{{ number_format($bdata->paid_amount,2) }}</td>
                    <td class="text-right" >{{ number_format($bdata->due_amount,2) }}</td>
                    <td>{{ $bdata->remark }}</td>
                </tr>
                @php
                  $total += $bdata->due_amount;                  
                @endphp
              @endforeach
              <tr>
                <td class="font-weight-bold text-right" colspan="7" >Total Due Amount:</td>
                <td class="font-weight-bold text-right" >{{ number_format($total,2) }}</td>
                <td></td>
              </tr> 

              @php
                $total_due += $total;
              @endphp        
          @endforeach
          <tr>
            <td class="font-weight-bold text-right" colspan="7" >Net Due Amount:</td>
            <td class="font-weight-bold text-right" >{{ number_format($total_due,2) }}</td>
            <td></td>
          </tr>

          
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

      
      window.onafterprint = function(){                   
       window.close();          
      }
      
  </script>

@endpush