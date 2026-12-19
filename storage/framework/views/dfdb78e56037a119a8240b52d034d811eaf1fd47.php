

<?php $__env->startSection('title'); ?>
  <?php
    $factory = $master->factory->company_name;
    $name = explode(' ',trim($factory));
  ?>
  <?php echo e(strtoupper($name[0])); ?> Requisition <?php echo e($master->req_no); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>

    <style>

      .page{        
        width: 21cm;
        height: 37cm;
        padding-bottom: 1.50cm;
        padding-top: 1.50cm;
        padding-left:2cm;
        padding-right:1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 5.50cm;
      }

      .content{        
        width: 100%;
        height: 24.50cm;
        background: ;              
      }

      .footer{        
        width: 100%;
        /*height: 2cm;           */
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
          page-break-after: always;
        }
      }
    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Requisition Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.requisition_report')); ?>">Requisition report</a></li>
      <li class="breadcrumb-item active">Requisition details</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
    <input type="hidden" id="req_no" value="<?php echo e($master->req_no); ?>"> 
    <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">

    <div class="page">
      <div class="header">
        <div class="banner">
            <div class="div" style="width: 50%; float: right;">
              <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
          </div> 
        </div>
        <div class="2nd" style="width: 100%; height: 1cm;">
          <div class="2nd-left" style="width: 45%; float: left; font-weight: bold; font-size: 17px; ">
            Date: <?php echo e($master->created_at->format('F d, Y')); ?>

          </div>

          <div class="2nd-right" style="width: 55%; float: right;">
            <div class="factory" style="width: 50%; float: left;">
              <span style="border-bottom: 1px solid; font-weight: bold; font-size: 17px;">REQUISITION</span>
            </div>
            <div class="no" style="width: 50%; float: right;">
              <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; text-align: right; font-size: 17px;">REQ No: <?php echo e($master->req_no); ?></p>
              
            </div>
          </div>
        </div>
        <div class="address" style="text-transform: uppercase;">
          <p style="line-height: 16px; margin: 0; padding: 0; font-size: 17px;">TO, MANAGING DIRECTOR</p> 
          
          <p style="line-height: 16px; margin: 0; padding: 0; ">
            <span style="width: 125px; display: inline-block;">REQUISITION FOR</span>:
              <span style="text-transform: uppercase;"><?php echo e($master->factory->company_name); ?></span>

          </p>
          <p style="margin: 0; padding: 0; line-height: 16px; ">
            <span style="width: 125px; display: inline-block;">PURPOSE</span>:
              <?php echo e($master->purpose); ?>

         </p>
         <?php if($master->work_order_no): ?>
          <p style="line-height: 16px; margin: 0; padding: 0; ">
             <span style="width: 125px; display: inline-block;">P.O. NO</span>:
             <?php echo e($master->work_order_no); ?>

          </p>
          <?php endif; ?>
        </div>
      </div>

      <div class="content">
        
          <table class="table">
            <tr class="text-center text-capitalize" style="font-size: 17px; font-weight: bold;">
              <td style="width: 40px; padding: 5px; ">SL#</td>
              <td style="padding: 5px;" >Description</td>
              <td style="width: 50px; padding: 5px; ">Quantity</td>
              <td style="width: 110px; padding: 5px; ">Unit Price</td>
              <td style="width: 130px; padding: 5px; ">Total Amount</td>
              <td style="width: 130px; padding: 5px; ">Sale Price</td>
            </tr>
            <tbody style="border: 1px solid;" >
              <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                     
                <tr class="text-center py-1">                  
                  <td style="width: 40px;" class="align-middle" ><?php echo e($key+1); ?></td>
                  <td class="text-left ">
                    <p style="font-size: 15px; font-weight: bold;">
                      <?php if( $data->product->sub_category->category->category_name == 'Inverter'): ?>
                            <?php echo e($data->product->sub_category->category->category_name); ?><br>
                      <?php elseif($data->product->sub_category->sub_cat_name == $data->product->product_name): ?>

                      <?php else: ?>
                        <?php echo e($data->product->sub_category->sub_cat_name); ?><br>
                      <?php endif; ?>
                    </p>

                    <?php if(strtolower($data->product->brand->brand_name) == 'any'): ?>
                      
                    <?php else: ?>
                      <p >
                        Brand: <?php echo e($data->product->brand->brand_name); ?>

                      </p>
                    <?php endif; ?>

                    <p style="font-size: 15px; font-weight: bold;">
                      <?php if($data->product->name_type == 'Model'): ?>
                        Model: <?php echo e($data->product->product_name); ?>

                      <?php elseif($data->product->name_type == 'Size'): ?>
                        Size: <?php echo e($data->product->product_name); ?>

                      <?php elseif($data->product->name_type == 'Capacity'): ?>
                        Capacity: <?php echo e($data->product->product_name); ?>

                      <?php else: ?>
                        <?php echo e($data->product->product_name); ?>

                      <?php endif; ?>
                    </p>
                    
                    <div  style="font-size: 15px; font-weight: bold;">
                      <?php echo $data->product->description; ?>

                    </div>
                    
                  </td>
                  <td style="width: 50px;" class="align-middle" >
                    <?php echo e($data->qty); ?> <?php echo e($data->product->product_unit); ?></td>
                  <td style="width: 110px;" class="align-middle" ><?php echo e(number_format($data->unit_price)); ?></td>
                  <td style="width: 130px;" class="align-middle" ><?php echo e(number_format($data->total_price)); ?></td>
                  <?php if($key == 0): ?>
                    <td rowspan="<?php echo e(count($details)); ?>" class="align-middle" ><?php echo e(number_format($master->sales_price)); ?></td>
                  <?php endif; ?>
                </tr>                 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td colspan="4" style="text-align: right; font-weight: bold; padding-right: 5px;">Total Amount:</td>
                <td style="padding-left: 5px; text-align: center; font-weight: bold " ><?php echo e(number_format($master->purchase_price)); ?></td>
                <td></td>
              </tr>
              <tr>
                <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 5px; ">Minimum Sales Amount:</td>
                <td style="padding-left: 5px; text-align: center;  font-weight: bold " ><?php echo e(number_format($master->sales_price)); ?></td>

              </tr>
            </tbody>
          </table>

      </div>

      <div class="footer">
        <div class="author"  style="width: 100%;">
            <div class="prepared" style="width: 40%; float: left; ">
              <span class="d-block ml-4" ><img src="<?php echo e(asset($master->prepared->signature)); ?>" alt=""></span> 
              <span class="d-inline-block ml-4" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->prepared->signature == null? 'margin-top: 80px;': ''); ?> ">PREPARED BY </span><br><span class="font-weight-bold text-uppercase name" ><?php echo e($master->prepared->first_name); ?> <?php echo e($master->prepared->middle_name); ?> <?php echo e($master->prepared->last_name); ?></span>
            </div> 

            <div style="width: 60%; float: right;"> 
              <div style="width:50%; float: left; font-weight: bold;">
               
                <span class="d-block ml-5" ><img src="<?php echo e(asset($master->checked->signature)); ?>" alt=""></span> 
                <span class="d-inline-block ml-5" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->checked->signature == null? 'margin-top: 80px;': ''); ?> ">CHECKED BY</span><br><span class="font-weight-bold text-uppercase name" ><?php echo e($master->checked->first_name); ?> <?php echo e($master->checked->middle_name); ?> <?php echo e($master->checked->last_name); ?></span>
              </div>
              <div style="width: 50%; float: right; text-align: right; font-weight: bold;">                 
                  <span class="d-block mr-4" >
                    <img src="<?php echo e(asset($master->author->signature)); ?>" alt="">
                  </span> 
                  <span class="d-inline-block mr-4" style="border-top: 1px solid; font-weight: bold; <?php echo e($master->author->signature == null? 'margin-top: 80px;': ''); ?>  ">AUTHORIZED BY</span><br><span class="font-weight-bold text-uppercase name" ><?php echo e($master->author->first_name); ?> <?php echo e($master->author->middle_name); ?> <?php echo e($master->author->last_name); ?></span>
              </div> 
            </div>          
        </div>
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>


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

      $(".page").show();
      window.print();
      
   window.onafterprint = function(){
     var req_no = $('#req_no').val();
     $.ajax({
       type:'post',
       url:"<?php echo e(route('report.print_requisition_count')); ?>",
       data:{
         'req_no':req_no, '_token':token,
       },
       success:function(result){            
         window.close();
       },
      
     });
      
   }

    


    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/requisition_details.blade.php ENDPATH**/ ?>