

<?php $__env->startSection('title','Products'); ?>

<?php $__env->startPush('css'); ?>

<style type="text/css">
    
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-truck"></i> Product Details</h1>
      <p>Product view</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('product.all')); ?>">Products</a></li>
      <li class="breadcrumb-item active">Product view</li>
   </ul>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<div class="container"> 

	
  <div class="title">

    <div class="btn-group" style="float: right;">
       <a data-toggle="tooltip" data-placement="top" title="Edit" href="<?php echo e(route('product.edit', $product->product_id)); ?>" class="btn btn-primary editbtn"><i class="fa fa-edit"></i></a>
    </div>


   <div class="row">
        <div class="col-md-8 mx-auto mt-3">
          <div class="tile">
            <div class="tile-body text-center">

                  <div class="content text-left">
                    <h5 class="h6 text-capitalize ml-3">Product- &nbsp; &nbsp;&nbsp; 
                      <?php if($product->name_type == 'Model'): ?>
                        Model: <?php echo e($product->product_name); ?>

                      <?php elseif($product->name_type == 'Size'): ?>
                        Size: <?php echo e($product->product_name); ?>

                      <?php elseif($product->name_type == 'Capacity'): ?>
                        Capacity: <?php echo e($product->product_name); ?>

                      <?php else: ?>
                        <?php echo e($product->product_name); ?>

                      <?php endif; ?>
                    </h5>
                      
                  </div><br>
                 <table class="table table-hover table-bordered text-center">

                   

                   <tr>
                       <th class="text-left ml-5 pl-5">Product ID</th>
                       <td class="text-left"><?php echo e($product->product_id); ?></td>
                   </tr>
                   <tr>
                       <th class="text-left ml-5 pl-5">Type</th>
                       <td class="text-left"><?php echo e($product->type_name); ?></td>
                   </tr>                   

                    <tr>
                       <th class="text-left ml-5 pl-5">Category</th>
                       <td class="text-left"><?php echo e($product->category_name); ?></td>
                   </tr>
                    <tr>
                       <th class="text-left ml-5 pl-5">Sub Category</th>
                       <td class="text-left"><?php echo e($product->sub_cat_name); ?></td>
                   </tr>
                    
                    <tr>
                       <th class="text-left ml-5 pl-5">Brand</th>
                       <td class="text-left"><?php echo e($product->brand_name); ?></td>
                   </tr>

                   <tr>
                       <th class="text-left ml-5 pl-5">Unit</th>
                       <td class="text-left"><?php echo e($product->product_unit); ?></td>
                   </tr>

                   <tr>
                       <th class="text-left ml-5 pl-5" >Sell Percentage</th>
                       <td class="text-left"><?php echo e($product->sell_percentage); ?> % </td>
                   </tr> 

                   <tr>
                       <th class="text-left ml-5 pl-5" >User</th>
                       <td class="text-left"><?php echo e($product->user->name); ?> </td>
                   </tr>

                    <tr>
                       <th class="text-left ml-5 pl-5" >Created Time</th>
                       <td class="text-left"><?php echo e($product->created_at); ?>  </td>
                   </tr>

                    <tr>
                       <th class="text-left ml-5 pl-5" >Updated Time</th>
                       <td class="text-left"><?php echo e($product->updated_at); ?>  </td>
                   </tr>

                 </table>
                  
                  <div class="content">
                    <h5>Product Description</h5>
                      <hr>
                  </div>
                 <div class="post-content text-justify text-center text-capitalize">
                      <p><?php echo $product->description; ?></p>
                 </div>
            </div>
          </div>
        </div>
      </div>
     
    
  </div>

</div>






<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>



<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_view.blade.php ENDPATH**/ ?>