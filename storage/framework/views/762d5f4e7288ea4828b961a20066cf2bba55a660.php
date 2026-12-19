

<?php $__env->startSection('title','Factory Create'); ?>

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
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i> Factory Registration</h1>
        <p>Factory Registration</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
        <li class="breadcrumb-item">Factory registration</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>"> 

    <div class="row content-background p-2 mt-2 ">
      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="client" type="radio" value="new" id="new" onclick="newf()" checked="true">
            <label class="form-check-label font-weight-bold" for="new">
              New 
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="client" type="radio" value="clear" id="clear" onclick="clearf()">
            <label class="form-check-label font-weight-bold" for="clear">
              Clear
            </label>
        </div>

      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="client" type="radio" value="edit" id="edit" onclick="editf()">
            <label class="form-check-label font-weight-bold" for="edit">
              Edit 
            </label>
        </div>

      </div>
      

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="client" type="radio" value="delete" id="delete" onclick="deletef()">
            <label class="form-check-label font-weight-bold" for="delete">
              Delete
            </label>
        </div>

      </div>
      <div class="col-md-4">
        
      </div>
    </div>

  
  <div class="row content-background p-2 mt-2" id="new_client">
    <div class="col-md-12">
      <h3 class="tile-title">Factory Register Form</h3>
      <div class="tile-body">
          
        <form action="<?php echo e(route('client.store')); ?>" method="post" enctype="multipart/form-data" id="client_new_form" class="client_form">
          <?php echo csrf_field(); ?>
            
            <div class="form-row">
              <div class="form-group col-md-4">
                  <label for="group_id" class="control-label">Select Factory Group : </label>
                  <select name="group_id" id="group_id" class="form-control group_id" >
                    <option value="">Select factory group</option>
                    <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($data->group_id); ?>"><?php echo e($data->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">Factory Name : <span class="text-danger" >*</span></label>
                  <input type="text" class="form-control" name="customer_name" id="customer_name" placeholder="Factory Name" autocomplete="off" >
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">Address : <span class="text-danger" >*</span></label>
                  <textarea class="form-control" type="text" id="address" name="address"  cols="30" rows="1" placeholder="Enter company/factory address"><?php echo e(Request::old('address')); ?></textarea>
              </div>            

               
            </div>


            <div class="form-row">
              <div class="form-group col-md-4">
                  <label class="control-label">Location : <span class="text-danger" >*</span></label>                
                  <textarea class="form-control" type="text" id="location" name="location" cols="30" rows="1" placeholder="Enter company/factory location" ><?php echo e(Request::old('location')); ?></textarea>
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">Managing Director(MD): </label>
                  <input type="text" class="form-control" name="name1" value="<?php echo e(Request::old('name1')); ?>" id="name1" autocomplete="off" placeholder="Enter name" >
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">Managing Director(MD) Phone: </label>
                  <input class="form-control" type="text" name="phone1" value="<?php echo e(Request::old('phone1')); ?>" id="phone1" autocomplete="off" placeholder="Enter phone">
              </div>  

              
            </div>


            <div class="form-row">
              <div class="form-group col-md-4">
                  <label class="control-label">Managing Director(MD) E-mail: </label>
                  <input class="form-control" type="text" name="email1" value="<?php echo e(Request::old('email1')); ?>" id="email1" autocomplete="off" placeholder="Enter E-mail address">
              </div> 

              <div class="form-group col-md-4">
                  <label class="control-label">Attn Person: <span class="text-danger" >*</span></label>
                  <input type="text" class="form-control" name="name2" value="<?php echo e(Request::old('name2')); ?>" autocomplete="off" id="name2" placeholder="Enter name" >
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">Attn Person Phone: </label>
                  <input class="form-control" type="text" name="phone2" value="<?php echo e(Request::old('phone2')); ?>" id="phone2" autocomplete="off" placeholder="Enter phone">
              </div>
                    
                
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                  <label class="control-label">Attn Person E-mail: </label>
                  <input class="form-control" type="text" name="email2" value="<?php echo e(Request::old('email2')); ?>" id="email2" autocomplete="off" placeholder="Enter E-mail address">
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">CC Person: <span class="text-danger" >*</span></label>
                  <input type="text" class="form-control" name="name3" value="<?php echo e(Request::old('name3')); ?>" id="name3" autocomplete="off" placeholder="Enter Phone" >
              </div>

              <div class="form-group col-md-4">
                  <label class="control-label">CC Person Phone: </label>
                  <input class="form-control" type="text" name="phone3" value="<?php echo e(Request::old('phone3')); ?>" id="phone3" autocomplete="off" placeholder="Enter phone">
              </div>
              

              <div class="form-group col-md-4">
                  <label class="control-label">CC Person E-mail: </label>
                  <input class="form-control" type="text" name="email3" value="<?php echo e(Request::old('email3')); ?>" id="email3" autocomplete="off" placeholder="Enter E-mail address">
              </div>  

              <div class="form-group col-md-4">
                  <label class="control-label">Factory Grade: </label>
                  <select name="customer_grade" class="form-control" id="customer_grade">
                    <option value="">Select Factory Grade</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                  </select>    
              </div>               
                
            </div>

            <div class="tile-footer">
              <button class="btn btn-danger" type="reset">
                <i class="fa fa-fw fa-lg fa-times-circle"></i>Reset
              </button>
              <button class="btn btn-primary" type="submit">
                <i class="fa fa-fw fa-lg fa-check-circle"></i>Register
              </button>&nbsp;&nbsp;&nbsp;

            </div>

        </form>       
      </div>
    </div>

  </div>

  <div class="row d-none content-background p-2 mt-2" id="edit_client"> 
    <div class="col-md-12">
      <div class="tile-body">
        <div class="form-group row">
          <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Factory :</label>
          <div class="col-sm-6">
            <select name="" id="edit_customer_id" class="form-control" >
              <option value="">Select Factory </option>
              <?php $__currentLoopData = $client; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>&nbsp;,<?php echo e($data->location); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
      </div>        
    </div>

    <div class="col-md-12 d-none edit_form">
      <h3 class="tile-title">Factory Edit Form</h3>
      <div class="tile-body" >
          
        <form  method="post" enctype="multipart/form-data" id="client_edit_form" >
          <?php echo csrf_field(); ?>
            <div id="edit_result">
              
            </div>              

            <div class="tile-footer">
              <button class="btn btn-danger" type="reset">
                <i class="fa fa-fw fa-lg fa-times-circle"></i>Reset
              </button>
              <button class="btn btn-primary" type="submit">
                <i class="fa fa-fw fa-lg fa-check-circle"></i>Update
              </button>&nbsp;&nbsp;&nbsp;

              
            </div>

  
        </form>       
      </div>
    </div>

  </div>

  <div class="row d-none content-background p-2 mt-2"  id="delete_client"> 
    <div class="col-md-12">
      <div class="tile-body">
        <div class="form-group row">
          <label for="staticEmail" class="col-sm-4 col-form-label font-weight-bold">Select Factory :</label>
          <div class="col-sm-6">
            <select name="" id="delete_client_id" class="form-control" >
              <option value="">Select Factory </option>
              <?php $__currentLoopData = $client; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>&nbsp;,<?php echo e($data->location); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
      </div>        
    </div>

    <div class="col-md-12 d-none delete_form">
      <h3 class="tile-title">Factory Information</h3>
      <div class="tile-body">
          
        <form  method="post" enctype="multipart/form-data" id="client_delete_form" >
          <?php echo csrf_field(); ?>
            <div id="delete_result">
              
            </div>              

            <div class="tile-footer">
              <button class="btn btn-primary" type="submit">
                <i class="fa fa-fw fa-lg fa-check-circle"></i>Delete
              </button>&nbsp;&nbsp;&nbsp;

              
            </div>

  
        </form>  
            
      </div>
    </div>

  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script type="text/javascript" src="<?php echo e(asset('js/jquery.validate.js')); ?>"></script>
  <script type="text/javascript" >
    
    var token = $('#token').val();

    /// new client function
    function newf() {
      $('#new_client').removeClass('d-none');
      $('#edit_client').addClass('d-none');
      $('#delete_client').addClass('d-none');
      $('.edit_form').addClass('d-none');
      $('#edit_customer_id').val('');
      $('#edit_result').html('');
      $('#client_delete_form').attr('action',"");
      $('#client_edit_form').attr('action',"");
    }


    /// edit client function
    function editf() {
      $('#new_client').addClass('d-none');
      $('#edit_client').removeClass('d-none');
      $('#delete_client').addClass('d-none');
      $('#client_delete_form').attr('action',"");
    }


    /// delete client function
    function deletef() {
      $('#new_client').addClass('d-none');
      $('#edit_client').addClass('d-none');
      $('#delete_client').removeClass('d-none');
      $('.edit_form').addClass('d-none');
      $('#edit_customer_id').val('');
      $('#edit_result').html('');
      $('#client_edit_form').attr('action',"");
    }

     /// delete client function
    function clearf() {
      $('#new_client').addClass('d-none');
      $('#edit_client').addClass('d-none');
      $('#delete_client').addClass('d-none');
      $('.edit_form').addClass('d-none');
      $('#edit_customer_id').val('');
      $('#edit_result').html('');
      $('#client_delete_form').attr('action',"");
      $('#client_edit_form').attr('action',"");
    }

    /// edit customer function
    $('#edit_customer_id').change(function() {
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('client.search_client')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#edit_result').html(result);
          $('.edit_form').removeClass('d-none');
          $('#client_edit_form').attr('action',"<?php echo e(url('client/client_edit')); ?>/"+customer_id);
        }
      });
    })

        /// delete customer function
    $('#delete_client_id').change(function() {
      var customer_id = $(this).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('client.search_client')); ?>",
        data:{
          'customer_id':customer_id, '_token':token,
        },
        success:function(result){
          $('#delete_result').html(result);
          $('.delete_form').removeClass('d-none');
          $('#client_delete_form').attr('action',"<?php echo e(url('client/client_delete')); ?>/"+customer_id);
        }
      });
    })




    $(function() {

        $.validator.setDefaults({
          
          errorClass: 'help-block',
          highlight: function(element) {
            $(element)
              .closest('.form-control')
              .addClass('is-invalid');
          },
          unhighlight: function(element) {
            $(element)
              .closest('.form-control')
              .removeClass('is-invalid');
          },
        });

        $("#client_new_form").validate({

          rules: {
            customer_name: {
              required: true
            },
            address: {
              required: true
            },
            location: {
              required: true,
              
            },
            
            name2: {
              required: true,
            },
           
            name3: {
              required: true
            },
            
            
            
          },
          messages: {
              customer_name: {
                required: 'Enter factory name'
              },
              address: {
                required: 'Enter factory address'
              },
              location: {
                required: 'Enter factory location',
                
              },
              
              name2: {
                required: 'Enter attn person',
                
              },
              name3: {
                required: 'Enter CC person',
                
              },
             
                       
          
          }

        });
        $("#client_edit_form").validate({

          rules: {
            ecustomer_name: {
              required: true
            },
            eaddress: {
              required: true
            },
            elocation: {
              required: true,
              
            },
            
            ename2: {
              required: true,
            },
           
            ename3: {
              required: true
            },
            
            ecustomer_grade: {
              required: true
            },
            
          },
          messages: {
              ecustomer_name: {
                required: 'Enter company name'
              },
              eaddress: {
                required: 'Enter company address'
              },
              elocation: {
                required: 'Enter company location',
                
              },
              
              ename2: {
                required: 'Enter contact person name_2',
                
              },
              ename3: {
                required: 'Enter contact person name_3',
                
              },
              
              ecustomer_grade: {
                required: 'Select company grade',
                
              },          
          
          }

        });


    });

  </script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/client/create.blade.php ENDPATH**/ ?>