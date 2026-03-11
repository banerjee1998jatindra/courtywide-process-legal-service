<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="{{ url('/') }}">
            <h4 class="mt-3"> Countrywide Process</h4>
        </a>
        <a class="navbar-brand brand-logo-mini" href="{{ url('/') }}"><img
                src="{{ asset('images/favicon2.png') }}" alt="logo" /></a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
            <li class="nav-item nav-search d-none d-lg-block">
                <div class="input-group">
                    <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                        <span class="input-group-text" id="search">
                            <i class="icon-search"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now"
                        aria-label="search" aria-describedby="search">
                </div>
            </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                    <img src="{{ asset('images/faces/face28.jpg') }}" alt="profile" />
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown dashboard_menu"
                    aria-labelledby="profileDropdown">
                    <div class="row">
                        <div class="col-md-12">
                                <div class="row align-items-center">
                                    <div class="col-md-6 col-6">
                                        <div class="user-img d-flex justify-content-start align-items-center">
                                            <img src="{{asset('images/faces/face28.jpg')}}" alt="img" />
                                            <span>Admin</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-6 text-right">
                                        <div class="d-flex align-items-center justify-content-end dashboard-logo">
                                            <img src="{{ asset('images/favicon2.png') }}" alt="logo">
                                            <strong>Apmaas</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ url('dashboard') }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/home-icon.png') }}" alt="icon" />
                                                <span>Home</span>
                                            </div>
                                        </a>
                                    </div>
                                    @if ($userInfo->role == (\App\Models\admin::ROLE_SUPER_ADMIN ))
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ (session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN) ? url('accounts') : '#!' }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/portfolio.png') }}" alt="icon" />
                                                <span>Accounts</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ (session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN) ? url('offices') : '#!' }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/portfolio.png') }}" alt="icon" />
                                                <span>Offices</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ (session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN) ? url('process-servers') : '#!' }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/portfolio.png') }}" alt="icon" />
                                                <span>Vendors</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/portfolio.png') }}" alt="icon" />
                                                <span>Portfolios</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/code.png') }}" alt="icon" />
                                                <span>Programs</span>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/project-management.png') }}" alt="icon">
                                                <span>Projects</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/resource-allocation.png') }}">
                                                <span>Resourcing</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/user-interface.png') }}">
                                                <span>Requests</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ url('/vendor-report') }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/report.png') }}">
                                                <span>Reports</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/calendar.png') }}">
                                                <span>Calendars</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/dashboard.png') }}">
                                                <span>Dashboard</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ (session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN) ? url('users') : '#!' }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/user.png') }}">
                                                <span>User</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-4">
                                        <a href="#">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/team.png') }}">
                                                <span>Teams</span>
                                            </div>
                                        </a>
                                    </div>
                                    @endif
                                    <div class="col-lg-3 col-4">
                                        <a href="{{ url('profile') }}">
                                            <div class="dashboard-menu-icon">
                                                <img src="{{ asset('images/settings.png') }}">
                                                <span>Settings</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <a href="{{ url('logout') }}" class="btn btn-primary btn-sm w-100" value="Submit">Log Out</a>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>