  
  @include('include.header_link')

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background: #7A2021;">
    <!-- Brand Logo -->
    <a href="" class="brand-link" style="background: #7A2021; height: 80px; padding: 25px 30px">
      <img src="{{asset('assets/img/logo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="width: 30px; height: 60px;">
      <span class="brand-text font-weight-light">APGCL</span>
    </a>
    
      <a href="" class="nav-link" style="color:white;">
       
        <p>
          {{$user_email}}
        </p>

      </a>


    <!-- Sidebar -->
    <div class="sidebar" style="background: #7A2021;">


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->       


          <li class="nav-item">
            <a href="{{url('/index1')}}" class="nav-link">
              <i class="nav-icon far fa-user"></i>
              <p>
                Registration
              </p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{url('/tender')}}" class="nav-link">
              <i class="nav-icon fa fa-gavel"></i>
              <p>
                Tenders
              </p>
            </a>
          </li>
          

          <li class="nav-item">
            <a href="{{url('/settings')}}" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>
                Settings
              </p>
            </a>
          </li>


          <li class="nav-item">
            <a href="{{url('/my_profile')}}" class="nav-link">
              <i class="nav-icon fa fa-edit"></i>
              <p>
                My Profile
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{url('/logout')}}" class="nav-link">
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