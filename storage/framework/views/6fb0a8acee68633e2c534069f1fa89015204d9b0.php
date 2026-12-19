

<?php $__env->startSection('title', 'Report | Quotation Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Quotation Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Quotation report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="quotationTable">
        <thead class="text-center bg-primary" >                  
          <th>SL#</th>
          <th class="px-5" >Description</th>
          <th class="px-5" >Brand</th>
          <th>Remaining Qty</th>                 
          <th>Reorder Qty</th>   
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $reorder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $stock_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where(function($query){
                $query->where('purchase_type','opening_stock')
                  ->orWhere('purchase_type', 'local')
                  ->orWhere('purchase_type', 'foreign');
              })->where('countdown_qty','>',0)->where('product_id', $data->product_id)->sum('countdown_qty');
            ?>
            <?php if($data->product->reorder <= $stock_qty): ?>                   
              <tr>              
                <td class="text-center align-middle" ><?php echo e(++$sl); ?></td>
                <td>
                  <p style=" font-weight: bold;">
                    <?php if( $data->product->sub_category->category->category_name == 'Inverter'): ?>
                          <?php echo e($data->product->sub_category->category->category_name); ?><br>
                    <?php elseif($data->product->product_name == $data->product->sub_category->sub_cat_name): ?>
                      <?php echo e($data->product->product_name); ?>

                    <?php else: ?>
                      <?php echo e($data->product->sub_category->sub_cat_name); ?> <br>
                    <?php endif; ?>
                  </p>

                  

                  <p style="font-weight: bold;">
                    <?php if($data->product->name_type == 'Model'): ?>
                      Model: <?php echo e($data->product->product_name); ?>

                    <?php elseif($data->product->name_type == 'Size'): ?>
                      Size: <?php echo e($data->product->product_name); ?>

                    <?php elseif($data->product->name_type == 'Capacity'): ?>
                      Capacity: <?php echo e($data->product->product_name); ?>

                    <?php else: ?>
                      <?php echo e($data->product->product_name); ?>

                    <?php endif; ?>
                  </p>

                  <div  style=" font-weight: bold;">
                    <?php echo $data->product->description; ?>

                  </div>
                </td>
                <td class="text-center align-middle" ><?php echo e($data->product->brand->brand_name); ?></td>
                <td class="text-center align-middle" ><?php echo e($stock_qty); ?></td>
                <td class="text-center align-middle" ><?php echo e($data->product->reorder); ?></td>
              </tr>
            <?php endif; ?>           
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>



  <div class="app-title px-3 pb-0 mb-0 mt-1 row d-none show">
    <div class="col-md-12 req_result">
      
    </div>
  </div>



      
  
        <div class="modal fade" id="quotation_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Quotation Detail</h5>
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

    $('#quotationTable').DataTable({
      paging: false,
    }); 

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/product_reorder_report.blade.php ENDPATH**/ ?>