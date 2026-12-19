

<?php $__env->startSection('title', 'Report | No Serial Report'); ?>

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
      <h1><i class="fa fa-th-list"></i>&nbsp;No Serial Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">No Serial report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      
      
      <table class="table table-hover table-striped table-bordered " id="purchaseTable">
        <thead class="text-center bg-primary" >
          <th>SL</th>          
          <th>Product</th>          
          <th>Brand</th>
          <th>Qty</th>
          <th>Action</th> 
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>   
            <?php
              $total = App\Model\Product_serial::where('product_id',$data->product_id)->where('product_sl','S0')->sum('qty');
            ?>                 
            <tr>                      
              <td><?php echo e(++$key); ?></td>
              <td>
                <?php if($data->product_detail->category_name == 'Inverter'): ?>
                  <?php echo e($data->product_detail->category_name); ?><br>
                  Capacity: <?php echo e($data->product_detail->sub_cat_name); ?><br>
                <?php elseif($data->product_detail->product_name <> $data->product_detail->sub_cat_name): ?>
                  <?php echo e($data->product_detail->sub_cat_name); ?> <br>
                <?php endif; ?>                

                <?php if($data->product_detail->name_type == 'Model'): ?>
                  Model: <?php echo e($data->product_detail->product_name); ?>

                <?php elseif($data->product_detail->name_type == 'Size'): ?>
                  Size: <?php echo e($data->product_detail->product_name); ?>

                <?php elseif($data->product_detail->name_type == 'Capacity'): ?>
                  Capacity: <?php echo e($data->product_detail->product_name); ?>

                <?php else: ?>
                  <?php echo e($data->product_detail->product_name); ?>

                <?php endif; ?> 
              </td>
              <td><?php echo e($data->product_detail->brand_name); ?></td>
              <td><?php echo e(number_format($total,2)); ?></td>
              <td>   
                <a href="<?php echo e(route('serial-generate',$data->product_id)); ?>" class="btn btn-sm btn-primary">SL Generate</a>
                <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('<?php echo e($data->product_id); ?>')">Details</button>
              </td>              
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div> 


      
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" >Product No Serial Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row details_result"></div>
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
  <script type="text/javascript" >      
    //// product location function

    var token = $('#token').val();

      // purchase details function
    function detailsf(product_id) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('no-serial-details')); ?>",
        data:{
          'product_id':product_id, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
    }


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/no_serial_product.blade.php ENDPATH**/ ?>