@extends('layouts.master')

@section('title', 'Nationality')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Nationality List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Nationality</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Modal -->
	<div class="modal fade" id="department" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Employees Nationality</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      	<form action="{{ route('add.nationality') }}" id="NationalityInsertForm" method="post">
	      	@csrf
		        <input type="text" name="nationality" onkeyup="nationality_name_check()" class="form-control" id="Nationality" placeholder="Enter Nationality Name..." autocomplete="off">

		        <!-- jequery message -->
	            <span class="text-danger" id="nationality_check"></span>
	            <span class="text-danger" id="nationality_name_check"></span>

		        @foreach($errors->get('nationality') as $message)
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
			        <button type="submit" id="nationality_submit" class="btn btn-primary">Save</button>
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
	    <button type="button" class="btn btn-primary mr-1 mb-3"  data-toggle="modal" data-target="#department"><i class="fa fa-fw fa-plus mr-1"></i> Add Nationality</button>
	    <table class="table table-hover table-striped">
	      <thead>
	        <tr>
	          <th>DEPARTMENT NAME</th>
	          <th>STATUS</th>
	          <th class="text-center">ACTION</th>
	        </tr>
	      </thead>
	      <tbody>
	      	@foreach($all_nationality as $nationality)
		        <tr id="delete_nation{{ $nationality->nationality_id }}">
		          <td>
		          	<span id="main{{ $nationality->nationality_id }}">{{ $nationality->nationality }}</span>
		          	<input type="hidden" onkeyup="nation_name_update_check('{{ $nationality->nationality_id }}')" id="hid{{ $nationality->nationality_id }}" value="{{ $nationality->nationality }}">
		          	<span id="msg_show{{ $nationality->nationality_id }}"></span>
		          </td>
		          <td>
		          	@if($nationality->status == 1)
		          		<button type="button" class="btn btn-primary btn-sm">Active</button>
		          	@else
						<button type="button" class="btn btn-warning btn-sm">Inactive</button>
		          	@endif
		          </td>
		          <td class="text-center">
		          	<button type="button" class="btn btn-primary btn-sm edit{{ $nationality->nationality_id }}" onclick="editNation(id)" id="{{ $nationality->nationality_id }}" data-toggle="tooltip"  data-placement="top" title="Edit Nationality" ><i class="fa fa-pencil" aria-hidden="true"></i></button>

		          	<button type="button" class="btn btn-primary btn-sm update nation_submit upd{{ $nationality->nationality_id }}" onclick="updateNation(id)" id="{{ $nationality->nationality_id }}" data-toggle="tooltip"  data-placement="top" title="Update Nationality" ><i class="fa fa-check" aria-hidden="true"></i></button>

		          	@if($nationality->status == 1)
						<a href="{{ route('active.nationality', $nationality->nationality_id) }}" class="btn btn-primary btn-sm" data-toggle="tooltip"  data-placement="top" title="Active Nationality" ><i class="fa fa-battery-full" aria-hidden="true" ></i></a>
		          	@else
						<a href="{{ route('inactive.nationality', $nationality->nationality_id) }}" class="btn btn-warning btn-sm" data-toggle="tooltip"  data-placement="top" title="Inactive Nationality" ><i class="fa fa-battery-empty" aria-hidden="true"></i></a>
		          	@endif

		          	<button type="button" class="btn btn-danger btn-sm" onclick="deleteNation(id)" id="{{ $nationality->nationality_id }}" data-toggle="tooltip"  data-placement="top" title="Delete Nationality" ><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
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
		function editNation(id) {
			$('#main' + id).hide();
			$('#hid' + id).attr('type', 'text').addClass('form-control');
			$('.edit' + id).hide();
			$('.upd' + id).show();
		}

		/* Update Department Section */
		function updateNation(id) {
			var nationality = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('update.nationality') }}",
				data: {
					'_token': token,
					'nationality_id': id,
					'nationality': nationality,
				},
				success:function (data) {
					if (data == 1) {
						$('#hid' + id).attr('type', 'hidden');
						$('#main' + id).show();
						$('#main' + id).text(nationality);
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
		function deleteNation(id) {
			$.ajax({
				type: 'post',
				url: "{{ route('delete.nationality') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function (data) {
					if (data == 0) {
						alert('Please First Time Delete This Nationality Using Employee !!')
					} else {
						$('#delete_nation' + id).remove();
					}
					
				}
			});
		}

		/* Department Name Has Check */
		function nationality_name_check() {
			var nationality = $('#Nationality').val();
			$.ajax({
				type: 'post',
				url: "{{ route('nationality.name.check') }}",
				data: {
					'_token': token,
					'nationality': nationality,
				},
				success:function (data) {
					if (data != 0) {
						$('#nationality_name_check').text('This Name Already Has Taken');
						$('#nationality_submit').attr("disabled", true);
                		$('#nationality_submit').addClass("btn-danger");
					} else {
						$('#nationality_name_check').text('');
						$('#nationality_submit').attr("disabled", false);
						$('#nationality_submit').removeClass('btn-danger');
						$('#nationality_submit').addClass('btn-primary');
						$('#nationality_submit').show();
					}
				}
			});
		}

		/* Update Department Name Has Check */
		function nation_name_update_check(id) {
			var nationality = $('#hid' + id).val();
			$.ajax({
				type: 'post',
				url: "{{ route('nationality.name.check') }}",
				data: {
					'_token': token,
					'nationality': nationality,
				},
				success:function (data) {
					if (data != 0) {
						$('#msg_show' + id).html('<span class="text-danger h6">This name has already taken</span>');
						$('.nation_submit').attr('disabled', true);
						$('.nation_submit').addClass('btn-danger');
					} else {
						$('#msg_show' + id).text('');
						$('.nation_submit').attr('disabled', false);
						$('.nation_submit').removeClass('btn-danger');
					}
				}
			});
		}

		/*  Jquery Validation Section */
		$('#NationalityInsertForm').submit(function () {
			nationalityInsertValueCheck();
			if (nationalityInsertValueCheck() == false) {
				return false;
			} else {
				return true;
			}
		});

		function nationalityInsertValueCheck() {
			var Nationality = $('#Nationality').val();
			var error = '';
			if (Nationality == '') {
				error += 'Fill up required input field !!!';
				$('#Nationality').css('border', '1px solid red');
				$('#nationality_check').text('Please Entered Department Name !!!');
			} 

			if (error != '') {
			    return false;
			}
		}

		/* Error Remove With KeyUP */
		$('#Nationality').keyup(function(){
			$('#Nationality').css('border', '1px solid green');
			$('#nationality_check').hide();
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