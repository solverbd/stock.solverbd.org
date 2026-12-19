@extends('layouts.master')

@section('title', 'Report | Cash Requisition Pending Payment Report Print')

@push('css')
  
   <style>
      .page{        
        width: 21cm;
        /*height: 37cm;*/
        padding-left: 1cm;
        border-radius: 1px;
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
      <h1><i class="fa fa-th-list"></i>Cash Requisition Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      {{-- <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li> --}}
      <li class="breadcrumb-item active">TADA Report Print</li>
    </ul>
   
  </div>
@endsection

@section('content')

    <div class="page">
      <div class="col-md-12 p-3 px-0 my-3" id="page" >
        <h2 class="text-center ">
          <span class="mt-5" style="border-bottom: 1px solid" >Cash Requisition Pending Payment Report</span>
        </h2>
        <h6 class="mt-2 " >
          {{-- <span class="float-left" >Report from {{ date('d F, Y', strtotime($from_date)) }} to {{ date('d F, Y', strtotime($to_date)) }}</span> --}} <span class="float-right mb-3" >Report Print Date: {{ date('d F, Y H:i:s A') }}</span>
        </h6>

        <table class="table table-hover table-bordered table-striped" id="">
            <thead class="text-center font-weight-bold " >                
                <th class="align-middle px-1 "  style="width: 50px;" >SL#</th>
                <th class="align-middle px-1" >Name</th>
                <th class="align-middle px-1" >Bkash Number</th>
                <th class="align-middle px-1" style="width: 300px;">Requisition No</th
                ><th class="align-middle px-1" >Total Amount</th>
                <th class="align-middle px-1" >Total Cost</th>
                <th class="align-middle px-1 text-center" >Signature</th>
            </thead>
            <tbody class="result_show">
              @foreach($requisitions as $key=>$data)
                @php
                  $tada_num = App\Model\Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('due_amount', '>', 0)->where('status', '!=', 2)->select('req_id')->where('requisition_type','Individual')->get();
                  $total_due = App\Model\Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status', '!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                @endphp
                  <tr>
                    <td class="px-1">{{ ++$key }}</td>
                    <td class="px-1">{{ $data->employee? $data->employee->first_name:'' }} {{ $data->employee? $data->employee->middle_name:'' }} {{ $data->employee? $data->employee->last_name:'' }}</td>
                    <td class="px-1"></td>
                    <td class="px-1">
                      @foreach($tada_num as $key=>$data)
                        <span style="font-size: 10px;">{{ $data->req_id }}, &nbsp;</span>
                      @endforeach           
                    </td>
                    <td class="text-right" >{{ number_format($total_due,2) }}</td>
                    <td class="px-1" ></td>
                    <td></td>
                  </tr>
              @endforeach 
              
              <tr>
                  <td colspan="4" class="text-right font-weight-bold pr-1" >Net Amount</td>
                  <td class="text-right font-weight-bold pr-1" >{{ number_format($net_due,2) }}</td>
                  <td></td>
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