
<?php $__env->startSection('title','New Investment/Withdraw/Loan'); ?>
<?php $__env->startPush('css'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dollar"></i> New Investment/Withdraw/Loan</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
        <li class="breadcrumb-item">New Investment/Withdraw/Loan</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <form action="<?php echo e(route('investment.store')); ?>" method="POST" class="row content-background p-2 mt-2" id="investmentForm">
    <?php echo csrf_field(); ?> 
      <div class="col-lg-6 col-md-6 col-sm-6 col-12">
        <div class="form-group">
          <label for="empId" class="mb-0 font-weight-bold">Employee:</label>
          <select name="emp_id" id="empId" class="form-control text-capitalize" required onchange="employee(value)">
            <option value="">Select employee</option>
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>      
      <div class="col-lg-4 col-md-4 col-sm-6 col-12">
        <div class="form-group">
          <label for="date" class="mb-0 font-weight-bold">Investment/Withdraw/Loan Date:</label>
          <input type="date" name="date" id="date" class="form-control" required>
        </div>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-6 col-12 ">
        <div class="form-group">
          <label for="type" class="mb-0 font-weight-bold">Type:</label>
          <select name="type" id="type" class="form-control" required onchange="typef(value)">
            <option value="investment">New Investment</option>
            <option value="withdraw">Withdraw Investment</option>
            <option value="loan">Loan</option>
          </select>
        </div>
      </div>
      <div class="col-lg-6 col-md-8 offset-md-4 offset-lg-6 col-sm-12 col-12 investment-section d-none" >
        <table class="table table-hover table-striped">
          <tr>
            <th>Total Investment</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalInvestment" value="0" readonly>
            </th>
          </tr>
          <tr>
            <th>Total Loan</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalLoan" value="0" readonly>
            </th>
          </tr>
          <tr>
            <th>Current Due Loan</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="currentLoan" value="0" readonly>
            </th>
          </tr>
          <tr>
            <th>Total Withdraw</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="totalWithdraw" value="0" readonly>
            </th>
          </tr>
          <tr>
            <th>Current Investment</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="currentInvestment" value="0" readonly>
            </th>
          </tr>
          <tr>
            <th class="name">New Investment Amount</th>
            <th>
              <input type="number" name="amount" class="form-control text-right invest" id="amount" value="0" onkeyup="amountf()" min="1" autocomplete="off">
            </th>
          </tr>
          <tr>
            <th class="nameTotal">New Total Investment</th>
            <th>
              <input type="text" class="form-control text-right pr-4 invest" id="newInvestment" value="0" readonly>
            </th>
          </tr>
        </table>
      </div>

      <div class="col-md-12 text-right investment-section d-none" >
        <button type="reset" class="btn btn-danger">Reset</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
  </form>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <script>
    // employee change function
    function employee(emp_id){
      $('.invest').val(0);
      if(emp_id.length){        
        $.ajax({
          type: "GET",
          // dataType: "JSON",
          dataType: "json",
          url: "<?php echo e(url('investment/info')); ?>/"+emp_id,
          success: function(data){
            $('#totalInvestment').val(data.total_investment);
            $('#totalLoan').val(data.total_loan);
            $('#totalWithdraw').val(data.withdraw);
            $('#currentInvestment').val(data.current_investment);            
            $('#currentLoan').val(data.current_loan);            
            $('#newInvestment').val(data.current_investment);            
          },
          error: function(https, error, errorCode){
            console.log(error);
            console.log(errorCode);            
          },
        });
        $('.investment-section').removeClass('d-none');
      }else{
        $('.investment-section').addClass('d-none');
      }
    }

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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/create.blade.php ENDPATH**/ ?>