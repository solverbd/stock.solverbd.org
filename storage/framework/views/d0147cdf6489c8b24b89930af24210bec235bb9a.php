

<?php $__env->startSection('title', 'Report | Month Wise Spare Parts Report Print'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      .page{        
        /*width: 21cm;
        height: 37cm;*/
        padding-left: 1cm;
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
      <h1><i class="fa fa-th-list"></i> Month Wise Spare Parts Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.bill_report')); ?>">Stock report</a></li>
      <li class="breadcrumb-item active">Month Wise Spare Parts Report Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
      
      $net_total_qty = 0;
      $net_total_purchase = 0;
      $net_total_sale = 0;
      $net_total_profit = 0;
      $net_avg_pur_price = 0;
      $net_avg_sell_price = 0;
      $net_avg_profit = 0;
    ?>

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Product Wise Spare Parts Sales Report</span>
        </h2>
        <h6 class="text-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></h6>

        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center px-0" >SL#</th>              
            <th class="align-middle text-center px-0" >Product</th>
            <th class="align-middle text-center px-0" >Total Qty</th>
            <th class="align-middle text-center px-0" >Total Purchase</th>   
            <th class="align-middle text-center px-0" >Total Sale</th> 
            <th class="align-middle text-center px-0" >Total Profit</th>  
            <th class="align-middle text-center px-0" >Avg.Purchase Price</th>   
            <th class="align-middle text-center px-0" >Avg. Sell Price</th>   
            <th class="align-middle text-center px-0" >Avg. Profit</th>    
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ky=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


              <?php
                $check = App\Model\Product_sale_view::with('product')->where('company_id', $company_id)->where('bill_type', 'new_bill')->where('product_id',$data->product_id)->whereBetween('created_at', [$from_date, $to_date])->first();
                $key = 0;
              ?>

              <?php if($check): ?>

                <?php
                  $total_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('qty');              

                ?>

                <?php if($total_qty >0): ?>

                  <?php

                    $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('total_actual_price');

                    $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type', 'new_bill')->whereBetween('created_at', [$from_date, $to_date])->where('product_id',$check->product_id)->sum('total_sell_price');

                    $average_purchase_price = ($total_purchase / $total_qty);
                    $average_sale_price = ($total_sale / $total_qty);
                    $average_profit = $average_sale_price - $average_purchase_price;
                    $total_profit = $total_sale - $total_purchase;

                    $net_total_qty += $total_qty;
                    $net_total_purchase += $total_purchase;
                    $net_total_sale += $total_sale;
                    $net_total_profit += $total_profit;
                    $net_avg_pur_price += $average_purchase_price;
                    $net_avg_sell_price += $average_sale_price;
                    $net_avg_profit += $total_profit;
                  ?>

                  <tr>
                      <td class="text-center px-0"><?php echo e(++$key); ?></td>
                      <td class="px-0" >
                        <p style=" font-weight: bold;">
                          <?php if( $check->product_view->category_name == 'Inverter'): ?>
                                <?php echo e($check->product_view->category_name); ?><br>

                          <?php elseif($check->product_view->sub_cat_name == $check->product_view->product_name): ?>

                          <?php else: ?>
                            <?php echo e($check->product_view->sub_cat_name); ?> <br>
                          <?php endif; ?>
                        </p>                  

                        <p style="font-weight: bold;">
                          <?php if($check->product_view->name_type == 'Model'): ?>
                            Model: <?php echo e($check->product->product_name); ?>

                          <?php elseif($check->product_view->name_type == 'Size'): ?>
                            Size: <?php echo e($check->product_view->product_name); ?>

                          <?php elseif($check->product->name_type == 'Capacity'): ?>
                            Capacity: <?php echo e($check->product_view->product_name); ?>

                          <?php else: ?>
                            <?php echo e($check->product_view->product_name); ?>

                          <?php endif; ?>
                        </p>

                        <?php if( $check->product_view->category_name == 'Inverter'): ?>
                          <p style="font-weight: bold;" >Capacity: <?php echo e($check->product_view->sub_cat_name); ?> </p>
                        <?php endif; ?>

                        <?php if(strtolower($check->product->brand->brand_name) != 'any'): ?>
                          <p  style=" font-weight: bold;">
                           Brand:<?php echo e($check->product_view->brand_name); ?>

                          </p>
                        <?php endif; ?>
                      </td>
                      <td class="text-right px-0" ><?php echo e(number_format($total_qty,2)); ?></td>
                      <td class="text-right px-0" ><?php echo e(number_format($total_purchase,2)); ?></td>
                      <td class="text-right px-0" ><?php echo e(number_format($total_sale,2)); ?></td>
                      <td class="text-right px-0" ><?php echo e(number_format($total_profit,2)); ?></td>
                      <td  class="text-right px-0" ><?php echo e(number_format($average_purchase_price,2)); ?></td>
                      <td  class="text-right px-0" ><?php echo e(number_format($average_sale_price,2)); ?></td>
                      <td  class="text-right px-0" ><?php echo e(number_format($average_profit,2)); ?></td>                               
                  </tr>
                <?php endif; ?>

              <?php endif; ?> 

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <tr class="font-weight-bold" >
              <td colspan="2" class="px-0" >Net Total</td>
              <td class="text-right px-0" ><?php echo e(number_format($net_total_qty,2)); ?> </td>              
              <td class="text-right px-0" ><?php echo e(number_format($net_total_purchase,2)); ?> </td>              
              <td class="text-right px-0" ><?php echo e(number_format($net_total_sale,2)); ?> </td>              
              <td class="text-right px-0" ><?php echo e(number_format($net_total_profit,2)); ?> </td>

              <td class="text-right px-0" ><?php echo e(number_format($net_avg_pur_price,2)); ?> </td>              
              <td class="text-right px-0" ><?php echo e(number_format($net_avg_sell_price,2)); ?> </td>              
              <td class="text-right px-0" ><?php echo e(number_format($net_avg_profit,2)); ?> </td>              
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

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/profit_product_wise_print.blade.php ENDPATH**/ ?>