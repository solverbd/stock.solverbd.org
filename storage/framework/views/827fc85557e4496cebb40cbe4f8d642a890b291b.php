

<?php $__env->startSection('title','Money Receipt'); ?>

<?php $__env->startSection('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">
  <style type="text/css">
    .form-option{
      display: flex;
      background: #00968829;
      color: white;
      margin: 0px 5px 10px 5px;
      width: auto;
      padding: 8px;
      border-radius: 5px;
      border: 1px solid white;
    }
    .form-option-active{
      background: #1f325e;
      border: 1px solid #5fdd00;
      box-shadow: 0px 0px 6px 3px #08c127;
      display: flex;
      color: white;
      margin: 0px 5px 10px 5px;
      width: auto;
      padding: 8px;
      border-radius: 5px;
    }
    .form-type{
      width: 20px;
      height: 20px;
    }
  
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-money"></i> Money Receipt </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Money Receipt</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
  <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">    
    
  <div class="row content-background pt-2 px-2 d-flex" >
    <div class="form_type_new form-option-active" onclick="newf()">
      <input class="form-type" name="receipt_ccc" type="radio" value="new" id="new" checked="checked" >
      <label class="form-check-label font-weight-bold pl-1" for="new">New Money Receipt </label>
    </div> 
    <div class="form_type_edit form-option" onclick="editf()">
        <input class="form-type" name="receipt_ccc" type="radio" value="edit" id="edit" >
        <label class="form-check-label font-weight-bold pl-1" for="edit">Money Receipt Edit/Collect </label>
    </div>   
    <div class="form_type_delete form-option" onclick="deletef()">
      <input class="form-type" name="receipt_ccc" type="radio" value="delete" id="delete" >
      <label class="form-check-label font-weight-bold pl-1" for="delete">Delete Money Receipt</label>
    </div>
    <div class="form_type_clear form-option" onclick="clearf()">
      <input class="form-type" name="receipt_ccc" type="radio" value="clear" id="clear" >
      <label class="form-check-label font-weight-bold pl-1" for="clear">Clear All</label>
    </div>
  </div>

      
  <div class="row  content-background mt-2 p-2  d-none edit_section"  >
    <div class="col-md-6">
      <div class="form-group">
        <label for="ecustomer_id" class="font-weight-bold mb-0">Factory: </label>
        <select name="" id="ecustomer_id" class="form-control" required="true" >
          <option value="">Select Factory</option>                    
            <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?> &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>                            
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
        </select>
        </div>
    </div>
    
    <div class="col-md-6">
       <div class="form-group d-none " id="edit_receipt">
          <label for="edit_receipt_result" class="font-weight-bold mb-0">Money Receipt : </label>
            <select name="" id="edit_receipt_result" class="form-control"  >
            </select>
        </div>
            
        <div class="form-group d-none" id="edit_receipt_empty">
          <label for="" class="font-weight-bold ">Opps!!! Mone Receipt not found. </label>                
        </div>  
    </div>
  </div>

  
  <div class="content-background mt-2 p-2 d-none row delete_section">
      <div class="col-md-6">
        <div class="form-group">
          <label for="dcustomer_id" class="font-weight-bold mb-0">Factory: </label>
          <select name="" id="dcustomer_id" class="form-control" required="true" >
            <option value="" >Select Factory  </option>                    
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?> &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>                            
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
          </select>
        </div>
      </div>
      
      <div class="col-md-6">
         <div class="form-group d-none " id="delete_receipt">
            <label for="exampleInputEmail1" class="font-weight-bold mb-0">Money receipt : </label>
              <select name="" id="delete_receipt_result" class="form-control" required="true" >
              </select>
          </div>
              
          <div class="form-group d-none" id="delete_receipt_empty">
            <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Money receipt not found. </label>            
          </div>  
      </div>
  </div>
     
  
          
            
  <div class="row  content-background mt-2 new_money_receipt" >
    <form  action="<?php echo e(route('money_receipt.receipt_submit')); ?>" method="post" id="receipt_submit" class=" p-2 px-0 pb-0  mb-0 col-md-12" enctype="multipart/form-data" autocomplete="off" >
      <?php echo csrf_field(); ?> 
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="customer_id" class="font-weight-bold mb-0">Factory : </label>
            <select name="customer_id" id="customer_id" class="form-control" required="true" >
              <option value="">Select Factory  </option>                  
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?> &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>                          
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
            </select>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group d-none " id="receipt">
            <label for="receipt_no" class="font-weight-bold mb-0">Money Receipt No : </label>
            <input type="text" name="receipt_no" id="receipt_no" value="<?php echo e($receipt_no); ?>" class="form-control" readonly="true">
          </div> 
        </div>

        <div class="col-md-2">
          <div class="form-group d-none " id="date_show">
            <label for="receipt_date" class="font-weight-bold mb-0">Money Receipt Date : </label>
            <input type="text" name="receipt_date" id="receipt_date" class="date receipt_date form-control" value="<?php echo e(date('d-m-Y')); ?>">
          </div> 
        </div>
      </div>

      <div class="row d-none due_table_section">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-5">
              <div class="form-group">
                <label for="purpose" class="font-weight-bold mb-0 pb-0">Purpose:</label>
                <input type="text" name="purpose" id="purpose" class="form-control" placeholder="Enter money receipt purpose"  autocomplete="off">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label for="paid_amount" class="font-weight-bold mb-0 pb-0">Total Received Amount:</label>
                <input type="text" name="paid_amount" id="paid_amount" onkeyup="paid_amountf(value)"  class="form-control text-right" placeholder="Enter total received amount" autocomplete="off"  onclick="this.select()" >
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="total_remaining" class="font-weight-bold mb-0 pb-0">Remaing Amount:</label>
                <input type="text" name="total_remaining" id="total_remaining" class="form-control text-right" autocomplete="off" value="0" onclick="this.select()" readonly="true" >
              </div>
            </div>

            <div class="col-md-2 font-weight-bold">
              Distribution <span class="disSwitch" >On</span> &nbsp;&nbsp;<input type="checkbox" name="auto_check" value="auto_check" class="auto_distribution" checked="true" onclick="auto_distributionf()" >
            </div>
          </div>
        </div>

        <div class="col-md-12">
         <table class="table table-hover table-striped table-bordered table-responsive-sm table-responsive-md">
           <thead class="bg-primary text-center">
             <th class="align-middle" style="width: 130px;" >Bill No</th>
             <th class="align-middle" >Bill Amount</th>
             <th class="align-middle" >Vat</th>
             <th class="align-middle" >Paid</th>
             <th class="align-middle" >Auth.Pending</th>
             <th class="align-middle" >Due Amount</th>                 
             <th class="align-middle"  style="width: 130px;" >Received</th>
             <th class="align-middle"  style="width: 130px;" >Vat Deduct</th>
             <th class="align-middle"  style="width: 130px;" >Ait Deduct</th>
             <th class="align-middle"  style="width: 130px;" >Bad Debt</th>
             <th class="align-middle"  style="width: 130px;" >Undertable</th>
             <th class="align-middle " >Remaining</th>
             <th class="align-middle p-0" >Action</th>
           </thead>
           <tbody id="bill_result_show"></tbody>
         </table>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label for="receipt_type" class="font-weight-bold mb-0 pb-0">Money Receipt Create Type:</label>
                <select name="receipt_type" id="receipt_type" class="form-control ">
                  <option value="pending">Receipt Generate</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label for="money_receipt_type" class="font-weight-bold mb-0 pb-0">Money Receipt Type:</label>
                <select name="money_receipt_type"  id="money_receipt_type" class="form-control " >
                  <option value="">Select Money Receipt Type</option>
                  <option value="regular">Regular</option>
                  <option value="advanced">Advanced</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label for="payment_type" class="font-weight-bold mb-0 pb-0">Payment Type:</label>
                <select name="payment_type" onchange="paymentf(value)" id="payment_type" class="form-control ">
                  <option value="">Select Payment Type</option>                      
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
                <label for="bank" class="font-weight-bold mb-0 pb-0">Bank Name:</label>
                 <select name="bank" class="form-control text-capitalize" id="bank">
                  <option value="">Select Bank</option>  
                  <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>                    
                    <option value="<?php echo e($bank->bank_id); ?>" class="text-capitalize"><?php echo e(strtolower($bank->bank_name)); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
                </select>
              </div>
            </div>

            <div class="col-md-3 d-none bank_sec">
              <div class="form-gorup">
                <label for="cheque_no" class="font-weight-bold mb-0 pb-0">Cheque/deposite slip/transerfer no:</label>
                <input type="text" name="cheque_no" class="form-control" id="cheque_no" placeholder="Enter cheque/deposite slip no" autocomplete="off">
              </div>
            </div>

            <div class="col-md-3 d-none bank_sec">
              <div class="form-gorup">
                <label for="cheque_date" class="font-weight-bold mb-0 pb-0">Cheque/deposite slip/transerfer date:</label>
                <input type="text" name="cheque_date" class="date form-control" id="cheque_date" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off">
              </div>
            </div>

            <div class="col-md-3 d-none bank_sec">
              <div class="form-gorup">
                <label for="document" class="font-weight-bold mb-0 pb-0">Cheque/deposite slip/transerfer:</label>
                <input type="file" name="document" class="form-control" id="document" placeholder="Enter cheque/deposite slip no">
              </div>
            </div>
                


                
            <div class="col-md-3 d-none mobile_section">
              <div class="form-gorup">
                <label for="sender_mobile" class="font-weight-bold mb-0 pb-0">Sender Mobile No:</label>
                <input type="text" name="sender_mobile" class="form-control" id="sender_mobile" placeholder="Enter sender mobile no" autocomplete="off" >
              </div>
            </div>

            <div class="col-md-3 d-none mobile_section">
              <div class="form-gorup">
                <label for="receiver_mobile" class="font-weight-bold mb-0 pb-0">Receiver Mobile No:</label>
                <input type="text" name="receiver_mobile" class="form-control" id="receiver_mobile" placeholder="Enter receiver mobile no" autocomplete="off">
              </div>
            </div>

            <div class="col-md-3 d-none mobile_section">
              <div class="form-gorup">
                <label for="transection_id" class="font-weight-bold mb-0 pb-0">Transection ID:</label>
                <input type="text" name="transection_id" class="form-control" id="transection_id" placeholder="Enter transection id" autocomplete="off">
              </div>
            </div>

            <div class="col-md-3 d-none mobile_section">
              <div class="form-gorup">
                <label for="mobile_document" class="font-weight-bold mb-0 pb-0">Transection document:</label>
                <input type="file" name="mobile_document" class="form-control" id="mobile_document" placeholder="Enter transection document">
              </div>
            </div>
                
          </div>
          <div class="col-md-12 text-right bg-secondary mt-2 ">
            <button type="button" onclick="submitf()" class="btn submit_btn my-2 btn-primary">Submit Money Receipt</button>
          </div>
        </div> 
      </div>      
    </form>
  </div>
      


      
  <div class="row content-background mt-2 p-2 d-none edit_form_section" >
    <form class="col-md-12 p-1" action="<?php echo e(route('money_receipt.receipt_update')); ?>" method="post" id="receipt_update" enctype="multipart/form-data" autocomplete="off" >
       <?php echo csrf_field(); ?>
      <div class="row edit_receipt_result_show "></div>
    </form> 
  </div>


       
  <div class="row content-background mt-2 p-2 d-none delete_form_section" >
    <form class="col-md-12" action="<?php echo e(route('money_receipt.receipt_delete')); ?>" method="post" id="receipt_delete" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row delete_receipt_result_show"></div>
    </form>         
  </div>

    
    
  <div class="modal fade" id="bill_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Bill Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row p-5" id="details_result">
            
          </div>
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

      // number format
    const formatToCurrencyInteger = amount => {
      // console.log(amount.match(/[.]/));
      if(amount.match(/[.]/)){ 
        if(amount.slice(-1) != '.'){               
          let pointIndex = amount.indexOf('.'); 
          let numericAmount = parseInt(amount.slice(0,pointIndex)).toLocaleString();
          let pointAmount = amount.slice(pointIndex).replace(/[.]/g, '');
          return numericAmount+"."+pointAmount;
        }
      }else{
        return parseInt(amount).toLocaleString();
      }      
      // return amount.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
    }; 

    var token = $('#token').val();

    /// product type on change fucntion
    $('#customer_id').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();
      $('#paid_amount').val(0);
      $('#receipt').addClass('d-none');      
      if (id != '') {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('money_receipt.bill_select')); ?>",
          data:{
            'customer_id':id, '_token':token,
          },
          success:function(result){                
            if (result == 0) {
              $('#receipt').addClass('d-none');
              $('#date_show').addClass('d-none');
              $('#bill_result_show').html('');
              $('.due_table_section').addClass('d-none')
              $('#bill_empty').removeClass('d-none');
              $('#show_customer_id').val('');
            }else{
              $('#receipt').removeClass('d-none');
              $('#date_show').removeClass('d-none');
              $('#bill_result_show').html(result);
              $('.due_table_section').removeClass('d-none')
              $('#bill_empty').addClass('d-none');
              $('#show_customer_id').val(id);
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
    $('#ecustomer_id').change(function(){
      $('.result_show').addClass('d-none');      
      var id = $(this).val();
      $('#bill').addClass('d-none');
      $('#bill_empty').addClass('d-none'); 
      $('.edit_form_section').addClass('d-none');  
      $('.edit_receipt_result_show').html('');  
      if (id != '') {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('money_receipt.receipt_select')); ?>",
          data:{
            'customer_id':id, '_token':token,
          },
          success:function(result){
            if (result == 0) {
              $('#edit_receipt').addClass('d-none');
              $('#edit_receipt_empty').removeClass('d-none');
              $('.edit_form_section').addClass('d-none');
              $('.edit_receipt_result_show').html('');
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
    $('#dcustomer_id').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();
      $('#dbill').addClass('d-none');
      $('#dbill_empty').addClass('d-none');  
      if (id != '') {            
        $.ajax({
            type:'post',
            url:"<?php echo e(route('money_receipt.receipt_select')); ?>",
            data:{
              'customer_id':id, '_token':token,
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
      var customer_id = $('#ecustomer_id').val();        
      if (receipt_no.length) {
        $.ajax({
            type:'post',
            url:"<?php echo e(route('money_receipt.receipt_detail')); ?>",
            data:{
              'receipt_no':receipt_no, 'type': 'edit', 'customer_id':customer_id, '_token':token,
            },
            success:function(result){
              if (result == 0) {
                $('.edit_form_section').addClass('d-none');
                $('.edit_receipt_result_show').html('');
              }else{
                $('.edit_form_section').removeClass('d-none');
                $('.edit_receipt_result_show').html(result);
                $('.date').datepicker({  
                  format: 'dd-mm-yyyy'
                });
              }                              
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
      var customer_id = $('#dcustomer_id').val();
      $('.requisition_sec').addClass('d-none');        
      if (receipt_no.length) {
          $.ajax({
              type:'post',
              url:"<?php echo e(route('money_receipt.receipt_detail')); ?>",
              data:{
                'receipt_no':receipt_no, 'type': 'delete', 'customer_id':customer_id, '_token':token,
              },
              success:function(result){
                $('.delete_form_section').removeClass('d-none');
                $('.delete_receipt_result_show').html(result);
              }
            });
      }else{
        $('.delete_form_section').addClass('d-none');
        $('.delete_receipt_result_show').html('');
      }
    });


    /// add cart function
    function submitf() {
      var error = '';      
      var result = '';
      var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      var receipt_date = $('.receipt_date').val();
      var purpose = $('#purpose').val();
      var receipt_type = $('#receipt_type').val();
      var money_receipt_type = $('#money_receipt_type').val();
      $('#receipt_date_show').val(receipt_date);
      if (receipt_type == '') {
        error = 'error';
        var txt = 'Money receipt create type is required!'; 
        result +='\n'+txt;  
      }            
      if (purpose == '') {
        error = 'error';
        var txt = 'Purpose is required!'; 
        result +='\n'+txt;
      }

      if (money_receipt_type == '') {
        error = 'error';
        var txt = 'Money receipt type is required!'; 
        result +='\n'+txt;
      }

      if (error == 'error') {
        swal(result);
      }else{
        if ( money_receipt_type == 'regular' || $('.auto_distribution').is(':checked')) {
          var total = 0;
          var count = $("input[name='check[]']:checked").length;        
          if (count>0) {
            $("input[name='check[]']:checked").each(function(){
              var id = $(this).val();                            
              var amount = $('.remark'+id).val().replace(/,/g , '');
              total = parseFloat(amount)+parseFloat(total);
            });
          }else{           
            $("input[name='check[]']").each(function(){
              var id = $(this).val();                            
              var amount = $('.remark'+id).val().replace(/,/g , '');
              total = parseFloat(amount)+parseFloat(total);
            });                            
          }
          if (paid_amount == total) {
            $('.submit_btn').attr('readonly','true');
            $('#loader').removeClass('d-none');
            $('#receipt_submit').submit();
          }else{
            swal("Total received amount and distribution dosen't match.");
          }
        }else if (money_receipt_type == 'advanced' && $('.auto_distribution').is(':checked')) {
          var total = 0;
          var count = $("input[name='check[]']:checked").length;        
            if (count>0) {
              $("input[name='check[]']:checked").each(function(){
                var id = $(this).val();                            
                var amount = $('.remark'+id).val().replace(/,/g , '');
                total = parseFloat(amount)+parseFloat(total);
              });
            }else{
                $("input[name='check[]']").each(function(){
                  var id = $(this).val();                            
                  var amount = $('.remark'+id).val().replace(/,/g , '');
                  total = parseFloat(amount)+parseFloat(total);
                });                             
            }
            if (paid_amount == total) {
              $('.submit_btn').attr('readonly','true');
              $('#loader').removeClass('d-none');
              $('#receipt_submit').submit();
            }else{
              swal("Total received amount and distribution dosen't match.");
            }
        }else{
          $('.submit_btn').attr('readonly','true');
          $('#loader').removeClass('d-none');
          $('#receipt_submit').submit();
        }               
      }        
    }


        /// add cart function
    function updatef() {      
      var error = '';      
      var result = '';
      var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
      var purpose = $('#epurpose').val();
      var payment_type = $('#epayment_type').val();
      var receipt_type = $('#ereceipt_type').val();
      var money_receipt_type = $('#emoney_receipt_type').val();
      if (receipt_type == 'received') {
        if (payment_type == '') {
          error = 'error';
          var txt = 'Payment type is required!'; 
          result +='\n'+txt;  
        }else if(payment_type == 'bank'){
          var bank_name = $('#ebank').val();
          var cheque_no = $('#echeque_no').val();
          if (bank_name == '') {
            error = 'error';
            result += '\n Bank name is required!';
          }

          if (cheque_no == '') {
            error = 'error';
            result += '\n Cheque no or deposite slip no is required!';
          }
        }

        if(payment_type == 'rocket' || payment_type == 'bkash' || payment_type == 'nagad'){
          var sender_mobile = $('#esender_mobile').val();
          var receiver_mobile = $('#ereceiver_mobile').val();
          var transection_id = $('#etransection_id').val();
          if (sender_mobile == '') {
            error = 'error';
            result += '\n Sender mobile is required!';
          }

          if (receiver_mobile == '') {
            error = 'error';
            result += '\n Receiver mobile is required!';
          }

          if (transection_id == '') {
            error = 'error';
            result += '\n Transection id is required!';
          }
        }

        if (paid_amount == '' || paid_amount<1) {
          error = 'error';
          var txt = 'Paid amount is required!'; 
          result +='\n'+txt;  
        }
      }      

      if (purpose == '') {
        error = 'error';
        var txt = 'Purpose is required!'; 
        result +='\n'+txt;
      }

      if (money_receipt_type == '') {
        error = 'error';
        var txt = 'Money receipt type is required!'; 
        result +='\n'+txt;
      }

      if (error == 'error') {
        swal(result);
      }else{
        if ( money_receipt_type == 'regular' || $('.eauto_distribution').is(':checked')) {
          var total = 0;
          var count = $("input[name='check[]']:checked").length;        
            if (count>0) {
              $("input[name='check[]']:checked").each(function(){
                var id = $(this).val();                            
                var amount = $('.remark'+id).val().replace(/,/g , '');
                total = parseFloat(amount)+parseFloat(total);
              });
            }else{
              $("input[name='check[]']").each(function(){
                var id = $(this).val();                            
                var amount = $('.remark'+id).val().replace(/,/g , '');
                total = parseFloat(amount)+parseFloat(total);
              });                               
            }
            if (paid_amount == total) {
              if (receipt_type == 'pending') {
                swal({
                  title: "Are you sure?",
                  text: "You want to update this money receipt as 'Money Receipt Generate'!",
                  icon: "warning",
                  buttons: true,
                  buttons: ["No!", "Yes, Generate Update!"],
                })
                .then((generate) => {
                  if (generate) {
                    $('.update_btn').attr('readonly','true');
                    $('#loader').removeClass('d-none');
                    $('#receipt_update').submit();
                  }else{
                    swal('Please change money receipt create type!!');
                  }
                });
              }else{
                $('.update_btn').attr('readonly','true');
                $('#loader').removeClass('d-none');
                $('#receipt_update').submit();
              }
            }else{
              swal("Total received amount and distribution dosen't match.");
            }
        }else if ( money_receipt_type == 'advanced' && $('.eauto_distribution').is(':checked')) {
          var total = 0;
          var count = $("input[name='check[]']:checked").length;        
            if (count>0) {
              $("input[name='check[]']:checked").each(function(){
                var id = $(this).val();                            
                var amount = $('.remark'+id).val().replace(/,/g , '');
                total = parseFloat(amount)+parseFloat(total);
              });
            }else{
                $("input[name='check[]']").each(function(){
                  var id = $(this).val();                            
                  var amount = $('.remark'+id).val().replace(/,/g , '');
                  total = parseFloat(amount)+parseFloat(total);
                });                         
            }
            if (paid_amount == total) {
              if (receipt_type == 'pending') {
                swal({
                  title: "Are you sure?",
                  text: "You want to update this money receipt as 'Money Receipt Generate'!",
                  icon: "warning",
                  buttons: true,
                  buttons: ["No!", "Yes, Generate Update!"],
                })
                .then((generate) => {
                  if (generate) {
                    $('.update_btn').attr('readonly','true');
                    $('#loader').removeClass('d-none');
                    $('#receipt_update').submit();
                  }else{
                    swal('Please change money receipt create type!!');
                  }
                });
              }else{
                $('.update_btn').attr('readonly','true');
                $('#loader').removeClass('d-none');
                $('#receipt_update').submit();
              }
            }else{
              swal("Total received amount and distribution dosen't match.");
            }
        }else{
          if(money_receipt_type == 'regular' && (paid_amount == '' || paid_amount == 0)){
            swal('Total received amount is required.');
          }else{
            if (receipt_type == 'pending') {
              swal({
                title: "Are you sure?",
                text: "You want to update this money receipt as 'Money Receipt Generate'!",
                icon: "warning",
                buttons: true,
                buttons: ["No!", "Yes, Generate Update!"],
              })
              .then((generate) => {
                if (generate) {
                  $('.update_btn').attr('readonly','true');
                  $('#loader').removeClass('d-none');
                  $('#receipt_update').submit();
                }else{
                  swal('Please change money receipt create type!!');
                }
              });
            }else{
                $('.update_btn').attr('readonly','true');
                $('#loader').removeClass('d-none');
                $('#receipt_update').submit();
              }
          }
          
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
          $('#loader').removeClass('d-none');
          $('#receipt_delete').submit();
        }
      });
    }




    /// edit stock function
    function editf() {
      $('.new_money_receipt').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#customer_id').val('');
      $('.edit_section').removeClass('d-none');
      $('#ecustomer_id').val('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dcustomer_id').val('');
      $('#date_show').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('#show_customer_id').val('');
      $('.form-type').prop('checked', false);
      $('#edit').prop('checked', true);

      $('.form_type_edit').addClass('form-option-active').removeClass('form-option');
      $('.form_type_new, .form_type_clear, .form_type_delete').removeClass('form-option-active').addClass('form-option');
    }

        /// edit stock function
    function deletef() {
      $('.edit_section').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.new_money_receipt').addClass('d-none');    
      $('.delete_section').removeClass('d-none');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('#date_show').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('.form-type').prop('checked', false);
      $('#delete').prop('checked', true);

      $('.form_type_delete').addClass('form-option-active').removeClass('form-option');
      $('.form_type_new, .form_type_clear, .form_type_edit').removeClass('form-option-active').addClass('form-option');
    }


    /// edit stock function
    function newf() { 
      $('.new_money_receipt').removeClass('d-none');
      $('.edit_section').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dcustomer_id').val('');
      $('#purpose').val('');
      $('.auto_distribution').attr("checked","checked");
      $('.disSwitch').text("On");
      $('#money_receipt_type').val('');
      $('#payment_type').val('');
      $('.mobile_section').addClass('d-none');
      $('.bank_sec').addClass('d-none');
      $('.form-type').prop('checked', false);
      $('#new').prop('checked', true);

      $('.form_type_new').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_edit, .form_type_delete').removeClass('form-option-active').addClass('form-option');
    }

    //// clear function
    function clearf() {      
      $('.new_money_receipt').addClass('d-none');
      $('.result_show').addClass('d-none');
      $('#receipt').addClass('d-none');
      $('#customer_id').val('');
      $('.edit_section').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_receipt_result_show').html('');
      $('#dcustomer_id').val('');
      $('#date_show').addClass('d-none');
      $('#bill_result_show').html('');
      $('.due_table_section').addClass('d-none')
      $('#show_customer_id').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_receipt_result_show').html('');
      $('#edit_receipt').addClass('d-none');
      $('#edit_receipt_empty').addClass('d-none');
      $('.form-type').prop('checked', false);
      $('#clear').prop('checked', true);

      $('.form_type_clear').addClass('form-option-active').removeClass('form-option');
      $('.form_type_new, .form_type_edit, .form_type_delete').removeClass('form-option-active').addClass('form-option');  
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


      /// bill details
    function bill_detailsf(id) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.bill_show')); ?>",
        data:{
          'bill_no':id, '_token':token,
        },
        success:function(result){
          $('#details_result').html(result);
        }
      });
      $('#bill_modal').modal('show');
      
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
          $('.remark').val(0);
          $('.bad_debt').val(0);
          $('.undertable').val(0);
          $('.vat_deduct').val(0);
          $('.ait_deduct').val(0);
          $("input[class *='bill_no']").each(function(){
            var bill_no = $(this).val();
            var due_amountc = $('.due_amount'+bill_no).val().replace(/,/g , '');
            $('.remaining'+bill_no).val(formatToCurrencyInteger(due_amountc.toString()));
          });
          if (type == 'new') {
            var paid_amountc = $('#paid_amount').val().replace(/,/g , '');
            if(paid_amountc == ''){
              paid_amountc = 0;
            }
            $('#total_remaining').val(formatToCurrencyInteger(paid_amountc.toString()));
          }else{
            if(paid_amountc == ''){
              paid_amountc = 0;
            }
            var paid_amountc = $('#epaid_amount').val().replace(/,/g , '');
            $('#etotal_remaining').val(formatToCurrencyInteger(paid_amountc.toString()));  
          }
        }

        $('.remark'+bill_no).removeAttr("readonly");
        $('.vat_deduct'+bill_no).removeAttr("readonly");
        $('.ait_deduct'+bill_no).removeAttr("readonly");
        $('.bad_debt'+bill_no).removeAttr("readonly");
        $('.undertable'+bill_no).removeAttr("readonly");
        if (type == 'new') {
          var paid_amount = $('#paid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
          var total_remaining = $('#total_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = ((parseFloat(total_remaining) * 10) - (parseFloat(due_amount) * 10))/10;
            $('.remark'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
            $('.remaining'+bill_no).val(0);
            $('#total_remaining').val(formatToCurrencyInteger(rest_amount.toString()));
          }else{                             
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_remaining) * 10))/10;
            $('.remark'+bill_no).val(formatToCurrencyInteger(total_remaining.toString()));
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
            $('#total_remaining').val(0);
          } 
        }else{
          var paid_amount = $('#epaid_amount').val().replace(/,/g , '');
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
          var total_remaining = $('#etotal_remaining').val().replace(/,/g , '');
          if (total_remaining == '') {
            total_remaining = 0;
          }
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (parseFloat(total_remaining) > parseFloat(due_amount)) {
            var rest_amount = ((parseFloat(total_remaining) * 10) - (parseFloat(due_amount) * 10))/10;
            $('.remark'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
            $('.remaining'+bill_no).val(0);
            $('#etotal_remaining').val(formatToCurrencyInteger(rest_amount.toString()));
          }else{                             
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_remaining) * 10))/10;
            $('.remark'+bill_no).val(formatToCurrencyInteger(total_remaining.toString()));
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
            $('#etotal_remaining').val(0);
          } 
        }
      }else{
        $('.remark'+bill_no).attr("readonly","true").val(0);
        $('.vat_deduct'+bill_no).attr("readonly","true").val(0);
        $('.ait_deduct'+bill_no).attr("readonly","true").val(0);
        $('.bad_debt'+bill_no).attr("readonly","true").val(0);
        $('.undertable'+bill_no).attr("readonly","true").val(0);
        $('.remaining'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
        
        var type = $("input[name='receipt_ccc']:checked").val(); 
        if (type == 'new') {
          var paid_amountcal = $('#paid_amount').val().replace(/,/g , '');
        }else{
          var paid_amountcal = $('#epaid_amount').val().replace(/,/g , '');
        } 
        if(paid_amountcal == ''){
          paid_amountcal = 0;
        }
        var count = $("input[name='check[]']:checked").length;
        if (count == 0) {
          $("input[class *= 'bill_no']").each(function(){
            var id = $(this).val();
            var due_amount = $('.due_amount'+id).val();
            var vat_deduct = $('.vat_deduct'+id).val().replace(/,/g , '');
            var ait_deduct = $('.ait_deduct'+id).val().replace(/,/g , '');
            var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
            var undertable = $('.undertable'+id).val().replace(/,/g , '');
            if (vat_deduct == '') {
              vat_deduct = 0;
            }
            if (ait_deduct == '') {
              ait_deduct = 0;
            }
            if (bad_debt == '') {
              bad_debt = 0;
            }
            if (undertable == '') {
              undertable = 0;
            }
            var net_amount = ((parseFloat(due_amount) * 10) - ((parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt) + parseFloat(undertable)) * 10))/10;
            if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
              var rest_amount = ((parseFloat(paid_amountcal) * 10) - (parseFloat(net_amount) * 10))/10;
              $('.remark'+id).val(formatToCurrencyInteger(net_amount.toString()));
              $('.remaining'+id).val(0);
              paid_amountcal = rest_amount;
            }else{       
              var remaining = ((parseFloat(net_amount) * 10) - (parseFloat(paid_amountcal) * 10))/10;
              $('.remark'+id).val(formatToCurrencyInteger(paid_amountcal.toString()));
              $('.remaining'+id).val(formatToCurrencyInteger(remaining.toString()));
              paid_amountcal = 0;
              return false;
            }          
          });
        }
      }   

      total_amountf();
      total_vat_deductf();
      total_ait_deductf();
      total_bad_debtf();  
      total_undertablef();  
    }



        // payment type function
    function paymentf(payment_type) {
      var type = $("input[name='receipt_ccc']:checked").val();
      if (type == 'new') {
        if(payment_type == 'bank'){
          $('.bank_sec').removeClass('d-none');
          $('.mobile_section').addClass('d-none');
          $('#sender_mobile').val('');
          $('#receiver_mobile').val('');
          $('#transection_id').val('');
          $('#mobile_document').val('');
        }else if(payment_type == 'bkash' || payment_type == 'nagad' || payment_type == 'rocket'){
          $('.mobile_section').removeClass('d-none');
          $('.bank_sec').addClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#document').val('');
        }else{
          $('.bank_sec').addClass('d-none');
          $('#bank').val('');
          $('#cheque_no').val('');
          $('#document').val('');
        }
      }else{
        if(payment_type == 'bank'){
          $('.ebank_sec').removeClass('d-none');
          $('.emobile_section').addClass('d-none');
          $('#esender_mobile').val('');
          $('#ereceiver_mobile').val('');
          $('#etransection_id').val('');
          $('#emobile_document').val('');
        }else if(payment_type == 'bkash' || payment_type == 'nagad' || payment_type == 'rocket'){
          $('.emobile_section').removeClass('d-none');
          $('.ebank_sec').addClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#edocument').val('');
        }else{
          $('.ebank_sec').addClass('d-none');
          $('#ebank').val('');
          $('#echeque_no').val('');
          $('#edocument').val('');
        }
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
      if (paid_amountcal == '') {
        paid_amountcal = 0;
      }


      if (aut_check == 1) {  
        $('.check').removeAttr("disabled");
        $('.disSwitch').text('On')
        $('.remark').val(0);
        $("input[class *= 'bill_no']").each(function(){
          var id = $(this).val();
          var due_amount = $('.due_amount'+id).val();
          var vat_deduct = $('.vat_deduct'+id).val().replace(/,/g , '');
          var ait_deduct = $('.ait_deduct'+id).val().replace(/,/g , '');
          var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
          var undertable = $('.undertable'+id).val().replace(/,/g , '');
          if (vat_deduct == '') {
            vat_deduct = 0;
          }
          if (ait_deduct == '') {
            ait_deduct = 0;
          }
          if (bad_debt == '') {
            bad_debt = 0;
          }
          if (undertable == '') {
            undertable = 0;
          }
          var net_amount = ((parseFloat(due_amount) * 10) - (parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt) + parseFloat(undertable)) * 10)/10;
          if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
            var rest_amount = ((parseFloat(paid_amountcal) * 10) - (parseFloat(net_amount) * 10))/10;
            $('.remark'+id).val(formatToCurrencyInteger(net_amount.toString()));
            $('.remaining'+id).val(0);
            paid_amountcal = rest_amount;
          }else{       
            var remaining = ((parseFloat(net_amount) * 10) - (parseFloat(paid_amountcal) * 10))/10;
            $('.remark'+id).val(formatToCurrencyInteger(paid_amountcal.toString()));
            $('.remaining'+id).val(formatToCurrencyInteger(remaining.toString()));
            paid_amountcal = 0;
            return false;
          }          
        });
      }else{        
        $('.disSwitch').text('Off')
        $('.check').prop( "checked", false ).attr("disabled",'true');
        $('.remark').val(0).attr("readonly","true");
        $('.vat_deduct').val(0).attr("readonly","true");
        $('.ait_deduct').val(0).attr("readonly","true");
        $('.bad_debt').val(0).attr("readonly","true");
        $('.undertable').val(0).attr("readonly","true");
        $('.total_received').val(0);
        $('.total_vat_deduct').val(0);
        $('.total_ait_deduct').val(0);
        $('.total_bad_debt').val(0);
        $('.total_undertable').val(0);
        $("input[class *='bill_no']").each(function(){
          var bill_no = $(this).val();
          var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
        }); 
      }
      total_amountf();
    }


      // received amount function
    function amountf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var vat_deduct = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
      var ait_deduct = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/; 
      var total_amount = 0;
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      if(entry_amount.slice(-1) != '.'){
        if (entry_amount.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.remark'+bill_no).val(0);        
          var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
          var remaining = ((parseFloat(due_amount) *10) - (parseFloat(total_deduct)*10))/10;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
        }else{
          $("input[name='check[]']:checked").each(function(){
            var id = $(this).val();
            if (id != bill_no) {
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
          if (vat_deduct == '') {
            vat_deduct = 0;
          }
          if (ait_deduct == '') {
            ait_deduct = 0;
          }
          if (bad_debt == '') {
            bad_debt = 0;
          }
          if (undertable == '') {
            undertable = 0;
          }
          
          var rest_amount = ((parseFloat(paid_amount) * 10) - (parseFloat(total_amount) * 10))/10;
          var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
          var total_entry_amount = parseFloat(total_deduct) + parseFloat(entry_amount);
          if (parseFloat(entry_amount)>parseFloat(rest_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total received amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.remark'+bill_no).val(0);        
            var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_deduct) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else if(parseFloat(total_entry_amount)>parseFloat(rest_amount)){
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total received amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.remark'+bill_no).val(0);        
            var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_deduct) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else{
            if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
              swal({
                title: "Invalid!",
                text: "Your enter amount is greater than total due amount!",
                icon: "warning",
                button: "Okay, I will check!",
              });
              $('.remark'+bill_no).val(0);        
              var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
              var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_deduct) * 10)/10);
              $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
            }else{
              var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_entry_amount) * 10))/10;
              $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
            }
          }   
        }

        total_amountf();
        var entry_amountc = $('.remark'+bill_no).val().replace(/,/g , '');
        if (entry_amountc != '') {
          $('.remark'+bill_no).val(formatToCurrencyInteger(entry_amountc.toString()));
        }
      }
    }  



        // vat deduct function
    function vat_deductf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var vat_deduct = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
      var ait_deduct = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/; 
      var total_amount = 0; 
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      if (ait_deduct == '') {
        ait_deduct = 0;
      }
      if (bad_debt == '') {
        bad_debt = 0;
      }           
      if (undertable == '') {
        undertable = 0;
      }           
      if(vat_deduct.slice(-1) != '.'){
        if (vat_deduct.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.vat_deduct'+bill_no).val(0);        
          var total_payment = parseFloat(entry_amount) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
          var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
        }else{
          if (vat_deduct == '') {
            vat_deduct = 0;
          }        
          var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
          var total_entry_amount = parseFloat(total_deduct) + parseFloat(entry_amount); 
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.vat_deduct'+bill_no).val(0);        
            var total_payment = parseFloat(entry_amount) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(ait_deduct);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else{
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_entry_amount) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }          
        } 
        total_vat_deductf();
        var vat_deductc = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
        if(vat_deductc != ''){
          $('.vat_deduct'+bill_no).val(formatToCurrencyInteger(vat_deductc.toString()));
        }
      }
    }


        // ait deduct function
    function ait_deductf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var vat_deduct = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
      var ait_deduct = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/; 
      var total_amount = 0;
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      if (vat_deduct == '') {
        vat_deduct = 0;
      }
      if (bad_debt == '') {
        bad_debt = 0;
      }            
      if (undertable == '') {
        undertable = 0;
      }            
      if(ait_deduct.slice(-1) != '.'){
        if (ait_deduct.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.ait_deduct'+bill_no).val(0);        
          var total_payment = parseFloat(entry_amount) + parseFloat(bad_debt) + parseFloat(undertable) + parseFloat(vat_deduct);
          var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
        }else{
          if (ait_deduct == '') {
            ait_deduct = 0;
          }
          var total_deduct = parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt) + parseFloat(undertable);
          var total_entry_amount = parseFloat(total_deduct)+parseFloat(entry_amount); 
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.ait_deduct'+bill_no).val(0);        
            var total_payment = parseFloat(entry_amount) + parseFloat(bad_debt) + parseFloat(undertable)  + parseFloat(vat_deduct);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else{
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_entry_amount) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }          
        } 
        total_ait_deductf();
        var ait_deductc = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
        if(ait_deductc != ''){
          $('.ait_deduct'+bill_no).val(formatToCurrencyInteger(ait_deductc.toString()));
        }
      }
    }


      // bad debt function
    function bad_debtf(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var vat_deduct = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
      var ait_deduct = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var total_amount = 0;
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      if (vat_deduct == '') {
        vat_deduct = 0;
      }
      if (ait_deduct == '') {
        ait_deduct = 0;
      }             
      if (undertable == '') {
        undertable = 0;
      }             
      if(bad_debt.slice(-1) != '.'){
        if (bad_debt.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.bad_debt'+bill_no).val(0);        
          var total_payment = parseFloat(entry_amount) + parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(undertable);
          var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
        }else{        
          if (bad_debt == '') {
            bad_debt = 0;
          }
          var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(ait_deduct) + parseFloat(undertable);
          var total_entry_amount = parseFloat(total_deduct) + parseFloat(entry_amount); 
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.bad_debt'+bill_no).val(0);        
            var total_payment = parseFloat(entry_amount) + parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(undertable);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else{
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_entry_amount) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }          
        }   

        total_bad_debtf();
        var bad_debtc = $('.bad_debt'+bill_no).val().replace(/,/g , '');
        if (bad_debtc != '') {
          $('.bad_debt'+bill_no).val(formatToCurrencyInteger(bad_debtc.toString()));
        }
      }
    }

    // undertable function
    function undertablef(bill_no) {
      var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
      var vat_deduct = $('.vat_deduct'+bill_no).val().replace(/,/g , '');
      var ait_deduct = $('.ait_deduct'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var bad_debt = $('.bad_debt'+bill_no).val().replace(/,/g , '');
      var undertable = $('.undertable'+bill_no).val().replace(/,/g , '');
      var entry_amount = $('.remark'+bill_no).val().replace(/,/g , '');
      var type = $("input[name='receipt_ccc']:checked").val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\.\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var total_amount = 0;
      if (type == 'new') {
        var paid_amount = $('#paid_amount').val().replace(/,/g , '');
      }else{
        var paid_amount = $('#epaid_amount').val().replace(/,/g , '');       
      }
      if (paid_amount == '') {
        paid_amount = 0;
      }
      if (vat_deduct == '') {
        vat_deduct = 0;
      }
      if (ait_deduct == '') {
        ait_deduct = 0;
      }             
      if (bad_debt == '') {
        bad_debt = 0;
      }             
      if(undertable.slice(-1) != '.'){
        if (undertable.match(exp)) {
          swal({
            title: "Invalid!",
            text: "You enter invalid character!\n Please don't entry 'A-Z' or any symble",
            icon: "warning",
            button: "Okay, I will check!",
          });
          $('.undertable'+bill_no).val(0);        
          var total_payment = parseFloat(entry_amount) + parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt);
          var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
          $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
        }else{        
          if (undertable == '') {
            undertable = 0;
          }
          var total_deduct = parseFloat(vat_deduct) + parseFloat(bad_debt) + parseFloat(ait_deduct) + parseFloat(undertable);
          var total_entry_amount = parseFloat(total_deduct) + parseFloat(entry_amount); 
          if (parseFloat(total_entry_amount)>parseFloat(due_amount)) {
            swal({
              title: "Invalid!",
              text: "Your enter amount is greater than total due amount!",
              icon: "warning",
              button: "Okay, I will check!",
            });
            $('.undertable'+bill_no).val(0);        
            var total_payment = parseFloat(entry_amount) + parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt);
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_payment) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }else{
            var remaining = ((parseFloat(due_amount) * 10) - (parseFloat(total_entry_amount) * 10))/10;
            $('.remaining'+bill_no).val(formatToCurrencyInteger(remaining.toString()));
          }          
        }   

        total_undertablef();
        var undertablec = $('.undertable'+bill_no).val().replace(/,/g , '');
        if (undertablec != '') {
          $('.undertable'+bill_no).val(formatToCurrencyInteger(undertablec.toString()));
        }
      }
    }

          // paid amount function
    function paid_amountf(amount) {
      paid_amount = amount.replace(/,/g , '');
      if(amount.slice(-1) != '.'){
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
            $('.remark').val(0);
            $('.bad_debt').val(0);
            $('.undertable').val(0);
            $('.vat_deduct').val(0);
            $('.ait_deduct').val(0);
            $("input[class *='bill_no']").each(function(){
              var bill_no = $(this).val();
              var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
              $('.remaining'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
            });
          }else{
            var type = $("input[name='receipt_ccc']:checked").val();
            if (type == 'new') {
              if ($('.auto_distribution').is(':checked')) { 
                var aut_check = 1;
              }else{
                var aut_check = 0;
              }
            }else{
              if ($('.eauto_distribution').is(':checked')) { 
                var aut_check = 1;
              }else{
                var aut_check = 0;
              }
            }
            if (aut_check == 1) {            
              paid_amountcal = paid_amount.replace(/,/g , '');
              if ($('.auto_distribution').is(':checked')) {         
                var count = $("input[name='check[]']:checked").length;        
                if (count>0) {
                  $('.remark').val(0);
                  $("input[name='check[]']:checked").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();
                    var vat_deduct = $('.vat_deduct'+id).val().replace(/,/g , '');
                    var ait_deduct = $('.ait_deduct'+id).val().replace(/,/g , '');
                    var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
                    var undertable = $('.undertable'+id).val().replace(/,/g , '');
                    if (vat_deduct == '') {
                      vat_deduct = 0;
                    }
                    if (ait_deduct == '') {
                      ait_deduct = 0;
                    }
                    if (bad_debt == '') {
                      bad_debt = 0;
                    }
                    if (undertable == '') {
                      undertable = 0;
                    }
                    var net_amount = ((parseFloat(due_amount) * 10)- ((parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt) + parseFloat(undertable)) * 10))/10;
                    if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                      var rest_amount = ((parseFloat(paid_amountcal) * 10) - (parseFloat(net_amount) * 10))/10;
                      $('.remark'+id).val(formatToCurrencyInteger(net_amount.toString()));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                      $('#total_remaining').val(formatToCurrencyInteger(rest_amount.toString()));
                      console.log(rest_amount);
                    }else{                             
                      var remaining = ((parseFloat(net_amount) * 10) - (parseFloat(paid_amountcal) * 10))/10;
                      $('.remark'+id).val(formatToCurrencyInteger(paid_amountcal.toString()));
                      $('.remaining'+id).val(formatToCurrencyInteger(remaining.toString()));
                      paid_amountcal = 0;
                      console.log(remaining);
                      $('#total_remaining').val(0);
                      return false;
                    }                
                  });

                }else{
                  $('.remark').val(0);
                  $("input[class *= 'bill_no']").each(function(){
                    var id = $(this).val();
                    var due_amount = $('.due_amount'+id).val();
                    var vat_deduct = $('.vat_deduct'+id).val().replace(/,/g , '');
                    var ait_deduct = $('.ait_deduct'+id).val().replace(/,/g , '');
                    var bad_debt = $('.bad_debt'+id).val().replace(/,/g , '');
                    var undertable = $('.undertable'+id).val().replace(/,/g , '');
                    if (vat_deduct == '') {
                      vat_deduct = 0;
                    }
                    if (ait_deduct == '') {
                      ait_deduct = 0;
                    }
                    if (bad_debt == '') {
                      bad_debt = 0;
                    }
                    if (undertable == '') {
                      undertable = 0;
                    }
                    var net_amount = ((parseFloat(due_amount) *10) - (parseFloat(vat_deduct) + parseFloat(ait_deduct) + parseFloat(bad_debt) + parseFloat(undertable))*10)/10;
                    if (parseFloat(paid_amountcal) > parseFloat(net_amount)) {
                      var rest_amount = ((parseFloat(paid_amountcal) * 10) - (parseFloat(net_amount) * 10))/10;
                      $('.remark'+id).val(formatToCurrencyInteger(net_amount.toString()));
                      $('.remaining'+id).val(0);
                      paid_amountcal = rest_amount;
                      console.log(rest_amount);
                    }else{       
                      var remaining = ((parseFloat(net_amount) *10) - (parseFloat(paid_amountcal) *10))/10;
                      $('.remark'+id).val(formatToCurrencyInteger(paid_amountcal.toString()));
                      $('.remaining'+id).val(formatToCurrencyInteger(remaining.toString()));
                      console.log(remaining);
                      paid_amountcal = 0;
                      return false;
                    }  
                  });
                }
              }
            }
          }
        }else{
          $('.remark').val(0);
          $('.bad_debt').val(0);
          $('.undertable').val(0);
          $('.vat_deduct').val(0);
          $('.ait_deduct').val(0);
          $("input[class *='bill_no']").each(function(){
            var bill_no = $(this).val();
            var due_amount = $('.due_amount'+bill_no).val().replace(/,/g , '');
            $('.remaining'+bill_no).val(formatToCurrencyInteger(due_amount.toString()));
          });
          $('#total_remaining').val(0);
        }

        if (paid_amount != '' || paid_amount != 0) {
          var type = $("input[name='receipt_ccc']:checked").val();
          if (type == 'new') {
            $('#paid_amount').val(formatToCurrencyInteger(paid_amount.toString()));
          }else{
            $('#epaid_amount').val(formatToCurrencyInteger(paid_amount.toString()));
          }
        }
        total_amountf();
        total_vat_deductf();
        total_ait_deductf();
        total_bad_debtf();      
        total_undertablef();      
      }  
    }


    //total vat deduct function
    function total_vat_deductf() {
      var dedcut = 0;
      $("input[name='vat_deduct[]']").each(function(){
        var entrydedcut = $(this).val().replace(/,/g , '');
        if (entrydedcut == '') {
          entrydedcut = 0;
        }
        dedcut = parseFloat(dedcut) + parseFloat(entrydedcut);
      }); 
      $('.total_vat_deduct').val(formatToCurrencyInteger(dedcut.toString()));
    }

    //total vat deduct function
    function total_ait_deductf() {
      var dedcut = 0;
      $("input[name='ait_deduct[]']").each(function(){
        var entrydedcut = $(this).val().replace(/,/g , '');
        if (entrydedcut == '') {
          entrydedcut = 0;
        }
        dedcut = parseFloat(dedcut) + parseFloat(entrydedcut);
      }); 
      $('.total_ait_deduct').val(formatToCurrencyInteger(dedcut.toString()));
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
      $('.total_bad_debt').val(formatToCurrencyInteger(debt.toString()));
    }

      //total bad debt function
    function total_undertablef() {
      var debt = 0;
      $("input[name='undertable[]']").each(function(){
        var entrydebt = $(this).val().replace(/,/g , '');
        if (entrydebt == '') {
          entrydebt = 0;
        }
        debt = parseFloat(debt) + parseFloat(entrydebt);
      }); 
      $('.total_undertable').val(formatToCurrencyInteger(debt.toString()));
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
      $('.total_received').val(formatToCurrencyInteger(received.toString()));
      if (type == 'new') {
        var paid_amountttt = $('#paid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        
        var rest_amountttt = ((parseFloat(paid_amountttt) * 10) - (parseFloat(received) * 10))/10;
        
        $('#total_remaining').val(formatToCurrencyInteger(rest_amountttt.toString()));
        
      }else{
        var paid_amountttt = $('#epaid_amount').val().replace(/,/g , '');
        if (paid_amountttt == '') {
          paid_amountttt = 0;
        }
        var rest_amountttt = ((parseFloat(paid_amountttt) * 10) - (parseFloat(received) * 10))/10;
        $('#etotal_remaining').val(formatToCurrencyInteger(rest_amountttt.toString()));
        
      }
    }


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/money_receipt/money_receipt_create.blade.php ENDPATH**/ ?>