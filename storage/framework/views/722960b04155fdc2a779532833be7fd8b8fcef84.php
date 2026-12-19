

<?php $__env->startSection('title', 'Report | Stock Details'); ?>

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
      <h1><i class="fa fa-th-list"></i> Stock Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.bill_report')); ?>">Stock report</a></li>
      <li class="breadcrumb-item active">Stock details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Old Pending Bill</span>
      </h2>
      <h6 class="text-right" >Date: <?php echo e(date('F d, Y')); ?></h6>

      <table class="table table-hover table-bordered   ">
        <thead class="text-center" >       
          <th>Date</th>              
          <th>Bill</th>
          <th>Factory</th>
          <th>Details</th>   
          <th>Qty</th>   
          <th>Grand Amount</th>   
          <th>Paid Amount</th>   
          <th>Due Amount</th>   
          <th>Remark</th>   
        </thead>
        <tbody class="all_data">

          <?php $__currentLoopData = $old_bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                  $company_id = Auth::user()->company_id;
                  $bill = App\Model\Old_bill::where('company_id', $company_id)->where('customer_id', $data->customer_id)->where('due_amount','>',0)->get();
                  $total = 0;
              ?>

              <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ky=>$bdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($bdata->date); ?></td>
                    <td><?php echo e($bdata->bill_no); ?></td>
                    <td><?php echo e($bdata->factory->company_name); ?></td>
                    <td><?php echo e($bdata->details); ?></td>
                    <td><?php echo e($bdata->qty); ?></td>
                    <td class="text-right" ><?php echo e(number_format($bdata->grand_amount,2)); ?></td>
                    <td class="text-right" ><?php echo e(number_format($bdata->paid_amount,2)); ?></td>
                    <td class="text-right" ><?php echo e(number_format($bdata->due_amount,2)); ?></td>
                    <td><?php echo e($bdata->remark); ?></td>
                </tr>
                <?php
                  $total += $bdata->due_amount;                  
                ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td class="font-weight-bold text-right" colspan="7" >Total Due Amount:</td>
                <td class="font-weight-bold text-right" ><?php echo e(number_format($total,2)); ?></td>
                <td></td>
              </tr> 

              <?php
                $total_due += $total;
              ?>        
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td class="font-weight-bold text-right" colspan="7" >Net Due Amount:</td>
            <td class="font-weight-bold text-right" ><?php echo e(number_format($total_due,2)); ?></td>
            <td></td>
          </tr>

          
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/old_pending_bill_print.blade.php ENDPATH**/ ?>