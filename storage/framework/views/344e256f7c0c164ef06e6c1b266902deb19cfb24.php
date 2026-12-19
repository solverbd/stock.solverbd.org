

<?php $__env->startSection('title', 'Approve | TADA Payment'); ?>

<?php $__env->startPush('css'); ?>
    <style>
    
    /*.checked{
      position: fixed;
      right: 10%;
      top: 20px;
      z-index: 999;
    }*/

    .carousel-control-prev, .carousel-control-next{
      width: 25px; background: black;
    }

      .page{        
        max-width: 24cm;
        height: 37cm;
        padding: .50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 5.2cm;
      }

      .content{        
        width: 100%;
        height: 25cm;
        background: ;              
      }

      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 1.8cm;
      }

      .table td{
        padding: 0;
        border: 1px solid;
      }
      .table td p{
        line-height: 15px;
        margin: 0;
        padding: 0;
        margin-left: 5px;
      }
      
    </style>


<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Pending TADA Payment </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending TADA Payment</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  
  
  <div class="slider-area">
    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">

        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="carousel-item <?php if($key == 0): ?> active <?php endif; ?> " data-interval="10000"> 
            
            <div class="page">
              <div class="header">
                  <div class="banner">
                    <div style="display: block; width: 100%">
                      <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="60px" width="350px" style="float: right; margin-left: 10px;" >
                    </div>
                  </div>
                  <div class="2nd" style="width: 100%; height: 1.70cm;">
                    <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                      Payment Date: <?php echo e(date('F d, Y', strtotime($data->payment_date))); ?>

                      <br>
                      Payment Entry Date: <?php echo e($data->created_at->format('F d, Y')); ?> <br>
                      
                    </div>

                    <div class="2nd-right" style="width: 55%; float: right; text-align: right;">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                       <span style="width: 130px; display: inline-block; font-weight: bold;">Payment ID</span>: <?php echo e($data->payment_id); ?>

                      </p>
                    </div>
                  </div>
                  <div class="address" >
                    <h6 class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
                    <h6  class="text-uppercase" style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->middle_name); ?> <?php echo e($data->employee->last_name); ?> </h6>
                    <h6 style="font-weight: bold; text-align: center;">
                      <span style="border-bottom: 1px solid;">TADA</span>
                    </h6>
                  </div>
              </div>


              <div class="content">                
                <table class="table table-bordered table-responsive">
                  <tr class="text-center text-capitalize font-weight-bold" >
                   <td  class="align-middle" style="width: 40px; padding: 5px;" >SL</td>
                    <td class="align-middle"  style="width: 200px; padding: 5px;" >TADA</td>
                    <td class="align-middle"  style="width: 100px; padding: 5px;" >Net TADA</td>
                    <td class="align-middle" style="width: 110px; padding: 5px;" >Previous Paid Amount</td>
                    <td style="width: 130px; padding: 5px;" >Current Payment Amount</td>
                    <td class="align-middle"  style="width: 130px; padding: 5px;" >Remaing Due</td>
                  </tr>
                  <tbody style="border: 1px solid;" > 
                    <?php if(isset($data->details)): ?>
                      <?php $__currentLoopData = $data->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyt=>$tada): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td><?php echo e(++$keyt); ?></td>
                          <td>
                            ID: <?php echo e($tada->tada_id); ?> <br>
                            Tada Date: <?php echo e(date('F d, Y', strtotime($tada->tada_master->tada_date))); ?> <br>
                            Entry Date: <?php echo e(date('F d, Y', strtotime($tada->tada_master->created_at))); ?> <br>

                          </td>
                          <td class="text-right pr-1" ><?php echo e(number_format($tada->tada_master->net_amount,2)); ?></td>
                          <td class="text-right pr-1" ><?php echo e(number_format($tada->tada_master->paid_amount-$tada->amount,2)); ?></td>
                          <td class="text-right pr-1" ><?php echo e(number_format($tada->amount,2)); ?></td>
                          <td class="text-right pr-1" ><?php echo e(number_format($tada->tada_master->due_amount,2)); ?></td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                    <tr>
                        <td colspan="4" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Payment:</td>
                        <td class="text-right pr-1 font-weight-bold" ><?php echo e(number_format($data->total_payment,2)); ?></td>
                      </tr>
                      <tr>
                        <td class="font-weight-bold text-capitalize" colspan="6">In Word: <?php echo e(NumConvert::word($data->total_payment)); ?> taka only.</td>
                      </tr>
                  </tbody>
                </table>

                <div class="row terms-condition font-weight-bold ">                  

                  <div class="col-md-2">
                    <div class="form-group">
                      <label for="epayment_type" class="mb-0">Payment Type:</label> <br>
                      <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($data->payment_type); ?>" readonly="true" />
                    </div>
                  </div>

                  <div class="col-md-2">
                    <div class="form-group">
                      <label for="emoney_receipt_type" class="mb-0">Payment Method:</label> <br>
                      <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($data->payment_method); ?>" readonly="true" />
                    </div>
                  </div>

                  <?php if($data->payment_method == 'bank'): ?> 
                    <div class="col-md-5 ebank_sec">
                      <div class="form-gorup">
                        <label for="ebank" class="mb-0">Bank account:</label> <br>
                        <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($data->bank->bank_account->bank_name); ?>; <?php echo e($data->bank->bank_account->account_name); ?>; <?php echo e($data->bank->bank_account->account_no); ?> " readonly="true">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_no" class="mb-0">Cheque/deposite slip no:</label> <br>
                        <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($data->bank->cheque_no); ?>" readonly="true">
                      </div>
                    </div>

                    <div class="col-md-3 ebank_sec">
                      <div class="form-gorup">
                        <label for="echeque_date" class="mb-0">Cheque/deposite slip date:</label> <br>
                        <input class="font-weight-bold form-control " readonly="true" value="<?php echo e(date('d-m-Y', strtotime($data->bank->cheque_date))); ?>" readonly="true">
                      </div>
                    </div>
                  <?php elseif($data->payment_method == 'bkash' || $data->payment_method == 'nagad' || $data->payment_method == 'rocket' ): ?>   
                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="esender_mobile" class="mb-0">Sender Mobile No:</label> <br>
                          <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($data->mobile->account->account_no); ?>" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="ereceiver_mobile" class="mb-0">Receiver Mobile No:</label> <br>
                          <input class="font-weight-bold form-control " readonly="true" value="<?php echo e($data->mobile->receiver_mobile); ?>" readonly="true" />
                        </div>
                      </div>

                      <div class="col-md-3  emobile_section">
                        <div class="form-gorup">
                          <label for="etransection_id" class="mb-0">Transection ID:</label> <br>
                          <input class="font-weight-bold text-capitalize form-control " readonly="true" value="<?php echo e($data->mobile->transection_id); ?>" readonly="true" />
                        </div>
                      </div>
                  <?php endif; ?>    
                </div>
                <a href="<?php echo e(route('report_approve.tada-payment-approve',$data->payment_id)); ?>" class="btn btn-sm btn-primary checked float-right mr-5 mt-2">Approve</a>                
              </div>



              <div class="footer">

                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">Payment BY </span><br>
                    <span style=" font-weight: bold;" ><?php echo e($data->payment_user->first_name); ?> <?php echo e($data->payment_user->middle_name); ?> <?php echo e($data->payment_user->last_name); ?></span>

                  </div>
                  
                  <div style="width: 55%; float: right;">                  
                    <span style="border-top: 1px solid; text-align: left; font-weight: bold;">  </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">CHECKED BY </span>                  
                  </div>
                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </div>

  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  
  <script>
    
    var token = $('#token').val();
    $('.carousel').carousel({
      interval: false,
    });

    


      // distribution type
    function distribution_typef(receipt_no) {
      var distribution_type = $('.distribution_type'+receipt_no).val();
      if (distribution_type != '' && distribution_type != 'cash') {
        $.ajax({
          type:'post',
          url:'<?php echo e(route('report_approve.account-select')); ?>',
          data:{
            'distribution_type':distribution_type, '_token':token,
          },
          success:function(result){
            $('.account_id'+receipt_no).html(result);
          }
        });
      }else{
        if (distribution_type == 'cash') {
          var text = '<option value="">account not required</option>';
        }else{
          var text = '<option value="">account not found</option>';
        }
        
        $('.account_id'+receipt_no).html(text);
      }
    }



      // add more function
    function add_moref(receipt_no) {
      var count = $('.count'+receipt_no).val();
      total = parseInt(count)+1;
      var id = receipt_no+''+total;
      var add = ' <tr class="remove'+receipt_no+total+'">                        <td class="align-middle p-1" >  <input type="hidden" class="form-control receipt_no'+id+' "  value="'+receipt_no+'"  >     <input type="hidden" class="form-control check'+receipt_no+' "  value="'+id+'"  >       <select name="distribution_type[]" class="form-control  distribution_type'+id+' distribution_type'+receipt_no+'  " onchange="distribution_typef('+id+')"  >                            <option value="">Select distribution type</option>                          <option value="bank">Bank</option>                            <option value="bkash">Bkash</option>                            <option value="cash">Cash</option>                            <option value="nagad">Nagad</option>                            <option value="rocket">Rocket</option>                                                      </select>                        </td>                        <td class="align-middle p-1" >                             <select name="account_id[]" class="form-control    account_id'+id+' account_id'+receipt_no+' "  >                            <option value="">account not found</option>                                                      </select>                        </td>                        <td class="align-middle p-1"  style="width: 170px;" >                          <input type="text" class="form-control distribution_amount'+id+' distribution_amount'+receipt_no+'  text-right " name="distribution_amount[]" placeholder="Enter distribution amount" value="0" onclick="this.select()" onkeyup="distribution_amountf('+id+')"   autocomplete="off" >                        </td>                        <td class="align-middle text-center" >                          <i class="fa fa-minus btn btn-sm btn-primary" onclick="removef('+id+')"  ></i>                        </td>                      </tr>';
        $('.add_more'+receipt_no).append(add);
        $('.count'+receipt_no).val(total);
    }


    // remove function
    function removef(id) {
      var receipt_no = $('.receipt_no'+id).val();
      var total_payment = $('.total_payment'+receipt_no).val();
      var sum = 0;
      $('.remove'+id).remove();
      $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
        var amount = $(this).val();
        amount = amount.replace(/,/, "");
        sum = parseInt(sum) + parseInt(amount);
      });
      var remainig = parseInt(total_payment) - parseInt(sum);
      $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
      $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));
      
    }

  // number format
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    };

      // number format
    const formatToCurrencyFloat = amount => {           
      return amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, "$&,");
    };


      // cash funciton
    function distribution_amountf(id) {
      var receipt_no = $('.receipt_no'+id).val();
      var total_payment = $('.total_payment'+receipt_no).val();
      var distribution_amount = $('.distribution_amount'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var sum = 0;
      if (distribution_amount.match(exp)) {        
        swal('Oops!!! Invalid distribution amount.');
        $('.distribution_amount'+id).val(0);        
        $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
          var amount = $(this).val();
          amount = amount.replace(/,/, "");
          sum = parseInt(sum) + parseInt(amount);
        });
        var remainig = parseInt(total_payment) - parseInt(sum);
        $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
        $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));        
      }else{
        if (distribution_amount == '') {
          distribution_amount = 0;
        }else{
          distribution_amount = distribution_amount.replace(/,/, "");
        }        
        $('.distribution_amount'+id).val(formatToCurrencyInteger(parseInt(distribution_amount)));          
        $("input[class *='distribution_amount"+receipt_no+"']").each(function(){
          var amount = $(this).val();
          amount = amount.replace(/,/, "");
          sum = parseInt(sum) + parseInt(amount);
        });

        if (parseInt(sum)>parseInt(total_payment)) {
          swal('Oops!!! distribution amount is greater than payment amount.');
          $('.distribution_amount'+id).val(0);      
          var net_sum = parseInt(sum) - parseInt(distribution_amount)
          var remainig = parseInt(total_payment) - parseInt(net_sum);
          $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
          $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(net_sum));
        }else{
          var remainig = parseInt(total_payment) - parseInt(sum);
          $('.remaining_amount'+receipt_no).text(formatToCurrencyInteger(remainig));
          $('.total_distribution'+receipt_no).text(formatToCurrencyInteger(sum));
        }
        
      }
    }


      // submit function
    function submitf(receipt_no) {
      var total_payment = $('.total_payment'+receipt_no).val();
      var sum = 0;
      var error = '';
      var error_msg = '';
      var cash_sum = 0;
      var other_sum = 0;
      $('input[class *="check'+receipt_no+'"]').each(function() {
          var  id = $(this).val();
          var distribution_type = $('.distribution_type'+id).val();
          var account_id = $('.account_id'+id).val();
          var distribution_amount = $('.distribution_amount'+id).val();
          distribution_amount = distribution_amount.replace(/,/, "");
          if (distribution_type == '') {
            error = 'error';
            error_msg += '\nDistribution type is required!';
            $(this).addClass('border-danger');
          }else{
            if (distribution_type != 'cash') {
              if (account_id == '') {
                error = 'error';
                error_msg += '\nAccount is required!';
              }
            }
          }

          if (distribution_amount == '') {
            error = 'error';
            error_msg += '\nDistribution amount is required!';
            distribution_amount = 0;
          }
          if (distribution_type == 'cash') {
            cash_sum = parseInt(cash_sum) + parseInt(distribution_amount);
          }else{
            other_sum = parseInt(other_sum) + parseInt(distribution_amount);
          }
          sum = parseInt(sum) + parseInt(distribution_amount);

      });
      $('.cash_amount'+receipt_no).val(cash_sum);
      $('.other_amount'+receipt_no).val(other_sum);
      if (parseInt(total_payment)>parseInt(sum)) {
        error = 'error';
        error_msg += '\nPayment amount and distribution amount is mismatch!';
      }

      if (error == 'error') {
        swal({
          text: error_msg,
          icon: "warning",
        });
      }else{
        $('.submit'+receipt_no).attr('disabled','disabled');
        $('#approveForm'+receipt_no).submit();
      }

      
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/approve/pending_tada_payment.blade.php ENDPATH**/ ?>