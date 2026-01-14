@include('admin.adminheader_link')
@include('admin.adminheader')
@include('admin.adminsidebar')



  <title>SB Admin 2 - Dashboard</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">



<body id="page-top" >

  <!-- Page Wrapper -->
  <div id="wrapper" style="margin-left: 16rem; top: 2rem;">

    <!-- Sidebar -->
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">


        <div class="container-fluid">



          <div class="row">

            <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                @if(session()->has('status'))
                  <div class="alert alert-success">
                      <p>{{ session()->get('status') }}</p>
                  </div>
                @endif
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-danger" style="text-align:center">Upload Tender Details</h6>

                </div>
                <!-- Card Body -->
                <div class="card-body">

                  <form  action="{{route('adminticketStore')}}" method="post" enctype="multipart/form-data">
                  {!! csrf_field() !!}

                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Sector Name</label>

                          <div class="form-label-group">
                            <select class="form-control select2" name="sec_name[]" style="width: 100%;">
                              <option value="selected">Select</option>
                              <option value="IT">IT</option>
                              <option value="Civil">Civil</option>
                              <option value="Electrical">Electrical</option>
                              <option value="Mechanical">Mechanical</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Tender ID</label>

                          <div class="form-label-group">
                            <input type="text" id="lastName" class="form-control" name="tender_id" placeholder="TID" required="required">
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="inputPassword">Financial Year</label>

                          <div class="form-label-group">
                            <input type="text" name="financial_year" class="form-control" placeholder="Year" required="required">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="inputPassword">Date</label>

                          <div class="form-label-group">
                            <input type="date" name="date" class="form-control" required="required">
                          </div>
                        </div>
                      </div>

                    </div>


                    <div class="form-group"> <label for="inputEmail">Description</label>

                      <div class="form-label-group">
                        <textarea class="form-control" name="des" required="required"></textarea>
                      </div>
                    </div>



                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">NIT</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="nit">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Tender Document</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="ten_doc">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Drawing 1</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="dr1">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Drawing 2</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="dr2">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Extension Notice 1</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="ex_not1">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Extension Notice 2</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="ex_not2">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Extension Notice 3</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="ex_not3">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Addendum 1</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="adden1">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Addendum 2</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="adden2">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Addendum 3</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="adden3">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Addendum 4</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="adden4">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Addendum 5</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="adden5">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Corrigendum 1</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="corr1">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Corrigendum 2</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="corr2">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Corrigendum 3</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="corr3">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Corrigendum 4</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="corr4">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <label for="lastName">Corrigendum 5</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="corr5">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="form-row">
                        <div class="col-md-4">
                          <label for="firstName">Cancellation Notice</label>

                          <div class="form-label-group">
                            <input type="file" class="form-control " name="cancel">
                          </div>
                        </div>

                      </div>
                    </div>



                    </br>
                    <input type="submit" value="Submit" name="tender" class="btn btn-danger btn-user btn-block">

                    <hr>

                  </form>

                </div>
              </div>
            </div>



          

      </div>
      <!-- End of Main Content -->


      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->




  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/chart.js/Chart.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/chart-area-demo.js"></script>
  <script src="js/demo/chart-pie-demo.js"></script>
  
<div  style="margin-left: -16rem;">
  @include('include.footer_link')
  @include('include.footer')
</div>