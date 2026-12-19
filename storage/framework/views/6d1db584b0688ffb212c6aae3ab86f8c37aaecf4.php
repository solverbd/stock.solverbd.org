

<?php $__env->startSection('title','Warehouse'); ?>

<?php $__env->startPush('css'); ?>
   
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>


<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-user"></i> Warehouse </h1>
        <p> Warehouse List Here.</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>"> Dashboard </a></li>
      <li class="breadcrumb-item active"> Warehouse </li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<input type="hidden" name="token" id="token" value="<?php echo e(csrf_token()); ?>">
    <div class="row mt-2" id="all_employee">
      <div class="col-md-12 mb-2">
        <button data-toggle="modal" data-target="#warehouse" class="btn d-block btn-primary" style="display: block;"><i class="fa fa-plus" >Add Warehouse</i></button>   
      </div> 
      <?php $__empty_1 = true; $__currentLoopData = $warehouse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 content-background ">
           <div class="our-team">
              <div class="photo">
                 <img class="img-fluid" src="">
                 
              </div>
              <div class="team-content">
                 <h3 class="name text-uppercase"> <?php echo e($data->warehouse_name); ?> </h3>
                 
                 <h4 class="title text-uppercase">  <?php echo e($data->house_no); ?> </h4>
                 <p>  <?php echo e($data->address); ?> </p>
              </div>
              <br>
              <ul class="social">
                 <li>
                   <a href="<?php echo e(route('warehouse.rooms',$data->house_no)); ?>" class="text-primary " data-toggle="tooltip" data-placement="top" data-original-title="Warehouse Details"><i class="fa fa-eye btn btn-sm btn-primary" aria-hidden="true"></i></a>
                 </li>

                  <li>
                   <a href="#" onclick="house_edit('<?php echo e($data->house_no); ?>')" class="text-primary " data-toggle="tooltip" data-placement="top" data-original-title="Warehouse Edit"><i class="fa fa-edit btn btn-sm btn-primary" aria-hidden="true"></i></a>
                 </li>

                
                   
                
              </ul>
           </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-md-12">
          <h5 class="text-danger text-center font-weight-bold">Set up warehouse!!!</h5>
        </div>
      <?php endif; ?>
    </div>
    <h5>
      <span><?php echo e($warehouse->links()); ?></span>
    </h5>
    <div class="row" id="show_result">

    </div>


     
    

    <div class="modal fade" id="warehouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

      <form action="<?php echo e(route('warehouse.store')); ?>" method="post" >
      <?php echo csrf_field(); ?>
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            
              <div class="modal-content">
                <div class="modal-header ">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Warehouse</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    
                    <div class="row">
                      <div class="col-md-6 offset-3">
                        <div class="form-group">
                          <label for="">Warehouse Name :</label>
                          <input type="text" name="house_name" class="form-control" value="" required="true" autocomplete="off">
                        </div>

                        <div class="form-group">
                          <label for="">Address :</label>
                          <textarea name="address" id="" class="form-control" cols="30" rows="3" required="true" autocomplete="off"></textarea>
                          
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

    



    

    <div class="modal fade" id="warehouse_edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

      <form action="<?php echo e(route('warehouse.house_update')); ?>" method="post" >
      <?php echo csrf_field(); ?>
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            
              <div class="modal-content">
                <div class="modal-header ">
                  <h5 class="modal-title" id="exampleModalLongTitle">Edit Warhouse</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    
                    <div class="row">
                      <div class="col-md-6 offset-3">
                        <div class="form-group">
                          <input type="hidden" name="house_no" id="house_no">
                          <label for="">Warehouse Name :</label>
                          <input type="text" name="house_name" id="house_name" class="form-control" value="" required="true" autocomplete="off">
                        </div>

                        <div class="form-group">
                          <label for="">Address :</label>
                          <textarea name="address" id="address" class="form-control" cols="30" rows="3" required="true" autocomplete="off" ></textarea>
                          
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

  <script>

      var token = $("#token").val();

      // house edit function
      function house_edit(id) {
        var id = id;       
        $.ajax({
          type:'post',
          url:"<?php echo e(url('warehouse/house_edit')); ?>",
          data:{
            '_token':token, 'id':id,
          },
          success:function(result){

            var data = JSON.parse(result); 

            $("#house_name").val(data.warehouse_name);
            $("#address").val(data.address);
            //$("#total_room").val(data.total_room);
            $("#house_no").val(data.house_no);

            $("#warehouse_edit").modal('show');
            
          },
        });
      }
  </script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/warehouse/index.blade.php ENDPATH**/ ?>