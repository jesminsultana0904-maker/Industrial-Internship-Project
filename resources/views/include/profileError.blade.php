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


</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>
</br></br></br>




@include('include.footer_link')
@include('include.footer')
