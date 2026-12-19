@extends('layouts.master')

@section('title','Supplier Edit')

@push('css')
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
	</style>
@endpush

@section('breadcrumb')
	<div class="app-title py-2">
	    <div>
	      <h1><i class="fa fa-truck"></i> Supplier Edit</h1>
	      <p>Supplier Edit Form.</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
			<li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
			<li class="breadcrumb-item"><a href="{{ route('supplier.index') }}">All Supplier</a></li>
	      	<li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
	    </ul>
    </div>
@endsection

@section('content')
<input type="hidden" id="token" value="{{ csrf_token() }}"> 
	<div class="row content-background py-2">
		<div class="col-md-12">   
	      <h3 class="tile-title">Supplier Edit Form</h3>
	      <div class="tile-body">
	        <form action="{{ route('supplier.update',$supplier_info->supplier_id) }}" method="post" enctype="multipart/form-data" id="supplierRegisterForm">
	         	@csrf
	            <div class="form-row">
		            <div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Type : </label>
	                  <select name="type_id" id="type_id" required="true" class="form-control" onchange="typef()">
	                  	<option value=""> Select Type</option>
	                  	@foreach($sup_type as $key => $value)
	                  		<option value="{{ $value->type_id }}" {{ $value->type_id == $supplier_info->type_id? 'selected':'' }}> {{ $value->type_name }} </option>
	                  	@endforeach
	                  </select>
	                </div>

	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Supplier Category : </label>
	                  	<select name="category_id" id="" required="true" class="form-control category">
	                  		<option value=""> Select Category</option>
	                  		@foreach($sup_category as $key => $value)
		                  		<option value="{{ $value->category_id }}" {{ $value->category_id == $supplier_info->category_id? 'selected':'' }}> {{ $value->category_name }} </option>
		                  	@endforeach
	                  	</select>
	               	</div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Company Name </label>
	                  <input class="form-control" type="text" name="company_name" value="{{ $supplier_info->company_name }}" autocomplete="off" placeholder="Enter company name">
	               	</div>

	               	<div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Contact Person Name</label>
	                  <input class="form-control" type="text" name="SyName" value="{{ $supplier_info->SyName }}" autocomplete="off" placeholder="Enter supplier name">
	               	</div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Select Country</label>
	                  	<select class="form-control" type="text" name="country" onchange="countryf()" id="country" required="true">
				          	<option value="">Select Country</option>
				          	@foreach($country as $key=> $data)
				          		<option value="{{ $data->id }}" {{ $supplier_info->country == $data->id ? 'selected' : '' }} >{{ $data->name }}</option>
				          	@endforeach
			          	</select>

				        {{-- hidden file --}}
							@foreach($country as $key=> $cdata)
				          		<input type="hidden" name="country_code" id="country_code{{ $cdata->id }}" value="{{ $cdata->iso2 }}" >
				          		<input type="hidden" name="phone_code" id="phone_code{{ $cdata->id }}" value="{{ $cdata->phonecode }}" >
				          	@endforeach
				        {{-- hidden file --}}
	               	</div>

	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Select City</label>                  
	                  	<select class="form-control" type="text" name="city" id="city">
		                  	<option value="">Select City</option>
		                  	@php
		                  		$cityyy = DB::table('cities')->where('country_id', $supplier_info->country)->get();
		                  	@endphp

		                  	@foreach($cityyy as $ccdata)
		                  		<option value="{{ $ccdata->id }}" {{ $ccdata->id == $supplier_info->city? 'selected':'' }} >{{ $ccdata->name }}</option>
		                  	@endforeach
	                  	</select>
	                </div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
						<label for="" class="control-label mb-0 font-weight-bold">Zip</label>
						<input type="text" class="form-control" name="zip" required="true" placeholder="Enter zip code" value="{{ $supplier_info->zip }}" autocomplete="off">
	            	</div>

	            	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Address</label>
	                  	<textarea class="form-control" rows="1" name="address" autocomplete="off" placeholder="Enter address">{{ $supplier_info->address }}</textarea>
	               	</div>
				</div>

				<div class="form-row">
	                <div class="form-group col-md-6">
				      	<label for="validationCustomUsername" class="font-weight-bold mb-0">Supplier Contact Person Phone</label>
				      	<div class="input-group">
					        <div class="input-group-prepend">			          
					          <input type="text" class="input-group-text code" id="inputGroupPrepend" value="{{ $code }}" readonly="true"  placeholder="Country code" style="width: 120px;" >
					        </div>
					        <input class="form-control" type="text" name="supplier_phone" value="{{ $supplier_info->supplier_phone }}" autocomplete="off" placeholder="Supplier phone number"  >
					        <br>
					        <div class="invalid-feedback">
					          
					        </div>
				      	</div>
	                </div>

	               <div class="form-group col-md-6">
						<label for="validationCustomUsername" class="font-weight-bold mb-0" >Supplier Company Phone</label>
					    <div class="input-group">
					        <div class="input-group-prepend">			          
					          <input type="text" class="input-group-text code" id="inputGroupPrepend" value="{{ $code }}" required="true" placeholder="Country code" style="width: 120px;" >
					        </div>
					        <input class="form-control" type="text" name="office_phone" value="{{ $supplier_info->office_phone }}" autocomplete="off" placeholder="Company phone number">
					    </div>
	               </div>
	            </div>

	            <div class="form-row">
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company E-mail</label>
	                  	<input class="form-control" type="email" name="com_email" value="{{ $supplier_info->com_email }}" autocomplete="off" placeholder="Enter company email">
	               	</div>
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Fax</label>
	                  	<input class="form-control" type="text" name="com_fax" value="{{ $supplier_info->com_fax }}" autocomplete="off" placeholder="Enter company fax">
	               	</div>
	            </div>

	            <div class="form-row">
	               <div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Website</label>
	                  	<input class="form-control" type="text" name="com_website" value="{{ $supplier_info->com_website }}" autocomplete="off" placeholder="www.company-website.com">
	               	</div>
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Rank</label>
	                  	<select class="form-control" type="text" name="com_rank" >
		                  	<option value="">Select Company Rank </option>
		                  	<option value="A" {{ $supplier_info->com_rank == 'A' ? 'selected' : '' }}>A</option>
		                  	<option value="B" {{ $supplier_info->com_rank == 'B' ? 'selected' : '' }}>B</option>
		                  	<option value="C" {{ $supplier_info->com_rank == 'C' ? 'selected' : '' }}>C</option>
		                  	<option value="D" {{ $supplier_info->com_rank == 'D' ? 'selected' : '' }}>D</option>
		                  	<option value="E" {{ $supplier_info->com_rank == 'E' ? 'selected' : '' }}>E</option>
	                  	</select>
	               	</div>
	            </div>

	            

		      	<div class="tile-footer mb-2">
			     	<button class="btn btn-blue float-right" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>&nbsp;&nbsp;&nbsp;
		      		<a class="btn btn-secondary float-right mr-2" href="{{ route('supplier.index') }}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
		      	</div>
	      	</form>
	      </div>   
		</div>
	</div>
@endsection

@push('js')
	<script type="text/javascript" src="{{ asset('/js/jquery.validate.js')}}"></script>
	<script>
		var token = $('#token').val();

		/// type on change function
		function typef(type_id)
		{
			var type_id = $('#type_id').val();
			if (type_id != '') {
				$.ajax({
					type:'post',
					url: "{{ route('supplier.select-category') }}",
					data: {
						'type_id':type_id, '_token':token,
					},
					success:function(result){
						$('.category').html(result);
					}
				});
			}
		}

		// courntry on change function
		function countryf(id)
		{
			var id = $('#country').val();
			var country_code = $('#country_code'+id).val();
			var phone_code = $('#phone_code'+id).val();
			if (id != '') {
				$.ajax({
					type:'post',
					url: "{{ route('supplier.select-city') }}",
					data: {
						'id':id, '_token':token,
					},
					success:function(result){
						$('.code').val(country_code+'('+phone_code+')');
						$('#city').html(result);
					}
				});
			}
		}


		$(function() {
		  	$.validator.setDefaults({
			    errorClass: 'help-block',
			    highlight: function(element) {
			      $(element)
			        .closest('.form-control')
			        .addClass('is-invalid');
			    },
			    unhighlight: function(element) {
			      $(element)
			        .closest('.form-control')
			        .removeClass('is-invalid');
			    },
		  	});

		    $("#supplierRegisterForm").validate({
			    rules: {
			      company_name: {
			        required: true
			      },
			      
			      office_phone: {
			        number : true,
			        
			      },
			      com_email: {
			        email : true,
			      },
			     
			      address: {
			        required: true
			      },
			      street: {
			        required: true
			      },
			      city: {
			        required: true
			      },
			      zip: {
			        required: true
			      },
			      country: {
			        required: true
			      },
			    },

			    messages: {
			      company_name: {
			        required: 'enter company name'
			      },
			      supplier_phone: {
			        number : 'invalid format !',
			        
			      },
			      office_phone: {
			        number : 'invalid format !',
			        
			      },
			      com_email: {
			        email : 'invalid email',
			      },
			      com_fax: {
			        required: 'enter company fax number'
			      },
			      com_website: {
			        required: 'enter company web-site url',

			      },
			      com_rank: {
			        required: 'enter company rank'
			      },
			      address: {
			        required: 'enter address'
			      },
			      street: {
			        required: 'enter street'
			      },
			      city: {
			        required: 'enter city'
			      },
			      zip: {
			        required: 'enter zip code'
			      },
			      country: {
			        required: 'enter country'
			      },
			    }
		  	});
		});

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