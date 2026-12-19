<?php $__env->startSection('title','Product Utility'); ?>

<?php $__env->startPush('css'); ?>
  

<style type="text/css">
  
  .add_icon{

    width: 100%;
    height: 100%;
    font-size: 75px;
    padding-left: 17px;
    
  }
  
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i> Product Utility Setup</h1>
        <p>Product Utility Setup</p>
      </div>
      <ul class="app-breadcrumb breadcrumb side" style="text-decoration: none">
        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
        <li class="breadcrumb-item active">Product Utility</li>
     </ul>
    </div>
<?php $__env->stopSection(); ?>


	<?php $__env->startSection('content'); ?>
  
    <div class="container">      
      <div class="col-md-12 mx-auto">
              <div class="row">
                  <div class="col-md-3"> 
                    <a href="<?php echo e(route('product.type')); ?>">                                     
                        <div class="card" style="width: 8rem;">
                            <div class="p-2">                                             
                              <span class="add_icon text-blue"> <i class="fa fa-plus-circle"></i></span>
                            </div>
                          
                           <a href="<?php echo e(route('product.type')); ?>" class="btn btn-blue text-white  hover1">Product type</a> 
                        </div>
                    </a>   
                  </div>

                  


                  <div class="col-md-3" style="padding: 0">
                        <a href="<?php echo e(route('product.category')); ?>">
                            <div class="card" style="width: 8rem;">
                               <div class="p-2">                          
                                   <span class="add_icon text-blue"> <i class="fa fa-plus-circle"></i></span>
                                </div>
                               <a href="<?php echo e(route('product.category')); ?>" class="btn btn-blue text-white">Category</a>
                             
                            </div>
                        </a>
                  </div>

                  <div class="col-md-3" style="padding: 0">
                      <a href="<?php echo e(route('product.subcategory')); ?>">
                          <div class="card" style="width: 8rem;">
                              <div class="p-2">
                                 <span class="add_icon text-blue"> <i class="fa fa-plus-circle"></i></span>
                              </div>
                             <a href="<?php echo e(route('product.subcategory')); ?>" class="btn btn-blue text-white">Sub Category</a>                    
                          </div>
                      </a>
                  </div>


                  <div class="col-md-3" style="padding: 0">
                      <a href="<?php echo e(route('product.brand')); ?>">
                          <div class="card" style="width: 8rem;">
                             <div class="p-2">                          
                               <span class="add_icon text-blue"> <i class="fa fa-plus-circle"></i></span>
                              </div>
                             <a href="<?php echo e(route('product.brand')); ?>" class="btn btn-blue text-white"> Brand</a>
                           
                          </div>
                      </a>
                  </div>

              </div>

      </div>




    </div>
	
	<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_utility.blade.php ENDPATH**/ ?>