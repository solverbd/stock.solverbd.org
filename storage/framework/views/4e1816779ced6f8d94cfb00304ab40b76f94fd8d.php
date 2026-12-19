
<?php $__env->startSection('title','Quotation'); ?>
<?php $__env->startPush('css'); ?>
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

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-quora"></i> Quotation </h1>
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
    $cart = Session::get('quotation_cart');
    $request_cart = Session::get('request_quotation_cart');
    $master = Session::get('quotation_master_cart');
    $quotation = Session::get('quotation_edit_cart');
    $company_id = Auth::user()->company_id;  
    
    $total_amount = 0;
    if (isset($cart)) {
      $display = '';
      $edisplay = '';
      $checked = 'checked';
      $echecked = '';
      $sdisplay = 'd-none';
      $customer_id = '';
      $rdisplay = 'd-none';
      $rchecked = '';
    }elseif(isset($request_cart)){
      $display = 'd-none';
      $edisplay = 'd-none';
      $checked = '';
      $echecked = '';
      $rchecked = 'checked';
      $sdisplay = 'd-none';
      $customer_id = '';
      $rdisplay = '';
    }else{
      if (isset($quotation)) {
        $display = 'd-none';
      }else{
        $display = '';
      }
      $rchecked = '';
      $rdisplay = 'd-none';

      if (isset($master)) {
        $edisplay = 'd-none';
        $echecked = 'checked';
        $checked = '';
        $rchecked = '';
        $sdisplay = '';
        $rdisplay = 'd-none';
        foreach ($master as $key => $value) {
          if ($value['qut_no'] != '') {
            $customer_id = $value['customer_id'];
            $qut_no = $value['qut_no'];
            $user_id = Auth::user()->emp_id;
            $quotation_m = App\Model\Quotation_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where('user_id', $user_id)->where('status','open')->get();
            $vat = $value['vat'];
            $discount = $value['discount'];
            $vat_type = $value['vat_type'];
            $qut_type = $value['qut_type'];
            if (isset($value['request_id'])) {
              $request_quotations = App\Model\Quotation_request_master::where('company_id', $company_id)->where('customer_id', $customer_id)->where(DB::raw('LOWER(quotation_request_masters.status)'),'pending')->get();
            }
            break;
          }
        }
        $etotal_amount = 0;
        foreach ($quotation as $key => $value) {
          $etotal_amount += $value['line_total'];
        }
        if ($vat_type == 'vat_on_total' || $vat_type == 'vat_and_ait' || $vat_type == 'vat_ait' || $vat_type == 'ait' || $vat_type == 'vat7_and_ait3') {
          $vat_amount = ceil(($vat * ($etotal_amount - $discount)) / 100);
          $grand_amount = (($etotal_amount - $discount) + $vat_amount );
        }else{
          $vat_amount = 0;
          $grand_amount = ($etotal_amount - $discount);
        }        
      }else{
        $edisplay = '';
        $rdisplay = 'd-none';
        $checked = 'checked';
        $echecked = '';
        $rchecked = '';
        $sdisplay = 'd-none';
        $customer_id = '';
        $vat_amount = '';
      }
    }
  ?>
    
    <input type="hidden" name="_token" id="token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="" id="cart_update" value="">
    
    
    <div class="row content-background pt-2 px-2 d-flex">
      <div class="form_type_new  <?php echo e($checked == 'checked'? "form-option-active":"form-option"); ?>" onclick="newf()">
        <input class="form-type" name="qut" type="radio" value="new" id="new" <?php echo e($checked); ?> >
        <label class="form-check-label font-weight-bold pl-1" for="new"> New Quotation</label>
      </div>

      <div class="form_type_request <?php echo e($rchecked == 'checked'? "form-option-active":"form-option"); ?>" onclick="requestf()">
        <input class="form-type" name="qut" type="radio" value="request" id="request" <?php echo e($rchecked); ?> >
        <label class="form-check-label font-weight-bold pl-1" for="request"> Request Quotation</label>
      </div>

      <div class="form-option form_type_clear" onclick="clearf()">
        <input class="form-type" name="qut" type="radio" value="clear" id="clear" >
        <label class="form-check-label font-weight-bold pl-1" for="clear"> Clear All</label>
      </div>

      <div class="form_type_edit <?php echo e($echecked == 'checked'? "form-option-active":"form-option"); ?>" onclick="editf()">
        <input class="form-type" name="qut" type="radio" value="edit" id="edit" <?php echo e($echecked); ?> >
        <label class="form-check-label font-weight-bold pl-1" for="edit">Edit Quotation</label>
      </div>     

      <div class="form-option form_type_delete" onclick="deletef()">
        <input class="form-type" name="qut" type="radio" value="delete" id="delete" >
        <label class="form-check-label font-weight-bold pl-1" for="delete">Delete Quotation</label>
      </div>
    </div>
      

      
    <div class="content-background py-2 mt-2 row " id="type" >
      <div class="col-md-3">
        <div class="form-group" >
          <label for="product_type" class="font-weight-bold mb-0">Product Type: </label>
          <select name="type_id" id="product_type" class="form-control" required="true" >
            <option value="">Select Product Type  </option>                    
              <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type->type_id); ?>" ><?php echo e(ucwords(strtolower($type->type_name))); ?></option>                                         
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                     
          </select>
        </div>
      </div>        
      <div class="col-md-3">
        <div class="form-group d-none " id="category">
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
          <label for="brand_result" class="font-weight-bold mb-0">Brand: </label>              
          <select name="brand_id" id="brand_result" class="form-control" required="true"  ></select>                
        </div>
      </div>  
    </div>
       
      
    <div class="row content-background py-2 mt-2 d-none result_show">
      <form  action="" method="post" id="add_cart_submit" >
        <?php echo csrf_field(); ?>
        <div class="col-md-12">
          <input type="hidden" class="form-control edit_value" name="edit" value="" readonly="true"> 
          <table class="table table-hover table-striped pt-0 p-3 px-3 mb-0" >
            <thead class="font-weight-bold bg-primary">              
              <th>Product</th>
              <th>Brand</th>
              <th>Qty</th>                
              <th>Unit Price</th>
              <th>Total Price</th>
              <th>Warranty</th>                
            </thead>
            <tbody id="add_product_result_show"></tbody>
          </table>
        </div>
        <div class="col-md-12 text-right">
          <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="add_cartf()">Add to Quotation</button>
          <button type="button" class="btn btn-danger mr-1 enter_btn btn-sm mb-3 float-right"  onclick="cancelf()">Close</button>
        </div>  
      </form> 
    </div>
      

      
    <div class="row mt-2 product_edit_section d-none content-background py-2">
      <form  action="" method="post" id="edit_submit" >
        <?php echo csrf_field(); ?>
          <div class="col-md-12  ">             
            <table class="table table-hover table-striped p-1 px-3 mb-0" >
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
          <button type="button" class="btn btn-primary update_btn  mb-3 float-right mr-3"  onclick="update_cartf(id)" >Product Update</button>
          <button type="button" class="btn btn-danger mr-1   mb-3 float-right"  onclick="cancelf()">Cancel</button>
      </form> 
    </div>
      

      <form action="" class="row" method="post" id="request_productForm" autocomplete="off" >
        <?php echo csrf_field(); ?>
        <input type="hidden" name="edit" value="request" >
        <div class="col-md-12 request_product_result d-none px-0 mt-1 content-background"></div>
      </form>


      
    <form action="<?php echo e(route('quotation.quotation_submit')); ?>" method="post" class="new_quotation_section row mt-2 <?php echo e($display); ?> cart_section py-2 content-background" id="quotation_submit" autocomplete="off">
      <?php echo csrf_field(); ?>
      <div class="col-md-12">
        <div class="row px-1">
          <div class="col-xl-2 col-md-3 col-12 col-sm-4 px-1">
            <div class="form-group">
              <label for="qut_no" class="font-weight-bold mb-0">Quotation No:</label>
              <input type="text" name="qut_no"  class="form-control" id="qut_no" value="<?php echo e($quot_no); ?>" readonly="true">
            </div>
          </div>
          <div class="col-xl-6 col-md-9 col-sm-8 col-12 px-1">
            <div class="form-group">
              <label for="customer_id" class="font-weight-bold  mb-0">Customer:</label>
              <select name="customer_id" id="customer_id" class="form-control">
                <option value="">Select Customer</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>"><?php echo e(ucwords(strtolower($data->company_name))); ?>, <?php echo e(ucwords(strtolower($data->location))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="attn_person" class="font-weight-bold  mb-0">Kind Attn Person:</label>
              <input type="text" name="attn_person" value="" id="attn_person" class="form-control show_attn_person" readonly="true" > 
            </div>         
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="cc_person" class="font-weight-bold  mb-0">CC Person:</label>
              <input type="text" name="cc_person" value="" id="cc_person" class="form-control show_cc_person" readonly="true" > 
            </div>         
          </div>
        </div>
      </div>            
      <div class="col-xl-2 col-md-2 col-12 col-sm-4 px-1">
        <div class="form-group">
          <label for="qut_date" class="font-weight-bold  mb-0">Quotation Date:</label>
          <input type="text" name="qut_date" value="<?php echo e(date('d-m-Y')); ?>" id="qut_date" class="form-control qut_date"  > 
        </div>
      </div>
      <div class="col-xl-10 col-md-10 col-12 col-sm-8 px-1">
        <div class="form-group">
          <label for="titles" class="font-weight-bold  mb-0">Title/Heading:</label>
          <input type="text" name="title" id="titles" value="" class="form-control " >
        </div>
      </div>
      <div class="col-md-12 px-2">           
        <table class="table table-hover table-striped p-3 px-3 mb-0" >
          <thead class="font-weight-bold bg-primary">              
            <th>Product</th>
            <th>Brand</th>
            <th>Qty</th>
            <th>Warranty</th>
            <th>Unit Price</th>
            <th>Total Price</th>                
            <th>Action</th>                
          </thead>
          <tbody id="cart_result">
            <?php if(isset($cart)): ?>
              <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $total_amount += $data['line_total'];
                ?>
                <tr class="hide_row<?php echo e($data['product_id']); ?> " >                    
                    <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                    <input type="hidden" class="form-control " name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                    <input type="hidden" class="form-control " name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                    <input type="hidden" class="form-control " name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 
                    <td>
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
                      <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Product edit" ></i>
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
                <select name="vat_type" onchange="vat_typef(value)"  class="form-control font-weight-bold vat_type px-1" style="width: 160px; float: right;" >
                  <option value="ait">AIT %</option>
                  <option value="vat_ait">Vat 5% and AIT 3%</option>
                  <option value="vat7_and_ait3">Vat 7.50% and AIT 3%</option>
                  <option value="vat_and_ait">Vat and AIT %</option>
                  <option value="vat_on_total" selected="true" >Vat on Total %</option>                    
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
            <tr>
              <td colspan="5" class="text-right font-weight-bold py-0 ">Under Table Amount</td>
              <td class="text-left font-weight-bold py-0 ">
                <input type="number" value="0" name="undertable_amount" class="form-control undertable_amount">
              </td>
            </tr>
          </tbody>
        </table>             
      </div>
      <div class="col-md-12">
        <div class="row px-1 mt-3">              
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label for="payment_option" class="font-weight-bold mb-0">Payment Option: </label>
              <select name="payment_option" id="payment_option"  class="form-control" required="true">
                <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php if($value->payment != null): ?>
                    <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->payment); ?></option>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3 px-1">
            <div class="form-group">
              <label for="delivery_option" class="font-weight-bold mb-0">Delivery Option: </label>
              <select name="delivery_option" id="delivery_option" class="form-control" required="true">
                <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php if($value->delivery != null): ?>
                    <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->delivery); ?></option>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-2 px-1">
            <div class="form-group">
              <label for="qut_type" class="font-weight-bold mb-0" >Quotation Type: </label>
                <select name="qut_type" id="qut_type" class="form-control">
                  <option value="new_quotation">New Quotation</option>
                  <option value="repair_quotation">Repair Quotation</option>
                </select>
            </div>
          </div>
          
          <div class="col-md-2 px-1">
            <div class="form-group">
              <label for="qut_format" class="font-weight-bold mb-0" >Quotation Format: </label>
                <select name="qut_format" id="qut_format" class="form-control" onchange="quotationFormat(value)">
                  <option value="general">General Quotation</option>
                  <option value="merge_qty">Merge Product Qty</option>
                </select>
            </div>
          </div>
          <div class="col-md-2 px-1 d-none merge_qty">
            <div class="form-group">
              <label for="format_qty" class="font-weight-bold mb-0" >Merge Quantity: </label>
                <input type="text" name="format_qty" class="form-control format_qty" id="format_qty"  placeholder="2 jobs / 1 piece">
            </div>
          </div>
        </div>
      </div>      
      <div class="col-md-12 px-2 text-right bg-secondary rounded">
        <button type="button" class="btn btn-primary request_btn my-2"  onclick="submitf()">Quotation Submit</button>
      </div>         
    </form>
      


      
    <div class="row mt-2 <?php echo e($rdisplay); ?> request_section content-background py-2"> 
      <form action="<?php echo e(route('quotation.request-quotation-store')); ?>" class="col-md-12" method="post" id="request_quotation_submit" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="row px-1">
          <div class="col-xl-2 col-md-3 col-12 col-sm-4 px-1">
            <div class="form-group">
              <label for="rqut_no" class="font-weight-bold mb-0">Quotation No:</label>
              <input type="text" name="qut_no"  class="form-control" id="rqut_no" value="<?php echo e($quot_no); ?>" readonly="true">
            </div>
          </div>
          <div class="col-xl-6 col-md-9 col-sm-8 col-12 px-1">
            <div class="form-group">
              <label for="rcustomer_id" class="font-weight-bold  mb-0">Customer:</label>
              <select name="customer_id" id="rcustomer_id" class="form-control">
                <option value="">Select Customer</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>"><?php echo e(ucwords(strtolower($data->company_name))); ?>, <?php echo e(ucwords(strtolower($data->location))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="rattn_person" class="font-weight-bold  mb-0">Kind Attn Person:</label>
              <input type="text" name="attn_person" value="" id="rattn_person" class="form-control rshow_attn_person" readonly="true" > 
            </div>         
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="rcc_person" class="font-weight-bold  mb-0">CC Person:</label>
              <input type="text" name="cc_person" value="" id="rcc_person" class="form-control rshow_cc_person" readonly="true" > 
            </div>         
          </div>  
          <div class="col-xl-2 col-md-2 col-12 col-sm-12 px-1">
            <div class="form-group">
              <label for="qut_date" class="font-weight-bold  mb-0">Quotation Date:</label>
              <input type="text" name="qut_date" value="<?php echo e(date('d-m-Y')); ?>" id="qut_date" class="form-control qut_date"  > 
            </div>
          </div>        
          <div class="col-xl-7 col-md-7 col-sm-12 col-12 px-2">
            <div class="form-group">
              <label for="rtitles" class="font-weight-bold  mb-0">Title/Heading:</label>
              <input type="text" name="title" id="rtitles" value="" class="form-control " >
            </div>
          </div>
          <div class="col-xl-3 col-md-3 col-sm-12 col-12">
            <div class="form-group">
              <label for="request_id" class="mb-0 font-weight-bold">Request Quotation:</label>
              <select name="request_id" id="request_id" onchange="request_qutf(value)" class="form-control">
                <option value="">Request quotation not found!</option>                    
              </select>
            </div>
          </div>
          <div class="col-md-12 px-2">           
            <table class="table table-hover table-striped p-3 px-3 mb-0" >
              <thead class="font-weight-bold bg-primary">              
                <th>Product</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>Warranty</th>
                <th>Unit Price</th>
                <th>Total Price</th>                
                <th>Action</th>                
              </thead>
              <tbody id="request_product_display">
                <?php if(isset($request_cart)): ?>
                  <?php $__currentLoopData = $request_cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $total_amount += $data['line_total'];
                    ?>
                    <tr class="hide_row<?php echo e($data['product_id']); ?> " >                    
                        <input type="hidden" class="form-control product_id" name="product_id[]" value="<?php echo e($data['product_id']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="product_name[]" value="<?php echo e($data['product_name']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_name[]" value="<?php echo e($data['brand_name']); ?>" readonly="true"> 
                        <input type="hidden" class="form-control " name="brand_id[]" value="<?php echo e($data['brand_id']); ?>" readonly="true"> 
                        <td>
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
                          <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Product edit" ></i>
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
                    <input type="text" name="total_amount"  value="<?php echo e($total_amount); ?>" class="form-control rtotal_amount" readonly="true" >
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Discount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" name="discount" value="0" class="form-control rdiscount" onClick="this.select();" onkeyup="discountf()" autocomplete="off">
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">
                    <select name="vat_type" onchange="vat_typef(value)"  class="form-control font-weight-bold rvat_type px-1" style="width: 160px; float: right;" >
                      <option value="ait">AIT %</option>
                      <option value="vat_ait">Vat 5% and AIT 3%</option>
                      <option value="vat7_and_ait3">Vat 7.50% and AIT 3%</option>
                      <option value="vat_and_ait">Vat and AIT %</option>
                      <option value="vat_on_total">Vat on Total %</option>
                      <option value="vat_on_product">Vat on Product %</option>
                    </select>                   
                  </td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" value="0" name="vat" class="form-control rvat" onClick="this.select();" onkeyup="vatf()" autocomplete="off">
                    <input type="hidden" value="0" name="vat_amount" class="rvat_amount">
                  </td>
                </tr>
                
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Grand Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="text" value="<?php echo e($total_amount); ?>" name="grand_amount" class="form-control rgrand_amount" readonly="true">
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Under Table Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="number" value="0" name="undertable_amount" class="form-control undertable_amount">
                  </td>
                </tr>
              </tbody>
            </table>             
          </div>
        </div>
        <div class="row px-1 mt-3">              
          <div class="col-md-3 px-1">
            <div class="form-group">
              <label for="rpayment_option" class="font-weight-bold mb-0">Payment Option: </label>
              <select name="payment_option" id="rpayment_option"  class="form-control" required="true">
                <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php if($value->payment != null): ?>
                    <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->payment); ?></option>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-3 px-1">
            <div class="form-group">
              <label for="rdelivery_option" class="font-weight-bold mb-0">Delivery Option: </label>
              <select name="delivery_option" id="rdelivery_option" class="form-control" required="true">
                <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php if($value->delivery != null): ?>
                    <option value="<?php echo e($value->s_id); ?>"><?php echo e($value->delivery); ?></option>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>

          <div class="col-md-2 px-1">
            <div class="form-group">
              <label for="rqut_type" class="font-weight-bold mb-0" >Quotation Type: </label>
                <select name="qut_type" id="rqut_type" class="form-control">
                  <option value="new_quotation">New Quotation</option>
                  <option value="repair_quotation">Repair Quotation</option>
                </select>
            </div>
          </div>
          
          <div class="col-md-2 px-1">
            <div class="form-group">
              <label for="rqut_format" class="font-weight-bold mb-0" >Quotation Format: </label>
                <select name="qut_format" id="rqut_format" class="form-control" onchange="quotationFormat(value)">
                  <option value="general">General Quotation</option>
                  <option value="merge_qty">Merge Product Qty</option>
                </select>
            </div>
          </div>
          <div class="col-md-2 px-1 d-none rmerge_qty">
            <div class="form-group">
              <label for="rformat_qty" class="font-weight-bold mb-0" >Merge Quantity: </label>
                <input type="text" name="format_qty" class="form-control rformat_qty" id="rformat_qty"  placeholder="2 jobs / 1 piece">
            </div>
          </div>
        </div>      
        <div class="col-md-12 px-2 text-right bg-secondary rounded">
          <button type="button" class="btn btn-primary request_btn my-2"  onclick="request_submitf()">Quotation Submit</button>
        </div>         
      </form>
    </div>
      


      
    <?php if(isset($master)): ?> 
      <div class="content-background py-2 mt-2 row edit_customer">
        <div class="col-md-6">
          <div class="form-group">
            <label for="ecustomer_id" class="font-weight-bold mb-0">Customer:</label>
            <select name="" id="ecustomer_id" class="form-control">
              <option value="">Select Customer</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" <?php echo e(($customer_id == $data['customer_id'])? 'selected':''); ?> ><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-md-6 <?php echo e($sdisplay); ?> edit_quotation">
          <div class="form-group">
            <label for="quotation" class="font-weight-bold mb-0">Quotation:</label>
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
      <form action="<?php echo e(route('quotation.quotation_update')); ?>" method="post" class="row content-background edit_section mt-2" id="quotation_update">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($data['status'] == 'locked'): ?>
            <div class="col-md-12">
              <span class="font-weight-bold p-2 text-right mb-2 text-danger">This Quotation is Locked.</span>
            </div>
          <?php endif; ?>
          <div class="col-xl-2 col-md-3 col-12 col-sm-4 px-1">
            <div class="form-group">
              <label for="equt_no" class="font-weight-bold mb-0">Quotation No:</label>
              <input type="text" name="qut_no"  class="form-control" id="equt_no" value="<?php echo e($data['qut_no']); ?>" readonly="true">
            </div>
          </div>
          <div class="col-xl-6 col-md-9 col-sm-8 col-12 px-1">
            <div class="form-group">
              <label for="qu_edit_customer_id" class="font-weight-bold  mb-0">Customer:</label>
              <select name="customer_id" id="qu_edit_customer_id" class="form-control">
                <option value="">Select Customer</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($value->customer_id); ?>" <?php echo e(($value->customer_id == $data['customer_id'])? 'selected':''); ?> ><?php echo e(ucwords(strtolower($value->company_name))); ?>, <?php echo e(ucwords(strtolower($value->location))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="eattn_person" class="font-weight-bold  mb-0">Kind Attn Person:</label>
              <input type="text" name="attn_person" value="<?php echo e($data['attn_person']); ?>" id="eattn_person" class="form-control eshow_attn_person" readonly="true" > 
            </div>         
          </div>
          <div class="col-xl-2 col-md-6 col-12 col-sm-6 px-1">
            <div class="form-group">
              <label for="ecc_person" class="font-weight-bold  mb-0">CC Person:</label>
              <input type="text" name="cc_person" value="<?php echo e($data['cc_person']); ?>" id="ecc_person" class="form-control eshow_cc_person" readonly="true" > 
            </div>         
          </div>  
          <div class="col-xl-2 col-md-2 col-12 col-sm-12 px-1">
            <div class="form-group">
              <label for="equt_date" class="font-weight-bold  mb-0">Quotation Date:</label>
              <input type="text" name="qut_date" value="<?php echo e($data['qut_date']); ?>" id="equt_date" class="form-control qut_date" > 
            </div>
          </div>        
          <div class="col-xl-7 col-md-7 col-sm-12 col-12 px-2">
            <div class="form-group">
              <label for="etitles" class="font-weight-bold mb-0">Title/Heading:</label>
              <input type="text" name="title" id="etitles" value="<?php echo e($data['title']); ?>" class="form-control " >
            </div>
          </div>
          <?php if(isset($data['request_id'])): ?>
            <div class="col-xl-3 col-md-3 col-sm-12 col-12">
              <div class="form-group">
                <label for="request_id" class="mb-0 font-weight-bold">Request Quotation:</label>
                <select name="request_id" id="request_id" onchange="request_qutf(value)" class="form-control">
                  <option value="<?php echo e($data['request_id']); ?>"><?php echo e($data['request_id']); ?></option>
                  <?php $__currentLoopData = $request_quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->request_id); ?>" ><?php echo e($data->request_id); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
                </select>
              </div>
            </div> 
          <?php else: ?>
          <input type="hidden" name="request_id" value="" >
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-12">             
          <table class="table table-hover table-striped p-3 px-3 mb-0">
            <thead class="font-weight-bold bg-primary">                  
              <th>Product</th>
              <th>Brand</th>
              <th>Qty</th>
              <th>Warranty</th>
              <th>Unit Price</th>
              <th>Total Price</th>                    
              <th>Action</th>                    
            </thead>
            <tbody id="edit_cart_result">                   
              <?php $__currentLoopData = $quotation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                    <i class="btn btn-sm btn-primary fa fa-edit" onclick="product_editf('<?php echo e($data['product_id']); ?>')" title="Product edit" ></i>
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
                    <select name="vat_type" onchange="vat_typef(value)"  class="form-control font-weight-bold evat_type px-1" style="width: 160px; float: right;" >
                      <option value="vat_on_total" <?php echo e($vat_type == 'ait'? 'selected':''); ?> >AIT %</option>
                      <option value="vat_ait" <?php echo e($vat_type == 'vat_ait'? 'selected':''); ?> >Vat 5% and AIT 3%</option>
                      <option value="vat7_and_ait3" <?php echo e($vat_type == 'vat7_and_ait3'? 'selected':''); ?> >Vat 7.50% and AIT 3%</option>
                      <option value="vat_and_ait" <?php echo e($vat_type == 'vat_and_ait'? 'selected':''); ?> >Vat and AIT %</option>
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
                <tr>
                  <td colspan="5" class="text-right font-weight-bold py-0 ">Under Table Amount</td>
                  <td class="text-left font-weight-bold py-0 ">
                    <input type="number" value="<?php echo e($data['undertable_amount']); ?>" name="undertable_amount" class="form-control eundertable_amount" >
                  </td>
                </tr>
              </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </table>             
        </div>
        <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-md-12">
            <div class="row px-1 mt-3">              
              <div class="col-md-3 px-1">
                <div class="form-group">
                  <label for="epayment_option" class="font-weight-bold mb-0">Payment Option: </label>
                  <select name="payment_option" id="epayment_option"  class="form-control" required="true">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($value->payment != null): ?>
                        <option value="<?php echo e($value->s_id); ?>" <?php echo e(($data['payment_option'] == $value->s_id)? 'selected':''); ?> ><?php echo e($value->payment); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>  
              <div class="col-md-3 px-1">
                <div class="form-group">
                  <label for="edelivery_option" class="font-weight-bold mb-0">Delivery Option: </label>
                  <select name="delivery_option" id="edelivery_option" class="form-control edelivery_option" required="true">
                    <?php $__currentLoopData = $setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($value->delivery != null): ?>
                        <option value="<?php echo e($value->s_id); ?>" <?php echo e(($data['delivery_option'] == $value->s_id)? 'selected':''); ?> ><?php echo e($value->delivery); ?></option>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>
    
              <div class="col-md-2 px-1">
                <div class="form-group">
                  <label for="equt_type" class="font-weight-bold mb-0" >Quotation Type: </label>
                    <select name="qut_type" id="equt_type" class="form-control">
                      <option value="new_quotation" <?php echo e($data['qut_type'] == 'new_quotation'? 'selected':''); ?>>New Quotation</option>
                      <option value="repair_quotation" <?php echo e($data['qut_type'] == 'repair_quotation'? 'selected':''); ?> >Repair Quotation</option>
                    </select>
                </div>
              </div>
              
              <div class="col-md-2 px-1">
                <div class="form-group">
                  <label for="equt_format" class="font-weight-bold mb-0" >Quotation Format: </label>
                    <select name="qut_format" id="equt_format" class="form-control" onchange="quotationFormat(value)">
                      <option value="general" <?php echo e($data['qut_format'] == 'general'? 'selected':''); ?>>General Quotation</option>
                      <option value="merge_qty" <?php echo e($data['qut_format'] == 'merge_qty'? 'selected':''); ?>>Merge Product Qty</option>
                    </select>
                </div>
              </div>
              <div class="col-md-2 px-1 emerge_qty <?php echo e($data['qut_format'] == 'merge_qty'? '':'d-none'); ?>">
                <div class="form-group">
                  <label for="eformat_qty" class="font-weight-bold mb-0" >Merge Quantity: </label>
                    <input type="text" name="format_qty" class="form-control eformat_qty" id="eformat_qty" value="<?php echo e($data['format_qty']); ?>"  placeholder="2 jobs / 1 piece">
                </div>
              </div>
            </div>
          </div>        
          <?php if($data['status'] == 'open'): ?>
            <div class="col-md-12 px-2 text-right bg-secondary rounded">
              <button type="button" class="btn btn-primary request_btn my-2"  onclick="updatef()">Quotation Update</button>
            </div>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </form>
    <?php else: ?>
      <div class="content-background py-2 mt-2 <?php echo e($sdisplay); ?> row edit_customer">
        <div class="col-md-6">
          <div class="form-group ">
            <label for="ecustomer_id" class="font-weight-bold mb-0">Customer:</label>
            <select name="" id="ecustomer_id" class="form-control">
              <option value="">Select Customer</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" <?php echo e(($customer_id == $data['customer_id'])? 'selected':''); ?> ><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-md-6 <?php echo e($sdisplay); ?> edit_quotation">
          <div class="form-group">
            <label for="quotation" class="font-weight-bold mb-0">Quotation:</label>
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
    <?php endif; ?>
      


      
    <form action="<?php echo e(route('quotation.quotation_delete_submit')); ?>" method="post" class="row mt-2 content-background py-2 d-none delete_quotation_search" id="deleteQuotationForm" >
      <?php echo csrf_field(); ?>
      <div class="col-md-6">
        <div class="form-group ">
          <label for="dcustomer_id" class="font-weight-bold mb-0">Select Customer:</label>
            <select name="" id="dcustomer_id" class="form-control">
            <option value="">Select Customer</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>" ><?php echo e($data->company_name); ?>, <?php echo e($data->location); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
           </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label for="dquotation" class="font-weight-bold mb-0">Quotation:</label>
            <select name="" id="dquotation" class="form-control"></select>
        </div>
      </div>
      <div class="delete_result_show col-md-12"></div>
    </form>    
    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>    
    var token = $('#token').val();
    $('.qut_date').datepicker({ 
      format: 'dd-mm-yyyy'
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
        if (id.length) {          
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
      if (category_id.length) {          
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
      if (sub_cat_id.length) {          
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
      if (sub_cat_id.length) {
        $('.category_sec').removeClass('d-none');
        var sub_category_id = $('#sub_cat_result').val();
        var brand_id = $('#brand_result').val(); 
        var edit = $("input:radio[name=qut]:checked").val();      
        $('.product_search').addClass('d-none');
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.search_bill_product')); ?>",
          data:{
            'sub_category_id':sub_category_id,'brand_id':brand_id, '_token':token,
          },
          success:function(result){ 
            $('#add_product_result_show').html(result);
            $('.result_show').removeClass('d-none');
            $('.enter_btn').removeClass('d-none');
            $('.edit_btn').addClass('d-none');
            $('.product_search').addClass('d-none');
            $('.edit_value').val(edit);                  
            // var sum = 0;
            // $("input[class *= 'qty']").each(function() {
            //   var qty = $(this).val()              
            //   sum = Math.round(parseFloat(sum) + parseFloat(qty));
            // });
            // if (sum > 0) {
            //   $('.search_btn').removeClass('d-none').text('Update');
            // }else{
            //   $('.search_btn').removeClass('d-none').text('Save');
            // }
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
                url:"<?php echo e(route('quotation.search_bill_product')); ?>",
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
          url:"<?php echo e(route('quotation.product_add_cart')); ?>",
          success:function(result){          
            $('.empty').addClass('d-none');
            if(edit == 'edit'){
              var vat = $('.evat').val(); 
              var vat_type = $('.evat_type').val(); 
              var discount = $('.ediscount').val();            
              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
              $('#edit_cart_result').append(result);
              $("input[class *='line_total']").each(function(){
                var line_total = $(this).val();
                summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              });
              
              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
              $('html, body').animate({
                scrollTop: $('#edit_cart_result').offset().top
              }, 500);
            }else if(edit == 'request'){
              var vat = $('.rvat').val(); 
              var vat_type = $('.rvat_type').val(); 
              var discount = $('.rdiscount').val(); 
              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
              $('#request_product_display').append(result);
              $("input[class *='line_total']").each(function(){
                  var line_total = $(this).val();
                  summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              }); 

              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
                var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
                var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(vat_amount);
              }else{
                var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount));
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(0);
              }            
              
              $('.rtotal_amount').val(summ);     
              $('#sub_category').addClass('d-none');
              $('#sub_category_empty').addClass('d-none');
              $('#brand').addClass('d-none');
              $('#brand_empty').addClass('d-none'); 
              $('#category').addClass('d-none');
              $('#category_empty').addClass('d-none'); 
              $('.category_sec').addClass('d-none'); 
              $('#product_type').val('');
              $('html, body').animate({
                scrollTop: $('#request_product_display').offset().top
              }, 500);  
            }else{
              var vat = $('.vat').val(); 
              var vat_type = $('.vat_type').val(); 
              var discount = $('.discount').val(); 

              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
              $('#cart_result').append(result);
              $("input[class *='line_total']").each(function(){
                  var line_total = $(this).val();
                  summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              }); 


              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
              $('html, body').animate({
                scrollTop: $('#cart_result').offset().top
              }, 500);              
            }
          }
        });
      }
    }

      // request product add cart function
    function request_add_cartf() {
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
        if (edit == 'request') {
          var data = $('#request_productForm').serialize();
        }else{
          var data = $('#add_cart_submit').serialize();
        }
        $.ajax({
          type:'post',
          data:data,
          url:"<?php echo e(route('quotation.product_add_cart')); ?>",
          success:function(result){          
            $('.empty').addClass('d-none');
            if(edit == 'edit'){
              var vat = $('.evat').val(); 
              var vat_type = $('.evat_type').val(); 
              var discount = $('.ediscount').val();            
              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
              $('#edit_cart_result').append(result);
              $("input[class *='line_total']").each(function(){
                var line_total = $(this).val();
                summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              });
              
              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
            }else if(edit == 'request'){
              var vat = $('.rvat').val(); 
              var vat_type = $('.rvat_type').val(); 
              var discount = $('.rdiscount').val(); 
              $('.request_product_result').addClass('d-none').html('');
              $('#request_product_display').append(result);
              $("input[class *='line_total']").each(function(){
                  var line_total = $(this).val();
                  summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              }); 

              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
                var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
                var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(vat_amount);
              }else{
                var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount));
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(0);
              }            
              
              $('.rtotal_amount').val(summ);     
              $('#sub_category').addClass('d-none');
              $('#sub_category_empty').addClass('d-none');
              $('#brand').addClass('d-none');
              $('#brand_empty').addClass('d-none'); 
              $('#category').addClass('d-none');
              $('#category_empty').addClass('d-none');  
              $('#product_type').val('');  
            }else{
              var vat = $('.vat').val(); 
              var vat_type = $('.vat_type').val(); 
              var discount = $('.discount').val(); 

              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
              $('#cart_result').append(result);
              $("input[class *='line_total']").each(function(){
                  var line_total = $(this).val();
                  summ = Math.round(parseFloat(summ) + parseFloat(line_total));
              }); 


              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
          url:"<?php echo e(route('quotation.product_cart_update')); ?>",
          success:function(result){
            var edit = $("input:radio[name=qut]:checked").val();
            if (result == 0) {
              $('.hide_row'+id).remove();
            }else{
              $('.hide_row'+id).html(result);
              $('html, body').animate({
                scrollTop: $('.hide_row'+id).offset().top
              }, 500);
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

              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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

            }else if (edit == 'request') {
              var vat = $('.rvat').val(); 
              var vat_type = $('.rvat_type').val(); 
              var discount = $('.rdiscount').val();            

              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
                var vat_amount = Math.round((parseFloat(vat) * (parseFloat(summ) - parseFloat(discount)) )/ 100);
                var grand_amount = Math.round((parseFloat(summ) - parseFloat(discount)) + parseFloat(vat_amount));
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(vat_amount);
              }else{
                var grand_amount = Math.round(parseFloat(summ) - parseFloat(discount)) ;
                $('.rgrand_amount').val(grand_amount);    
                $('.rvat_amount').val(0);
              }

              $('.rtotal_amount').val(summ);  

            }else{
              var vat = $('.vat').val(); 
              var vat_type = $('.vat_type').val(); 
              var discount = $('.discount').val(); 

              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
        url:"<?php echo e(route('quotation.product_edit')); ?>",
        data:{
          'product_id':id, 'edit':edit, '_token':token,
        },
        success:function(result){
          $('.product_edit_section').removeClass('d-none');
          $('#edit_product_result_show').html(result);
          $('.update_btn').attr("id",id);
          $('html, body').animate({
            scrollTop: $('.product_edit_section ').offset().top
          }, 500);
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

      /// request quotation product cancel funciton
    function request_cancelf() {
      $('.request_product_result').addClass('d-none').html('');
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
        if (qty == '') {
          qty = 0;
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
      if (min_sell == '') {
        min_sell = 0;
      }

      if (price == '' || price == 0 || parseFloat(min_sell)> parseFloat(price)) {      
        var line_total = Math.round(parseInt(qty) * parseFloat(min_sell));
        $('.buy_price'+id).val(min_sell);
        $('.line_total'+id).val(line_total);           
      }
      
    }



    /// new quotation form submit function
    function submitf() {      
      var error_msg = '';
      var customer_id = $('#customer_id').val();
      var total_amount = $('.total_amount').val();
      var qut_format = $('#qut_format').val();
      var format_qty = $('#format_qty').val();
      if (customer_id == '') {
        error_msg += 'Customer/Factory is required!\n'; 
      }  
      if (total_amount == 0 || total_amount == '') {
        error_msg += 'Product is required!\n';
      } 
      if (qut_format == 'merge_qty' && format_qty == '') {
        error_msg += 'Merge quantity is required!\n';
      }  

      if(error_msg.length){
        swal(error_msg);
      }else{
        $('#loader').removeClass('d-none');
       $('#quotation_submit').submit();
      }    
            
    }

      /// request quotation form submit function
    function request_submitf() {      
      var error_msg = '';
      var customer_id = $('#rcustomer_id').val();
      var request_id = $('#request_id').val();
      var total_amount = $('.rtotal_amount').val();
      var qut_format = $('#rqut_format').val();
      var format_qty = $('#rformat_qty').val();
      if (customer_id == '') {
        error_msg += 'Customer/Factory is required!\n'; 
      }
      if (request_id == '') {
        error_msg += 'Request quotation is required!\n';
      } 
      if (total_amount == 0 || total_amount == '') {
        error_msg += 'Product is required!\n';
      }    
      if (qut_format == 'merge_qty' && format_qty == '') {
        error_msg += 'Merge quantity is required!\n';
      }
      if(error_msg.length){
        swal(error_msg);
      }else{
        $('#loader').removeClass('d-none');
        $('#request_quotation_submit').submit();
      }    
            
    }

        /// add cart function
    function updatef() {      
      var error_msg = '';
      var customer_id = $('.eshow_customer_id').val();
      var payment = $('.epayment_option').val();
      var delivery = $('.edelivery_option').val();
      var qut_format = $('#equt_format').val();
      var format_qty = $('#eformat_qty').val();
      var total_amount = $('.etotal_amount').val();
      if (customer_id == '' || attn_person == '') {
        error_msg += 'Customer is required!'; 
      }
      if (payment == '') {
        error_msg += 'Payment option is required!'; 
      }
      if (delivery == '') {
        error_msg += 'Delivery option is required'; 
      }
      if (total_amount == 0 || total_amount == '') {
        error_msg += 'Product is required!\n';
      }    
      if (qut_format == 'merge_qty' && format_qty == '') {
        error_msg += 'Merge quantity is required!\n';
      }
      if(error_msg.length){
        swal(error_msg);
      }else{
        $('#loader').removeClass('d-none');
        $('#quotation_update').submit();
      }            
    }

    /// edit stock function
    function editf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.clear_all')); ?>",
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
          $('.new_quotation_section').addClass('d-none');
          $('.delete_quotation_search').addClass('d-none');
          $('.delete_result_show').html('');
          $('.delete_quotation').addClass('d-none');
          $('#dcustomer_id').val('');
          $('.request_section').addClass('d-none');
          $('#rcustomer_id').val('');
          $('#request_id').val('');
          $('.form-type').prop('checked', false);
          $('#edit').prop('checked', true);

          $('.form_type_edit').addClass('form-option-active').removeClass('form-option');
          $('.form_type_new, .form_type_clear, .form_type_request, .form_type_delete').removeClass('form-option-active').addClass('form-option');
        }
      });
      
    }

    /// new quotation function
    function newf() { 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.clear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.new_quotation_section').removeClass('d-none');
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
          $('.request_section').addClass('d-none');
          $('#rcustomer_id').val('');
          $('#request_id').val('');
          $('.form-type').prop('checked', false);
          $('#new').prop('checked', true);

          $('.form_type_new').addClass('form-option-active').removeClass('form-option');
          $('.form_type_request, .form_type_clear, .form_type_edit, .form_type_delete').removeClass('form-option-active').addClass('form-option');
        }
      });
    }

        /// request quotation function
    function requestf() { 
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.clear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.request_section').removeClass('d-none');
          $('.new_quotation_section').addClass('d-none');
          $('.edit_section').addClass('d-none').html('');
          $('.edit_customer').addClass('d-none');
          $('.edit_quotation').addClass('d-none');
          $('#ecustomer_id').val('');
          $('#type').removeClass('d-none');
          $('.delete_quotation_search').addClass('d-none');
          $('.edit_master_section').addClass('d-none');
          $('.delete_result_show').addClass('d-none').html('');
          $('.delete_quotation').addClass('d-none');
          $('.cart_section').addClass('d-none');
          $('#dcustomer_id').val('');
          $('.form-type').prop('checked', false);
          $('#request').prop('checked', true);

          $('.form_type_request').addClass('form-option-active').removeClass('form-option');
          $('.form_type_new, .form_type_clear, .form_type_edit, .form_type_delete').removeClass('form-option-active').addClass('form-option');
        }
      });
    }

    //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.clear_all')); ?>",
        data:{
          '_token':token,
        },
        success:function(result){
          var html = '<tr class="empty"><td colspan="6" class="font-weight-bold text-center">Product empty!!!</td></tr>';
          $('.request_section').addClass('d-none');
          $('#rcustomer_id').val('');
          $('#request_id').val('');
          $('.new_quotation_section').addClass('d-none');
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
          $('.form-type').prop('checked', false);
          $('#clear').prop('checked', true);

          $('.form_type_clear').addClass('form-option-active').removeClass('form-option');
          $('.form_type_new, .form_type_request, .form_type_edit, .form_type_delete').removeClass('form-option-active').addClass('form-option');        
        }
      });
    }

      // quotation delete function
    function deletef() {
      $('.edit_section').addClass('d-none').html('');
      $('.edit_customer').addClass('d-none');
      $('#type').addClass('d-none');
      $('#ecustomer_id').val('');
      $('.new_quotation_section').addClass('d-none');
      $('#add_product_result_show').html('');
      $('.delete_quotation_search').removeClass('d-none');
      $('.edit_master_section').addClass('d-none');
      $('.edit_quotation').addClass('d-none');
      $('.cart_section').addClass('d-none');
      $('.request_section').addClass('d-none');
      $('#rcustomer_id').val('');
      $('#request_id').val('');
      $('.form-type').prop('checked', false);
      $('#delete').prop('checked', true);

      $('.form_type_delete').addClass('form-option-active').removeClass('form-option');
      $('.form_type_new, .form_type_clear, .form_type_edit, .form_type_request').removeClass('form-option-active').addClass('form-option');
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
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
            if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
            
              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3'){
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
      }else if (edit == 'request') {
        var total_amount = $('.rtotal_amount').val();
        var discount = $('.rdiscount').val();
        var vat = $('.rvat').val(); 
        var vat_type = $('.rvat_type').val(); 

        if (vat == '') {
          vat = 0;
        }  
        if (discount.match(exp)) {
          swal('Opps!!! You Enter Invalid discount.');
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
            var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
            var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
            $('.rdiscount').val(0);
            $('.rgrand_amount').val(total);
            $('.rvat_amount').val(vat_amount);
          }else{
            $('.rdiscount').val(0);
            $('.rgrand_amount').val(total_amount);
            $('.rvat_amount').val(0);
          } 
        }else{
          if (discount == '') {
            discount = 0;
          }
          if (parseFloat(discount) >= parseFloat(total_amount)) {
            swal('Opps!!! Discount amount is grather than total amount');
            if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
              var vat_amount = Math.round((parseFloat(vat) * parseFloat(total_amount) )/ 100);
              var total = Math.round(parseFloat(vat_amount) + parseFloat(total_amount));
              $('.rdiscount').val(0);
              $('.rgrand_amount').val(total);
              $('.rvat_amount').val(vat_amount);
            }else{
              $('.rdiscount').val(0);
              $('.rgrand_amount').val(total_amount);
              $('.rvat_amount').val(0);
            }  

          }else{            
            if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3'){
              if (vat == '') {
                vat = 0;
              }
              var vat_amount = Math.round((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
              var total = Math.round((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
              $('.rgrand_amount').val(total);
              $('.rvat_amount').val(vat_amount);
            }else{
              var total = Math.round(parseFloat(total_amount) - parseFloat(discount));
              $('.rgrand_amount').val(total);
              $('.rvat_amount').val(0);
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
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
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
              if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3'){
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
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3'){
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
      }else if (edit == 'request') {
        var total_amount = $('.rtotal_amount').val();
        var discount = $('.rdiscount').val();
        var vat = $('.rvat').val(); 
        var vat_type = $('.rvat_type').val(); 
        if (discount == '') {
          discount = 0;
        }
        if (vat.match(exp)) {
          swal('Opps!!! You Enter Invalid vat.');
          var total = (parseFloat(total_amount) - parseFloat(discount));
          $('.rvat').val(0);
          $('.rvat_amount').val(0);
          $('.rgrand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3'){
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = ((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
            var total = ((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
            $('.rgrand_amount').val(total);
            $('.rvat_amount').val(vat_amount);
          }else{
            var total = (parseFloat(total_amount) - parseFloat(discount));
            $('.rgrand_amount').val(total);
            $('.rvat_amount').val(0);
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
          var total = Math.ceil(parseFloat(total_amount) - parseFloat(discount));
          $('.vat').val(0);
          $('.vat_amount').val(0);
          $('.grand_amount').val(total);
          
        }else{
          if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'vat_ait' || vat_type == 'ait' || vat_type == 'vat7_and_ait3') {
            if (vat == '') {
              vat = 0;
            }
            var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)))/ 100);
            var total = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(vat_amount);
          }else{
            var total = Math.ceil(parseFloat(total_amount) - parseFloat(discount));
            $('.grand_amount').val(total);
            $('.vat_amount').val(0);
          } 
        }
      }
      
    }

    // customer onchange funciton
    $('#customer_id').change(function(){
      var customer_id = $(this).val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.customer_info')); ?>",
          data:{
            'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            $('.show_attn_person').val(data.attn_name);
            $('.show_cc_person').val(data.cc_name);
          }
        });
      }else{
        $('.show_attn_person').val('');
        $('.show_cc_person').val('');
      }      
    });

        //// customer onchange funciton
    $('#qu_edit_customer_id').change(function(){
      var customer_id = $(this).val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.customer_info')); ?>",
          data:{
            'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            $('.eshow_attn_person').val(data.attn_name);
            $('.eshow_cc_person').val(data.cc_name);
          }
        })
      }else{
        $('.eshow_attn_person').val('');
        $('.eshow_cc_person').val('');
      }
    });


    //// edit customer onchange funciton
    $('#ecustomer_id').change(function(){
      var customer_id = $(this).val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.quotation_select')); ?>",
          data:{
            'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            $('#quotation').html(result);
            $('.edit_quotation').removeClass('d-none');
          }
        });
      }else{
        $('#quotation').html('');
        $('.edit_quotation').addClass('d-none');
      }
    });

    //// request customer quotaion onchange funciton
    $('#rcustomer_id').change(function(){
      var customer_id = $(this).val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.request-quotation-select')); ?>",
          data:{
            'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            $('#request_id').html(data.request_quotation);
            $('.rshow_attn_person').val(data.attn_name);
            $('.rshow_cc_person').val(data.cc_name);
          }
        })
      }else{
        $('#request_id').html('');
        ('.rshow_attn_person').val('');
        $('.rshow_cc_person').val('');
      }
    });

        //// request quotation product details onchange funciton
    function request_qutf(request_id) {
      var customer_id = $('#rcustomer_id').val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.request-quotation-product')); ?>",
          data:{
            'customer_id':customer_id, 'request_id':request_id, '_token':token,
          },
          success:function(result){
            $('.request_product_result').removeClass('d-none').html(result);   
          }
        })
      }else{
        $('.request_product_result').addClass('d-none').html('');
      }
    };


            //// quotation delete customer onchange funciton
    $('#dcustomer_id').change(function(){
      var customer_id = $(this).val();
      if(customer_id != null){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.quotation_select')); ?>",
          data:{
            'customer_id':customer_id, '_token':token,
          },
          success:function(result){
            $('#dquotation').html(result);
            $('.delete_quotation').removeClass('d-none');
            $('.delete_result_show').html('');   
          }
        })
      }else{
        $('.delete_quotation').addClass('d-none');
        $('.delete_result_show').html('');
      }
    });

    /// quotation on change function
    $('#quotation').change(function(){
      var quotation = $(this).val();
      var customer_id = $('#ecustomer_id').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('quotation.quotation_product')); ?>",
        data:{
          'customer_id':customer_id, 'qut_no':quotation, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            window.location.href = "<?php echo e(route('quotation.create')); ?>";
          }
        }
      })
    });

        /// quotation on change function
    $('#dquotation').change(function(){
      var quotation = $(this).val();
      var customer_id = $('#dcustomer_id').val();
      if (quotation != null) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('quotation.quotation_delete')); ?>",
          data:{
            'customer_id':customer_id, 'qut_no':quotation, '_token':token,
          },
            success:function(result){
              $('.delete_result_show').removeClass('d-none').html(result);
            }
        })
      }else{
        $('.delete_result_show').addClass('d-none').html('');
      }
    });

    /// vat type change function
    function vat_typef(type) {
      var edit = $("input:radio[name=qut]:checked").val();
      if (edit == 'edit') {
        var vat = $('.evat').val(); 
        var vat_type = $('.evat_type').val(); 
        var discount = $('.ediscount').val(); 
        var total_amount = $('.etotal_amount').val(); 
        if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else if (vat_type == 'vat_ait') {
          $('.evat').val(parseFloat(8));
          var vat = 8;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else if (vat_type == 'vat7_and_ait3') {
          $('.evat').val(parseFloat(10.50));
          var vat = 10.50;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.ceil(parseFloat(total_amount) - parseFloat(discount)) ;
          $('.egrand_amount').val(grand_amount);    
          $('.evat_amount').val(0);
        }
      }else if (edit == 'request') {
        var vat = $('.rvat').val(); 
        var vat_type = $('.rvat_type').val(); 
        var discount = $('.rdiscount').val(); 
        var total_amount = $('.rtotal_amount').val(); 
        if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.rgrand_amount').val(grand_amount);    
          $('.rvat_amount').val(vat_amount);
        }else if (vat_type == 'vat_ait') {
          $('.rvat').val(parseFloat(8));
          var vat = 8;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.rgrand_amount').val(grand_amount);    
          $('.rvat_amount').val(vat_amount);
        }else if (vat_type == 'vat7_and_ait3') {
          $('.rvat').val(parseFloat(10.50));
          var vat = 10.50;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.rgrand_amount').val(grand_amount);    
          $('.rvat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.ceil(parseFloat(total_amount) - parseFloat(discount)) ;
          $('.rgrand_amount').val(grand_amount);    
          $('.rvat_amount').val(0);
        }
      }else{
        var vat = $('.vat').val(); 
        var vat_type = $('.vat_type').val(); 
        var discount = $('.discount').val(); 
        var total_amount = $('.total_amount').val(); 
        if (vat_type == 'vat_on_total' || vat_type == 'vat_and_ait' || vat_type == 'ait') {
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else if (vat_type == 'vat_ait') {
          $('.vat').val(parseFloat(8));
          var vat = 8;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else if (vat_type == 'vat7_and_ait3') {
          $('.vat').val(parseFloat(10.50));
          var vat = 10.50;
          var vat_amount = Math.ceil((parseFloat(vat) * (parseFloat(total_amount) - parseFloat(discount)) )/ 100);
          var grand_amount = Math.ceil((parseFloat(total_amount) - parseFloat(discount)) + parseFloat(vat_amount));
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(vat_amount);
        }else{
          var grand_amount = Math.ceil(parseFloat(total_amount) - parseFloat(discount)) ;
          $('.grand_amount').val(grand_amount);    
          $('.vat_amount').val(0);
        }
      }        
    }

    // quotation format change function
    function quotationFormat(type) {
      var formType = $("input[name=qut]:checked").val();
      if (formType == 'request') {
        if (type == 'merge_qty') {
          $('.rmerge_qty').removeClass('d-none');
        } else {
          $('.rmerge_qty').addClass('d-none');
        }
        $('.rformat_qty').val('');
      } else if(formType == 'edit') {
        if (type == 'merge_qty') {
          $('.emerge_qty').removeClass('d-none');
        } else {
          $('.emerge_qty').addClass('d-none');
        }
        $('.eformat_qty').val('');
      } else {
        if (type == 'merge_qty') {
          $('.merge_qty').removeClass('d-none');
        } else {
          $('.merge_qty').addClass('d-none');
        }
        $('.format_qty').val('');
      }
    }

    // quotation delete function
    function quotationDeletef() {
      swal({
        titel: 'Are You Sure?',
        text: 'You want to delete the quotation.',
        icon: 'warning',
        buttons: ['Oh, No', 'Yes, Delete It'],
      }).then((willDelete) => {
        if (willDelete) {
          $('#loader').removeClass('d-none');
          $('#deleteQuotationForm').submit();
        } 
      });
    }

  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/quotation/quotation_create.blade.php ENDPATH**/ ?>