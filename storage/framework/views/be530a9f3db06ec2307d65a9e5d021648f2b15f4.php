

<?php $__env->startSection('title', 'Report | Pending Bill Report'); ?>

<?php $__env->startPush('css'); ?>

  <style>
    .page{
      /*color: red;*/
      width: 10.90cm;
      height: 40cm;
      padding: 0cm;
      background: white;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
      margin: 0 auto; 
      color: black;
    }

    .bill_page{ 
    width: 21cm;
    height: 37cm;
    padding-right: 0.50cm;
    padding-top: 0.50cm;
    border-radius: 5px;
    background: white;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    padding-left: .50cm; 
  }

  .bill_page .header{ 
    width: 100%;
    max-height: 8cm;
  }

  .bill_page .content{ 
    width: 100%;
    min-height: 31.50cm;

  }
  
  .bill_page .footer{ 
    width: 100%;
    /*height: 2cm;*/
  }

  .bill_page .banner{
    width: 100%;
    border-bottom: 1px solid;
    height: 2.30cm;
  }


  .bill_page .table td{
    padding: 0;
    border: 1px solid;
  }

  .bill_page .table td p{
    line-height: 15px;
    margin: 0;
    padding: 0;
    margin-left: 5px;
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
        color: black;
      }
    }

  </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Pendig Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.money_receipt_report')); ?>">Pending Bill</a></li>
      <li class="breadcrumb-item active">Pending Bill Report</li>
    </ul>
    
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

    <div class="bill_page">
      <div class="header">
        <div class="banner">
          <div class="div" style="width: 50%; float: left;">
            
          </div>
          <div class="div" style="width: 50%; float: right;">
            <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
          </div>
          
        </div>

        <div class="bill_master">
          <div class="2nd" style="width: 100%; height: 1.50cm; font-size: 17px; ">
            <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
              Date: <?php echo e(date('F d, Y')); ?>

            </div>

            <div class="2nd-right" style="width: 55%; float: right;">
              <div class="factory" style="width: 50%; float: left;">
                <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;" class="copy_name" >Pending Bill</span>
              </div>
            </div>
          </div>

          <div class="address" style="text-transform: uppercase; font-size: 17px; ">
            <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
            <p style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($factory->company_name); ?> </p>
            <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($factory->location); ?></p>
            <br>
            <h6 style="font-weight: bold; text-align: center;">
              <span style="border-bottom: 1px solid; font-size: 20px;">Bill</span>
            </h6>
          </div>
        </div>

      </div>

      <div class="content">        
          <table class="table ">
            <tr class="text-center text-capitalize headm" style="font-size: 17px; font-weight: bold;">
              <td class="py-2" >Check</td>
              <td style="width: 40px; padding: 5px;" >SL#</td>
              <td class="p-2" >Bill NO</td>
              <td class="p-2" >Bill Date</td>
              <td class="p-2" >Net Amount</td>
              <td class="p-2" >Paid Amount</td>
              <td class="p-2" >Due Amount</td>
            </tr>
            <tbody style="border: 1px solid;" class="first_result ttt">
              <?php $__currentLoopData = $old_bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyy=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="p-1 text-center">
                    <span class="border border-dark " style="padding-left: 20px;" ></span>
                  </td>
                  <td class="p-1 text-center"><?php echo e(++$keyy); ?></td>
                  <td class="p-1"><?php echo e($data->bill_no); ?></td>
                  <td class="p-1"><?php echo e(date('F d, Y', strtotime($data->date))); ?></td>
                  <td class="p-1 text-right"><?php echo e(number_format($data->grand_amount,2)); ?></td>
                  <td class="p-1 text-right"><?php echo e(number_format($data->paid_amount,2)); ?></td>
                  <td class="p-1 text-right"><?php echo e(number_format($data->due_amount,2)); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
              <?php
                if (count($old_bill)>0) {
                  $keyy = $keyy;
                }else{
                  $keyy = 0;
                }
              ?>          

              <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="p-1 text-center" >
                    <span class="border border-dark " style="padding-left: 20px;" ></span>
                  </td>
                  <td class="p-1 text-center" ><?php echo e(++$key+$keyy); ?></td>
                  <td class="p-1 " ><?php echo e($bdata->bill_no); ?></td>
                  <td class="p-1 " ><?php echo e(date('F d, Y', strtotime($bdata->bill_date))); ?></td>
                  <td class="p-1 text-right" ><?php echo e(number_format($bdata->grand_amount,2)); ?></td>
                  <td class="p-1 text-right" ><?php echo e(number_format($bdata->paid_amount,2)); ?></td>
                  <td class="p-1 text-right" ><?php echo e(number_format($bdata->due_amount,2)); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td class="text-right p-1 font-weight-bold" colspan="6" >Total Due Amount:</td>
                <td class="text-right p-1 font-weight-bold" ><?php echo e(number_format($total_due,2)); ?></td>
              </tr>
            </tbody>
          </table>

      </div>

      <div class="footer">
        <div class="author"  style="width: 100%; margin-top: 15px;">

                
          
        </div>
        <div class="footer-address" style="width: 100%; float: left;">
            <p style="text-align: center; margin: 0; font-size: 10px; ">ABC SKYRISE, 26 Shahjalal Avenue, 5th Floor, Sector 04. Uttara. Dhaka -1230, Bangladesh.</p>
            <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Tele: +8801847304596, +8801847304597  E-mail: info@solverbd.com</p>
        </div>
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

    var token = $('#token').val();   

    
    $(".page").show();
    window.print(); 
    
   


    window.onafterprint = function(){        
      window.close();
          
    }


      
  </script>



<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/pening_bill_print.blade.php ENDPATH**/ ?>