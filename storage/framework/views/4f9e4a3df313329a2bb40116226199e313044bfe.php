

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
        <h1><i class="fa fa-user"></i> User Role Edit</h1>
        
      </div>
      <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item active"> User Edit</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
<div class="container">
<div class="row">
   <div class="col-md-4 mb-4">
      <figure class="snip1515">
         <div class="profile-image">

            <img src="<?php echo e(asset($user->image)); ?>" alt="employee-image" />

          </div>
         <figcaption>
            <h3><?php echo e($user->name); ?></h3>
            
            <div class="text-left">
              <div class="row">
                <div class="col-md-3">
                  <b>User</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($user->user_type  == 'sales' ? 'Sales Man' : $user->user_type); ?></p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <b>E-mail</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($user->email); ?></p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <b>Phone</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($user->employee->mobile); ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>NID</b> 
                </div>
                <div class="col-md-9">
                  <p><?php echo e($user->employee->nid); ?></p>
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
         <h3>User Role Edit</h3>
         <form action="<?php echo e(route('user_role.update',$user->emp_id)); ?>" id="employee_role_form" method='post' enctype="multipart/form-data" >
            <?php echo csrf_field(); ?>
            <div class="personal_details mt-3">
                <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Email</strong></label>
                        <input type="text" value="<?php echo e($user->email); ?>" autocomplete="off" readonly="readonly"  class="form-control">
                         <?php $__currentLoopData = $errors->get('email'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <p class="text-danger text-capitalize font-weight-bold"><small><?php echo e($massage); ?></small></p>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                  </div>
               </div>
               
               <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                      <br>
                        <label for="">User Type</strong></label>
                        <select autofocus="off" name="user_type" class="form-control">
                          <option value="">Select Type</option>                           
                           
                           <option value="accountant" <?php echo e($user->user_type == 'accountant' ? 'selected' : ''); ?>>Accountant</option>
                           <option value="manager" <?php echo e($user->user_type == 'manager' ? 'selected' : ''); ?>>Manager</option>
                           <option value="management" <?php echo e($user->user_type == 'management' ? 'selected' : ''); ?>>Management</option>
                           <option value="sales_manager" <?php echo e($user->user_type == 'sales_manager' ? 'selected' : ''); ?>>Sales Manager</option>
                           <option value="senior_manager" <?php echo e($user->user_type == 'senior_manager' ? 'selected' : ''); ?>>Senior Manager</option>
                           <option value="user"  <?php echo e($user->user_type == 'user' ? 'selected' : ''); ?>>User</option>
                        </select>
                        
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

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/employee/edit_user.blade.php ENDPATH**/ ?>