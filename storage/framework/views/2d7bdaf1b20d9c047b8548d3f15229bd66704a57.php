
<?php $__env->startSection('title', 'Report | Money Receipt Report'); ?>
<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    <style>
      div.dataTables_wrapper div.dataTables_filter{
        display: none;
      }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Money Receipt Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Money receipt report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
   <form action="" method="post" id="searchForm" >
    <?php echo csrf_field(); ?>
    <div class="table-bg mt-2 p-2 row">  
            
        <div class="col-md-2 date_section ">
          <div class="from-group">
            <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
            <label for="" class="font-weight-bold  ml-2">From:</label>
            <input type="text" class="form-control date from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-2 date_section ">
          <div class="from-group">
            <label class="font-weight-bold" >To:</label>
            <input type="text" class="form-control date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-4 factory_section ">
          <div class="from-group">
            <input type="checkbox" name="factory_id" class="factoryBox" onclick="factoryBoxf()" >
            <label for="" class="font-weight-bold" >Factory:</label>
            <select name="factory" class="form-control factory" onchange="factoryf(value)" >
              <option value="">Select Factory</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>(<?php echo e($data->location); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
            


        <div class="col-md-3">
          <div class="from-group">
            <input type="checkbox" name="payment_type" class="payment_typeBox" onclick="payment_typeBoxf()" >
            <label for="" class="font-weight-bold" >Payment Type:</label>
            <select name="payment" id="payment_type" onchange="payment_typef(value)" class="form-control payment_type" >
              <option value="">Select Payment Type</option>
              <option value="cash">Cash</option>
              <option value="bank">Bank</option>
            </select>
          </div>
        </div>


        <div class="col-md-1  search_btn">
          <div class="form-group mt-4">
            <button type="button" class="btn btn-sm btn-primary otherBtn" onclick="searchf()" >Search</button>                
          </div>
        </div>
    </div>
  </form> 

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 p-2">
      <table class="table table-hover table-striped table-bordered table-responsive-md table-responsive-sm" id="receiptTable" >
        <thead class="bg-primary text-center" >                  
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Receipt No</th>
          <th class="align-middle" >Receipt Date</th>
          <th class="align-middle" >Factory</th>
          <th class="align-middle" >Money Receipt Type</th>
          <th class="align-middle" >Payment Type</th>
          <th class="align-middle" >Purpose</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle" >Action</th>    
        </thead>
        <tbody class="all_data">
          <?php $__empty_1 = true; $__currentLoopData = $receipt; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>            
            <tr>              
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->receipt_no); ?></td>
              <td><?php echo e(date('F d, Y', strtotime($data->receipt_date))); ?></td>
              <td>
                <?php echo e($data->factory->company_name); ?>

                <input type="hidden" value="<?php echo e($data->customer_id); ?>" class="factory<?php echo e($data->receipt_no); ?>" >
              </td>
              <td class="text-capitalize" ><?php echo e($data->money_receipt_type); ?></td>
              <td class="text-capitalize" ><?php echo e($data->payment_type); ?></td>
              <td class="" ><?php echo e($data->purpose); ?></td>
              <td class="test-right" ><?php echo e(number_format($data->amount,2)); ?></td>
              <td>
                <?php if($data->checked_by == NULL && $data->authorized_by == NULL): ?>
                  <span class="bg-secondary p-1 mb-1 d-inline-block" >Pending</span>                
                <?php elseif($data->checked_by != NULL && $data->authorized_by == NULL): ?>
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Checked</span>
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Authorized</span>
                <?php endif; ?>

                <?php if($data->status == 'pending'): ?>
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Generate</span>
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Received</span>
                <?php endif; ?>

                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-warning p-1 mb-1 d-inline-block" >Unlock</span>
                <?php else: ?>
                  <span class="bg-primary p-1 mb-1 d-inline-block" >Locked</span>
                <?php endif; ?>

              </td>
              <td>
                <i class="fa fa-print btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  title="Money print" onclick="receipt_printf('<?php echo e($data->receipt_no); ?>')" ></i>                        
                <i class="fa fa-eye btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  onclick="detailsf('<?php echo e($data->receipt_no); ?>')" title="Money details" ></i>
                <?php if(Auth::user()->user_type == 'management'): ?>
                  <?php if($data->edit_status == 'open'): ?>
                    <i class="fa fa-lock btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  title="Click for lock money receipt" onclick="lockf('<?php echo e($data->receipt_no); ?>')" ></i>
                  <?php else: ?>
                    <i class="fa fa-unlock btn btn-sm btn-primary mb-1 <?php echo e($data->bill_status == 'null'? '':'disabled'); ?>" data-toggle="tooltip" data-placement="top"   title="Click for unlock money receipt" onclick="unlockf('<?php echo e($data->receipt_no); ?>')"></i>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            
          <?php endif; ?>
          
        </tbody>
      </table>
    </div>
  </div> 


  <div class="table-bg mt-2 p-2 row d-none search">
    <div class="col-md-12 searchResult"></div>
  </div>



    <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="receiptDetails" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="receiptDetails">Money Receipt Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body result">
              
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>            
          </div>
        </div>
      </div>
    
    </div>



      
        <div class="modal fade" id="single_bill_dtls" tabindex="-1" role="dialog" aria-labelledby="billDetails" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="billDetails">Bill Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                
              </div>
              <div class="modal-body">
                <h4><span class="factory_show" ></span></h4>
              </div>
              <div class="modal-body sing_bill_result">                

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
  <script>
    $('#receiptTable').DataTable({
      paging: false,
    });
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    });
    var token = $('#token').val();
    function receipt_printf(receipt_no) {
      var factory = $('.factory'+receipt_no).val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.money_receipt_check')); ?>",
        data:{
          'factory_id':factory,'receipt_no':receipt_no, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            // swal({
            //   title: "Are you sure?",
            //   text: "you want to print all pending bill",
            //   icon: "warning",
            //   buttons: ["No", "Yes"],
            // }).then((approveConfirm) => {
            //   if (approveConfirm) { 
            //     window.open("money_receipt_details/"+receipt_no+"/"+factory);
            //   }else{
            //     window.open("money_receipt_print/"+receipt_no);
            //   }
            // });
            window.open("money_receipt_print/"+receipt_no);
            
                //   }else if(result == 2){
                //     window.open("money_receipt_details/"+receipt_no);
                //   }else if(result == 3){
                //     swal({
                //       title: "You have already printed 3 times.",
                //       icon: "warning",
                //     });
                //   }
          }else{
            swal({
              title: "This bill already approved.",
              icon: "warning",
            });
          }
        }
      });
          
    }

    function detailsf(no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.receipt_details')); ?>",
        data:{
          'receipt_no':no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#details').modal('show');
        }
      });
    }


    function single_bill_dtlsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.bill_show')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.sing_bill_result').html(result);
          $('#single_bill_dtls').modal('show');        
        }

      });
      
    }



        /// factory function
    function factoryf(factory_id) {
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
      }
    }


    function factoryBoxf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
        $('.factory').val('');
      }
    }

            /// factory function
    function payment_typef(payment_type) {
      if ($('.payment_typeBox').is(':checked')) {
        $('.payment_typeBox').val(payment_type);
      }else{
        $('.payment_typeBox').val('');
      }
    }


    function payment_typeBoxf() {
      var payment_type = $('.payment_type').val();
      if ($('.payment_typeBox').is(':checked')) {
        $('.payment_typeBox').val(payment_type);
      }else{
        $('.payment_typeBox').val('');
        $('.payment_type').val('');
      }
    }


        // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
        $('.check_date').val('');
      }
    });


      // search function
    function searchf() {
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.money-receipt-search')); ?>",
        data:data,
        success:function(result){
          $('.default').addClass('d-none');
          $('.search').removeClass('d-none');
          $('.searchResult').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
        }
      });
    }


            // bill report unlock function
    function unlockf(receipt_no) {
      swal({
        title: "Are you sure?",
        text: "You want to unlock the money receipt!",
        icon: "warning",
        buttons: true,
        dangerMode: false,
        buttons: ["No", "Yes, Unlock it"],
      })
      .then((willunlock) => {
        if (willunlock) {
          $.ajax({
            type:"post",
            url:"<?php echo e(route('report.money-receipt-unlock')); ?>",
            data:{
              'receipt_no':receipt_no, '_token':token,
            },
            success:function(result){
              if (result == 1) {
                swal('Money receipt unlocked successfully :)');
                location.reload();
              }else{
                swal("Something is wrong, Money receipt unlocked fail!");
              }
            }
          });
        }
      });     
    }



        // bill report lock function
    function lockf(receipt_no) {
      swal({
        title: "Are you sure?",
        text: "You want to lock the money receipt!",
        icon: "warning",
        buttons: true,
        dangerMode: false,
        buttons: ["No", "Yes, Lock it"],
      })
      .then((willLock) => {
        if (willLock) {
          $.ajax({
            type:"post",
            url:"<?php echo e(route('report.money-receipt-lock')); ?>",
            data:{
              'receipt_no':receipt_no, '_token':token,
            },
            success:function(result){
              if (result == 1) {
                swal('Money receipt locked successfully :)');
                location.reload();
              }else{
                swal('Something is wrong, Money receipt locked fail!');
              }
            }
          });
        }
      });      
    }




  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/receipt_report.blade.php ENDPATH**/ ?>