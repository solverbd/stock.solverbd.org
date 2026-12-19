

<?php $__env->startSection('title','Warranty/Repair/Damage Stock'); ?>

<?php $__env->startPush('css'); ?>
  <style>
    /*.result_show{
      position: absolute;
      z-index: 999;
      background: #45526d;
      width: 100%;
      left: 0;
      top: 5px;
      border-radius: 10px;
    }*/

  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-shopping-cart"></i> Warranty/Repair/Damage Stock </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="#">Warranty/Repair/Damage Stock</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <?php 
    $cart = Session::get('warranty_cart'); 
    $serial_cart = Session::get('warranty_serial_cart');
    $eserial_cart = Session::get('ewarranty_serial_cart');
    $edit_stock_cart = Session::get('ewarranty_cart');
    $currency_rate = Session::get('currency_rate');
    $edit_purchase_master = Session::get('ewarranty_master_cart');   

    if (isset($cart)) {
      $display = '';      
      $new_check = 'checked';
      $tdisplay = '';
      $edit_check = '';
      $edisplay = 'd-none';
      $edit_sr = '';
    }else{     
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
        $display = '';
      }
    } 
    
  ?>
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background py-3" >
      <div class="col-md-3">
        <div class="form-group mb-0 <?php echo e($new_check == 'checked'? "radio-active-lg":"radio-inactive-lg"); ?> form_type_new" >
          <input class="custom_form-check-input" name="stock" type="radio" value="new" id="new" onclick="new_stockf()" <?php echo e($new_check); ?>>
          <label class="form-check-label font-weight-bold " for="new"> New Warranty/Repair/Damage</label>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group mb-0 radio-inactive-lg form_type_clear" onclick="clearf()" >
          <input class="custom_form-check-input" name="stock" type="radio" value="clear" id="clear" >
          <label class="form-check-label font-weight-bold  px-5" for="clear">Clear ALL</label>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group mb-0 <?php echo e($edit_check == 'checked'? "radio-active-lg":"radio-inactive-lg"); ?> form_type_edit" onclick="edit_stockf()">
            <input class="custom_form-check-input" name="stock" type="radio" value="edit" id="edit"  <?php echo e($edit_check); ?>>
            <label class="form-check-label font-weight-bold " for="edit">Warranty/Repair/Damage Edit</label>
        </div>
      </div>      

      <div class="col-md-3">
        <div class="form-group mb-0 radio-inactive-lg form_type_delete" onclick="delete_stockf()">
          <input class="custom_form-check-input" name="stock" type="radio" value="delete" id="delete" >
          <label class="form-check-label font-weight-bold " for="delete">Warranty/Repair/Damage Delete</label>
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


       
    <form action="<?php echo e(route('purchase.warranty-repair-store')); ?>" class="content-background row mt-2 py-2 <?php echo e($display); ?>" method="post" id="newForm" enctype="multipart/form-data" >
      <?php echo csrf_field(); ?>
      <div class="col-md-3">                  
        <div class="form-group">
          <label for="lot_no" class="font-weight-bold mb-0">Lot No: </label>
          <input type="text" name="lot_no" id="lot_no" class="form-control" readonly="true" value="<?php echo e($lot_no); ?>"  autocomplete="off" >
        </div>                  
      </div>

      <div class="col-md-3">                  
        <div class="form-group">
          <label for="purchase_type" class="font-weight-bold mb-0">Stock In Type: </label>
          <select name="purchase_type" id="purchase_type" onblur="supplier_invoice_check()" class="form-control purchase_type" onchange="purchase_typef(value)">
            <option value="">Select stock in type</option>
            <option value="warranty_stock">Warranty Stock In</option>
            <option value="repair_stock">Repair Stock In</option>
            <option value="damage_stock">Damage Stock In</option>
          </select>
        </div>                  
      </div>

      <div class="col-md-3 warranty_section d-none">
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

      <div class="col-md-3 warranty_section d-none">
        <div class="form-group ">
          <label for="supplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
          <select name="supplier_category_id" id="supplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
            <option value="">Select Supplier Category</option>
          </select>
        </div>
      </div>

      <div class="col-md-3 warranty_section d-none">
        <div class="form-group ">
          <label for="supplier" class="font-weight-bold mb-0">Supplier: </label>
          <select name="supplier_id" id="supplier" onblur="supplier_invoice_check()" class="form-control text-capitalize" >
            <option value="">Select Supplier</option>
          </select>
        </div>
      </div>

      <div class="col-md-3 factory_section d-none">
        <div class="form-group ">
          <label for="customer_id" class="font-weight-bold mb-0">Factory: </label>
          <select name="customer_id" id="customer_id" onblur="supplier_invoice_check()" class="form-control text-capitalize" >
            <option value="">Select factory</option>
            <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$factory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($factory->customer_id); ?>" class="text-capitalize"><?php echo e(strtolower($factory->company_name)); ?> (<?php echo e(strtolower($factory->location)); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="supplier_invoice" class="font-weight-bold mb-0">Invoice/Gate Pass No: </label>
            <input type="text" class="form-control" name="supplier_invoice" onblur="supplier_invoice_check()" onClick="this.select();" id="supplier_invoice"  placeholder="Enter invoice/gate pass no" autocomplete="off" >
        </div>
      </div>

      <div class="col-md-3 ">
        <div class="form-group">
          <label for="invoice_date" class="font-weight-bold mb-0">Invoice/Gate Pass Date: </label>
          <input type="text" name="supplier_invoice_date" id="invoice_date"   class="date form-control" value="<?php echo e(date('d-m-Y')); ?>" placeholder="dd-mm-yyyy" autocomplete="off" >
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
          <label for="invoice" class="font-weight-bold mb-0">Invoice/Gate Pass Picture: </label>
          <input type="file"  class="invoice form-control" id="invoice" name="invoice"  >
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-group">
          <label for="purchase_by" class="font-weight-bold mb-0">Purchase By: </label>
          <select name="purchase_by" id="purchase_by" class="form-control purchase_by">
            <option value="">Select Employee</option>
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>"><?php echo e($employee->first_name); ?> <?php echo e($employee->middle_name); ?><?php echo e($employee->last_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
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
            <th class="align-middle" style="width: 90px;">Qty</th>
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
                    <input type="text" value="<?php echo e($data['qty']); ?>" class="form-control check_qty text-right px-1"  name="qty[]" readonly="true" >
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
                <td colspan="5">Product Empty!!!</td>
              </tr>
            <?php endif; ?>
          </thead>
          
        </table>              
      </div>

      <div class="col-md-12 text-right ">
        <div class="bg-secondary p-2 px-2 d-block" >
          <a href="<?php echo e(route('product.cart_reset')); ?>"  class="btn btn-red save_cancel">Cancel</a>
          <button type="submit" class="btn btn-blue save_btn">Submit</button>
        </div>
      </div>
    </form>
       


      
    <form action="<?php echo e(route('purchase.warranty-repair-update')); ?>" class="<?php echo e($edisplay); ?> py-2" id="edit_stock_section" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row content-background my-3 py-2">
        <div class="col-md-2 px-1">
          <div class="form-group mb-0">
            <label for="edit_purchase_type" class="font-weight-bold mb-0">Stock In Type: </label>
            <select name="edit_purchase_type" id="edit_purchase_type" class="form-control edit_purchase_type px-1" onchange="purchaseFormtype(value)">
              <option value="">Select stock in type</option>
              <option value="warranty_stock">Warranty Stock In</option>
              <option value="repair_stock">Repair Stock In</option>
              <option value="damage_stock">Damage Stock In</option>
            </select>
          </div> 
        </div>

        <div class="col-md-2 px-1 edit_invoice_supplier d-none">
          <div class="form-group mb-0">
            <label for="edit_supplier_type" class="font-weight-bold mb-0">Supplier Type: </label>
            <select name="edit_supplier_type" id="edit_supplier_type" class="form-control text-capitalize px-1" onchange="invoiceSupplierTypef(value)" >
              <option value="">Select Supplier Type</option>
              <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?> </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>              
          </div>
        </div>

        <div class="col-md-3 px-1 edit_invoice_supplier d-none">
          <div class="form-group mb-0">
            <label for="edit_supplier_category" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="edit_supplier_category" id="edit_supplier_category" class="form-control text-capitalize px-1" onchange="invoiceSupplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>
            </select>
          </div>
        </div>

        <div class="col-md-3 px-1 edit_invoice_supplier d-none">
          <div class="form-group mb-0">
            <label for="edit_supplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="edit_supplier" id="edit_supplier" class="form-control text-capitalize px-1" onchange="invoiceSupplierf(value)"  >
              <option value="">Select Supplier</option>
            </select>
          </div>
        </div>

        <div class="col-md-8 edit_invoice_factory d-none">
          <div class="form-group ">
            <label for="edit_factory" class="font-weight-bold mb-0">Factory: </label>
            <select name="edit_customer_id" id="edit_factory" class="form-control text-capitalize" onchange="invoiceFactoryf(value)">
              <option value="">Select factory</option>
              <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$factory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($factory->customer_id); ?>" class="text-capitalize"><?php echo e(strtolower($factory->company_name)); ?> (<?php echo e(strtolower($factory->location)); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>

        <div class="col-md-2 px-1 edit_lot_section d-none">
          <div class="form-group mb-0">
            <label for="edit_lot_no" class="font-weight-bold mb-0">Stock Lot No: </label>
            <select name="edit_lot_no" id="edit_lot_no" class="form-control text-capitalize px-1" onchange="invoicef(value)" >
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
              
              if ($master['purchase_type'] == 'warranty_stock') {
                $supplier = App\Model\Supplier::where('company_id', $company_id)->where('supplier_id', $master['supplier_id'])->first();
                $supplier_categories = App\Model\Supplier_category::where('company_id', $company_id)->orderBy('category_name')->select('category_name','category_id')->where('type_id', $supplier->type_id)->get();
                $suppliers = App\Model\Supplier::where('company_id', $company_id)->where('category_id', $supplier->category_id)->select('supplier_id','company_name','address')->orderBy('company_name')->get();
              }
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
              <label for="epurchase_type" class="font-weight-bold mb-0">Stock In Type: </label>
              <select name="purchase_type" id="epurchase_type" class="form-control epurchase_type" onchange="purchase_typef(value)" >
                <option value="">Select stock in type</option>
                <option value="warranty_stock" <?php echo e($master['purchase_type'] == 'warranty_stock'? 'selected':''); ?> >Warranty Stock In</option>
                <option value="repair_stock" <?php echo e($master['purchase_type'] == 'repair_stock'? 'selected':''); ?> >Repair Stock In</option>
                <option value="damage_stock" <?php echo e($master['purchase_type'] == 'damage_stock'? 'selected':''); ?> >Damage Stock In</option>
              </select>
            </div>                  
          </div>

          <div class="col-md-3 ewarranty_section <?php echo e($master['purchase_type'] == 'warranty_stock'? '':'d-none'); ?>">
            <div class="form-group ">
              <label for="esupplier_type_id" class="font-weight-bold mb-0">Supplier Type: </label>
              <select name="supplier_type_id" id="esupplier_type_id" class="form-control text-capitalize" onchange="supplierTypef(value)"  >
                <option value="">Select Supplier Type</option>
                <?php if($master['purchase_type'] == 'warranty_stock'): ?>
                  <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type->type_id); ?>" <?php echo e($type->type_id == $supplier->type_id? 'selected':''); ?> ><?php echo e($type->type_name); ?> </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
                <?php else: ?>
                  <?php $__currentLoopData = $supplier_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?> </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  
                <?php endif; ?>          
              </select>
            </div>
          </div>

          <div class="col-md-3 ewarranty_section <?php echo e($master['purchase_type'] == 'warranty_stock'? '':'d-none'); ?>">
            <div class="form-group ">
              <label for="esupplier_category_id" class="font-weight-bold mb-0">Supplier Category: </label>
              <select name="supplier_category_id" id="esupplier_category_id" class="form-control text-capitalize" onchange="supplierCategoryf(value)" >
                <option value="">Select Supplier Category</option>
                <?php if($master['purchase_type'] == 'warranty_stock'): ?>
                  <?php $__currentLoopData = $supplier_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$categorys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>{
                    <option value="<?php echo e($categorys->category_id); ?>" <?php echo e($categorys->category_id == $supplier->category_id? 'selected':''); ?> > <?php echo e($categorys->category_name); ?> </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div class="col-md-3 ewarranty_section <?php echo e($master['purchase_type'] == 'warranty_stock'? '':'d-none'); ?>">
            <div class="form-group ">
              <label for="esupplier" class="font-weight-bold mb-0">Supplier: </label>
              <select name="supplier_id" id="esupplier" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
                <option value="">Select Supplier</option>
                <?php if($master['purchase_type'] == 'warranty_stock'): ?>
                  <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> {
                    <option value="<?php echo e($value->supplier_id); ?>" class="text-capitalize" <?php echo e($value->supplier_id == $supplier->supplier_id? 'selected':''); ?> ><?php echo e(strtolower($value->company_name)); ?> (<?php echo e(strtolower($value->address)); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div class="col-md-3 efactory_section <?php echo e($master['purchase_type'] == 'warranty_stock'? 'd-none':''); ?>">
            <div class="form-group ">
              <label for="ecustomer_id" class="font-weight-bold mb-0">Factory: </label>
              <select name="customer_id" id="ecustomer_id" class="form-control text-capitalize" onblur="edit_supplier_invoice_check()" >
                <option value="">Select factory</option>
                <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$factory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($factory->customer_id); ?>" <?php echo e($factory->customer_id == $master['customer_id']? 'selected':''); ?> class="text-capitalize"><?php echo e(strtolower($factory->company_name)); ?> (<?php echo e(strtolower($factory->location)); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label for="esupplier_invoice" class="font-weight-bold mb-0">Supplier Invoice/PI No: </label>
                <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="esupplier_invoice" value="<?php echo e($master['supplier_invoice']); ?>"  placeholder="Enter supplier invoice no" autocomplete="off" onblur="edit_supplier_invoice_check()" >
            </div>
          </div>

          <div class="col-md-3 ">
            <div class="form-group">
              <label for="einvoice_date" class="font-weight-bold mb-0">Supplier Invoice Date: </label>
              <input type="text" name="supplier_invoice_date" id="einvoice_date"   class="date form-control" value="<?php echo e(date('d-m-Y', strtotime($master['supplier_invoice_date']))); ?>" placeholder="dd-mm-yyyy" autocomplete="off" >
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
                  <option value="<?php echo e($employee->emp_id); ?>" <?php echo e($employee->emp_id == $master['purchase_by']? 'selected':''); ?>  ><?php echo e($employee->first_name); ?> <?php echo e($employee->middle_name); ?> <?php echo e($employee->last_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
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
                      <input type="text" value="<?php echo e($data['qty']); ?>" class="form-control text-right px-1 check_qty"  name="qty[]" readonly="true" >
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </thead>
             
            </table>              
          </div>

          <div class="col-md-12 text-right pb-2">
            <div class="bg-secondary p-2 px-2 d-block" >
              <a href="/product/cart_reset"  class="btn btn-red save_cancel mr-2">Cancel</a>  
              <?php $__currentLoopData = $edit_purchase_master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $master): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>        
                <?php if($master['edit_status'] == 'open'): ?> 
                  <button type="submit" class="btn btn-blue pr_update_btn">Stock In Update</button>
                <?php else: ?>
                  <span class="btn btn-blue pr_update_btn" disabled="true">Stock In Update</span>
                <?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </form>        
      

      
      
    <form action="<?php echo e(route('purchase.warranty-repair-delete')); ?>" class="d-none py-2" id="delete_stock_section" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row content-background my-3 py-2">
        <div class="col-md-2 px-1">
          <div class="form-group mb-0">
            <label for="delete_purchase_type" class="font-weight-bold mb-0">Stock In Type: </label>
            <select name="delete_purchase_type" id="delete_purchase_type" class="form-control delete_purchase_type px-1" onchange="purchaseFormtype(value)">
              <option value="">Select stock in type</option>
              <option value="warranty_stock">Warranty Stock In</option>
              <option value="repair_stock">Repair Stock In</option>
              <option value="damage_stock">Damage Stock In</option>
            </select>
          </div> 
        </div>

        <div class="col-md-2 px-1 delete_invoice_supplier d-none">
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

        <div class="col-md-3 px-1 delete_invoice_supplier d-none">
          <div class="form-group mb-0">
            <label for="delete_supplier_category" class="font-weight-bold mb-0">Supplier Category: </label>
            <select name="delete_supplier_category" id="delete_supplier_category" class="form-control text-capitalize" onchange="invoiceSupplierCategoryf(value)" >
              <option value="">Select Supplier Category</option>
            </select>
          </div>
        </div>

        <div class="col-md-3 px-1 delete_invoice_supplier d-none">
          <div class="form-group mb-0">
            <label for="delete_supplier" class="font-weight-bold mb-0">Supplier: </label>
            <select name="delete_supplier" id="delete_supplier" class="form-control text-capitalize" onchange="invoiceSupplierf(value)" >
              <option value="">Select Supplier</option>
            </select>
          </div>
        </div>

        <div class="col-md-8 delete_invoice_factory d-none">
          <div class="form-group ">
            <label for="delete_factory" class="font-weight-bold mb-0">Factory: </label>
            <select name="delete_customer_id" id="delete_factory" class="form-control text-capitalize" onchange="invoiceFactoryf(value)">
              <option value="">Select factory</option>
              <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$factory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($factory->customer_id); ?>" class="text-capitalize"><?php echo e(strtolower($factory->company_name)); ?> (<?php echo e(strtolower($factory->location)); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>

        <div class="col-md-2 px-1 delete_lot_section d-none">
          <div class="form-group mb-0">
            <label for="delete_lot_no" class="font-weight-bold mb-0">Stock Lot No: </label>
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

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    }); 

    var token = $('#token').val();


    /* Supplier Invoice Check */
    function supplier_invoice_check() {
      var supplier_invoice = $('#supplier_invoice').val();
      var purchase_type = $('#purchase_type').val();

      if (purchase_type == 'warranty_stock') {
        var supplier = $('#supplier').val();
      }else{
        var supplier = $('#customer_id').val();
      }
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
      var lot_no = $('#elot_no').val();
      if (purchase_type == 'warranty_stock') {
        var supplier = $('#esupplier').val();
      }else{
        var supplier = $('#ecustomer_id').val();
      }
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



    // purchase type function
    function purchase_typef(purchase_type) {
      var formType = $("input:radio[name=stock]:checked").val();
      if (purchase_type == 'warranty_stock') {
        if (formType == 'new') {
          $('.warranty_section').removeClass('d-none');
          $('.factory_section').addClass('d-none');          
        }else{
          $('.ewarranty_section').removeClass('d-none');
          $('.efactory_section').addClass('d-none');
        }
      }else{
        if (formType == 'new') {
          $('.warranty_section').addClass('d-none');
          $('.factory_section').removeClass('d-none');
        }else{
          $('.ewarranty_section').addClass('d-none');
          $('.efactory_section').removeClass('d-none');
        }
      }
      $('#supplier_type_id').val('');
      $('#supplier_category_id').html('');
      $('#supplier').val('');
      $('#customer_id').val('');
      $('#esupplier_type_id').val('');
      $('#esupplier_category_id').html('');
      $('#esupplier').val('');
      $('#ecustomer_id').val('');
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
            'supplier_id':supplier_id, 'purchase_type': 'warranty_stock', '_token':token,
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


      // factory type function
    function invoiceFactoryf(customer_id) {
      $('#edit_invoice_result').addClass('d-none').html('');
      $('#delete_invoice_result').addClass('d-none').html('');
      var formType = $("input:radio[name=stock]:checked").val();
      if (formType == 'edit') {
        var purchase_type = $('#edit_purchase_type').val();
      }else{
        var purchase_type = $('#delete_purchase_type').val();
      }
      
      if (customer_id.length) {            
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.lot-no-searcch')); ?>",
          data:{
            'customer_id':customer_id, 'purchase_type': purchase_type, '_token':token,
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
          url:"<?php echo e(route('purchase.warranty-repair-invoice-product-details')); ?>",
          data:{
            'lot_no':lot_no, 'form_type':formType,'_token':token,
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



    // purchase form type function
    function purchaseFormtype(purchase_type) {
      var formType = $("input:radio[name=stock]:checked").val();
      $('#edit_factory').val('');
      $('#edit_lot_no').val('');
      $('#edit_supplier_type').val('');
      $('#edit_supplier_category').html('');
      $('#edit_supplier').html('');
      $('#edit_invoice_result').addClass('d-none').html('');
      $('#delete_invoice_result').addClass('d-none').html('');
      if (purchase_type.length) {
        if (purchase_type == 'warranty_stock') {
          if (formType == 'edit') {
            $('.edit_invoice_supplier').removeClass('d-none');
            $('.edit_invoice_factory').addClass('d-none');
            $('.edit_lot_section').removeClass('d-none');
          }else{
            $('.delete_invoice_supplier').removeClass('d-none');
            $('.delete_invoice_factory').addClass('d-none');
            $('.delete_lot_section').removeClass('d-none');
          }
        }else{
          if (formType == 'edit') {
            $('.edit_invoice_supplier').addClass('d-none');
            $('.edit_invoice_factory').removeClass('d-none');
            $('.edit_lot_section').removeClass('d-none');
          }else{
            $('.delete_invoice_supplier').addClass('d-none');
            $('.delete_invoice_factory').removeClass('d-none');
            $('.delete_lot_section').removeClass('d-none');
          }
        }
      }else{
        $('.edit_invoice_factory').addClass('d-none');
        $('.edit_invoice_supplier').addClass('d-none');
        $('.delete_invoice_factory').addClass('d-none');
        $('.delete_invoice_supplier').addClass('d-none');
        $('.edit_lot_section').removeClass('d-none');
        $('.delete_lot_section').removeClass('d-none');
      }
    }


    jQuery(document).bind("keyup keydown", function(e){
      if(e.keyCode == 13){ 
        return false;
      }
    });


    // requisition type function
    function requisition_typef(requisition_type) {
      var formType = $("input:radio[name=stock]:checked").val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('purchase.requisition-type')); ?>",
        data:{
          'requisition_type':requisition_type, '_token':token,
        },
        success:function(result){  
          if (formType == 'edit') {
            $('#erequisition_no').html(result);
          }else{        
            $('#requisition_no').html(result);
          }
        }
      });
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
          url:"<?php echo e(route('purchase.warranty-repair-product-search')); ?>",
          data:{
            'sub_category_id':sub_cat_id,'brand_id':brand_id,'stock_in_type':'local', '_token':token,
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
      var edit = $("input:radio[name=stock]:checked").val();     
      var qty = $('.buy_qty'+id).val();
      var exp = /[A-Za-z]/;      
      if (qty.match(exp)) {
        swal('Oops!!! You Enter Invalid Quentity.');
        $('.buy_qty'+id).val(0);      
      }
       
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





    //all show chekbox function
      function searchf() {
        //console.log('he')
        $('#add_product_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.product_search').removeClass('d-none');
      }

      

      /// add cart function
      function add_cartf() {        
        var edit = $("input:radio[name=stock]:checked").val();
        var formData = $('#product_select').serialize()+ "&form_type="+ edit; 
        var error = '';
        var html = '<div class="error"></div>';
        var result = '';
        var sum = 0;
        $("input[class *= 'product_id']").each(function() {
          var id = $(this).val();
          var qty = $('.buy_qty'+id).val();
          var product_name = $('.product_name'+id).val();          
          sum += parseInt(qty) ;
          if (parseInt(qty) > 0) {             
            var house_no = $('.house_no'+id).val();
            var room_no = $('.room_no'+id).val(); 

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
            url:"<?php echo e(route('purchase.product-add-warranty-repair-cart')); ?>",
            data:formData,
            success:function(result){
              if (edit == 'edit') {
                $('.result_show').addClass('d-none');
                $('#edit_cart_result').append(result);
                $('#add_product_result_show').html('');
                $('.empty').addClass('d-none');
                $('html, body').animate({
                  scrollTop: $('#edit_cart_result').offset().top
                }, 500);
              }else{
                $('.result_show').addClass('d-none');
                $('.cart').removeClass('d-none');
                $('#cart_result').append(result);
                $('#add_product_result_show').html('');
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
          url:"<?php echo e(route('purchase.warranty-repair-cart-edit')); ?>",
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
            var house_no = $('.house_no'+id).val();
            var room_no = $('.room_no'+id).val(); 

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
          swal(error_msg)
        }else{
          $.ajax({
            type:'post',
            url:"<?php echo e(route('purchase.warranty-repair-cart-update')); ?>",
            data:data,
            success:function(result){
              var id = $('#cart_update').val();
              if (result == 0) {
                $('html, body').animate({
                  scrollTop: $('.edit_row'+id).offset().top
                }, 500);
                $('.edit_row'+id).remove(); 
                $('.result_show').addClass('d-none');
                $('#add_product_result_show').html('');                
              }else{
                $('.edit_row'+id).html(result);
                $('.result_show').addClass('d-none');
                $('#add_product_result_show').html('');
                $('html, body').animate({
                  scrollTop: $('.edit_row'+id).offset().top
                }, 500);
              }          
              
            }
          });
        }
      }




      /// new stock function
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

        $('.form_type_new').addClass('radio-active-lg').removeClass('radio-inactive-lg');
        $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
        $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
        $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
      }



        //// clear function
      function clearf() {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.warranty-repair-cart-clear')); ?>",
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

            $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
            $('.form_type_clear').addClass('radio-active-lg').removeClass('radio-inactive-lg');
            $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
            $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
          }
        });
      }


      /// edit stock function
      function edit_stockf() {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.warranty-repair-cart-clear')); ?>",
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

            $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
            $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
            $('.form_type_edit').addClass('radio-active-lg').removeClass('radio-inactive-lg');
            $('.form_type_delete').removeClass('radio-active-lg').addClass('radio-inactive-lg');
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

        $('.form_type_new').removeClass('radio-active-lg').addClass('radio-inactive-lg');
        $('.form_type_clear').removeClass('radio-active-lg').addClass('radio-inactive-lg');
        $('.form_type_edit').removeClass('radio-active-lg').addClass('radio-inactive-lg');
        $('.form_type_delete').addClass('radio-active-lg').removeClass('radio-inactive-lg');
        $.ajax({
          type:'post',
          url:"<?php echo e(route('purchase.warranty-repair-cart-clear')); ?>",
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
        var check_qty = 0;
        var supplier_type_id = $('#supplier_type_id').val();
        var supplier_category_id = $('#supplier_category_id').val();
        var supplier = $('#supplier').val();
        var customer_id = $('#customer_id').val();
        var supplier_invoice = $('#supplier_invoice').val();
        var invoice = $('#invoice').val();
        var purchase_by = $('#purchase_by').val();

        var msg = '';
        $('.check_qty').each(function() {
          check_qty = $(this).val();
          return false;
        });

        if (check_qty == 0) {
          msg += "Product is required is requird!\n";
        }
        if (purchase_type == '') {
          msg += "Stock in type is requird!\n";
        }else{
          if (purchase_type == 'warranty_stock'){
            if (supplier_type_id == '') {
              msg += "Supplier type is requird!\n";
            } 
            if (supplier_category_id == '') {
              msg += "Supplier category is requird!\n";
            } 
            if (supplier == '') {
              msg += "Supplier is requird!\n";
            }
          }else{
            if (customer_id == '') {
              msg += "Factory is requird!\n";
            }
          }
        }          
         
        if (supplier_invoice == '') {
          msg += "Invoice/Gate pass is requird!\n";
        }
        
        if (invoice == '') {
          msg += "Invoice/Gate pass picture is requird!\n";
        }
        if (purchase_by == '') {
          msg += "Purchase by is requird!\n";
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
        var check_qty = 0;
        var supplier_type_id = $('#esupplier_type_id').val();
        var supplier_category_id = $('#esupplier_category_id').val();
        var supplier = $('#esupplier').val();
        var customer_id = $('#ecustomer_id').val();
        var supplier_invoice = $('#esupplier_invoice').val();
        var purchase_by = $('#epurchase_by').val();

        var msg = '';
        $('.check_qty').each(function() {
          check_qty = $(this).val();
          return false;
        });

        if (check_qty == 0) {
          msg += "Product is required is requird!\n";
        }
        if (purchase_type == '') {
          msg += "Stock in type is requird!\n";
        }else{
          if (purchase_type == 'warranty_stock'){
            if (supplier_type_id == '') {
              msg += "Supplier type is requird!\n";
            } 
            if (supplier_category_id == '') {
              msg += "Supplier category is requird!\n";
            } 
            if (supplier == '') {
              msg += "Supplier is requird!\n";
            }
          }else{
            if (customer_id == '') {
              msg += "Factory is requird!\n";
            }
          }
        }          
         
        if (supplier_invoice == '') {
          msg += "Invoice/Gate pass is requird!\n";
        }
        
        if (purchase_by == '') {
          msg += "Purchase by is requird!\n";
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



     


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/new_stock/warranty_repair.blade.php ENDPATH**/ ?>