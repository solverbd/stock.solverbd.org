

<?php $__env->startSection('title','Apps | Cash Requisition Payment'); ?>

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
        <h1><i class="fa fa-paypal"></i> Cash Requisition Payment </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Apps</a></li>
        <li class="breadcrumb-item"><a href="#">Cash Requisition Payment</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>    
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background py-2 mt-2" >
      <div class="col-md-2">
        <div class="form-group mb-0 radio-active form_type_new" onclick="newf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="new" id="new"  checked="checked" >
          <label class="form-check-label font-weight-bold" for="new">New Payment</label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_clear" onclick="clearf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="clear" id="clear" >
          <label class="form-check-label font-weight-bold" for="clear">Clear All</label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_edit" onclick="editf()" >
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="edit" id="edit" >
          <label class="form-check-label font-weight-bold" for="edit">Payment Edit </label>
        </div>
      </div>      

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_delete" onclick="deletef()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="delete" id="delete" >
          <label class="form-check-label font-weight-bold" for="delete">Payment Delete</label>
        </div>
      </div>
      <div class="col-md-4"></div>
    </div>

          
                
      <div class="row  content-background p-2 mt-2  default_section" >
        <form  action="<?php echo e(URL::to('apps/cash-requisition-payment/store')); ?>" method="post" id="receipt_submit" class=" px-3 pb-0  mb-0 mt-1  col-md-12" enctype="multipart/form-data">        	
          	<?php echo csrf_field(); ?>
	        <div class="row">
	          	<div class="col-md-3">
		            <div class="form-group">
	                <label for="employee_id" class="font-weight-bold mb-0">Employee: </label>
	                <select name="emp_id" id="employee_id" class="form-control" id="employee_id" required="true" >
	                  <option value="">Select employee</option>                  
	                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	                      <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>                          
	                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
	                </select>
	              </div>
		        </div>

		        <div class="col-md-2 d-none default">
		            <div class="form-group " >
		              <label for="payment_date" class="font-weight-bold mb-0">Payment Date: </label>
		              <input type="text" name="payment_date" id="payment_date" class="date payment_date form-control" value="<?php echo e(date('d-m-Y')); ?>">
		            </div> 
		        </div>

		        <div class="col-md-3 d-none default">
	              <div class="form-group">
	                <label for="paid_amount" class="font-weight-bold mb-0">Total Paid Amount:</label>                
	                <input type="text" name="paid_amount" id="paid_amount" onkeyup="paid_amountf(value)" value="0" class="form-control text-right pr-2" autocomplete="off" onclick="this.select()" >                
	              </div>
	            </div>

	            <div class="col-md-2 d-none default">
	              <div class="form-group">
	                <label for="total_remaining" class="font-weight-bold mb-0 ">Remaing Amount:</label>
	                <input type="text" name="total_remaining" id="total_remaining" class="form-control text-right pr-2" autocomplete="off" value="0" onclick="this.select()" readonly="true" >
	              </div>
	            </div>

	            <div class="col-md-2 font-weight-bold d-none default">
	              Distribution <span class="disSwitch" >On</span> &nbsp;&nbsp;<input type="checkbox" name="auto_check" value="auto_check" class="auto_distribution" checked="true" onclick="auto_distributionf()" >
	            </div>
	        </div>

	        <div class="row d-none default">             
	            <div class="col-md-12">
		            <table class="table table-hover table-striped table-bordered table-responsive-sm table-responsive-md">               
		               	<thead class="bg-primary text-center">
				             <th class="align-middle" >Requisition <br> Date</th>
				             <th class="align-middle" >Requisition No</th>
				             <th class="align-middle" >Requisition <br> Amount</th>
				             <th class="align-middle" style="width: 102px;" >Requisition <br> Extra Amount</th>
				             <th class="align-middle" >Net Amount</th>
				             <th class="align-middle" >Paid <br> Amount</th>
				             <th class="align-middle" >Due <br> Amount</th>                 
				             <th class="align-middle"  style="width: 130px;" >Payment</th>
				             <th class="align-middle" style="width: 130px;" >No Need <br> Amount</th>
				             <th class="align-middle" style="width: 130px;" >Remaining</th>
				             <th class="align-middle p-0" >Action</th>
				           	</thead>
		               <tbody id="requisition_result_show"></tbody>
		            </table>
	            </div>
	            <div class="col-md-12">
	              <div class="row">
	                <div class="col-md-3">
	                  <div class="form-group">
	                    <label for="payment_type" class="font-weight-bold mb-0">Payment Type:</label>
	                    <select name="payment_type"  id="payment_type" class="form-control " >
	                      <option value="">Payment Type</option>
	                      <option value="regular">Regular</option>
	                      <option value="advanced">Advanced</option>
	                    </select>
	                  </div>
	                </div>
	                <div class="col-md-3">
	                  <div class="form-group">
	                    <label for="payment_method" class="font-weight-bold mb-0">Payment Method:</label>
	                    <select name="payment_method" onchange="paymentf(value)" id="payment_method" class="form-control ">
	                      <option value="">Select Payment Method</option>                      
	                      <option value="bank">Bank</option>
	                      <option value="bkash">Bkash</option>
	                      <option value="cash">Cash</option>
	                      <option value="nagad">Nagad</option>
	                      <option value="rocket">Rocket</option>                      
	                    </select>
	                  </div>
	                </div>

	                  
	                <div class="col-md-3 d-none bank_sec">
	                  <div class="form-gorup">
	                    <label for="bank_id" class="font-weight-bold mb-0">Bank Account:</label>
	                    <select name="bank_id" class="form-control bank_id" id="bank_id" >
	                    	<option value="">Select bank account</option>
	                    </select>
	                  </div>
	                </div>

	                <div class="col-md-3 d-none bank_sec">
	                  <div class="form-gorup">
	                    <label for="cheque_no" class="font-weight-bold mb-0">Cheque/Deposite slip no:</label>
	                    <input type="text" name="cheque_no" class="form-control" id="cheque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
	                  </div>
	                </div>

	                <div class="col-md-3 d-none bank_sec">
	                  <div class="form-gorup">
	                    <label for="cheque_date" class="font-weight-bold mb-0">Cheque/Deposite slip date:</label>
	                    <input type="text" name="cheque_date" class="date form-control" id="cheque_date" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off">
	                  </div>
	                </div>

	                <div class="col-md-3 d-none bank_sec">
	                  <div class="form-gorup">
	                    <label for="document" class="font-weight-bold mb-0">Cheque/Deposite slip:</label>
	                    <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip no">
	                  </div>
	                </div>
	                    


	                    
	                <div class="col-md-3 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="mobile_banking_id" class="font-weight-bold mb-0">Mobile Banking Account:</label>
	                    <select name="mobile_banking_id" class="form-control mobile_banking_id" id="mobile_banking_id">
	                    	<option value="">Select account</option>
	                    </select>
	                  </div>
	                </div>

	                <div class="col-md-3 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="receiver_mobile" class="font-weight-bold mb-0">Receiver Mobile No:</label>
	                    <input type="text" name="receiver_mobile" class="form-control" id="receiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
	                  </div>
	                </div>

	                <div class="col-md-3 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="transection_id" class="font-weight-bold mb-0">Transection ID:</label>
	                    <input type="text" name="transection_id" class="form-control" id="transection_id" placeholder="Enter transection id" autocomplete="off">
	                  </div>
	                </div>

	                <div class="col-md-3 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="mobile_document" class="font-weight-bold mb-0">Transection document:</label>
	                    <input type="file" name="mobile_document" class="form-control" id="mobile_document" placeholder="Enter transection document">
	                  </div>
	                </div>

	                <div class="col-md-2 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="cash_out_charge" class="font-weight-bold mb-0">Cash out charge:</label>
	                    <input type="number" name="cash_out_charge" class="form-control" id="cash_out_charge" min="0" >
	                  </div>
	                </div>

	                <div class="col-md-2 d-none mobile_section">
	                  <div class="form-gorup">
	                    <label for="transaction_fee" class="font-weight-bold mb-0">Transaction fee:</label>
	                    <input type="number" name="transaction_fee" class="form-control" id="transaction_fee" min="0" >
	                  </div>
	                </div>
	                    

	              </div>
	            </div>

	            <div class="col-md-12 text-right">
	              <button type="button" onclick="submitf()" class="btn submit_btn btn-sm btn-primary">Payment Submit</button>
	            </div>        
	        </div>          
        </form>        
      </div>


          
      <div class="row content-background p-2 mt-2 d-none edit_section" >
        <form  action="<?php echo e(route('apps.cash-requisition-payment.update')); ?>" class="col-md-12" method="post" id="receipt_update" enctype="multipart/form-data">
           	<?php echo csrf_field(); ?>
	      	  <div class="row">
	          	<div class="col-md-4">
		            <div class="form-group">
	                <label for="eemployee_id" class="font-weight-bold mb-0">Employee: </label>
	                <select name="employee_id" id="eemployee_id" class="form-control" id="eemployee_id" required="true" >
	                  <option value="">Select employee</option>                  
	                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	                      <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower($employee->first_name))); ?>  <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>                          
	                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
	                </select>
	              </div>
		        </div>

		        <div class="col-md-4">
		            <div class="form-group " >
		              <label for="payment_id" class="font-weight-bold mb-0">Payment ID: </label>
		              <select name="" class="form-control payment_id" id="payment_id">
		              	<option value="">Select payment id</option>
		              </select>
		            </div> 
		        </div>		        
            </div>
            <div class="row edit_requisition_result_show"></div> 
        </form>         
      </div>


           
      <div class="content-background p-2 mt-2 row d-none delete_section" >
        <form  action="<?php echo e(route('apps.cash-requisition-payment.delete')); ?>" class="col-md-12" method="post" id="deleteForm" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="demployee_id" class="font-weight-bold mb-0">Employee: </label>
                <select name="demployee_id" id="demployee_id" class="form-control" id="demployee_id" required="true" >
                  <option value="">Select employee</option>                  
                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp =>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($employee->emp_id); ?>" ><?php echo e(ucwords(strtolower( $employee->first_name))); ?> <?php echo e(ucwords(strtolower($employee->last_name))); ?></option>                          
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group " >
                <label for="dpayment_id" class="font-weight-bold mb-0">Payment ID: </label>
                <select name="" class="form-control dpayment_id" id="dpayment_id">
                  <option value="">Select payment id</option>
                </select>
              </div> 
            </div>            
          </div>
          <div class="row delete_requisition_result_show"></div> 
        </form>
      </div>

    
      
      <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class=" pb-0 mb-0" id="">Cash Requisition Details</h4>         
              <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
              <div class="modal-body mt-0 pt-0 cash_details_result"></div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
          </div>
        </div>
      </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    }); 

          // number format
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
      // return amount.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
    }; 

    var token = $('#token').val();


    /// employee on change fucntion
    $('#employee_id').change(function(){
        var id = $(this).val();
        $('#paid_amount').val(0); 
        if (id != '') {            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('apps.cash-requisition-payment.pending-requisition')); ?>",
                data:{
                  'employee_id':id, '_token':token,
                },
                success:function(result){                
                  if (result == 0) {
                  	$('.default').addClass('d-none');
                    $('#requisition_result_show').html('');                    
                  }else{
                  	$('.default').removeClass('d-none');
                    $('#requisition_result_show').html(result);                    
                  } 
                }
              });
        }else{
          	$('.default').addClass('d-none');
	        $('#requisition_result_show').html('');
        }
        
    });


        /// edit cash requisition payment employee on change fucntion
    $('#eemployee_id').change(function(){     
      var id = $(this).val();  
	    if (id != '') {            
      	$.ajax({
          type:'post',
          url:"<?php echo e(route('apps.cash-requisition-payment.payment-select')); ?>",
          data:{
            'emp_id':id, '_token':token,
          },
          success:function(result){               
          	$('.edit_requisition_result_show').html('');
          	$('.payment_id').html(result);   
          }
        });
	    }else{
        $('.edit_requisition_result_show').html('');
        $('.payment_id').html('');
	    }        
    });


        ///delete cash requisition payment employee  on change fucntion
    $('#demployee_id').change(function(){
      var id = $(this).val();  
      if (id != '') {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('apps.cash-requisition-payment.payment-select')); ?>",
          data:{
            'emp_id':id, '_token':token,
          },
          success:function(result){               
            $('.delete_requisition_result_show').html('');
            $('.dpayment_id').html(result);      
          }
        });
      }else{
        $('.delete_requisition_result_show').html('');
        $('.dpayment_id').html('');
      } 
    });


        ///category on change function
    $('#payment_id').change(function(){
      var payment_id = $(this).val();
      var emp_id = $('#eemployee_id').val();        
      if (payment_id != '') {
        	$.ajax({
          	type:'post',
          	url:"<?php echo e(route('apps.cash-requisition-payment.payment-details')); ?>",
          	data:{
            	'payment_id':payment_id,'emp_id':emp_id, '_token':token,
          	},
          	success:function(result){                
              	$('.edit_requisition_result_show').html(result);
              	$('.date').datepicker({  
                	format: 'dd-mm-yyyy'
             	}); 
          	}
        	});
      }else{
        $('.edit_requisition_result_show').html('');
      }
    });

         ///category on change function
    $('#dpayment_id').change(function(){
      var payment_id = $(this).val();
      var emp_id = $('#demployee_id').val();        
      if (payment_id != '') {
          $.ajax({
            type:'post',
            url:"<?php echo e(route('apps.cash-requisition-payment.payment-details')); ?>",
            data:{
              'payment_id':payment_id,'emp_id':emp_id, 'delete':'delete', '_token':token,
            },
            success:function(result){                
                $('.delete_requisition_result_show').html(result);
                $('.date').datepicker({  
                  format: 'dd-mm-yyyy'
              }); 
            }
          });
      }else{
        $('.delete_requisition_result_show').html('');
      }
    });




    /// payment submit function
    function submitf() {
      var error = '';      
      var result = '';
      var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      var payment_method = $('#payment_method').val();
      var payment_type = $('#payment_type').val();
      var total_no_need_amount = $('.total_no_need_amount').val();
      if ((paid_amount == '' || paid_amount == 0) && total_no_need_amount == 0) {
        error = 'error';
        var txt = 'Paid amount is required!'; 
        result +='\n'+txt;  
      }         
      if (payment_type == '') {
        error = 'error';
        var txt = 'Payment type is required!'; 
        result +='\n'+txt;
      }
      if (payment_method == '') {
        error = 'error';
        var txt = 'Payment method is required!'; 
        result +='\n'+txt;
      }else if(payment_method == 'bank'){
        var bank_id = $('#bank_id').val();
        var cheque_no = $('#cheque_no').val();
        if (bank_id == '') {
          error = 'error';
          result += '\n Bank account is required!';
        }
        if (cheque_no == '') {
          error = 'error';
          result += '\n Cheque no or deposite slip no is required!';
        }
      }else if(payment_method == 'rocket' || payment_method == 'bkash' || payment_method == 'nagad'){
        var mobile_banking_id = $('#mobile_banking_id').val();
        var receiver_mobile = $('#receiver_mobile').val();
        var transection_id = $('#transection_id').val();
        var transaction_fee = $('#transaction_fee').val();
        var cash_out_charge = $('#cash_out_charge').val();
        if (mobile_banking_id == '') {
          error = 'error';
          result += '\n Mobile banking account is required!';
        }

        if (receiver_mobile == '') {
          error = 'error';
          result += '\n Receiver mobile is required!';
        }

        if (transection_id == '') {
          error = 'error';
          result += '\n Transection id is required!';
        }

        if (cash_out_charge == '') {
          error = 'error';
          result += '\n Cash out charge is required!';
        }

        if (transaction_fee == '') {
          error = 'error';
          result += '\n Transection fee is required!';
        }
      }

	    if (error == 'error') {
	      swal(result);
	    }else{
        if (payment_type == 'advanced' && $('.auto_distribution').not(':checked')) {              
          $('.submit_btn').attr('disabled','disabled');
          $('#loader').removeClass('d-none');
          $('#receipt_submit').submit();              
        }else{
          var total_received = $('.total_received').val().replace(/,/g,'');
          if (paid_amount == total_received) {
            $('.submit_btn').attr('disabled','disabled');
            $('#loader').removeClass('d-none');
            $('#receipt_submit').submit();
          }else{
            swal("Paid amount and cash requisition distribute amount doesn't match.");
          }
        }  
	    }        
    }


        /// payment update function
    function updatef() {      
    	var error = '';      
      var result = '';
     	var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
      var payment_method = $('#epayment_method').val();
      var payment_type = $('#epayment_type').val();
      var total_no_need_amount = $('.etotal_no_need_amount').val();
      if ((paid_amount == '' || paid_amount == 0) && total_no_need_amount == 0) {
        error = 'error';
        var txt = 'Paid amount is required!'; 
        result +='\n'+txt;  
      }         
      if (payment_type == '') {
        error = 'error';
        var txt = 'Payment type is required!'; 
        result +='\n'+txt;
      }

      if (payment_method == '') {
        error = 'error';
        var txt = 'Payment method is required!'; 
        result +='\n'+txt;
      }else if(payment_method == 'bank'){
		    var bank_id = $('#ebank_id').val();
		    var cheque_no = $('#echeque_no').val();
		    if (bank_id == '') {
          error = 'error';
          result += '\n Bank account is required!';
		    }

		    if (cheque_no == '') {
          error = 'error';
          result += '\n Cheque no or deposite slip no is required!';
		    }
    	}else if(payment_method == 'rocket' || payment_method == 'bkash' || payment_method == 'nagad'){
        var mobile_banking_id = $('#emobile_banking_id').val();
        var receiver_mobile = $('#ereceiver_mobile').val();
        var transection_id = $('#etransection_id').val();
        var cash_out_charge = $('#ecash_out_charge').val();
        var transaction_fee = $('#etransaction_fee').val();
        if (mobile_banking_id == '') {
          error = 'error';
          result += '\n Mobile banking account is required!';
        }

        if (receiver_mobile == '') {
          error = 'error';
          result += '\n Receiver mobile is required!';
        }

        if (transection_id == '') {
          error = 'error';
          result += '\n Transection id is required!';
        }
        
        if (cash_out_charge == '') {
          error = 'error';
          result += '\n Cash out charge is required!';
        }

        if (transaction_fee == '') {
          error = 'error';
          result += '\n Transection fee is required!';
        }
      }

	    if (error == 'error') {
	      swal(result);
	    }else{
        if (payment_type == 'advanced' && $('.eauto_distribution').not(':checked')) {              
          $('.update_btn').attr('disabled','disabled');
          $('#loader').removeClass('d-none');
          $('#receipt_update').submit();              
        }else{
          var total_received = $('.total_received').val().replace(/,/g,'');
          if (paid_amount == total_received) {
            $('.update_btn').attr('disabled','disabled');
            $('#loader').removeClass('d-none');
            $('#receipt_update').submit();
          }else{
            swal("Paid amount and cash requisition distribute amount doesn't match.");
          }
        } 
	    }     
    }



    	/// new cash requisition payment function
    function newf() { 
    	$('.default_section').removeClass('d-none');
    	$('.default').addClass('d-none');
    	$('#requisition_result_show').html('');
    	$('.edit_section').addClass('d-none');
      $('#payment_type').val('');
      $('#payment_method').val('');
      $('#bank_id').html('');
      $('#cheque_no').val('');
      $('#document').val('');
      $('#mobile_banking_id').html('');
      $('#receiver_mobile').val('');
      $('#transection_id').val('');
      $('#mobile_document').val('');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_requisition_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('#employee_id').val('');
      $('#demployee_id').val('');
      $('#dpayment_id').val('');
      $('.delete_requisition_result_show').html('');
      $('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);

      $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }

    	/// edit cash requisition payment function
    function editf() {
    	$('.default_section').addClass('d-none');
    	$('.default').addClass('d-none');
    	$('#requisition_result_show').html('');
      $('#employee_id').val('');
    	$('#payment_type').val('');
    	$('#payment_method').val('');
    	$('#bank_id').html('');
    	$('#cheque_no').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').removeClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_requisition_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('#demployee_id').val('');
      $('#dpayment_id').val('');
      $('.delete_requisition_result_show').html('');
      $('.custom_form-check-input').prop('checked', false);
      $('#edit').prop('checked', true);

      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }

        /// delete cash requisition payment function
    function deletef() {
    	$('.default_section').addClass('d-none');
    	$('.default').addClass('d-none');
    	$('#requisition_result_show').html('');
      $('#employee_id').val('');
    	$('#payment_type').val('');
    	$('#payment_method').val('');
    	$('#bank_id').html('');
    	$('#cheque_no').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').addClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_requisition_result_show').html('');
      $('.delete_section').removeClass('d-none');
      $('#demployee_id').val('');
      $('#dpayment_id').val('');
      $('.delete_requisition_result_show').html('');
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
    	$('.default').addClass('d-none');
    	$('#requisition_result_show').html('');  
    	$('#payment_type').val('');
    	$('#payment_method').val('');
      $('#employee_id').val('');
    	$('#bank_id').html('');
    	$('#cheque_no').val('');
    	$('#document').val('');
    	$('#mobile_banking_id').html('');
    	$('#receiver_mobile').val('');
    	$('#transection_id').val('');
    	$('#mobile_document').val('');
    	$('.edit_section').addClass('d-none');
    	$('#eemployee_id').val('');
    	$('#payment_id').val('');
    	$('.edit_requisition_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('#demployee_id').val('');
      $('#dpayment_id').val('');
      $('.delete_requisition_result_show').html('');
      $('.custom_form-check-input').prop('checked', false);
      $('#clear').prop('checked', true);
      
      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }


          // paid amount function
    function paid_amountf(amount) {
      paid_amount = amount.replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/;       
      if (paid_amount != '') {
        if (paid_amount.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          if ($type == 'new') {
            $('#paid_amount').val(0);
          }else{
            $('#epaid_amount').val(0);
          }          
          $('.remark').val(0);
          $("input[class *='req_id']").each(function(){
            var req_id = $(this).val();
            var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
            $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
          });
        }else{
          var type = $("input[name='receipt_ccc']:checked").val();
          if (type == 'new') {
            if ($('.auto_distribution').is(':checked')) { 
              var aut_check = 1;
            }else{
              var aut_check = 0;
            }
            if (aut_check == 1) {            
              paid_amountcal = paid_amount.replace(/,/g , '');
              if ($('.auto_distribution').is(':checked')) {         
                var count = $("input[name='check[]']:checked").length;        
                if (count>0) {
                  $('.remark').val(0);
                  $('.no_need_amount').val(0);
                  $("input[name='check[]']:checked").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();                
                    if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                      var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                      $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
                    }else{                             
                      var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                      $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                      paid_amountcal = 0;
                      $('#total_remaining').val(0);
                      return false;
                    }                
                  });
                }else{
                  $('.remark').val(0);
                  $('.no_need_amount').val(0);
                  $("input[class *= 'req_id']").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();
                    if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                      var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                    }else{       
                      var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                      $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                      paid_amountcal = 0;
                      return false;
                    }          

                  });
                }
              }
            }
          }else{
            if ($('.eauto_distribution').is(':checked')) { 
              var aut_check = 1;
            }else{
              var aut_check = 0;
            }
            if (aut_check == 1) {            
              paid_amountcal = paid_amount.replace(/,/g , '');
              if ($('.eauto_distribution').is(':checked')) {         
                var count = $("input[name='check[]']:checked").length;        
                if (count>0) {
                  $('.remark').val(0);
                  $('.no_need_amount').val(0);
                  $("input[name='check[]']:checked").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();                
                    if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                      var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                      $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
                    }else{                             
                      var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                      $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                      paid_amountcal = 0;
                      $('#etotal_remaining').val(0);
                      return false;
                    }                
                  });
                }else{
                  $('.remark').val(0);
                  $('.no_need_amount').val(0);
                  $("input[class *= 'req_id']").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();
                    if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
                      var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                    }else{       
                      var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
                      $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                      $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                      paid_amountcal = 0;
                      return false;
                    }          

                  });
                }
              }
            }
          }          
        }
      }else{
        $('.remark').val(0);
        $("input[class *='req_id']").each(function(){
          var req_id = $(this).val();
          var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
          $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
        });
        $('#total_remaining').val(0);
        $('#etotal_remaining').val(0);
      }

      if (paid_amount != '' || paid_amount != 0) {        
        if (type == 'new') {
          $('#paid_amount').val(formatToCurrencyInteger(parseFloat(paid_amount)));
        }else{
          $('#epaid_amount').val(formatToCurrencyInteger(parseFloat(paid_amount)));
        }

      }
      total_amountf();
       
    }


    // payment amount function
    function amountf(req_id) {
      var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
      var entry_amount = $('.remark'+req_id).val().replace(/,/g , '');
      var no_need_amount = $('.no_need_amount'+req_id).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }      
      if (no_need_amount == '') {
        no_need_amount = 0;
      }      
      var total_amount = 0;
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/;      
    
      if (entry_amount.match(exp)) {
        swal({
          title: "Invalid!",
          text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
          icon: "warning",
          button: "Okay, I will check!",
        });
        $('.remark'+req_id).val(0);        
        var remaining = parseFloat(due_amount) - parseFloat(no_need_amount);
        $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
      }else{
        $("input[name='check[]']:checked").each(function(){
          var id = $(this).val();
          if (id != req_id) {
            var eentry_amount = $('.remark'+id).val().replace(/,/g , '');
            if (eentry_amount == '') {
              eentry_amount = 0;
            }
            total_amount = parseFloat(eentry_amount) + parseFloat(total_amount);
          } 
        }); 

        if (entry_amount == '') {
          entry_amount = 0;
        }        
        var rest_amount = (parseFloat(paid_amount) - parseFloat(total_amount));
        if (parseFloat(entry_amount)>parseFloat(rest_amount)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total payment amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.remark'+req_id).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(no_need_amount);
          $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
        }else{
          if (parseFloat(entry_amount)> (parseFloat(due_amount) - parseFloat(no_need_amount))) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.remark'+req_id).val(0);        
            var remaining = parseFloat(due_amount) - parseFloat(no_need_amount);
            $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
          }else{
            var remaining = parseFloat(due_amount) - (parseFloat(entry_amount) + parseFloat(no_need_amount));
            $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
          }
        }   
      }

      total_amountf();
      var entry_amountc = $('.remark'+req_id).val().replace(/,/g , '');
      if (entry_amountc != '') {
        $('.remark'+req_id).val(formatToCurrencyInteger(parseFloat(entry_amountc)));
      }
    }  


    // Over payment amount function
    function noneed_amountf(req_id) {
      var payment = $('.remark'+req_id).val().replace(/,/g , '');
      var no_need_amount = $('.no_need_amount'+req_id).val().replace(/,/g , '');
      var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();  
      var total_no_need_amount = 0;
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/; 
      if (no_need_amount.match(exp)) {
        swal({
          title: "Invalid!",
          text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
          icon: "warning",
          button: "Okay, I will check!",
        });
        var remaining = parseFloat(due_amount) - parseFloat(payment);
        $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
        $('.no_need_amount'+req_id).val(0);        
      }else{        
        if (no_need_amount == '') {
          no_need_amount = 0;
        }        
        var total = (parseFloat(payment) + parseFloat(no_need_amount));
        if (parseFloat(due_amount) < parseFloat(total)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total payment amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          var remaining = parseFloat(due_amount) - parseFloat(payment);
          $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
          $('.no_need_amount'+req_id).val(0);        
        }else{
          var remaining = parseFloat(due_amount) - (parseFloat(payment) + parseFloat(no_need_amount));
          $('.remaining'+req_id).val(formatToCurrencyInteger(remaining));
        }
      }

      total_amountf();
      var no_need_amount = $('.no_need_amount'+req_id).val().replace(/,/g , '');
      if (no_need_amount != '') {
        $('.no_need_amount'+req_id).val(formatToCurrencyInteger(parseFloat(no_need_amount)));
      }
    }  
 


    ///cash function
    function cashf() {
      $('.check_input').addClass('d-none');
      $('#cheque_no').val('');
    }

    /// check function
    function checkf() {
      $('.check_input').removeClass('d-none');

    }


    // requisition details function
    function detailsf(req_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.cash-requisition-details')); ?>",
        data:{
          'req_id':req_id, '_token':token,
        },
        success:function(result){
          $('.cash_details_result').html(result);
          $('#detailsModal').modal('show');
        }
      });
  }
  

          // requisiton check function
    function requisition_checkf(req_id) {
      var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
      if (due_amount == '') {
        due_amount = 0;
      }
      var type = $("input[name='receipt_ccc']:checked").val();     
      if ($('.check'+req_id).is(':checked')) {
        var count = $("input[name='check[]']:checked").length;        
        if (count == 1) {
          $('.remark').val(0);
          $("input[class *='req_id']").each(function(){
            var req_id = $(this).val();
            var due_amountc = $('.due_amount'+req_id).val().replace(/,/g , '');
            $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(due_amountc)));
          });
          if (type == 'new') {
            var paid_amountc = $('#paid_amount').val().replace(/,/g , '');
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));
          }else{
            var paid_amountc = $('#epaid_amount').val().replace(/,/g , '');
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));  
          }
        }

        $('.remark'+req_id).removeAttr("readonly");
        $('.no_need_amount'+req_id).removeAttr("readonly");
        if (type == 'new') {
          var paid_amount = $('#paid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
          var total_remaining = $('#total_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.remark'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+req_id).val(0);
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.remark'+req_id).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#total_remaining').val(0);
          } 
        }else{
          var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');
          var total_remaining = $('#etotal_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.remark'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+req_id).val(0);
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.remark'+req_id).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#etotal_remaining').val(0);
          } 
        }
      }else{
        $('.remark'+req_id).attr("readonly","true").val(0);
        $('.no_need_amount'+req_id).attr("readonly","true").val(0);
        $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
        
        var type = $("input[name='receipt_ccc']:checked").val(); 
        if (type == 'new') {
          var paid_amountcal = $('#paid_amount').val().replace(/,/g , '');
        }else{
          var paid_amountcal = $('#epaid_amount').val().replace(/,/g , '');
        } 
        if (paid_amountcal == '') {
        	paid_amountcal = 0;
        }
        var count = $("input[name='check[]']:checked").length;
        if (count == 0) {
          $("input[class *= 'req_id']").each(function(){
            var id = $(this).val();
            var due_amount = $('.due_amount'+id).val();            
            if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
              $('.remaining'+id).val(0);
              paid_amountcal = rest_amount;
            }else{       
              var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
              $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
              paid_amountcal = 0;
              return false;
            }          
          });
        }
      }   

      total_amountf();  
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
				          $('#bank_id').html(result);
				        }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
				          $('.mobile_section').removeClass('d-none');
				          $('.bank_sec').addClass('d-none');
				          $('#bank_id').val('');
				          $('#cheque_no').val('');
				          $('#document').val('');
				          $('#mobile_banking_id').html(result);
				        }else{
				          $('.bank_sec').addClass('d-none');
				          $('#bank_id').val('');
				          $('#cheque_no').val('');
				          $('#document').val('');
				          $('.mobile_section').addClass('d-none');
				          $('#mobile_banking_id').val('');
				          $('#receiver_mobile').val('');
				          $('#transection_id').val('');
				          $('#mobile_document').val('');
				          $('#bank_id').html('');
						      $('#mobile_banking_id').html('');
				        }
				    }else{
				        if(payment_method == 'bank'){
				          $('.ebank_sec').removeClass('d-none');
				          $('.emobile_section').addClass('d-none');
				          $('#esender_mobile').val('');
				          $('#ereceiver_mobile').val('');
				          $('#etransection_id').val('');
				          $('#emobile_document').val('');
				          $('#ebank_id').html(result);
				        }else if(payment_method == 'bkash' || payment_method == 'nagad' || payment_method == 'rocket'){
				          $('.emobile_section').removeClass('d-none');
				          $('.ebank_sec').addClass('d-none');
				          $('#ebank').val('');
				          $('#echeque_no').val('');
				          $('#edocument').val('');
				          $('#emobile_banking_id').html(result);
				        }else{
				          $('.ebank_sec').addClass('d-none');
				          $('#ebank').val('');
				          $('#echeque_no').val('');
				          $('#edocument').val('');
				          $('.emobile_section').addClass('d-none');
				          $('#esender_mobile').val('');
				          $('#ereceiver_mobile').val('');
				          $('#etransection_id').val('');
				          $('#emobile_document').val('');
				          $('#emobile_banking_id').html('');
				          $('#ebank_id').html('');
				        }
				    }	      
	          	}
	        });
	    }else{
	    	if (type == 'new') {
	    		$('.bank_sec').addClass('d-none');
	          	$('#bank_id').val('');
	          	$('#cheque_no').val('');
	          	$('#document').val('');
	          	$('.mobile_section').addClass('d-none');
	          	$('#mobile_banking_id').val('');
	          	$('#receiver_mobile').val('');
	          	$('#transection_id').val('');
	          	$('#mobile_document').val('');
	    	}else{
		    	$('.ebank_sec').addClass('d-none');
		        $('#ebank').val('');
		        $('#echeque_no').val('');
		        $('#edocument').val('');
		        $('.emobile_section').addClass('d-none');
		        $('#esender_mobile').val('');
		        $('#ereceiver_mobile').val('');
		        $('#etransection_id').val('');
		        $('#emobile_document').val('');
		    }
	    }      
      
    }


    // delete function
    function deletestf() {
      swal({
        title: "Are you sure?",
        text: "You want to delete this payment!",
        icon: "warning",
        buttons: true,
        buttons: ["No!", "Yes, delete it!"],
      })
      .then((willDelete) => {
        if (willDelete) {
          $('.delete_btn').attr('disabled','disabled');
          $('#loader').removeClass('d-none');
          $('#deleteForm').submit();
        }
      });
    }


              //total amount function
    function total_amountf() {
      var received = 0;  
      var total_no_need_amount = 0
      var type = $("input[name='receipt_ccc']:checked").val();    
      $("input[class *='req_id']").each(function(){
        var id = $(this).val();
        var entryAmount = $('.remark'+id).val().replace(/,/g , '');
        var no_need_amount = $('.no_need_amount'+id).val().replace(/,/g , '');
        if (entryAmount == '') {
          entryAmount = 0;
        }
        if (no_need_amount == '') {
          no_need_amount = 0;
        }
        received = parseFloat(received) + parseFloat(entryAmount);                
        total_no_need_amount = parseFloat(total_no_need_amount) + parseFloat(no_need_amount);       
      }); 
      $('.total_received').val(formatToCurrencyInteger(parseFloat(received)));
      $('.total_no_need_amount').val(formatToCurrencyInteger(parseFloat(total_no_need_amount)));
      if (type == 'new') {
        var paid_amountttt = $('#paid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = (parseFloat(paid_amountttt) - parseFloat(received));        
        $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amountttt)));
      }else{
        var paid_amountttt = $('#epaid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = (parseFloat(paid_amountttt) - parseFloat(received));
        $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amountttt)));
      }
    }


         // auto distribution function
    function auto_distributionf() { 
      var type = $("input[name='receipt_ccc']:checked").val(); 
      if (type == 'new') {
        var paid_amountcal = $('#paid_amount').val().replace(/,/g , '');
        if ($('.auto_distribution').is(':checked')) { 
          var aut_check = 1;
        }else{
          var aut_check = 0
        } 
      }else{
        var paid_amountcal = $('#epaid_amount').val().replace(/,/g , '');
        if ($('.eauto_distribution').is(':checked')) { 
          var aut_check = 1;
        }else{
          var aut_check = 0
        }
      }
      if (aut_check == 1) {  
        $('.check').removeAttr("disabled");
        $('.disSwitch').text('On')
        $('.remark').val(0);
        $('.no_need_amount').val(0);
        $("input[class *= 'req_id']").each(function(){
          var id = $(this).val();
          var due_amount = $('.due_amount'+id).val();          
          if (parseFloat(paid_amountcal) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(paid_amountcal) - parseFloat(due_amount));
            $('.remark'+id).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+id).val(0);
            paid_amountcal = rest_amount;
          }else{       
            var remaining = parseFloat(due_amount) - parseFloat(paid_amountcal);
            $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
            $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
            paid_amountcal = 0;
            return false;
          }          
        });
      }else{        
        $('.disSwitch').text('Off')
        $('.check').prop( "checked", false ).attr("disabled",'true');
        $('.remark').val(0).attr("readonly","true");
        $('.no_need_amount').val(0).attr("readonly","true");
        $('.total_received').val(0).attr("readonly","true");
        $("input[class *='req_id']").each(function(){
          var req_id = $(this).val();
          var due_amount = $('.due_amount'+req_id).val().replace(/,/g , '');;
          $('.remaining'+req_id).val(formatToCurrencyInteger(parseFloat(due_amount)));
        }); 
      }
      total_amountf();
    }





  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps/cash_requisition_payment.blade.php ENDPATH**/ ?>