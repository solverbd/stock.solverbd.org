<!DOCTYPE html>
<html lang="en">
  <head>
   
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('/css/main.css')); ?>">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Password | Reset</title>
   <style type="text/css" media="screen">
       .login-content .login-box {
           min-height: 440px;
        }
   </style>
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
        <form class="login-form" method="POST" action="<?php echo e(route('password.update')); ?>">
          <?php echo csrf_field(); ?>

          <input type="hidden" name="token" value="<?php echo e($token); ?>">

          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>Reset Password</h3>
          <div class="form-group">
            <label class="control-label">E-Mail Address</label>
            <input id="email" type="email" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" placeholder="Email" value="<?php echo e($email ?? old('email')); ?>" required autofocus>

            <?php if($errors->has('email')): ?>
                <span class="invalid-feedback" role="alert">
                    <strong><?php echo e($errors->first('email')); ?></strong>
                </span>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="control-label">Password</label>

            <input id="password" type="password" placeholder="********" class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>" name="password" required>

            <?php if($errors->has('password')): ?>
                <span class="invalid-feedback" role="alert">
                    <strong><?php echo e($errors->first('password')); ?></strong>
                </span>
            <?php endif; ?>
          </div>
          <div class="form-group">
              <label for="password-confirm" class="control-label"><?php echo e(__('Confirm Password')); ?></label>
              <input id="password-confirm" type="password" placeholder="********" class="form-control" name="password_confirmation" required>
          </div>
          <div class="form-group btn-container">
            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-sign-in fa-lg fa-fw"></i>Reset Password</button>
          </div>

          <div class="form-group">
            <div class="utility">
                <p class="semibold-text mb-0"><a href="<?php echo e(route('login')); ?>"><i class="fa fa-angle-left fa-fw"></i>Back to Login</a></p>
                
            </div>
          </div>
        </form>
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
</html><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/auth/passwords/reset.blade.php ENDPATH**/ ?>