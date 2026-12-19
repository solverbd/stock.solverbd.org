

<?php $__env->startSection('title','Workshop Bill Edit'); ?>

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
        <h1><i class="fa fa-btc"></i> Service Supplier Bill Edit</h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('report.workshop-challan-report')); ?>">Service Supplier Challan Report</a></li>
        <li class="breadcrumb-item"><a href="#">Service Supplier Bill Edit</a></li>        
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <?php

    $cart = Session::get('workshop_bill_edit_cart');
    $master = Session::get('workshop_bill_edit_master');
    $total_amount = 0;
    
  ?>
  <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">

    <div class="content-background mt-2 p-2 row " id="type" >
      <div class="col-md-3 px-1">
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
        
      <div class="col-md-3 px-1">
         <div class="form-group mb-0 d-none " id="category">
            <label for="category_result" class="font-weight-bold mb-0">Product Category : </label>
              <select name="category_id" id="category_result" class="form-control" required="true" ></select>
          </div>
      </div>

      <div class="col-md-3 px-1">
         <div class="form-group mb-0 d-none  " id="sub_category">
            <label for="sub_cat_result" class="font-weight-bold mb-0">Product Subcategory : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  ></select>
          </div>
      </div>

      <div class="col-md-3 px-1">
        <div class="form-group mb-0 d-none " id="brand">
            <label for="brand_result" class="font-weight-bold mb-0">Brand: </label>
            <select name="brand_id" id="brand_result" class="form-control" required="true"  ></select>
        </div>
      </div>  
    </div>


         
    <div class="row content-background mt-2 p-2 d-none result_show">
      <form  action="" method="post" id="add_cart_submit" >
        <?php echo csrf_field(); ?>
        <div class="col-md-12  ">
          <input type="hidden" class="form-control form_type" name="form_type" value="edit" readonly="true"> 
          <table class="table table-hover table-striped pt-0 p-3 px-3 mb-0" id="all_product_display" >
            <thead class="font-weight-bold bg-primary">              
              <th>Product</th>
              <th>Brand</th>
              <th >Qty</th>                
              <th>Unit Price</th>
              <th>Total Price</th>              
            </thead>
            <tbody id="add_product_result_show"></tbody>
          </table>           
        </div>

        <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="add_cartf()">Enter</button>
        <button type="button" class="btn btn-danger mr-1 enter_btn btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

      </form> 
    </div>
      


          
    <div class="row content-background mt-2 p-2 product_edit_section d-none">
      <form  action="" method="post" id="edit_submit" class=" ">
        <?php echo csrf_field(); ?>
        <input type="hidden" class="form-control form_type" name="form_type" value="edit" readonly="true"> 
          <div class="col-md-12 ">             
            <table class="table table-hover table-striped p-1 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold bg-primary">                
                <th>Product</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total Price</th>
              </thead>
              <tbody id="edit_product_result_show"></tbody>
            </table>             
          </div>
          <button type="button" class="btn btn-primary update_btn btn-sm mb-3 float-right"  onclick="update_cartf(id)" >Update</button>
          <button type="button" class="btn btn-danger mr-1  btn-sm mb-3 float-right"  onclick="cancelf()">Cancel</button>

      </form> 
    </div>
      


    
    <div class="row content-background mt-2 p-2  new_bill_section ">
      <form  action="<?php echo e(route('workshop-bill.update', $workshop_bill_no)); ?>" method="post" id="new_bill_form" class="new_bill_form col-md-12">
        <?php echo method_field('put'); ?>
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$datam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="row">
            <div class="col-md-5 px-1">
              <div class="form-group">
                <label for="supplier_id" class="font-weight-bold mb-0" >Service Supplier: </label>
                <select name="supplier_id" class="form-control font-weight-bold" onchange="supplierf(value)" id="supplier_id">
                  <option value="">Select Service Supplier</option>
                  <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->supplier_id); ?>" <?php echo e($datam['supplier_id'] == $data->supplier_id? 'selected':''); ?> ><?php echo e(ucwords(strtolower($data->company_name))); ?> (<?php echo e(ucwords(strtolower($data->address))); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-2 px-1">
              <div class="form-group">
                <label for="invoice_date" class="font-weight-bold mb-0" >Invoice/Bill Date: </label>
                <input type="text" class="date invoice_date form-control" name="invoice_date" id="invoice_date" value="<?php echo e(date('d-m-Y', strtotime($datam['invoice_date']))); ?>"  autocomplete="off" >
                <input type="hidden" name="workshop_bill_no" value="<?php echo e($workshop_bill_no); ?>"  >
              </div>
            </div>          

            <div class="col-md-3 px-1">
              <div class="form-group">
                <label for="workshop_challan_no" class="font-weight-bold mb-0" >Service Supplier Challan No: </label>
                <select name="workshop_challan_no" class="form-control font-weight-bold" id="workshop_challan_no" onchange="workshopChallanf(value)" >
                  <option value="">Select Challan No</option> 
                  <?php $__currentLoopData = $challan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$datac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($datac->workshop_challan_no); ?>" <?php echo e($datac->workshop_challan_no == $datam['workshop_challan_no']? 'selected':''); ?> ><?php echo e($datac->workshop_challan_no); ?></option> 
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>               
                </select>
              </div>
            </div>

            <div class="col-md-2 px-1">
              <div class="form-group">
                <label for="invoice_no" class="font-weight-bold mb-0" >Invoice/Bill No: </label>
                <input type="text" class="invoice_no form-control" placeholder="invoice no" name="invoice_no" id="invoice_no" onFocusout="invoicef(value)" value="<?php echo e($datam['invoice_no']); ?>" autocomplete="off" >
              </div>
            </div>

            <div class="col-md-12 px-1">
              <div class="form-group">
                <label for="note" class="font-weight-bold mb-0" >Note: </label>
                <input type="text" class="note form-control" value="<?php echo e($datam['note']); ?>" name="note" id="note" maxlength="255" placeholder="Write your note..." autocomplete="off" >
              </div>
            </div>

            <div class="col-md-4 px-1">
              <div class="form-group">
                <label for="factory_id" class="font-weight-bold mb-0" >Factory: </label>
                <select name="factory_id" class="form-control font-weight-bold" id="factory_id">
                  <option value="">Select Factory</option>
                  <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->customer_id); ?>" <?php echo e($datam['factory_id'] == $data->customer_id ? 'selected':''); ?> ><?php echo e(ucwords(strtolower($data->company_name))); ?> (<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-3 px-1">
              <div class="form-group">
                <label for="purpose_id" class="font-weight-bold mb-0" >Purpose: </label>
                <select name="purpose_type_id" class="form-control font-weight-bold" id="purpose_id">
                  <option value="">Select purpose</option>
                  <?php $__currentLoopData = $purposes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$purpose): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option class="text-capitalize" value="<?php echo e($purpose->purpose_type_id); ?>" <?php echo e($datam['purpose_type_id'] == $purpose->purpose_type_id? 'selected':''); ?> ><?php echo e(ucwords(strtolower($purpose->name))); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-2 px-1">
              <div class="form-group">
                <label for="bill_type" class="font-weight-bold mb-0" >Bill Type: </label>
                <select name="bill_type" class="form-control font-weight-bold" id="bill_type">
                  <option value="">Select bill type</option>
                  <option class="text-capitalize" value="car_bill" <?php echo e($datam['bill_type'] == 'car_bill'? 'selected':''); ?> >Car Bill</option>
                  <option class="text-capitalize" value="new_bill" <?php echo e($datam['bill_type'] == 'new_bill'? 'selected':''); ?> >New Bill</option>
                  <option class="text-capitalize" value="warranty_bill" <?php echo e($datam['bill_type'] == 'warranty_bill'? 'selected':''); ?>>Warranty Bill</option>
                </select>
              </div>
            </div>

            

            <div class="col-md-3 supplier_section px-1 <?php echo e(isset($datam['claim_to'])? '':'d-none'); ?>">
              <div class="form-group">
                <label for="claim_to" class="font-weight-bold mb-0" >Claim Supplier: </label>
                <select name="claim_to" class="form-control font-weight-bold" id="claim_to">
                  <option value="">Select claim supplier</option>
                  <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->supplier_id); ?>" <?php echo e($datam['claim_to'] == $data->supplier_id? 'selected':''); ?> ><?php echo e(ucwords(strtolower($data->company_name))); ?> (<?php echo e(ucwords(strtolower($data->address))); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-3 car_section px-1 <?php echo e(isset($datam['car_id'])? '':'d-none'); ?>">
              <div class="form-group">
                <label for="car_id" class="font-weight-bold mb-0" >Car: </label>
                <select name="car_id" class="form-control font-weight-bold" id="car_id">
                  <option value="">Select car</option>
                  <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$datac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($datac->car_id); ?>" <?php echo e($datam['car_id'] == $datac->car_id? 'selected':''); ?> ><?php echo e($datac->car_no); ?> (<?php echo e($datac->car_name); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>            
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="row">
          <div class="col-md-12 px-1">
            <?php if(isset($datam['workshop_challan_no'])): ?>
              <table class="table table-hover table-striped p-3 px-3 mb-0 default d-none" id="all_product_display" >
                <thead class="font-weight-bold bg-primary">              
                  <th>Product</th>
                  <th>Brand</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Price</th>                
                  <th>Action</th>                
                </thead>
                <tbody id="cart_result"></tbody>
                <tbody>
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Total Amount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" name="sub_total"  value="0" class="form-control total_amount text-right" readonly="true" >
                    </td>
                  </tr>
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Discount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" name="discount" value="0" class="form-control text-right discount" onClick="this.select();" onkeyup="discountf()" autocomplete="off">
                    </td>
                  </tr>
                  
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" value="0" name="net_amount" class="form-control grand_amount text-right" readonly="true">
                    </td>
                  </tr>
                </tbody>
              </table> 
              
              <table class="table table-hover table-striped workshop_section " >
                <thead class="bg-primary text-center align-middle" >
                  <th>Description</th>
                  <th style="width: 150px;" >Challan Qty</th>
                  <th style="width: 150px;" >Previous Bill Qty</th>
                  <th style="width: 150px;" >Received Qty</th>
                  <th style="width: 150px;" >Unit Cost</th>
                  <th style="width: 170px;">Total Cost</th>
                </thead>
                <tbody class="workshop_products">
                  <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $total_amount += $data['line_total'];
                      $workshop = App\Model\Workshop_challan_detail::where('workshop_challan_no', $datam['workshop_challan_no'])->where('product_id', $data['product_id'])->first();
                      $previous_qty = App\Model\Workshop_bill_product_detail_view::where('workshop_challan_no',$datam['workshop_challan_no'])->where('workshop_bill_no','!=',$workshop_bill_no)->where('product_id',$data['product_id'])->sum('qty');
                    ?>

                      <tr>
                        <td class="py-0 align-middle" >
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
                        <td class="py-0 align-middle"  > <?php echo e($workshop->qty); ?></td>
                        <td class="py-0 align-middle"  > <?php echo e($previous_qty); ?> </td>
                        <td class="py-0 align-middle" > 
                          <?php echo e($data['qty']); ?>

                          <input type="hidden" name="received_qty[]" class="form-control received_qty<?php echo e($data['product_id']); ?> " value="<?php echo e($data['qty']); ?>"  >
                          <input type="hidden" name="product_id[]" class="form-control product_id product_id<?php echo e($data['product_id']); ?> " value="<?php echo e($data['product_id']); ?> "  >
                        </td>
                        <td class="py-0 align-middle" >
                          <input type="text" name="workshop_unit_cost[]" class="form-control text-right workshop_unit_cost<?php echo e($data['product_id']); ?> " onkeyup="workshop_unit_costf('<?php echo e($data['product_id']); ?>')" value="<?php echo e($data['unit_price']); ?>" onclick="this.select()" autocomplete="off" >
                        </td>
                        <td class="py-0 align-middle" >
                        <input type="text" name="workshop_total_cost[]" class="form-control workshop_total_cost text-right workshop_total_cost<?php echo e($data['product_id']); ?> " value="<?php echo e($data['line_total']); ?>" readonly="true" autocomplete="off" >
                        </td>
                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tbody>
                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Total Amount</th>
                    <th>
                      <input type="text" class="font-weight-bold form-control workshop_sub_total text-right mr-2" name="workshop_sub_total" value="<?php echo e($total_amount); ?>" autocomplete="off" readonly="true" >
                    </th>
                  </tr>

                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Discount</th>
                    <th>
                      <input type="text" class="font-weight-bold form-control workshop_discount text-right mr-2" name="workshop_discount" value="0" onclick="this.select()" onkeyup="discountf(value)" autocomplete="off" >
                    </th>
                  </tr>

                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Net Amount</th>
                    <th>
                      <input type="text" class="font-weight-bold text-right form-control workshop_net_amount text-right mr-2" name="workshop_net_amount" value="<?php echo e($total_amount); ?>" readonly="true" autocomplete="off"  >
                    </th>
                  </tr>
                </tbody>
              </table>
            <?php else: ?>
              <table class="table table-hover table-striped p-3 px-3 mb-0 default" id="all_product_display" >
                <thead class="font-weight-bold bg-primary">              
                  <th>Product</th>
                  <th>Brand</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Price</th>                
                  <th>Action</th>                
                </thead>
                <tbody id="cart_result">
                  <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $total_amount += $data['line_total'];
                    ?>
                      <tr class="hide_row<?php echo e($data['product_id']); ?> " > 
                        <td>
                          <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                          <input type="hidden" class="form-control " name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 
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
                          <input type="text" class="form-control text-right" name="received_qty[]" value="<?php echo e($data['qty']); ?>" readonly="true" autocomplete="off" >
                        </td>


                        <td>
                          <input type="text" class="form-control text-right workshop_unit_cost<?php echo e($data['product_id']); ?>" name="workshop_unit_cost[]" value="<?php echo e($data['unit_price']); ?>" readonly="true" autocomplete="off" >
                        </td>

                        <td>
                            <input type="text" name="workshop_total_cost[]" value="<?php echo e($data['line_total']); ?>" class="form-control text-right line_total workshop_total_cost<?php echo e($data['product_id']); ?>" readonly="true">
                        </td>

                        <td>
                          <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Product edit" ></i>
                        </td>                        
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tbody>
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Total Amount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" name="sub_total"  value="<?php echo e($total_amount); ?>" class="form-control total_amount text-right" readonly="true" >
                    </td>
                  </tr>
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Discount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" name="discount" value="0" class="form-control text-right discount" onClick="this.select();" onkeyup="discountf()" autocomplete="off">
                    </td>
                  </tr>
                  
                  <tr>
                    <td colspan="4" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                    <td class="text-left font-weight-bold py-0 ">
                      <input type="text" value="<?php echo e($total_amount); ?>" name="net_amount" class="form-control grand_amount text-right" readonly="true">
                    </td>
                  </tr>
                </tbody>
              </table> 
              
              <table class="table table-hover table-striped workshop_section d-none" >
                <thead class="bg-primary text-center align-middle" >
                  <th>Description</th>
                  <th style="width: 150px;" >Challan Qty</th>
                  <th style="width: 150px;" >Previous Bill Qty</th>
                  <th style="width: 150px;" >Received Qty</th>
                  <th style="width: 150px;" >Unit Cost</th>
                  <th style="width: 170px;">Total Cost</th>
                </thead>
                <tbody class="workshop_products "></tbody>
                <tbody>
                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Total Amount</th>
                    <th>
                      <input type="text" class="font-weight-bold form-control workshop_sub_total text-right mr-2" name="workshop_sub_total" value="0" autocomplete="off" readonly="true" >
                    </th>
                  </tr>

                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Discount</th>
                    <th>
                      <input type="text" class="font-weight-bold form-control workshop_discount text-right mr-2" name="workshop_discount" value="0" onclick="this.select()" onkeyup="discountf(value)" autocomplete="off" >
                    </th>
                  </tr>

                  <tr>
                    <th colspan="5" class="font-weight-bold text-right mr-2" >Net Amount</th>
                    <th>
                      <input type="text" class="font-weight-bold text-right form-control workshop_net_amount text-right mr-2" name="workshop_net_amount" value="0" readonly="true" autocomplete="off"  >
                    </th>
                  </tr>
                </tbody>
              </table>
            <?php endif; ?>
          </div>
          <div class="col-md-12 pb-2 px-1">
            <button type="button" class="btn btn-sm btn-primary float-right submit_btn" onclick="submitf()" >Bill Update</button>
          </div>
        </div>
      </form>
    </div>
    



<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    }; 
    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });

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
           
          $('.product_search').addClass('d-none');
             $.ajax({
              type:'post',
              url:"<?php echo e(route('workshop-bill.search-product')); ?>",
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

    function removef(id) {
      $('.item'+id).remove();
      var sum = 0;      
      $("input[class *= 'total_cost']").each(function() {
        var total_cost = $(this).val().replace(/,/g,"");              
        sum = Math.round(parseFloat(sum) + parseFloat(total_cost));
      });
      $('.sub_total').val(formatToCurrencyInteger(parseInt(sum)));
      $('.discount').val(0);
      $('.net_amount').val(formatToCurrencyInteger(parseInt(sum)));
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
        if (price == '') {
          price = 0;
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
    var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\-\=]+$/;
    if (qty == '') {
      qty = 0;
    }

    if (price.match(exp)) {
      swal('Opps!!! You Enter Invalid Price.');      
      $('.buy_price'+id).val(0);
      $('.line_total'+id).val(0);           
    }else{
      if (price == '') {
        price = 0;
      }
      if (qty == '') {
        qty = 0;
      }
      var line_total = Math.round(parseInt(qty) * parseFloat(price));
      $('.line_total'+id).val(line_total);           
    }
     
  }


      // product add cart function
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
      var edit = $("input:radio[name=qut]:checked").val();      
      var data = $('#add_cart_submit').serialize();      
      $.ajax({
        type:'post',
        data:data,
        url:"<?php echo e(route('workshop-bill.product-add-cart')); ?>",
        success:function(result){          
          $('.empty').addClass('d-none');
          
          $('.result_show').addClass('d-none');
          $('#add_product_result_show').html('');
          $('#cart_result').append(result);
          $("input[class *='line_total']").each(function(){
              var line_total = $(this).val();
              summ = Math.round(parseFloat(summ) + parseFloat(line_total));
          });
          $('.grand_amount').val(summ);          
          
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
          $('html, body').animate({
            scrollTop: $('#cart_result').offset().top
          }, 500);         
        }
      });
    }
  }



  /// product edit funcstin
  function product_editf(id) {
    $.ajax({
      type:'post',
      url:"<?php echo e(route('workshop-bill.product-edit')); ?>",
      data:{
        'product_id':id, 'form_type':'edit', '_token':token,
      },
      success:function(result){
        $('.product_edit_section').removeClass('d-none');
        $('#edit_product_result_show').html(result);
        $('.update_btn').attr("id",id);
        $('html, body').animate({
          scrollTop: $('#edit_product_result_show').offset().top -100
        }, 500);
      }
    });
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
        url:"<?php echo e(route('workshop-bill.product_cart_update')); ?>",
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
          $("input[class *='line_total']").each(function(){
            var line_total = $(this).val();
            summ = Math.round(parseFloat(summ) + parseFloat(line_total));
          }); 
          $('.grand_amount').val(summ);          
          $('.total_amount').val(summ); 
        }
      });
    }
  }




        //  unit cost function
    function unit_costf(id) {
      var unit_cost = $('.unit_cost'+id).val().replace(/,/g,"");
      var qty = $('.qty'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;      
      $('.unit_cost'+id).removeClass('border-danger');
      if (unit_cost.match(exp)) {
        swal('Oops!!! Invalid unit cost.');  
        $('.unit_cost'+id).val(0);
        $('.total_cost'+id).val(0);
      }else{
        if (qty == '') {
          qty = 0;
        }
        if (unit_cost == '') {
          unit_cost = 0;
        }          
        var total_cost = (parseInt(qty) * parseInt(unit_cost));
        var sum = 0;
        $('.total_cost'+id).val(formatToCurrencyInteger(parseInt(total_cost)));
        $("input[class *= 'total_cost']").each(function() {
          var total_cost = $(this).val().replace(/,/g,"");   
          if (total_cost == '') {
            total_cost = 0;
          }           
          sum = Math.round(parseInt(sum) + parseInt(total_cost));
        });
        $('.sub_total').val(formatToCurrencyInteger(parseInt(sum)));
        $('.net_amount').val(formatToCurrencyInteger(parseInt(sum)));
        $('.discount').val(0);
      }  
      var cost = $('.unit_cost'+id).val().replace(/,/g,"");   
      $('.unit_cost'+id).val(formatToCurrencyInteger(parseInt(cost)));
    }



        //  unit cost function
    function workshop_unit_costf(id) {
      var unit_cost = $('.workshop_unit_cost'+id).val().replace(/,/g,"");
      var qty = $('.received_qty'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;      
      $('.workshop_unit_cost'+id).removeClass('border-danger');
      if (unit_cost.match(exp)) {
        swal('Oops!!! Invalid unit cost.');  
        $('.workshop_unit_cost'+id).val(0);
        $('.workshop_total_cost'+id).val(0);
      }else{
        if (qty == '') {
          qty = 0;
        }
        if (unit_cost == '') {
          unit_cost = 0;
        }          
        var total_cost = (parseInt(qty) * parseInt(unit_cost));
        var sum = 0;
        $('.workshop_total_cost'+id).val(formatToCurrencyInteger(parseInt(total_cost)));
        $("input[class *= 'workshop_total_cost']").each(function() {
          var total_cost = $(this).val().replace(/,/g,"");   
          if (total_cost == '') {
            total_cost = 0;
          }           
          sum = Math.round(parseInt(sum) + parseInt(total_cost));
        });
        $('.workshop_sub_total').val(formatToCurrencyInteger(parseInt(sum)));
        $('.workshop_discount').val(0);
        $('.workshop_net_amount').val(formatToCurrencyInteger(parseInt(sum)));
      }  
      var cost = $('.workshop_unit_cost'+id).val().replace(/,/g,""); 
      if (cost.length) {
        $('.workshop_unit_cost'+id).val(formatToCurrencyInteger(parseInt(cost))); 
      } 
    }




        //  qty function
    function qtyf(id) {
      var qty = $('.qty'+id).val();
      var unit_cost = $('.unit_cost'+id).val().replace(/,/g,"");
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      $('.qty'+id).removeClass('border-danger');                       
      if (qty.match(exp)) {
        swal('Oops!!! Invalid qty.');  
        $('.qty'+id).val(0);
        $('.total_cost'+id).val(0);
      }else{
        if (unit_cost == '') {
          unit_cost = 0;
        }
        if (qty == '') {
          qty = 0;
        }                    
        var total_cost = (parseFloat(qty) * parseFloat(unit_cost));
        $('.total_cost'+id).val(total_cost);
        var total_cost = (parseFloat(qty) * parseFloat(unit_cost));
        var sum = 0;
        $('.total_cost'+id).val(formatToCurrencyInteger(parseInt(total_cost)));
        $("input[class *= 'total_cost']").each(function() {
          var total_cost = $(this).val().replace(/,/g,""); 
          if (total_cost == '') {
            total_cost = 0;
          }            
          sum = Math.round(parseFloat(sum) + parseFloat(total_cost));
        });
        $('.sub_total').val(formatToCurrencyInteger(parseInt(sum)));
        $('.net_amount').val(formatToCurrencyInteger(parseInt(sum)));
        $('.discount').val(0);
      }       
    }


            //  discount  function
    function discountf(discount) {   
      var workshop_challan_no = $('#workshop_challan_no').val();
      var discount = discount.replace(/,/g,"");
      if (workshop_challan_no.length) {
        var sub_total = $('.workshop_sub_total').val().replace(/,/g,"");
        var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
        if (discount.match(exp)) {
          swal('Oops!!! Invalid Amount.');  
          $('.workshop_discount').val(0);
          $('.workshop_net_amount').val(formatToCurrencyInteger(parseInt(sub_total)));
        }else if(parseInt(sub_total) < parseInt(discount)){
          swal('Oops!!! Invalid Amount.');  
          $('.workshop_discount').val(0);
          $('.workshop_net_amount').val(formatToCurrencyInteger(parseInt(sub_total)));
        }else{
          if (discount == '') {
            discount = 0;
          }
          var net_amount = (parseInt(sub_total) - parseInt(discount));
          $('.workshop_net_amount').val(formatToCurrencyInteger(parseInt(net_amount))); 
        }
      }else{ 
        var sub_total = $('.sub_total').val().replace(/,/g,"");
        var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
        if (discount.match(exp)) {
          swal('Oops!!! Invalid Amount.');  
          $('.discount').val(0);
          $('.net_amount').val(formatToCurrencyInteger(parseInt(sub_total)));
        }else if(parseInt(sub_total) < parseInt(discount)){
          swal('Oops!!! Invalid Amount.');  
          $('.discount').val(0);
          $('.net_amount').val(formatToCurrencyInteger(parseInt(sub_total)));
        }else{
          if (discount == '') {
            discount = 0;
          }
          var net_amount = (parseInt(sub_total) - parseInt(discount));
          $('.net_amount').val(formatToCurrencyInteger(parseInt(net_amount))); 
        } 
      }
      var discount = $('.workshop_discount').val().replace(/,/g,"");
      if (discount.length) {
        $('.workshop_discount').val(formatToCurrencyInteger(parseInt(discount)));
      }
    }




    function supplierf(supplier_id) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-bill.challan')); ?>",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('#workshop_challan_no').html(result);
        }
      });
    }

    // bill type change function
    $('#bill_type').change(function() {
      var bill_type = $(this).val();
      if (bill_type == 'warranty_bill') {
        $('.supplier_section').removeClass('d-none');
        $('.car_section').addClass('d-none');
      }else if (bill_type == 'car_bill') {
        $('.supplier_section').addClass('d-none');
        $('.car_section').removeClass('d-none');
      }else{
        $('.supplier_section').addClass('d-none');               
        $('.car_section').addClass('d-none');               
      }
      $('#claim_to').val('');       
      $('#car_id').val(''); 
    })


      // submit function
    function submitf() {
      var supplier_id = $('#supplier_id').val();
      var invoice_no = $('#invoice_no').val();
      var factory_id = $('#factory_id').val();
      var purpose_id = $('#purpose_id').val();
      var workshop_challan_no = $('#workshop_challan_no').val();
      var bill_type = $('#bill_type').val();
      var claim_to = $('#claim_to').val();
      var car_id = $('#car_id').val();
      if (workshop_challan_no.length) {
        var sub_total = $('.workshop_sub_total').val().replace(/,/g,"");
      }else{
        var sub_total = $('.total_amount').val().replace(/,/g,"");
      }
      var error = '';
      var msg = '';

      if (supplier_id == '') {
        error = 'error';
        msg += 'Service supplier is required.\n';
      }
      if (factory_id == '') {
        error = 'error';
        msg += 'Factory is required.\n';
      }

      if (invoice_no == '') {
        error = 'error';
        msg += 'Invoice/bill no is required.\n';
      }

      if (purpose_id == '') {
        error = 'error';
        msg += 'Purpose type is required.\n';
      }
      if (bill_type == '') {
        error = 'error';
        msg += 'Bill type is required.\n';
      }else{
        if (bill_type == 'warranty_bill' && claim_to == '') {
          error = 'error';
          msg += 'Claim supplier is required.\n';          
        }
        if (bill_type == 'car_bill' && car_id == '') {
          error = 'error';
          msg += 'Car is required.\n';          
        }
      }

      if (sub_total == '' || sub_total == 0) {
        error = 'error';
        msg += 'Bill items/products is required.\n';
      }

      if (workshop_challan_no.length) {
        $("input[class *= 'product_id']").each(function() {
          var id = $(this).val();
          var workshop_unit_cost = $('.workshop_unit_cost'+id).val();
          var qty = $('.received_qty'+id).val();
          if (parseInt(qty) > 0) {
            if (workshop_unit_cost == '' || workshop_unit_cost == 0) {
              error = 'error';
              msg += 'Product unit cost is required.\n';
            }
          }
        });
      }
      if (error == 'error') {
        swal(msg);
      }else{
        $('.submit_btn').addClass("disabled");
        $('#new_bill_form').submit();        
      }

    }


      // description function
      function descriptionf(id) {
        $('.description'+id).removeClass('border-danger');
      }



        // add function
    function addf() {
      var total = $('.item').length;
      total = parseInt(total) + 1;
      var html = '<tr class="item'+total+' item" >  <td>  <input type="text" name="description[]" value="" class="form-control description'+total+'" required="true" autocomplete="off" placeholder="write description" onkeyup="descriptionf('+total+')" > <input type="hidden" value="'+total+'" class="item_id" > </td>                  <td class="text-right mr-2" >  <input type="text" name="unit_cost[]" onkeyup="unit_costf('+total+')" value="0" class="form-control unit_cost'+total+'" autocomplete="off" required="true" placeholder="write unit cost" onclick="this.select()" >                  </td>                  <td class="text-right mr-2" >                    <input type="text" name="qty[]" onkeyup="qtyf('+total+')" value="0" class="form-control qty'+total+'" required="true" autocomplete="off" placeholder="write total qty" onclick="this.select()" >   </td>  <td class="text-right mr-2" >   <input type="text" name="total_cost[]" value="0" class="form-control total_cost'+total+' text-right mr-2" readonly="true" autocomplete="off" >   </td>   <td>    <i class="fa fa-minus btn btn-sm btn-danger " onclick="removef('+total+')" ></i>    </td>  </tr> ';
      $('.item_field').append(html);      

    }

    // workshop challan change function
    function workshopChallanf(challan_no) {
      $('.workshop_products').html('');
      $('#cart_result').html('');
      if (challan_no.length) {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('workshop-bill.challan-product')); ?>",
          data:{ 'workshop_challan_no':challan_no, 'workshop_bill_no':<?php echo e($workshop_bill_no); ?>, 'form_type':'edit', '_token':token},
          success:function(result){
            var data = jQuery.parseJSON(result);         
            $('.workshop_products').html(data.products);
            $('.default').addClass('d-none');
            $('.workshop_section').removeClass('d-none');
            $('.workshop_sub_total').val(0);
            $('.workshop_discount').val(0);
            $('.workshop_net_amount').val(0);
            $('#factory_id').val(data.factory_id);
            var sum = 0;
            $("input[class *= 'workshop_total_cost']").each(function() {
              var total_cost = $(this).val().replace(/,/g,"");   
              if (total_cost == '') {
                total_cost = 0;
              }           
              sum = Math.round(parseInt(sum) + parseInt(total_cost));
            });
            $('.workshop_sub_total').val(formatToCurrencyInteger(parseInt(sum)));
            $('.workshop_discount').val(0);
            $('.workshop_net_amount').val(formatToCurrencyInteger(parseInt(sum)));
              }
          });
      }else{
        $('.default').removeClass('d-none');
        $('.workshop_section').addClass('d-none');
        $('.sub_total').val(0);
        $('.discount').val(0);
        $('.net_amount').val(0);
        $('#factory_id').val('');
      }
    }

    // focus out function
    function invoicef(invoice_no) {
      var supplier_id = $('#supplier_id').val();
      var workshop_challan_no = $('#workshop_challan_no').val();
      if (invoice_no.length) {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('workshop-bill.bill-check')); ?>",
          data:{ 'supplier_id':supplier_id, 'workshop_challan_no':workshop_challan_no, 'invoice_no':invoice_no,'_token':token },
          success:function(result){
            if (result == 0) {
              swal("Supplier this bill already saved!!!");
              $('.submit_btn').attr("disabled","disabled");
            }else{
              $('.submit_btn').removeAttr("disabled");
            }            
          }
        });
      }else{
        $('.submit_btn').removeAttr("disabled");
      }
    }


    // cancel function
    function cancelf() {
      $('.result_show').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.product_edit_section').addClass('d-none');
      $('#edit_product_result_show').html('');
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/workshop/bill_edit.blade.php ENDPATH**/ ?>