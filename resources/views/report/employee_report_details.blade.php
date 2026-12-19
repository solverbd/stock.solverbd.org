@extends('layouts.master')

@section('title', 'Report | Employee List')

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
      <h1><i class="fa fa-th-list"></i> Employee List </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.bill_report') }}">Employee report</a></li>
    </ul>
   
  </div>
@endsection

@section('content')

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Employee List</span>
      </h2>
      <h6 class="text-right" >Date: {{ date('F d, Y') }}</h6>

      <table class="table table-hover table-bordered   ">
          <thead class="text-center" >
            <tr>   
              <th>SL#</th>
              <th>ID</th>
              <th>Name</th>
              <th>Designations</th>
              <th>Join Date</th>
              <th>Present Address</th>
              
            </tr>
          </thead>
          <tbody class="all_data">

            @foreach($employee as $key=>$data)
              
              <tr class="">
                <td class="text-center align-middle">{{ $key+1 }}</td>
                <td class="text-center align-middle">{{ $data->emp_id }}</td>
                
                <td class=" ">
                  {{ $data->first_name }} {{ $data->middle_name }} {{ $data->last_name }}
                </td>
                
                <td class=" ">{{ $data->designations->designation }} </td>
                @php
                  $date = new DateTime($data->join_date);
                @endphp
                <td class="text-center ">{{ DATE_FORMAT($date, 'F d, Y') }}</td>
                <td class=" ">{{ $data->presents->street}}-{{ $data->presents->zip}}</td>
               
                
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

      
      window.onafterprint = function(){                   
        window.close();          
      }
      
  </script>

@endpush