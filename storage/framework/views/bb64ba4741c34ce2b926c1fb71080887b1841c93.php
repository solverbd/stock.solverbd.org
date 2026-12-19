

<?php $__env->startSection('title','Warehouse Rooms'); ?>

<?php $__env->startPush('css'); ?>
   
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-home"></i> Warehouse Rooms </h1>
        <p> Warehouse Rooms List Here.</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>"> <i class="fa fa-user fa-home"></i> </a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('warehouse.index')); ?>"> Warehouse </a></li>
     	 <li class="breadcrumb-item active"> Warehouse Rooms </li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row" id="all_employee">
      
      <div class="col-md-12 font-weight-bold content-background mt-2 p-2 ">
      	Warehouse No : <?php echo e($warehouse->house_no); ?>

      	<span class="ml-5"></span> 
      	Warehouse Name : <?php echo e($warehouse->warehouse_name); ?>

      	<span class="ml-5"></span> 
      	Warehouse Address : <?php echo e($warehouse->address); ?> 
      </div> 

      <div class="col-md-12 content-background mt-2 p-2">
        <button data-toggle="modal" data-target="#warehouse" class="btn d-block btn-primary" style="display: block;"><i class="fa fa-plus" >Add Room</i></button>   
      </div>       

        <?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        
          <div class="col-md-4 ">
            <a href="<?php echo e(URL::to('warehouse/room-details'.'/'.$warehouse->house_no.'/'.$data->room_no)); ?>" class="text-d">
              <div class="card m-2 p-3">
                  <h3 class="border-0 text-center"><?php echo e($data->room_no); ?></h3>
              </div>
            </a>
          </div>  
        
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>            
          <div class="text-danger text-center font-weight-bold">Set up warehouse!!!</div>          
        <?php endif; ?>
    </div>
    <h5>
      <span><?php echo e($rooms->links()); ?></span>
    </h5>
    <div class="row" id="show_result">

    </div>


    <!-- Modal start-->

    
    <div class="modal fade" id="warehouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

      <form action="<?php echo e(route('warehouse.room_store')); ?>" method="post" >
      <?php echo csrf_field(); ?>
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            
              <div class="modal-content">
                <div class="modal-header ">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Room</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    
                    <div class="row">

                      <div class="col-md-6 offset-3">
                        <div class="form-group">
                          <label for="">Room No :</label>
                          <input type="text" name="room_no" class="form-control" value="" required="true">
                          <input type="hidden" value="<?php echo e($warehouse->house_no); ?>" name="house_no">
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


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/warehouse/warehouse_details.blade.php ENDPATH**/ ?>