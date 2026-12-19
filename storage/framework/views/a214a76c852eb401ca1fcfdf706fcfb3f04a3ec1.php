

<?php $__env->startSection('title', 'Report | Manual Serial Print'); ?>

<?php $__env->startPush('css'); ?>
  
  <style>
    .page{        
      width: 21cm;
      height: 37cm;
      padding: .50cm;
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
      <h1><i class="fa fa-th-list"></i> Manual Serial Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Manual Serial Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="page">
    <div class="col-md-12" id="page" >
      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Manual Serial Generate Report</span>
      </h2>
      <h6 class="text-right" >Date: <?php echo e(date('F d, Y')); ?></h6>
      <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>       
        <?php
          $lotProducts = App\Model\Product_serial::with('product_detail')->where('company_id',$product->company_id)->where('product_id',$product->product_id)->where('serial_type','manual')->where('product_sl','<>','S0')->where('qty','>',0)->groupBy('lot_no')->get();
        ?>  
        <table class="table ">
          <thead>
            <th colspan="4" style="padding: 3px">
              <?php if($product->product_detail->category_name == 'Inverter'): ?>
                <?php echo e($product->product_detail->category_name); ?><br>
                Capacity: <?php echo e($product->product_detail->sub_cat_name); ?><br>
              <?php elseif($product->product_detail->product_name <> $product->product_detail->sub_cat_name): ?>
                <?php echo e($product->product_detail->sub_cat_name); ?> <br>
              <?php endif; ?>                

              <?php if($product->product_detail->name_type == 'Model'): ?>
                Model: <?php echo e($product->product_detail->product_name); ?>

              <?php elseif($product->product_detail->name_type == 'Size'): ?>
                Size: <?php echo e($product->product_detail->product_name); ?>

              <?php elseif($product->product_detail->name_type == 'Capacity'): ?>
                Capacity: <?php echo e($product->product_detail->product_name); ?>

              <?php else: ?>
                <?php echo e($product->product_detail->product_name); ?>

              <?php endif; ?>                  
              <br>
              Brand: <?php echo e($product->product_detail->brand_name); ?>

            </th>
          </thead>
          <thead class="text-center" >
            <th style="padding: 3px" >SL</th>          
            <th style="padding: 3px" >Lot No</th>  
            <th style="padding: 3px" >Qty</th>
            <th style="padding: 3px" >Serial</th>
          </thead>
          <tbody class="all_data">  
            <?php $__currentLoopData = $lotProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$lproduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>          
              <?php
                $serials = App\Model\Product_serial::where('company_id',$lproduct->company_id)->where('product_id',$lproduct->product_id)->where('serial_type','manual')->where('lot_no',$lproduct->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->get();
                $total = App\Model\Product_serial::where('company_id',$lproduct->company_id)->where('product_id',$lproduct->product_id)->where('serial_type','manual')->where('lot_no',$lproduct->lot_no)->where('product_sl','<>','S0')->where('qty','>',0)->sum('qty');
              ?>                  
              <tr>                      
                <td style="padding: 3px" ><?php echo e(++$key); ?></td>
                <td style="padding: 3px" ><?php echo e($lproduct->lot_no); ?></td>     
                <td style="padding: 3px" ><?php echo e(number_format($total,2)); ?></td>
                <td style="padding: 3px" >                
                  <?php $__currentLoopData = $serials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$serial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    " <?php echo e($serial->product_sl); ?> ", &nbsp; 
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>           
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
          </tbody>
        </table>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/manual_serial_print.blade.php ENDPATH**/ ?>