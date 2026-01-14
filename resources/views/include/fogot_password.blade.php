
@include('include.header_link')
@include('include.logheader')



<div class="hold-transition login-page" style="border-color: #000;  display: flex; justify-content: center; align-items: center; height: 90vh;">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="../../index2.html" class="h1"><b>Admin</b>LTE</a>
    </div>
    <div class="card-body">
      <div class="mt-5">
        @if($errors->any())
            <div>
              @foreach($errors->all() as $error)
                <div class="alert alert-danger">{{$error}}</div>
              @endforeach
            </div>
        @endif
        
        @if(session()->has('error'))
                <div class="alert alert-danger">{{session('error')}}</div>
        @endif

        @if(session()->has('success'))
                <div class="alert alert-success">{{session('success')}}</div>
        @endif
      </div>
      <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p>
      <form action="{{route('f_passPost')}}" method="post">
      {!! csrf_field() !!}
          @if(session()->has('status'))
              <div class="alert alert-success">
                  <p>{{ session()->get('status') }}</p>
              </div>
          @endif
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block" style="background-color: green; border-color: green;">Request new password</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <p class="mt-3 mb-1">
        <a href="{{url('/login')}}">Login</a>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->



@include('include.footer_link')
