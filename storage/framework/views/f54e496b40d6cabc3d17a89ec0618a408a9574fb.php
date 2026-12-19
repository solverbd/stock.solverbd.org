

<?php $__env->startSection('title','Factory | Factory Group'); ?>

<?php $__env->startPush('css'); ?>
  <style>
    .control-label{
      font-weight: 600;
    }
    .form-control{
      border-radius: 0!important;
    }
    .help-block{
      font-size: 14px;
      font-weight: 600;
      color: red;
    }
    #groupForm select{
      height: 250px;
    }
    /*#groupForm select::selection{
      background: blue;
    }*/
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i>Factory Group List and Registration</h1>
        <p>Factory Group</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
        <li class="breadcrumb-item">Factroy group</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>"> 

  <div class="table-bg p-2 mt-2 row ">
    <div class="col-md-12">
      <i class="fa fa-plus btn btn-sm btn-primary mb-2" data-toggle="modal" data-target="#registration" >&nbsp;New Group</i>
    </div>
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="clientTable">
        <thead class="text-center bg-primary">
          <tr>                   
            <th style="width: 25px;" >SL#</th>
            <th>Group Name</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">

          <?php $__empty_1 = true; $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>                      
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->name); ?></td>
              <td><?php echo e($data->address); ?></td>
              <td>
                <input type="hidden" class="name<?php echo e($data->group_id); ?>" value="<?php echo e($data->name); ?>" >
                <input type="hidden" class="address<?php echo e($data->group_id); ?>" value="<?php echo e($data->address); ?>" >
                <i class="fa fa-edit btn btn-sm btn-primary p-1" onclick="editf('<?php echo e($data->group_id); ?>')"  ></i>
                <i class="fa fa-eye btn btn-sm btn-primary p-1" onclick="detailsf('<?php echo e($data->group_id); ?>')"  ></i>
                <i class="fa fa-trash btn btn-sm btn-primary p-1" onclick="deletef('<?php echo e($data->group_id); ?>')"  ></i>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            
          <?php endif; ?>
          
        </tbody>
      </table>
    </div>
  </div>


  
  <div class="modal fade" id="registration" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Factory Group Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo e(route('client.group_store')); ?>" method="POST" id="groupForm">
              <?php echo csrf_field(); ?>
              <div class="form-group">
                <label for="name">Factory Group Name: <span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="name" placeholder="Enter new group name" id="name" required="true" >
              </div>

              <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" class="form-control" autocomplete="off" name="address" placeholder="Enter new group address" id="address">
              </div> 

              <div class="form-group">
                <label for="factory_id">Select Factory:</label>
                <select name="factory_id[]" multiple="true" id="factory_id" class=" factory_id form-control" >
                  <option value="">Select Factory</option>
                  <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($data->customer_id); ?>" class="py-1 my-1" ><?php echo e($data->company_name); ?>; <?php echo e($data->location); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>           
              <div class="form-group mt-3">
                 <button type="submit" class="btn btn-sm btn-primary float-right" >Submit</button>
              </div>
            </form>
        </div>
       
      </div>
    </div>
  </div>
  



  
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="details_title">Factory Group Details</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row details_result">
              
          </div>
        </div>       
      </div>
    </div>
  </div>
  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false,
    });

    function editf(group_id) {
      var name = $('.name'+group_id).val();
      var address = $('.address'+group_id).val();
      $('#name_edit').val(name);
      $('#address_edit').val(address);
      $('#group_id').val(group_id);
      $('#editModal').modal('show');
    }


    function deletef(group_id) {
      var con = confirm('Are you sure?\n You want to delete this factory group')
        if (con == true) {
          $.ajax({
            type:"post",
            url:"<?php echo e(route('client.group_delete')); ?>",
            data:{
              "group_id":group_id, '_token':token,
            },
            success:function(result){
              if (result == 1) {
                swal('Factory group delete successfully');
                location.reload();
              }else{
                swal({
                  icon: 'error',
                  title: 'Oops...',
                  text: 'Factory group delete fail!',
                });
              }
            }
          });
        }
      
    }


    function detailsf(group_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('client.group_details')); ?>",
        data:{
          "group_id":group_id, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
      
    }




  </script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/client/client_group.blade.php ENDPATH**/ ?>