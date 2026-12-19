@extends('layouts.master')

@section('title', 'Gender')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Gender List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Gender</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Gender</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.gender') }}" id="GenderInsertForm" method="post">
	      	@csrf
		        <input type="text" name="gender" onkeyup="gender_name_check()" class="form-control" id="Gender" placeholder="Enter Gender Name..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="gender_check"></span>
	            <span class="text-danger" id="gender_name_check"></span>

		        @foreach($errors->get('gender') as $message)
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
			        <button type="submit" id="gender_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Gender</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>GENDER NAME</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_gender as $gender)
		        <tr id="delete_gender{{ $gender->gender_id }}">
		          <td>
		          	<span id="main{{ $gender->gender_id }}">{{ $gender->gender }}</span>
		          	<input type="hidden" onkeyup="gender_name_update_check('{{ $gender->gender_id }}')" id="hid{{ $gender->gender_id }}" value="{{ $gender->gender }}">
		          	<span id="msg_show{{ $gender->gender_id }}"></span>
		          </td>
		          <td>
		          	@if($gender->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $gender->gender_id }}" onclick="editGender(id)" id="{{ $gender->gender_id }}" data-toggle="tooltip" data-placement="top" data-original-title="Edit Gender" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update gender_submit upd{{ $gender->gender_id }}" onclick="updateGender(id)" id="{{ $gender->gender_id }}" data-toggle="tooltip" data-placement="top" title="Update Gender" ><i class="fa fa-check" aria-hidden="true"></i></button>

		          	@if($gender->status == 1)
		          		<a href="{{ route('active.gender',$gender->gender_id) }}" class="btn btn-sm bg-primary text-white" data-toggle="tooltip" data-placement="top" title="Active Gender" ><i class="fa fa-battery-full" aria-hidden="true"></i></a>
		          	@else
		          		<a href="{{ route('inactive.gender',$gender->gender_id) }}" class="btn btn-sm bg-warning text-white" data-toggle="tooltip" data-placement="top" title="Inactive Gender" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
		          	@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteGender(id)" id="{{ $gender->gender_id }}" data-toggle="tooltip" data-placement="top" title="Delete Gender" ><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
		          </td>
		        </tr>
		    @endforeach
	      </tbody>
	    </table>
	  </div>
	</div>
@endsection

@push('js')
	<script type="text/javascript" >
		$('.update').hide();
		token = $('#token').val();

		/* Edit Gender Section */
		function editGender(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Gender Section */
		function updateGender(id) {
			var gender = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.gender') }}",
				data: {
					'_token': token,
					'gender_id': id,
					'gender': gender,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(gender);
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

		/* Delete Gender Section */
		function deleteGender(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.gender') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Gender Using Employee !!')
					} else {
						$('#delete_gender' + id).remove();
					}	
				}
			});
		}

		/* Gender Name Has Check */
		function gender_name_check() {
			var gender = $('#Gender').val();
			$.ajax({
				type: 'post',
				url: "{{ route('gender.name.check') }}",
				data: {
					'_token': token,
					'gender': gender,
				},
				success:function (data) {
					if (data != 0) {
						$('#gender_name_check').text('This Name Already Has Taken');
						$('#gender_submit').attr("disabled", true);
                		$('#gender_submit').addClass("btn-danger");
					} else {
						$('#gender_name_check').text('');
						$('#gender_submit').attr("disabled", false);
						$('#gender_submit').removeClass('btn-danger');
						$('#gender_submit').addClass('btn-primary');
						$('#gender_submit').show();
					}
				}
			});
		}

		/* Update Gender Has Check */
		function gender_name_update_check(id) {
			var gender = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('gender.name.check') }}",
				data: {
					'_token': token,
					'gender': gender,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">this name has already taken</span>');
						$('.gender_submit').attr('disabled', true);
						$('.gender_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.gender_submit').attr('disabled', false);
						$('.gender_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#GenderInsertForm').submit(function () {
			genderInsertValueCheck();
			if (genderInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function genderInsertValueCheck() {
			var Gender = $('#Gender').val();
			var error = '';
			if (Gender == '') {
				error += 'Fill up required input field !!!';
				$('#Gender').css('border', '1px solid red');
				$('#gender_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		 /* Error Remove With KeyUP */
		$('#Gender').keyup(function(){
			$('#Gender').css('border', '1px solid green');
			$('#gender_check').hide();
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