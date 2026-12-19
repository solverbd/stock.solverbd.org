

<?php $__env->startSection('title','Employees'); ?>

<?php $__env->startPush('css'); ?>
	<!-- Start Image Crope Cdn -->
	<link rel="stylesheet" href="<?php echo e(asset('/css/croppie.min.css')); ?>">
	<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

	<style type="text/css" media="screen">
		/* Default Css Customize */
		.col-1, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-10, .col-11, .col-12, .col, .col-auto, .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm, .col-sm-auto, .col-md-1, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-10, .col-md-11, .col-md-12, .col-md, .col-md-auto, .col-lg-1, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg, .col-lg-auto, .col-xl-1, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-5, .col-xl-6, .col-xl-7, .col-xl-8, .col-xl-9, .col-xl-10, .col-xl-11, .col-xl-12, .col-xl, .col-xl-auto {
		    margin-left: -4px;
		}

		a {
		    text-decoration: none !important;
		}

		/* Start Update Image Hover Icon  */
		body {
		  padding: 0;
		  margin: 0;
		}

		.image {
		  position: relative;
		  width: 201px;
		}

		.image .overlay {
		  position: absolute;
		  top: 0;
		  left: -25%;
		  width: 99%;
		  height: 100%;
		  background: rgba(0, 0, 0, .5);
		  opacity: 0; 
		  transition: all .3s ease-in-out;
		  margin-left: 52px;
		}

		.image:hover .overlay {
		  opacity: 1;
		}


		.image .overlay .icons {

		  position: absolute;
		  top: 50%;
		  left: 50%;
		  transform: translate(-50%, -50%);
		}
		/*  End Update Image Hover Icon  */
	</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Employee Details</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>"> Home</a></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('all.employee')); ?>"> All Employee</a></li>
	    <li class="breadcrumb-item active"> Employee Details</li>
	  </ul>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
	<div class="row table-bg py-2">
	  <div class="col-md-12 ">
	    <div class="tile">
	      <section class="invoice">
	        <div class="row mb-4">
	          <div class="col-12">
	            <h2 class="page-header font-weight-bold bg-primary text-center p-2"><i class="fa fa-globe"></i> Employee Profile</h2>
	          </div>
	        </div>
	        <div class="row invoice-info pb-3">
	          <div class="col-sm-4 col-md-4 col-lg-4 mx-auto">
	            
	            <div class=" text-center">
	              <?php if($employee_details->image): ?>
	              <img src="http://account.solverbd.com/<?php echo e($employee_details->image); ?>"  alt="Employee Image"/>
	              <?php else: ?>
	                <i class="fas fa-user-circle fa-10x"></i>
	              <?php endif; ?>
	            </div>

	          </div>
	          <div class="col-md-12 text-center">
	             <?php echo e($employee_details->first_name); ?> <?php echo e($employee_details->middle_name); ?> <?php echo e($employee_details->last_name); ?><br>
				<?php echo e($employee_details->designations->designation); ?> <br>
	          </div>
	        </div>

	        <div class="row">
	          <div class="col-6 table-responsive">
	            <table class="table table-striped">
					<tr>
				    	<th colspan="2" class="text-left"> Office ID</th>
				    	<td colspan="2" class="text-left"><?php echo e($employee_details->office_id); ?></td>
					</tr>
					<tr>
				    	<th colspan="2" class="text-left"> Department</th>
				    	<td colspan="2" class="text-left"><?php echo e($employee_details->departments->dept_name); ?></td>
					</tr>
					<tr>
				    	<th colspan="2" class="text-left"> Mobile</th>
				    	<td colspan="2" class="text-left"><?php echo e($employee_details->mobile); ?></td>
					</tr>
					<tr>
				    	<th colspan="2" class="text-left"> E-Mail</th>
				    	<td colspan="2" class="text-left"><?php echo e($employee_details->email); ?></td>
					</tr>
					<tr>
				    	<th colspan="2" class="text-left"> NID</th>
				    	<td colspan="2" class="text-left"><?php echo e($employee_details->nid); ?></td>
					</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Gender</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->genders->gender); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Religion</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->religions->religion); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Nationality</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->nationalities->nationality); ?></td>
	              	</tr>
	            </table>
	          </div>
	          <div class="col-6 table-responsive">
	            <table class="table table-striped">
	              	<tr>
	                  	<th colspan="2" class="text-left"> Employee ID</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->emp_id); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Marital Status</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->maritals->marital_status); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Blood Group </th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->blood->blood_group); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Father Name</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->father_name); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Father Mobile </th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->father_mobile); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Mother Name</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->mother_name); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Present Address</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->presents->street); ?>, <?php echo e($employee_details->presents->city); ?>-<?php echo e($employee_details->presents->zip); ?></td>
	              	</tr>
	              	<tr>
	                  	<th colspan="2" class="text-left"> Permanent Address</th>
	                  	<td colspan="2" class="text-left"><?php echo e($employee_details->permanents->street); ?>, <?php echo e($employee_details->permanents->city); ?>-<?php echo e($employee_details->permanents->zip); ?></td>
	              	</tr>
	            </table>
	          </div>
	        </div>
	        
	      </section>
	    </div>
	  </div>
	</div>		
		<!-- Pop Out Block Modal -->
	      <div class="modal fade" id="customer_image" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	        <div class="modal-dialog modal-lg" role="document">
	          <div class="modal-content">
	            <div class="modal-header py-1">
	              <h5 class="modal-title text-primary" id="exampleModalLabel">Please Update Your Image</h5>
	              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                <span aria-hidden="true">&times;</span>
	              </button>
	            </div>
	            <div class="modal-body">
	              <div class="row">

	                <div class="col-lg-4 text-center">

	                <div id="upload-demo" style="width:100px;"></div>

	                </div>

	                <div class="col-lg-4" style="padding:5%;">

	                  <h5 class="text-primary">Select image to crop:</h5>

	                  <!-- <input type="file" id="image"> -->
	                  <div class="custom-file">
	                    <input type="file" class="custom-file-input" id="image">
	                    <label class="custom-file-label" for="customFile">Choose file</label>
	                  </div>

	                  <button class="btn btn-primary btn-block upload-image" style="margin-top:2%">Upload Image</button>

	                </div>

	                <div class="col-lg-4 mb-3">
	                  <input type="hidden" id="id" value="<?php echo e($employee_details->emp_id); ?>">
	                  <input type="hidden" id="h_id" value="">
	                  <div id="preview-crop-image" style="background:#9d9d9d; width:250px;padding: 35px 35px; height:250px;"></div>

	                </div>

	              </div>
	            </div>
	            <div class="modal-footer py-1">
	              <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times" aria-hidden="true"></i> Close</button>
	            </div>
	          </div>
	        </div>
	      </div>
	  <!-- End Pop Out Block Modal -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
	<!-- Start Image Crope Cdn -->
	<script src="<?php echo e(asset('/js/croppie.js')); ?>"></script>
	<script type="text/javascript" charset="utf-8" async defer>
		$('.login-content [data-toggle="flip"]').click(function() {
		  $('.login-box').toggleClass('flipped');
		  return false;
		});

		$('#upload-demo').hide();

		$.ajaxSetup({

		  headers: {
		    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		  }
		});

		var resize = $('#upload-demo').croppie({

		    enableExif: true,

		    enableOrientation: true,    

		    viewport: {
		        width: 200,

		        height: 200,

		        type: 'squer'
		    },

		    boundary: {
		        width: 250,

		        height: 250
		    }
		});
		$('#image').click(function(){
		  $('#upload-demo').show();
		})


		$('#image').on('change', function () { 

		  var reader = new FileReader();

		    reader.onload = function (e) {

		      resize.croppie('bind',{

		        url: e.target.result

		      }).then(function(){
		        console.log('jQuery bind complete');
		      });
		    }
		    reader.readAsDataURL(this.files[0]);
		});


		$('.upload-image').on('click', function (ev) {

		  resize.croppie('result', {

		    type: 'canvas',

		    size: 'viewport'

		  }).then(function (img) {

		    var id = $('#id').val();
		      html = '<img src="' + img + '" />';

		      $("#preview-crop-image").html(html);

		    $.ajax({

		      url: "<?php echo e(route('update.employee.image')); ?>",

		      type: "POST",

		      data: {
		        "image":img , "emp_id":id, 
		      },
		      success: function (response) {
		      	//console.log(response)
		        if(response==1)
		        {
		          window.location.href = '<?php echo e(route('all.employee')); ?>';
		        }
		        else{
		         	alert('Update Fail');
		        }
		      }
		    });
		  });
		});

		/* Toastr Massage Section Start */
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/employee/details-employee.blade.php ENDPATH**/ ?>