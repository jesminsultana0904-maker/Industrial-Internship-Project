@include('include.header_link')
@include('include.header')
@include('include.sidebar')


{!! csrf_field() !!}

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">

          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div>
          <h1 style="color: red;">Apply for Registration:</h1>
        </div><br>
        <!-- Small boxes (Stat box) -->

        <div class="card">
              <div class="card-header">
              @if(session()->has('status'))
                <div class="alert alert-success">
                    <p>{{ session()->get('status') }}</p>
                </div>
              @endif

                <div class="card-tools" style="margin-right: 200px;">
                  <ul class="nav nav-pills ml-auto">
                    <li class="nav-item">
                      <a class="nav-link active" href="#revenue-chart" data-toggle="tab">Profile</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#app" data-toggle="tab">Applicant's Details</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#fs" data-toggle="tab" >Financial Status</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link " href="#project" data-toggle="tab" >Project</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#upload-doc" data-toggle="tab" >Upload Documents</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#sales-chart" data-toggle="tab" >Declaration</a>
                    </li>
                  </ul>
                </div>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content p-0">
                  <!-- Morris chart - Sales -->
                  <section class="chart tab-pane active" id="revenue-chart"
                       style="position: relative; height: 1300px;">
                    
                     
                       @include('include.profile1')
                    

                   </section>
                   <section class="chart tab-pane" id="sales-chart" style="position: relative; height: 1300px;">

                           @include('include.declaration1')
 
                    </section>
                    <section class="chart tab-pane" id="app" style="position: relative; height: 1300px;">
                        
                           @include('include.applicants-detail')
                      
                    </section>
                    <section class="chart tab-pane" id="project" style="position: relative; height: 1300px;">

                           @include('include.project')

                    </section>
                    <section class="chart tab-pane" id="upload-doc" style="position: relative; height: 1300px;">
                        
                           @include('include.upload_doc')
                        
                    </section>
                    <section class="chart tab-pane" id="fs" style="position: relative; height: 1300px;">

                           @include('include.Financial_Status')

                    </section>
                </div>
              </div>
              <!-- /.card-body -->

            </div>
        <!-- /.nav -->

      </div><!-- /.container-fluid -->
      
    </section>
    <div style="margin-left: -16rem;">
        @include('include.footer_link')
        @include('include.footer')
    </div>
<!-- /.content -->
  </div>

