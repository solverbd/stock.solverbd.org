

<?php $__env->startSection('title', 'Report | Received Bill Profit Calculation With Commission Distribution'); ?>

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

      .table td{
        border: 1px solid;
      }

    
      @page  {
        margin-left: 10px;
        margin-top: 15px;
      }
      
      
      @page  :top {
          margin-top: 10px;
      }

      @media  print {
        .page {
          margin-top:10px;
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
      <h1><i class="fa fa-th-list"></i>Received Bill Profit Calculation With Commission Distribution </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li>
      <li class="breadcrumb-item active">Received Bill Profit Calculation With Commission Distribution</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php 
      $net_profit = 0;
      $net_commi = 0;
      $net_parent_commi = 0;
      $net_child_commi = 0;
      $net_deduct = 0;
      $net_paid = 0;
      $net_sell = 0;
      $net_purchase = 0;

  ?>

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Received Bill(New Bill) Wise Profit Commission Distribution</span>
        </h2>
        <h6 class="" >
          <span class="float-left" >Report from <?php echo e($from_date); ?> to <?php echo e($to_date); ?></span> <span class="float-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></span>
        </h6>

        <table class=" table table-hover mt-1" >
          <thead class="font-weight-bold text-center" >
            <th class="align-middle border border-dark">SL</th>
            <th class="align-middle border border-dark">Date</th>
            <th class="align-middle border border-dark">Factory</th>
            <th class="align-middle border border-dark">Bill No</th>
            <th class="align-middle border border-dark px-0">Bill Amount</th>
            <th class="align-middle border border-dark px-0">Paid Amount</th>
            <th class="align-middle border border-dark px-0">Sell Amount</th>
            <th class="align-middle border border-dark px-0">Purchase Price</th>
            <th class="align-middle border border-dark px-0">Deduct</th>
            <th class="align-middle border border-dark px-0">Profit Amount</th>
            <th class="align-middle border border-dark px-0">Commission(10%)</th>
            <th class="align-middle border border-dark px-0">Commission(6%)</th>
            <th class="align-middle border border-dark px-0">Commission(4%)</th>
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <?php                
                
                $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_actual_price');

                $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_sell_price'); 

                $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->where('return_qty','>',0)->sum('total_actual_price'); 
                $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('due_amount',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 

                if ($data->vat_deduct>$data->vat_amount) {
                  $extra_vat = $data->vat_deduct - $data->vat_amount;
                }else{
                  $extra_vat = 0;
                }
                if ($data->bad_debt>0) {
                  $bad_debt = $data->bad_debt;
                }else{
                  $bad_debt = 0;
                }
                $deduct = $extra_vat + $bad_debt;
                $atotal_profit = ($total_sell - ($total_purchase + $deduct));
                $return_profit = $total_return_sell - $total_return_purchase;
                $total_profit = $atotal_profit - $return_profit;
                $commi = (($total_profit * 10) / 100);
                $parent_commi = (($total_profit * 6) / 100);
                $child_commi = (($total_profit * 4) / 100);
                $net_commi += $commi;
                $net_parent_commi += $parent_commi;
                $net_child_commi += $child_commi;
                $net_profit += $total_profit;
                $net_deduct += $deduct;
                $net_paid += $data->paid_amount;
                $net_sell += $total_sell-$total_return_sell;
                $net_purchase += $total_purchase-$total_return_purchase;
              ?>
              <tr class="" >
                <td class="px-1 py-0 border border-dark" ><?php echo e(++$key); ?></td>
                <td class="px-1 py-0 border border-dark" ><?php echo e(date('d-m-Y', strtotime($data->bill_date))); ?></td>
                <td class="px-1 py-0 border border-dark" ><?php echo e($data->factory->company_name); ?></td>
                <td class="px-1 py-0 border border-dark" ><?php echo e($data->bill_no); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($data->grand_amount,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($data->paid_amount,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($total_sell-$total_return_sell,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($total_purchase-$total_return_purchase,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($deduct,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($total_profit,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e($commi); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($parent_commi,2)); ?></td>
                <td class="px-1 py-0 border border-dark text-right pr-1" ><?php echo e(number_format($child_commi,2)); ?></td>
              </tr>                                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
          </tbody> 
          <thead>
            <th class="px-1 py-0 border border-dark" ></th>
            <th class="px-1 py-0 border border-dark" ></th>
            <th class="px-1 py-0 border border-dark" ></th>
            <th class="px-1 py-0 border border-dark" ></th>
            <th class="px-1 py-0 border border-dark" ></th>
            <th class="px-1 py-0 border border-dark" ><?php echo e(number_format($net_paid,2)); ?></th>
            <th class="px-1 py-0 border border-dark" ><?php echo e(number_format($net_sell,2)); ?></th>
            <th class="px-1 py-0 border border-dark" ><?php echo e(number_format($net_purchase,2)); ?></th>
            <th class="px-1 py-0 border border-dark text-right" ><?php echo e(number_format($net_deduct,2)); ?></th>
            <th class="px-1 py-0 border border-dark text-right" ><?php echo e(number_format($net_profit,2)); ?></th>
            <th class="px-1 py-0 border border-dark text-right" ><?php echo e(number_format($net_commi,2)); ?></th>
            <th class="px-1 py-0 border border-dark text-right" ><?php echo e(number_format( $net_parent_commi,2)); ?></th>
            <th class="px-1 py-0 border border-dark text-right" ><?php echo e(number_format($net_child_commi,2)); ?></th>
          </thead>         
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/profit_commission_bill_print.blade.php ENDPATH**/ ?>