

<?php $__env->startSection('title', 'Report | Bill Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    <style>
      div.dataTables_wrapper div.dataTables_filter{
        display: none;
      }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> Night/Holiday Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Night/Holiday report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >        
          <th>No#</th>
          <th>Employee</th>
          <th>Factory</th>
          <th>Tada Date</th>
          <th>Night Bill</th>
          <th>Holiday Bill</th>      
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $tadas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
          	<?php $__currentLoopData = $data->tada_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyl =>$list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          		<?php if($list->purpose_type_id == 5 || $list->purpose_type_id == 6): ?>     
		            <tr>                      
		              <td class="px-1"><?php echo e(++$key); ?></td>
		              <td class="px-1 text-capitalize"><?php echo e(strtolower($data->employee_name)); ?></td>
		              <td class="px-1 text-capitalize"><?php echo e(strtolower($data->factory_name)); ?></td>
		              <td class="px-1"><?php echo e(date("M d,Y", strtotime($data->tada_date))); ?></td>
		              <td class="px-1">
		              	<?php if($list->purpose_type_id == 6): ?>
		              		<?php echo e(number_format($list->amount,2)); ?>

		              	<?php else: ?>
		              		0
		              	<?php endif; ?>
		              </td>
		              <td class="px-1">
		              	<?php if($list->purpose_type_id == 5): ?>
		              		<?php echo e(number_format($list->amount,2)); ?>

		              	<?php else: ?>
		              		0
		              	<?php endif; ?>
		              </td>
		            </tr>
		        <?php endif; ?>
	        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>  


<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/night_holiday_bill.blade.php ENDPATH**/ ?>