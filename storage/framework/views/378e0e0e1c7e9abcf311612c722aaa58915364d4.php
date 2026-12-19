

<?php $__env->startSection('title', 'Print | VAT & AIT Deduct Report'); ?>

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
      <h1><i class="fa fa-th-list"></i> VAT & AIT Deduct Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">VAT & AIT Deduct Report Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="page">
    <div class="col-md-12 mt-5" id="page" >
      <h4 class="text-center">
        <span style="border-bottom: 1px solid" >VAT & AIT Deduct Report</span>
      </h4>
      <h6 class="text-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></h6>
      <table class="table table-hover table-bordered " id="billTable">
        <thead class="text-center" >        
          <th class="px-0 align-middle" >No#</th>
          <th class="px-0 align-middle" style="width:110px;">Bill No</th>
          <th class="px-0 align-middle" >Factory</th>
          <th class="px-0 align-middle" >Bill <br> Amount</th>
          <th class="px-0 align-middle" >Vat Deducted</th>                   
          <th class="px-0 align-middle" > Distribution </th>               
        </thead>
        <tbody class="all_data">
          <?php
            $net_bill = 0;
            $net_vat = 0;
          ?>
          <?php $__currentLoopData = $vat_taxes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>                      
              <td class="px-1" ><?php echo e($key+1); ?></td>
              <td class="px-1" ><?php echo e($data->bill_no); ?></td>
              <td class="px-1 text-capitalize" ><?php echo e(strtolower($data->factory->company_name)); ?></td>
              <td class="px-1 text-right" ><?php echo e(number_format($data->grand_amount,2)); ?></td>
              <td class="px-1 text-right" ><?php echo e(number_format($data->vat_deduct,2)); ?></td>
              <td class="px-1 text-right" >
                <?php if($data->vat_amount == $data->vat_deduct): ?>
                  <?php if($data->vat == 10.50): ?>
                    VAT-7.50% <br> AIT-3.00%
                  <?php elseif($data->vat == 8): ?>
                    VAT-5.00% <br> AIT-3.00%
                  <?php elseif($data->vat == 7.50): ?>
                    VAT-7.50%
                  <?php elseif($data->vat == 5): ?>
                    VAT-5.00% 
                  <?php elseif($data->vat == 3): ?>
                    AIT-3.00%  
                  <?php else: ?>
                    VAT-<?php echo e(number_format($data->vat,2)); ?>%                
                  <?php endif; ?>
                <?php else: ?>
                  <?php
                    if ($data->bad_debt) {
                      $percentage = (($data->vat_deduct * 100) / ($data->total_amount-$data->bad_debt));
                      if ($percentage != 10.50 && $percentage != 8 && $percentage != 7.50 && $percentage != 5 && $percentage != 3) {
                        $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                      }
                    }else{
                      $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                    }                    
                  ?>
                  <?php if($percentage == 10.50): ?>
                    VAT-7.50% <br> AIT-3.00%
                  <?php elseif($percentage == 8): ?>
                    VAT-5.00% <br> AIT-3.00%
                  <?php elseif($percentage == 7.50): ?>
                    VAT-7.50%
                  <?php elseif($percentage == 5): ?>
                    VAT-5.00% 
                  <?php elseif($percentage == 3): ?>
                    AIT-3.00%
                  <?php else: ?>
                    VAT-<?php echo e(number_format($percentage,2)); ?>%                  
                  <?php endif; ?>
                <?php endif; ?>
              </td>
            </tr>
            <?php
              $net_bill += $data->grand_amount;
              $net_vat += $data->vat_deduct;
            ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
          <tr class="font-weight-bold text-right">
            <td class="text-right px-1"  colspan="3">Net Amount</td>
            <td class="text-right px-1" ><?php echo e(number_format($net_bill,2)); ?></td>
            <td class="text-right px-1" ><?php echo e(number_format($net_vat,2)); ?></td>
            <td></td>
          </tr>      
        </tbody>
      </table>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/vat_tax_report_print.blade.php ENDPATH**/ ?>