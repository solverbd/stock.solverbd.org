

<?php $__env->startSection('title','Apps | Driver Overtime Payment'); ?>

<?php $__env->startSection('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">
  <style>
    .check{
      height: 22px;
    }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-paypal"></i> Driver Overtime Payment </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Apps</a></li>
        <li class="breadcrumb-item"><a href="#">Driver Overtime Payment</a></li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
  
  <div class="row content-background pt-2 mt-2 d-flex"  >
    <div class="ml-3 pb-2">
      <div class="form-group mb-0 radio-active form_type_new" onclick="newf()">
        <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="new" id="new"  checked="checked" >
        <label class="form-check-label font-weight-bold" for="new">New Payment</label>
      </div>
    </div>

    <div class="ml-3 pb-2">
      <div class="form-group mb-0 radio-inactive form_type_clear" onclick="clearf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="clear" id="clear" >
          <label class="form-check-label font-weight-bold" for="clear">Clear All</label>
      </div>
    </div>

    <div class="ml-3 pb-2">
      <div class="form-group mb-0 radio-inactive form_type_edit" onclick="editf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="edit" id="edit" >
          <label class="form-check-label font-weight-bold" for="edit">Payment Edit </label>
      </div>
    </div>
    

    <div class="ml-3 pb-2">
      <div class="form-group mb-0 radio-inactive form_type_delete" onclick="deletef()">
        <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="delete" id="delete" >
        <label class="form-check-label font-weight-bold" for="delete">Payment Delete</label>
      </div>
    </div>
  </div>
      
      
  <form  action="<?php echo e(route('apps.overtime-payment.store')); ?>" method="post" id="receipt_submit" class="content-background mt-2 p-2 row default_section" enctype="multipart/form-data">        	
  	<?php echo csrf_field(); ?>
  	<div class="col-xl-6 col-md-6 px-1 col-12 col-sm-6">
      <div class="form-group mb-1">
        <label for="driver_id" class="font-weight-bold mb-0">Driver: </label>
        <select name="driver_id" class="form-control" id="driver_id" required="true" onchange="driverf(value)" >
          <option value="">Select Driver</option>                  
            <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>                          
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
        </select>
      </div>
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
      <div class="form-group mb-1 " >
        <label for="payment_date" class="font-weight-bold mb-0">Payment Date: </label>
        <input type="text" name="payment_date" id="payment_date" class="date payment_date text-center form-control" value="<?php echo e(date('d-m-Y')); ?>">
      </div> 
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
      <div class="form-group mb-1">
        <label for="payment_amount" class="font-weight-bold mb-0">Payment Amount:</label>                
        <input type="text" name="payment_amount" id="payment_amount" onkeyup="payment_amountf(value)" class="form-control text-right pr-2" value="0" autocomplete="off" onclick="this.select()" >                
      </div>
    </div>
    
    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
      <div class="form-group mb-1">
        <label for="remaining_amount" class="font-weight-bold mb-0">Remaining Amount:</label>                
        <input type="text" name="remaining_amount" id="remaining_amount" class="form-control text-right pr-2" value="0" readonly="true" autocomplete="off" onclick="this.select()" >                
      </div>
    </div>

    <table class="table col-md-12">
      <thead class="bg-primary" >
        <th class="align-middle text-center" >SL</th>
        <th class="align-middle text-center" >Date</th>
        <th class="align-middle text-center" >Schedule ID</th>
        <th class="align-middle text-center" >Over Time</th>
        <th class="align-middle text-center" >Over Amount</th>
        <th class="align-middle text-center" >Payment</th>
        <th class="align-middle text-center" >Action</th>
      </thead>
      <tbody class="schedule_list">
        <tr>
          <td colspan="7" class="font-weight-bold text-center" >No Over Time Schedule</td>
        </tr>
      </tbody>
    </table>

    <div class="col-xl-12 col-md-6 px-1 col-12 col-sm-9">
      <div class="form-group mb-1">
        <label for="note" class="font-weight-bold mb-0">Note:</label>
        <input type="text" name="note" class="form-control note" id="note" placeholder="Note" autocomplete="off" >
      </div>
    </div>

    <div class="col-xl-3 col-md-3 px-1 col-12 col-sm-6">
      <div class="form-group mb-1">
        <label for="payment_method" class="font-weight-bold mb-0">Payment Method:</label>
        <select name="payment_method" onchange="paymentf(value)" id="payment_method" class="form-control">
          <option value="">Select Payment Method</option>                      
          <option value="bank">Bank</option>
          <option value="bkash">Bkash</option>
          <option value="cash">Cash</option>
          <option value="nagad">Nagad</option>
          <option value="rocket">Rocket</option>                      
        </select>
      </div>
    </div>

      
    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none bank_sec ">
      <div class="form-group mb-1">
        <label for="bank_id" class="font-weight-bold mb-0">Bank Account:</label>
        <select name="bank_id" class="form-control bank_id" id="bank_id" >
          <option value="">Select bank account</option>
        </select>
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none bank_sec">
      <div class="form-group mb-1">
        <label for="bank_transection_id" class="font-weight-bold mb-0">Transection ID:</label>
        <input type="text" name="bank_transection_id" class="form-control" id="bank_transection_id" placeholder="Enter transection id/no" autocomplete="off">
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none bank_sec">
      <div class="form-group mb-1">
        <label for="document" class="font-weight-bold mb-0">Transection Document:</label>
        <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip no">
      </div>
    </div>
      

      
    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="mobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
        <select name="mobile_banking_id" class="form-control mobile_banking_id" id="mobile_banking_id">
          <option value="">Select account</option>
        </select>
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="receiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
        <input type="text" name="receiver_mobile" class="form-control" id="receiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="transection_id" class="font-weight-bold mb-0">Transection ID:</label>
        <input type="text" name="transection_id" class="form-control" id="transection_id" placeholder="Enter transection id" autocomplete="off">
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="mobile_document" class="font-weight-bold mb-0">Transection Document:</label>
        <input type="file" name="mobile_document" class="form-control" id="mobile_document" placeholder="Enter transection document">
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="cash_out_charge" class="font-weight-bold mb-0">Cash Out Charge:</label>
        <input type="number" name="cash_out_charge" class="form-control" id="cash_out_charge" min="0" placeholder="Cash out charge" >
      </div>
    </div>

    <div class="col-xl-3 col-md-3 col-12 col-sm-6 px-1 d-none mobile_section">
      <div class="form-group mb-1">
        <label for="transaction_fee" class="font-weight-bold mb-0">Transaction Fee:</label>
        <input type="number" name="transaction_fee" class="form-control" id="transaction_fee" min="0" placeholder="Transaction fee" >
      </div>
    </div>
        

    <div class="col-md-12 px-1 text-right mt-2 bg-secondary py-2">
      <button type="button" onclick="submitf()" class="btn submit_btn btn-primary">Payment Submit</button>
    </div>        
  </form> 

  
	<form  action="<?php echo e(route('apps.overtime-payment.update')); ?>" class="d-none edit_section" method="post" id="receipt_update" enctype="multipart/form-data">
		<?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
		<div class="row p-2 mt-2 content-background">
			<div class="col-xl-8 col-md-8 col-sm-8 col-12 px-1">
				<div class="form-group mb-1">
				<label for="edriver_id" class="font-weight-bold mb-0">Driver: </label>
				<select name="edriver_id" id="edriver_id" class="form-control" required="true" onchange="driverPaymentf(value)" >
					<option value="">Select Driver</option>                  
					<?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
				</select>
				</div>
			</div>

			<div class="col-xl-4 col-md-4 col-sm-4 col-12 px-1">
				<div class="form-group mb-1 " >
					<label for="payment_id" class="font-weight-bold mb-0">Payment ID: </label>
					<select name="epayment_id" class="form-control payment_id" id="payment_id" onchange="PaymentDetailf(value)">
					<option value="">Select payment id</option>
					</select>
				</div> 
			</div>		        
		</div>
		<div class="row edit_payment_result mt-2 p-2 content-background"></div> 
	</form> 

  
	<form  action="<?php echo e(route('apps.overtime-payment.delete')); ?>" class="d-none delete_section" method="post" id="deleteForm" enctype="multipart/form-data">
		<?php echo csrf_field(); ?>
    <?php echo method_field("DELETE"); ?>
    <div class="row p-2 mt-2 content-background">
      <div class="col-xl-8 col-md-8 col-sm-8 col-12 px-1">
        <div class="form-group mb-1">
        <label for="ddriver_id" class="font-weight-bold mb-0">Driver: </label>
        <select name="ddriver_id" id="ddriver_id" class="form-control" id="ddriver_id" required="true" onchange="driverPaymentf(value)" >
          <option value="">Select Driver</option>                  
          <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
        </select>
        </div>
      </div>

      <div class="col-xl-4 col-md-4 col-sm-4 col-12 px-1">
        <div class="form-group mb-1 " >
          <label for="dpayment_id" class="font-weight-bold mb-0">Payment ID: </label>
          <select name="" class="form-control dpayment_id" id="dpayment_id" onchange="PaymentDetailf(value)">
          <option value="">Select payment id</option>
          </select>
        </div> 
      </div>            
    </div>
    <div class="row delete_payment_result mt-2 p-2 content-background"></div> 
	</form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    });

    // new function
    function newf() { 
			$('.default_section').removeClass('d-none');
      $('.delete_section').addClass('d-none');
	  	$('#driver_id').val('');
	  	$('#payment_amount').val(0);
	  	$('#remaining_amount').val(0);
	  	$('.schedule_list').html('');
	  	$('#note').val('');
	  	$('#payment_method').val('');
	  	$('.bank_sec').addClass('d-none');
	  	$('.mobile_section').addClass('d-none');
      $('.edit_section').addClass('d-none');
      $('.edit_payment_result').html('');
      $('.delete_payment_result').html('');


			$('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);
      $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_clear, .form_type_edit, .form_type_delete').removeClass('radio-active').addClass('radio-inactive');

    }

    // clear function
    function clearf() { 
			$('.default_section').addClass('d-none');
      $('.edit_section').addClass('d-none');
      $('.delete_section').addClass('d-none');
      $('.schedule_list').html('');
      $('.edit_payment_result').html('');
      $('.delete_payment_result').html('');

			$('.custom_form-check-input').prop('checked', false);
      $('#clear').prop('checked', true);
      $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_new, .form_type_edit, .form_type_delete').removeClass('radio-active').addClass('radio-inactive');

    }

    // edit function
    function editf() { 
			$('.default_section').addClass('d-none');
			$('.edit_section').removeClass('d-none');
      $('.delete_section').addClass('d-none');
      $('#edriver_id').val('');
      $('#payment_id').html('');
      $('.edit_payment_result').html('');
      $('.schedule_list').html('');
      $('.delete_payment_result').html('');

			$('.custom_form-check-input').prop('checked', false);
      $('#edit').prop('checked', true);
      $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_new, .form_type_clear, .form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }

    // edit function
    function deletef() { 
			$('.default_section').addClass('d-none');
			$('.edit_section').addClass('d-none');
			$('.delete_section').removeClass('d-none');
      $('#edriver_id').val('');
      $('#payment_id').html('');
      $('#ddriver_id').val('');
      $('#dpayment_id').html('');
      $('.delete_payment_result').html('');
      $('.schedule_list').html('');
      $('.edit_payment_result').html('');

			$('.custom_form-check-input').prop('checked', false);
      $('#delete').prop('checked', true);
      $('.form_type_delete').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_new, .form_type_clear, .form_type_edit').removeClass('radio-active').addClass('radio-inactive');
    }
      
    // payment type function
    function paymentf(payment_method) {
      var type = $("input[name='receipt_ccc']:checked").val();
      if (payment_method != 'cash' && payment_method != '') {
        $.ajax({
          type:'post',
          url:'<?php echo e(route('report_approve.account-select')); ?>',
          data:{
            'distribution_type':payment_method, '_token':token,
          },
            success:function(result){
              if (type == 'new') {
                if(payment_method == 'bank'){
                  $('.bank_sec').removeClass('d-none');
                  $('.mobile_section').addClass('d-none');
                  $('#mobile_banking_id').val('');
                  $('#receiver_mobile').val('');
                  $('#transection_id').val('');
                  $('#mobile_document').val('');
                  $('#cash_out_charge').val('');
                  $('#transaction_fee').val('');
                  $('#bank_id').html(result);
                  $('#mobile_banking_id').html('');
                }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
                  $('.mobile_section').removeClass('d-none');
                  $('.bank_sec').addClass('d-none');
                  $('#bank_id').val('');
                  $('#bank_transection_id').val('');
                  $('#document').val('');
                  $('#cash_out_charge').val('');
                  $('#transaction_fee').val('');
                  $('#mobile_banking_id').html(result);
                  $('#bank_id').html('');
                }else{
                  $('.bank_sec').addClass('d-none');
                  $('#bank_id').val('');
                  $('#bank_transection_id').val('');
                  $('#document').val('');
                  $('.mobile_section').addClass('d-none');
                  $('#mobile_banking_id').val('');
                  $('#receiver_mobile').val('');
                  $('#transection_id').val('');
                  $('#mobile_document').val('');
                  $('#cash_out_charge').val('');
                  $('#transaction_fee').val('');
                  $('#bank_id').html('');
                  $('#mobile_banking_id').html('');
                }
              }else{
                if(payment_method == 'bank'){
                  $('.ebank_sec').removeClass('d-none');
                  $('.emobile_section').addClass('d-none');
                  $('#emobile_banking_id').val('');
                  $('#ereceiver_mobile').val('');
                  $('#etransection_id').val('');
                  $('#emobile_document').val('');
                  $('#ecash_out_charge').val('');
                  $('#etransaction_fee').val('');
                  $('#ebank_id').html(result);
                  $('#emobile_banking_id').html('');
                }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
                  $('.emobile_section').removeClass('d-none');
                  $('.ebank_sec').addClass('d-none');
                  $('#ebank_id').val('');
                  $('#ebank_transection_id').val('');
                  $('#edocument').val('');
                  $('#ecash_out_charge').val('');
                  $('#etransaction_fee').val('');
                  $('#emobile_banking_id').html(result);
                  $('#ebank_id').html('');
                }else{
                  $('.ebank_sec').addClass('d-none');
                  $('#ebank_id').val('');
                  $('#ebank_transection_id').val('');
                  $('#edocument').val('');
                  $('.emobile_section').addClass('d-none');
                  $('#emobile_banking_id').val('');
                  $('#ereceiver_mobile').val('');
                  $('#etransection_id').val('');
                  $('#emobile_document').val('');
                  $('#ecash_out_charge').val('');
                  $('#etransaction_fee').val('');
                  $('#ebank_id').html('');
                  $('#emobile_banking_id').html('');
                }
              }       
            }
        });
      }else{
        if (type == 'new') {
          $('.bank_sec').addClass('d-none');
          $('#bank_id').val('');
          $('#bank_transection_id').val('');
          $('#document').val('');
          $('.mobile_section').addClass('d-none');
          $('#mobile_banking_id').val('');
          $('#receiver_mobile').val('');
          $('#transection_id').val('');
          $('#mobile_document').val('');
          $('#ecash_out_charge').val('');
          $('#etransaction_fee').val('');
        }else{
          $('.ebank_sec').addClass('d-none');
          $('#ebank').val('');
          $('#ebank_transection_id').val('');
          $('#edocument').val('');
          $('.emobile_section').addClass('d-none');
          $('#esender_mobile').val('');
          $('#ereceiver_mobile').val('');
          $('#etransection_id').val('');
          $('#emobile_document').val('');
          $('#ecash_out_charge').val('');
          $('#etransaction_fee').val('');
        }
      }      
    }

    // driver on change function
    function driverf(driver_id) {
      var formType = $('input[name=receipt_ccc]:checked').val();
      if (driver_id.length) {
        $.ajax({
          type: "get",
          url: "<?php echo e(url('apps/overtime-payment/overtime-schedule')); ?>/"+driver_id,
          success: function(result){
            $('.schedule_list').html(result);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(textStatus);
            console.log(errorThrown);
          }
        })
      }else{

      }
    }

    //payment function
    function payment_amountf(amount) {
      var paid_amount = amount.replace(/,/g , '');
		  var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/;  
      var type = $("input[name='receipt_ccc']:checked").val(); 
      if (amount.length) {
        if (paid_amount.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid number!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          if(type == 'new'){
            $('#payment_amount').val(0);
            $('#remaining_amount').val(0);
          }else{
            $('#epayment_amount').val(0);
            $('#eremaining_amount').val(0);
          }          
          $('.payment').val(0);
        }else{          
          $('.payment').val(0);
          var paid_amountcal = paid_amount;
          var total = 0;
          if($("input[name='check[]']:checked").length){
            $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();
              var due_amount = $('.overtime_amount'+id).val().replace(/,/g , '');
              if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                $('.payment'+id).val(parseFloat(due_amount).toLocaleString());
                paid_amountcal = rest_amount;
                total += parseFloat(due_amount);
              }else{       
                $('.payment'+id).val(parseFloat(paid_amountcal).toLocaleString());
                total += parseFloat(paid_amountcal);
                paid_amountcal = 0;
                $('#remaining_amount').val(0);
                return false;
              }  
            });
          }else{
            $("input[class *= 'schedule_id']").each(function(){
              var id = $(this).val();
              var due_amount = $('.overtime_amount'+id).val().replace(/,/g , '');
              if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                $('.payment'+id).val(parseFloat(due_amount).toLocaleString());
                paid_amountcal = rest_amount;
                total += parseFloat(due_amount);
              }else{       
                $('.payment'+id).val(parseFloat(paid_amountcal).toLocaleString());
                total += parseFloat(paid_amountcal);
                paid_amountcal = 0;
                $('#remaining_amount').val(0);
                return false;
              }  
            });
          } 
        }
      }else{
        $('.payment').val(0);
        $('.total_payment').val(0);
        $('.remaining_amount').val(0);
      }
      total_amountf(); 
    } 

    // tada check function
	  function checkSchedule(schedule_id) {
      var due_amount = $('.overtime_amount'+schedule_id).val().replace(/,/g , '');      
      var type = $("input[name='receipt_ccc']:checked").val(); 
         
      if ($('.check'+schedule_id).is(':checked')) {
        var count = $("input[name='check[]']:checked").length;        
        if (count == 1) {
          $('.payment').val(0);
          if (type == 'new') {
            var paid_amountc = $('#payment_amount').val().replace(/,/g , '');
            $('#remaining_amount').val(parseFloat(paid_amountc).toLocaleString());
          }else{
            var paid_amountc = $('#epayment_amount').val().replace(/,/g , '');
            $('#eremaining_amount').val(parseFloat(paid_amountc).toLocaleString());  
          }
        }
        if (type == 'new') {
          var paid_amount = $('#payment_amount').val().replace(/,/g , '');
          var due_amount = $('.overtime_amount'+schedule_id).val().replace(/,/g , '');
          var total_remaining = $('#remaining_amount').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.payment'+schedule_id).val(parseFloat(due_amount).toLocaleString());
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.payment'+schedule_id).val(parseFloat(total_remaining).toLocaleString());
          } 
        }else{
          var paid_amount = $('#epayment_amount').val().replace(/,/g , '');
          var due_amount = $('.overtime_amount'+schedule_id).val().replace(/,/g , '');
          var total_remaining = $('#eremaining_amount').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.payment'+schedule_id).val(parseFloat(due_amount).toLocaleString());
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.payment'+schedule_id).val(parseFloat(total_remaining).toLocaleString());
          } 
        }
      }else{
        $('.payment'+schedule_id).val(0);
        var type = $("input[name='receipt_ccc']:checked").val(); 
        if (type == 'new') {
          var paid_amountcal = $('#payment_amount').val().replace(/,/g , '');
        }else{
          var paid_amountcal = $('#epayment_amount').val().replace(/,/g , '');
        } 
        if (paid_amountcal == '') {
          paid_amountcal = 0;
        }
        var count = $("input[name='check[]']:checked").length;
        if (count == 0) {
          $('.payment').val(0);
          $("input[class *= 'schedule_id']").each(function(){
            var id = $(this).val();
            var due_amount = $('.overtime_amount'+id).val().replace(/,/g , '');            
            if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
              $('.payment'+id).val(parseFloat(due_amount).toLocaleString());
              paid_amountcal = rest_amount;
            }else{       
              var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
              $('.payment'+id).val(parseFloat(paid_amountcal).toLocaleString());
              paid_amountcal = 0;
              return false;
            }          
          });
        }else{
          $('.payment').val(0);
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();
            var due_amount = $('.overtime_amount'+id).val().replace(/,/g , '');            
            if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
              $('.payment'+id).val(parseFloat(due_amount).toLocaleString());
              paid_amountcal = rest_amount;
            }else{       
              var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
              $('.payment'+id).val(parseFloat(paid_amountcal).toLocaleString());
              paid_amountcal = 0;
              return false;
            }          
          });
        }
      }  
      total_amountf();  
    }


    // total payment amount function
    function total_amountf() {
      var received = 0;  
      var type = $("input[name='receipt_ccc']:checked").val();    
      $("input[name='payment[]']").each(function(){
        var entryAmount = $(this).val().replace(/,/g , '');
        if (entryAmount == '') {
          entryAmount = 0;
        }
        received = parseFloat(received) + parseFloat(entryAmount);        
      }); 
      $('.total_payment').val(parseFloat(received).toLocaleString());
      if (type == 'new') {
        var paid_amountttt = $('#payment_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = parseFloat(paid_amountttt) - parseFloat(received);
        
        $('#remaining_amount').val(parseFloat(rest_amountttt).toLocaleString());
      }else{
        var paid_amountttt = $('#epayment_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = parseFloat(paid_amountttt) - parseFloat(received);
        $('#eremaining_amount').val(parseFloat(rest_amountttt).toLocaleString());
      }
    }

    // submit function
    function submitf() {
      var driver_id = $('#driver_id').val();
      var payment_amount = $('#payment_amount').val().replace(/,/g,'');
      var remaining_amount = $('#remaining_amount').val().replace(/,/g,'');
      var total_overtime = $('.total_overtime').val().replace(/,/g,'');
      var total_payment = $('.total_payment').val().replace(/,/g,'');
      var payment_method = $('#payment_method').val();
      var error = '';
      if (driver_id == '') {
        error += 'Driver is required!\n';
      }
      if (payment_amount == '' || payment_amount == 0) {
        error += 'Payment amount is required!\n';
      }
      if (remaining_amount > 0 || payment_amount != total_payment) {
        error += 'Payment amount and distribution amount is not match!\n';
      }
      if (payment_method == '') {
        error += 'Payment method is required!\n';
      }else{
        if (payment_method == 'bank') {
          var bank_id = $('.bank_id').val();
          var bank_transection_id = $('#bank_transection_id').val();
          var document = $('#document').val();
          if (bank_id == '') {
            error += 'Bank account is required!\n';
          }
          if (bank_transection_id == '') {
            error += 'Bank transection is required!\n';
          }
          if (document == '') {
            error += 'Bank document is required!\n';
          }
        }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
          var mobile_banking_id = $('#mobile_banking_id').val();
          var receiver_mobile = $('#receiver_mobile').val();
          var transection_id = $('#transection_id').val();
          var mobile_document = $('#mobile_document').val();
          var cash_out_charge = $('#cash_out_charge').val();
          var transaction_fee = $('#transaction_fee').val();
          if (mobile_banking_id == '') {
            error += 'Account is required!\n';
          }
          if (receiver_mobile == '') {
            error += 'Receiver mobile is required!\n';
          }
          if (transection_id == '') {
            error += 'Transection id is required!\n';
          }
          if (mobile_document == '') {
            error += 'Document is required!\n';
          }
          if (cash_out_charge == '') {
            error += 'Cash out charge is required!\n';
          }
          if (transaction_fee == '') {
            error += 'Transaction fee is required!\n';
          }
        }
      }
      if (error.length) {
        swal({
          title: 'REQUIRED',
          icon: 'warning',
          text: error,
        });
      } else {
        $('#loader').removeClass('d-none');
        $('#receipt_submit').submit();
      }
    }


    // update function
    function updatef() {
      var payment_amount = $('#epayment_amount').val().replace(/,/g,'');
      var remaining_amount = $('#eremaining_amount').val().replace(/,/g,'');
      var total_overtime = $('.total_overtime').val().replace(/,/g,'');
      var total_payment = $('.total_payment').val().replace(/,/g,'');
      var payment_method = $('#epayment_method').val();
      var error = '';
      if (payment_amount == '' || payment_amount == 0) {
        error += 'Payment amount is required!\n';
      }
      if (remaining_amount > 0 || payment_amount != total_payment) {
        error += 'Payment amount and distribution amount is not match!\n';
      }
      if (payment_method == '') {
        error += 'Payment method is required!\n';
      }else{
        if (payment_method == 'bank') {
          var bank_id = $('.ebank_id').val();
          var bank_transection_id = $('#ebank_transection_id').val();
          if (bank_id == '') {
            error += 'Bank account is required!\n';
          }
          if (bank_transection_id == '') {
            error += 'Bank transection is required!\n';
          }
        }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
          var mobile_banking_id = $('#emobile_banking_id').val();
          var receiver_mobile = $('#ereceiver_mobile').val();
          var transection_id = $('#etransection_id').val();
          var cash_out_charge = $('#ecash_out_charge').val();
          var transaction_fee = $('#etransaction_fee').val();
          if (mobile_banking_id == '') {
            error += 'Account is required!\n';
          }
          if (receiver_mobile == '') {
            error += 'Receiver mobile is required!\n';
          }
          if (transection_id == '') {
            error += 'Transection id is required!\n';
          }
          if (cash_out_charge == '') {
            error += 'Cash out charge is required!\n';
          }
          if (transaction_fee == '') {
            error += 'Transaction fee is required!\n';
          }
        }
      }
      if (error.length) {
        swal({
          title: 'REQUIRED',
          icon: 'warning',
          text: error,
        });
      } else {
        $('#loader').removeClass('d-none');
        $('#receipt_update').submit();
      }
    }

    // driver change for payment id
    function driverPaymentf(driver_id) {
      var formType = $('input[name=receipt_ccc]:checked').val();
      $('.edit_payment_result').html('');
      $('.delete_payment_result').html('');
      if(driver_id.length){
        $.ajax({
          type: "get",
          url: "<?php echo e(url('apps/overtime-payment/payment-select')); ?>/"+driver_id,
          success: function(result){
            if (formType == 'edit') {
              $('#payment_id').html(result);
            } else {
              $('#dpayment_id').html(result);            
            }
          }
        });
      }else{
        $('#payment_id').html('');
        $('#dpayment_id').html('');        
      }
    }

    // driver change for payment id
    function PaymentDetailf(payment_id) {
      var formType = $('input[name=receipt_ccc]:checked').val();
      $('.edit_payment_result').html('');
      $('.delete_payment_result').html('');
      console.log(payment_id);
      if(payment_id.length){
        $.ajax({
          type: "get",
          url: "<?php echo e(url('apps/overtime-payment/payment-details')); ?>/"+payment_id+'/'+formType,
          success: function(result){
            if (formType == 'edit') {
              $('.edit_payment_result').html(result);
            } else {
              $('.delete_payment_result').html(result);            
            }
          }
        });
      }
    }

    // overtime payment delete function
    function payDeletef() {
      swal({
        icon: 'warning',
        title: 'Are you sure?',
        text: 'You want to delete the payment',
        buttons: ['Oh, No', 'Yes, Delete it'],
      }).then(willConfirm => {
        $('#loader').removeClass('d-none');
        $('#deleteForm').submit();
      })
    }

  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps/driver_overtime_payment.blade.php ENDPATH**/ ?>