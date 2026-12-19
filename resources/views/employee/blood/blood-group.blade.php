@extends('layouts.master')

@section('title', 'Blood Group')

@push('css')
	
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Blood Group List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Blood Group</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Blood Group</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.blood.group') }}" id="BloodInsertForm" method="post">
		      @csrf
		        <input type="text" name="blood_group" onkeyup="blood_name_check()" class="form-control" id="bloodGroup" placeholder="Enter Department Name..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="blood_check"></span>

		        @foreach($errors->get('blood_group') as $message)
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
			    <button type="submit" id="blood_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Blood Group</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>BLOOD GROUP</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
            <tbody>
            	@foreach($all_blood as $blood)
      	        <tr id="delete_blood{{ $blood->blood_group_id }}">
      	          <td>
      	          	<span id="main{{ $blood->blood_group_id }}">{{ $blood->blood_group }}</span>
      	          	<input type="hidden" onkeyup="blood_name_update_check('{{ $blood->blood_group_id }}')" id="hid{{ $blood->blood_group_id }}" value="{{ $blood->blood_group }}" >
      	          	<span id="msg_show{{ $blood->blood_group_id }}"></span>
      	          </td>
      	          <td>
      	          	@if($blood->status == 1)
      	          		<button type="button" class="btn btn-primary btn-sm">Active</button>
      	          	@else
      					<button type="button" class="btn btn-warning btn-sm">Inactive</button>
      	          	@endif
      	          </td>
      	          <td class="text-center">
      	          	<button type="button" class="btn btn-primary btn-sm edit{{ $blood->blood_group_id }}" onclick="editBlood(id)" id="{{ $blood->blood_group_id }}" data-toggle="tooltip" data-placement="top" title="Edit Blood" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

      	          	<button type="button" class="btn btn-primary btn-sm update blood_submit upd{{ $blood->blood_group_id }}" onclick="updateBlood(id)" id="{{ $blood->blood_group_id }}" data-toggle="tooltip" data-placement="top" title="Update Blood" ><i class="fa fa-check" aria-hidden="true"></i></button>
					
					@if($blood->status == 1)
      	          		<a href="{{ route('active.blood', $blood->blood_group_id) }}" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Active Blood"><i class="fa fa-battery-full" aria-hidden="true"></i></a>
					@else
      	          		<a href="{{ route('inactive.blood', $blood->blood_group_id) }}" class="btn btn-warning btn-sm" data-toggle="tooltip" data-placement="top" title="Inactive Blood" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
					@endif

      	          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteBlood(id)" id="{{ $blood->blood_group_id }}" data-toggle="tooltip" data-placement="top" title="Delete Blood" ><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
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

		/* Edit Blood Group Section */
		function editBlood(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Blood Group Section */
		function updateBlood(id) {
			var blood_group = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.blood.group') }}",
				data: {
					'_token': token,
					'blood_group_id': id,
					'blood_group': blood_group,
				},
				success:function (data) {
					//alert(data);
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(blood_group);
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

		/* Delete Blood Group Section */
		function deleteBlood(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.blood.group') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Blood Group Using Employee !!');
					}else{
						$('#delete_blood' + id).remove();
					}
				}					
			});
		}

		/* Blood Group Name Has Check */
		function blood_name_check() {
			var blood_group = $('#bloodGroup').val();
			$.ajax({
				type: 'post',
				url: "{{ route('blood.name.check') }}",
				data: {
					'_token': token,
					'blood_group': blood_group,
				},
				success:function (data) {
					if (data != 0) {
						$('#blood_check').text('This Name Already Has Taken');
						$('#blood_submit').attr("disabled", true);
                		$('#blood_submit').addClass("btn-danger");
					} else {
						$('#blood_check').text('');
						$('#blood_submit').attr("disabled", false);
						$('#blood_submit').removeClass('btn-danger');
						$('#blood_submit').addClass('btn-primary');
						$('#blood_submit').show();
					}
				}
			});
		}

		/* Update Blood Group Name Has Check */
		function blood_name_update_check(id) {
			var blood_group = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('blood.name.check') }}",
				data: {
					'_token': token,
					'blood_group': blood_group,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">This name has already taken</span>');
						$('.blood_submit').attr('disabled', true);
						$('.blood_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.blood_submit').attr('disabled', false);
						$('.blood_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#BloodInsertForm').submit(function () {
			bloodInsertValueCheck();
			if (bloodInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function bloodInsertValueCheck() {
			var bloodGroup = $('#bloodGroup').val();
			var error = '';
			if (bloodGroup == '') {
				error += 'Fill up required input field !!!';
				$('#bloodGroup').css('border', '1px solid red');
				$('#blood_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#bloodGroup').keyup(function(){
			$('#bloodGroup').css('border', '1px solid green');
			$('#blood_check').hide();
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