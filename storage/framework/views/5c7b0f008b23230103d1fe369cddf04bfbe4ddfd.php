

<?php $__env->startSection('title','Setting | Bank'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i>Bank Information</h1>
        <p>Bank add,edit and delete</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
        <li class="breadcrumb-item">Bank</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>"> 

  <div class="row py-3 table-bg">
    <div class="col-md-12">
      <i class="fa fa-plus btn btn-blue mb-2" data-toggle="modal" data-target="#registration" >&nbsp;New Bank Account</i>
    </div>
    <div class="col-md-12 ">
      <table class="table table-hover table-bordered table-striped" id="clientTable">
        <thead class="text-center align-middle bg-dark-blue ">               
            <th style="width: 25px;" >SL#</th>
            <th>Bank Name</th>
            <th>Branch Name</th>
            <th>Account Name</th>
            <th>Account NO</th>
            <th>Routing NO</th>
            <th>Address</th>
            <th>Status</th>
            <th>Action</th>
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>                      
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->bank_name); ?></td>
              <td><?php echo e($data->branch_name); ?></td>
              <td><?php echo e($data->account_name); ?></td>
              <td><?php echo e($data->account_no); ?></td>
              <td><?php echo e($data->routing_no); ?></td>
              <td>
                <?php if($data->status == 1): ?>
                  <span class="bg-dark-blue p-1" >Active</span>
                <?php else: ?>
                  <span class="bg-danger p-1">Inactive</span>
                <?php endif; ?>
              </td>
              <td><?php echo e($data->address); ?></td>
              <td>
                <i class="fa fa-edit btn btn-blue p-1" onclick="editf('<?php echo e($data->bank_id); ?>')"  ></i>
                <i class="fa fa-trash btn btn-red p-1" onclick="deletef('<?php echo e($data->bank_id); ?>')"  ></i>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          
        </tbody>
      </table>
    </div>
  </div>


  
  <div class="modal fade" id="registration" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Bank Registration Form</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body col-md-10 offset-1">
          <form action="<?php echo e(route('setting.bank-store')); ?>" method="post" id="bankstoreForm">
              <?php echo csrf_field(); ?>
              <div class="form-group">
                <label for="bank_name" class="font-weight-bold">Bank Name Name: <span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="bank_name" placeholder="Enter bank name" id="bank_name" required="true" >
              </div>

              <div class="form-group">
                <label for="branch_name" class="font-weight-bold">Branch Name:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="branch_name" placeholder="Enter branch name" id="branch_name" required="true">
              </div>

              <div class="form-group">
                <label for="account_name" class="font-weight-bold">Account Name:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="account_name" placeholder="Enter account name" id="account_name" required="true" >
              </div> 

              <div class="form-group">
                <label for="account_no" class="font-weight-bold">Account No:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="account_no" placeholder="Enter account no" id="account_no" required="true" >
              </div>

              <div class="form-group">
                <label for="routing_no" class="font-weight-bold">Routing No:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="routing_no" placeholder="Enter routing no" id="routing_no" required="true" >
              </div> 

              <div class="form-group">
                <label for="address" class="font-weight-bold">Address:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="address" placeholder="Enter address" id="address" required="true" >
              </div> 
           
              <div class="form-group mt-3">
                 <button type="submit" class="btn btn-blue float-right" >Submit</button>
              </div>
           </form>
        </div>
       
      </div>
    </div>
  </div>
  



  
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="details_title">Bank Edit Form</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">          
            <form action="<?php echo e(route('setting.bank-update')); ?>" method="post" id="bankeditForm">
              <?php echo csrf_field(); ?>
              <?php echo method_field('put'); ?>
                <div class="edit_result">
              </div>
            </form>
        </div>       
      </div>
    </div>
  </div>
  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false
    });

    function editf(bank_id) {
      var token = $('#token').val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('setting.bank-edit')); ?>",
        data:{
          'bank_id':bank_id, '_token':token,
        },
        success:function(result){
          $('.edit_result').html(result);
          $('#editModal').modal('show');
        }
      });
      
    }


    function deletef(bank_id) {
      var con = confirm('Are you sure?\n You want to delete this bank account.')
        if (con == true) {
          $.ajax({
            type:"post",
            url:"<?php echo e(route('setting.bank-delete')); ?>",
            data:{
              "bank_id":bank_id, '_token':token,
            },
            success:function(result){
              if (result == 1) {
                swal('Bank account deleted successfully');
                location.reload();
              }else{
                swal({
                  icon: 'error',
                  title: 'Oops...',
                  text: 'Bank account deleted fail!',
                });
              }
            }
          });
        }
      
    }


    function detailsf(bank_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('client.group_details')); ?>",
        data:{
          "bank_id":bank_id, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
      
    }




  </script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/setting/bank.blade.php ENDPATH**/ ?>