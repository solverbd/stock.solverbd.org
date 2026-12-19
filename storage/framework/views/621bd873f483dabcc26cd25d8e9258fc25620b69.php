

<?php $__env->startSection('title', 'Apps Report | Car Fuel Payment Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
   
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
    input .form-control{
      color:  black;
    }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Car Fuel Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Car Fuel Payment Report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?> 

  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  
  <form action="" target="_blank" class="row table-bg mt-2 py-2" id="searchForm" method="post">
    <?php echo csrf_field(); ?>
    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="date" value="<?php echo e(date('d-m-Y')); ?>" class="check_date form-check-input ml-1" style="width: 16px; height: 16px;" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold mb-0 form-check-label ml-4">From:</label>
      <input type="text" class="from_date date form-control text-center px-0" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
    </div>
    <div class="from-group col-md-2 px-1">
      <label for="" class="font-weight-bold mb-0">To:</label>
      <input type="text" class="to_date date form-control text-center px-0" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
    </div>    
    <div class="from-group col-md-5 px-1">
      <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1" style="width: 16px; height: 16px;" id="check_emp" onchange="check_empf()"  >
      <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
      <select name="emp" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
        <option value="">Select Employee</option>
        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->emp_id); ?>"><?php echo e(ucwords(strtolower($data->first_name))); ?> <?php echo e(ucwords(strtolower($data->last_name))); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="payment_type" class="check_payment form-check-input ml-1" style="width: 16px; height: 16px;" id="check_payment" onchange="check_paymentf()"  >
      <label for="check_payment" class="font-weight-bold mb-0 form-check-label ml-4"> Payment Type: </label>
      <select name="payment" onchange="paymentf(value)" class="form-control text-capitalize payment_type_id" >
        <option value="">Select Payment Type</option>
        <option value="cash">Cash</option>
        <option value="bank">Bank</option>
        <option value="bkash">Bkash</option>
        <option value="nagad">Nagad</option>
        <option value="rocket">Rocket</option>
      </select>
    </div>
    <div class="from-group col-md-1 search_btn  text-center px-1">
      <button type="submit" target="_blank" class="btn btn-sm btn-primary align-middle mt-2" title="Click for print" ><i class="fa fa-print" ></i></button>
    </div>
  </form>

  <div class="row table-bg mt-2 py-3 default">
    <div class="col-md-12">
      <table class="table table-striped table-hover " id="paymentTable" >
        <thead class="align-middle bg-primary" >
          <th class="align-middle "  style="width: 50px;" >SL#</th>
          <th class="align-middle" >Payment ID</th>
          <th class="align-middle" >Payment Date</th>
          <th class="align-middle" >Employee</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle text-center" >Action</th>
        </thead>
        <tbody>
          <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->payment_id); ?></td>
              <td><?php echo e(date('d-m-Y', strtotime($data->payment_date))); ?></td>
              <td><?php echo e(ucwords(strtolower($data->employee->first_name ))); ?> <?php echo e(ucwords(strtolower($data->employee->last_name))); ?></td>
              <td class="text-capitalize" ><?php echo e($data->payment_type); ?></td>
              <td><?php echo e(number_format($data->total_amount,2)); ?></td>
              <td>
                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Unlock</span>                
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Locked</span>
                <?php endif; ?>

                <?php if($data->approve_by == null): ?>
                  <span class="bg-warning p-1 mb-1 mr-1 d-inline-block" >Pending</span>
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 mr-1 d-inline-block" >Approved</span>
                <?php endif; ?>
              </td>
              <td class="text-center" >
                <?php if(Auth::user()->user_type == 'management' && $data->edit_status == 'open'): ?>
                  <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Lock" onclick="lockf('<?php echo e($data->payment_id); ?>')" >
                    <i class="fa fa-lock" ></i>
                  </span>
                <?php endif; ?>

                <?php if(Auth::user()->user_type == 'management' && $data->edit_status == 'locked'): ?>
                  <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for Unlock" onclick="unlockf('<?php echo e($data->payment_id); ?>')" ><i class="fa fa-unlock" ></i></span>
                <?php endif; ?>

                <span class="btn btn-sm btn-primary mb-1 mr-1" title="Click for details" onclick="payment_detailsf('<?php echo e($data->payment_id); ?>')" ><i class="fa fa-eye" ></i></span>              
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                    
        </tbody>
      </table>
    </div>
  </div>


  <div class="row d-none search_section table-bg mt-2 py-3" >
    <div class="col-md-12 search_result"></div>
  </div>

  <div class="modal fade" id="DetailModal" tabindex="-1" role="dialog" aria-labelledby="payment_details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" >Car Fuel Payment Details</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <div class="modal-body mt-0 pt-0 row payment_result" ></div>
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

  $('#paymentTable').DataTable({
    paging:false,
  });
  
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  var token = $('#token').val();
  // var FromEndDate = new Date();
   // FromEndDate.setDate(FromEndDate.getDate() + 3);
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy',
    endDate: new Date(),
  });


    // payment details function
  function payment_detailsf(payment_id) {    
    $.ajax({
      type:"post", 
      url:"<?php echo e(route('apps-report.car-fuel-payment-details')); ?>", 
      data:{
        'payment_id':payment_id, '_token':token,
      },
      success:function(result){
        $('.payment_result').html(result);
        $('#DetailModal').modal('show');
      }
    });
  }

  function lockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to lock this paymnet!",
      icon: "warning",
      buttons: ['No', 'Yes, Locked It'],
      dangerMode: true,
    })
    .then((lock) => {
      if (lock) {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.car-fuel-payment-lock')); ?>",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Successfully Locked", {
                icon: "success",
              });
              location.reload();
            }else{
              swal("Locked failed!!!",{
                icon: "warning",
              })
            }
          }
        });
      }
    });
  }

  function unlockf(payment_id) {
    swal({
      title: "Are you sure?",
      text: "You want to unlock this paymnet!",
      icon: "warning",
      buttons: ['No', 'Yes, Unlock It'],
      dangerMode: true,
    })
    .then((unlock) => {
      if (unlock) {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('apps-report.car-fuel-payment-unlock')); ?>",
          data:{
            'payment_id':payment_id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Successfully unlocked", {
                icon: "success",
              });
              location.reload();
            }else{
              swal("Unlocked failed!!!",{
                icon: "warning",
              })
            }
          }
        });
      }
    }); 
  }


  function employeef(emp_id) {
    if (emp_id.length) {     
      $('.check_emp').val(emp_id).prop('checked',true);      
    }else{
      $('.check_emp').val('').prop('checked',false);
    }
    searchf();
  }

  function check_empf() {
    var emp_id = $('.emp_id').val();
    if ($('.check_emp').is(':checked')) {     
      $('.check_emp').val(emp_id);      
    }else{
      $('.check_emp').val('');
    }
    searchf();
  }  


  function paymentf(payment_type) {
    if (payment_type.length) {     
      $('.check_payment').val(payment_type).prop('checked',true);  
    }else{
      $('.check_payment').val('').prop('checked',false);      
    }
    searchf();
  }

  function check_paymentf(payment_type) {
    var payment_type = $('.payment_type_id').val();
    if ($('.check_payment').is(':checked')) {     
      $('.check_payment').val(payment_type);  
    }else{
      $('.check_payment').val('');      
    }
    searchf();
  }


    // search function
  function searchf() {  
    var formData = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.car-fuel-payment-search')); ?>",
      data:formData,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.search_section').removeClass('d-none');
        $('.search_result').html(result);
        $('#resultTable').DataTable({
          paging: false,
        });
      }
    });    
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
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/car_fuel_payment_report.blade.php ENDPATH**/ ?>