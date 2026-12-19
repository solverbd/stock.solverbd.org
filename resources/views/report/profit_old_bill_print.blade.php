@extends('layouts.master')

@section('title', 'Report | Old Bill Payment')

@push('css')
  
   <style>
      .page{        
        /*width: 21cm;
        height: 37cm;*/
        padding-left: 1cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .table td{
        border: 1px solid;
      }

    
      @page {
        margin-left: 10px;
        margin-top: 15px;
      }
      
      
      @page :top {
          margin-top: 10px;
      }

      @media print {
        .page {
          margin-top:10px;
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
      <h1><i class="fa fa-th-list"></i>Old Bill Payment </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li>
      <li class="breadcrumb-item active">Old Bill Payment</li>
    </ul>
   
  </div>
@endsection

@section('content')

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Old Bill Payment</span>
        </h2>
        <h6 class="" >
          <span class="float-left" >Report from {{ $from_date }} to {{ $to_date }}</span> <span class="float-right" >Report Print Date: {{ date('F d, Y') }}</span>
        </h6>

        <table class=" table table-hover mt-1" >
          <thead class="font-weight-bold text-center" >
            <th class="align-middle border border-dark">SL</th>
            <th class="align-middle border border-dark">Date</th>
            <th class="align-middle border border-dark">Factory</th>
            <th class="align-middle border border-dark">Bill No</th>
            <th class="align-middle border border-dark px-0">Bill Amount</th>
            <th class="align-middle border border-dark px-0">Paid Amount</th>
            <th class="align-middle border border-dark px-0">Due Amount</th>
            <th class="align-middle border border-dark px-0">Vat Deduct</th>
            <th class="align-middle border border-dark px-0">Bad Debt</th>
          </thead>
          <tbody class="all_data">
            @foreach($bill as $key=>$data) 
              @php         
                $check = App\Model\Money_receipt_detail::where('company_id', $company_id)->where('bill_no',$data->bill_no)->whereBetween('created_at', [$from_date, $to_date])->first();
              @endphp
              @if($check)
                <tr class="" >
                  <td class="px-1 py-0 border border-dark" >{{ ++$key }}</td>
                  <td class="px-1 py-0 border border-dark" >{{ date('d-m-Y', strtotime($data->date)) }}</td>
                  <td class="px-1 py-0 border border-dark" >{{ $data->factory->company_name}}</td>
                  <td class="px-1 py-0 border border-dark" >{{ $data->bill_no }}</td>
                  <td class="px-1 py-0 border border-dark text-right pr-1" >{{ number_format($data->grand_amount,2) }}</td>
                  <td class="px-1 py-0 border border-dark text-right pr-1" >{{ number_format($data->paid_amount,2) }}</td>
                  <td class="px-1 py-0 border border-dark text-right pr-1" >{{number_format( $data->due_amount,2) }}</td>
                  <td class="px-1 py-0 border border-dark text-right pr-1" >{{ number_format($data->vat_deduct,2) }}</td>
                  <td class="px-1 py-0 border border-dark text-right pr-1" >{{ number_format( $data->bad_debt,2) }}</td>
                </tr>
              @endif                                
            @endforeach 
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

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

@endpush