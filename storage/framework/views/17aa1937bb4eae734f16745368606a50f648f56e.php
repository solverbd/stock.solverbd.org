

<?php $__env->startSection('title','Type'); ?>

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
      <h1><i class="fa fa-truck"></i> Product Type</h1>
      <p>Product Type</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
        <li class="breadcrumb-item"><a  href="<?php echo e(route('product.utility')); ?>">Product Utility</a></li>
        <li class="breadcrumb-item active">Product Type</li>
     </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="row table-bg py-2">
    <div class="col-md-12 mx-auto">
      <div class="tile-body">
        <div class="row">
          <div class="col-md-6">
              <button type="button" class="btn btn-blue  text-uppercase" data-toggle="modal" data-target="#exampleModalCenter"><i class="fa fa-plus mr-2" ></i>
               Create Type
              </button>
          </div>

           <div class="col-md-6">
             <ul class="app-nav">
                <li class="app-search">
                  <input class="app-search__input custom-search" id="searchType" type="search" placeholder="Search">
                  <button class="app-search__button"><i class="fa fa-search"></i></button>
                </li>
              </ul>
          </div>
        </div>
        <table class="table table-hover table-striped table-bordered text-center">
          <thead class="bg-dark-blue">
            <tr>
              <th>Name</th>
              <th>Status</th>
              <th>Action</th>
             
            </tr>
          </thead>
          <tbody id="table_data">

            <?php if($types->count() > 0): ?>

            	<?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr id="r<?php echo e($type->type_id); ?>">
			          
			            <td><span id="h<?php echo e($type->type_id); ?>"><?php echo e($type->type_name); ?></span>
			            <input type="hidden" value="<?php echo e($type->type_name); ?>" name="TypeName" autocomplete="off" id="i<?php echo e($type->type_id); ?>" contenteditable>
			            <span  id="typename<?php echo e($type->type_id); ?>"></span>
			          </td>
			          <span id="ablinput"></span>
			          <td>
			            
			            <?php if($type->status == 0): ?>
			            <span class="btn  btn-red">Inactive</span>
			            <?php else: ?>
			            <span class="btn  btn-blue">Active</span>
			            
			            <?php endif; ?>
                </td>
			            <td>

                    <?php if($type->status == 0): ?>
                  <a href="<?php echo e(route('product.type.active', $type->type_id)); ?>" class="btn  btn-red" data-toggle="tooltip" data-placement="top" title="Click for Active"><i class="fa fa-times" aria-hidden="true"></i></a>
                  <?php else: ?>
                  <a href="<?php echo e(route('product.type.inactive', $type->type_id)); ?>" class="btn  btn-blue" data-toggle="tooltip" data-placement="top" title="Click for Inactive"><i class="fa fa-check" aria-hidden="true"></i></a>
                  <?php endif; ?>

			              <button class="btn  btn-blue text-white" data-toggle="tooltip" data-placement="top" title="Edit" id="<?php echo e($type->type_id); ?>" onclick="edit_data(id)"><i class="fa fa-edit"></i></button>
			              <button type="button" data-toggle="tooltip" data-placement="top" title="OK" onclick="update(<?php echo e($type->type_id); ?>)" class="btn update  btn-blue text-white" id="u<?php echo e($type->type_id); ?>"><i class="fa fa-check"></i></button>
			              <button data-toggle="tooltip" data-placement="top" title="Delete" class="btn  btn-red text-white" id="<?php echo e($type->type_id); ?>" onclick="delete_data(id)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
			            </td>
			          </tr>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             <?php else: ?>

             <tr><td colspan="3">No Category found</td></tr>


             <?php endif; ?>
          
           
          </tbody>

          <tbody id="result">
            
          </tbody>
        </table>
        <span id="paginate"><?php echo e($types->links()); ?></span>
      </div>
    </div>
  </div>



<input type="hidden" name="" id="token" value="<?php echo e(@csrf_token()); ?>">

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Create Type</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo e(route('product.type.store')); ?>" method="POST" id="NewProtypeInsert">
            <?php echo e(csrf_field()); ?>

            <div class="form-group">
              <input type="text" class="form-control" autocomplete="off" name="type_name" placeholder="Enter new protuct type" id="ProTypeCS">
              
              <?php $__currentLoopData = $errors->get('type_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
            </div>
            <!-- radio button -->

              <select class="custom-select" id="status" name="status">
              		<option value="1">Active</option>
              		<option value="0">InActive</option>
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
 


   $('.close').click(function(){
        $('.modalBtn').show();
   });

//type check
	$('#ProTypeCS').blur(function() {
        var ProTypeCS = $(this).val();
        var token = $('#token').val();

        if(ProTypeCS == '')
        {
        	
           swal("blank is not allowed!!!");
        }
        else{
        	$.ajax({
        		type:'post',
        		url:"<?php echo e(route('product.type.check')); ?>",
        		data:{
        			'ProTypeCS' : ProTypeCS,
        			'_token': token,
        		},

        		success:function(data)
        		{
        			if(data > 0)
        			{
        				
        				
                swal("this type has been already exists!!!!");
        				
        			}else{
        				
        				//$('#register').attr('type', 'submit');
        			}
        		}

        	});
        }
         
    });


  //edit data check
    function edit_data(id)
     {
		    var eid = id;
		    var none = $('#h' + eid).css('display', 'none');
		    $('#i' + eid).attr('type', 'text').addClass('form-control');
		    $('#u' + eid).show();
		    $('#' + eid).hide();
		    /*  when product nameupdate,than check name availale */
		    $('#i' + eid).keyup(function() {
		        var TypeName = $(this).val();
		        var token = $('#token').val();
		        $.ajax({
		            type: 'post',
		            url: "<?php echo e(route('product.type.edit')); ?>",
		            data: {
		                'TypeName': TypeName,
		                'id': id,
		                '_token': token,
		            },
		            success: function(success) {
		                if (success != 0) {
		                    // alert('Already Taken');
		                    $('#typename' + id).html('<span class="text-danger  h6">Product Already Taken</span>');
		                    $('#u' + id).attr('disabled', true);
		                } else {
		                    $('#typename' + id).text('');
		                    $('#u' + id).attr('disabled', false);
		                }
		            }
		        });
		    });
		}


//update check
function update(id) 
	{
	    var eid = id;
	    $('#h' + eid).css('display', 'block');
	    $('#i' + eid).attr('type', 'hidden');
	    var TypeName = $('#i' + eid).val();
	    var token = $('#token').val();
	    $('#u' + eid).hide();
	    $('#' + eid).show();
      $.ajax({
            type: 'post',
            url: "<?php echo e(route('product.type.update')); ?>",
            data: {
                'TypeName': TypeName,
                '_token': token,
                'ID': eid,
            },
            success: function(success) {
                 $('#h' + eid).text(success);
                 

            }
        });


     
	    
	}


//delete 
	function delete_data(id) {

    swal({
        title: "Are you sure?",
        text: "You want to delete this????",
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
                  url: "<?php echo e(route('product.type.delete')); ?>",
                  data: {
                      'ID': eid,
                      '_token': token,
                  },
                  success: function(success) {
                      
                      if(success == 1){
                          
                          swal("Data delete successfully!");
                          $('#r' + eid).remove();
                          $('#conr' + eid).remove();
                      }
                      else{
                          
                           swal("Opps!!! At first delete Category");
                      }
                      
                  }
              });

        } else {
          swal("Your type does not delete yet!!!!!");
        }
      });

}

//search typoe
$('#searchType').keyup(function(){

      var inputText = $('#searchType').val();
      var token = $('#token').val();

      if(inputText == '')
      {
          $('#table_data').show();
          $('#paginate').show();
          $('#result').hide();
      }else{

        $.ajax({
              type:'post',
              url:'<?php echo e(route('product.searchType')); ?>',
              data:{
                'inputText': inputText, '_token':token,
              },
              success:function(success)
              {
                $('#table_data').hide();
                $('#paginate').hide();
                $('#result').show();
                $('#result').html(success);
              }

            });

      }
      

});


    
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_type.blade.php ENDPATH**/ ?>