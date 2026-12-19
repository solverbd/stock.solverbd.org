

<?php $__env->startSection('title', 'Report | Stock Details'); ?>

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
      <h1><i class="fa fa-th-list"></i> Stock Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.bill_report')); ?>">Stock report</a></li>
      <li class="breadcrumb-item active">Stock details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page">
      <div class="col-md-12" id="page" >

      <h2 class="text-center">
        <span style="border-bottom: 1px solid" >Solver Stock List</span>
      </h2>
      <h6 class="text-right" >Date: <?php echo e(date('F d, Y')); ?></h6>

      <table class="table table-hover table-bordered   ">
        <thead class="text-center" >       
          <th>SL#</th>              
          <th>Description</th>
          <th>Remaining Qty</th>
          <th>Repair/Damage Qty</th>   
        </thead>
        <tbody class="all_data">
          <?php
                $keys = 1;
          ?>
          <?php $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                  $company_id = Auth::user()->company_id;
                $remaining_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'opening_stock')
                            ->orWhere('purchase_type', 'local')
                            ->orWhere('purchase_type', 'foreign');
                  })->sum('countdown_qty');  

                $repair_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                      $query->where('purchase_type', 'repair_stock')
                            ->orWhere('purchase_type', 'damage_stock');
                  })->sum('countdown_qty');                 

              ?>
              
              <tr>
                <td class="text-center align-middle"><?php echo e($keys); ?></td>                
                
                <td style="width: 270px;">
                  <p style=" font-weight: bold; padding: 0; margin: 0;">
                    <?php if( $data->category_name == 'Inverter'): ?>
                      <?php echo e($data->category_name); ?><br>
                    <?php elseif($data->sub_cat_name == $data->product_name): ?>
                    <?php else: ?>
                      <?php echo e($data->sub_cat_name); ?> <br>
                    <?php endif; ?>
                  </p>                  

                  <p style="font-weight: bold; padding: 0; margin: 0;">
                    <?php if($data->name_type == 'Model'): ?>
                      Model: <?php echo e($data->product_name); ?>

                    <?php elseif($data->name_type == 'Size'): ?>
                      Size: <?php echo e($data->product_name); ?>

                    <?php elseif($data->name_type == 'Capacity'): ?>
                      Capacity: <?php echo e($data->product_name); ?>

                    <?php else: ?>
                      <?php echo e($data->product_name); ?>

                    <?php endif; ?>
                  </p>

                  <?php if( $data->category_name == 'Inverter'): ?>
                    <p style="font-weight: bold; padding: 0; margin: 0;" >Capacity: <?php echo e($data->sub_cat_name); ?> </p>
                  <?php endif; ?>

                  <?php if(strtolower($data->brand_name) != 'any'): ?>
                    <p  style=" font-weight: bold; padding: 0; margin: 0;">
                     Brand:<?php echo e($data->brand_name); ?>

                    </p>
                  <?php endif; ?>

                </td>
                
                <td class="text-center align-middle"><?php echo e(number_format($remaining_qty,2)); ?> <?php echo e($data->product_unit); ?></td>               
                <td class="text-center align-middle"><?php echo e(number_format($repair_qty,2)); ?> <?php echo e($data->product_unit); ?></td>               
                
              </tr> 
                <?php
                  $keys = $keys + 1;
                ?>
                           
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

      
      window.onafterprint = function(){                   
        window.close();          
      }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/stock_report_details.blade.php ENDPATH**/ ?>