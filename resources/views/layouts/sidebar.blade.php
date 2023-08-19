<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/')}}" class="brand-link">
        <img src="{{asset('images/logo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">HMIF</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            {{-- <div class="image">
                <img src="{{asset('admin/dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2"
                    alt="User Image">
            </div> --}}
            <div class="info">
                <a href="{{url('AdminDashboard')}}" class="d-block">{{Auth::user()->name ." (".Auth::user()->role . ')'}}</a>
            </div>
        </div>
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                 with font-awesome or any other icon font library -->

                <li class="nav-item menu-open">
                    <a href="{{url('AdminDashboard')}} " class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>


                <li class="nav-header">Pages</li>

                @if (Auth::user()->role == 'super admin')
                    <li class="nav-item">
                        <a href="{{url('adminAbout')}}" class="nav-link">
                            <i class="nav-icon fas fa-solid fa-address-card"></i>
                            <p>
                                About
                            </p>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{url('adminArticle')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-newspaper"></i>
                        <p>
                            Article
                        </p>
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a href="{{url('adminAlumni')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-user-graduate"></i>
                        <p>
                            Alumni
                        </p>
                    </a>
                </li> --}}

                <li class="nav-item">
                    <a href="{{url('adminCareer1')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-briefcase"></i>
                        <p>
                            Pekerjaan
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{url('adminCareer2')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-briefcase"></i>
                        <p>
                            Portal Kerja
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('adminClub')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-users"></i>
                        <p>
                            Club
                        </p>
                    </a>
                </li>
                @if (Auth::user()->role == 'super admin')
                    <li class="nav-item">
                        <a href="{{url('adminJumbotron')}}" class="nav-link">
                            <i class="nav-icon fas fa-solid fa-images"></i>
                            <p>
                                Jumbotron
                            </p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->role == 'super admin')
                    <li class="nav-item">
                        <a href="{{url('adminKabinet')}}" class="nav-link">
                            <i class="nav-icon fas fa-solid fa-sitemap"></i>
                            <p>
                                Kabinet
                            </p>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a href="{{url('adminScholarship')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-school"></i>
                        <p>
                            Scholarship
                        </p>
                    </a>
                </li>

                @if (Auth::user()->role == 'super admin')
                    <li class="nav-item">
                        <a href="{{url('adminSetting')}}" class="nav-link">
                            <i class="nav-icon fas fa-solid fa-cog"></i>
                            <p>
                                Setting
                            </p>
                        </a>
                    </li>
                @endif

                <li class="nav-header">ADMIN</li>
                <li class="nav-item">
                    <a href="{{url('adminManage/' .  Auth::user()->id . '/edit')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-lock"></i>
                        <p>Akun</p>
                    </a>
                </li>
                @if (Auth::user()->role == 'super admin')
                <li class="nav-item">
                    <a href="{{url('adminManage')}}" class="nav-link">
                        <i class="nav-icon fas fa-solid fa-wrench"></i>
                        <p>Manage Akun</p>
                    </a>
                </li>
                @endif
                <li class="nav-header">LABELS</li>
                <li class="nav-item">
                    <a class="nav-link" onclick="event.preventDefault();
                                  document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-solid fa-sign-out-alt"></i>
                        <p class="text">Logout</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>