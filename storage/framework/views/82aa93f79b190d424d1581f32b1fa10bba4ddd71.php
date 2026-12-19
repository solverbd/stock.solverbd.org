

<?php $__env->startSection('title', 'Report | Client Report'); ?>

<?php $__env->startPush('css'); ?>
	<!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
	
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Client Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
	    <li class="breadcrumb-item active">Client report</li>
      <li class="breadcrumb-item active">
        <a href="<?php echo e(route('report.client_report_details')); ?>" target="_blank" class="btn btn-sm btn-primary" >Print</a>
      </li>
	  </ul>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
	<div class="table-bg mt-2 p-2 row new_stock_section">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered" id="clientTable">
        <thead class="text-center bg-primary">                  
          <th>SL#</th>
          <th>Factory_id</th>
          <th>Company</th>
          <th>Address</th>
          <th>Location</th>
          <th>Grade</th>          
        </thead>
        <tbody class="all_data">

          <?php $__empty_1 = true; $__currentLoopData = $client; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            
            <tr>                      
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->customer_id); ?></td>
              <td><?php echo e($data->company_name); ?></td>
              <td><?php echo e($data->address); ?></td>
              <td><?php echo e($data->location); ?></td>  
              <td><?php echo e($data->customer_grade); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td class="font-weight-bold text-center" colspan="11"> Client Empty!!! </td>
            </tr>
          <?php endif; ?>
          
        </tbody>
      </table>
		</div>
	</div>


	

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
	 <!-- Jquery DataTable Plugin Js -->

  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false,
    });
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/client_report.blade.php ENDPATH**/ ?>