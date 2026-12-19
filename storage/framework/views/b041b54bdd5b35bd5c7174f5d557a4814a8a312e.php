

<?php $__env->startSection('title', 'Apps Report | TADA Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
  <link href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style>
    #imgModalbor{
      border: 3px solid darkgray;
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
      <h1><i class="fa fa-th-list"></i> TADA Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">TA/DA Report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?> 
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="#" method="post" class="row p-2 table-bg" id="searchForm">
    <?php echo csrf_field(); ?>
    <div class="col-lg-3 col-md-3 col-sm-6 col-12">
      <label for="fromDate" class="font-weight-bold mb-0">Tada From - To:</label>
      <div class="input-group">
        <input type="text" name="from_date" class="form-control date" id="fromDate" value="01-01-2019" autocomplete="off" placeholder="From date" >
        <input type="text" name="to_date" class="form-control date" id="toDate" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" placeholder="To date" >
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
      <div class="from-group">
        <label for="empId" class="mb-0 font-weight-bold" >Employee:</label>
        <select name="emp_id" id="empId" class="form-control text-capitalize">
          <option value="">All Employee</option>
          <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-lg-1 col-md-1 col-sm-12 col-12">
      <button type="submit" class="btn btn-primary mt-lg-4 mt-md-2"><i class="fa fa-eye"></i> Search</button>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <span class="btn bg-primary text-white float-right d-block mt-lg-4 mt-md-2" onclick="printf()" id="tadaPrint" >Pending Payment Print</span>
    </div>
  </form>

  <div class="row table-bg mt-2 p-3 default">
    <div class="col-md-12">
      <table class="table table-striped table-hover table-border" id="tadaTable" >
        <thead class="align-middle bg-primary text-center" >
          <th class="align-middle "  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Total Paid<br>Amount</th>
          <th class="align-middle" >Not Check <br> Amount</th>
          <th class="align-middle" >Not Approve <br> Amount</th>
          <th class="align-middle" >Approve Not <br>Payment Amount</th>
          <th class="align-middle" >Hold <br> Amount</th>
        </thead>
        <tbody id="searchResult">
          <?php
            $net_total_paid = 0;
            $net_check_pending = 0;
            $net_approve_pending = 0;
            $net_payment_pending = 0;
            $net_hold_amount = 0; 
          ?>
          <?php $__currentLoopData = $tada; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="" ><?php echo e(++$key); ?></td>
              <td><?php echo e($data->employeeName); ?></td>
              <td onclick="paid_detailsf('<?php echo e($data->emp_id); ?>')" class="text-right pr-4" title="Click for paid details show">
                <span class="border-bottom border-primary"><?php echo e(number_format($data->totalPaid,2)); ?></span>
              </td>
              <td onclick="checkPendingf('<?php echo e($data->emp_id); ?>')" class="text-right pr-4" title="Click for check pending details show" >
                <span class="border-bottom border-primary"><?php echo e(number_format($data->totalCheckPending,2)); ?> </span>
              </td>
              <td onclick="approvePendingf('<?php echo e($data->emp_id); ?>')" class="text-right pr-4" title="Click for approve pending details show" >
                <span class="border-bottom border-primary"><?php echo e(number_format($data->totalApprovePending,2)); ?> </span>
              </td>
              <td onclick="payment_pendingf('<?php echo e($data->emp_id); ?>')" class="text-right pr-4" title="Click for payment pending show" >
                <span class="border-bottom border-primary"><?php echo e(number_format($data->totalPaymentPending,2)); ?> </span>
              </td>
              <td onclick="hold_paymentf('<?php echo e($data->emp_id); ?>')" class="text-right pr-4" title="Click for hold payment show" >
                <span class="border-bottom border-primary"><?php echo e(number_format($data->totalHoldPayment,2)); ?> 
                </span>
              </td>
          </tr>
          <?php
            $net_total_paid += $data->totalPaid;
            $net_approve_pending += $data->totalApprovePending;
            $net_check_pending += $data->totalCheckPending;
            $net_payment_pending += $data->totalPaymentPending;
            $net_hold_amount += $data->totalHoldPayment;
          ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                           
        </tbody>
        <tfoot class="font-weight-bold bg-info" id="footerResult">
          <td></td>
          <td class="text-right pr-4"  >Total Amount</td>
          <td class="text-right pr-3" ><?php echo e(number_format($net_total_paid,2)); ?></td>
          <td class="text-right pr-3" ><?php echo e(number_format($net_check_pending,2)); ?></td>
          <td class="text-right pr-3" ><?php echo e(number_format($net_approve_pending,2)); ?></td>
          <td class="text-right pr-3" ><?php echo e(number_format($net_payment_pending,2)); ?></td>
          <td class="text-right pr-3" ><?php echo e(number_format($net_hold_amount,2)); ?></td>
        </tfoot> 
      </table>
    </div>
  </div>

  <div class="row table-bg mt-2 p-3 result_sec d-none">
    <table class="table table-striped table-hover col-md-12" >
      <thead class="align-middle bg-primary text-center" >
        <th class="align-middle "  style="width: 50px;" >SL#</th>
        <th class="align-middle" >Employee</th>
        <th class="align-middle" >Total Paid<br>Amount</th>
        <th class="align-middle" >Check Pending <br> Amount</th>
        <th class="align-middle" >Approve Pending <br> Amount</th>
        <th class="align-middle" >Payment Pending <br> Amount</th>
        <th class="align-middle" >Hold <br> Amount</th>
      </thead>
      <tbody class="result_show"></tbody>
    </table>
  </div>

    
  <div class="modal fade" id="tada_details" tabindex="-1" role="dialog" aria-labelledby="tada_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0 modalTitle" ></h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <?php if(Auth::user()->user_type == 'management'  || Auth::user()->user_type == 'manager' ): ?>
            <form action="<?php echo e(route('apps-report.tada-approve')); ?>" method="post" id="approveForm" >
          <?php endif; ?>
          <?php echo csrf_field(); ?>
          <div class="modal-body mt-0 pt-0 scrollmx">            
            <div class="row tada_result"></div>            
          </div>
          <?php if(Auth::user()->user_type == 'management'): ?>
            <div class="modal-footer">
              <input type="text" name="note" value="" id="holdNote" placeholder="Write hold note" class="form-control d-block w-100">
            </div>
          <?php endif; ?>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <?php if(Auth::user()->user_type == 'management'): ?>
              
                <input type="hidden" name="type" id="formType" value="">
                <button type="button" class="btn btn-danger nonApproveBtn d-none" onclick="non_approvef()">Unauthorized</button>
                <button type="button" class="btn btn-danger holdBtn " onclick="holdf()">Hold</button>
                <button type="button" class="btn btn-primary checkBtn d-none" onclick="checkf()" >Check</button>
                <button type="button" class="btn btn-primary approveBtn d-none" onclick="approvef()" >Approve</button>                
                <button type="button" class="btn btn-primary unholdBtn d-none" onclick="unholdf()" >Unhold</button>                
              </div>
              </form>
            <?php else: ?>
              </div>        
            <?php endif; ?>          
      </div>
    </div>
  </div>

  
  <div class="modal fade" id="paidTada_details" tabindex="-1" role="dialog" aria-labelledby="paidTada_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" >Paid Tada Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 scrollmx">
            <div class="row paid_result"></div>            
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
    </div>
  </div>
  

  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" >Tada Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0  tada_details_result"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="imgModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="imgModalbor" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" >Log Book View 
          </h4> 
          <p class="d-inline-block  p-0 mb-0 font-weight-bold text-right"  onclick="imagerotef()">Rotate 90deg</p>        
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

    var token = $('#token').val();

    $('.to_date').datepicker({  
      format: 'dd-mm-yyyy'
    });

    function bigimgf(img) {
      $('.big_img').attr("src",img);
      $('#imgModal').modal('show');
      $(".big_img").css({'transform': 'rotate(0deg)'});
    }

    function employeef(emp_id) {
      if (emp_id == '') {     
        $('.check_emp').val('');      
      }else{
        if ($('.check_emp').is(':checked')) {
          $('.check_emp').val(emp_id);
        }else{
          $('.check_emp').val('');
        }
      }
    }  


    function statusf(status_id) {
      if (status_id == '') {     
        $('.check_status').val('');      
      }else{
        if ($('.check_status').is(':checked')) {
          $('.check_status').val(status_id);
        }else{
          $('.check_status').val('');
        }
      }
    }

    function jobf(job_id) {
      if (job_id == '') {     
        $('.check_job').val('');      
      }else{
        if ($('.check_job').is(':checked')) {
          $('.check_job').val(job_id);
        }else{
          $('.check_job').val('');
        }
      }
    }

    $(".check_emp").change(function(){
      if ($('.check_emp').is(':checked')) {
        var emp_id = $('.emp_id').val();
        $('.check_emp').val(emp_id);
      }else{
        $('.check_emp').val('');
        $('.emp_id').val('');
      }
    });  

    $(".check_status").change(function(){
      if ($('.check_status').is(':checked')) {
        var status_id = $('.status_id').val();
        $('.check_status').val(status_id);
      }else{
        $('.check_status').val('');
        $('.status_id').val('');
      }
    });


    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
        $('.check_date').val('');
      }
    });



    ///schedule search function
    function searchf() {
      var emp_id = $('.emp_id').val();
      var status = $('.status_id').val();
      var error = '';
      if ($('.check_status').is(':checked')) {
        if (status == '') {
          error = 'status';
        }
      }

      if ($('.check_emp').is(':checked')) {
        if (emp_id == '') {
          error = 'emp';
        }
      }

      if (error == 'emp') {
        swal('Employee is required*');
      }else if (error == 'status') {
        swal('Status is required*');
      }else{
        var data = $('#searchForm').serialize();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.search-tada')); ?>",
          data:data,
          success:function(result){
            $('.default').addClass('d-none').html('');
            $('.result_show').html(result);
            $('.result_sec').removeClass('d-none');      
          }
        });
      }
      
    }



      // check pending tada details function
    function checkPendingf(emp_id) {
      var check = '<?php echo e(Auth::user()->emp_id); ?>';
      if(emp_id == check){
        $('.approve').attr('disabled','disabled');
      }else{
        $('.approve').removeAttr('disabled');
      }
      let fromDate = $('#fromDate').val();   
      let toDate = $('#toDate').val();  
      $.ajax({
        type:"post",
        url:"<?php echo e(url('apps-report/check-pending-tada')); ?>/"+fromDate+"/"+toDate,
        data:{
          'emp_id':emp_id, '_token':token,
        },
        success:function(result){
          $('.tada_result').html(result);
          $('#formType').val('check');
          $('#tada_details').modal('show');
          $('.modalTitle').text('Check Pending TADA Details')
          $('.checkBtn').removeClass('d-none')
          $('.approveBtn').addClass('d-none')
          $('.nonApproveBtn').addClass('d-none')
          $('.unholdBtn').addClass('d-none')
        }
      });
    }

    // pending tada details function
    function approvePendingf(emp_id) {
      var check = '<?php echo e(Auth::user()->emp_id); ?>';
      if(emp_id == check){
        $('.approve').attr('disabled','disabled');
      }else{
        $('.approve').removeAttr('disabled');
      }
      let fromDate = $('#fromDate').val();   
      let toDate = $('#toDate').val(); 
      $.ajax({
        type:"post",
        url:"<?php echo e(url('apps-report/pending-tada-details')); ?>/"+fromDate+"/"+toDate,
        data:{
          'emp_id':emp_id, '_token':token,
        },
        success:function(result){
          $('.tada_result').html(result);
          $('#formType').val('approve');
          $('#tada_details').modal('show');
          $('.modalTitle').text('Approve Pending TADA Details')
          $('.approveBtn').removeClass('d-none')
          $('.nonApproveBtn').removeClass('d-none')
          $('.checkBtn').addClass('d-none')
          $('.unholdBtn').addClass('d-none')
        }
      });
    }

      // pending tada details function
    function payment_pendingf(emp_id) {
      var check = '<?php echo e(Auth::user()->emp_id); ?>';
      let fromDate = $('#fromDate').val();   
      let toDate = $('#toDate').val(); 
      $.ajax({
        type:"post",
        url:"<?php echo e(url('apps-report/payment-pending-tada')); ?>/"+fromDate+"/"+toDate,
        data:{
          'emp_id':emp_id, '_token':token,
        },
        success:function(result){
          $('.tada_result').html(result);
          $('#formType').val('non_approve');
          $('#tada_details').modal('show');
          $('.modalTitle').text('Payment Pending TADA Details')
          $('.approveBtn').addClass('d-none')
          $('.checkBtn').addClass('d-none')
          $('.nonApproveBtn').removeClass('d-none')
          $('.unholdBtn').addClass('d-none')
        }
      });
    }


      // pending tada details function
    function hold_paymentf(emp_id) {
      let fromDate = $('#fromDate').val();   
      let toDate = $('#toDate').val(); 
      $.ajax({
        type:"post",
        url:"<?php echo e(url('apps-report/hold-payment-tada')); ?>/"+fromDate+"/"+toDate,
        data:{
          'emp_id':emp_id, '_token':token,
        },
        success:function(result){
          $('.tada_result').html(result);
          $('#tada_details').modal('show');
          $('.modalTitle').text('Hold TADA Details')
          $('.checkBtn').addClass('d-none')
          $('.approveBtn').addClass('d-none')
          $('.nonApproveBtn').addClass('d-none')
          $('.holdBtn').addClass('d-none')
          $('.unholdBtn').removeClass('d-none')
        }
      });
    }

      // paid tada details function
    function paid_detailsf(emp_id) { 
      let fromDate = $('#fromDate').val();   
      let toDate = $('#toDate').val();   
      $.ajax({
        type:"post", //method
        url:"<?php echo e(url('apps-report/paid-tada-details')); ?>/"+fromDate+"/"+toDate,
        data:{
          'emp_id':emp_id, '_token':token,
        },
        success:function(result){
          $('.paid_result').html(result);
          $('#paidTada_details').modal('show');
        }
      });
    }


    // details function
    function detailsf(tada_id) {
      console.log(tada_id);
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.tada-details')); ?>",
        data:{
          'tada_id':tada_id, '_token':token,
        },
        success:function(result){
          $('.tada_details_result').html(result);
          $('#detailsModal').modal('show');
        }
      });
    }


      // all select function
    function all_selectf(){
      if ($('.all_check').is(':checked')) {
        $('.check').prop( "checked", true );
      }else{
        $('.check').prop( "checked", false );
      }
    }

      /// tada check function
    function checkf() {
      swal({
        title: "Are you sure?",
        text: "You want to check.",
        icon: "warning",
        buttons: ['No!!!', 'Yes, Check'],
        dangerMode: false,
      }).then((approveConfirm) => {
        if (approveConfirm) {        
          if ($('.check').is(':checked')) {
            $('#loader').removeClass('d-none');
            $('#tada_details').modal('hide');
            $('#approveForm').submit();
          }else{
            swal({
              title: "Required",
              text: "Tada  is required",
              icon: "warning",
            })
          }        
        }
      });    
    }

    /// tada approve function
    function approvef() {
      swal({
        title: "Are you sure?",
        text: "You want to approve.",
        icon: "warning",
        buttons: ['No!!!', 'Yes, Approve'],
        dangerMode: false,
      }).then((approveConfirm) => {
        if (approveConfirm) {        
          if ($('.check').is(':checked')) {
            $('#loader').removeClass('d-none');
            $('#tada_details').modal('hide');
            $('#approveForm').submit();
          }else{
            swal({
              title: "Required",
              text: "Tada  is required",
              icon: "warning",
            })
          }        
        }
      });    
    }


      // tada non approve/unauthorized function
    function non_approvef(){
      swal({
        title: "Are you sure?",
        text: "You want to unauthorized.",
        icon: "warning",
        buttons: ['No!!!', 'Yes, Unauthorized'],
        dangerMode: false,
      }).then((approveConfirm) => {
        if (approveConfirm) {        
          if ($('.check').is(':checked')) {
            var data = $('#approveForm').serialize();
            $('#loader').removeClass('d-none');
            $('#tada_details').modal('hide');
            $.ajax({
              type:"post",
              url:"<?php echo e(route('apps-report.tada-non-approve')); ?>",
              data:data,
              success:function(result){
                if (result == 0) {
                  $('#loader').addClass('d-none');
                    swal("Tada unauthorized fail!", {
                      icon: "warning",
                    });
                }else{    
                  $('#loader').addClass('d-none');                          
                  swal("Tada unauthorized successfully!", {
                    icon: "success",
                  });
                  $('#loader').removeClass('d-none');
                  location.reload();
                }
              }
            });
          }else{
            swal({
              title: "Required",
              text: "Tada is required",
              icon: "warning",
            })
          }
        }
      });    
    }

    // tada non approve/unauthorized function
    function unholdf(){
      swal({
        title: "Are you sure?",
        text: "You want to unhold.",
        icon: "warning",
        buttons: ['No!!!', 'Yes, Unhold'],
        dangerMode: false,
      }).then((approveConfirm) => {
        if (approveConfirm) {        
          if ($('.check').is(':checked')) {
            var fromData = $('#approveForm').serialize();
            $('#loader').removeClass('d-none');
            $('#tada_details').modal('hide');
            $.ajax({
              type:"post",
              url:"<?php echo e(route('apps-report.tada-unhold')); ?>",
              data:fromData,
              success:function(result){
                if (result == 0) {
                  $('#loader').addClass('d-none');
                    swal("Tada unhold fail!", {
                      icon: "warning",
                    });
                }else{    
                  $('#loader').addClass('d-none');                          
                  swal("Tada unhold successfully!", {
                    icon: "success",
                  });
                  $('#loader').removeClass('d-none');
                  location.reload();
                }
              }
            });
          }else{
            swal({
              title: "Required",
              text: "Tada is required",
              icon: "warning",
            })
          }
        }
      });    
    }

    // tada hold function
    function holdf(){
      swal({
        title: "Are you sure?",
        text: "You want to hold.",
        icon: "warning",
        buttons: ['No!!!', 'Yes, Hold'],
        dangerMode: false,
      }).then((approveConfirm) => {
        if (approveConfirm) {    
          var holdNote = $('#holdNote').val();     
          if ($('.check').is(':checked') && holdNote != "") {
            var fromData = $('#approveForm').serialize();
            $('#loader').removeClass('d-none');
            $('#tada_details').modal('hide');
            $.ajax({
              type:"post",
              url:"<?php echo e(route('apps-report.tada-hold')); ?>",
              data:fromData,
              success:function(result){
                if (result == 0) {
                  $('#loader').addClass('d-none');
                    swal("Tada hold fail!", {
                      icon: "warning",
                    });
                }else{    
                  $('#loader').addClass('d-none');                          
                  swal("Tada hold successfully!", {
                    icon: "success",
                  });
                  $('#loader').removeClass('d-none');
                  location.reload();
                }
              }
            });
          }else{
            swal({
              title: "Required",
              text: "Tada or Hold Note is required",
              icon: "warning",
            })
          }
        }
      });    
    }


    function imagerotef() {
      $(".big_img").css({'transform': 'rotate(+90deg)', 'margin-top':'115px'});
      // $(".img_modal").css({'height': 'auto'});
    }
    function printf() {
      window.open("/apps-report/tada-report-print");    
    }

    // seach function
    $('#searchForm').on('submit', function(event){
      event.preventDefault();
      $.ajax({
        type: "post",
        url: "<?php echo e(url('apps-report/tada-report/filter')); ?>",
        dataType: "JSON",
        data: $(this).serialize(),
        success: function(data){
          $('#tadaTable').DataTable().destroy();
          let netTotalPaid = 0;
          let netCheckPending = 0;
          let netApprovePending = 0;
          let netPaymentPending = 0;
          let netHoldAmount = 0; 
          let tadas = '';
          $.each(data, function(i, item){
            i++;
            tadas += `<tr>
              <td >${ i }</td>
              <td>${ item.employeeName}</td>
              <td onclick="paid_detailsf('${ item.emp_id }')" class="text-right pr-4" title="Click for paid details show">
                <span class="border-bottom border-primary">`;
                  if(item.totalPaid == null){
                    tadas += '0';
                  }else{
                    tadas += parseFloat(item.totalPaid).toLocaleString();
                    netTotalPaid = parseFloat(netTotalPaid) + parseFloat(item.totalPaid);
                  }
                tadas += `</span>
              </td>
              <td onclick="checkPendingf('${ item.emp_id }')" class="text-right pr-4" title="Click for check pending details show" >
                <span class="border-bottom border-primary">`;
                  if(item.totalCheckPending == null){
                    tadas += '0';
                  }else{
                    tadas += parseFloat(item.totalCheckPending).toLocaleString();
                    netCheckPending = parseFloat(netCheckPending) + parseFloat(item.totalCheckPending);
                  } 
                tadas += `</span>
              </td>
              <td onclick="approvePendingf('${ item.emp_id }')" class="text-right pr-4" title="Click for approve pending details show" >
                <span class="border-bottom border-primary">`;
                  if(item.totalApprovePending == null){
                    tadas += '0';
                  }else{
                    tadas += parseFloat(item.totalApprovePending).toLocaleString();
                    netApprovePending = parseFloat(netApprovePending) + parseFloat(item.totalApprovePending);
                  }
                tadas += `</span>
              </td>
              <td onclick="payment_pendingf('${ item.emp_id }')" class="text-right pr-4" title="Click for payment pending show" >
                <span class="border-bottom border-primary">`;
                  if(item.totalPaymentPending == null){
                    tadas += '0';
                  }else{
                    tadas += parseFloat(item.totalPaymentPending).toLocaleString();
                    netPaymentPending = parseFloat(netPaymentPending) + parseFloat(item.totalPaymentPending);
                  }
                tadas += `</span>
              </td>
              <td onclick="hold_paymentf('${ item.emp_id }')" class="text-right pr-4" title="Click for hold payment show" >
                <span class="border-bottom border-primary">`;
                  if(item.totalHoldPayment == null){
                    tadas += '0';
                  }else{
                    tadas += parseFloat(item.totalHoldPayment).toLocaleString();
                    netHoldAmount = parseFloat(netHoldAmount) + parseFloat(item.totalHoldPayment); 
                  }
                tadas += `</span>
              </td>
            </tr>`;         
          });
          fotter = `<td></td>
            <td class="text-right pr-4" >Total Amount</td>
            <td class="text-right pr-3" >${ parseFloat(netTotalPaid).toLocaleString() }</td>
            <td class="text-right pr-3" >${ parseFloat(netCheckPending).toLocaleString() }</td>
            <td class="text-right pr-3" >${ parseFloat(netApprovePending).toLocaleString() }</td>
            <td class="text-right pr-3" >${ parseFloat(netPaymentPending).toLocaleString() }</td>
            <td class="text-right pr-3" >${ parseFloat(netHoldAmount).toLocaleString() }</td>`;
          
          $('#searchResult').html(tadas);
          $('#footerResult').html(fotter);
          $('#tadaTable').DataTable({
            "pageLength": 100
          });
        },
        error: function(xhts,error,errorCode){
          console.log(error);
          console.log(errorCode);
        }
      });
    });

  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/tada_report.blade.php ENDPATH**/ ?>