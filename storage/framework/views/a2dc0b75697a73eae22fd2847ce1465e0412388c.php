

<?php $__env->startSection('title', 'Report | Cash Requisition Pending Payment Report Print'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      .page{        
        width: 21cm;
        /*height: 37cm;*/
        padding-left: 1cm;
        border-radius: 1px;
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
      <h1><i class="fa fa-th-list"></i>Cash Requisition Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      
      <li class="breadcrumb-item active">TADA Report Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12 p-3 px-0 my-3" id="page" >
        <h2 class="text-center ">
          <span class="mt-5" style="border-bottom: 1px solid" >Cash Requisition Pending Payment Report</span>
        </h2>
        <h6 class="mt-2 " >
           <span class="float-right mb-3" >Report Print Date: <?php echo e(date('d F, Y H:i:s A')); ?></span>
        </h6>

        <table class="table table-hover table-bordered table-striped" id="">
            <thead class="text-center font-weight-bold " >                
                <th class="align-middle px-1 "  style="width: 50px;" >SL#</th>
                <th class="align-middle px-1" >Name</th>
                <th class="align-middle px-1" >Bkash Number</th>
                <th class="align-middle px-1" style="width: 300px;">Requisition No</th
                ><th class="align-middle px-1" >Total Amount</th>
                <th class="align-middle px-1" >Total Cost</th>
                <th class="align-middle px-1 text-center" >Signature</th>
            </thead>
            <tbody class="result_show">
              <?php $__currentLoopData = $requisitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $tada_num = App\Model\Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('due_amount', '>', 0)->where('status', '!=', 2)->select('req_id')->where('requisition_type','Individual')->get();
                  $total_due = App\Model\Archive_cash_requisition_master::where('company_id',$company_id)->where('emp_id', $data->emp_id)->whereNotNull('approve_by')->where('status', '!=', 2)->where('requisition_type','Individual')->sum('due_amount');
                ?>
                  <tr>
                    <td class="px-1"><?php echo e(++$key); ?></td>
                    <td class="px-1"><?php echo e($data->employee? $data->employee->first_name:''); ?> <?php echo e($data->employee? $data->employee->middle_name:''); ?> <?php echo e($data->employee? $data->employee->last_name:''); ?></td>
                    <td class="px-1"></td>
                    <td class="px-1">
                      <?php $__currentLoopData = $tada_num; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span style="font-size: 10px;"><?php echo e($data->req_id); ?>, &nbsp;</span>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>           
                    </td>
                    <td class="text-right" ><?php echo e(number_format($total_due,2)); ?></td>
                    <td class="px-1" ></td>
                    <td></td>
                  </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
              
              <tr>
                  <td colspan="4" class="text-right font-weight-bold pr-1" >Net Amount</td>
                  <td class="text-right font-weight-bold pr-1" ><?php echo e(number_format($net_due,2)); ?></td>
                  <td></td>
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/cash_requisition_pending_payment_print.blade.php ENDPATH**/ ?>