

<?php $__env->startSection('title','Car Registration and Report'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-car"></i>&nbsp;Car Registration and Report</h1>
        <p> Car Registration, Edit, Delete and Report</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Car Add/Report</li>
        <li class="breadcrumb-item">Car registration and Report</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">
  <button type="button" class="btn btn-primary  text-uppercase" data-toggle="modal" data-target="#new_car_modal"><i class="fa fa-plus" ></i>New Car</button> 

  <div class="p-2 table-bg mt-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered text-center" id="carTable">
        <thead class="bg-primary" >                   
          <th>SL#</th>
          <th>Car No</th>
          <th>Car Name</th>
          <th>Engine No</th>
          <th>Chassis No</th>                   
          <th>Owner Name</th>                   
          <th>Color</th>  
          <th>Action</th>  
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>          
            <tr>              
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->car_no); ?></td>
              <td><?php echo e($data->car_name); ?></td>
              <td><?php echo e($data->engine_no); ?></td>
              <td><?php echo e($data->chassis_no); ?></td>              
              <td><?php echo e($data->owner_name); ?></td>              
              <td><?php echo e($data->color); ?></td>              
              <td>
                <i class="btn btn-sm btn-primary fa fa-edit mt-1" onclick="editf(id)" id="<?php echo e($data->car_id); ?>" title="Click for edit" ></i>
                
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>



    <!-- car registration modal start -->
  <div class="modal fade" id="new_car_modal" tabindex="-1" role="dialog" aria-labelledby="registration_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registration_title">New Car Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo e(route('car.store')); ?>" method="POST" >
            <?php echo csrf_field(); ?>   
            <div class="form-group">
              <label for="car_name" class="font-weight-bold">Car Name:</label>
              <input type="text" name="car_name" class="form-control car_name" id="car_name" value="" placeholder="Enter car name" >
            </div>
            <div class="form-group">
              <label for="car_no" class="font-weight-bold">Car No:</label>
              <input type="text" name="car_no" class="form-control car_no" id="car_no" value="" placeholder="Enter car no" >
            </div> 
            <div class="form-group">
              <label for="engine_no" class="font-weight-bold">Car Engine No:</label>
              <input type="text" name="engine_no" class="form-control engine_no" id="engine_no" value="" placeholder="Enter engine no" >
            </div> 
            <div class="form-group">
              <label for="chassis_no" class="font-weight-bold">Car Chassis No:</label>
              <input type="text" name="chassis_no" class="form-control chassis_no" id="chassis_no" value="" placeholder="Enter chassis no" >
            </div> 
            <div class="form-group">
              <label for="owner_name" class="font-weight-bold">Car Owner Name:</label>
              <input type="text" name="owner_name" class="form-control owner_name" id="owner_name" value="" placeholder="Enter car owner name" >
            </div> 
            <div class="form-group">
              <label for="color" class="font-weight-bold">Car Color:</label>
              <input type="text" name="color" class="form-control color" id="color" value="" placeholder="Enter car color" >
            </div>         
            <div class="form-group mt-3">
              <button type="submit" class="btn btn-info btn-block" >Submit</button>
            </div>
          </form>
        </div>     
      </div>
    </div>
  </div>
    

    <!-- car registration modal start -->
  <div class="modal fade" id="car_edit_modal" tabindex="-1" role="dialog" aria-labelledby="edit_registration_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="edit_registration_title">Car Registration Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo e(route('car.update')); ?>" method="POST" >
            <?php echo csrf_field(); ?>   
            <?php echo method_field('PUT'); ?>
            <div class="result">
              
            </div>         
            <div class="form-group mt-3">
              <button type="submit" class="btn btn-info btn-block" >Update</button>
            </div>
          </form>
        </div>     
      </div>
    </div>
  </div>
    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script type="text/javascript" >
    var token = $('#token').val();
    $('#carTable').DataTable();

    function editf(car_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('car.car-edit')); ?>",
        data:{
          'car_id':car_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#car_edit_modal').modal('show');
        }
      });
    }
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/car/car_add_report.blade.php ENDPATH**/ ?>