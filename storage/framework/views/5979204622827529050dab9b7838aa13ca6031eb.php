

<?php $__env->startSection('title', 'Report | Employee Leave Report Details'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      .page{        
        /*width: 21cm;
        height: 37cm;*/
        padding-left: 1cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .table td{
        border: 1px solid;
      }

    
      @page  {
        margin-left: 10px;
        margin-top: 15px;
      }
      
      
      @page  :top {
          margin-top: 10px;
      }

      @media  print {
        .page {
          margin-top:10px;
          border: initial;
          border-radius: initial;
          width: initial;
          min-height: initial;
          box-shadow: initial;
          background: initial;
          page-break-after: always;
        }
      }
    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i>Employee Leave Report Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      
      <li class="breadcrumb-item active">Employee Leave Report Details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Employee Leave Report Details</span>
        </h2>
        <h6 class="mt-4" >
          <span class="float-left" >Report from <?php echo e(date('d F, Y', strtotime($from_date))); ?> to <?php echo e(date('d F, Y', strtotime($to_date))); ?></span> <span class="float-right" >Report Print Date: <?php echo e(date('d F, Y')); ?></span>
        </h6>

        <table class="table table-hover table-bordered table-striped" id="leaveTable">
            <thead class="text-center font-weight-bold bg-primary" >                
                <th class="align-middle" >SL#</th>
                <th class="align-middle" >Name</th>
                <th class="align-middle" >Purpose</th>
                <th class="align-middle" >Leave Date</th>
                <th class="align-middle" >Total Leave</th>
                <th class="align-middle" >Address</th>
                <th class="align-middle" >Category</th>
                <th class="align-middle" >Status</th>
            </thead>
            <tbody class="result_show">
              <?php $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
                <tr>                      
                  <td class="align-middle text-center"><?php echo e(++$key); ?></td>
                  <td class="align-middle text-center"><?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->last_name); ?></td>
                  <td class="align-middle text-center text-capitalize"><?php echo e($data->purpose_of_leave); ?></td>
                  <td class="align-middle text-center"><?php echo e(date('d F, Y', strtotime($data->from_date))); ?> <span class="font-weight-bold"> to </span> <?php echo e(date('d F, Y', strtotime($data->to_date))); ?></td>
                  
                  
                  <td class="align-middle text-center"><?php echo e($data->total_leave); ?></td>
                  <td class="align-middle text-capitalize text-center" > <?php echo e($data->destination_address); ?> </td>
                  
                  <td class="align-middle text-capitalize text-center" > <?php echo e($data->leave_cat->cat_name); ?> </td>
                  <?php if($data->status == 1): ?>
                      <td class="align-middle text-center bg-success bg-primary font-weight-bold">Approved</td>
                  <?php else: ?>
                      <td class="align-middle text-center bg-danger text-white bg-gradient font-weight-bold">Pending Approve</td>
                  <?php endif; ?>          
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
            </tbody>
        </table>
      </div>
    </div>



    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
    <script src="<?php echo e(asset('/js/print.min.js')); ?>"></script>
    <script>


        jQuery(document).bind("keyup keydown", function(e){
            if(e.ctrlKey && e.keyCode == 80){
              alert('Please click print button for print');
              return false;
            }
        });

        $(".page").show();
        window.print();

        
        // window.onafterprint = function(){                   
        //  window.close();          
        // }
        
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/emp_leave_print.blade.php ENDPATH**/ ?>