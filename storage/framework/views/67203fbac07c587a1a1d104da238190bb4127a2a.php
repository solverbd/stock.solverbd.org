

<?php $__env->startSection('title','Category'); ?>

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
        <h1><i class="fa fa-truck"></i> Product Category</h1>
        <p>Product Category Form.</p>
      </div>
      <ul class="app-breadcrumb breadcrumb side">
        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
        <li class="breadcrumb-item"><a  href="<?php echo e(route('product.utility')); ?>">Product Utility</a></li>
        <li class="breadcrumb-item active">Product Category</li>
     </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
  <div class="row table-bg">
    <div class="col-md-12 mx-auto">
      <div class="tile-body">
         <div class="row">
          <div class="col-md-6">
              <button type="button" class="btn btn-blue  text-uppercase" data-toggle="modal" data-target="#exampleModalCenter">
               <i class="fa fa-plus" ></i> New Category
              </button>
          </div>

           <div class="col-md-6">
             <ul class="app-nav">
                <li class="app-search">
                  <input class="app-search__input custom-search" id="searchCategory" type="search" placeholder="Search" autocomplete="off">
                  <button class="app-search__button"><i class="fa fa-search"></i></button>
                </li>
              </ul>
          </div>

        </div>
        <table class="table table-hover table-striped table-bordered text-center">
          <thead class="bg-dark-blue">
            <tr>
              <th>Type</th>
              <th>Category</th>
              <th>Status</th>
              <th>Action</th>             
            </tr>
          </thead>
          <tbody id="table_data">
            <?php if($categories->count() > 0): ?>
            	<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr id="r<?php echo e($data->category_id); ?>">
                    <td class="text-capitalize">
                      <span id="typeh<?php echo e($data->category_id); ?>" > <?php echo e(strtolower($data->Product_type->type_name)); ?></span>

                      <select  name="type_id" id="types<?php echo e($data->category_id); ?>" class="form-control text-capitalize d-none type_id" >
                          <option value="">Select Product Type</option>
                          <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type->type_id); ?>" <?php echo e(( $data->type_id == $type->type_id)? 'selected':''); ?>><?php echo e(strtolower($type->type_name)); ?></option>                                
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>
                  </td>
                  <td class="text-capitalize">
                    <span id="h<?php echo e($data->category_id); ?>"><?php echo e(strtolower($data->category_name)); ?></span>
                    <input type="hidden" value="<?php echo e(strtolower($data->category_name)); ?>" name="CatagoryName" id="coni<?php echo e($data->category_id); ?>" class="text-capitalize" contenteditable>
                    <span id="categoryName<?php echo e($data->category_id); ?>"></span>
                  </td>
                  <td>
                    <?php if($data->status==0): ?>
                     <span class="btn btn-red">Inactive</span>
                    <?php else: ?>
                      <span class="btn btn-blue">Active</span>                      
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if($data->status==0): ?>
                     <a href="<?php echo e(Auth::user()->user_type == 'management'? route('product.category.active', $data->category_id):''); ?>" data-toggle="tooltip" data-placement="top"  class="btn mr-1 btn-red"  title="Click for Active Category"><i class="fa fa-times" aria-hidden="true"></i></a>
                    <?php else: ?>
                      <a href="<?php echo e(Auth::user()->user_type == 'management'? route('product.category.inactive', $data->category_id):''); ?>" data-toggle="tooltip" data-placement="top" class="btn mr-1 btn-blue"  title="Click for Inactive Category"><i class="fa fa-check" aria-hidden="true"></i></a>  
                    <?php endif; ?>

                    <button  onclick="edit_dataf(id)" class="btn mr-1 bg-blue text-white" id="<?php echo e($data->category_id); ?>" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></button>
                    <button class="btn update mr-1 btn-blue" onclick="update(<?php echo e($data->category_id); ?>)" data-toggle="tooltip" data-placement="top" title="OK" id="u<?php echo e($data->category_id); ?>"><i class="fa fa-check"></i></button>
                    <button class="btn mr-1 btn-red text-white" id="<?php echo e($data->category_id); ?>" data-toggle="tooltip" data-placement="top" title="Delete" onclick="delete_data(id)"><i class="fa fa-trash" aria-hidden="true"></i></button>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
              <tr><td colspan="4">Category not found!!!</td></tr>
            <?php endif; ?> 
          </tbody>
          <tbody id="result"></tbody>
        </table>
        <span id="paginate"><?php echo e($categories->links()); ?></span>
      </div>
    </div>
  </div>
</div>

<input type="hidden" name="" id="token" value="<?php echo e(@csrf_token()); ?>">

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Create Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo e(route('product.category.store')); ?>" method="POST" id="NewProtypeInsert">
            <?php echo e(csrf_field()); ?>

            <div class="form-group">
             <select name="type_id" id="type" class="form-control">
                <option value="">Select Product Type</option>
                <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?></option>
                      
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             </select>
              
              <?php $__currentLoopData = $errors->get('type_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
            </div>

            <div class="form-group">
              <input type="text" class="form-control" autocomplete="off" name="category_name" placeholder="Enter new protuct Category" id="category_name">
              
              <?php $__currentLoopData = $errors->get('category_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
            </div>
            <!-- radio button -->

              <select class="custom-select" id="status" name="status">
            		<option value="1" <?php echo e((Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? 'selected':''); ?> >Active</option>
            		<option value="0" <?php echo e((Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? '':'disabled'); ?>>Inactive</option>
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

   // category name check 

	$('#category_name').blur(function() {
        var category_name = $(this).val();
        var type_id = $('.type_id').val();
        var token = $('#token').val();

        if(category_name == '')
        {
        	
        }else{
        	$.ajax({
        		type:'post',
        		url:"<?php echo e(route('product.category.check')); ?>",
        		data:{
        			'category_name' : category_name,
              'type_id' : type_id,
        			'_token': token,
        		},

        		success:function(success)
        		{
        			if(success > 0)
        			{
        				
        				swal("this type has been already exists!!!!");
        				
        			}else{
        				
        				//$('#register').attr('type', 'submit');
        			}
        		}

        	});
        }
         
    });


  /*  This function for product name Update  */
 function edit_dataf(id) {
          
          var eid = id;
           $('#h' + eid).css('display', 'none');
           $('#typeh' + eid).css('display', 'none');
           $('#types' + eid).removeClass('d-none');
          $('#coni' + eid).attr('type', 'text').addClass('form-control');
          $('#u' + eid).show();
          $('#' + eid).hide();
          /*  when product nameupdate,than check name availale */
          $('#coni' + eid).keyup(function() {
              var CatagoryName = $(this).val();
              var type_id = $('#types' + eid).val();
              var token = $('#token').val();
              $.ajax({
                  type: 'post',
                  url: "<?php echo e(route('product.category.edit')); ?>",
                  data: {
                      'CatagoryName': CatagoryName,
                      'category_id': id,
                      'type_id': type_id,
                      '_token': token,
                  },
                  success: function(success) {

                      if (success != 0) {
                          $('#categoryName' + id).html('<span class="text-danger font-weight-bold h6">Already Taken !</span>');
                          $('#u' + eid).attr('disabled', true);
                      }else {
                          $('#categoryName' + id).text('');
                          $('#u' + eid).attr('disabled', false);
                      }
                  }
              });
          });
      }



      //update by controller Html

    function update(eid) {
      
          $('#conh' + eid).css('display', 'block');
          //$('#coni' + eid).attr('type', 'hidden');
          //$('#conu' + eid).hide();
          $('.eb' + eid).show();
          var CatagoryName = $('#coni' + eid).val();
          var type_id = $('#types' + eid).val();
          var token = $('#token').val();
      

         $.ajax({
                type: 'post',
                url: "<?php echo e(route('product.category.update')); ?>",
                data: {                    
                    '_token': token,
                    'category_id': eid,
                    'type_id': type_id,
                    'CatagoryName': CatagoryName,
                },
                success: function(success) {
                  window.location.href = "<?php echo e(route('product.category')); ?>"
                    
                }
            });

          
      }



function updatep(eid) {

          var CatagoryName = $('#conii' + eid).val();
          var token = $('#token').val();
          var type_id = $('#typess' + eid).val();


           $.ajax({
                  type: 'post',
                  url: "<?php echo e(route('product.category.update')); ?>",
                  data: {
                      'CatagoryName': CatagoryName,
                      '_token': token,
                      'category_id': eid,
                      'type_id': type_id,
                  },
                  success: function(success) {
                      window.location.href = " <?php echo e(route('product.category')); ?> ";
                  }
              });
      
         
      }


// THIS FUNCTION FOR category DELETE DATA
function delete_data(id) {
    var token = $('#token').val();
    var id = id;
  
    swal({
        title: "Are you sure?",
        text: "you want to delete this!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {

            $.ajax({
              type: 'post',
              url: "<?php echo e(route('product.category.delete')); ?>",
              data: {
                  'ID': id,
                  '_token': token,
              },
              success: function(data) {
                  if (data == 0) {
                      swal('At first delete sub category!!!!!');
                  } else if (data == 1) {
                      $('#r' + id).remove();
                      $('#conr' + id).remove();
                      swal('Data delete successfully');
                  }
              }
          });
          
        } else {
          swal("Your category does not delete yet!!!!!");
        }
      });
}

//search brand
$('#searchCategory').keyup(function(){

      var inputText = $('#searchCategory').val();
      var token = $('#token').val();

      if(inputText == '')
      {
          $('#table_data').show();
          $('#paginate').show();
          $('#result').hide();
      }else{

        $.ajax({
              type:'post',
              url:'<?php echo e(route('product.searchCategory')); ?>',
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


 /*edit  Controller  by html   */
 function edit_data(id) {

          var eid = id;
          var none = $('#conhh' + eid).css('display', 'none');
          var none = $('#typehh' + eid).css('display', 'none');
          $('#typess' + eid).removeClass('d-none')
          $('#conii' + eid).attr('type', 'text').addClass('form-control');
          $('#conu' + eid).show();
          $('.eb' + eid).hide();
          /*  when product nameupdate,than check name availale */
          $('#coni' + eid).keyup(function() {
              var CatagoryName = $(this).val();
              var type_id = $('#typess' + eid).val();
              var token = $('#token').val();
              $.ajax({
                  type: 'post',
                  url: "<?php echo e(route('product.category.edit')); ?>",
                  data: {                      
                      '_token': token,
                       'category_id': eid,
                      'type_id': type_id,
                      'CatagoryName': CatagoryName,
                  },
                  success: function(success) {
                      if (success != 0) {
                          $('#categoryName' + id).html('<span class="text-danger font-weight-bold h6">Already Taken !</span>');
                          $('#u' + eid).attr('disabled', true);
                      } else {
                          $('#categoryName' + id).text('');
                          $('#u' + eid).attr('disabled', false);
                      }
                  }
              });
          });
      }
   

    
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/category/product_category.blade.php ENDPATH**/ ?>