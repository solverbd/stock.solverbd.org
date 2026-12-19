

<?php $__env->startSection('title', 'Report | Profit Report'); ?>
<?php $__env->startPush('css'); ?>
  
  <style>
    .table td, .table th{      
      border: 1px solid;
    }

  </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i>Profit Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Profit Report</li>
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
      $net_due = 0;
      $net_actual_profit = 0;
  ?>    
    <div class="row">
        <div class="col-md-12">
            <button class="exportToExcel btn btn-primary" >Save To Excel</button>
        </div>
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center" style="text-align: center;">
          <span style="border-bottom: 1px solid; text-align: center;" >
            <?php if($type == 'software_bill_full_received'): ?>
              Full Bill Amount Received Commission Report (Software Setup Bill)
            <?php elseif($type == 'new_bill_half_received'): ?>
              Half Bill Amount Received Commission Report (New Bill)
            <?php elseif($type == 'software_bill_half_received'): ?>
              Half Bill Amount Received Commission Report (Software Setup Bill)
            <?php else: ?>
              Full Bill Amount Received Commission Report (New Bill)
            <?php endif; ?>                
          </span>
        </h2>
        <h6 class="" >
          <span class="float-left" style="float: left" >Report from <?php echo e($from_date); ?> to <?php echo e($to_date); ?></span> <span class="float-right" style="float: right">Report Print Date: <?php echo e(date('F d, Y')); ?></span>
        </h6>

        <table class="table table-hover mt-1" >
          <thead class="font-weight-bold text-center" >
            <th class="align-middle" style="border: 1px solid;">SL</th>
            <th class="align-middle" style="border: 1px solid;">Bill Date</th>
            <th class="align-middle" style="border: 1px solid;">Received Date</th>
            <th class="align-middle" style="border: 1px solid;">Factory</th>
            <th class="align-middle" style="border: 1px solid;">Bill No</th>
            <th class="align-middle px-0" style="border: 1px solid;">Bill Amount</th>
            <th class="align-middle px-0" style="border: 1px solid;">Paid Amount</th>
            <th class="align-middle px-0" style="border: 1px solid;">Sell Amount</th>
            <th class="align-middle px-0" style="border: 1px solid;">Purchase Price</th>
            <th class="align-middle px-0" style="border: 1px solid;">Deduct</th>
            <th class="align-middle px-0" style="border: 1px solid;">Profit Amount</th>
            <th class="align-middle px-0" style="border: 1px solid;">Commission(10%)</th>
            <th class="align-middle px-0" style="border: 1px solid;">Commission(6%)</th>
            <th class="align-middle px-0" style="border: 1px solid;">Commission(4%)</th>
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <?php 
                if ($type == 'software_bill_full_received') { 
                  $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','software_setup_purpose')->sum('total_actual_price');
                  $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','software_setup_purpose')->sum('total_sell_price'); 
                  $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','software_setup_purpose')->where('return_qty','>',0)->sum('total_actual_price'); 
                  $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','software_setup_purpose')->where('due_amount',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  if (($data->vat_deduct + $data->ait_deduct)>$data->vat_amount) {
                    $extra_vat = ($data->vat_deduct + $data->ait_deduct) - $data->vat_amount;
                  }else{
                    $extra_vat = 0;
                  }
                  if ($data->bad_debt>0) {
                    $bad_debt = $data->bad_debt;
                  }else{
                    $bad_debt = 0;
                  }
                  $deduct = $extra_vat + $bad_debt + $data->undertable;
                  $atotal_profit = ($total_sell - ($total_purchase + $deduct));
                  $return_profit = $total_return_sell - $total_return_purchase;
                  $total_profit = $atotal_profit - $return_profit;
                  if(($data->paid_amount-($data->vat_deduct + $data->ait_deduct+$data->bad_debt))>$total_sell){
                    $total_profit += (($data->paid_amount - ($data->vat_deduct + $data->ait_deduct + $data->bad_debt)) - $total_sell);
                  }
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
                }elseif ($type == 'new_bill_half_received') { 
                  $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('bill_type','new_bill')->where('due_amount','>',0)->sum('total_actual_price');
                  $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount','>',0)->where('bill_type','new_bill')->sum('total_sell_price');
                  $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount','>',0)->where('bill_type','new_bill')->where('return_qty','>',0)->sum('total_actual_price');                   
                  $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('due_amount','>',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  if (($data->vat_deduct + $data->ait_deduct)>$data->vat_amount) {
                    $extra_vat = ($data->vat_deduct + $data->ait_deduct) - $data->vat_amount;
                  }else{
                    $extra_vat = 0;
                  }
                  if ($data->bad_debt>0) {
                    $bad_debt = $data->bad_debt;
                  }else{
                    $bad_debt = 0;
                  }
                  $deduct = $extra_vat + $bad_debt + $data->undertable;
                  $atotal_profit = ($total_sell - ($total_purchase + $deduct));
                  $return_profit = $total_return_sell - $total_return_purchase;
                  $total_profit = $atotal_profit - $return_profit;
                  if(($data->paid_amount-($data->vat_deduct + $data->ait_deduct+$data->bad_debt))>$total_sell){
                    $total_profit += (($data->paid_amount - ($data->vat_deduct + $data->ait_deduct + $data->bad_debt)) - $total_sell);
                  }
                  $due_sale_amount = $data->due_amount - $total_return_sell;
                  $actual_profit = $total_profit - $due_sale_amount;

                  $commi = (($actual_profit * 10) / 100);
                  $parent_commi = (($actual_profit * 6) / 100);
                  $child_commi = (($actual_profit * 4) / 100);                

                  $net_commi += $commi;
                  $net_parent_commi += $parent_commi;
                  $net_child_commi += $child_commi;
                  $net_profit += $total_profit;
                  $net_deduct += $deduct;
                  $net_paid += $data->paid_amount;
                  $net_sell += $total_sell-$total_return_sell;
                  $net_purchase += $total_purchase-$total_return_purchase;
                  $net_due += $due_sale_amount;
                  $net_actual_profit += $actual_profit;
                }elseif ($type == 'software_bill_half_received') { 
                  $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('bill_type','software_setup_purpose')->where('due_amount','>',0)->sum('total_actual_price');
                  $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount','>',0)->where('bill_type','software_setup_purpose')->sum('total_sell_price');
                  $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount','>',0)->where('bill_type','software_setup_purpose')->where('return_qty','>',0)->sum('total_actual_price');                   
                  $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','software_setup_purpose')->where('due_amount','>',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  if (($data->vat_deduct + $data->ait_deduct)>$data->vat_amount) {
                    $extra_vat = ($data->vat_deduct + $data->ait_deduct) - $data->vat_amount;
                  }else{
                    $extra_vat = 0;
                  }
                  if ($data->bad_debt>0) {
                    $bad_debt = $data->bad_debt;
                  }else{
                    $bad_debt = 0;
                  }
                  $deduct = $extra_vat + $bad_debt + $data->undertable;
                  $atotal_profit = ($total_sell - ($total_purchase + $deduct));
                  $return_profit = $total_return_sell - $total_return_purchase;
                  $total_profit = $atotal_profit - $return_profit;
                  if(($data->paid_amount-($data->vat_deduct + $data->ait_deduct+$data->bad_debt))>$total_sell){
                    $total_profit += (($data->paid_amount - ($data->vat_deduct + $data->ait_deduct + $data->bad_debt)) - $total_sell);
                  }
                  $due_sale_amount = $data->due_amount - $total_return_sell;
                  $actual_profit = $total_profit - $due_sale_amount;

                  $commi = (($actual_profit * 10) / 100);
                  $parent_commi = (($actual_profit * 6) / 100);
                  $child_commi = (($actual_profit * 4) / 100);                

                  $net_commi += $commi;
                  $net_parent_commi += $parent_commi;
                  $net_child_commi += $child_commi;
                  $net_profit += $total_profit;
                  $net_deduct += $deduct;
                  $net_paid += $data->paid_amount;
                  $net_sell += $total_sell-$total_return_sell;
                  $net_purchase += $total_purchase-$total_return_purchase;
                  $net_due += $due_sale_amount;
                  $net_actual_profit += $actual_profit;
                }else{                  
                  if($sale_type == 'investment'){
                    $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_actual_price');
                    $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_sell_price'); 
                    $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->where('return_qty','>',0)->sum('total_actual_price'); 
                    $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')->where('bill_type','new_bill')->where('due_amount',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  }else if($sale_type == 'regular'){
                    $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_actual_price');
                    $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_sell_price'); 
                    $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->where('return_qty','>',0)->sum('total_actual_price'); 
                    $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where(DB::raw("LEFT(lot_no, 3)"),'!=','Ipt')->where('bill_type','new_bill')->where('due_amount',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  }else{
                    $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_actual_price');
                    $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->sum('total_sell_price'); 
                    $total_return_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('due_amount',0)->where('bill_type','new_bill')->where('return_qty','>',0)->sum('total_actual_price'); 
                    $total_return_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('due_amount',0)->where('bill_no',$data->bill_no)->where('return_qty','>',0)->sum('total_sell_price'); 
                  } 
                  if (($data->vat_deduct + $data->ait_deduct)>$data->vat_amount) {
                    $extra_vat = ($data->vat_deduct + $data->ait_deduct) - $data->vat_amount;
                  }else{
                    $extra_vat = 0;
                  }
                  if ($data->bad_debt>0) {
                    $bad_debt = $data->bad_debt;
                  }else{
                    $bad_debt = 0;
                  }
                  $deduct = $extra_vat + $bad_debt + $data->undertable;
                  $atotal_profit = ($total_sell - ($total_purchase + $deduct));
                  $return_profit = $total_return_sell - $total_return_purchase;
                  $total_profit = $atotal_profit - $return_profit;
                  if(($data->paid_amount-($data->vat_deduct + $data->ait_deduct+$data->bad_debt))>$total_sell){
                    $total_profit += (($data->paid_amount - ($data->vat_deduct + $data->ait_deduct + $data->bad_debt)) - $total_sell);
                  }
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
                }                
                $receipts = App\Model\Money_receipt_view::where('company_id',$company_id)->where('bill_no',$data->bill_no)->pluck('receipt_date')->toArray();
              ?>
              <tr class="" >
                <td class="px-1 py-0" style="border: 1px solid;" ><?php echo e(++$key); ?></td>
                <td class="px-1 py-0" style="border: 1px solid;" ><?php echo e(date('d-m-Y', strtotime($data->bill_date))); ?></td>
                <td class="px-1 py-0" style="border: 1px solid;" >
                  <?php $__currentLoopData = $receipts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $received_date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php echo e(date('d-m-Y', strtotime($received_date))); ?> <br>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>
                <td class="px-1 py-0" style="border: 1px solid;" ><?php echo e(ucwords(strtolower( $data->factory->company_name))); ?></td>
                <td class="px-1 py-0" style="border: 1px solid;" ><?php echo e($data->bill_no); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($data->grand_amount,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($data->paid_amount,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($total_sell-$total_return_sell,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($total_purchase-$total_return_purchase,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($deduct,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($total_profit,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e($commi); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($parent_commi,2)); ?></td>
                <td class="px-1 py-0 text-right pr-1" style="border: 1px solid;" ><?php echo e(number_format($child_commi,2)); ?></td>
              </tr>                                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
          </tbody> 
          <thead>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ></th>
            <th class="px-1 py-0" style="border: 1px solid;" ><?php echo e(number_format($net_paid,2)); ?></th>
            <th class="px-1 py-0" style="border: 1px solid;" ><?php echo e(number_format($net_sell,2)); ?></th>
            <th class="px-1 py-0" style="border: 1px solid;" ><?php echo e(number_format($net_purchase,2)); ?></th>
            <th class="px-1 py-0 text-right" style="border: 1px solid;" ><?php echo e(number_format($net_deduct,2)); ?></th>
            <th class="px-1 py-0 text-right" style="border: 1px solid;" ><?php echo e(number_format($net_profit,2)); ?></th>
            <th class="px-1 py-0 text-right" style="border: 1px solid;" ><?php echo e(number_format($net_commi,2)); ?></th>
            <th class="px-1 py-0 text-right" style="border: 1px solid;" ><?php echo e(number_format( $net_parent_commi,2)); ?></th>
            <th class="px-1 py-0 text-right" style="border: 1px solid;" ><?php echo e(number_format($net_child_commi,2)); ?></th>
          </thead>         
        </table> 
      </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script src="<?php echo e(asset('/js/print.min.js')); ?>"></script>
    <script>
        $(".exportToExcel").click(function(e){
            let file = new Blob([$('#page').html()], {type:"application/vnd.ms-excel"});
            let url = URL.createObjectURL(file);
            let a = $("<a />", {
                href: url,
                download: "filename.xls"}).appendTo("body").get(0).click();
                e.preventDefault();
        });
        jQuery(document).bind("keyup keydown", function(e){
        if(e.ctrlKey && e.keyCode == 80){
            alert('Please click print button for print');
            return false;
            }
        });

    //   $(".page").show();
    //   window.print();
        
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/comission_report.blade.php ENDPATH**/ ?>