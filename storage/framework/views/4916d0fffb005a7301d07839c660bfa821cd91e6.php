

<?php $__env->startSection('title','Bill'); ?>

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
        <h1><i class="fa fa-btc"></i> Bill </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Bill</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background pt-2 px-2 d-flex">
      <div class="form-option-active form_type_new" onclick="newf()">
        <input class="form-type" name="stock" type="radio" value="new" id="new" checked="true">
        <label class="form-check-label font-weight-bold pl-1" for="new"> New Bill/Challan </label>
      </div>
      <div class="form-option form_type_clear" onclick="clearf()">
        <input class="form-type" name="stock" type="radio" value="clear" id="clear">
        <label class="form-check-label font-weight-bold pl-1" for="clear"> Clear All </label>
      </div>
      <div class="form-option form_type_challanedit" onclick="challanEditf()" >
        <input class="form-type" name="stock" type="radio" value="challan_edit" id="challanEdit" >
        <label class="form-check-label font-weight-bold pl-1" for="challanEdit"> Challan Edit </label>
      </div>
      <div class="form-option form_type_billedit" onclick="billEditf()" >
        <input class="form-type" name="stock" type="radio" value="bill_edit" id="billEdit" >
        <label class="form-check-label font-weight-bold pl-1" for="billEdit"> Bill Edit </label>
      </div>
      <div class="form-option form_type_challandelete" onclick="challanDeletef()">
        <input class="form-type" name="stock" type="radio" value="challan_delete" id="challanDelete" >
        <label class="form-check-label font-weight-bold pl-1" for="challanDelete"> Challan Delete </label>
      </div>
      <div class="form-option form_type_billdelete" onclick="billDeletef()">
        <input class="form-type" name="stock" type="radio" value="bill_delete" id="billDelete" >
        <label class="form-check-label font-weight-bold pl-1" for="billDelete"> Bill Delete </label>
      </div>
    </div>


      
    <div class="content-background py-2 mt-2 row new_stock_section">
      <div class="col-md-8">
        <div class="form-group mb-0">
            <label for="customer_id" class="font-weight-bold mb-0">Factory: </label>
            <select name="" id="customer_id" class="form-control" required="true" >
              <option value="">Select Factory</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?>, &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
      </div>      
      <div class="col-md-4">
        <div class="form-group d-none mb-0 " id="requisition">
          <label for="requisition_result" class="font-weight-bold mb-0">Work Order No: </label>
          <select name="" id="requisition_result" class="form-control text-capitalize" required="true" >
            <option value="">Select Work Order</option>
          </select>
        </div>
      </div>
    </div>
    <form action="<?php echo e(route('bill.bill_submit')); ?>" method="post" id="bill_submit" class="row mt-2 content-background py-2 mt-2 d-none result_show" >
      <?php echo csrf_field(); ?>
      <div class="col-md-4">
        <div class="form-group">
          <input type="hidden" name="req_no" class="req_no">
          <input type="hidden" name="customer_id" class="customer_id">
          <label for="bill_no" class="font-weight-bold mb-0" >Bill No: </label>
          <input type="text" name="bill_no" id="bill_no" value="<?php echo e($bill_no); ?>" readonly="true" class="form-control">
          <input type="hidden" name="old_bill" id="old_bill" value="" readonly="true" class="form-control">
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="currency" class="font-weight-bold mb-0" >Currency: </label>                  
          <select name="currency" id="currency" class="form-control" >
            <option value="">Select Currency</option>
            <?php $__currentLoopData = $country; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->id); ?>" <?php echo e($data->currency == 'BDT' ? 'selected':''); ?>><?php echo e($data->currency); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>              
    
      <div class="col-md-3">
        <div class="form-group">
          <label for="currency_rate" class="font-weight-bold mb-0" >Currency Rate: </label>
          <input type="text" name="currency_rate" id="currency_rate" value="00" class="form-control">
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group">
          <label for="bill_date" class="font-weight-bold mb-0" >Bill/Challan Date: </label>
          <input type="text" name="bill_date" id="bill_date" value="<?php echo e(date('d-m-Y')); ?>" class="date form-control">
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="payment_option" class="font-weight-bold mb-0">Payment Option: </label>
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
          <label for="delivery_condition" class="font-weight-bold mb-0">Delivery Condition: </label>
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
          <label for="account_detail" class="font-weight-bold mb-0">Bank Detail: </label>
          <input type="text" name="account_detail" id="account_detail" value="Solver" class="form-control" placeholder="Write account detail" autocomplete="off">
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="refer_by" class="font-weight-bold mb-0" >Refered By: </label>
          <select name="refer_by" class="form-control refer_by" id="refer_by">
            <option value="" >Select refered by</option>
            <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keye=>$datae): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($datae->emp_id); ?>"><?php echo e($datae->first_name); ?> <?php echo e($datae->middle_name); ?> <?php echo e($datae->last_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="note" class="font-weight-bold mb-0">Bill/Challan Note: </label>
          <input type="text" name="note" value="" id="note" class="form-control note" placeholder="Enter bill note..." autocomplete="off" required="true">
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="bill_type" class="font-weight-bold mb-0">Bill Type: </label>
          <select name="bill_type"  class="form-control bill_type" id="bill_type" onchange="bill_typef()" required="true" >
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
            <option value="return_to_supplier">Product Return To Supplier Challan</option>
          </select>
        </div>
      </div>            
      
      <div class="col-md-4 supplier_ids d-none font-weight-bold">
        <div class="form-group">
          <label for="product_delivery" class="mb-0">Product Replace/Delivery By:</label>
          <select name="product_delivery" class="form-control product_delivery" id="product_delivery" onchange="product_deliveryf(value)">              
            <option value="">Select Replace/Delivery By</option>                  
            <option value="office" selected="true">From Office</option>                  
            <option value="supplier">From Supplier</option>                  
          </select>
        </div>
      </div>

      <div class="col-md-4 supplier_ids d-none font-weight-bold">
        <div class="form-group">
          <label for="supplier_id" class="mb-0">Supplier:</label>
          <select name="supplier_id" class="form-control supplier_id" id="supplier_id" >
            <option value="">Select Supplier</option>
            <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey => $values): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($values->supplier_id); ?>"><?php echo e($values->company_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div> 

      <div class="col-md-4 workshop_area d-none font-weight-bold">
        <div class="form-group">
          <label for="workshop_bill_no" class="mb-0">Workshop Bill No:</label>
          <select name="workshop_bill_no" class="form-control workshop_bill_no" id="workshop_bill_no" >
            <option value="">Select bill no</option>
            <?php $__currentLoopData = $workshop_bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey => $valuewb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($valuewb->workshop_bill_no); ?>"><?php echo e($valuewb->workshop_bill_no); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <table class="table table-hover table-striped table-responsive col-md-12" id="all_product_display" >
        <thead class="font-weight-bold bg-primary text-center">              
          <th class="align-middle px-1" style="width:220px;" >Product</th>
          <th class="align-middle px-1" style="width:60px;">Stock <br> Qty</th>
          <th class="align-middle px-1" style="width:60px;">W. O. <br> Qty</th>
          <th class="align-middle px-1" style="width:60px;">Delivered <br> Qty</th>
          <th class="align-middle px-1" style="width:80px;">Sale <br> Qty</th>
          <th class="align-middle px-1" style="width:100px;">Sale <br> Price</th>
          <th class="align-middle px-1" style="width:90px;">Discount</th>
          <th class="align-middle px-1" style="width:110px;">Total <br> Price</th> 
          <th class="align-middle px-1" >Warranty</th>                           
          <th class="align-middle px-1" >Action</th>
        </thead>
        <tbody id="add_product_result_show"></tbody>
        <tbody>
          <tr>
            <th colspan="7" class="text-right font-weight-bold px-1 align-middle py-1"> Total Amount: </th>
            <th class="text-left px-1 align-middle py-1">
              <input type="text" value="" class="total_amount form-control px-1 text-right" name="total_amount" readonly="true">
            </th>
            <th colspan="2"></th>
          </tr>
          
          <tr>
            <th colspan="7" class="text-right font-weight-bold px-1 align-middle py-1"> Total Discount: </th>
            <th class="text-left px-1 align-middle py-1">
              <input type="text" value="0" readonly="true" class="net_discount form-control px-1 text-right" name="net_discount"  autocomplete="off" >
            </th>
            <th colspan="2"></th>
          </tr>

          <tr>
            <th colspan="7" class="text-right font-weight-bold px-1 align-middle py-1">
              <select name="vat_type" onchange="vat_typef(value)"  class="form-control vat_type px-1" style="width: 160px; float: right;" >
                <option value="ait">AIT %</option>
                <option value="vat_on_total" selected="true">Vat on Total %</option>
                <option value="vat_and_ait">Vat and AIT %</option>
                <option value="vat_on_product">Vat on Product %</option>
                <option value="vat_ait">Vat 5% and AIT 3%</option>
              </select>  
            </th>
            <th class="text-left px-1 align-middle py-1">
              <input type="text" value="0" onkeyup="vatf()" onClick="this.select();"  class="vat form-control px-1 text-right" name="vat"  autocomplete="off">
              <input type="hidden" value="0" name="vat_amount" class="vat_amount">
            </th>
            <th colspan="2"></th>
          </tr>
          <tr>
            <th colspan="7" class="text-right font-weight-bold px-1 align-middle py-1 "> Grand Amount: </th>
            <th class="text-left px-1 align-middle py-1">
              <input type="text" value="" class="grand_amount form-control px-1 text-right" name="grand_amount" readonly="true">
            </th>
            <th colspan="2"></th>
          </tr>
        </tbody>
      </table>

      <div class="col-md-12 bg-secondary py-1">
        <button type="button" class="btn btn-primary enter_btn float-right"  onclick="submitf()">Bill Submit</button>
      </div>
    </form> 
          
        
    <div class="content-background py-2 mt-2 d-none row edit_section">
      <div class="col-md-6">
        <div class="form-group mb-0">
          <label for="ecustomer_id" class="font-weight-bold mb-0">Factory: </label>
          <select name="" id="ecustomer_id" class="form-control" required="true" >
            <option value="">Select Factory</option>              
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?>, &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                
          </select>
        </div>
      </div>        
      <div class="col-md-6">
        <div class="form-group d-none mb-0 " id="bill">
          <label for="bill_result" class="font-weight-bold mb-0">Bill/Challan No: </label>
          <select name="" id="bill_result" class="form-control" required="true" >
            <option value="">Select Bill</option>
          </select>
        </div> 
      </div>
    </div>
    <div class="row mt-2 content-background py-2 mt-2 d-none bill-edit-form">
      <form  action="<?php echo e(route('bill.bill-update')); ?>" method="post" id="billUpdate">
        <?php echo csrf_field(); ?>
        <div class="bill-edit-result"></div>
      </form> 
    </div>
    <div class="row mt-2 content-background py-2 mt-2 d-none challan-edit-form">
      <form  action="<?php echo e(route('bill.challan-update')); ?>" method="post" id="challanUpdate">
        <?php echo csrf_field(); ?>
        <div class="challan-edit-result"></div>
      </form> 
    </div>


      
    <div class="content-background py-2 mt-2 d-none row delete_section">
      <div class="col-md-6">
        <div class="form-group  mb-0">
          <label for="dcustomer_id" class="font-weight-bold mb-0">Factory: </label>
          <select name="" id="dcustomer_id" class="form-control" required="true" >
            <option value="">Select Factory  </option>                    
            <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->customer_id); ?>" ><?php echo e(ucwords(strtolower($data->company_name))); ?>, &nbsp;(<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>  
      <div class="col-md-6">
        <div class="form-group d-none mb-0" id="dbill">
          <label for="dbill_result" class="font-weight-bold mb-0">Bill/Challan No: </label>
          <select name="" id="dbill_result" class="form-control" required="true" >
            <option value="">Select Bill</option>
          </select>
        </div>
      </div>
    </div>
    <div class="row mt-2 content-background py-2 mt-2 d-none bill-delete-form">
      <form  action="<?php echo e(route('bill.bill-delete')); ?>" method="post" id="billDeleteForm">
        <?php echo csrf_field(); ?>
        <div class="delete-result"></div>
      </form>         
    </div>
    <div class="row mt-2 content-background py-2 mt-2 d-none challan-delete-form">
      <form  action="<?php echo e(route('bill.challan-delete')); ?>" method="post" id="challanDeleteForm">
        <?php echo csrf_field(); ?>
        <div class="challan-result"></div>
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
              <tbody id="price_result"></tbody>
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
      if (requisition_id.length) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('bill.requisition_product')); ?>",
          data:{
            'requisition_id':requisition_id,'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            if(data.bill){
              console.log(data.bill)
              $('#old_bill').val(data.bill.bill_no).attr('type','text');
              $('#bill_no').attr('type','hidden');
              $('#refer_by').val(data.bill.refer_by).attr("disabled",true);
              $('#currency').val(data.bill.currency).attr("disabled",true);
              $('#currency_rate').val(data.bill.currency_rate).attr("disabled",true);
              $('#payment_option').val(data.bill.payment_option).attr("disabled",true);
              $('#delivery_condition').val(data.bill.delivery_condition).attr("disabled",true);
              $('#bill_type').val(data.bill.bill_type).attr("disabled",true);
              $('.vat_type').val(data.bill.vat_type).attr("disabled",true);
              $('.vat').val(data.bill.vat).attr("disabled",true);
              $('.vat_amount').val(data.bill.vat_amount);
            }else{
              $('#old_bill').val('').attr('type','hidden');
              $('#bill_no').attr('type','text');
              $('#refer_by').val('').attr("disabled",false);
              $('#currency').val(19).attr("disabled",false);
              $('#currency_rate').val(0.00).attr("disabled",false);
              $('#payment_option').val(1).attr("disabled",false);
              $('#delivery_condition').val(1).attr("disabled",false);
              $('#bill_type').val('').attr("disabled",false);
              $('.vat_type').val('ait').attr("disabled",false);
              $('.vat').val(0).attr("disabled",false);
              $('.vat_amount').val(0);
            }
            // $('#add_product_result_show').html(data.products);
            // $('.result_show').removeClass('d-none');
            // var sum = 0;
            // $("input[class *= 'line_total']").each(function() {
            //   var line_total = $(this).val()              
            //   sum = (parseFloat(sum) + parseFloat(line_total));
            // });
            // var customer_id = $('#customer_id').val();
            // var req_no = $('#requisition_result').val();
            // var vatAmount = $('.vat_amount').val();
            // var grand_amount = parseFloat(sum) + parseFloat(vatAmount)
            // $('.total_amount').val(sum);
            // $('.grand_amount').val(grand_amount);
            // $('.customer_id').val(customer_id);
            // $('.req_no').val(req_no);
            $('#add_product_result_show').html(data.products);
            $('.result_show').removeClass('d-none');               
            $('.customer_id').val(customer_id);
            $('.req_no').val(requisition_id);
            total_discount();
            total_bill_amount(); 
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
    if (edit == 'bill_edit') {
      $('#eadjust_amount').modal('show');
    }else{
      $('#adjust_amount').modal('show');
    }
    
  }

        /// product type on change fucntion
  $('#ecustomer_id').change(function(){
    var id = $(this).val();
    $('#bill').addClass('d-none');            
    $('#add_product_result_show').html('');
    var formType = $("input[name=stock]:checked").val();
    if (id.length) {          
      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.bill_select')); ?>",
        data:{
          'customer_id':id, 'form_type': formType, '_token':token,
        },
        success:function(result){
          $('#bill').removeClass('d-none');
          $('#bill_result').html(result);          
        }
      });
    }else{
      $('#bill').addClass('d-none'); 
    }
  });

          /// product type on change fucntion
  $('#dcustomer_id').change(function(){
    var id = $(this).val();
    $('#dbill').addClass('d-none');     
    $('#add_product_result_show').html('');
    var formType = $("input[name=stock]:checked").val();
    if (id.length) {          
      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.bill_select')); ?>",
        data:{
          'customer_id':id, 'form_type': formType, '_token':token,
        },
        success:function(result){
          $('#dbill').removeClass('d-none');
          $('#dbill_result').html(result);          
        }
      });
    }else{
      $('#dbill').addClass('d-none');       
    }      
  });


      ///bill or challan product show on change function
  $('#bill_result').change(function(){
    $('#add_product_result_show').html('');
    var bill_no = $(this).val();
    var customer_id = $('#ecustomer_id').val();
    var formType = $('input[name=stock]:checked').val();
    $('.requisition_sec').addClass('d-none');      
    if (bill_no.length) {
      if(formType == 'challan_edit'){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('bill.challan_product')); ?>",
          data:{
            'challan_no':bill_no,'customer_id':customer_id, 'form_type':formType, '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html('');
            $('.result_show').addClass('d-none');
            $('.challan-edit-form').removeClass('d-none');
            $('.challan-edit-result').html(result);
            $('.date').datepicker({
              format: 'dd-mm-yyyy'
            });
          }
        });
      }else{
        $.ajax({
          type:'post',
          url:"<?php echo e(route('bill.bill_product')); ?>",
          data:{
            'bill_no':bill_no,'customer_id':customer_id, 'form_type':formType, '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html('');
            $('.result_show').addClass('d-none');
            $('.bill-edit-form').removeClass('d-none');
            $('.bill-edit-result').html(result);
            $('.date').datepicker({
              format: 'dd-mm-yyyy'
            });
          }
        });
      }
    }else{
      $('.bill-edit-result').html('');
      $('.bill-edit-form').addClass('d-none');
    }
  });

       ///bill or challan product show on change function
  $('#dbill_result').change(function(){
    $('#add_product_result_show').html('');
    var bill_no = $(this).val();
    var customer_id = $('#dcustomer_id').val();
    var formType = $('input[name=stock]:checked').val();
    $('.requisition_sec').addClass('d-none');      
    if (bill_no.length) {
      if(formType == 'challan_delete'){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('bill.challan_product')); ?>",
          data:{
            'challan_no':bill_no,'customer_id':customer_id, 'form_type':formType, '_token':token,
          },
          success:function(result){
            $('.challan-delete-form').removeClass('d-none');
            $('.challan-result').html(result);
            $('.dcustomer_id').val(customer_id);
          }
        });
      }else{
        $.ajax({
          type:'post',
          url:"<?php echo e(route('bill.bill_product')); ?>",
          data:{
            'bill_no':bill_no,'customer_id':customer_id, 'form_type':formType, '_token':token,
          },
          success:function(result){
            $('.bill-delete-form').removeClass('d-none');
            $('.delete-result').html(result);
            $('.dcustomer_id').val(customer_id);
          }
        });
      }
    }else{
      $('.bill-delete-form').addClass('d-none');
      $('.delete-result').html('');
      $('.dcustomer_id').val('');
    }
  });



    /// sale qty function
  function sale_qtyf(id) {
    var form_type = $("input:radio[name=stock]:checked").val();
    var price = $('.sell_price'+id).val();
    var discount = $('.discount'+id).val();
    var qty = $('.sale_qty'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
    if (discount == '') {
      discount = 0;
    } 
    
    if (qty.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.');        
      var total = (parseFloat(qty) * parseFloat(price));
      $('.sale_qty'+id).val(0).removeClass('border-success');
      $('.line_total'+id).val(0);
      $('.total_discount'+id).val(0); 
    }else{
      if (price == '') {
        price = 0;
      }
      if (qty == 0 || qty == "") {
        $('.sale_qty'+id).removeClass('border-success');
        qty = 0;
      }else{
        $('.sale_qty'+id).addClass('border-success');
      }
      var sale_price = parseFloat(price) - parseFloat(discount);
      var line_total = (parseFloat(qty) * parseFloat(sale_price)).toFixed(2);
      var nett_discount = parseFloat(qty) * parseFloat(discount);
      $('.total_discount'+id).val(nett_discount); 
      $('.line_total'+id).val(line_total);           
    }
    
    total_discount();
    total_bill_amount();    
  }


    /// sell price function
  function sell_pricef(id) {
    var formType = $("input:radio[name=stock]:checked").val();
    var price = $('.sell_price'+id).val();
    var qty = $('.sale_qty'+id).val();
    var discount = $('.discount'+id).val();
    var min_sell = $('#min_sell'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
    if (discount == '') {
      discount = 0;
    }    
    
    if (price.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.');
      var sale_price = parseFloat(min_sell) - parseFloat(discount);        
      var total = (parseFloat(qty) * parseFloat(sale_price));
      var nett_discount = parseFloat(qty) * parseFloat(discount);
      $('.total_discount'+id).val(nett_discount); 
      $('.sell_price'+id).val(min_sell);
      $('.line_total'+id).val(total);      
    }else{
      if (price == '') {
        price = 0;
      }
      if (qty == '') {
        qty = 0;
      }
      var sale_price = parseFloat(price) - parseFloat(discount);        
      var line_total = (parseFloat(qty) * parseFloat(sale_price)).toFixed(2);
      var nett_discount = parseFloat(qty) * parseFloat(discount);
      $('.total_discount'+id).val(nett_discount); 
      $('.line_total'+id).val(line_total);           
    }

    total_discount();
    total_bill_amount();    
  }


  /// check min sell price
  function check_pricef(id) {
    var min_sell = $('#min_sell'+id).val();
    var sell_price = $('.sell_price'+id).val();
    var discount = $('.discount'+id).val();
    var qty = $('.sale_qty'+id).val();
    if (parseFloat(min_sell) > parseFloat(sell_price)) {
      var sale_price = parseFloat(min_sell) - parseFloat(discount);        
      var total = (parseFloat(qty) * parseFloat(sale_price));
      $('.sell_price'+id).val(min_sell);
      $('.line_total'+id).val(total);      
      swal('Opps!!! Your sell price is less than Min.Sell Price.');
      total_discount();
      total_bill_amount();
    }
  }



    //// proudct location function
    function productSerialCheck(id) {
      var form_type = $("input:radio[name=stock]:checked").val();
      var data = id.split("_");
      var selected_sl = $('.sl_duplicate_check'+id).val();
      var sum = 0;
      var input = "select[class *='product_slcheck"+data[0]+"']";
      if (form_type == 'challan_edit') {
        var challan_no = $('#echallan_no').val();
      }else{
        var challan_no = '';
      }
      if (selected_sl.length) {
        $(input).each(function() {
          var serial = $(this).val();
          if (selected_sl == serial) {
            sum +=1;
          }
        });
        if (parseFloat(sum)>1) {
          swal('This Serial already selected.');
          $('.lot_stock_qty'+id).val('');
          $('.sl_duplicate_check'+id).val('');
        }else{
          $.ajax({
            type:'post',
            url:"<?php echo e(route('bill.stock-serial-qty')); ?>",
            data:{
              'product_id':data[0], 'product_sl':selected_sl , 'form_type':form_type, 'challan_no':challan_no, '_token':token,
            },
            success:function(result){
              $('.lot_stock_qty'+id).val(result);
            }
          });
        }
        
      }else{
        $('.lot_stock_qty'+id).val('');
      }

    }


    // lot qty check function
    function lotSaleQtyf(id) {
      var stock_qty = $('.lot_stock_qty'+id).val();
      var sale_qty = $('.qty_sl'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      if (sale_qty.match(exp)) {
        swal('Oops!!! You have enter an invalid qty.');    
        $('.qty_sl'+id).val(0); 
      }else if(parseFloat(sale_qty) > parseFloat(stock_qty) || parseFloat(sale_qty) < 0){
        swal('Oops!!! You have enter an invalid qty.');    
        $('.qty_sl'+id).val(0); 
      }
      
    }


    /// new bill form submit function
    function submitf() {      
      var error = '';
      var html = '<div class="error"></div>';
      var result = '';
      var qresult = ''; 
      var currency = $('#currency').val();
      var currency_rate = $('#currency_rate').val();
      var payment_option = $('#payment_option').val();
      var delivery_condition = $('#delivery_condition').val();
      var note = $('.note').val();
      var bill_type = $('.bill_type').val();
      var refer_by = $('.refer_by').val();
      var product_delivery = $('.product_delivery').val();
      var workshop_bill_no = $('.workshop_bill_no').val();      
      var qerror ='';
      var inputs = $("#bill_submit").find($("input"));
      var select = $("#bill_submit").find($("select"));
      var totalInput = (parseInt(inputs.length) + parseInt(select.length));
      console.log(totalInput);
      if(parseInt(totalInput)>1000){
        error = "error";
        result += "Maximum input value is 1000, but your form input is greater than 1000!\n";
      }

      if (currency == '') {
        error = "error";
        var txt = 'Currency is required'; 
        result +='\n'+txt;
      }

      if (note == '') {
        error = "error";
        var txt = 'Bill note is required'; 
        result +='\n'+txt;
      }

      if (bill_type == '') {
        error = "error";
        var txt = 'Bill type is required'; 
        result +='\n'+txt;
      }

      if (bill_type == 'warranty_purpose_bill' || bill_type == 'repair_warranty_purpose_bill' || bill_type == 'warranty_purpose_replacement') {
        var supplier_id = $('.supplier_id').val();
        if (supplier_id == '') {
          error = "error";
          var txt = 'Supplier is required';
          result +='\n'+txt;
        }
      }
      if (product_delivery == '') {
        error = "error";
        var txt = 'Product Replace/Delivery By is required';
        result +='\n'+txt;
      }

      if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && product_delivery == 'office') {
        if (workshop_bill_no == '') {
          error = "error";
          var txt = 'Workshop bill is required';
          result +='\n'+txt;
        }
      }

      if (currency_rate == '') {
        error = "error";
        var txt = 'Currency rate is required'; 
        result +='\n'+txt;
      }
      if (payment_option == '') {
        error = "error";
        var txt = 'Payment option is required'; 
        result +='\n'+txt;
      }
      
      if (delivery_condition == '') {
        error = "error";
        var txt = 'Delivery condition is required'; 
        result +='\n'+txt;
      }

      if (refer_by == '') {
        error = "error";
        var txt = 'Refer by is required'; 
        result +='\n'+txt;
      }

      var total_qty = 0;
      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.sale_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        var product_unit = $('.product_unit'+id).val();

        if (parseFloat(qty)>0) {    
          var price = $('.sell_price'+id).val();
          total_qty = parseFloat(total_qty) + parseFloat(qty);

          if (price == '' || price < 1) {
            error = "error";
            $('.sell_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
            result +='\n'+txt;                  
          }

          var stock_qty = $('.stock_qty'+id).val();
          var sell_qty = $('.sale_qty'+id).val();
          if (parseInt(sell_qty)>parseInt(stock_qty)) {
            qerror = "error";
            var txt = product_name+'  '+'Stock not available'; 
            qresult +='\n'+txt;
          }else{
            var input = "select[class *='product_slcheck"+id+"']";            
            if (product_unit == 'piece' || product_unit == 'set') {
              $(input).each(function(){
                var sl = $(this).val();
                if (sl == '') {
                  error = "error";
                  var txt = product_name+' '+'Serial No is required'; 
                  result +='\n'+txt;
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }
              });
            }else{
              $(input).each(function(){
                var sl = $(this).val();
                if (sl == '') {
                  error = "error";
                  var txt = product_name+' '+'Serial No is required'; 
                  result +='\n'+txt;
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }
              });

              var lot_qty_check = "input[class *= 'qty_sl"+id+"']";
              var lot_sale_qty = 0;
              $(lot_qty_check).each(function(){
                var lotqty = $(this).val();
                if (lotqty == '' || lotqty == 0) {
                  error = "error";
                  var txt = product_name+' '+'Serial No is required'; 
                  result +='\n'+txt;
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }else{
                  lot_sale_qty = parseFloat(lot_sale_qty) + parseFloat(lotqty);
                }
              });
              if (parseFloat(lot_sale_qty) != parseFloat(qty)) {
                error = "error";
                var txt = product_name+' '+'Serial No is required'; 
                result +='\n'+txt;
                $('.product_sl'+id).css('border','1px solid red');
              }
            }
          }
        }        
      });

      if (total_qty == 0) {
        error = "error";
        var txt = 'Product is required'; 
        result +='\n'+txt;
      }

      if (qerror == 'error') {
        swal(qresult);
      }else{
        if(error == 'error'){
          swal(result);
          return false;
        }else{
          $('.enter_btn ').attr('disabled','disabled');
          $('#loader').removeClass('d-none');
          $('#bill_submit').submit();
        }
      }       
            
    }


    /// bill update form submit function
    function billFormUpdatef() {      
      var error = '';
      var currency = $('#ecurrency').val();
      var currency_rate = $('#ecurrency_rate').val();
      var payment_option = $('#epayment_option').val();
      var delivery_condition = $('#edelivery_condition').val();
      var note = $('.enote').val();
      var bill_type = $('.ebill_type').val();
      var refer_by = $('.erefer_by').val();
      var product_delivery = $('.eproduct_delivery').val();
      var workshop_bill_no = $('.eworkshop_bill_no').val(); 
      var inputs = $("#billUpdate").find($("input"));
      var select = $("#billUpdate").find($("select"));
      var totalInput = (parseInt(inputs.length) + parseInt(select.length));
      console.log(totalInput);
      if(parseInt(totalInput)>1000){
        error += "Maximum input value is 1000, but your form input is greater than 1000!\n";
      }     
      if (currency == '') {
        error += 'Currency is required\n';
      }

      if (note == '') {
        error += 'Bill note is required\n'; 
      }

      if (bill_type == '') {
        error += 'Bill type is required\n'; 
      }

      if (bill_type == 'warranty_purpose_bill' || bill_type == 'repair_warranty_purpose_bill' || bill_type == 'warranty_purpose_replacement') {
        var supplier_id = $('.esupplier_id').val();
        if (supplier_id == '') {
          error += 'Supplier is required\n';
        }
      }

      if (product_delivery == '') {
        error += 'Product Replace/Delivery By is required\n';
      }

      if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && product_delivery == 'office') {
        if (workshop_bill_no == '') {
          error += 'Workshop bill is required\n';
        }
      }

      if (currency_rate == '') {
         error += 'Currency rate is required\n'; 
      }
      if (payment_option == '') {
        error += 'Payment option is required\n';         
      }
      
      if (delivery_condition == '') {
        error += 'Delivery condition is required\n';
      }

      if (refer_by == '') {
        error += 'Refer by is required\n'; 
      }

      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.sale_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        var product_unit = $('.product_unit'+id).val();
        if (parseFloat(qty)>0) {    
          var price = $('.sell_price'+id).val();
          if (price == '' || price == 0) {
            $('.sell_price'+id).css('border','1px solid red');
            error += product_name+' product sale price is required\n'; 
          }
        }        
      });

      if(error.length){
        swal(error);
        return false;
      }else{
        $('.update_btn').attr('disabled','disabled');
        $('#loader').removeClass('d-none');
        $('#billUpdate').submit();
      }     
    }

    /// challan update form submit function
    function challanFormUupdate() {      
      var error = '';
      var note = $('.enote').val();
      var qerror ='';
      if (note == '') {
        error += 'Challan note is required';
      }
      var inputs = $("#challanUpdate").find($("input"));
      var select = $("#challanUpdate").find($("select"));
      var totalInput = (parseInt(inputs.length) + parseInt(select.length));
      console.log(totalInput);
      if(parseInt(totalInput)>1000){
        error += "Maximum input value is 1000, but your form input is greater than 1000!\n";
      }
      var total_qty = 0;
      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.sale_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        var product_unit = $('.product_unit'+id).val();
        if (parseFloat(qty)>0) {    
          total_qty = parseFloat(total_qty) + parseFloat(qty); 
          var stock_qty = $('.stock_qty'+id).val();
          var sell_qty = $('.sale_qty'+id).val();
          if (parseInt(sell_qty)>parseInt(stock_qty)) {
            error += product_name+' Stock not available \n'; 
          }else{
            var input = "select[class *='product_slcheck"+id+"']";            
            if (product_unit == 'piece' || product_unit == 'set') {
              $(input).each(function(){
                var sl = $(this).val();
                if (sl == '') {
                  error += product_name+' product Serial No is required \n'; 
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }
              });
            }else{
              $(input).each(function(){
                var sl = $(this).val();
                if (sl == '') {
                  error += product_name+' product Serial No is required \n'; 
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }
              });

              var lot_qty_check = "input[class *= 'qty_sl"+id+"']";
              var lot_sale_qty = 0;
              $(lot_qty_check).each(function(){
                var lotqty = $(this).val();
                if (lotqty == '' || lotqty == 0) {
                  error += product_name+' product Serial No is required \n'; 
                  $('.product_sl'+id).css('border','1px solid red');
                  return false;
                }else{
                  lot_sale_qty = parseFloat(lot_sale_qty) + parseFloat(lotqty);
                }
              });
              if (parseFloat(lot_sale_qty) != parseFloat(qty)) {
                error += product_name+' product Serial No is required \n'; 
                $('.product_sl'+id).css('border','1px solid red');
              }
            }
          }
        }        
      });

      if (total_qty == 0) {
        error += 'Product is required \n'; 
      }
      if(error.length){
        swal(error);
        return false;
      }else{
        $('.update_btn').attr('disabled','disabled');
        $('#loader').removeClass('d-none');
        $('#challanUpdate').submit();
      }     
    }


    // challan delete function
    function challanFormDelete () {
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
          $('#challanDeleteForm').submit();
          return true;
        } else {
          return false;
        }
      }); 
    }


    // bill delete function
    function billFormDeletef() {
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
          $('#billDeleteForm').submit();
          return true;
        } else {
          return false;
        }
      }); 
    }

    /// Bill form type function
    function billEditf() {
      $('.new_stock_section').addClass('d-none');
      $('#requisition').addClass('d-none');
      $('#requisition_empty').addClass('d-none');
      $('.edit_section').removeClass('d-none');
      $('.result_show').addClass('d-none');    
      $('.bill-edit-form').addClass('d-none');      
      $('.challan-edit-form').addClass('d-none');   
      $('#customer_id').val('');
      $('#requisition_result').val('');
      $('#add_product_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('.delete-result').html('');
      $('#bill').addClass('d-none');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
      $('.custom_form-check-input').prop('checked', false);
      $('#billEdit').prop('checked', true);
      $('.form_type_billedit').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_new, .form_type_challanedit, .form_type_billdelete, .form_type_challandelete').removeClass('form-option-active').addClass('form-option');
    }

    /// Bill form type function
    function challanEditf() {
      $('.new_stock_section').addClass('d-none');
      $('#requisition').addClass('d-none');
      $('#requisition_empty').addClass('d-none');
      $('.edit_section').removeClass('d-none');
      $('.result_show').addClass('d-none');      
      $('.bill-edit-form').addClass('d-none');      
      $('.challan-edit-form').addClass('d-none');      
      $('#customer_id').val('');
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('#requisition_result').val('');
      $('#add_product_result_show').html('');
      $('.delete_section').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
      $('.delete-result').html('');
      $('#bill').addClass('d-none');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
      $('.custom_form-check-input').prop('checked', false);
      $('#challanEdit').prop('checked', true);
      $('.form_type_challanedit').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_new, .form_type_billedit, .form_type_billdelete, .form_type_challandelete').removeClass('form-option-active').addClass('form-option');
    }

    /// Bill form type function
    function billDeletef() {
      $('.edit_section').addClass('d-none');
      $('#bill').addClass('d-none');
      
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('.new_stock_section').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.bill-edit-form').addClass('d-none');
      $('.challan-edit-form').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
      $('.bill-edit-result').html('');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
      $('.delete_section').removeClass('d-none');
      $('.custom_form-check-input').prop('checked', false);
      $('#billDelete').prop('checked', true);
      $('.form_type_billdelete').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_new, .form_type_challanedit, .form_type_billedit, .form_type_challandelete').removeClass('form-option-active').addClass('form-option');
    }
    /// Bill form type function
    function challanDeletef() {
      $('.edit_section').addClass('d-none');
      $('#bill').addClass('d-none');
      
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
      $('.new_stock_section').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.bill-edit-form').addClass('d-none');
      $('.challan-edit-form').addClass('d-none');
      $('.bill-edit-result').html('');
      $('.delete_section').removeClass('d-none');
      $('.custom_form-check-input').prop('checked', false);
      $('#challanDelete').prop('checked', true);
      $('.form_type_challandelete').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_new, .form_type_challanedit, .form_type_billedit, .form_type_billdelete').removeClass('form-option-active').addClass('form-option');
    }

    /// Bill form type function
    function newf() { 
      $('.new_stock_section').removeClass('d-none');
      $('.enter_btn').removeClass('d-none');
      $('.edit_section').addClass('d-none');
      $('#bill').addClass('d-none');
      
      $('#ecustomer_id').val('');
      $('#bill_result').val('');
      $('.bill-edit-form').addClass('d-none');
      $('.challan-edit-form').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
      $('.bill-edit-result').html('');
      $('.delete_section').addClass('d-none');
      $('.bill-delete-form').addClass('d-none');
      $('#dbill').addClass('d-none');
      $('#dcustomer_id').val('');
      $('.custom_form-check-input').prop('checked', false);
      $('#new').prop('checked', true);
      $('.form_type_new').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear, .form_type_challanedit, .form_type_billedit, .form_type_challandelete, .form_type_billdelete').removeClass('form-option-active').addClass('form-option');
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
          $('.bill-edit-form').addClass('d-none');
          $('.challan-edit-form').addClass('d-none');
          $('.bill-delete-form').addClass('d-none');
      $('.challan-delete-form').addClass('d-none');
          $('.bill-edit-result').html('');
          $('#bill').addClass('d-none');
          
          $('#ecustomer_id').val('');
          $('#bill_result').val('');
          $('.delete_section').addClass('d-none');
          $('#dbill').addClass('d-none');
          $('.delete-result').html('');
          $('#dcustomer_id').val('');
          $('.custom_form-check-input').prop('checked', false);
          $('#clear').prop('checked', true);
          $('.form_type_clear').addClass('form-option-active').removeClass('form-option');
          $('.form_type_new, .form_type_challanedit, .form_type_billedit, .form_type_challandelete, .form_type_billdelete').removeClass('form-option-active').addClass('form-option');
        }
      });
    }

     /// new product qty after prodduct sl function
    function product_slf(id){  
      var form_type = $("input:radio[name=stock]:checked").val(); 
      var product_unit = $('.product_unit'+id).val();
      var qty = $('.sale_qty'+id).val();
      if (form_type == 'challan_edit') {
        var challan_no = $('#echallan_no').val();
      }else{
        var challan_no = '';
      }
      if (product_unit == 'piece' || product_unit == 'set') {        
        var total_serial = $('.product_slcheck'+id).length;
        if(qty == 0 || qty == '') {
          $('#modal_sl'+id).html('');
        }else if(parseInt(qty) < parseInt(total_serial)) {
          var remove_qty = parseInt(total_serial) - parseInt(qty);
          $('.serial_select'+id).slice(-remove_qty).remove();
          $('#serial_modal'+id).modal('show'); 
        }else if(parseInt(qty) > parseInt(total_serial)) {
          var add_qty = parseInt(qty) - parseInt(total_serial);
          $.ajax({
            type:'post',
            url:"<?php echo e(route('bill.product-serial-add')); ?>",
            data:{
              'product_id':id, 'qty':add_qty, 'product_unit':product_unit, 'challan_no':challan_no, 'form_type':form_type, '_token':token,
            },
            success:function(result){
              $('#modal_sl'+id).append(result);
            }
          });
          $('#serial_modal'+id).modal('show'); 
        }else if(parseInt(qty)>0){
          $('#serial_modal'+id).modal('show'); 
        }
      }else{
        if(qty == 0 || qty == '') {
          $('#modal_sl'+id).html('');
        }else if($('.product_slcheck'+id).length){
          $('#serial_modal'+id).modal('show');
        }else{
          $.ajax({
            type:'post',
            url:"<?php echo e(route('bill.product-serial-add')); ?>",
            data:{
              'product_id':id, 'qty':add_qty, 'product_unit':product_unit, 'non_serial':'non_serial', 'challan_no':challan_no, 'form_type':form_type, '_token':token,
            },
            success:function(result){
              $('#modal_sl'+id).append(result);
            }
          });
          $('#serial_modal'+id).modal('show'); 
        }        
      }      
    }

    var last_id = 2;
    // add product serial function
    function addserialf(id) {
      var form_type = $("input:radio[name=stock]:checked").val();
      var product_unit = $('.product_unit'+id).val();
      if (form_type == 'challan_edit') {
        var challan_no = $('#echallan_no').val();
      }else{
        var challan_no = '';
      }
      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.product-serial-add')); ?>",
        data:{
          'product_id':id, 'product_unit':product_unit, 'challan_no':challan_no, 'last_id':last_id, 'form_type':form_type, '_token':token,
        },
        success:function(result){
          $('#modal_sl'+id).append(result);
          last_id = parseInt(last_id)+1;
        }
      });
    }


    // remove serial function
    function removeserialf(id) {
      $('.slremove'+id).remove();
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


    //   /// form submit validation
    // $('#bill_submit').submit(function(){
      
    //     var lc_no = $('#lc_no').val();
    //     var fraight_cost = $('#fraight_cost').val();
    //     var cf_agent = $('#cf_agent').val();
    //     var currency = $('#currency').val();
    //     var currency_rate = $('#currency_rate').val();


    //     if (lc_no == '') {
    //       $('#lc_no').css('border','1px solid red');
    //     }

    //     if (fraight_cost == '') {
    //       $('#fraight_cost').css('border','1px solid red');
    //     }

    //     if (cf_agent == '') {
    //       $('#cf_agent').css('border','1px solid red');
    //     }

    //     if (currency == '') {
    //       $('#currency').css('border','1px solid red');
    //     }

    //     if (currency_rate == '') {
    //       $('#currency_rate').css('border','1px solid red');
    //     }

     
    // });


    /// cancel check function
    function check_cancelf() {     
      $('.bill-edit-form').addClass('d-none');
      $('.bill-edit-result').html('');
      $('#edit_supplier').val('');
      $('.invoicee').addClass('d-none');
    }

    

        /// vat_tax function
    function vatf() {
      var formType = $("input:radio[name=stock]:checked").val(); 
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
      if (formType == 'bill_edit') {
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val();  
        var total_amount = $('.etotal_amount').val();        
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          $('.evat').val(0);
          $('.evat_amount').val(0);
          $('.egrand_amount').val(total_amount);          
        }else{    
          if (vat == '') {
            vat = 0;
          }      
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
            var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
            var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
            $('.egrand_amount').val(grand_amount);    
            $('.evat_amount').val(vat_amount);
          }else if (vat_type == 'vat_ait') {
            $('.vat').val(parseFloat(8));
            var vat = 8;
            var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
            var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
            $('.egrand_amount').val(grand_amount);    
            $('.evat_amount').val(vat_amount);
          }else{
            var grand_amount = Math.ceil(parseFloat(total_amount)) ;
            $('.egrand_amount').val(grand_amount);    
            $('.evat_amount').val(0);
          }          
        }
      }else{
        var total_amount = $('.total_amount').val();
        var vat = $('.vat').val();       
        var vat_type = $('.vat_type').val();  
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          $('.vat').val(0);
          $('.vat_amount').val(0);
          $('.grand_amount').val(total_amount);          
        }else{  
          if (vat == '') {
            vat = 0;
          }         
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
            var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
            var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
            $('.grand_amount').val(grand_amount);    
            $('.vat_amount').val(vat_amount);
          }else if (vat_type == 'vat_ait') {
            $('.vat').val(parseFloat(8));
            var vat = 8;
            var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
            var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
            $('.grand_amount').val(grand_amount);    
            $('.vat_amount').val(vat_amount);
          }else{
            var grand_amount = Math.ceil(parseFloat(total_amount)) ;
            $('.grand_amount').val(grand_amount);    
            $('.vat_amount').val(0);
          }
        }
      }
      
    }


   
    // function adjust_amountf() {
    //   var edit = $("input:radio[name=stock]:checked").val(); 
    //   var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
    //   if (edit == 'edit') {
    //     var total_amount = $('.etotal_amount').val();
    //     var vat_amount = $('.evat_amount').val();
    //     var grand_amount = $('.egrand_amount').val();
    //     var adjust_amount = $('.eadjust_amount').val();
    //     var return_amount = $('.ereturn_amount').val();           
        
    //     if (adjust_amount.match(exp)) {
    //       swal('Opps!!! You Enter Invalid adjust amount.');
    //       var total = (parseFloat(total_amount) + parseFloat(vat_amount));
    //       $('.epaid_return_amount').val(0);
    //       $('.eadjust_amount').val(0);
    //       $('.egrand_amount').val(total);
          
    //     }else{
    //       if (adjust_amount == '') {
    //         adjust_amount = 0;
    //       }
    //       if (parseFloat(adjust_amount) > parseFloat(total_amount)) {
    //         swal('Opps!!! Total amount is less than adjust amount.');
    //         var total = (parseFloat(total_amount) + parseFloat(vat_amount));
    //         $('.epaid_return_amount').val(0);
    //         $('.eadjust_amount').val(0);
    //         $('.egrand_amount').val(total);
    //       }else{
    //         if (parseFloat(adjust_amount) > parseFloat(return_amount)) {
    //           swal('Opps!!! Adjust amount is graher than total amount.');
    //           var total = (parseFloat(total_amount) + parseFloat(vat_amount));
    //           $('.epaid_return_amount').val(0);
    //           $('.eadjust_amount').val(0);
    //           $('.egrand_amount').val(total);
    //         }else{
    //           var grand_amount = (parseFloat(total_amount) + parseFloat(vat_amount));
    //           var total = (parseFloat(grand_amount) - parseFloat(adjust_amount));
    //           $('.egrand_amount').val(total);
    //           $('.epaid_return_amount').val(adjust_amount);
    //         }  
    //       }
                  
    //     }
    //   }else{
    //     var total_amount = $('.total_amount').val();
    //     var vat_amount = $('.vat_amount').val();
    //     var grand_amount = $('.grand_amount').val();
    //     var adjust_amount = $('.adjust_amount').val();
    //     var return_amount = $('.return_amount').val();
           
        
    //     if (adjust_amount.match(exp)) {
    //       swal('Opps!!! You Enter Invalid amount.');
    //       var total = (parseFloat(total_amount) ) + (parseFloat(vat_amount) + parseFloat(vat_amount));
    //       $('.paid_return_amount').val(0);
    //       $('.adjust_amount').val(0);
    //       $('.grand_amount').val(total);          
    //     }else{
    //       if (adjust_amount == '') {
    //         adjust_amount = 0;
    //       }
    //       if (parseFloat(adjust_amount) > parseFloat(total_amount)) {
    //         swal('Opps!!! Total amount is less than adjust amount');
    //         var total = (parseFloat(total_amount) + parseFloat(vat_amount));
    //         $('.paid_return_amount').val(0);
    //         $('.adjust_amount').val(0);
    //         $('.grand_amount').val(total);
    //       }else{
    //         if (parseFloat(adjust_amount) > parseFloat(return_amount)) {
    //           swal('Opps!!! Adjust amount is grather than adjust amount');
    //           var total = (parseFloat(total_amount) + parseFloat(vat_amount));
    //           $('.paid_return_amount').val(0);
    //           $('.adjust_amount').val(0);
    //           $('.grand_amount').val(total);
    //         }else{
    //           var grand_amount = (parseFloat(total_amount) + parseFloat(vat_amount));
    //           var total = (parseFloat(grand_amount) - parseFloat(adjust_amount));
    //           $('.grand_amount').val(total);
    //           $('.paid_return_amount').val(adjust_amount);
    //         } 
    //       }        
    //     }
    //   }
     
    // }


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
      var formType = $("input:radio[name=stock]:checked").val();
      if (formType == 'bill_edit') {
        var bill_type = $('.ebill_type').val();        
        if (bill_type == 'repair_warranty_purpose_bill' || bill_type == 'warranty_purpose_bill' || bill_type == 'warranty_purpose_replacement') {
          $('.esupplier_ids').removeClass('d-none');
          $('.eproduct_delivery').val('');
        }else{
          $('.esupplier_ids').addClass('d-none');
          $('.esupplier_id').val('');
          $('.eproduct_delivery').val('office');
        }

        var product_delivery = $('.eproduct_delivery').val();
        if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && product_delivery == 'office') {
          $('.eworkshop_area').removeClass('d-none');
          $('.eworkshop_bill_no').val('');
        }else{
          $('.eworkshop_area').addClass('d-none');
          $('.eworkshop_bill_no').val('');
        }
      }else{
        var bill_type = $('.bill_type').val();        
        if (bill_type == 'repair_warranty_purpose_bill' || bill_type == 'warranty_purpose_bill' || bill_type == 'warranty_purpose_replacement') {
          $('.supplier_ids').removeClass('d-none');
          $('.product_delivery').val('');
        }else{
          $('.supplier_ids').addClass('d-none');
          $('.supplier_id').val('');
          $('.product_delivery').val('office');
        }

        var product_delivery = $('.product_delivery').val();
        if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && product_delivery == 'office') {
          $('.workshop_area').removeClass('d-none');
          $('.workshop_bill_no').val('');
        }else{
          $('.workshop_area').addClass('d-none');
          $('.workshop_bill_no').val('');
        }
      }
    }

      // product delivery by change function
    function product_deliveryf(delivery_type){
      var formType = $("input:radio[name=stock]:checked").val();
      if (formType == 'bill_edit') {
        var bill_type = $('.ebill_type').val();
        if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && delivery_type == 'office') {
          $('.eworkshop_area').removeClass('d-none');
          $('.eworkshop_bill_no').val('');
        }else{
          $('.eworkshop_area').addClass('d-none');
          $('.eworkshop_bill_no').val('');
        }
      }else{
        var bill_type = $('.bill_type').val();
        if ((bill_type == 'repair_warranty_purpose_bill' || bill_type == 'repair_bill') && delivery_type == 'office') {
          $('.workshop_area').removeClass('d-none');
          $('.workshop_bill_no').val('');
        }else{
          $('.workshop_area').addClass('d-none');
          $('.workshop_bill_no').val('');
        }
      }
      console.log(formType);
      console.log(delivery_type);
    }


    /// vat type change function
    function vat_typef(type) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (formType == 'bill_edit') {
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val();  
        var total_amount = $('.etotal_amount').val();
        if (vat == '') {
          vat = 0;
        } 
        if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else if (vat_type == 'vat_ait') {
          $('.evat').val(parseFloat(8));
          var vat = 8;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.ceil(parseFloat(total_amount)) ;
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(0);
        }
      }else{
        var vat = $('.vat').val(); 
        var vat_type = $('.vat_type').val();  
        var total_amount = $('.total_amount').val();
        if (vat == '') {
          vat = 0;
        }  
        if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else if (vat_type == 'vat_ait') {
          $('.vat').val(parseFloat(8));
          var vat = 8;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount)) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.ceil(parseFloat(total_amount)) ;
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(0);
        }
      } 
    }


    // discout function
    function discountf(product_id) {     
      var discount = $('.discount'+product_id).val();
      var qty = $('.sale_qty'+product_id).val();
      var price = $('.sell_price'+product_id).val();
      var net_discount = 0;
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
      if (discount.match(exp)) {
        swal("Oops!!! Invalid discout.");        
        var total = (parseFloat(qty) * parseFloat(price));
        $('.line_total'+id).val(total);
        $('.discout'+product_id).val(0);
        $('.total_discount'+product_id).val(0);
      }else{
        if (discount == '') {
          discount = 0;
        }
        var sale_price = parseFloat(price) - parseFloat(discount);        
        var line_total = (parseFloat(qty) * parseFloat(sale_price));        
        var nett_discount = parseFloat(qty) * parseFloat(discount);
        $('.total_discount'+product_id).val(nett_discount); 
        $('.line_total'+product_id).val(line_total);               
      }

      total_discount();
      total_bill_amount();
      
    }


    // total discount function
    function total_discount() {
      var formType = $("input:radio[name=stock]:checked").val();
      var net_discount = 0;
      $("input[class *= 'total_discount']").each(function() {
        var discount = $(this).val();
        if (discount == '') {
          discount = 0;
        }
        net_discount = (parseFloat(net_discount) + parseFloat(discount));
      });

      if (formType == 'new') {
        $('.net_discount').val(net_discount);
      }else{
        $('.enet_discount').val(net_discount);
      }
        
    }

    // total discount function
    function total_bill_amount() {
      var formType = $("input:radio[name=stock]:checked").val();
      if (formType == 'bill_edit') {
        var vat = $('.evat').val();
        var vat_type = $('.evat_type').val();
      }else{
        var vat = $('.vat').val();
        var vat_type = $('.vat_type').val();
      }
      var sum = 0;
      $("input[class *= 'line_total']").each(function() {
        var line_total = $(this).val()              
        sum = (parseFloat(sum) + parseFloat(line_total));
      });
      sum = Math.ceil(parseFloat(sum)).toFixed(2);
      if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait'){
        if (vat == '') {
          vat = 0;
        }        
        var vat_amount = Math.ceil((parseFloat(vat) * parseFloat(sum) )/ 100).toFixed(2);
        var total = Math.ceil(parseFloat(sum) + parseFloat(vat_amount)).toFixed(2);
        if (formType == 'new') {
          $('.total_amount').val(sum);      
          $('.vat_amount').val(vat_amount);
          $('.grand_amount').val(total);
        }else{
          $('.etotal_amount').val(sum);
          $('.evat_amount').val(vat_amount);
          $('.egrand_amount').val(total);
        }
      }else if(vat_type == 'vat_ait'){
        vat = 8;               
        var vat_amount = Math.ceil((parseFloat(vat) * parseFloat(sum) )/ 100).toFixed(2);
        var total = Math.ceil(parseFloat(sum) + parseFloat(vat_amount)).toFixed(2);
        if (formType == 'new') {
          $('.total_amount').val(sum);      
          $('.vat_amount').val(vat_amount);
          $('.grand_amount').val(total);
        }else{
          $('.etotal_amount').val(sum);
          $('.evat_amount').val(vat_amount);
          $('.egrand_amount').val(total);
        }
      }else{
        var total = Math.ceil(parseFloat(sum)).toFixed(2);
        if (formType == 'new') {
          $('.total_amount').val(total);      
          $('.vat_amount').val(0);
          $('.grand_amount').val(total);
        }else{
          $('.etotal_amount').val(total);
          $('.evat_amount').val(0);
          $('.egrand_amount').val(total);
        }
      }
    }



      

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/bill/bill_create.blade.php ENDPATH**/ ?>