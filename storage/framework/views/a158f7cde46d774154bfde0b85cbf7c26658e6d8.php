
<?php $__env->startSection('title', 'Apps Report | TADA Payment Report'); ?>
<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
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
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> TADA Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">TA/DA Payment Report</li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('apps-report.refresh-schedule')); ?>" class="btn-sm btn-primary" >&nbsp;&nbsp;&nbsp;Refresh from Apps</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?> 

  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="<?php echo e(route('apps-report.tada-payment-report-print')); ?>" target="_blank" id="searchForm" method="post">
    <?php echo csrf_field(); ?>
    <div class="row table-bg mt-2 p-2">
      <div class="from-group mt-1 col-md-2">
        <input type="checkbox" name="date" value="<?php echo e(date('d-m-Y')); ?>" class="check_date form-check-input ml-1" style="width: 16px; height: 16px;" id="check_date" checked="true"  >
        <label for="check_date" class="font-weight-bold mb-0 form-check-label ml-4">From:</label>
        <input type="text" class="from_date form-control px-0" name="from_date" value="<?php echo e(date('d-m-Y')); ?>" >
      </div>
      <div class="from-group mt-1 col-md-2">
        <label for="" class="font-weight-bold mb-0">To:</label>
        <input type="text" class="to_date form-control px-0" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
      </div>
      
      <div class="from-group mt-1 col-md-4">
        <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" style="width: 16px; height: 16px;" id="check_emp" onclick="employeeBoxf()" >
        <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Select Employee:</label>
        <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
          <option value="">Select Employee</option>
          <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->middle_name); ?> <?php echo e($data->last_name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="from-group mt-1 col-md-2">
        <input type="checkbox" name="payment_method" class="check_payment form-check-input ml-1" style="width: 16px; height: 16px;" id="check_payment" onclick="paymentBoxf()"  >
        <label for="check_payment" class="font-weight-bold mb-0 form-check-label ml-4"> Payment Type: </label>
        <select name="" onchange="paymentf(value)" class="form-control text-capitalize payment_method_id" >
          <option value="">Select Payment Type</option>
              <option value="cash">Cash</option>
              <option value="bank">Bank</option>
              <option value="bkash">Bkash</option>
              <option value="nagad">Nagad</option>
              <option value="rocket">Rocket</option>
        </select>
      </div>

      <div class="from-group mt-1 col-md-2 search_btn">
        <label for="" class="d-block" >&nbsp;</label>
        <button type="button" onclick="searchf()" class="btn btn-sm btn-primary p-1 m-0" >Search</button>
        <button type="submit" class="btn btn-sm btn-primary p-1 m-0" >Print</button>
      </div>

    </div>
  </form>

  <div class="row table-bg mt-2 p-3 default">
    <div class="col-md-12">
      
      <table class="table table-striped table-hover " id="paymentTable" >
        <thead class="align-middle bg-primary" >
          <th class="align-middle "  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Payment NO</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle" >Payment Method</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>
          <?php $__currentLoopData = $tada; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->payment_id); ?></td>
              <td><?php echo e(date('d-m-Y', strtotime($data->payment_date))); ?></td>
              <td><?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->middle_name); ?> <?php echo e($data->employee->last_name); ?></td>
              <td class="text-capitalize" ><?php echo e($data->payment_type); ?></td>
              <td class="text-capitalize" ><?php echo e($data->payment_method); ?></td>
              <td><?php echo e(number_format($data->total_payment,2)); ?></td>
              <td>
                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>                
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>
                <?php endif; ?>

                <?php if($data->approve_by == null): ?>
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Pending</span>
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>
                <?php endif; ?>
              </td>
              <td class="text-center" >
                <?php if(Auth::user()->user_type == 'management' && $data->edit_status == 'open'): ?>
                  <span class="btn btn-sm btn-primary mb-1" title="Click for Lock" onclick="lockf('<?php echo e($data->payment_id); ?>')" >Locked</span>
                <?php endif; ?>

                <?php if(Auth::user()->user_type == 'management' && $data->edit_status == 'locked'): ?>
                  <span class="btn btn-sm btn-primary mb-1" title="Click for Unlock" onclick="unlockf('<?php echo e($data->payment_id); ?>')" >Unlock</span>
                <?php endif; ?>

                <span class="btn btn-sm btn-primary mb-1" title="Click for details" onclick="payment_detailsf('<?php echo e($data->payment_id); ?>')" >Details</span>              
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                    
        </tbody>
      </table>
    </div>
  </div>


  <div class=" row d-none search table-bg mt-2 p-3">
    <table class="table table-striped table-hover col-md-12" id="resultTable" >
      <thead class="align-middle bg-primary" >
        <th class="align-middle "  style="width: 50px;" >SL#</th>
        <th class="align-middle" >Payment NO</th>
        <th class="align-middle" >Payment Date</th>
        <th class="align-middle" >Employee</th>
        <th class="align-middle" >Payment Type</th>
        <th class="align-middle" >Payment Method</th>
        <th class="align-middle" >Amount</th>
        <th class="align-middle" >Status</th>
        <th class="align-middle text-center" >Action</th>
      </thead>
      <tbody class="searchResult">

      </tbody>
    </table>
  </div>

  <div class="modal fade" id="payment_details" tabindex="-1" role="dialog" aria-labelledby="payment_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">TADA Payment Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 scrollmx" >
            <div class="row payment_result"></div>            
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

  $('#paymentTable').DataTable();
  
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  var token = $('#token').val();

  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });


    // paid cash details function
  function payment_detailsf(payment_id) {    
    $.ajax({
      type:"post", //method
      url:"<?php echo e(route('apps-report.tada-payment-details')); ?>", //action
      data:{
        'payment_id':payment_id, '_token':token,
      },
      success:function(result){
        $('.payment_result').html(result);
        $('#payment_details').modal('show');
        $('#resultTable').DataTable();
      }
    });
  }

  // employee change function
  function employeef(emp_id) {
    if (emp_id == '') {     
      $('.check_emp').prop('checked',false).val('');      
    }else{
      $('.check_emp').prop('checked',true).val(emp_id);
    }
  }  

  // payment type change function
  function paymentf(payment_method) {
    if (payment_method == '') {     
      $('.check_payment').prop('checked',false).val('');      
    }else{
      $('.check_payment').prop('checked',true).val(payment_method);   
    }
  }

  // employee checked
  function employeeBoxf() {
    var emp_id = $('.emp_id').val();
    if ($('.check_emp').is(':checked')) {
      $('.check_emp').val(emp_id);   
    }else{
      $('.check_emp').val('');
    }
  }

  // employee checked
  function paymentBoxf() {
    var payment_method_id = $('.payment_method_id').val();
    if ($('.check_payment').is(':checked')) {
      $('.check_payment').val(payment_method_id);   
    }else{
      $('.check_payment').val('');
    }
  }


    // search function
  function searchf() {    
    var emp_id = $('.emp_id').val();
    var payment_method = $('.payment_method_id').val();
    var error = '';
    if ($('.check_payment').is(':checked')) {
      if (payment_method == '') {
        error = 'payment_method';
      }
    }

    if ($('.check_emp').is(':checked')) {
      if (emp_id == '') {
        error = 'emp';
      }
    }

    if (error == 'emp') {
      swal('Employee is required*');
    }else if (error == 'payment_method') {
      swal('Payment Type is required*');
    }else{
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('apps-report.tada-payment-search')); ?>",
        data:data,
        success:function(result){
          $('.default').addClass('d-none').html('');
          $('.searchResult').html(result);
          $('.search').removeClass('d-none');
          $('#resultTable').DataTable();
        }
      });
    }
  }

  function lockf(payment_id) {
    swal({
        title: "Are you sure?",
        text: "Once lock, This payment Lock!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.tada-payment-lock')); ?>",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Lock successfully", {
                icon: "success",
              });
              location.reload();
            }
            }
          });

        }else {
          swal("Your Payment is not Lock!");
        }

      });
  }

  function unlockf(payment_id) {
    swal({
        title: "Are you sure?",
        text: "Once unlock, This payment Unlock!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.tada-payment-unlock')); ?>",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Unlock successfully", {
                icon: "success",
              });
              location.reload();
            }
            }
          });

        }else {
          swal("Your Payment is not Unlock!");
        }

      }); 
  }

</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/tada_payment_report.blade.php ENDPATH**/ ?>