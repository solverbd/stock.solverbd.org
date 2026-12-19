

<?php $__env->startSection('title'); ?>
  <?php
    $factory = $master->factory->company_name;
    $name = explode(' ',trim($factory));
  ?>
  <?php echo e(strtoupper($name[0])); ?> Challan <?php echo e($master->challan_no); ?>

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
          max-height: 7.50cm;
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
      <h1><i class="fa fa-th-list"></i> Challan Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.challan_report')); ?>">Challan report</a></li>
      <li class="breadcrumb-item active">Challan details</li>
    </ul>
    <button type="button" id="btn" class="btn btn-sm btn-primary">
          Print 
    </button>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
    <?php
      $qty = 0;
      $oqty = 0;
    ?>
    <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>" >
    <input type="hidden" id="challan_no" value="<?php echo e($master->challan_no); ?>" >
  <div class="factory_copy">
    <div class="main"> 
      <div class="page">
        <div class="header">
          <div class="banner">
            <div class="div" style="width: 50%; float: left;">
              
                <img class="mt-2" src="data:image/png;base64,<?php echo e(base64_encode($barcode)); ?>" alt="barcode"    /> <br>
                <p class="font-weight-bold text-center" style="width: 250px; letter-spacing: 12px;"><?php echo e($master->challan_no); ?></p>
              
            </div>
            <div class="div" style="width: 50%; float: right;">
                <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
            </div> 
            
          </div>
          <div class="2nd" style="width: 100%; height: 1.50cm; font-size: 17px;">
            <div class="2nd-left" style="width: 40%; float: left; font-weight: bold;">
              Date: <?php echo e(date('F d,Y', strtotime($master->challan_date))); ?>

            </div>

            <div class="2nd-right" style="width: 60%; float: right;">
              <div class="factory" style="width: 45%; float: left;">
                <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;" class="copy_name">Customer Copy</span>
              </div>
              <div class="no" style="width: 55%; float: right; ">

                <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; ">
                <span style="width: 85px; display: inline-block; text-align: left;">Challan No</span>: <?php echo e($master->challan_no); ?>

                </p>

                <?php if($master->challan_type == 'new_bill' || $master->challan_type == 'repair_bill'): ?>
                  <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right;">
                    <span style="width: 85px; display: inline-block; text-align: left;">Bill No</span>: <?php echo e($master->bill_no); ?>

                  </p>
                <?php endif; ?>                
                
              </div>
            </div>
          </div>
          <div class="address" style="text-transform: uppercase; font-size: 17px;">
            <h6 style="line-height: 16px; margin: 0; padding: 0; ">To,</h6>
            <p style="line-height: 16px; margin: 0; padding: 0;">
              <?php echo e($master->factory->company_name); ?>

            </p>
            <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px; " class="text-capitalize" ><span class="text-uppercase" >Address</span>: <?php echo e(strtolower($master->factory->location)); ?></p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 90px; display: inline-block;">Kind Attn</span> 
              <span class="text-capitalize" >: <?php echo e($master->factory->attn_name); ?></span>
            </p>
            <p style="margin: 0; padding: 0; line-height: 15px;">
              <span style="width: 90px; display: inline-block;">CC </span> 
              <span class="text-capitalize" >: <?php echo e($master->factory->cc_name); ?></span>
            </p>
            <br>
            <h6 style="font-weight: bold; text-align: center;">
              <span style="border-bottom: 1px solid; font-size: 20px;">CHALLAN</span>
            </h6>
          </div>
        </div>

        <div class="content">
          
            <table class="table">
              <tr class="text-center text-capitalize" style="font-size: 17px; font-weight: bold;">
                <td style="width: 40px; padding: 5px;">SL#</td>
                <td style="padding: 5px;" >Description</td>
                <td style=" padding: 5px;">Warranty</td>
                <td style=" padding: 5px;">Brand</td>
                <td style=" padding: 5px;">Quantity</td>
              </tr>
              <tbody style="border: 1px solid;" class="first_result ttt">
              </tbody>
            </table>

            <div class="terms-condition" style="font-weight: bold; font-size: 17px;"></div>           

        </div>
        <div class="footer" >
          <div class="author" style="margin-top: 15px;"></div>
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
      jQuery(document).bind("keyup keydown", function(e){
          if(e.ctrlKey && e.keyCode == 80){
            alert('Please click print button for print');
            return false;
          }
      });


    var details = <?php echo json_encode($details); ?>;
    var total_qty = 0;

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
              var brand = val.ml_brand;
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
            var brand = '-----';
          }else{
            var brand = val.brand_name;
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
          var result = '<tr class="text-center py-2"> <td style="width: 40px;" class="align-middle">'+key+'</td> <td class="text-left font-weight-bold"> <div style="font-size: 15px; margin-left:5px;">'+description+'</div> <p style="font-size: 15px;">'+model+'</p>  <p style="font-size: 15px; ">'+origin+'</p> <p>'+sl+' '+serial+'</p>  </td> <td style="width: 100px;" class="align-middle" > '+warranty+' </td> <td style="width: 100px;" class="align-middle" >'+brand+'  </td> <td style="width: 110px;" class="align-middle text-right" ><span class="mr-3" >'+val.qty+' '+val.product_unit+''+plural+'</span> </td>  </tr> ';
        <?php else: ?>
          var result = '<tr class="text-center py-2"> <td style="width: 40px;" class="align-middle">'+key+'</td> <td class="text-left font-weight-bold"> <p style="font-size: 15px;">'+category+'</p>  <p style="font-size: 15px; ">'+product+'</p> <div style="font-size: 15px;">'+description+'</div><p>'+sl+' '+serial+'</p>  </td> <td style="width: 100px;" class="align-middle" > '+warranty+' </td> <td style="width: 100px;" class="align-middle" >'+brand+'  </td> <td style="width: 110px;" class="align-middle text-right" ><span class="mr-3" >'+val.qty+' '+val.product_unit+''+plural+'</span> </td>  </tr> ';
        <?php endif; ?>


        var total_page = $('.page').length;


        if (total_page > 1) {
          height = $('.more_result'+total_page).height();
          var maxheight = 1150;
        }else{
          var height = $('.first_result').height();
          var maxheight = 950;
        }


        if (height > parseInt(maxheight)) {
          var page = $('.main').children().clone();
          var net_page = parseInt(total_page) + 1;
          $('.copy_page').append(page); 
          $('.copy_page .qut_master').html('').removeClass('qut_master');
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

        total_qty = (parseFloat(total_qty) + parseFloat(val.qty));
    });

    var total_page = $('.page').length; 
    var master = '<tr>  <td colspan="4" style="text-align: right; font-weight: bold;">Total Quantity:</td>   <td style="padding-left: 5px; font-weight: bold; text-align: center;" >'+total_qty+'</td>  </tr>';

    var author = `<div class="prepared" style="width: 45%; float: left;">                
      <span class="d-block ml-3" ><img src="<?php echo e(asset($master->checked->signature)); ?>" alt=""></span>                 
      <span class="d-inline-block ml-3" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->checked->signature == null? 'margin-top: 80px;': ''); ?>  ">CHECKED BY </span><br>
      <span class="font-weight-bold text-uppercase name" ><?php echo e($master->checked->first_name); ?> <?php echo e($master->checked->middle_name); ?> <?php echo e($master->checked->last_name); ?></span>              
    </div>               
    <div style="width: 55%; float: right;">                 
      <div style="width:50%; float: left; font-weight: bold;">   
        <?php if($master->authorized == 999): ?>                                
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
        <span class="d-inline-block " style="border-top: 1px solid; font-weight: bold; margin-top:100px;">RECEIVED BY</span>                 
      </div> 
      </div>`;



    var challan_type =  '<?php echo e($master->challan_type); ?>';
    if(challan_type == 'warranty_purpose_bill'){
      var term = 'N. B: Warranty Purpose.';
    }else if(challan_type == 'repair_bill'){
      var term = 'N. B: Return & Repair Bill Purpose.';
    }else if(challan_type == 'repair_warranty_purpose_bill'){
      var term = 'N. B: Repair Warranty Purpose.';
    }else if(challan_type == 'return_purpose_bill'){
      var term = 'N. B: Return Purpose.';
    }else if(challan_type == 'test_purpose_bill'){
      var term = 'N. B: Test Purpose(Returnable).';
            
    }else if(challan_type == 'warranty_purpose_replacement'){
      var term = 'N. B: Warranty Purpose Replacement';
    }else if(challan_type == 'backup_purpose'){
      var term = 'N. B: Backup Purpose(Returnable).';
    }else if(challan_type == 'software_setup_purpose'){
      var term = 'N. B: Software Setup Purpose.';
    }else if(challan_type == 'gift_purpose_bill'){
      var term = 'N. B: Gift Purpose.';
    }else if(challan_type == 'return_to_supplier'){
      var term = 'N. B: Product Return Purpose.';
    }else{
      var term = 'N. B: Bill Purpose.';
    }
              

  if (total_page > 1) {
      // master total amount
      var height = $('.more_result'+total_page).height();
      var rest_height = 1150 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.copy_page .more_result'+total_page).append(master);
        $('.copy_page .page'+total_page+' .terms-condition').html(term);
        $('.copy_page .page'+total_page+' .author').html(author);
        $('.copy_page .first_result').html('');
        
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .qut_master').html('').removeClass('qut_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.copy_page .first_result').html('');
        $('.copy_page .more_result'+net_page).append(master);
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author); 
        $('.copy_page .page'+net_page+' .content').css('min-height','29cm'); 

      }


  }else{
      /// master total amount
      var height = $('.first_result').height();
      var rest_height = 950 - parseFloat(height);
      if (parseFloat(rest_height) >= 125) {
        $('.first_result').append(master);        
        $('.author').html(author);
        $('.terms-condition').html(term);
        
      }else{
        var page = $('.main').children().clone();
        var net_page = parseInt(total_page) + 1;
        $('.copy_page').append(page); 
        $('.copy_page .qut_master').html('').removeClass('qut_master');
        $('.copy_page .page').last().addClass('page'+net_page);
        $('.copy_page .page'+net_page+ ' tbody' ).addClass('more_result'+net_page);
        $('.copy_page .page'+net_page).removeClass('page'+total_page);
        $('.copy_page .page'+net_page).removeClass('more_result'+total_page); 
        $('.copy_page .first_result').html('');
        $('.copy_page .headm').html('');
        $('.copy_page .first_result').html('');
        $('.copy_page .more_result'+net_page).append(master);
        $('.copy_page .page'+net_page+' .terms-condition').html(term);
        $('.copy_page .page'+net_page+' .author').html(author);
        $('.copy_page .page'+net_page+' .content').css('min-height','29cm');
      }

  }
  

      var office = $('.factory_copy').children().clone();
      $('.office_copy').append(office);
      $('.office_copy .copy_name').text('OFFICE COPY');
    


      var token = $('#token').val();
      $(".page").show();
      window.print();

      
      window.onafterprint = function(){
         var challan_no = $('#challan_no').val();
         $.ajax({
          type:'post',
          url:"<?php echo e(route('report.print_challan_count')); ?>",
          data:{
             'challan_no':challan_no, '_token':token,
          },
          success:function(result){            
            window.close();
          },
          
         });
      }
      
      
    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/challan_details.blade.php ENDPATH**/ ?>