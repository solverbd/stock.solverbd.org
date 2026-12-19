
<?php $__env->startSection('title','Products'); ?>
<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style type="text/css">
    .custom-search{
      background-color: rgb(218, 223, 232);
    }
    .btn .icon, .btn .fa {    
      margin-right: 0px;
    }
  </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-truck"></i> All Product</h1>
      <p>Product Details</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item active">Products</li>
   </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
	<div class="row table-bg py-2">
    <div class="col-md-12 mx-auto">
      <div class="tile-body">
        <div class="row">
          <div class="col-xl-2 col-md-2 col-sm-12 col-12">
            <a class="btn bg-primary text-white" data-toggle="tooltip" data-placement="top" title="Add Product"  href="<?php echo e(route('product.add')); ?>"> <i class="fa fa-plus-square"></i> New Product </a>
          </div>
           <div class="col-xl-10 col-md-10 col-sm-12 col-12">
              <input type="search" name="seach" value="" class="form-control" placeholder="Write product name/model/size/capacity" onkeyup="productSearch(value)">
           </div>
        </div>        
        <table class="table table-hover table-bordered table-striped" id="all_product" >
          <thead  class="text-center bg-primary">
            <th>Product_ID</th>                        
            <th>Type</th>
            <th>Category</th>
            <th>Sub_Category</th>
            <th>Brand</th>
            <th>Name/Model</th>
            <th>Status</th>
            <th>Action</th>
          </thead>
            <tbody id="table_data">
              <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr id="remove<?php echo e($product->product_id); ?>">
                  <td><?php echo e($product->product_id); ?></td>                          
                  <td><?php echo e($product->type_name); ?></td>
                  <td><?php echo e($product->category_name); ?></td>  
                  <td><?php echo e($product->sub_cat_name); ?></td>
                    <td><?php echo e($product->brand_name); ?></td>                        
                  <td>
                      <?php if($product->name_type == 'Model'): ?>
                        Model: <?php echo e($product->product_name); ?>

                      <?php elseif($product->name_type == 'Size'): ?>
                        Size: <?php echo e($product->product_name); ?>

                      <?php elseif($product->name_type == 'Capacity'): ?>
                        Capacity: <?php echo e($product->product_name); ?>

                      <?php else: ?>
                        <?php echo e($product->product_name); ?>

                      <?php endif; ?>
                  </td>  
                  <td>
                    <?php if($product->status == 0): ?>
                      <span class="btn-red" >Inactive</span>
                    <?php else: ?>                      
                      <span class="btn-blue">Active</span>
                    <?php endif; ?>
                  </td>  
                  <td>
                    <?php if($product->status == 0): ?>
                      <a href="<?php echo e(route('product.active', $product->product_id)); ?>" class="btn btn-sm btn-blue mr-1 mb-1" data-toggle="tooltip" data-placement="top" title="Click for active product"><span><i class="fa fa-check" aria-hidden="true"></i></span></a>
                    <?php else: ?>                      
                      <a href="<?php echo e(route('product.Inactive', $product->product_id)); ?>" class="btn btn-sm btn-red mr-1 mb-1" data-toggle="tooltip" data-placement="top" title="Click for inactive product"><span><i class="fa fa-close" aria-hidden="true"></i></span></a>
                    <?php endif; ?>
                    <span class="btn btn-sm mr-1 btn-blue text-white mb-1" data-toggle="tooltip" data-placement="top" title="Click for product detail" onclick="productDetail('<?php echo e($product->product_id); ?>')"><i class="fa fa-eye"></i></span>
                    <a class="btn btn-sm mr-1 btn-primary text-white mb-1" href="<?php echo e(route('product.edit', $product->product_id)); ?>" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>                    
                    <button class="btn btn-sm mr-1 btn-red text-white mb-1" data-toggle="tooltip" data-placement="top" title="Delete" onclick="delete_data('<?php echo e($product->product_id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></button>
                    <form id="deleteFrom<?php echo e($product->product_id); ?>" method="post" action="<?php echo e(route('product.delete')); ?>">
                      <?php echo csrf_field(); ?>
                      <input type="hidden" name="delete_id"  value="<?php echo e($product->product_id); ?>">
                    </form>
                  </td> 
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tbody id="result"></tbody>
        </table>
        <div class="text-right py-2" id="paginate">
          <span><?php echo e($products->links()); ?></span>
        </div>
      </div>
    </div>
  </div>

  
  <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalTitle" aria-hidden="true" >           
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailModalTitle">Product Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body product-view mx-3"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>  
        </div> 
      </div>
    </div>    
  </div>
  
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script type="text/javascript">
    $(document).ready(function(){
      $('.relative').css("color","green");
    });

    $('#all_product').DataTable({
      paging: false,
      searching: false,
      info: false,
    });

    // product delete function check user permission
    function delete_data(id) {
      swal({
        title: "Are you sure?",
        text: "You want to delete this???",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          var eid = id;
          var token = $('#token').val();
          $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.delete')); ?>",
            data: {
              'product_id': eid,
              '_token': token,
            },
            success: function(success) {
              if(success == 1){
                swal("Data delete successfully");
                $('#remove' + eid).remove();
              }else{
                swal('Opps!!! This product is recored in buy and sell.');
              }                      
            }
          });              
        } else {
          swal("Your Product does not delete yet!!!!!");
        }
      });
    }

      // product search function
    function productSearch(product){
      if(product.trim().length){
        $.ajax({
          type:'get',
          url:'<?php echo e(url('product/searchProduct')); ?>/'+product,
          success:function(success){
            $('#table_data').hide();
            $('#paginate').hide();
            $('#result').show();
            $('#result').html(success);
          },
          error: function(http,status,error){
            console.log(status)
            console.log(error)
          }
        });
      }else{
        $('#table_data').show();
        $('#paginate').show();
        $('#result').hide();      
      }   
    }
    // product detail view function
    // product detail show on modal
    function productDetail(product_id){
      console.log(product_id);
      $.ajax({
        type: "GET",
        url: "<?php echo e(url('product/view')); ?>/"+product_id,
        success: function(response){
          $('.product-view').html(response);
          $("#detailModal").modal('show');
        },
        error: function(http,status,error){
          console.log(status)
          console.log(error)
        }
      })
    }
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_all.blade.php ENDPATH**/ ?>