

<?php $__env->startSection('title','Work Order'); ?>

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
  input{
    line-height: 0px;
  }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-registered"></i> Work Order </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="#">Work Order</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php
  $cart = Session::get('requisition_cart');
  $master = Session::get('requisition_master_cart');
  $requisition = Session::get('requisition_edit_cart');
  $company_id = Auth::user()->company_id;  
  $total_amount = 0;
  $sale_price = 0;
  $total_discount = 0;
  if (isset($cart)) {
    $display = '';
    $edisplay = '';
    $checked = 'checked';
    $echecked = '';
    $sdisplay = 'd-none';
    $customer_id = '';
  }else{
    $display = 'd-none';
    if (isset($master)) {
      $edisplay = 'd-none';
      $echecked = 'checked';
      $checked = '';
      $sdisplay = '';
    }else{
      $edisplay = '';
      $checked = 'checked';
      $echecked = '';
      $sdisplay = 'd-none';
      $customer_id = '';
    }
  }
  ?>
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    <div class="content-background py-2 row d-flex">
      <div class="form_type_new <?php echo e($checked == 'checked'? "form-option-active":"form-option"); ?>" onclick="newf()">
        <input class="form-type" name="qut" type="radio" value="new" id="new"  <?php echo e($checked); ?>>
        <label class="form-check-label pl-1 font-weight-bold " for="new">  New Work Order</label>
      </div>
      <div class="form-option form_type_clear form-option" onclick="clearf()">
        <input class="form-type" name="qut" type="radio" value="clear" id="clear" >
        <label class="form-check-label pl-1 font-weight-bold " for="clear"> Clear All</label>
      </div>
      <div class="form-option form_type_edit <?php echo e($echecked == 'checked'? "form-option-active":"form-option"); ?>" onclick="editf()">
        <input class="form-type" name="qut" type="radio" value="edit" id="edit"  <?php echo e($echecked); ?>>
        <label class="form-check-label pl-1 font-weight-bold " for="edit">  Work Order Edit</label>
      </div>
      <div class="form-option form_type_delete form-option" onclick="deletef()">
        <input class="form-type" name="qut" type="radio" value="delete" id="delete" >
        <label class="form-check-label pl-1 font-weight-bold " for="delete">   Work Order Delete</label>
      </div>
    </div>

      
    <div class="content-background py-2 mt-2 row " id="type" >
      <div class="col-md-3">
        <div class="form-group mb-0" >
          <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
          <select name="type_id" id="product_type" class="form-control" required="true" >
            <option value="">Select Product Type  </option>
            <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?></option>                    
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                
          </select>
        </div>
      </div>      
      <div class="col-md-3">
        <div class="form-group d-none mb-0" id="category">
          <label for="category_result" class="font-weight-bold mb-0">Category : </label>
          <select name="category_id" id="category_result" class="form-control" required="true" ></select>
        </div> 
      </div>
      <div class="col-md-3 ">
        <div class="form-group d-none mb-0" id="sub_category">
          <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
          <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  ></select>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group d-none mb-0" id="brand">
          <label class="font-weight-bold mb-0" for="brand_result" >Brand : </label>              
          <select name="brand_id" id="brand_result" class="form-control" required="true"  ></select>              
        </div>
      </div>      
      <div class="col-md-12 mt-4  d-none result_show" >
        <form  action="" method="post" id="add_cart_submit" >
          <?php echo csrf_field(); ?>
          <input type="hidden" class="form-control edit_value" name="edit" value="" readonly="true"> 
          <table class="table table-hover table-striped table-responsive " id="all_product_display" >
            <thead class="font-weight-bold bg-primary text-center">              
              <th class="align-middle text-center" >ID</th>
              <th class="align-middle text-center"  style="width: 250px;" >Product</th>
              <th class="align-middle text-center" >Brand</th>
              <th class="align-middle text-center" >Qty</th>
              <th class="align-middle text-center" >Unit Price </br> With Discount</th>
              <th class="align-middle text-center" >Unit Discount</th>
              <th class="align-middle text-center" >Total Price</br> Without Discount</th>
              <th class="align-middle text-center" >Warranty</th>
            </thead>
            <tbody id="add_product_result_show"></tbody>
          </table> 
          <button type="button" class="btn btn-primary enter_btn  mb-3 float-right"  onclick="add_cartf()">Product Add</button>
          <button type="button" class="btn btn-danger mr-1 enter_btn  mb-3 float-right"  onclick="cancelf()">Cancel</button>
        </form> 
      </div>
    </div>

          
    <form  action="" method="post" id="edit_submit" class=" content-background py-2 row mt-2 product_edit_section d-none" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="col-md-12  ">                 
        <table class="table table-hover table-striped table-responsive" id="all_product_display" >
          <thead class="font-weight-bold bg-primary">                    
            <th class="align-middle text-center" >ID</th>
            <th class="align-middle text-center"  style="width: 250px;" >Product</th>
            <th class="align-middle text-center" >Brand</th>
            <th class="align-middle text-center" >Qty</th>
            <th class="align-middle text-center" >Unit Price <br>With Discount</th>
            <th class="align-middle text-center" >Discount</th>
            <th class="align-middle text-center" >Total Price <br> Without Discount</th>                  
            <th class="align-middle text-center" >Warranty</th>                  
          </thead>
          <tbody id="edit_product_result_show"></tbody>
        </table>                   
      </div>    
      <div class="col-md-12 text-right">
        <button type="button" class="btn btn-danger mr-1  btn-sm mb-3 "  onclick="cancelf()">Cancel</button>
        <button type="button" class="btn btn-primary update_btn btn-sm mb-3 "  onclick="update_cartf(id)" >Product Update</button>
      </div>    
    </form> 

    
    <form action="<?php echo e(route('requisition.requisition-submit')); ?>" method="post" id="requisition_submit" enctype="multipart/form-data" class="content-background py-2 mt-2 row <?php echo e($edisplay); ?> new_stock_section">
      <?php echo csrf_field(); ?>
      <div class="col-md-4">
        <div class="form-group ">
          <label for="req_non" class="  font-weight-bold mb-0">Work Order No:</label>
          <input type="text" name="req_no"  class="form-control" id="req_no" value="<?php echo e($req_no); ?>" readonly="true">          
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group ">
          <label for="customer_id" class=" font-weight-bold mb-0">Factory:</label>
          <select name="customer_id" id="customer_id" onchange="customerf(value)" class="form-control text-capitalize">
            <option value="">Select factory</option>
            <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->customer_id); ?>" class="text-capitalize" ><?php echo e(strtolower($data->company_name)); ?>, <?php echo e(strtolower($data->location)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="qut_no" class=" font-weight-bold mb-0">Quotation:</label>
          <select name="qut_no" id="qut_no" onchange="quotationf(value)" class="form-control qut_no">
            <option value="">Select Quotation</option>
          </select>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="work_order_no" class=" font-weight-bold mb-0">Work Order No:</label>
          <input type="text" name="work_order_no" value="" class="form-control work_order_no" id="work_order_no" placeholder="Work order number" >
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-group">
          <label for="work_order_image" class="  font-weight-bold mb-0">Work Order Document:</label>
          <input type="file" name="work_order_image" value="" class="form-control work_order_image" id="work_order_image" onchange="imagef()" >
          </div>
        </div>
      </div>      

      <div class="col-md-4">
        <div class="form-group">
          <label for="req_type" class=" font-weight-bold mb-0">Work Order Type:</label>
          <select name="requisition_type" class="form-control requisition_type " id="req_type" required="true" >
            <option value="">Select Work Order Type</option>
            <option value="work_order">Work Order</option>
            <option value="mail_confirmation">Mail Confirmation</option>                
            <option value="others">Others</option>               
          </select>
        </div>
      </div>      
      <div class="col-md-4">
        <div class="form-group">
          <label for="refer_by" class=" font-weight-bold mb-0">Refer By:</label>
          <select name="refer_by" class="form-control refer_by text-capitalize" id="refer_by" required="true" >
            <option value="">Select Employee</option>
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize" ><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->middle_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>      
      <div class="col-md-8">
        <div class="form-group">
          <label class=" font-weight-bold mb-0" for="purpose">Purpose:</label>
          <input type="text" name="purpose" value="" class="form-control purpose" id="purpose" autocomplete="off" placeholder="Requisition purpose">
        </div>
      </div>
      <div class="col-md-12">           
        <table class="table table-hover table-striped table-responsive" id="all_product_display" >
          <thead class="font-weight-bold bg-primary">              
            <th class="text-center align-middle" >ID</th>
            <th class="text-center align-middle"  style="width: 250px;" >Product</th>
            <th class="text-center align-middle" >Brand</th>
            <th class="text-center align-middle"  >Qty</th>
            <th class="text-center align-middle" >Unit Price <br> With Discount</th>
            <th class="text-center align-middle" >Discount</th>
            <th class="text-center align-middle" >Total Price <br> Without Discount</th>                
            <th class="text-center align-middle" >Warranty</th>                
            <th class="text-center align-middle" >Action</th>                
          </thead>
          <tbody id="cart_result">
            <?php if(isset($cart)): ?>
              <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $total_amount += str_replace(",","",$data['line_total']);
                  $total_discount += $data['total_discount'];
                ?>
                <tr class="hide_row<?php echo e($data['product_id']); ?> " > 
                  <td>
                    <span><?php echo e($data['product_id']); ?></span>
                  </td>
                  <td>
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                    <?php if( $data['category_name'] == 'Inverter'): ?>
                      <?php echo e($data['category_name']); ?><br>
                      Capacity: <?php echo e($data['sub_cat_name']); ?><br>
                    <?php else: ?>
                      <?php echo e($data['sub_cat_name']); ?> <br>
                    <?php endif; ?>
                    <?php if($data['name_type'] == 'Model'): ?>
                      Model: <?php echo e($data['product_name']); ?>

                    <?php elseif($data['name_type'] == 'Size'): ?>
                      Size: <?php echo e($data['product_name']); ?>

                    <?php elseif($data['name_type'] == 'Capacity'): ?>
                      Capacity: <?php echo e($data['product_name']); ?>

                    <?php else: ?>
                      <?php echo e($data['product_name']); ?>

                    <?php endif; ?>                         
                  </td>
                  <td>
                    <span><?php echo e($data['brand_name']); ?></span>                       
                  </td>
                  <td>
                    <input type="text" class="form-control text-right " name="qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                  </td>
                  <td>
                    <input type="text" class="form-control text-right " name="unit_price[]" value="<?php echo e($data['unit_price']); ?>" readonly="true" autocomplete="off" >
                  </td>
                  <td>
                    <input type="text" class="form-control text-right " name="discount[]" value="<?php echo e($data['discount']); ?> " readonly="true" autocomplete="off" >
                    <input type="hidden" class="total_discount " value="<?php echo e($data['total_discount']); ?> " readonly="true" autocomplete="off" >
                  </td>
                  <td>
                    <input type="text" name="line_total[]" value="<?php echo e($data['line_total']); ?>" class="form-control text-right line_total" readonly="true">
                  </td>                    
                  <td>
                    <input type="text" name="warranty[]" value="<?php echo e($data['warranty']); ?>" class="form-control warranty" readonly="true">
                  </td>                    
                  <td class="px-1">
                    <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('<?php echo e($data['product_id']); ?>')" ></i>
                    <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('<?php echo e($data['product_id']); ?>')" ></i>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
              <tr class="font-weight-bold text-center empty"><td colspan="9" >Product Empty!!!</td></tr>
            <?php endif; ?>
          </tbody>
          <tbody>
            <tr>
              <td colspan="6" class="text-right font-weight-bold py-0 ">Total Amount</td>
              <td class="text-left font-weight-bold py-0 ">
                <input type="text" name="total_amount"  value="<?php echo e(number_format($total_amount,2)); ?>" class="form-control total_amount text-right" readonly="true" >
              </td>
              <td colspan="2"></td>
            </tr>
            <tr>
              <td colspan="6" class="text-right font-weight-bold py-0 ">Total Discount</td>
              <td class="text-left font-weight-bold py-0 ">
                <input type="text" name="total_discount"  value="<?php echo e(number_format($total_discount,2)); ?>" class="form-control net_discount text-right" readonly="true" >
              </td>
              <td colspan="2"></td>
            </tr>
          </tbody>
        </table>             
      </div>                    
      <div class="col-12 bg-secondary">
        <button type="button" class="btn btn-primary enter_btn my-2 float-right"  onclick="submitf()">Submit</button>
      </div> 
    </form>

       
    <form action="<?php echo e(route('requisition.requisition-update')); ?>" method="post" class=" <?php echo e($sdisplay); ?>  edit_customer" id="requisition_update" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row mt-2 py-2 content-background">
        <div class="col-md-8">
          <div class="form-group">
            <label for="ecustomer_id" class="font-weight-bold mb-0">Factory:</label>
            <select name="ecustomer_id" id="ecustomer_id" class="form-control text-capitalize">
              <option value="">Select factory</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" class="text-capitalize"><?php echo e(strtolower($data->company_name)); ?>, <?php echo e(strtolower($data->location)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label for="requisition" class="font-weight-bold mb-0">Requisition:</label>
            <select name="requisition" id="requisition" class="form-control">
              <option value="" >Select requisition</option>
            </select>
          </div>
        </div>      
      </div>

      <?php if(isset($master)): ?>
        <div class="content-background mt-2 row py-2">
          <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
              <div class="form-group ">
                <label for="ereq_no" class="  font-weight-bold mb-0">Requisition No:</label>
                <input type="text" name="req_no"  class="form-control" id="ereq_no" value="<?php echo e($data['req_no']); ?>" readonly="true">          
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group ">
                <label for="eecustomer_id" class=" font-weight-bold mb-0">Factory:</label>
                <select name="customer_id" id="eecustomer_id" onchange="customerf(value)" class="form-control text-capitalize">
                  <option value="">Select factory</option>
                  <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($fac->customer_id); ?>" class="text-capitalize" <?php echo e($fac->customer_id == $data['customer_id']? 'selected':''); ?> ><?php echo e(strtolower($fac->company_name)); ?>, <?php echo e(strtolower($fac->location)); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label for="equt_no" class=" font-weight-bold mb-0">Quotation:</label>
                <select name="qut_no" id="equt_no" onchange="quotationf(value)" class="form-control qut_no">
                  <option value="<?php echo e(isset($data['qut_no'])? $data['qut_no']:''); ?>"><?php echo e(isset($data['qut_no'])? $data['qut_no']:'Select Quotation'); ?></option>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label for="ework_order_no" class=" font-weight-bold mb-0">Work Order No:</label>
                <input type="text" name="work_order_no" value="<?php echo e($data['work_order_no']); ?>" class="form-control work_order_no" id="ework_order_no" placeholder="Work order number" >
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label for="ework_order_image" class="  font-weight-bold mb-0">Work Order Document:</label>
                <input type="file" name="work_order_image" value="" class="form-control work_order_image" id="ework_order_image" onchange="imagef()" >
              </div>
            </div>      

            <div class="col-md-4">
              <div class="form-group">
                <label for="ereq_type" class=" font-weight-bold mb-0">Requisition Type:</label>
                <select name="requisition_type" class="form-control requisition_type " id="ereq_type" required="true" >
                  <option value="">Select Requisition Type</option>
                  <option value="work_order" <?php echo e(($data['requisition_type'] == 'work_order')? 'selected':''); ?> >Work Order</option>
                  <option value="mail_confirmation" <?php echo e(($data['requisition_type'] == 'mail_confirmation')? 'selected':''); ?> >Mail Confirmation</option>                
                  <option value="others" <?php echo e(($data['requisition_type'] == 'others')? 'selected':''); ?> >Others</option>               
                </select>
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group">
                <label for="erefer_by" class=" font-weight-bold mb-0">Refer By:</label>
                <select name="refer_by" class="form-control refer_by text-capitalize" id="erefer_by" required="true" >
                  <option value="">Select employee</option>
                  <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize" <?php echo e($employee->emp_id == $data['refer_by']? 'selected':''); ?> ><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->middle_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>
            
            <div class="col-md-8">
              <div class="form-group">
                <label class=" font-weight-bold mb-0" for="epurpose">Purpose:</label>
                <input type="text" name="purpose" value="<?php echo e($data['purpose']); ?>" class="form-control purpose" id="epurpose" autocomplete="off" placeholder="Requisition purpose">
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="col-md-12  edit_section <?php echo e($sdisplay); ?>">          
            <table class="table table-hover table-striped table-responsive" >
              <thead class="font-weight-bold text-center bg-primary">            
                <th class="text-center align-middle" >ID</th>
                <th class="text-center align-middle"  style="width: 250px;" >Product</th>
                <th class="text-center align-middle" >Brand</th>
                <th class="text-center align-middle"  >Qty</th>
                <th class="text-center align-middle" >Unit Price <br> With Discount</th>
                <th class="text-center align-middle" >Discount</th>
                <th class="text-center align-middle" >Total Price <br> Without Discount</th>                
                <th class="text-center align-middle" >Warranty</th>                
                <th class="text-center align-middle" >Action</th>                
              </thead>
              <tbody id="edit_cart_result">                   
                <?php $__currentLoopData = $requisition; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                    $total_amount += str_replace(",","",$product['line_total']);
                    $total_discount += str_replace(",","",$product['total_discount']);
                  ?>
                  <tr class="hide_row<?php echo e($product['product_id']); ?> ">  
                    <td>
                      <span><?php echo e($product['product_id']); ?></span>
                    </td>              
                    <td>                      
                      <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($product['product_id']); ?>" readonly="true"> 
                      <input type="hidden" class="form-control product_name<?php echo e($product['product_id']); ?>" name="product_name[]" value="<?php echo e($product['product_name']); ?>" readonly="true"> 
                      <input type="hidden" class="form-control brand_name<?php echo e($product['product_id']); ?>" name="brand_name[]" value="<?php echo e($product['brand_name']); ?>" readonly="true"> 
                      <input type="hidden" class="form-control brand_id<?php echo e($product['product_id']); ?>" name="brand_id[]" value="<?php echo e($product['brand_id']); ?>" readonly="true"> 

                      <?php if( $product['category_name'] == 'Inverter'): ?>
                        <?php echo e($product['category_name']); ?><br>
                        Capacity: <?php echo e($product['sub_cat_name']); ?><br>
                      <?php else: ?>
                        <?php echo e($product['sub_cat_name']); ?> <br>
                      <?php endif; ?>

                      <?php if($product['name_type'] == 'Model'): ?>
                        Model: <?php echo e($product['product_name']); ?>

                      <?php elseif($product['name_type'] == 'Size'): ?>
                        Size: <?php echo e($product['product_name']); ?>

                      <?php elseif($product['name_type'] == 'Capacity'): ?>
                        Capacity: <?php echo e($product['product_name']); ?>

                      <?php else: ?>
                        <?php echo e($product['product_name']); ?>

                      <?php endif; ?>                         
                    </td>
                    <td>
                      <span><?php echo e($product['brand_name']); ?></span>                       
                    </td>
                    <td>
                      <input type="text" class="form-control text-right" name="qty[]" value="<?php echo e($product['qty']); ?>" readonly="true" autocomplete="off" >
                    </td>
                    <td>
                      <input type="text" class="form-control text-right " name="unit_price[]" value="<?php echo e($product['unit_price']); ?>" readonly="true" autocomplete="off" >
                    </td>
                    <td>
                      <input type="text" class="form-control text-right " name="discount[]" value="<?php echo e($product['discount']); ?> " readonly="true" autocomplete="off" >
                      <input type="hidden" class="total_discount " value="<?php echo e($product['total_discount']); ?> " readonly="true" autocomplete="off" >
                    </td>
                    <td>
                      <input type="text" name="line_total[]" value="<?php echo e($product['line_total']); ?>" class="form-control line_total text-right" readonly="true">
                    </td>
                    <td>
                      <input type="text" name="warranty[]" value="<?php echo e($product['warranty']); ?>" class="form-control warranty" readonly="true">
                    </td>
                    <td class="px-1">
                      <i class="fa fa-edit btn btn-primary btn-sm mr-1 mb-1"  onclick="product_editf('<?php echo e($product['product_id']); ?>')" ></i>
                      <i class="fa fa-minus btn btn-danger btn-sm mr-1 mb-1" onclick="product_removef('<?php echo e($product['product_id']); ?>')" ></i>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                    
              </tbody>            
              <tfoot>
                <tr>
                  <td colspan="6" class="text-right font-weight-bold py-0 ">Total Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" name="total_amount"  value="<?php echo e(number_format($total_amount,2)); ?>" class="form-control etotal_amount text-right" readonly="true" >
                  </td>
                  <td colspan="2"></td>
                </tr>
                <tr>
                  <td colspan="6" class="text-right font-weight-bold py-0 ">Total Discount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" name="total_discount"  value="<?php echo e(number_format($total_discount,2)); ?>" class="form-control enet_discount text-right" readonly="true" >
                  </td>
                  <td colspan="2"></td>
                </tr>
              </tfoot>
            </table>             
          </div>
          <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($data['edit_status'] == 'open'): ?>
              <div class="col-12 bg-secondary ">
                <button type="button" class="btn btn-primary enter_btn my-2 float-right"  onclick="updatef()">Update</button>
              </div>
            <?php else: ?>  
              <div class="col-12 bg-secondary">
                <button type="button" class="btn btn-primary enter_btn my-2 float-right"  disabled="true">Update</button>
              </div>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>    
    </form>  

      
    <div class="py-2 content-background mt-2 d-none row delete_requisition_search">
      <div class="col-md-8">
        <div class="form-group">
          <label for="dcustomer_id" class="font-weight-bold mb-0">Factory:</label>
          <select name="" id="dcustomer_id" class="form-control text-capitalize">
            <option value="">Select factory</option>
            <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->customer_id); ?>" class="text-capitalize"><?php echo e(strtolower($data->company_name)); ?>, <?php echo e(strtolower($data->location )); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-4 d-none delete_requisition">
        <div class="form-group ">
          <label for="drequisition" class="font-weight-bold mb-0">Requisition:</label>
          <select name="" id="drequisition" class="form-control"></select>
        </div>
      </div>
    </div>        
     
    <form action="<?php echo e(route('requisition.requisition-delete-submit')); ?>" method="post" class="content-background py-2 row mt-2 d-none delete_form_section">
      <?php echo csrf_field(); ?>
      <div class="delete_result_show col-md-12"></div>
    </form>
    
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script>
    var token = $('#token').val();
    const formatToCurrency = amount => {
      return amount.toLocaleString();
    }; 
    jQuery(document).bind("keyup keydown", function(e){
      if(e.keyCode == 13){ 
        return false;
      }
    });
    
    
    /// product type on change fucntion
    $('#product_type').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();
      $('.search_btn').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('.category_sec').addClass('d-none');
      $('.product_search').addClass('d-none');
      $('#search_product').val('');
      $('#add_product_result_show').html('');
      if (id != '') {          
        $.ajax({
          type:'post',
          url:"<?php echo e(route('product.select_category')); ?>",
          data:{
            'type_id':id, '_token':token,
          },
          success:function(result){
            if (result == 0) {
              $('#category').addClass('d-none');
              $('#category_empty').removeClass('d-none');

            }else{
              $('#category_empty').addClass('d-none');
              $('#category').removeClass('d-none');
              $('#category_result').html(result);
            } 
          }
        });
      }else{
        $('#category').addClass('d-none');
        $('#category_empty').addClass('d-none');
      }
    });

    ///category on change function
  $('#category_result').change(function(){
    $('.result_show').addClass('d-none');
    $('.product_search').addClass('d-none');
    $('#brand').addClass('d-none');
    $('#brand_empty').addClass('d-none');
    $('#search_product').val('');
    $('#add_product_result_show').html('');
    var category_id = $('#category_result').val();
    $('.search_btn').addClass('d-none');
    $('.category_sec').addClass('d-none');
    if (category_id != null) {          
      $.ajax({
        type:'post',
        url:"<?php echo e(route('product.sub_category_select')); ?>",
        data:{
          'category_id':category_id, '_token':token,
        },
        success:function(result){
          if (result == 0) {
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').removeClass('d-none');
          }else{
            $('#sub_category_empty').addClass('d-none');
            $('#sub_category').removeClass('d-none');
            $('#sub_cat_result').html(result);
          }                
        }
      });
    }else{        
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
    }
  });


    /// subcategory on change function
  $('#sub_cat_result').change(function(){
    $('.result_show').addClass('d-none');
    var type_id = $('#product_type').val();
    var sub_cat_id = $('#sub_cat_result').val();
    var category_id = $('#category_result').val();
    $('.search_btn').addClass('d-none');
    if (sub_cat_id != null) {          
      $.ajax({
        type:'post',
        url:"<?php echo e(route('product.brand_select')); ?>",
        data:{
          'type_id':type_id, 'category_id':category_id, 'sub_cat_id':sub_cat_id, '_token':token,
        },
        success:function(result){  
          if (result == 0) {
            $('#brand').addClass('d-none');
            $('#brand_empty').removeClass('d-none');
          }else{
            $('#brand_empty').addClass('d-none');
            $('#brand').removeClass('d-none');
            $('#brand_result').html(result);
          }
        }
      });
    }else{
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
    }
  });


      //// brand on change function
  $('#brand_result').change(function(){
    $('.result_show').addClass('d-none');
    $('#add_product_result_show').html('');
    var sub_cat_id = $('#sub_cat_result').val();
    $('.search_btn').addClass('d-none');
    $('.category_sec').addClass('d-none');
    $('.product_search').addClass('d-none');
    $('#search_product').val('');
    if (sub_cat_id != null) {
      $('.category_sec').removeClass('d-none');
      var sub_category_id = $('#sub_cat_result').val();
      var brand_id = $('#brand_result').val();
      var check = $("input:radio[name=ss]:checked").val();  
      var edit = $("input:radio[name=qut]:checked").val(); 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.search-product')); ?>",
        data:{
          'sub_category_id':sub_category_id,'brand_id':brand_id, '_token':token,
        },
        success:function(result){ 
          console.log(result);
          $('#add_product_result_show').html(result);
          $('.result_show').removeClass('d-none');
          $('.enter_btn').removeClass('d-none');
          $('.edit_btn').addClass('d-none');
          $('.edit_value').val(edit);
          var sum = 0;
          $("input[class *= 'qty']").each(function() {
            var qty = $(this).val()              
            sum = Math.round(parseFloat(sum) + parseFloat(qty));
          });
          if (sum > 0) {
            $('.search_btn').removeClass('d-none').text('Update');
          }else{
            $('.search_btn').removeClass('d-none').text('Save');
          }
        }
      });           
    }else{        
      $('.category_sec').addClass('d-none');
    }
  });

      //all show chekbox function
  function all_showf() {
    //var brand = $('#brand_result').val();
    var sub_category_id = $('#sub_cat_result').val();
    var brand_id = $('#brand_result').val();
    $.ajax({
      type:'post',
      url:"<?php echo e(route('requisition.search-product')); ?>",
      data:{
        'sub_category_id':sub_category_id, 'brand_id':brand_id, '_token':token,
      },
      success:function(result){                 
        $('#add_product_result_show').html(result);
        $('.result_show').removeClass('d-none');
        $('.enter_btn').removeClass('d-none');
        $('.edit_btn').addClass('d-none');
        $('.product_search').addClass('d-none');
        $('#search_product').val('');                
        var sum = 0;
        $("input[class *= 'qty']").each(function() {
          var qty = $(this).val()              
          sum = Math.round(parseFloat(sum) + parseFloat(qty));
        });

        if (sum > 0) {
          $('.search_btn').removeClass('d-none').text('Update');
        }else{
          $('.search_btn').removeClass('d-none').text('Save');
        }
      }
    });     
  }



    //all show chekbox function
    function searchf() {
      $('#add_product_result_show').html('');
      $('.result_show').addClass('d-none');
      $('.product_search').removeClass('d-none');
    }


      /// product search function
    function search_productf() {
      var product = $('#search_product').val();
      var sub_cat_id = $('#sub_cat_result').val();
      var brand_id = $('#brand_result').val();
      if (product == '') {
        $('#add_product_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.enter_btn').addClass('d-none');          
      }else{
        $.ajax({
          type:'post',
          url:"<?php echo e(route('requisition.single-product-search')); ?>",
          data:{
            'product':product, 'brand_id':brand_id,'sub_cat_id':sub_cat_id, '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html(result);
            $('.result_show').removeClass('d-none');
            $('.enter_btn').removeClass('d-none');
            $('.edit_btn').addClass('d-none');
          }
        });
      }
    }



    // prduct add to cart function
  function add_cartf() {
    var sum = 0;
    var error = '';
    var result = '';
    $("input[class *='product_id']").each(function(){
      var id = $(this).val();
      var qty = $('.buy_qty'+id).val();
      sum +=qty;
      if (parseInt(qty)>0) {
        var price = $('.buy_price'+id).val().replace(/,/g , '');
        var name = $('.product_name'+id).val();
        if (parseFloat(price) == '' || parseFloat(price) == 0) {
          error = 'error';
          var txt = 'Fill up '+name+' unit price.';
          result +='\n'+txt;
        }
      }
    });

    if (sum == 0) {
      swal("Opps!!! You don't select any product.");
    }else if(error == 'error'){
      swal(result);
    }else{
      var form_type = $("input:radio[name=qut]:checked").val(); 
      var data = $('#add_cart_submit').serialize()+ "&form_type="+form_type;
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('requisition.product-add-cart')); ?>",
        success:function(result){
          var edit = $("input:radio[name=qut]:checked").val(); 
          if(edit == 'edit'){
            $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#edit_cart_result').append(result); 
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('.empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none'); 
            $('html, body').animate({
              scrollTop: $('#edit_cart_result').offset().top
            }, 500);
          }else{
            $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#cart_result').append(result);  
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none'); 
            $('.cart_section').removeClass('d-none'); 
            $('.empty').addClass('d-none');
            $('html, body').animate({
              scrollTop: $('#cart_result').offset().top
            }, 500);            
          }
          totalCalculation();
        }
      });
    }
  }

  // product cart update function
  function update_cartf(id) {
    var error = '';
    var result = '';
    var summ = 0;
    var edit = $("input:radio[name=qut]:checked").val();
    var qty = $('.buy_qty'+id).val();
    if ( parseFloat(qty) < 1 || qty == '') {
      error = 'error';
      var txt = 'Qty is required!';
      result +='\n'+txt;
    }
    var price = $('.buy_price'+id).val();
    if (parseFloat(price) == '' || parseFloat(price) == 0) {
      error = 'error';
      var txt = 'Unit price is required!';
      result +='\n'+txt;
    }
    if(error == 'error'){
      swal(result);
    }else{
      var data = $('#edit_submit').serialize()+ "&form_type="+edit;
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('requisition.product-cart-update')); ?>",
        success:function(result){
          $('html, body').animate({
            scrollTop: $('.hide_row'+id).offset().top
          }, 500);
          if (result == 0) {
            $('.hide_row'+id).remove();
          }else{
            $('.hide_row'+id).html(result);
          }
          $('.product_edit_section').addClass('d-none');
          $('#edit_product_result_show').html(''); 
          totalCalculation();         
        }
      });
    }
  }

  /// product edit funcstin
  function product_editf(id) {
    var form_type = $("input:radio[name=qut]:checked").val();
    $.ajax({
      type:'post',
      url:"<?php echo e(route('requisition.product-edit')); ?>",
      data:{
        'product_id':id,'form_type':form_type, '_token':token,
      },
      success:function(result){
        $('.product_edit_section').removeClass('d-none');
        $('#edit_product_result_show').html(result);
        $('.update_btn').attr("id",id);
        $('html, body').animate({
          scrollTop: $('#edit_product_result_show').offset().top
        }, 500);
      }
    });
  }


  /// product edit funcstin
  function product_removef(id) {
    var form_type = $("input:radio[name=qut]:checked").val();
    if (form_type == 'edit') {
      var req_no = $('#ereq_no').val();  
    }else{
      var req_no = $('#req_no').val();  
    } 
    $.ajax({
      type:'post',
      url:"<?php echo e(route('requisition.product-remove')); ?>",
      data:{
        'product_id':id,'form_type':form_type, 'req_no':req_no, '_token':token,
      },
      success:function(result){  
        if (result == 0) {
          swal('Product remove fail. Bill already created.');
        } else {     
          $('.hide_row'+id).remove();
          totalCalculation();
        } 
      }
    });
  }


  /// cancel funciton
  function cancelf() {
    $('#sub_category').addClass('d-none');
    $('#sub_category_empty').addClass('d-none');
    $('#brand').addClass('d-none');
    $('#brand_empty').addClass('d-none'); 
    $('#category').addClass('d-none');
    $('#category_empty').addClass('d-none');  
    $('#product_type').val('');  
    $('.category_sec').addClass('d-none'); 
    $('.result_show').addClass('d-none'); 
    $('#add_product_result_show').html('');
    $('.product_edit_section').addClass('d-none');
    $('#edit_product_result_show').html('');
  }


 


  /// buy price function
  function buy_qtyf(id) {    
    var qty = $('.buy_qty'+id).val();
    var price = $('.buy_price'+id).val().replace(/,/g , '');
    var discount = $('.discount'+id).val().replace(/,/g , '');
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
    if (qty.match(exp)) {
      swal('Opps!!! You Enter Invalid Quentity.');
      $('.buy_qty'+id).val(0);
      $('.line_total'+id).val(0);      
    }else{
      if (qty == '') {
        qty = 0;
      }
      if (price == '') {
        price = 0;
      }
      if (discount == '') {
        discount = 0;
      }
      var line_total = (parseFloat(qty) * (parseFloat(price) - parseFloat(discount)));
      $('.line_total'+id).val(formatToCurrency(parseFloat(line_total)));
    }    
  }


    /// sell price function
  function buy_pricef(id) {
    var price = $('.buy_price'+id).val().replace(/,/g , '');
    var qty = $('.buy_qty'+id).val();
    var discount = $('.discount'+id).val().replace(/,/g , '');
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;    
    if (price.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.');        
      $('.line_total'+id).val(0);
      $('.buy_price'+id).val(0);
    }else{
      if (price == '') {
        price = 0;
      }
      if (qty == '') {
        qty = 0;
      }
      if (discount == '') {
        discount = 0;
      }
      var line_total = (parseFloat(qty) * (parseFloat(price) - parseFloat(discount)));
      $('.line_total'+id).val(formatToCurrency(parseFloat(line_total)));                
    }
    var price = parseFloat(price).toFixed(2);
    $('.buy_price'+id).val(formatToCurrency(parseFloat(price)));      
  }
    /// discount price function
  function discountf(id) {
    var price = $('.buy_price'+id).val().replace(/,/g , '');
    var qty = $('.buy_qty'+id).val();
    var discount = $('.discount'+id).val().replace(/,/g , '');
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;    
    if (discount.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.'); 
      $('.discount'+id).val(0);
      var line_total = (parseFloat(qty) * parseFloat(price));
      $('.line_total'+id).val(formatToCurrency(parseFloat(line_total))); 
    }else{
      if (price == '') {
        price = 0;
      }
      if (qty == '') {
        qty = 0;
      }
      if (discount == '') {
        discount = 0;
      }
      var line_total = (parseFloat(qty) * (parseFloat(price) - parseFloat(discount)));
      $('.line_total'+id).val(formatToCurrency(parseFloat(line_total)));                
    }    
  }

    /// form submit function function
    function submitf() {  
      var customer_id = $('#customer_id').val();
      var work_order_no = $('#work_order_no').val();
      var work_order_image = $('#work_order_image').val();
      var requisition_type = $('#req_type').val();
      var refer_by = $('#refer_by').val();
      var purpose = $('#purpose').val();
      var total_amount = $('.total_amount').val();
      var msg = '';
      if (customer_id == '') {
        msg += 'Factory is required!\n'; 
      }
      if (work_order_no == '') {
        msg += 'Work order no is required!\n'; 
      }
      if (work_order_image == '') {
        msg += 'Work order document is required!\n'; 
      }
      if (requisition_type == '') {
        msg += 'Requisition type is required!\n'; 
      }
      if (refer_by == '') {
        msg += 'Refer by is required!\n'; 
      }      
      if (purpose == '') {
        msg += 'Purpose is required!\n'; 
      }
      if (total_amount == '' || total_amount == 0) {
        msg += 'Product is required!\n'; 
      }


      if(msg.length){
        swal({
          title: "Field is required!",
          text: msg,
          icon: "error",
          button: "Okay!",
        });
        return false;
      }else{
        $('#loader').removeClass('d-none');
        $('#requisition_submit').submit();
      }  
            
    }


    /// form udpate function function
    function updatef() {  
      var customer_id = $('#eecustomer_id').val();
      var work_order_no = $('#ework_order_no').val();
      var requisition_type = $('#ereq_type').val();
      var refer_by = $('#erefer_by').val();
      var purpose = $('#epurpose').val();
      var total_amount = $('.etotal_amount').val();
      var msg = '';
      if (customer_id == '') {
        msg += 'Factory is required!\n'; 
      }
      if (work_order_no == '') {
        msg += 'Work order no is required!\n'; 
      }
      
      if (requisition_type == '') {
        msg += 'Requisition type is required!\n'; 
      }
      if (refer_by == '') {
        msg += 'Refer by is required!\n'; 
      }      
      if (purpose == '') {
        msg += 'Purpose is required!\n'; 
      }
      if (total_amount == '' || total_amount == 0) {
        msg += 'Product is required!\n'; 
      }

      if(msg.length){
        swal({
          title: "Field is required!",
          text: msg,
          icon: "error",
          button: "Okay!",
        });
        return false;
      }else{
        $('#loader').removeClass('d-none');
        $('#requisition_update').submit();
      }  
            
    }



    /// edit stock function
    function editf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.cart_section').addClass('d-none');
          $('#cart_result').html('');
          $('.product_edit_section').addClass('d-none');
          $('#category').addClass('d-none');
          $('#category_empty').addClass('d-none');
          $('#sub_category').addClass('d-none');
          $('#sub_category_empty').addClass('d-none');
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
          $('.category_sec').addClass('d-none');
          $('#edit_product_result_show').html('');
          $('#type').addClass('d-none');
          $('#product_type').val('');
          $('.edit_customer').removeClass('d-none');
          $('.new_stock_section').addClass('d-none');
          $('.delete_requisition_search').addClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('.delete_requisition').addClass('d-none');
          $('#dcustomer_id').val('');
          $('.form-type').prop('checked', false);
          $('#edit').prop('checked', true);

          $('.form_type_new').removeClass('form-option-active').addClass('form-option');
          $('.form_type_clear').removeClass('form-option-active').addClass('form-option');
          $('.form_type_edit').addClass('form-option-active').removeClass('form-option');
          $('.form_type_delete').removeClass('form-option-active').addClass('form-option');
        }
      });
      
    }

        /// edit stock function
    function deletef() {
      $('.edit_section').addClass('d-none').html('');
      $('.edit_customer').addClass('d-none');
      $('#type').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.new_stock_section').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.delete_requisition_search').removeClass('d-none');
      $('.edit_master_section').addClass('d-none');
      $('.edit_requisition').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.cart_section').removeClass('d-none'); 
      $('#all_product_display').html(''); 
      $('.form-type').prop('checked', false);
      $('#delete').prop('checked', true);

      $('.form_type_new').removeClass('form-option-active').addClass('form-option');
      $('.form_type_clear').removeClass('form-option-active').addClass('form-option');
      $('.form_type_edit').removeClass('form-option-active').addClass('form-option');
      $('.form_type_delete').addClass('form-option-active').removeClass('form-option');

      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          console.log(result);
        }
      });

    }


    /// edit stock function
    function newf() { 
      $('.new_stock_section').removeClass('d-none');
      $('.edit_section').addClass('d-none').html('');
      $('.edit_customer').addClass('d-none');
      $('.edit_requisition').addClass('d-none');
      $('.delete_requisition').addClass('d-none');
      $('#ecustomer_id').val('');
      $('#dcustomer_id').val('');
      $('.delete_requisition_search').addClass('d-none');
      $('.edit_master_section').addClass('d-none');
      $('.delete_form_section').addClass('d-none');
      $('.delete_result_show').html('');
      $('#type').removeClass('d-none');
      $('.form-type').prop('checked', false);
      $('#new').prop('checked', true);

      $('.form_type_new').addClass('form-option-active').removeClass('form-option');
      $('.form_type_clear').removeClass('form-option-active').addClass('form-option');
      $('.form_type_edit').removeClass('form-option-active').addClass('form-option');
      $('.form_type_delete').removeClass('form-option-active').addClass('form-option');
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          console.log(result);
        }
      });
    }



    //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.new_stock_section').addClass('d-none');
          $('.edit_stock_section').addClass('d-none');
          $('.result_show').addClass('d-none');
          $('#customer_id').val('');
          $('.edit_section').addClass('d-none').html('');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('.cart_section').addClass('d-none');
          $('#cart_result').html('');
          $('.product_edit_section').addClass('d-none');
          $('#category').addClass('d-none');
          $('#category_empty').addClass('d-none');
          $('#sub_category').addClass('d-none');
          $('#sub_category_empty').addClass('d-none');
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
          $('.category_sec').addClass('d-none');
          $('.edit_customer').addClass('d-none');
          $('.edit_requisition').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_requisition_search').addClass('d-none');
          $('#edit_product_result_show').html('');
          $('#type').addClass('d-none');
          $('#product_type').val('');
          $('#ecustomer_id').val('');
          $('.delete_requisition').addClass('d-none');
          $('#dcustomer_id').val('');
          $('.form-type').prop('checked', false);
          $('#clear').prop('checked', true);

          $('.form_type_new').removeClass('form-option-active').addClass('form-option');
          $('.form_type_clear').addClass('form-option-active').removeClass('form-option');
          $('.form_type_edit').removeClass('form-option-active').addClass('form-option');
          $('.form_type_delete').removeClass('form-option-active').addClass('form-option');
          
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
      $('#edit_supplier').val('');
      $('.invoicee').addClass('d-none');
    }




    //// edit customer onchange funciton
    $('#ecustomer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.requisition-select')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#requisition').html(result);
          $('.edit_requisition').removeClass('d-none');

        }
      })
    });

        //// edit customer onchange funciton
    $('#dcustomer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.requisition-select')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#drequisition').html(result);
          $('.delete_requisition').removeClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');  
        }
      })
    });

    /// requisition on change function
    $('#requisition').change(function(){
      var requisition = $(this).val();
      var customer_id = $('#ecustomer_id').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('requisition.requisition-product')); ?>",
        data:{
          'customer_id':customer_id, 'req_no':requisition, '_token':token,
        },
          success:function(result){
            //console.log(result);
            if (result == 1) {
              window.location.href = "<?php echo e(route('requisition.create')); ?>";
            }

          }
      })
    });

        /// requisition on change function
    $('#drequisition').change(function(){
      var requisition = $(this).val();
      var customer_id = $('#dcustomer_id').val();
      if (requisition.length) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('requisition.requisition-delete')); ?>",
          data:{
            'customer_id':customer_id, 'req_no':requisition, '_token':token,
          },
          success:function(result){
            $('.delete_form_section').removeClass('d-none');
            $('.delete_result_show').html(result);
          }
        });
      }else{
        $('.delete_form_section').addClass('d-none');
        $('.delete_result_show').html('');
      }
    });



    ///customer function
    function customerf(customer_id) {        
      $.ajax({
        type:"post",
        url:"<?php echo e(route('requisition.quotation-select')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#qut_no').html(result);
          if ($('#edit').is(':checked')) {
            $('#edit_qut_no').html(result);
          }
        }
      });
    }


    /// quotation select function
    function quotationf(qut_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('requisition.quotation-product')); ?>",
        data:{
          'qut_no':qut_no, '_token':token,
        },
        success:function(result){
          $('#add_product_result_show').html(result);
          $('.result_show').removeClass('d-none');
          $('.enter_btn').removeClass('d-none');
          $('html, body').animate({
            scrollTop: $('#add_cart_submit').offset().top
          }, 500);
        }
      });
    }


    // requisition delete function
    function reqdeletef(params) {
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
          $('.delete_form_section').submit();
          return true;
        } else {
          return false;
        }
      }); 
    }

    // total calculation function call in add cart, edit cart and remove product functin
    function totalCalculation(){
      var form_type = $("input:radio[name=qut]:checked").val(); 
      let netTotal = 0;
      let netDiscount = 0;
      $("input[class *='line_total']").each(function(){
        var line_total = $(this).val().replace(/,/g , '');
        netTotal = (parseFloat(netTotal) + parseFloat(line_total));
      }); 
      $("input[class *='total_discount']").each(function(){
        var total_discount = $(this).val().replace(/,/g , '');
        netDiscount = (parseFloat(netDiscount) + parseFloat(total_discount));
      }); 
      if('edit' == form_type){
        $('.etotal_amount').val(formatToCurrency(parseFloat(netTotal)));   
        $('.enet_discount').val(formatToCurrency(parseFloat(netDiscount))); 
      }else{
        $('.total_amount').val(formatToCurrency(parseFloat(netTotal)));   
        $('.net_discount').val(formatToCurrency(parseFloat(netDiscount))); 
      }      
    }

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/requisition/requisition_create.blade.php ENDPATH**/ ?>