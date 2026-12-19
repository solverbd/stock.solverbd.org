

<?php $__env->startSection('title', 'Report | Investment Profit Report'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th class="align-center">SL#</th>
          <th class="align-center">Employee</th>
          <th class="align-center">Total Investment</th>
          <th class="align-center">Investment Widthraw</th>
          <th class="align-center">Current Investment</th>
          <th class="align-center">Total Profit</th>
          <th class="align-center">Profit Widthraw</th>
          <th class="align-center">Profit Due</th>
          <th class="align-center">Action</th>
        </thead>
        <tbody id="result">
          <?php $__currentLoopData = $investors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $investor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>        
                <td><?php echo e(++$key); ?></td>              
                <td class="text-capitalize"><?php echo e(strtolower($investor->employee->first_name)); ?> <?php echo e(strtolower($investor->employee->last_name)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->total_investment,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->withdraw,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->current_investment,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->totalProfit,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->totalPaid,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($investor->totalDue,2)); ?></td>
                <td>
                    <a href="<?php echo e(route('investment.profit-detail',$investor->emp_id)); ?>" class="btn btn-primary" target="_blank"><i class="fa fa-eye" ></i>Details</a>
                </td>                       
            </tr>          
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#investmentTable').DataTable({
      paging: false,
    });
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/profit_report.blade.php ENDPATH**/ ?>