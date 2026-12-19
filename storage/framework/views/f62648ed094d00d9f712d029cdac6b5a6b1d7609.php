

<?php $__env->startSection('title', 'Report | Supplier Due Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Supplier Due Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Supplier Due report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" method="post" id="quotationSearch" class="row table-bg mt-2 p-2">
    <?php echo csrf_field(); ?> 
    <div class="col-md-3">
      <div class="form-group">
        <p class="mb-0 font-weight-bold">Total Purchase Due: <?php echo e(number_format($purchase_due,2)); ?></p> 
        <p class="mb-0 font-weight-bold">Total Workshop Due: <?php echo e(number_format($workshop_due,2)); ?></p> 
      </div>          
    </div>
    <div class="col-md-8">
      <div class="form-group">            
        <label for="" class="font-weight-bold mb-0">Select Supplier:</label>
        <select name="supplier" class="supplier form-control text-capitalize" onchange="supplierf(value)" >
          <option value="">Select Supplier</option>
          <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->supplier_id); ?>"><?php echo e(strtolower($data->company_name)); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>  
    </div> 
    <div class="col-md-1">
      <a class="btn btn-sm btn-primary mt-3" href="<?php echo e(route('report.supplier-due-report-print')); ?>" target="_blank">Print</a>
    </div> 
  </form>


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="quotationTable">
        <thead class="bg-primary text-center">              
          <th class="align-middle">SL#</th>
          <th class="align-middle" >Supplier</th>
          <th class="align-middle" >Purchase Due</th>                   
          <th class="align-middle" >Workshop Due</th>                   
          <th class="align-middle">Action</th> 
        </thead>
        <tbody class="all_data">
          <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php                            
              $net_purchase = App\Model\Purchase_master::where('company_id', $company_id)->where('due_amount','>',0)->where('supplier_id', $data->supplier_id)->sum('due_amount');
              $net_workshop = App\Model\Workshop_bill_master::where('company_id', $company_id)->where('due_amount','>',0)->whereNotNull('approved_by')->where('supplier_id', $data->supplier_id)->sum('due_amount');
            ?>
            <tr>
              <td class="text-center"><?php echo e(++$key); ?></td>
              <td class="text-capitalize" ><?php echo e(strtolower($data->company_name)); ?></td>
              <td class="text-center pr-2"><?php echo e(number_format($net_purchase,2)); ?></td>
              <td class="text-center pr-2"><?php echo e(number_format($net_workshop,2)); ?></td>
              <td class="pl-0 pr-0 text-center" >
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf('<?php echo e($data->supplier_id); ?>')" style="font-size: 10px;" >Details</button>                
              </td>                                   
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td class="font-weight-bold text-center" colspan="5">Supplier Due Empty!!! </td>
            </tr>
          <?php endif; ?>          
        </tbody>
      </table>
    </div>
  </div>

  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 req_result"></div>
  </div>



        
    <div class="modal fade" id="due_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Due Details</h5>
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
  <script>
    $('#quotationTable').DataTable({
      paging: false
    });
    

    var token = $('#token').val();

    /// details function
    function detailsf(supplier_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.supplier-due-details')); ?>",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#due_details').modal('show');
          console.log(result);
        }
      });      
    }



    /// search function
    function supplierf(supplier_id) {
      if (supplier_id.length) {
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.supplier-due-search')); ?>",
          data:{
            'supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.default').addClass('d-none'); 
            $('.show').removeClass('d-none');
            $('.req_result').html(result);
            $('#resultTable').DataTable({
              paging: false,
            });            
          }
        });
      }else{
        $('.default').removeClass('d-none'); 
        $('.show').addClass('d-none');
        $('.req_result').html('');
      }
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/supplier_due_report.blade.php ENDPATH**/ ?>