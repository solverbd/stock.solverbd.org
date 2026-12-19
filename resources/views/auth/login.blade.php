<!DOCTYPE html>
<html lang="en">
  <head>
   
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/main.css')}}">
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
        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>SIGN IN</h3>
          <div class="form-group">
            <label class="control-label">USER EMAIL</label>
            <input class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }} " type="text" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus>
             @if ($errors->has('email'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif
          </div>
          <div class="form-group">
            <label class="control-label">PASSWORD</label>
            <input class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }} " type="password" placeholder="********" name="password" required >
            @if ($errors->has('password'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif
          </div>
          <div class="form-group my-0">
            <div class="utility">
              @if (Route::has('password.request'))
                  <a class="btn btn-link" href="{{ route('password.request') }}">
                      {{ __('Forgot Your Password?') }}
                  </a>
              @endif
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
    <script src="{{ asset('/js/jquery-3.2.1.min.js')}}"></script>
    <script src="{{ asset('/js/popper.min.js')}}"></script>
    <script src="{{ asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('/js/main.js')}}"></script>
    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
        $('.login-box').toggleClass('flipped');
        return false;
      });
    </script>
    
  </body>
</html>