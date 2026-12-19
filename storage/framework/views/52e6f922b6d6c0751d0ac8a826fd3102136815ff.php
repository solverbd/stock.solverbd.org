

<?php $__env->startSection('title','Brand'); ?>

<?php $__env->startPush('css'); ?>

<style type="text/css">
	 .custom-search{
      background-color: rgb(218, 223, 232);
  }
  
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-truck"></i> Product Brand</h1>
      <p>Product Brand</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a  href="<?php echo e(route('product.utility')); ?>">Product Utility</a></li>
      <li class="breadcrumb-item active">Product Brand</li>
   </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

	  <div class="row table-bg">
      <div class="col-md-12 mx-auto">
          <div class="row">
              <div class="col-md-6">
                  <button type="button" class="btn btn-blue  text-uppercase" data-toggle="modal" data-target="#exampleModalCenter">
                   Create Brand
                  </button>
              </div>

               <div class="col-md-6">
                 <ul class="app-nav">
                    <li class="app-search">
                      <input class="app-search__input custom-search" id="searchBrand" type="search" placeholder="Search" autocomplete="off">
                      <button class="app-search__button"><i class="fa fa-search"></i></button>
                    </li>
                  </ul>
              </div>

         </div>

          <div class="tile-body">
            <table class="table table-hover table-striped table-bordered text-center">
              <thead class="bg-dark-blue">
                <tr>
                  <th>Brand</th>
                  <th>Status</th>
                  <th>Action</th>
                 
                </tr>
              </thead>
              <tbody id="table_data">

	              <?php if($brands->count() > 0): ?>

	              	<?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		                   <tr id="r<?php echo e($data->brand_id); ?>">
                          

                          <td>
                            <span id="h<?php echo e($data->brand_id); ?>"><?php echo e($data->brand_name); ?></span>
                            <input type="hidden" value="<?php echo e($data->brand_name); ?>" name="BrandName" id="i<?php echo e($data->brand_id); ?>" contenteditable required="true">
                            <span  id="brandName<?php echo e($data->brand_id); ?>"></span>
                          </td>
                          <td>
                            <?php if($data->status==0): ?>
                              <span>Inactive</span>
                            <?php else: ?>
                              <span>Active</span>
                            
                            <?php endif; ?>
                          </td>
                          <td>

                            <?php if($data->status==0): ?>
                            <a href="<?php echo e(route('product.brand.active', $data->brand_id)); ?>"  class="btn mr-1 btn-danger" data-toggle="tooltip" data-placement="top" title="Click for Active"><i class="fa fa-times" aria-hidden="true"></i></a>
                            <?php else: ?>
                            <a href="<?php echo e(route('product.brand.inactive', $data->brand_id)); ?>" class="btn mr-1 btn-success" data-toggle="tooltip" data-placement="top" title="Click for Inactive"><i class="fa fa-check" aria-hidden="true"></i></a>
                            
                            <?php endif; ?>

                            <button class="btn mr-1 btn-blue text-white e<?php echo e($data->brand_id); ?>" data-toggle="tooltip" data-placement="top" title="Edit"  id="<?php echo e($data->brand_id); ?>" onclick="edit_data(id)"><i class="fa fa-edit"></i></button>
                            <button class="mr-1 update btn-blue u<?php echo e($data->brand_id); ?>" data-toggle="tooltip" data-placement="top" title="OK" onclick="update(id)" id="<?php echo e($data->brand_id); ?>" >  <i class="fa fa-check" ></i></button>
                            <button class="btn mr-1 btn-red text-white" data-toggle="tooltip" data-placement="top" title="Delete" id="<?php echo e($data->brand_id); ?>" onclick="delete_data(id)"><i class="fa fa-trash" aria-hidden="true"></i></button>
                          </td>
                      </tr>
	                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	               <?php else: ?>

	               <tr><td colspan="3">Brand No Found</td></tr>


	               <?php endif; ?>
              
               
              </tbody>

              <tbody id="result">
                
              </tbody>
            </table>
            <span id="paginate"><?php echo e($brands->links()); ?></span>
          </div>
      </div>
    </div>
     


<input type="hidden" name="" id="token" value="<?php echo e(@csrf_token()); ?>">

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Create Brand</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo e(route('product.brand.store')); ?>" method="POST" id="NewProtypeInsert">
            <?php echo e(csrf_field()); ?>

            
            <div class="form-group">
              <input type="text" class="form-control" autocomplete="off" name="brand_name" placeholder="Enter new protuct type" id="brand_name" required="true">
              
              <?php $__currentLoopData = $errors->get('brand_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
            </div>
            <!-- radio button -->

              <select class="custom-select" id="status" name="status">
              		<option value="1">Active</option>
              		<option value="0">Inactive</option>
              </select>

         
            <div class="form-group mt-3">
               <button type="submit" id="register" class="btn btn-blue btn-block" name="ptype">Save</button>
            </div>
          </form>
      </div>
     
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('js'); ?>


<script type="text/javascript">
	 $('.update').hide();

  //search brand name

	$('#brand_name').blur(function() {
        var brand_name = $(this).val();
        var token = $('#token').val();

        if(brand_name == '')
        {
        	swal('blank is not allowed!!!');
        }
        else{
        	$.ajax({
        		type:'post',
        		url:"<?php echo e(route('product.brand.check')); ?>",
        		data:{
        			'brand_name' : brand_name,
        			'_token': token,
        		},

        		success:function(success)
        		{
        			if(success > 0)
        			{
        				
        				swal("this type has been already exists!!!");
        				
        			}else{
        				
        				//$('#register').attr('type', 'submit');
        			}
        		}

        	});
        }
         
    });


//edit brand
   function edit_data(id) {
    //;
    $('#h' + id).hide();
    $('#' + id).hide();
    $('.sub_cat_nameh' + id).hide();
    $('.u' + id).show();

    $('#i' + id).attr('type', 'text').addClass('form-control');
    $('.sub_cat_inh' + id).css('display', 'block').addClass('form-control');
    /*  when product nameupdate,than check name availale */
    $('#i' + id).keyup(function() {
        var brandname = $(this).val();
        var token = $('#token').val();
        $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.brand.edit')); ?>",
            data: {
                'brandname': brandname,
                'id': id,
                '_token': token,
            },
            success: function(success) {
                if (success != 0) {
                    // alert('Already Taken');
                    $('#brandName' + id).html('<span class="text-danger  h6">Brand Name Already Taken !</span>');
                    $('.u' + id).attr('disabled', true);
                } else {
                    $('#brandName' + id).text('');
                    $('.u' + id).attr('disabled', false);
                }
            }
        });
    });
}


//update brand
function update(id) {

    var brandName = $('#i'+id).val();
    var sub_cat_id = $('.sub_cat_inh'+id).val();
    var token = $('#token').val();

      $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.brand.update')); ?>",
            data: {
                'brandName': brandName,
                'ID': id,
                'sub_cat_id': sub_cat_id,
                '_token': token,
            },
            success: function(data) {
                if (data == 1) {
                  window.location.href = "<?php echo e(route('product.brand')); ?>";
                }
                
            }
        });

    
    
}


//delete brand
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
              url: "<?php echo e(route('product.brand.delete')); ?>",
              data: {
                  'BrandID': eid,
                  '_token': token,
              },
              success: function(success) {
                  if(success == 1){
                      swal("Data delete successfully");
                      $('#r' + eid).remove();
                      $('#conr' + eid).remove();
                  }
                  else{
                      swal('Opps!!! At first delete product');
                  }
                  
              }
          });

          
        } else {
          swal("Your brand does not delete yet!!!!!");
        }
      });

}

//search brand
$('#searchBrand').keyup(function(){

      var inputText = $('#searchBrand').val();
      var token = $('#token').val();

      if(inputText == '')
      {
          $('#table_data').show();
          $('#paginate').show();
          $('#result').hide();
      }else{

        $.ajax({
              type:'post',
              url:'<?php echo e(route('product.searchBrand')); ?>',
              data:{
                'inputText': inputText, '_token':token,
              },
              success:function(success)
              {
                $('#table_data').hide();
                $('#paginate').hide();
                $('#result').show();
                $('#result').html(success);
                //console.log(data);
              }

            });

      }    

});

//edit by controller html
  function conedit_data(id) {
    //;
    $('#s' + id).hide();
    $('.eb' + id).hide();
    $('#ub' + id).show();
    $('.sub_cat_name' + id).hide();
    $('.sub_cat_in' + id).css('display', 'block').addClass('form-control');

    $('#in' + id).attr('type', 'text').addClass('form-control');
    /*  when product nameupdate,than check name availale */
    $('#in' + id).keyup(function() {
        var brandname = $(this).val();
        var token = $('#token').val();
        $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.brand.edit')); ?>",
            data: {
                'brandname': brandname,
                'id': id,
                '_token': token,
            },
            success: function(success) {
                if (success != 0) {
                    // alert('Already Taken');
                    $('#brandName' + id).html('<span class="text-danger  h6">Brand Name Already Taken !</span>');
                    $('.u' + id).attr('disabled', true);
                } else {
                    $('#brandName' + id).text('');
                    $('.u' + id).attr('disabled', false);
                }
            }
        });
    });
}


//update by controller  Html
function conupdate(id) {
    var brandName = $('#in'+id).val();
    var sub_cat_id = $('.sub_cat_in'+id).val();
    var token = $('#token').val();
  

      $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.brand.update')); ?>",
            data: {
                'brandName': brandName,
                'ID': id,
                'sub_cat_id': sub_cat_id,
                '_token': token,
            },
            success: function(data) {
                window.location.href = "<?php echo e(route('product.brand')); ?>";
                
            }
        });

   
    
}
    
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/brand/product_brand.blade.php ENDPATH**/ ?>