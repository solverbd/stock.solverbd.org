

<?php $__env->startSection('title','Supplier Edit'); ?>

<?php $__env->startPush('css'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	    <div>
	      <h1><i class="fa fa-truck"></i> Supplier Edit</h1>
	      <p>Supplier Edit Form.</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
			<li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
			<li class="breadcrumb-item"><a href="<?php echo e(route('supplier.index')); ?>">All Supplier</a></li>
	      	<li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
	    </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>"> 
	<div class="row content-background py-2">
		<div class="col-md-12">   
	      <h3 class="tile-title">Supplier Edit Form</h3>
	      <div class="tile-body">
	        <form action="<?php echo e(route('supplier.update',$supplier_info->supplier_id)); ?>" method="post" enctype="multipart/form-data" id="supplierRegisterForm">
	         	<?php echo csrf_field(); ?>
	            <div class="form-row">
		            <div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Type : </label>
	                  <select name="type_id" id="type_id" required="true" class="form-control" onchange="typef()">
	                  	<option value=""> Select Type</option>
	                  	<?php $__currentLoopData = $sup_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	                  		<option value="<?php echo e($value->type_id); ?>" <?php echo e($value->type_id == $supplier_info->type_id? 'selected':''); ?>> <?php echo e($value->type_name); ?> </option>
	                  	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	                  </select>
	                </div>

	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Supplier Category : </label>
	                  	<select name="category_id" id="" required="true" class="form-control category">
	                  		<option value=""> Select Category</option>
	                  		<?php $__currentLoopData = $sup_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		                  		<option value="<?php echo e($value->category_id); ?>" <?php echo e($value->category_id == $supplier_info->category_id? 'selected':''); ?>> <?php echo e($value->category_name); ?> </option>
		                  	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	                  	</select>
	               	</div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Company Name </label>
	                  <input class="form-control" type="text" name="company_name" value="<?php echo e($supplier_info->company_name); ?>" autocomplete="off" placeholder="Enter company name">
	               	</div>

	               	<div class="form-group col-md-6">
	                  <label class="control-label mb-0">Supplier Contact Person Name</label>
	                  <input class="form-control" type="text" name="SyName" value="<?php echo e($supplier_info->SyName); ?>" autocomplete="off" placeholder="Enter supplier name">
	               	</div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Select Country</label>
	                  	<select class="form-control" type="text" name="country" onchange="countryf()" id="country" required="true">
				          	<option value="">Select Country</option>
				          	<?php $__currentLoopData = $country; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				          		<option value="<?php echo e($data->id); ?>" <?php echo e($supplier_info->country == $data->id ? 'selected' : ''); ?> ><?php echo e($data->name); ?></option>
				          	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			          	</select>

				        
							<?php $__currentLoopData = $country; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $cdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				          		<input type="hidden" name="country_code" id="country_code<?php echo e($cdata->id); ?>" value="<?php echo e($cdata->iso2); ?>" >
				          		<input type="hidden" name="phone_code" id="phone_code<?php echo e($cdata->id); ?>" value="<?php echo e($cdata->phonecode); ?>" >
				          	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				        
	               	</div>

	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Select City</label>                  
	                  	<select class="form-control" type="text" name="city" id="city">
		                  	<option value="">Select City</option>
		                  	<?php
		                  		$cityyy = DB::table('cities')->where('country_id', $supplier_info->country)->get();
		                  	?>

		                  	<?php $__currentLoopData = $cityyy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ccdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		                  		<option value="<?php echo e($ccdata->id); ?>" <?php echo e($ccdata->id == $supplier_info->city? 'selected':''); ?> ><?php echo e($ccdata->name); ?></option>
		                  	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	                  	</select>
	                </div>
	            </div>

	            <div class="form-row">
	            	<div class="form-group col-md-6">
						<label for="" class="control-label mb-0 font-weight-bold">Zip</label>
						<input type="text" class="form-control" name="zip" required="true" placeholder="Enter zip code" value="<?php echo e($supplier_info->zip); ?>" autocomplete="off">
	            	</div>

	            	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Address</label>
	                  	<textarea class="form-control" rows="1" name="address" autocomplete="off" placeholder="Enter address"><?php echo e($supplier_info->address); ?></textarea>
	               	</div>
				</div>

				<div class="form-row">
	                <div class="form-group col-md-6">
				      	<label for="validationCustomUsername" class="font-weight-bold mb-0">Supplier Contact Person Phone</label>
				      	<div class="input-group">
					        <div class="input-group-prepend">			          
					          <input type="text" class="input-group-text code" id="inputGroupPrepend" value="<?php echo e($code); ?>" readonly="true"  placeholder="Country code" style="width: 120px;" >
					        </div>
					        <input class="form-control" type="text" name="supplier_phone" value="<?php echo e($supplier_info->supplier_phone); ?>" autocomplete="off" placeholder="Supplier phone number"  >
					        <br>
					        <div class="invalid-feedback">
					          
					        </div>
				      	</div>
	                </div>

	               <div class="form-group col-md-6">
						<label for="validationCustomUsername" class="font-weight-bold mb-0" >Supplier Company Phone</label>
					    <div class="input-group">
					        <div class="input-group-prepend">			          
					          <input type="text" class="input-group-text code" id="inputGroupPrepend" value="<?php echo e($code); ?>" required="true" placeholder="Country code" style="width: 120px;" >
					        </div>
					        <input class="form-control" type="text" name="office_phone" value="<?php echo e($supplier_info->office_phone); ?>" autocomplete="off" placeholder="Company phone number">
					    </div>
	               </div>
	            </div>

	            <div class="form-row">
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company E-mail</label>
	                  	<input class="form-control" type="email" name="com_email" value="<?php echo e($supplier_info->com_email); ?>" autocomplete="off" placeholder="Enter company email">
	               	</div>
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Fax</label>
	                  	<input class="form-control" type="text" name="com_fax" value="<?php echo e($supplier_info->com_fax); ?>" autocomplete="off" placeholder="Enter company fax">
	               	</div>
	            </div>

	            <div class="form-row">
	               <div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Website</label>
	                  	<input class="form-control" type="text" name="com_website" value="<?php echo e($supplier_info->com_website); ?>" autocomplete="off" placeholder="www.company-website.com">
	               	</div>
	               	<div class="form-group col-md-6">
	                  	<label class="control-label mb-0">Company Rank</label>
	                  	<select class="form-control" type="text" name="com_rank" >
		                  	<option value="">Select Company Rank </option>
		                  	<option value="A" <?php echo e($supplier_info->com_rank == 'A' ? 'selected' : ''); ?>>A</option>
		                  	<option value="B" <?php echo e($supplier_info->com_rank == 'B' ? 'selected' : ''); ?>>B</option>
		                  	<option value="C" <?php echo e($supplier_info->com_rank == 'C' ? 'selected' : ''); ?>>C</option>
		                  	<option value="D" <?php echo e($supplier_info->com_rank == 'D' ? 'selected' : ''); ?>>D</option>
		                  	<option value="E" <?php echo e($supplier_info->com_rank == 'E' ? 'selected' : ''); ?>>E</option>
	                  	</select>
	               	</div>
	            </div>

	            

		      	<div class="tile-footer mb-2">
			     	<button class="btn btn-blue float-right" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>&nbsp;&nbsp;&nbsp;
		      		<a class="btn btn-secondary float-right mr-2" href="<?php echo e(route('supplier.index')); ?>"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
		      	</div>
	      	</form>
	      </div>   
		</div>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
	<script type="text/javascript" src="<?php echo e(asset('/js/jquery.validate.js')); ?>"></script>
	<script>
		var token = $('#token').val();

		/// type on change function
		function typef(type_id)
		{
			var type_id = $('#type_id').val();
			if (type_id != '') {
				$.ajax({
					type:'post',
					url: "<?php echo e(route('supplier.select-category')); ?>",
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
					url: "<?php echo e(route('supplier.select-city')); ?>",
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

		<?php if(Session::has('message')): ?>
		    var type = "<?php echo e(Session::get('alert-type','info')); ?>"
		    switch (type) {
		    case 'info':
		    toastr.info("<?php echo e(Session::get('message')); ?>");
		    break;
		    case 'success':
		    toastr.success("<?php echo e(Session::get('message')); ?>");
		    break;
		    case 'warning':
		    toastr.warning("<?php echo e(Session::get('message')); ?>");
		    break;
		    case 'error':
		    toastr.error("<?php echo e(Session::get('message')); ?>");
		    break;
		    }
		<?php endif; ?>

	</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/supplier/edit.blade.php ENDPATH**/ ?>