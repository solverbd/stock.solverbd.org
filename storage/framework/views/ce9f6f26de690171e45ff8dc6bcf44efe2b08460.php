

<?php $__env->startSection('title', 'Report | Work Order Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style>
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Work Order Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Work Order report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" method="post" id="requisitionSearch" class="table-bg row mt-2 p-2 " >
    <?php echo csrf_field(); ?> 
    <div class="col-md-2 px-1">
      <div class="form-group">
        <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
        <label for="check_date" class="font-weight-bold mb-0" >From:</label>
        <input type="text" class="date form-control from_date"  name="from_date" value="01-<?php echo e(date('m-Y')); ?>"  autocomplete="off" >
      </div>      
    </div>

    <div class="col-md-2 px-1">     
      <div class="form-group">
        <label for="to_date" class="font-weight-bold mb-0" >To:</label>
        <input type="text" name="to_date" id="to_date" class="date form-control" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
      </div>
    </div>   

    <div class="col-md-4 px-1">
      <div class="form-group">
        <input type="checkbox" name="factory_id" class="factoryBox" id="factoryBox" onclick="factoryCheckf()" >
        <label for="factoryBox" class="font-weight-bold ml-2 mb-0" >Factory:</label>
        <select name="factory" class="form-control factory" onchange="factoryf(value)" >
          <option value="">Select factory</option>
          <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->customer_id); ?>"><?php echo e(ucwords(strtolower($data->company_name))); ?>; <?php echo e(ucwords(strtolower($data->location))); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label for="workOrder" class="font-weight-bold mb-0">Work Order No:</label>
        <input type="text" class="form-control" name="work_order" id="workOrder" placeholder="Work order no" >
        <p class="text-danger mb-0 font-weight-bold">Press "Enter" Key for result**</p>
      </div>
    </div>
  </form>


  <div class="table-bg mt-3 py-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered text-center requisitionTable" id="requisitionTable">
        <thead class="bg-primary" >               
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Requisition No</th>
          <th class="align-middle" ><span class="px-2">Requisition Date</span></th>
          <th class="align-middle" >Customer</th>
          <th class="align-middle" >Work Order</th>
          <th class="align-middle" >Total <br> Amount</th>                       
          <th class="align-middle" >Status</th>                    
          <th class="align-middle" >Action</th>
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $requisition; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>              
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->req_no); ?></td>
              <td><?php echo e($data->created_at->format('F d, Y')); ?></td>
              <td><?php echo e($data->factory->company_name); ?></td>
              <td><?php echo e($data->work_order_no); ?></td>
              <td class="text-right" ><?php echo e(number_format($data->purchase_price,2)); ?></td>
              <td>
                <?php if(isset($data->checked_by) && isset($data->approved_by)): ?>
                  <span class="bg-primary text-white" >Authorized</span>
                <?php elseif(isset($data->checked_by)): ?>
                  <span class="bg-secondary text-white" >Checked</span>
                <?php else: ?>
                  <span class="bg-danger text-white" >Pending</span>
                <?php endif; ?>

                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-primary text-white" >Unlocked</span>
                <?php else: ?>
                  <span class="bg-primary text-white" >Locked</span>                  
                <?php endif; ?>

              </td>
              <td class="pl-0 pr-0" >
                <button class="btn btn-sm btn-primary mt-1" onclick="requsition_printf(id)" id="<?php echo e($data->req_no); ?>" style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf(id)" id="<?php echo e($data->req_no); ?>"  style="font-size: 10px;" >Details</button>

                <?php if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'locked'): ?>
                  <span class="btn-primary text-white btn btn-sm mt-1" title="Unlock the work order" onclick="unlockf('<?php echo e($data->req_no); ?>')" >Unlock</span>
                <?php endif; ?>

                <?php if(isset($data->checked_by) && (Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager') && $data->edit_status == 'open'): ?>
                  <span class="btn-primary text-white btn btn-sm mt-1" title="Lock the work order" onclick="lockf('<?php echo e($data->req_no); ?>')" >Locked</span>
                <?php endif; ?>

              </td>
                                   
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          
        </tbody>
      </table>
    </div>
  </div>


  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 req_result"></div>
  </div>


            
        <div class="modal fade" id="requisition_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Work Order Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                <div class="result">
                </div>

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
    $('.requisitionTable').DataTable({
      paging: false,
    });
    $('.date').datepicker({ 
       format: 'dd-mm-yyyy'
     }); 

    var token = $('#token').val();
    /// requisition print function
    function requsition_printf(req_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print_requsition_check')); ?>",
        data:{
          'req_no':req_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Requsition not Authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("requisition_details/"+req_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },        
      });
    }


    /// details function
    function detailsf(req_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.requisition_show')); ?>",
        data:{
          'req_no':req_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#requisition_detail').modal('show');
        }

      });      
    }

    /// search function
    function searchf() {      
      var data = $('#requisitionSearch').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.requisition_search')); ?>",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.show').removeClass('d-none');
          $('.req_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
        }
      });
    }



    ///factory function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').prop('checked',true).val(factory_id);
      }else{
        $('.factoryBox').prop('checked',false).val('');
      }      
      searchf();
    }


    // factory check function
    function factoryCheckf() {
      var factory = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory);
      }else{
        $('.factoryBox').val('');
      }
      searchf();
    }




    // requisition unlock function
    function unlockf(req_no) {
      var con = confirm('Are you sure, you want to unlock the work order?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.requisition-unlock')); ?>",
          data:{
            'req_no':req_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Work order unlocked successfully :)');
              location.reload();
            }
          }
        });
      }
      
    }



        // requisition lock function
    function lockf(req_no) {
      var con = confirm('Are you sure, you want to Lock the work order?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.requisition-lock')); ?>",
          data:{
            'req_no':req_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Work order locked successfully :)');
              location.reload();
            }
          }
        });
      }
      
    }



    // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
      }
      searchf();  
    });

    // date check function
    $(".date").change(function(){
      var datee = $('.from_date').val();
      $('.check_date').prop('checked',true).val(datee);   
      searchf();  
    });

    $('#workOrder').keypress(function(event){
      var keycode = (event.keyCode ? event.keyCode : event.which);
      if(keycode == '13'){
        var data = $('#requisitionSearch').serialize();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.workorder-requisition-search')); ?>",
          data:data,
          success:function(result){
            $('.all_data').html('');
            $('.default').addClass('d-none'); 
            $('.show').removeClass('d-none');
            $('.req_result').html(result);
            $('#resultTable').DataTable({
              paging: false,
            });
          }
        });  
      }
    });




  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/requisition_report.blade.php ENDPATH**/ ?>