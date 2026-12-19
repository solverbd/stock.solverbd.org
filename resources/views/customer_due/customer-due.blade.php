@extends('layouts.master')

@section('title', 'Customer Due')

@push('css')
	<style type="text/css" media="screen">
		a {
		    text-decoration: none !important;
		}
	</style>
@endpush

@section('search')
	<li class="app-search">
	  <input class="app-search__input" type="search" placeholder="Search" onkeyup="customerDue()" id="customerText">
	  <button class="app-search__button"><i class="fa fa-search"></i></button>
	</li>
@endsection

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Customer Due List</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Customer Due</li>
	  </ul>
	</div>
@endsection

@section('content')
	
	<input type="hidden" value="{{ csrf_token() }}" id="token">
	<div class="container">
		<div class="row mycustomer">
			@if(count($all_customer_due) > 0)
			    @foreach($all_customer_due as $value)
				<div class="col-12 col-sm-6 col-md-4 col-lg-3">
		          <div class="tile">
		            <div class="tile-body">
		                <div class="block-content block-content-full text-center">
		                	<div class="text-center">
								@php
									$customer_image = $value->image;
								@endphp
								@if($customer_image)
		        					<img src="{{ asset($value->image) }}" height="100px" width="100px" class="rounded-circle">
		        				@else
									<span class="customer_unknown_image"><i class="fa fa-user-circle fa-5x" aria-hidden="true"></i></span>
								@endif	
		        			</div>
		        			<div class="font-weight-bold text-uppercase text-black text-center mt-3 p-1">{{ $value->name }}</div>

		                    <div class=" font-weight-bold text-dark">Mobile : {{ $value->mobile }}</div>

		                    <div class="font-weight-bold text-dark">
		                    	
		                    	<div class="due">
		                    		@php
		                    			$due = DB::table('customer_dues')->where('customer_id', $value->customer_id)->sum('due_amount');
		                    		@endphp
		                    		<span class="d-block {{ $due > 0 ? 'text-danger' : '' }}">Due : {{ $due }} tk</span>
									@if($due > 0)
		                    		    <span class="btn btn-sm btn-primary d-block" data-toggle="modal" data-target="#due_details" onclick="payment('{{ $value->customer_id }}')"> Payment </span>
		                    		@else
		                    		    <span class="btn btn-sm btn-primary d-block disabled" > Payment </span>
		                    		@endif
		                    	</div>   
			                </div>
		                </div>
		            </div>
		          </div>
		        </div>
	        	@endforeach
	        @else
	        	<span class="h3 d-block text-center text-danger p-2 mx-auto">You have no customers !!!</span>
	        @endif
		</div>
		<!-- Search Result Show Part -->
		<div class="row result">
			
		</div>
	</div>
	

	<!-- Start Modal -->
	<div class="modal fade" id="due_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title text-primary" id="exampleModalLabel">Due Payment</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <form action="{{ route('payment.paid') }}" method="post" >
	      	@csrf
	      	<div class="modal-body">
           	
           		<div class="form-group d-block text-center">

               		<span id="img"></span><br>	
					<span id="name"></span><br>
					<span id="mobile"></span><br>
					<strong>Due : <span id="due_amount"></span> tk</strong>
					<input type="hidden" id="totalDue" name="totalDue" >
					<input type="hidden" id="customer_id" name="customer_id" >

           		</div>

           		<div class="formColm col-12"> 
               		<div class="form-group row">
               			<label class="col-2 col-form-label">Paid:</label>
               			<input type="text" class="form-control col-10"  name="paid" id="paid" placeholder="Enter amount" onkeyup="paidfun()"  required="true">
               		</div>

               		<div class="form-group row">
               			<label class="col-2 col-form-label">Return:</label>
               			<input type="text" class="form-control col-10"  name="return" id="return" placeholder="Return amount" readonly >
               		</div>

               		<div class="form-group row">
               			<label class="col-2 col-form-label">Due:</label>
               			<input type="text" class="form-control col-10" name="due_amount" id="NetDue" placeholder="Due amount" readonly >
               		</div>
           		</div>
           	           		
	      	</div>
		    <div class="modal-footer">
		    <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Close</button>
		        <button type="submit" class="btn btn-primary btn-sm">Confirm</button>
		    </div>
		  </form>
	    </div>
	  </div>
	</div>
	<!-- End Modals -->
@endsection

@push('js')
	<script type="text/javascript" charset="utf-8">
		var token = $('#token').val();

		/* Start Payment js code */
		function payment(id) {
			var id = id;
			$.ajax({
				type: 'post',
				url: "{{ route('payment.form') }}",
				data: {
					'_token': token,
					'id': id,
				},
				success:function(response) {
					//alert(response);
					var response = jQuery.parseJSON(response);

					if (response.image == null) {
						var img = '<span class="customer_unknown_image"><i class="fa fa-user-circle fa-5x" aria-hidden="true"></i></span>';
					} else {
						var img = '<img src="'+data.image+'" height="60px" width="60px" class="rounded-circle">';
					}

					$('#img').html(img);
					$('#name').text(response.name);
					$('#mobile').text(response.mobile);
					$('#due_amount').text(response.due_amount);
					$('#totalDue').val(response.due_amount);
					$('#customer_id').val(id);
				}
			});
		}

		function paidfun() {
			var paid = $('#paid').val();
			var oldDue = $('#totalDue').val();

			if (parseFloat(paid) > parseFloat(oldDue)) {
				var retire = (parseFloat(paid) - parseFloat(oldDue));
				$('#return').val(retire);
				$('#NetDue').val(0);
			} else {
				var NetDue = (parseFloat(oldDue) - parseFloat(paid));
				$('#NetDue').val(NetDue);
				$('#retire').val(0);
			}
		}

		$('#due_details').on('hidden.bs.modal', function () {
			$('#NetDue').val('');
			$('#return').val('');
			$('#paid').val('');
		});

		/* Start Customer Serarch */
		function customerDue() {
			$('.mycustomer').hide();
			var customerText = $('#customerText').val();
			if (customerText == '') {
				$('.mycustomer').show();
				$('.result').hide();
			} else {
				$.ajax({
					type: 'post',
					url: "{{ route('customer.search') }}",
					data: {
						'_token': token,
						'customerText': customerText,
					},
					success:function(response) {
						$('.result').show();	
						$('.result').html(response);	
					}
				});
		  	}
		}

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