@extends('layouts.master')

@section('title', 'Report | Purchase Return Report')

@push('css')
	<!-- JQuery DataTable Css -->
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
	
@endsection

@section('breadcrumb')
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Purchase Return Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Purchase Return report</li>
	  </ul>
	</div>
@endsection

@section('content')
  
  <input type="hidden" value="{{ csrf_token() }}" id="token">
	<div class="table-bg mt-2 p-2 row ">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered " id="purchase">
        <thead class="text-center bg-primary" >
          <tr>                   
            <th>SL#</th>
            <th>Supplier</th>
            <th>lot_no</th>
            <th>Invoice No</th>
            <th>Note</th>                    
            <th>Return Date</th>                    
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">
          @foreach($return as $key=>$data)
            <tr>
              <td>{{ $key+1 }}</td>
              <td>{{ $data->supplier->company_name }}</td>
              <td>{{ $data->lot_no }}</td>
              <td>{{ $data->invoice_no }}</td>
              <td>{{ $data->note }}</td>
              <td>{{ $data->created_at->format('F d, Y') }}</td>
              <td class="pl-0 pr-0" >
                <button class="btn btn-sm btn-primary mt-1" onclick="quotation_printf(id)" id="{{ $data->pur_return_id }}"  style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="{{ $data->pur_return_id }}"  style="font-size: 10px;" >Details</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
		</div>
	</div>


      {{-- quotation detail  modal start--}}
  <div class="modal fade" id="return_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Requisition Detail</h5>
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
      {{-- quotation detail  modal end--}}



	

@endsection

@push('js')
	 <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#purchase').DataTable({
      paging: false,
    });

    var token = $('#token').val();
    /// quotation print function
    function quotation_printf(pur_return_id) {
      
      $.ajax({
        type:'post',
        url:"{{ route('report.print_pur_return_check') }}",
        data:{
          'pur_return_id':pur_return_id, '_token':token,
        },
        success:function(result){
          if(result == 1){            
            window.open("purchase_return_details/"+pur_return_id);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }


    /// details function
    function detailsf(pur_return_id) {
      $.ajax({
        type:"post",
        url:"{{ route('report.purchase_return_show') }}",
        data:{
          'pur_return_id':pur_return_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#return_detail').modal('show');
        }

      });
      
    }



  </script>

@endpush