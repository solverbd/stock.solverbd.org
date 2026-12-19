@extends('layouts.master')

@section('title','Setting | Compnay Profile')

@push('css')
  

@endpush

@section('breadcrumb')
  <div class="app-title">
      <div>
        <h1><i class="fa fa-truck"></i>Company</h1>
        <p>Company Profile</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
        <li class="breadcrumb-item">Bank</li>
      </ul>
    </div>
@endsection

@section('content')

  <input type="hidden" id="token" value="{{ csrf_token() }}"> 

  <div class="app-title px-3 pb-0 mb-0 mt-1 row ">
    <div class="col-md-12">
      <i class="fa fa-plus btn btn-sm btn-primary mb-2" data-toggle="modal" data-target="#registration" >&nbsp;New Bank Account</i>
    </div>
    <div class="col-md-12">
      <table class="table table-hover table-bordered" id="clientTable">
        <thead class="text-center align-middle bg-primary text-white">
          <tr>                   
            <th style="width: 25px;" >SL#</th>
            <th>Bank Name</th>
            <th>Branch Name</th>
            <th>Account Name</th>
            <th>Account NO</th>
            <th>Routing NO</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">
          @foreach($bank as $key=>$data)
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->bank_name }}</td>
              <td>{{ $data->branch_name }}</td>
              <td>{{ $data->account_name }}</td>
              <td>{{ $data->account_no }}</td>
              <td>{{ $data->routing_no }}</td>
              <td>{{ $data->address }}</td>
              <td>
                <i class="fa fa-edit btn btn-sm btn-primary p-1" onclick="editf('{{ $data->bank_id }}')"  ></i>
                <i class="fa fa-trash btn btn-sm btn-primary p-1" onclick="deletef('{{ $data->bank_id }}')"  ></i>
              </td>
            </tr>
          @endforeach
          
        </tbody>
      </table>
    </div>
  </div>




  {{-- group edit form start --}}
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="details_title">Compnay Information Edit Form</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">          
          	<form action="{{route('setting.bank-update')}}" method="post" id="bankeditForm">
              @csrf
              @method('put')
              	<div class="edit_result">
	            </div>
           	</form>
        </div>       
      </div>
    </div>
  </div>
  {{-- group edit form end --}}

@endsection

@push('js')

  <script>


    function editf(bank_id) {
    	var token = $('#token').val();
	    $.ajax({
	      type:"post",
	      url:"{{ route('setting.bank-edit') }}",
	      data:{
	      	'bank_id':bank_id, '_token':token,
	      },
	      success:function(result){
	      	$('.edit_result').html(result);
	      	$('#editModal').modal('show');
	      }
	    });
      
    }


  </script>


@endpush
