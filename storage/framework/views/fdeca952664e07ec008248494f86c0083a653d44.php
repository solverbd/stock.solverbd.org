

<?php $__env->startSection('title', 'Sales Report'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      /*.page{        
        width: 21cm;
        height: 37cm;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }*/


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
        <span style="border-bottom: 1px solid" >Sales Report</span>
      </h2>
      <h6 class="" ><span>Reprot From <?php echo e(date('d-m-Y', strtotime($from_date))); ?> to <?php echo e(date('d-m-Y', strtotime($to_date))); ?></span><span class="float-right" >Reprot Date: <?php echo e(date('F d, Y')); ?></span></h6>

      <table class="table table-hover table-bordered " id="billTable">
        <thead class="text-center bg-primary" >                 
            <th class="align-middle" style="width: 15px;" >SL#</th>
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Remaing Qty</th>
            <th class="align-middle" >Sell Qty</th>                        
            <th class="align-middle" >Purchase Amount</th>                    
            <th class="align-middle" >Sell Amount</th>                    
            <th class="align-middle" >Profit Amount</th>                    
            
          
        </thead>
        <tbody class="all_data">

          <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php                         

              $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

              $purchase_amount = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
              $total_profit = $total_sale - $purchase_amount;

              $purchase_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
              $sell_return_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');

	           $net_purchase += $purchase_qty; 
			   $net_remaining +=  $remaining_qty;
			   $net_sell_qty +=  $sell_qty-$sell_return_qty;
			   $net_purchase_amount +=  $purchase_amount;
			   $net_sell_amount +=  $total_sale;
			   $net_profit +=  $total_profit;

            ?>

            <tr>                      
              <td class="text-center" ><?php echo e(++$key); ?></td>
              <td>

                <p style=" font-weight: bold;">
                  <?php if($data->product_view->category_name == 'Inverter'): ?>
                        <?php echo e($data->product_view->category_name); ?><br>
                  <?php elseif($data->product_view->product_name == $data->product_view->sub_cat_name): ?>
                    <?php echo e($data->product_view->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->product_view->sub_cat_name); ?> <br>
                  <?php endif; ?>
                </p>

                <?php if(strtolower($data->product_view->brand_name) != 'any'): ?>
                  <p  style=" font-weight: bold;">
                    Brand: <?php echo e($data->product_view->brand_name); ?>

                  </p>
                <?php endif; ?>

                <p style="font-weight: bold;">
                  <?php if($data->product_view->name_type == 'Model'): ?>
                    Model: <?php echo e($data->product_view->product_name); ?>

                  <?php elseif($data->product_view->name_type == 'Size'): ?>
                    Size: <?php echo e($data->product_view->product_name); ?>

                  <?php elseif($data->product_view->name_type == 'Capacity'): ?>
                    Capacity: <?php echo e($data->product_view->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->product_view->product_name); ?>

                  <?php endif; ?>
                </p>
                <?php if($data->product_view->category_name == 'Inverter'): ?>
                  <p style="font-weight: bold;">
                    Capacity: <?php echo e($data->product_view->sub_cat_name); ?>

                  </p>
                <?php endif; ?>
              </td>
              <td><?php echo e(number_format($purchase_qty - $return_qty)); ?></td>
              <td><?php echo e(number_format($remaining_qty)); ?></td>
              <td><?php echo e(number_format($sell_qty-$sell_return_qty)); ?></td>
              <td><?php echo e(number_format($purchase_amount,2)); ?></td>
              <td><?php echo e(number_format($total_sale,2)); ?></td>
              <td><?php echo e(number_format($total_profit,2)); ?></td>
              
              

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <tr class="font-weight-bold">
          	<td colspan="2">Total</td>
            <td ><?php echo e($net_purchase); ?></td>
            <td><?php echo e($net_remaining); ?></td>
            <td><?php echo e($net_sell_qty); ?></td>
            <td><?php echo e(number_format($net_purchase_amount,2)); ?></td>
            <td><?php echo e(number_format($net_sell_amount,2)); ?></td>
            <td><?php echo e(number_format($net_profit,2)); ?></td>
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

      
       window.onafterprint = function(){                   
        window.close();          
       }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/product_sales_report_print.blade.php ENDPATH**/ ?>