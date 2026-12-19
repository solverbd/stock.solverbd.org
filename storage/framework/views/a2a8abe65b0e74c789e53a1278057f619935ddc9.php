

<?php $__env->startSection('title', 'Report | Repair/Damage Stock Details'); ?>

<?php $__env->startPush('css'); ?>

    <style>


      .page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .header{        
        width: 100%;
        height: 7cm;
      }

      .content{        
        width: 100%;
        height: 26cm;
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
      <h1><i class="fa fa-th-list"></i> Repair/Damage Stock Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.invoice_report')); ?>">Repair/Damage Stock report</a></li>
      <li class="breadcrumb-item active">Repair/Damage Stock details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
    <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" id="lot_no" value="<?php echo e($master->lot_no); ?>">
    <div class="page" >
      <div class="header">
        <div class="banner">
          <div style="display: block; width: 100%">
            <img src="<?php echo e(asset('/images/logo/solver_header.jpg')); ?>" alt="" height="60px" width="210px" style="float: right; margin-left: 10px;" >
            <img src="<?php echo e(asset('/images/logo/solver_logo.jpg')); ?>" alt="" height="60px" width="90px" style="float: right;">
          </div>
          <div style="display: block; float: right; width: 100%;">
            <span style="float: right; margin-right: 35px; font-size: 17px; color: #7f00ffad;">Technology solution</span>
          </div>
        </div>
        <div class="2nd" style="width: 100%; height: 1cm;">
          <div class="2nd-left" style="width: 50%; float: left; font-weight: bold;">
            Date: <?php echo e(date('F d, Y')); ?>

          </div>

          <div class="2nd-right" style="width: 50%; float: right; text-align: right;">
            <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold;">LOT NO: <?php echo e($master->lot_no); ?></p>           
          </div>
        </div>

        <div style="width: 100%;">
          <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px; text-transform: uppercase;">Factory: <?php echo e($master->factory->company_name); ?></p>
          <div class="address" style="text-transform: uppercase; width: 50%; float: left;">   
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 115px; display: inline-block;">Stock in Date</span> 
              <span>: <?php echo e($master->in_stock_date); ?> </span>
            </p>
            <br>
            
          </div>          

          <h6 style="font-weight: bold; text-align: center;">
              <span style="border-bottom: 1px solid;">Repair/Damage Stock</span>
          </h6>
        </div>
          
      </div>

      <div class="content">
        
          <table class="table">
            <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
              <td style="width: 40px; padding: 5px;">SL#</td>
              <td style="padding: 5px;">Description</td>
              <td style="width: 100px; padding: 5px;">Quantity</td>
            </tr>
            <tbody style="border: 1px solid;">
              <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                     
                <tr class="text-center">                  
                  <td style="width: 40px;" class="align-middle"><?php echo e($key+1); ?></td>
                  <td class="text-left ">
                   <?php if( $data->product->sub_category->category->category_name == 'Inverter'): ?>
                            <?php echo e($data->product->sub_category->category->category_name); ?><br>
                      <?php else: ?>
                        <?php echo e($data->product->sub_category->sub_cat_name); ?>

                      <?php endif; ?>
                    </p>
                      <p style="font-size: 14px; font-weight: bold;">
                      <?php if($data->product->name_type == 'Model'): ?>
                        Model: <?php echo e($data->product->product_name); ?>

                      <?php elseif($data->product->name_type == 'Size'): ?>
                        Size: <?php echo e($data->product->product_name); ?>

                      <?php elseif($data->product->name_type == 'Capacity'): ?>
                        Capacity: <?php echo e($data->product->product_name); ?>

                      <?php else: ?>
                        <?php echo e($data->product->product_name); ?>

                      <?php endif; ?>
                    </p>
                    
                    <p  style="font-size: 14px; font-weight: bold;">
                      <?php echo $data->product->description; ?>

                    </p>
                    
                    <?php if(strtolower($data->product->brand->brand_name) != 'any'): ?>
                    <p  style="font-size: 11px;">
                      Brand: <?php echo e($data->product->brand->brand_name); ?>

                    </p>
                    <?php endif; ?>
                    
                  </td>
                  <td style="width: 100px;"  class="align-middle"  ><?php echo e($data->qty); ?> <?php echo e($data->product->product_unit); ?></td>
                </tr>                 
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
      var token = $('#token').val();

      jQuery(document).bind("keyup keydown", function(e){
          if(e.ctrlKey && e.keyCode == 80){
            alert('Please click print button for print');
            return false;
          }
      });

      $(".page").show();
      window.print();

      
      window.onafterprint = function(){
        var lot_no = $('#lot_no').val();
        $.ajax({
          type:'post',
          url:"<?php echo e(route('report.print_purchase_count')); ?>",
          data:{
            'lot_no':lot_no, '_token':token,
          },
          success:function(result){
            
            window.close();
          },
          
        });
          
      }

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/repair_stock_details.blade.php ENDPATH**/ ?>