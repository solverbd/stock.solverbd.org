

<?php $__env->startSection('title','Supplier Payment'); ?>

<?php $__env->startSection('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-paypal"></i>&nbsp;Supplier Money Receipt </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="#">Supplier Money Receipt</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    <div class="row content-background mt-2 p-2">
      <div class="col-md-2">
        <div class="form-group mb-0 radio-active-lg form_type_new" onclick="newf()" >
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="new" id="new"  checked="true">
          <label class="form-check-label font-weight-bold" for="new">New</label>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive-lg form_type_clear" onclick="clearf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="clear" id="clear" >
          <label class="form-check-label font-weight-bold" for="clear">Clear</label>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive-lg form_type_edit" onclick="editf()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="edit" id="edit" >
          <label class="form-check-label font-weight-bold" for="edit"> Edit </label>
        </div>
      </div> 
      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive-lg form_type_delete" onclick="deletef()">
          <input class="custom_form-check-input" name="receipt_ccc" type="radio" value="delete" id="delete" >
          <label class="form-check-label font-weight-bold" for="delete"> Delete</label>
        </div>
      </div>
      <div class="col-md-4"></div>
    </div>  
          
      
    <form  action="<?php echo e(route('supplier-payment.receipt_submit')); ?>" method="post" id="receipt_submit" class="row mt-2 p-2 content-background new_stock_section" >
      <?php echo csrf_field(); ?>          
      <div class="col-md-6 px-1">
        <div class="form-group">
          <label for="supplier_id" class="font-weight-bold mb-0">Supplier: </label>
          <select name="supplier_id" id="supplier_id" class="form-control text-capitalize" required="true" >
            <option value="">Select Supplier  </option>                  
              <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e(strtolower($data->company_name)); ?></option>                          
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
          </select>
        </div>
      </div>

      <div class="col-md-4 text-center d-none " id="bill_empty">
        <span class="font-weight-bold">This supplier have no bill!!!</span>
      </div>

      <div class="col-md-4 px-1">
        <div class="form-group d-none " id="receipt">
          <label for="receipt_no" class="font-weight-bold mb-0">Supplier Money Receipt No: </label>
          <input type="text" name="receipt_no" id="receipt_no" value="" placeholder="Enter supplier money receipt no" class="form-control receipt_no" autocomplete="off" >
        </div> 
      </div>

      <div class="col-md-2 px-1">
        <div class="form-group d-none " id="date_show">
          <label for="receipt_date" class="font-weight-bold mb-0">Money Receipt Date: </label>
          <input type="text" name="receipt_date" class="date receipt_date form-control"  value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
        </div> 
      </div>

      <div class="col-md-6 px-1 d-none due_table_section">
        <div class="form-group">
          <label for="purpose" class="font-weight-bold mb-0">Purpose:</label>
          <input type="text" name="purpose" id="purpose" class="form-control" placeholder="Enter payment purpose" autocomplete="off">
        </div>          
      </div>
      <div class="col-md-2 px-1 d-none due_table_section">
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
      <div class="col-md-2 px-1 d-none due_table_section">
        <div class="form-group">
          <label for="paid_amount" class="mb-0 font-weight-bold">Paid Amount:</label>
          <input type="text" name="paid_amount" id="paid_amount" onkeyup="paid_amountf(value)" class="form-control text-right" placeholder="Enter paid amount" autocomplete="off">
        </div>
      </div>
      <div class="col-md-2 px-1 d-none due_table_section">
        <div class="form-group">
          <label for="total_remaining" class="mb-0 font-weight-bold">Remaining Amount:</label>
          <input type="text" name="remaining" id="total_remaining" class="form-control text-right total_remaining" readonly="true" value="0" autocomplete="off">
        </div>
      </div>

      <div class="col-md-12 px-1 d-none due_table_section">
        <table class="table table-hover table-striped ">
          <thead class="bg-primary text-center">
            <th>Lot No</th>
            <th>Bill Amount</th>
            <th>Paid Amount</th>
            <th>Auth. Pending</th>
            <th>Due Amount</th>
            <th style="width: 130px;" >Payment</th>
            <th style="width: 130px;" >Deduct</th>
            <th style="width: 130px;" >Remaining</th>
            <th class="px-0">Action</th>
          </thead>
          <tbody id="bill_result_show"></tbody>
        </table>
      </div>

      <div class="col-md-12 px-1 d-none due_table_section">
        <div class="row">
          <div class="col-md-2">
            <div class="form-group">
              <label for="payment_type" class="font-weight-bold mb-0" >Payment Type:</label>
              <select name="payment_type" class="form-control" id="payment_type" onchange="payment_typef(value)" required="true">
                <option value="">Select payment type</option>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
              </select>
            </div>
          </div>
          
          <div class="col-md-4 px-1">
            <div class="d-none bank_area">
              <label for="bank_id" class="font-weight-bold mb-0" >Bank:</label>
              <select name="bank_id" class="form-control bank_id " id="bank_id" >
                <option value="">Select bank</option>
                <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($bank->bank_id); ?>" class="py-1 my-1" ><?php echo e(ucwords(strtolower($bank->bank_name))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div> 
          </div>

          <div class="col-md-2 px-1">
            <div class="d-none bank_area">
              <label for="cheque_date" class="font-weight-bold mb-0" >Cheque Date:</label>
              <input type="text" name="cheque_date" class="form-control date cheque_date " id="cheque_date" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
            </div> 
          </div>

          <div class="col-md-4 px-1">
            <div class="d-none bank_area">
              <label for="cheque_no" class="font-weight-bold mb-0" >Cheque No:</label>
              <input type="text" name="cheque_no" class="form-control check_no " id="check_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
            </div>  
          </div>
        </div>
      </div>
      <div class="col-md-12 bg-seconday px-1 text-right d-none due_table_section">
        <button type="button" onclick="submitf()" class="btn btn-primary">Submit</button>
      </div>
    </form> 


      
    <form  action="<?php echo e(route('supplier-payment.receipt_update')); ?>" method="post" id="receipt_update" class="content-background mt-2 row p-2 d-none edit_form_section">
      <?php echo csrf_field(); ?>
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-6 px-1">
            <div class="form-group">
              <label for="esupplier_id" class="font-weight-bold mb-0">Supplier: </label>
              <select name="supplier_id" id="esupplier_id" class="form-control  text-capitalize" required="true" >
                <option value="">Select Supplier</option>                    
                  <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?></option>                            
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group d-none " id="edit_receipt">
              <label for="edit_receipt_result" class="font-weight-bold mb-0">Payment No: </label>
              <select name="payment_id" id="edit_receipt_result" class="form-control"  >
                <option value="">Select payment no</option>
              </select>
            </div> 
          </div>
        </div>
      </div>
      <div class="col-md-12" >
        <div class="row edit_receipt_result_show"></div>
      </div>
    </form> 


      
    <form  action="<?php echo e(route('supplier-payment.receipt_delete')); ?>" method="post" id="receipt_delete" class="content-background row mt-2 p-2 d-none delete_form_section">
      <?php echo csrf_field(); ?>
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-6 px-1">
            <div class="form-group">
              <label for="dsupplier_id" class="font-weight-bold mb-0">Supplier: </label>
              <select name="suplier_id" id="dsupplier_id" class="form-control  text-capitalize" required="true" >
                <option value="" >Select Supplier  </option>                    
                  <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e(strtolower($data->company_name)); ?></option>                            
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
              </select>
            </div>
          </div>          
          <div class="col-md-6 px-1">
            <div class="form-group d-none " id="delete_receipt">
              <label for="delete_receipt_result" class="font-weight-bold mb-0">Payment No:</label>
              <select name="payment_id" id="delete_receipt_result" class="form-control" required="true" ></select>
            </div> 
          </div>
        </div>
      </div>
      <div class="col-md-12" >
        <div class="row delete_receipt_result_show"></div>
      </div>
    </form> 

    
    
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" >Purchase Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row details_result"></div>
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

    var token = $('#token').val();
          // number format
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
      // return amount.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
    }; 

    /// product type on change fucntion
    $('#supplier_id').change(function(){
        $('.result_show').addClass('d-none');
        var id = $(this).val();
        $('#paid_amount').val('');
        $('#receipt').addClass('d-none');      
        if (id != '') {
            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('supplier-payment.bill-select')); ?>",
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
              url:"<?php echo e(route('supplier-payment.receipt_select')); ?>",
              data:{
                'supplier_id':id, '_token':token,
              },
              success:function(result){
                if (result == 0) {
                  $('#edit_receipt').addClass('d-none');
                  $('#edit_receipt_empty').removeClass('d-none');

                }else{
                  $('#edit_receipt_empty').addClass('d-none');
                  $('#edit_receipt').removeClass('d-none');
                  $('#edit_receipt_result').html(result);
                }                
                
              }
            });
      }else{
        $('#edit_receipt').addClass('d-none');
        $('#edit_receipt_empty').addClass('d-none');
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
          url:"<?php echo e(route('supplier-payment.receipt_select')); ?>",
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
      if (receipt_no.length) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier-payment.receipt_detail')); ?>",
          data:{
            'payment_id':receipt_no, 'type':'edit','supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.edit_receipt_result_show').html(result);
            $('.date').datepicker({ 
              format: 'dd/mm/yyyy'
            });                
          }
        });
      }else{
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
          url:"<?php echo e(route('supplier-payment.receipt_detail')); ?>",
          data:{
            'payment_id':receipt_no, 'type':'delete', 'supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.delete_receipt_result_show').removeClass('d-none');
            $('.delete_receipt_result_show').html(result);
          }
        });
      }else{
        $('.delete_receipt_result_show').addClass('d-none');
      }
    });




    /// form submit function
    function submitf() {
      var supplier_id = $('#supplier_id').val();
      var receipt_no = $('#receipt_no').val();
      var purpose = $('#purpose').val();
      var req_id = $('#req_id').val();
      var paid_amount = $('#paid_amount').val().replace(/,/g,'');
      var total_remaining = $('#total_remaining').val().replace(/,/g,'');
      var payment_type = $('#payment_type').val();
      var msg = '';
      if (supplier_id == '') {
        msg += 'Supplier is required!\n';
      }
      if (receipt_no == '') {
        msg += 'Supplier receipt is required!\n';
      }
      if (purpose == '') {
        msg += 'Purpose is required!\n'; 
      }
      if (req_id == '') {
        msg += 'Cash requisition is required!!\n'; 
      }
      if (paid_amount == '' || paid_amount == 0) {
        msg += 'Paid amount is required!\n'; 
      }
      if (parseFloat(total_remaining)>0) {
        msg += 'Paid amount is remaining!\n'; 
      }
      if (payment_type == '') {
        msg += 'Payment type is remaining!'; 
      }else if(payment_type == 'bank'){
        var bank_id = $('#bank_id').val();
        var check_no = $('#check_no').val();
        if (bank_id == '') {
          msg += 'Bank is required\n';
        }
        if (check_no == '') {
          msg += 'Cheque is required\n';
        }
      }

      if (msg.length) {
        swal(msg);
      }else{
        var total = 0;
        var count = $("input[name='check[]']:checked").length;        
        if (count>0) {
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();                            
            var amount = $('.remark'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);
          });
        }else{
          $("input[class *= 'lot_no']").each(function(){
            var id = $(this).val();                                          
            var amount = $('.remark'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);                  
          });                             
        }
        if (paid_amount == total) {
          $('#loader').removeClass('d-none');
          $('#receipt_submit').submit();            
        }else{
          swal('Paid amount and bills amount are mismatch!');
        }        
      }        
    }


    /// form update function
    function updatef() {
      var supplier_id = $('#esupplier_id').val();
      var receipt_no = $('#ereceipt_no').val();
      var purpose = $('#epurpose').val();
      var req_id = $('#ereq_id').val();
      var paid_amount = $('#epaid_amount').val().replace(/,/g,'');
      var total_remaining = $('#etotal_remaining').val().replace(/,/g,'');
      var payment_type = $('#epayment_type').val();
      var msg = '';
      if (supplier_id == '') {
        msg += 'Supplier is required!\n';
      }
      if (receipt_no == '') {
        msg += 'Supplier receipt is required!\n';
      }
      if (purpose == '') {
        msg += 'Purpose is required!\n'; 
      }
      if (req_id == '') {
        msg += 'Cash requisition is required!!\n'; 
      }
      if (paid_amount == '' || paid_amount == 0) {
        msg += 'Paid amount is required!\n'; 
      }
      if (parseFloat(total_remaining)>0) {
        msg += 'Paid amount is remaining!\n'; 
      }
      if (payment_type == '') {
        msg += 'Payment type is remaining!'; 
      }else if(payment_type == 'bank'){
        var bank_id = $('#ebank_id').val();
        var check_no = $('#echeque_no').val();
        if (bank_id == '') {
          msg += 'Bank is required\n';
        }
        if (check_no == '') {
          msg += 'Cheque is required\n';
        }
      }

      if (msg.length) {
        swal(msg);
      }else{
        var total = 0;
        var count = $("input[name='check[]']:checked").length;        
        if (count>0) {
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();                            
            var amount = $('.remark'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);
          });
        }else{
          $("input[class *= 'lot_no']").each(function(){
            var id = $(this).val();                                          
            var amount = $('.remark'+id).val().replace(/,/g,'');
            total = parseFloat(amount)+parseFloat(total);                  
          });                             
        }
        if (paid_amount == total) {
          $('#loader').removeClass('d-none');
          $('#receipt_update').submit();            
        }else{
          swal('Paid amount and bills amount are mismatch!');
        }        
      }        
    }



    /// edit stock function
    function editf() {
      $('.new_stock_section').addClass('d-none');
      $('.new_stock_section').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#supplier_id').val('');
      $('.edit_form_section').removeClass('d-none');
      $('#esupplier_id').val('');
      $('.delete_form_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dsupplier_id').val('');
      $('#date_show').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('#show_supplier_id').val('');

      $('.custom_form-check-input').prop('checked', false);
      $('#edit').prop('checked', true);
      $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_edit').addClass('radio-active-lg').removeClass('radio-inactive-lg');
      $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
    }

        /// edit stock function
    function deletef() {
      $('.edit_form_section').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#esupplier_id').val('');
      $('.new_stock_section').addClass('d-none');    
      $('.delete_form_section').removeClass('d-none');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('#date_show').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')

      $('.custom_form-check-input').prop('checked', false);
      $('#delete').prop('checked', true);
      $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_delete').addClass('radio-active-lg').removeClass('radio-inactive-lg');
    }


    /// edit stock function
    function newf() { 
      $('.new_stock_section').removeClass('d-none');
      $('.edit_form_section').addClass('d-none');
      $('#esupplier_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('.delete_form_section').addClass('d-none');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dsupplier_id').val('');

      $('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);
      $('.form_type_new').addClass('radio-active-lg').removeClass('radio-inactive-lg');
      $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
    }



    //// clear function
    function clearf() {      
      $('.new_stock_section').addClass('d-none');
      $('.new_stock_section').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#supplier_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('#esupplier_id').val('');
      $('.delete_form_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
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
      $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_clear').addClass('radio-active-lg').removeClass('radio-inactive-lg');
      $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
    }

    function payment_typef(type) {
      if (type == 'bank') {
        $('.bank_area').removeClass('d-none');
        $('.cheque_no').val('');
        $('.bank').val('');
      }else{
        $('.bank_area').addClass('d-none');
        $('.cheque_no').val('');
        $('.bank').val('');
      }
    }

      // purchase details function
    function purchaseDetailsf(lot_no) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.purchase-details')); ?>",
        data:{
          'lot_no': lot_no, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
    }

      // bill check function
    function bill_checkf(lot_no) {
      var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
      if (due_amount == '') {
        due_amount = 0;
      }
      var type = $("input[name='receipt_ccc']:checked").val();     
      if ($('.check'+lot_no).is(':checked')) {
        var count = $("input[name='check[]']:checked").length;        
        if (count == 1) {
          $('.remark').val(0);
          $('.deduct').val(0);
          $("input[class *='lot_no']").each(function(){
            var lot_no = $(this).val();
            var due_amountc = $('.due_amount'+lot_no).val().replace(/,/g , '');
            $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amountc)));
          });
          if (type == 'new') {
            var paid_amountc = $('#paid_amount').val().replace(/,/g , '');
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));
          }else{
            var paid_amountc = $('#epaid_amount').val().replace(/,/g , '');
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(paid_amountc)));  
          }
        }

        $('.remark'+lot_no).removeAttr("readonly");
        $('.deduct'+lot_no).removeAttr("readonly");
        if (type == 'new') {
          var paid_amount = $('#paid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
          var total_remaining = $('#total_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.remark'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+lot_no).val(0);
            $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.remark'+lot_no).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#total_remaining').val(0);
          } 
        }else{
          var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
          var total_remaining = $('#etotal_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = (parseFloat(total_remaining) - parseFloat(due_amount));
            $('.remark'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
            $('.remaining'+lot_no).val(0);
            $('#etotal_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
          }else{                             
            var remaining = parseFloat(due_amount) - parseFloat(total_remaining);
            $('.remark'+lot_no).val(formatToCurrencyInteger(parseFloat(total_remaining)));
            $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(remaining)));
            $('#etotal_remaining').val(0);
          } 
        }
      }else{
        $('.remark'+lot_no).attr("readonly","true").val(0);
        $('.deduct'+lot_no).attr("readonly","true").val(0);
        $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amount)));        
        var type = $("input[name='receipt_ccc']:checked").val(); 
        if (type == 'new') {
          var paid_amountcal = $('#paid_amount').val().replace(/,/g , '');
        }else{
          var paid_amountcal = $('#epaid_amount').val().replace(/,/g , '');
        } 
        var count = $("input[name='check[]']:checked").length;        
        if (count>0) {
          $('.remark').val(0);
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();
            var due_amount = $('.due_amount'+id).val();
            var deduct = $('.deduct'+id).val().replace(/,/g , '');
            if (deduct == '') {
              deduct = 0;
            }
            var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
            if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
              $('.remaining'+id).val(0);
              paid_amountcal = rest_amount;
              $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
            }else{                             
              var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
              $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
              paid_amountcal = 0;
              $('#total_remaining').val(0);
              return false;
            }                
          });
        }else{
          $('.remark').val(0);  
          $("input[class *='lot_no']").each(function(){
            var id = $(this).val();
            var due_amount = $('.due_amount'+id).val();
            var deduct = $('.deduct'+id).val().replace(/,/g , '');
            if (deduct == '') {
              deduct = 0;
            }
            var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
            if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
              var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
              $('.remaining'+id).val(0);
              paid_amountcal = rest_amount;
            }else{       
              var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
              $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
              $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
              paid_amountcal = 0;
              return false;
            }  
          });
        } 
      }  
      total_amountf();
      total_deductf();
    }


    function deductf() {
      var type = $("input[name='receipt_ccc']:checked").val();
      
      if (type == 'new') {
        var amount = $('#paid_amount').val();
          if (amount == '') {
            amount = 0;
          }
        var count = $("input[name='check[]']:checked").length;        
        if (count>0) {
          $('.remark').val(0);
          $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var deduct = $('.deduct'+id).val();
              
              if (deduct == '') {
                deduct = 0;
              }              
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              
              if (parseFloat(amount) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
                $('.remark'+id).val(net_amount);
                amount = rest_amount;
              }else{                             
                $('.remark'+id).val(amount);
                amount = 0;
                return false;
              }                
          });

        }else{
          $('.remark').val(0);
          $("input[class *= 'remark_check']").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var deduct = $('.deduct'+id).val();
              
              if (deduct == '') {
                deduct = 0;
              }
              
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              
              if (parseFloat(amount) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
                $('.remark'+id).val(net_amount);
                amount = rest_amount;
              }else{                             
                $('.remark'+id).val(amount);
                amount = 0;
                return false;
              }              

          });
        }
      }else{
        var amount = $('#epaid_amount').val();
        if (amount == '') {
          amount = 0;
        }
        var count = $("input[name='echeck[]']:checked").length;        
        if (count>0) {
          $('.eremark').val(0);
          $("input[name='echeck[]']:checked").each(function(){
              var id = $(this).val();
              var due_amount = $('.edue_amount'+id).val();
              var deduct = $('.ededuct'+id).val();
              
              if (deduct == '') {
                deduct = 0;
              }
              
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              
              if (parseFloat(amount) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
                $('.eremark'+id).val(net_amount);
                amount = rest_amount;
              }else{                             
                $('.eremark'+id).val(amount);
                amount = 0;
                return false;
              }                
          });

        }else{
          $('.eremark').val(0);
          $("input[class *= 'eremark_check']").each(function(){
              var id = $(this).val();
              var due_amount = $('.edue_amount'+id).val();
              var deduct = $('.ededuct'+id).val();
              
              if (deduct == '') {
                deduct = 0;
              }
              
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              
              if (parseFloat(amount) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(amount) - parseFloat(net_amount));
                $('.eremark'+id).val(net_amount);
                amount = rest_amount;
              }else{                             
                $('.eremark'+id).val(amount);
                amount = 0;
                return false;
              } 
          });

        }
      }
    }


       // deduct function
    function deductf(lot_no) {
      var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
      var deduct = $('.deduct'+lot_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+lot_no).val().replace(/,/g , '');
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
    
      if (deduct.match(exp)) {
        swal({
          title: "Invalid!",
          text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
          icon: "warning",
          button: "Okay, I will check!",
        });
        $('.deduct'+lot_no).val(0);        
        var remaining = parseFloat(due_amount) - parseFloat(entry_amount);
        $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
      }else{
        if (deduct == '') {
          deduct = 0;
        }
        var total_entry_amount = parseFloat(deduct)+parseFloat(entry_amount); 
        if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total due amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.deduct'+lot_no).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(entry_amount);
          $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
        }else{
          var remaining = parseFloat(due_amount) - parseFloat(total_entry_amount);
          $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
        }          
      } 
      total_deductf();
      var deductc = $('.deduct'+lot_no).val().replace(/,/g , '');
      if(deductc != ''){
        $('.deduct'+lot_no).val(formatToCurrencyInteger(parseFloat(deductc)));
      }
    }

          // paid amount function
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
          $('#epaid_amount').val(0);
          $('.remark').val(0);
          $('.deduct').val(0);
          $("input[class *='lot_no']").each(function(){
            var lot_no = $(this).val();
            var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
            $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
          });
        }else{
          var type = $("input[name='receipt_ccc']:checked").val();                    
          paid_amountcal = paid_amount.replace(/,/g , '');       
          var count = $("input[name='check[]']:checked").length;        
          if (count>0) {
            $('.remark').val(0);
            $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var deduct = $('.deduct'+id).val().replace(/,/g , '');
              if (deduct == '') {
                deduct = 0;
              }
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
                $('.remark'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
                $('.remaining'+id).val(0);
                paid_amountcal = rest_amount;
                if (type == 'new') {
                  $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
                }else{  
                  $('#total_remaining').val(formatToCurrencyInteger(parseFloat(rest_amount)));
                }
              }else{                             
                var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
                $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                paid_amountcal = 0;
                if (type == 'new') {
                  $('#total_remaining').val(0);
                }else{  
                  $('#total_remaining').val(0);
                }
                return false;
              }                
            });
          }else{
            $('.remark').val(0);  
            $("input[class *='lot_no']").each(function(){
              var id = $(this).val();
              var due_amount = $('.due_amount'+id).val();
              var deduct = $('.deduct'+id).val().replace(/,/g , '');
              if (deduct == '') {
                deduct = 0;
              }
              var net_amount = (parseFloat(due_amount) - parseFloat(deduct));
              if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                var rest_amount = (parseFloat(paid_amountcal) - parseFloat(net_amount));
                $('.remark'+id).val(formatToCurrencyInteger(parseFloat(net_amount)));
                $('.remaining'+id).val(0);
                paid_amountcal = rest_amount;
              }else{       
                var remaining = parseFloat(net_amount) - parseFloat(paid_amountcal);
                $('.remark'+id).val(formatToCurrencyInteger(parseFloat(paid_amountcal)));
                $('.remaining'+id).val(formatToCurrencyInteger(parseFloat(remaining)));
                paid_amountcal = 0;
                return false;
              }  
            });
          } 
        }           
      }else{
        $('.remark').val(0);
        $('.deduct').val(0);
        $("input[class *='lot_no']").each(function(){
          var lot_no = $(this).val();
          var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
          $('.remaining'+lot_no).val(formatToCurrencyInteger(parseFloat(due_amount)));
        });
        if (type == 'new') {
          $('#total_remaining').val(0);
        }else{
          $('#etotal_remaining').val(0);
        }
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
      total_deductf();
       
    }


          // received amount function
    function amountf(lot_no) {
      var due_amount = $('.due_amount'+lot_no).val().replace(/,/g , '');
      var deduct = $('.deduct'+lot_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+lot_no).val().replace(/,/g , '');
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
        $('.remark'+lot_no).val(0);        
        var remaining = parseFloat(due_amount) - parseFloat(deduct);
        $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
      }else{
        $("input[name='check[]']:checked").each(function(){
          var id = $(this).val();
          if (id != lot_no) {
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
        var rest_amount = parseFloat(paid_amount)-parseFloat(total_amount);
        var total_entry_amount = parseFloat(deduct)+parseFloat(entry_amount);
        if (parseFloat(entry_amount)>parseFloat(rest_amount)) {
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total received amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.remark'+lot_no).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(deduct);
          $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
        }else if(parseFloat(total_entry_amount)>parseFloat(rest_amount)){
          swal({
            title: "Invalid!",
            text: "Your enter amount is greater than total received amount!",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.remark'+lot_no).val(0);        
          var remaining = parseFloat(due_amount) - parseFloat(deduct);
          $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
        }else{
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.remark'+lot_no).val(0);        ;
            var remaining = parseFloat(due_amount) - parseFloat(deduct);
            $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
          }else{
            var remaining = parseFloat(due_amount) - parseFloat(total_entry_amount);
            $('.remaining'+lot_no).val(formatToCurrencyInteger(remaining));
          }
        }   
      }

      total_amountf();
      var entry_amountc = $('.remark'+lot_no).val().replace(/,/g , '');
      if (entry_amountc != '') {
        $('.remark'+lot_no).val(formatToCurrencyInteger(parseFloat(entry_amountc)));
      }
    }

    //total vat deduct function
    function total_deductf() {
      var dedcut = 0;
      $("input[name='deduct[]']").each(function(){
        var entrydedcut = $(this).val().replace(/,/g , '');
        if (entrydedcut == '') {
          entrydedcut = 0;
        }
        dedcut = parseFloat(dedcut) + parseFloat(entrydedcut);
      }); 
      $('.total_deduct').val(formatToCurrencyInteger(parseFloat(dedcut)));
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
      $('.total_payment').val(formatToCurrencyInteger(parseFloat(received)));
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

    // fu
    function mydeletef() {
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/supplier/supplier_payment.blade.php ENDPATH**/ ?>