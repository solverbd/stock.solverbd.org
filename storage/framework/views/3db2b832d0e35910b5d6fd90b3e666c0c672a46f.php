

<?php $__env->startSection('title','Service Supplier Payment'); ?>

<?php $__env->startSection('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-paypal"></i> Service Supplier Payment </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Service Supplier Payment</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>    
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    <div class="row content-background mt-2 p-2">
      <div class="col-md-2">
        <div class="form-group mb-0 radio-active form_type_new" onclick="newf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="new" id="new"  checked="true">
          <label class="form-check-label font-weight-bold" for="new">New Payment</label>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_clear" onclick="clearf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="clear" id="clear">
          <label class="form-check-label font-weight-bold" for="clear">Clear ALL</label>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_edit" onclick="editf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="edit" id="edit">
          <label class="form-check-label font-weight-bold" for="edit">Payment Edit</label>
        </div>
      </div>     

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_delete" onclick="deletef()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="delete" id="delete">
          <label class="form-check-label font-weight-bold" for="delete">Payment Delete</label>
        </div>
      </div>
      <div class="col-md-4"></div>
    </div>
  
          
    
  <form  action="<?php echo e(route('workshop-payment.store')); ?>" method="post" id="receipt_submit" class="row mt-1 py-2 new_payment">
    <?php echo csrf_field(); ?>        
    <div class="col-md-12 pt-1 content-background">
      <div class="row">
        <div class="col-md-8">
          <div class="form-group">
            <label for="supplier_id" class="font-weight-bold mb-0">Workshop: </label>
            <select name="supplier_id" id="supplier_id" class="form-control font-weight-bold" required="true" >
              <option value="">Select Workshop </option>                  
                <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option  value="<?php echo e($data->supplier_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?>, &nbsp;(<?php echo e(ucwords(strtolower($data->address))); ?>)</option>                          
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
            </select>
          </div>
        </div>
        <div class="col-md-4 text-center d-none " id="bill_empty">
          <span class="font-weight-bold">This workshop have no bill!!!</span>
        </div>
      </div>
    </div>

    <div class="col-md-12 d-none content-background mt-1 due_table_section">
      <div class="row p-2">
        <div class="col-md-12 px-1">
          <div class="form-group">
            <label for="purpose" class="font-weight-bold mb-0">Purpose:</label>                    
            <input type="text" name="purpose" id="purpose" class="form-control"  autocomplete="off" placeholder="Enter payment purpose">                    
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="req_id" class="mb-0 font-weight-bold">Cash Requisition:</label>
            <select name="req_id" class="form-control" id="req_id" >
              <option value="">Select Requisition</option>
              <?php $__currentLoopData = $requisitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value->req_id); ?>"><?php echo e($value->req_id); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
            </select>
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group ">
            <label for="receipt_no" class="font-weight-bold mb-0">Workshop Money Receipt No: </label>
            <input type="text" name="receipt_no" id="receipt_no" value="" placeholder="Enter workshop money receipt no" class="form-control receipt_no" autocomplete="off" >
          </div> 
        </div>
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="payment_date" class="font-weight-bold mb-0">Payment Date:</label>
              <input type="text" name="payment_date" id="payment_date" value="<?php echo e(date('d-m-Y')); ?>" class="date form-control"  autocomplete="off">                    
          </div>
        </div>

        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="paid_amount" class="font-weight-bold mb-0">Payment Amount:</label>
              <input type="text" name="paid_amount" id="paid_amount" onkeyup="paid_amountf(value)" onclick="this.select()" class="form-control text-right " value="0" autocomplete="off">                    
          </div>
        </div>   
        
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="total_remaining" class="font-weight-bold mb-0">Remaining Amount:</label>
              <input type="text" name="total_remaining" id="total_remaining" class="form-control text-right " value="0" readonly="true" autocomplete="off">                    
          </div>
        </div>   
        
      </div>
      <div class="row px-2">
        <table class="col-md-12 table table-hover table-striped">
          <thead class="bg-primary text-center">
            <th class="align-middle" >Date</th>
            <th class="align-middle" >Invoice No</th>
            <th class="align-middle" >Net Amount</th>                 
            <th class="align-middle" >Paid Amount</th>
            <th class="align-middle" >Auth.Pending</th>
            <th class="align-middle" >Due Amount</th>
            <th class="align-middle" style="width: 130px;" >Payment</th>
            <th class="align-middle" style="width: 130px;" >Deduct</th>
            <th class="align-middle" style="width: 130px;" >Remaining</th>
            <th class="align-middle" >Action</th>
          </thead>
          <tbody id="bill_result_show"></tbody>
        </table>
      </div>

      <div class="row px-2">
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label for="payment_type" class="font-weight-bold mb-0">Payment Type:</label>
            <select name="payment_type" onchange="payment_typef(value)" class="form-control payment_type" id="payment_type" >
              <option value="">Select Payment Type</option>
              <option value="cash">Cash</option>
              <option value="bank">Bank</option>
              <option value="bkash">Bkash</option>
            </select>
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group d-none bank">
            <label for="bank_id" class="font-weight-bold mb-0">Bank:</label>
            <select name="bank_id" class="form-control bank_id " id="bank_id" >
              <option value="">Select bank</option>
              <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($bank->bank_id); ?>" class="py-1 my-1" ><?php echo e(ucwords(strtolower($bank->bank_name))); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>                    
        </div>

        <div class="col-md-4 px-1">
          <div class="form-group d-none bank">
            <label for="cheque_no" class="font-weight-bold mb-0">Cheque/Deposite/Transaction No:</label>
            <input type="text" name="cheque_no" class="form-control" id="cheque_no" placeholder="Enter cheque/deposite/slip no/transection id">
          </div>                    
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group d-none bank">
            <label for="cheque_date" class="font-weight-bold mb-0">Cheque/Deposite/Transaction Date:</label>
            <input type="text" name="cheque_date" class="date form-control" id="cheque_date" value="<?php echo e(date('d-m-Y')); ?>">
          </div>                    
        </div>

        <div class="col-md-12 bg-secondary py-2 mb-2 text-right float-right">
          <button type="button" onclick="submitf()" class="btn submit btn-sm btn-primary">Submit</button>
        </div>
      </div>
    </div>
    
  </form> 

    
  <form  action="<?php echo e(route('workshop-payment.receipt-update')); ?>" method="post" id="receipt_update" class="mt-1 row py-2 d-none edit_section">
    <?php echo csrf_field(); ?>
    <div class="col-md-12 pt-1 content-background">
      <div class="row">
        <div class="col-md-8">
          <div class="form-group">
            <label for="esupplier_id" class="font-weight-bold mb-0">Workshop : </label>
              <select name="supplier_id" id="esupplier_id" class="form-control" required="true" >
              <option value="">Select Workshop  </option>                    
                <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e($data->company_name); ?>, &nbsp;(<?php echo e($data->address); ?>)</option>                            
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
            </select>
          </div>
        </div>          
        <div class="col-md-4">
          <div class="form-group d-none " id="edit_receipt">
            <label for="edit_receipt_result" class="font-weight-bold mb-0">Payment No : </label>
            <select name="payment_id" id="edit_receipt_result" class="form-control"  ></select>
          </div> 
        </div>
      </div>
    </div>
    <div class="col-md-12 d-none edit_form_section edit_receipt_result_show content-background mt-1"></div>
  </form>


    
  <form  action="<?php echo e(route('workshop-payment.receipt-delete')); ?>" method="post" id="receipt_delete" class=" mt-1 py-2  d-none row delete_section">
    <?php echo csrf_field(); ?>
    <div class="col-md-12  pt-1 content-background">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="dsupplier_id" class="font-weight-bold mb-0">Workshop : </label>
            <select name="supplier_id" id="dsupplier_id" class="form-control" required="true" >
              <option value="" >Select Workshop  </option>
              <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e($data->company_name); ?>, &nbsp;(<?php echo e($data->address); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>          
        <div class="col-md-6">
          <div class="form-group d-none " id="delete_receipt">
            <label for="delete_receipt_result" class="font-weight-bold mb-0">Payment No : </label>
            <select name="payment_id" id="delete_receipt_result" class="form-control" required="true" >
            </select>
          </div> 
        </div>
      </div>
    </div>
    <div class="col-md-12 d-none mt-1 delete_form_secton delete_receipt_result_show content-background"></div>
  </form> 

    
    
    <div class="modal fade" id="bill_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" >           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Bill Detail</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="result"></div>
          </div>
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

    $('#edit_date').datepicker({  
      format: 'dd-mm-yyyy'
    }); 

      // number format
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    }; 

    var token = $('#token').val();


    /// product type on change fucntion
    $('#supplier_id').change(function(){
        $('.result_show').addClass('d-none');
        var id = $(this).val();

        $('#paid_amount').val('');
        $('#receipt').addClass('d-none');      
        if (id != '') {            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('workshop-payment.bill-select')); ?>",
                data:{
                  'supplier_id':id, '_token':token,
                },
                success:function(result){   
                          
                  if (result == 0) {
                    $('#receipt').addClass('d-none');
                    $('#date_show').addClass('d-none');
                    $('#bill_result_show').html('');
                    $('.due_table_section').addClass('d-none')
                    $('#bill_empty').removeClass('d-none');
                    $('#show_supplier_id').val('');
                  }else{
                    $('#receipt').removeClass('d-none');
                    $('#date_show').removeClass('d-none');
                    $('#bill_result_show').html(result);
                    $('.due_table_section').removeClass('d-none')
                    $('#bill_empty').addClass('d-none');
                    $('#show_supplier_id').val(id);
                  }                
                  
                }
              });
        }else{
          $('#receipt').addClass('d-none');
          $('#date_show').addClass('d-none');
          $('#bill_empty').addClass('d-none');
          $('.due_table_section').addClass('d-none')
        }
        
    });




          /// product type on change fucntion
    $('#esupplier_id').change(function(){
      $('.result_show').addClass('d-none');      
      var id = $(this).val();
      $('#bill').addClass('d-none');
      $('#bill_empty').addClass('d-none');   
      if (id != '') {            
          $.ajax({
              type:'post',
              url:"<?php echo e(route('workshop-payment.receipt-select')); ?>",
              data:{
                'supplier_id':id, '_token':token,
              },
              success:function(result){
                $('#edit_receipt').removeClass('d-none');
                $('#edit_receipt_result').html(result);
              }
            });
      }else{
        $('#edit_receipt').addClass('d-none');
        $('#edit_receipt_result').html('');
      }        
    });

            /// product type on change fucntion
    $('#dsupplier_id').change(function(){
        $('.result_show').addClass('d-none');
        var id = $(this).val();

        $('#dbill').addClass('d-none');
        $('#dbill_empty').addClass('d-none');  
        if (id != '') {
            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('workshop-payment.receipt-select')); ?>",
                data:{
                  'supplier_id':id, '_token':token,
                },
                success:function(result){
                  if (result == 0) {
                  $('#delete_receipt').addClass('d-none');
                  $('#delete_receipt_empty').removeClass('d-none');

                }else{
                  $('#delete_receipt_empty').addClass('d-none');
                  $('#delete_receipt').removeClass('d-none');
                  $('#delete_receipt_result').html(result);
                }                
                
              }
            });
      }else{
        $('#delete_receipt').addClass('d-none');
        $('#delete_receipt_empty').addClass('d-none');
        $('#delete_receipt_result').html('');
      }
        
        
    });


        ///category on change function
    $('#edit_receipt_result').change(function(){
      var receipt_no = $(this).val();
      var supplier_id = $('#esupplier_id').val();        
      if (receipt_no != '') {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('workshop-payment.receipt-detail')); ?>",
          data:{
            'payment_id':receipt_no,'supplier_id':supplier_id, 'type':'edit', '_token':token,
          },
          success:function(result){
            $('.edit_form_section').removeClass('d-none');
            $('.edit_receipt_result_show').html(result);
            $('.date').datepicker({
                format: 'dd-mm-yyyy'
            });                
          }
        });
      }else{
        $('.edit_form_section').addClass('d-none');
        $('.edit_receipt_result_show').html('');
      }
    });


         ///category on change function
    $('#delete_receipt_result').change(function(){
      var receipt_no = $(this).val();
      var supplier_id = $('#dsupplier_id').val();
      $('.requisition_sec').addClass('d-none');        
      if (receipt_no != '') {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('workshop-payment.receipt-detail')); ?>",
          data:{
            'payment_id':receipt_no, 'supplier_id':supplier_id, 'type':'delete', '_token':token,
          },
          success:function(result){
            $('.delete_form_secton').removeClass('d-none');
            $('.delete_receipt_result_show').html(result);
          }
        });
      }else{
        $('.delete_form_secton').addClass('d-none');
        $('.delete_receipt_result_show').html('');
      }
    });


    /// add cart function
    function submitf() {      
      var error = '';      
      var result = '';      
      var purpose = $('#purpose').val();
      var req_id = $('#req_id').val();
      var receipt_no = $('#receipt_no').val();
      var paid_amount = $('#paid_amount').val().replace(/,/g,'');
      var payment_type = $('#payment_type').val();
      var bank_id = $('#bank_id').val();
      var cheque_no = $('#cheque_no').val();
      var cheque_date = $('#cheque_date').val();    

      if (purpose == '') {
        error = 'error';
        var txt = 'Purpose is required.'; 
        result +='\n'+txt;
      }
      if (req_id == '') {
        error = 'error';
        var txt = 'Cash requisition is required.'; 
        result +='\n'+txt;
      }
      if (receipt_no == '') {
        error = 'error';
        var txt = 'Money receipt no is required.'; 
        result +='\n'+txt;
      }
      if (paid_amount == '') {
        error = 'error';
        var txt = 'Paid amount is required.'; 
        result +='\n'+txt;  
      }

      if (payment_type == '') {
        error = 'error';
        var txt = 'Payment type is required.'; 
        result +='\n'+txt;
      }else if(payment_type == 'bank'){        
        if (bank_id == '') {
          error = 'error';
          var txt = 'Bank is required.'; 
          result +='\n'+txt;
        }

        if (cheque_no == '') {
          error = 'error';
          var txt = 'cheque no is required.'; 
          result +='\n'+txt;
        }
        if (cheque_date == '') {
          error = 'error';
          var txt = 'cheque date is required.'; 
          result +='\n'+txt;
        }
      }else if(payment_type == 'bkash'){        
        if (bank_id == '') {
          error = 'error';
          var txt = 'Bkash account no is required.'; 
          result +='\n'+txt;
        }
        if (cheque_no == '') {
          error = 'error';
          var txt = 'Transection ID is required.'; 
          result +='\n'+txt;
        }
      }

      if (error == 'error') {
        swal(result);
      }else{
        var total = 0;
        var count = $("input[name='check[]']:checked").length;        
          if (count>0) {
            $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();                            
              var amount = $('.payment'+id).val().replace(/,/g,'');;
              total = parseFloat(amount)+parseFloat(total);
            });
          }else{
            $("input[class *= 'payment_check']").each(function(){
              var id = $(this).val();                                          
              var amount = $('.payment'+id).val().replace(/,/g,'');;
              total = parseFloat(amount)+parseFloat(total);                  
            });                             
          }

          if (parseInt(paid_amount) == parseInt(total)) {
            $('.submit').attr("disabled", 'disabled');
            $('#receipt_submit').submit();
            $('#loader').removeClass('d-none');
          }else{
            swal('Paid amount and bills amount is mismactch.');
            return false;
          }
        
      }        
    }

        /// add cart function
    function updatef() {
      var error = '';      
      var result = '';
      var purpose = $('#epurpose').val();
      var req_id = $('#ereq_id').val();
      var receipt_no = $('#ereceipt_no').val();
      var paid_amount = $('#epaid_amount').val().replace(/,/g,'');
      var payment_type = $('#epayment_type').val();
      var bank_id = $('#ebank_id').val();
      var cheque_no = $('#echeque_no').val();
      var cheque_date = $('#echeque_date').val();    

      if (purpose == '') {
        error = 'error';
        var txt = 'Purpose is required.'; 
        result +='\n'+txt;
      }
      if (req_id == '') {
        error = 'error';
        var txt = 'Cash requisition is required.'; 
        result +='\n'+txt;
      }
      if (receipt_no == '') {
        error = 'error';
        var txt = 'Money receipt no is required.'; 
        result +='\n'+txt;
      }
      if (paid_amount == '') {
        error = 'error';
        var txt = 'Paid amount is required.'; 
        result +='\n'+txt;  
      }

      if (payment_type == '') {
        error = 'error';
        var txt = 'Payment type is required.'; 
        result +='\n'+txt;
      }else if(payment_type == 'bank'){        
        if (bank_id == '') {
          error = 'error';
          var txt = 'Bank is required.'; 
          result +='\n'+txt;
        }

        if (cheque_no == '') {
          error = 'error';
          var txt = 'cheque no is required.'; 
          result +='\n'+txt;
        }
        if (cheque_date == '') {
          error = 'error';
          var txt = 'cheque date is required.'; 
          result +='\n'+txt;
        }
      }else if(payment_type == 'bkash'){        
        if (bank_id == '') {
          error = 'error';
          var txt = 'Bkash account no is required.'; 
          result +='\n'+txt;
        }
        if (cheque_no == '') {
          error = 'error';
          var txt = 'Transection ID is required.'; 
          result +='\n'+txt;
        }
      }
      if (error == 'error') {
        swal(result);
      }else{
        var total = 0;
        var count = $("input[name='check[]']:checked").length;        
        if (count>0) {
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();                            
            var amount = $('.payment'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);
          });
        }else{
          $("input[class *= 'payment_check']").each(function(){
            var id = $(this).val();                                          
            var amount = $('.payment'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);                  
          });                             
        }

        if (parseInt(paid_amount) == parseInt(total)) {
          $('.update').attr("disabled", 'disabled');
          $('#receipt_update').submit();
          $('#loader').removeClass('d-none');
        }else{
          swal('Paid amount and bills amount is mismactch.');
          return false;
        }        
      }                
    }



    /// edit stock function
    function editf() {
      $('.new_payment').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#supplier_id').val('');
      $('.edit_section').removeClass('d-none');
      $('#esupplier_id').val('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_secton').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dsupplier_id').val('');
      $('#date_show').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('#show_supplier_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');

      $('.custom_form-check-input').prop('checked', false);
      $('#edit').prop('checked', true);
      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }

        /// edit stock function
    function deletef() {
      $('.edit_section').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#esupplier_id').val('');
      $('.new_payment').addClass('d-none');    
      $('.delete_section').removeClass('d-none');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('#date_show').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')

      $('.custom_form-check-input').prop('checked', false);
      $('#delete').prop('checked', true);
      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').addClass('radio-active').removeClass('radio-inactive');
    }


    /// edit stock function
    function newf() { 
      $('.new_payment').removeClass('d-none');
      $('.edit_section').addClass('d-none');
      $('#esupplier_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('.delete_form_secton').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dsupplier_id').val('');

      $('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);
      $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }



    //// clear function
    function clearf() {      
      $('.new_payment').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#supplier_id').val('');
      $('.edit_section').addClass('d-none');
      $('#esupplier_id').val('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_secton').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dsupplier_id').val('');
      $('#date_show').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('#show_supplier_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
        
      $('.custom_form-check-input').prop('checked', false);
      $('#clear').prop('checked', true);
      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
    }
    /// paid amount enter function



    function paid_amountf(amount) {
      paid_amount = amount.replace(/,/g , '');
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\`\|\"\;\:\=\'\ \~\[\]\-]+$/;       
      if (paid_amount != '') {
        if (paid_amount.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('#paid_amount').val(0);
          $('.payment').val(0);
          $('.bad_debt').val(0);
          $("input[class *='bill_no']").each(function(){
            var bill_no = $(this).val();
            var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
            $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
          });
        }else{
          var type = $("input[name='receipt_ccc']:checked").val();
          paid_amountcal = paid_amount.replace(/,/g , '');                  
          var count = $("input[name='check[]']:checked").length;        
          if (count>0) {
            $('.payment').val(0);
            $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
              
              if (bad_debt == '') {
                bad_debt = 0;
              }
              var net_amount = (parseFloat(due_amount) - parseFloat(bad_debt));
              if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
                $('.payment'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
                $('.remaining'+id).val(0);
                paid_amountcal = rest_amount;
                $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
              }else{                             
                var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
                $('.payment'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                paid_amountcal = 0;
                $('#total_remaining').val(0);
                return false;
              }                
            });

          }else{
            $('.payment').val(0);
            $("input[class *= 'bill_no']").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
              
              if (bad_debt == '') {
                bad_debt = 0;
              }
              var net_amount = (parseFloat(due_amount) - parseFloat(bad_debt));
              if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
                $('.payment'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
                $('.remaining'+id).val(0);
                paid_amountcal = rest_amount;
              }else{       
                var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
                $('.payment'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                paid_amountcal = 0;
                return false;
              }          

            });
          }  
        }
      }else{
        $('.payment').val(0);
        $('.bad_debt').val(0);
        $("input[class *='bill_no']").each(function(){
          var bill_no = $(this).val();
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
          $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
        });
        $('#total_remaining').val(0);
      }

      if (paid_amount != '' || paid_amount != 0) {
        var type = $("input[name='receipt_ccc']:checked").val();
        if (type == 'new') {
          $('#paid_amount').val(formatToCurrencyInteger(parseFloat(paid_amount)));
        }else{
          $('#epaid_amount').val(formatToCurrencyInteger(parseFloat(paid_amount)));
        }

      }
      total_amountf();
      total_bad_debtf();        
    }
      
  

        /// paid amount enter function
    function epaid_amountf(amount) {  
      var exp = /[A-Za-z]/;
      if (amount.match(exp)) {
        swal('Invalid amount');
        $('.epayment').val(0);
        $('#epaid_amount').val(0);
      }else{
        $('.epayment').val(0);
        var count = $("input[name='echeck[]']:checked").length;        
        if (count>0) {
          $("input[name='echeck[]']:checked").each(function(){
            var id = $(this).val();
            var due_amount = $('.edue_amount'+id).val();
            
            var bad_debt = $('.ebad_debt'+id).val();
            
            if (bad_debt == '') {
              bad_debt = 0;
            }
            var net_amount = (parseFloat(due_amount) -  parseFloat(bad_debt));
            if (parseFloat(amount) > parseFloat(net_amount)) {
              var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
              $('.epayment'+id).val(net_amount);
              amount = rest_amount;
            }else{                             
              $('.epayment'+id).val(amount);
              amount = 0;
              return false;
            }
          });
        }else{
          $('.epayment').val(0);
          $("input[class *= 'epayment_check']").each(function(){
            var id = $(this).val();
            var due_amount = $('.edue_amount'+id).val();
            
            var bad_debt = $('.ebad_debt'+id).val();
            
            if (bad_debt == '') {
              bad_debt = 0;
            }
            var net_amount = (parseFloat(due_amount) -  parseFloat(bad_debt));
            if (parseFloat(amount) > parseFloat(net_amount)) {
              var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
              $('.epayment'+id).val(net_amount);
              amount = rest_amount;
            }else{                             
              $('.epayment'+id).val(amount);
              amount = 0;
              return false;
            }
          });                             
        }
        var total_paid_payment = 0;
        var total_bad_debt = 0;
        $("input[class *= 'epayment_check']").each(function(){
          var id = $(this).val();
          var paid_amount = $('.epayment'+id).val()
          var bad_debt = $('.ebad_debt'+id).val();
          if (paid_amount == '') {
            paid_amount = 0;
          }            
          if (bad_debt == '') {
            bad_debt = 0;
          }          
          total_paid_payment = parseFloat(paid_amount) + parseFloat(total_paid_payment);
          total_bad_debt = parseFloat(bad_debt) + parseFloat(total_bad_debt);            
        });          
        $('.etotal_paid_payment').text(total_paid_payment);
        $('.etotal_bad_debt').text(total_bad_debt);          
      }
    }


    
    // payment type function
    function payment_typef(payment_type) {
      var type = $("input[name='receipt_ccc']:checked").val();
      if (type == 'new') {  
        if (payment_type == 'cash') {
          $('.bank').addClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#cheque_date').val('');
        }else if(payment_type == 'bank'){
          $('.bank').removeClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#cheque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }else if(payment_type == 'bkash'){
          $('.bank').removeClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#cheque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }else{
          $('.bank').addClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#cheque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }
      }else{
        if (payment_type == 'cash') {
          $('.ebank').addClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#echeque_date').val('');
        }else if(payment_type == 'bank'){
          $('.ebank').removeClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#echeque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }else if(payment_type == 'bkash'){
          $('.ebank').removeClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#echeque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }else{
          $('.ebank').addClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#echeque_date').val('<?php echo e(date("d-m-Y")); ?>');
        }
      }
    }

      /// details function
    function bill_detailsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.workshop-bill-show')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
        }
      });      
    }



    
      // payment amount function
    function amountf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.payment'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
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
        $('.payment'+bill_no).val(0);  
        var remaining = parseFloat(due_amount) - parseFloat(bad_debt);
        $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
      }else{
        $("input[name='check[]']:checked").each(function(){
          var id = $(this).val();
          if (id != bill_no) {
            var eentry_amount = $('.payment'+id).val().replace(/,/g , '');
            if (eentry_amount == '') {
              eentry_amount = 0;
            }
            total_amount = parseFloat(eentry_amount) + parseFloat(total_amount);
          } 
        }); 

        if (entry_amount == '') {
          entry_amount = 0;
        }
        
        var rest_amount = parseFloat(paid_amount)-parseFloat(total_amount);
        var total_entry_amount = parseFloat(bad_debt)+parseFloat(entry_amount);
        if (parseFloat(entry_amount)>parseFloat(rest_amount)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than remaining amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.payment'+bill_no).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(bad_debt);
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
        }else if(parseFloat(entry_amount)>parseFloat(rest_amount)){
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total received amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.payment'+bill_no).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(bad_debt);
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
        }else{
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.payment'+bill_no).val(0);        
            var remaining = parseFloat(due_amount) - parseFloat(bad_debt);
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
          }else{
            var remaining = parseFloat(due_amount) - parseFloat(total_entry_amount);
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
          }
        }   
      }

      total_amountf();
      var entry_amountc = $('.payment'+bill_no).val().replace(/,/g , '');
      if (entry_amountc != '') {
        $('.payment'+bill_no).val(formatToCurrencyInteger(parseFloat(entry_amountc)));
      }
    }  




          // bill check function
    function bill_checkf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      if (due_amount == '') {
        due_amount = 0;
      }
      var type = $("input[name='receipt_ccc']:checked").val();     
      if ($('.check'+bill_no).is(':checked')) {
        var count = $("input[name='check[]']:checked").length;        
        if (count == 1) {
          $('.payment').val(0);
          $('.bad_debt').val(0);
          $("input[class *='bill_no']").each(function(){
            var bill_no = $(this).val();
            var due_amountc = $('.due_amount'+bill_no).val().replace(/,/g , '');
            $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amountc)));
          });
          if (type == 'new') {
            var paid_amountc = $('#paid_amount').val().replace(/,/g , '');
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));
          }else{
            var paid_amountc = $('#epaid_amount').val().replace(/,/g , '');
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));  
          }
        }

        $('.payment'+bill_no).removeAttr("readonly");
        $('.bad_debt'+bill_no).removeAttr("readonly");
        if (type == 'new') {
          var paid_amount = $('#paid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
          var total_remaining = $('#total_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.payment'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+bill_no).val(0);
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.payment'+bill_no).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#total_remaining').val(0);
          } 
        }else{
          var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
          var total_remaining = $('#etotal_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.payment'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+bill_no).val(0);
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.payment'+bill_no).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#etotal_remaining').val(0);
          } 
        }
      }else{
        $('.payment'+bill_no).attr("readonly","true").val(0);
        $('.bad_debt'+bill_no).attr("readonly","true").val(0);
        $('.remaining'+bill_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
        
        var type = $("input[name='receipt_ccc']:checked").val(); 
        if (type == 'new') {
          var paid_amountcal = $('#paid_amount').val().replace(/,/g , '');
        }else{
          var paid_amountcal = $('#epaid_amount').val().replace(/,/g , '');
        } 
        var count = $("input[name='check[]']:checked").length;
        if (count == 0) {
          $("input[class *= 'bill_no']").each(function(){
            var id = $(this).val();
            var due_amount = $('.due_amount'+id).val();
            var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
            
            if (bad_debt == '') {
              bad_debt = 0;
            }
            var net_amount = (parseFloat(due_amount) - parseFloat(bad_debt));
            if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
              $('.payment'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
              $('.remaining'+id).val(0);
              paid_amountcal = rest_amount;
            }else{       
              var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
              $('.payment'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
              $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
              paid_amountcal = 0;
              return false;
            }          
          });
        }
      }   

      total_amountf();
      total_bad_debtf();  
    }




    
        // bad debt function
    function bad_debtf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.payment'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      var total_amount = 0;
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/;       
    
      if (bad_debt.match(exp)) {
        swal({
          title: "Invalid!",
          text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
          icon: "warning",
          button: "Okay, I will check!",
        });
        $('.bad_debt'+bill_no).val(0);        
        var total_payment = parseFloat(entry_amount);
        var remaining = parseFloat(due_amount) - parseFloat(total_payment);
        $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
      }else{
        if (bad_debt == '') {
          bad_debt = 0;
        }
        var total_entry_amount = parseFloat(bad_debt)+parseFloat(entry_amount); 
        if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total due amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.bad_debt'+bill_no).val(0);        
          var total_payment = parseFloat(entry_amount);
          var remaining = parseFloat(due_amount) - parseFloat(total_payment);
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
        }else{
          var remaining = parseFloat(due_amount) - parseFloat(total_entry_amount);
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining));
        }          
      }   

      total_bad_debtf();
      var bad_debtc = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      if (bad_debtc != '') {
        $('.bad_debt'+bill_no).val(formatToCurrencyInteger(parseFloat(bad_debtc)));
      }

    }

            //total bad debt function
    function total_bad_debtf() {
      var debt = 0;
      $("input[name='bad_debt[]']").each(function(){
        var entrydebt = $(this).val().replace(/,/g , '');
        if (entrydebt == '') {
          entrydebt = 0;
        }
        debt = parseFloat(debt) + parseFloat(entrydebt);
      }); 
      $('.total_bad_debt').val(formatToCurrencyInteger(parseFloat(debt)));
    }


        //total amount function
    function total_amountf() {
      var received = 0;  
      var type = $("input[name='receipt_ccc']:checked").val();    
      $("input[name='amount[]']").each(function(){
        var entryAmount = $(this).val().replace(/,/g , '');
        if (entryAmount == '') {
          entryAmount = 0;
        }
        received = parseFloat(received) + parseFloat(entryAmount);
        
      }); 
      $('.total_paid_payment').val(formatToCurrencyInteger(parseFloat(received)));
      if (type == 'new') {
        var paid_amountttt = $('#paid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = parseFloat(paid_amountttt) - parseFloat(received);
        
        $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amountttt)));
      }else{
        var paid_amountttt = $('#epaid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = parseFloat(paid_amountttt) - parseFloat(received);
        $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amountttt)));
      }
    }

    function receiptDeletef() {
      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
        buttons: ["Oh, No!", "Yes, Delete It!"],
      })
      .then((willDelete) => {
        if (willDelete) {
          $('#loader').removeClass('d-none');
          $('#receipt_delete').submit();
          return true;
        } else {
          return false;
        }
      });
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/workshop/workshop_payment.blade.php ENDPATH**/ ?>