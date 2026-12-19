@extends('layouts.master')

@section('title', 'Religion')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Religion List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Religions</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Religion</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.religion') }}" id="ReliInsertForm" method="post">
	      	@csrf
		        <input type="text" name="religion" onkeyup="religion_name_check()" class="form-control" id="Religion" placeholder="Enter Religion..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="religion_check"></span>
	            <span class="text-danger" id="religion_name_check"></span>

		        @foreach($errors->get('religion') as $message)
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
			        <button type="submit" id="religion_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Religion</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>RELIGION</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_religion as $religion)
		        <tr id="delete_religion{{ $religion->religion_id }}">
		          <td>
		          	<span id="main{{ $religion->religion_id }}">{{ $religion->religion }}</span>
		          	<input type="hidden" onkeyup="reli_name_update_check('{{ $religion->religion_id }}')" id="hid{{ $religion->religion_id }}" value="{{ $religion->religion }}">
		          	<span id="msg_show{{ $religion->religion_id }}"></span>
		          </td>
		          <td>
		          	@if($religion->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $religion->religion_id }}" onclick="editReligion(id)" id="{{ $religion->religion_id }}" data-toggle="tooltip"  data-placement="top" title="Edit Religion" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update religion_submit upd{{ $religion->religion_id }}" onclick="updateReligion(id)" id="{{ $religion->religion_id }}"  data-toggle="tooltip"  data-placement="top" title="Update Religion"><i class="fa fa-check" aria-hidden="true"></i></button>

		          	@if($religion->status == 1)
						<a href="{{ route('active.religion',$religion->religion_id) }}" class="btn btn-sm bg-primary text-white"  data-toggle="tooltip"  data-placement="top" title="Active Religion" ><i class="fa fa-battery-full" aria-hidden="true"></i></a>
		          	@else
						<a href="{{ route('inactive.religion',$religion->religion_id) }}" class="btn btn-sm bg-warning text-white"  data-toggle="tooltip"  data-placement="top" title="Inactive Religion" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
		          	@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteReligion(id)" id="{{ $religion->religion_id }}"><i class="fa fa-trash fa-lg" aria-hidden="true"  data-toggle="tooltip"  data-placement="top" title="Delete Religion" ></i></button>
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

		/* Edit Religion Section */
		function editReligion(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Religion Section */
		function updateReligion(id) {
			var religion = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.religion') }}",
				data: {
					'_token': token,
					'religion_id': id,
					'religion': religion,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(religion);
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

		/* Delete Religion Section */
		function deleteReligion(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.religion') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Religion Using Employee !!')
					} else {
						$('#delete_religion' + id).remove();
					}
				}
			});
		}

		/* Religion Has Check */
		function religion_name_check() {
			var religion = $('#Religion').val();
			$.ajax({
				type: 'post',
				url: "{{ route('religion.name.check') }}",
				data: {
					'_token': token,
					'religion': religion,
				},
				success:function (data) {
					if (data != 0) {
						$('#religion_name_check').text('This Name Already Has Taken');
						$('#religion_submit').attr("disabled", true);
                		$('#religion_submit').addClass("btn-danger");
					} else {
						$('#religion_name_check').text('');
						$('#religion_submit').attr("disabled", false);
						$('#religion_submit').removeClass('btn-danger');
						$('#religion_submit').addClass('btn-primary');
						$('#religion_submit').show();
					}
				}
			});
		}

		/* Update Religion Has Check */
		function reli_name_update_check(id) {
			var religion = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('religion.name.check') }}",
				data: {
					'_token': token,
					'religion': religion,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">This name has already taken</span>');
						$('.religion_submit').attr('disabled', true);
						$('.religion_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.religion_submit').attr('disabled', false);
						$('.religion_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#ReliInsertForm').submit(function () {
			reliInsertValueCheck();
			if (reliInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function reliInsertValueCheck() {
			var religion = $('#Religion').val();
			var error = '';
			if (religion == '') {
				error += 'Fill up required input field !!!';
				$('#Religion').css('border', '1px solid red');
				$('#religion_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#Religion').keyup(function(){
			$('#Religion').css('border', '1px solid green');
			$('#religion_check').hide();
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