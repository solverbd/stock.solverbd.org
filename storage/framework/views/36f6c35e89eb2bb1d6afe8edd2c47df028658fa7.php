

<?php $__env->startSection('title','Room Details'); ?>

<?php $__env->startPush('css'); ?>
   
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-home"></i> Room Details </h1>
      <p> Warehouse Room Details Here.</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>"> <i class="fa fa-user fa-home"></i> </a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('warehouse.index')); ?>"> Warehouse </a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('warehouse.rooms',$warehouse->house_no)); ?>"> Warehouse Room </a></li>
   	 <li class="breadcrumb-item active"> Warehouse Room Details </li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
    
    <div class="row" id="all_employee">      
      <div class="col-md-12 font-weight-bold content-background mt-2 p-2">
      
        Room No : <?php echo e($room->room_no); ?>

        <span class="ml-3"></span>
        Warehouse No : <?php echo e($warehouse->house_no); ?>

        <span class="ml-3"></span>  
      	Warehouse Name : <?php echo e($warehouse->warehouse_name); ?>

      	<span class="ml-3"></span> 
      	Warehouse Address : <?php echo e($warehouse->address); ?> 
      </div> 

      <div class="col-md-12 mb-2 content-background mt-2 p-2">
        <button data-toggle="modal" data-target="#rack" class="btn btn-primary" ><i class="fa fa-plus" >Add Rack</i></button> 
      </div>       
      
      <div class="col-md-12 content-background mt-2 p-2">
        <div class="row">
          <div class="col-md-6">
            <span class="d-block text-center font-weight-bold p-2 bg-primary">Room Details</span>
            <table class="table table-striped table-hover ">
              <thead>
                <th>SL</th>
                <th>Product</th>
                <th>Qty</th>
              </thead>        
                <?php $__empty_1 = true; $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td><?php echo e($key+1); ?></td>
                      <td><?php echo e($data->product->product_name); ?></td>
                      <td><?php echo e($data->qty); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="2" class="text-danger text-center font-weight-bold">Room is empty!!!</td>
                  </tr>
                 <?php endif; ?>

            </table>
            <h5>
              <span><?php echo e($product->links()); ?></span>
            </h5>
          </div>

          <div class="col-md-6">
            <span class="d-block text-center font-weight-bold p-2 bg-primary">Rack Details</span>
            <table class="table table-striped table-hover ">
              <thead>
                <th>SL</th>
                <th>Rack No</th>
              </thead>        
                <?php $__empty_1 = true; $__currentLoopData = $rack; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td><?php echo e($key+1); ?></td>
                      <td><?php echo e($value->rack_no); ?></td>                      
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="2" class="text-danger text-center font-weight-bold">Rack is empty!!!</td>
                  </tr>
                 <?php endif; ?>

            </table>
            <h5>
              <span><?php echo e($rack->links()); ?></span>
            </h5>
          </div>
        </div>
      </div>

          
    </div>
    
    


    <!-- rack add table modal start -->    
    <div class="modal fade" id="rack" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

      <form action="<?php echo e(route('warehouse.rack_store')); ?>" method="post" >
      <?php echo csrf_field(); ?>
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            
              <div class="modal-content">
                <div class="modal-header ">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Rack</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    
                    <div class="row">

                      <div class="col-md-6 offset-3">
                        <div class="form-group">
                          <label for="">Rack No :</label>
                          <input type="text" name="rack_no" class="form-control" value="" required="true">
                          <input type="hidden" id="house_no" value="<?php echo e($warehouse->house_no); ?>" name="house_no">
                          <input type="hidden" id="room_no" value="<?php echo e($room->room_no); ?>" name="room_no">



                        </div>

                      </div>
                    </div>
                  
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" >Submit</button>
                </div>
              </div>
            

          </div>
      </form>
    </div>
    




<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  
  <script>
    var token = $('#token').val();

  </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/warehouse/room_details.blade.php ENDPATH**/ ?>