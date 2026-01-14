@include('admin.adminheader_link')

<body class="hold-transition login-page">
<div clas="img">
    <img src="{{asset('assets/img/logo.png')}}" style="height: 80px; width: 70px; margin-top: -160px; margin-left: -530px; border-radius: 20px;">
    <h2 style="margin-left: -450px; margin-top: -140px;">APGCL Vendor Mangement System</h2>
</div>
<div class="login-box" style="border-color: #000;">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">

    <div class="card-header text-center">
      <a href="../../index.php" class="h1"><b>Log</b>In</a>
    </div>
    <div class="card-body">
    @if(session()->has('status'))
       <div class="alert alert-success">
          <p>{{ session()->get('status') }}</p>
       </div>
    @endif

      <p class="login-box-msg">Sign in to start your session</p>

      <form action="{{route('adminloginShow')}}" method="post">
      {!! csrf_field() !!}
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" id="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" name="password" id="password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" required>
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" value="Login" class="btn btn-primary btn-block" style="background-color: green; border-color: green;">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>


      
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div><br>


<!-- /.login-box -->

@include('admin.adminfooter_link')