

<?php $__env->startSection('title', 'Apps Report | TADA/Cash Requisition Purpose Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
   
    <link href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    <style>      
      .table td{      
        border: 1px solid;
      }
      .table th{      
        border: 1px solid;
      }
      h4{
        border: 1px solid;
      }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  <style>
    .all_select_section{
      display: inline-block;
      float: right;
      margin-top: 0px;
      position: absolute;
      right: 30px;
      z-index: 999;
    }

    .scrollmx{
      max-height: 500px;
      overflow-y: scroll;
    }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> TADA/Cash Requisition Purpose Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">TADA/Cash Requisition Purpose Report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('filtering'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?> 

  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="" method="post" id="searchForm" class="row table-bg mt-2 p-2" >
    <?php echo csrf_field(); ?>
      <div class="col-md-2 px-1">
        <div class="from-group">
          <label for="search_type" class="font-weight-bold mb-0" >Search Type:</label>
          <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control px-1" >
            <option value="tada">TADA Report</option>
            <option value="cash">Cash Requisition Report</option>
          </select>
        </div>
      </div>

          
      <div class="col-md-2 date_section px-1">
        <div class="from-group">
          <input type="checkbox" name="date" value="<?php echo e(date('d-m-Y')); ?>" id="check_date" class="check_date  ml-1" onclick="dateBoxf()"  >
          <label for="check_date" class="font-weight-bold  ml-2 mb-0">From:</label>
          <input  type="text" class="form-control date from_date" id="from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>"    >
        </div>
      </div> 

      <div class="col-md-2 date_section px-1">
        <div class="from-group">
          <label for="to_date" class="font-weight-bold mb-0" >To:</label>
          <input type="text" class="form-control date to_date" id="to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>"  >
        </div>
      </div> 

      <div class="col-md-3 px-1">
        <div class="from-group">
          <input type="checkbox" id="employee" name="emp_id" class="employeeBox" onclick="employeeBoxf()" >
          <label for="employee" class="font-weight-bold mb-0" >Employee:</label>
          <select class="form-control text-capitalize employee" onchange="employeef(value)" >
            <option value="">Select Employee</option>
            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($data->first_name)); ?> <?php echo e(strtolower($data->last_name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      <div class="col-md-2 px-1">
        <div class="from-group">
          <input type="checkbox" id="purpose" name="purpose_type_id" class="purposeBox" onclick="purposeBoxf()" >
          <label for="purpose" class="font-weight-bold mb-0" >Purpose:</label>
          <select class="form-control text-capitalize purpose" onchange="purposef(value)" >
            <option value="">Select Purpose</option>
            <?php $__currentLoopData = $purposes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$purpose): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($purpose->purpose_type_id); ?>" class="text-capitalize"><?php echo e(strtolower($purpose->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-1 px-1">
        <div class="from-group">
          <input type="checkbox" id="payment_type" name="payment_type" class="payment_typeBoxf" onclick="payment_typeBoxf()" >
          <label for="payment_type" class="font-weight-bold mb-0" >Payment:</label>
          <select class="form-control px-0 text-capitalize payment_type" onchange="payment_typef(value)" >
            <option value="paid" class="px-0" >Paid</option>            
            <option value="pending" class="px-0" >Non Paid</option>            
          </select>
        </div>
      </div>
  </form> 

  <div class="row table-bg mt-2 py-3 default">
    <div class="col-md-12 px-0 download d-none">  
      <button type="button"  class="btn btn-sm btn-primary px-1 float-right  exportToExcel" >Excel</button>
      <button type="button"  class="btn btn-sm btn-primary px-1 float-right  " onclick="printf()" >Print</button>       
    </div>
    <div class="col-md-12 px-0 search_result"></div>
  </div>

  <div class="row table-bg mt-2 py-3 px-1 pagination_result"></div>

    
  <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="imgModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="imgModalbor" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" style="border: none;">Log Book View 
          </h4> 
          <p class="d-inline-block  pl-5 mb-0 font-weight-bold text-right"  onclick="imagerotef()">Rotate 90deg</p>        
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 img_modal text-center" style="min-height: 800px;">
              <div><img src="" class="big_img" alt="" ></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

   <!-- Jquery DataTable Plugin Js -->
<script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>

<script type="text/javascript">
  

    $('#tadaTable').DataTable({
      "pageLength": 100
    });
    

    $('.date').datepicker({  
      format: 'dd-mm-yyyy'
    });

    

    function bigimgf(img) {
      $('.big_img').attr("src",img);
      $('#imgModal').modal('show');
      $(".big_img").css({'transform': 'rotate(0deg)'});
    }

    // search type function
    function search_typef(type) {
      var token = '<?php echo e(csrf_token()); ?>';
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.tada-cash-purpose')); ?>",
        data: { 'type': type, '_token': token, },
        success:function(result){
          $('.purpose').html(result); 
        }
      });
      $('.check_date').prop('checked',false);
      $('.employeeBox').prop('checked',false);
      $('.purposeBox').prop('checked',false);
      $('.payment_typeBoxf').prop('checked',false);
      $('.search_result').html('');
      $('.pagination_result').html('');
      $('.download').addClass('d-none');
    }


    

    function employeef(emp_id) {
      if (emp_id == '') {     
        $('.employeeBox').val('').prop('checked',false);      
      }else{
        $('.employeeBox').val(emp_id).prop('checked',true);
      }
      searchf();
    } 

    function employeeBoxf(){
      var emp_id = $('.employee').val();
      if ($('.employeeBox').is(':checked')) {
        $('.employeeBox').val(emp_id);
      }else{
        $('.employeeBox').val('');
      }
      searchf();
    }  


    function purposef(purpose_id) {
      if (purpose_id == '') {     
        $('.purposeBox').val('').prop('checked',false);      
      }else{
        $('.purposeBox').val(purpose_id).prop('checked',true);
      }
      searchf();
    } 

    function purposeBoxf(){
      var purpose_id = $('.purpose').val();
      if ($('.purposeBox').is(':checked')) {
        $('.purposeBox').val(purpose_id);
      }else{
        $('.purposeBox').val('');
      }
      searchf();
    }

    function payment_typef(payment_type) {
      $('.payment_typeBoxf').val(payment_type).prop('checked',false); 
      searchf();
    } 

    function payment_typeBoxf(){
      var payment_type = $('.payment_type').val();
      if ($('.payment_typeBoxf').is(':checked')) {
        $('.payment_typeBoxf').val(payment_type);
      }else{
        $('.payment_typeBoxf').val('');
      }
      searchf();
    } 

    function dateBoxf() {
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
      }
      searchf();
    }



    /// search function
    function searchf() {
      var fromdata = $('#searchForm').serialize();
      var search_type = $('#search_type').val();
      if (search_type == 'tada') {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.tada-purpose-search')); ?>",
          data:fromdata,
          success:function(result){
            var data = jQuery.parseJSON(result);
            $('.search_result').html(data.tada); 
            $('.pagination_result').html(data.employee); 
            $('.download').removeClass('d-none');
          }
        });
      }else{
        $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.cash-requisition-purpose-search')); ?>",
          data:fromdata,
          success:function(result){
            var data = jQuery.parseJSON(result);
            $('.search_result').html(data.cash); 
            $('.pagination_result').html(data.employee); 
            $('.download').removeClass('d-none');   
          }
        });
      }      
    }

    // tada pagination search function
    function tadaPaginationf(emp_id) {
      var fromdata = $('#tadaEmployeeForm'+emp_id).serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.tada-purpose-pagination-search')); ?>",
        data:fromdata,
        success:function(result){
          $('.search_result').html(result);  
          $('.download').removeClass('d-none');
          $('.pagination').removeClass('btn-primary');
          $('.pagination').removeClass('btn-info');
          $('.pagination').addClass('btn-info');
          $('.pagination'+emp_id).addClass('btn-primary').removeClass('btn-info');
          $('html, body').animate({
            scrollTop: $('#searchForm').offset().top
          }, 500);
        }
      }); 
    }

      // cash requisition pagination search function
    function cashPaginationf(emp_id) {
      var fromdata = $('#cashEmployeeForm'+emp_id).serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.cash-requisition-purpose-pagination-search')); ?>",
        data:fromdata,
        success:function(result){
          $('.search_result').html(result);  
          $('.download').removeClass('d-none');
          $('.pagination').removeClass('btn-primary');
          $('.pagination').removeClass('btn-info');
          $('.pagination').addClass('btn-info');
          $('.pagination'+emp_id).addClass('btn-primary').removeClass('btn-info');
          $('html, body').animate({
            scrollTop: $('#searchForm').offset().top
          }, 500);
        }
      }); 
    }




    $(".exportToExcel").click(function(e){
      let file = new Blob([$('.search_result').html()], {type:"application/vnd.ms-excel"});
      let url = URL.createObjectURL(file);
      let a = $("<a />", {
        href: url,
        download: "filename.xls"}).appendTo("body").get(0).click();
        e.preventDefault();
    });



    function imagerotef() {
      $(".big_img").css({'transform': 'rotate(+90deg)', 'margin-top':'115px'});
      // $(".img_modal").css({'height': 'auto'});
    }


    function printf() {
      var divToPrint = $('.search_result');
      var newWin=window.open('','Print-Window');
      newWin.document.open();
      newWin.document.write('<html><body onload="window.print()">'+divToPrint.html()+'</body></html>');

      newWin.document.close();
      setTimeout(function(){newWin.close();},10);
     
    }

  $( document ).ready(function() {
    $('.date').change(function(){
      var datee = $('.from_date').val();
      $('.check_date').val(datee).prop('checked',true);
      searchf();
    });    
  });






</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/tada_cash_purpose_report.blade.php ENDPATH**/ ?>