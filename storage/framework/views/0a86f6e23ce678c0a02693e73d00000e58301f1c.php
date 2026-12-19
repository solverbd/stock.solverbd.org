

<?php $__env->startSection('title', 'Report | Workshop payment receipt print'); ?>

<?php $__env->startPush('css'); ?>

   <style>


      .page{ 
          width: 21cm;
          height: 37cm;
          padding-right: 0.50cm;
          padding-top: 0.50cm;
          border-radius: 5px;
          background: white;
          box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
          margin: 0 auto;
          padding-left: 2.5cm; 
        }

        .header{ 
          width: 100%;
          max-height: 7.50cm;
        }

        .content{ 
          width: 100%;
          min-height: 25cm;

        }
        .copy_page .content{
          min-height: 29.10cm;
        }
        .footer{ 
          width: 100%;
        }

        .banner{
          width: 100%;
          border-bottom: 1px solid;
          height: 2.30cm;
        }


        .table td{
          padding: 0;
          border: 1px solid;
        }
        .table td p{
          line-height: 15px;
          margin: 0;
          padding: 0;
          margin-left: 5px;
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
            
          }
        }
    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Workshop payment receipt print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.workshop-payment-report')); ?>">Challan report</a></li>
      <li class="breadcrumb-item active">Workshop payment receipt print</li>
    </ul>
    <button type="button" id="btn" class="btn btn-sm btn-primary">
          Print 
    </button>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    

<input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>" >

<div class="factory_copy">
  <div class="main"> 
    <div class="page">
      <div class="header">
        <div class="banner">
          <div class="div" style="width: 50%; float: left;">
            
          </div>
          <div class="div" style="width: 50%; float: right;">
            <div style="display: block; width: 100%">
            
              <img src="<?php echo e(asset('/images/logo/solver_header.jpg')); ?>" alt="" height="60px" width="210px" style="float: right; margin-left: 10px;" >
              <img src="<?php echo e(asset('/images/logo/solver_logo.jpg')); ?>" alt="" height="60px" width="90px" style="float: right;">
            </div>
            <div style="display: block; float: right; width: 100%;">
              <span style="float: right; margin-right: 35px; font-size: 17px; color: #7f00ffad;">Technology solution</span>
            </div>
          </div>
          
        </div>
        <div class="2nd" style="width: 100%; height: 1.50cm; font-size: 17px;">
          <div class="2nd-left" style="width: 40%; float: left; font-weight: bold;">
            Date: <?php echo e(date('F d, Y')); ?>

          </div>

          <div class="2nd-right" style="width: 60%; float: right;">
            <div class="factory" style="width: 40%; float: left;">
              <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;" class="copy_name">Payment Slip</span>
            </div>
            <div class="no" style="width: 60%; float: right; ">

              <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
               <span style="width: 100px; display: inline-block; text-align: left;">Payment No</span>: <?php echo e($master->payment_id); ?>

              </p>
              <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
              </p>
            </div>
          </div>
        </div>
        <div class="address" style="text-transform: uppercase; font-size: 17px;">
          <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
          <p style="line-height: 16px; margin: 0; padding: 0;">
            <?php echo e($master->supplier->company_name); ?>

          </p>
          <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($master->supplier->address); ?></p>
          <br>
          <h6 style="font-weight: bold; text-align: center;">
            <span style="border-bottom: 1px solid; font-size: 20px;">Payment Details</span>
          </h6>
        </div>
      </div>

      <div class="content">
        
          <table class="table">
            <tr class="text-center text-capitalize" style="font-size: 17px; font-weight: bold;">
              <td style="width: 40px; padding: 5px;" >SL#</td>
              <td style="padding: 5px;" >Bill Date</td>
              <td style="padding: 5px;" >Invoice/Bill No</td>
              <td style="padding: 5px;" >Payment</td>
              <td style="padding: 5px;" >Deduct</td>
            </tr>
            <tbody style="border: 1px solid;" class="first_result ttt">
              <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-center align-middle" ><?php echo e(++$key); ?></td>
                  <td class="text-center align-middle" ><?php echo e($value->bill->created_at->format('F d, Y')); ?></td>
                  <td class="text-center align-middle" ><?php echo e($value->bill->invoice_no); ?></td>
                  <td class="text-right pr-3 align-middle " ><?php echo e(number_format($value->amount,2)); ?></td>
                  <td class="text-right pr-3 align-middle " ><?php echo e(number_format($value->bad_debt,2)); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <tr class="font-weight-bold" >
                <td colspan="3" class="text-right pr-3 align-middle " >Total</td>
                <td class="text-right pr-3 align-middle " ><?php echo e(number_format($master->amount,2)); ?></td>
                <td class="text-right pr-3 align-middle " ><?php echo e(number_format($master->bad_debt,2)); ?></td>
              </tr>   
            </tbody>
          </table>

          <div class="terms-condition" style="font-weight: bold; font-size: 17px;">
            <span style='font-weight: bold; border-bottom: 1px solid; font-size: 17px;'>Payment Terms:</span> <br> 
            <?php if($master->payment_type == 'bank'): ?>
              1. Payment Type: <span class="text-capitalize"><?php echo e($master->payment_type); ?></span> <br>
              2. Bank Name: <?php echo e($master->bank); ?> <br>
              3. Cheque No: <?php echo e($master->cheque_no); ?> <br>
              4. Cheque date: <?php echo e($master->cheque_date); ?> <br>
            <?php elseif($master->payment_type == 'bkash'): ?>
              1. Payment Type: <span class="text-capitalize"><?php echo e($master->payment_type); ?></span> <br>
              2. Account No: <?php echo e($master->bank); ?> <br>
              3. Transectionn ID: <?php echo e($master->cheque_no); ?> <br>
            <?php else: ?>
              1. Payment Type: <span class="text-capitalize"><?php echo e($master->payment_type); ?></span> <br>
            <?php endif; ?>              

          </div>

          

      </div>

      <div class="footer" >
        <div class="author" style="margin-top: 15px;">
          <div class="prepared" style="width: 45%; float: left;">                   
            <span class="d-block" >
              <img src="<?php echo e(asset($master->checked->signature)); ?>" alt="">
            </span>                  
            <span class="d-inline-block" style="border-top: 1px solid; font-weight: bold;">CHECKED BY</span>                
          </div>                 
          <div style="width: 55%; float: right;">                    
            <span class="d-block" >
              <img src="<?php echo e(asset($master->authorized->signature)); ?>" alt="">
            </span>                    
            <span class="d-inline-block" style="border-top: 1px solid; text-align: left; font-weight: bold;">AUTHORIZED BY</span>                     
            <span style="border-top: 1px solid; float: right; font-weight: bold; ">RECEIVED BY </span>                 
          </div>
        </div>
        <div class="footer-address" style="width: 100%; float: left;">
        <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
        <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/workshop_payment_receipt_print.blade.php ENDPATH**/ ?>