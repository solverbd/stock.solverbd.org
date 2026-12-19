@extends('layouts.master')

@section('title', 'Designation')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Designation List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Designations</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Designation</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.designation') }}" id="designationInsertForm" method="post">
	      	@csrf
	      		<div class="form-row">
	      		    <div class="col-md-6">
	      		        <div class="form-group">
	        		        <input type="text" name="designation" onkeyup="designation_name_check()" class="form-control" id="Designation" placeholder="Enter Designation Name..." autocomplete="off">

	        		        <!-- jequery message -->
	        	            <span class="text-danger" id="designation_check"></span>
	        	            <span class="text-danger" id="designation_name_checking"></span>

	        		        @foreach($errors->get('designation') as $message)
	        		        	<span class="text-danger">{{ $message }}</span>
	        		        @endforeach
	      		        </div>
	      		    </div>

	      		    <div class="col-md-6">
	      		        <div class="form-group">
	      		        	<div class="input-group">
	      		        	  <select name="status" class="custom-select">
	      		        	    <option selected=" " value="1">Active</option>
	      		        	    <option value="0">Inactive</option>  
	      		        	  </select>
	      		        	</div>
	      		        </div>
	      		    </div>
	      		</div>
		        
				<div class="form-row">
					<div class="col-md-6">
						<div class="form-group">
			    	        <input type="text" name="designation_min_salary" class="form-control" id="addDepartment" placeholder="Enter Min Salary..." autocomplete="off">

			    	        <!-- jequery message -->
			                <span class="text-danger" id="department_check"></span>

			    	        @foreach($errors->get('designation_min_salary') as $message)
			    	        	<span class="text-danger">{{ $message }}</span>
			    	        @endforeach
						</div>
					</div>

					<div class="col-md-6">
						<div class="form-group">
			    	        <input type="text" name="designation_max_salary" class="form-control" id="addDepartment" placeholder="Enter Max Salary..." autocomplete="off">

			    	        <!-- jequery message -->
			                <span class="text-danger" id="department_check"></span>

			    	        @foreach($errors->get('designation_max_salary') as $message)
			    	        	<span class="text-danger">{{ $message }}</span>
			    	        @endforeach
	    	    		</div>	
	    	    	</div>
				</div>
                
		      
			    <div class="modal-footer pb-0">
			        <button type="submit" id="designation_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Designation</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>DESIGNATION</th>
	          <th>MIN_SALARY</th>
	          <th>MAX_SALARY</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_designation as $designation)
		        <tr id="delete_desig{{ $designation->designation_id }}">
		          <td>
		          	<span id="main{{ $designation->designation_id }}">{{ $designation->designation }}</span>
		          	<input type="hidden" onkeyup="desig_name_update_check('{{ $designation->designation_id }}')" id="hid{{ $designation->designation_id }}" value="{{ $designation->designation }}">
		          	<span id="msg_show{{ $designation->designation_id }}"></span>
		          </td>

		          <td>
		          	<span id="min{{ $designation->designation_id }}">{{ $designation->designation_min_salary }}</span>
		          	<input type="hidden" onkeyup="depa_name_update_check('{{ $designation->designation_id }}')" id="min_hid{{ $designation->designation_id }}" value="{{ $designation->designation_min_salary }}">
		          	<span id="msg_show{{ $designation->designation_id }}"></span>
		          </td>

		          <td>
		          	<span id="max{{ $designation->designation_id }}">{{ $designation->designation_max_salary }}</span>
		          	<input type="hidden" onkeyup="depa_name_update_check('{{ $designation->designation_id }}')" id="max_hid{{ $designation->designation_id }}" value="{{ $designation->designation_max_salary }}">
		          	<span id="msg_show{{ $designation->designation_id }}"></span>
		          </td>

		          <td>
		          	@if($designation->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $designation->designation_id }}" onclick="editDesig(id)" id="{{ $designation->designation_id }}" data-toggle="tooltip" data-placement="top" title="Edit Designation" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update desig_submit upd{{ $designation->designation_id }}" onclick="updateDesig(id)" id="{{ $designation->designation_id }}" 
		          		data-placement="top" data-toggle="tooltip" title="Update Designation" ><i class="fa fa-check" aria-hidden="true"></i></button>

					@if($designation->status == 1)
		          		<a href="{{ route('active.designation',$designation->designation_id) }}" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Active Designation" ><i class="fa fa-battery-full" aria-hidden="true"></i></a>
					@else
		          		<a href="{{ route('inactive.designation',$designation->designation_id) }}" class="btn btn-warning btn-sm" data-toggle="tooltip"  data-placement="top" title="Inactive Designation" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
					@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteDesig(id)" id="{{ $designation->designation_id }}" data-toggle="tooltip" data-placement="top" title="Delete Designation" ><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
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

		/* Edit Designation Section */
		function editDesig(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('#min' + id).hide();
			$('#min_hid' + id).attr('type', 'text').addClass('form-control');
			$('#max' + id).hide();
			$('#max_hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Designation Section */
		function updateDesig(id) {
			var designation = $('#hid' + id).val();
			var designation_min_salary = $('#min_hid' + id).val();
			var designation_max_salary = $('#max_hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.designation') }}",
				data: {
					'_token': token,
					'designation_id': id,
					'designation': designation,
					'designation_min_salary': designation_min_salary,
					'designation_max_salary': designation_max_salary,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(designation);
						$('#min_hid' + id).attr('type', 'hidden');
						$('#min' + id).show();
						$('#min' + id).text(designation_min_salary);
						$('#max_hid' + id).attr('type', 'hidden');
						$('#max' + id).show();
						$('#max' + id).text(designation_max_salary);
						$('.edit' + id).show();
						$('.upd' + id).hide();
					} else {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#min_hid' + id).attr('type', 'hidden');
						$('#min' + id).show();
						$('#max_hid' + id).attr('type', 'hidden');
						$('#max' + id).show();
						$('.edit' + id).show();
						$('.upd' + id).hide();
					}
				}
			});
		}

		/* Delete Designation Section */
		function deleteDesig(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.designation') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					//console.log(data);
					if (data == 0) {
						alert('Please First Time Delete This Designation Using Employee !!')
					} else {
						$('#delete_desig' + id).remove();
					}
				}
			});
		}

		/* Designation Name Has Check */
		function designation_name_check() {
			var designation = $('#Designation').val();
			$.ajax({
				type: 'post',
				url: "{{ route('designation.name.check') }}",
				data: {
					'_token': token,
					'designation': designation,
				},
				success:function (data) {
					if (data != 0) {
						$('#designation_name_checking').text('This Name Already Has Taken');
						$('#designation_submit').attr("disabled", true);
                		$('#designation_submit').addClass("btn-danger");
					} else {
						$('#designation_name_checking').text('');
						$('#designation_submit').attr("disabled", false);
						$('#designation_submit').removeClass('btn-danger');
						$('#designation_submit').addClass('btn-primary');
						$('#designation_submit').show();
					}
				}
			});
		}

		/* Update Designation Name Has Check */
		function desig_name_update_check(id) {
			var designation = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('designation.name.check') }}",
				data: {
					'_token': token,
					'designation': designation,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">this name has already taken</span>');
						$('.desig_submit').attr('disabled', true);
						$('.desig_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.desig_submit').attr('disabled', false);
						$('.desig_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#designationInsertForm').submit(function () {
			designationInsertValueCheck();
			if (designationInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function designationInsertValueCheck() {
			var Designation = $('#Designation').val();
			var error = '';
			if (Designation == '') {
				error += 'Fill up required input field !!!';
				$('#Designation').css('border', '1px solid red');
				$('#designation_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#Designation').keyup(function(){
			$('#Designation').css('border', '1px solid green');
			$('#designation_check').hide();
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