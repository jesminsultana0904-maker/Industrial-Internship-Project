@include('admin.adminheader_link')
@include('admin.adminheader')
@include('admin.adminsidebar')


  <title>SB Admin 2 - Tables</title>

  <!-- Custom fonts for this template -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper" style="margin-left: 16rem; top: 2rem;">

    <!-- Sidebar -->
   
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Search -->


       
        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
           <!-- DataTales Example -->
          <div class="card shadow mb-4">
              
            <div class="card-body">
                @if(session()->has('status'))
                  <div class="alert alert-success">
                      <p>{{ session()->get('status') }}</p>
                  </div>
                @endif
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Tendar ID</th>
                      <th>Sector</th>
                      <th>Financial Year</th>
                      <th>Date</th>
                      <th>Discription</th>
                      <th>NIT</th>
                      <th>Tender Document</th>
                      <th>Drawing 1</th>
                      <th>Drawing 2</th>
                      <th>Exrension Notice 1</th>
                      <th>Exrension Notice 2</th>
                      <th>Exrension Notice 3</th>
                      <th>Addendum 1</th>
                      <th>Addendum 2</th>
                      <th>Addendum 3</th>
                      <th>Addendum 4</th>
                      <th>Addendum 5</th>
                      <th>Corrigendum 1</th>
                      <th>Corrigendum 2</th>
                      <th>Corrigendum 3</th>
                      <th>Corrigendum 4</th>
                      <th>Corrigendum 5</th>
                      <th>Cancellation Notice</th>
                      <th>close</th>
                      
                    </tr> 
                    @foreach($tender as $t)
                      <tr>
                          <td>{{$t->sec_name}}</td>
                          <td>{{$t->tender_id}}</td>
                          <td>{{$t->financial_year}}</td>
                          <td>{{$t->date}}</td>
                          <td>{{$t->des}}</td>

                          <td><a href="{{url('/download/'.$t->id)}}">{{$t->nit}}</a></td>
                          <td><a href="{{url('/tendownload/'.$t->id)}}">{{$t->ten_doc}}</a></td>
                          <td><a href="{{url('/dr1download/'.$t->id)}}">{{$t->dr1}}</a></td>
                          <td><a href="{{url('/dr2download/'.$t->id)}}">{{$t->dr2}}</a></td>
                          <td><a href="{{url('/ex_not1download/'.$t->id)}}">{{$t->ex_not1}}</a></td>
                          <td><a href="{{url('/ex_not2download/'.$t->id)}}">{{$t->ex_not2}}</a></td>
                          <td><a href="{{url('/ex_not3download/'.$t->id)}}">{{$t->ex_not3}}</a></td>
                          <td><a href="{{url('/adden1download/'.$t->id)}}">{{$t->adden1}}</a></td>
                          <td><a href="{{url('/adden2download/'.$t->id)}}">{{$t->adden2}}</a></td>
                          <td><a href="{{url('/adden3download/'.$t->id)}}">{{$t->adden3}}</a></td>
                          <td><a href="{{url('/adden4download/'.$t->id)}}">{{$t->adden4}}</a></td>
                          <td><a href="{{url('/adden5download/'.$t->id)}}">{{$t->adden5}}</a></td>
                          <td><a href="{{url('/corr1download/'.$t->id)}}">{{$t->corr1}}</a></td>
                          <td><a href="{{url('/corr2download/'.$t->id)}}">{{$t->corr2}}</a></td>
                          <td><a href="{{url('/corr3download/'.$t->id)}}">{{$t->corr3}}</a></td>
                          <td><a href="{{url('/corr4download/'.$t->id)}}">{{$t->corr4}}</a></td>
                          <td><a href="{{url('/corr5download/'.$t->id)}}">{{$t->corr5}}</a></td>
                          <td><a href="{{url('/canceldownload/'.$t->id)}}">{{$t->cancel}}</a></td>

                          <td><button type="button" class="btn btn-danger" style="height: 40px;"><a href="{{url('deletetender/'.$t->id)}}" style="color: white;">
                          Remove</a></button></td>
                      </tr>
                    @endforeach

                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="login.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>
<br><br><br><br><br><br><br><br>
  @include('admin.adminfooter_link')
   @include('admin.adminfooter')
