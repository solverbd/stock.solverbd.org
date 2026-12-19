

<?php $__env->startSection('title', 'Investment Profit Payment Edit'); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Payment Edit </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Payment Edit</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div  class="row content-background mt-4 py-2" id="paymentForm">
    <div class="col-md-4">
      <label for="empId" class="mb-0">Investor:</label>
      <select name="emp_id" id="empId" class="form-control text-capitalize" required>
        <option value="<?php echo e($payment->employee->emp_id); ?>" class="text-capitalize" ><?php echo e(strtolower($payment->employee->first_name)); ?> <?php echo e(strtolower($payment->employee->last_name)); ?></option>
       </select> 
    </div>
    <div class="col-md-2">
      <label for="paymentDate" class="mb-0">Payment Date:</label>
      <input type="date" name="payment_date" id="paymentDate" class="form-control" value="<?php echo e($payment->payment_date); ?>" required> 
    </div>
    <div class="col-md-2">
      <label for="paidAmount" class="mb-0">Paid Amount:</label>
      <input type="number" name="paid_amount" id="paidAmount" readonly class="form-control text-right" value="<?php echo e($payment->paid_amount+$payment->deduct_amount); ?>" required autocomplete="off" min="0"> 
    </div>
    <div class="col-md-12 mt-2">
      <table class="table table-hover table-striped">
        <thead class="text-center bg-primary">                   
          <th class="align-middle px-1">SL#</th>
          <th class="align-middle px-1" style="width: 120px;">Bill No</th>
          <th class="align-middle px-1">Investment</th>
          <th class="align-middle px-1">Profit</th>
          <th class="align-middle px-1">Payment</th>
          <th class="align-middle px-1">Loan <br> Deduct</th>
          <th class="align-middle px-1">Total Paid</th>
          <th class="align-middle px-1">Remaining</th>
        </thead>
        <tbody id="result">
            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$profit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php 
                    $distribution = App\Model\Investor_profit::where(['bill_no'=>$profit->bill_no, 'emp_id'=>$payment->emp_id])->first();
                ?>
                <tr>        
                    <td>
                        <?php echo e(++$key); ?>

                    </td>              
                    <td class="text-center" ><?php echo e($profit->bill_no); ?></td>
                    <td class="text-center" ><?php echo e(number_format($distribution->investment_amount,2)); ?></td>
                    <td class="text-center" ><?php echo e(number_format($distribution->profit,2)); ?></td>
                    <td class="text-right pr-2" ><?php echo e(number_format($profit->paid,2)); ?></td>
                    <td class="text-right pr-2" ><?php echo e(number_format($profit->deduct,2)); ?></td>                                                     
                    <td class="text-right pr-2" ><?php echo e(number_format($distribution->paid,2)); ?></td>                                                     
                    <td class="text-right pr-2" ><?php echo e(number_format($distribution->due,2)); ?></td>                                                     
                </tr>          
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td colspan="4"></td>
                <th class="text-right pr-2"><?php echo e(number_format($payment->paid_amount,2)); ?></th>
                <th class="text-right pr-2"><?php echo e(number_format($payment->deduct_amount,2)); ?></th>
                <th></th>
                <th></th>
            </tr>
        </tbody>        
      </table>
    </div>
    <div class="col-md-3">
      <label for="paymentType" class="mb-0 font-weight-bold">Payment Type:</label>
      <input type="text" class="form-control text-capitalize" id="paymentType"  value="<?php echo e($payment->payment_type); ?>" readonly >
    </div>
    <div class="col-md-12 text-right" >
      <a href="<?php echo e(route('investment.profit-payment.report')); ?>" class="btn btn-primary"  >Back</a>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/profit_payment_show.blade.php ENDPATH**/ ?>