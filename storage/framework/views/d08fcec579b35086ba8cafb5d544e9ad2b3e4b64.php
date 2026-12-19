

<?php $__env->startSection('title','Apps | TA/DA Payment'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">

<style type="text/css">
  #search_result{
    padding-top: 0;
    margin-top: 0;
    position: absolute;
    z-index: 99;
    top: 175px;
    width: auto;
  }

</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-paypal"></i> Car Fuel Payment </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Apps</a></li>
        <li class="breadcrumb-item"><a href="#">Car Fuel Payment</a></li>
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
      
      
  <form  action="<?php echo e(route('apps.car-fuel-payment.store')); ?>" method="post" id="receipt_submit" class="content-background mt-2 p-2 row default_section" enctype="multipart/form-data">        	
  	<?php echo csrf_field(); ?>
  	<div class="col-xl-4 col-md-6 px-1 col-12 col-sm-6">
      <div class="form-group mb-1">
        <label for="employee_id" class="font-weight-bold mb-0">Employee: </label>
        <select name="emp_id" id="employee_id" class="form-control" id="employee_id" required="true" >
          <option value="">Select employee</option>                  
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>                          
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
        </select>
      </div>
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
      <div class="form-group mb-1 " >
        <label for="fuel_balance" class="font-weight-bold mb-0">Current Balance: </label>
        <input type="text" name="fuel_balance" id="fuel_balance" class="fuel_balance form-control text-right" value="0" readonly="true" >
      </div> 
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
      <div class="form-group mb-1 " >
        <label for="payment_date" class="font-weight-bold mb-0">Payment Date: </label>
        <input type="text" name="payment_date" id="payment_date" class="date payment_date form-control" value="<?php echo e(date('d-m-Y')); ?>">
      </div> 
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-6">
      <div class="form-group mb-1 " >
        <label for="purpose_type_id" class="font-weight-bold mb-0">Payment Purpose: </label>
        <select name="purpose_type_id" id="purpose_type_id" class="form-control purpose_type_id">
          <option value="">Select payment purpose</option>
          <?php $__currentLoopData = $purposes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyp=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->purpose_type_id); ?>"><?php echo e(ucwords(strtolower($data->name))); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div> 
    </div>

    <div class="col-xl-2 col-md-3 px-1 col-12 col-sm-3">
      <div class="form-group mb-1">
        <label for="payment_amount" class="font-weight-bold mb-0">Payment Amount:</label>                
        <input type="text" name="payment_amount" id="payment_amount" onkeyup="payment_amountf(value)" class="form-control text-right pr-2" value="0" autocomplete="off" onclick="this.select()" >                
      </div>
    </div>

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

  
	<form  action="<?php echo e(route('apps.car-fuel-payment.update')); ?>" class="d-none edit_section" method="post" id="receipt_update" enctype="multipart/form-data">
		<?php echo csrf_field(); ?>
		<div class="row p-2 mt-2 content-background">
			<div class="col-xl-8 col-md-8 col-sm-8 col-12 px-1">
				<div class="form-group mb-1">
				<label for="eemployee_id" class="font-weight-bold mb-0">Employee: </label>
				<select name="eemployee_id" id="eemployee_id" class="form-control" id="eemployee_id" required="true" >
					<option value="">Select employee</option>                  
					<?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
				</select>
				</div>
			</div>

			<div class="col-xl-4 col-md-4 col-sm-4 col-12 px-1">
				<div class="form-group mb-1 " >
					<label for="payment_id" class="font-weight-bold mb-0">Payment ID: </label>
					<select name="" class="form-control payment_id" id="payment_id">
					<option value="">Select payment id</option>
					</select>
				</div> 
			</div>		        
		</div>
		<div class="row edit_payment_result mt-2 p-2 content-background"></div> 
	</form> 

  
	<form  action="<?php echo e(route('apps.car-fuel-payment.delete')); ?>" class="d-none delete_section" method="post" id="deleteForm" enctype="multipart/form-data">
		<?php echo csrf_field(); ?>
    <div class="row p-2 mt-2 content-background">
      <div class="col-xl-8 col-md-8 col-sm-8 col-12 px-1">
        <div class="form-group mb-1">
        <label for="demployee_id" class="font-weight-bold mb-0">Employee: </label>
        <select name="demployee_id" id="demployee_id" class="form-control" id="demployee_id" required="true" >
          <option value="">Select employee</option>                  
          <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
        </select>
        </div>
      </div>

      <div class="col-xl-4 col-md-4 col-sm-4 col-12 px-1">
        <div class="form-group mb-1 " >
          <label for="dpayment_id" class="font-weight-bold mb-0">Payment ID: </label>
          <select name="" class="form-control dpayment_id" id="dpayment_id">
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


	    // number format
		const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    }; 

    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    }); 

    var token = '<?php echo e(csrf_token()); ?>';

    	/// new tada payment function
    function newf() { 
			$('.default_section').removeClass('d-none');
			$('.edit_section').addClass('d-none');
	  	$('#payment_type').val('');
	  	$('#payment_method').val('');
	  	$('#bank_id').html('');
	  	$('#bank_transection_id').val('');
	  	$('#document').val('');
	  	$('#mobile_banking_id').html('');
	  	$('#receiver_mobile').val('');
	  	$('#transection_id').val('');
	  	$('#mobile_document').val('');
	  	$('#eemployee_id').val('');
	  	$('#payment_id').val('');
	  	$('.edit_payment_result').html('');
			$('.delete_section').addClass('d-none');
			$('#employee_id').val('');
			$('#demployee_id').val('');
			$('#dpayment_id').val('');
			$('.delete_payment_result').html('');
			$('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);

      $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');

    }

    	/// edit tada payment function
    function editf() {
    	$('.default_section').addClass('d-none');
     	$('#employee_id').val('');
    	$('#payment_type').val('');
    	$('#payment_method').val('');
    	$('#bank_id').html('');
    	$('#bank_transection_id').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').removeClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_payment_result').html('');
			$('.delete_section').addClass('d-none');
			$('#demployee_id').val('');
			$('#dpayment_id').val('');
			$('.delete_payment_result').html('');
			$('.custom_form-check-input').prop('checked', false);
      $('#edit').prop('checked', true);

      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }

        /// delete tada payment function
    function deletef() {
    	$('.default_section').addClass('d-none');
      $('#employee_id').val('');
    	$('#payment_type').val('');
    	$('#payment_method').val('');
    	$('#bank_id').html('');
    	$('#bank_transection_id').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').addClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_payment_result').html('');
			$('.delete_section').removeClass('d-none');
			$('#demployee_id').val('');
			$('#dpayment_id').val('');
			$('.delete_payment_result').html('');
			$('.custom_form-check-input').prop('checked', false);
      $('#delete').prop('checked', true);

      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').addClass('radio-active').removeClass('radio-inactive');
    }


    	//// clear function
    function clearf() {      
    	$('.default_section').addClass('d-none');
    	$('#payment_type').val('');
    	$('#payment_method').val('');
      $('#employee_id').val('');
    	$('#bank_id').html('');
    	$('#bank_transection_id').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').addClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_payment_result').html('');
			$('.delete_section').addClass('d-none');
			$('#demployee_id').val('');
			$('#dpayment_id').val('');
			$('.delete_payment_result').html('');
			$('.custom_form-check-input').prop('checked', false);
      $('#clear').prop('checked', true);
      
      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }



    /// employee on change fucntion
    $('#employee_id').change(function(){
      var id = $(this).val();   
      if (id != '') {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('apps.car-fuel-payment.fuel-balance')); ?>",
          data:{
            'emp_id':id, '_token':token,
          },
          success:function(result){ 
            $('#fuel_balance').val(formatToCurrencyInteger(parseInt(result)));
          }
        });
      }else{          
        $('#fuel_balance').val(0);
      }        
    });


        /// edit tada payment employee on change fucntion
    $('#eemployee_id').change(function(){     
      var id = $(this).val();  
      if (id != '') {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('apps.car-fuel-payment.payment-select')); ?>",
          data:{
            'emp_id':id, '_token':token,
          },
          success:function(result){               
            $('.edit_payment_result').html('');
            $('#payment_id').html(result);   
          }
        });
      }else{
        $('.edit_payment_result').html('');
        $('#payment_id').html('');
      }        
    });


        ///delete tada payment employee  on change fucntion
    $('#demployee_id').change(function(){
      var id = $(this).val();  
      if (id != '') {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('apps.car-fuel-payment.payment-select')); ?>",
          data:{
            'emp_id':id, '_token':token,
          },
          success:function(result){               
            $('.delete_payment_result').html('');
            $('.dpayment_id').html(result);      
          }
        });
      }else{
        $('.delete_payment_result').html('');
        $('.dpayment_id').html('');
      } 
    });


        ///category on change function
    $('#payment_id').change(function(){
      var payment_id = $(this).val();
      var emp_id = $('#eemployee_id').val();        
      if (payment_id.length) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('apps.car-fuel-payment.payment-details')); ?>",
          data:{
            'payment_id':payment_id,'emp_id':emp_id, '_token':token,
          },
          success:function(result){                
            $('.edit_payment_result').html(result);
            $('.date').datepicker({  
              format: 'dd-mm-yyyy'
            }); 
          }
        });
      }else{
        $('.edit_payment_result').html('');
      }
    });

         ///category on change function
    $('#dpayment_id').change(function(){
      var payment_id = $(this).val();
      var emp_id = $('#demployee_id').val();        
      if (payment_id != '') {
          $.ajax({
            type:'post',
            url:"<?php echo e(route('apps.car-fuel-payment.payment-details')); ?>",
            data:{
              'payment_id':payment_id,'emp_id':emp_id, 'delete':'delete', '_token':token,
            },
            success:function(result){                
                $('.delete_payment_result').html(result);
                $('.date').datepicker({  
                  format: 'dd-mm-yyyy'
              }); 
            }
          });
      }else{
        $('.delete_payment_result').html('');
      }
    });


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




    /// tada payment form submit function
    function submitf() {
      var purpose_type_id = $('#purpose_type_id').val();
      var payment_amount = $('#payment_amount').val().replace(/,/g,'');
      var payment_method = $('#payment_method').val();
      var msg = '';     
      if (purpose_type_id == '') {
        msg += 'Purpose type is required!\n';  
      }

      if (payment_amount == '' || payment_amount == 0) {
        msg += 'Payment amount is required!\n';  
      }

      if (payment_method == '') {
        msg += 'Payment method is required!\n'; 
      }else if(payment_method == 'bank'){
        var bank_id = $('#bank_id').val();
        var bank_transection_id = $('#bank_transection_id').val();
        if (bank_transection_id == '') {
          msg += 'Bank account is required!\n';
        }
        if (bank_transection_id == '') {
          msg += 'Transection is required!\n';
        }
      }else if(payment_method == 'rocket' || payment_method == 'bkash' || payment_method == 'nagad'){
        var mobile_banking_id = $('#mobile_banking_id').val();
        var receiver_mobile = $('#receiver_mobile').val();
        var transection_id = $('#transection_id').val();
        var transaction_fee = $('#transaction_fee').val();
        var cash_out_charge = $('#cash_out_charge').val();
        if (mobile_banking_id == '') {
          msg += 'Mobile banking account is required!\n';
        }

        if (receiver_mobile == '') {
          msg += 'Receiver mobile is required!\n';
        }

        if (transection_id == '') {
          msg += 'Transection id is required!\n';
        }

        if (cash_out_charge == '') {
          msg += 'Cash out charge is required!\n';
        }

        if (transaction_fee == '') {
          msg += 'Transection fee is required!\n';
        }
      }

      if (msg != '') {
       swal(msg);
      }else{
        $('#loader').removeClass('d-none');
        $('#receipt_submit').submit();
      }        
    }


    ///tada payment form update function
    function updatef() {
      var purpose_type_id = $('#epurpose_type_id').val();
      var payment_amount = $('#epayment_amount').val().replace(/,/g,'');
      var payment_method = $('#epayment_method').val();
      var msg = '';     
      if (purpose_type_id == '') {
        msg += 'Purpose type is required!\n';  
      }

      if (payment_amount == '' || payment_amount == 0) {
        msg += 'Payment amount is required!\n';  
      }

      if (payment_method == '') {
        msg += 'Payment method is required!\n'; 
      }else if(payment_method == 'bank'){
        var bank_id = $('#ebank_id').val();
        var bank_transection_id = $('#ebank_transection_id').val();
        if (bank_transection_id == '') {
          msg += 'Bank account is required!\n';
        }
        if (bank_transection_id == '') {
          msg += 'Transection is required!\n';
        }
      }else if(payment_method == 'rocket' || payment_method == 'bkash' || payment_method == 'nagad'){
        var mobile_banking_id = $('#emobile_banking_id').val();
        var receiver_mobile = $('#ereceiver_mobile').val();
        var transection_id = $('#etransection_id').val();
        var transaction_fee = $('#etransaction_fee').val();
        var cash_out_charge = $('#ecash_out_charge').val();
        if (mobile_banking_id == '') {
          msg += 'Mobile banking account is required!\n';
        }

        if (receiver_mobile == '') {
          msg += 'Receiver mobile is required!\n';
        }

        if (transection_id == '') {
          msg += 'Transection id is required!\n';
        }

        if (cash_out_charge == '') {
          msg += 'Cash out charge is required!\n';
        }

        if (transaction_fee == '') {
          msg += 'Transection fee is required!\n';
        }
      }

      if (msg != '') {
       swal(msg);
      }else{
        $('#loader').removeClass('d-none');
        $('#receipt_update').submit();
      }        
    }



          // paid amount function
  	function payment_amountf(amount) {
  		payment_amount = amount.replace(/,/g , '');
  		var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/; 
      if (payment_amount.length) {
        if (payment_amount.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          if (type == 'new') {
            $('#payment_amount').val(0);
          }else{
            $('#epayment_amount').val(0);
          }
        }else{
      		if (type == 'new') {
      			$('#payment_amount').val(formatToCurrencyInteger(parseFloat(payment_amount)));
      		}else{
      			$('#epayment_amount').val(formatToCurrencyInteger(parseFloat(payment_amount)));
      		}
        }
      }
    }


    // payment delete function
    function deletePayf() {
        swal({
          title: "Are you sure?",
          text: "You want to delete this payment!",
          icon: "warning",
          buttons: true,
          buttons: ["No!", "Yes, delete it!"],
        })
        .then((willDelete) => {
          if (willDelete) {
            $('#loader').removeClass('d-none');
            $('#deleteForm').submit();
          }
        });
    }


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps/car_fuel_payment.blade.php ENDPATH**/ ?>