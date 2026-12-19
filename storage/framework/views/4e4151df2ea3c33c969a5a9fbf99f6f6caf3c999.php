
<?php $__env->startSection('title','Foreign Purchase'); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-shopping-cart"></i> Foreign Purchase </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="#">Foreign Purchase</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php 
    $cart = Session::get('foreign_purchase_cart'); 
    $serial_cart = Session::get('foreign_purchase_serial_cart');
    $eserial_cart = Session::get('eforeign_purchase_serial_cart');
    $edit_stock_cart = Session::get('eforeign_purchase_cart');
    $currency_rate = Session::get('currency_rate');
    $edit_purchase_master = Session::get('eforeign_purchase_master_cart');   

    if (isset($cart)) {
      $display = '';
      $line_total = 0;
      foreach ($cart as $key => $value) {
        $line_total += $value['line_total'];
      }
      $new_check = 'checked';
      $tdisplay = '';
      $edit_check = '';
      $edisplay = 'd-none';
      $edit_sr = '';
    }else{
      $line_total = 0;      
      if (isset($edit_stock_cart)) {
        $edit_check = 'checked';
        $new_check = '';
        $tdisplay = '';
        $edisplay = '';
        $edit_sr = 'edit';
        $display = 'd-none';
      }else{
        $edit_check = '';
        $new_check = 'checked';
        $tdisplay = '';
        $edisplay = 'd-none';
        $edit_sr = '';
        $line_total = 0;
        $display = '';
      }
    } 
    
  ?>
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background py-3" >
      <div class="col-md-2">
        <div class="form-group mb-0 <?php echo e($new_check == 'checked'? "radio-active":"radio-inactive"); ?> form_type_new" onclick="new_stockf()"  >
          <input class="custom_form-check-input" name="stock" type="radio" value="new" id="new" <?php echo e($new_check); ?>>
          <label class="form-check-label font-weight-bold " for="new"> New Purchase</label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_clear" onclick="clearf()" >
          <input class="custom_form-check-input" name="stock" type="radio" value="clear" id="clear" >
          <label class="form-check-label font-weight-bold " for="clear">Clear ALL</label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group mb-0 <?php echo e($edit_check == 'checked'? "radio-active":"radio-inactive"); ?> form_type_edit" onclick="edit_stockf()" >
            <input class="custom_form-check-input" name="stock" type="radio" value="edit" id="edit" <?php echo e($edit_check); ?>>
            <label class="form-check-label font-weight-bold " for="edit">Purchase Edit</label>
        </div>
      </div>      

      <div class="col-md-2">
        <div class="form-group mb-0 radio-inactive form_type_delete" onclick="delete_stockf()">
          <input class="custom_form-check-input" name="stock" type="radio" value="delete" id="delete" >
          <label class="form-check-label font-weight-bold " for="delete">Purchase Delete</label>
        </div>
      </div>      
    </div>


    
    <div class="content-background <?php echo e($tdisplay); ?> row mt-2 new_stock_section" id="productSection">
      <div class="col-md-3">
        <div class="form-group">
          <label for="product_type" class="font-weight-bold mb-0">Product Type: </label>
          <select name="type_id" id="product_type" class="form-control" required="true" >
            <option value="">Select Product Type  </option>                    
              <?php $__currentLoopData = $product_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
          </select>
        </div>
      </div>
        
      <div class="col-md-3">
        <div class="form-group d-none" id="category">
          <label for="category_result" class="font-weight-bold mb-0">Category: </label>
            <select name="category_id" id="category_result" class="form-control" required="true" ></select>
        </div> 
      </div>

      <div class="col-md-3">
        <div class="form-group d-none  " id="sub_category">
          <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category: </label>
          <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  ></select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group d-none " id="brand">
          <label class="font-weight-bold mb-0" for="brand_result">Brand: </label>                
          <select name="brand_id" id="brand_result" class="form-control" required="true"  ></select>
        </div>
      </div>

      <form method="post" class="col-md-12" id="product_select">
        <?php echo csrf_field(); ?>
        <div class="text-center d-none result_show">
          <table class="table table-hover text-white table-striped border-secondary table-responsive-md table-responsive-sm  mb-0" id="all_product_display" >
            <thead class="font-weight-bold content-bg-header">              
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Brand</th>
              <th class="align-middle" style="width: 90px;">Qty</th>
              <th class="align-middle" style="width: 100px;">Unit Price</th>  
              <th class="align-middle" style="width: 100px;" >Unit Price <br>(BDT)</th>
              <th class="align-middle" style="width: 100px;" >Unit Freight <br> Cost</th>                
              <th class="align-middle" style="width: 110px;" >Total Price</th>
              <th class="align-middle" style="width: 120px;" >Location</th>
              <th class="align-middle" style="width: 70px;" >Serial</th>
            </thead>
            <tbody id="add_product_result_show"></tbody>
          </table>
          <button type="button" class="btn btn-blue enter_btn  mb-3 float-right"  onclick="add_cartf()">Product Add</button>
          <button type="button" class="btn btn-blue edit_btn d-none  mb-3 float-right"  onclick="cart_updatef()">Update</button>
          <button type="button" class="btn btn-red mr-1 edit_btn d-none  mb-3 float-right"  onclick="cancel_updatef()">Cancel</button>
        </div>
      </form>  
    </div> 


       
    <form action="<?php echo e(route('purchase.foreign-store')); ?>" class="content-background row mt-2 py-2 <?php echo e($display); ?>" method="post" id="newForm" enctype="multipart/form-data" >
      <?php echo csrf_field(); ?>
      <div class="col-md-3">                  
        <div class="form-group">
          <label for="lot_no" class="font-weight-bold mb-0">Lot No: </label>          
          <div class="input-group mb-2 mr-sm-2">
            <div class="input-group-prepend">
              <div class="input-group-text px-0 py-1">
                <select name="investment_type" class="investment_type py-1 border-0 my-0" id="investment_type" onchange="investmentf(value)" >
                  <option value="solver">Solver</option>
                  <option value="investment">Investment</option>
                </select>
              </div>
            </div>
            <input type="text" name="lot_no" id="lot_no" class="form-control px-1" readonly="true" value="Lot-<?php echo e($lot_no); ?>"  autocomplete="off" >
          </div> 
        </div>                  
      </div>

      <div class="col-md-3">                  
        <div class="form-group">
          <label for="purchase_type" class="font-weight-bold mb-0">Purchase Type: </label>
          <select name="purchase_type" id="purchase_type" onblur="supplier_invoice_check()" class="form-control purchase_type" >
            <option value="foreign" selected="true">Foreign Purchase</option>
          </select>
        </div>                  
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="supplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
          <select name="supplier_type_id" id="supplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)" >
            <option value="">Select Supplier Type</option>
            <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?> </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="supplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
          <select name="supplier_category_id" id="supplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
            <option value="">Select Supplier Category</option>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="supplier" class="font-weight-bold mb-0">Supplier: </label>
          <select name="supplier_id" id="supplier" onblur="supplier_invoice_check()" class="form-control text-capitalize" >
            <option value="">Select Supplier</option>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="supplier_invoice" class="font-weight-bold mb-0">Supplier Invoice/PI No: </label>
            <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="supplier_invoice" onblur="supplier_invoice_check()" placeholder="Enter supplier invoice no" autocomplete="off" >
        </div>
      </div>

      <div class="col-md-3 ">
        <div class="form-group">
          <label for="invoice_date" class="font-weight-bold mb-0">Supplier Invoice Date: </label>
          <input type="text" name="supplier_invoice_date" id="invoice_date"   class="date form-control" value="<?php echo e(date('d-m-Y')); ?>" placeholder="dd-mm-yyyy" autocomplete="off" >
        </div>
      </div>

      <div class="col-md-3 d-none">
        <div class="form-group">
          <label for="requisition_type" class="font-weight-bold mb-0">Requisition From: </label>
          <select name="requisition_type" class="form-control" id="requisition_type" onchange="requisition_typef(value)" >
            
            <option value="mobile_app">Requisition From Mobile App</option>
            
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="stock_in_date" class="font-weight-bold mb-0">Stock In Date: </label>
          <input type="text"  class="date form-control" name="stock_in_date" value="<?php echo e(date('d-m-Y')); ?>" placeholder="dd-mm-yyyy" >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="invoice" class="font-weight-bold mb-0">Purchase Document: </label>
          <input type="file"  class="invoice form-control" id="invoice" name="invoice"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="purchase_by" class="font-weight-bold mb-0">Purchase By: </label>
          <select name="purchase_by" id="purchase_by" class="form-control purchase_by">
            <option value="">Select Employee</option>
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>"><?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="lc_no" class="font-weight-bold mb-0">LC No: </label>          
          <input type="text" name="lc_no" id="lc_no" value=""  placeholder="LC No" class="form-control" autocomplete="off"  >          
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="freight_cost" class=" font-weight-bold mb-0">Freight Cost: </label>
          <input type="text" name="freight_cost" value="" id="freight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
        </div>
      </div>


      <div class="col-md-3">
        <div class="form-group ">
          <label for="currency" class=" font-weight-bold mb-0">Currency: </label>
          <select name="currency" id="currency" class="form-control">
            <option value="">Select Currency</option>
            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($country->id); ?>"><?php echo e($country->currency); ?> <?php echo e($country->currency_symbol); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="currency_rate" class=" font-weight-bold mb-0">Currency Rate BDT: </label>
          <input type="text" name="currency_rate" id="currency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="<?php echo e($currency_rate); ?>" class="form-control" autocomplete="off"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="cfsupplier_type_id" class="font-weight-bold mb-0">C & F Agent Supplier Type: </label>
          <select name="cfsupplier_type_id" id="cfsupplier_type_id" class="form-control text-capitalize" onchange="cfsupplierTypef(value)" >
            <option value="">Select Supplier Type</option>
            <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?> </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="cfsupplier_category_id" class="font-weight-bold mb-0">C & F Agent Supplier Category: </label>
          <select name="cfsupplier_category_id" id="cfsupplier_category_id" class="form-control text-capitalize" onchange="cfsupplierCategoryf(value)" >
            <option value="">Select Supplier Category</option>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="cf_agent" class="font-weight-bold mb-0">C & F Agent Supplier: </label>
          <select name="cf_agent" id="cf_agent" class="form-control text-capitalize" >
            <option value="">Select Supplier</option>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="cf_invoice_no" class=" font-weight-bold mb-0">C & F Agent Invoice No: </label>
          <input type="text" name="cf_invoice_no" id="cf_invoice_no" placeholder="C & F agent invoice no"  class="form-control" autocomplete="off"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group ">
          <label for="cf_invoice_date" class=" font-weight-bold mb-0">C & F Agent Invoice Date: </label>
          <input type="text" name="cf_invoice_date" id="cf_invoice_date" placeholder="C & F agent invoice date"  class="form-control date" autocomplete="off"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="cf_invoice" class="font-weight-bold mb-0">C & F Agent Document: </label>
          <input type="file"  class="cf_invoice form-control" id="cf_invoice" name="cf_invoice"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="payment_type" class="font-weight-bold mb-0">Payment Type: </label>
          <select name="payment_type" class="form-control" id="payment_type" onchange="payment_typef(value)" >
            <option value="">Select Payment Type</option>
            <option value="cash">Cash Payment</option>
            <option value="credit">Credit Payment</option>
          </select>
        </div>
      </div>

      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="requisition_no" class="font-weight-bold mb-0">Requisition No: </label>
          <select name="requisition_no" class="form-control" id="requisition_no" onchange="requisition(value)">
            <option value="">Select Requisition</option>
          </select>
        </div>
      </div>
      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="requisitionAmount" class="mb-0">Requisition Amount:</label> 
          <input type="text" class="form-control text-right" id="requisitionAmount" readonly value="0">
        </div>
      </div>
      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="requisitionPaidAmount" class="mb-0">Paid Amount:</label> 
          <input type="text" class="form-control text-right" id="requisitionPaidAmount" readonly value="0">
        </div>
      </div>
      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="requisitionPurchaseAmount" class="mb-0">Previous Purchase Amount:</label> 
          <input type="text" class="form-control text-right" id="requisitionPurchaseAmount" readonly value="0">
        </div>
      </div>
      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="extraPayment" class="mb-0">Extra Payment Amount:</label> 
          <input type="number" name="extra_payment" class="form-control text-right" id="extraPayment" value="0">
        </div>
      </div>
      <div class="col-md-3 d-none requisition-area">
        <div class="form-group">
          <label for="returnAmount" class="mb-0">Return Amount:</label> 
          <input type="text" name="return_amount" class="form-control text-right" id="returnAmount" value="0">
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          <label for="note" class="font-weight-bold mb-0">Note: </label>
          <input type="text"  class="note form-control" id="note" name="note" value=""  placeholder="Purchase note.." >
        </div>
      </div>
      
      <div class="col-md-12">
        <table class="table table-striped table-hover">
          <thead class="content-bg-header text-center font-weight-bold">
            <th class="align-middle" >Product</th>
            <th class="align-middle" >Brand</th>
            <th class="align-middle" style="width: 90px;" >Qty</th>
            <th class="align-middle" style="width: 100px;" >Unit Price</th>  
            <th class="align-middle" style="width: 100px;" >Unit Price <br>(BDT)</th>
            <th class="align-middle" style="width: 100px;" >Unit Freight <br> Cost</th>               
            <th class="align-middle" style="width: 110px;" >Total Price</th>
            <th class="align-middle" style="width: 115px;" >Action</th>
          </thead>
          <thead id="cart_result">                  
            <?php if(isset($cart)): ?>
              <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>                    
                <tr class="edit_row<?php echo e($data['product_id']); ?>" id="<?php echo e($data['product_id']); ?>"  >
                  <td>
                    <input type="hidden" value="<?php echo e($data['product_id']); ?>" class="cart_product" name="product_id[]">
                    <?php if($data['category_name'] == 'Inverter'): ?>
                      <?php echo e($data['category_name']); ?><br>                          
                      Capacity: <?php echo e($data['sub_cat_name']); ?><br>                          
                    <?php else: ?>
                      <?php echo e($data['sub_cat_name']); ?><br>
                    <?php endif; ?>

                    <?php if($data['name_type'] == 'Model'): ?>
                      Model: <?php echo e($data['product_name']); ?>

                    <?php elseif($data['name_type'] == 'Size'): ?>
                      Size: <?php echo e($data['product_name']); ?>

                    <?php elseif($data['name_type'] == 'Capacity'): ?>
                      Capacity: <?php echo e($data['product_name']); ?>

                    <?php elseif($data['sub_cat_name'] !=$data['product_name']): ?>
                      <?php echo e($data['product_name']); ?>

                    <?php endif; ?>  
                  </td>
                  <td>
                    <input type="hidden" value="<?php echo e($data['brand_id']); ?>" name="brand_id[]" >
                    <input type="hidden" value="<?php echo e($data['brand_name']); ?>" name="brand_name[]" >
                    <?php echo e($data['brand_name']); ?>

                  </td>
                  <td class="px-1" > 
                    <input type="text" value="<?php echo e($data['qty']); ?>" class="form-control text-right px-1"  name="qty[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <input type="text" value="<?php echo e($data['buy_price']); ?>" class="form-control text-right px-1" name="buy_price[]" readonly="true" >
                  </td>
                  <td class="px-1 ">
                    <input type="text" class="form-control text-right px-1 " readonly="true" value="<?php echo e($data['buy_price_bdt']); ?>" name="buy_price_bdt[]" > 
                  </td>

                  <td class="px-1 ">
                    <input type="text" class="form-control text-right px-1 "  readonly="true" value="<?php echo e($data['unit_freight_cost']); ?>" name="unit_freight_cost[]" > 
                  </td>                      

                  <td class="px-1" > 
                    <input type="text" value="<?php echo e($data['line_total']); ?>" class="form-control text-right px-1 purchase_amount" name="line_total[]" readonly="true" >
                  </td>
                  <td class="px-1" >
                    <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('<?php echo e($data['product_id']); ?>')" >SL</button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('<?php echo e($data['product_id']); ?>')" ><i class="fa fa-map-marker" ></i></button>
                    <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('<?php echo e($data['product_id']); ?>')" ><i class="fa fa-edit" ></i></button>

                    <!-- product serial modal -->
                    <div class="modal fade text-dark" id="serial_show<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle<?php echo e($data['product_id']); ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="serialModalCenterTitle<?php echo e($data['product_id']); ?>">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body col-8 offset-2"
                            >
                            <?php $__currentLoopData = $serial_cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey=> $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <?php if($product['product_id'] == $data['product_id']): ?>
                                <input type="text" value="<?php echo e($product['product_sl']); ?>" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                <input type="hidden" value="<?php echo e($product['product_id']); ?>" class="form-control" name="product_sl_id[]">
                                
                                <input type="hidden" value="<?php echo e($product['qty_sl']); ?>" name="qty_sl[]">
                                <input type="hidden" value="<?php echo e($product['serial_type']); ?>" name="serial_type[]">
                              <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- location modal -->
                    <div class="modal fade text-dark" id="location_show<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle<?php echo e($data['product_id']); ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="lcaModalCenterTitle<?php echo e($data['product_id']); ?>">Product Serial</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body row"
                            >
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Warehouse:</label>
                                <input type="text" value="<?php echo e($data['house_name']); ?>" class="form-control" name="house_name[]" readonly="true" >
                                <input type="hidden" value="<?php echo e($data['house_no']); ?>" name="house_no[]" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Room:</label>
                                <input type="text" value="<?php echo e($data['room_no']); ?>" class="form-control" name="room_no[]" readonly="true" >
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="" class="font-weight-bold" >Rack:</label>
                                <input type="text" value="<?php echo e($data['rack_no']); ?>" class="form-control" name="rack_no[]" readonly="true" > 
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>              
            <?php else: ?>
              <tr class="font-weight-bold text-center empty" >
                <td colspan="9">Product Empty!!!</td>
              </tr>
            <?php endif; ?>
          </thead>
          <tr class="font-weight-bold" >
            <td colspan="6" class="text-right pr-1 for" >Total Amount:</td>
            <td class="px-1">
              <input type="text" class="form-control total_amount text-right px-1" name="total_amount" value="<?php echo e($line_total); ?>" id="total_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
            </td>
            <td></td>
          </tr>

          <tr class="font-weight-bold" >
            <td colspan="6" class="text-right pr-1 for" >Paid Amount:</td>
            <td class="px-1">
              <input type="text" name="paid_amount" id="paid_amount"  placeholder="paid amount" onClick="this.select();" class="form-control paid_amount text-right px-1" value="0" autocomplete="off" >
            </td>
            <td></td>
          </tr>

          <tr class="font-weight-bold" >
            <td colspan="6" class="text-right pr-1 for" >Due Amount:</td>
            <td class="px-1">
              <input type="text" name="due_amount" id="due_amount"  placeholder="due amount" value="0" class="due_amount form-control text-right px-1" readonly="true" >
            </td>
            <td></td>
          </tr>
        </table>              
      </div>

      <div class="col-md-12 text-right ">
        <div class="bg-secondary p-2 px-2 d-block" >
          <a href="<?php echo e(route('product.cart_reset')); ?>"  class="btn btn-red save_cancel">Cancel</a>
          <button type="submit" class="btn btn-blue save_btn">Submit</button>
        </div>
      </div>
    </form>
       


      
    <form action="<?php echo e(route('purchase.foreign-update')); ?>" class="<?php echo e($edisplay); ?> py-2" id="edit_stock_section" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row content-background my-3 py-2">
        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="edit_supplier_type" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="edit_supplier_type" id="edit_supplier_type" class="form-control text-capitalize" onchange="invoiceSupplierTypef(value)" >
              <option value="">Select Supplier Type</option>
              <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?> </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>              
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="edit_supplier_category" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="edit_supplier_category" id="edit_supplier_category" class="form-control text-capitalize" onchange="invoiceSupplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="edit_supplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="edit_supplier" id="edit_supplier" class="form-control text-capitalize" onchange="invoiceSupplierf(value)" >
              <option value="">Select Supplier</option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="edit_lot_no" class="font-weight-bold mb-0">Purchase Lot No: </label>
            <select name="edit_lot_no" id="edit_lot_no" class="form-control text-capitalize" onchange="invoicef(value)" >
              <option value="">Select Lot No</option>
            </select>
          </div>
        </div>
      </div>

      <div class="row content-background <?php echo e($edisplay); ?>" id="edit_invoice_result">
        <?php if(isset($edit_purchase_master)): ?>
          <?php $__currentLoopData = $edit_purchase_master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $master): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
            <?php
            $company_id = Auth::user()->company_id;
              $supplier = App\Model\Supplier::where('company_id', $company_id)->where('supplier_id', $master['supplier_id'])->first();
              $supplier_categories = App\Model\Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $supplier->type_id)->get();
              $suppliers = App\Model\Supplier::where('company_id', $company_id)->where('category_id', $supplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
              $cfsupplier = App\Model\Supplier::where('company_id', $company_id)->where('supplier_id', $master['cf_agent'])->first();
              $cfsupplier_categories = App\Model\Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $cfsupplier->type_id)->get();
              $cfsuppliers = App\Model\Supplier::where('company_id', $company_id)->where('category_id', $cfsupplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
            ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="col-md-3">                  
            <div class="form-group">
              <label for="elot_no" class="font-weight-bold mb-0">Lot No: </label>
              <input type="text" name="lot_no" id="elot_no" class="form-control" readonly="true" value="<?php echo e($master['lot_no']); ?>" >
            </div>                  
          </div>

          <div class="col-md-3">                  
            <div class="form-group">
              <label for="epurchase_type" class="font-weight-bold mb-0">Purchase Type: </label>
              <select name="purchase_type" id="epurchase_type" onblur="edit_supplier_invoice_check()" class="form-control epurchase_type" >
                <option value="foreign"selected="true" >Foreign Purchase</option>
              </select>
            </div>                  
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="esupplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
              <select name="supplier_type_id" id="esupplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)" >
                <option value="">Select Supplier Type</option>
                <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($type->type_id); ?>" <?php echo e($type->type_id == $supplier->type_id? 'selected':''); ?> ><?php echo e($type->type_name); ?> </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>            
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="esupplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
              <select name="supplier_category_id" id="esupplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
                <option value="">Select Supplier Category</option>
                <?php $__currentLoopData = $supplier_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$categorys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>{
                  <option value="<?php echo e($categorys->category_id); ?>" <?php echo e($categorys->category_id == $supplier->category_id? 'selected':''); ?> > <?php echo e($categorys->category_name); ?> </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="esupplier" class="font-weight-bold mb-0">Supplier: </label>
              <select name="supplier_id" id="esupplier" onblur="edit_supplier_invoice_check()" class="form-control text-capitalize" >
                <option value="">Select Supplier</option>
                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> {
                  <option value="<?php echo e($value->supplier_id); ?>" class="text-capitalize" <?php echo e($value->supplier_id == $supplier->supplier_id? 'selected':''); ?> ><?php echo e(strtolower($value->company_name)); ?> (<?php echo e(strtolower($value->address)); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="esupplier_invoice" class="font-weight-bold mb-0">Supplier Invoice/PI No: </label>
                <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="esupplier_invoice" onblur="edit_supplier_invoice_check()" value="<?php echo e($master['supplier_invoice']); ?>"  placeholder="Enter supplier invoice no" autocomplete="off" >
            </div>
          </div>

          <div class="col-md-3 ">
            <div class="form-group">
              <label for="einvoice_date" class="font-weight-bold mb-0">Supplier Invoice Date: </label>
              <input type="text" name="supplier_invoice_date" id="einvoice_date"   class="date form-control" value="<?php echo e(date('d-m-Y', strtotime($master['supplier_invoice_date']))); ?>" placeholder="dd-mm-yyyy" autocomplete="off" >
            </div>
          </div>

          <div class="col-md-3 d-none">
            <div class="form-group">
              <label for="erequisition_type" class="font-weight-bold mb-0">Requisition From: </label>
              <select name="requisition_type" class="form-control" id="erequisition_type" onchange="requisition_typef(value)" >
                
                <option value="mobile_app" <?php echo e($master['requisition_type'] == "mobile_app"? 'selected':''); ?>>Requisition From Mobile App</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="estock_in_date" class="font-weight-bold mb-0">Stock In Date: </label>
              <input type="text"  class="date form-control" name="stock_in_date" id="estock_in_date" value="<?php echo e(date('d-m-Y', strtotime($master['in_stock_date']))); ?>" placeholder="dd-mm-yyyy" >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="einvoice" class="font-weight-bold mb-0">Invoice Picture: </label>
              <input type="file"  class="einvoice form-control" id="einvoice" name="invoice"  >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="epurchase_by" class="font-weight-bold mb-0">Purchase By: </label>
              <select name="purchase_by" id="epurchase_by" class="form-control epurchase_by">
                <option value="">Select Employee</option>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>{
                  <option value="<?php echo e($employee->emp_id); ?>" <?php echo e($employee->emp_id == $master['purchase_by']? 'selected':''); ?>  ><?php echo e($employee->first_name); ?>  <?php echo e($employee->last_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="elc_no" class="font-weight-bold mb-0">LC No: </label>          
              <input type="text" name="lc_no" id="elc_no" value="<?php echo e($master['lc_no']); ?>"  placeholder="LC No" class="form-control" autocomplete="off"  >          
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="efreight_cost" class=" font-weight-bold mb-0">Freight Cost: </label>
              <input type="text" name="freight_cost" value="<?php echo e($master['freight_cost']); ?>" id="efreight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
            </div>
          </div>


          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecurrency" class=" font-weight-bold mb-0">Currency: </label>
              <select name="currency" id="ecurrency" class="form-control">
                <option value="">Select Currency</option>
                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($country->id); ?>" <?php echo e($country->id == $master['currency']? 'selected':''); ?>><?php echo e($country->currency); ?> <?php echo e($country->currency_symbol); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>             
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecurrency_rate" class=" font-weight-bold mb-0">Currency Rate BDT: </label>
              <input type="text" name="currency_rate" id="ecurrency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="<?php echo e($master['currency_rate_bdt']); ?>" class="form-control" autocomplete="off"  >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecfsupplier_type_id" class="font-weight-bold mb-0">C & F Agent Supplier Type: </label>
              <select name="cfsupplier_type_id" id="ecfsupplier_type_id" class="form-control text-capitalize" onchange="cfsupplierTypef(value)" >
                <option value="">Select Supplier Type</option>';
                <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>{
                  <option value="<?php echo e($type->type_id); ?>" <?php echo e($type->type_id == $cfsupplier->type_id? 'selected':''); ?> ><?php echo e($type->type_name); ?> </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>             
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecfsupplier_category_id" class="font-weight-bold mb-0">C & F Agent Supplier Category: </label>
              <select name="cfsupplier_category_id" id="ecfsupplier_category_id" class="form-control text-capitalize" onchange="cfsupplierCategoryf(value)" >
                <option value="">Select Supplier Category</option>
                <?php $__currentLoopData = $cfsupplier_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$categorys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($categorys->category_id); ?>" <?php echo e($categorys->category_id == $cfsupplier->category_id? 'selected':''); ?>><?php echo e($categorys->category_name); ?> </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecf_agent" class="font-weight-bold mb-0">C & F Agent Supplier: </label>
              <select name="cf_agent" id="ecf_agent" class="form-control text-capitalize" >
                <option value="">Select Supplier</option>
                <?php $__currentLoopData = $cfsuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($value->supplier_id); ?>" class="text-capitalize" <?php echo e($value->supplier_id == $master['cf_agent']? 'selected':''); ?>><?php echo e(strtolower($value->company_name)); ?> (<?php echo e(strtolower($value->address)); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecf_invoice_no" class=" font-weight-bold mb-0">C & F Agent Invoice No: </label>
              <input type="text" name="cf_invoice_no" id="ecf_invoice_no" value="<?php echo e($master['cf_invoice_no']); ?>" placeholder="C & F agent invoice no"  class="form-control" autocomplete="off"  >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group ">
              <label for="ecf_invoice_date" class=" font-weight-bold mb-0">C & F Agent Invoice Date: </label>
              <input type="text" name="cf_invoice_date" id="ecf_invoice_date" value="<?php echo e(date('d-m-Y', strtotime($master['cf_invoice_date']))); ?>" placeholder="C & F agent invoice date"  class="form-control date" autocomplete="off"  >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="ecf_invoice" class="font-weight-bold mb-0">C & F Agent Document: </label>
              <input type="file"  class="ecf_invoice form-control" id="ecf_invoice" name="cf_invoice"  >
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="epayment_type" class="font-weight-bold mb-0">Payment Type: </label>
              <select name="payment_type" class="form-control" id="epayment_type" onchange="payment_typef(value)" >
                <option value="">Select Payment Type</option>
                <option value="cash" <?php echo e($master['payment_type'] == "cash"? 'selected':''); ?>>Cash Payment</option>
                <option value="credit" <?php echo e($master['payment_type'] == "credit"? 'selected':''); ?>>Credit Payment</option>
              </select>
            </div>
          </div>
    
          <div class="col-md-3 erequisition-area <?php echo e(isset($master['req_no'])? '':'d-none'); ?>">
            <div class="form-group">
              <label for="erequisition_no" class="font-weight-bold mb-0">Requisition No: </label>
              <select name="requisition_no" class="form-control" id="erequisition_no" onchange="requisition(value)" >
                <option value="">Select Requisition</option>
                <?php
                  $requisitions = App\Model\Archive_cash_requisition_master::where('company_id', Auth::user()->company_id)->where('status',0)->latest()->get();
                  $purRequ = App\Model\Archive_cash_requisition_master::where('company_id',$company_id)->where('req_id',$master['req_no'])->first();
                  $purchase_amount = App\Model\Purchase_master::where('company_id',$company_id)->where('lot_no','!=',$lot_no)->where('req_no',$master['req_no'])->sum('paid_amount');
                  $requisitionPurchaseAmount = $purchase_amount;
                  $requisitionPaidAmount = $purRequ->paid_amount;
                  if($purRequ->over_payment_approve){
                    $isApproved = true;
                    $requisitionAmount = $purRequ->net_amount - $master->over_payment;              
                  }else{
                    $isApproved = false;
                    $requisitionAmount = $purRequ->net_amount;
                  }
                ?>   
                <option value="<?php echo e($master['req_no']); ?>" selected="true" ><?php echo e($master['req_no']); ?></option>
                <?php $__currentLoopData = $requisitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                  <option value="<?php echo e($value->req_no); ?>"><?php echo e($value->req_no); ?> (<?php echo e(strtoupper($value->factory->company_name)); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
              </select>
            </div>
          </div>
          <div class="col-md-3 <?php echo e(isset($master['req_no'])? '':'d-none'); ?> requisition-area">
            <div class="form-group">
              <label for="erequisitionAmount" class="mb-0">Requisition Amount:</label> 
              <input type="text" class="form-control text-right" id="erequisitionAmount" readonly value="<?php echo e($requisitionAmount); ?>">
            </div>
          </div>
          <div class="col-md-3 <?php echo e(isset($master['req_no'])? '':'d-none'); ?> requisition-area">
            <div class="form-group">
              <label for="erequisitionPaidAmount" class="mb-0">Paid Amount:</label> 
              <input type="text" class="form-control text-right" id="erequisitionPaidAmount" readonly value="<?php echo e($requisitionPaidAmount); ?>">
            </div>
          </div>
          <div class="col-md-3 <?php echo e(isset($master['req_no'])? '':'d-none'); ?> requisition-area">
            <div class="form-group">
              <label for="erequisitionPurchaseAmount" class="mb-0">Previous Purchase Amount:</label> 
              <input type="text" class="form-control text-right" id="erequisitionPurchaseAmount" readonly value="<?php echo e($requisitionPurchaseAmount); ?>">
            </div>
          </div>
          <div class="col-md-3 <?php echo e(isset($master['req_no'])? '':'d-none'); ?> requisition-area">
            <div class="form-group">
              <label for="eextraPayment" class="mb-0">Extra Payment Amount:</label> 
              <input type="number" name="extra_payment" class="form-control text-right" id="eextraPayment" value="<?php echo e($master['over_payment']); ?>" <?php echo e(($isApproved == true? 'readonly':'')); ?>>
            </div>
          </div>
          <div class="col-md-3 <?php echo e(isset($master['req_no'])? '':'d-none'); ?> requisition-area">
            <div class="form-group">
              <label for="ereturnAmount" class="mb-0">Return Amount:</label> 
              <input type="text" name="return_amount" class="form-control text-right" id="ereturnAmount" value="<?php echo e($master['return_amount']); ?>" <?php echo e(($isApproved == true? 'readonly':'')); ?>>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label for="enote" class="font-weight-bold mb-0">Note: </label>
              <input type="text"  class="enote form-control" id="enote" name="note" value="<?php echo e($master['note']); ?>"  placeholder="Purchase note.." >
            </div>
          </div>
          
          <div class="col-md-12">
            <table class="table table-striped table-hover">
              <thead class="content-bg-header text-center font-weight-bold">
                <th class="align-middle" >Product</th>
                <th class="align-middle" >Brand</th>
                <th class="align-middle" style="width: 90px;">Qty</th>
                <th class="align-middle" style="width: 100px;">Unit Price</th>  
                <th class="align-middle" style="width: 100px;" >Unit Price <br>(BDT)</th>
                <th class="align-middle" style="width: 100px;" >Unit Freight <br> Cost</th>                
                <th class="align-middle" style="width: 110px;" >Total Price</th>
                <th class="align-middle" style="width: 115px;" >Action</th>
              </thead>
              <thead id="edit_cart_result">
                <?php $__currentLoopData = $edit_stock_cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
                  <tr class="edit_row<?php echo e($data['product_id']); ?>"  >
                    <td>
                      <input type="hidden" value="<?php echo e($data['product_id']); ?>" class="cart_product" name="product_id[]">
                      <?php if($data['category_name'] == 'Inverter'): ?>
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

                      <?php elseif($data['sub_cat_name'] != $data['product_name']): ?>
                        <?php echo e($data['product_name']); ?>

                      <?php endif; ?>                      
                    </td>
                    <td>
                      <input type="hidden" value="<?php echo e($data['brand_id']); ?>" name="brand_id[]" >
                      <input type="hidden" value="<?php echo e($data['brand_name']); ?>" name="brand_name[]" >
                      <?php echo e($data['brand_name']); ?>

                    </td>
                    <td class="px-1" > 
                      <input type="text" value="<?php echo e($data['qty']); ?>" class="form-control text-right px-1"  name="qty[]" readonly="true" >
                    </td>
                    <td class="px-1" >
                      <input type="text" value="<?php echo e($data['buy_price']); ?>" class="form-control text-right px-1" name="buy_price[]" readonly="true" >
                    </td>
                    <td class="px-1 ">
                      <input type="text" class="form-control text-right px-1 " readonly="true" value="<?php echo e($data['buy_price_bdt']); ?>" name="buy_price_bdt[]" > 
                    </td>

                    <td class="px-1 ">
                      <input type="text" class="form-control text-right px-1 "  readonly="true" value="<?php echo e($data['unit_freight_cost']); ?>" name="unit_freight_cost[]" > 
                    </td>                          

                    <td class="px-1" > 
                      <input type="text" value="<?php echo e($data['line_total']); ?>" class="form-control text-right px-1 purchase_amount" name="line_total[]" readonly="true" >
                    </td>
                    <td class="px-1" >
                      <button type="button" class="btn btn-sm btn-blue" onclick="serial_showf('<?php echo e($data['product_id']); ?>')" >SL</button>
                      <button type="button" class="btn btn-sm btn-blue" onclick="location_showf('<?php echo e($data['product_id']); ?>')" ><i class="fa fa-map-marker" ></i></button>
                      <button type="button" class="btn btn-sm btn-blue" onclick="edit_productf('<?php echo e($data['product_id']); ?>')" ><i class="fa fa-edit" ></i></button>

                      <!-- product serial modal -->
                      <div class="modal fade text-dark" id="serial_show<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="serialModalCenterTitle<?php echo e($data['product_id']); ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="serialModalCenterTitle<?php echo e($data['product_id']); ?>">Product Serial</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body col-8 offset-2">
                              <?php $__currentLoopData = $eserial_cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey=> $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($product['product_id'] == $data['product_id']): ?>
                                  <input type="text" value="<?php echo e($product['product_sl']); ?>" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                  <input type="hidden" value="<?php echo e($product['product_id']); ?>" class="form-control" name="product_sl_id[]">
                                  
                                  <input type="hidden" value="<?php echo e($product['qty_sl']); ?>" name="qty_sl[]">
                                  <input type="hidden" value="<?php echo e($product['serial_type']); ?>" name="serial_type[]">
                                <?php endif; ?>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                          
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- location modal -->
                      <div class="modal fade text-dark" id="location_show<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="lcaModalCenterTitle<?php echo e($data['product_id']); ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="lcaModalCenterTitle<?php echo e($data['product_id']); ?>">Product Serial</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body row">
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="" class="font-weight-bold" >Warehouse:</label>
                                  <input type="text" value="<?php echo e($data['house_name']); ?>" class="form-control" name="house_name[]" readonly="true" >
                                  <input type="hidden" value="<?php echo e($data['house_no']); ?>" name="house_no[]" >
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="" class="font-weight-bold" >Room:</label>
                                  <input type="text" value="<?php echo e($data['room_no']); ?>" class="form-control" name="room_no[]" readonly="true" >
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="" class="font-weight-bold" >Rack:</label>
                                  <input type="text" value="<?php echo e($data['rack_no']); ?>" class="form-control" name="rack_no[]" readonly="true" > 
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>

                  <?php
                    $line_total += $data['line_total'];
                  ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </thead>
              <tr class="font-weight-bold" >
                <td colspan="6" class="text-right pr-1 for" >Total Amount:</td>
                <td class="px-1" >
                  <input type="text" class="form-control etotal_amount text-right px-1" name="total_amount" value="<?php echo e($line_total); ?>" id="etotal_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
                </td>
                <td></td>
              </tr>

              <tr class="font-weight-bold" >
                <td colspan="6" class="text-right pr-1 for" >Paid Amount:</td>
                <td class="px-1">
                  <input type="text" name="paid_amount" id="epaid_amount"  placeholder="paid amount" onClick="this.select();" onkeyup="paid_amountef(value)" class="form-control epaid_amount text-right px-1" value="0" autocomplete="off" >
                </td>
                <td></td>
              </tr>

              <tr class="font-weight-bold" >
                <td colspan="6" class="text-right pr-1 for" >Due Amount:</td>
                <td class="px-1">
                  <input type="text" name="due_amount" id="edue_amount"  placeholder="due amount" value="<?php echo e($line_total); ?>" class="edue_amount form-control text-right px-1" readonly="true" >
                </td>
                <td></td>
              </tr>
            </table>              
          </div>

          <div class="col-md-12 text-right pb-2">
            <div class="bg-secondary p-2 px-2 d-block" >
              <a href="/product/cart_reset"  class="btn btn-red save_cancel mr-2">Cancel</a>  
              <?php $__currentLoopData = $edit_purchase_master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $master): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>        
                <?php if($master['edit_status'] == 'open'): ?> 
                  <button type="submit" class="btn btn-blue pr_update_btn">Purchase Update</button>
                <?php else: ?>
                  <span class="btn btn-blue pr_update_btn" disabled="true">Purchase Update</span>
                <?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </form>        
      

      
      
    <form action="<?php echo e(route('purchase.foreign-delete')); ?>" class="d-none py-2" id="delete_stock_section" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row content-background my-3 py-2">
        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="delete_supplier_type" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="delete_supplier_type" id="delete_supplier_type" class="form-control text-capitalize" onchange="invoiceSupplierTypef(value)" >
              <option value="">Select Supplier Type</option>
              <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?> </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>              
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="delete_supplier_category" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="delete_supplier_category" id="delete_supplier_category" class="form-control text-capitalize" onchange="invoiceSupplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="delete_supplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="delete_supplier" id="delete_supplier" class="form-control text-capitalize" onchange="invoiceSupplierf(value)" >
              <option value="">Select Supplier</option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label for="delete_lot_no" class="font-weight-bold mb-0">Purchase Lot No: </label>
            <select name="delete_lot_no" id="delete_lot_no" class="form-control text-capitalize" onchange="invoicef(value)" >
              <option value="">Select Lot No</option>
            </select>
          </div>
        </div>
      </div>
      <div class="row content-background " id="delete_invoice_result">
    </form>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    jQuery(document).bind("keyup keydown", function(e){
      if(e.keyCode == 13){ 
        return false;
      }
    });

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    }); 

    var token = $('#token').val();



    /* Supplier Invoice Check */
    function supplier_invoice_check() {
      var supplier_invoice = $('#supplier_invoice').val();
      var purchase_type = $('#purchase_type').val();
      var supplier = $('#supplier').val();
      // console.log(supplier);
      if (purchase_type.length && supplier.length && supplier_invoice.length) {
          $.ajax({
            type: 'post',
            url: "<?php echo e(route('purchase.supplier-invoice-check')); ?>",
            data: {
              '_token': token,
              'supplier_invoice': supplier_invoice,
              'purchase_type': purchase_type,
              'supplier': supplier,
            },
            success:function (result) {
              if (result == 0) {
                $('.save_btn').attr("disabled", true);
                $('.save_btn').addClass("btn-danger");
                swal({
                  title: "This purchase is already saved",
                  icon: "warning",
                });
              } else {
                $('.save_btn').attr("disabled", false);
                $('.save_btn').removeClass('btn-danger');
                $('.save_btn').addClass('btn-primary');
                // $('.save_btn').show();
              }
            }
          });
      }
    }


    /* Edit Supplier Invoice Check */
    function edit_supplier_invoice_check() {
      var supplier_invoice = $('#esupplier_invoice').val();
      var purchase_type = $('#epurchase_type').val();
      var supplier = $('#esupplier').val();
      var lot_no = $('#elot_no').val();
      // console.log(supplier);
      if (purchase_type.length && supplier.length && supplier_invoice.length) {
          $.ajax({
            type: 'post',
            url: "<?php echo e(route('purchase.edit-supplier-invoice-check')); ?>",
            data: {
              '_token': token,
              'supplier_invoice': supplier_invoice,
              'purchase_type': purchase_type,
              'supplier': supplier,
              'lot_no': lot_no,
            },
            success:function (result) {
              if (result == 0) {
                $('.pr_update_btn').attr("disabled", true);
                $('.pr_update_btn').addClass("btn-danger");
                swal({
                  title: "This purchase is already saved",
                  icon: "warning",
                });
              } else {
                $('.pr_update_btn').attr("disabled", false);
                $('.pr_update_btn').removeClass('btn-danger');
                $('.pr_update_btn').addClass('btn-primary');
                // $('.pr_update_btn').show();
              }
            }
          });
      }
    }



    // supplier type function
    function supplierTypef(type_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (type_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.supplier-category')); ?>",
          data:{
            'type_id':type_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#esupplier_category_id').html(result);
              $('#esupplier').html('');
            }else{
              $('#supplier_category_id').html(result);
              $('#supplier').html('');              
            }
          }
        });
      }else{
        $('#supplier_category_id').html('');
        $('#supplier').html('');   
        $('#esupplier_category_id').html(result);
        $('#esupplier').html('');       
      }
    } 


    // supplier category function
    function supplierCategoryf(category_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (category_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.category-supplier')); ?>",
          data:{
            'category_id':category_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#esupplier').html(result);
            }else{
              $('#supplier').html(result);
            }
             
          }
        });
      }else{
        $('#supplier').html('');
        $('#esupplier').html(result);          
      }
    } 

    // cf supplier type function
    function cfsupplierTypef(type_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (type_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.supplier-category')); ?>",
          data:{
            'type_id':type_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#ecfsupplier_category_id').html(result);
              $('#ecf_agent').html('');
            }else{
              $('#cfsupplier_category_id').html(result);
              $('#cf_agent').html('');              
            }
          }
        });
      }else{
        $('#cfsupplier_category_id').html('');
        $('#cf_agent').html('');   
        $('#ecfsupplier_category_id').html(result);
        $('#ecf_agent').html('');       
      }
    } 


    // cf supplier category function
    function cfsupplierCategoryf(category_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (category_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.category-supplier')); ?>",
          data:{
            'category_id':category_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#ecf_agent').html(result);
            }else{
              $('#cf_agent').html(result);
            }             
          }
        });
      }else{
        $('#cf_agent').html('');
        $('#ecf_agent').html(result);          
      }
    } 


         // supplier type function
    function invoiceSupplierTypef(type_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      $('#edit_invoice_result').addClass('d-none').html('');
      if (type_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.supplier-category')); ?>",
          data:{
            'type_id':type_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#edit_supplier_category').html(result);
              $('#edit_supplier').html('');
              $('#edit_lot_no').html('');
            }else{
              $('#delete_supplier_category').html(result);
              $('#delete_supplier').html('');
              $('#delete_lot_no').html('');
            }            
          }
        });
      }else{
        $('#edit_supplier_category').html('');
        $('#edit_supplier').html('');
        $('#edit_lot_no').html(''); 
        $('#delete_supplier_category').html('');
        $('#delete_supplier').html('');
        $('#delete_lot_no').html('');         
      }
    } 


    // supplier category function
    function invoiceSupplierCategoryf(category_id) {
      var formType = $("input:radio[name=stock]:checked").val();
      $('#edit_invoice_result').addClass('d-none').html('');
      if (category_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('supplier.category-supplier')); ?>",
          data:{
            'category_id':category_id, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#edit_supplier').html(result);
              $('#edit_lot_no').html('');
            }else{
              $('#delete_supplier').html(result);
              $('#delete_lot_no').html('');
            } 
          }
        });
      }else{
        $('#edit_supplier').html('');
        $('#edit_lot_no').html(''); 
        $('#delete_supplier').html('');
        $('#delete_lot_no').html('');           
      }
    }  

        // supplier type function
    function invoiceSupplierf(supplier_id) {
      $('#edit_invoice_result').addClass('d-none').html('');
      var formType = $("input:radio[name=stock]:checked").val();
      if (supplier_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.lot-no-searcch')); ?>",
          data:{
            'supplier_id':supplier_id, 'purchase_type': 'foreign', '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#edit_lot_no').html(result);
            }else{
              $('#delete_lot_no').html(result);
            } 
          }
        });
      }else{
        $('#edit_lot_no').html(''); 
        $('#delete_lot_no').html('');          
      }
    } 


    // supplier category function
    function invoicef(lot_no) {    
      var formType = $("input:radio[name=stock]:checked").val();
      if (lot_no.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-invoice-product-details')); ?>",
          data:{
            'lot_no':lot_no, 'form_type':formType, '_token':token,
          },
          success:function(result){
            if (formType == 'edit') {
              $('#edit_invoice_result').removeClass('d-none').html(result);
              $('#productSection').removeClass('d-none');
            }else{
              $('#delete_invoice_result').removeClass('d-none').html(result);  
            }
            $('.date').datepicker({ 
              format: 'dd-mm-yyyy'
            }); 
          }
        });
      }else{
        $('#edit_invoice_result').addClass('d-none').html('');
        $('#delete_invoice_result').addClass('d-none').html('');
        $('#productSection').addClass('d-none');          
      }
    }  



    // requisition type function
    // function requisition_typef(requisition_type) {
    //   var formType = $("input:radio[name=stock]:checked").val();
    //   $.ajax({
    //     type:'post',
    //     url:"<?php echo e(route('purchase.requisition-type')); ?>",
    //     data:{
    //       'requisition_type':requisition_type, '_token':token,
    //     },
    //     success:function(result){  
    //       if (formType == 'edit') {
    //         $('#erequisition_no').html(result);
    //       }else{        
    //         $('#requisition_no').html(result);
    //       }
    //     }
    //   });
    // }


    // payment type function
    function payment_typef(type) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (type == 'cash') {        
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.requisition-type')); ?>",
          data:{
            'requisition_type':'mobile_app', '_token':token,
          },
          success:function(result){  
            if (formType == 'edit') {
              $('.erequisition-area').removeClass('d-none');
              $('#erequisition_no').html(result);
              $('#erequisitionAmount').val(0);
              $('#erequisitionPaidAmount').val(0);
              $('#erequisitionPurchaseAmount').val(0);
              $('#eextraPayment').val(0);
              $('#ereturnAmount').val(0);
              var total = $('.etotal_amount').val();
              $('.epaid_amount').val(0);
              $('.edue_amount').val(total);
            }else{    
              $('.requisition-area').removeClass('d-none');    
              $('#requisition_no').html(result);
              $('#requisitionAmount').val(0);
              $('#requisitionPaidAmount').val(0);
              $('#requisitionPurchaseAmount').val(0);
              $('#extraPayment').val(0);
              $('#returnAmount').val(0);
              var total = $('.total_amount').val();
              $('.paid_amount').val(0);
              $('.due_amount').val(total);
            }
          }
        });
      }else{
        if (formType == 'edit') {
          var option = '<option value="">Requisition Not Required</option>';
          $('.erequisition-area').addClass('d-none');
          $('#erequisition_no').html(option);
          $('#erequisitionAmount').val(0);
          $('#erequisitionPaidAmount').val(0);
          $('#erequisitionPurchaseAmount').val(0);
          $('#eextraPayment').val(0);
          $('#ereturnAmount').val(0);
          var total = $('.etotal_amount').val();
          $('.epaid_amount').val(0);
          $('.edue_amount').val(total);
        }else{     
          $('.requisition-area').addClass('d-none');   
          $('#requisition_no').html(option);
          $('#requisitionAmount').val(0);
          $('#requisitionPaidAmount').val(0);
          $('#requisitionPurchaseAmount').val(0);
          $('#extraPayment').val(0);
          $('#returnAmount').val(0);
          var total = $('.total_amount').val();
          $('.paid_amount').val(0);
          $('.due_amount').val(total);
        }
      }
    }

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
      // $('#search_product').val('');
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
      // $('#search_product').val('');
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

            //console.log(result);
           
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
      var edit = $("input:radio[name=stock]:checked").val();
      if (edit == 'edit') {
        var stock_type = $('.echeck_purchase_type').val();
      }else{
        var stock_type = $('.check_purchase_type').val();      
      }
      if (stock_type == 'foreign') {
        $('.foreign_section').removeClass('d-none');
      }else{
        $('.foreign_section').addClass('d-none');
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
      $('#add_product_result_show').html('');    
      $('.search_btn').addClass('d-none');
      $('.category_sec').addClass('d-none');
      $('.product_search').addClass('d-none');
      // $('#search_product').val('');
      $('.result_show').addClass('d-none');
      var edit = $("input:radio[name=stock]:checked").val();
      var sub_cat_id = $('#sub_cat_result').val();           

      if (sub_cat_id != null) {
        $('.category_sec').removeClass('d-none');
        var brand_id = $('#brand_result').val();
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-product-search')); ?>",
          data:{
            'sub_category_id':sub_cat_id,'brand_id':brand_id,'stock_in_type':'foreign', '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html(result);
            $('.result_show').removeClass('d-none');
            $('.enter_btn').removeClass('d-none');
            $('.edit_btn').addClass('d-none');
            $('.product_search').addClass('d-none');
          }
        });
      }else{        
        $('.category_sec').addClass('d-none');
      }
    });


    /// buy price function
  function buy_qtyf(id) {
    var formType = $("input:radio[name=stock]:checked").val();     
    var qty = $('.buy_qty'+id).val();
    var price = $('.buy_price'+id).val();
    if (formType == 'edit') {
      var currency_rate = $('#ecurrency_rate').val();
    }else{
      var currency_rate = $('#currency_rate').val();
    }
    var unit_freight_cost = $('.unit_freight_cost'+id).val();
    if (unit_freight_cost == '') {
      unit_freight_cost = 0;
    }
    
    var exp = /[A-Za-z]/;
    if(qty != ''){
      if (qty.match(exp)) {
        swal('Oops!!! You Enter Invalid Qty.');
        $('.buy_qty'+id).val(0);
        $('.line_total'+id).val(0);        
      }else{
        if (price == '') {
          price = 0;
        }
        
        if (currency_rate == '' || currency_rate == 0) {
          $('.buy_qty'+id).val(0);
          $('.line_total'+id).val(0);
          swal('Currency rate is required!!!');
          return false;
        }else{
          var buy_price_bdt = (parseFloat(price) * parseFloat(currency_rate)).toFixed(2);
        }
        $('.buy_price_bdt'+id).val(buy_price_bdt);
        if (buy_price_bdt == '') {
          buy_price_bdt = 0;
        }
        var line_total = (parseFloat(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost))).toFixed(2);
        $('.line_total'+id).val(line_total);
      }
    } 
  }


    /// buy price function
  function buy_pricef(id) {
    var formType = $("input:radio[name=stock]:checked").val();     
    var qty = $('.buy_qty'+id).val();
    var price = $('.buy_price'+id).val();
    var unit_freight_cost = $('.unit_freight_cost'+id).val();        
    if (unit_freight_cost == '') {
      unit_freight_cost = 0;
    }
    if (formType == 'edit') {
      var currency_rate = $('#ecurrency_rate').val();
    }else{
      var currency_rate = $('#currency_rate').val();
    }
    var exp = /[A-Za-z]/;    
    if (price.match(exp)) {
      swal('Oops!!! You Enter Invalid Price.');
      $('.buy_price'+id).val(0);
      $('.line_total'+id).val(0);
    }else{
      if (price == '') {
        price = 0;
      }
      
      if (currency_rate == '' || currency_rate == 0) {
        $('.buy_qty'+id).val(0);
        $('.line_total'+id).val(0);
        $('.buy_price'+id).val(0);
        swal('Currency rate is required!!!');
        return false;
      }else{
        var buy_price_bdt = (parseFloat(price) * parseFloat(currency_rate)).toFixed(2);
      }  
      if (buy_price_bdt == '') {
        buy_price_bdt = 0;
      }              
      var line_total = (parseFloat(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost))).toFixed(2);       
       
      $('.buy_price_bdt'+id).val(buy_price_bdt);
      $('.line_total'+id).val(line_total);
    }

  } 


          // unit freight cost function
  function unit_freight_costf(id) {
    var formType = $("input:radio[name=stock]:checked").val();
    var price = $('.buy_price'+id).val();
    var qty = $('.buy_qty'+id).val();
    var unit_freight_cost = $('.unit_freight_cost'+id).val();
    if (unit_freight_cost == '') {
      unit_freight_cost = 0;
    }
    if (formType == "edit") {
      var currency_rate = $('#ecurrency_rate').val();
    }else{
      var currency_rate = $('#currency_rate').val();
    }    

    if (price == '') {
      price = 0;
    }
    
    if (currency_rate == '' || currency_rate == 0) {
      $('.buy_qty'+id).val(0);
      $('.line_total'+id).val(0);
      swal('Currency rate is required!!!');
      return false;
    }else{
      var buy_price_bdt = (parseFloat(price) * parseFloat(currency_rate)).toFixed(2);
    }
    $('.buy_price_bdt'+id).val(buy_price_bdt);
    if (buy_price_bdt == '') {
      buy_price_bdt = 0;
    }
    var line_total = (parseInt(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost)));

    $('.line_total'+id).val(line_total);      
  }


    /// location modal show function
    function locationf(id) {    
      $('#location_modal'+id).modal('show');      
    }


    /// warehouse change function

    function house_nof(id) {
      var house_no = $('.house_no'+id).val();     
      $.ajax({
        type:'post',
        url:"<?php echo e(route('product.select_room')); ?>",
        data:{
          'house_no':house_no, '_token':token,
        },
        success:function(result){
          var rack = '<option value="">Select Rack</option>';
          $('.room_result'+id).removeClass('d-none');
          $('.room_no'+id).html(result);
          $('.rack_no'+id).html(rack);
        }
      });
    }


    /// warehouse change function

    function room_nof(id) {
      var room_no = $('.room_no'+id).val();
      var house_no = $('.house_no'+id).val();     
      $.ajax({
        type:'post',
        url:"<?php echo e(route('product.select_rack')); ?>",
        data:{
          'room_no':room_no,'house_no':house_no, '_token':token,
        },
        success:function(result){
          $('.rack_result'+id).removeClass('d-none');       
          if (result == 0) {
            var rack = '<option value="">Rack not found</option>';
            $('.rack_no'+id).html(rack);
          }else{
            $('.rack_no'+id).html(result);
          }            
        }
      });
    }


    /// location show function
    function locationshowf(id) {
      var house_no = $('.house_no'+id).val();
      var room_no = $('.room_no'+id).val();
      var rack_no = $('.rack_no'+id).val();
      var house_name = $('.lo_houseName'+house_no).val();
    
      $('.lo_houseNo'+id).text(house_name);
      $('.lo_roomNo'+id).text(room_no);
      $('.lo_rackNo'+id).text(rack_no);
      $('.loc_btn'+id).text('Edit Location');
    }


    /// add cart function
    function add_cartf() {        
      var edit = $("input:radio[name=stock]:checked").val();
      var formData = $('#product_select').serialize()+ "&form_type="+ edit; 
      var error = '';
      var sum = 0;
      var html = '<div class="error"></div>';
      var result = '';
      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val();        
        sum += parseInt(qty) ;
        if (parseInt(qty) > 0) {             
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();          

          if (price == '' || price == 0) {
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
          //var product_slcheck = 'product_slcheck'+id;

          if ($('.serial_none'+id).is(':checked')) {

          }else{
            var input = "input[class *='product_slcheck"+id+"']";
            $(input).each(function(){
              var sl = $(this).val();
              if (sl == 'S0') {
                error = "error";
                var txt = 'Fill Up '+product_name+' '+'Serial No'; 
                result +='\n'+txt;
                $('.product_sl'+id).css('border','1px solid red');
                return false;
              }
            });
          }       
        }
      });
        
      if (sum == 0) {
        swal("Oops!!! You don't select any product.");
      }else if(error == 'error'){
        swal(result);
      }else{          
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.product-add-foreign-cart')); ?>",
          data:formData,
          success:function(result){
            if (edit == 'edit') {
              $('.result_show').addClass('d-none');
              $('#edit_cart_result').append(result);
              $('#add_product_result_show').html('');
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              sum = sum.toFixed(2);
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.empty').addClass('d-none');
              $('html, body').animate({
                scrollTop: $('#edit_cart_result').offset().top
              }, 500);
            }else{
              $('.result_show').addClass('d-none');
              $('.cart').removeClass('d-none');
              $('#cart_result').append(result);
              $('#add_product_result_show').html('');
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              sum = sum.toFixed(2);
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
              $('html, body').animate({
                scrollTop: $('#cart_result').offset().top
              }, 500);
            }
            $('.category_sec').addClass('d-none');
            $('#sub_category').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#category').addClass('d-none');              
            $('#product_type').val(''); 
            $('.empty').addClass('d-none'); 
          }
        });

      } 

    }



    /// select product edit function
    function edit_productf(id) {
      var form_type = $("input:radio[name=stock]:checked").val(); 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('purchase.foreign-cart-edit')); ?>",
        data:{
          'cart_id':id,'form_type':form_type, '_token':token,
        },
        success:function(result){
          $('#add_product_result_show').html(result);
          $('.result_show').removeClass('d-none');
          $('.enter_btn').addClass('d-none');          
          $('.edit_btn').removeClass('d-none');
          $('#cart_update').val(id);
          $('html, body').animate({
            scrollTop: $("#productSection").offset().top
          }, 500);
        }
      });
    }

    ///cart update function
    function cart_updatef() {
      var formType = $("input:radio[name=stock]:checked").val();
      var data = $('#product_select').serialize()+ "&form_type="+ formType; 
      var error = '';
      var error_msg = '';
      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val(); 
        if (parseInt(qty) > 0) {             
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();          

          if (price == '' || price == 0) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
             error_msg +='\n'+txt;                  
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.loc_btn'+id).css('border','1px solid red');
            var txt = 'Select '+product_name+' '+'Location'; 
             error_msg +='\n'+txt;  
          }
          //var product_slcheck = 'product_slcheck'+id;

          if ($('.serial_none'+id).is(':checked')) {

          }else{
            var input = "input[class *='product_slcheck"+id+"']";
            $(input).each(function(){
              var sl = $(this).val();
              if (sl == 'S0') {
                error = "error";
                var txt = 'Fill Up '+product_name+' '+'Serial No'; 
                error_msg +='\n'+txt;
                $('.product_sl'+id).css('border','1px solid red');
                return false;
              }
            });
          }       
        }
      });

      if (error == 'error') {
        swal(error_msg);
      }else{
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-cart-update')); ?>",
          data:data,
          success:function(result){
            var id = $('#cart_update').val();
            if (result == 0) {
              $('#add_product_result_show').html(''); 
              $('html, body').animate({
                scrollTop: $('.edit_row'+id).offset().top
              }, 500);
              $('.edit_row'+id).remove();            
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              sum = sum.toFixed(2);
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.result_show').addClass('d-none');                             
            }else{
              $('#add_product_result_show').html('');
              $('.edit_row'+id).html(result);            
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              sum = sum.toFixed(2);
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.result_show').addClass('d-none');              
              $('html, body').animate({
                scrollTop: $('.edit_row'+id).offset().top
              }, 500);
            }           
            
          }
        });
      }
    }




      /// edit stock function
      function new_stockf() { 
        var empty = '<tr class="font-weight-bold text-center empty" ><td colspan="7">Product Empty!!!</td></tr>';
        $('#newForm').removeClass('d-none');
        $('#edit_stock_section').addClass('d-none');
        $('#edit_invoice_result').html('');
        $('#delete_stock_section').addClass('d-none');
        $('#productSection').removeClass('d-none');
        $('#delete_invoice_result').html('');
        $('#cart_result').html(empty);
        $('.total_amount').val(0);
        $('.paid_amount').val(0);
        $('.due_amount').val(0);
        $('.custom_form-check-input').prop('checked', false);
        $('#new').prop('checked', true);

        $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
        $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
        $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
        $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
      }



        //// clear function
      function clearf() {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-cart-clear')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
            var empty = '<tr class="font-weight-bold text-center empty" ><td colspan="7">Product Empty!!!</td></tr>';
            $('#productSection').addClass('d-none');
            $('#newForm').addClass('d-none');
            $('#edit_stock_section').addClass('d-none');
            $('#edit_invoice_result').html('');
            $('#delete_stock_section').addClass('d-none');
            $('#delete_invoice_result').html('');
            $('#cart_result').html(empty);
            $('.total_amount').val(0);
            $('.paid_amount').val(0);
            $('.due_amount').val(0);
            $('.custom_form-check-input').prop('checked', false);
            $('#clear').prop('checked', true);

            $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
            $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
            $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
            $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
          }
        });
      }


      /// edit stock function
      function edit_stockf() {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-cart-clear')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
            var empty = '<tr class="font-weight-bold text-center empty" ><td colspan="7">Product Empty!!!</td></tr>';
            $('#productSection').addClass('d-none');
            $('#edit_stock_section').removeClass('d-none');
            $('#edit_invoice_result').html('');
            $('#delete_stock_section').addClass('d-none');
            $('#delete_invoice_result').html('');
            $('#newForm').addClass('d-none');
            $('#cart_result').html(empty);
            $('.total_amount').val(0);
            $('.paid_amount').val(0);
            $('.due_amount').val(0);
            $('.custom_form-check-input').prop('checked', false);
            $('#edit').prop('checked', true);

            $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
            $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
            $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
            $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
          }
        });
      }

          /// delete stock function
      function delete_stockf() {
        var empty = '<tr class="font-weight-bold text-center empty" ><td colspan="7">Product Empty!!!</td></tr>';
        $('#productSection').addClass('d-none');
        $('#newForm').addClass('d-none');
        $('#edit_stock_section').addClass('d-none');
        $('#edit_invoice_result').html('');
        $('#delete_stock_section').removeClass('d-none');
        $('#delete_invoice_result').html('');
        $('#cart_result').html(empty);
        $('.total_amount').val(0);
        $('.paid_amount').val(0);
        $('.due_amount').val(0);
        $('.custom_form-check-input').prop('checked', false);
        $('#delete').prop('checked', true);

        $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
        $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
        $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
        $('.form_type_delete').addClass('radio-active').removeClass('radio-inactive');
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.foreign-cart-clear')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
          }
        });
      }


       /// new product qty after prodduct sl function
      function product_slf(id)
      {  
        var formType = $("input:radio[name=stock]:checked").val();
        var product_unit = $('.product_unit'+id).val();
        var qty = $('.buy_qty'+id).val(); 
        if (formType == 'new') {
          var lot_no = $('#lot_no').val().substr(6);
        }else{
          var lot_no = $('#elot_no').val().substr(6);
        }
        var sid = id.substr(3);
        var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="general"  readonly="true" >';        
        var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+sid+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >'; 
        if (parseInt(qty) > 0) {
          if (product_unit == 'piece' || product_unit == 'set') {
            if ($('.serial_none'+id).is(':checked')) {
              $('#modal_sl'+id).html('');
              var check = $('.product_slcheck'+id).length;
              if (check == null) {
                check = 0;
              }
              if (parseInt(qty) > 0) {                
                var length = parseInt(qty)-parseInt(check);
                for (var i = length; i > 0; i--) {
                  var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+sid+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >';
                  $('#modal_sl'+id).append(lotSerial);
                }                              
              }
            }else{
              var check = $('.product_slcheck'+id).length;
              if (check == null) {
                check = 0;
              }
              if (parseInt(qty) > 0) {
                if (parseInt(qty)> parseInt(check)) {
                  var length = parseInt(qty)-parseInt(check);
                  for (var i = length; i > 0; i--) {
                    $('#modal_sl'+id).append(serialInput);
                  }
                }else if(parseInt(check) > parseInt(qty)){
                  $('#modal_sl'+id).html('');
                  var length = parseInt(qty);
                  for (var i = length; i > 0; i--) {
                    $('#modal_sl'+id).append(serialInput);
                  }
                }else{

                }               
              }
            }
          }else{            
            $('#modal_sl'+id).html(noSerial);            
          }            
          $('#serial_modal'+id).modal('show');
        }
      }


      /// serial none function
      function serial_nonef(id) 
      {
        $('#modal_sl'+id).html('');
        var formType = $("input:radio[name=stock]:checked").val();
        var product_unit = $('.product_unit'+id).val();
        var qty = $('.buy_qty'+id).val(); 
        if (formType == 'new') {
          var lot_no = $('#lot_no').val().substr(6);
        }else{
          var lot_no = $('#elot_no').val().substr(6);
        }
        var sid = id.substr(3);
        var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="general"  readonly="true" >';
        var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+sid+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >'; 
        if (product_unit == 'piece' || product_unit == 'set') {
          if ($('.serial_none'+id).is(':checked')) {
            var check = $('.product_slcheck'+id).length;
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty) > 0) {              
              var length = parseInt(qty)-parseInt(check);
              for (var i = length; i > 0; i--) {
                var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+sid+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >';
                $('#modal_sl'+id).append(lotSerial);
              }                             
            }
          }else{          
            var check = $('.product_slcheck'+id).length;
            $('.product_slcheck'+id).removeAttr("readonly");
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty)> parseInt(check)) {
              var length = parseInt(qty)-parseInt(check);
              for (var i = length; i > 0; i--) {
                $('#modal_sl'+id).append(serialInput);
              }
            }else if(parseInt(check) > parseInt(qty)){
              var length = parseInt(qty);
              for (var i = length; i > 0; i--) {
                $('#modal_sl'+id).append(serialInput);
              }
            }else{

            }
          }
        }else{
          $('#modal_sl'+id).html(noSerial); 
        }       
        
      }

      /// paid amount function
      $('.paid_amount').keyup(function(){
        var paid_amount = $(this).val();
        var requisitionPaidAmount = $('#requisitionPaidAmount').val();
        var extraPayment = $('#extraPayment').val();
        var returnAmount = $('#returnAmount').val();
        var requisitionPurchaseAmount = $('#requisitionPurchaseAmount').val();
        var total_amount = $('.total_amount').val();
        var req_id = $('#requisition_no').val();
        var exp = /[A-Za-z]/;
        if (paid_amount.match(exp)) {
          swal('Oops!!! You Enter Invalid data');
          $(this).val('');
          $('.due_amount').val(total_amount);
        }else{
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (extraPayment == '') {
            extraPayment = 0;
          }
          if (returnAmount == '') {
            returnAmount = 0;
          }
          if((parseInt(req_id.length) > 0) && (parseFloat(paid_amount) > parseFloat(total_amount) || parseFloat(paid_amount) > ((parseFloat(requisitionPaidAmount) + parseFloat(extraPayment)) - parseFloat(requisitionPurchaseAmount)))){
            swal('Oops!!! Your paid amount is greather than total amount\/requisition paid amount!');
            $(this).val('');
            $('.due_amount').val(total_amount);
          }else if (parseFloat(paid_amount) > parseFloat(total_amount)) {
            swal('Oops!!! Your paid amount is greather than total amount\/requisition paid amount!');
            $(this).val('');
            $('.due_amount').val(total_amount);
          }else{
            var due_amount = (parseFloat(total_amount) - parseFloat(paid_amount));
            $('.due_amount').val(due_amount);
          }
        }  
      });

      /// purchase edit paid amount function
      function paid_amountef(paid_amount) {
        var total_amount = $('#etotal_amount').val();
        var requisitionPaidAmount = $('#erequisitionPaidAmount').val();
        var requisitionPurchaseAmount = $('#erequisitionPurchaseAmount').val();
        var extraPayment = $('#eextraPayment').val();
        var returnAmount = $('#ereturnAmount').val();
        var req_id = $('#erequisition_no').val();
        var exp = /[A-Za-z]/;
        if (paid_amount.match(exp)) {
          swal('Oops!!! You Enter Invalid data');
          $('#epaid_amount').val(0);
          $('#edue_amount').val(total_amount);
        }else{
          if (paid_amount == '') {
            paid_amount = 0;
          }
          if (extraPayment == '') {
            extraPayment = 0;
          }
          if (returnAmount == '') {
            returnAmount = 0;
          }
          if((parseInt(req_id.length) > 0) && (parseFloat(paid_amount) > parseFloat(total_amount) || parseFloat(paid_amount) > ((parseFloat(requisitionPaidAmount) + parseFloat(extraPayment)) - parseFloat(requisitionPurchaseAmount)))){
            swal('Oops!!! Your paid amount is greather than total amount\/requisition paid amount!');
            $('#epaid_amount').val(0);
            $('#edue_amount').val(total_amount);
          }else if (parseFloat(paid_amount) > parseFloat(total_amount)) {
            swal('Oops!!! Your paid amount is grather than total amount\/requisition paid amount!');
            $('#epaid_amount').val(0);
            $('#edue_amount').val(total_amount);
          }else{
            var due_amount = (parseFloat(total_amount) - parseFloat(paid_amount));
            $('#edue_amount').val(due_amount);
          }          
        } 
      }

      /// cart product serail shwo function
      function serial_showf(id) {
        $('#serial_show'+id).modal('show');
      }

        /// cart product serail shwo function
      function location_showf(id) {
        $('#location_show'+id).modal('show');
      }

      /// product update cancel function
      function cancel_updatef() {
        $('.result_show').addClass('d-none');
        $('#add_product_result_show').html('');
      }


      /// form submit validation
      $('#newForm').submit(function(){
        var purchase_type = $('.purchase_type').val();
        var total_amount = $('.total_amount').val();
        var supplier_type_id = $('#supplier_type_id').val();
        var supplier_category_id = $('#supplier_category_id').val();
        var supplier = $('#supplier').val();
        var supplier_invoice = $('#supplier_invoice').val();
        // var requisition_type = $('#requisition_type').val();
        var requisition_no = $('#requisition_no').val();
        var invoice = $('#invoice').val();
        var purchase_by = $('#purchase_by').val();
        var lc_no = $('#lc_no').val();
        var freight_cost = $('#freight_cost').val();
        var currency = $('#currency').val();
        var currency_rate = $('#currency_rate').val();
        var cf_agent = $('#cf_agent').val();
        var cf_invoice_no = $('#cf_invoice_no').val();
        var cf_invoice = $('#cf_invoice').val();
        var payment_type = $('#payment_type').val();
        var paid_amount = $('#paid_amount').val();
        var inputs = $("#newForm").find($("input"));
        var select = $("#newForm").find($("select"));
        var msg = '';
        var totalInput = (parseInt(inputs.length) + parseInt(select.length));
        console.log(totalInput);
        if(parseInt(totalInput)>1000){
          msg += "Maximum input value is 1000, but your form input is greater than 1000!\n";
        }
        if (purchase_type == '') {
          msg += "Purchase type is requird!\n";
        } 
        if (total_amount == '' || total_amount == 0) {
          msg += "Purchase product is requird!\n";
        } 
        if (supplier_type_id == '') {
          msg += "Supplier type is requird!\n";
        } 
        if (supplier_category_id == '') {
          msg += "Supplier category is requird!\n";
        } 
        if (supplier == '') {
          msg += "Supplier is requird!\n";
        } 
        if (supplier_invoice == '') {
          msg += "Supplier invoice is requird!\n";
        }
        if (payment_type == 'cash') {
          if (requisition_no == '') {
            msg += "Requisition no is requird!\n";
          }
          if (paid_amount == '' || paid_amount == 0) {
            msg += "Paid amount is requird!\n";
          }
        }else if(payment_type == ''){
          msg += "Payment type is requird!\n";
        }
        if (invoice == '') {
          msg += "Invoice picture is requird!\n";
        }
        if (purchase_by == '') {
          msg += "Purchase by is requird!\n";
        }
        if (lc_no == '') {
          msg += "LL No is requird!\n";
        }
        if (freight_cost == '') {
          msg += "Freight cost by is requird!\n";
        }
        if (currency == '') {
          msg += "currency is requird!\n";
        }
        if (currency_rate == '') {
          msg += "Currency rate is requird!\n";
        }
        if (cf_agent == '') {
          msg += "C & F agent is requird!\n";
        }
        if (cf_invoice_no == '') {
          msg += "C & F invoice no is requird!\n";
        }
        if (cf_invoice == '') {
          msg += "C & F agent document is requird!\n";
        }

        if (msg.length) {
          swal({
            title: "Field is required!",
            text: msg,
            icon: "error",
            button: "Okay!",
          });
          return false;
        }else{
          $('.save_btn').attr('disabled','disabled');
          $('.save_cancel').attr('disabled','disabled'); 
          $('#loader').removeClass('d-none');
          return true;
        } 

      });


        ///purchase form update validation
      $('#edit_stock_section').submit(function(){
        var purchase_type = $('.epurchase_type').val();
        var total_amount = $('.etotal_amount').val();
        var supplier_type_id = $('#esupplier_type_id').val();
        var supplier_category_id = $('#esupplier_category_id').val();
        var supplier = $('#esupplier').val();
        var supplier_invoice = $('#esupplier_invoice').val();
        // var requisition_type = $('#erequisition_type').val();
        var requisition_no = $('#erequisition_no').val();
        var purchase_by = $('#epurchase_by').val();
        var lc_no = $('#elc_no').val();
        var freight_cost = $('#efreight_cost').val();
        var currency = $('#ecurrency').val();
        var currency_rate = $('#ecurrency_rate').val();
        var cf_agent = $('#ecf_agent').val();
        var cf_invoice_no = $('#ecf_invoice_no').val();
        var payment_type = $('#epayment_type').val();
        var paid_amount = $('#epaid_amount').val();

        var msg = ''; 

        if (purchase_type == '') {
          msg += "Purchase type is requird!\n";
        } 
        if (total_amount == '' || total_amount == 0) {
          msg += "Purchase product is requird!\n";
        } 
        if (supplier_type_id == '') {
          msg += "Supplier type is requird!\n";
        } 
        if (supplier_category_id == '') {
          msg += "Supplier category is requird!\n";
        } 
        if (supplier == '') {
          msg += "Supplier is requird!\n";
        } 
        if (supplier_invoice == '') {
          msg += "Supplier invoice is requird!\n";
        }
        if (payment_type == 'cash') {
          if (requisition_no == '') {
            msg += "Requisition no is requird!\n";
          }
          if (paid_amount == '' || paid_amount == 0) {
            msg += "Paid amount is requird!\n";
          }
        }else if(payment_type == ''){
          msg += "Payment type is requird!\n";
        }
        if (purchase_by == '') {
          msg += "Purchase by is requird!\n";
        }
        if (lc_no == '') {
          msg += "LL No is requird!\n";
        }
        if (freight_cost == '') {
          msg += "Freight cost by is requird!\n";
        }
        if (currency == '') {
          msg += "currency is requird!\n";
        }
        if (currency_rate == '') {
          msg += "Currency rate is requird!\n";
        }
        if (cf_agent == '') {
          msg += "C & F agent is requird!\n";
        }
        if (cf_invoice_no == '') {
          msg += "C & F invoice no is requird!\n";
        }
       

        if (msg.length) {
          swal({
            title: "Field is required!",
            text: msg,
            icon: "error",
            button: "Okay!",
          });
          return false;
        }else{
          $('.save_cancel').attr('disabled','disabled');
          $('.pr_update_btn').attr('disabled','disabled');
          $('#loader').removeClass('d-none');
          return true;
        } 

      });

        ///purchase form delete validation
      function purchaseDeletef() {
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
            $('.save_cancel').attr('disabled','disabled');
            $('.pr_delete_btn').attr('disabled','disabled');
            $('#loader').removeClass('d-none');
            $('#delete_stock_section').submit();
            return true;
          } else {
            return false;
          }
        }); 
      }

              /// form delete validation
      $('#invoice_delete').submit(function(){      
        
        $('.delete_btn').attr('disabled','disabled');
        $('.delete_cancel').attr('disabled','disabled');
          
      });



      // currency function
      function currencyf(currency) {
        var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
        var formType = $("input:radio[name=stock]:checked").val(); 
        if (currency.match(exp)) {
          swal('Oops!!! Invalid currency rate.');
          if (formType == 'edit') {
            $("#currency_rate").val(0);
          }else{
            $("#ecurrency_rate").val(0);
          }
          $('.currency_rate').val(0);
        }
      }


            // investemt change function
      function investmentf(type) {
        var formType = $("input:radio[name=stock]:checked").val(); 
        if (formType == 'new') {          
          if (type == 'solver') {
            var lot = 'Lot-'+'<?php echo e($lot_no); ?>';
            $('#lot_no').val(lot);
          }else{
            var lot = 'Ipt-'+'<?php echo e($lot_no); ?>';
            $('#lot_no').val(lot);
          }
        } else {
          var id = $('#lot_id').val();
          if (type == 'solver') {
            var lot = 'Lot-'+id;
            $('#elot_no').val(lot);
          }else{
            var lot = 'Ipt-'+id;
            $('#elot_no').val(lot);
          }
        }
      }

        // requisition change function
      function requisition(req_id) {
        let formType = $('input[name="stock"]:checked').val();
        if (formType == 'new') {
          var lot_no = 'null';
        }else{
          var lot_no = $('#elot_no').val();
        }
        if(req_id.length){
          $.ajax({
            type: "get",
            url: "<?php echo e(url('purchase/requisition-amount')); ?>/"+req_id+"/"+lot_no,
            success: function(response){
              let data = JSON.parse(response);
              if(formType == 'new'){
                var total = $('.total_amount').val();
                $('.paid_amount').val(0);
                $('.due_amount').val(total);
                $('#requisitionAmount').val(data.requisitionAmount.toLocaleString())
                $('#requisitionPaidAmount').val(data.requisitionPaidAmount.toLocaleString())
                $('#requisitionPurchaseAmount').val(data.requisitionPurchaseAmount.toLocaleString())
                if(data.overPaymentApprove>0){
                  $('#extraPayment').attr("readonly",true);
                  $('#returnAmount').attr("readonly",true);
                }else{
                  $('#extraPayment').removeAttr("readonly");
                  $('#returnAmount').removeAttr("readonly");
                }
              }else{
                var total = $('.etotal_amount').val();
                $('.epaid_amount').val(0);
                $('.edue_amount').val(total);
                $('#erequisitionAmount').val(data.requisitionAmount.toLocaleString())
                $('#erequisitionPaidAmount').val(data.requisitionPaidAmount.toLocaleString())
                $('#erequisitionPurchaseAmount').val(data.requisitionPurchaseAmount.toLocaleString())
                if(data.overPaymentApprove>0){
                  $('#eextraPayment').attr("readonly",true);
                  $('#ereturnAmount').attr("readonly",true);
                }else{
                  $('#eextraPayment').removeAttr("readonly");
                  $('#ereturnAmount').removeAttr("readonly");
                }
              }            
            },
            error: function(http,error,status){
              console.log(error)
              console.log(status)
            }
          })
        }else{
          if(formType == 'new'){
            var total = $('.total_amount').val();
            $('.paid_amount').val(0);
            $('.due_amount').val(total);
            $('#requisitionAmount').val(0)
            $('#requisitionPaidAmount').val(0)
            $('#requisitionPurchaseAmount').val(0)
            $('#extraPayment').attr("readonly",true);
            $('#returnAmount').attr("readonly",true);            
          }else{
            var total = $('.etotal_amount').val();
            $('.epaid_amount').val(0);
            $('.edue_amount').val(total);
            $('#erequisitionAmount').val(0)
            $('#erequisitionPaidAmount').val(0)
            $('#erequisitionPurchaseAmount').val(0)
            $('#eextraPayment').attr("readonly",true);
            $('#ereturnAmount').attr("readonly",true);            
          } 
        }
      }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/new_stock/foreign_purchase.blade.php ENDPATH**/ ?>