
<?php $__env->startSection('title', 'Report | Quotation Request Report'); ?>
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
      <h1><i class="fa fa-th-list"></i> Quotation Request Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Quotation Request report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <form action="" method="post" id="searchForm" class="table-bg mt-2 p-2 row">
    <?php echo csrf_field(); ?>
    <div class="col-md-2 date_section ">
      <div class="from-group">
      <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold  ml-2">From:</label>
      <input type="text" class="form-control date from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
      </div>
    </div>
    <div class="col-md-2 date_section ">
      <div class="from-group">
      <label class="font-weight-bold" for="check_date" >To:</label>
      <input type="text" class="form-control date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
      </div>
    </div> 
    <div class="col-md-4">
      <div class="from-group">
      <input type="checkbox" name="factory_id" id="factory_id" class="factoryBox" onclick="factoryBoxf()" >
      <label for="factory_id" class="font-weight-bold" >Factory:</label>
      <select name="factory" class="form-control factory" onchange="factoryf(value)" >
        <option value="">Select Factory</option>
        <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>(<?php echo e($data->location); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      </div>
    </div>
    <div class="col-md-1">
      <div class="form-group mt-4">
        <button type="button" class="btn btn-sm btn-primary otherBtn" onclick="searchf()" >Search</button>                
      </div>
    </div>
  </form> 
  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 p-2">
      <table class="table table-hover table-striped table-bordered table-responsive-md table-responsive-sm" id="quotationTable" >
        <thead class="bg-primary text-center" >                  
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Request ID</th>
          <th class="align-middle" >Request Time</th>
          <th class="align-middle" >Factory</th>
          <th class="align-middle" >Request By</th>
          <th class="align-middle" >Amount</th>
          <th class="align-middle" >Status</th>
          <th class="align-middle" >Action</th>    
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>              
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->request_id); ?></td>
              <td><?php echo e(date('M d, Y H:i:s', strtotime($data->created_at))); ?></td>
              <td><?php echo e($data->factory->company_name); ?></td>
              <td class="text-capitalize" ><?php echo e($data->user->first_name); ?> <?php echo e($data->user->last_name); ?></td>
              <td class="text-right" ><?php echo e(number_format($data->grand_amount,2)); ?> <br> (<?php echo e(ucwords(str_replace("_"," ",$data->vat_type))); ?> <?php echo e($data->vat); ?>% : <?php echo e(number_format($data->vat_amount,2)); ?>)</td>
              <td>
                <span class="p-1 mb-1 d-inline-block text-capitalize <?php echo e($data->status == 'Completed'? 'bg-primary':'bg-info'); ?>" ><?php echo e($data->status); ?></span>
              </td>
              <td>
                <i class="fa fa-eye btn btn-sm btn-primary mb-1" data-toggle="tooltip" data-placement="top"  onclick="detailsf('<?php echo e($data->request_id); ?>')" title="Quotation Request Details" ></i>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>      
        </tbody>
      </table>
    </div>
  </div> 

    
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalTtle" aria-hidden="true">            
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailsModalTtle">Quotation Request Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>            
        </div>
        <div class="modal-body table-bg my-2 mx-4"></div>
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
    $('#quotationTable').DataTable({
      paging: false,
    });
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
    });
    var token = "<?php echo e(csrf_token()); ?>";

    // quotation request details function
    function detailsf(request_id) {
      $.ajax({
        type:"get",
        url:"<?php echo e(url('apps-report/quotation-request-details')); ?>/"+request_id,
        success:function(result){
          $('.modal-body').html(result);
          $('#detailsModal').modal('show');
          console.log(result);
        },
        error: function(http,status,error){
          console.log(status);
          console.log(error);
        }
      });
    }

    /// factory change function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').prop('checked',true).val(factory_id);
      }else{
        $('.factoryBox').prop('checked',false).val('');
      }
    }

    // factory checkbox clicked function
    function factoryBoxf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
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
    });

    // search function
    function searchf() {
      var formData = $('#searchForm').serialize();
      $.ajax({
        type: "post",
        url: "<?php echo e(route('apps-report.quotation-request-search')); ?>",
        data: formData,
        success: function(result){
          $('#quotationTable').DataTable().destroy();
          $('.all_data').html(result);
          $('#quotationTable').DataTable({
            paging: false,
          });
        },
        error: function(http,error,status){
          console.log(error);
          console.log(status);
        }
      });
    }
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/request_quotation_report.blade.php ENDPATH**/ ?>