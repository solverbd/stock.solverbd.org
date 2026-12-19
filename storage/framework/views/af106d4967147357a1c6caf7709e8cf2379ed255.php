

<?php $__env->startSection('title', 'Report | Client Report Details'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>


      .page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }



      
      @page  {
        size: A4;
        margin: 0;
      }

      @media  print {
        .page {
          margin: 0;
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
      <h1><i class="fa fa-th-list"></i> Client Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.client_report')); ?>">Client report</a></li>
      <li class="breadcrumb-item active">Client details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid;" >Client List</span>
      </h2>
      <h6 class="text-right" >Date: <?php echo e(date('F d, Y')); ?></h6>

      <table class="table table-hover table-bordered" >
        <thead class="text-center">
          <tr>                   
            <th>SL#</th>
            <th>ID#</th>
            <th>Company</th>
            <th>Address</th>
            <th>Location</th>
            <th>Grade</th>
          </tr>
        </thead>
        <tbody class="all_data">

          <?php $__empty_1 = true; $__currentLoopData = $client; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>            
            <tr>                      
              <td style="padding: 5px" ><?php echo e(++$key); ?></td>
              <td style="padding: 5px" ><?php echo e($data->customer_id); ?></td>
              <td style="padding: 5px" ><?php echo e($data->company_name); ?></td>
              <td style="padding: 5px" ><?php echo e($data->address); ?></td>
              <td style="padding: 5px" ><?php echo e($data->location); ?></td>  
              <td style="padding: 5px" ><?php echo e($data->customer_grade); ?></td>             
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

      
      window.onafterprint = function(){                   
        window.close();          
      }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/client_report_details.blade.php ENDPATH**/ ?>