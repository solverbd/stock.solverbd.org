

<?php $__env->startSection('title', 'Report | Money Receipt Print'); ?>

<?php $__env->startPush('css'); ?>

    <style>


      .page{        
        width: 21cm;
        height: 37cm;
        padding-bottom: 0.20cm;
        padding-top: 0.20cm;
        padding-left: 2cm;
        padding-right: 0.20cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;   
        font-size: 25px;
        font-family: Arial, Helvetica, sans-serif;
      }

      .customer_copy{
        height: 19cm;
        width: 100%;
        float: left;
        background-color:  ;
        border-bottom: 1px dashed ;
      }

      .office_copy{
        height: 18cm;
        width: 100%;
        float: left;
        background: ;
        margin-top: 70px;
      }

     .header{        
        width: 100%;
        float: left;
        padding-bottom: 2px;
        border-bottom: 2px #f9762a solid;
      }

      .logo_area{
        width: 100%;
        float: left;
        margin-bottom: 5px;
      }

      .barcode{
        width: 50%;
        float: left;

      }
      .logo{
        width: 50%;
        float: right;
      }

      .address{
        width: 100%;
        float: left;
      }

      .title{
        width: 100%;
        float: left;  
        text-align: center;
        margin-top: 15px;     
      }

      .receipt{
        background: #121886;
        font-weight: bold;
        color: white;
        padding: 8px;
        border-radius: 5px;
        font-size: 30px;
      }
      .date_section{
        width: 100%;
        float: left;
      }

      .date{
        width: 50%;
        float: left;
      }

      .receipt_no{
        width: 50%;
        float: right;
        text-align: right;
      }

      .factory_area{
        width: 100%;
        float: left;
        margin-top: 15px;
      }

      .factory{
        width: 33%;
        float: left;
      }

      .factory_name{
        width: 67%;
        float: left;
        border-bottom: 1px dashed ;
        text-transform: capitalize;
      }

      .taka_are{
        width: 100%;
        float: left;
        margin-top: 30px;
      }

      .taka{
        width: 40%;
        float: left;
      }
      .taka_word{
        width: 60%;
        float: right;
      }

      .taka_t{
        width: 45%;
        float: left;
      }

      .tada_text{
        width: 55%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }

      .word_t{
        width: 25%;
        float: left;
      }

      .word_text{
        width: 75%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }


      .payment_type_are{
        width: 100%;
        float: left;
        margin-top: 30px;
      }

      .bank_area{
        width: 80%;
        float: left;
      }
      .cheque_no{
        width: 60%;
        float: left;
      }

      .bank{
        width: 40%;
        float: right;
      }

      .payment_date{
        width: 20%;
        float: right;
      }

      .checque_field{
        width: 50%;
        float: left;
      }

      .bank_filed{
        width: 30%;
        float: left;
      }

      .payment_date_field{
        width: 30%;
        float: left;
      }

      .cheque_text{
        width: 50%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }

      .bank_text{
        width: 70%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }

      .payment_date_text{
        width: 70%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }




      .purpose_area{
        width: 100%;
        float: left;
        margin-top: 30px;
      }

      .purpose_field{
        width: 20%;
        float: left;
      }

      .purpose_text{
        width: 80%;
        float: right;
        border-bottom: 1px dashed ;
        padding-top: 27px;
      }

      .author{
        width: 100%;
        float: left;
        margin-top: 40px;
      }

      .img{
        text-align: right;
        margin-right: 50px;
      }
      .author_filed{
        margin-top: 5px;
        text-align: right;        
      }

      .generate{
        width: 100%;
        padding: 0;
        margin: 0;
        text-align: center;
      }
      .generate p{
        text-align: center;
        font-size: 18px;
      }

  }



       @page  {
        size: A4;
        margin: 0;
      }

      @media  print {
        .page {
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
      <h1><i class="fa fa-th-list"></i> Money Receipt Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.requisition_report')); ?>">Money receipt report</a></li>
      <li class="breadcrumb-item active">Money Receipt Print</li>
    </ul>   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
    <input type="hidden" id="req_no" value="<?php echo e($master->receipt_no); ?>"> 
    <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">

    <div class="page">
      <div class="customer_copy">

        <div class="header">
          <div class="logo_area ">
            <div class="barcode">
              <img src="data:image/png;base64,<?php echo e(base64_encode($barcode)); ?>" alt="barcode"  style="width: 250px;"   /> <br>
              <p class="font-weight-bold text-center" style="width: 250px; letter-spacing: 12px; line-height: 25px;"><?php echo e($master->receipt_no); ?></p>
            </div>
            <!--<div class="logo text-right">-->
            <!--  <img src="<?php echo e(asset('/images/logo/solver_logo.jpg')); ?>" alt="" height="60px" width="90px" >-->
            <!--  &nbsp;&nbsp;&nbsp;&nbsp;-->
            <!--  <img src="<?php echo e(asset('/images/logo/solver_header.jpg')); ?>" alt="" height="60px" width="210px"  >-->
            <!--</div>             -->
            
            <div class="logo text-right">
              <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; " >
            </div>            
          </div>
          <div class="address ">
            <p style="text-align: center; margin: 0; font-size: 15px; ">ABC SKYRISE, 26 Shahjalal Avenue, 5th Floor, Sector 04. Uttara. Dhaka -1230, Bangladesh.</p>
            <p style="text-align: center; padding: 0; line-height: 15px; font-size: 15px; margin-bottom: 0; ">Tele: +8801847304596, +8801847304597  E-mail: info@solverbd.com</p>
          </div>
        </div>

        <div class="title">
          <span class="receipt">Money Receipt</span>
        </div>

        <div class="date_section">
          <div class="date">
            <span>Date: <?php echo e(date('d-m-Y', strtotime($master->receipt_date))); ?> </span>
          </div>
          <div class="receipt_no">
            <span>NO: <?php echo e($master->receipt_no); ?> </span>
          </div>
        </div>

        <div class="factory_area">
          <div class="factory">Received with thanks from: </div> 
          <div class="factory_name "><?php echo e(strtolower($master->factory->company_name)); ?></div>
        </div>

        <div class="taka_are " >
          <div class="taka">
            <div class="taka_t">a sum of Taka: </div> <div class="tada_text" ></div>
          </div>
          <div class="taka_word">
            <div class="word_t">(In words):</div> <div class="word_text"></div>
          </div>
        </div>

        <div class="payment_type_are">  
          <div class="bank_area">    
            <div class="cheque_no">
              <div class="checque_field">by cash/cheque No:</div>
              <div class="cheque_text"></div>
            </div>
            <div class="bank">
              <div class="bank_filed">Bank:</div>
              <div class="bank_text"></div>
            </div>
          </div> 

          <div class="payment_date">
            <div class="payment_date_field">Date:</div>
            <div class="payment_date_text"></div>
          </div>
        </div>

        <div class="purpose_area">
          <div class="purpose_field">On Account of:</div>
          <div class="purpose_text"></div>
        </div>

        <div class="author">
          <div class="img ">
            <img src="<?php echo e(asset($master->user->signature)); ?>" alt="">
          </div>
          <div class="author_filed">
            <span style="border-top: 1px dashed ; display: inline-block;"> Authorized Signature </span>
          </div>

          <div class="generate">
            <p>[ N.B: This is a software generated money receipt. ]</p>
          </div>
        </div>       

      </div>
      

      <div class="office_copy">
        <div class="header">
          <div class="logo_area ">
            <div class="barcode">
              <img src="data:image/png;base64,<?php echo e(base64_encode($barcode)); ?>" alt="barcode"  style="width: 250px;"   /> <br>
              <p class="font-weight-bold text-center" style="width: 250px; letter-spacing: 12px; line-height: 25px;"><?php echo e($master->receipt_no); ?></p>
            </div>
            <!--<div class="logo text-right">-->
            <!--  <img src="<?php echo e(asset('/images/logo/solver_logo.jpg')); ?>" alt="" height="60px" width="90px" >-->
            <!--  &nbsp;&nbsp;&nbsp;&nbsp;-->
            <!--  <img src="<?php echo e(asset('/images/logo/solver_header.jpg')); ?>" alt="" height="60px" width="210px"  >-->
            <!--</div>            -->
            <div class="logo text-right">
              <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; " >
            </div> 
          </div>
          <div class="address d-block">
            <p style="text-align: center; margin: 0; font-size: 15px; ">ABC SKYRISE, 26 Shahjalal Avenue, 5th Floor, Sector 04. Uttara. Dhaka -1230, Bangladesh.</p>
            <p style="text-align: center; padding: 0; line-height: 15px; font-size: 15px; margin-bottom: 0; ">Tele: +8801847304596, +8801847304597  E-mail: info@solverbd.com</p>
          </div>
        </div>

        <div class="title">
          <span class="receipt">Money Receipt</span>
        </div>

        <div class="date_section">
          <div class="date">
            <span>Date: <?php echo e(date('d-m-Y', strtotime($master->receipt_date))); ?> </span>
          </div>
          <div class="receipt_no">
            <span>NO: <?php echo e($master->receipt_no); ?> </span>
          </div>
        </div>

        <div class="factory_area">
          <div class="factory">Received with thanks from: </div> 
          <div class="factory_name "><?php echo e(strtolower($master->factory->company_name)); ?></div>
        </div>

        <div class="taka_are " >
          <div class="taka">
            <div class="taka_t">a sum of Taka: </div> <div class="tada_text" ></div>
          </div>
          <div class="taka_word">
            <div class="word_t">(In words):</div> <div class="word_text"></div>
          </div>
        </div>

        <div class="payment_type_are">  
          <div class="bank_area">    
            <div class="cheque_no">
              <div class="checque_field">by cash/cheque No:</div>
              <div class="cheque_text"></div>
            </div>
            <div class="bank">
              <div class="bank_filed">Bank:</div>
              <div class="bank_text"></div>
            </div>
          </div> 

          <div class="payment_date">
            <div class="payment_date_field">Date:</div>
            <div class="payment_date_text"></div>
          </div>
        </div>

        <div class="purpose_area">
          <div class="purpose_field">On Account of:</div>
          <div class="purpose_text"></div>
        </div>

        <div class="author">
          <div class="img ">
            <img src="<?php echo e(asset($master->user->signature)); ?>" alt="">
          </div>
          <div class="author_filed">
            <span style="border-top: 1px dashed ; display: inline-block;"> Authorized Signature </span>
          </div>
          <div class="generate">
            <p>[ N.B: This is a software generated money receipt. ]</p>
          </div>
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

      // $(".page").show();
      window.print();
      
      window.onafterprint = function(){
        var receipt_no = '<?php echo e($master->receipt_no); ?>';
        $.ajax({
          type:'post',
          url:"<?php echo e(route('report.print_receipt_count')); ?>",
          data:{
            'receipt_no':receipt_no, '_token':token,
          },
          success:function(result){            
            window.close();
          },
          
        });
          
      }

    


    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/money_receipt_print.blade.php ENDPATH**/ ?>