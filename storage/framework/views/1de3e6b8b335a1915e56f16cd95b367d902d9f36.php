<!DOCTYPE html>
<html lang="en">
  <head>
   
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('/css/main.css')); ?>">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Login</title>
   
  </head>
  <body>
     <section class="material-half-bg">
      <div class="cover"></div>
    </section>
    <section class="login-content">
      <div class="logo">
        <h1>Stock-Management</h1>
      </div>
      <div class="login-box">
        <form class="login-form" method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>SIGN IN</h3>
          <div class="form-group">
            <label class="control-label">USER EMAIL</label>
            <input class="form-control <?php echo e($errors->has('email') ? ' is-invalid' : ''); ?> " type="text" placeholder="Email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
             <?php if($errors->has('email')): ?>
                <span class="invalid-feedback" role="alert">
                    <strong><?php echo e($errors->first('email')); ?></strong>
                </span>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="control-label">PASSWORD</label>
            <input class="form-control <?php echo e($errors->has('password') ? ' is-invalid' : ''); ?> " type="password" placeholder="********" name="password" required >
            <?php if($errors->has('password')): ?>
                <span class="invalid-feedback" role="alert">
                    <strong><?php echo e($errors->first('password')); ?></strong>
                </span>
            <?php endif; ?>
          </div>
          <div class="form-group my-0">
            <div class="utility">
              <?php if(Route::has('password.request')): ?>
                  <a class="btn btn-link" href="<?php echo e(route('password.request')); ?>">
                      <?php echo e(__('Forgot Your Password?')); ?>

                  </a>
              <?php endif; ?>
            </div>
          </div>
          <div class="form-group btn-container">
            <button class="btn btn-primary btn-block"><i class="fa fa-sign-in fa-lg fa-fw"></i>SIGN IN</button>
          </div>
          
        </form>
      </div>
    </section>
    
    
    <section class="bg-dark container-fluid">
      <div class="row">
        <div class="col-md-12 p-2 text-white">
          <span class="d-inline-block float-left">Copyright &copy; 2020 All rights reserved SOLVER.</span>
          <span class="d-inline-block float-right">Powered By <a href="" class="text-white">Gallacticit</a></span>
        </div>
      </div>
    </section>
    
    <!-- Essential javascripts for application to work-->
    <script src="<?php echo e(asset('/js/jquery-3.2.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/js/main.js')); ?>"></script>
    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
        $('.login-box').toggleClass('flipped');
        return false;
      });
    </script>
    
  </body>
</html><?php /**PATH E:\workplace\project\Stock_Management\2021\December-2021\stock.solverbd.org\resources\views/auth/login.blade.php ENDPATH**/ ?>