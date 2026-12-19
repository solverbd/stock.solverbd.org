@extends('layouts.master')

@section('title', 'Report | Employee Leave Report Details')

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
      <h1><i class="fa fa-th-list"></i>Employee Leave Report Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      {{-- <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li> --}}
      <li class="breadcrumb-item active">Employee Leave Report Details</li>
    </ul>
   
  </div>
@endsection

@section('content')

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Employee Leave Report Details</span>
        </h2>
        <h6 class="mt-4" >
          <span class="float-left" >Report from {{ date('d F, Y', strtotime($from_date)) }} to {{ date('d F, Y', strtotime($to_date)) }}</span> <span class="float-right" >Report Print Date: {{ date('d F, Y') }}</span>
        </h6>

        <table class="table table-hover table-bordered table-striped" id="leaveTable">
            <thead class="text-center font-weight-bold bg-primary" >                
                <th class="align-middle" >SL#</th>
                <th class="align-middle" >Name</th>
                <th class="align-middle" >Purpose</th>
                <th class="align-middle" >Leave Date</th>
                <th class="align-middle" >Total Leave</th>
                <th class="align-middle" >Address</th>
                <th class="align-middle" >Category</th>
                <th class="align-middle" >Status</th>
            </thead>
            <tbody class="result_show">
              @foreach($leaves as $key=>$data)            
                <tr>                      
                  <td class="align-middle text-center">{{ ++$key }}</td>
                  <td class="align-middle text-center">{{ $data->employee->first_name }} {{ $data->employee->last_name }}</td>
                  <td class="align-middle text-center text-capitalize">{{ $data->purpose_of_leave }}</td>
                  <td class="align-middle text-center">{{ date('d F, Y', strtotime($data->from_date)) }} <span class="font-weight-bold"> to </span> {{ date('d F, Y', strtotime($data->to_date)) }}</td>
                  {{-- <td class="align-middle text-center">{{ date('d F, Y', strtotime($data->to_date)) }}</td> --}}
                  {{-- <td class="align-middle text-center">{{ $leave_days }}</td> --}}
                  <td class="align-middle text-center">{{ $data->total_leave }}</td>
                  <td class="align-middle text-capitalize text-center" > {{ $data->destination_address }} </td>
                  {{-- <td class="text-capitalize" > {{ str_replace('_', ' ', $data->destination_address) }} </td> --}}
                  <td class="align-middle text-capitalize text-center" > {{ $data->leave_cat->cat_name }} </td>
                  @if($data->status == 1)
                      <td class="align-middle text-center bg-success bg-primary font-weight-bold">Approved</td>
                  @else
                      <td class="align-middle text-center bg-danger text-white bg-gradient font-weight-bold">Pending Approve</td>
                  @endif          
                </tr>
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