

<?php $__env->startSection('title', 'Approve | Overtime Payment'); ?>

<?php $__env->startPush('css'); ?>
    <style>
        .carousel-control-prev, .carousel-control-next{
            width: 25px; background: black;
        }

        .page{        
            max-width: 24cm;
            height: 37cm;
            padding: .50cm;
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
            margin-left: auto;
            margin-right: auto;    
        }

        .header{        
            width: 100%;
            height: 5.2cm;
        }

        .content{        
            width: 100%;
            height: 25cm;
            background: ;              
        }

        .footer{        
            width: 100%;
            height: 2cm;           
        }

        .banner{
            width: 100%;
            border-bottom: 1px solid;
            height: 1.8cm;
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
    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Pending Overtime Payment </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Overtime Payment</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="slider-area">    
    <div id="paymentSlideControl" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="carousel-item <?php if($key == 0): ?> active <?php endif; ?> " data-interval="10000">             
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="60px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                    <div style="display: block; float: right; width: 100%;">
                     
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.70cm;">
                    <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                      Payment Date: <?php echo e(date('F d, Y', strtotime($payment->payment_date))); ?>

                      <br>
                      Payment Entry Date: <?php echo e($payment->created_at->format('F d, Y')); ?> <br>                      
                    </div>
                    <div class="2nd-right" style="width: 55%; float: right; text-align: right;">                      
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 130px; display: inline-block; font-weight: bold;">Payment ID</span>: <?php echo e($payment->payment_id); ?>

                      </p>
                    </div>
                  </div>
                  <div class="address" >
                    <h6 class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
                    <h6  class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($payment->driver->first_name); ?> <?php echo e($payment->driver->last_name); ?> </h6>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">Overtime Payment</span>
                    </h6>
                  </div>
              </div>

              <div class="content">                
                <table class="table table-bordered table-hover">
                  <tr class="text-center text-capitalize font-weight-bold" >
                   <td  class="align-middle px-1">SL#</td>
                    <td class="align-middle px-1"  >Schedule</td>
                    <td class="align-middle px-1" >Overtime Amount</td>
                    <td class="align-middle px-1"  >Payment Amount</td>
                  </tr>
                  <tbody style="border: 1px solid;" > 
                    <?php $__currentLoopData = $payment->payment_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyt=>$detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center align-middle"><?php echo e(++$keyt); ?></td>
                        <td class="pl-1 align-middle">
                            Schedule ID: <?php echo e($detail->schedule_id); ?> <br>
                            Schedule Date: <?php echo e(date('M d, Y', strtotime($detail->schedule_date))); ?>                            
                        </td>
                        <td class="text-right pr-1 align-middle" ><?php echo e(number_format($detail->total_overtime_amount,2)); ?></td>
                        <td class="text-right pr-1 align-middle" ><?php echo e(number_format($detail->overtime_amount,2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td colspan="3" style="padding-right: 5px; text-align: right; font-weight: bold;">Total:</td>
                        <td class="text-right pr-1 font-weight-bold" ><?php echo e(number_format($payment->payment_amount,2)); ?></td>
                      </tr>
                      <tr>
                        <td class="font-weight-bold text-capitalize pl-1" colspan="4">In Word: <?php echo e(NumConvert::word($payment->payment_amount)); ?> taka only.</td>
                      </tr>
                  </tbody>
                </table>

                <div class="row terms-condition font-weight-bold "> 
                  <div class="col-md-2">
                    <div class="form-group">
                      <label for="emoney_receipt_type" class="mb-0">Payment Method:</label> <br>
                      <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($payment->payment_method); ?>" readonly="true" />
                    </div>
                  </div>

                  <?php if($payment->payment_method == 'bank'): ?> 
                    <div class="col-md-5 ebank_sec">
                      <div class="form-gorup">
                        <label for="ebank" class="mb-0">Bank account:</label> <br>
                        <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($payment->bank_payment->bank_account->bank_name); ?>; <?php echo e($payment->bank_payment->bank_account->account_name); ?>; <?php echo e($payment->bank_payment->bank_account->account_no); ?> " readonly="true">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_no" class="mb-0">Transection ID:</label> <br>
                        <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($payment->bank_payment->transection_id); ?>" readonly="true">
                      </div>
                    </div>
                <?php elseif($payment->payment_method == 'bkash' || $payment->payment_method == 'nagad' || $payment->payment_method == 'rocket' ): ?>   
                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="esender_mobile" class="mb-0">Sender Mobile No:</label> <br>
                          <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($payment->mobile_payment->account->account_no); ?>" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="ereceiver_mobile" class="mb-0">Receiver Mobile No:</label> <br>
                          <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($payment->mobile_payment->receiver_mobile); ?>" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="etransection_id" class="mb-0">Transection ID:</label> <br>
                          <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($payment->mobile_payment->transection_id); ?>" readonly="true" />
                        </div>
                      </div>
                  <?php endif; ?>    
                </div>
                <a href="<?php echo e(route('report_approve.overtime-payment-approve',$payment->payment_id)); ?>" class="btn btn-sm btn-primary checked float-right mr-5 mt-2">Approve</a>                
              </div>



              <div class="footer">

                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">Prepared BY </span><br>
                    <span style=" font-weight: bold;" ><?php echo e($payment->prepared->first_name); ?> <?php echo e($payment->prepared->last_name); ?></span>
                  </div>
                  
                  <div style="width: 55%; float: right;">                  
                    <span style="border-top: 1px solid; text-align: left; font-weight: bold;">  </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">APPROVE BY </span>                  
                  </div>
                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <a class="carousel-control-prev" href="#paymentSlideControl" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#paymentSlideControl" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  <script>    
    var token = $('#token').val();
    $('.carousel').carousel({
      interval: false,
    });
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/approve/pending_overtime_payment.blade.php ENDPATH**/ ?>