

<?php $__env->startSection('title','Employee'); ?>

<?php $__env->startPush('css'); ?>
   <link rel="stylesheet" href="<?php echo e(asset('/css/croppie.min.css')); ?>">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
    <input type="hidden" name="" value="<?php echo e(csrf_token()); ?>" id="token">
    <li class="app-search">
        <input class="app-search__input" type="search" onkeyup="employeeSearch()" id="employee_search_value" placeholder="Employee Search">
        <button class="app-search__button"><i class="fa fa-search"></i></button>
    </li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	    <div>
	      <h1><i class="fa fa-user"></i> All Employee(<?php echo e($total); ?>)</h1>
	      <p>Employee List Here.</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
	    <li class="breadcrumb-item active"> All Employee</li>
	    </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row" id="all_employee">
        <?php $__currentLoopData = $all_employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 ">
               <div class="our-team">
                  <div class="picture">
                     <img class="img-fluid" src="http://account.solverbd.com/<?php echo e($value->image); ?>">
                     <div class="overlay">
                        <a href="#" class="image_edit_icon" title="Image Edit" onclick="employeeImage(<?php echo e($value->emp_id); ?>)" data-toggle="modal" data-target="#image_update_modal" >
                           <i class="fa fa-edit"></i>
                        </a>
                     </div>
                  </div>
                  <div class="team-content">
                     <h3 class="name text-uppercase"><?php echo e($value->first_name); ?> <?php echo e($value->middle_name); ?> <?php echo e($value->last_name); ?></h3>
                     <h4 class="name text-uppercase"><?php echo e($value->office_id); ?> </h4>
                     <h4 class="name text-uppercase"><?php echo e($value->emp_id); ?> </h4>
                  </div>
                  <br>
                  <ul class="social">
                     <li>
                       <a href="<?php echo e(route('details-employee', $value->emp_id)); ?>" class="text-primary" data-toggle="tooltip" data-placement="top" data-original-title="Employee Details"><i class="fa fa-eye" aria-hidden="true"></i></a>
                     </li>
                     <li>
                         <?php if($value->status == 1): ?>
	                         <button class="text-success waves-effect" type="button" onclick="employeeDeactivate(<?php echo e($value->emp_id); ?>)" data-toggle="tooltip" data-placement="top" data-original-title="Active Employee" >
	                        <i class="fa fa-toggle-off"></i>
	                        </button>
	                        <form id="employee-deactivate-<?php echo e($value->emp_id); ?>" action="<?php echo e(route('inactive-employee',$value->emp_id)); ?>" method="POST" style="display: none;">
	                           <?php echo csrf_field(); ?>
	                        </form>
                	    <?php else: ?>
                	     <button class="text-danger waves-effect" type="button" onclick="employeeActive(<?php echo e($value->emp_id); ?>)" data-toggle="tooltip" data-placement="top" data-original-title="Inactive Employee" >
	                        <i class="fa fa-toggle-off"></i>
	                        </button>
	                        <form id="employee-active-<?php echo e($value->emp_id); ?>" action="<?php echo e(route('active-employee',$value->emp_id)); ?>" method="POST" style="display: none;">
	                           <?php echo csrf_field(); ?>
	                        </form>
                	    <?php endif; ?>
                     </li>
                     <li>
                     	<?php
                     		$user_check = App\User::where('emp_id',$value->emp_id)->first();
                     	?>
                     	<?php if($value->status == 1): ?>
	                     	<?php if(isset($user_check)): ?>
	                     		<?php if($user_check->status == 1): ?>
	                     			 <button class="text-success waves-effect" type="button" onclick="employeeRoleDeactive(<?php echo e($user_check->emp_id); ?>)" data-toggle="tooltip" data-placement="top" data-original-title="User Role Active" >
			                        <i class="fa fa-user"></i>
			                        </button>
			                        <form id="employee-role-deactivate-<?php echo e($user_check->emp_id); ?>" action="<?php echo e(route('employee_deactive_role')); ?>" method="POST" style="display: none;">
			                           <?php echo csrf_field(); ?>
			                           <input type="hidden" name="emp_id" value="<?php echo e($user_check->emp_id); ?>">
		                        	</form>
			                    <?php else: ?>
									<button class="text-danger waves-effect" type="button" onclick="employeeRoleActive(<?php echo e($user_check->emp_id); ?>)" data-toggle="tooltip" data-placement="top" data-original-title="User Role Inactive" >
			                        <i class="fa fa-user"></i>
			                        </button>
			                        <form id="employee-role-active-<?php echo e($user_check->emp_id); ?>" action="<?php echo e(route('employee_active_role')); ?>" method="POST" style="display: none;">
			                           <?php echo csrf_field(); ?>
			                           <input type="hidden" name="emp_id" value="<?php echo e($user_check->emp_id); ?>">
		                        	</form>
			                    <?php endif; ?>
		                    <?php else: ?>
								    <?php if(Auth::user()->user_type == 'management'): ?>
    								<a href="<?php echo e(route('employee.role_setup',$value->emp_id)); ?>" data-toggle="tooltip" data-placement="top" data-original-title="Create User Role" >
    		                     	 	<i class="fa fa-universal-access text-danger ml-2"></i>
    		                     	</a>
                                 <?php endif; ?>
		                    <?php endif; ?>
		                <?php else: ?>

		                <?php endif; ?>
                     </li>
                  </ul>
               </div>
            </div>
         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <h5>
      <span><?php echo e($all_employee->links()); ?></span>
    </h5>
    <div class="row" id="show_result">

    </div>

      
<!-- Modal -->

    
    <!-- Modal -->
    <div class="modal fade" id="image_update_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Change Image</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
               <div class="col-md-6 offset-md-3">
                  <div id="upload-demo" style="max-width:100%; max-height:100%; margin:0 auto;"></div>
               </div>
               <div class="col-md-0">
                  <input type="hidden" id="id" value="">
                  <div id="preview-crop-image" style="background:#9d9d9d; max-width:100%; margin: 20px; max-height:100%;"></div>
               </div> 
            </div>
            <div class="row">
                  <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Upload Image</label>
                           <input class="form-control" type="file"  id="image">
                        </div>
                  </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary upload-image" style="margin-top:2%">Upload Image</button>
          </div>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <script src="<?php echo e(asset('/js/croppie.js')); ?>"></script>
   <script>

    // Employee Search
        function employeeSearch(){
            $('#all_employee').hide();
            var employee_search_value = $('#employee_search_value').val();
            var _token = $('#token').val();

            if( employee_search_value == ''){
                $('#all_employee').show();
                $('#show_result').hide();
            }else{
                $.ajax({
                    type : 'post',
                    url : "<?php echo e(url('employee/search')); ?>",
                    data : {
                        'employee_search_value' : employee_search_value,
                        '_token' : _token,
                    },
                    success:function(response){
                        $('#show_result').show();
                        $('#show_result').html(response);
                    }
                });
            }
            
        }



        // Supplier Search
        function supplier_search(){
            $('#all_employee').hide();
            var supplier_serach_value = $('#supplier_serach_value').val();
            var _token = $('#token').val();

            if( supplier_serach_value == ''){
                $('#all_employee').show();
                $('#show_result').hide();
            }else{
                $.ajax({
                    type : 'post',
                    url : "<?php echo e(url('supplier/search')); ?>",
                    data : {
                        'supplier_serach_value' : supplier_serach_value,
                        '_token' : _token,
                    },
                    success:function(response){
                        $('#show_result').show();
                        $('#show_result').html(response);
                    }
                });
            }
            
        }

        function employeeDeactivate(id){
            swal({
            title: "Are you sure?",
            text: "You want to deactive this employee !",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, I want!",
            cancelButtonText: "No, cencel it!",
            closeOnConfirm: false,
            closeOnCancel: false
            }, function(isConfirm) {
            if (isConfirm) {
                // swal("Deleted!", "Your imaginary file has been deleted.", "success");
                event.preventDefault();
                        document.getElementById('employee-deactivate-'+id).submit();
            } else {
                swal("Cancelled", "Your data is safe :)", "error");
            }
            });
        };


        function employeeActive(id){
            swal({
            title: "Are you sure?",
            text: "You want to active this employee !",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, I am!",
            cancelButtonText: "No, cencel it!",
            closeOnConfirm: false,
            closeOnCancel: false
            }, function(isConfirm) {
            if (isConfirm) {
                // swal("Deleted!", "Your imaginary file has been deleted.", "success");
                event.preventDefault();
                        document.getElementById('employee-active-'+id).submit();
            } else {
                swal("Cancelled", "Your data is safe :)", "error");
            }
            });
        };


        // EMployee Role Deactive
        function employeeRoleDeactive(id){
        	swal({
            title: "Are you sure?",
            text: "You want to deactive this employee role!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, I am!",
            cancelButtonText: "No, cencel it!",
            closeOnConfirm: false,
            closeOnCancel: false
            }, function(isConfirm) {
            if (isConfirm) {
                // swal("Deleted!", "Your imaginary file has been deleted.", "success");
                event.preventDefault();
                        document.getElementById('employee-role-deactivate-'+id).submit();
            } else {
                swal("Cancelled", "Your data is safe :)", "error");
            }
            });
        }

        // EMployee Role Active
         function employeeRoleActive(id){
        	swal({
            title: "Are you sure?",
            text: "You want to active this employee role!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, I am!",
            cancelButtonText: "No, cencel it!",
            closeOnConfirm: false,
            closeOnCancel: false
            }, function(isConfirm) {
            if (isConfirm) {
                // swal("Deleted!", "Your imaginary file has been deleted.", "success");
                event.preventDefault();
                        document.getElementById('employee-role-active-'+id).submit();
            } else {
                swal("Cancelled", "Your data is safe :)", "error");
            }
            });
        }

  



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

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/employee/all-employee.blade.php ENDPATH**/ ?>