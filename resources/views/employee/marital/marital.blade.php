@extends('layouts.master')

@section('title', 'Marital')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Marital Status List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Marital Status</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Marital Status</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.marital') }}" id="MaritalInsertForm" method="post">
	      	@csrf
		        <input type="text" name="marital_status" onkeyup="marital_name_check()" class="form-control" id="Marital" placeholder="Enter Marital Status..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="marital_check"></span>
	            <span class="text-danger" id="marital_name_check"></span>

		        @foreach($errors->get('marital_status') as $message)
		        	<span class="text-danger">{{ $message }}</span>
		        @endforeach

		        <br>

		        <div class="input-group">
		          <select name="status" class="custom-select">
		            <option selected=" " value="1">Active</option>
		            <option value="0">Inactive</option>  
		          </select>
		        </div>
		      
			    <div class="modal-footer pb-0">
			        <button type="submit" id="marital_submit" class="btn btn-primary">Save</button>
			    </div>
		    </form>
	      </div>
	    </div>
	  </div>
	</div>
	<!-- End Modal -->

	<input type="hidden" id="token" value="{{ csrf_token() }}">
	<div class="col-md-12">
	  <div class="tile">
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Marital Status</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>MARITAL STATUS</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_marital as $marital)
		        <tr id="delete_marital{{ $marital->marital_id }}">
		          <td>
		          	<span id="main{{ $marital->marital_id }}">{{ $marital->marital_status }}</span>
		          	<input type="hidden" onkeyup="marital_name_update_check('{{ $marital->marital_id }}')" id="hid{{ $marital->marital_id }}" value="{{ $marital->marital_status }}">
		          	<span id="msg_show{{ $marital->marital_id }}"></span>
		          </td>
		          <td>
		          	@if($marital->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $marital->marital_id }}" onclick="editMarital(id)" id="{{ $marital->marital_id }}"
		          		data-toggle="tooltip"  data-placement="top" title="Edit Marital" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update marital_submit upd{{ $marital->marital_id }}" onclick="updateMarital(id)" id="{{ $marital->marital_id }}" data-toggle="tooltip"  data-placement="top" title="Update Marital" ><i class="fa fa-check" aria-hidden="true"></i></button>

		          	@if($marital->status == 1)
						<a href="{{ route('active.marital',$marital->marital_id) }}" class="btn btn-sm bg-primary text-white" data-toggle="tooltip"  data-placement="top" title="Active Marital" ><i class="fa fa-battery-full" aria-hidden="true"></i></a>
		          	@else
						<a href="{{ route('inactive.marital',$marital->marital_id) }}" class="btn btn-sm bg-warning text-white" data-toggle="tooltip"  data-placement="top" title="Inactive Marital" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
		          	@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteMarital(id)" id="{{ $marital->marital_id }}"><i class="fa fa-trash fa-lg" aria-hidden="true" data-toggle="tooltip"  data-placement="top" title="Delete Marital" ></i></button>
		          </td>
		        </tr>
		    @endforeach
	      </tbody>
	    </table>
	  </div>
	</div>
@endsection



@push('js')
	<script type="text/javascript" charset="utf-8" async defer>
		$('.update').hide();
		token = $('#token').val();

		/* Edit Department Section */
		function editMarital(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Department Section */
		function updateMarital(id) {
			var marital_status = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.marital') }}",
				data: {
					'_token': token,
					'marital_id': id,
					'marital_status': marital_status,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(marital_status);
						$('.edit' + id).show();
						$('.upd' + id).hide();
					} else {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('.edit' + id).show();
						$('.upd' + id).hide();
					}
				}
			});
		}

		/* Delete Department Section */
		function deleteMarital(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.marital') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Marital Status Using Employee !!')
					} else {
						$('#delete_marital' + id).remove();
					}
				}
			});
		}

		/* Department Name Has Check */
		function marital_name_check() {
			var marital_status = $('#Marital').val();
			$.ajax({
				type: 'post',
				url: "{{ route('marital.name.check') }}",
				data: {
					'_token': token,
					'marital_status': marital_status,
				},
				success:function (data) {
					if (data != 0) {
						$('#marital_name_check').text('This Name Already Has Taken');
						$('#marital_submit').attr("disabled", true);
                		$('#marital_submit').addClass("btn-danger");
					} else {
						$('#marital_name_check').text('');
						$('#marital_submit').attr("disabled", false);
						$('#marital_submit').removeClass('btn-danger');
						$('#marital_submit').addClass('btn-primary');
						$('#marital_submit').show();
					}
				}
			});
		}

		/* Update Department Name Has Check */
		function marital_name_update_check(id) {
			var marital_status = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('marital.name.check') }}",
				data: {
					'_token': token,
					'marital_status': marital_status,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">This name has already taken</span>');
						$('.marital_submit').attr('disabled', true);
						$('.marital_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.marital_submit').attr('disabled', false);
						$('.marital_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#MaritalInsertForm').submit(function () {
			maritalInsertValueCheck();
			if (maritalInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function maritalInsertValueCheck() {
			var marital = $('#Marital').val();
			var error = '';
			if (marital == '') {
				error += 'Fill up required input field !!!';
				$('#Marital').css('border', '1px solid red');
				$('#marital_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#Marital').keyup(function(){
			$('#Marital').css('border', '1px solid green');
			$('#marital_check').hide();
		});

		/* Toastr Massage Section Start */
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