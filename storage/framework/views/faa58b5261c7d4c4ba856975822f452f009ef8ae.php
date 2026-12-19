

<?php $__env->startSection('title','Al User'); ?>

<?php $__env->startPush('css'); ?>
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>


<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title">
	    <div>
	      <h1><i class="fa fa-users"></i> All User</h1>
	      <p>All User</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
          
	      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="">All User</a></li>
	    </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row" id="all_suppllier">
         <?php $__currentLoopData = $user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 ">
               <div class="our-team">
                  <div class="picture">
                     <img class="img-fluid" src="<?php echo e(asset($data->image)); ?>"> 

                     <h5 class="text-uppercase font-weight-bold"><?php echo e($data->user_type == 'sales' ? 'Sales man' :  $data->user_type); ?></h5>                   
                  </div>
                  <div class="team-content">
                     <h3 class="name text-uppercase"><?php echo e($data->name); ?></h3>
                     <h4 class="title text-lowercase"><?php echo e($data->email); ?></h4>
                  </div>
                  <ul class="social">
                     <li>
                     	<?php if($data->status == 1): ?>
                        	<a href="<?php echo e(URL::to('user/inactive',$data->emp_id)); ?>" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="User Active" ><i class="fa fa-check p-1 btn btn-outline-primary p-0"></i></a>
                        <?php else: ?>
							             <a href="<?php echo e(route('user.active',$data->emp_id)); ?>" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="User Inactive" ><i class="fa fa-close p-1 btn btn-outline-danger p-0"></i></a>
                        <?php endif; ?>
                     </li>
                     <li>
                       
                     </li>
                     <li>
                        <a href="<?php echo e(URL::to('user/edit',$data->emp_id)); ?>" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="Edit User" ><i class="fa fa-edit p-1 btn btn-outline-primary p-0"></i></a>
                     </li>
                  </ul>
               </div>
            </div>
         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

      
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/employee/all_user.blade.php ENDPATH**/ ?>