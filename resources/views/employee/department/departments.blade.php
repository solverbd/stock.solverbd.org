@extends('layouts.master')

@section('title', 'Department')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Departments List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Departments</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Department</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('create.department') }}" id="departmenInsertForm" method="post">
	      	@csrf
		        <input type="text" name="department" onkeyup="department_name_check()" class="form-control" id="addDepartment" placeholder="Enter Department Name..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="department_check"></span>
	            <span class="text-danger" id="department_name_check"></span>

		        @foreach($errors->get('department') as $message)
		        	<span class="text-danger">{{ $message }}</span>
		        @endforeach
		      
			    <div class="modal-footer pb-0">
			        <button type="submit" id="department_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Department</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>DEPARTMENT NAME</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_department as $department)
		        <tr id="delete_depa{{ $department->department_id }}">
		          <td>
		          	<span id="main{{ $department->department_id }}">{{ $department->dept_name }}</span>
		          	<input type="hidden" onkeyup="depa_name_update_check('{{ $department->department_id }}')" id="hid{{ $department->department_id }}" value="{{ $department->dept_name }}">
		          	<span id="msg_show{{ $department->department_id }}"></span>
		          </td>
		          <td>
		          	@if($department->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $department->department_id }}" onclick="editDepa(id)" id="{{ $department->department_id }}" data-toggle="tooltip" data-placement="top" title="Edit Department" ><i class="fa fa-pencil" aria-hidden="true" ></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update depa_submit upd{{ $department->department_id }}" onclick="updateDepa(id)" id="{{ $department->department_id }}" data-toggle="tooltip" data-placement="top" title="Update Department" ><i class="fa fa-check" aria-hidden="true"></i></button>

		          	@if($department->status == 1)
						<a href="{{ route('active.department',$department->department_id) }}" class="btn btn-primary btn-sm"><i class="fa fa-battery-full" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Active Department" ></i></a>
		          	@else
						<a href="{{ route('inactive.department',$department->department_id) }}" class="btn btn-warning btn-sm"><i class="fa fa-battery-empty" aria-hidden="true" data-placement="top" title="Inactive Department"  ></i></a>
		          	@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteDepa(id)" id="{{ $department->department_id }}" data-toggle="tooltip" data-placement="top" title="Delete Department" ><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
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
		function editDepa(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Department Section */
		function updateDepa(id) {
			var department = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.department') }}",
				data: {
					'_token': token,
					'department_id': id,
					'department': department,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(department);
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
		function deleteDepa(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.department') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Departments Using Employee !!')
					} else {
						$('#delete_depa' + id).remove();
					}
				}
			});
		}

		/* Department Name Has Check */
		function department_name_check() {
			var department = $('#addDepartment').val();
			$.ajax({
				type: 'post',
				url: "{{ route('department_name_check') }}",
				data: {
					'_token': token,
					'department': department,
				},
				success:function (data) {
					if (data != 0) {
						$('#department_name_check').text('This Name Already Has Taken');
						$('#department_submit').attr("disabled", true);
                		$('#department_submit').addClass("btn-danger");
					} else {
						$('#department_name_check').text('');
						$('#department_submit').attr("disabled", false);
						$('#department_submit').removeClass('btn-danger');
						$('#department_submit').addClass('btn-primary');
						$('#department_submit').show();
					}
				}
			});
		}

		/* Update Department Name Has Check */
		function depa_name_update_check(id) {
			var department = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('department_name_check') }}",
				data: {
					'_token': token,
					'department': department,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">this name has already taken</span>');
						$('.depa_submit').attr('disabled', true);
						$('.depa_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.depa_submit').attr('disabled', false);
						$('.depa_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#departmenInsertForm').submit(function () {
			departmentInsertValueCheck();
			if (departmentInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function departmentInsertValueCheck() {
			var addDepartment = $('#addDepartment').val();
			var error = '';
			if (addDepartment == '') {
				error += 'Fill up required input field !!!';
				$('#addDepartment').css('border', '1px solid red');
				$('#department_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#addDepartment').keyup(function(){
			$('#addDepartment').css('border', '1px solid green');
			$('#department_check').hide();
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