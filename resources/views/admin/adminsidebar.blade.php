  
  @include('admin.adminheader_link')

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background: #7A2021;">
    <!-- Brand Logo -->
    <a href="" class="brand-link" style="background: #7A2021; height: 80px; padding: 25px 30px">
      <img src="{{asset('assets/img/logo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="width: 30px; height: 60px;">
      <span class="brand-text font-weight-light">APGCL</span>
    </a>
    
      <a href="" class="nav-link" style="color:white;">
       

      </a>


    <!-- Sidebar -->
    <div class="sidebar" style="background: #7A2021;">


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->       


          <li class="nav-item">
            <a href="{{url('/adminticket')}}" class="nav-link">
              <i class="nav-icon fa fa-book"></i>
              <p>
                Generate Tender
              </p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{url('/adminallot_ticket')}}" class="nav-link">
              <i class="nav-icon fa fa-gavel"></i>
              <p>
                View Tender
              </p>
            </a>
          </li>
          



          <li class="nav-item">
            <a href="{{url('/adminlogout')}}" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Log out
              </p>
            </a>
          </li>



        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>