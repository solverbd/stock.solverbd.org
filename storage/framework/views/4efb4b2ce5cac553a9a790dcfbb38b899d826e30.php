
<?php $__env->startSection('title','Edit Investment/Withdraw'); ?>
<?php $__env->startPush('css'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dollar"></i> Edit Investment/Withdraw/Loan</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
        <li class="breadcrumb-item">Edit Investment/Withdraw/Loan</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <form action="<?php echo e(route('investment.update',$investment->id)); ?>" method="POST" class="row content-background p-2 mt-2" id="investmentForm">
    <?php echo csrf_field(); ?> 
    <?php echo method_field('PUT'); ?>
      <div class="col-lg-6 col-md-6 col-sm-6 col-12">
        <div class="form-group">
          <label for="empId" class="mb-0 font-weight-bold">Employee:</label>
          <select name="emp_id" id="empId" class="form-control text-capitalize" required>
            <option value="<?php echo e($investment->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($investment->employee->first_name)); ?> <?php echo e(strtolower($investment->employee->last_name)); ?></option>
        </select>
        </div>
      </div>      
      <div class="col-lg-4 col-md-4 col-sm-6 col-12">
        <div class="form-group">
          <label for="date" class="mb-0 font-weight-bold">Investment/Withdraw/Loan Date:</label>
          <input type="date" name="date" id="date" value="<?php echo e($investment->date); ?>" class="form-control" required>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-6 col-12 ">
        <div class="form-group">
          <label for="type" class="mb-0 font-weight-bold">Type:</label>
          <select name="type" id="type" class="form-control" required onchange="typef(value)">
            <option value="investment" <?php echo e('investment' == $investment->type? 'selected':''); ?>>New Investment</option>
            <option value="withdraw" <?php echo e('withdraw' == $investment->type? 'selected':''); ?>>Withdraw Investment</option>
            <option value="loan" <?php echo e('loan' == $investment->type? 'selected':''); ?>>Loan</option>
          </select>
        </div>
      </div>
      <div class="col-lg-6 col-md-8 offset-md-4 offset-lg-6 col-sm-12 col-12 investment-section " >
        <table class="table table-hover table-striped">
          <tr>
            <th>Total Investment</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalInvestment" 
              value="<?php echo e('investment' == $investment->type? ($investment->investment->total_investment-$investment->amount):($investment->investment->total_investment)); ?>" readonly>
            </th>
          </tr>
          <tr>
            <th>Total Loan</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalLoan" 
              value="<?php echo e('loan' == $investment->type? ($investment->investment->total_loan-$investment->amount):($investment->investment->total_loan)); ?>" readonly>
            </th>
          </tr>
          <tr>
            <th>Current Due Loan</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="currentLoan" 
              value="<?php echo e('loan' == $investment->type? ($investment->investment->current_loan-$investment->amount):($investment->investment->current_loan)); ?>" readonly>
            </th>
          </tr>
          <tr>
            <th>Total Withdraw</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalWithdraw" 
              value="<?php echo e('withdraw' == $investment->type? ($investment->investment->withdraw-$investment->amount):($investment->investment->withdraw)); ?>" readonly>
            </th>
          </tr>
          <tr>
            <th>Current Investment</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="currentInvestment" 
              value="<?php echo e('investment' == $investment->type? ($investment->investment->current_investment-$investment->amount):('withdraw' == $investment->type? $investment->investment->current_investment+$investment->amount:$investment->investment->current_investment)); ?>" readonly>
            </th>
          </tr>
          <tr>
            <th class="name text-capitalize">New <?php echo e($investment->type); ?> Amount</th>
            <th>
              <input type="number" name="amount" class="form-control text-right invest" id="amount" value="<?php echo e($investment->amount); ?>" onkeyup="amountf()" min="1" autocomplete="off">
            </th>
          </tr>
          <tr>
            <th class="nameTotal text-capitalize">New Total <?php echo e($investment->type); ?></th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="newInvestment" 
              value="<?php echo e('loan' == $investment->type? $investment->investment->current_loan:$investment->investment->current_investment); ?>" readonly>
            </th>
          </tr>
        </table>
      </div>

      <div class="col-md-12 text-right investment-section " >
        <a href="<?php echo e(route('investment.show','all')); ?>" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
  </form>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <script>

    // investment type change function
    function typef(type){
      if('investment' == type){
        $('.name').text('New Investment Amount');
        $('.nameTotal').text('New Total Investment');
      }else if('loan' == type){
        $('.name').text('New Loan Amount');
        $('.nameTotal').text('New Total Loan');
      }else{
        $('.name').text('New Withdraw Amount');
        $('.nameTotal').text('New Total Investment');
      }
      calculation();
    }

    // investment or widthraw amount function
    function amountf(){
      calculation();
    }

    // form submit
    $('#investmentForm').on('submit', function(){
      $('#loader').removeClass('d-none');
			return true;
    });

    function calculation(){
      let type = $('#type').val();
      let currentInvestment = $('#currentInvestment').val();
      let currentLoan = $('#currentLoan').val();
      let amount = $('#amount').val();
      if('investment' == type){
        let newInvestment = parseFloat(currentInvestment) + parseFloat(amount);
        $('#newInvestment').val(newInvestment);
      }else if('loan' == type){
        let newInvestment = parseFloat(currentLoan) + parseFloat(amount);
        $('#newInvestment').val(newInvestment);
      }else{
        if(parseFloat(amount)>parseFloat(currentInvestment)){
          swal('Invalid Withdraw Amount');
          $('#amount').val(0);
          $('#newInvestment').val(currentInvestment);
        }else{
          let newInvestment = parseFloat(currentInvestment) - parseFloat(amount);
          $('#newInvestment').val(newInvestment);
        }        
      }
    }
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/edit.blade.php ENDPATH**/ ?>