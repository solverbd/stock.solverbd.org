

<?php $__env->startSection('title', 'Vat Deduct and Bad Debt Report'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      .page{        
        width: 21cm;
        height: 37cm;
        padding: .50cm;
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
      <h1><i class="fa fa-th-list"></i>Vat Deduct and Bad Debt Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Vat Deduct and Bad Debt Report</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Vat Deduct and Bad Debt Report</span>
      </h2>
      <h6 class="text-right" >Date: <?php echo e(date('F d, Y')); ?></h6>

      
        <?php $__currentLoopData = $bad_vats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <table class="table table-hover table-bordered  mb-2 " style="margin-botton: 10px;">        
            <tbody>
              <tr style="background: gray" >
                <th colspan="7" class="font-weight-bold text-center text-capitalize" ><?php echo e(strtolower($data->factory->company_name)); ?></th>
              </tr>
              <tr class="text-center" >       
                <th class="aligin-middle" >SL#</th>              
                <th class="aligin-middle" >Bill No</th>
                <th class="aligin-middle" >Bill Date</th>   
                <th class="aligin-middle" >Bill Amount</th>   
                <th class="aligin-middle" >Paid Amount</th>   
                <th class="aligin-middle" >Vat Deduct</th>   
                <th class="aligin-middle" >Bad Debt</th>   
              </tr>
              <?php $__currentLoopData = $data->vat_deduct_bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td><?php echo e(++$key); ?></td>
                    <td><?php echo e($bill->bill_no); ?></td>
                    <td><?php echo e(date('F d, Y', strtotime($bill->bill_date))); ?></td>
                    <td class="text-riht pr-2" ><?php echo e(number_format($bill->grand_amount,2)); ?></td>
                    <td class="text-riht pr-2" ><?php echo e(number_format($bill->paid_amount,2)); ?></td>
                    <td class="text-riht pr-2" ><?php echo e(number_format($bill->vat_deduct,2)); ?></td>
                    <td class="text-riht pr-2" ><?php echo e(number_format($bill->bad_debt,2)); ?></td>
                  </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  
            </tbody>
          </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/bad_debt_vat_deduct_report_print.blade.php ENDPATH**/ ?>