

<?php $__env->startSection('title'); ?>
  <?php
    $factory = $master->factory->company_name;
    $name = explode(' ',trim($factory));
  ?>
  <?php echo e(strtoupper($name[0])); ?> Bill <?php echo e($master->bill_no); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>

  <style>
      .page{ 
          width: 21cm;
          height: 37cm;
          padding-right: 1.50cm;
          padding-top: 0.50cm;
          border-radius: 5px;
          background: white;
          box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
          margin: 0 auto;
          padding-left: 2.5cm; 
        }

        .header{ 
          width: 100%;
          max-height: 7.5cm;
        }

        .content{ 
          width: 100%;
          min-height: 24cm;

        }
        .copy_page .content{
          min-height: 29cm;
        }
        .footer{ 
          width: 100%;
          /*height: 2cm;*/
        }

        .banner{
          width: 100%;
          border-bottom: 1px solid;
          height: 2.30cm;
        }


        .table td{
          padding: 0;
          border: 1px solid;
        }
        .table td p{
          line-height: 15px;
          margin: 0;
          padding: 0;
          margin-left: 5px;
        }

        .name{
          font-size: 12px;
        }

        @page  {
          size: A4;
          margin: 0;
        }

        @media  print {
          .page {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            
          }
        }
  </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Bill Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.bill_report')); ?>">Bill report</a></li>
      <li class="breadcrumb-item active">Bill details</li>
    </ul>
    <button type="button" id="btn" class="btn btn-sm btn-primary">
          Print 
    </button>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" name="" value="<?php echo e($master->bill_no); ?>" id="bill_no">
  <input type="hidden" name="" value="<?php echo e(csrf_token()); ?>" id="token">

<div class="factory_copy">
  <div class="main">
    <div class="page">
      <div class="header">
        <div class="banner">
          <div class="div" style="width: 50%; float: left;">            
              <img class="mt-2" src="data:image/png;base64,<?php echo e(base64_encode($barcode)); ?>" alt="barcode"    /> <br>
              <p class="font-weight-bold text-center" style="width: 250px; letter-spacing: 12px;"><?php echo e($master->bill_no); ?></p>            
          </div>
          <div class="div" style="width: 50%; float: right;">
              <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
          </div>          
        </div>

        <div class="bill_master">
          <div class="2nd" style="width: 100%; height: 1.50cm; font-size: 17px; ">
            <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
              Date: <?php echo e(date('F d,Y', strtotime($master->bill_date))); ?>

            </div>

            <div class="2nd-right" style="width: 55%; float: right;">
              <div class="factory" style="width: 50%; float: left;">
                <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;" class="copy_name" >Customer Copy</span>
              </div>
              <div class="no" style="width: 50%; float: right; ">
                <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
                  <span style="width: 85px; display: inline-block; text-align: left;">Bill No</span>: <?php echo e($master->bill_no); ?>

                </p>
                <?php
                  $challanArray = $master->challan->toArray();
                  $challanNos = array_column($challanArray,'challan_no');
                ?> 
                <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
                  <span style="width: 85px; display: inline-block; text-align: left;">Challan No</span>:  <?php echo e(implode(', ',$challanNos)); ?>

                </p>
                <?php if(isset($master->requisition->work_order_no)): ?>
                  <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
                    <span style="width: auto; display: inline-block; text-align: left;">P.O. No</span>: <?php echo e($master->requisition->work_order_no); ?>

                  </p> 
                <?php endif; ?>
                
              </div>
            </div>
          </div>

          <div class="address" style="text-transform: uppercase; font-size: 17px; ">
            <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
            <p style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($master->factory->company_name); ?> </p>
            <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px; " class="text-capitalize"><span class="text-uppercase" >Address</span>: <?php echo e(strtolower($master->factory->location)); ?></p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 100px; display: inline-block;">Kind Attn</span> 
              <span>: <?php echo e($master->factory->attn_name); ?></span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 100px; display: inline-block;">CC </span> 
              <span>: <?php echo e($master->factory->cc_name); ?></span>
            </p>
            <br>
            <h6 style="font-weight: bold; text-align: center;">
              <span style="border-bottom: 1px solid; font-size: 20px;">Bill</span>
            </h6>
          </div>
        </div>

      </div>

      <div class="content">        
          <table class="table">
              <tr class="text-center text-capitalize headm" style="font-size: 17px; font-weight: bold;">
                <td style="width: 40px; padding: 5px; vertical-align: middle;" >SL#</td>
                <td style="padding: 5px; vertical-align: middle;" >Description</td>
                <td style="width: 100px; padding: 5px; vertical-align: middle;" >Warranty</td>
                <td style="width: 100px; padding: 5px; vertical-align: middle;" >Quantity</td>
                <td style="width: 110px; padding: 5px; vertical-align: middle;" >Unit Price <br>(<?php echo e($master->currency_info->currency); ?>)</td>
                <td style="width: 130px; padding: 5px; vertical-align: middle;" >Total Price <br>(<?php echo e($master->currency_info->currency); ?>)</td>
              </tr>
            <tbody style="border: 1px solid;" class="first_result ttt">
            </tbody>
          </table>
          <div class="terms-condition" style="font-weight: bold; font-size: 17px;"></div>
      </div>
      <div class="footer">
        <div class="author"  style="width: 100%; margin-top: 15px;"></div>
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>
  </div>
  <div class="copy_page"></div>
</div>
<div class="office_copy"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/print.min.js')); ?>"></script>
  <script>
    var token = $('#token').val();
    jQuery(document).bind("keyup keydown", function(e){
      if(e.ctrlKey && e.keyCode == 80){
        alert('Please click print button for print');
        return false;
      }
    });
    var details = <?php echo json_encode($details); ?>;
    $.each(details, function(index, val) {
      var key = parseInt(index) +1;        
      <?php if(count($manual)>0): ?>
        if(val.ml_description == null){
          var description = '';
        }else{
          var description = val.ml_description;
        }
        if(val.ml_brand == null){
          var brand = '';
        }else{
          var brand = 'Brand: '+val.ml_brand;
        }
        if(val.ml_model == null){
          var model = '';
        }else{
          var model = 'Model: '+val.ml_model;
        }
        if(val.ml_origin == null){
          var origin = '';
        }else{
          var origin = 'Country of Origin: '+val.ml_origin;
        }
        if (val.warranty == null) {
          var warranty = '-----';
        }else{
          var warranty = val.warranty;
        }
      <?php else: ?>
        var brand_name = val.brand_name;
        var category_name = val.category_name;
        if(category_name.toLowerCase() == 'inverter'){
          var category = val.category_name;
        }else if(val.sub_cat_name == val.product_name){
          var category = '';
        }else{
          var category = val.sub_cat_name;
        }
        if (val.name_type == 'Model') {
          var product = 'Model: '+val.product_name;
        }else if(val.name_type == 'Size'){
          var product = 'Size: '+val.product_name;
        }else if(val.name_type == 'Capacity'){
          var product = 'Capacity: '+val.product_name;
        }else{
          var product = val.product_name;
        }
        if (val.warranty == null) {
          var warranty = '-----';
        }else{
          var warranty = val.warranty;
        }          
        if(val.description == null){
          var description = '';
        }else{
          var description = val.description;
        }
        if (brand_name.toLowerCase() == 'any') {
          var brand = '';
        }else{
          var brand = 'Brand: '+val.brand_name;
        }
      <?php endif; ?>

      var serial = '';
      var sl = '';
      if(val.product_unit != 'job'){
        $.each(val.product_sl, function(key, data){
          if (data.product_sl == 'S0') {
            return false;
          }else{            
            sl = 'Serial:';
            serial += data.product_sl+', ';
          }
        });
      }
      if (parseFloat(val.qty) > 1) {
        var plural = 's';
      }else{
        var plural = '';
      }

      <?php if(count($manual)>0): ?>
        var result = '<tr class="text-center py-2"> <td style="width: 40px;" class="align-middle">'+key+'</td>'
          +'<td class="text-left font-weight-bold">' 
            +'<div style="font-size: 15px;">'+description+'</div>'
            +'<p style="font-size: 15px;">'+model+'</p>'  
            +'<p style="font-size: 15px; ">'+brand+'</p>' 
            +'<p style=" font-weight: bold;">'+origin+' </p> <p>'+sl+' '+serial+'</p>'
          +'</td>' 
          +'<td style="width: 100px;" class="align-middle" > '+warranty+' </td>' 
          +'<td style="width: 100px;" class="align-middle" >'+val.qty+' '+val.product_unit+''+plural+' </td>' 
          +'<td style="width: 110px;" class="align-middle text-right" ><span class="mr-3" >'+val.unit_price+'</span> </td>' 
          +'<td style="width: 130px;" class="align-middle text-right" ><span class="mr-3" >'+val.total_price+'</span> </td>' 
        +'</tr> ';
      <?php else: ?>
        var result = '<tr class="text-center py-2"> <td style="width: 40px;" class="align-middle">'+key+'</td> <td class="text-left font-weight-bold"> <p style="font-size: 15px;">'+category+'</p>  <p style="font-size: 15px; ">'+product+'</p> <p style=" font-weight: bold;">'+brand+' </p> <div style="font-size: 15px; font-weight:bold;">'+description+'</div><p>'+sl+' '+serial+'</p><br><p class="font-weight-bold" ><?php if($master->bill_type == 'repair_bill'): ?>REPAIR COST</p><?php endif; ?> <?php if($master->bill_type == 'software_setup_purpose'): ?>SOFTWARE SETUP COST</p><?php endif; ?></td> <td style="width: 100px;" class="align-middle" > '+warranty+' </td> <td style="width: 100px;" class="align-middle" >'+val.qty+' '+val.product_unit+''+plural+' </td> <td style="width: 110px;" class="align-middle text-right" ><span class="mr-3" >'+val.unit_price+'</span> </td> <td style="width: 130px;" class="align-middle text-right" ><span class="mr-3" >'+val.total_price+'</span> </td> </tr> ';
      <?php endif; ?>
      var total_page = $('.page').length;

      if (total_page > 1) {
        var height = $('.more_result'+total_page).height();
        var maxheight = 1140;
      }else{
        var height = $('.first_result').height();
        var maxheight = 960;
      }

      if (height > parseInt(maxheight)) {
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .bill_master').html('').removeClass('bill_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.more_result'+net_page).append(result); 
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
      }else{ 
        if (total_page > 1) {
        $('.more_result'+total_page).append(result);
        $('.copy_page .first_result').html(''); 
        }else{
        $('.first_result').append(result);
        }
      }
    });

    var total_page = $('.page').length; 
    var master = '<tr > <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px;">Total Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right;" ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->total_amount + $master->discount, 2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->total_amount + $master->discount,2)); ?> <?php endif; ?></span></td> <?php if($master->discount > 0): ?></tr> <tr> <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; ">(-)Discount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right; " ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?>  <?php echo e(number_format($master->discount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->discount,2)); ?> <?php endif; ?></span></td> </tr> <?php endif; ?>     <?php if($master->vat_type == 'vat_on_total'): ?><tr><td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right; ">(+)VAT <?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat,2)); ?> <?php endif; ?>%:</td>     <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right; " ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat_amount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat_amount,2)); ?> <?php endif; ?></span></td>     </tr><?php elseif($master->vat_type == 'vat_and_ait'): ?> <tr>     <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right; ">(+)VAT and AIT <?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat,2)); ?> <?php endif; ?>%:</td>     <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right; " ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat_amount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat_amount,2)); ?> <?php endif; ?></span></td>     </tr> <?php elseif($master->vat_type == 'vat_ait'): ?> <tr>     <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right; ">(+)VAT 5% and AIT 3% (8%):</td>     <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right; " ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat_amount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat_amount,2)); ?> <?php endif; ?></span></td>     </tr> <?php elseif($master->vat_type == 'ait'): ?> <tr>     <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right; ">(+)AIT <?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat,2)); ?> <?php endif; ?>%:</td>   <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right; " ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->vat_amount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->vat_amount,2)); ?> <?php endif; ?></span></td> </tr> <?php else: ?>  <tr> <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px; text-align:right; ">(+)VAT 0%:</td>     <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; font-size: 17px; text-align:right; " ><span class="mr-3" >0</span></td> </tr>  <?php endif; ?>      <tr> <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; font-size: 17px;">Grand Amount:</td> <td style="padding-left: 5px; text-align: center; font-weight: bold; font-size: 17px; text-align:right;" ><span class="mr-3" ><?php if($master->currency_info->currency == 'EUR'): ?> <?php echo e(number_format($master->grand_amount,2, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($master->grand_amount,2)); ?> <?php endif; ?></span></td> </tr> <tr> <td colspan="6" class="text-capitalize font-weight-bold"> <p class="ml-1 " style="font-size: 17px; padding: 2px;">In Words: <?php echo e($convert); ?> <?php echo e($master->currency_info->currency); ?> Only</p> </td> </tr>'; 
    var term = "<span style='font-weight: bold; border-bottom: 1px solid; font-size: 17px;'>Terms & Conditions</span> <br>            1. Payment: <?php echo e($master->payment->payment); ?> <br>            2. Delivery: <?php echo e($master->delivery->delivery); ?> <br>            3. If deduct any amount for VAT or TAX purpose, please attach the vat or tax copy with bill.<br>            4. Account Name: SOLVER<br> 5. Client has to provide its BIN no. ";
    var author = `<div class="prepared" style="width: 45%; float: left;">                
      <span class="d-block ml-3" ><img src="<?php echo e(asset($master->checked->signature)); ?>" alt=""></span>                 
      <span class="d-inline-block ml-3" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->checked->signature == null? 'margin-top: 80px;': ''); ?>  ">CHECKED BY </span><br>
      <span class="font-weight-bold text-uppercase name" ><?php echo e($master->checked->first_name); ?> <?php echo e($master->checked->middle_name); ?> <?php echo e($master->checked->last_name); ?></span>              </div> 
      <div style="width: 55%; float: right;">                 
        <div style="width:50%; float: left; font-weight: bold;">    
          <?php if($master->approved_by == 999): ?>                              
            <span class="d-block ml-4" ><img src="<?php echo e(asset('/images/signature/upsignature.png')); ?>" alt=""></span>             
            <span class="d-inline-block ml-4" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->approved->signature == null? 'margin-top: 80px;': ''); ?> ">AUTHORIZED BY</span><br>
            <span class="font-weight-bold text-uppercase name" >Obaidur Rashid</span>               
          <?php else: ?>
            <span class="d-block ml-4" ><img src="<?php echo e(asset($master->approved->signature)); ?>" alt=""></span>             
            <span class="d-inline-block ml-4" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->approved->signature == null? 'margin-top: 80px;': ''); ?> ">AUTHORIZED BY</span><br>
            <span class="font-weight-bold text-uppercase name" ><?php echo e($master->approved->first_name); ?> <?php echo e($master->approved->middle_name); ?> <?php echo e($master->approved->last_name); ?></span>               
          <?php endif; ?>
        </div>                
      <div style="width: 50%; float: right; text-align: right; font-weight: bold;">  
        <span class="d-inline-block " style="border-top: 1px solid; font-weight: bold; margin-top:100px;">RECEIVED BY</span>                 </div> 
      </div>`;

    if (total_page > 1) {
      // master total amount
      var height = $('.more_result'+total_page).height();
      var rest_height = 1140 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.more_result'+total_page).append(master);
        $('.copy_page .first_result').html('');
        if ((parseFloat(rest_height) - 100) >= 50) {
          $('.copy_page .page'+total_page+' .terms-condition').html(term);
          $('.copy_page .page'+total_page+' .author').html(author);
          $('.copy_page .page'+total_page+' .content').css('min-height','29cm');
        }else{
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .bill_master').html('').removeClass('bill_master');
          $('.copy_page .page').last().addClass('page'+net_page);
          $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
          $('.copy_page .page'+net_page).removeClass('page'+total_page);
          $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
          $('.copy_page .first_result').html('');
          $('.copy_page .table').html('');
          $('.copy_page .first_result').html('');
          $('.copy_page .page'+net_page+' .terms-condition').html(term);
          $('.copy_page .page'+net_page+' .author').html(author);
          $('.copy_page .page'+net_page+' .content').css('min-height','29cm');
        }
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .bill_master').html('').removeClass('bill_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.more_result'+net_page).append(master);
        $('.copy_page .first_result').html('');
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author); 
        $('.copy_page .page'+net_page+' .content').css('min-height','29cm');
      }
    }else{
      /// master total amount
      var height = $('.first_result').height();
      var rest_height = 960 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.first_result').append(master);
        if ((parseFloat(rest_height) - 100) >= 50) {
          $('.terms-condition').html(term);
          $('.author').html(author);
          $('.content').css('min-height','24cm');
        }else{
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .bill_master').html('').removeClass('bill_master');
          $('.copy_page .page').last().addClass('page'+net_page);
          $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
          $('.copy_page .page'+net_page).removeClass('page'+total_page);
          $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
          $('.copy_page .first_result').html('');
          $('.copy_page .table').html('');
          $('.copy_page .first_result').html('');
          $('.copy_page .page'+net_page+' .terms-condition').html(term);
          $('.copy_page .page'+net_page+' .author').html(author);
          $('.copy_page .page'+net_page+' .content').css('min-height','29cm');

        }
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .bill_master').html('').removeClass('bill_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.more_result'+net_page).append(master);
        $('.copy_page .first_result').html('');
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author);
        $('.copy_page .page'+net_page+' .content').css('min-height','29cm');
      }
    }

    var office = $('.factory_copy').children().clone();
    $('.office_copy').append(office);
    $('.office_copy .copy_name').text('OFFICE COPY');

    $(".page").show();
    window.print();
        
    window.onafterprint = function(){
      var bill_no = $('#bill_no').val();
      $.ajax({
      type:'post',
      url:"<?php echo e(route('report.print_bill_count')); ?>",
      data:{
        'bill_no':bill_no, '_token':token,
      },
      success:function(result){            
        window.close();
      },      
      });          
    }   
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/bill_details.blade.php ENDPATH**/ ?>