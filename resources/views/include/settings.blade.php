@include('include.header_link')
@include('include.header')
@include('include.sidebar')


<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/set_style.css') }}">

<body>

    <form action="{{route('sett')}}" method="post">
    @if(session()->has('status'))
       <div class="alert alert-success">
          <p>{{ session()->get('status') }}</p>
       </div>
    @endif

	{!! csrf_field() !!}
     	<label>Old Password</label>
     	<input type="password" 
     	       name="current_password" 
     	       placeholder="Old Password">

     	       <br>

     	<label>New Password</label>
     	<input type="password" 
     	       name="password" 
     	       placeholder="New Password">

     	       <br>

     	<label>Confirm New Password</label>
     	<input type="password" 
     	       name="password_confirmation" 
     	       placeholder="Confirm New Password">

     	       <br>

     	<button type="submit">CHANGE</button>
          
     </form>
</body>

@include('include.footer_link')
@include('include.footer')


