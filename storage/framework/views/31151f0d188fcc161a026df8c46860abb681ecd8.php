

<?php $__env->startSection('title', 'Check | Workshop Payment'); ?>

<?php $__env->startPush('css'); ?>
    <style>
    
    .checked{
      position: fixed;
      right: 10%;
      top: 20px;
      z-index: 999;
    }

    .carousel-control-prev, .carousel-control-next{
      width: 50px; background: black;
    }

      .page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 7.5cm;
      }

      .content{        
        width: 100%;
        height: 24cm;
        background: ;              
      }

      .footer{        
        width: 100%;
        height: 2cm;           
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
    </style>


<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Pending Workshop Payment </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Workshop Payment</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  
  
  <div class="slider-area">
    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">

        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>        

          <div class="carousel-item <?php if($key == 0): ?> active <?php endif; ?> " data-interval="10000"> 
            <a href="<?php echo e(route('report_check.workshop-payment-checked',$data->payment_id)); ?>" class="btn btn-sm btn-primary checked">Checked</a>
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.50cm;">
                    <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                      Payment Date: <?php echo e(date('d F, Y', strtotime($data->payment_date))); ?>

                      <br>
                      Entry Date: <?php echo e($data->created_at->format('d F, Y')); ?>

                    </div>

                    <div class="2nd-right text-right font-weight-bold" style="width: 55%; float: right;">
                      Payment No: <?php echo e($data->payment_id); ?>

                    </div>
                  </div>
                  <div class="address" style="text-transform: uppercase;">
                    <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                    <h6 style="line-height: 16px; margin: 0; padding: 0;"><?php echo e(ucwords(strtolower($data->supplier->company_name))); ?> </h6>
                    <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e(ucwords(strtolower($data->supplier->address))); ?></p>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">Bill</span>
                    </h6>
                  </div>
              </div>


              <div class="content">                
                  <table class="table table-bordered">
                    <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                      <td style="width: 40px; padding: 5px;" >SL#</td>
                      <td style="padding: 5px;" >Bill NO</td>
                      <td style="width: 100px; padding: 5px;" >Bill Date</td>
                      <td style="width: 100px; padding: 5px;" >Bill Amount</td>
                      <td style="width: 100px; padding: 5px;" >Previous Paid</td>
                      <td style="width: 110px; padding: 5px;" >Due Amount</td>
                      <td style="width: 130px; padding: 5px;" >Payment Amount</td>
                      <td style="width: 130px; padding: 5px;" >Deduct</td>
                      <td style="width: 130px; padding: 5px;" >Current Due</td>
                    </tr>
                    <tbody style="border: 1px solid;" > 
                      <?php $__currentLoopData = $data->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                        <tr class="text-center">                  
                          <td style="width: 40px;" class="align-middle" ><?php echo e(++$key); ?></td>
                          <td style="width: 50px;" class="align-middle"><?php echo e($value->workshop_bill_no); ?></td>
                          <td style="width: 50px;" class="align-middle" ><?php echo e(date('d F,Y')); ?></td>
                          <td style="width: 110px;" class="align-middle" ><?php echo e(number_format($value->bill->net_amount,2)); ?></td>
                          <td style="width: 110px;" class="align-middle" ><?php echo e(number_format($value->bill->paid_amount,2)); ?></td>
                          <td style="width: 130px;" class="align-middle" ><?php echo e(number_format($value->bill->due_amount,2)); ?></td>
                          <td style="width: 130px;" class="align-middle" ><?php echo e(number_format($value->amount,2)); ?></td>
                          <td style="width: 130px;" class="align-middle" ><?php echo e(number_format($value->bad_debt,2)); ?></td>
                          <td style="width: 130px;" class="align-middle" ><?php echo e(number_format(($value->bill->due_amount-($value->bad_debt+$value->amount)),2)); ?></td>
                        </tr>               
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                          <td colspan="6" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Amount:</td>
                          <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($data->amount,2)); ?></td>
                          <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($data->bad_debt,2)); ?></td>
                          <td style="text-align-last: center; font-weight: bold;" ></td>
                        </tr>
                        <tr>
                          <td class="font-weight-bold text-capitalize" colspan="9">In Word: <?php echo e(NumConvert::word($data->amount)); ?></td>
                        </tr>
                    </tbody>
                  </table>
                  <div class="terms-condition font-weight-bold ">
                      
                    <?php if($data->payment_type == 'bank'): ?>
                      Payment Type: <span class="text-capitalize"><?php echo e($data->payment_type); ?></span> <br>
                      Bank: <?php echo e($data->bank->bank_name); ?> <br>
                      Cheque No: <?php echo e($data->cheque_no); ?> <br>
                      Cheque date: <?php echo e($data->cheque_date); ?> <br>
                    <?php elseif($data->payment_type == 'bkash'): ?>
                      Payment Type: <span class="text-capitalize"><?php echo e($data->payment_type); ?></span> <br>
                      Account No: <?php echo e($data->bank->bank_name); ?> <br>
                      Transectionn ID: <?php echo e($data->cheque_no); ?> <br>
                    <?php else: ?>
                      Payment Type: <span class="text-capitalize"><?php echo e($data->payment_type); ?></span> <br>
                    <?php endif; ?> 
                  </div>
              </div>

              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">

                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span style=" font-weight: bold;" ><?php echo e($data->user->first_name); ?> <?php echo e($data->user->last_name); ?></span>

                  </div>
                  
                  <div style="width: 55%; float: right;">
                  
                    <span style="border-top: 1px solid; text-align: left; font-weight: bold;">  </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">CHECKED BY </span>                  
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
      <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/checked/pending_workshop_payment.blade.php ENDPATH**/ ?>