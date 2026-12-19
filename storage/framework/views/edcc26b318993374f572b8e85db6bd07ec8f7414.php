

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
  <form action="<?php echo e(route('investment.profit-payment.update',$payment->id)); ?>" method="post" class="row content-background mt-4 py-2" id="paymentForm">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <div class="col-md-4">
      <label for="empId" class="mb-0">Investor:</label>
      <select name="emp_id" id="empId" class="form-control text-capitalize" required>
        <option value="<?php echo e($investment->employee->emp_id); ?>" class="text-capitalize" ><?php echo e(strtolower($investment->employee->first_name)); ?> <?php echo e(strtolower($investment->employee->last_name)); ?></option>
       </select> 
    </div>
    <div class="col-md-2">
      <label for="paymentDate" class="mb-0">Payment Date:</label>
      <input type="date" name="payment_date" id="paymentDate" class="form-control" value="<?php echo e($payment->payment_date); ?>" required> 
    </div>
    <div class="col-md-2">
      <label for="paidAmount" class="mb-0">Paid Amount:</label>
      <input type="number" name="paid_amount" id="paidAmount" onchange="paidAmountf(value)" onkeyup="paidAmountf(value)" class="form-control text-right" value="<?php echo e($payment->paid_amount+$payment->deduct_amount); ?>" required autocomplete="off" min="0"> 
    </div>
    <div class="col-md-2">
      <label for="remaining" class="mb-0">Remaining Amount:</label>
      <input type="text" id="remaining" class="form-control text-right" value="0" readonly autocomplete="off"> 
    </div>
    <div class="col-md-2">
      <label for="dueLoan" class="mb-0">Loan Amount:</label>
      <input type="text" id="dueLoan" class="form-control text-right" value="<?php echo e($investment->current_loan+$payment->deduct_amount); ?>" readonly autocomplete="off"> 
    </div>
    <div class="col-md-12 mt-2">
      <table class="table table-hover table-striped">
        <thead class="text-center bg-primary">                   
          <th class="align-middle px-1">SL#</th>
          <th class="align-middle px-1" style="width: 120px;">Bill No</th>
          <th class="align-middle px-1">Investment</th>
          <th class="align-middle px-1">Profit</th>
          <th class="align-middle px-1">Paid</th>
          <th class="align-middle px-1">Due</th>
          <th class="align-middle px-1">Payment</th>
          <th class="align-middle px-1">Loan <br> Deduct</th>
          <th class="align-middle px-0">Remaining</th>
          <th class="align-middle px-0">Action</th>
        </thead>
        <tbody id="result">
            <?php $__currentLoopData = $profits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$profit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php 
                    $isPayment = App\Model\Investor_profit_payment_detail::where(['bill_no'=>$profit->bill_no, 'payment_id'=>$payment->id])->first();
                    if($isPayment){
                        $paid = $profit->paid - ($isPayment->paid+$isPayment->deduct);
                        $due = $isPayment->due + ($isPayment->paid+$isPayment->deduct);
                        $payment_amount = $isPayment->paid;
                        $deduct_amount = $isPayment->deduct;
                        $remaining = $profit->profit - ($isPayment->paid+$isPayment->deduct+$paid);
                        $checked = "checked='true'";
                        $read = "readonly='true'";
                    }else{
                        $paid = $profit->paid;
                        $due = $profit->due;
                        $remaining = $profit->due;
                        $payment_amount = 0;
                        $deduct_amount = 0;
                        $checked = "";
                        $read = "";
                    }
                ?>
                <tr>        
                    <td>
                        <?php echo e(++$key); ?>

                        <input type="hidden" name="bill_no[]" value="<?php echo e($profit->bill_no); ?>" class="bill_no bill<?php echo e($profit->bill_no); ?>">
                        <input type="hidden" value="<?php echo e($due); ?>" class="due<?php echo e($profit->bill_no); ?>">
                    </td>              
                    <td class="text-center" ><?php echo e($profit->bill_no); ?></td>
                    <td class="text-center" ><?php echo e(number_format($profit->investment_amount,2)); ?></td>
                    <td class="text-center" ><?php echo e(number_format($profit->profit,2)); ?></td>
                    <td class="text-center" ><?php echo e(number_format($paid,2)); ?></td>
                    <td class="text-center" ><?php echo e(number_format($due,2)); ?></td>
                    <td class="text-center" >
                        <input type="number" name="paid[]" value="<?php echo e($payment_amount); ?>" class="payment payment<?php echo e($profit->bill_no); ?> form-control text-right pr-2" 
                        onclick="this.select()" onkeyup="paymentf('<?php echo e($profit->bill_no); ?>')" onchange="paymentf('<?php echo e($profit->bill_no); ?>')" <?php echo e($read); ?> >
                    </td>                                     
                    <td class="text-center" >
                        <input type="number" name="loan[]" value="<?php echo e($deduct_amount); ?>" class="loan loan<?php echo e($profit->bill_no); ?> form-control text-right pr-2" 
                        onclick="this.select()" onkeyup="loanf('<?php echo e($profit->bill_no); ?>')" onchange="loanf('<?php echo e($profit->bill_no); ?>')" <?php echo e($read); ?> >
                    </td>   
                    <td class="text-center" >
                        <input type="number" value="<?php echo e($remaining); ?>" class="remaining remaining<?php echo e($profit->bill_no); ?> form-control text-right pr-2" readonly="true" >
                    </td>   
                    <td class="text-center align-middle" >
                        <input type="checkbox" name="selectedBill[]" class="form-control selectedBill<?php echo e($profit->bill_no); ?>" onclick="selectedBill('<?php echo e($profit->bill_no); ?>')" <?php echo e($checked); ?> >
                    </td>                                  
                </tr>          
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <th class="text-right pr-2" colspan="5">Total</th>
                <th>
                    <?php echo e(number_format($profits->sum('due'),2)); ?>

                    <input type="hidden" value="<?php echo e($profits->sum('due')); ?>" class="form-control text-right pr-2" id="totalDue" readonly autocomplete="off">
                </th>
                <th>
                    <input type="text" name="total_paid" value="<?php echo e($payment->paid_amount); ?>" class="form-control text-right pr-2" id="totalPayment" readonly autocomplete="off">
                </th>
                <th>
                    <input type="text" name="total_deduct" value="<?php echo e($payment->deduct_amount); ?>" class="form-control text-right pr-2" id="totalDeduct" readonly autocomplete="off">
                </th>
                <th></th>
          </tr>
        </tbody>        
      </table>
    </div>
    <div class="col-md-3">
      <label for="paymentType" class="mb-0 font-weight-bold">Payment Type:</label>
      <select name="payment_type" class="form-control" id="paymentType" required>
        <option value="">Select payment type</option>
        <option value="cash" <?php echo e($payment->payment_type == 'cash'? 'selected':''); ?> >Cash</option>
        <option value="bank" <?php echo e($payment->payment_type == 'bank'? 'selected':''); ?> >Bank</option>
      </select>
    </div>
    <div class="col-md-12 text-right" >
      
      <button type="submit" class="btn btn-primary"  >Submit</button>
    </div>
  </form>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <script>

    // paid amount function
    function paidAmountf(paidAmount){
      let total = $("input[name='selectedBill[]']:checked").length;  
      if(total==0){
        autoDistribution(paidAmount);
      }
      remaining()
      totalPayment();
      totalDeduct();
    };

    // bill select function 
    function selectedBill(billNo){
      let due = $('.due'+billNo).val();
      let paidAmount = $('#paidAmount').val();
      let remain = $('#remaining').val();
      total = $("input[name='selectedBill[]']:checked").length;
      if($('.selectedBill'+billNo).is(':checked')){
        if(total == 1){
          $('.payment').val(0);
          $('.loan').val(0);
          if(parseInt(paidAmount) > parseInt(due)){
            $('.payment'+billNo).val(due);
            $('.remaining'+billNo).val(0);
          }else{
            let rest = parseInt(due) - parseInt(paidAmount);
            $('.payment'+billNo).val(paidAmount);
            $('.remaining'+billNo).val(rest);
          }
        }else{
          if(parseInt(remain) > parseInt(due)){
            $('.payment'+billNo).val(due);
            $('.remaining'+billNo).val(0);
          }else{
            let rest = parseInt(due) - parseInt(remain);
            $('.payment'+billNo).val(remain);
            $('.remaining'+billNo).val(rest);
          }
        }
        $('.payment'+billNo+', .loan'+billNo).removeAttr("readonly");
        
      }else{
        $('.remaining'+billNo).val(due);
        $('.payment'+billNo+', .loan'+billNo).val(0).attr("readonly","true");
        if(total == 0){
          autoDistribution(paidAmount);
        }
      }
      remaining()
      totalPayment();
      totalDeduct();
    }

    // total payment function
    function totalPayment(){
      let totalPayment = 0;
      let totalLoan = 0;
      let paidAmount = $('#paidAmount').val();
      $("input[class *= 'bill_no']").each(function(){
        let billNo = $(this).val();
        let payment = $('.payment'+billNo).val();
        let loan = $('.loan'+billNo).val();
        totalPayment = parseInt(payment) + parseInt(totalPayment);        
        totalLoan = parseInt(totalLoan) + parseInt(loan);        
      });
      let remaining = parseInt(paidAmount) - (parseInt(totalPayment) + parseInt(totalLoan));
      $('#totalPayment').val(totalPayment);
      $('#remaining').val(remaining);
      return totalPayment;
    }

    // total deduct function
    function totalDeduct(){
      let totalDeduct = 0;
      $("input[class *= 'loan']").each(function(){
        let loan = $(this).val();
        totalDeduct = parseInt(loan) + parseInt(totalDeduct);        
      });
      $('#totalDeduct').val(totalDeduct);
      return totalDeduct;
    }

    // remaining function
    function remaining(){
      $("input[class *= 'bill_no']").each(function(){
        let billNo = $(this).val();
        let due = $('.due'+billNo).val();
        let payment = $('.payment'+billNo).val();
        let loan = $('.loan'+billNo).val();
        let remaining = parseInt(due) - (parseInt(payment) + parseInt(loan))
        $('.remaining'+billNo).val(remaining);             
      });
    }

    // 
    function autoDistribution(paidAmount){
      $('.payment').val(0);
      $('.loan').val(0);
      $("input[class *= 'bill_no']").each(function(){
        let billNo = $(this).val();
        let due = $('.due'+billNo).val();
        if(parseInt(paidAmount) > parseInt(due)){
          $('.payment'+billNo).val(due);
          $('.remaining'+billNo).val(0);
          paidAmount = parseInt(paidAmount) - parseInt(due);
        }else{            
          let remaining = parseInt(due) - parseInt(paidAmount);
          $('.payment'+billNo).val(paidAmount);
          $('.remaining'+billNo).val(remaining);     
          return false;                   
        }      
      });
    }
    // // 
    // function selectedDistribution(paidAmount){
    //   $("input[name='selectedBill[]']:checked").each(function(){
    //     let billNo = $(this).val();
    //     let due = $('.due'+billNo).val();
    //     let payment = $('.payment'+billNo).val();
    //     let loan = $('.loan'+billNo).val();
    //     let rest = (parseInt(due) - (parseInt(loan)+parseInt(payment)))
    //     if(parseInt(paidAmount) > parseInt(rest)){
    //       let totalPayment = parseInt(payment)+parseInt(rest);
    //       $('.payment'+billNo).val(totalPayment);
    //       $('.remaining'+billNo).val(0);
    //       paidAmount = parseInt(paidAmount) - parseInt(totalPayment);
    //     }else{            
    //       let remaining = parseInt(due) - parseInt(paidAmount);
    //       $('.payment'+billNo).val(paidAmount);
    //       $('.remaining'+billNo).val(remaining);     
    //       return false;                   
    //     }      
    //   });
    // }

    // payment amount change function
    function paymentf(billNo){
      paymentCalculation(billNo,type="payment");
    }
    
    // loan amount change function
    function loanf(billNo){
      paymentCalculation(billNo,type="loan");
    }

    function paymentCalculation(billNo,type){
      let paidAmount = $('#paidAmount').val();
      let due = $('.due'+billNo).val();
      let payment = $('.payment'+billNo).val();
      let loan = $('.loan'+billNo).val();
      let total = parseInt(payment) + parseInt(loan);
      if(parseInt(total) > parseInt(due)){
        $('.'+type+''+billNo).val(0);
        swal({
          title: "Invalid!",
          text: "Total Loan and Payment amount is Greater Than Due amount!",
          icon: "warning",
          button: "Okay, I will check!",
        });
      }
      let totalPaymentt = totalPayment();
      if(parseInt(totalPaymentt) > parseInt(paidAmount)){
        $('.'+type+''+billNo).val(0);
        swal({
          title: "Invalid!",
          text: "Total Loan and Payment amount is Greater Than Due amount!",
          icon: "warning",
          button: "Okay, I will check!",
        });        
      }

      totalPayment();
      totalDeduct();
      remaining()
    }

    // payment form submit function
    $('#paymentForm').on('submit', function(){
      let remaining = $('#remaining').val()
      let dueLoan = $('#dueLoan').val()
      let totalDeduct = $('#totalDeduct').val()
      if(parseInt(remaining)>0 || parseInt(remaining)<0){
        swal({
          title: "Invalid!",
          text: "Total Payment and Distribution payment is mismatch!",
          icon: "warning",
          button: "Okay, I will check!",
        });
        return false;
      }
      if(parseInt(totalDeduct) > parseInt(dueLoan)){
        swal({
          title: "Invalid!",
          text: "Total Loan Deduct is greater than Due Loan amount!",
          icon: "warning",
          button: "Okay, I will check!",
        });
        return false;
      }
      $('#loader').removeClass('d-none');
    });



  </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/profit_payment_edit.blade.php ENDPATH**/ ?>