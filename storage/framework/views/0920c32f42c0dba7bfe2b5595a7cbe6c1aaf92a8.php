

<?php $__env->startSection('title', 'Check | Money Receipt'); ?>

<?php $__env->startPush('css'); ?>
    <style>
    
    /*.checked{
      position: fixed;
      left: 18%;
      top: 20px;
      z-index: 999;
    }*/

      .carousel-control-prev, .carousel-control-next{
        width: 30px; background: black;
      }

      .page{        
        max-width: 24cm;
        min-height: 37cm;
        padding: .50cm;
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
        min-height: 24cm;
        background: ;              
      }

      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 2cm;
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
      <h1><i class="fa fa-th-list"></i> Pending Money Receipt </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Money Receipt</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  
  
  <div class="slider-area">
    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">

        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
          <?php 
            $distribution = App\Model\Money_receipt_distribution::where('company_id', Auth::user()->company_id)->where('receipt_no',$data->receipt_no)->first();
          ?>
          <div class="carousel-item <?php if($key == 0): ?> active <?php endif; ?> " data-interval="10000">
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.70cm;">
                    <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                      Entry Date: <?php echo e($data->created_at->format('F d, Y')); ?> <br>
                      Receipt Date: <?php echo e(date('F d, Y', strtotime($data->receipt_date))); ?> <br>
                      <?php if(isset($distribution)): ?>
                        Updated Date: <?php echo e($data->updated_at->format('F d, Y')); ?> <br>
                      <?php endif; ?>
                    </div>

                    <div class="2nd-right text-right" style="width: 55%; float: right; ">                      
                        <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                         <span style="width: 120px; display: inline-block; font-weight: bold;">Money Receipt NO</span>: <?php echo e($data->receipt_no); ?>

                        </p>
                    </div>
                  </div>
                  <div class="address" style="text-transform: uppercase;">
                    <h6 style="line-height: 16px; margin: 0; padding: 0; ">From,</h6>
                    <h6 style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($data->factory->company_name); ?> </h6>
                    <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($data->factory->location); ?></p>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">Bill</span>
                    </h6>
                  </div>
              </div>


              <div class="content">                
                <table class="table table-bordered table-responsive">
                  <tr class="text-center text-capitalize font-weight-bold" >
                   <td  class="align-middle" style="width: 40px; padding: 5px;" >SL</td>
                    <td class="align-middle"  style="width: 180px; padding: 5px;" >Bill</td>
                    <td class="align-middle"  style="width: 100px; padding: 5px;" >Bill Amount</td>
                    <td class="align-middle" style="width: 110px; padding: 5px;" >Previous Paid Amount</td>
                    <td class="align-middle"  style="width: 100px; padding: 5px;" >Previous Due Amount</td>
                    <td class="align-middle" style="width: 110px; padding: 5px;" >Deduct</td>
                    <td style="width: 130px; padding: 5px;" >Payment Amount</td>
                    <td class="align-middle"  style="width: 130px; padding: 5px;" >Remaing Due</td>
                  </tr>
                  <tbody style="border: 1px solid;" >                      
                    <?php if(count($data->details)>0): ?>
                      <?php $__currentLoopData = $data->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                          $company_id = Auth::user()->company_id;
                          $bill = App\Model\Bill_master::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                          if (!$bill) {
                            $bill = App\Model\Old_bill::where('company_id', $company_id)->where('bill_no', $value->bill_no)->first();
                            $date = date('d-m-Y', strtotime($bill->date));
                          }else{
                            $date = date('d-m-Y', strtotime($bill->bill_date));
                          }
                          $net_due = ($bill->due_amount - ($value->amount + $value->vat_deduct + $value->bad_debt));
                        ?>

                        <tr >                  
                          <td style="width: 40px;" class="align-middle text-center" ><?php echo e(++$key); ?></td>                         
                          <td style="width: 50px;">
                            Bill: <?php echo e($value->bill_no); ?> <br>
                            Date: <?php echo e($date); ?>

                          </td>
                          <td style="width: 110px;" class="align-middle text-right pr-1" ><?php echo e(number_format($bill->grand_amount,2)); ?></td>
                          <td style="width: 130px;" class="align-middle text-right pr-1" ><?php echo e(number_format($bill->paid_amount,2)); ?></td>
                          <td style="width: 110px;" class="align-middle text-right pr-1" ><?php echo e(number_format($bill->due_amount,2)); ?></td>                          
                          <td style="width: 130px;" class="align-middle" >
                            Vat: <?php echo e(number_format($value->vat_deduct,2)); ?> <br>
                            Bad Debt: <?php echo e(number_format($value->bad_debt,2)); ?> 
                          </td>                          
                          <td style="width: 130px;" class="align-middle text-right pr-1" ><?php echo e(number_format($value->amount,2)); ?></td>
                          <td style="width: 130px;" class="align-middle text-right pr-1" ><?php echo e(number_format($net_due,2)); ?></td>
                        </tr>               
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                      <tr>
                        <td class="font-weight-bold text-center" colspan="8">Bill Empty for Advanced Bill!!!</td>
                      </tr>
                    <?php endif; ?>
                    <tr>
                        <td colspan="6" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Amount:</td>
                        <td class="text-right pr-1 font-weight-bold" ><?php echo e(number_format($data->amount,2)); ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td class="font-weight-bold text-capitalize" colspan="8">In Word: <?php echo e(NumConvert::word($data->amount)); ?> taka only.</td>
                      </tr>
                  </tbody>
                </table>

                <div class="row terms-condition ">                  
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="emoney_receipt_type" class="mb-0">Money Receipt Type:</label> <br>
                      <span class="font-weight-bold text-capitalize "><?php echo e($data->money_receipt_type); ?></span>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="epayment_type" class="mb-0">Payment Type:</label> <br>
                      <span class="font-weight-bold text-capitalize "><?php echo e($data->payment_type); ?></span>
                    </div>
                  </div>

                  <?php if($data->payment_type == 'bank'): ?> 
                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="ebank" class="mb-0">Bank Name:</label> <br>
                        <span class="font-weight-bold text-capitalize " > <?php echo e($data->bank_payment->bank_info->bank_name); ?> </span>
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_no" class="mb-0">Cheque/deposite slip no:</label> <br>
                        <span class="font-weight-bold "><?php echo e($data->bank_payment->cheque_no); ?></span>
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_date" class="mb-0">Cheque/deposite slip date:</label> <br>
                        <span class="font-weight-bold "><?php echo e(date('d-m-Y', strtotime($data->bank_payment->cheque_date))); ?></span>
                      </div>
                    </div>
                  <?php elseif($data->payment_type == 'bkash' || $data->payment_type == 'nagad' || $data->payment_type == 'rocket' ): ?>   
                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="esender_mobile" class="mb-0">Sender Mobile No:</label> <br>
                          <span class="font-weight-bold "><?php echo e($data->mobile_payment->sender_mobile); ?></span>
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="ereceiver_mobile" class="mb-0">Receiver Mobile No:</label> <br>
                          <span class="font-weight-bold "><?php echo e($data->mobile_payment->receiver_mobile); ?></span>
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="etransection_id" class="mb-0">Transection ID:</label> <br>
                          <span class="font-weight-bold text-capitalize"><?php echo e($data->mobile_payment->transection_id); ?></span>
                        </div>
                      </div>
                  <?php endif; ?>                  
                </div> 

                <div class="row">
                  <div class="col-md-12 text-right mr-2 pr-2">
                    <a href="<?php echo e(route('report_check.money_receipt_checked',$data->receipt_no)); ?>" class="btn btn-primary checked">Checked</a>
                  </div>
                </div>              
              </div>

              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">

                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span style=" font-weight: bold;" ><?php echo e($data->user->first_name); ?> <?php echo e($data->user->middle_name); ?> <?php echo e($data->user->last_name); ?></span>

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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/checked/pending_money_receipt.blade.php ENDPATH**/ ?>