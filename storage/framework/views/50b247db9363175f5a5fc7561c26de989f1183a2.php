
<?php $__env->startSection('title','Investment Profit Distribution'); ?>
<?php $__env->startPush('css'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dollar"></i> Investment Profit Distribution</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
        <li class="breadcrumb-item">Investment Profit Distribution</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <form action="<?php echo e(route('investment.profit-distribution.store')); ?>" method="post" class="row content-background p-2 mt-2" id="distributionForm" >
    <?php echo csrf_field(); ?> 
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered">
        <thead class="bg-primary text-center">
          <th class="align-middle">SL</th>
          <th class="align-middle" style="width: 130px;">Bill No</th>
          <th class="align-middle">Bill Amount</th>
          <th class="align-middle">Purchase Amount</th>
          <th class="align-middle">Deduct Amount</th>
          <th class="align-middle">Profit Amount</th>
          <th class="align-middle">Company Profit <br> Percentage %</th>
          <th class="align-middle">Company Profit</th>
          <th class="align-middle">Investor Profit</th>
          <th class="align-middle">Investor</th>
        </thead>
        <tbody>
          <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php   
              $query = App\Model\Product_sale_view::where('company_id', $bill->company_id)
                ->where(DB::raw("LEFT(lot_no, 3)"), 'Ipt')
                ->where('bill_no',$bill->bill_no)
                ->where('bill_type','new_bill');
                $total_purchase = $query->sum('total_actual_price');
                $total_sell = $query->sum('total_sell_price');
                $total_return_purchase = $query->where('return_qty','>',0)->sum('total_actual_price');
                $total_return_sell = $query->where('return_qty','>',0)->sum('total_sell_price');
                
              if (($bill->vat_deduct + $bill->ait_deduct)>$bill->vat_amount) {
                $extra_vat = ($bill->vat_deduct + $bill->ait_deduct) - $bill->vat_amount;
              }else{
                $extra_vat = 0;
              }
              if ($bill->bad_debt>0) {
                $bad_debt = $bill->bad_debt;
              }else{
                $bad_debt = 0;
              }
              $deduct = $extra_vat + $bad_debt + $bill->undertable;
              $atotal_profit = ($total_sell - ($total_purchase + $deduct));
              $return_profit = $total_return_sell - $total_return_purchase;
              $total_profit = $atotal_profit - $return_profit;
              if(($bill->paid_amount-($bill->vat_deduct + $bill->ait_deduct+$bill->bad_debt))>$total_sell){
                $total_profit += (($bill->paid_amount - ($bill->vat_deduct + $bill->ait_deduct + $bill->bad_debt)) - $total_sell);
              } 
              $query = App\Model\Investment_detail::where('company_id',$bill->company_id)
                ->where('date','<',$bill->latestPayment->receipt_date);
              $investorId = $query->select('emp_id')->pluck('emp_id')->toArray();
              $investors = $employees->whereIn('emp_id',$investorId);
              $allInvestment = App\Model\Investment_detail::where('company_id',$bill->company_id)->where('date','<',$bill->latestPayment->receipt_date)->where(['type'=>'investment'])->sum('amount');
              $allWithdraw = App\Model\Investment_detail::where('company_id',$bill->company_id)->where('date','<',$bill->latestPayment->receipt_date)->where(['type'=>'withdraw'])->sum('amount');
              $netInvestmentAmount = $allInvestment - $allWithdraw;
              $sl = 0;
            ?>
            <tr>
              <td class="py-1 px-1"><?php echo e(++$key); ?></td>
              <td class="py-1 px-1"><?php echo e($bill->bill_no); ?></td>
              <td class="py-1 px-1"><?php echo e(number_format($bill->grand_amount,2)); ?></td>
              <td class="py-1 px-1"><?php echo e(number_format($total_purchase,2)); ?></td>
              <td class="py-1 px-1"><?php echo e(number_format($deduct,2)); ?></td>
              <td class="text-right pr-2 py-1 px-1">
                <?php echo e(number_format($total_profit,2)); ?>

                <input type="hidden" name="bill_no[]" value="<?php echo e($bill->bill_no); ?>">
                <input type="hidden" name="total_profit[]" id="totalProfit<?php echo e($bill->bill_no); ?>" value="<?php echo e($total_profit); ?>">
                <input type="hidden" id="netInvestmentAmount<?php echo e($bill->bill_no); ?>" value="<?php echo e($netInvestmentAmount); ?>">
              </td>
              <td class="py-1 px-1">
                <input type="number" name="company_profit_percentage[]" class="form-control text-right" id="companyPercentage<?php echo e($bill->bill_no); ?>" value="50" onkeyup="percentage('<?php echo e($bill->bill_no); ?>')" onchange="percentage('<?php echo e($bill->bill_no); ?>')" required>
              </td>
              <td class="py-1 px-1">
                <input type="text" name="company_profit[]" class="form-control text-right" id="companyProfit<?php echo e($bill->bill_no); ?>" value="<?php echo e($total_profit/2); ?>" readonly>
              </td>
              <td class="py-1 px-1">
                <input type="text" name="investor_profit[]" class="form-control text-right" id="investorProfit<?php echo e($bill->bill_no); ?>" value="<?php echo e($total_profit/2); ?>" readonly>
              </td>
              <td class="py-1 px-1">
                <span class="show<?php echo e($bill->bill_no); ?> btn btn-primary" onclick="showHide('<?php echo e($bill->bill_no); ?>')">Show</span>
                <span class="hide<?php echo e($bill->bill_no); ?> btn btn-primary d-none" onclick="showHide('<?php echo e($bill->bill_no); ?>')">Hide</span>
              </td>
            </tr>
            <tr class="border border-primary mx-auto investorArea<?php echo e($bill->bill_no); ?> d-none" style="border: 2px solid darkblue;">
              <td colspan="10">
                <table class="float-right">
                  <tbody>
                    <tr>
                      <th class="py-1" rowspan="<?php echo e($investors->count()+1); ?>">
                        <?php echo e($bill->factory->company_name); ?>

                        <br>
                        Money Receipt Date: <?php echo e(date('F d,Y', strtotime($bill->latestPayment->receipt_date))); ?>

                      </th>
                      <th>SL</th>
                      <th>Investor Name</th>
                      <th>Investment Amount</th>
                      <th>Profit Amount</th>
                    </tr>
                    <?php $__currentLoopData = $investors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $investor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                      <?php
                        $totlInvest = App\Model\Investment_detail::where('company_id',$bill->company_id)
                          ->where('date','<',$bill->latestPayment->receipt_date)
                          ->where(['emp_id'=>$investor->emp_id,'type'=>'investment'])->sum('amount');
                        $totlWithdraw = App\Model\Investment_detail::where('company_id',$bill->company_id)
                          ->where('date','<',$bill->latestPayment->receipt_date)
                          ->where(['emp_id'=>$investor->emp_id,'type'=>'withdraw'])->sum('amount');
                        $netInvest = $totlInvest - $totlWithdraw;
                        $profit = round((($total_profit/2) * $netInvest)/$netInvestmentAmount);
                      ?>
                      <tr class="border border-primary">
                        <td class="py-1"><?php echo e(++$sl); ?></td>
                        <td class="py-1">
                          <?php echo e($investor->first_name); ?>

                          <?php echo e($investor->last_name); ?>

                          <input type="hidden" name="emp_id[]" class="employee<?php echo e($bill->bill_no); ?>" value="<?php echo e($investor->emp_id); ?>" >
                          <input type="hidden" name="investor_bill[]" value="<?php echo e($bill->bill_no); ?>" >
                          <input type="hidden" class="companyPercentage<?php echo e($bill->bill_no); ?>" value="50" >
                        </td>
                        <td class="py-1">
                          <input type="text" name="investment_amount[]" class="form-control text-right invest<?php echo e($bill->bill_no); ?><?php echo e($investor->emp_id); ?>" value="<?php echo e($netInvest); ?>" readonly>
                        </td>
                        <td class="py-1">
                          <input type="text" name="profit[]" class="form-control text-right profit<?php echo e($bill->bill_no); ?><?php echo e($investor->emp_id); ?>" value="<?php echo e($profit); ?>" readonly>
                        </td>
                      </tr> 
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </td>
            </tr>            
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      <button type="submit" class="btn btn-primary float-right">Save Distribution</button>
    </div>
  </form>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <script>
    // percentage calculation
    function percentage(bill_no){      
      let profit = $('#totalProfit'+bill_no).val();
      let percentage = $('#companyPercentage'+bill_no).val();
      let companyProfit = ((profit * percentage)/100).toFixed(2);
      let investorProfit = (profit - companyProfit).toFixed(2);
      $('#companyProfit'+bill_no).val(companyProfit);
      $('#investorProfit'+bill_no).val(investorProfit);
      $('.companyPercentage'+bill_no).val(percentage);
      calculation(bill_no);
    }

    function showHide(bill_no){
      $('.show'+bill_no).toggleClass('d-none');
      $('.hide'+bill_no).toggleClass('d-none');
      $('.investorArea'+bill_no).toggleClass('d-none');
    }

    // investment calculation 
    function calculation(bill_no){
      let totalProfit = $('#investorProfit'+bill_no).val();
      let netInvestmentAmount = $('#netInvestmentAmount'+bill_no).val();
      $('.employee'+bill_no).each(function(){
        let emp_id = $(this).val();
        let investment = $('.invest'+bill_no+''+emp_id).val();
        let profit = Math.round((totalProfit * investment)/netInvestmentAmount);
        $('.profit'+bill_no+''+emp_id).val(profit);
      });
    }

    // form submit function
    $('#distributionForm').on('submit', function(){
      $('#loader').removeClass('d-none');
			return true;
    });
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/profit_distribution.blade.php ENDPATH**/ ?>