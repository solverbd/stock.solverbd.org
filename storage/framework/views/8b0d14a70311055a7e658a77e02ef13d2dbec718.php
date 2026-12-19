

<?php $__env->startSection('title', 'Check | Pending Workshop Bill'); ?>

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
      <h1><i class="fa fa-th-list"></i> Pending Workshop Bill </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Workshop Bill</li>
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
            <a href="<?php echo e(route('report_check.workshop-bill-checked',$data->workshop_bill_no)); ?>" class="btn btn-sm btn-primary checked">Checked</a>
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.50cm;">
                    <div class="2nd-left" style="width: 40%; float: left; font-weight: bold;">
                     Bill Date: <?php echo e(date('F d, Y', strtotime($data->invoice_date))); ?> <br>
                     Entry Date: <?php echo e($data->created_at->format('F d, Y')); ?> <br>
                    </div>

                    <div class="2nd-right" style="width: 60%; float: right;">
                      <div class="no" style="width: 100%; float: right; ">                        
                        <p class="text-right"  style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                          <span style="width:; display: inline-block; font-weight: bold;">Invoice/Bill No</span>: <?php echo e($data->invoice_no); ?>

                        </p>                        
                      </div>
                    </div>
                  </div>
                  <div class="address" style="text-transform: uppercase;">
                    <h6 style="line-height: 16px; margin: 0; padding: 0; ">From,</h6>
                    <h6 style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($data->supplier->company_name); ?> </h6>
                    <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($data->supplier->address); ?></p>
                    <br>
                    <?php if(isset($data->car)): ?>
                      <h6>Car: <?php echo e($data->car->car_no); ?> - <?php echo e($data->car->car_name); ?></h6>
                    <?php endif; ?>
                    <?php if(isset($data->requisition)): ?> {
                      <h6>Requisition No: <?php echo e($data->requisition->req_id); ?></h6>  
                    <?php endif; ?>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">Workshop Bill</span>
                    </h6>
                  </div>
              </div>

              <div class="content">                
                  <table class="table table-bordered">
                    <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                      <td style="width: 40px; padding: 5px;" >SL#</td>
                      <td style="padding: 5px;" >Description</td>
                      <td style="width: 100px; padding: 5px;" >Quantity</td>
                      <td style="width: 100px; padding: 5px;" >Unit Cost</td>
                      <td style="width: 100px; padding: 5px;" >Total Cost</td>
                    </tr>
                    <tbody style="border: 1px solid;" >                      
                      <?php if(count($data->details)>0): ?>
                        <?php $__currentLoopData = $data->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                          <tr class="text-center">                  
                            <td style="width: 40px;" class="align-middle" ><?php echo e($key+1); ?></td>
                            <td class="text-left ">
                              <?php echo e($value->description); ?>

                            </td>
                            <td style="width: 50px;" class="align-middle" ><?php echo e($value->qty); ?></td>
                            <td style="width: 50px;" class="align-middle text-right mr-2" ><?php echo e(number_format($value->unit_cost,2)); ?></td>
                            <td style="width: 50px;" class="align-middle text-right mr-2" ><?php echo e(number_format($value->total_cost,2)); ?></td>
                          </tr>               
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <?php else: ?>
                        <?php $__currentLoopData = $data->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                          <tr class="text-center">                  
                            <td style="width: 40px;" class="align-middle" ><?php echo e($key+1); ?></td>
                            <td class="text-left ">
                              <?php if( $value->product->category_name == 'Inverter'): ?>
                                <?php echo e($value->product->category_name); ?><br> Capacity: <?php echo e($value->product->sub_cat_name); ?> </br>                         
                              <?php elseif($value->product->sub_cat_name == $value->product->product_name): ?>                      
                              <?php else: ?>
                                <?php echo e($value->product->sub_cat_name); ?><br>
                              <?php endif; ?>           
                    
                              <?php if( $value->product->name_type == 'Model'): ?>
                               Model: <?php echo e($value->product->product_name); ?>

                              <?php elseif( $value->product->name_type == 'Size'): ?>
                               Size: <?php echo e($value->product->product_name); ?>

                              <?php elseif( $value->product->name_type == 'Capacity'): ?>
                               Capacity: <?php echo e($value->product->product_name); ?>

                              <?php else: ?>
                                <?php echo e($value->product->product_name); ?>

                              <?php endif; ?>
                             <br>Brand: <?php echo e($value->product->brand_name); ?>

                            </td>
                            <td style="width: 50px;" class="align-middle" ><?php echo e($value->qty); ?></td>
                            <td style="width: 50px;" class="align-middle text-right mr-2" ><?php echo e(number_format($value->unit_cost,2)); ?></td>
                            <td style="width: 50px;" class="align-middle text-right mr-2" ><?php echo e(number_format($value->total_cost,2)); ?></td>
                          </tr>               
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <?php endif; ?>                      
                      <tr>
                        <td colspan="4" class="font-weight-bold text-right mr-2">Sub Total</td>
                        <td class="font-weight-bold text-right mr-2" ><?php echo e(number_format($data->sub_total,2)); ?></td>
                      </tr>
                      <tr>
                        <td colspan="4" class="font-weight-bold text-right mr-2" >(-) Discount</td>
                        <td class="font-weight-bold text-right mr-2" ><?php echo e(number_format($data->discount,2)); ?></td>
                      </tr>
                      <tr>
                        <td colspan="4" class="font-weight-bold text-right mr-2" >Net Amount</td>
                        <td class="font-weight-bold text-right mr-2" ><?php echo e(number_format($data->net_amount,2)); ?></td>
                      </tr>
                    </tbody>
                    
                  </table>                 
                    <h6>Note: <?php echo e($data->note); ?></h6>
              </div>
             

              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">

                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span style=" font-weight: bold;" ><?php echo e($data->user->first_name); ?> <?php echo e($data->user->middle_name); ?><?php echo e($data->user->last_name); ?></span>

                  </div>
                  
                  <div style="width: 55%; float: right;">
                  
                    <span style="border-top: 1px solid; text-align: left; font-weight: bold;"> CHECKED BY </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">Received BY </span>                  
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/checked/pending_workshop_bill.blade.php ENDPATH**/ ?>