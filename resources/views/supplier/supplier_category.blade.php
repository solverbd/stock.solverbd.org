@extends('layouts.master')

@section('title','Supplier Category')

@push('css') 
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
	<style>
		.control-label{
			font-weight: 600;
		}
		.form-control{
			border-radius: 0!important;
		}
		.help-block{
			font-size: 14px;
			font-weight: 600;
			color: red;
		}

		/*.dataTables_processing{
			
		}*/

		.table{
			width: 100%!important;
		}

	</style>
@endpush

@section('breadcrumb')
	<div class="app-title py-2">
	    <div>
	      <h1><i class="fa fa-truck"></i> Supplier Category</h1>
	      <p>Register Form & Report.</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
	      <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
	      <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
	    </ul>
    </div>
@endsection

@section('content')
	<input type="hidden" id="token" value="{{ csrf_token() }}"> 
	<div class="row table-bg mb-4 py-2">
		<div class="col-md-12">
	      	<h3 class="tile-title">Register Form</h3>
	        <form action="" method="post" enctype="multipart/form-data" id="categoryForm">
	         	@csrf
	            <div class="form-row">
	            	<div class="form-group col-md-3">
	                  <input type="hidden" class="category_id" name="category_id" value="" >
	                  <label class="control-label mb-0">Supplier Type</label>
	                  <select name="type_id" id="type_id" required="true" class="form-control">
	                  	<option value=""> Select Supplier Type</option>
	                  	@foreach($sup_type as $key => $value)
	                  		<option value="{{ $value->type_id }}"> {{ $value->type_name }} </option>
	                  	@endforeach
	                  </select>
	               	</div>
	               	<div class="form-group col-md-9">
	                  	<label class="control-label mb-0">Supplier Category Name</label>
	                  	<input class="form-control" type="text" name="category_name" onkeyup="category_name_check()" value="" id="category_name" autocomplete="off" placeholder="Enter supplier name">
		            	<span class="text-danger" id="name_check_msg"></span>
	               	</div>
	            </div>

		      	<div class="tile-footer mb-2">
			      	<button class="btn btn-blue float-right d-none update" type="button" onclick="update_category()"><i class="fa fa-check-circle" aria-hidden="true"></i> Update</button>&nbsp;&nbsp;&nbsp;
			      	<button class="btn btn-blue float-right add" type="button" onclick="add_category()"><i class="fa fa-check-circle" aria-hidden="true"></i> Register</button>&nbsp;&nbsp;&nbsp;
			      	<button class="btn btn-secondary float-right mr-2" type="reset" onclick="resetf()"><i class="fa fa-times-circle" aria-hidden="true"></i> Reset</button>
		      	</div>
	      	</form>
		</div>
	</div>
	<div class="row table-bg py-2">
		<div class="col-md-12 mt-0">
		   	<div class="default">
		      	<h3 class="tile-title">Category Report</h3>      	
			    <table class="table table-hover table-striped table-bordered" id="categorytable">
			    	<thead class="text-center bg-dark-blue">
			    		<tr>
			    			<th style="width: 10%">SL#</th>
			    			<th>Supplier Type</th>
			    			<th>Category Name</th>
			    			<th style="width: 15%">Action</th>
			    		</tr>
			    	</thead>
			    	<tbody>
			          	@foreach($categories as $key => $category)
			    		<tr >
			    			<td>{{ ++$key }}</td>
			    			<td>{{ $category->supplier_type->type_name }}</td>
			    			<td>{{ $category->category_name }}</td>
			    			<td>
			            		<span class="btn btn-sm btn-blue" onclick="editf('{{ $category->category_id }}')" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
			            		<span class="btn btn-sm btn-blue ml-2" onclick="deletef('{{ $category->category_id }}')" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Category"><i class="fa fa-trash" aria-hidden="true"></i></span>
			    			</td>
			    		</tr>
			          	@endforeach
			    	</tbody>
			    </table>	    
		   	</div>

		   <div class="d-none" id="result">
		      	<h3 class="tile-title">Category Report</h3>  
			    <table class="table table-hover table-striped table-bordered " id="resultcategorytable">
			    	<thead class="text-center bg-dark-blue">
			    		<tr>
			    			<th style="width: 10%">SL#</th>
			    			<th>Supplier Type</th>
			    			<th>Category Name</th>
			    			<th style="width: 15%">Action</th>
			    		</tr>
			    	</thead>
			    	<tbody class="all_category"></tbody>
			    </table>
			    
		   	</div>
		</div>
	</div>
@endsection

@push('js')
  	<script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
	<script type="text/javascript">
		var token = $('#token').val();
		$('#categorytable').DataTable({
	      paging: false
	    });

  		/* Category reset function start */
  		function resetf() {
			$('#type_id').find('option:selected').removeAttr('selected');
			$('#category_name').val('');
			$('#name_check_msg').text('');
			$('.add').attr("disabled", false);
			$('.add').removeClass('btn-danger');
			$('.add').addClass('btn-blue');
			
			$('.add').removeClass('d-none');
			$('.update').addClass('d-none');

			$('.update').attr("disabled", false);
			$('.update').removeClass('btn-danger');
			$('.update').addClass('btn-blue');
  		}

  		/* Category Name Has Check */
		function category_name_check() {
			var type_id = $('#type_id').val();
			var category_name = $('#category_name').val();
			$.ajax({
				type: 'post',
				url: "{{ route('supplier.category-name-check') }}",
				data: {
					'_token': token,
					'type_id': type_id,
					'category_name': category_name,
				},
				success:function (data) {
					if (data != 0) {
						$('#name_check_msg').text('This Name Already Has Taken');
						$('.add').attr("disabled", true);
                		$('.add').addClass("btn-danger");
                		$('.update').attr("disabled", true);
                		$('.update').addClass("btn-danger");
					} else {
						$('#name_check_msg').text('');
						$('.add').attr("disabled", false);
						$('.add').removeClass('btn-danger');
						$('.add').addClass('btn-blue');
						$('.update').attr("disabled", false);
						$('.update').removeClass('btn-danger');
						$('.update').addClass('btn-blue');
						// $('.add').show();
					}
				}
			});
		}

		/* Add Category Section */
		function add_category() {
			var type_id = $('#type_id').val();
			var category_name = $('#category_name').val();
            if(type_id != '' && category_name != ''){
				$.ajax({
					type: 'post',
					url: "{{ route('supplier.category-store') }}",
					data: {
						'_token': token,
						'type_id': type_id,
						'category_name': category_name,
					},
					success:function (result) {
						if (result != 0) {
							$('.all_category').html(result);							
							$('.default').addClass('d-none');							
							$('#result').removeClass('d-none');							
							$('#type_id').val('');
							$('#category_name').val('');
		            		swal("Successfully", "Data has been saved successfully!", "success");
		            		$('#resultcategorytable').DataTable({
						      paging: false
						    });
						}else{
		            		swal("Fail", "Data has been saved fail!", "error");
						}
					}
				});
			}
		}


		/* Edit Category Section */
		function editf(category_id) {
			$.ajax({
				type: 'post',
				url: "{{ route('supplier.category-edit') }}",
				data: {
					'_token': token,
					'category_id': category_id,
				},
				success:function (result) {
					var data = JSON.parse(result);
					if (data.type_id == 1) {
						var supplier_type = '<option value=""> Select Supplier Type</option><option value="'+ data.type_id +'" selected > '+ data.supplier_type.type_name +' </option><option value="2" > Foreign </option>';
                  	}else{
						var supplier_type = '<option value=""> Select Supplier Type</option><option value="1" > Local </option><option value="'+ data.type_id +'" selected > '+ data.supplier_type.type_name +' </option>';
                  	}
					$('#type_id').html(supplier_type);
					$('.category_id').val(data.category_id);
					$('#category_name').val(data.category_name);

					$('.add').addClass('d-none');
					$('.update').removeClass('d-none');

				}
			});
		}

		/* Update Category Section */
		function update_category() {
			var category_id = $('.category_id').val();
			var type_id = $('#type_id').val();
			var category_name = $('#category_name').val();
            if(type_id != '' && category_name != ''){
				$.ajax({
					type: 'post',
					url: "{{ route('supplier.category-update') }}",
					data: {
						'_token': token,
						'category_id': category_id,
						'type_id': type_id,
						'category_name': category_name,
					},
					success:function (result) {
						$('#type_id').find('option:selected').removeAttr('selected');
						$('#category_name').val('');
						$('.add').removeClass('d-none');
						$('.update').addClass('d-none');
						if (result != 0) {
		            		swal("Successfully", "Data has been updated successfully!", "success");
						}else{
		            		swal("Fail", "Data has been updated fail!", "error");
						}
					}
				});
			}
		}


		/* Delete Category Section */
		function deletef(category_id) {
			swal({
	            title: "Are you sure?",
	          	text: "You want to Delete, This Category!",
	          	icon: "warning",
	          	buttons: true,
	          	dangerMode: true,
            })
            .then((willDelete) => {
              	if (willDelete) {
					$.ajax({
						type: 'post',
						url: "{{ route('supplier.category-delete') }}",
						data: {
							'_token': token,
							'category_id': category_id,
						},
						success:function (result) {
							if (result == 1) {
				                swal("Category has been deleted successfully", {
				                  icon: "success",
				                });
				                window.location.reload();
				            }else {
					            swal("This Category already Used!", {
				                  icon: "info",
				                });
				          	}
						}
					});
				}else {
		            swal("Cancelled", "You are n't Confirm!", "error");
	          	}
			});
		}


	</script>
@endpush