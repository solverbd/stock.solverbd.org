

<?php $__env->startSection('title', 'Report | Investment Profit Detail'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Detail </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Detail</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="row table-bg mt-4 py-2 font-weight-bold">
    <div class="col-md-12 h3 text-capitalize">
        Investor:    
        <?php echo e(strtolower($investment->employee->first_name)); ?> <?php echo e(strtolower($investment->employee->last_name)); ?>

    </div class="col-md-12">
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Investment: <br> 
            <?php echo e(number_format($investment->total_investment,2)); ?>

        </div>        
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Withdraw: <br> 
            <?php echo e(number_format($investment->withdraw,2)); ?>

        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Current Investment: <br> 
            <?php echo e(number_format($investment->current_investment,2)); ?>

        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Total Profit: <br> 
            <?php echo e(number_format($investment->totalProfit,2)); ?>

        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Profit Paid: <br> 
            <?php echo e(number_format($investment->totalPaid,2)); ?>

        </div>  
    </div>
    <div class="col-md-2 col-sm-6 col-12 px-1 mb-1">
        <div class="shadow border rounded p-1 text-center text-black">
            Profit Due: <br> 
            <?php echo e(number_format($investment->totalDue,2)); ?>

        </div>  
    </div>
  </div>
  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th class="align-center">SL#</th>
          <th class="align-center">Bill No</th>
          <th class="align-center">Investment</th>
          <th class="align-center">Profit</th>
          <th class="align-center">Paid</th>
          <th class="align-center">Due</th>
          <th class="align-center">Status</th>
        </thead>
        <tbody id="result">
          <?php $__currentLoopData = $profits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $profit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>        
                <td><?php echo e(++$key); ?></td>              
                <td class="text-center" ><?php echo e($profit->bill_no); ?></td>
                <td class="text-center" ><?php echo e(number_format($profit->investment_amount,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($profit->profit,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($profit->paid,2)); ?></td>
                <td class="text-center" ><?php echo e(number_format($profit->due,2)); ?></td>
                <td class="text-center" >
                    <?php if(0 == $profit->due): ?>
                        <span class="bg-primary text-white p-1 rounded">Paid</span>
                    <?php else: ?>
                        <span class="bg-danger text-white p-1 rounded">Due</span>
                    <?php endif; ?>
                </td>                                     
            </tr>          
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      <div class="text-right">
        <?php echo e($profits->links()); ?>

      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#investmentTable').DataTable({
      paging: false,
      searching: false
    });
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/profit_details.blade.php ENDPATH**/ ?>