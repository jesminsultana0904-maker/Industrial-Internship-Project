@include('include.header_link')
@include('include.header')
@include('include.sidebar')
</br></br>

<!-- DataTales Example -->
<div class="card shadow mb-4" style="width:80%; margin-left: 17rem;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Sector Name</th>
                        <th>Tender Id</th>
                        <th>Financial year</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Action</th> 
                            
                    </tr>
                </thead>
                
                <tbody>
                    @foreach($tender as $t)

                    <tr>
                        <td>{{$t->sec_name}}</td>
                        <td>{{$t->tender_id}}</td>
                        <td>{{$t->financial_year}}</td>
                        <td>{{$t->date}}</td>
                        <td>{{$t->des}}</td>
                        <td><button data-target="#modal" data-toggle="tend-form"><a href="{{url('/tenderApply')}}">Apply</a></button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- <table id="example" class="display" style="width:80%; margin-left: 17rem;">
        <thead>
            <tr>
                <th>Tender Id</th>
                <th>Sector Name</th>
                <th>Start date</th>
                <th>End Date</th>
                <th>Description</th>
                <th>Action</th> 
            </tr>
        </thead><br>
        <tbody>
            <tr>
                <td>1</td>
                <td>Agriculture</td>
                <td>2023-08-04</td>
                <td>2023-08-23</td>
                <td>Positicide</td>
                <td><button data-target="#modal" data-toggle="tend-form"><a href="{{url('/tenderApply')}}">Apply</a></button></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Hospital</td>
                <td>2023-06-04</td>
                <td>2023-06-23</td>
                <td>Bed and oxygen supply</td>
                <td><button><a href="">Apply</a></button></td>
            </tr>

        </tbody>

    </table> -->


</br></br></br>    
</br></br></br>    
</br></br></br>    
</br></br></br>    

@include('include.footer_link')
@include('include.footer')