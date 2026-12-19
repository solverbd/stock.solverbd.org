

<?php $__env->startSection('title', 'Report | Month Wise Spare Parts Report Print'); ?>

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
      <h1><i class="fa fa-th-list"></i>Supplier Dues Report</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Supplier Dues Report</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Supplier Dues Report</span>
        </h2>
        <h6 class="mt-4 text-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center " >SL#</th>              
            <th class="align-middle text-center " >Supplier</th>
            <th class="align-middle text-center " >Purchase Due</th>   
            <th class="align-middle text-center " >Workshop Due</th>   
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <?php
                $net_purchase = App\Model\Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->where('supplier_id', $data->supplier_id)->sum('due_amount');
                $net_workshop = App\Model\Workshop_bill_master::where('company_id', $company_id)->where('due_amount','>',0)->whereNotNull('approved_by')->where('supplier_id', $data->supplier_id)->sum('due_amount');
              ?>
              <tr>
                <td class="text-center"><?php echo e(++$key); ?></td>
                <td class="text-capitalize" ><?php echo e(strtolower($data->company_name)); ?></td>
                <td class="text-right pr-2"><?php echo e(number_format($net_purchase,2)); ?></td>
                <td class="text-right pr-2"><?php echo e(number_format($net_workshop,2)); ?></td>
                
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr class="font-weight-bold" >
              <td colspan="2" class="text-right pr-3" >Total Due Amount</td>
              <td class="text-right pr-2" ><?php echo e(number_format($purchase_due,2)); ?></td>
              <td class="text-right pr-2" ><?php echo e(number_format($workshop_due,2)); ?></td>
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

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/supplier_due_report_print.blade.php ENDPATH**/ ?>