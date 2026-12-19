@extends('layouts.master')

@section('title', 'Report | Pending Bill Report')

@push('css')
  <!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Pending Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Bad Debt</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
 
    @csrf
    <div class="content-background mt-2 p-2 ">
      <form method="post" id="searchForm"  class="row" >
        @csrf
        <div class="col-md-7">
          <div class="form-group">
            <input type="checkbox" id="factory_id" name="factory_id" class="factory_idBox" value="" onclick="factory_boxf()" >           
            <label for="factory_id" class="font-weight-bold">Select Factory:</label>
            <select class="form-control factory_id"  onchange="factoryf(value)">
              <option value="" >Select Factory</option>
              @foreach($client as $key=>$data)
                <option value="{{ $data->customer_id }}">{{ $data->company_name }}; {{ $data->location }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group mt-4">
            <button type="button" class="btn btn-sm btn-primary" onclick="searchf()" >Search</button>
          </div>
        </div>
      </form>
    </div>
  

  <div class="content-background mt-2 p-2 row default">
    <div class="col-md-12">
      <h4 class="text-right" >Total Due Amount:{{ number_format($total_due,2) }}</h4>
    </div>
    <div class="col-md-12">      
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >
          <tr>    
            <th>SL#</th>
            <th>Factory</th>
            <th>Due Amount</th>                      
            <th>Action</th>                    
          </tr>
        </thead>
        <tbody class="all_data">

          @foreach($old_bill as $key=>$data)
            @php
              $check = App\Model\Bill_master::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                    ->orWhere('bill_type', 'repair_bill')
                    ->orWhere('bill_type', 'software_setup_purpose');
                })->where('due_amount', '>',0)->where('paid_amount', '>', 0)->get();

              $old_amount = App\Model\Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount', '>',0)->where('paid_amount', '>', 0)->sum('due_amount');
              
            @endphp
            
            @if(count($check) == 0)
              <tr>   
                <td>{{ ++$sl }}</td>
                <td>
                  {{ $data->factory->company_name }}
                    <input type="hidden" class="factory_show{{ $data->customer_id }}" value="{{ $data->factory->company_name }}" >
                </td>
                <td class="text-right pr-2" >{{ number_format($old_amount,2) }}</td>
                <td>
                  <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('{{ $data->customer_id }}')" >Details</button>
                </td>

              </tr>

            @endif
          @endforeach

          @foreach($bill as $key=>$data)            
            @php           
              
              $new_amount = App\Model\Bill_master::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where(function ($query) {
                    $query->where('bill_type', 'new_bill')
                    ->orWhere('bill_type', 'repair_bill')
                    ->orWhere('bill_type', 'software_setup_purpose');
                })->where('due_amount', '>',0)->where('paid_amount', '>', 0)->sum('due_amount');
              $old_amount = App\Model\Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount', '>',0)->where('paid_amount', '>', 0)->sum('due_amount');
              $due_amount = $new_amount + $old_amount;
            
            @endphp

            <tr>   
              <td>{{ ++$sl }}</td>  
              <td>
                {{ $data->factory->company_name }}
                <input type="hidden" class="factory_show{{ $data->customer_id }}" value="{{ $data->factory->company_name }}" >
              </td>
              <td class="text-right pr-2" >{{ number_format($due_amount,2) }}</td>
              <td>
                <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('{{ $data->customer_id }}')" >Details</button>
              </td>

            </tr>
            
          @endforeach

          
          
        </tbody>
      </table>
    </div>
  </div>  

  <div class="content-background mt-2 p-2 row search d-none ">    
    <div class="col-md-12">
      <div class="row search_result"></div>
    </div>
  </div>


      {{-- factory bill detail  modal start--}}  
        <div class="modal fade" id="bill_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">All Bill Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                
              </div>
              <div class="modal-body">
                <h4><span class="factory_show" ></span></h4>
              </div>
              <div class="modal-body ">
                
                <table class="table table-striped table-hover" >
                  <thead class="text-center" >
                    <th>SL#</th>
                    <th>Bill No</th>
                    <th>Net Amount</th>
                    <th>Paid Amount</th>
                    <th>Due Amount</th>
                    <th>Money Receipt</th>
                  </thead>
                  <tbody class="result" >
                    
                  </tbody>

                </table>
                

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </div>
        
        </div>

      {{-- factory bill detail  modal end--}}



      {{-- single bill detail  modal start--}}  
        <div class="modal fade" id="single_bill_dtls" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Bill Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                
              </div>
              <div class="modal-body">
                <h4><span class="factory_show" ></span></h4>
              </div>
              <div class="modal-body sing_bill_result">                

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </div>
        
        </div>

      {{-- single bill detail  modal end--}}



  

@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('#billTable').DataTable({
        "order": [[ 0, "asc" ]]
    });


    
    $('.date').datepicker({  

       format: 'dd-mm-yyyy'

     });
    var token = $('#token').val();


    /// details function
    function detailsf(factory_id) {
      var company = $('.factory_show'+factory_id).val();
      $.ajax({
        type:"post",
        url:"{{ route('bad-debt.received-bill-details') }}",
        data:{
          'factory_id':factory_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
          $('.factory_show').text(company);
        }
      });      
    }


    function single_bill_dtlsf(bill_no) {
      $.ajax({
        type:"post",
        url:"{{ route('report.pending_sing_bill_details') }}",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.sing_bill_result').html(result);
          $('#single_bill_dtls').modal('show');        }

      });
      
    }


    function searchf() {
     var data = $('#searchForm').serialize();
      if (factory_id == '') {
        $('.default').removeClass('d-none');
        $('.search').addClass('d-none');
        $('.search_result').html('');
      }else{
        $.ajax({
          type:"post",
          url:"{{ route('report.pending_bill_search') }}",
          data:data,
          success:function(result){
            if (result == 0) {
              $('.default').removeClass('d-none');
              $('.search').addClass('d-none');
              $('.search_result').html('');
            }else{
              $('.search').removeClass('d-none');
              $('.search_result').html(result);
              $('.default').addClass('d-none');
              $('#billResultTable').DataTable();
            }
            
          }
        });
      }
      
    }
    
    
    



    function bill_daysboxf() {
      var bill_days = $('.bill_days').val();
      if ($('.bill_daysBox').is(':checked')) {
        $('.bill_daysBox').val(bill_days);
      }else{
        $('.bill_daysBox').val(0);
        $('.bill_days').val(0);
      }
    } 


    function factory_boxf() {
      var factory_id = $('.factory_id').val();
      if ($('.factory_idBox').is(':checked')) {
        $('.factory_idBox').val(factory_id);
      }else{
        $('.factory_idBox').val('');
        $('.factory_id').val('');
      }
    }


        /// factory change function
    function factoryf(factory_id) {
      if ($('.factory_idBox').is(':checked')) {
        $('.factory_idBox').val(factory_id);
      }else{
        $('.factory_idBox').val('');
      }
    } 


        /// factory change function
    function bill_daysf(day) {
      if ($('.bill_daysBox').is(':checked')) {
        $('.bill_daysBox').val(day);
      }else{
        $('.bill_daysBox').val('');
      }
    }








  </script>

@endpush