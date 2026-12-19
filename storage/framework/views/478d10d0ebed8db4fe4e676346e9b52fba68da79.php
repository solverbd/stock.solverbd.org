

<?php $__env->startSection('title','Manual Bill'); ?>

<?php $__env->startPush('css'); ?>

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

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i>Manual Bill </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Manual Bill</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background p-2 mt-2">
      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="stock" type="radio" value="new" id="new" onclick="newf()" checked="true">
            <label class="form-check-label font-weight-bold" for="new">
              New 
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="stock" type="radio" value="clear" id="clear" onclick="clearf()">
            <label class="form-check-label font-weight-bold" for="clear">
              Clear
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="stock" type="radio" value="edit" id="edit" onclick="editf()">
            <label class="form-check-label font-weight-bold" for="edit">
              Edit 
            </label>
        </div>

      </div>
      

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="stock" type="radio" value="delete" id="delete" onclick="deletef()">
            <label class="form-check-label font-weight-bold" for="delete">
              Delete
            </label>
        </div>

      </div>
      <div class="col-md-4">
        
      </div>
    </div>

        
      <div class="content-background p-2 mt-2 row new_stock_section">
          <div class="col-md-6">
            <div class="form-group">
                  <label for="exampleInputEmail1" class="font-weight-bold">Select Factory: </label>
                  <select name="" id="customer_id" class="form-control" required="true" >
                    <option value="">Select Factory </option>
                    
                       <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($data->customer_id); ?>" ><?php echo e($data->company_name); ?>, &nbsp;<?php echo e($data->location); ?></option>
                            
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     
                  </select>
              </div>
          </div>

          
          <div class="col-md-6">
             <div class="form-group d-none " id="requisition">
                <label for="requisition_result" class="font-weight-bold">Select Requisition: </label>
                  <select name="" id="requisition_result" class="form-control" required="true" >
                    <option value="">Select Requisition</option>
                  </select>
              </div>

                  
              <div class="form-group d-none" id="requisition_empty">
                <label for="" class="font-weight-bold ">Opps!!! Requisition not found. </label>
                
              </div>  
          </div>

      </div>

      
      <div class="content-background p-2 mt-2 d-none row edit_section">
          <div class="col-md-6">
            <div class="form-group">
                  <label for="ecustomer_id" class="font-weight-bold">Select Factory: </label>
                  <select name="" id="ecustomer_id" class="form-control" required="true" >
                    <option value="">Select Factory </option>
                    
                       <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($data->customer_id); ?>" ><?php echo e($data->company_name); ?>, &nbsp;<?php echo e($data->location); ?></option>                            
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     
                  </select>
              </div>
          </div>

          
          <div class="col-md-6">
             <div class="form-group d-none " id="bill">
                <label for="bill_result" class="font-weight-bold">Select Bill: </label>
                  <select name="" id="bill_result" class="form-control" required="true" >
                    <option value="">Select Bill</option>
                  </select>
              </div>

                  
              <div class="form-group d-none" id="bill_empty">
                <label for="" class="font-weight-bold ">Opps!!! Bill not found. </label>                
              </div>  
          </div>

      </div>

      
      <div class="content-background p-2 mt-2 d-none row delete_section">
          <div class="col-md-6">
            <div class="form-group">
                  <label for="dcustomer_id" class="font-weight-bold">Select Factory: </label>
                  <select name="" id="dcustomer_id" class="form-control" required="true" >
                    <option value="">Select Factory </option>                    
                       <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($data->customer_id); ?>" ><?php echo e($data->company_name); ?>, &nbsp;<?php echo e($data->location); ?></option>
                            
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     
                  </select>
              </div>
          </div>

          
          <div class="col-md-6">
             <div class="form-group d-none " id="dbill">
                <label for="dbill_result" class="font-weight-bold">Select Bill: </label>
                  <select name="" id="dbill_result" class="form-control" required="true" >
                    <option value="">Select Bill</option>
                  </select>
              </div>

                  
              <div class="form-group d-none" id="dbill_empty">
                <label for="" class="font-weight-bold ">Opps!!! Bill not found. </label>
                
              </div>  
          </div>

      </div>
     
      
        
      <div class="row content-background p-2 mt-2 d-none result_show">
        <form  action="<?php echo e(route('bill.manual_bill_submit')); ?>" method="post" id="bill_submit" class=" ">
           <?php echo csrf_field(); ?>
          <div class="col-md-12  ">
           
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                   <input type="hidden" name="req_no" class="req_no">
                   <input type="hidden" name="customer_id" class="customer_id">

                  <label for="" class="font-weight-bold" >Bill No: </label>
                  <input type="text" name="bill_no" value="<?php echo e($bill_no); ?>" readonly="true" class="form-control">
                </div>
              </div>          


              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Select Currency: </label>
                  
                  <select name="currency" id="currency" class="form-control" >
                    <option value="">Select Currency</option>
                    <?php $__currentLoopData = $country; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($data->currency); ?>" <?php echo e($data->currency == 'BDT' ? 'selected':''); ?>><?php echo e($data->currency); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Currency Rate: </label>
                  <input type="text" name="currency_rate" id="currency_rate" value="00" class="form-control">
                 
                </div>
              </div>


              <div class="col-md-2">
                <div class="form-group">
                  <label for="bill_date" class="font-weight-bold" >Bill Date: </label>
                  <input type="text" name="bill_date" id="bill_date" value="<?php echo e(date('d-m-Y')); ?>" class="date form-control">
                 
                </div>
              </div>
              
            </div>


            <div class="row">              

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Payment Option: </label>
                  <select name="payment_option" id="payment_option" class="form-control">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($data->payment != ''): ?>
                        <option value="<?php echo e($data->s_id); ?>"><?php echo e($data->payment); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Delivery Condition: </label>
                  <select name="delivery_condition" id="delivery_condition" class="form-control">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($data->delivery != ''): ?>
                        <option value="<?php echo e($data->s_id); ?>"><?php echo e($data->delivery); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Bank Detail: </label>
                  <input type="text" name="account_detail" value="Solver" class="form-control" placeholder="Write account detail" autocomplete="off">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold" >Refered By: </label>
                  <select name="refer_by" class="form-control refer_by">
                    <option value="" >Select refered by</option>
                    <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keye=>$datae): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($datae->emp_id); ?>"><?php echo e($datae->first_name); ?> <?php echo e($datae->middle_name); ?> <?php echo e($datae->last_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Bill Note: </label>
                  <input type="text" name="note" value="" class="form-control note" placeholder="Enter bill note..." autocomplete="off" required="true">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="" class="font-weight-bold" class="form-control">Select Bill Type: </label>

                  <select name="bill_type"  class="form-control bill_type" onchange="bill_typef()" required="true" >
                    <option value="">Select Bill Type</option>
                    <option value="new_bill">New Bill</option>
                    <option value="repair_bill">Repair Bill</option>
                    <option value="warranty_purpose_bill">Warranty Purpose Bill</option>
                    <option value="repair_warranty_purpose_bill">Repair Warranty Purpose Bill</option>
                    <option value="warranty_purpose_replacement">Warranty Purpose Replacement</option>
                    <option value="return_purpose_bill">Return Purpose Bill</option>
                    <option value="test_purpose_bill">Test Purpose Bill</option>
                    <option value="backup_purpose">Backup Purpose Bill</option>
                    <option value="software_setup_purpose">Software Setup Purpose Bill</option>
                    <option value="gift_purpose_bill">Gift Purpose Challan</option>
                  </select>                     

                </div>
              </div>

              <div class="col-md-4 supplier_ids d-none font-weight-bold">
                <label for="">Select Supplier:</label>
                <select name="supplier_id" class="form-control supplier_id" >
                  <option value="">Select Supplier</option>
                  <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey => $values): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($values->supplier_id); ?>"><?php echo e($values->company_name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>


            </div>


            <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">
              
                <th style="width:170px;" >Product</th>
                <th style="width: 100px;">Stock</th>
                <th style="width: 100px;">Qty</th>
                <th>Purchase/Repair Price</th>
                <th>Sell Price</th>
                <th>Discount</th>
                <th>Warranty</th>
                <th>Total Price</th>
                
                <th></th>

              </thead>
              <tbody id="add_product_result_show">
               

              </tbody>
              <tbody>
                <tr class="p-0">
                  <th colspan="7" class="text-right font-weight-bold py-0"> Total Amount: </th>
                  <th class="text-left py-0">
                    <input type="text" value="" class="total_amount form-control" name="total_amount" readonly="true">
                  </th>
                  <th colspan="2"></th>
                </tr>
                
                <tr>
                  <th colspan="7" class="text-right font-weight-bold py-0">Total Discount: </th>
                  <th class="text-left py-0">
                    <input type="text" value="0" readonly="true"  onClick="this.select();"  class="net_discount form-control" name="net_discount"  autocomplete="off" >
                  </th>
                  <th colspan="2"></th>
                </tr>

                <tr>
                  <th colspan="7" class="text-right font-weight-bold py-0">
                    <select name="vat_type" onchange="vat_typef(value)" id="" class="form-control vat_type" style="width: 160px; float: right;" >
                      <option value="vat_on_total">Vat on Total %</option>
                      <option value="vat_on_product">Vat on Product %</option>
                    </select>  
                  </th>
                  <th class="text-left py-0">
                    <input type="text" value="0" onkeyup="vatf()" onClick="this.select();"  class="vat form-control" name="vat"  autocomplete="off">
                    <input type="hidden" value="0" name="vat_amount" class="vat_amount">
                  </th>
                  <th colspan="2"></th>
                </tr>
                

                <tr class="return_show">
                  <th colspan="7" class="text-right font-weight-bold py-0"> Return Amount: </th>
                  <th class="text-left py-0">
                    <input type="text"  value="0" class="paid_return_amount form-control" name="return_amount" onclick="adjustf()" >
                  </th>
                  <th colspan="2"></th>
                    <div class="modal fade" id="adjust_amount" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered " role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalCenterTitle">Adjust Return Amount</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              
                              <div class="modal-body col-8 offset-2" id=""
                                >
                                <div class="form-group">
                                  <label for="">Total Return Amount:</label>
                                  <input type="text" readonly="true" class="return_amount form-control" value="0" >
                                </div>
                                <div class="form-group">
                                  <label for="">Adjust Amount:</label>
                                  <input type="text" class="adjust_amount form-control" value="0" onclick="this.select()" onkeyup="adjust_amountf()" >
                                </div> 
                                                            
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
                              </div>
                            </div>
                        </div>
                    </div>                    

                </tr>

                <tr>
                  <th colspan="7" class="text-right font-weight-bold py-0"> Grand Amount: </th>
                  <th class="text-left py-0">
                    <input type="text" value="" class="grand_amount form-control" name="grand_amount" readonly="true">
                  </th>
                  <th colspan="2">
                    
                  </th>
                </tr>
                


              </tbody>
            </table>
             
          </div>

          

          <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="submitf()">Save</button>

        </form> 
      </div>

          
          
      <div class="row content-background p-2 mt-2 d-none edit_form_section">
        <form  action="<?php echo e(route('bill.manual_bill_update')); ?>" method="post" id="bill_update">
          <?php echo csrf_field(); ?>
          <div class="edit_result_show"></div>
        </form> 
        
      </div>


          
      <div class="row content-background p-2 mt-2 d-none delete_form_section">
        <form  action="<?php echo e(route('bill.manual_bill_delete')); ?>" method="post" >
           <?php echo csrf_field(); ?>
          <div class="delete_result_show"></div>
        </form>         
      </div>


      
  
        <div class="modal fade" id="prevous_price" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Price Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                      <table class="table table-hover table-striped">
                        <thead>
                          <th>Product</th>
                          <th>Bill No</th>
                          <th>Bill Date</th>
                          <th>Price</th>
                        </thead>
                        <tbody id="price_result">
                          
                        </tbody>
                      </table>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </div>
        
        </div>

      


    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('js/plugins/ckeditor/ckeditor.js')); ?>"></script>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
  
    $('.date').datepicker({
      format: 'dd-mm-yyyy'
    }); 

    jQuery(document).bind("keyup keydown", function(e){
      if(e.keyCode == 13){          
        
        return false;
        
      }
    });

    var token = $('#token').val();


    /// product type on change fucntion
  $('#customer_id').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();

      $('#requisition').addClass('d-none');
      $('#requisition_empty').addClass('d-none');      
      $('#add_product_result_show').html('');
      if (id != '') {
          
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.requisition_select')); ?>",
              data:{
                'customer_id':id, '_token':token,
              },
              success:function(result){
                if (result == 0) {
                  $('#requisition').addClass('d-none');
                  $('#requisition_empty').removeClass('d-none');

                }else{
                  $('#requisition_empty').addClass('d-none');
                  $('#requisition').removeClass('d-none');
                  $('#requisition_result').html(result);
                }                
                
              }
            });
      }else{
        $('#requisition').addClass('d-none');
        $('#requisition_empty').addClass('d-none');
        
      }
      
  });


  
    ///category on change function
  $('#requisition_result').change(function(){
    $('#add_product_result_show').html('');
      var requisition_id = $(this).val();
      var customer_id = $('#customer_id').val();
      $('.search_btn').addClass('d-none');
      $('.requisition_sec').addClass('d-none');
      if (requisition_id != '') {
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.sales_return_amount')); ?>",
              data:{
                'customer_id': customer_id, '_token':token,
              },
              success:function(data){
                if (data == 0) {
                  $('.return_show').addClass('d-none');
                  $('.return_amount').val(0);
                }else{
                  $('.return_show').removeClass('d-none');
                  $('.return_amount').val(data);
                }
              }
          });

          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.manual_requisition_product')); ?>",
              data:{
                'requisition_id':requisition_id,'customer_id':customer_id, '_token':token,
              },
              success:function(result){
                $('#add_product_result_show').html(result);
                $('.result_show').removeClass('d-none');
                var return_amount = $('.return_amount').val();

                var sum = 0;
                $("input[class *= 'line_total']").each(function() {
                  var line_total = $(this).val()              
                  sum = Math.round(parseFloat(sum) + parseFloat(line_total));
                });
                var customer_id = $('#customer_id').val();
                var req_no = $('#requisition_result').val();
                var net_grand_amount = Math.round(parseFloat(sum) - parseFloat(return_amount));
                $('.total_amount').val(sum);
                $('.grand_amount').val(sum);
                $('.customer_id').val(customer_id);
                $('.req_no').val(req_no);
                $('.net_grand_amount').val(net_grand_amount);

                
                $("input[class *= 'product_id']").each(function(){
                  var id = $(this).val()
                  CKEDITOR.replace('description'+id);              
                });
              }
            });
      }else{
        $('#add_product_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.total_amount').val('');
        $('.customer_id').val('');
        $('.req_no').val('');
      }
  });


  function adjustf() {
    var edit = $("input:radio[name=stock]:checked").val();
    if (edit == 'edit') {
      $('#eadjust_amount').modal('show');
    }else{
      $('#adjust_amount').modal('show');
    }
    
  }

        /// product type on change fucntion
  $('#ecustomer_id').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();

      $('#bill').addClass('d-none');
      $('#bill_empty').addClass('d-none');      
      $('#add_product_result_show').html('');
      if (id != '') {
          
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.bill_select')); ?>",
              data:{
                'customer_id':id, '_token':token,
              },
              success:function(result){
                if (result == 0) {
                  $('#bill').addClass('d-none');
                  $('#bill_empty').removeClass('d-none');

                }else{
                  $('#bill_empty').addClass('d-none');
                  $('#bill').removeClass('d-none');
                  $('#bill_result').html(result);
                }                
                
              }
            });
      }else{
        $('#bill').addClass('d-none');
        $('#bill_empty').addClass('d-none');
        
      }
      
  });

          /// product type on change fucntion
  $('#dcustomer_id').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();

      $('#dbill').addClass('d-none');
      $('#dbill_empty').addClass('d-none');      
      $('#add_product_result_show').html('');
      if (id != '') {
          
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.bill_select')); ?>",
              data:{
                'customer_id':id, '_token':token,
              },
              success:function(result){
                if (result == 0) {
                  $('#dbill').addClass('d-none');
                  $('#dbill_empty').removeClass('d-none');

                }else{
                  $('#dbill_empty').addClass('d-none');
                  $('#dbill').removeClass('d-none');
                  $('#dbill_result').html(result);
                }                
                
              }
            });
      }else{
        $('#dbill').addClass('d-none');
        $('#dbill_empty').addClass('d-none');
        
      }
      
  });


      ///category on change function
  $('#bill_result').change(function(){
    $('#add_product_result_show').html('');
      var bill_no = $(this).val();
      var customer_id = $('#ecustomer_id').val();
      $('.requisition_sec').addClass('d-none');
      
      if (bill_no != null) {
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.manual_bill_product')); ?>",
              data:{
                'bill_no':bill_no,'customer_id':customer_id, '_token':token,
              },
              success:function(result){
                $('#add_product_result_show').html('');
                $('.result_show').addClass('d-none');
                $('.edit_form_section').removeClass('d-none');
                $('.edit_result_show').html(result);
                $('.enter_btn').addClass('d-none');
                var sum = 0;
                $("input[class *= 'line_total']").each(function() {
                  var line_total = $(this).val()              
                  sum = Math.round(parseFloat(sum) + parseFloat(line_total));
                });
                var customer_id = $('#customer_id').val();
                var req_no = $('#requisition_result').val();
                $('.total_amount').val(sum);
                $('.ecustomer_id').val(customer_id);
                $('.bill').val(bill_no);
                $("input[class *= 'product_id']").each(function(){
                  var id = $(this).val()
                  CKEDITOR.replace('description'+id);              
                });
                $('.date').datepicker({
                  format: 'dd-mm-yyyy'
                });
              }
            });
      }else{
        $('#add_product_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.total_amount').val('');
        $('.customer_id').val('');
        $('.req_no').val('');
      }
  });

       ///category on change function
  $('#dbill_result').change(function(){
    $('#add_product_result_show').html('');
      var bill_no = $(this).val();
      var customer_id = $('#dcustomer_id').val();
      $('.requisition_sec').addClass('d-none');
      
      if (bill_no != null) {
          $.ajax({
              type:'post',
              url:"<?php echo e(route('bill.dbill_product')); ?>",
              data:{
                'bill_no':bill_no,'customer_id':customer_id, '_token':token,
              },
              success:function(result){
               $('.delete_form_section').removeClass('d-none');
               $('.delete_result_show').html(result);
               $('.dcustomer_id').val(customer_id);
              }
            });
      }else{
        $('#delete_product_result_show').html('');
        $('.delete_form_section').addClass('d-none');
        $('.delete_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.customer_id').val('');
        $('.req_no').val('');
      }
  });




    /// sell price function
  function sell_pricef(id) {
    var edit = $("input:radio[name=stock]:checked").val();
    var price = $('.sell_price'+id).val();
    var percentage = $('#sell_percentage'+id).val();
    var qty = $('.buy_qty'+id).val();
    var min_sell = $('#min_sell'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
    if (edit == 'edit') {
      var vat = $('.evat').val();
      var vat_type = $('.evat_type').val();
    }else{
      var vat = $('.vat').val();
      var vat_type = $('.vat_type').val();
    }
    
    
      if (price.match(exp)) {
        swal('Opps!!! You Enter Invalid Price.');        
        var total = Math.round(parseInt(qty) * parseFloat(min_sell));
        $('.sell_price'+id).val(min_sell);
        $('.line_total'+id).val(total);
      }else{
        if (price == '') {
          price = 0;
        }
        var line_total = Math.round(parseInt(qty) * parseFloat(price));
        $('.line_total'+id).val(line_total);           
      }

      var sum = 0;
      $("input[class *= 'line_total']").each(function() {
        var line_total = $(this).val()              
        sum = Math.round(parseFloat(sum) + parseFloat(line_total));
      });


      if (vat_type == 'vat_on_total'){
        if (vat == '') {
          vat = 0;
        }
        var vat_amount = Math.round((parseFloat(vat) * parseFloat(sum) )/ 100);
        var total = Math.round(parseFloat(sum) + parseFloat(vat_amount));

        $('.total_amount').val(sum);      
        $('.vat_amount').val(vat_amount);
        $('.grand_amount').val(total);
        $('.etotal_amount').val(sum);
        $('.evat_amount').val(vat_amount);
        $('.egrand_amount').val(total);
      }else{
        var total = Math.round(parseFloat(sum));
        $('.total_amount').val(sum);      
        $('.vat_amount').val(0);
        $('.grand_amount').val(total);
        $('.etotal_amount').val(sum);
        $('.evat_amount').val(0);
        $('.egrand_amount').val(total);
      }

     
  }



  /// check min sell price
  function check_pricef(id) {
    var min_sell = $('#min_sell'+id).val();
    var sell_price = $('.sell_price'+id).val();
    var qty = $('.buy_qty'+id).val();
    if (parseFloat(min_sell) > parseFloat(sell_price)) {
      var total = Math.round(parseInt(qty) * parseFloat(min_sell));
      $('.sell_price'+id).val(min_sell);
      $('.line_total'+id).val(total);
      var sum = 0;
      $("input[class *= 'line_total']").each(function() {
        var line_total = $(this).val()              
        sum = Math.round(parseFloat(sum) + parseFloat(line_total));
      });
      $('.total_amount').val(sum);
      swal('Opps!!! Your sell price is less than Min.Sell Price.');
    }
  }


  /// location modal show function
  function locationf(id) {    
    $('#location_modal'+id).modal('show');
    $('#location_modal'+id).modal({
      backdrop: 'static'
    });
         
  }



    //// proudct location function
    function product_location(value) {
      var id = $('#product_idl'+value).val();
      var sum = 0;
      var input = "select[class *='product_slcheck"+id+"']";
      $(input).each(function() {
         var serial = $(this).val();
         if (value == serial) {
            sum +=1;

         }
      });
      if (parseFloat(sum)>1) {
        swal('This Serial already selected.');
      }

    }

    

    /// add cart function
    function submitf() {      
      var error = '';
      var html = '<div class="error"></div>';
      var result = '';
      var qresult = ''; 
      var quotation = $('#quotation').val();
      var currency = $('#currency').val();
      var currency_rate = $('#currency_rate').val();
      var payment_option = $('#payment_option').val();
      var delivery_condition = $('#delivery_condition').val();
      var note = $('.note').val();
      var bill_type = $('.bill_type').val();
      var qerror ='';
      
      if (currency == '') {
        error = "error";
        var txt = 'Select Currency No'; 
        result +='\n'+txt;
      }

      if (note == '') {
        error = "error";
        var txt = 'Enter bill note'; 
        result +='\n'+txt;
      }

      if (bill_type == '') {
        error = "error";
        var txt = 'Select Bill Type'; 
        result +='\n'+txt;
      }

      if (bill_type == 'warranty_purpose_bill' || bill_type == 'repair_warranty_purpose_bill') {
        var supplier_id = $('.supplier_id').val();
        if (supplier_id == '') {
          error = "error";
          var txt = 'Select Supplier';
          result +='\n'+txt;
        }
      }

      if (currency_rate == '') {
        error = "error";
        var txt = 'Fill up Currency Rate No'; 
        result +='\n'+txt;
      }
      if (payment_option == '') {
        error = "error";
        var txt = 'Select Payment Option'; 
        result +='\n'+txt;
      }
      
      if (delivery_condition == '') {
        error = "error";
        var txt = 'Select Delivery Condition'; 
        result +='\n'+txt;
      }

      $("input[class *= 'product_id']").each(function() {

        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val();
         
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();
          

          if (price == '' || price < 1) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
             result +='\n'+txt;                  
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.product_lo'+id).css('border','1px solid red');
            var txt = 'Select '+product_name+' '+'Location'; 
             result +='\n'+txt;  
          }


          var input = "select[class *='product_slcheck"+id+"']";
          $(input).each(function(){
            var sl = $(this).val();
            if (sl == '') {
              error = "error";
              var txt = 'Select '+product_name+' '+'Serial No'; 
              result +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }

          });

          var stock_qty = $('.stock_qty'+id).val();
          var sell_qty = $('.buy_qty'+id).val();
          if (parseInt(sell_qty)>parseInt(stock_qty)) {
            qerror = "error";
            var txt = product_name+'  '+'Stock not available'; 
            qresult +='\n'+txt;
          }

        
      });

        if (qerror == 'error') {
          swal(qresult);
        }else{
          if(error == 'error'){
            swal(result);
          }else{
           $('#bill_submit').submit();
          }
        }
        
            
    }


        /// add cart function
    function updatef() {      
      var error = '';
      var html = '<div class="error"></div>';
      var result = '';      
      $("input[class *= 'product_id']").each(function() {

        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();

          if (price == '' || price < 1) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
             result +='\n'+txt;                  
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.loc_btn'+id).css('border','1px solid red');
            var txt = 'Select '+product_name+' '+'Location'; 
             result +='\n'+txt;  
          }
          
          var input = "select[class *='product_slcheck"+id+"']";
          $(input).each(function(){
            var sl = $(this).val();
            if (sl == '') {
              error = "error";
              var txt = 'Select '+product_name+' '+'Serial No'; 
              result +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }
          });
      });
        
        if(error == 'error'){
          swal(result);
        }else{
          $('#bill_update').submit();
        }
            
    }




    /// edit stock function
    function editf() {
      $('.new_stock_section').addClass('d-none');
      $('#requisition').addClass('d-none');
      $('#requisition_empty').addClass('d-none');
      $('.edit_section').removeClass('d-none');
      $('.result_show').addClass('d-none');      
      $('#customer_id').val('');
      $('#requisition_result').val('');
      $('#add_product_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_result_show').html('');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
    }

        /// edit stock function
    function deletef() {
      $('.edit_section').addClass('d-none');
      $('#bill').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('.new_stock_section').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_result_show').html('');
      $('.delete_section').removeClass('d-none');
    }


    /// edit stock function
    function newf() { 
      $('.new_stock_section').removeClass('d-none');
      $('.edit_section').addClass('d-none');
      $('#bill').addClass('d-none');
      $('#bill_empty').addClass('d-none');
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('.edit_form_section').addClass('d-none');
      $('.edit_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_result_show').html('');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');

    }



    //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.clear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.new_stock_section').addClass('d-none');
          $('.edit_stock_section').addClass('d-none');
          $('.result_show').addClass('d-none');
          $('#requisition').addClass('d-none');
          $('#customer_id').val('');
          $('#requisition_result').val('');
          $('.edit_section').addClass('d-none');
          $('.edit_form_section').addClass('d-none');
          $('.edit_result_show').html('');
          $('#bill').addClass('d-none');
          $('#bill_empty').addClass('d-none');
          $('#ecustomer_id').val('');
          $('#bill_result').val('');
          $('.delete_section').addClass('d-none');
          $('#dbill').addClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('#dcustomer_id').val('');
          
        }
      });
    }

     /// new product qty after prodduct sl function
    function product_slf(id){   
      $('#serial_modal'+id).modal('show'); 
    }

         /// new product qty after prodduct sl function
    function product_locf(id){      
      $('#location_modal'+id).modal('show');
      $('#location_modal'+id).on('hidden.bs.modal', function () {
        var house_no = $('.house_no'+id).val(); 
        var room_no = $('.room_no'+id).val(); 
        var rack_no = $('.rack_no'+id).val(); 

         $.ajax({
           type:'post',
           url:"<?php echo e(route('bill.check_location_valid')); ?>",
          data:{
            'house_no':house_no, 'room_no':room_no, 'rack_no':rack_no, 'product_id':id, '_token':token,
          },
          success:function(result){
            //console.log(result);
          }
        });
               
      });
    }



       /// warehouse change function
    function house_nof(id) {
        var house_no = $('.house_no'+id).val();
        var house_name = $('.lo_houseName'+house_no).val();
        $.ajax({
            type:'post',
            url:"<?php echo e(route('bill.select_room')); ?>",
            data:{
              'id':id, 'house_no':house_no, '_token':token,
            },
            success:function(result){
              $('.room_result'+id).removeClass('d-none');
              $('.room_no'+id).html(result);
              //$('#location_s'+id).html(house_name);
            }
        });
    }


    /// warehouse change function

    function room_nof(id) {

        var room_no = $('.room_no'+id).val();
        var house_no = $('.house_no'+id).val();
        var house_name = $('.lo_houseName'+house_no).val();

        $.ajax({
            type:'post',
            url:"<?php echo e(route('bill.select_rack')); ?>",
            data:{
              'id':id, 'room_no':room_no,'house_no':house_no, '_token':token,
            },
            success:function(result){
              $('.rack_result'+id).removeClass('d-none');
             
              if (result == 0) {
                $('#location_s'+id).html(house_no);                
              }else{
                var html = house_name+' &nbsp;&nbsp; '+room_no;
                $('.rack_no'+id).html(result);
              }
              
            }
        });
    }




    /// product update cancel function
    function cancel_updatef() {
      $('.result_show').addClass('d-none');
      $('#add_product_result_show').html('');
    }


      /// form submit validation
    $('#bill_submit').submit(function(){
      
        var lc_no = $('#lc_no').val();
        var fraight_cost = $('#fraight_cost').val();
        var cf_agent = $('#cf_agent').val();
        var currency = $('#currency').val();
        var currency_rate = $('#currency_rate').val();


        if (lc_no == '') {
          $('#lc_no').css('border','1px solid red');
        }

        if (fraight_cost == '') {
          $('#fraight_cost').css('border','1px solid red');
        }

        if (cf_agent == '') {
          $('#cf_agent').css('border','1px solid red');
        }

        if (currency == '') {
          $('#currency').css('border','1px solid red');
        }

        if (currency_rate == '') {
          $('#currency_rate').css('border','1px solid red');
        }

     
    });


    /// cancel check function
    function check_cancelf() {     
      $('.edit_form_section').addClass('d-none');
      $('.edit_result_show').html('');
      $('#edit_supplier').val('');
      $('.invoicee').addClass('d-none');
    }



        /// vat_tax function
    function vatf() {
      var edit = $("input:radio[name=stock]:checked").val(); 
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
      if (edit == 'edit') {
        var total_amount = $('.etotal_amount').val();
        var net_discount = $('.enet_discount').val();
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val(); 
        var paid_return_amount = $('.epaid_return_amount').val(); 
        if (net_discount == '') {
          net_discount = 0;
        }
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          var total = Math.round(parseFloat(total_amount) - parseFloat(paid_return_amount));
          $('.evat').val(0);
          $('.evat_amount').val(0);
          $('.egrand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total'){
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount))/ 100);
            var total = Math.round((parseFloat(total_amount) - parseFloat(paid_return_amount)) + parseFloat(vat_amount));
            $('.egrand_amount').val(total);
            $('.evat_amount').val(vat_amount);
          }else{
            var total = Math.round(parseFloat(total_amount) - parseFloat(paid_return_amount));
            $('.egrand_amount').val(total);
            $('.evat_amount').val(0);
          }          
        }
      }else{
        var total_amount = $('.total_amount').val();
        var vat = $('.vat').val();       
        var vat_type = $('.vat_type').val();       
        var paid_return_amount = $('.paid_return_amount').val();    
        
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          var total = Math.round(parseFloat(total_amount) - parseFloat(paid_return_amount));
          $('.vat').val(0);
          $('.vat_amount').val(0);
          $('.grand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total'){
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount)) / 100);

            var total = Math.round((parseFloat(total_amount) + parseFloat(vat_amount)) - parseFloat(paid_return_amount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(vat_amount);
            // var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
            // var grand_amount = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
            // $('.grand_amount').val(grand_amount);    
            // $('.vat_amount').val(vat_amount);
          }else{
            var total = Math.round(parseFloat(total_amount) - parseFloat(paid_return_amount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(0);
          } 
          
        }
      }
      
    }



   
    function adjust_amountf() {
      var edit = $("input:radio[name=stock]:checked").val(); 
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
      if (edit == 'edit') {
        var total_amount = $('.etotal_amount').val();
        var vat_amount = $('.evat_amount').val();
        var grand_amount = $('.egrand_amount').val();
        var adjust_amount = $('.eadjust_amount').val();
        var return_amount = $('.ereturn_amount').val();           
        
        if (adjust_amount.match(exp)) {
          swal('Opps!!! You Enter Invalid adjust amount.');
          var total = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
          $('.epaid_return_amount').val(0);
          $('.eadjust_amount').val(0);
          $('.egrand_amount').val(total);
          
        }else{
          if (adjust_amount == '') {
            adjust_amount = 0;
          }
          if (parseFloat(adjust_amount) > parseFloat(total_amount)) {
            swal('Opps!!! Total amount is less than adjust amount.');
            var total = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
            $('.epaid_return_amount').val(0);
            $('.eadjust_amount').val(0);
            $('.egrand_amount').val(total);
          }else{
            if (parseFloat(adjust_amount) > parseFloat(return_amount)) {
              swal('Opps!!! Adjust amount is graher than total amount.');
              var total = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
              $('.epaid_return_amount').val(0);
              $('.eadjust_amount').val(0);
              $('.egrand_amount').val(total);
            }else{
              var grand_amount = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
              var total = Math.round(parseFloat(grand_amount) - parseFloat(adjust_amount));
              $('.egrand_amount').val(total);
              $('.epaid_return_amount').val(adjust_amount);
            }  
          }
                  
        }
      }else{
        var total_amount = $('.total_amount').val();
        var vat_amount = $('.vat_amount').val();
        var grand_amount = $('.grand_amount').val();
        var adjust_amount = $('.adjust_amount').val();
        var return_amount = $('.return_amount').val();
           
        
        if (adjust_amount.match(exp)) {
          swal('Opps!!! You Enter Invalid amount.');
          var total = Math.round(parseFloat(total_amount) ) + (parseFloat(vat_amount) + parseFloat(vat_amount));
          $('.paid_return_amount').val(0);
          $('.adjust_amount').val(0);
          $('.grand_amount').val(total);          
        }else{
          if (adjust_amount == '') {
            adjust_amount = 0;
          }
          if (parseFloat(adjust_amount) > parseFloat(total_amount)) {
            swal('Opps!!! Total amount is less than adjust amount');
            var total = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
            $('.paid_return_amount').val(0);
            $('.adjust_amount').val(0);
            $('.grand_amount').val(total);
          }else{
            if (parseFloat(adjust_amount) > parseFloat(return_amount)) {
              swal('Opps!!! Adjust amount is grather than adjust amount');
              var total = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
              $('.paid_return_amount').val(0);
              $('.adjust_amount').val(0);
              $('.grand_amount').val(total);
            }else{
              var grand_amount = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
              var total = (parseFloat(grand_amount) - parseFloat(adjust_amount));
              $('.grand_amount').val(total);
              $('.paid_return_amount').val(adjust_amount);
            } 
          }        
        }
      }
     
    }


    //// previous price function
    function previous_pricef(id){
      var customer_id = $('#customer_id').val();
      var ecustomer_id = $('#ecustomer_id').val();

      if (customer_id == '') {
        customer_id = ecustomer_id;
      }else{
        ecustomer_id = customer_id;
      }

      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.previous_price')); ?>",
        data:{
          'customer_id':customer_id, 'product_id':id, '_token':token,
        },
        success:function(result){
          $('#price_result').html(result);
          $('#prevous_price').modal('show');
        },
      });
    }


    //// bill type function
    function bill_typef() {
      var bill_type = $('.bill_type').val();
      if (bill_type == 'repair_warranty_purpose_bill' || bill_type == 'warranty_purpose_bill' || bill_type == 'warranty_purpose_replacement') {
        $('.supplier_ids').removeClass('d-none');
      }else{
        $('.supplier_ids').addClass('d-none');
        $('.supplier_id').val('');
      }
    }

    /// vat type change function
    function vat_typef(type) {
      var edit = $("input:radio[name=stock]:checked").val();
      if (edit == 'edit') {
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val();  
        var total_amount = $('.etotal_amount').val(); 
        if (vat_type == 'vat_on_total') {
          var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount)) / 100);
          var grand_amount = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.round(parseFloat(total_amount)) ;
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(0);
        }
      }else{
        var vat = $('.vat').val(); 
        var vat_type = $('.vat_type').val();  
        var total_amount = $('.total_amount').val(); 
        if (vat_type == 'vat_on_total') {
          var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
          var grand_amount = Math.round(parseFloat(total_amount) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.round(parseFloat(total_amount)) ;
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(0);
        }
      } 
    }


        // discout function
    function discountf(product_id) {
      var edit = $("input:radio[name=stock]:checked").val();
      if (edit == 'edit') {
        var discount = $('.ediscount'+product_id).val();
        var qty = $('.buy_qty'+product_id).val();
        var net_discount = 0;
        var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
        if (discount.match(exp)) {
          swal("Oops!!! Invalid discout.");
          $('.ediscout'+product_id).val(0);
          $('.etotal_discount'+product_id).val(0);
        }else{
          if (discount == '') {
            discount = 0;
          }
          var total_discount = parseFloat(qty) * parseFloat(discount);
          $('.etotal_discount'+product_id).val(total_discount);
          $("input[class *= 'etotal_discount']").each(function() {
            var discout = $(this).val();
            net_discount = (parseFloat(net_discount) + parseFloat(discout));
          });

          $('.enet_discount').val(net_discount);        
        }
      }else{
        var discount = $('.discount'+product_id).val();
        var qty = $('.buy_qty'+product_id).val();
        var net_discount = 0;
        var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
        if (discount.match(exp)) {
          swal("Oops!!! Invalid discout.");
          $('.discout'+product_id).val(0);
          $('.total_discount'+product_id).val(0);
        }else{
          if (discount == '') {
            discount = 0;
          }
          var total_discount = parseFloat(qty) * parseFloat(discount);
          $('.total_discount'+product_id).val(total_discount);
          $("input[class *= 'total_discount']").each(function() {
            var discout = $(this).val();
            net_discount = (parseFloat(net_discount) + parseFloat(discout));
          });

          $('.net_discount').val(net_discount);        
        }
      }
    }



      

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/bill/manual_bill.blade.php ENDPATH**/ ?>