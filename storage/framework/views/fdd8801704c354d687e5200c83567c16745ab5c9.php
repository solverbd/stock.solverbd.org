

<?php $__env->startSection('title', 'Report | Stock Details'); ?>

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
          padding: 1.50cm;
          border: initial;
          border-radius: initial;
          width: initial;
          min-height: initial;
          box-shadow: initial;
          background: initial;
          page-break-before: always;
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
          <span style="border-bottom: 1px solid" >Warranty Purpose Challan Report</span><br>
          <span style="border-bottom: 1px solid" >Report From <?php echo e(date('F d, Y', strtotime($from_date))); ?> to <?php echo e(date('F d, Y', strtotime($to_date))); ?></span>
        </h2>
        <h6 class="text-right" >Print Date: <?php echo e(date('F d, Y')); ?></h6>
        <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
          <?php
             $bills =  App\Model\Bill_master::with('challan')->where('company_id', $company_id)->where('supplier_id', $supplier_id)->where(function($bill)
            // $bills =  App\Model\Bill_master::with('challan')->where('company_id', $company_id)->where(function($bill)
              {
                $bill->orwhere('bill_type', 'warranty_purpose_bill')
                ->orwhere('bill_type', 'repair_warranty_purpose_bill')
                ->orwhere('bill_type', 'warranty_purpose_replacement');
                })->whereBetween('bill_date', [$from_date, $to_date])->where('product_delivery','office')->where('customer_id', $value->customer_id)->latest()->get();
              //})->whereBetween('bill_date', [$from_date, $to_date])->where('customer_id', $value->customer_id)->latest()->get();
            $challan_purchase = 0;
          ?>
          <table class="table table-hover table-bordered mb-4 table-striped" >
          <thead class="bg-info" >                   
            <th class="font-weight-bold text-capitalize" colspan="6" ><?php echo e(strtolower($value->factory->company_name)); ?> (<?php echo e($value->factory->location); ?>)</th> 
          </thead>
          <tr class="bg-primary" >                   
            <th class="text-center align-middle" >Challan</th>
            <th class="text-center align-middle" >SL#</th>
            <th class="text-center align-middle" >Product</th>
            <th class="text-center align-middle" >Qty</th>
            <th class="text-center align-middle" >Purchase Price</th>
            <th class="text-center align-middle" >Invoice</th>  
          </tr>
          
          
          <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
            <?php
              $details = App\Model\Bill_detail::with('product_detail')->where('company_id', $company_id)->where('bill_no', $value->bill_no)->get();           
              $net_purchase = 0;
            ?>
            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyd => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <?php
              if ($value->bill_type == 'repair_warranty_purpose_bill') {
                $requ = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no', $value->req_no)->where('product_id', $data->product_id)->first();
                $purchase_price = $requ->total_price;
              }else{
                $purchase_price = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->sum('total_actual_price');
              }
              

              $incoices = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no', $data->bill_no)->where('product_id', $data->product_id)->groupBy('lot_no')->select('lot_no','supplier_invoice')->get();
              ?>
              <tr>
                <?php if($keyd == 0): ?> 
                  <td rowspan="<?php echo e(count($details)); ?>" class="align-middle">
                    Challan No:<?php echo e($value->challan->challan_no); ?> <br> Challan Date: <?php echo e($value->challan->challan_date); ?>

                    <br> <span class="text-capitalize" ><?php echo e(str_replace('_', ' ', $value->bill_type)); ?></span>
                  </td>
                <?php endif; ?>
                <td><?php echo e(++$keyd); ?></td>
                <td>
                  <?php if($data->product_detail->category_name == 'Inverter'): ?> 
                    <?php echo e($data->product_detail->category_name); ?><br>
                    Capacity: <?php echo e($data->product_detail->sub_cat_name); ?>                         
                  <?php elseif($data->product_detail->sub_cat_name == $data->product_detail->product_name): ?>                      
                  <?php else: ?>
                    <?php echo e($data->product_detail->sub_cat_name); ?><br> 
                  <?php endif; ?>

                  <?php if( $data->product_detail->name_type == 'Model'): ?>
                    Model: <?php echo e($data->product_detail->product_name); ?><br> 
                  <?php elseif( $data->product_detail->name_type == 'Size'): ?>{
                    Size: <?php echo e($data->product_detail->product_name); ?><br>
                  <?php elseif( $data->product_detail->name_type == 'Capacity'): ?>
                    Capacity: <?php echo e($data->product_detail->product_name); ?><br>
                  <?php else: ?>{
                    <?php echo e($data->product_detail->product_name); ?><br>
                  <?php endif; ?>  
                  Brand: <?php echo e($data->product_detail->brand_name); ?>

                </td>
                <td><?php echo e($data->qty); ?></td>
                <td><?php echo e(number_format($purchase_price)); ?></td>
                <td>
                <?php $__currentLoopData = $incoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $invo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                  <?php
                  $supp = App\Model\Purchase_master::with('supplier')->where('company_id', $company_id)->where('lot_no', $invo->lot_no)->first();
                  ?>
                  <?php if(isset($supp->supplier)): ?>
                    <?php echo e($supp->supplier->company_name); ?> - <?php echo e($invo->supplier_invoice); ?><br>
                  <?php else: ?>
                    <?php if($value->bill_type == 'repair_warranty_purpose_bill'): ?> 
                      Repair<br>
                    <?php else: ?>
                      Opening Stock<br>
                    <?php endif; ?>                    
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>
              </tr>
              <?php
                $net_purchase += $purchase_price;
              ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <tr>
              <td colspan="4" >Total Amount:</td>
              <td><?php echo e(number_format($net_purchase)); ?></td>
              <td></td>
            </tr>
            <?php
              $challan_purchase += $net_purchase;
            ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          <tr>
            <td colspan="4"  >Grand Amount Amount:</td>
            <td><?php echo e(number_format($challan_purchase)); ?></td>
            <td></td>
          </tr>
          <?php
            $factory_purchase += $challan_purchase;
          ?>
          </tbody>
        </table>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
     <h3 class="mt-5 font-weight-bold">Net Total Amount: &nbsp;<?php echo e(number_format($factory_purchase)); ?></h3>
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/warranty_challan_report_print.blade.php ENDPATH**/ ?>