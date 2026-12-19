

<?php $__env->startSection('title','Workshop Challan'); ?>

<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('/css/bootstrap-datepicker.css')); ?>">
<style type="text/css"></style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-codiepie"></i> Workshop Challan </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Workshop Challan</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <?php
  $cart = Session::get('workshop_cart');
  $master = Session::get('workshop_master_cart');
  $workshop = Session::get('workshop_edit_cart');
  $company_id = Auth::user()->company_id;
  $total_amount = 0;
  if (isset($cart)) {
    $display = '';
    $edisplay = '';
    $checked = 'checked';
    $echecked = '';
    $sdisplay = 'd-none';
    $supplier_id = '';
  }else{
    if (isset($workshop)) {
      $display = 'd-none';
    }else{
      $display = '';
    }
    if (isset($master)) {
      $edisplay = 'd-none';
      $echecked = 'checked';
      $checked = '';
      $sdisplay = '';
      foreach ($master as $key => $value) {
        if ($value['workshop_challan_no'] != '') {
          $supplier_id = $value['supplier_id'];
          $challan_no = $value['workshop_challan_no'];
          $workshop_m = App\Model\Workshop_challan_master::where('company_id', $company_id)->where('supplier_id', $supplier_id)->get();    
          break;
        }
      } 
    }else{
      $edisplay = '';
      $checked = 'checked';
      $echecked = '';
      $sdisplay = 'd-none';
      $supplier_id = '';
    }
  }
  ?>
    
  <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
  <input type="hidden" name="" id="cart_update" value="">
  
  
  <div class="row content-background mt-2 p-2">
    <div class="px-1 col-md-2">
      <div class="form-group mb-0 <?php echo e($checked == 'checked'? "radio-active":"radio-inactive"); ?> form_type_new " onclick="newf()">
        <input class="custom_form-check-input" name="challan" type="radio" value="new" id="new" <?php echo e($checked); ?>>
        <label class="form-check-label font-weight-bold" for="new"> New Challan </label>
      </div>
    </div>

    <div class="px-1 col-md-2">
      <div class="form-group mb-0 radio-inactive form_type_clear" onclick="clearf()" >
        <input class="custom_form-check-input" name="challan" type="radio" value="clear" id="clear" >
        <label class="form-check-label font-weight-bold" for="clear"> Clear All </label>
      </div>
    </div>

    <div class="px-1 col-md-2">
      <div class="form-group mb-0 <?php echo e($echecked == 'checked'? "radio-active":"radio-inactive"); ?> form_type_edit" onclick="editf()" >
        <input class="custom_form-check-input" name="challan" type="radio" value="edit" id="edit" <?php echo e($echecked); ?>>
        <label class="form-check-label font-weight-bold" for="edit"> Edit Challan </label>
      </div>
    </div>
    

    <div class="px-1 col-md-2">
      <div class="form-group mb-0 radio-inactive form_type_delete" onclick="deletef()">
        <input class="custom_form-check-input" name="challan" type="radio" value="delete" id="delete" >
        <label class="form-check-label font-weight-bold" for="delete"> Delete Challan </label>
      </div>
    </div>
    <div class="px-1 col-md-4"></div>
  </div>

      
    <div class="content-background mt-2 p-2 <?php echo e($sdisplay); ?> row edit_customer">
      <div class="px-1 col-md-9 mb-0">
        <div class="form-group">
          <label for="esupplier_ide" class="font-weight-bold mb-0">workshop:</label>
            <select name="" id="esupplier_ide" class="form-control">
              <option value="">Select workshop</option>
              <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->supplier_id); ?>" <?php echo e(($supplier_id == $data['supplier_id'])? 'selected':''); ?> ><?php echo e($data->company_name); ?>, <?php echo e($data->address); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
      </div>

      <div class="px-1 col-md-3 <?php echo e($sdisplay); ?> edit_workshop">
        <div class="form-group ">
          <label for="workshop" class="font-weight-bold mb-0">Challan No:</label>
          <select name="" id="workshop" class="form-control">
            <?php if(isset($master)): ?>
              <option value="">Select Challan No</option>
              <?php $__currentLoopData = $workshop_m; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->workshop_challan_no); ?>" <?php echo e($data->workshop_challan_no == $challan_no ? 'selected':''); ?> ><?php echo e($data->workshop_challan_no); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
          </select>
        </div>
      </div>
    </div>
      


      
    <div class="content-background mt-2 p-2 d-none row delete_workshop_search">
      <div class="px-1 col-md-6">
        <div class="form-group">
          <label for="dsupplier_id" class="font-weight-bold mb-0">Workshop:</label>
          <select name="" id="dsupplier_id" class="form-control">
            <option value="">Select Workshop</option>
            <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->supplier_id); ?>" ><?php echo e($data->company_name); ?>, <?php echo e($data->address); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      <div class="px-1 col-md-6 d-none delete_workshop">
        <div class="form-group">
          <label for="dworkshop" class="font-weight-bold mb-0">Challan No: </label>
          <select name="" id="dworkshop" class="form-control">
            </select>
        </div>
      </div>
    </div>
      


    
    <div class="content-background mt-2 p-2 row " id="type" >
      <div class="px-1 col-md-3">
        <div class="form-group" >
          <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
          <select name="type_id" id="product_type" class="form-control" required="true" >
            <option value="">Select Product Type </option>            
            <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?></option>                 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>             
          </select>
        </div>
      </div>
      
      <div class="px-1 col-md-3">
       <div class="form-group d-none " id="category">
          <label for="category_result" class="font-weight-bold mb-0">Product Category : </label>
          <select name="category_id" id="category_result" class="form-control" required="true" ></select>
        </div>
          
        <div class="form-group d-none" id="category_empty">
          <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found. </label>
          <br>
          <a href="<?php echo e(route('product.category')); ?>" class="btn btn-sm btn-primary">Create Category</a>
        </div>  
      </div>

      <div class="px-1 col-md-3">
        <div class="form-group d-none  " id="sub_category">
          <label for="exampleInputEmail1" class="font-weight-bold mb-0">Product Sub Category : </label>
          <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  ></select>
        </div>            
            
        <div class="form-group d-none " id="sub_category_empty">
          <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
          <br>
          <a href="<?php echo e(route('product.subcategory')); ?>" class="btn btn-sm btn-primary">Create Sub Category</a>
        </div>
      </div>

      <div class="px-1 col-md-3">
        <div class="form-group d-none " id="brand">
          <label class="font-weight-bold mb-0">Brand : </label>            
          <select name="brand_id" id="brand_result" class="form-control" required="true"  ></select>             
        </div>

          
        <div class="form-group d-none" id="brand_empty">
          <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Brand not found. </label>
          <br>
          <a href="<?php echo e(route('product.brand')); ?>" class="btn btn-sm btn-primary">Create Brand</a>              
        </div>
      </div>
    </div>


    <div class="content-background mt-2 p-2  row d-none  category_sec">
      <div class="px-1 col-md-2">
        
        <div class="form-check">
          <input class="form-check-input" name="ss" type="radio" value="all" id="all" onclick="all_showf()" checked="true">
          <label class="form-check-label" for="all">
            Show All
          </label>
        </div>

      </div>

      <div class="px-1 col-md-2">
        <div class="form-check ">
          <input class="form-check-input" name="ss" type="radio" value="search" id="search" onclick="searchf()" >
          <label class="form-check-label" for="search">
            Search Product
          </label>
        </div>

      </div>
      <div class="px-1 col-md-7 ">
          <div class="form-group product_search d-none">
            <input type="text" name="" class="form-control" id="search_product" onkeyup="search_productf()" placeholder="Search product with product name...." autocomplete="off" >
          </div>
      </div>
    </div>  
    
    
   
    
      
    <div class="row content-background mt-2 p-2 d-none result_show">
      <form  action="" method="post" id="add_cart_submit" >
        <?php echo csrf_field(); ?>
        <div class="px-1 col-md-12  ">
          <input type="hidden" class="form-control edit_value" name="edit" value="" readonly="true"> 
          <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
            <thead class="font-weight-bold bg-primary">            
              <th>Product</th>
              <th>Brand</th>
              <th>Qty</th>               
            </thead>
            <tbody id="add_product_result_show"></tbody>
          </table>           
        </div>
        <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="add_cartf()">Product Add</button>
        <button type="button" class="btn btn-danger mr-1 enter_btn btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

      </form> 
    </div>

    
    <div class="row content-background mt-2 p-2 product_edit_section d-none">
      <form  action="" method="post" id="edit_submit" class=" ">
        <?php echo csrf_field(); ?>
          <div class="px-1 col-md-12  ">
           
            <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">
              
                <th>Product</th>
                <th>Brand</th>
                <th>Qty</th>
              </thead>
              <tbody id="edit_product_result_show">
              </tbody>
            </table>
             
          </div>

          <button type="button" class="btn btn-primary update_btn btn-sm mb-3 float-right"  onclick="update_cartf(id)" >Update</button>
          <button type="button" class="btn btn-danger mr-1  btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

      </form> 
    </div>

    
    <form action="<?php echo e(route('workshop-challan.store')); ?>" class="row content-background mt-2 p-2 <?php echo e($display); ?> cart_section" method="post" id="workshop_challan_form">
      <?php echo csrf_field(); ?>
      <div class="px-1 col-md-2">
        <div class="form-group">
          <label for="challan_nosss" class="font-weight-bold mb-0"> Challan No: </label>
          <input type="text" name="challan_no"  class="form-control" id="challan_nosss" value="<?php echo e($challan_no); ?>" readonly="">
        </div>
      </div>

      <div class="px-1 col-md-4">
        <div class="form-group">
          <label for="supplier_id" class="font-weight-bold mb-0">Workshop: </label>
          <select name="supplier_id" id="supplier_id" class="form-control">
            <option value="">Select Workshop </option>
            <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?>, <?php echo e($data->address); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="px-1 col-md-4">
        <div class="form-group">
          <label for="factory_id" class="font-weight-bold mb-0">Factory: </label>
          <select name="factory_id" id="factory_id" class="form-control">
            <option value="">Select Factory </option>
            <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$dataf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($dataf->customer_id); ?>"><?php echo e($dataf->company_name); ?>, <?php echo e($dataf->location); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="px-1 col-md-2">
        <div class="form-group">
          <label for="refer_by" class="font-weight-bold mb-0">Refer By: </label>
          <select name="refer_by" id="refer_by" class="form-control refer_by">
            <option value="">Select Refer By</option>
            <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->last_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="px-1 col-md-12">
        <label for="note" class="font-weight-bold mb-0">Note: </label>
        <input type="text" name="note" class="form-control note" id="note" maxlength="255" placeholder="Enter note..." >
      </div>

      <div class="px-1 col-md-12 mt-3">           
        <table class="table table-hover table-striped" id="all_product_display" >
          <thead class="font-weight-bold bg-primary text-center">            
            <th>Product</th>
            <th>Brand</th>
            <th>Qty</th>
            <th>Action</th>              
          </thead>
          <tbody id="cart_result">
            <?php if(isset($cart)): ?>
              <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>                  
                <tr class="hide_row<?php echo e($data['product_id']); ?>"  >  
                  <td>
                    <input type="hidden" class="product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                    <input type="hidden" class="product_name<?php echo e($data['product_id']); ?>" name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                    <input type="hidden" class="brand_name<?php echo e($data['product_id']); ?>" name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                    <input type="hidden" class="brand_id<?php echo e($data['product_id']); ?>" name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 
                    <input type="hidden" class="product_unit<?php echo e($data['product_id']); ?>" name="product_unit[]" value="<?php echo e($data['product_unit']); ?>" readonly="true"> 
                    <?php if( $data['category_name'] == 'Inverter'): ?>
                      <?php echo e($data['category_name']); ?><br>
                    <?php endif; ?>
                    <?php echo e($data['sub_cat_name']); ?> <br>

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
                    <input type="text" class="form-control w-25 text-right qty<?php echo e($data['product_id']); ?>" name="qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                  </td>                      
                  <td>
                    <button type="button" class="btn btn-sm btn-primary product_sl<?php echo e($data['product_id']); ?>" onclick="product_slf('<?php echo e($data['product_id']); ?>')"> SL </button>

                    <!-- Serial modal start-->                    
                    <div class="modal fade text-dark" id="serial_modal<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="seriatiitle<?php echo e($data['product_id']); ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered " role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="seriatiitle<?php echo e($data['product_id']); ?>">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>                        
                        <div class="modal-body" id="modal_sl<?php echo e($data['product_id']); ?>">
                          <?php
                            $serial = App\Model\Product_serial::with('product')->where('company_id',Auth::user()->company_id)->where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();     
                          ?>
                          <?php if($data['product_unit'] == 'piece' || $data['product_unit'] == 'set'): ?> 
                            <?php for($data['qty']; $data['qty']>0; $data['qty']--): ?>
                              <div class="row serial_select<?php echo e($data['product_id']); ?>">
                                <div class="form-group col-8 offset-2 ">
                                  <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck<?php echo e($data['product_id']); ?> sl_duplicate_check<?php echo e($data['product_id']); ?>_<?php echo e($data['qty']); ?> " onchange="productSerialCheck('<?php echo e($data['product_id']); ?>_<?php echo e($data['qty']); ?>')" >
                                    <option value="">Select Product Serial</option>
                                    <?php $__currentLoopData = $serial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                      <option value="<?php echo e($value->product_sl); ?>" ><?php echo e($value->product_sl); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id<?php echo e($data['product_id']); ?>" name="product_sl_id[]" value="<?php echo e($data['product_id']); ?>"  autocomplete="off" >
                                  <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                                </div>
                              </div>                              
                            <?php endfor; ?>
                          <?php else: ?>
                            <div class="row serial_select<?php echo e($data['product_id']); ?>">
                              <div class="col-md-5 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Product Serial:</label>
                                  <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck<?php echo e($data['product_id']); ?> sl_duplicate_check<?php echo e($data['product_id']); ?>_1  " onchange="productSerialCheck('<?php echo e($data['product_id']); ?>_1')" >
                                    <option value="">Select Product Serial</option>
                                    <?php $__currentLoopData = $serial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                      <option value="<?php echo e($value->product_sl); ?>" ><?php echo e($value->product_sl); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id<?php echo e($data['product_id']); ?>" name="product_sl_id[]" value="<?php echo e($data['product_id']); ?>"  autocomplete="off" >
                                  
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                  <input type="number" class="form-control text-right px-1 lot_stock_qty<?php echo e($data['product_id']); ?>_1 " value="" readonly="true"  >
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                  <input type="number" class="form-control text-right px-1 qty_sl<?php echo e($data['product_id']); ?> qty_sl<?php echo e($data['product_id']); ?>_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('<?php echo e($data['product_id']); ?>_1')" onclick="lotSaleQtyf('<?php echo e($data['product_id']); ?>_1')" >              
                                </div>
                              </div>
                              <div class="col-md-1 px-1">
                                <div class="form-group mt-4">
                                  <i class="btn btn-primary fa fa-plus" onclick="addserialf('<?php echo e($data['product_id']); ?>')" ></i>
                                </div>
                              </div>
                            </div>
                          <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                      </div>
                    </div>
                    <!-- Serial modal end-->                    
                    <i class="btn btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" ></i>
                    <i class="btn btn-danger fa fa-close" onclick="product_removef('<?php echo e($data['product_id']); ?>')" ></i>
                  </td>                      
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
              <tr class="empty">
                <td colspan="6" class="font-weight-bold text-center">Product empty!!!</td>
              </tr>
            <?php endif; ?>
          </tbody>            
        </table>             
      </div>  
      <div class="col-4 offset-8 ">
        <button type="button" class="btn btn-primary enter_btn mb-3 float-right"  onclick="submitf()">Challan Submit</button>
      </div>       
    </form>
    




      
    <?php if(isset($master)): ?>  
      <form action="<?php echo e(route('workshop-challan.workshop-challan-update')); ?>" class="row content-background mt-2 p-2 edit_section" method="post" id="workshop_update">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($data['edit_status'] == 'locked'): ?>
            <div class="px-1 col-md-12">
              <span class="font-weight-bold p-2 text-right mb-2 text-danger">This Challan is Locked.</span>
            </div>
          <?php endif; ?>
          <div class="px-1 col-md-2">
            <div class="form-group">
              <label for="echallan_noe" class="font-weight-bold mb-0">Workshop Challan No:</label>
              <input type="text" name="challan_no"  class="form-control" id="echallan_noe" value="<?php echo e($data['workshop_challan_no']); ?>" readonly="true">
            </div>
          </div>

          <div class="px-1 col-md-4">
            <div class="form-group">
              <label for="esupplier_id" class="font-weight-bold mb-0">Workshop:</label>
              <select name="supplier_id" id="esupplier_id" class="form-control">
                <option value="">Select Workshop</option>
                <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($value->supplier_id); ?>" <?php echo e(($value->supplier_id == $data['supplier_id'])? 'selected':''); ?>><?php echo e($value->company_name); ?>, <?php echo e($value->address); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="px-1 col-md-4">
            <div class="form-group">
              <label for="efactory_id" class="font-weight-bold mb-0">Factory:</label>
              <select name="factory_id" id="efactory_id" class="form-control">
                <option value="">Select Factory</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($value->customer_id); ?>" <?php echo e(($value->customer_id == $data['factory_id'])? 'selected':''); ?>><?php echo e($value->company_name); ?>, <?php echo e($value->location); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="px-1 col-md-2">
            <div class="form-group">
              <label for="erefer_by" class="font-weight-bold mb-0">Refer By: </label>
                  <select name="refer_by" id="erefer_by" class="form-control erefer_by" >
                  <option value="">Select Refer By</option>
                  <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $datae): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($datae->emp_id); ?>" <?php echo e($datae->emp_id == $data['refer_by']? 'selected':''); ?>  ><?php echo e($datae->first_name); ?> <?php echo e($datae->last_name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
          </div>

          <div class="px-1 col-md-12">
            <div class="form-group">
              <label for="enote" class="font-weight-bold mb-0">Note: </label>
              <input type="text" name="note" class="form-control enote" id="enote" value="<?php echo e($data['note']); ?>"  maxlength="255" placeholder="Enter note..." >
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <div class="px-1 col-md-12 ">           
          <table class="table table-hover table-striped  p-3 px-3 mb-0" id="all_product_display" >
            <thead class="font-weight-bold bg-primary">            
              <th>Product</th>
              <th>Brand</th>
              <th>Qty</th>
              <th>Action</th>              
            </thead>
            <tbody id="edit_cart_result">                   
              <?php $__currentLoopData = $workshop; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>    
                <?php
                  $serial = App\Model\Product_serial::where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('product_sl', '!=','S0')->where('status', 1)->first(); 
                  $loccat = App\Model\Product_serial::where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('product_sl', '=','S0')->where('status', 1)->first();
                ?>            
                <tr class="hide_row<?php echo e($data['product_id']); ?> "  >  
                  <td>
                    <input type="hidden" class="product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                    <input type="hidden" class="product_name<?php echo e($data['product_id']); ?>" name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                    <input type="hidden" class="brand_name<?php echo e($data['product_id']); ?>" name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                    <input type="hidden" class="brand_id<?php echo e($data['product_id']); ?>" name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 
                    <input type="hidden" class="product_unit<?php echo e($data['product_id']); ?>" name="product_unit[]" value="<?php echo e($data['product_unit']); ?>" readonly="true">                   
                    <?php if( $data['category_name'] == 'Inverter'): ?>
                          <?php echo e($data['category_name']); ?><br>
                    <?php endif; ?>
                    <?php echo e($data['sub_cat_name']); ?> <br>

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
                    <input type="text" class="form-control w-25 text-right qty<?php echo e($data['product_id']); ?>" name="qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                  </td>
                  <td> 
                    <button type="button" class="btn btn-sm btn-primary product_sl<?php echo e($data['product_id']); ?>" onclick="product_slf('<?php echo e($data['product_id']); ?>')" id="<?php echo e($data['product_id']); ?>"> SL </button>
                        <!-- Serial modal start-->                    
                    <div class="modal fade text-dark" id="serial_modal<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="titlePr<?php echo e($data['product_id']); ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered " role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="titlePr<?php echo e($data['product_id']); ?>">Product Serial</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        
                        <div class="modal-body" id="modal_sl<?php echo e($data['product_id']); ?>">
                          <?php
                            $serial = App\Model\Product_serial::with('product')->where('company_id',Auth::user()->company_id)->where('product_id', $data['product_id'])->where('checked', 1)->where('qty', '>',0)->where('status', 1)->get();     
                          ?>
                          <?php if($data['product_unit'] == 'piece' || $data['product_unit'] == 'set'): ?> 
                            <?php for($data['qty']; $data['qty']>0; $data['qty']--): ?>
                              <div class="row serial_select<?php echo e($data['product_id']); ?>">
                                <div class="form-group col-8 offset-2 ">
                                  <select name="product_sl[]" class="form-control mb-1 product_slcheck product_slcheck<?php echo e($data['product_id']); ?> sl_duplicate_check<?php echo e($data['product_id']); ?>_<?php echo e($data['qty']); ?> " onchange="productSerialCheck('<?php echo e($data['product_id']); ?>_<?php echo e($data['qty']); ?>')" >
                                    <option value="">Select Product Serial</option>
                                    <?php $__currentLoopData = $serial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                      <option value="<?php echo e($value->product_sl); ?>" ><?php echo e($value->product_sl); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id<?php echo e($data['product_id']); ?>" name="product_sl_id[]" value="<?php echo e($data['product_id']); ?>"  autocomplete="off" >
                                  <input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >
                                </div>
                              </div>                              
                            <?php endfor; ?>
                          <?php else: ?>
                            <div class="row serial_select<?php echo e($data['product_id']); ?>">
                              <div class="col-md-5 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Product Serial:</label>
                                  <select name="product_sl[]" class="form-control px-1 mb-1 product_slcheck product_slcheck<?php echo e($data['product_id']); ?> sl_duplicate_check<?php echo e($data['product_id']); ?>_1  " onchange="productSerialCheck('<?php echo e($data['product_id']); ?>_1')" >
                                    <option value="">Select Product Serial</option>
                                    <?php $__currentLoopData = $serial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                      <option value="<?php echo e($value->product_sl); ?>" ><?php echo e($value->product_sl); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </select>
                                  <input type="hidden" class="form-control mb-1 product_sl_id<?php echo e($data['product_id']); ?>" name="product_sl_id[]" value="<?php echo e($data['product_id']); ?>"  autocomplete="off" >
                                  
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Stock Qty:</label>
                                  <input type="number" class="form-control text-right px-1 lot_stock_qty<?php echo e($data['product_id']); ?>_1 " value="" readonly="true"  >
                                </div>
                              </div>
                              <div class="col-md-3 px-1">
                                <div class="form-group">
                                  <label class="font-weight-bold mb-0" >Sale Qty:</label>
                                  <input type="number" class="form-control text-right px-1 qty_sl<?php echo e($data['product_id']); ?> qty_sl<?php echo e($data['product_id']); ?>_1 " name="qty_sl[]" value="" onkeyup="lotSaleQtyf('<?php echo e($data['product_id']); ?>_1')" onclick="lotSaleQtyf('<?php echo e($data['product_id']); ?>_1')" >              
                                </div>
                              </div>
                              <div class="col-md-1 px-1">
                                <div class="form-group mt-4">
                                  <i class="btn btn-primary fa fa-plus" onclick="addserialf('<?php echo e($data['product_id']); ?>')" ></i>
                                </div>
                              </div>
                            </div>
                          <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                      </div>
                    </div>

                     <!-- Serial modal end-->
                    
                    <i class="btn btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" ></i>
                    <i class="btn btn-danger fa fa-close" onclick="product_removef('<?php echo e($data['product_id']); ?>')" ></i>
                  </td> 
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                    
            </tbody>
          </table> 
        </div>              
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
          <?php if($data['edit_status'] == 'open'): ?>
            <div class="col-4 offset-8 mt-2">
              <button type="button" class="btn bg-primary enter_btn  mb-3 float-right"  onclick="updatef()">Challan Update</button>
            </div>
          <?php else: ?>
            <div class="col-4 offset-8 mt-2">
              <button type="button" class="btn bg-primary enter_btn  mb-3 float-right" disabled="true" >Challan Update</button>
            </div>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </form>       
    <?php endif; ?>
      


        
    <form action="<?php echo e(route('workshop-challan.workshop_delete_submit')); ?>" method="post" class="content-background mt-2 p-2 d-none delete_form_section row">
      <?php echo csrf_field(); ?>
      <div class="delete_result_show"></div>
    </form>
        

  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script>

    var token = $('#token').val();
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
      

    //alert(type);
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
  });


    /// subcategory on change function
  $('#sub_cat_result').change(function(){$('.result_show').addClass('d-none');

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
          var edit = $("input:radio[name=challan]:checked").val();        
            if (check == 'all') {
              $('.product_search').addClass('d-none');
               $.ajax({
                type:'post',
                url:"<?php echo e(route('workshop-challan.search-workshop-product')); ?>",
                data:{
                  'sub_category_id':sub_category_id,'brand_id':brand_id, '_token':token,
                },
                success:function(result){ 

                  $('#add_product_result_show').html(result);
                  $('.result_show').removeClass('d-none');
                  $('.enter_btn').removeClass('d-none');
                  $('.edit_btn').addClass('d-none');
                  $('.product_search').addClass('d-none');
                  $('#search_product').val('');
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
            $('.product_search').removeClass('d-none');
          }
             
          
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
              url:"<?php echo e(route('workshop-challan.search_bill_product')); ?>",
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
      //console.log('he')
      $('#add_product_result_show').html('');
      $('.result_show').addClass('d-none');
      $('.product_search').removeClass('d-none');
    }


      /// product search function
    function search_productf() {
     // console.log('sdfs');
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
          url:"<?php echo e(route('workshop-challan.single_product_search')); ?>",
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




  function add_cartf() {
    var sum = 0;
    var error = '';
    var result = '';
    var summ = 0;
    $("input[class *='product_id']").each(function(){
      var id = $(this).val();
      var qty = $('.buy_qty'+id).val();
      sum +=qty;
      
    });

    if (sum == 0) {
      swal("Opps!!! You don't select any product.");
    }else{
      var data = $('#add_cart_submit').serialize();
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('workshop-challan.product-add-cart')); ?>",
        success:function(result){
          var edit = $("input:radio[name=challan]:checked").val(); 
          $('.empty').addClass('d-none');
          if(edit == 'edit'){                       
            $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#edit_cart_result').prepend(result);
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none'); 
          }else{
           $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#cart_result').prepend(result);                
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none'); 
            $('.cart_section').removeClass('d-none'); 
          }
        }
      });
    }
  }


  function update_cartf(id) {
    var sum = 0;
    var error = '';
    var result = '';
    var summ = 0;

    $("input[class *='product_id']").each(function(){
      var id = $(this).val();
      var qty = $('.qty'+id).val();
      sum +=qty;      
    });

    if(error == 'error'){
      swal(result);
    }else{
      var data = $('#edit_submit').serialize();
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('workshop-challan.product-cart-update')); ?>",
        success:function(result){
          if (result == 0) {
            $('.hide_row'+id).remove();
          }else{
            $('.hide_row'+id).html(result);
          }
          $('.product_edit_section').addClass('d-none');
          $('#edit_product_result_show').html('');
        }
      });
    }
  }

  /// product edit funcstin
  function product_editf(id) {
    var edit = $("input:radio[name=challan]:checked").val(); 
    $.ajax({
      type:'post',
      url:"<?php echo e(route('workshop-challan.product-edit')); ?>",
      data:{
        'product_id':id, 'edit':edit, '_token':token,
      },
      success:function(result){
        $('.product_edit_section').removeClass('d-none');
        $('#edit_product_result_show').html(result);
        $('.update_btn').attr("id",id);
      }
    });
  }

    /// product remove funcstin
  function product_removef(id) {
    var edit = $("input:radio[name=challan]:checked").val(); 
    $.ajax({
      type:'post',
      url:"<?php echo e(route('workshop-challan.product-remove')); ?>",
      data:{
        'product_id':id, 'edit':edit, '_token':token,
      },
      success:function(result){
        $('.hide_row'+id).remove();
        $('.product_edit_section').addClass('d-none');
        $('#edit_product_result_show').html('');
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


 





    /// challan submit function
    function submitf() {
      var error = '';
      var result = '';
      var supplier_id = $('#supplier_id').val();
      var factory_id = $('#factory_id').val();
      var refer_by = $('#refer_by').val();

      if (supplier_id == '' ) {
        error = "error";
        var txt = 'Workshop is required'; 
        result +='\n'+txt;
      }
      if (factory_id == '' ) {
        error = "error";
        var txt = 'Factory is required'; 
        result +='\n'+txt;
      }
      if (refer_by == '' ) {
        error = "error";
        var txt = 'Refer by is required'; 
        result +='\n'+txt;
      }

      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.qty'+id).val();
        var product_name = $('.product_name'+id).val();
        var product_unit = $('.product_unit'+id).val();
        var input = "select[class *='product_slcheck"+id+"']";            
        if (product_unit == 'piece' || product_unit == 'set') {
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
        }else{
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

          var lot_qty_check = "input[class *= 'qty_sl"+id+"']";
          var lot_sale_qty = 0;
          $(lot_qty_check).each(function(){
            var lotqty = $(this).val();
            if (lotqty == '' || lotqty == 0) {
              error = "error";
              var txt = 'Select '+product_name+' '+'Serial No'; 
              result +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }else{
              lot_sale_qty = parseFloat(lot_sale_qty) + parseFloat(lotqty);
            }
          });
          if (parseFloat(lot_sale_qty) != parseFloat(qty)) {
            error = "error";
            var txt = 'Select '+product_name+' '+'Serial No'; 
            result +='\n'+txt;
            $('.product_sl'+id).css('border','1px solid red');
          }
        } 
      });
      
      if(error == 'error'){
        swal(result);
      }else{
        $('#loader').removeClass('d-none');
        $('#workshop_challan_form').submit();        
      }     
    }


    /// challan udpate function
    function updatef() {
      var error = '';
      var result = '';
      var supplier_id = $('#esupplier_id').val();
      var factory_id = $('#efactory_id').val();
      var refer_by = $('#erefer_by').val();

      if (supplier_id == '' ) {
        error = "error";
        var txt = 'Workshop is required'; 
        result +='\n'+txt;
      }
      if (factory_id == '' ) {
        error = "error";
        var txt = 'Factory is required'; 
        result +='\n'+txt;
      }
      if (refer_by == '' ) {
        error = "error";
        var txt = 'Refer by is required'; 
        result +='\n'+txt;
      }

      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.qty'+id).val();
        var product_name = $('.product_name'+id).val();
        var product_unit = $('.product_unit'+id).val();
        var input = "select[class *='product_slcheck"+id+"']";            
        if (product_unit == 'piece' || product_unit == 'set') {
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
        }else{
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

          var lot_qty_check = "input[class *= 'qty_sl"+id+"']";
          var lot_sale_qty = 0;
          $(lot_qty_check).each(function(){
            var lotqty = $(this).val();
            if (lotqty == '' || lotqty == 0) {
              error = "error";
              var txt = 'Select '+product_name+' '+'Serial No'; 
              result +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }else{
              lot_sale_qty = parseFloat(lot_sale_qty) + parseFloat(lotqty);
            }
          });
          if (parseFloat(lot_sale_qty) != parseFloat(qty)) {
            error = "error";
            var txt = 'Select '+product_name+' '+'Serial No'; 
            result +='\n'+txt;
            $('.product_sl'+id).css('border','1px solid red');
          }
        } 
      });
      
      if(error == 'error'){
        swal(result);
      }else{
        $('#loader').removeClass('d-none');
        $('#workshop_update').submit();        
      }     
    }


    /// edit stock function
    function editf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.clear-all')); ?>",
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
          $('.delete_workshop_search').addClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('.delete_workshop').addClass('d-none');
          $('#dsupplier_id').val('');
          $('.custom_form-check-input').prop('checked', false);
          $('#edit').prop('checked', true);

          $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_edit').addClass('radio-active').removeClass('radio-inactive');
          $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
        }
      });
      
    }

        /// edit stock function
    function deletef() {
      $('.edit_section').addClass('d-none').html('');
      $('.edit_customer').addClass('d-none');
      $('#type').addClass('d-none');
      $('#esupplier_ide').val('');
      $('.new_stock_section').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.delete_workshop_search').removeClass('d-none');
      $('.edit_master_section').addClass('d-none');
      $('.edit_workshop').addClass('d-none');
      $('.cart_section').addClass('d-none');
      $('.custom_form-check-input').prop('checked', false);
      $('#delete').prop('checked', true);

      $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
      $('.form_type_delete').addClass('radio-active').removeClass('radio-inactive');
    }


    /// edit stock function
    function newf() { 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.new_stock_section').removeClass('d-none');
          $('.edit_section').addClass('d-none').html('');
          $('.edit_customer').addClass('d-none');
          $('.edit_workshop').addClass('d-none');
          $('#esupplier_ide').val('');
          $('.delete_workshop_search').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('#type').removeClass('d-none');
          $('.delete_workshop').addClass('d-none');
          $('.cart_section').removeClass('d-none');
          $('.empty').removeClass('d-none');
          $('#dsupplier_id').val('');
          $('.custom_form-check-input').prop('checked', false);
          $('#new').prop('checked', true);

          $('.form_type_new').addClass('radio-active').removeClass('radio-inactive');
          $('.form_type_clear').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');
        }
      });
    }



    //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.clear-all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          var html = '<tr class="empty">                    <td colspan="6" class="font-weight-bold text-center">Product empty!!!</td>                  </tr>';
          $('.new_stock_section').addClass('d-none');
          $('.edit_stock_section').addClass('d-none');
          $('.result_show').addClass('d-none');
          $('#supplier_id').val('');
          $('.edit_section').addClass('d-none').html('');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          $('.cart_section').addClass('d-none');
          $('#cart_result').html('');
          $('#cart_result').html(html);
          $('.product_edit_section').addClass('d-none');
          $('#category').addClass('d-none');
          $('#category_empty').addClass('d-none');
          $('#sub_category').addClass('d-none');
          $('#sub_category_empty').addClass('d-none');
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
          $('.category_sec').addClass('d-none');
          $('.edit_customer').addClass('d-none');
          $('.edit_workshop').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_workshop_search').addClass('d-none');
          $('.delete_workshop').addClass('d-none');
          $('#dsupplier_id').val('');
          $('#edit_product_result_show').html('');
          $('#type').addClass('d-none');
          $('#product_type').val('');
          $('#esupplier_ide').val('');
          $('.empty').removeClass('d-none');
          $('.etotal_amount').val('0');         
          $('.egrand_amount').val('0');    
          $('.evat_amount').val('0');  
          $('.total_amount').val('0');         
          $('.grand_amount').val('0');    
          $('.vat_amount').val('0');
          $('.custom_form-check-input').prop('checked', false);
          $('#clear').prop('checked', true);

          $('.form_type_new').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_clear').addClass('radio-active').removeClass('radio-inactive');
          $('.form_type_edit').removeClass('radio-active').addClass('radio-inactive');
          $('.form_type_delete').removeClass('radio-active').addClass('radio-inactive');          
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

    /// discount function




      //// supplier change funciton
    function supplierf(id) {
      $('.show_supplier_id').val(id); 
    }


    function factoryf(id) {
      $('.show_factory_id').val(id); 
    }

    function notef(value) {
      $('.show_note').val(value); 
    }


    function refer_byf(value) {
      $('.show_refer_by').val(value); 
    }

    function supplieref(id) {
      $('.eshow_supplier_id').val(id); 
    }

    function factoryef(id) {
      $('.eshow_factory_id').val(id); 
    }

    function noteef(value) {
      $('.eshow_note').val(value); 
    }


    function refer_byef(value) {
      $('.eshow_refer_by').val(value); 
    }

        //// customer onchange funciton
    $('#qu_edit_supplier_id').change(function(){
      var supplier_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.customer_info')); ?>",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          var data = JSON.parse(result);
          $('.eshow_attn_person').val(data.attn_name);
          $('.eshow_cc_person').val(data.cc_name);
          $('.eshow_supplier_id').val(supplier_id);
          
        }
      })
    });


    //// edit customer onchange funciton
    $('#esupplier_ide').change(function(){
      var supplier_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.workshop-challan-select')); ?>",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('#workshop').html(result);
          $('.edit_workshop').removeClass('d-none');

        }
      })
    });

        //// edit customer onchange funciton
    $('#dsupplier_id').change(function(){
      var supplier_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.workshop-challan-select')); ?>",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('#dworkshop').html(result);
          $('.delete_workshop').removeClass('d-none');
          $('.delete_form_section').addClass('d-none');
          $('.delete_result_show').html('');
          

        }
      })
    });

    /// workshop on change function
    $('#workshop').change(function(){
      var workshop = $(this).val();
      var supplier_id = $('#esupplier_ide').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.workshop_product')); ?>",
        data:{
          'supplier_id':supplier_id, 'challan_no':workshop, '_token':token,
        },
          success:function(result){
            if (result == 1) {
              window.location.href = "<?php echo e(route('workshop-challan.create')); ?>";
            }

          }
      })
    });

        /// workshop on change function
    $('#dworkshop').change(function(){
      var workshop = $(this).val();
      var supplier_id = $('#dsupplier_id').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.workshop_product_delete')); ?>",
        data:{
          'supplier_id': supplier_id, 'challan_no': workshop, '_token': token,
        },
          success:function(result){
            $('.delete_form_section').removeClass('d-none');
            $('.delete_result_show').html(result);
          }
      })
    });





         /// new product qty after prodduct sl function
    function product_slf(id){   
      var qty = $('.qty'+id).val();
      var product_unit = $('.product_unit'+id).val();
      var total = $('.product_slcheck'+id).length;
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
              console.log(result);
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

    // product serial function
    function productSerialCheck(id) {
      var form_type = $("input:radio[name=stock]:checked").val();
      var data = id.split("_");
      var selected_sl = $('.sl_duplicate_check'+id).val();
      var sum = 0;
      var input = "select[class *='product_slcheck"+data[0]+"']";
      if (form_type == 'edit') {
        var bill_no = $('#ebill_no').val();
      }else{
        var bill_no = '';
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
              'product_id':data[0], 'product_sl':selected_sl , 'form_type':form_type, 'bill_no':bill_no, '_token':token,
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


        var last_id = 2;
    // add product serial function
    function addserialf(id) {
      var form_type = $("input:radio[name=challan]:checked").val();
      var product_unit = $('.product_unit'+id).val();
      var bill_no = '';      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('bill.product-serial-add')); ?>",
        data:{
          'product_id':id, 'product_unit':product_unit, 'bill_no':bill_no, 'last_id':last_id, 'form_type':form_type, '_token':token,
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





  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/workshop/challan_create.blade.php ENDPATH**/ ?>