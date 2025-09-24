<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <title>MABINAY GSO INVENTORY</title>
  <!-- Favicon-->
  <link rel="icon" href="{{ url('Uploads/Images/gso.png') }}" type="image">


  {{-- <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"> --}}
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page" onload="noBack();">
  <style>
  .login-logo img {
    animation: spin 2s linear infinite;
  }
  .card {
    animation: fadeIn 1s ease-in-out;
  }

  /* @keyframes spin {
    from {
      transform: rotateY(0deg);
    }
    to {
      transform: rotateY(360deg);
    }
  } */

  @keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

</style>
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card bg-navy">
    <div class="login-logo mt-3">
      <img src="{{ url('Uploads/Images/gso.png') }}" alt="" width="55" height="55">
      <a><b>GSO</b>Inventory</a>
    </div>
    <div class="card-body login-card-body">
      @if(isset(Auth::user()->username))
        <script>window.location="{{ route('dashboard') }}"</script>
      @endif
      @if ($message = Session::get('error'))
        <div class="alert alert-danger alertblock">
          <button type="button" class="close" data-dismiss="alert">x</button>
        <strong>{{ $message }}</strong>
        </div>
      @endif
      @if (count($errors) > 0)
          <div class="alert alert-danger">
              <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
              </ul>
          </div>
      @endif
      <form action="{{ route('loginprocess') }}" method="POST" >
        @csrf
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-5">
          <input type="password" class="form-control" name="password" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" name="login" class="btn btn- btn-block bg-navy">Log In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script>
  window.history.forward();
  function noBack() {
      window.history.forward();
  }
</script>
</body>
</html>
