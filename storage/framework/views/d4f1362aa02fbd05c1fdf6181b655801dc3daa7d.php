

<?php $__env->startSection('title','Manual Quotation'); ?>

<?php $__env->startPush('css'); ?>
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
  input{
    line-height: 0px;
  }


</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i> Manual Quotation </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Quotation</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <?php

  $cart = Session::get('mquotation_cart');
  $master = Session::get('mquotation_master_cart');
  $quotation = Session::get('mquotation_edit_cart');
  $company_id = Auth::user()->company_id;  
  
  $total_amount = 0;
  if (isset($cart)) {
    $display = '';
    $edisplay = '';
    $checked = 'checked';
    $echecked = '';
    $sdisplay = 'd-none';
    $customer_id = '';
  }else{
    if (isset($quotation)) {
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
        if ($value['qut_no'] != '') {
          $customer_id = $value['customer_id'];
          $qut_no = $value['qut_no'];
          $user_id = Auth::user()->emp_id;
          $quotation_m = App\Model\Quotation_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('user_id', $user_id)->get();
          $vat = $value['vat'];
          $discount = $value['discount'];
          $vat_type = $value['vat_type'];
          $qut_type = $value['qut_type'];
          break;
        }

      }
      $etotal_amount = 0;
      foreach ($quotation as $key => $value) {
        $etotal_amount += $value['line_total'];
      }
      if ($vat_type == 'vat_on_total') {
        $vat_amount = (($vat * ($etotal_amount - $discount)) / 100);
        $grand_amount = (($etotal_amount - $discount) + $vat_amount );

      }else{
        $vat_amount = 0;
        $grand_amount = ($etotal_amount - $discount);
      }
      

    }else{
      $edisplay = '';
      $checked = 'checked';
      $echecked = '';
      $sdisplay = 'd-none';
      $customer_id = '';
      $vat_amount = '';

    }
  }


  ?>
    
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background py-2">
      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="qut" type="radio" value="new" id="new" onclick="newf()" <?php echo e($checked); ?>>
            <label class="form-check-label font-weight-bold" for="new">
              New 
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="qut" type="radio" value="clear" id="clear" onclick="clearf()">
            <label class="form-check-label font-weight-bold" for="clear">
              Clear
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="qut" type="radio" value="edit" id="edit" onclick="editf()" <?php echo e($echecked); ?>>
            <label class="form-check-label font-weight-bold" for="edit">
              Edit 
            </label>
        </div>

      </div>
      

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="qut" type="radio" value="delete" id="delete" onclick="deletef()">
            <label class="form-check-label font-weight-bold" for="delete">
              Delete
            </label>
        </div>

      </div>
      <div class="col-md-4">
        
      </div>
    </div>

        
      <div class="content-background py-2 mt-2 <?php echo e($sdisplay); ?> row edit_customer">
        <div class="col-md-6">
          <div class="form-group row">
            <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
            <div class="col-sm-8">
              <select name="" id="ecustomer_id" class="form-control">
                <option value="">Select Customer</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>" <?php echo e(($customer_id == $data['customer_id'])? 'selected':''); ?> ><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
        </div>
        <div class="col-md-6 <?php echo e($sdisplay); ?> edit_quotation">
          <div class="form-group row">
            <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Quotation:</label>
            <div class="col-sm-8">
              <select name="" id="quotation" class="form-control">
                <?php if(isset($master)): ?>
                  <?php $__currentLoopData = $quotation_m; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->qut_no); ?>" <?php echo e($data->qut_no == $qut_no ? 'selected':''); ?> ><?php echo e($data->qut_no); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              </select>
            </div>
          </div>
        </div>
      </div>
        


        
      <div class="content-background py-2 mt-2 d-none row delete_quotation_search">
        <div class="col-md-6">
          <div class="form-group row">
            <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
            <div class="col-sm-8">
              <select name="" id="dcustomer_id" class="form-control">
                <option value="">Select Customer</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>" ><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
        </div>
        <div class="col-md-6 d-none delete_quotation">
          <div class="form-group row">
            <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Quotation:</label>
            <div class="col-sm-8">
              <select name="" id="dquotation" class="form-control">
              </select>
            </div>
          </div>
        </div>
      </div>
        



        
      <div class="content-background py-2 mt-2 row <?php echo e($edisplay); ?> new_stock_section">
          <div class="col-md-6">
            <div class="form-group row">
              <label for="quotationnew" class="col-sm-4 col-form-label font-weight-bold">Quotation No:</label>
              <div class="col-sm-8">
                <input type="text" name="quot_no" id="quotationnew"  class="form-control" id="staticEmail" value="<?php echo e($quot_no); ?>" readonly="">
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group row">
              <label for="customernew" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
              <div class="col-sm-8">
                <select name="" id="customer_id" class="form-control" id="customernew">
                  <option value="">Select Customer</option>
                  <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group row">
              <label for="atnprsshow" class="col-sm-4 col-form-label font-weight-bold">Kind Attn Person:</label>
              <div class="col-sm-8">
                <input type="text" name="kind_attn_person" id="atnprsshow" value="" class="form-control show_attn_person" readonly="true" >
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group row">
              <label for="ccpershow" class="col-sm-4 col-form-label font-weight-bold">CC Person:</label>
              <div class="col-sm-8">
                <input type="text" name="cc_person" id="ccpershow" value="" class="form-control show_cc_person" readonly="true" >
              </div>
            </div>
          </div>


          <div class="col-md-12">
            <div class="form-group row">
              <label for="titles" class="col-sm-2 col-form-label font-weight-bold">Title/Heading:</label>
              <div class="col-sm-10">
                <input type="text" name="title" id="titles" onkeyup="newtitlef(value)" value="" class="form-control "  >
              </div>
            </div>
          </div>

      </div>
        


           
      <?php if(isset($master)): ?>
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="content-background py-2 mt-2 row edit_master_section">
            <?php if($data['status'] == 'locked'): ?>
              <div class="col-md-12">
                <span class="font-weight-bold p-2 text-right mb-2 text-danger">This Quotation is Locked.</span>
              </div>
            <?php endif; ?>
              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Quotation No:</label>
                  <div class="col-sm-8">
                    <input type="text" name="quot_no"  class="form-control" id="staticEmail" value="<?php echo e($data['qut_no']); ?>" readonly="">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Customer:</label>
                  <div class="col-sm-8">
                    <select name="" id="qu_edit_customer_id" class="form-control">
                      <option value="">Select Customer</option>
                      <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value->customer_id); ?>" <?php echo e(($value->customer_id == $data['customer_id'])? 'selected':''); ?>><?php echo e($value->company_name); ?>, <?php echo e($value->location); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Kind Attn Person:</label>
                  <div class="col-sm-8">
                    <input type="text" name="kind_attn_person" value="<?php echo e($data['attn_person']); ?>" class="form-control eshow_attn_person" readonly="true" >
                  </div>
                </div>
              </div>


              <div class="col-md-6">
                <div class="form-group row">
                  <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">CC Person:</label>
                  <div class="col-sm-8">
                    <input type="text" name="cc_person" value="<?php echo e($data['cc_person']); ?>" class="form-control eshow_cc_person" readonly="true" >
                  </div>
                </div>
              </div>

            <div class="col-md-12">
              <div class="form-group row">
                <label for="titles" class="col-sm-2 col-form-label font-weight-bold">Title/Heading:</label>
                <div class="col-sm-10">
                  <input type="text" name="title" id="titles" onkeyup="newtitlef(value)" value="<?php echo e($data['title']); ?>" class="form-control "  >
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
        
      

      
      <div class="content-background py-2 mt-2 row " id="type" >
          <div class="col-md-3">
            <div class="form-group" >
                  <label for="exampleInputEmail1" class="font-weight-bold">Select Type : </label>
                  <select name="type_id" id="product_type" class="form-control" required="true" >
                    <option value="">Select Product Type  </option>
                    
                       <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?></option>

                              <?php if(isset($stock_cart)): ?>
                                <option value="<?php echo e($type->type_id); ?>" 
                                  <?php echo e(( $type->type_id == $value['type_id']) ? 'selected' : ''); ?> 
                                  ><?php echo e($type->type_name); ?></option>
                              <?php endif; ?>
                            
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     
                  </select>

                  <?php $__currentLoopData = $errors->get('type_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                      <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
          </div>

          
          <div class="col-md-3">
             <div class="form-group d-none " id="category">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Category : </label>
                  <select name="category_id" id="category_result" class="form-control" required="true" >
                    
                    <?php if(isset($stock_cart)): ?>
                        <option value="<?php echo e($value['category_id']); ?>"> <?php echo e($value['category_name']); ?> </option>
                    <?php endif; ?>
                  
                    <!-- Dynamic Dropdown Code -->
                  </select>
                  <?php $__currentLoopData = $errors->get('category_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>

                  
              <div class="form-group d-none" id="category_empty">
                <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found. </label>
                <br>
                  <a href="<?php echo e(route('product.category')); ?>" class="btn btn-sm btn-primary">Create Category</a>
              </div>  
          </div>



          <div class="col-md-3">
             <div class="form-group d-none  " id="sub_category">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Subcategory : </label>
                  <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  >
                      <?php if(isset($stock_cart)): ?>
                        <option value="<?php echo e($value['sub_cat_id']); ?>"> <?php echo e($value['sub_cat_name']); ?> </option>
                    <?php endif; ?>
                  </select>
                  <?php $__currentLoopData = $errors->get('sub_cat_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
                
                
              <div class="form-group d-none " id="sub_category_empty">
                  <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
                  <br>

                  <a href="<?php echo e(route('product.subcategory')); ?>" class="btn btn-sm btn-primary">Create Sub Category</a>
              </div>

              
          </div>


          <div class="col-md-3">
            <div class="form-group d-none " id="brand">
                <label class="font-weight-bold">Select Brand : </label>
                
                <select name="brand_id" id="brand_result" class="form-control" required="true"  >
                    <?php if(isset($stock_cart)): ?>
                        <option value="<?php echo e($value['brand_id']); ?>"> <?php echo e($value['brand_name']); ?> </option>
                    <?php endif; ?>
                </select>
                <?php $__currentLoopData = $errors->get('brand_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  
            </div>

                    
            <div class="form-group d-none" id="brand_empty">
                 <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Brand not found. </label>
                 <br>
                <a href="<?php echo e(route('product.brand')); ?>" class="btn btn-sm btn-primary">Create Brand</a>
                  
            </div>
                
          </div>
     
            
          
      </div>


      <div class="content-background py-2 mt-2  row d-none  category_sec">
        <div class="col-md-2">
          
          <div class="form-check">
            <input class="form-check-input" name="ss" type="radio" value="all" id="all" onclick="all_showf()" checked="true">
            <label class="form-check-label" for="all">
              Show All
            </label>
          </div>

        </div>

        <div class="col-md-2">
          <div class="form-check ">
            <input class="form-check-input" name="ss" type="radio" value="search" id="search" onclick="searchf()" >
            <label class="form-check-label" for="search">
              Search Product
            </label>
          </div>

        </div>
        <div class="col-md-7 ">
            <div class="form-group product_search d-none">
              <input type="text" name="" class="form-control" id="search_product" onkeyup="search_productf()" placeholder="Search product with product name...." autocomplete="off" >
            </div>
        </div>
      </div>  
      
      
     
      
        
      <div class="row mt-2 content-background">
        <form  action="" method="post" id="add_cart_submit" class="d-none result_show py-2">
          <?php echo csrf_field(); ?>
          <div class="col-md-12  ">
            <input type="hidden" class="form-control edit_value" name="edit" value="" readonly="true"> 
            <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">
              
                <th>Product</th>
                <th>Brand</th>
                <th >Qty</th>                
                <th>Unit Price</th>
                <th>Total Price</th>
                <th>Warranty</th>
                
              </thead>
              <tbody id="add_product_result_show">
               

              </tbody>
            </table>
             
          </div>

          <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="add_cartf()">Enter</button>
          <button type="button" class="btn btn-danger mr-1 enter_btn btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

        </form> 
      </div>

      
      <div class="row content-background py-2 mt-2 product_edit_section d-none">
        <form  action="" method="post" id="edit_submit" class=" ">
          <?php echo csrf_field(); ?>
            <div class="col-md-12  ">
             
              <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
                <thead class="font-weight-bold bg-primary">
                
                  <th>Product</th>
                  <th>Brand</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Price</th>
                  <th>Warranty</th>
                </thead>
                <tbody id="edit_product_result_show">
                </tbody>
              </table>
               
            </div>

            <button type="button" class="btn btn-primary update_btn btn-sm mb-3 float-right"  onclick="update_cartf(id)" >Update</button>
            <button type="button" class="btn btn-danger mr-1  btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

        </form> 
      </div>

      
      <div class="row mt-2 content-background py-2 <?php echo e($display); ?> cart_section">
        <form action="<?php echo e(route('quotation.mquotation_submit')); ?>" method="post" id="quotation_submit">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="quot_no"  class="form-control" id="staticEmail" value="<?php echo e($quot_no); ?>" readonly="true">
          <input type="hidden" name="attn_person" class="show_attn_person" >
          <input type="hidden" name="cc_person" class="show_cc_person" >
          <input type="hidden" name="customer_id" class="show_customer_id" >
          <input type="hidden" name="title" class="show_title" >
          <div class="col-md-12  ">
           
            <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">
              
                <th>Product</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>Warranty</th>
                <th>Unit Price</th>
                <th>Total Price</th>
                <th></th>
                
              </thead>
              <tbody id="cart_result">

                <?php if(isset($cart)): ?>
                  <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $total_amount += $data['line_total'];
                    ?>
                    <tr class="hide_row<?php echo e($data['product_id']); ?> "  >
                    
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 

                        <td onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Click for edit">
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
                          <input type="text" class="form-control " name="qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                        </td>

                        <td>
                            <input type="text" name="warranty[]" value="<?php echo e($data['warranty']); ?>" class="form-control warranty" readonly="true" >
                        </td>

                        <td>
                          <input type="text" class="form-control " name="unit_price[]" value="<?php echo e($data['unit_price']); ?>" readonly="true" autocomplete="off" >
                        </td>

                        <td>
                            <input type="text" name="line_total[]" value="<?php echo e($data['line_total']); ?>" class="form-control line_total" readonly="true">
                        </td>

                        <td>
                          <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details<?php echo e($data['product_id']); ?>"> Manual </button>

                          <!-- manual bill modal start-->
                          <div class="modal fade" id="manual_details<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                       
                        
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Manual Product Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    
                                    <div class="row" >
                                        <div class="col-md-3 ">
                                          <div class="form-group">
                                            <label for="">Product Type:</label>
                                            <input type="text" value="" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                          </div>
                                        </div>


                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Brand:</label>
                                              <input type="text" value="" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
                                            </div>
                                        </div>


                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Model:</label>
                                              <input type="text" value="" class="form-control ml_model" name="ml_model[]" autocomplete="off" >
                                            </div>
                                        </div>

                                        <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Country Origin:</label>
                                              <input type="text" class="form-control ml_origin" value="" name="ml_origin[]" autocomplete="off" >
                                            </div>
                                        </div>

                                        <div class="col-md-12 ">
                                            <div class="form-group">
                                              <label for="">Description:</label>
                                              <textarea class="form-control ml_description " id="description<?php echo e($data['product_id']); ?>" name="ml_description[]"  cols="100%" rows="10"></textarea>
                                            </div>
                                        </div>

                                    </div>

                                  </div>

                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" data-dismiss="modal" >OK</button>
                                  </div>
                                </div>
                              </div>
                            
                          </div>
                            <!-- manual quotation modal end-->
                          
                        </td>
                        
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                  <tr class="empty">
                    <td colspan="6" class="font-weight-bold text-center">Product empty!!!</td>
                  </tr>
                <?php endif; ?>
              </tbody>
              <tbody>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Total Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" name="total_amount"  value="<?php echo e($total_amount); ?>" class="form-control total_amount" readonly="true" >
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Discount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" name="discount" value="0" class="form-control discount" onClick="this.select();" onkeyup="discountf()" autocomplete="off">
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">
                    <select name="vat_type" onchange="vat_typef(value)" id="" class="form-control font-weight-bold vat_type" style="width: 160px; float: right;" >
                      <option value="vat_on_total">Vat on Total %</option>
                      <option value="vat_on_product">Vat on Product %</option>
                    </select>                   
                  </td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" value="0" name="vat" class="form-control vat" onClick="this.select();" onkeyup="vatf()" autocomplete="off">
                    <input type="hidden" value="0" name="vat_amount" class="vat_amount">
                  </td>
                </tr>
                
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" value="<?php echo e($total_amount); ?>" name="grand_amount" class="form-control grand_amount" readonly="true">
                  </td>
                </tr>
              </tbody>
            </table>             
          </div>
          <div class="col-md-12 ">
            <div class="row">
              
              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Payment Option: </label>
                  <select name="payment_option" id="" class="form-control" required="true">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($value->payment != null): ?>
                        <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->payment); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold">Select Delivery Option: </label>
                  <select name="delivery_option" id="" class="form-control" required="true">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($value->delivery != null): ?>
                        <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->delivery); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label for="" class="font-weight-bold" class="form-control">Select Quotation Type: </label>
                    <select name="qut_type" id="" class="form-control">
                      <option value="new_quotation">New Quotation</option>
                      <option value="repair_quotation">Repair Quotation</option>
                    </select>                   

                </div>
              </div>
              

            </div>
          </div>
          
          <div class="col-4 offset-8 ">
            <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="submitf()">Save</button>
          </div>
         
        </form>
      </div>
      

      
      <?php if(isset($master)): ?>        
          <div class="row mt-2 edit_section content-background py-2">
            <form action="<?php echo e(route('quotation.mquotation_update')); ?>" method="post" id="quotation_update">
              <?php echo csrf_field(); ?>
              <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="qut_no"  class="form-control" id="staticEmail" value="<?php echo e($data['qut_no']); ?>" readonly="true">
                <input type="hidden" name="attn_person" class="form-control eshow_attn_person" value="<?php echo e($data['attn_person']); ?>" class="show_attn_person" >                
                <input type="hidden" name="cc_person" class="form-control eshow_cc_person" value="<?php echo e($data['cc_person']); ?>" class="show_cc_person" >                
                <input type="hidden" name="customer_id" value="<?php echo e($data['customer_id']); ?>" class="eshow_customer_id" >
                <input type="hidden" name="title" value="<?php echo e($data['title']); ?>" class="eshow_title" >
                
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <div class="col-md-12  ">
               
                <table class="table table-hover table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
                  <thead class="font-weight-bold bg-primary">
                  
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Qty</th>
                    <th>Warranty</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                    <th></th>
                    
                  </thead>
                  <tbody id="edit_cart_result">                   
                    <?php $__currentLoopData = $quotation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $total_amount += $data['line_total'];
                      ?>
                      <tr class="hide_row<?php echo e($data['product_id']); ?> "  >
                      
                          <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 

                          <td onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Click for edit" >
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
                            <input type="text" class="form-control " name="qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                          </td>
                          <td>
                              <input type="text" name="warranty[]" value="<?php echo e($data['warranty']); ?>" class="form-control warranty" readonly="true">
                          </td>

                          <td>
                            <input type="text" class="form-control " name="unit_price[]" value="<?php echo e($data['unit_price']); ?>" readonly="true" autocomplete="off" >
                          </td>

                          <td>
                              <input type="text" name="line_total[]" value="<?php echo e($data['line_total']); ?>" class="form-control line_total" readonly="true">
                          </td>


                          <td>
                            <button type="button" class="btn btn-sm btn-primary " data-toggle="modal" data-target="#manual_details<?php echo e($data['product_id']); ?>"> Manual </button>

                            <!-- manual bill modal start-->
                            <div class="modal fade" id="manual_details<?php echo e($data['product_id']); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                         
                          
                              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalCenterTitle">Manual Product Details</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">                                      
                                      <div class="row" >
                                          <div class="col-md-3 ">
                                            <div class="form-group">
                                              <label for="">Product Type:</label>
                                              <input type="text" value="<?php echo e($data['ml_type']); ?>" class="form-control ml_type" name="ml_type[]" autocomplete="off" >
                                            </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Brand:</label>
                                                <input type="text" value="<?php echo e($data['ml_brand']); ?>" class="form-control ml_brand" name="ml_brand[]" autocomplete="off" >
                                              </div>
                                          </div>


                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Product Model:</label>
                                                <input type="text" value="<?php echo e($data['ml_model']); ?>" class="form-control ml_model" name="ml_model[]" autocomplete="off" >
                                              </div>
                                          </div>

                                          <div class="col-md-3 ">
                                              <div class="form-group">
                                                <label for="">Country Origin:</label>
                                                <input type="text" class="form-control ml_origin" value="<?php echo e($data['ml_origin']); ?>" name="ml_origin[]" autocomplete="off" >
                                              </div>
                                          </div>

                                          <div class="col-md-12 ">
                                              <div class="form-group">
                                                <label for="">Description:</label>
                                                <textarea class="form-control ml_description " id="description<?php echo e($data['product_id']); ?>" name="ml_description[]"  cols="100%" rows="10"><?php echo e($data['ml_description']); ?></textarea>
                                              </div>
                                          </div>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-primary" data-dismiss="modal" >OK</button>
                                    </div>
                                  </div>
                                </div>
                              
                            </div>
                              <!-- manual quotation modal end-->
                            
                          </td> 
                      </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                    
                  </tbody>
            <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tbody>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Total Amount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" name="total_amount"  value="<?php echo e($etotal_amount); ?>" class="form-control etotal_amount" readonly="true" >
                      </td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Discount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" name="discount" value="<?php echo e($data['discount']); ?>" class="form-control ediscount" onClick="this.select();" onkeyup="discountf()" autocomplete="off">
                      </td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">
                        <select name="vat_type" onchange="vat_typef(value)" id="" class="form-control font-weight-bold evat_type" style="width: 160px; float: right;" >
                          <option value="vat_on_total" <?php echo e($vat_type == 'vat_on_total'? 'selected':''); ?> >Vat on Total %</option>
                          <option value="vat_on_product" <?php echo e($vat_type == 'vat_on_product'? 'selected':''); ?> >Vat on Product %</option>
                        </select>                   
                      </td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" value="<?php echo e($data['vat']); ?>" name="vat" class="form-control evat" onClick="this.select();" onkeyup="vatf()" autocomplete="off">
                        <input type="hidden" value="<?php echo e($vat_amount); ?>" name="vat_amount" class="evat_amount">
                      </td>
                    </tr>
                    
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                      <td class="text-left font-weight-bold py-0 ">
                        <input type="text" value="<?php echo e($grand_amount); ?>" name="grand_amount" class="form-control egrand_amount" readonly="true">
                      </td>
                    </tr>
                  </tbody>
                </table>             
              </div>
              <div class="col-md-12 ">
                <div class="row">
                  
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="" class="font-weight-bold">Select Payment Option: </label>
                      <select name="payment_option" id="" class="form-control epayment_option" required="true" >
                       
                        <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($value->payment != null): ?>
                            <option value="<?php echo e($value->s_id); ?>" <?php echo e(($data['payment_option'] == $value->s_id)? 'selected':''); ?> ><?php echo e($value->payment); ?></option>
                          <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="" class="font-weight-bold">Select Delivery Option: </label>
                      <select name="delivery_option" id="" class="form-control edelivery_option" required="true" >
                        
                        <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($value->delivery != null): ?>
                            <option value="<?php echo e($value->s_id); ?>" <?php echo e(($data['delivery_option'] == $value->s_id)? 'selected':''); ?> ><?php echo e($value->delivery); ?></option>
                          <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="" class="font-weight-bold" class="form-control">Select Quotation Type: </label>
                          <select name="qut_type" id="" class="form-control">
                            <option value="new_quotation" <?php echo e($qut_type == 'new_quotation'? 'selected':''); ?> >New Quotation</option>
                            <option value="repair_quotation" <?php echo e($qut_type == 'repair_quotation'? 'selected':''); ?> >Repair Quotation</option>
                          </select>                   

                      </div>
                  </div>


                </div>
              </div>
            
              <?php if($data['status'] == 'open'): ?>
                <div class="col-4 offset-8 ">
                  <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="updatef()">Update</button>
                </div>
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </form>
          </div>
        
      <?php endif; ?>
      


          
      <div class="row mt-2 content-background ">
        <form action="<?php echo e(route('quotation.mquotation_delete_submit')); ?>" method="post" >
          <?php echo csrf_field(); ?>
          <div class="delete_result_show py-2">
            
          </div>
        </form>
        
      </div>
          

    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('js/plugins/ckeditor/ckeditor.js')); ?>"></script>
  <script>

    var token = $('#token').val();

    $("input[class *= 'product_id']").each(function(){
      var id = $(this).val()
      CKEDITOR.replace('description'+id);              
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
          var edit = $("input:radio[name=qut]:checked").val();        
            if (check == 'all') {
              $('.product_search').addClass('d-none');
               $.ajax({
                type:'post',
                url:"<?php echo e(route('quotation.search_manual_product')); ?>",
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
              url:"<?php echo e(route('quotation.search_manual_product')); ?>",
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
          url:"<?php echo e(route('quotation.single_product_search')); ?>",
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
      if (parseInt(qty)>0) {
        var price = $('.buy_price'+id).val();
        var name = $('.product_name'+id).val();
        if (parseFloat(price) == '' || parseFloat(price) < 1) {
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
      var data = $('#add_cart_submit').serialize();
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('quotation.mproduct_add_cart')); ?>",
        success:function(result){
          var edit = $("input:radio[name=qut]:checked").val(); 
          $('.empty').addClass('d-none');
          if(edit == 'edit'){

            console.log(result);

            var vat = $('.evat').val(); 
            var vat_type = $('.evat_type').val(); 
            var discount = $('.ediscount').val();            
            $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#edit_cart_result').prepend(result);
            $("input[class *='line_total']").each(function(){
                var line_total = $(this).val();
                summ = Math.round(parseFloat(summ) + parseFloat(line_total));
            }); 

            
            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
              var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.egrand_amount').val(grand_amount);    
              $('.evat_amount').val(vat_amount);
            }else{
              var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount)) ;
              $('.egrand_amount').val(grand_amount);    
              $('.evat_amount').val(0);
            }
            
            
            $('.etotal_amount').val(summ);  
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none');

            $("input[name *= 'product_id']").each(function(){
              var id = $(this).val()
              CKEDITOR.replace('description'+id);              
            });

          }else{

            

            var vat = $('.vat').val(); 
            var vat_type = $('.vat_type').val(); 
            var discount = $('.discount').val(); 

            $('.result_show').addClass('d-none');
            $('#add_product_result_show').html('');
            $('#cart_result').prepend(result);
            $("input[class *='line_total']").each(function(){
                var line_total = $(this).val();
                summ = Math.round(parseFloat(summ) + parseFloat(line_total));
            }); 


            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
              var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(vat_amount);
            }else{
              var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount));
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(0);
            }
            
            
            $('.total_amount').val(summ);     
            $('#sub_category').addClass('d-none');
            $('#sub_category_empty').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#brand_empty').addClass('d-none'); 
            $('#category').addClass('d-none');
            $('#category_empty').addClass('d-none');  
            $('#product_type').val('');  
            $('.category_sec').addClass('d-none'); 
            $('.cart_section').removeClass('d-none');

            $("input[name *= 'product_id']").each(function(){
              var id = $(this).val()
              CKEDITOR.replace('description'+id);              
            });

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
      var qty = $('.buy_qty'+id).val();
      sum +=qty;
      if (parseInt(qty)>0) {
        var price = $('.buy_price'+id).val();
        var name = $('.product_name'+id).val();
        if (parseFloat(price) == '' || parseFloat(price) < 1) {
          error = 'error';
          var txt = 'Fill up '+name+' unit price.';
          result +='\n'+txt;
        }
      }
    });

    if(error == 'error'){
      swal(result);
    }else{
      var data = $('#edit_submit').serialize();
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('quotation.mproduct_cart_update')); ?>",
        success:function(result){
          var edit = $("input:radio[name=qut]:checked").val();
          if (result == 0) {
            $('.hide_row'+id).remove();
          }else{
            $('.hide_row'+id).html(result);
          }

          $('.product_edit_section').addClass('d-none');
          $('#edit_product_result_show').html('');
          $("input[class *='line_total']").each(function(){
              var line_total = $(this).val();
              summ = Math.round(parseFloat(summ) + parseFloat(line_total));
          }); 

          if (edit == 'edit') {
            var vat = $('.evat').val(); 
            var vat_type = $('.evat_type').val(); 
            var discount = $('.ediscount').val();            

            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
              var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.egrand_amount').val(grand_amount);    
              $('.evat_amount').val(vat_amount);
            }else{
              var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount)) ;
              $('.egrand_amount').val(grand_amount);    
              $('.evat_amount').val(0);
            }

            $('.etotal_amount').val(summ);  

          }else{
            var vat = $('.vat').val(); 
            var vat_type = $('.vat_type').val(); 
            var discount = $('.discount').val(); 

            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
              var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(vat_amount);
            }else{
              var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount)) ;
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(0);
            }
            
            $('.total_amount').val(summ);          
          }
          
        }
      });
    }
  }

  /// product edit funcstin
  function product_editf(id) {
    var edit = $("input:radio[name=qut]:checked").val(); 
    $.ajax({
      type:'post',
      url:"<?php echo e(route('quotation.mproduct_edit')); ?>",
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
    var price = $('.buy_price'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
    

      if (qty.match(exp)) {
        swal('Opps!!! You Enter Invalid Quentity.');
        $('.buy_qty'+id).val(0);
        $('.line_total'+id).val(0);
        
      }else{
        if (qty == '') {
          qty = 0;
        }
        var line_total = Math.round(parseInt(qty) * parseFloat(price));
        $('.line_total'+id).val(line_total);

        var sum = 0;
        $("input[class *= 'line_total']").each(function() {
          var line_total = $(this).val()              
          sum = Math.round(parseFloat(sum) + parseFloat(line_total));
        });


      }
    
  }



    /// sell price function
  function buy_pricef(id) {
    var price = $('.buy_price'+id).val();
    var qty = $('.buy_qty'+id).val();
    var min_sell = $('.min_sell'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
    if (qty == '') {
      qty = 0;
    }

    if (price.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.');      
      var line_total = Math.round(parseInt(qty) * parseFloat(min_sell));
      $('.buy_price'+id).val(min_sell);
      $('.line_total'+id).val(line_total);           
    }else{
      if (price == '') {
        price = 0;
      }
      var line_total = Math.round(parseInt(qty) * parseFloat(price));
      $('.line_total'+id).val(line_total);           
    }
     
  }

      /// sell price function
  function min_sellf(id) {
    var price = $('.buy_price'+id).val();
    var qty = $('.buy_qty'+id).val();
    var min_sell = $('.min_sell'+id).val();
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
    if (qty == '') {
      qty = 0;
    }

    if (price == '' || price == 0 || parseFloat(min_sell)> parseFloat(price)) {      
      var line_total = Math.round(parseInt(qty) * parseFloat(min_sell));
      $('.buy_price'+id).val(min_sell);
      $('.line_total'+id).val(line_total);           
    }
     
  }



    /// add cart function
    function submitf() {
      
      var error = '';
      var html = '<div class="error"></div>';
      var result = '';
      var customer_id = $('.customer_id').val();
      var attn_person = $('.show_attn_person').val();
      var cc_person = $('.show_cc_person').val();
      var discount = $('.discount').val();

      if (customer_id == '' || attn_person == '') {
        error = "error";
        var txt = 'Select Customer'; 
        result +='\n'+txt;
      }
      if (discount == '') {
        error = "error";
        var txt = 'Enter discount amount'; 
        result +='\n'+txt;
      }

      if(error == 'error'){
        swal(result);
      }else{
       $('#quotation_submit').submit();
      }
        
        
            
    }


        /// add cart function
    function updatef() {      
      var error = '';
      var html = '<div class="error"></div>';
      var result = '';
      var customer_id = $('.eshow_customer_id').val();
      var attn_person = $('.eshow_attn_person').val();
      var cc_person = $('.eshow_cc_person').val();
      var discount = $('.ediscount').val();
      var payment = $('.epayment_option').val();
      var delivery = $('.edelivery_option').val();


      if (customer_id == '' || attn_person == '') {
        error = "error";
        var txt = 'Select Customer'; 
        result +='\n'+txt;
      }
      if (discount == '') {
        error = "error";
        var txt = 'Enter discount amount'; 
        result +='\n'+txt;
      }
      
      
      if (payment == '') {
        error = "error";
        var txt = 'Select Payment Option'; 
        result +='\n'+txt;
      }
      if (delivery == '') {
        error = "error";
        var txt = 'Select Delivery Option'; 
        result +='\n'+txt;
      }

      if(error == 'error'){
        swal(result);
      }else{
       $('#quotation_update').submit();
      }
            
    }




    /// edit stock function
    function editf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mclear_all')); ?>",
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
          $('.delete_quotation_search').addClass('d-none');
          $('.delete_result_show').html('');
          $('.delete_quotation').addClass('d-none');
          $('#dcustomer_id').val('');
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
      $('.delete_quotation_search').removeClass('d-none');
      $('.edit_master_section').addClass('d-none');
      $('.edit_quotation').addClass('d-none');
      $('.cart_section').addClass('d-none');

    }


    /// edit stock function
    function newf() { 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mclear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.new_stock_section').removeClass('d-none');
          $('.edit_section').addClass('d-none').html('');
          $('.edit_customer').addClass('d-none');
          $('.edit_quotation').addClass('d-none');
          $('#ecustomer_id').val('');
          $('.delete_quotation_search').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_result_show').addClass('d-none').html('');
          $('#type').removeClass('d-none');
          $('.delete_quotation').addClass('d-none');
          $('.cart_section').removeClass('d-none');
          $('.empty').removeClass('d-none');
          $('#dcustomer_id').val('');
        }
      });


    }



    //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mclear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          var html = '<tr class="empty">                    <td colspan="6" class="font-weight-bold text-center">Product empty!!!</td>                  </tr>';
          $('.new_stock_section').addClass('d-none');
          $('.edit_stock_section').addClass('d-none');
          $('.result_show').addClass('d-none');
          $('#customer_id').val('');
          $('.edit_section').addClass('d-none').html('');
          $('.delete_result_show').addClass('d-none').html('');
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
          $('.edit_quotation').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_quotation_search').addClass('d-none');
          $('.delete_quotation').addClass('d-none');
          $('#dcustomer_id').val('');
          $('#edit_product_result_show').html('');
          $('#type').addClass('d-none');
          $('#product_type').val('');
          $('#ecustomer_id').val('');
          $('.empty').removeClass('d-none');
          $('.etotal_amount').val('0');         
          $('.egrand_amount').val('0');    
          $('.evat_amount').val('0');  
          $('.total_amount').val('0');         
          $('.grand_amount').val('0');    
          $('.vat_amount').val('0');

          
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
    function discountf() {
      var edit = $("input:radio[name=qut]:checked").val(); 
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/; 
      if (edit == 'edit') {
        var total_amount = $('.etotal_amount').val();
        var discount = $('.ediscount').val();
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val(); 

        if (vat == '') {
          vat = 0;
        }
       
        if (discount.match(exp)) {
          swal('Opps!!! You Enter Invalid discount.');
          if (vat_type == 'vat_on_total') {
            var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
            var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
            $('.ediscount').val(0);
            $('.egrand_amount').val(total);
            $('.evat_amount').val(vat_amount);
          }else{
            $('.ediscount').val(0);
            $('.egrand_amount').val(total_amount);
            $('.evat_amount').val(0);
          }          
          
          
        }else{
          if (discount == '') {
            discount = 0;
          }
          if (parseFloat(discount) >= parseFloat(total_amount)) {
            swal('Opps!!! Discount amount is grather than total amount');
            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
              var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
              $('.ediscount').val(0);
              $('.egrand_amount').val(total);
              $('.evat_amount').val(vat_amount);
            }else{
              $('.ediscount').val(0);
              $('.egrand_amount').val(total_amount);
              $('.evat_amount').val(0);
            }  

          }else{
            
              if (vat_type == 'vat_on_total'){
                if (vat == '') {
                  vat = 0;
                }
                var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
                var total = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
                $('.egrand_amount').val(total);
                $('.evat_amount').val(vat_amount);
                $('.evat_amount').val(vat_amount);
              }else{
                var total = Math.round(parseFloat(total_amount) - parseFloat(discount));
                $('.egrand_amount').val(total);
                $('.evat_amount').val(0);
              }

          }
        }
      }else{
        var total_amount = $('.total_amount').val();
        var discount = $('.discount').val();
        var vat = $('.vat').val();
        var vat_type = $('.vat_type').val();            
        if (vat == '') {
          vat = 0;
        }
        
        if (discount.match(exp)) {
          swal('Opps!!! You Enter Invalid discount.');
          if (vat_type == 'vat_on_total') {
            var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
            var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
            $('.discount').val(0);
            $('.grand_amount').val(total);
            $('.vat_amount').val(vat_amount);
          }else{
            $('.discount').val(0);
            $('.grand_amount').val(total_amount);
            $('.vat_amount').val(0);
          }  
          
        }else{
          if (discount == '') {
            discount = 0;
          }
          if (parseFloat(discount) >= parseFloat(total_amount)) {
            swal('Opps!!! Discount is grather than total amount amount');
            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
              var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
              $('.discount').val(0);
              $('.grand_amount').val(total);
              $('.vat_amount').val(vat_amount);
            }else{
              $('.discount').val(0);
              $('.grand_amount').val(total_amount);
              $('.vat_amount').val(0);
            }
          }else{
              if (vat_type == 'vat_on_total'){
                if (vat == '') {
                  vat = 0;
                }
                var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
                var total = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
                $('.grand_amount').val(total);
                $('.vat_amount').val(vat_amount);
                $('.vat_amount').val(vat_amount);
            }else{
              var total = Math.round(parseFloat(total_amount) - parseFloat(discount));
              $('.grand_amount').val(total);
              $('.vat_amount').val(0);
            }

          }
        }
      }
      
    }

    /// vat_tax function
    function vatf() {
      var edit = $("input:radio[name=qut]:checked").val(); 
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
      if (edit == 'edit') {
        var total_amount = $('.etotal_amount').val();
        var discount = $('.ediscount').val();
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val(); 
        if (discount == '') {
          discount = 0;
        }
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          var total = (parseFloat(total_amount) - parseFloat(discount));
          $('.evat').val(0);
          $('.evat_amount').val(0);
          $('.egrand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total'){
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = ((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
            var total = ((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
            $('.egrand_amount').val(total);
            $('.evat_amount').val(vat_amount);
          }else{
            var total = (parseFloat(total_amount) - parseFloat(discount));
            $('.egrand_amount').val(total);
            $('.evat_amount').val(0);
          }
          
        }
      }else{
        var total_amount = $('.total_amount').val();
        var discount = $('.discount').val();
        var vat = $('.vat').val();
        var vat_type = $('.vat_type').val();      
        if (discount == '') {
          discount = 0;
        }
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          var total = Math.round(parseFloat(total_amount) - parseFloat(discount));
          $('.vat').val(0);
          $('.vat_amount').val(0);
          $('.grand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total') {
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)))/ 100);
            var total = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(vat_amount);
          }else{
            var total = Math.round(parseFloat(total_amount) - parseFloat(discount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(0);
          }
          
          
        }
      }
      
    }



    //// customer onchange funciton
    $('#customer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mcustomer_info')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          var data = JSON.parse(result);
          $('.show_attn_person').val(data.attn_name);
          $('.show_cc_person').val(data.cc_name);
          $('.show_customer_id').val(customer_id);
          
        }
      })
    });

        //// customer onchange funciton
    $('#qu_edit_customer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mcustomer_info')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          var data = JSON.parse(result);
          $('.eshow_attn_person').val(data.attn_name);
          $('.eshow_cc_person').val(data.cc_name);
          $('.eshow_customer_id').val(customer_id);
          
        }
      })
    });


    //// edit customer onchange funciton
    $('#ecustomer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mquotation_select')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#quotation').html(result);
          $('.edit_quotation').removeClass('d-none');

        }
      })
    });

        //// edit customer onchange funciton
    $('#dcustomer_id').change(function(){
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mquotation_select')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#dquotation').html(result);
          $('.delete_quotation').removeClass('d-none');
          $('.delete_result_show').html('');
          

        }
      })
    });

    /// quotation on change function
    $('#quotation').change(function(){
      var quotation = $(this).val();
      var customer_id = $('#ecustomer_id').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mquotation_product')); ?>",
        data:{
          'customer_id':customer_id, 'qut_no':quotation, '_token':token,
        },
          success:function(result){
            if (result == 1) {
              location.reload();
            }

          }
      })
    });

        /// quotation on change function
    $('#dquotation').change(function(){
      var quotation = $(this).val();
      var customer_id = $('#dcustomer_id').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.mquotation_delete')); ?>",
        data:{
          'customer_id':customer_id, 'qut_no':quotation, '_token':token,
        },
          success:function(result){
            $('.delete_result_show').removeClass('d-none').html(result);
          }
      })
    });



    /// vat type change function
    function vat_typef(type) {
        var edit = $("input:radio[name=qut]:checked").val();
        if (edit == 'edit') {
          var vat = $('.evat').val(); 
          var vat_type = $('.evat_type').val(); 
          var discount = $('.ediscount').val(); 
          var total_amount = $('.etotal_amount').val(); 
          if (vat_type == 'vat_on_total') {
            var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
            var grand_amount = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
            $('.egrand_amount').val(grand_amount);    
            $('.evat_amount').val(vat_amount);
          }else{
            var grand_amount = Math.round(parseFloat(total_amount) - parseFloat(discount)) ;
            $('.egrand_amount').val(grand_amount);    
            $('.evat_amount').val(0);
          }
        }else{
            var vat = $('.vat').val(); 
            var vat_type = $('.vat_type').val(); 
            var discount = $('.discount').val(); 
            var total_amount = $('.total_amount').val(); 
            if (vat_type == 'vat_on_total') {
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
              var grand_amount = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(vat_amount);
            }else{
              var grand_amount = Math.round(parseFloat(total_amount) - parseFloat(discount)) ;
              $('.grand_amount').val(grand_amount);    
              $('.vat_amount').val(0);
            }
        }        
    }




    // title function
    function newtitlef(title) {
      var edit = $("input:radio[name=qut]:checked").val();
      if (edit == 'edit') {
        $('.eshow_title').val(title);
      }else{
        $('.show_title').val(title);
      }
    }





  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/quotation/manual_quotation_create.blade.php ENDPATH**/ ?>