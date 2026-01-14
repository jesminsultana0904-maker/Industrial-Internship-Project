@include('include.header_link')
@include('include.header')
@include('include.sidebar')
<br><br>
    <div class="card card-primary" style="margin-left: 20rem; width: 50%;">
    {!! csrf_field() !!}
            @if(session()->has('status'))
            <div class="alert alert-success">
                <p>{{ session()->get('status') }}</p>
            </div>
            @endif
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 20rem;">
        <a href="{{url('/my_profile')}}" style="color: white;">check your profile</a></button>
    </div>


</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>


@include('include.footer_link')
@include('include.footer')
