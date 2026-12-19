@extends('layouts.master')

@section('title','Supplier Due ')

@push('css')


<style type="text/css">
	 .hovarImage:hover{
      
      transform: scale(2);
      transition: 0.2s;
  }
</style>

@endpush

@section('breadcrumb')

  <div class="app-title" >
      <div>
        <h1><i class="fa fa-dashboard"></i> Supplier Due</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fa fa-home fa-lg"></i></a></li>      
         <li class="breadcrumb-item active">Supplier Due</li>
      </ul>
    </div>

@endsection



@section('content')	

<input type="hidden" name="" id="token" value="{{ @csrf_token() }}">

<div class="p-2">
    <div class="tile">
        <div class="tile-body">
            <table class="table table-hover table-bordered" id="sampleTable">
                <thead style="background-color: #009688; color: white;">
                  <tr class="text-center">
                  
                    <th>Supplier Type</th>
                    <th>Supplier Company</th>
                    <th>Supplier Contact</th>
                    <th>Due Amount</th>                    
                    <th>Action</th>
                   	
                  </tr>
                </thead>
                <tbody>

		            @foreach($dues as $due)

						<tr>
							
							<td>{{ $due->supplier->supplier_type }}</td>
							<td>{{ $due->supplier->company_name }}</td>
							<td>{{ $due->supplier->SyName }}</td>
							<td>{{ $due->amount }}</td>
							<td> 

								<button type="button" class="btn btn-primary  text-uppercase" data-toggle="modal" data-target="#exampleModalCenter{{ $due->supplier->supplier_id }}">
								  Pay Due
								</button>

							</td>
							
						</tr>



							<!-- ------------------------------modal start --------------------------------------------->
						<div class="modal fade" id="exampleModalCenter{{ $due->supplier->supplier_id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
						  <div class="modal-dialog modal-dialog-centered" role="document">
						    <div class="modal-content">
						      <div class="modal-header">
						        <h5 class="modal-title" id="exampleModalCenterTitle">Pay Due</h5>
						        <button type="button" class="close" data-dismiss="modal"  aria-label="Close">
						          <span aria-hidden="true">&times;</span>
						        </button>
						      </div>
						      <div class="modal-body">
						           <div class="tile">
							          <form method="post" action="{{ route('supplier.duepaid.store') }}">
							          	@csrf
							            <div class="tile-body">
							                <div class="form-group">
							                  <label class="control-label">Supplier Name</label>
							                  <input class="form-control"  id="inputText" name="inputText" type="text" value="{{  $due->supplier->company_name }} " placeholder="Supplier Name" readonly="">

							                  <input type="hidden" name="supplier_id" value="{{ $due->supplier_id }}">
							                </div>
							                <div class="form-group">
							                  <label class="control-label">Amount</label>
							                  <input class="form-control" id="amount{{ $due->supplier_id }}" name="amount" type="text" placeholder="Amount" onkeyup="oldamount({{ $due->supplier_id }})">
							                  {{-- <div id="result{{ $due->supplier_id }}"></div> --}}
							                  @foreach($errors->get('amount') as $message)

												<span class="text-danger">{{ $message }}</span>
							                  @endforeach

							                  <input type="hidden" id="dueamount{{ $due->supplier_id }}"  value="{{ $due->amount }}">
							                </div>

											<div class="form-group">
							                  <label class="control-label">Return</label>
							                  <input class="form-control" id="return_amount{{ $due->supplier_id }}" name="return_amount" type="text" placeholder="Return Amount"> 
							                </div>

							            </div>
							            <div class="tile-footer">
							              	<button class="btn btn-primary" id="submitBtn{{ $due->supplier_id }}" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Submit</button>
							            </div>
							           </form>
							          </div>
						      </div>     
						    </div>
						  </div>
						</div>
							<!-- ------------------------------modal start -------------------------------------------->

					@endforeach
		             
                
                 
                </tbody>
            </table>
        </div>
    </div>
</div>
			



@endsection


@push('js')



<script>

	// function oldamount(id)
	// {
	// 	var amount = $('#amount'+id).val();
	// 	var dueamount = $('#dueamount'+id).val();
	// 	var token = $('#token').val();
	// 	var reg = /^[0-9]+$/;
	// 	if(amount == '')
	// 	{
	// 		$('#return_amount'+id).val('');
	// 	}else{

	// 		if(amount.match(reg))
	// 		{

	// 			$.ajax({
	// 				type: 'post',
	// 				url: "{{ url('check_due_amount') }}",
	// 				data:{
	// 					'id':id, 'amount':amount, '_token':token,
	// 				},
	// 				success: function(success)
	// 				{
	// 					if(success == 1)
	// 					{
	// 						var result =amount - dueamount;
	// 						$('#return_amount'+id).val(result);
	// 						$('#submitBtn'+id).attr('type', 'submit');

	// 					}else{

	// 						$('#return_amount'+id).val('');
	// 						$('#submitBtn'+id).attr('type', 'submit');
	// 					}


	// 				}

	// 			});
	// 		}else{
	// 			swal('Please give valid number');
	// 		}

	// 	}

	// }


@if(Session::has('message'))
var type = "{{Session::get('alert-type','info')}}"
switch (type) {
    case 'info':
        toastr.info("{{ Session::get('message') }}");
        break;
    case 'success':
        toastr.success("{{ Session::get('message') }}");
        break;
    case 'warning':
        toastr.warning("{{ Session::get('message') }}");
        break;
    case 'error':
        toastr.error("{{ Session::get('message') }}");
        break;
}
@endif
	
</script>


@endpush