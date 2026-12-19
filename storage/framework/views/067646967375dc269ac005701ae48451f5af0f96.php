<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('/css/main.css')); ?>">
    <!-- Font-icon css-->
    <link rel="stylesheet" href="<?php echo e(asset('/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('/css/toastr.css')); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('/images/logo/solver_logo.jpg')); ?>">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <?php echo $__env->yieldPushContent('css'); ?>

  </head>
  <body class="app sidebar-mini rtl" onload="preloaderf()">
    <div id="loader">
      <div class="ring">Loading...
        <span></span>
      </div>
    </div>
    <input type="hidden" value="<?php echo e(csrf_token()); ?>" class="token">
    <!-- header -->
      <?php echo $__env->make('layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- header -->
    
    
    <!-- Sidebar menu-->
      <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Sidebar menu-->
    

    <!-- main content-->
    <main class="app-content">

      <?php echo $__env->yieldContent('breadcrumb'); ?>    
      <?php echo $__env->yieldContent('content'); ?>
      
    </main>
    <!-- main content-->

     
    <!-- Essential javascripts for application to work-->
    <script src="<?php echo e(asset('/js/jquery-3.2.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/main.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/toastr.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/sweetalert.min.js')); ?>"></script>

        <?php echo Toastr::message(); ?>

        
    <?php echo $__env->yieldPushContent('js'); ?>

    <script>
      var token = $('.token').val();
      
      // var idleMax = 120;// Logout after 120 minutes of IDLE
      //   var idleTime = 0;
      //   $(document).ready(function () {
      //       var idleInterval = setInterval("timerIncrement()", 120000000); 
      //       $(this).mousemove(function (e) {idleTime = 0;});
      //       $(this).keypress(function (e) {idleTime = 0;});
      //   });

      //   function timerIncrement() {
      //       idleTime = idleTime + 1;
      //       if (idleTime > idleMax) { 
      //           window.location="<?php echo e(route('.')); ?>";
      //       }
      //   }
      




        // report check function
      function pending_report_check(){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('pending_report')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);

            if (data.quotation > 0) {
              $('.pn_q').removeClass('d-none');
            }else{
              $('.pn_q').addClass('d-none');
            }

            // if (data.requisition > 0) {
            //   $('.pn_r').removeClass('d-none');
            // }else{
            //   $('.pn_r').addClass('d-none');
            // }

            if ((parseInt(data.bill) + parseInt(data.challan)) > 0) {
              $('.pn_b').removeClass('d-none');
            }else{
              $('.pn_b').addClass('d-none');
            }

            if (data.purchase > 0) {
              $('.pn_p').removeClass('d-none');
            }else{
              $('.pn_p').addClass('d-none');
            }

            if (data.stock > 0) {
              $('.pn_o').removeClass('d-none');
            }else{
              $('.pn_o').addClass('d-none');
            }

            if (data.repair > 0) {
              $('.pn_re').removeClass('d-none');
            }else{
              $('.pn_re').addClass('d-none');
            }

            if (data.damage > 0) {
              $('.pn_dam').removeClass('d-none');
            }else{
              $('.pn_dam').addClass('d-none');
            }

            if (data.money_receipt > 0) {
              $('.pn_recpt').removeClass('d-none');
            }else{
              $('.pn_recpt').addClass('d-none');
            }


            // if (data.supplier_payment > 0) {
            //   $('.pn_sup_payment').removeClass('d-none');
            // }else{
            //   $('.pn_sup_payment').addClass('d-none');
            // }



            if (data.workshop > 0) {
              $('.workshop_challan').removeClass('d-none');
            }else{
              $('.workshop_challan').addClass('d-none');
            }


            if (data.workshop_bill > 0) {
              $('.workshop_billc').removeClass('d-none');
            }else{
              $('.workshop_billc').addClass('d-none');
            }

            if (data.workshop_payment > 0) {
              $('.workshop_paymentc').removeClass('d-none');
            }else{
              $('.workshop_paymentc').addClass('d-none');
            }


            $('.pending_qut').text(data.quotation);
            // $('.pending_req').text(data.requisition);
            $('.pending_bill').text((parseInt(data.bill) + parseInt(data.challan)));
            $('.pending_stock').text(data.stock);
            $('.pending_purchase').text(data.purchase);
            $('.pending_repair').text(data.repair);
            $('.pending_damage').text(data.damage);
            $('.pending_receipt').text(data.money_receipt);
            // $('.pending_sup_pay').text(data.supplier_payment);
            $('.pending_workshop_challan').text(data.workshop);
            $('.pending_workshop_billc').text(data.workshop_bill);
            $('.pending_workshop_paymentc').text(data.workshop_payment);
            $('.total_pending').text(data.total_pending);           
          },
        });       
      }


        // report approve function
      function pending_report_approve(){
        $.ajax({
          type:'post',
          url:"<?php echo e(route('pending_report_approve')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            if (data.quotation > 0) {
              $('.pn_qa').removeClass('d-none');
            }else{
              $('.pn_qa').addClass('d-none');
            }

            // if (data.requisition > 0) {
            //   $('.pn_ra').removeClass('d-none');
            // }else{
            //   $('.pn_ra').addClass('d-none');
            // }

            if ((parseInt(data.bill) + parseInt(data.challan)) > 0) {
              $('.pn_ba').removeClass('d-none');
            }else{
              $('.pn_ba').addClass('d-none');
            }


            if (data.workshop_bill > 0) {
              $('.pn_workshop_ba').removeClass('d-none');
            }else{
              $('.pn_workshop_ba').addClass('d-none');
            }


            if (data.workshop_payment > 0) {
              $('.pn_workshop_pa').removeClass('d-none');
            }else{
              $('.pn_workshop_pa').addClass('d-none');
            }


            if (data.pending_bill > 0) {
              $('.pn_old_bill_menu').removeClass('d-none');
            }else{
              $('.pn_old_bill_menu').addClass('d-none');
            }

            if (data.supplier_payment > 0) {
              $('.pn_sup_payment').removeClass('d-none');
            }else{
              $('.pn_sup_payment').addClass('d-none');
            }

            if (data.tada_payment > 0) {
              $('.pn_tada_pa').removeClass('d-none');
            }else{
              $('.pn_tada_pa').addClass('d-none');
            }

            if (data.requisition_payment > 0) {
              $('.pn_cash_requisition_pa').removeClass('d-none');
            }else{
              $('.pn_cash_requisition_pa').addClass('d-none');
            }
            
            if (data.overtime > 0) {
              $('.pn_overtime_pa').removeClass('d-none');
            }else{
              $('.pn_overtime_pa').addClass('d-none');
            }
            
            if (data.investorPayment > 0) {
              $('.pn_investment').removeClass('d-none');
            }else{
              $('.pn_investment').addClass('d-none');
            }

            
            $('.pending_qut_ap').text(data.quotation);
            // $('.pending_req_ap').text(data.requisition);
            $('.pending_bill_ap').text((parseInt(data.bill) + parseInt(data.challan)));
            $('.pending_workshop_bill_ap').text(data.workshop_bill);
            $('.pending_workshop_payment_ap').text(data.workshop_payment);
            $('.total_pending_moneyreceipt').text(data.money_receipt);  
            $('.totalOldPendingBill').text(data.pending_bill); 
            $('.pending_sup_pay').text(data.supplier_payment); 
            $('.pending_tada_payment_ap').text(data.tada_payment); 
            $('.pending_cash_requisition_payment_ap').text(data.requisition_payment); 
            $('.pending_overtime_payment_ap').text(data.overtime);
            $('.pn_investment_payment_ap').text(data.investorPayment);
            $('.total_pending_ap').text(data.total_pending);           
                     
          },
        });       
      }


        // product reorder function
      function reorder() {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('product-reorder-check')); ?>",
          data:{
            '_token':token,
          },
          success:function(result){
            var data = JSON.parse(result);
            if (data.reorder > 0) {
              $('.reorder_menu').removeClass('d-none');
            }else{
              $('.reorder_menu').addClass('d-none');
            } 
            $('.total_reorder').text(data.reorder); 
          },
        });
      }




      // loadlink();
      pending_report_check();
      pending_report_approve();

      setInterval(function(){
        // $('.notifi_result').html('');
        // loadlink();
        pending_report_check();
        pending_report_approve();

      }, 480000);


      reorder();
      // setInterval(function(){
      //   reorder();
      // }, 480000);


      /// page pre loader function
      function preloaderf() {
        $('#loader').addClass('d-none');
      }


    </script>
  </body>
</html><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/layouts/master.blade.php ENDPATH**/ ?>