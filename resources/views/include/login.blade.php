@include('include.header_link')
@include('include.logheader')


<div class="hold-transition login-page" style="border-color: #000;  display: flex; justify-content: center; align-items: center; height: 90vh;" >


<div class="login-box" style="border-color: #000; ">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">

    <div class="card-header text-center">
      <b>Log</b>In
    </div>
    <div class="card-body">
    @if(session()->has('status'))
       <div class="alert alert-success">
          <p>{{ session()->get('status') }}</p>
       </div>
    @endif

      <p class="login-box-msg">Sign in to start your session</p>

      <form action="{{route('check')}}" method="post">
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


      <p class="mb-1">
        <a href="{{url('/f_pass')}}" style="color: green;">I forgot my password</a>
      </p>
      <p class="mb-0">
        <a href="{{url('/')}}" class="text-center" style="color: green;">Register a new membership</a>
      </p>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div><br>

<div style=" border-radius: 8px; color: #7C0A02;">
  <p>request mail <b>contac@apgcl.com</b> for Forgot Passoword.</p>
</div>
<!-- /.login-box -->
</div>

@include('include.footer_link')