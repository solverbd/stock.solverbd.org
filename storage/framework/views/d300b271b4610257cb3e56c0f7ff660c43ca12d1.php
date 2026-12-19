

<?php $__env->startSection('title','Employee Role'); ?>

<?php $__env->startPush('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/employee_register.css')); ?>">
  <style>
    .row {
      margin-bottom: 0!important;
  }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
      <div>
        <h1><i class="fa fa-user"></i> Employee Role</h1>
        <p>Employee Role Setup Here.</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('all.employee')); ?>">All Employee</a></li>
        <li class="breadcrumb-item active"> Employee Role Setup</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
<div class="container">
<div class="row">
   <div class="col-md-4 mb-4">
      <figure class="snip1515">
         <div class="profile-image">
            <?php if(isset($employee_info->image)): ?>
              <img src="http://account.solverbd.com/<?php echo e($employee_info->image); ?>" alt="employee-image" />
            <?php else: ?>
              <img src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="employee-image" />
            <?php endif; ?>
          </div>
         <figcaption>
            <h3><?php echo e($employee_info->first_name.' '.$employee_info->middle_name.' '.$employee_info->last_name); ?></h3>
            <div class="text-left">
              <div class="row">
                <div class="col-md-3">
                  <b>Email</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($employee_info->email); ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>Phone</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($employee_info->mobile); ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>NID</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($employee_info->nid); ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>Address</b>
                </div>
                <div class="col-md-9">
                  <address><?php echo e($employee_present_address->street); ?> <br><?php echo e($employee_present_address->city); ?>,<?php echo e($employee_present_address->zip); ?></address> 
                </div>
              </div>
               <p>
            </div>
            <div class="icons">
            </div>
         </figcaption>
      </figure>
   </div>
   <div class="col-md-6 offset-md-1">
      <div class="registation_form p-5">
         <h3>Employee Role Setup</h3>
         <form action="<?php echo e(route('employee.role.submit',$employee_info->emp_id)); ?>" id="employee_role_form" method='post' enctype="multipart/form-data" >
            <?php echo csrf_field(); ?>
            <div class="personal_details mt-3">
                <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Email</strong></label>
                        <input type="text" value="<?php echo e($employee_info->email); ?>" autocomplete="off" readonly="readonly"  class="form-control">
                         <?php $__currentLoopData = $errors->get('email'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <p class="text-danger text-capitalize font-weight-bold"><small><?php echo e($massage); ?></small></p>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="from-group">
                        <label for="">Password</strong></label>
                        <input type="password" autocomplete="off" id="password" value="<?php echo e(old('password')); ?>" name="password" placeholder="password"  class="form-control">
                         <?php $__currentLoopData = $errors->get('password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <p class="text-danger text-capitalize font-weight-bold"><small><?php echo e($massage); ?></small></p>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="from-group">
                        <label for="">Confirm Password</strong></label>
                        <input type="password" autocomplete="off"  value="<?php echo e(old('confirm_password')); ?>" name="confirm_password" placeholder="Re-type Password"  class="form-control">
                         <?php $__currentLoopData = $errors->get('confirm_password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <p class="text-danger text-capitalize font-weight-bold"><small><?php echo e($massage); ?></small></p>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Employee Type</strong></label>
                        <select autofocus="off" name="employee_type" class="form-control">
                           <option value="">Select User Type</option>
                           <option value="accountant" >Accountant</option>
                           <option value="apps_user" >Apps User</option>
                           <option value="manager" >Manager</option>
                           <option value="management" >Management</option>
                           <option value="sales_manager" >Sales Manager</option>
                           <option value="senior_manager" >Senior Manager</option>
                           <option value="user" >User</option>
                        </select>
                        <?php $__currentLoopData = $errors->get('employee_type'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <p class="text-danger text-capitalize font-weight-bold"><small><?php echo e($massage); ?></small></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                  </div>
               </div>
               <input type="submit" value="Submit" class="btn btn-success">
         </form>
         </div>
      </div>
   </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script src="<?php echo e(asset('/js/jquery.validate.js')); ?>"></script>
<script>
   $(function(){
   
       $.validator.setDefaults({
               errorClass: 'invalid-feedback',
               highlight: function(element) {
               $(element)
                   .closest('.form-control')
                   .addClass('is-invalid');
               },
               unhighlight: function(element) {
               $(element)
                   .closest('.form-control')
                   .removeClass('is-invalid');
               }
   
       });
  
   
       $('#employee_role_form').validate({
           rules : {
               password : {
                   required : true,
               },
               confirm_password : {
                   required : true,
                   equalTo : '#password',
               },
               employee_type : {
                   required : true,
               },
               cember_id : {
                  required : true,
               },
             
           },
           messages : {
               password : {
                   required : 'Enter your password.'
               },
               confirm_password : {
                   required : 'Re-type your password',
                   equalTo : 'Password does not match',
               },
               employee_type : {
                   required : 'Please select any employee type.'
               },
               cember_id : {
                  required : 'please select employee work cember',
               },
           }
       });
   }) 
   
   /* Demo purposes only */
   $(".hover").mouseleave(
   function () {
   $(this).removeClass("hover");
   }
   );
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
   <?php endif; ?></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/employee/employee-role-setup.blade.php ENDPATH**/ ?>