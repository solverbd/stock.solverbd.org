

<?php $__env->startSection('title', 'Report | Bill Wise Spare Parts Report Print'); ?>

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
      <h1><i class="fa fa-th-list"></i> Bill Wise Spare Parts Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li>
      <li class="breadcrumb-item active">Bill Wise Spare Parts Report Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Bill Received Report</span>
        </h2>
        <h6 class="" >
          <span class="float-left" >Report from <?php echo e($from_date); ?> to <?php echo e($to_date); ?></span> <span class="float-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></span>
        </h6>

        <table class=" table table-hover " >
          <tbody class="all_data">
            <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ky=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $factories = App\Model\Bill_master::with(['factory' => function ($q){
                        $q->orderBy('company_name');
                    }])->where('company_id', $company_id)->where(function ($query) {
                    $query->where('bill_type', 'repair_bill')
                        ->orWhere('bill_type', 'software_setup_purpose')
                        ->orWhere('bill_type', 'new_bill');
                })->where('paid_amount','>',0)->where('bill_date',$data->bill_date)->groupBy('customer_id')->get();
              ?>
                                 
              <tr>
                <td class=" font-weight-bold" colspan="8" >Date: <?php echo e(date('F d, Y', strtotime($data->bill_date))); ?></td>
              </tr> 
              <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyf=>$factory_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class=" font-weight-bold" colspan="8" >Factory: <?php echo e($factory_data->factory->company_name); ?></td>
                </tr>
                <?php
                  $factories_bill = App\Model\Bill_master::with(['factory' => function ($q){
                          $q->orderBy('company_name');
                      }])->where('company_id', $company_id)->where(function ($query) {
                      $query->where('bill_type', 'repair_bill')
                          ->orWhere('bill_type', 'software_setup_purpose')
                          ->orWhere('bill_type', 'new_bill');
                  })->where('paid_amount','>',0)->where('customer_id',$factory_data->customer_id)->where('bill_date',$data->bill_date)->get();
                ?>
                <?php if($keyf == 0): ?>
                  <tr>
                    <td class="px-1 py-0" >Bill No</td>
                    <td class="px-1 py-0" >Sale Amount(Without VAT)</td>
                    <td class="px-1 py-0" >Bill Amount(With VAT)</td>
                    <td class="px-1 py-0" >Received Amount</td>
                    <td class="px-1 py-0" >Discount</td>
                    <td class="px-1 py-0" >Vat Amount</td>
                    <td class="px-1 py-0" >Vat Deduct</td>
                    <td class="px-1 py-0" >Bad Debt</td>
                  </tr>
                <?php endif; ?>
                <?php $__currentLoopData = $factories_bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="px-1 py-0" ><?php echo e($bill->bill_no); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->grand_amount-$bill->vat_amount,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->grand_amount,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->paid_amount,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->discount,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->vat_amount,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->vat_deduct,2)); ?></td>
                    <td class="px-1 py-0" ><?php echo e(number_format($bill->bad_debt,2)); ?></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                               
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/profit_received_bill_wise_print.blade.php ENDPATH**/ ?>