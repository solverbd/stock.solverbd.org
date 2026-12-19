@extends('layouts.master')

@section('title', 'Report | Supplier Due Report')

@push('css')
  <!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
    
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Supplier Due Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Supplier Due report</li>
    </ul>
  </div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
  <form action="" method="post" id="quotationSearch" class="row table-bg mt-2 p-2">
    @csrf 
    <div class="col-md-3">
      <div class="form-group">
        <p class="mb-0 font-weight-bold">Total Purchase Due: {{ number_format($purchase_due,2) }}</p> 
        <p class="mb-0 font-weight-bold">Total Workshop Due: {{ number_format($workshop_due,2) }}</p> 
      </div>          
    </div>
    <div class="col-md-8">
      <div class="form-group">            
        <label for="" class="font-weight-bold mb-0">Select Supplier:</label>
        <select name="supplier" class="supplier form-control text-capitalize" onchange="supplierf(value)" >
          <option value="">Select Supplier</option>
          @foreach($suppliers as $key=>$data)
            <option value="{{ $data->supplier_id }}">{{ strtolower($data->company_name) }}</option>
          @endforeach
        </select>
      </div>  
    </div> 
    <div class="col-md-1">
      <a class="btn btn-sm btn-primary mt-3" href="{{ route('report.supplier-due-report-print') }}" target="_blank">Print</a>
    </div> 
  </form>


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="quotationTable">
        <thead class="bg-primary text-center">              
          <th class="align-middle">SL#</th>
          <th class="align-middle" >Supplier</th>
          <th class="align-middle" >Purchase Due</th>                   
          <th class="align-middle" >Workshop Due</th>                   
          <th class="align-middle">Action</th> 
        </thead>
        <tbody class="all_data">
          @forelse($suppliers as $key=>$data)
            @php                            
              $net_purchase = App\Model\Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->where('supplier_id', $data->supplier_id)->sum('due_amount');
              $net_workshop = App\Model\Workshop_bill_master::where('company_id', $company_id)->where('due_amount','>',0)->whereNotNull('approved_by')->where('supplier_id', $data->supplier_id)->sum('due_amount');
            @endphp
            <tr>
              <td class="text-center">{{ ++$key }}</td>
              <td class="text-capitalize" >{{ strtolower($data->company_name) }}</td>
              <td class="text-center pr-2">{{ number_format($net_purchase,2) }}</td>
              <td class="text-center pr-2">{{ number_format($net_workshop,2) }}</td>
              <td class="pl-0 pr-0 text-center" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('{{ $data->supplier_id }}')" style="font-size: 10px;" >Details</button>                
              </td>                                   
            </tr>
          @empty
            <tr>
              <td class="font-weight-bold text-center" colspan="5">Supplier Due Empty!!! </td>
            </tr>
          @endforelse          
        </tbody>
      </table>
    </div>
  </div>

  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 req_result"></div>
  </div>



      {{-- pending due detail  modal start--}}  
    <div class="modal fade" id="due_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Due Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="result">
              
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            
          </div>
        </div>
      </div>
    
    </div>
      {{-- pending due detail  modal end--}}

  



@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#quotationTable').DataTable({
      paging: false
    });
    

    var token = $('#token').val();

    /// details function
    function detailsf(supplier_id) {
      $.ajax({
        type:"post",
        url:"{{ route('report.supplier-due-details') }}",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#due_details').modal('show');
          console.log(result);
        }
      });      
    }



    /// search function
    function supplierf(supplier_id) {
      if (supplier_id.length) {
        $.ajax({
          type:"post",
          url:"{{ route('report.supplier-due-search') }}",
          data:{
            'supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.default').addClass('d-none'); 
            $('.show').removeClass('d-none');
            $('.req_result').html(result);
            $('#resultTable').DataTable({
              paging: false,
            });            
          }
        });
      }else{
        $('.default').removeClass('d-none'); 
        $('.show').addClass('d-none');
        $('.req_result').html('');
      }
    }



  </script>

@endpush