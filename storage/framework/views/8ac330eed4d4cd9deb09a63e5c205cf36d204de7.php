

<?php $__env->startSection('title','Profile'); ?>

<?php $__env->startPush('css'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/css/croppie.min.css')); ?>">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/profile.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
 <input type="hidden" name="" value="<?php echo e(csrf_token()); ?>" id="token">
   <div class="row user">
        <div class="col-md-12">
          <div class="profile">
            <div class="info">
              <div class="container">
                <?php if(isset(Auth::user()->image)): ?>
                  <img src="http://account.solverbd.com/<?php echo e(Auth::user()->image); ?>" alt="Avatar" class="image">
                <?php else: ?>
                   <img src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="Avatar" class="image">
                <?php endif; ?>
                <div class="overlay">
                  <a href="#"  class="icon" title="image update" onclick="authenticationImage(<?php echo e(Auth::user()->emp_id); ?>)" data-toggle="modal" data-target="#image_update_modal" >
                    <i class="fa fa-edit"></i>
                  </a>
                </div>
                </div>
              <h4 class="text-capitalize"><?php echo e(Auth::user()->name); ?></h4>
              <p><?php echo e(Auth::user()->email); ?></p>
            </div>
            <div class="cover-image"></div>
          </div>
        </div>


        <div class="col-md-3">
          <div class="tile p-0">
            <ul class="nav flex-column nav-tabs user-tabs">
              <li class="nav-item"><a class="nav-link active" href="#user-timeline" data-toggle="tab">Profile Information</a></li>
              <li class="nav-item"><a class="nav-link" href="#password-change" data-toggle="tab">Password Change</a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-9">
          <div class="tab-content">
            <div class="tab-pane active" id="user-timeline">
              <div class="timeline-post">
                <div class="post-media"><a href="#"><img src="http://account.solverbd.com/<?php echo e(Auth::user()->image); ?>"></a>
                  <div class="content">
                    <h5><a href="#"><?php echo e(Auth::user()->name); ?></a></h5>
                    <p class="text-muted"><small></small></p>
                  </div>
                </div>
                <div class="post-content">
                  
                </div>
                
              </div>
              
            </div>
            <div class="tab-pane fade" id="password-change">
              <div class="tile user-settings">
                <h4 class="line-head">Password Change</h4>
                <form action="<?php echo e(route('profile.password_update',Auth::user()->emp_id)); ?>" method="post" id="password_change_form">
                  <?php echo csrf_field(); ?>
                  <div class="row">
                    <div class="col-md-8 offset-2 mb-4">
                      <label>Old Password</label>
                      <input class="form-control" name="old_password" value="<?php echo e(Request::old('old_password')); ?>" type="password" placeholder="old password">
                       <?php $__currentLoopData = $errors->get('old_password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <p class="text-danger font-weight-bold"><small><?php echo e($massage); ?></small></p>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-8 offset-2 mb-4">
                      <label>New Password</label>
                      <input class="form-control" name="new_password" id="new_password" value="<?php echo e(Request::old('new_password')); ?>" type="password" placeholder="new password">
                       <?php $__currentLoopData = $errors->get('new_password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <p class="text-danger font-weight-bold"><small><?php echo e($massage); ?></small></p>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-8 offset-2 mb-4">
                      <label>Confirm Password</label>
                      <input class="form-control" name="confirm_password" type="password" placeholder="confirm password">
                       <?php $__currentLoopData = $errors->get('confirm_password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="text-danger font-weight-bold"><small><?php echo e($massage); ?></small></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="clearfix"></div>
                  </div>
                  <div class="row mb-10">
                    <div class="col-md-8 offset-2">
                      <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i> Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>


          <!-- Modal -->
    <div class="modal fade" id="image_update_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Change Image</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
               <div class="col-md-6 offset-md-3">
                  <div id="upload-demo" style="max-width:100%; max-height:100%; margin:0 auto;"></div>
               </div>
               <div class="col-md-0">
                  <input type="hidden" id="id" value="">
                  <div id="preview-crop-image" style="background:#9d9d9d; max-width:100%; margin: 20px; max-height:100%;"></div>
               </div> 
            </div>
            <div class="row">
                  <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Upload Image</label>
                           <input class="form-control" type="file"  id="image">
                        </div>
                  </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary upload-image" style="margin-top:2%">Upload Image</button>
          </div>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script type="text/javascript" src="<?php echo e(asset('/js/jquery.validate.js')); ?>"></script>
 <script src="<?php echo e(asset('/js/croppie.js')); ?>"></script>
  <script>

     function authenticationImage(id){
         var id = id;
         var hidden_id = $('#id').val(id);
      }

      /* Start Image Crope Code */
      $('#upload-demo').hide();
      $('#preview-crop-image').hide();

      $.ajaxSetup({

         headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

         }

      });

      var resize = $('#upload-demo').croppie({

         enableExif: true,

         enableOrientation: true,

         viewport: {

            width: 180,

            height: 180,

            type: 'squer'

         },
         boundary: {

            width: 250,

            height: 250
         }

      });
      $(document).on("change",function(){
         $('#upload-demo').fadeIn(1000);
      });


      $('#image').on('change', function() {

         var reader = new FileReader();

         reader.onload = function(e) {

            resize.croppie('bind', {

                  url: e.target.result

            }).then(function() {

                  console.log('jQuery bind complete');

            });

         }

         reader.readAsDataURL(this.files[0]);

      });

      $('.upload-image').on('click', function(ev) {

         resize.croppie('result', {

            type: 'canvas',

            size: 'viewport'

         }).then(function(img) {

            var id = $('#id').val();
            html = '<img src="' + img + '" />';

            $("#preview-crop-image").html(html);
            //console.log('ss');
            $.ajax({
                  type: "post",
                  url: "<?php echo e(route('profile.user.image_update')); ?>",
                  data: {
                     "image": img,
                     "id": id,
                  },

                  success: function(response) {
                     if (response == 1) {
                        window.location.href = '<?php echo e(URL::to("profile")); ?>/'+id;
                     } else {
                        window.location.href = '<?php echo e(URL::to("profile")); ?>/'+id;
                        alert('Upload fail');
                     }
                  }
            });

         });

      });
      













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

        $("#password_change_form").validate({
        rules: {
          old_password: {
            required: true
          },
          new_password: {
            required: true,
            minlength: 8,
          },
          confirm_password : {
            required : true,
            equalTo: "#new_password",
          }
        },
        messages: {
           old_password: {
            required: 'please give old password',
          },
          new_password: {
            required: 'please give new password',
            minlength: 'minimum given 8 word password',
          },
          confirm_password : {
            required : 'please re-type your password',
            equalTo: "password does not to match",
          }
        }
      });


    });

  </script>
  <script>
    <?php if(Session::has('message')): ?>
        var type = "<?php echo e(Session::get('alert-type','info')); ?>"
        switch (type) {
        case 'info':
        toastr.info("<?php echo e(Session::get('message')); ?>");
        break;
        case 'success':
        toastr.success("<?php echo e(Session::get('message')); ?>");
        break;
        case 'warning':
        toastr.warning("<?php echo e(Session::get('message')); ?>");
        break;
        case 'error':
        toastr.error("<?php echo e(Session::get('message')); ?>");
        break;
        }
    <?php endif; ?>
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/profile/profile.blade.php ENDPATH**/ ?>